<?php

declare(strict_types=1);

function accountingDefaultAccounts(): array
{
    return [
        'cash' => ['1000', 'Cash in Hand', 'asset', 'cash', 'Cash'],
        'bank' => ['1010', 'Bank Account', 'asset', 'bank', 'Bank'],
        'owner_transfer' => ['1020', 'EVC Plus Transfers', 'asset', 'bank', 'Bank'],
        'receivable' => ['1100', 'Accounts Receivable', 'asset', 'receivable', 'Receivable'],
        'inventory' => ['1200', 'Inventory', 'asset', 'inventory', 'Inventory'],
        'input_tax' => ['1300', 'Input Tax Receivable', 'asset', 'tax_receivable', 'Asset'],
        'fixed_asset' => ['1500', 'Fixed Assets', 'asset', 'fixed_asset', 'Asset'],
        'payable' => ['2000', 'Accounts Payable', 'liability', 'payable', 'Payable'],
        'output_tax' => ['2100', 'Output Tax Payable', 'liability', 'tax_payable', 'Liability'],
        'capital' => ['3000', 'Owner Capital', 'equity', 'equity', 'Equity'],
        'retained_earnings' => ['3100', 'Opening Balance Equity', 'equity', 'equity', 'Equity'],
        'sales' => ['4000', 'Sales Revenue', 'income', 'revenue', 'Sales'],
        'other_income' => ['4100', 'Other Income', 'income', 'other_income', 'Income'],
        'inventory_gain' => ['4200', 'Inventory Adjustment Gain', 'income', 'other_income', 'Income'],
        'cogs' => ['5000', 'Cost of Goods Sold', 'expense', 'cost_of_sales', 'Expense'],
        'inventory_loss' => ['5100', 'Inventory Adjustment Loss', 'expense', 'expense', 'Expense'],
        'operating_expense' => ['6000', 'Operating Expenses', 'expense', 'expense', 'Expense'],
    ];
}

function ensureAccountingDefaults(PDO $pdo, int $shopId): array
{
    $accounts = [];
    foreach (accountingDefaultAccounts() as $key => [$baseCode, $name, $category, $type, $legacyType]) {
        $stmt = $pdo->prepare('SELECT id FROM accounts WHERE shop_id = :shop_id AND system_key = :system_key LIMIT 1');
        $stmt->execute([':shop_id' => $shopId, ':system_key' => $key]);
        $id = $stmt->fetchColumn();

        if ($id === false && $key === 'cash') {
            $legacy = $pdo->prepare('SELECT id FROM accounts WHERE shop_id = :shop_id AND (LOWER(type) = "cash" OR LOWER(name) = "cash in hand") ORDER BY id ASC LIMIT 1');
            $legacy->execute([':shop_id' => $shopId]);
            $id = $legacy->fetchColumn();
        }

        if ($id !== false) {
            $update = $pdo->prepare(
                'UPDATE accounts SET system_key = :system_key, account_category = :category, account_type = :account_type, is_system = 1 ' .
                'WHERE id = :id AND shop_id = :shop_id'
            );
            $update->execute([
                ':system_key' => $key,
                ':category' => $category,
                ':account_type' => $type,
                ':id' => (int)$id,
                ':shop_id' => $shopId,
            ]);
            if ($key === 'owner_transfer') {
                $rename = $pdo->prepare('UPDATE accounts SET name = :name WHERE id = :id AND shop_id = :shop_id');
                $rename->execute([':name' => $name, ':id' => (int)$id, ':shop_id' => $shopId]);
            }
            $accounts[$key] = (int)$id;
            continue;
        }

        $code = $baseCode;
        $suffix = 1;
        while (true) {
            $codeCheck = $pdo->prepare('SELECT id FROM accounts WHERE shop_id = :shop_id AND code = :code LIMIT 1');
            $codeCheck->execute([':shop_id' => $shopId, ':code' => $code]);
            if (!$codeCheck->fetchColumn()) {
                break;
            }
            $code = $baseCode . '-' . $suffix++;
        }

        $insert = $pdo->prepare(
            'INSERT INTO accounts (shop_id, code, name, type, account_category, account_type, system_key, opening_balance, is_system) ' .
            'VALUES (:shop_id, :code, :name, :legacy_type, :category, :account_type, :system_key, 0, 1)'
        );
        $insert->execute([
            ':shop_id' => $shopId,
            ':code' => $code,
            ':name' => $name,
            ':legacy_type' => $legacyType,
            ':category' => $category,
            ':account_type' => $type,
            ':system_key' => $key,
        ]);
        $accounts[$key] = (int)$pdo->lastInsertId();
    }

    return $accounts;
}

