<?php

declare(strict_types=1);

require dirname(__DIR__) . '/config.php';
require dirname(__DIR__) . '/accounting.php';

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$pdo = db();
$shops = $pdo->query('SELECT id FROM shops ORDER BY id ASC')->fetchAll(PDO::FETCH_COLUMN);
$migrated = 0;

foreach ($shops as $shopIdValue) {
    $shopId = (int)$shopIdValue;
    $pdo->beginTransaction();
    try {
        $accounts = ensureAccountingDefaults($pdo, $shopId);

        $openingBalances = $pdo->prepare('SELECT id, code, name, opening_balance FROM accounts WHERE shop_id = :shop_id AND opening_balance <> 0 ORDER BY id ASC');
        $openingBalances->execute([':shop_id' => $shopId]);
        foreach ($openingBalances->fetchAll() as $account) {
            $amount = abs((float)$account['opening_balance']);
            if ($amount === 0.0) {
                continue;
            }
            $debit = (float)$account['opening_balance'] > 0;
            $journalId = postJournalEntry(
                $pdo,
                $shopId,
                date('Y-m-d'),
                'OPENING',
                'Migrated opening balance - ' . $account['name'],
                [
                    ['account_id' => (int)$account['id'], 'debit' => $debit ? $amount : 0, 'credit' => $debit ? 0 : $amount, 'label' => 'Opening balance'],
                    ['account_id' => $accounts['retained_earnings'], 'debit' => $debit ? 0 : $amount, 'credit' => $debit ? $amount : 0, 'label' => 'Opening balance offset'],
                ],
                'legacy_opening',
                (int)$account['id'],
                'OPEN-' . $account['code']
            );
            $pdo->prepare('UPDATE accounts SET opening_balance = 0 WHERE id = :id AND shop_id = :shop_id')->execute([
                ':id' => (int)$account['id'],
                ':shop_id' => $shopId,
            ]);
            $migrated++;
        }

        $legacyEntries = $pdo->prepare(
            'SELECT id, account_id, entry_type, amount, description, created_at, reference_type, reference_id ' .
            'FROM account_entries WHERE shop_id = :shop_id AND migrated_journal_id IS NULL ORDER BY created_at ASC, id ASC'
        );
        $legacyEntries->execute([':shop_id' => $shopId]);
        foreach ($legacyEntries->fetchAll() as $entry) {
            $amount = round((float)$entry['amount'], 2);
            if ($amount <= 0) {
                continue;
            }
            $isDebit = $entry['entry_type'] === 'debit';
            $date = date('Y-m-d', strtotime((string)$entry['created_at']));
            $journalId = postJournalEntry(
                $pdo,
                $shopId,
                $date,
                'LEGACY',
                'Migrated account entry - ' . $entry['description'],
                [
                    ['account_id' => (int)$entry['account_id'], 'debit' => $isDebit ? $amount : 0, 'credit' => $isDebit ? 0 : $amount, 'label' => $entry['description']],
                    ['account_id' => $accounts['retained_earnings'], 'debit' => $isDebit ? 0 : $amount, 'credit' => $isDebit ? $amount : 0, 'label' => 'Legacy balancing entry'],
                ],
                'legacy_entry',
                (int)$entry['id'],
                trim((string)$entry['reference_type']) ?: 'LEGACY-' . $entry['id']
            );
            $pdo->prepare('UPDATE account_entries SET migrated_journal_id = :journal_id WHERE id = :id')->execute([
                ':journal_id' => $journalId,
                ':id' => (int)$entry['id'],
            ]);
            $migrated++;
        }

        $sales = $pdo->prepare('SELECT * FROM sales WHERE shop_id = :shop_id ORDER BY created_at ASC, id ASC');
        $sales->execute([':shop_id' => $shopId]);
        foreach ($sales->fetchAll() as $sale) {
            $exists = $pdo->prepare('SELECT id FROM journal_entries WHERE shop_id = :shop_id AND source_type = "sale" AND source_id = :source_id');
            $exists->execute([':shop_id' => $shopId, ':source_id' => (int)$sale['id']]);
            if ($exists->fetchColumn()) {
                continue;
            }
            $items = $pdo->prepare('SELECT product_id, qty, unit_cost, line_total, tax_id, tax_amount FROM sale_items WHERE sale_id = :sale_id');
            $items->execute([':sale_id' => (int)$sale['id']]);
            $subtotal = 0.0;
            $taxTotal = 0.0;
            $costTotal = 0.0;
            $taxGroups = [];
            foreach ($items->fetchAll() as $item) {
                $subtotal += (float)$item['line_total'];
                $taxTotal += (float)$item['tax_amount'];
                $costTotal += (int)$item['qty'] * (float)$item['unit_cost'];
                if (!empty($item['tax_id']) && (float)$item['tax_amount'] > 0) {
                    $tax = $pdo->prepare('SELECT sales_account_id, name FROM taxes WHERE id = :id AND shop_id = :shop_id');
                    $tax->execute([':id' => (int)$item['tax_id'], ':shop_id' => $shopId]);
                    $taxRow = $tax->fetch();
                    if ($taxRow) {
                        $key = (int)$item['tax_id'];
                        $taxGroups[$key] = [
                            'account_id' => (int)$taxRow['sales_account_id'],
                            'tax_id' => $key,
                            'label' => $taxRow['name'],
                            'amount' => ($taxGroups[$key]['amount'] ?? 0) + (float)$item['tax_amount'],
                        ];
                    }
                }
            }
            $gross = (float)$sale['total'];
            $taxDifference = round($gross - $subtotal - $taxTotal, 2);
            if ($gross <= 0 && $subtotal <= 0 && $taxTotal <= 0 && $costTotal <= 0) {
                continue;
            }
            if ($taxDifference < 0) {
                throw new RuntimeException('Sale #' . $sale['id'] . ' has item and tax amounts greater than its recorded total');
            }
            $lines = [];
            if ($gross > 0) {
                $isCredit = strcasecmp((string)$sale['payment_method'], 'Credit') === 0;
                $lines[] = [
                    'account_id' => $isCredit ? $accounts['receivable'] : $accounts[paymentAccountKey((string)$sale['payment_method'])],
                    'partner_type' => $isCredit && !empty($sale['customer_id']) ? 'customer' : null,
                    'partner_id' => $isCredit && !empty($sale['customer_id']) ? (int)$sale['customer_id'] : null,
                    'debit' => $gross,
                    'label' => 'Migrated sale',
                ];
            }
            if ($subtotal > 0) {
                $lines[] = ['account_id' => $accounts['sales'], 'credit' => $subtotal, 'label' => 'Sales revenue'];
            }
            foreach ($taxGroups as $taxGroup) {
                $lines[] = ['account_id' => $taxGroup['account_id'], 'credit' => $taxGroup['amount'], 'tax_id' => $taxGroup['tax_id'], 'label' => $taxGroup['label']];
            }
            if ($taxDifference > 0) {
                $lines[] = ['account_id' => $accounts['output_tax'], 'credit' => $taxDifference, 'label' => 'Unclassified historical sales tax'];
            }
            if ($costTotal > 0) {
                $lines[] = ['account_id' => $accounts['cogs'], 'debit' => $costTotal, 'label' => 'Cost of goods sold'];
                $lines[] = ['account_id' => $accounts['inventory'], 'credit' => $costTotal, 'label' => 'Inventory relieved'];
            }
            postJournalEntry(
                $pdo,
                $shopId,
                date('Y-m-d', strtotime((string)$sale['created_at'])),
                'SALES',
                'Migrated sale #' . $sale['id'],
                $lines,
                'sale',
                (int)$sale['id'],
                'SALE-' . $sale['id']
            );
            $migrated++;
        }

        $purchases = $pdo->prepare('SELECT * FROM purchases WHERE shop_id = :shop_id ORDER BY purchased_at ASC, id ASC');
        $purchases->execute([':shop_id' => $shopId]);
        foreach ($purchases->fetchAll() as $purchase) {
            $exists = $pdo->prepare('SELECT id FROM journal_entries WHERE shop_id = :shop_id AND source_type = "purchase" AND source_id = :source_id');
            $exists->execute([':shop_id' => $shopId, ':source_id' => (int)$purchase['id']]);
            if ($exists->fetchColumn()) {
                continue;
            }
            $taxAmount = (float)$purchase['tax_amount'];
            $baseAmount = (float)$purchase['total'] - $taxAmount;
            $creditAccount = strcasecmp((string)$purchase['payment_method'], 'Credit') === 0 ? $accounts['payable'] : $accounts['cash'];
            $lines = [
                ['account_id' => $accounts['inventory'], 'debit' => $baseAmount, 'label' => 'Inventory purchase'],
                [
                    'account_id' => $creditAccount,
                    'partner_type' => $creditAccount === $accounts['payable'] && !empty($purchase['supplier_id']) ? 'supplier' : null,
                    'partner_id' => $creditAccount === $accounts['payable'] && !empty($purchase['supplier_id']) ? (int)$purchase['supplier_id'] : null,
                    'credit' => (float)$purchase['total'],
                    'label' => 'Purchase settlement',
                ],
            ];
            if ($taxAmount > 0 && !empty($purchase['tax_id'])) {
                $tax = getTaxForTransaction($pdo, $shopId, (int)$purchase['tax_id'], 'purchases');
                if ($tax) {
                    $lines[] = ['account_id' => $tax['account_id'], 'debit' => $taxAmount, 'tax_id' => $tax['id'], 'label' => $tax['name']];
                }
            } elseif ($taxAmount > 0) {
                $lines[0]['debit'] = (float)$purchase['total'];
                $lines[1]['credit'] = (float)$purchase['total'];
            }
            postJournalEntry(
                $pdo,
                $shopId,
                date('Y-m-d', strtotime((string)($purchase['purchase_date'] ?? $purchase['purchased_at']))),
                'PURCHASES',
                'Migrated purchase #' . $purchase['id'],
                $lines,
                'purchase',
                (int)$purchase['id'],
                'PUR-' . $purchase['id']
            );
            $migrated++;
        }

        $expenses = $pdo->prepare('SELECT * FROM expenses WHERE shop_id = :shop_id ORDER BY created_at ASC, id ASC');
        $expenses->execute([':shop_id' => $shopId]);
        foreach ($expenses->fetchAll() as $expense) {
            $exists = $pdo->prepare('SELECT id FROM journal_entries WHERE shop_id = :shop_id AND source_type = "expense" AND source_id = :source_id');
            $exists->execute([':shop_id' => $shopId, ':source_id' => (int)$expense['id']]);
            if ($exists->fetchColumn()) {
                continue;
            }
            $taxAmount = (float)$expense['tax_amount'];
            $lines = [
                ['account_id' => $accounts['operating_expense'], 'debit' => (float)$expense['amount'], 'label' => $expense['description']],
                ['account_id' => $accounts['cash'], 'credit' => (float)$expense['amount'] + $taxAmount, 'label' => $expense['description']],
            ];
            if ($taxAmount > 0 && !empty($expense['tax_id'])) {
                $tax = getTaxForTransaction($pdo, $shopId, (int)$expense['tax_id'], 'purchases');
                if ($tax) {
                    $lines[] = ['account_id' => $tax['account_id'], 'debit' => $taxAmount, 'tax_id' => $tax['id'], 'label' => $tax['name']];
                }
            } elseif ($taxAmount > 0) {
                $lines[0]['debit'] += $taxAmount;
            }
            postJournalEntry(
                $pdo,
                $shopId,
                date('Y-m-d', strtotime((string)$expense['created_at'])),
                'EXPENSES',
                'Migrated expense #' . $expense['id'] . ' - ' . $expense['description'],
                $lines,
                'expense',
                (int)$expense['id'],
                'EXP-' . $expense['id']
            );
            $migrated++;
        }

        $partyEntries = $pdo->prepare(
            'SELECT * FROM party_account_entries WHERE shop_id = :shop_id AND NOT (' .
            '(party_type = "customer" AND reference_type = "sale") OR (party_type = "supplier" AND reference_type = "purchase")) ' .
            'ORDER BY created_at ASC, id ASC'
        );
        $partyEntries->execute([':shop_id' => $shopId]);
        foreach ($partyEntries->fetchAll() as $entry) {
            $exists = $pdo->prepare('SELECT id FROM journal_entries WHERE shop_id = :shop_id AND source_type = "legacy_party" AND source_id = :source_id');
            $exists->execute([':shop_id' => $shopId, ':source_id' => (int)$entry['id']]);
            if ($exists->fetchColumn()) {
                continue;
            }
            $amount = (float)$entry['amount'];
            if ($entry['party_type'] === 'customer') {
                $lines = $entry['entry_type'] === 'charge'
                    ? [
                        ['account_id' => $accounts['receivable'], 'partner_type' => 'customer', 'partner_id' => (int)$entry['party_id'], 'debit' => $amount, 'label' => $entry['description']],
                        ['account_id' => $accounts['other_income'], 'credit' => $amount, 'label' => $entry['description']],
                    ]
                    : [
                        ['account_id' => $accounts['cash'], 'debit' => $amount, 'label' => $entry['description']],
                        ['account_id' => $accounts['receivable'], 'partner_type' => 'customer', 'partner_id' => (int)$entry['party_id'], 'credit' => $amount, 'label' => $entry['description']],
                    ];
            } else {
                $lines = $entry['entry_type'] === 'charge'
                    ? [
                        ['account_id' => $accounts['operating_expense'], 'debit' => $amount, 'label' => $entry['description']],
                        ['account_id' => $accounts['payable'], 'partner_type' => 'supplier', 'partner_id' => (int)$entry['party_id'], 'credit' => $amount, 'label' => $entry['description']],
                    ]
                    : [
                        ['account_id' => $accounts['payable'], 'partner_type' => 'supplier', 'partner_id' => (int)$entry['party_id'], 'debit' => $amount, 'label' => $entry['description']],
                        ['account_id' => $accounts['cash'], 'credit' => $amount, 'label' => $entry['description']],
                    ];
            }
            postJournalEntry(
                $pdo,
                $shopId,
                date('Y-m-d', strtotime((string)$entry['created_at'])),
                'PARTY',
                'Migrated party entry #' . $entry['id'],
                $lines,
                'legacy_party',
                (int)$entry['id'],
                strtoupper((string)$entry['party_type']) . '-' . $entry['id']
            );
            $migrated++;
        }

        foreach (['customer' => ['customers', 'debt', 'receivable'], 'supplier' => ['suppliers', 'balance', 'payable']] as $partnerType => [$table, $balanceColumn, $accountKey]) {
            $parties = $pdo->prepare("SELECT id, {$balanceColumn} AS balance FROM {$table} WHERE shop_id = :shop_id");
            $parties->execute([':shop_id' => $shopId]);
            foreach ($parties->fetchAll() as $party) {
                $signedTarget = $partnerType === 'customer' ? (float)$party['balance'] : -(float)$party['balance'];
                $current = $pdo->prepare(
                    'SELECT COALESCE(SUM(jl.debit - jl.credit), 0) FROM journal_lines jl ' .
                    'JOIN accounts a ON a.id = jl.account_id AND a.shop_id = jl.shop_id ' .
                    'WHERE jl.shop_id = :shop_id AND jl.partner_type = :partner_type AND jl.partner_id = :partner_id AND a.account_type = :account_type'
                );
                $current->execute([
                    ':shop_id' => $shopId,
                    ':partner_type' => $partnerType,
                    ':partner_id' => (int)$party['id'],
                    ':account_type' => $accountKey,
                ]);
                $difference = round($signedTarget - (float)$current->fetchColumn(), 2);
                if (abs($difference) < 0.01) {
                    continue;
                }
                $amount = abs($difference);
                $isDebit = $difference > 0;
                postJournalEntry(
                    $pdo,
                    $shopId,
                    date('Y-m-d'),
                    'OPENING',
                    'Migrated opening ' . $partnerType . ' balance',
                    [
                        ['account_id' => $accounts[$accountKey], 'partner_type' => $partnerType, 'partner_id' => (int)$party['id'], 'debit' => $isDebit ? $amount : 0, 'credit' => $isDebit ? 0 : $amount, 'label' => 'Opening balance'],
                        ['account_id' => $accounts['retained_earnings'], 'debit' => $isDebit ? 0 : $amount, 'credit' => $isDebit ? $amount : 0, 'label' => 'Opening balance offset'],
                    ],
                    'legacy_' . $partnerType . '_opening',
                    (int)$party['id'],
                    strtoupper($partnerType) . '-OPEN-' . $party['id']
                );
                $migrated++;
            }
        }

        $inventoryValueQuery = $pdo->prepare('SELECT COALESCE(SUM(GREATEST(qty, 0) * cost), 0) FROM products WHERE shop_id = :shop_id');
        $inventoryValueQuery->execute([':shop_id' => $shopId]);
        $targetInventory = (float)$inventoryValueQuery->fetchColumn();
        $bookInventoryQuery = $pdo->prepare(
            'SELECT COALESCE(SUM(jl.debit - jl.credit), 0) FROM journal_lines jl ' .
            'JOIN accounts a ON a.id = jl.account_id AND a.shop_id = jl.shop_id ' .
            'WHERE jl.shop_id = :shop_id AND a.system_key = "inventory"'
        );
        $bookInventoryQuery->execute([':shop_id' => $shopId]);
        $inventoryDifference = round($targetInventory - (float)$bookInventoryQuery->fetchColumn(), 2);
        if (abs($inventoryDifference) >= 0.01) {
            $increase = $inventoryDifference > 0;
            postJournalEntry(
                $pdo,
                $shopId,
                date('Y-m-d'),
                'OPENING',
                'Migrated opening inventory valuation',
                [
                    ['account_id' => $accounts['inventory'], 'debit' => $increase ? $inventoryDifference : 0, 'credit' => $increase ? 0 : abs($inventoryDifference), 'label' => 'Inventory valuation adjustment'],
                    ['account_id' => $accounts['retained_earnings'], 'debit' => $increase ? 0 : abs($inventoryDifference), 'credit' => $increase ? $inventoryDifference : 0, 'label' => 'Opening equity adjustment'],
                ],
                'legacy_inventory_opening',
                $shopId,
                'INVENTORY-OPEN-' . $shopId
            );
            $migrated++;
        }

        $pdo->commit();
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        fwrite(STDERR, 'Accounting migration failed for shop ' . $shopId . ': ' . $exception->getMessage() . PHP_EOL);
        exit(1);
    }
}

fwrite(STDOUT, 'Accounting migration completed. ' . $migrated . ' opening balances and transactions were migrated.' . PHP_EOL);
