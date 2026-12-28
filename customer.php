<?php

declare(strict_types=1);

$shopId = filter_var($_GET['shop'] ?? null, FILTER_VALIDATE_INT);
$shopId = is_int($shopId) && $shopId > 0 ? $shopId : 0;
$view = trim((string)($_GET['view'] ?? 'account'));
$allowedViews = ['account', 'login', 'register', 'forgot', 'reset', 'orders', 'order', 'profile', 'addresses'];
if (!in_array($view, $allowedViews, true)) {
    $view = 'account';
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="referrer" content="same-origin">
    <title>Customer account | Xisaabiye</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root { --account-brand:#245e58; --account-ink:#202923; --account-muted:#717b73; --account-line:#e7ebe5; --account-paper:#fbfcfa; }
        * { box-sizing:border-box; }
        body { margin:0; color:var(--account-ink); background:var(--account-paper); font:14px "DM Sans",sans-serif; }
        a { color:var(--account-brand); }
        .account-topbar { min-height:72px; padding:14px clamp(18px,5vw,76px); display:flex; align-items:center; justify-content:space-between; gap:16px; border-bottom:1px solid var(--account-line); background:#fff; }
        .account-brand { color:var(--account-ink); text-decoration:none; display:flex; gap:12px; align-items:center; font-weight:700; }
        .account-brand-icon { width:42px; height:42px; display:grid; place-items:center; border-radius:14px; color:#fff; background:var(--account-brand); font-size:19px; }
        .account-brand small { display:block; color:var(--account-muted); font-weight:500; font-size:11px; }
        .account-topbar-actions { display:flex; align-items:center; gap:10px; }
        .account-topbar-actions a,.account-topbar-actions button { min-height:38px; border:1px solid var(--account-line); border-radius:8px; padding:8px 13px; background:#fff; color:var(--account-ink); text-decoration:none; font-size:12px; font-weight:700; }
        .account-topbar-actions a:hover,.account-topbar-actions button:hover { border-color:var(--account-brand); color:var(--account-brand); }
        .account-main { width:min(1100px,100%); min-height:calc(100vh - 130px); margin:0 auto; padding:44px 24px 70px; }
        .account-auth-layout { width:min(900px,100%); margin:25px auto; display:grid; grid-template-columns: .9fr 1.1fr; overflow:hidden; border:1px solid var(--account-line); border-radius:18px; background:#fff; box-shadow:0 20px 60px #2533290b; }
        .account-story { padding:42px 38px; display:flex; flex-direction:column; justify-content:space-between; color:#fff; background:linear-gradient(145deg,#244f45,#367369); }
        .account-story h1 { margin:22px 0 12px; font:600 32px/1.15 "Playfair Display",Georgia,serif; }
        .account-story p { color:#e0eee8; font-size:13px; line-height:1.75; }
        .account-story .bi { font-size:22px; }
        .account-story-note { margin-top:35px; color:#d5e8df; font-size:11px; }
        .account-form-panel { padding:38px; }
        .account-form-panel h2,.account-page-title { margin:0 0 8px; font:600 27px "Playfair Display",Georgia,serif; }
        .account-subtitle { margin:0 0 24px; color:var(--account-muted); font-size:12px; line-height:1.65; }
        .account-form { display:grid; gap:15px; }
        .account-form label,.account-field-label { display:grid; gap:6px; color:#39443c; font-size:11px; font-weight:700; }
        .account-input { width:100%; min-height:44px; padding:10px 12px; border:1px solid #dfe5de; border-radius:8px; outline:0; color:var(--account-ink); background:#fff; font:13px "DM Sans",sans-serif; }
        .account-input:focus { border-color:var(--account-brand); box-shadow:0 0 0 3px #245e581a; }
        textarea.account-input { min-height:82px; resize:vertical; }
        .account-primary,.account-secondary,.account-danger { min-height:42px; border:0; border-radius:8px; padding:10px 16px; font-size:12px; font-weight:700; }
        .account-primary { color:#fff; background:var(--account-brand); }
        .account-primary:hover { color:#fff; background:#194a44; }
        .account-secondary { border:1px solid var(--account-line); color:var(--account-ink); background:#fff; }
        .account-danger { border:1px solid #f3d9d7; color:#a4352e; background:#fff; }
        .account-form-links { display:flex; justify-content:space-between; gap:12px; flex-wrap:wrap; margin-top:4px; font-size:11px; }
        .account-alert { min-height:0; color:#a4352e; font-size:12px; }
        .account-alert.success { color:#26734c; }
        .account-shell { display:grid; grid-template-columns:230px minmax(0,1fr); gap:28px; align-items:start; }
        .account-sidebar { padding:15px; border:1px solid var(--account-line); border-radius:12px; background:#fff; }
        .account-sidebar-profile { padding:6px 6px 16px; border-bottom:1px solid var(--account-line); margin-bottom:9px; }
        .account-avatar { width:42px; height:42px; display:grid; place-items:center; margin-bottom:10px; border-radius:50%; color:#fff; background:var(--account-brand); font-size:17px; font-weight:700; }
        .account-sidebar-profile strong { display:block; font-size:13px; }
        .account-sidebar-profile small { color:var(--account-muted); font-size:10px; }
        .account-sidebar nav { display:grid; gap:3px; }
        .account-sidebar nav a { padding:10px; border-radius:7px; color:#4c574f; text-decoration:none; font-size:12px; font-weight:600; }
        .account-sidebar nav a:hover,.account-sidebar nav a.active { color:var(--account-brand); background:#edf5f0; }
        .account-sidebar { min-width:0; }
        .account-content { min-width:0; }
        .account-content-header { display:flex; justify-content:space-between; align-items:flex-start; gap:15px; margin-bottom:20px; }
        .account-content-header p { margin:0; color:var(--account-muted); font-size:12px; overflow-wrap:anywhere; }
        .account-card { margin-bottom:17px; padding:20px; border:1px solid var(--account-line); border-radius:12px; background:#fff; }
        .account-card h3 { margin:0 0 14px; font-size:14px; font-weight:700; }
        .account-stats { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:11px; margin-bottom:17px; }
        .account-stat { padding:15px; border:1px solid var(--account-line); border-radius:10px; background:#fff; }
        .account-stat span { display:block; margin-bottom:7px; color:var(--account-muted); font-size:10px; }
        .account-stat strong { font-size:21px; }
        .account-order { padding:14px 0; border-top:1px solid var(--account-line); }
        .account-order:first-child { border-top:0; }
        .account-order-heading { display:flex; justify-content:space-between; gap:12px; align-items:center; min-width:0; flex-wrap:wrap; }
        .account-order-code { min-width:0; overflow-wrap:anywhere; color:var(--account-ink); font-size:12px; font-weight:700; text-decoration:none; }
        .account-order-meta { margin-top:6px; color:var(--account-muted); font-size:10px; }
        .account-status { display:inline-flex; padding:5px 8px; border-radius:999px; color:#59655c; background:#eff2ed; font-size:10px; font-weight:700; text-transform:capitalize; }
        .account-status.pending,.account-status.confirmed,.account-status.preparing,.account-status.ready,.account-status.out_for_delivery { color:#805b1d; background:#fbf2da; }
        .account-status.completed { color:#26734c; background:#e9f5ed; }
        .account-status.cancelled { color:#a4352e; background:#fbeceb; }
        .account-grid-2 { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:12px; }
        .account-address { display:flex; justify-content:space-between; gap:12px; padding:13px 0; border-top:1px solid var(--account-line); }
        .account-address:first-child { border-top:0; }
        .account-muted { color:var(--account-muted); font-size:11px; line-height:1.6; }
        .account-footer { padding:19px 24px; border-top:1px solid var(--account-line); color:var(--account-muted); background:#fff; font-size:10px; text-align:center; }
        .account-empty { padding:26px 8px; color:var(--account-muted); font-size:12px; text-align:center; }
        .account-order-progress { display:flex; flex-wrap:wrap; gap:7px; margin:17px 0; }
        .account-order-progress span { padding:7px 9px; border-radius:999px; color:var(--account-muted); background:#f1f3ef; font-size:10px; }
        .account-order-progress span.done { color:#fff; background:var(--account-brand); }
        @media(max-width:760px) {
            .account-topbar { padding:12px 15px; }
            .account-topbar-actions a,.account-topbar-actions button { padding:8px 9px; font-size:10px; }
            .account-main { padding:22px 14px 42px; }
            .account-auth-layout { grid-template-columns:1fr; margin:8px auto; }
            .account-story { padding:26px; min-height:175px; }
            .account-story h1 { margin:14px 0 8px; font-size:25px; }
            .account-story-note { display:none; }
            .account-form-panel { padding:26px 22px; }
            .account-shell { grid-template-columns:1fr; gap:16px; }
            .account-sidebar { padding:10px; }
            .account-sidebar-profile { display:none; }
            .account-sidebar nav { display:flex; overflow:auto; }
            .account-sidebar nav a { flex:none; white-space:nowrap; padding:9px; }
            .account-stats { grid-template-columns:repeat(2,minmax(0,1fr)); }
            .account-content-header { flex-direction:column; }
            .account-grid-2 { grid-template-columns:1fr; }
        }
        @media(prefers-reduced-motion:reduce) { *,*::before,*::after { scroll-behavior:auto !important; transition-duration:.01ms !important; animation-duration:.01ms !important; } }
    </style>
</head>
<body data-shop-id="<?php echo htmlspecialchars((string)$shopId, ENT_QUOTES, 'UTF-8'); ?>" data-view="<?php echo htmlspecialchars($view, ENT_QUOTES, 'UTF-8'); ?>">
    <header class="account-topbar">
        <a class="account-brand" href="store.php?shop=<?php echo $shopId; ?>">
            <span class="account-brand-icon"><i class="bi bi-shop" aria-hidden="true"></i></span>
            <span><span id="accountStoreName">Xisaabiye Store</span><small>Customer account</small></span>
        </a>
        <div class="account-topbar-actions">
            <a href="store.php?shop=<?php echo $shopId; ?>"><i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Shop</a>
            <button type="button" id="customerLogoutButton" hidden>Sign out</button>
        </div>
    </header>
    <main class="account-main">
        <div id="customerApp" role="main" aria-live="polite">
            <div class="account-empty"><span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>Loading your account…</div>
        </div>
    </main>
    <footer class="account-footer">Secure customer accounts · Your information is available only to this shop.</footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="customer.js" defer></script>
</body>
</html>