function postJournalEntry(
    PDO $pdo,
    int $shopId,
    string $entryDate,
    string $journalType,
    string $description,
    array $lines,
    ?string $sourceType = null,
    ?int $sourceId = null,
    ?string $reference = null
): int {
    if (!$pdo->inTransaction()) {
        throw new LogicException('Journal entries must be posted inside a database transaction');
    }
    if (count($lines) < 2) {
        throw new InvalidArgumentException('A journal entry must contain at least two lines');
    }
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $entryDate) || !checkdate((int)substr($entryDate, 5, 2), (int)substr($entryDate, 8, 2), (int)substr($entryDate, 0, 4))) {
        throw new InvalidArgumentException('Journal entry date must be a valid calendar date');
    }

    $debitTotal = 0.0;
    $creditTotal = 0.0;
    $accountCheck = $pdo->prepare('SELECT id FROM accounts WHERE id = :account_id AND shop_id = :shop_id LIMIT 1');
    foreach ($lines as $index => $line) {
        $debit = round((float)($line['debit'] ?? 0), 2);
        $credit = round((float)($line['credit'] ?? 0), 2);
        if ((int)($line['account_id'] ?? 0) <= 0 || $debit < 0 || $credit < 0 || ($debit > 0 && $credit > 0) || ($debit === 0.0 && $credit === 0.0)) {
            throw new InvalidArgumentException('Journal line ' . ($index + 1) . ' requires a valid account and either a debit or a credit amount (account ' . (int)($line['account_id'] ?? 0) . ', debit ' . $debit . ', credit ' . $credit . ')');
        }
        $accountCheck->execute([':account_id' => (int)$line['account_id'], ':shop_id' => $shopId]);
        if (!$accountCheck->fetchColumn()) {
            throw new InvalidArgumentException('Every journal account must belong to the selected shop');
        }
        $debitTotal += $debit;
        $creditTotal += $credit;
    }

    if (abs(round($debitTotal - $creditTotal, 2)) >= 0.01) {
        throw new InvalidArgumentException('Journal entry debits and credits must balance');
    }

    $existing = $pdo->prepare('SELECT id FROM journal_entries WHERE shop_id = :shop_id AND source_type = :source_type AND source_id = :source_id LIMIT 1');
    $existing->execute([':shop_id' => $shopId, ':source_type' => $sourceType, ':source_id' => $sourceId]);
    if ($existing->fetchColumn()) {
        throw new RuntimeException('This transaction has already been posted to the general ledger');
    }

    $header = $pdo->prepare(
        'INSERT INTO journal_entries (shop_id, journal_type, entry_date, reference, description, source_type, source_id) ' .
        'VALUES (:shop_id, :journal_type, :entry_date, :reference, :description, :source_type, :source_id)'
    );
    $header->execute([
        ':shop_id' => $shopId,
        ':journal_type' => $journalType,
        ':entry_date' => $entryDate,
        ':reference' => $reference,
        ':description' => $description,
        ':source_type' => $sourceType,
        ':source_id' => $sourceId,
    ]);
    $journalId = (int)$pdo->lastInsertId();
    $lineInsert = $pdo->prepare(
        'INSERT INTO journal_lines (journal_entry_id, shop_id, account_id, partner_type, partner_id, label, debit, credit, tax_id) ' .
        'VALUES (:journal_entry_id, :shop_id, :account_id, :partner_type, :partner_id, :label, :debit, :credit, :tax_id)'
    );

    foreach ($lines as $line) {
        $lineInsert->execute([
            ':journal_entry_id' => $journalId,
            ':shop_id' => $shopId,
            ':account_id' => (int)$line['account_id'],
            ':partner_type' => $line['partner_type'] ?? null,
            ':partner_id' => isset($line['partner_id']) ? (int)$line['partner_id'] : null,
            ':label' => trim((string)($line['label'] ?? $description)),
            ':debit' => round((float)($line['debit'] ?? 0), 2),
            ':credit' => round((float)($line['credit'] ?? 0), 2),
            ':tax_id' => isset($line['tax_id']) ? (int)$line['tax_id'] : null,
        ]);
    }

    foreach (['customer', 'supplier'] as $partnerType) {
        $partnerIds = [];
        foreach ($lines as $line) {
            if (($line['partner_type'] ?? null) === $partnerType && !empty($line['partner_id'])) {
                $partnerIds[(int)$line['partner_id']] = true;
            }
        }
        foreach (array_keys($partnerIds) as $partnerId) {
            reconcilePartnerJournalLines($pdo, $shopId, $partnerType, $partnerId);
        }
    }

    return $journalId;
}

function reconcilePartnerJournalLines(PDO $pdo, int $shopId, string $partnerType, int $partnerId): void
{
    $linesQuery = $pdo->prepare(
        'SELECT jl.id, jl.debit, jl.credit, ' .
        'COALESCE((SELECT SUM(jr.amount) FROM journal_reconciliations jr WHERE jr.debit_line_id = jl.id), 0) AS reconciled_debit, ' .
        'COALESCE((SELECT SUM(jr.amount) FROM journal_reconciliations jr WHERE jr.credit_line_id = jl.id), 0) AS reconciled_credit ' .
        'FROM journal_lines jl JOIN accounts a ON a.id = jl.account_id AND a.shop_id = jl.shop_id ' .
        'WHERE jl.shop_id = :shop_id AND jl.partner_type = :partner_type AND jl.partner_id = :partner_id ' .
        'AND ((:customer_type = "customer" AND a.account_type = "receivable") OR (:supplier_type = "supplier" AND a.account_type = "payable")) ' .
        'ORDER BY jl.id ASC'
    );
    $linesQuery->execute([
        ':shop_id' => $shopId,
        ':partner_type' => $partnerType,
        ':partner_id' => $partnerId,
        ':customer_type' => $partnerType,
        ':supplier_type' => $partnerType,
    ]);
    $debits = [];
    $credits = [];
    foreach ($linesQuery->fetchAll() as $line) {
        $debitRemaining = round((float)$line['debit'] - (float)$line['reconciled_debit'], 2);
        $creditRemaining = round((float)$line['credit'] - (float)$line['reconciled_credit'], 2);
        if ($debitRemaining > 0) {
            $debits[] = ['id' => (int)$line['id'], 'remaining' => $debitRemaining];
        }
        if ($creditRemaining > 0) {
            $credits[] = ['id' => (int)$line['id'], 'remaining' => $creditRemaining];
        }
    }

    $insert = $pdo->prepare('INSERT INTO journal_reconciliations (shop_id, debit_line_id, credit_line_id, amount) VALUES (:shop_id, :debit_line_id, :credit_line_id, :amount)');
    $debitIndex = 0;
    $creditIndex = 0;
    while (isset($debits[$debitIndex], $credits[$creditIndex])) {
        $amount = min($debits[$debitIndex]['remaining'], $credits[$creditIndex]['remaining']);
        $insert->execute([
            ':shop_id' => $shopId,
            ':debit_line_id' => $debits[$debitIndex]['id'],
            ':credit_line_id' => $credits[$creditIndex]['id'],
            ':amount' => $amount,
        ]);
        $debits[$debitIndex]['remaining'] = round($debits[$debitIndex]['remaining'] - $amount, 2);
        $credits[$creditIndex]['remaining'] = round($credits[$creditIndex]['remaining'] - $amount, 2);
        if ($debits[$debitIndex]['remaining'] <= 0) {
            $debitIndex++;
        }
        if ($credits[$creditIndex]['remaining'] <= 0) {
            $creditIndex++;
        }
    }
}

function postOperationalJournal(PDO $pdo, int $shopId, string $sourceType, int $sourceId, string $date, string $description, array $lines): int
{
    $accounts = ensureAccountingDefaults($pdo, $shopId);
    $mapping = [];
    foreach (accountingDefaultAccounts() as $key => $_) {
        $mapping[$key] = $accounts[$key];
    }
    $normalized = [];
    foreach ($lines as $line) {
        if (isset($line['account_key'])) {
            $line['account_id'] = $mapping[$line['account_key']] ?? 0;
            unset($line['account_key']);
        }
        $normalized[] = $line;
    }

    return postJournalEntry($pdo, $shopId, $date, strtoupper($sourceType), $description, $normalized, $sourceType, $sourceId, strtoupper($sourceType) . '-' . $sourceId);
}

function getTaxForTransaction(PDO $pdo, int $shopId, int $taxId, string $usageType): ?array
{
    if ($taxId <= 0) {
        return null;
    }

    $accountColumn = $usageType === 'sales' ? 'sales_account_id' : 'purchases_account_id';
    $query = $pdo->prepare(
        'SELECT id, name, rate, ' . $accountColumn . ' AS account_id, usage_type ' .
        'FROM taxes WHERE id = :id AND shop_id = :shop_id AND is_active = 1 ' .
        'AND (usage_type = :usage_type OR usage_type = "both") LIMIT 1'
    );
    $query->execute([':id' => $taxId, ':shop_id' => $shopId, ':usage_type' => $usageType]);
    $tax = $query->fetch();
    if (!$tax || !$tax['account_id']) {
        throw new InvalidArgumentException('The selected tax is not configured for this transaction type');
    }

    $tax['rate'] = (float)$tax['rate'];
    $tax['account_id'] = (int)$tax['account_id'];
    return $tax;
}

function paymentAccountKey(string $paymentMethod): string
{
    if (strcasecmp($paymentMethod, 'Client No') === 0 || strcasecmp($paymentMethod, 'EVC Plus') === 0) {
        return 'owner_transfer';
    }

    return strcasecmp($paymentMethod, 'Cash') === 0 ? 'cash' : 'bank';
}

function accountingReport(PDO $pdo, int $shopId, string $report, string $fromDate, string $toDate, string $asOfDate, int $accountId = 0): array
{
    $reportTitles = [
        'trial_balance' => 'Trial Balance',
        'general_ledger' => 'General Ledger',
        'profit_loss' => 'Profit and Loss',
        'balance_sheet' => 'Balance Sheet',
        'cash_flow' => 'Cash Flow Statement',
        'aged_receivables' => 'Aged Receivables',
        'aged_payables' => 'Aged Payables',
        'sales_purchases_expenses' => 'Sales, Purchases and Expenses',
        'inventory_valuation' => 'Inventory Valuation',
        'tax' => 'Tax Summary',
    ];
    if (!isset($reportTitles[$report])) {
        throw new InvalidArgumentException('Choose a supported accounting report');
    }

    $balanceQuery = $pdo->prepare(
        'SELECT a.id, a.code, a.name, a.account_category, a.account_type, a.opening_balance, ' .
        'a.opening_balance + COALESCE((SELECT SUM(jl.debit - jl.credit) FROM journal_lines jl ' .
        'JOIN journal_entries je ON je.id = jl.journal_entry_id WHERE jl.account_id = a.id AND jl.shop_id = a.shop_id AND je.entry_date <= :as_of_date), 0) + ' .
        'COALESCE((SELECT SUM(CASE WHEN ae.entry_type = "debit" THEN ae.amount ELSE -ae.amount END) FROM account_entries ae ' .
        'WHERE ae.account_id = a.id AND ae.shop_id = a.shop_id AND ae.migrated_journal_id IS NULL AND DATE(ae.created_at) <= :legacy_as_of_date), 0) AS balance ' .
        'FROM accounts a WHERE a.shop_id = :shop_id ORDER BY a.code ASC'
    );
    $balanceQuery->execute([':as_of_date' => $asOfDate, ':legacy_as_of_date' => $asOfDate, ':shop_id' => $shopId]);
    $balances = $balanceQuery->fetchAll();

    if ($report === 'trial_balance') {
        $rows = [];
        $debits = 0.0;
        $credits = 0.0;
        foreach ($balances as $account) {
            $balance = (float)$account['balance'];
            $debit = max($balance, 0);
            $credit = max(-$balance, 0);
            $debits += $debit;
            $credits += $credit;
            $rows[] = [$account['code'], $account['name'], $account['account_category'], $account['account_type'], $debit, $credit];
        }
        return ['title' => $reportTitles[$report], 'columns' => ['Code', 'Account', 'Class', 'Type', 'Debit', 'Credit'], 'rows' => $rows, 'totals' => ['Debit' => $debits, 'Credit' => $credits], 'period' => ['from' => $fromDate, 'to' => $asOfDate]];
    }

    if ($report === 'profit_loss') {
        $periodQuery = $pdo->prepare(
            'SELECT a.id, COALESCE(SUM(jl.debit - jl.credit), 0) AS balance ' .
            'FROM accounts a LEFT JOIN journal_lines jl ON jl.account_id = a.id AND jl.shop_id = a.shop_id ' .
            'LEFT JOIN journal_entries je ON je.id = jl.journal_entry_id AND je.entry_date BETWEEN :from_date AND :to_date ' .
            'WHERE a.shop_id = :shop_id AND (jl.id IS NULL OR je.id IS NOT NULL) GROUP BY a.id'
        );
        $periodQuery->execute([':from_date' => $fromDate, ':to_date' => $toDate, ':shop_id' => $shopId]);
        $periodBalances = [];
        foreach ($periodQuery->fetchAll() as $periodAccount) {
            $periodBalances[(int)$periodAccount['id']] = (float)$periodAccount['balance'];
        }
        $legacyPeriodQuery = $pdo->prepare(
            'SELECT account_id, SUM(CASE WHEN entry_type = "debit" THEN amount ELSE -amount END) AS balance ' .
            'FROM account_entries WHERE shop_id = :shop_id AND migrated_journal_id IS NULL ' .
            'AND DATE(created_at) BETWEEN :from_date AND :to_date GROUP BY account_id'
        );
        $legacyPeriodQuery->execute([':shop_id' => $shopId, ':from_date' => $fromDate, ':to_date' => $toDate]);
        foreach ($legacyPeriodQuery->fetchAll() as $periodAccount) {
            $id = (int)$periodAccount['account_id'];
            $periodBalances[$id] = ($periodBalances[$id] ?? 0) + (float)$periodAccount['balance'];
        }
        $rows = [];
        $income = 0.0;
        $expenses = 0.0;
        foreach ($balances as $account) {
            if (!in_array($account['account_category'], ['income', 'expense'], true)) {
                continue;
            }
            $balance = $periodBalances[(int)$account['id']] ?? 0.0;
            $amount = $account['account_category'] === 'income' ? -$balance : $balance;
            if ($account['account_category'] === 'income') {
                $income += $amount;
            } else {
                $expenses += $amount;
            }
            $rows[] = [$account['code'], $account['name'], $account['account_category'], $amount];
        }
        $rows[] = ['', 'Net Profit / (Loss)', 'result', $income - $expenses];
        return ['title' => $reportTitles[$report], 'columns' => ['Code', 'Account', 'Class', 'Amount'], 'rows' => $rows, 'totals' => ['Income' => $income, 'Expenses' => $expenses, 'Net profit' => $income - $expenses], 'period' => ['from' => $fromDate, 'to' => $asOfDate]];
    }

    if ($report === 'balance_sheet') {
        $rows = [];
        $assets = 0.0;
        $liabilities = 0.0;
        $equity = 0.0;
        $currentEarnings = 0.0;
        foreach ($balances as $account) {
            $balance = (float)$account['balance'];
            $category = $account['account_category'];
            if ($category === 'asset') {
                $amount = $balance;
                $assets += $amount;
            } elseif ($category === 'liability') {
                $amount = -$balance;
                $liabilities += $amount;
            } elseif ($category === 'equity') {
                $amount = -$balance;
                $equity += $amount;
            } else {
                $currentEarnings += -$balance;
                continue;
            }
            $rows[] = [$account['code'], $account['name'], $category, $amount];
        }
        $rows[] = ['', 'Current Earnings', 'equity', $currentEarnings];
        $rows[] = ['', 'Total Assets', 'total', $assets];
        $rows[] = ['', 'Total Liabilities and Equity', 'total', $liabilities + $equity + $currentEarnings];
        return ['title' => $reportTitles[$report], 'columns' => ['Code', 'Account', 'Class', 'Balance'], 'rows' => $rows, 'totals' => ['Assets' => $assets, 'Liabilities' => $liabilities, 'Equity' => $equity + $currentEarnings], 'period' => ['as_of' => $asOfDate]];
    }

    if ($report === 'general_ledger') {
        $opening = 0.0;
        $entries = [];
        $runningByAccount = [];
        $parameters = [':shop_id' => $shopId, ':to_date' => $toDate];
        $filter = '';
        if ($accountId > 0) {
            $filter = ' AND jl.account_id = :account_id';
            $parameters[':account_id'] = $accountId;
            $openingQuery = $pdo->prepare(
                'SELECT a.opening_balance + COALESCE((SELECT SUM(jl.debit - jl.credit) FROM journal_lines jl ' .
                'JOIN journal_entries je ON je.id = jl.journal_entry_id ' .
                'WHERE jl.account_id = a.id AND jl.shop_id = a.shop_id AND je.entry_date < :from_date), 0) ' .
                'FROM accounts a WHERE a.id = :account_id AND a.shop_id = :shop_id'
            );
            $openingQuery->execute([':from_date' => $fromDate, ':account_id' => $accountId, ':shop_id' => $shopId]);
            $opening = (float)($openingQuery->fetchColumn() ?: 0);
            $runningByAccount[$accountId] = $opening;
        } else {
            $openingQuery = $pdo->prepare(
                'SELECT a.id, a.opening_balance + COALESCE(SUM(CASE WHEN je.entry_date < :from_date THEN jl.debit - jl.credit ELSE 0 END), 0) AS balance ' .
                'FROM accounts a LEFT JOIN journal_lines jl ON jl.account_id = a.id AND jl.shop_id = a.shop_id ' .
                'LEFT JOIN journal_entries je ON je.id = jl.journal_entry_id ' .
                'WHERE a.shop_id = :shop_id GROUP BY a.id'
            );
            $openingQuery->execute([':from_date' => $fromDate, ':shop_id' => $shopId]);
            foreach ($openingQuery->fetchAll() as $accountBalance) {
                $runningByAccount[(int)$accountBalance['id']] = (float)$accountBalance['balance'];
            }
            $opening = array_sum($runningByAccount);
        }
        $query = $pdo->prepare(
            'SELECT je.entry_date, je.journal_type, je.reference, je.description, a.code, a.name, jl.label, jl.debit, jl.credit, jl.account_id ' .
            'FROM journal_lines jl JOIN journal_entries je ON je.id = jl.journal_entry_id ' .
            'JOIN accounts a ON a.id = jl.account_id AND a.shop_id = jl.shop_id ' .
            'WHERE jl.shop_id = :shop_id AND je.entry_date BETWEEN :from_date AND :to_date' . $filter .
            ' ORDER BY je.entry_date ASC, je.id ASC, jl.id ASC LIMIT 10000'
        );
        $parameters[':from_date'] = $fromDate;
        $query->execute($parameters);
        foreach ($query->fetchAll() as $line) {
            $lineAccountId = (int)$line['account_id'];
            $runningByAccount[$lineAccountId] = ($runningByAccount[$lineAccountId] ?? 0) + (float)$line['debit'] - (float)$line['credit'];
            $entries[] = [$line['entry_date'], $line['journal_type'], $line['reference'], $line['code'] . ' ' . $line['name'], $line['label'] ?: $line['description'], (float)$line['debit'], (float)$line['credit'], $runningByAccount[$lineAccountId]];
        }
        return ['title' => $reportTitles[$report], 'columns' => ['Date', 'Journal', 'Reference', 'Account', 'Description', 'Debit', 'Credit', 'Running Balance'], 'rows' => $entries, 'totals' => ['Opening balance' => $opening, 'Closing balance' => array_sum($runningByAccount)], 'period' => ['from' => $fromDate, 'to' => $toDate]];
    }

    if ($report === 'aged_receivables' || $report === 'aged_payables') {
        $partnerType = $report === 'aged_receivables' ? 'customer' : 'supplier';
        $accountType = $partnerType === 'customer' ? 'receivable' : 'payable';
        $partnerTable = $partnerType === 'customer' ? 'customers' : 'suppliers';
        $partnerBalanceColumn = $partnerType === 'customer' ? 'debt' : 'balance';
        $targetSide = $partnerType === 'customer' ? 'jl.debit' : 'jl.credit';
        $settledSide = $partnerType === 'customer' ? 'settled.credit' : 'settled.debit';
        $query = $pdo->prepare(
            'SELECT jl.id, je.entry_date, p.id AS partner_id, p.name AS partner_name, jl.label, jl.debit, jl.credit, ' .
            'COALESCE((SELECT SUM(jr.amount) FROM journal_reconciliations jr ' .
            'JOIN journal_lines settled ON settled.id = ' . ($partnerType === 'customer' ? 'jr.credit_line_id' : 'jr.debit_line_id') . ' ' .
            'JOIN journal_entries settle_je ON settle_je.id = settled.journal_entry_id ' .
            'WHERE jr.' . ($partnerType === 'customer' ? 'debit_line_id' : 'credit_line_id') . ' = jl.id AND settle_je.entry_date <= :settlement_date), 0) AS settled_amount ' .
            'FROM journal_lines jl JOIN journal_entries je ON je.id = jl.journal_entry_id ' .
            'JOIN accounts a ON a.id = jl.account_id AND a.shop_id = jl.shop_id ' .
            'JOIN ' . $partnerTable . ' p ON p.id = jl.partner_id AND p.shop_id = jl.shop_id ' .
            'WHERE jl.shop_id = :shop_id AND jl.partner_type = :partner_type AND a.account_type = :account_type ' .
            'AND je.entry_date <= :as_of_date AND ' . $targetSide . ' > 0 ORDER BY je.entry_date ASC, jl.id ASC'
        );
        $query->execute([
            ':settlement_date' => $asOfDate,
            ':shop_id' => $shopId,
            ':partner_type' => $partnerType,
            ':account_type' => $accountType,
            ':as_of_date' => $asOfDate,
        ]);
        $aged = [];
        foreach ($query->fetchAll() as $line) {
            $gross = $partnerType === 'customer' ? (float)$line['debit'] : (float)$line['credit'];
            $outstanding = max(0, round($gross - (float)$line['settled_amount'], 2));
            if ($outstanding <= 0) {
                continue;
            }
            $age = max(0, (int)((strtotime($asOfDate) - strtotime($line['entry_date'])) / 86400));
            $bucket = $age <= 30 ? '0-30 days' : ($age <= 60 ? '31-60 days' : ($age <= 90 ? '61-90 days' : 'Over 90 days'));
            $partnerId = (int)$line['partner_id'];
            if (!isset($aged[$partnerId])) {
                $aged[$partnerId] = [$line['partner_name'], 0.0, 0.0, 0.0, 0.0];
            }
            $columnIndex = match ($bucket) {
                '0-30 days' => 1,
                '31-60 days' => 2,
                '61-90 days' => 3,
                default => 4,
            };
            $aged[$partnerId][$columnIndex] += $outstanding;
        }
        $rows = [];
        foreach ($aged as [$name, $current, $days31, $days61, $over90]) {
            $rows[] = [$name, $current, $days31, $days61, $over90, $current + $days31 + $days61 + $over90];
        }
        return ['title' => $reportTitles[$report], 'columns' => ['Customer / Supplier', '0-30 days', '31-60 days', '61-90 days', 'Over 90 days', 'Total'], 'rows' => $rows, 'totals' => ['Outstanding' => array_sum(array_map(static fn(array $row): float => (float)$row[5], $rows)), 'Unallocated opening balance' => 0], 'period' => ['as_of' => $asOfDate]];
    }

    if ($report === 'sales_purchases_expenses') {
        $rows = [];
        $queries = [
            ['SELECT COALESCE(sale_date, DATE(created_at)) AS event_date, COALESCE(invoice_no, CONCAT("SALE-", id)) AS reference, "Sale" AS kind, payment_method AS party, "Sales" AS account, total AS amount FROM sales WHERE shop_id = :shop_id AND COALESCE(sale_date, DATE(created_at)) BETWEEN :from_date AND :to_date', 'sales'],
            ['SELECT p.purchased_at AS event_date, CONCAT("PUR-", p.id) AS reference, "Purchase" AS kind, COALESCE(s.name, "-") AS party, pr.name AS account, p.total AS amount FROM purchases p JOIN products pr ON pr.id = p.product_id AND pr.shop_id = p.shop_id LEFT JOIN suppliers s ON s.id = p.supplier_id AND s.shop_id = p.shop_id WHERE p.shop_id = :shop_id AND DATE(p.purchased_at) BETWEEN :from_date AND :to_date', 'purchases'],
            ['SELECT created_at AS event_date, CONCAT("EXP-", id) AS reference, "Expense" AS kind, category AS party, description AS account, amount AS amount FROM expenses WHERE shop_id = :shop_id AND DATE(created_at) BETWEEN :from_date AND :to_date', 'expenses'],
        ];
        foreach ($queries as [$sql]) {
            $query = $pdo->prepare($sql . ' ORDER BY event_date DESC LIMIT 5000');
            $query->execute([':shop_id' => $shopId, ':from_date' => $fromDate, ':to_date' => $toDate]);
            foreach ($query->fetchAll() as $row) {
                $rows[] = [$row['event_date'], $row['reference'], $row['kind'], $row['party'], $row['account'], (float)$row['amount']];
            }
        }
        usort($rows, static fn(array $first, array $second): int => strcmp((string)$second[0], (string)$first[0]));
        return ['title' => $reportTitles[$report], 'columns' => ['Date', 'Reference', 'Type', 'Party / Payment', 'Description', 'Amount'], 'rows' => $rows, 'totals' => ['Transactions' => count($rows), 'Amount' => array_sum(array_map(static fn(array $row): float => (float)$row[5], $rows))], 'period' => ['from' => $fromDate, 'to' => $toDate]];
    }

    if ($report === 'inventory_valuation') {
        $query = $pdo->prepare('SELECT barcode, name, category, qty, cost, GREATEST(qty, 0) * cost AS value FROM products WHERE shop_id = :shop_id ORDER BY category, name');
        $query->execute([':shop_id' => $shopId]);
        $rows = [];
        $value = 0.0;
        $units = 0;
        foreach ($query->fetchAll() as $product) {
            $productValue = (float)$product['value'];
            $value += $productValue;
            $units += (int)$product['qty'];
            $rows[] = [$product['barcode'], $product['name'], $product['category'], (int)$product['qty'], (float)$product['cost'], $productValue];
        }
        return ['title' => $reportTitles[$report], 'columns' => ['Barcode', 'Product', 'Category', 'Quantity', 'Unit Cost', 'Value at Cost'], 'rows' => $rows, 'totals' => ['Units' => $units, 'Inventory value' => $value], 'period' => ['as_of' => date('Y-m-d')], 'note' => 'Inventory valuation uses current product quantities and unit costs; it is not a historical valuation.'];
    }

    if ($report === 'tax') {
        $query = $pdo->prepare(
            'SELECT t.name, t.rate, t.usage_type, ' .
            'COALESCE(SUM(CASE WHEN je.id IS NOT NULL AND a.account_type = "tax_payable" THEN jl.credit - jl.debit ELSE 0 END), 0) AS sales_tax, ' .
            'COALESCE(SUM(CASE WHEN je.id IS NOT NULL AND a.account_type = "tax_receivable" THEN jl.debit - jl.credit ELSE 0 END), 0) AS purchase_tax ' .
            'FROM taxes t LEFT JOIN journal_lines jl ON jl.tax_id = t.id AND jl.shop_id = t.shop_id ' .
            'LEFT JOIN accounts a ON a.id = jl.account_id AND a.shop_id = jl.shop_id ' .
            'LEFT JOIN journal_entries je ON je.id = jl.journal_entry_id AND je.entry_date BETWEEN :from_date AND :to_date ' .
            'WHERE t.shop_id = :shop_id GROUP BY t.id ORDER BY t.name'
        );
        $query->execute([':from_date' => $fromDate, ':to_date' => $toDate, ':shop_id' => $shopId]);
        $rows = array_map(static fn(array $row): array => [$row['name'], (float)$row['rate'], $row['usage_type'], (float)$row['sales_tax'], (float)$row['purchase_tax']], $query->fetchAll());
        return ['title' => $reportTitles[$report], 'columns' => ['Tax', 'Rate %', 'Usage', 'Sales Tax', 'Purchase Tax'], 'rows' => $rows, 'totals' => ['Sales tax' => array_sum(array_map(static fn(array $row): float => (float)$row[3], $rows)), 'Purchase tax' => array_sum(array_map(static fn(array $row): float => (float)$row[4], $rows))], 'period' => ['from' => $fromDate, 'to' => $toDate], 'note' => $rows === [] ? 'No taxes are configured. Create tax rates in Accounting and assign them to products or transactions.' : null];
    }

    if ($report === 'cash_flow') {
        $query = $pdo->prepare(
            'SELECT je.entry_date, cash.code, cash.name, ' .
            '(cash_line.debit - cash_line.credit) * (counter_line.debit + counter_line.credit) / NULLIF((' .
            'SELECT SUM(other_line.debit + other_line.credit) FROM journal_lines other_line ' .
            'WHERE other_line.journal_entry_id = je.id AND other_line.id <> cash_line.id), 0) AS cash_change, ' .
            'counter.account_category AS counter_category, counter.account_type AS counter_type ' .
            'FROM journal_lines cash_line JOIN journal_entries je ON je.id = cash_line.journal_entry_id ' .
            'JOIN accounts cash ON cash.id = cash_line.account_id AND cash.shop_id = cash_line.shop_id ' .
            'JOIN journal_lines counter_line ON counter_line.journal_entry_id = je.id AND counter_line.id <> cash_line.id ' .
            'JOIN accounts counter ON counter.id = counter_line.account_id AND counter.shop_id = counter_line.shop_id ' .
            'WHERE cash_line.shop_id = :shop_id AND cash.account_type IN ("cash", "bank") AND je.entry_date BETWEEN :from_date AND :to_date'
        );
        $query->execute([':shop_id' => $shopId, ':from_date' => $fromDate, ':to_date' => $toDate]);
        $totals = ['Operating' => 0.0, 'Investing' => 0.0, 'Financing' => 0.0];
        foreach ($query->fetchAll() as $line) {
            if (in_array($line['counter_type'], ['fixed_asset'], true)) {
                $section = 'Investing';
            } elseif (in_array($line['counter_category'], ['equity'], true) || ($line['counter_category'] === 'liability' && !in_array($line['counter_type'], ['payable', 'current_liability', 'tax_payable'], true))) {
                $section = 'Financing';
            } else {
                $section = 'Operating';
            }
            $totals[$section] += (float)$line['cash_change'];
        }
        $rows = array_map(static fn(string $section, float $amount): array => [$section, $amount], array_keys($totals), array_values($totals));
        $rows[] = ['Net Change in Cash', array_sum($totals)];
        return ['title' => $reportTitles[$report], 'columns' => ['Activity', 'Cash In / (Out)'], 'rows' => $rows, 'totals' => $totals + ['Net change' => array_sum($totals)], 'period' => ['from' => $fromDate, 'to' => $toDate], 'note' => 'Cash flow is classified from the account categories on each journal entry.'];
    }

    return ['title' => $reportTitles[$report], 'columns' => [], 'rows' => [], 'totals' => [], 'period' => []];
}
