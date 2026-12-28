<?php
require __DIR__ . '/config.php';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>XISAABIYE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bs-primary: #147d70;
            --bs-primary-rgb: 20, 125, 112;
            --bs-body-color: #1d302b;
            --bs-border-color: #dce5df;
            --accent: #147d70;
            --accent-dark: #0c5d54;
            --sidebar: #0b1524;
            --bg: #f1f5f2;
            --surface: #fff;
            --surface-muted: #f5f8f6;
            --line: #dce5df;
            --text: #1d302b;
            --muted: #71817a;
        }
        :root[data-theme="dark"] {
            color-scheme: dark;
            --bs-body-color: #e2ece7;
            --bs-body-bg: #111a17;
            --bs-secondary-color: #a0b1a8;
            --bs-border-color: #34443d;
            --bs-secondary-bg: #1b2823;
            --bs-tertiary-bg: #22312b;
            --bg: #111a17;
            --surface: #1b2823;
            --surface-muted: #22312b;
            --line: #34443d;
            --text: #e2ece7;
            --muted: #a0b1a8;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            background: radial-gradient(circle at 82% 4%, rgba(20, 125, 112, 0.06), transparent 28rem), var(--bg);
            color: var(--text);
            font: 14px "DM Sans", sans-serif;
            line-height: 1.5;
        }
        :root[data-theme="dark"] body { background: radial-gradient(circle at 82% 4%, rgba(46, 151, 129, 0.08), transparent 28rem), var(--bg); }
        aside {
            position: fixed; inset: 0 auto 0 0; width: 248px; overflow-y: auto;
            background: var(--sidebar); color: white; padding: 18px 8px;
            box-shadow: 8px 0 28px rgba(11, 21, 36, 0.12); z-index: 10;
        }
        .brand { padding: 0 10px 20px; }
        .admin-brand-logo { display: block; width: 100%; max-width: 190px; height: auto; margin: 0 0 12px; }
        aside h1 { margin: 0 0 4px; font: 700 23px "Space Grotesk", sans-serif; letter-spacing: 0; }
        aside small { color: #b7d0c8; font-size: 12px; }
        #nav { display: flex; flex-direction: column; flex-wrap: nowrap; gap: 3px; }
        #nav .nav-link, #nav .nav-group-toggle {
            display: flex; align-items: center; gap: 11px; width: 100%; min-height: 40px;
            border: 0; border-radius: 8px; background: transparent; color: #d9e1eb;
            text-align: left; padding: 8px 10px; font: 500 13px "DM Sans", sans-serif;
            transition: background-color .15s ease, color .15s ease;
        }
        #nav .nav-link i, #nav .nav-group-toggle > i:first-child { width: 17px; color: #9aa8b9; font-size: 15px; }
        #nav .nav-link.active { background: #1769ff; color: #fff; }
        #nav .nav-link:hover, #nav .nav-group-toggle:hover { background: #17263a; color: #fff; }
        #nav .nav-link:focus-visible, #nav .nav-group-toggle:focus-visible { outline: 2px solid #80aaff; outline-offset: 2px; }
        #nav .nav-link.active i, #nav .nav-link:hover i, #nav .nav-group-toggle:hover > i:first-child { color: #dce8ff; }
        #nav .nav-group { min-width: 0; }
        #nav .nav-group-toggle { justify-content: flex-start; cursor: pointer; }
        #nav .nav-group-toggle > span:nth-child(2) { flex: 1; }
        #nav .nav-group-toggle .nav-chevron { width: auto; font-size: 12px; transition: transform .15s ease; }
        #nav .nav-group-toggle[aria-expanded="true"] .nav-chevron { transform: rotate(180deg); }
        #nav .nav-group-toggle.active { color: #fff; }
        #nav .nav-group-items { display: grid; gap: 2px; padding: 2px 0 4px 16px; }
        #nav .nav-group-items[hidden] { display: none; }
        #nav .nav-group-items .nav-link { min-height: 36px; padding: 7px 10px; font-size: 12px; }
        main.app-main { width: calc(100% - 248px); margin-left: 248px; max-width: none; min-height: 100vh; padding: 32px clamp(20px, 3vw, 48px); }
        header.topbar { display: flex; justify-content: space-between; align-items: center; gap: 20px; margin: 0 auto 28px; max-width: 1500px; }
        #title { margin: 0 0 5px; font: 700 27px "Space Grotesk", sans-serif; letter-spacing: 0; }
        #subtitle { color: var(--muted); font-size: 13px; }
        .header-actions { display: flex; align-items: center; gap: 10px; }
        #shopSelect { width: min(250px, 34vw); }
        #refreshBtn { white-space: nowrap; }
        .card {
            background: var(--surface); color: var(--text); border: 1px solid var(--line); border-radius: 12px;
            padding: 20px; margin-bottom: 16px; overflow-x: auto;
            box-shadow: 0 4px 16px rgba(27, 55, 45, 0.045);
        }
        :root[data-theme="dark"] .card { box-shadow: 0 4px 16px rgba(0, 0, 0, 0.12); }
        .cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 210px), 1fr)); gap: 14px; }
        .cards .card { margin-bottom: 0; border-top: 3px solid var(--accent); }
        .ai-query-metrics .metric { font-size: clamp(20px, 2vw, 27px); overflow-wrap: anywhere; }
        .ai-query-trend { display: grid; grid-template-columns: repeat(7, minmax(0, 1fr)); gap: 10px; align-items: end; min-height: 150px; }
        .ai-query-trend-day { display: grid; grid-template-rows: 1fr auto auto; gap: 6px; min-width: 0; text-align: center; color: var(--muted); font-size: 11px; }
        .ai-query-trend-track { display: flex; align-items: end; justify-content: center; height: 100px; border-radius: 7px; background: var(--surface-muted); overflow: hidden; }
        .ai-query-trend-bar { width: min(28px, 70%); min-height: 3px; border-radius: 6px 6px 0 0; background: var(--accent); }
        .ai-query-trend-day small { font-size: 10px; }
        .ai-query-details { max-width: 920px; padding: 8px 0; }
        .ai-query-details summary { color: var(--accent); cursor: pointer; font-weight: 600; }
        .ai-query-details pre { max-height: 260px; overflow: auto; margin: 8px 0; padding: 12px; border: 1px solid var(--line); border-radius: 8px; background: var(--surface-muted); color: var(--text); white-space: pre-wrap; overflow-wrap: anywhere; font: 12px/1.5 ui-monospace, monospace; }
        .ai-query-log-row td { vertical-align: top; }
        .ai-query-flag { color: #b54708; font-weight: 600; }
        .metric { color: var(--text); font: 700 27px "Space Grotesk", sans-serif; margin-top: 10px; }
        .btn { --bs-btn-border-radius: 8px; font-weight: 600; transition: transform .15s ease, box-shadow .15s ease; }
        .btn:hover { transform: translateY(-1px); }
        .btn:focus-visible, .form-control:focus-visible, .form-select:focus-visible { outline: 2px solid rgba(20, 125, 112, .35); outline-offset: 2px; }
        .btn-primary {
            --bs-btn-bg: var(--accent);
            --bs-btn-border-color: var(--accent);
            --bs-btn-hover-bg: var(--accent-dark);
            --bs-btn-hover-border-color: var(--accent-dark);
            --bs-btn-active-bg: var(--accent-dark);
            --bs-btn-active-border-color: var(--accent-dark);
            --bs-btn-disabled-bg: var(--accent);
            --bs-btn-disabled-border-color: var(--accent);
        }
        .muted { color: var(--muted); }
        .form-control, .form-select, .input-group-text {
            color: var(--text);
            background-color: var(--surface);
            border-color: var(--line);
        }
        .form-control::placeholder { color: var(--muted); opacity: .8; }
        .form-control:disabled, .form-select:disabled { background-color: var(--surface-muted); }
        .modal-content { color: var(--text); background-color: var(--surface); border-color: var(--line); }
        .modal-header, .modal-footer { border-color: var(--line); }
        .btn-close { filter: var(--btn-close-filter, none); }
        :root[data-theme="dark"] { --btn-close-filter: invert(1) grayscale(100%) brightness(200%); }
        .bg-white { background-color: var(--surface) !important; color: var(--text) !important; }
        .table {
            --bs-table-color: var(--text);
            --bs-table-bg: transparent;
            --bs-table-border-color: var(--line);
            --bs-table-hover-color: var(--text);
            --bs-table-hover-bg: var(--surface-muted);
        }
        .table-light {
            --bs-table-color: var(--text);
            --bs-table-bg: var(--surface-muted);
            --bs-table-border-color: var(--line);
        }
        .text-bg-light { color: var(--text) !important; background-color: var(--surface-muted) !important; }
        :root[data-theme="dark"] .alert-success { --bs-alert-color: #a7dfc0; --bs-alert-bg: #183729; --bs-alert-border-color: #285d43; }
        :root[data-theme="dark"] .alert-warning { --bs-alert-color: #f0d99a; --bs-alert-bg: #3a321c; --bs-alert-border-color: #675a2c; }
        :root[data-theme="dark"] .alert-danger { --bs-alert-color: #f0b5b5; --bs-alert-bg: #3a2223; --bs-alert-border-color: #704043; }
        :root[data-theme="dark"] .btn-outline-secondary { --bs-btn-color: #c3d0c9; --bs-btn-border-color: #63756c; --bs-btn-hover-bg: #35463e; --bs-btn-hover-border-color: #82958b; --bs-btn-hover-color: #fff; }
        :root[data-theme="dark"] .btn-outline-primary { --bs-btn-color: #78cbb6; --bs-btn-border-color: #4a9d88; --bs-btn-hover-bg: #147d70; --bs-btn-hover-color: #fff; }
        :root[data-theme="dark"] .btn-outline-danger { --bs-btn-color: #f0a5a5; --bs-btn-border-color: #ba6666; --bs-btn-hover-bg: #a33b3b; --bs-btn-hover-color: #fff; }
        :root[data-theme="dark"] .employee-stat-icon { background: #253e35; }
        :root[data-theme="dark"] .employee-search .input-group-text,
        :root[data-theme="dark"] .employee-search .btn { border-color: var(--line); background-color: var(--surface); }
        :root[data-theme="dark"] .bg-light { color: var(--text) !important; background-color: var(--surface-muted) !important; }
        :root[data-theme="dark"] #view tbody tr:hover { background: #24352e; }
        :root[data-theme="dark"] .status { background: #204333; color: #a8e1c2; }
        :root[data-theme="dark"] .status.danger { background: #492d2a; color: #f2b4a9; }
        #view input:not([type="checkbox"]):not([type="radio"]):not([type="hidden"]),
        #view select, #view textarea,
        .module-form-modal input:not([type="checkbox"]):not([type="radio"]):not([type="hidden"]),
        .module-form-modal select, .module-form-modal textarea {
            width: 100%; min-height: 42px; border: 1px solid var(--line); border-radius: 8px;
            background-color: var(--surface); color: var(--text); padding: 9px 12px; font: inherit;
            transition: border-color .15s ease, box-shadow .15s ease;
        }
        #view input:focus, #view select:focus, #view textarea:focus, #view .form-select:focus, #view .form-control:focus,
        .module-form-modal input:focus, .module-form-modal select:focus, .module-form-modal textarea:focus {
            border-color: #69ab9c; box-shadow: 0 0 0 3px rgba(20, 125, 112, 0.12); outline: 0;
        }
        .form-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 18px 16px; }
        .product-image-gallery { display: grid; grid-template-columns: repeat(auto-fill, minmax(145px, 1fr)); gap: 12px; }
        .product-image-card { min-width: 0; overflow: hidden; border: 1px solid var(--line); border-radius: 9px; background: var(--surface-muted); }
        .product-image-card > img { display: block; width: 100%; aspect-ratio: 1; object-fit: cover; background: var(--surface); }
        .product-image-card-actions { display: flex; flex-wrap: wrap; gap: 5px; padding: 8px; }
        .product-image-card-actions .btn { flex: 1 1 auto; font-size: 11px; }
        :root[data-theme="dark"] .product-image-card { background: var(--surface-muted); }
        #view label, .module-form-modal label { display: grid; gap: 7px; color: var(--text); font-size: 13px; font-weight: 600; }
        #view table { width: 100%; min-width: 650px; margin-bottom: 0; border-collapse: separate; border-spacing: 0; }
        #view th, #view td { text-align: left; border-bottom: 1px solid var(--line); padding: 12px 11px; vertical-align: middle; }
        #view th { background: var(--surface-muted); text-transform: uppercase; font-size: 11px; color: var(--muted); letter-spacing: .04em; white-space: nowrap; }
        #view tbody tr { transition: background-color .12s ease; }
        #view tbody tr:hover { background: #f7fbf9; }
        #view .table-responsive { border: 1px solid var(--line); border-radius: 8px; }
        .table-tools { padding: 12px; border: 1px solid var(--line); border-radius: 8px; background: var(--surface-muted); }
        .table-tools-search { flex: 1 1 220px; max-width: 360px; }
        .table-tools-filter { flex: 0 1 170px; min-width: 130px; }
        .table-tools-filter label { display: block; margin-bottom: 4px; color: var(--muted); font-size: 11px; font-weight: 600; }
        .table-tools .form-control, .table-tools .form-select { min-height: 38px; }
        .table-tools-count { flex: 1 1 100%; color: var(--muted); font-size: 12px; }
        :root[data-theme="dark"] .table-tools { background: var(--surface-muted); }
        #view > .card { max-width: 1500px; margin-left: auto; margin-right: auto; }
        #view .cards { max-width: 1500px; margin: 0 auto 16px; }
        #view h3 { margin: 0 0 16px; font: 600 17px "Space Grotesk", sans-serif; letter-spacing: 0; }
        #view .alert { border-radius: 9px; }
        #view .card > .pos-grid { display: flex; flex-wrap: wrap; gap: 10px; min-width: 0; }
        #view .card > .pos-grid > div { min-width: 0; flex-basis: 0; overflow-x: auto; }
        #view .pos-screen { --pos-brand: #147d70; --pos-brand-strong: #0c5d54; --pos-brand-deep: #08443e; --pos-brand-soft: #f5faf9; --pos-brand-tint: #dce9e7; max-width: 1600px; margin: 0 auto; }
        #view .pos-heading { display: flex; align-items: flex-end; justify-content: space-between; gap: 14px; margin: 0 0 16px; }
        #view .pos-heading h3 { margin: 0 0 3px; color: var(--text); font: 700 24px "Space Grotesk", sans-serif; }
        #view .pos-heading p { margin: 0; color: var(--muted); font-size: 13px; }
        #view .pos-heading-count { display: inline-flex; align-items: center; gap: 7px; padding: 7px 11px; border: 1px solid var(--line); border-radius: 999px; background: var(--surface); color: var(--muted); font-size: 12px; font-weight: 700; white-space: nowrap; }
        .pos-workspace { display: grid; grid-template-columns: minmax(0, 1.65fr) minmax(320px, .9fr); align-items: start; gap: 16px; }
        .pos-catalog-panel, .pos-current-sale { min-width: 0; padding: 18px; border: 1px solid var(--line); border-radius: 16px; background: var(--surface); box-shadow: 0 8px 26px rgba(27, 55, 45, .06); }
        .pos-catalog-tools { display: grid; grid-template-columns: minmax(0, 1fr) auto; gap: 12px; align-items: center; }
        .pos-search { position: relative; min-width: 0; }
        .pos-search > i { position: absolute; z-index: 2; top: 50%; left: 14px; color: var(--muted); transform: translateY(-50%); pointer-events: none; }
        #posProductSearch { min-height: 46px; padding: 10px 14px 10px 40px !important; border-radius: 11px !important; }
        .pos-scan-hint { display: inline-flex; align-items: center; gap: 7px; min-height: 42px; padding: 0 12px; border: 1px solid var(--line); border-radius: 10px; color: var(--muted); background: var(--surface-muted); font-size: 12px; white-space: nowrap; }
        .pos-category-list { display: flex; gap: 8px; margin: 14px 0 18px; padding: 2px 0 5px; overflow-x: auto; scrollbar-width: thin; }
        .pos-category-button { flex: 0 0 auto; display: inline-flex; align-items: center; gap: 8px; min-height: 39px; padding: 7px 12px; border: 1px solid var(--line); border-radius: 10px; color: var(--text); background: var(--surface); font-size: 12px; font-weight: 700; transition: .15s ease; }
        .pos-category-button i { color: var(--pos-brand); font-size: 15px; }
        .pos-category-button:hover { border-color: var(--pos-brand); background: var(--pos-brand-soft); }
        .pos-category-button.active { border-color: var(--pos-brand-deep); color: #fff; background: linear-gradient(135deg, var(--pos-brand-strong), var(--pos-brand-deep)); box-shadow: 0 5px 13px color-mix(in srgb, var(--pos-brand) 22%, transparent); }
        .pos-category-button.active i { color: #fff; }
        #view .pos-screen input:focus, #view .pos-screen .form-control:focus { border-color: var(--pos-brand); box-shadow: 0 0 0 3px color-mix(in srgb, var(--pos-brand) 18%, transparent); }
        .pos-catalog-summary { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin: 0 0 10px; }
        .pos-catalog-summary h4 { margin: 0; color: var(--text); font: 700 16px "Space Grotesk", sans-serif; }
        .pos-catalog-summary span { color: var(--muted); font-size: 12px; }
        .pos-product-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(148px, 1fr)); gap: 10px; max-height: min(68vh, 760px); padding: 2px 3px 4px 1px; overflow-y: auto; overscroll-behavior: contain; }
        .pos-product-card { display: flex; min-width: 0; flex-direction: column; padding: 10px; border: 1px solid var(--line); border-radius: 13px; background: var(--surface); transition: transform .16s ease, box-shadow .16s ease, border-color .16s ease; }
        .pos-product-card:hover { transform: translateY(-2px); border-color: var(--pos-brand-tint); box-shadow: 0 8px 18px color-mix(in srgb, var(--pos-brand) 12%, transparent); }
        .pos-product-visual { display: grid; place-items: center; height: 82px; margin-bottom: 9px; border: 1px solid var(--pos-brand-tint); border-radius: 10px; color: var(--pos-brand); background: linear-gradient(140deg, var(--pos-brand-soft), var(--surface) 65%, var(--pos-brand-tint)); }
        .pos-product-visual i { font-size: 31px; }
        .pos-product-visual span { display: grid; place-items: center; width: 43px; height: 43px; border-radius: 14px; color: #fff; background: linear-gradient(145deg, var(--pos-brand-strong), var(--pos-brand)); font: 700 19px "Space Grotesk", sans-serif; }
        .pos-product-name { display: -webkit-box; min-height: 36px; margin: 0 0 3px; overflow: hidden; color: var(--text); font-size: 12px; font-weight: 700; line-height: 1.35; -webkit-box-orient: vertical; -webkit-line-clamp: 2; }
        .pos-product-code { min-height: 16px; overflow: hidden; color: var(--muted); font-size: 10px; text-overflow: ellipsis; white-space: nowrap; }
        .pos-product-stock { display: inline-flex; align-items: center; gap: 5px; align-self: flex-start; margin: 5px 0 8px; padding: 3px 7px; border-radius: 999px; color: #176345; background: #e6f5eb; font-size: 10px; font-weight: 700; }
        .pos-product-stock.low { color: #9c3e32; background: #fff0ed; }
        .pos-product-card-footer { display: flex; align-items: center; justify-content: space-between; gap: 6px; margin-top: auto; }
        .pos-product-price { min-width: 0; color: var(--pos-brand-strong); font: 700 14px "Space Grotesk", sans-serif; overflow-wrap: anywhere; }
        .pos-add-button { display: inline-flex; flex: 0 0 auto; align-items: center; justify-content: center; gap: 5px; min-height: 32px; padding: 5px 9px; border: 0; border-radius: 8px; color: #fff; background: var(--pos-brand-strong); font-size: 11px; font-weight: 700; }
        .pos-add-button:hover { background: var(--pos-brand-deep); }
        .pos-add-button:focus-visible, .pos-category-button:focus-visible { outline: 2px solid var(--pos-brand); outline-offset: 2px; }
        .pos-current-sale { position: sticky; top: 14px; padding: 0; overflow: hidden; }
        .pos-current-sale-header { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 15px 17px; color: #fff; background: linear-gradient(120deg, var(--pos-brand-strong), var(--pos-brand-deep)); }
        .pos-current-sale-title { display: flex; align-items: center; gap: 10px; min-width: 0; margin: 0; font: 700 17px "Space Grotesk", sans-serif; }
        .pos-cart-count { display: inline-flex; align-items: center; justify-content: center; min-width: 27px; height: 23px; padding: 0 8px; border-radius: 999px; color: #fff; background: var(--pos-brand); font: 700 11px "DM Sans", sans-serif; }
        .pos-clear-cart { display: inline-grid; flex: 0 0 auto; place-items: center; width: 34px; height: 34px; border: 1px solid rgba(255,255,255,.32); border-radius: 9px; color: #fff; background: rgba(255,255,255,.12); }
        .pos-cart-content { max-height: min(49vh, 530px); padding: 5px 14px; overflow-y: auto; overscroll-behavior: contain; }
        .pos-cart-empty { display: grid; min-height: 170px; place-content: center; justify-items: center; gap: 8px; color: var(--muted); text-align: center; }
        .pos-cart-empty i { color: var(--pos-brand); font-size: 30px; }
        .pos-cart-empty strong { color: var(--text); font-size: 13px; }
        .pos-cart-item { display: grid; grid-template-columns: minmax(0, 1fr) auto; gap: 7px 10px; padding: 12px 2px; border-bottom: 1px solid var(--line); }
        .pos-cart-item-info { min-width: 0; }
        .pos-cart-item-name { display: block; overflow: hidden; color: var(--text); font-size: 12px; font-weight: 700; text-overflow: ellipsis; white-space: nowrap; }
        .pos-cart-item-code { display: block; margin-top: 2px; color: var(--muted); font-size: 10px; }
        .pos-cart-item-line-total { align-self: center; color: var(--pos-brand-strong); font-size: 12px; font-weight: 800; white-space: nowrap; }
        .pos-cart-item-controls { display: flex; align-items: center; gap: 8px; }
        .pos-quantity-control { display: inline-flex; align-items: center; gap: 8px; padding: 3px; border: 1px solid var(--line); border-radius: 8px; background: var(--surface-muted); }
        .pos-quantity-control button { display: grid; place-items: center; width: 25px; height: 25px; border: 0; border-radius: 6px; color: var(--pos-brand-strong); background: var(--surface); }
        .pos-quantity-control button:hover { color: #fff; background: var(--pos-brand-strong); }
        .pos-quantity-control span { min-width: 14px; color: var(--text); font-size: 12px; font-weight: 700; text-align: center; }
        .pos-cart-price { width: 83px !important; min-height: 32px !important; padding: 4px 6px !important; text-align: right; font-size: 11px !important; }
        .pos-cart-remove { display: grid; place-items: center; width: 28px; height: 28px; border: 0; border-radius: 7px; color: #c54b58; background: transparent; }
        .pos-cart-remove:hover { background: #fff0f1; }
        .pos-cart-summary { display: flex; align-items: center; justify-content: space-between; gap: 8px; padding: 13px 17px; border-top: 1px solid var(--line); color: var(--muted); font-size: 13px; }
        .pos-cart-summary strong { color: var(--text); font: 700 20px "Space Grotesk", sans-serif; }
        .pos-checkout-button { display: flex; align-items: center; justify-content: center; gap: 9px; width: calc(100% - 28px); min-height: 48px; margin: 0 14px 14px; border: 0; border-radius: 11px; color: #fff; background: linear-gradient(110deg, var(--pos-brand-strong), var(--pos-brand-deep)); font-size: 14px; font-weight: 800; box-shadow: 0 7px 16px color-mix(in srgb, var(--pos-brand) 22%, transparent); }
        .pos-checkout-button:hover:not(:disabled) { background: linear-gradient(110deg, var(--pos-brand-deep), var(--pos-brand-strong)); }
        .pos-checkout-button:disabled { cursor: not-allowed; opacity: .5; box-shadow: none; }
        :root[data-theme="dark"] .pos-category-button:hover { background: var(--surface-muted); }
        :root[data-theme="dark"] .pos-product-visual { border-color: var(--line); color: var(--pos-brand); background: linear-gradient(140deg, var(--surface-muted), var(--surface)); }
        :root[data-theme="dark"] .pos-product-stock { color: #a7dfc0; background: #183729; }
        :root[data-theme="dark"] .pos-product-stock.low { color: #f0b5b5; background: #3a2223; }
        :root[data-theme="dark"] .pos-product-price, :root[data-theme="dark"] .pos-cart-item-line-total { color: var(--pos-brand); }
        :root[data-theme="dark"] .pos-quantity-control { background: var(--surface-muted); }
        :root[data-theme="dark"] .pos-quantity-control button { color: var(--pos-brand); background: #293a4c; }
        :root[data-theme="dark"] .pos-cart-remove:hover { background: #492d2a; }
        .online-orders-header { display: flex; flex-wrap: wrap; align-items: flex-start; justify-content: space-between; gap: 14px; margin-bottom: 14px; }
        .online-orders-header p { max-width: 760px; margin: 0; color: var(--muted); font-size: 12px; }
        .online-store-link { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; margin: 12px 0; padding: 11px; border: 1px solid var(--line); border-radius: 9px; background: var(--surface-muted); }
        .online-store-link code { min-width: 0; flex: 1 1 260px; overflow-wrap: anywhere; color: var(--text); }
        .online-order-list { display: grid; gap: 12px; }
        .online-order-card { padding: 15px; border: 1px solid var(--line); border-radius: 11px; background: var(--surface); }
        .online-order-card-header { display: flex; flex-wrap: wrap; align-items: flex-start; justify-content: space-between; gap: 12px; }
        .online-order-code { color: var(--text); font-weight: 800; }
        .online-order-meta { color: var(--muted); font-size: 11px; }
        .online-order-content { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; margin-top: 12px; padding-top: 12px; border-top: 1px solid var(--line); }
        .online-order-content strong { color: var(--text); }
        .online-order-items { padding-left: 18px; color: var(--muted); font-size: 12px; }
        .online-order-status-form { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; }
        .online-order-status-form .form-select { width: auto; min-width: 175px; min-height: 36px !important; padding-top: 5px !important; padding-bottom: 5px !important; }
        .ecommerce-dashboard { display: grid; grid-template-columns: minmax(0, 1fr); gap: 14px; margin-bottom: 16px; }
        .ecommerce-dashboard-heading { display: flex; min-width: 0; flex-wrap: wrap; align-items: flex-start; justify-content: space-between; gap: 12px; }
        .ecommerce-dashboard-heading h3 { margin-bottom: 4px !important; }
        .ecommerce-dashboard-heading p { max-width: 720px; margin: 0; color: var(--muted); font-size: 12px; }
        .ecommerce-dashboard-filters { display: flex; min-width: 0; flex-wrap: wrap; align-items: end; gap: 10px; }
        .ecommerce-dashboard-filters label { display: grid; gap: 4px; color: var(--muted); font-size: 11px; font-weight: 600; }
        .ecommerce-dashboard-filters .form-control { min-width: 150px; }
        .ecommerce-kpi-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 150px), 1fr)); gap: 11px; }
        .ecommerce-kpi { position: relative; min-height: 112px; overflow: hidden; padding: 15px; border: 1px solid var(--line); border-radius: 12px; background: var(--surface); }
        .ecommerce-kpi::after { position: absolute; right: -24px; bottom: -34px; width: 90px; height: 90px; border-radius: 50%; background: color-mix(in srgb, var(--ecommerce-kpi-color) 9%, transparent); content: ""; }
        .ecommerce-kpi-label { display: flex; align-items: center; gap: 8px; color: var(--muted); font-size: 11px; font-weight: 600; }
        .ecommerce-kpi-label i { display: grid; width: 29px; height: 29px; place-items: center; border-radius: 9px; color: var(--ecommerce-kpi-color); background: color-mix(in srgb, var(--ecommerce-kpi-color) 12%, var(--surface)); font-size: 14px; }
        .ecommerce-kpi-value { position: relative; z-index: 1; margin-top: 11px; color: var(--text); font: 700 25px "Space Grotesk", sans-serif; }
        .ecommerce-dashboard-panels { display: grid; grid-template-columns: minmax(0, 1.45fr) minmax(280px, .85fr); gap: 14px; }
        .ecommerce-dashboard-panel { min-width: 0; padding: 17px; border: 1px solid var(--line); border-radius: 12px; background: var(--surface); }
        .ecommerce-panel-heading { display: flex; flex-wrap: wrap; align-items: flex-start; justify-content: space-between; gap: 8px; margin-bottom: 12px; }
        .ecommerce-panel-heading h4 { margin: 0; color: var(--text); font: 600 15px "Space Grotesk", sans-serif; }
        .ecommerce-panel-heading p { margin: 4px 0 0; color: var(--muted); font-size: 11px; }
        .ecommerce-sales-value { margin: 4px 0; color: var(--accent-dark); font: 700 clamp(25px, 3vw, 34px) "Space Grotesk", sans-serif; }
        .ecommerce-sales-meta { display: flex; flex-wrap: wrap; gap: 8px 18px; color: var(--muted); font-size: 11px; }
        .ecommerce-chart { width: 100%; height: auto; min-height: 150px; overflow: visible; }
        .ecommerce-chart-grid { stroke: var(--line); stroke-dasharray: 4 5; stroke-width: 1; }
        .ecommerce-chart-area { fill: color-mix(in srgb, var(--accent) 12%, transparent); }
        .ecommerce-chart-line { fill: none; stroke: var(--accent); stroke-linecap: round; stroke-linejoin: round; stroke-width: 3; }
        .ecommerce-chart-point { fill: var(--surface); stroke: var(--accent); stroke-width: 2; }
        .ecommerce-chart-labels { display: flex; justify-content: space-between; gap: 8px; color: var(--muted); font-size: 10px; }
        .ecommerce-bestsellers { display: grid; gap: 13px; }
        .ecommerce-bestseller { display: grid; grid-template-columns: minmax(0, 1fr) auto; gap: 5px 10px; align-items: center; font-size: 11px; }
        .ecommerce-bestseller-name { overflow: hidden; color: var(--text); font-weight: 700; text-overflow: ellipsis; white-space: nowrap; }
        .ecommerce-bestseller-value { color: var(--muted); white-space: nowrap; }
        .ecommerce-bestseller-track { grid-column: 1 / -1; height: 6px; overflow: hidden; border-radius: 8px; background: var(--surface-muted); }
        .ecommerce-bestseller-bar { height: 100%; border-radius: inherit; background: linear-gradient(90deg, var(--accent), #65b99a); }
        .ecommerce-recent-table { min-width: 620px; margin: 0; font-size: 12px; }
        .ecommerce-recent-table th { color: var(--muted); font-size: 10px; font-weight: 700; text-transform: uppercase; }
        .ecommerce-shortcuts { display: flex; flex-wrap: wrap; gap: 8px; }
        .ecommerce-shortcuts .btn { font-size: 11px; }
        .ecommerce-order-filters { display: flex; flex-wrap: wrap; align-items: center; gap: 9px; }
        .ecommerce-order-filters .form-control { width: min(100%, 240px); }
        .ecommerce-order-filters .form-select { width: auto; min-width: 175px; }
        :root[data-theme="dark"] .ecommerce-sales-value { color: #70d2ae; }
        @media (max-width: 560px) {
            .online-order-content { grid-template-columns: minmax(0, 1fr); }
            .online-order-status-form { width: 100%; }
            .online-order-status-form .form-select { flex: 1 1 150px; }
            .ecommerce-dashboard-panel { padding: 13px; }
            .ecommerce-dashboard-filters { width: 100%; align-items: stretch; }
            .ecommerce-dashboard-filters label { flex: 1 1 130px; }
            .ecommerce-dashboard-filters .form-control { min-width: 0; width: 100%; }
            .ecommerce-order-filters .form-control, .ecommerce-order-filters .form-select { width: 100%; }
        }
        @media (max-width: 850px) { .ecommerce-dashboard-panels { grid-template-columns: minmax(0, 1fr); } }
        .status { display: inline-block; background: #e1f3e9; color: #176345; border-radius: 4px; padding: 4px 8px; font-size: 12px; }
        .danger { background: #fee5e1; color: #9c3e32; }
        .auth-screen { min-height: 100vh; display: grid; place-items: center; padding: 24px; }
        .auth-panel { width: min(100%, 480px); border-radius: 8px; padding: 30px; }
        .authority-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 8px 14px; }
        .employee-stat-card { border-top: 3px solid var(--accent); }
        .employee-stat-icon { display: grid; place-items: center; width: 40px; height: 40px; border-radius: 10px; background: #e8f4f0; color: var(--accent); font-size: 19px; }
        .employee-form-section { border: 1px solid var(--line); border-radius: 8px; padding: 16px; }
        #employeeForm > .employee-form-section, #employeeForm > .col-12 { grid-column: 1 / -1; }
        .employee-form-section > :last-child { margin-bottom: 0; }
        .employee-permission { border: 1px solid var(--line); border-radius: 6px; margin: 0; padding: 9px 10px 9px 2rem; }
        .employee-permission .form-check-input { margin-left: -1.35rem; }
        .employee-search { display: flex; flex-wrap: nowrap; align-items: stretch; width: min(100%, 380px); }
        .employee-search .input-group-text { color: var(--muted); border-color: #cbd8d1; border-radius: 8px 0 0 8px; padding-inline: 13px; }
        .employee-search .input-group-text, .employee-search .btn { display: flex; flex: 0 0 auto; align-items: center; justify-content: center; }
        .employee-search .form-control { flex: 1 1 auto; width: 1%; min-width: 0; min-height: 44px; border-left: 0; border-right: 0; }
        .employee-search .btn { border-color: #cbd8d1; border-left: 0; color: var(--muted); background: #fff; border-radius: 0 8px 8px 0; }
        .employee-search .btn:hover { color: var(--accent); background: #f7fbf9; }
        .client-logo-preview { display: block; width: min(100%, 240px); max-height: 120px; object-fit: contain; object-position: left center; padding: 8px; border: 1px solid var(--line); border-radius: 8px; background: var(--surface-muted); }
        .client-logo-preview[hidden] { display: none; }
        #shopFormMessage { grid-column: 1 / -1; }
        .journal-entry-modal .modal-dialog { max-width: min(1120px, calc(100vw - 2rem)); }
        .journal-entry-modal .modal-body { max-height: calc(100vh - 150px); overflow-y: auto; }
        .journal-entry-intro { display: flex; align-items: flex-start; gap: 12px; padding: 14px 16px; border: 1px solid var(--line); border-radius: 10px; background: var(--surface-muted); }
        .journal-entry-intro i { color: var(--accent); font-size: 20px; }
        .journal-entry-intro strong, .journal-entry-intro span { display: block; }
        .journal-entry-intro span { margin-top: 3px; color: var(--muted); font-size: 13px; }
        .journal-entry-table { min-width: 820px !important; }
        .journal-entry-table th { white-space: nowrap; }
        .journal-entry-table td { padding: 8px !important; }
        .journal-entry-table .journal-account-cell { min-width: 230px; }
        .journal-entry-table .journal-memo-cell { min-width: 200px; }
        .journal-entry-table .journal-amount-cell { min-width: 130px; }
        .journal-entry-table input, .journal-entry-table select { min-height: 40px !important; }
        .journal-line-remove { min-width: 40px; }
        .journal-entry-summary { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 10px; }
        .journal-entry-total { padding: 12px 14px; border: 1px solid var(--line); border-radius: 9px; background: var(--surface-muted); }
        .journal-entry-total span, .journal-entry-total strong { display: block; }
        .journal-entry-total span { color: var(--muted); font-size: 12px; }
        .journal-entry-total strong { margin-top: 4px; font-size: 17px; }
        .journal-entry-balance { display: flex; align-items: center; gap: 8px; padding: 11px 14px; border: 1px solid var(--line); border-radius: 9px; color: var(--muted); background: var(--surface-muted); font-weight: 600; }
        .journal-entry-balance.is-balanced { border-color: #9dc9b3; color: #176345; background: #eaf6ef; }
        :root[data-theme="dark"] .journal-entry-balance.is-balanced { border-color: #3e7659; color: #a7dfc0; background: #183729; }
        #journalEntryMessage { min-height: 0; }
        #journalEntryMessage:empty { display: none; }
        @media (max-width: 600px) {
            .journal-entry-modal .modal-dialog { max-width: calc(100vw - 1rem); margin: .5rem auto; }
            .journal-entry-summary { grid-template-columns: 1fr; }
            .journal-entry-modal .modal-body { padding: 14px; }
        }
        .employee-table { min-width: 760px; }
        .employee-table td { min-width: 110px; }
        .employee-table td:last-child { min-width: 145px; }
        .employee-directory-scroll { max-height: 60vh; overflow-y: auto; overscroll-behavior: contain; }
        .employee-directory-scroll .employee-table thead th { position: sticky; top: 0; z-index: 1; }
        .sales-invoice { max-width: 820px; margin: 0 auto; padding: 20px; color: #18343a; background: #fff; font: 12px "DM Sans", sans-serif; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        .sales-invoice-header { position: relative; display: flex; align-items: center; justify-content: space-between; gap: 20px; min-height: 145px; padding: 24px 28px; overflow: hidden; border-radius: 16px; background: linear-gradient(118deg, var(--invoice-brand-dark, #123f45) 0%, var(--invoice-brand, #126c68) 100%); }
        .sales-invoice-header::after { position: absolute; right: -52px; bottom: -96px; width: 250px; height: 190px; border: 1px solid rgba(255,255,255,.16); border-radius: 50%; box-shadow: 0 0 0 22px rgba(255,255,255,.045), 0 0 0 48px rgba(255,255,255,.035); content: ""; pointer-events: none; }
        .sales-invoice-logo { position: relative; z-index: 1; width: min(48%, 320px); max-height: 96px; object-fit: contain; object-position: left center; }
        .sales-invoice-title-wrap { position: relative; z-index: 1; text-align: right; }
        .sales-invoice-kicker { display: block; margin-bottom: 5px; color: var(--invoice-brand-light, #a7e4dc); font-size: 12px; font-weight: 700; letter-spacing: .2em; }
        .sales-invoice-title { margin: 0; color: #fff; font: 700 20px "Space Grotesk", sans-serif; text-align: right; white-space: nowrap; }
        .sales-invoice-reference { display: inline-block; margin-top: 9px; padding: 5px 10px; border: 1px solid rgba(255,255,255,.32); border-radius: 999px; color: #fff; background: rgba(255,255,255,.1); font-size: 12px; font-weight: 600; letter-spacing: .04em; }
        .sales-invoice-meta { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; margin: 18px 0 22px; }
        .sales-invoice-meta-card { display: flex; flex-direction: column; justify-content: center; gap: 20px; min-height: 132px; padding: 20px 24px; border: 2px solid #d5deea; border-radius: 18px; background: #f0f2f5; }
        .sales-invoice-meta-row { display: grid; grid-template-columns: minmax(112px, 30%) minmax(0, 1fr); align-items: center; gap: 12px; }
        .sales-invoice-meta-row > span { color: #123766; font-size: 12px; font-weight: 700; text-transform: uppercase; }
        .sales-invoice-meta-row > strong { min-width: 0; color: #172f4d; font-size: 12px; font-weight: 500; overflow-wrap: anywhere; }
        .sales-customer-meta { align-items: stretch; }
        .sales-customer-meta-row { display: grid; grid-template-columns: minmax(112px, 30%) minmax(0, 1fr); align-items: center; gap: 12px; }
        .sales-customer-meta-row > strong { min-width: 0; color: #172f4d; font-size: 12px; font-weight: 500; overflow-wrap: anywhere; }
        .sales-customer-meta-row > span { color: #123766; font-size: 12px; font-weight: 700; text-transform: uppercase; }
        .sales-customer-edit { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; }
        .sales-customer-edit[hidden] { display: none !important; }
        .sales-customer-edit select { flex: 1 1 180px; min-width: 0; }
        .sales-customer-edit-status { flex-basis: 100%; }
        .sales-invoice-table-wrap { overflow-x: auto; }
        .sales-invoice-item-page + .sales-invoice-item-page { margin-top: 16px; }
        .sales-invoice-continuation-title { margin: 0 0 8px; color: var(--invoice-brand-dark, #123f45); font-size: 12px; font-weight: 700; }
        .sales-invoice-table { width: 100%; min-width: 640px; border: 1px solid var(--invoice-brand-tint, #dce9e7); border-collapse: separate; border-spacing: 0; border-radius: 12px; overflow: hidden; }
        .sales-invoice-table th { padding: 13px 11px; color: #fff; background: var(--invoice-brand-dark, #164b50); font-size: 12px; letter-spacing: .06em; text-align: left; text-transform: uppercase; }
        .sales-invoice-table td { padding: 13px 11px; border-top: 1px solid var(--invoice-brand-tint, #e9f0ef); font-size: 12px; }
        .sales-invoice-table tbody tr:nth-child(even) { background: var(--invoice-brand-pale, #f5faf9); }
        .sales-invoice-table .invoice-number, .sales-invoice-table .invoice-qty { text-align: center; }
        .sales-invoice-table .invoice-unit { text-align: center; }
        .sales-invoice-table .invoice-amount { text-align: right; white-space: nowrap; }
        .sales-invoice-qty-input { display: inline-block; width: 82px; min-height: 34px; padding: 4px 7px; text-align: center; }
        .sales-invoice-unit-select { display: inline-block; width: 88px; min-height: 34px; padding: 4px 7px; }
        .sales-invoice-qty-text { display: none; }
        .sales-invoice-unit-text { display: none; }
        .sales-invoice-qty-save { white-space: nowrap; }
        .sales-invoice-total { display: flex; width: min(100%, 390px); min-height: 66px; margin: 18px 0 26px auto; overflow: hidden; border: 1px solid var(--invoice-brand-tint, #dce9e7); border-radius: 12px; box-shadow: 0 8px 22px rgba(18, 63, 69, .1); }
        .sales-invoice-total-label { display: grid; flex: 1 1 45%; place-items: center; color: #fff; background: var(--invoice-brand-dark, #164b50); font-size: 19px; font-weight: 700; }
        .sales-invoice-total-value { display: grid; flex: 1 1 55%; place-items: center; color: var(--invoice-brand-dark, #123f45); background: var(--invoice-brand-light, #d9f1ed); font-size: 22px; font-weight: 700; }
        .sales-invoice-design-2 { border-top: 8px solid var(--invoice-brand, #126c68); }
        .sales-invoice-design-2 .sales-invoice-header { min-height: 120px; padding: 18px 8px; border-radius: 0; border-bottom: 3px double var(--invoice-brand, #126c68); background: #fff; }
        .sales-invoice-design-2 .sales-invoice-header::after { display: none; }
        .sales-invoice-design-2 .sales-invoice-title { color: var(--invoice-brand-dark, #123f45); }
        .sales-invoice-design-2 .sales-invoice-kicker { color: var(--invoice-brand, #126c68); }
        .sales-invoice-design-2 .sales-invoice-reference { border-color: var(--invoice-brand-tint, #dce9e7); color: var(--invoice-brand-dark, #123f45); background: var(--invoice-brand-pale, #f5faf9); }
        .sales-invoice-design-2 .sales-invoice-meta-card { border: 0; border-radius: 0; border-bottom: 1px solid var(--invoice-brand-tint, #dce9e7); background: #fff; }
        .sales-invoice-design-2 .sales-invoice-table { border-radius: 0; }
        .sales-invoice-design-2 .sales-invoice-total { border-radius: 0; box-shadow: none; }
        .sales-invoice-design-3 .sales-invoice-header { justify-content: flex-start; min-height: 132px; border-radius: 6px 38px 6px 6px; }
        .sales-invoice-design-3 .sales-invoice-title-wrap { margin-left: auto; }
        .sales-invoice-design-3 .sales-invoice-meta { grid-template-columns: minmax(0, .8fr) minmax(0, 1.2fr); }
        .sales-invoice-design-3 .sales-invoice-meta-card { border-left-width: 7px; border-radius: 5px 16px 16px 5px; }
        .sales-invoice-design-3 .sales-invoice-table { border-width: 0 0 2px; border-radius: 0; }
        .sales-invoice-design-3 .sales-invoice-table th { background: var(--invoice-brand, #126c68); }
        .sales-invoice-design-3 .sales-invoice-total { border: 0; border-radius: 4px; }
        .sales-invoice-design-3 .sales-invoice-total-label { background: var(--invoice-brand, #126c68); }
        .sales-invoice-design-4 .sales-invoice-header { flex-direction: column; justify-content: center; min-height: 180px; gap: 12px; border-radius: 18px 18px 4px 4px; text-align: center; }
        .sales-invoice-design-4 .sales-invoice-header::after { right: calc(50% - 125px); }
        .sales-invoice-design-4 .sales-invoice-logo { width: min(55%, 260px); max-height: 68px; object-position: center; }
        .sales-invoice-design-4 .sales-invoice-title-wrap { text-align: center; }
        .sales-invoice-design-4 .sales-invoice-title { text-align: center; }
        .sales-invoice-design-4 .sales-invoice-reference { margin-top: 5px; }
        .sales-invoice-design-4 .sales-invoice-meta-card { border: 1px solid var(--invoice-brand-tint, #dce9e7); border-radius: 22px; background: #fff; }
        .sales-invoice-design-4 .sales-invoice-table { border: 0; border-radius: 0; }
        .sales-invoice-design-4 .sales-invoice-table th { background: var(--invoice-brand-dark, #164b50); }
        .sales-invoice-design-4 .sales-invoice-total { border-radius: 999px; }
        .sales-invoice-design-5 { border: 1px solid #e6e9ed; box-shadow: 0 10px 38px rgba(20, 35, 55, .08); }
        .sales-invoice-design-5 .sales-invoice-header { min-height: 112px; padding: 16px 22px; border-radius: 4px; background: var(--invoice-brand-dark, #123f45); }
        .sales-invoice-design-5 .sales-invoice-header::after { right: -100px; bottom: -132px; }
        .sales-invoice-design-5 .sales-invoice-kicker { color: var(--invoice-brand-light, #a7e4dc); }
        .sales-invoice-design-5 .sales-invoice-meta { gap: 0; border: 1px solid var(--invoice-brand-tint, #dce9e7); }
        .sales-invoice-design-5 .sales-invoice-meta-card { min-height: 124px; border: 0; border-radius: 0; background: #fff; }
        .sales-invoice-design-5 .sales-invoice-meta-card + .sales-invoice-meta-card { border-left: 1px solid var(--invoice-brand-tint, #dce9e7); }
        .sales-invoice-design-5 .sales-invoice-table { border-radius: 4px; }
        .sales-invoice-design-5 .sales-invoice-table th { background: var(--invoice-brand, #126c68); }
        .sales-invoice-design-5 .sales-invoice-total { border-radius: 4px; box-shadow: none; }
        .sales-invoice-design-6 .sales-invoice-header { min-height: 105px; padding: 16px 4px; border-bottom: 1px solid var(--invoice-brand-tint, #dce9e7); background: #fff; }
        .sales-invoice-design-6 .sales-invoice-header::after { display: none; }
        .sales-invoice-design-6 .sales-invoice-title { color: var(--invoice-brand-dark, #123f45); font-size: clamp(26px, 5vw, 46px); letter-spacing: -.06em; }
        .sales-invoice-design-6 .sales-invoice-kicker { color: var(--invoice-brand, #126c68); }
        .sales-invoice-design-6 .sales-invoice-reference { padding: 2px 0; border: 0; border-radius: 0; border-bottom: 2px solid var(--invoice-brand, #126c68); color: var(--invoice-brand-dark, #123f45); background: transparent; }
        .sales-invoice-design-6 .sales-invoice-meta-card { min-height: 130px; border: 0; border-top: 2px solid var(--invoice-brand, #126c68); border-radius: 0; background: #f7f8fa; }
        .sales-invoice-design-6 .sales-invoice-table { border: 0; border-radius: 0; }
        .sales-invoice-design-6 .sales-invoice-table th { background: var(--invoice-brand-dark, #164b50); }
        .sales-invoice-design-6 .sales-invoice-total { border: 0; border-radius: 0; box-shadow: none; }
        .sales-invoice-design-6 .sales-invoice-total-label { background: var(--invoice-brand, #126c68); }
        .sales-invoice-design-6 .sales-invoice-total-value { background: var(--invoice-brand-pale, #f5faf9); }
        .sales-invoice .sales-invoice-total { display: flex; flex: 0 0 min(38%, 300px); flex-direction: column; justify-content: center; gap: 5px; width: auto; min-height: 94px; margin: 0; padding: 16px 21px; border: 1px solid var(--invoice-brand-tint, #dce9e7); border-top: 4px solid var(--invoice-brand, #126c68); border-radius: 12px; background: #fff; box-shadow: 0 8px 22px rgba(18, 63, 69, .1); }
        .sales-invoice .sales-invoice-total-label { display: block; flex: initial; color: #64727b; background: transparent; font-size: 12px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
        .sales-invoice .sales-invoice-total-value { display: block; flex: initial; color: var(--invoice-brand-dark, #123f45); background: transparent; font-size: 18px; font-weight: 800; line-height: 1.15; overflow-wrap: anywhere; }
        .sales-invoice-bottom { margin: 0 0 18px; }
        .sales-invoice-bottom-row { display: flex; align-items: stretch; gap: 16px; }
        .sales-invoice-bank-details { display: flex; flex: 1 1 auto; flex-direction: column; justify-content: center; min-width: 0; padding: 15px 20px; border-left: 5px solid #c45a0a; border-radius: 0 10px 10px 0; background: #f5f7fa; }
        .sales-invoice-bank-details h3 { margin: 0 0 8px; color: #1d2738; font-size: 12px; font-weight: 800; letter-spacing: .04em; }
        .sales-invoice-bank-details p { margin: 3px 0; color: #596372; font-size: 12px; line-height: 1.4; }
        .sales-invoice-bank-details strong { color: #4a5565; }
        .sales-invoice-thank-you { margin: 18px 0 4px; color: #718198; font-size: 12px; font-style: italic; text-align: center; }
        .sales-invoice .sales-invoice-title { font-size: 20px; }
        .sales-invoice .form-control, .sales-invoice .form-select { font-size: 12px; }
        @media print {
            @page { size: A4 portrait; margin: 6mm; }
            body * { visibility: hidden !important; }
            #saleDetailsModal.show, #saleDetailsModal.show * { visibility: visible !important; }
            #saleDetailsModal.show { position: absolute !important; inset: 0 !important; display: block !important; overflow: visible !important; background: #fff !important; }
            #saleDetailsModal .modal-dialog { max-width: none !important; margin: 0 !important; }
            #saleDetailsModal .modal-content { border: 0 !important; box-shadow: none !important; }
            #saleDetailsModal .modal-header, #saleDetailsModal .modal-footer { display: none !important; }
            #saleDetailsModal .modal-body { overflow: visible !important; padding: 0 !important; }
            .sales-invoice { width: 100% !important; max-width: none !important; margin: 0 !important; padding: 0 !important; }
            #saleDetailsModal .no-print { display: none !important; }
            .sales-invoice-table-wrap { overflow: visible !important; }
            .sales-invoice-header { min-height: 48px !important; padding: 4px 10px !important; border-radius: 4px !important; }
            .sales-invoice-header::after { display: none !important; }
            .sales-invoice-logo { max-height: 40px !important; width: min(42%, 180px) !important; }
            .sales-invoice-title { font-size: 14px !important; }
            .sales-invoice-kicker { margin-bottom: 1px !important; font-size: 12px !important; letter-spacing: .06em !important; }
            .sales-invoice-reference { margin-top: 1px !important; padding: 1px 5px !important; font-size: 12px !important; }
            .sales-invoice-meta { gap: 6px !important; margin: 5px 0 6px !important; }
            .sales-invoice-meta-card { min-height: 48px !important; gap: 4px !important; padding: 5px 8px !important; border-width: 1px !important; border-radius: 4px !important; }
            .sales-invoice-meta-row, .sales-customer-meta-row { grid-template-columns: minmax(72px, 28%) minmax(0, 1fr) !important; gap: 5px !important; }
            .sales-invoice-meta-row > span, .sales-invoice-meta-row > strong,
            .sales-customer-meta-row > span, .sales-customer-meta-row > strong { font-size: 12px !important; line-height: 1.1 !important; }
            .sales-invoice-item-page + .sales-invoice-item-page { break-before: page; page-break-before: always; margin-top: 0 !important; }
            .sales-invoice-item-page { break-inside: avoid; page-break-inside: avoid; }
            .sales-invoice-continuation-title { margin: 0 0 2px !important; font-size: 12px !important; }
            .sales-invoice-table { width: 100% !important; min-width: 0 !important; table-layout: fixed; border-radius: 4px !important; }
            .sales-invoice-table th, .sales-invoice-table td { padding: 1px 4px !important; font-size: 12px !important; line-height: 1 !important; }
            .sales-invoice-table .invoice-number { width: 5%; }
            .sales-invoice-table .invoice-qty { width: 11%; }
            .sales-invoice-table .invoice-unit { width: 10%; }
            .sales-invoice-table .invoice-amount { width: 17%; }
            .sales-invoice-table td { overflow-wrap: anywhere; }
            .sales-invoice-table td:nth-child(2) { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
            .sales-invoice-qty-text { display: inline !important; }
            .sales-invoice-unit-text { display: inline !important; }
            .sales-invoice-table tr, .sales-invoice-meta-card, .sales-invoice-bottom { break-inside: avoid; page-break-inside: avoid; }
            .sales-invoice-bottom { margin: 5px 0 0 !important; }
            .sales-invoice-bottom-row { gap: 8px !important; }
            .sales-invoice-bank-details { min-height: 50px !important; padding: 5px 10px !important; border-left-width: 3px !important; border-radius: 0 4px 4px 0 !important; }
            .sales-invoice-bank-details h3, .sales-invoice-bank-details p,
            .sales-invoice-thank-you, .sales-invoice .sales-invoice-total-label { font-size: 12px !important; }
            .sales-invoice .sales-invoice-total { flex-basis: 38% !important; min-height: 50px !important; padding: 5px 10px !important; box-shadow: none !important; }
            .sales-invoice .sales-invoice-total-value { font-size: 14px !important; }
            .sales-invoice-thank-you { margin: 5px 0 0 !important; }
        }
        @media (max-width: 560px) {
            .sales-invoice { padding: 8px; }
            .sales-invoice-header { min-height: 105px; gap: 10px; padding: 16px; }
            .sales-invoice-logo { max-height: 70px; }
            .sales-invoice-kicker { font-size: 8px; }
            .sales-invoice-reference { font-size: 9px; }
            .sales-invoice-meta { grid-template-columns: 1fr; gap: 8px; }
            .sales-invoice-meta-card { min-height: 108px; gap: 14px; padding: 14px 16px; border-radius: 14px; }
            .sales-invoice-meta-row, .sales-customer-meta-row { grid-template-columns: minmax(90px, 35%) minmax(0, 1fr); gap: 8px; }
            .sales-invoice-meta-row > span, .sales-customer-meta-row > span,
            .sales-invoice-meta-row > strong, .sales-customer-meta-row > strong { font-size: 12px; }
            .sales-invoice-table th, .sales-invoice-table td { padding: 9px 6px; font-size: 12px; }
            .sales-invoice-design-5 { padding: 12px; }
            .sales-invoice-design-5 .sales-invoice-meta-card { min-height: 110px; }
            .sales-invoice-bottom-row { flex-direction: column; }
            .sales-invoice .sales-invoice-total { flex: 1 1 auto; width: 100%; min-height: 82px; padding: 14px 17px; }
            .sales-invoice-bank-details { padding: 14px 16px; }
        }
        @media (max-width: 640px) {
            #view #purchaseLineTable { width: 100%; min-width: 0; table-layout: fixed; }
            #purchaseLineTable th, #purchaseLineTable td { padding: 7px 5px; font-size: 11px; }
            #purchaseLineTable th { font-size: 9px; letter-spacing: 0; }
            #purchaseLineTable th:nth-child(1), #purchaseLineTable td:nth-child(1) { width: 30%; }
            #purchaseLineTable th:nth-child(3), #purchaseLineTable td:nth-child(3) { width: 14%; }
            #purchaseLineTable th:nth-child(4), #purchaseLineTable td:nth-child(4) { width: 18%; }
            #purchaseLineTable th:nth-child(5), #purchaseLineTable td:nth-child(5) { width: 18%; }
            #purchaseLineTable th:nth-child(8), #purchaseLineTable td:nth-child(8) { width: 12%; }
            #purchaseLineTable th:nth-child(9), #purchaseLineTable td:nth-child(9) { width: 8%; }
            #purchaseLineTable th:nth-child(1) { white-space: normal; line-height: 1.15; overflow-wrap: anywhere; }
            #purchaseLineTable th:nth-child(2), #purchaseLineTable td:nth-child(2),
            #purchaseLineTable th:nth-child(2), #purchaseLineTable td:nth-child(2),
            #purchaseLineTable th:nth-child(6), #purchaseLineTable td:nth-child(6),
            #purchaseLineTable th:nth-child(7), #purchaseLineTable td:nth-child(7) { display: none; }
            #purchaseLineTable input, #purchaseLineTable select { min-width: 0; min-height: 38px; padding: 5px 2px; font-size: 11px; }
            #purchaseLineTable td:last-child .btn { width: 24px; min-height: 32px; padding: 2px; }
            #purchaseLineTableWrap { overflow-x: auto; }
            #purchaseItemEntry { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
            #purchaseItemEntry .purchase-product-field,
            #purchaseItemEntry .purchase-add-field { grid-column: 1 / -1; }
            #purchaseItemEntry .purchase-unit-field,
            #purchaseItemEntry .purchase-average-field,
            #purchaseItemEntry .purchase-margin-field { display: none; }
            #purchaseItemEntry .purchase-add-field .btn { width: 100%; }
            .purchase-item-panel { padding: 12px; }
            .purchase-item-entry-wrap { overflow: visible; }
            .purchase-order-items-title { margin-top: 16px !important; }
        }
        .purchase-item-builder { min-width: 0; }
        .purchase-item-entry-wrap { margin-bottom: 20px; }
        .purchase-item-panel { padding: 14px; border-color: var(--line) !important; background: var(--surface-muted); }
        .purchase-item-panel-heading { display: flex; align-items: center; gap: 9px; margin-bottom: 12px; }
        .purchase-item-panel-heading i { color: var(--accent); font-size: 18px; }
        .purchase-item-panel-heading h4 { margin: 0; font: 600 15px "Space Grotesk", sans-serif; }
        .purchase-item-panel-heading small { color: var(--muted); }
        .purchase-item-entry {
            display: grid;
            grid-template-columns: minmax(220px, 2fr) minmax(80px, .7fr) minmax(80px, .7fr) minmax(120px, 1fr) minmax(110px, .9fr) minmax(130px, 1.1fr) minmax(85px, .8fr) minmax(96px, .9fr);
            align-items: end;
            gap: 8px;
            margin: 0;
            width: 100%;
        }
        .purchase-item-entry label { min-width: 0; gap: 5px !important; color: var(--muted) !important; font-size: 11px !important; font-weight: 600 !important; }
        .purchase-item-entry input, .purchase-item-entry select { min-width: 0; min-height: 40px !important; padding: 8px 10px !important; }
        .purchase-item-entry .input-group { flex-wrap: nowrap; }
        #view .purchase-item-entry .input-group .form-control { flex: 1 1 auto; width: 1%; min-width: 0; }
        .purchase-item-entry .input-group-text { min-height: 40px; color: var(--muted); background: var(--surface); }
        .purchase-item-entry output { display: flex; align-items: center; min-height: 40px; padding: 8px 10px; border: 1px solid var(--line); border-radius: 8px; color: var(--text); background: var(--surface); font-weight: 600; }
        .purchase-item-entry > .btn { min-height: 40px; white-space: nowrap; }
        .purchase-product-search { position: relative; min-width: 0; }
        .purchase-product-search .input-group { flex-wrap: nowrap; }
        .purchase-product-search .input-group-text { border-color: var(--line); }
        .purchase-product-search input { width: 100%; }
        .purchase-product-results { position: absolute; z-index: 20; top: calc(100% + 4px); right: 0; left: 0; max-height: 240px; overflow-y: auto; border: 1px solid var(--line); border-radius: 8px; background: var(--surface); box-shadow: 0 8px 20px rgba(0, 0, 0, .16); }
        .purchase-product-results[hidden] { display: none; }
        .purchase-product-option { display: flex; flex-direction: column; width: 100%; padding: 9px 11px; border: 0; border-bottom: 1px solid var(--line); background: transparent; color: var(--text); text-align: left; }
        .purchase-product-option:last-child { border-bottom: 0; }
        .purchase-product-option:hover, .purchase-product-option:focus { background: var(--surface-muted); outline: 0; }
        .purchase-product-option small { color: var(--muted); font-size: 11px; }
        .purchase-order-items-title { margin: 0 0 10px; font: 600 15px "Space Grotesk", sans-serif; }
        #purchaseLineTable { table-layout: fixed; }
        #purchaseLineTable input, #purchaseLineTable select { min-width: 0; }
        .purchase-detail-page .purchase-detail-meta { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 20px 24px; }
        .purchase-detail-page .purchase-detail-field small { display: block; margin-bottom: 4px; color: var(--muted); font-size: 11px; text-transform: uppercase; letter-spacing: .04em; }
        .purchase-detail-page .purchase-detail-field strong { display: block; overflow-wrap: anywhere; font-weight: 600; }
        .purchase-detail-page .purchase-detail-doc { display: inline-flex; align-items: center; gap: 6px; margin: 4px 8px 4px 0; padding: 5px 10px; border: 1px solid var(--accent); border-radius: 20px; color: var(--accent); text-decoration: none; font-size: 12px; }
        .purchase-detail-page .purchase-detail-tabs { display: flex; gap: 8px; padding: 0 16px; border-bottom: 1px solid var(--line); }
        .purchase-detail-page .purchase-detail-tab { padding: 13px 20px; border-bottom: 2px solid var(--accent); color: var(--accent); font-weight: 600; }
        .purchase-detail-page .purchase-detail-items th { white-space: nowrap; }
        .purchase-detail-page .purchase-detail-items .purchase-detail-qty,
        .purchase-detail-page .purchase-detail-items .purchase-detail-price,
        .purchase-detail-page .purchase-detail-items .purchase-detail-total,
        .purchase-detail-page .purchase-detail-items .purchase-detail-margin { text-align: right; white-space: nowrap; }
        .purchase-detail-page .purchase-detail-items tfoot td { background: var(--surface-muted); font-weight: 700; }
        .purchase-module { display: grid; width: min(100%, 1500px); gap: 16px; margin-inline: auto; }
        .purchase-module > .cards { gap: 12px; margin: 0; }
        .purchase-module > .card { margin: 0; }
        .purchase-module .purchase-metric-card { display: flex; min-height: 104px; align-items: center; gap: 14px; padding: 18px; border-top: 3px solid var(--accent); }
        .purchase-module .purchase-metric-icon { display: grid; flex: 0 0 42px; width: 42px; height: 42px; place-items: center; border-radius: 11px; color: var(--accent); background: var(--surface-muted); font-size: 19px; }
        .purchase-module .purchase-metric-card .metric { margin-top: 3px; font-size: 23px; }
        .purchase-module .purchase-section-heading { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 16px; }
        .purchase-module .purchase-section-heading h3 { margin: 0; }
        .purchase-module .purchase-section-heading p { margin: 4px 0 0; color: var(--muted); font-size: 12px; }
        .purchase-module .purchase-orders-card { padding: 20px; }
        .purchase-module .purchase-filter-panel { margin-bottom: 16px; padding: 14px; border: 1px solid var(--line); border-radius: 10px; background: var(--surface-muted); }
        .purchase-module .purchase-filter-title { display: flex; align-items: center; gap: 8px; margin-bottom: 10px; color: var(--text); font-size: 13px; font-weight: 600; }
        .purchase-module .purchase-filter-title i { color: var(--accent); }
        .purchase-module .purchase-filter-panel .row { row-gap: 10px; }
        .purchase-module .purchase-form-card { padding: 20px; border-top: 3px solid var(--accent); }
        .purchase-module .purchase-form-heading { display: flex; align-items: flex-start; gap: 12px; }
        .purchase-module .purchase-form-heading > i { color: var(--accent); font-size: 20px; }
        .purchase-module .purchase-form-heading h3 { margin: 0 0 4px; }
        .purchase-module .purchase-form-heading p { margin: 0; color: var(--muted); font-size: 12px; }
        .purchase-module .purchase-form-grid { gap: 16px; }
        .purchase-module .purchase-form-grid > label:not(.col-12) { align-content: start; }
        .purchase-module .purchase-form-grid > .purchase-item-builder { grid-column: 1 / -1; }
        .purchase-module .purchase-form-submit { grid-column: 1 / -1; display: flex; justify-content: flex-end; padding-top: 14px; border-top: 1px solid var(--line); }
        .purchase-module .purchase-form-submit .btn { min-height: 42px; padding-inline: 20px; }
        .purchase-module .purchase-table-wrap { border-radius: 10px; }
        .purchase-module #purchaseOrderRows tr[data-order] > td { padding-top: 13px; padding-bottom: 13px; }
        .purchase-module .purchase-detail-heading { padding-bottom: 4px; }
        .purchase-module .purchase-detail-heading h3 { margin: 2px 0 0; }
        .purchase-module .purchase-detail-meta { padding: 20px; }
        .purchase-module .purchase-detail-meta .purchase-detail-field { min-height: 46px; }
        .purchase-module .purchase-detail-items th { padding-block: 13px; }
        .purchase-module .purchase-detail-items td { padding-block: 15px; }
        .purchase-return-mode { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 16px; }
        .purchase-return-mode .btn { min-width: 150px; }
        .purchase-return-total { display: flex; align-items: center; justify-content: space-between; gap: 16px; padding: 16px; border: 1px solid var(--line); border-radius: 10px; background: var(--surface-muted); }
        .purchase-return-total strong { color: var(--accent); font: 700 20px "Space Grotesk", sans-serif; }
        .purchase-order-total { align-items: stretch; }
        .purchase-order-total-grid { display: grid; flex: 1; grid-template-columns: repeat(auto-fit, minmax(130px, 1fr)); gap: 12px; }
        .purchase-order-total-grid > div { display: grid; gap: 4px; }
        .purchase-order-total-grid small { color: var(--muted); }
        .purchase-order-total-grid strong { color: var(--text); font-size: 15px; }
        .purchase-order-total-grid .purchase-order-grand-total strong { color: var(--accent); font-size: 20px; }
        .purchase-return-table { min-width: 780px; }
        .purchase-return-table .return-qty { width: 96px; }
        .purchase-return-stock { color: var(--muted); font-size: 11px; }
        .purchase-return-type-badge { display: inline-flex; align-items: center; gap: 5px; padding: 4px 9px; border: 1px solid var(--line); border-radius: 20px; font-size: 11px; font-weight: 600; }
        .supplier-summary-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 210px), 1fr)); gap: 12px; }
        .supplier-summary-card { display: flex; align-items: center; gap: 12px; padding: 16px; border: 1px solid var(--line); border-radius: 10px; background: var(--surface-muted); }
        .supplier-summary-card i { color: var(--accent); font-size: 20px; }
        .supplier-summary-card strong { display: block; font: 700 19px "Space Grotesk", sans-serif; }
        .supplier-table { min-width: 620px; }
        .supplier-balance { font-weight: 700; white-space: nowrap; }
        @media (max-width: 700px) {
            .purchase-detail-page .purchase-detail-meta { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; }
        }
        @media (max-width: 640px) {
            .purchase-module { gap: 12px; }
            .purchase-module .purchase-orders-card,
            .purchase-module .purchase-form-card { padding: 15px; }
            .purchase-module .purchase-section-heading { align-items: stretch; }
            .purchase-module .purchase-section-heading > .d-flex { justify-content: flex-end; }
            .purchase-module .purchase-filter-panel { padding: 11px; }
            .purchase-module .purchase-form-submit .btn { width: 100%; }
            .purchase-module .purchase-detail-actions { width: 100%; }
            .purchase-module .purchase-detail-actions .btn { flex: 1 1 auto; }
            .purchase-module .purchase-detail-meta { padding: 15px; }
        }
        @media print {
            body.purchase-detail-print * { visibility: hidden !important; }
            body.purchase-detail-print #purchaseDetailPage,
            body.purchase-detail-print #purchaseDetailPage * { visibility: visible !important; }
            body.purchase-detail-print #purchaseDetailPage { position: absolute !important; inset: 0 !important; width: 100% !important; max-width: none !important; }
            body.purchase-detail-print #purchaseDetailPage .purchase-detail-actions,
            body.purchase-detail-print #purchaseDetailPage .purchase-detail-back { display: none !important; }
            body.purchase-detail-print #purchaseDetailPage .card { break-inside: avoid; box-shadow: none !important; }
            body.purchase-detail-print #purchaseDetailPage .purchase-detail-table-wrap { overflow: visible !important; }
            body.purchase-detail-print #purchaseDetailPage table { min-width: 0 !important; }
            body.purchase-return-print * { visibility: hidden !important; }
            body.purchase-return-print #purchaseReturnDetailPage,
            body.purchase-return-print #purchaseReturnDetailPage * { visibility: visible !important; }
            body.purchase-return-print #purchaseReturnDetailPage { position: absolute !important; inset: 0 !important; width: 100% !important; max-width: none !important; }
            body.purchase-return-print #purchaseReturnDetailPage .btn { display: none !important; }
            body.purchase-return-print #purchaseReturnDetailPage .card { break-inside: avoid; box-shadow: none !important; }
        }
        @media (max-width: 900px) { .form-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 900px) {
            header.topbar { align-items: flex-start; flex-direction: column; gap: 14px; }
            .header-actions { width: 100%; flex-wrap: wrap; }
            #shopSelect { width: 100%; min-width: 0; }
        }
        @media (max-width: 900px) {
            aside { position: relative; width: 100%; padding: 15px 12px 10px; }
            .brand { padding: 0 6px 12px; }
            aside h1 { font-size: 20px; }
            #nav { display: flex !important; flex-direction: column; flex-wrap: nowrap; gap: 2px; max-height: 48vh; overflow-y: auto; }
            #nav .nav-link, #nav .nav-group-toggle { width: 100%; min-width: 0; min-height: 38px; padding: 7px 10px; white-space: normal; }
            main.app-main { width: 100%; margin-left: 0; padding: 20px 14px; }
            .form-grid { grid-template-columns: 1fr; }
            .card { padding: 15px; }
            #view th, #view td { padding: 10px 9px; }
            #view .card > .pos-grid { flex-direction: column; }
            #view .card > .pos-grid > div { width: 100%; flex: auto !important; }
        }
        @media (max-width: 1180px) {
            .pos-workspace { grid-template-columns: minmax(0, 1.35fr) minmax(300px, .9fr); gap: 12px; }
            .pos-catalog-panel { padding: 14px; }
            .pos-product-grid { grid-template-columns: repeat(auto-fill, minmax(135px, 1fr)); }
            main.app-main { padding-inline: clamp(14px, 2vw, 28px); }
        }
        @media (max-width: 900px) {
            .pos-workspace { grid-template-columns: minmax(0, 1fr); }
            .pos-current-sale { position: static; }
            .pos-cart-content { max-height: 390px; }
            .pos-product-grid { max-height: none; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); }
        }
        @media (max-width: 560px) {
            main.app-main { padding: 14px 10px; }
            header.topbar { margin-bottom: 16px; }
            #title { font-size: 23px; }
            #view .pos-heading { align-items: flex-start; flex-direction: column; gap: 8px; margin-bottom: 12px; }
            #view .pos-heading h3 { font-size: 21px; }
            .pos-catalog-panel { padding: 11px; border-radius: 12px; }
            .pos-catalog-tools { grid-template-columns: minmax(0, 1fr); gap: 8px; }
            .pos-scan-hint { display: none; }
            .pos-category-list { gap: 6px; margin: 11px 0 13px; }
            .pos-category-button { min-height: 36px; padding: 6px 10px; }
            .pos-product-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 8px; }
            .pos-product-card { padding: 8px; border-radius: 11px; }
            .pos-product-visual { height: 68px; margin-bottom: 7px; }
            .pos-product-visual i { font-size: 27px; }
            .pos-product-name { min-height: 32px; font-size: 11px; }
            .pos-product-price { font-size: 12px; }
            .pos-add-button { min-height: 30px; padding: 4px 7px; }
            .pos-current-sale { border-radius: 12px; }
            .pos-cart-content { max-height: 42vh; padding-inline: 11px; }
            .pos-current-sale-header { padding: 12px; }
            .pos-current-sale-title { font-size: 15px; }
            .pos-cart-item { gap: 6px; }
            .pos-cart-item-controls { flex-wrap: wrap; }
        }
        :root {
            --bs-primary: #2563eb;
            --bs-primary-rgb: 37, 99, 235;
            --accent: #2563eb;
            --accent-dark: #1d4ed8;
            --sidebar: #101b32;
            --bg: #f5f7fb;
            --surface: #fff;
            --surface-muted: #f7f9fc;
            --line: #e4e9f1;
            --text: #17233b;
            --muted: #748198;
            --bs-body-color: #17233b;
            --bs-border-color: #e4e9f1;
        }
        body { background: var(--bg); color: var(--text); font-family: "DM Sans", sans-serif; }
        aside { background: var(--sidebar); box-shadow: 8px 0 30px rgba(16, 27, 50, .09); }
        .brand { padding: 4px 12px 23px; }
        aside h1 { font-size: 22px; letter-spacing: -.04em; }
        aside small { color: #a7b5cf; }
        #nav { gap: 5px; }
        #nav .nav-link, #nav .nav-group-toggle { min-height: 42px; border-radius: 9px; color: #c4cde0; }
        #nav .nav-link i, #nav .nav-group-toggle > i:first-child { color: #8d9bb5; }
        #nav .nav-link.active { background: #2563eb; box-shadow: 0 5px 14px rgba(37, 99, 235, .28); }
        #nav .nav-link:hover, #nav .nav-group-toggle:hover { background: #1b2a46; }
        #nav .nav-group-items { padding-left: 12px; }
        #nav .nav-group-items .nav-link { min-height: 38px; }
        main.app-main { padding-top: 25px; padding-bottom: 44px; }
        header.topbar { margin-bottom: 22px; }
        #title { color: var(--text); font-size: 25px; letter-spacing: -.045em; }
        .header-actions { gap: 8px; }
        .header-actions .btn { width: 40px; height: 40px; display: inline-grid; place-items: center; padding: 0; }
        #shopSelect { min-height: 40px; border-radius: 9px; }
        .btn { border-radius: 9px; }
        .btn-primary {
            --bs-btn-bg: var(--accent);
            --bs-btn-border-color: var(--accent);
            --bs-btn-hover-bg: var(--accent-dark);
            --bs-btn-hover-border-color: var(--accent-dark);
            --bs-btn-active-bg: var(--accent-dark);
            --bs-btn-active-border-color: var(--accent-dark);
            --bs-btn-disabled-bg: var(--accent);
            --bs-btn-disabled-border-color: var(--accent);
        }
        .btn:focus-visible, .form-control:focus-visible, .form-select:focus-visible { outline-color: rgba(37, 99, 235, .32); }
        .form-control, .form-select, .input-group-text { border-color: var(--line); border-radius: 9px; }
        #view .card, #view .dashboard-panel {
            border: 1px solid var(--line);
            border-radius: 14px;
            background: var(--surface);
            box-shadow: 0 5px 22px rgba(27, 45, 77, .035);
        }
        #view h3 { color: var(--text); font: 600 17px "Space Grotesk", sans-serif; letter-spacing: -.025em; }
        #view .table { --bs-table-color: var(--text); --bs-table-bg: transparent; --bs-table-border-color: var(--line); }
        #view .table > :not(caption) > * > * { padding: 12px 11px; }
        #view .table thead th { color: var(--muted); background: var(--surface-muted); font-size: 10px; font-weight: 700; letter-spacing: .055em; text-transform: uppercase; }
        #view .table tbody tr:hover > * { --bs-table-bg: var(--surface-muted); }
        .dashboard-welcome {
            display: flex; align-items: center; justify-content: space-between; gap: 20px;
            margin: 0 0 20px; padding: 23px 26px; border: 1px solid #dfe8f8; border-radius: 16px;
            background: linear-gradient(112deg, #fff 0%, #fff 60%, #f0f5ff 100%);
        }
        .dashboard-welcome h3 { margin: 8px 0 4px !important; font-size: 24px !important; }
        .dashboard-welcome p { margin: 0; color: var(--muted); font-size: 13px; }
        .dashboard-eyebrow, .dashboard-panel-kicker { color: #5574ad; font-size: 10px; font-weight: 700; letter-spacing: .12em; }
        .dashboard-eyebrow { display: inline-flex; align-items: center; gap: 7px; }
        .dashboard-eyebrow i { color: #e6a23c; font-size: 14px; }
        .dashboard-shortcuts { display: flex; flex-wrap: wrap; justify-content: flex-end; gap: 8px; }
        .dashboard-shortcuts .btn { min-height: 40px; padding-inline: 14px; font-size: 12px; }
        .dashboard-metrics { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; margin-bottom: 15px; }
        .dashboard-metric-card {
            position: relative; display: flex; min-width: 0; min-height: 122px; align-items: flex-start; gap: 13px;
            padding: 17px; overflow: hidden; border: 1px solid var(--line); border-radius: 13px; background: var(--surface);
            box-shadow: 0 4px 16px rgba(27, 45, 77, .03); transition: transform .16s ease, box-shadow .16s ease, border-color .16s ease;
        }
        .dashboard-metric-card[data-dashboard-metric-page] { cursor: pointer; }
        .dashboard-metric-card[data-dashboard-metric-page]:hover { transform: translateY(-2px); border-color: #c6d6f5; box-shadow: 0 10px 24px rgba(27, 45, 77, .08); }
        .dashboard-metric-card:focus-visible { outline: 3px solid rgba(37, 99, 235, .35); outline-offset: 2px; }
        .dashboard-metric-icon { display: grid; flex: 0 0 40px; width: 40px; height: 40px; place-items: center; border-radius: 11px; color: #2563eb; background: #edf3ff; font-size: 18px; }
        .dashboard-metric-copy { display: grid; min-width: 0; gap: 3px; }
        .dashboard-metric-label { color: #59677f; font-size: 11px; font-weight: 600; }
        .dashboard-metric-value { overflow: hidden; color: var(--text); font: 700 clamp(20px, 2vw, 25px) "Space Grotesk", sans-serif; letter-spacing: -.04em; text-overflow: ellipsis; white-space: nowrap; }
        .dashboard-metric-copy small { color: var(--muted); font-size: 10px; }
        .dashboard-metric-index { position: absolute; right: 12px; bottom: 8px; color: #e3e8f1; font: 600 11px "Space Grotesk", sans-serif; }
        .tone-green .dashboard-metric-icon { color: #16845d; background: #eaf7f0; }
        .tone-violet .dashboard-metric-icon { color: #7255c7; background: #f1edfc; }
        .tone-teal .dashboard-metric-icon { color: #078a89; background: #e8f8f6; }
        .tone-orange .dashboard-metric-icon { color: #c67a13; background: #fff5e6; }
        .tone-rose .dashboard-metric-icon { color: #cb5269; background: #fff0f2; }
        .dashboard-chart-grid { display: grid; grid-template-columns: minmax(0, 1.55fr) minmax(280px, .85fr); gap: 14px; margin-bottom: 14px; }
        .dashboard-panel { min-width: 0; margin: 0; padding: 19px; }
        .dashboard-panel-heading { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; margin-bottom: 12px; }
        .dashboard-panel-heading h3 { margin: 4px 0 2px !important; }
        .dashboard-panel-heading p { margin: 0; color: var(--muted); font-size: 11px; }
        .dashboard-panel-icon { display: grid; flex: 0 0 36px; width: 36px; height: 36px; place-items: center; border-radius: 10px; color: #2563eb; background: #edf3ff; }
        .dashboard-panel-icon.expense-icon { color: #d1842f; background: #fff4e5; }
        .dashboard-chart-summary { display: flex; align-items: baseline; gap: 8px; margin: 10px 0 -3px; }
        .dashboard-chart-summary strong { color: var(--text); font: 700 22px "Space Grotesk", sans-serif; }
        .dashboard-chart-summary span { color: var(--muted); font-size: 11px; }
        .dashboard-sales-chart { display: block; width: 100%; height: auto; margin: 5px 0 0; overflow: visible; }
        .dashboard-chart-gridline { stroke: var(--line); stroke-dasharray: 4 5; stroke-width: 1; }
        .dashboard-chart-area { fill: url(#dashboardSalesFill); }
        .dashboard-chart-line { fill: none; stroke: #2563eb; stroke-linecap: round; stroke-linejoin: round; stroke-width: 3; }
        .dashboard-chart-dot { fill: var(--surface); stroke: #2563eb; stroke-width: 2; }
        .dashboard-chart-labels { display: flex; justify-content: space-between; gap: 5px; color: var(--muted); font-size: 9px; }
        .dashboard-expense-chart { display: grid; grid-template-columns: repeat(7, minmax(0, 1fr)); align-items: end; gap: 8px; min-height: 190px; padding-top: 12px; }
        .dashboard-expense-day { display: grid; grid-template-rows: 18px 1fr 16px; align-items: end; gap: 7px; min-width: 0; height: 164px; text-align: center; }
        .dashboard-expense-day strong { overflow: hidden; color: var(--muted); font-size: 9px; font-weight: 600; text-overflow: ellipsis; white-space: nowrap; }
        .dashboard-expense-day small { color: var(--muted); font-size: 9px; }
        .dashboard-expense-track { display: flex; height: 120px; align-items: flex-end; overflow: hidden; border-radius: 6px; background: var(--surface-muted); }
        .dashboard-expense-track span { display: block; width: 100%; min-height: 0; border-radius: 6px 6px 2px 2px; background: linear-gradient(180deg, #f3a64b, #f6c885); }
        .dashboard-lists-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; margin-bottom: 14px; }
        .dashboard-panel-heading-icon { margin: 4px 2px 0 0; color: #d19639; font-size: 19px; }
        .dashboard-product-list, .dashboard-stock-list { display: grid; }
        .dashboard-product-row { display: grid; grid-template-columns: 29px minmax(0, 1fr) auto; align-items: center; gap: 10px; padding: 11px 0; border-top: 1px solid var(--line); }
        .dashboard-product-rank { display: grid; width: 28px; height: 28px; place-items: center; border-radius: 8px; color: #5574ad; background: #f0f4fc; font-size: 10px; font-weight: 700; }
        .dashboard-product-info { display: grid; min-width: 0; gap: 3px; }
        .dashboard-product-info strong { overflow: hidden; color: var(--text); font-size: 11px; text-overflow: ellipsis; white-space: nowrap; }
        .dashboard-product-info > span:nth-child(2) { color: var(--muted); font-size: 10px; }
        .dashboard-product-track { display: block; height: 4px; overflow: hidden; border-radius: 8px; background: var(--surface-muted); }
        .dashboard-product-track i { display: block; height: 100%; border-radius: inherit; background: #4b7df0; }
        .dashboard-product-total { color: var(--text); font-size: 11px; white-space: nowrap; }
        .dashboard-stock-row { display: grid; grid-template-columns: minmax(0, 1fr) auto auto; align-items: center; gap: 10px; min-height: 49px; border-top: 1px solid var(--line); }
        .dashboard-stock-product { display: flex; min-width: 0; align-items: center; gap: 9px; }
        .dashboard-stock-product i { color: #8b9bb4; }
        .dashboard-stock-product strong { overflow: hidden; font-size: 11px; text-overflow: ellipsis; white-space: nowrap; }
        .dashboard-stock-quantity { color: #9a671b; font-size: 11px; font-weight: 700; white-space: nowrap; }
        .dashboard-stock-quantity.is-out { color: #c23e4c; }
        .dashboard-stock-quantity small, .dashboard-stock-min { color: var(--muted); font-size: 10px; font-weight: 500; }
        .dashboard-stock-min { white-space: nowrap; }
        .dashboard-empty-state { display: flex; min-height: 125px; align-items: center; justify-content: center; gap: 10px; padding: 18px; color: var(--muted); font-size: 11px; text-align: center; }
        .dashboard-empty-state i { color: #93a2b9; font-size: 17px; }
        .dashboard-transactions-panel { padding-bottom: 7px; }
        .dashboard-transaction-table-wrap { overflow-x: auto; }
        .dashboard-transaction-table { min-width: 600px; margin: 0; font-size: 11px; }
        .dashboard-transaction-table tbody td { height: 54px; }
        .dashboard-transaction-table tbody td:nth-child(3) { font-weight: 700; white-space: nowrap; }
        .dashboard-transaction-table td:nth-child(2) strong, .dashboard-transaction-table td:nth-child(2) small { display: block; }
        .dashboard-transaction-table td:nth-child(2) small { margin-top: 2px; color: var(--muted); font-size: 10px; }
        .dashboard-transaction-type { display: inline-flex; align-items: center; gap: 5px; padding: 5px 8px; border-radius: 20px; color: #2456b4; background: #edf3ff; font-size: 10px; font-weight: 600; }
        .dashboard-transaction-type.expense { color: #a56919; background: #fff5e8; }
        .dashboard-transaction-type.purchase { color: #16845d; background: #eaf7f0; }
        .dashboard-view-sale { color: #5574ad; border: 1px solid var(--line); }
        .dashboard-data-note { display: flex; align-items: flex-start; gap: 8px; margin: 12px 2px 0; color: var(--muted); font-size: 10px; }
        .dashboard-data-note i { margin-top: 1px; color: #6381b7; }
        :root[data-theme="dark"] .dashboard-welcome { border-color: var(--line); background: linear-gradient(112deg, var(--surface) 0%, var(--surface) 60%, var(--surface-muted) 100%); }
        :root[data-theme="dark"] .dashboard-metric-label { color: var(--muted); }
        :root[data-theme="dark"] .dashboard-metric-index { color: #34445d; }
        :root[data-theme="dark"] .dashboard-product-rank { color: #a9c2f5; background: #25344d; }
        :root[data-theme="dark"] .dashboard-view-sale { color: #bfd0f2; background: #25344d; }
        @media (max-width: 1100px) {
            .dashboard-metrics { grid-template-columns: repeat(3, minmax(0, 1fr)); }
            .dashboard-chart-grid { grid-template-columns: minmax(0, 1.2fr) minmax(280px, .8fr); }
        }
        @media (max-width: 900px) {
            .dashboard-metrics { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .dashboard-chart-grid, .dashboard-lists-grid { grid-template-columns: minmax(0, 1fr); }
            .dashboard-welcome { align-items: flex-start; flex-direction: column; }
            .dashboard-shortcuts { justify-content: flex-start; }
        }
        @media (max-width: 560px) {
            .dashboard-metrics { grid-template-columns: minmax(0, 1fr); gap: 9px; }
            .dashboard-metric-card { min-height: 96px; padding: 14px; }
            .dashboard-welcome { padding: 19px; }
            .dashboard-welcome h3 { font-size: 20px !important; }
            .dashboard-shortcuts { width: 100%; }
            .dashboard-shortcuts .btn { flex: 1 1 auto; }
            .dashboard-panel { padding: 15px; }
            .dashboard-expense-chart { gap: 5px; }
            .dashboard-expense-day strong { font-size: 8px; }
            .dashboard-stock-row { grid-template-columns: minmax(0, 1fr) auto; }
            .dashboard-stock-min { display: none; }
        }
    </style>
    <script>
        try {
            document.documentElement.dataset.theme = localStorage.getItem('xisaabiye-theme') === 'dark' ? 'dark' : 'light';
        } catch (error) {
            console.error('Unable to load the saved display theme.', error);
            document.documentElement.dataset.theme = 'light';
        }
    </script>
</head>
<body>
    <section id="authScreen" class="auth-screen">
        <div class="card auth-panel">
            <div class="mb-4">
                <h1 class="h3 mb-1"><i class="bi bi-diamond-half me-2" aria-hidden="true"></i>Xisaabiye</h1>
                <p class="muted mb-0">Secure shop access</p>
            </div>
            <div id="authFormHost"></div>
        </div>
    </section>
    <div id="appShell" class="d-none">
    <aside>
        <div class="brand">
        <h1 id="brandText"><i class="bi bi-diamond-half" aria-hidden="true"></i> Xisaabiye</h1>
        <img id="adminBrandLogo" class="admin-brand-logo d-none" alt="Xisaabiye Accounting & Business Solutions">
        <small>Secure shop access</small>
        </div>
        <nav id="nav" class="nav flex-column"></nav>
    </aside>
    <main class="container-fluid app-main">
        <header class="topbar">
            <div>
                <h2 id="title">Dashboard</h2>
                <div class="muted d-none" id="subtitle"></div>
            </div>
            <div class="header-actions">
                <span id="currentUserLabel" class="muted"></span>
                <div id="shopPicker"><select id="shopSelect" class="form-select" aria-label="Select shop"></select></div>
                <button class="btn btn-outline-secondary" id="themeToggle" type="button" aria-label="Switch to night mode" aria-pressed="false" title="Switch to night mode"><i class="bi bi-moon-stars" aria-hidden="true"></i></button>
                <button class="btn btn-outline-secondary" id="refreshBtn" type="button" aria-label="Refresh" title="Refresh"><i class="bi bi-arrow-clockwise" aria-hidden="true"></i></button>
                <button class="btn btn-outline-secondary" id="logoutBtn" type="button" aria-label="Log out" title="Log out"><i class="bi bi-box-arrow-right" aria-hidden="true"></i></button>
            </div>
        </header>
        <section id="view"></section>
    </main>

    <div class="modal fade" id="posCheckoutModal" tabindex="-1" aria-labelledby="posCheckoutTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form class="modal-content" id="posCheckoutForm">
                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="posCheckoutTitle">Complete Sale</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="posCheckoutFields" class="d-grid gap-3"></div>
                    <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                        <span class="muted">Order total</span>
                        <strong class="fs-5" id="posCheckoutTotal">$0.00</strong>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button class="btn btn-primary" type="submit">Complete Sale</button>
                </div>
            </form>
        </div>
    </div>
    <div class="modal fade" id="saleDetailsModal" tabindex="-1" aria-labelledby="saleDetailsTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <div>
                        <h2 class="modal-title fs-5" id="saleDetailsTitle">Sale details</h2>
                        <div class="small muted" id="saleDetailsSubtitle"></div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="saleDetailsBody"></div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary no-print" id="printSaleDetails" disabled><i class="bi bi-printer me-1" aria-hidden="true"></i>Print</button>
                    <button type="button" class="btn btn-outline-primary no-print" id="exportSaleDetails" disabled><i class="bi bi-download me-1" aria-hidden="true"></i>Export Excel</button>
                    <button type="button" class="btn btn-outline-danger no-print" id="exportSalePdf" disabled><i class="bi bi-file-earmark-pdf me-1" aria-hidden="true"></i>PDF</button>
                    <button type="button" class="btn btn-outline-secondary no-print" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/exceljs@4.4.0/dist/exceljs.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jspdf@2.5.2/dist/jspdf.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jspdf-autotable@3.8.4/dist/jspdf.plugin.autotable.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const modules = [
            'dashboard', 'pos', 'ecommerce', 'purchases', 'inventory', 'categories', 'suppliers', 'customers', 'ai_analytics',
            'receivables', 'payables', 'expenses', 'accounting', 'statements', 'ledgers', 'reports', 'employees', 'stock', 'users', 'admin'
        ];

        const state = {
            page: 'dashboard',
            navGroup: null,
            shopId: 1,
            purchaseSupplierFilter: '',
            user: null,
        };
        let brandLogoDataPromise = null;
        let brandLogoDataKey = '';

        function money(value) {
            return '$' + Number(value || 0).toFixed(2);
        }

        function unitPrice(value) {
            return '$' + Number(value || 0).toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 6,
            });
        }

        function saleReference(sale) {
            return sale.invoice_no || `SALE-${sale.id}`;
        }

        function saleDateLabel(sale) {
            const date = String(sale.sale_date || sale.created_at || '').slice(0, 10);
            const match = /^(\d{4})-(\d{2})-(\d{2})$/.exec(date);
            return match ? `${match[3]}-${match[2]}-${match[1]}` : date;
        }

        function salePaymentLabel(paymentMethod) {
            return paymentMethod === 'Client No' ? 'EVC Plus' : paymentMethod;
        }

        function isEvcPlusPayment(paymentMethod) {
            return paymentMethod === 'EVC Plus' || paymentMethod === 'Client No';
        }

        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, character => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#39;',
            })[character]);
        }

        function setTheme(theme) {
            const isDark = theme === 'dark';
            document.documentElement.dataset.theme = isDark ? 'dark' : 'light';
            const button = document.getElementById('themeToggle');
            button.setAttribute('aria-pressed', String(isDark));
            button.setAttribute('aria-label', isDark ? 'Switch to day mode' : 'Switch to night mode');
            button.title = isDark ? 'Switch to day mode' : 'Switch to night mode';
            button.innerHTML = `<i class="bi ${isDark ? 'bi-sun' : 'bi-moon-stars'}" aria-hidden="true"></i>`;
            try {
                localStorage.setItem('xisaabiye-theme', isDark ? 'dark' : 'light');
            } catch (error) {
                console.error('Unable to save the display theme preference.', error);
            }
        }

        const themeToggle = document.getElementById('themeToggle');
        setTheme(document.documentElement.dataset.theme);
        themeToggle.addEventListener('click', () => {
            setTheme(document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark');
        });

        function brandLogoUrl() {
            if (state.user?.role === 'admin') {
                return 'admin_logo.php';
            }
            return state.user && state.shopId > 0 ? `shop_logo.php?id=${encodeURIComponent(state.shopId)}` : '';
        }

        function invoiceBrandLogoUrl() {
            return state.user && state.shopId > 0 ? `shop_logo.php?id=${encodeURIComponent(state.shopId)}` : brandLogoUrl();
        }

        function setAdminBranding() {
            const brandText = document.getElementById('brandText');
            const logo = document.getElementById('adminBrandLogo');
            const logoUrl = brandLogoUrl();
            if (!logoUrl) {
                logo.classList.add('d-none');
                brandText.classList.remove('d-none');
                logo.dataset.source = '';
                if (logo.hasAttribute('src')) {
                    logo.removeAttribute('src');
                }
            } else if (logo.dataset.source !== logoUrl) {
                logo.classList.remove('d-none');
                brandText.classList.add('d-none');
                logo.dataset.source = logoUrl;
                logo.onerror = () => {
                    logo.classList.add('d-none');
                    brandText.classList.remove('d-none');
                };
                logo.onload = () => {
                    logo.classList.remove('d-none');
                    brandText.classList.add('d-none');
                };
                logo.src = logoUrl;
            } else if (!logo.hasAttribute('src')) {
                logo.src = logoUrl;
            }
        }

        function brandLogoDataUrl(logoUrl = brandLogoUrl(), allowMissing = false) {
            if (!logoUrl) {
                return Promise.resolve(null);
            }
            const cacheKey = `${logoUrl}|${allowMissing ? 'optional' : 'required'}`;
            if (brandLogoDataKey !== cacheKey) {
                brandLogoDataPromise = null;
                brandLogoDataKey = cacheKey;
            }
            if (!brandLogoDataPromise) {
                brandLogoDataPromise = new Promise((resolve, reject) => {
                    const image = new Image();
                    image.onload = () => {
                        try {
                            const canvas = document.createElement('canvas');
                            canvas.width = image.naturalWidth;
                            canvas.height = image.naturalHeight;
                            canvas.getContext('2d').drawImage(image, 0, 0);
                            resolve(canvas.toDataURL('image/png'));
                        } catch (error) {
                            brandLogoDataPromise = null;
                            reject(new Error(`Unable to prepare the client logo for export: ${error.message}`));
                        }
                    };
                    image.onerror = () => {
                        brandLogoDataPromise = null;
                        if (state.user?.role === 'admin' && !allowMissing) {
                            reject(new Error('The admin logo could not be loaded for export.'));
                        } else {
                            resolve(null);
                        }
                    };
                    image.src = logoUrl;
                });
            }
            return brandLogoDataPromise;
        }

        function invoiceDesignForShop(shopId) {
            const designs = [
                { id: 1, name: 'Signature' },
                { id: 2, name: 'Editorial' },
                { id: 3, name: 'Split Panel' },
                { id: 4, name: 'Centered' },
                { id: 5, name: 'Executive' },
                { id: 6, name: 'Minimal' },
            ];
            const normalizedShopId = Math.max(1, Math.trunc(Number(shopId) || 1));
            const rolloutOffset = 3;
            const designIndex = (normalizedShopId - 1 + rolloutOffset) % designs.length;
            return designs[designIndex];
        }

        async function invoiceBrandPalette() {
            const fallback = { primary: '#126c68', dark: '#123f45', light: '#a7e4dc', pale: '#f5faf9', tint: '#dce9e7' };
            const logoData = await brandLogoDataUrl(invoiceBrandLogoUrl(), true);
            if (!logoData) return fallback;

            const image = new Image();
            image.src = logoData;
            await image.decode();
            const canvas = document.createElement('canvas');
            canvas.width = 48;
            canvas.height = 48;
            const context = canvas.getContext('2d', { willReadFrequently: true });
            if (!context) throw new Error('Unable to read the client logo colors for the invoice.');
            context.drawImage(image, 0, 0, canvas.width, canvas.height);
            const pixels = context.getImageData(0, 0, canvas.width, canvas.height).data;
            const buckets = Array.from({ length: 24 }, () => ({ count: 0, red: 0, green: 0, blue: 0 }));
            for (let index = 0; index < pixels.length; index += 4) {
                const red = pixels[index];
                const green = pixels[index + 1];
                const blue = pixels[index + 2];
                if (pixels[index + 3] < 128) continue;
                const maximum = Math.max(red, green, blue);
                const minimum = Math.min(red, green, blue);
                const saturation = maximum === 0 ? 0 : (maximum - minimum) / maximum;
                if (saturation < 0.22 || maximum < 48 || maximum > 248) continue;
                const delta = maximum - minimum;
                let hue = maximum === red ? ((green - blue) / delta) % 6
                    : maximum === green ? (blue - red) / delta + 2
                        : (red - green) / delta + 4;
                hue = ((hue * 60) % 360 + 360) % 360;
                const bucket = buckets[Math.floor(hue / 15)];
                bucket.count++;
                bucket.red += red;
                bucket.green += green;
                bucket.blue += blue;
            }
            const dominant = buckets.reduce((best, bucket) => bucket.count > best.count ? bucket : best, buckets[0]);
            if (!dominant.count) return fallback;

            const primary = [
                Math.round(dominant.red / dominant.count),
                Math.round(dominant.green / dominant.count),
                Math.round(dominant.blue / dominant.count),
            ];
            const blend = (amount) => primary.map(channel => Math.round(channel * (1 - amount) + 255 * amount));
            const hex = rgb => `#${rgb.map(channel => channel.toString(16).padStart(2, '0')).join('')}`;
            return {
                primary: hex(primary),
                dark: hex(primary.map(channel => Math.round(channel * 0.52))),
                light: hex(blend(0.64)),
                pale: hex(blend(0.94)),
                tint: hex(blend(0.84)),
            };
        }

        function darkenBrandColor(hex, factor) {
            const channels = /^#([\da-f]{2})([\da-f]{2})([\da-f]{2})$/i.exec(hex);
            if (!channels) return '#0c5d54';
            return `#${channels.slice(1).map(channel =>
                Math.round(parseInt(channel, 16) * factor).toString(16).padStart(2, '0')
            ).join('')}`;
        }

        async function exportExcel(rows, sheetName, filename) {
            const logoData = await brandLogoDataUrl();
            if (!logoData) {
                if (state.user?.role === 'admin') {
                    throw new Error('The admin logo is unavailable for Excel export.');
                }
                const worksheet = XLSX.utils.aoa_to_sheet(rows);
                const workbook = XLSX.utils.book_new();
                XLSX.utils.book_append_sheet(workbook, worksheet, sheetName.slice(0, 31));
                const output = XLSX.write(workbook, { bookType: 'xlsx', type: 'array' });
                const url = URL.createObjectURL(new Blob([output], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' }));
                const link = document.createElement('a');
                link.href = url;
                link.download = filename;
                document.body.append(link);
                link.click();
                link.remove();
                window.setTimeout(() => URL.revokeObjectURL(url), 1000);
                return;
            }
            if (!window.ExcelJS) {
                throw new Error('Branded Excel export is unavailable. Please reload the page and try again.');
            }
            const workbook = new ExcelJS.Workbook();
            const worksheet = workbook.addWorksheet(sheetName.slice(0, 31));
            const imageId = workbook.addImage({ base64: logoData, extension: 'png' });
            worksheet.addImage(imageId, { tl: { col: 0, row: 0 }, ext: { width: 256, height: 171 } });
            worksheet.addRows([[], [], [], [], [], [], ...rows]);
            const output = await workbook.xlsx.writeBuffer();
            const url = URL.createObjectURL(new Blob([output], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' }));
            const link = document.createElement('a');
            link.href = url;
            link.download = filename;
            document.body.append(link);
            link.click();
            link.remove();
            window.setTimeout(() => URL.revokeObjectURL(url), 1000);
        }

        function enableDataTableTools() {
            const view = document.getElementById('view');
            const tableStates = new WeakMap();
            const categoryHeaderPattern = /status|payment|type|category|role|approval|active|method|class|movement|ledger/i;
            const actionHeaderPattern = /^(action|actions|operation|operations|edit|delete|view|)$/i;

            const getRows = (tbody) => Array.from(tbody.rows).filter(row =>
                !Array.from(row.cells).some(cell => cell.colSpan > 1)
            );
            const getDateValue = (value) => {
                const text = value.trim();
                if (!text) return '';
                const isoDate = text.match(/^(\d{4}-\d{2}-\d{2})/);
                if (isoDate) return isoDate[1];
                const dayFirstDate = text.match(/^(\d{2})-(\d{2})-(\d{4})$/);
                if (dayFirstDate) return `${dayFirstDate[3]}-${dayFirstDate[2]}-${dayFirstDate[1]}`;
                const parsed = new Date(text);
                return Number.isNaN(parsed.getTime()) ? '' : parsed.toISOString().slice(0, 10);
            };
            const readExportData = (table, rows) => {
                const headerCells = Array.from(table.tHead.rows[0].cells);
                const excludedColumns = new Set(headerCells.flatMap((cell, index) => {
                    const header = cell.textContent.trim();
                    const hasActions = Array.from(rows).some(row => row.cells[index]?.querySelector('button, a'));
                    return actionHeaderPattern.test(header) || (!header && hasActions) ? [index] : [];
                }));
                const columns = headerCells.map((cell, index) => ({ label: cell.textContent.trim(), index }))
                    .filter(column => !excludedColumns.has(column.index));
                const values = Array.from(rows).filter(row => !row.hidden).map(row =>
                    columns.map(column => (row.cells[column.index]?.innerText || row.cells[column.index]?.textContent || '').replace(/\s+/g, ' ').trim())
                );
                return { headers: columns.map(column => column.label), values };
            };

            const enhanceTable = (table) => {
                if (table.closest('#cartTable') || table.id === 'purchaseLineTable' || table.querySelector('#journalLines')) return;
                if (table.querySelector('#ledgerHeaders')) return;
                if (!table.tHead?.rows.length || !table.tBodies.length) return;
                const headerCells = Array.from(table.tHead.rows[0].cells);
                if (!headerCells.length) return;
                const headerSignature = headerCells.map(cell => cell.textContent.trim()).join('|');
                if (table.dataset.tableToolsReady === 'true') {
                    if (table.dataset.tableToolsHeaders === headerSignature) {
                        tableStates.get(table)?.refreshRows();
                        return;
                    }
                    tableStates.get(table)?.toolbar.remove();
                    delete table.dataset.tableToolsReady;
                }
                const tbody = table.tBodies[0];
                if (tbody.querySelector('input, select, textarea')) return;

                const rows = getRows(tbody);
                const card = table.closest('.card, .modal-content, #view') || view;
                const externalSearch = card.querySelector('input[type="search"]:not(.table-tools-search)');
                const dateIndex = headerCells.findIndex(cell => /date|time/i.test(cell.textContent));
                const actionColumns = new Set(headerCells.flatMap((cell, index) => {
                    const header = cell.textContent.trim();
                    const hasActions = rows.some(row => row.cells[index]?.querySelector('button, a'));
                    return actionHeaderPattern.test(header) || (!header && hasActions) ? [index] : [];
                }));
                const categoryIndexes = headerCells.flatMap((cell, index) => {
                    if (!categoryHeaderPattern.test(cell.textContent) || actionColumns.has(index)) return [];
                    const values = [...new Set(rows.map(row => row.cells[index]?.innerText.trim()).filter(Boolean))].sort((a, b) => a.localeCompare(b));
                    return values.length > 1 && values.length <= 30 ? [{ index, label: cell.textContent.trim(), values }] : [];
                });
                const toolbar = document.createElement('div');
                toolbar.className = 'table-tools d-flex flex-wrap align-items-end gap-2 mb-3';
                toolbar.setAttribute('role', 'search');
                let searchInput = externalSearch;
                if (!searchInput) {
                    const searchGroup = document.createElement('div');
                    searchGroup.className = 'input-group table-tools-search';
                    searchGroup.innerHTML = '<span class="input-group-text"><i class="bi bi-search" aria-hidden="true"></i></span>';
                    searchInput = document.createElement('input');
                    searchInput.className = 'form-control';
                    searchInput.type = 'search';
                    searchInput.placeholder = 'Search this table';
                    searchInput.setAttribute('aria-label', `Search ${table.caption?.textContent || 'table'}`);
                    searchGroup.append(searchInput);
                    toolbar.append(searchGroup);
                }

                const filters = categoryIndexes.map(({ index, label, values }) => {
                    const wrapper = document.createElement('div');
                    wrapper.className = 'table-tools-filter';
                    const filterLabel = document.createElement('label');
                    const select = document.createElement('select');
                    select.className = 'form-select form-select-sm';
                    filterLabel.textContent = label;
                    select.append(new Option(`All ${label.toLowerCase()}`, ''));
                    values.forEach(value => select.append(new Option(value, value)));
                    wrapper.append(filterLabel, select);
                    toolbar.append(wrapper);
                    return { index, select };
                });
                let fromDate;
                let toDate;
                if (dateIndex >= 0) {
                    const makeDateInput = (labelText, ariaLabel) => {
                        const wrapper = document.createElement('div');
                        wrapper.className = 'table-tools-filter';
                        const label = document.createElement('label');
                        const input = document.createElement('input');
                        input.type = 'date';
                        input.className = 'form-control form-control-sm';
                        input.setAttribute('aria-label', ariaLabel);
                        label.textContent = labelText;
                        wrapper.append(label, input);
                        toolbar.append(wrapper);
                        return input;
                    };
                    fromDate = makeDateInput('From date', 'Filter from date');
                    toDate = makeDateInput('To date', 'Filter to date');
                }

                const count = document.createElement('span');
                count.className = 'table-tools-count';
                count.setAttribute('aria-live', 'polite');
                const message = document.createElement('span');
                message.className = 'small text-danger';
                message.setAttribute('role', 'status');
                const actionButtons = document.createElement('div');
                actionButtons.className = 'd-flex flex-wrap gap-2 ms-auto';
                const excelButton = document.createElement('button');
                excelButton.type = 'button';
                excelButton.className = 'btn btn-outline-success btn-sm';
                excelButton.innerHTML = '<i class="bi bi-file-earmark-spreadsheet me-1" aria-hidden="true"></i>Excel';
                const pdfButton = document.createElement('button');
                pdfButton.type = 'button';
                pdfButton.className = 'btn btn-outline-danger btn-sm';
                pdfButton.innerHTML = '<i class="bi bi-file-earmark-pdf me-1" aria-hidden="true"></i>PDF';
                const hasExistingExports = Boolean(card.querySelector('#exportAccountingReportExcel, #exportAccountingReportPdf'));
                if (!hasExistingExports) {
                    actionButtons.append(excelButton, pdfButton);
                    toolbar.append(actionButtons);
                }
                toolbar.append(count, message);
                const responsiveWrapper = table.closest('.table-responsive');
                (responsiveWrapper || table).parentElement.insertBefore(toolbar, responsiveWrapper || table);

                const applyFilters = () => {
                    const query = searchInput.value.trim().toLocaleLowerCase();
                    let visible = 0;
                    const currentRows = getRows(tbody);
                    currentRows.forEach(row => {
                        const matchesSearch = !query || Array.from(row.cells).some((cell, index) =>
                            !actionColumns.has(index) && cell.innerText.toLocaleLowerCase().includes(query)
                        );
                        const matchesCategories = filters.every(({ index, select }) =>
                            !select.value || row.cells[index]?.innerText.trim() === select.value
                        );
                        let matchesDate = true;
                        if (dateIndex >= 0 && (fromDate.value || toDate.value)) {
                            const rowDate = getDateValue(row.cells[dateIndex]?.innerText || '');
                            matchesDate = Boolean(rowDate) && (!fromDate.value || rowDate >= fromDate.value) && (!toDate.value || rowDate <= toDate.value);
                        }
                        row.hidden = !(matchesSearch && matchesCategories && matchesDate);
                        if (!row.hidden) visible += 1;
                    });
                    count.textContent = `${visible} of ${currentRows.length} rows shown`;
                    const noResults = card.querySelector('#employeeNoResults');
                    if (noResults && currentRows.length) noResults.hidden = visible > 0;
                };

                searchInput.addEventListener('input', applyFilters);
                filters.forEach(({ select }) => select.addEventListener('change', applyFilters));
                fromDate?.addEventListener('change', applyFilters);
                toDate?.addEventListener('change', applyFilters);
                const exportRows = () => readExportData(table, getRows(tbody).filter(row => !row.hidden));
                excelButton.addEventListener('click', async () => {
                    message.textContent = '';
                    try {
                        const { headers, values } = exportRows();
                        const heading = card.querySelector('h3')?.textContent.trim() || state.page;
                        const filename = `${heading.toLowerCase().replace(/[^a-z0-9]+/g, '-') || 'table'}.xlsx`;
                        await exportExcel([headers, ...values], heading, filename);
                    } catch (error) {
                        message.textContent = error.message;
                    }
                });
                pdfButton.addEventListener('click', async () => {
                    message.textContent = '';
                    try {
                        if (!window.jspdf?.jsPDF || typeof window.jspdf.jsPDF.API?.autoTable !== 'function') {
                            throw new Error('PDF export is unavailable. Please reload the page and try again.');
                        }
                        const { headers, values } = exportRows();
                        const heading = card.querySelector('h3')?.textContent.trim() || state.page;
                        const pdf = new window.jspdf.jsPDF({ orientation: headers.length > 6 ? 'landscape' : 'portrait' });
                        const logoOffset = await addBrandLogoToPdf(pdf);
                        pdf.text(heading, 14, logoOffset ? 42 : 15);
                        pdf.autoTable({
                            head: [headers],
                            body: values,
                            startY: logoOffset ? 48 : 22,
                            styles: { fontSize: 8, cellPadding: 2 },
                            headStyles: { fillColor: [21, 54, 47] },
                        });
                        pdf.save(`${heading.toLowerCase().replace(/[^a-z0-9]+/g, '-') || 'table'}.pdf`);
                    } catch (error) {
                        message.textContent = error.message;
                    }
                });

                table.dataset.tableToolsReady = 'true';
                table.dataset.tableToolsHeaders = headerSignature;
                const refreshRows = () => {
                    const currentRows = getRows(tbody);
                    filters.forEach(({ index, select }) => {
                        const selected = select.value;
                        const values = [...new Set(currentRows.map(row => row.cells[index]?.innerText.trim()).filter(Boolean))].sort((a, b) => a.localeCompare(b));
                        const valuesSignature = values.join('\u0000');
                        if (select.dataset.valuesSignature !== valuesSignature) {
                            select.replaceChildren(new Option(`All ${headerCells[index].textContent.trim().toLowerCase()}`, ''));
                            values.forEach(value => select.append(new Option(value, value)));
                            select.dataset.valuesSignature = valuesSignature;
                        }
                        select.value = values.includes(selected) ? selected : '';
                    });
                    applyFilters();
                };
                tableStates.set(table, { refreshRows, toolbar });
                refreshRows();
            };

            const scanNode = (node) => {
                if (!(node instanceof Element)) return;
                if (node.matches('table')) enhanceTable(node);
                node.querySelectorAll('table').forEach(enhanceTable);
            };
            const viewObserver = new MutationObserver(records => {
                records.forEach(record => {
                    if (record.target instanceof Element) {
                        const table = record.target.closest('table');
                        if (table) enhanceTable(table);
                    }
                    record.addedNodes.forEach(scanNode);
                });
            });
            viewObserver.observe(view, { childList: true, subtree: true });
            scanNode(view);
        }

        async function addBrandLogoToPdf(pdf, x = 14, y = 8, width = 42, height = 28) {
            const logoData = await brandLogoDataUrl();
            if (!logoData) {
                if (state.user?.role === 'admin') {
                    throw new Error('The admin logo is unavailable for PDF export.');
                }
                return 0;
            }
            pdf.addImage(logoData, 'PNG', x, y, width, height);
            return height + 5;
        }

        function enableFormPopups() {
            const view = document.getElementById('view');
            let modalSequence = 0;

            const observer = new MutationObserver(() => {
                document.querySelectorAll('.module-form-modal').forEach((modal) => {
                    if (view.querySelector(`#${modal.dataset.triggerId}`)) return;
                    const instance = bootstrap.Modal.getInstance(modal);
                    if (modal.classList.contains('show') && instance) {
                        modal.addEventListener('hidden.bs.modal', () => {
                            instance.dispose();
                            modal.remove();
                        }, { once: true });
                        instance.hide();
                    } else {
                        instance?.dispose();
                        modal.remove();
                    }
                });

                view.querySelectorAll('form:not([data-popup-ready])').forEach((form) => {
                    if (form.dataset.noPopup === 'true') return;
                    const card = form.closest('.card');
                    if (!card) return;

                    const heading = card.querySelector('h3')?.textContent.trim() || 'Open Form';
                    const triggerId = `formTrigger${++modalSequence}`;
                    const modalId = `formModal${modalSequence}`;
                    const trigger = document.createElement('button');
                    trigger.type = 'button';
                    trigger.id = triggerId;
                    trigger.className = 'btn btn-primary';
                    trigger.innerHTML = `<i class="bi bi-plus-lg me-2" aria-hidden="true"></i>${heading}`;

                    const modal = document.createElement('div');
                    modal.id = modalId;
                    modal.className = 'modal fade module-form-modal';
                    const isJournalEntry = form.id === 'accountEntryForm';
                    if (isJournalEntry) modal.classList.add('journal-entry-modal');
                    modal.tabIndex = -1;
                    modal.setAttribute('aria-hidden', 'true');
                    modal.dataset.triggerId = triggerId;
                    modal.innerHTML = `
                        <div class="modal-dialog modal-dialog-centered ${isJournalEntry ? 'modal-xl modal-dialog-scrollable' : 'modal-lg'}">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h2 class="modal-title fs-5">${heading}</h2>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body"></div>
                            </div>
                        </div>
                    `;

                    form.dataset.popupReady = 'true';
                    modal.querySelector('.modal-body').append(form);
                    card.replaceWith(trigger);
                    document.body.append(modal);
                    trigger.addEventListener('click', () => bootstrap.Modal.getOrCreateInstance(modal).show());
                });
            });

            observer.observe(view, { childList: true, subtree: true });
        }

        async function api(action, method = 'GET', data = {}) {
            const params = new URLSearchParams();
            params.set('action', action);
            params.set('shop_id', state.shopId);

            const isGet = method === 'GET';
            const isFormData = data instanceof FormData;
            if (isGet) {
                Object.entries(data).forEach(([key, value]) => {
                    if (value !== undefined && value !== null && value !== '') params.set(key, String(value));
                });
            }
            const response = await fetch('api.php?' + params.toString(), {
                method,
                headers: isGet || isFormData ? {} : { 'Content-Type': 'application/json' },
                body: isGet ? undefined : isFormData ? data : JSON.stringify(data),
            });

            const json = await response.json();
            if (!response.ok || json.success === false) {
                if (response.status === 401 && state.user && !['login', 'setup_admin', 'auth_state', 'me', 'logout'].includes(action)) {
                    state.user = null;
                    setAdminBranding();
                    showAuth();
                }
                throw new Error(json.message || json.error || 'Request failed');
            }

            return json.data ?? json;
        }

        async function loadShops() {
            try {
                const shops = await api('shops');
                const select = document.getElementById('shopSelect');
                const isAdmin = state.user?.role === 'admin';
                if (!isAdmin) state.shopId = Number(state.user.shop_id);
                document.getElementById('shopPicker').classList.toggle('d-none', !isAdmin);
                select.innerHTML = shops.map(shop => `
                    <option value="${shop.id}" ${shop.id === state.shopId ? 'selected' : ''}>${shop.name}</option>
                `).join('');
            } catch (error) {
                console.error(error);
            }
        }

        function navHtml() {
            const labels = {
                dashboard: 'Dashboard',
                pos: 'Point of Sale',
                ecommerce: 'Online Orders',
                purchases: 'Purchases',
                inventory: 'Inventory',
                categories: 'Categories',
                suppliers: 'Suppliers',
                customers: 'Customers',
                receivables: 'Accounts Receivable',
                payables: 'Accounts Payable',
                expenses: 'Expenses',
                accounting: 'Accounting',
                statements: 'Financial Statements',
                ledgers: 'Ledgers',
                reports: 'Reports',
                employees: 'Employees',
                stock: 'Stock Movements',
                users: 'Shopkeepers & Authorities',
                admin: 'Clients',
                ai_analytics: 'AI Prompt Analytics'
            };
            const icons = {
                dashboard: 'bi-grid-1x2', pos: 'bi-cart3', ecommerce: 'bi-globe2', purchases: 'bi-bag-check', inventory: 'bi-box-seam', categories: 'bi-tags',
                suppliers: 'bi-truck', purchase_returns: 'bi-arrow-return-left', customers: 'bi-people', receivables: 'bi-arrow-down-left-circle',
                payables: 'bi-arrow-up-right-circle', expenses: 'bi-receipt', accounting: 'bi-journal-text',
                statements: 'bi-file-earmark-bar-graph', ledgers: 'bi-journal-bookmark',
                reports: 'bi-bar-chart-line', employees: 'bi-person-badge', stock: 'bi-arrow-left-right',
                users: 'bi-person-lock', admin: 'bi-sliders', ai_analytics: 'bi-cpu'
            };

            const allowedModules = state.user?.role === 'admin'
                ? modules
                : state.user?.shop_is_active === false
                    ? ['dashboard']
                    : modules.filter(name => state.user?.permissions?.includes(name));
            const groups = [
                { id: 'sales-pos', label: 'Sales & POS', icon: 'bi-cart3', items: [{ page: 'pos', label: 'Point of Sale' }] },
                { id: 'inventory', label: 'Inventory', icon: 'bi-box-seam', items: [{ page: 'inventory', label: 'Stock Levels' }, { page: 'categories' }, { page: 'stock', label: 'Stock Movements' }] },
                { id: 'purchases', label: 'Purchases', icon: 'bi-basket', items: [{ page: 'purchases', label: 'Purchase Orders' }, { page: 'purchase_returns', module: 'purchases', label: 'Purchase Returns' }] },
                { id: 'ecommerce', label: 'E-commerce', icon: 'bi-globe2', items: [{ page: 'ecommerce', label: 'Online Orders' }] },
                { id: 'parties', label: 'Customers & Suppliers', icon: 'bi-people', items: [{ page: 'customers' }, { page: 'suppliers' }] },
                { id: 'accounting', label: 'Accounting', icon: 'bi-bank', items: [{ page: 'accounting', label: 'Chart of Accounts' }, { page: 'expenses' }, { page: 'receivables' }, { page: 'payables' }, { page: 'statements' }, { page: 'ledgers' }] },
                { id: 'employees', label: 'Employees', icon: 'bi-person-badge', items: [{ page: 'employees' }] },
                { id: 'reports', label: 'Reports', icon: 'bi-bar-chart-line', items: [{ page: 'reports', label: 'Business Reports' }, { page: 'ai_analytics' }] },
                { id: 'settings', label: 'Settings', icon: 'bi-gear', items: [{ page: 'users', label: 'Users & Permissions' }, { page: 'admin', label: 'Shop Settings' }] },
            ].map(group => ({
                ...group,
                items: group.items.filter(item => allowedModules.includes(item.module || item.page)).map(item => ({
                    ...item,
                    label: item.label || labels[item.page],
                    icon: item.icon || icons[item.page],
                })),
            })).filter(group => group.items.length > 0);

            const activeGroup = groups.find(group => group.items.some(item => item.page === state.page));
            const expandedGroupId = groups.some(group => group.id === state.navGroup)
                ? state.navGroup
                : activeGroup?.id;
            document.getElementById('nav').innerHTML = `
                ${allowedModules.includes('dashboard') ? `
                    <button class="nav-link ${state.page === 'dashboard' ? 'active' : ''}" type="button" data-page="dashboard">
                        <i class="bi bi-grid-1x2-fill" aria-hidden="true"></i><span>Dashboard</span>
                    </button>
                ` : ''}
                ${groups.map(group => {
                    const expanded = group.id === expandedGroupId;
                    const active = group.items.some(item => item.page === state.page);
                    return `
                        <section class="nav-group">
                            <button class="nav-group-toggle ${active ? 'active' : ''}" type="button" data-nav-group="${group.id}" aria-expanded="${expanded}" aria-controls="navGroup-${group.id}">
                                <i class="bi ${group.icon}" aria-hidden="true"></i><span>${group.label}</span><i class="bi bi-chevron-down nav-chevron" aria-hidden="true"></i>
                            </button>
                            <div class="nav-group-items" id="navGroup-${group.id}" ${expanded ? '' : 'hidden'}>
                                ${group.items.map(item => `
                                    <button class="nav-link ${state.page === item.page && (state.navGroup === group.id || !state.navGroup && activeGroup?.id === group.id) ? 'active' : ''}" type="button" data-page="${item.page}" data-parent-group="${group.id}">
                                        <i class="bi ${item.icon}" aria-hidden="true"></i><span>${item.label}</span>
                                    </button>
                                `).join('')}
                            </div>
                        </section>
                    `;
                }).join('')}
            `;

            document.querySelectorAll('#nav [data-nav-group]').forEach(button => {
                button.addEventListener('click', () => {
                    const groupId = button.dataset.navGroup;
                    const willExpand = button.getAttribute('aria-expanded') !== 'true';
                    document.querySelectorAll('#nav [data-nav-group]').forEach(toggle => {
                        const expanded = toggle.dataset.navGroup === groupId && willExpand;
                        toggle.setAttribute('aria-expanded', String(expanded));
                        document.getElementById(toggle.getAttribute('aria-controls')).hidden = !expanded;
                    });
                    state.navGroup = willExpand ? groupId : null;
                });
            });
            document.querySelectorAll('#nav [data-page]').forEach(button => {
                button.addEventListener('click', () => {
                    state.page = button.dataset.page;
                    state.navGroup = button.dataset.parentGroup || null;
                    render();
                });
            });
        }

        async function renderDashboard() {
            if (state.user?.role !== 'admin' && state.user?.shop_is_active === false) {
                document.getElementById('view').innerHTML = `
                    <div class="alert alert-warning p-4" role="status">
                        <h3 class="h5"><i class="bi bi-exclamation-triangle me-2" aria-hidden="true"></i>Client account inactive</h3>
                        <p class="mb-0">Your client account is currently inactive, so the rest of the system is unavailable. Please contact the administrator for assistance.</p>
                    </div>
                `;
                return;
            }
            try {
                const data = await api('dashboard');
                if (state.user?.role !== 'admin' && data.shop_is_active === false) {
                    state.user.shop_is_active = false;
                    navHtml();
                    await renderDashboard();
                    return;
                }
                const canEditSale = state.user?.role === 'admin' || state.user?.permissions?.includes('pos');
                const permissions = data.permissions || {};
                const canViewSales = Boolean(permissions.sales_details);
                const canViewExpenses = Boolean(permissions.expense_details);
                const canViewInventory = Boolean(permissions.inventory);
                const canViewOnlineOrders = Boolean(permissions.online_orders);
                const canViewReceivables = Boolean(permissions.receivables);
                const canViewPayables = Boolean(permissions.payables);
                const metricCards = [
                    { label: "Today's Sales", value: money(data.today_sales), detail: 'Recorded sales today', icon: 'bi-currency-dollar', tone: 'blue' },
                    { label: "Today's Profit", value: money(data.today_profit), detail: 'Gross margin less expenses', icon: 'bi-graph-up-arrow', tone: 'green' },
                    { label: 'Monthly Sales', value: money(data.month_sales), detail: 'Sales recorded this month', icon: 'bi-calendar2-check', tone: 'violet' },
                    { label: 'Monthly Profit', value: money(data.month_profit), detail: 'Gross margin less expenses', icon: 'bi-bar-chart-line', tone: 'teal' },
                    ...(canViewInventory ? [{ label: 'Inventory Value', value: money(data.inventory_value), detail: `${Number(data.products || 0)} catalog products`, icon: 'bi-box-seam', tone: 'orange' }] : []),
                    { label: 'Total Expenses', value: money(data.expenses), detail: 'All recorded expenses', icon: 'bi-receipt', tone: 'rose' },
                    ...(canViewOnlineOrders ? [{ label: 'Pending Online Orders', value: Number(data.pending_online_orders || 0).toLocaleString(), detail: 'Awaiting staff review', icon: 'bi-bag-check', tone: 'blue', page: 'ecommerce' }] : []),
                    ...(canViewReceivables ? [{ label: 'Customer Receivables', value: money(data.customer_receivables), detail: 'Current customer balances', icon: 'bi-arrow-down-left-circle', tone: 'green', page: 'receivables' }] : []),
                    ...(canViewPayables ? [{ label: 'Supplier Payables', value: money(data.supplier_payables), detail: 'Current supplier balances', icon: 'bi-arrow-up-right-circle', tone: 'violet', page: 'payables' }] : []),
                ];
                const salesByDate = new Map((data.sales_trend || []).map(day => [String(day.report_date).slice(0, 10), Number(day.sales || 0)]));
                const expenseByDate = new Map((data.expense_trend || []).map(day => [String(day.report_date).slice(0, 10), Number(day.expenses || 0)]));
                const dateKey = date => `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}-${String(date.getDate()).padStart(2, '0')}`;
                const today = new Date(`${data.today_date}T12:00:00`);
                const salesDays = Array.from({ length: 14 }, (_, index) => {
                    const date = new Date(today.getFullYear(), today.getMonth(), today.getDate() - 13 + index, 12);
                    return { key: dateKey(date), label: date.toLocaleDateString(undefined, { month: 'short', day: 'numeric' }), value: salesByDate.get(dateKey(date)) || 0 };
                });
                const expenseDays = Array.from({ length: 7 }, (_, index) => {
                    const date = new Date(today.getFullYear(), today.getMonth(), today.getDate() - 6 + index, 12);
                    return { key: dateKey(date), label: date.toLocaleDateString(undefined, { weekday: 'short' }), value: expenseByDate.get(dateKey(date)) || 0 };
                });
                const salesMaximum = Math.max(1, ...salesDays.map(day => day.value));
                const chartPoints = salesDays.map((day, index) => ({
                    x: 24 + index * 652 / (salesDays.length - 1),
                    y: 148 - day.value / salesMaximum * 116,
                }));
                const salesLine = chartPoints.map(point => `${point.x.toFixed(1)},${point.y.toFixed(1)}`).join(' ');
                const salesArea = `M ${chartPoints[0].x.toFixed(1)} 154 L ${salesLine.replace(/ /g, ' L ')} L ${chartPoints[chartPoints.length - 1].x.toFixed(1)} 154 Z`;
                const expenseMaximum = Math.max(1, ...expenseDays.map(day => day.value));
                const expenseBars = expenseDays.map(day => `
                    <div class="dashboard-expense-day" title="${escapeHtml(day.label)}: ${money(day.value)}">
                        <strong>${money(day.value)}</strong>
                        <div class="dashboard-expense-track"><span style="height:${Math.max(day.value > 0 ? 5 : 0, day.value / expenseMaximum * 100)}%"></span></div>
                        <small>${escapeHtml(day.label)}</small>
                    </div>
                `).join('');
                const topProducts = canViewSales ? (data.top_products || []) : [];
                const topProductMaximum = Math.max(1, ...topProducts.map(product => Number(product.units_sold || 0)));
                const lowStockProducts = canViewInventory ? (data.low_stock_products || []) : [];
                const transactions = data.recent_transactions || [];
                const transactionMeta = {
                    sale: { label: 'Sale', icon: 'bi-bag-check', className: 'sale' },
                    expense: { label: 'Expense', icon: 'bi-receipt', className: 'expense' },
                    purchase: { label: 'Purchase', icon: 'bi-box-arrow-in-down', className: 'purchase' },
                };
                const transactionRows = transactions.map(transaction => {
                    const meta = transactionMeta[transaction.type] || transactionMeta.sale;
                    const date = new Date(String(transaction.occurred_at || '').replace(' ', 'T'));
                    const dateLabel = Number.isNaN(date.getTime()) ? String(transaction.occurred_at || '') : date.toLocaleString();
                    return `
                        <tr>
                            <td><span class="dashboard-transaction-type ${meta.className}"><i class="bi ${meta.icon}" aria-hidden="true"></i>${meta.label}</span></td>
                            <td><strong>${escapeHtml(transaction.description || '-')}</strong><small>${escapeHtml(transaction.reference || '')}</small></td>
                            <td>${money(transaction.amount)}</td>
                            <td>${escapeHtml(dateLabel)}</td>
                            <td>${transaction.type === 'sale' ? `<button class="btn btn-sm btn-light dashboard-view-sale" type="button" data-sale-view="${Number(transaction.id)}" aria-label="View sale ${escapeHtml(transaction.reference)}"><i class="bi bi-arrow-up-right" aria-hidden="true"></i></button>` : ''}</td>
                        </tr>
                    `;
                }).join('');
                document.getElementById('view').innerHTML = `
                    <section class="dashboard-welcome">
                        <div>
                            <span class="dashboard-eyebrow"><i class="bi bi-sun" aria-hidden="true"></i> BUSINESS OVERVIEW</span>
                            <h3>Welcome back${state.user?.name ? `, ${escapeHtml(state.user.name)}` : ''}</h3>
                            <p>Your business at a glance. Figures are based on recorded transactions.</p>
                        </div>
                        <div class="dashboard-shortcuts">
                            ${state.user?.role === 'admin' || state.user?.permissions?.includes('pos') ? '<button class="btn btn-primary" type="button" data-dashboard-page="pos"><i class="bi bi-plus-lg me-1" aria-hidden="true"></i>New sale</button>' : ''}
                            ${canViewInventory ? '<button class="btn btn-outline-primary" type="button" data-dashboard-page="inventory"><i class="bi bi-box-seam me-1" aria-hidden="true"></i>Inventory</button>' : ''}
                            ${canViewOnlineOrders ? '<button class="btn btn-outline-primary" type="button" data-dashboard-page="ecommerce"><i class="bi bi-bag-check me-1" aria-hidden="true"></i>Orders</button>' : ''}
                        </div>
                    </section>
                    <section class="dashboard-metrics" aria-label="Business key performance indicators">
                        ${metricCards.map((metric, index) => `
                            <article class="dashboard-metric-card tone-${metric.tone}" ${metric.page ? `data-dashboard-metric-page="${metric.page}" role="link" tabindex="0"` : ''}>
                                <span class="dashboard-metric-icon"><i class="bi ${metric.icon}" aria-hidden="true"></i></span>
                                <span class="dashboard-metric-copy">
                                    <span class="dashboard-metric-label">${metric.label}</span>
                                    <strong class="dashboard-metric-value">${metric.value}</strong>
                                    <small>${metric.detail}</small>
                                </span>
                                <span class="dashboard-metric-index">${String(index + 1).padStart(2, '0')}</span>
                            </article>
                        `).join('')}
                    </section>
                    <section class="dashboard-chart-grid">
                        <article class="dashboard-panel dashboard-sales-panel">
                            <div class="dashboard-panel-heading">
                                <div><span class="dashboard-panel-kicker">PERFORMANCE</span><h3>Sales trend</h3><p>Daily sales over the last 14 days</p></div>
                                <span class="dashboard-panel-icon"><i class="bi bi-graph-up" aria-hidden="true"></i></span>
                            </div>
                            ${canViewSales ? `
                                <div class="dashboard-chart-summary"><strong>${money(data.month_sales)}</strong><span>This month</span></div>
                                <svg class="dashboard-sales-chart" viewBox="0 0 700 180" role="img" aria-label="Daily sales trend over the last 14 days">
                                    <defs><linearGradient id="dashboardSalesFill" x1="0" x2="0" y1="0" y2="1"><stop offset="0%" stop-color="#2563eb" stop-opacity=".2"></stop><stop offset="100%" stop-color="#2563eb" stop-opacity="0"></stop></linearGradient></defs>
                                    <line class="dashboard-chart-gridline" x1="20" y1="34" x2="680" y2="34"></line>
                                    <line class="dashboard-chart-gridline" x1="20" y1="92" x2="680" y2="92"></line>
                                    <line class="dashboard-chart-gridline" x1="20" y1="154" x2="680" y2="154"></line>
                                    <path d="${salesArea}" class="dashboard-chart-area"></path>
                                    <polyline points="${salesLine}" class="dashboard-chart-line"></polyline>
                                    ${chartPoints.map((point, index) => `<circle cx="${point.x.toFixed(1)}" cy="${point.y.toFixed(1)}" r="3" class="dashboard-chart-dot"><title>${escapeHtml(salesDays[index].label)}: ${money(salesDays[index].value)}</title></circle>`).join('')}
                                </svg>
                                <div class="dashboard-chart-labels"><span>${escapeHtml(salesDays[0].label)}</span><span>${escapeHtml(salesDays[4].label)}</span><span>${escapeHtml(salesDays[9].label)}</span><span>${escapeHtml(salesDays[13].label)}</span></div>
                            ` : '<div class="dashboard-empty-state"><i class="bi bi-shield-lock" aria-hidden="true"></i><span>Sales trend is available to users with Sales or Reports access.</span></div>'}
                        </article>
                        <article class="dashboard-panel">
                            <div class="dashboard-panel-heading">
                                <div><span class="dashboard-panel-kicker">COST CONTROL</span><h3>Expense trend</h3><p>Recorded expenses over the last 7 days</p></div>
                                <span class="dashboard-panel-icon expense-icon"><i class="bi bi-receipt" aria-hidden="true"></i></span>
                            </div>
                            ${canViewExpenses ? `<div class="dashboard-expense-chart">${expenseBars}</div>` : '<div class="dashboard-empty-state"><i class="bi bi-shield-lock" aria-hidden="true"></i><span>Expense chart is available to users with Accounting or Reports access.</span></div>'}
                        </article>
                    </section>
                    <section class="dashboard-lists-grid">
                        ${canViewSales ? `
                            <article class="dashboard-panel">
                                <div class="dashboard-panel-heading">
                                    <div><span class="dashboard-panel-kicker">PRODUCT PERFORMANCE</span><h3>Top-selling products</h3><p>Based on recorded quantities sold</p></div>
                                    <i class="bi bi-trophy dashboard-panel-heading-icon" aria-hidden="true"></i>
                                </div>
                                ${topProducts.length ? `<div class="dashboard-product-list">${topProducts.map((product, index) => `
                                    <div class="dashboard-product-row">
                                        <span class="dashboard-product-rank">${String(index + 1).padStart(2, '0')}</span>
                                        <span class="dashboard-product-info"><strong>${escapeHtml(product.name)}</strong><span>${Number(product.units_sold || 0).toLocaleString()} units sold</span><span class="dashboard-product-track"><i style="width:${Math.max(4, Number(product.units_sold || 0) / topProductMaximum * 100)}%"></i></span></span>
                                        <strong class="dashboard-product-total">${money(product.sales_total)}</strong>
                                    </div>
                                `).join('')}</div>` : '<div class="dashboard-empty-state"><i class="bi bi-box-seam" aria-hidden="true"></i><span>No product sales have been recorded yet.</span></div>'}
                            </article>
                        ` : ''}
                        ${canViewInventory ? `
                            <article class="dashboard-panel">
                                <div class="dashboard-panel-heading">
                                    <div><span class="dashboard-panel-kicker">STOCK HEALTH</span><h3>Low-stock products</h3><p>${Number(data.low_stock || 0).toLocaleString()} items at or below minimum stock</p></div>
                                    <button class="btn btn-sm btn-light" type="button" data-dashboard-page="inventory">View inventory<i class="bi bi-arrow-right ms-2" aria-hidden="true"></i></button>
                                </div>
                                ${lowStockProducts.length ? `<div class="dashboard-stock-list">${lowStockProducts.map(product => `
                                    <div class="dashboard-stock-row">
                                        <span class="dashboard-stock-product"><i class="bi bi-box" aria-hidden="true"></i><strong>${escapeHtml(product.name)}</strong></span>
                                        <span class="dashboard-stock-quantity ${Number(product.qty) <= 0 ? 'is-out' : ''}">${Number(product.qty).toLocaleString()} <small>left</small></span>
                                        <span class="dashboard-stock-min">Min ${Number(product.min_stock).toLocaleString()}</span>
                                    </div>
                                `).join('')}</div>` : '<div class="dashboard-empty-state"><i class="bi bi-check2-circle" aria-hidden="true"></i><span>No products are currently below their minimum stock.</span></div>'}
                            </article>
                        ` : ''}
                    </section>
                    <article class="dashboard-panel dashboard-transactions-panel">
                        <div class="dashboard-panel-heading">
                            <div><span class="dashboard-panel-kicker">LATEST ACTIVITY</span><h3>Recent transactions</h3><p>Sales and other transactions visible to your account</p></div>
                            <span class="dashboard-panel-icon"><i class="bi bi-clock-history" aria-hidden="true"></i></span>
                        </div>
                        <div class="table-responsive dashboard-transaction-table-wrap">
                            <table class="table align-middle dashboard-transaction-table">
                                <thead><tr><th>Type</th><th>Details</th><th>Amount</th><th>Date</th><th></th></tr></thead>
                                <tbody>${transactionRows || '<tr><td colspan="5" class="text-center muted py-4">No transactions recorded yet.</td></tr>'}</tbody>
                            </table>
                        </div>
                    </article>
                    <div class="dashboard-data-note"><i class="bi bi-info-circle" aria-hidden="true"></i> Inventory value uses current on-hand quantity and product cost. Profit is gross margin less recorded expenses.</div>
                `;
                document.querySelectorAll('[data-sale-view]').forEach((button) => {
                    button.addEventListener('click', () => showSaleDetails(Number(button.dataset.saleView), renderDashboard));
                });
                document.querySelectorAll('[data-sale-edit]').forEach((button) => {
                    button.addEventListener('click', () => showSaleDetails(Number(button.dataset.saleEdit), renderDashboard, true));
                });
                document.querySelectorAll('[data-dashboard-page]').forEach(button => {
                    button.addEventListener('click', () => {
                        state.page = button.dataset.dashboardPage;
                        render();
                    });
                });
                document.querySelectorAll('[data-dashboard-metric-page]').forEach(card => {
                    const navigate = () => {
                        state.page = card.dataset.dashboardMetricPage;
                        render();
                    };
                    card.addEventListener('click', navigate);
                    card.addEventListener('keydown', event => {
                        if (event.key === 'Enter' || event.key === ' ') {
                            event.preventDefault();
                            navigate();
                        }
                    });
                });
            } catch (error) {
                document.getElementById('view').innerHTML = `<div class="card"><h3>Database not connected</h3><p class="muted">${error.message}</p></div>`;
            }
        }

        async function showSaleDetails(saleId, onUpdated = null, enableEditing = false) {
            const modalElement = document.getElementById('saleDetailsModal');
            const title = document.getElementById('saleDetailsTitle');
            const subtitle = document.getElementById('saleDetailsSubtitle');
            const body = document.getElementById('saleDetailsBody');
            const printButton = document.getElementById('printSaleDetails');
            const exportButton = document.getElementById('exportSaleDetails');
            const pdfButton = document.getElementById('exportSalePdf');
            printButton.disabled = true;
            exportButton.disabled = true;
            pdfButton.disabled = true;
            title.textContent = `Sale ${saleId}`;
            subtitle.textContent = '';
            body.innerHTML = '<div class="d-flex align-items-center gap-2 text-secondary" role="status"><span class="spinner-border spinner-border-sm" aria-hidden="true"></span>Loading sale details...</div>';
            bootstrap.Modal.getOrCreateInstance(modalElement).show();

            try {
                const canEditSaleCustomer = enableEditing && (state.user?.role === 'admin' || state.user?.permissions?.includes('pos'));
                const [details, customers] = await Promise.all([
                    api('sale_details', 'GET', { sale_id: saleId }),
                    canEditSaleCustomer ? api('customers') : Promise.resolve([]),
                ]);
                const sale = details.sale;
                const invoiceDesign = invoiceDesignForShop(state.shopId);
                const invoicePalette = await invoiceBrandPalette();
                const invoiceRgb = hex => [1, 3, 5].map(offset => Number.parseInt(hex.slice(offset, offset + 2), 16));
                const invoiceNo = saleReference(sale);
                const paymentMethodLabel = salePaymentLabel(sale.payment_method);
                title.textContent = `Sale ${invoiceNo}`;
                const saleDate = saleDateLabel(sale);
                subtitle.textContent = saleDate;
                const invoiceItemPages = [];
                for (let itemIndex = 0; itemIndex < details.items.length; itemIndex += 35) {
                    invoiceItemPages.push(details.items.slice(itemIndex, itemIndex + 35));
                }
                const renderInvoiceItem = (item, index) => `
                    <tr>
                        <td class="invoice-number">${index + 1}</td>
                        <td>${escapeHtml(item.product_name)}</td>
                        <td class="invoice-qty">${canEditSaleCustomer
                            ? `<input class="form-control form-control-sm sales-invoice-qty-input no-print" type="number" min="1" step="1" value="${Number(item.qty)}" aria-label="Quantity for ${escapeHtml(item.product_name)}" data-sale-item-qty="${Number(item.id)}"><span class="sales-invoice-qty-text">${escapeHtml(item.qty)}</span>`
                            : escapeHtml(item.qty)}</td>
                        <td class="invoice-unit">${canEditSaleCustomer
                            ? `<select class="form-select form-select-sm sales-invoice-unit-select no-print" aria-label="Unit for ${escapeHtml(item.product_name)}" data-sale-item-unit="${Number(item.id)}">${['PCS', 'DOZ', 'CTN'].map(unit => `<option value="${unit}" ${String(item.unit_type || 'PCS').toUpperCase() === unit ? 'selected' : ''}>${unit}</option>`).join('')}</select><span class="sales-invoice-unit-text">${escapeHtml(item.unit_type || 'PCS')}</span>`
                            : escapeHtml(item.unit_type || 'PCS')}</td>
                        <td class="invoice-amount">${unitPrice(item.unit_price)}</td>
                        <td class="invoice-amount">${money(item.line_total)}</td>
                    </tr>
                `;
                body.innerHTML = `
                    <article class="sales-invoice sales-invoice-design-${invoiceDesign.id}" data-design="${invoiceDesign.name}" style="--invoice-brand:${invoicePalette.primary};--invoice-brand-dark:${invoicePalette.dark};--invoice-brand-light:${invoicePalette.light};--invoice-brand-pale:${invoicePalette.pale};--invoice-brand-tint:${invoicePalette.tint}">
                        <header class="sales-invoice-header">
                            ${invoiceBrandLogoUrl() ? `<img class="sales-invoice-logo" src="${escapeHtml(invoiceBrandLogoUrl())}" alt="${escapeHtml(state.user?.shop_name || 'Xisaabiye')} logo">` : '<div class="sales-invoice-logo" aria-hidden="true"></div>'}
                            <div class="sales-invoice-title-wrap">
                                <span class="sales-invoice-kicker">CUSTOMER COPY</span>
                                <h2 class="sales-invoice-title">SALES INVOICE</h2>
                                <span class="sales-invoice-reference">${escapeHtml(invoiceNo)}</span>
                            </div>
                        </header>
                        <section class="sales-invoice-meta" aria-label="Sale information">
                            <div class="sales-invoice-meta-card">
                                <div class="sales-invoice-meta-row"><span>Invoice No</span><strong>${escapeHtml(invoiceNo)}</strong></div>
                                <div class="sales-invoice-meta-row"><span>Date</span><strong>${escapeHtml(saleDate)}</strong></div>
                            </div>
                            <div class="sales-invoice-meta-card sales-customer-meta">
                                <div class="sales-customer-meta-row"><span>Customer</span><strong id="saleInvoiceCustomer">${escapeHtml(sale.customer_name)}</strong></div>
                                <div class="sales-customer-meta-row"><span>Payment</span><strong>${escapeHtml(paymentMethodLabel)}</strong></div>
                                ${isEvcPlusPayment(sale.payment_method) ? `<div class="sales-customer-meta-row"><span>EVC Plus No</span><strong>${escapeHtml(sale.payment_number)}</strong></div>` : ''}
                                ${canEditSaleCustomer ? `
                                    <div class="no-print">
                                        <button class="btn btn-outline-primary btn-sm" type="button" id="editSaleCustomer"><i class="bi bi-pencil me-1" aria-hidden="true"></i>Edit Customer</button>
                                        <div class="sales-customer-edit mt-2" id="saleCustomerEditor" hidden>
                                            <select class="form-select form-select-sm" id="saleCustomerSelect" aria-label="Select invoice customer">
                                                <option value="" ${String(sale.payment_method).toLowerCase() === 'credit' ? 'disabled' : ''}>Walk-in customer</option>
                                                ${customers.map(customer => `<option value="${Number(customer.id)}">${escapeHtml(customer.name)}${customer.phone ? ` · ${escapeHtml(customer.phone)}` : ''}</option>`).join('')}
                                            </select>
                                            <button class="btn btn-primary btn-sm" type="button" id="saveSaleCustomer"><i class="bi bi-check2 me-1" aria-hidden="true"></i>Save</button>
                                            <button class="btn btn-outline-secondary btn-sm" type="button" id="cancelSaleCustomer">Cancel</button>
                                            <span class="sales-customer-edit-status small" id="saleCustomerEditStatus" role="status" aria-live="polite"></span>
                                        </div>
                                    </div>` : ''}
                            </div>
                        </section>
                        <div class="sales-invoice-table-wrap">
                        ${invoiceItemPages.length ? invoiceItemPages.map((items, pageIndex) => `
                            <section class="sales-invoice-item-page${pageIndex > 0 ? ' sales-invoice-item-page-continuation' : ''}">
                                ${pageIndex > 0 ? `<div class="sales-invoice-continuation-title">Invoice ${escapeHtml(invoiceNo)} · items continued</div>` : ''}
                                <table class="sales-invoice-table">
                                    <thead><tr><th class="invoice-number">#</th><th>Product</th><th class="invoice-qty">Qty</th><th class="invoice-unit">Unit</th><th class="invoice-amount">Unit Price</th><th class="invoice-amount">Amount</th></tr></thead>
                                    <tbody>${items.map((item, index) => renderInvoiceItem(item, pageIndex * 35 + index)).join('')}</tbody>
                                </table>
                            </section>
                        `).join('') : `
                            <table class="sales-invoice-table">
                                <thead><tr><th class="invoice-number">#</th><th>Product</th><th class="invoice-qty">Qty</th><th class="invoice-unit">Unit</th><th class="invoice-amount">Unit Price</th><th class="invoice-amount">Amount</th></tr></thead>
                                <tbody><tr><td colspan="6" class="text-center muted">No item details for this sale.</td></tr></tbody>
                            </table>`}
                        </div>
                        ${canEditSaleCustomer && details.items.length ? `
                            <div class="d-flex flex-wrap justify-content-end align-items-center gap-2 mt-3 no-print">
                                <span class="small" id="saleItemsEditStatus" role="status" aria-live="polite"></span>
                                <button class="btn btn-primary" type="button" id="saveSaleItems"><i class="bi bi-check2 me-1" aria-hidden="true"></i>Update all changes</button>
                            </div>` : ''}
                        <footer class="sales-invoice-bottom">
                            <div class="sales-invoice-bottom-row">
                                <section class="sales-invoice-bank-details" aria-label="Payment method details">
                                    <h3>PAYMENT METHOD</h3>
                                    <p><strong>EVC PLUS:</strong> ${escapeHtml(sale.shop_phone || '-')}</p>
                                </section>
                                <div class="sales-invoice-total">
                                    <div class="sales-invoice-total-label">Total to pay</div>
                                    <div class="sales-invoice-total-value">${money(sale.total)}</div>
                                </div>
                            </div>
                            <p class="sales-invoice-thank-you">Thank you for your business — ${escapeHtml(sale.shop_name || 'Xisaabiye')}</p>
                        </footer>
                    </article>
                `;
                const invoiceLogo = body.querySelector('.sales-invoice-logo');
                invoiceLogo?.addEventListener('error', () => invoiceLogo.remove(), { once: true });
                if (canEditSaleCustomer) {
                    const editCustomerButton = body.querySelector('#editSaleCustomer');
                    const customerEditor = body.querySelector('#saleCustomerEditor');
                    const customerSelect = body.querySelector('#saleCustomerSelect');
                    const saveCustomerButton = body.querySelector('#saveSaleCustomer');
                    const editStatus = body.querySelector('#saleCustomerEditStatus');
                    customerSelect.value = sale.customer_id ? String(sale.customer_id) : '';
                    editCustomerButton.addEventListener('click', () => {
                        customerEditor.hidden = false;
                        editCustomerButton.hidden = true;
                        customerSelect.focus();
                    });
                    body.querySelector('#cancelSaleCustomer').addEventListener('click', () => {
                        customerEditor.hidden = true;
                        editCustomerButton.hidden = false;
                        editStatus.textContent = '';
                        customerSelect.value = sale.customer_id ? String(sale.customer_id) : '';
                    });
                    saveCustomerButton.addEventListener('click', async () => {
                        saveCustomerButton.disabled = true;
                        editStatus.className = 'sales-customer-edit-status small text-muted';
                        editStatus.textContent = 'Updating invoice customer and account balances...';
                        try {
                            await api('sale_customer_update', 'POST', {
                                sale_id: saleId,
                                customer_id: customerSelect.value || null,
                            });
                            await showSaleDetails(saleId, onUpdated, enableEditing);
                            if (onUpdated) await onUpdated();
                        } catch (error) {
                            editStatus.className = 'sales-customer-edit-status small text-danger';
                            editStatus.textContent = error.message;
                            saveCustomerButton.disabled = false;
                        }
                    });
                    const saveSaleItemsButton = body.querySelector('#saveSaleItems');
                    saveSaleItemsButton?.addEventListener('click', async () => {
                        const status = body.querySelector('#saleItemsEditStatus');
                        const quantityInputs = [...body.querySelectorAll('[data-sale-item-qty]')];
                        const unitSelects = [...body.querySelectorAll('[data-sale-item-unit]')];
                        const items = quantityInputs.map(quantityInput => {
                            const itemId = Number(quantityInput.dataset.saleItemQty);
                            const unitSelect = body.querySelector(`[data-sale-item-unit="${itemId}"]`);
                            return { item_id: itemId, qty: quantityInput.value, unit_type: unitSelect.value };
                        });
                        saveSaleItemsButton.disabled = true;
                        quantityInputs.forEach(input => { input.disabled = true; });
                        unitSelects.forEach(select => { select.disabled = true; });
                        saveSaleItemsButton.innerHTML = '<span class="spinner-border spinner-border-sm me-1" aria-hidden="true"></span>Updating...';
                        status.className = 'small text-muted';
                        status.textContent = 'Updating all invoice items, inventory, and related accounts...';
                        try {
                            await api('sale_item_quantity_update', 'POST', { sale_id: saleId, items });
                            await showSaleDetails(saleId, onUpdated, enableEditing);
                            if (onUpdated) await onUpdated();
                        } catch (error) {
                            status.className = 'small text-danger';
                            status.textContent = error.message;
                            saveSaleItemsButton.innerHTML = '<i class="bi bi-check2 me-1" aria-hidden="true"></i>Update all changes';
                            saveSaleItemsButton.disabled = false;
                            quantityInputs.forEach(input => { input.disabled = false; });
                            unitSelects.forEach(select => { select.disabled = false; });
                        }
                    });
                }
                printButton.disabled = false;
                exportButton.disabled = false;
                pdfButton.disabled = false;
                printButton.onclick = () => window.print();
                exportButton.onclick = async () => {
                    if (!window.XLSX) {
                        body.insertAdjacentHTML('afterbegin', '<div class="alert alert-danger" role="alert">Excel export is unavailable. Please reload the page and try again.</div>');
                        return;
                    }
                    const rows = [
                        ['Invoice No', invoiceNo],
                        ['Date', saleDate],
                        ['Customer', sale.customer_name],
                        ['Payment Method', paymentMethodLabel],
                        ...(isEvcPlusPayment(sale.payment_method) ? [['EVC Plus Number', sale.payment_number]] : []),
                        [],
                        ['Product', 'Quantity', 'Unit', 'Unit Price', 'Amount'],
                        ...details.items.map(item => [
                            item.product_name,
                            Number(item.qty),
                            item.unit_type || 'PCS',
                            Number(item.unit_price),
                            Number(item.line_total),
                        ]),
                        ['', '', '', 'Total', Number(sale.total)],
                    ];
                    try {
                        await exportExcel(rows, 'Sale Details', `${invoiceNo}.xlsx`);
                    } catch (error) {
                        body.insertAdjacentHTML('afterbegin', `<div class="alert alert-danger" role="alert">${escapeHtml(error.message)}</div>`);
                    }
                };
                pdfButton.onclick = async () => {
                    if (!window.jspdf?.jsPDF) {
                        body.insertAdjacentHTML('afterbegin', '<div class="alert alert-danger" role="alert">PDF export is unavailable. Please reload the page and try again.</div>');
                        return;
                    }
                    try {
                        const { jsPDF } = window.jspdf;
                        const documentPdf = new jsPDF({ unit: 'mm', format: 'a4' });
                        const pageWidth = documentPdf.internal.pageSize.getWidth();
                        const pageHeight = documentPdf.internal.pageSize.getHeight();
                        const margin = 12;
                        const logoData = await brandLogoDataUrl(invoiceBrandLogoUrl(), true);
                        const designId = invoiceDesign.id;
                        if (designId === 3) {
                            documentPdf.setFillColor(...invoiceRgb(invoicePalette.dark));
                            documentPdf.rect(margin, 7, pageWidth - margin * 2, 38, 'F');
                        } else if (designId === 5) {
                            documentPdf.setFillColor(...invoiceRgb(invoicePalette.pale));
                            documentPdf.rect(margin, 7, pageWidth - margin * 2, 38, 'F');
                            documentPdf.setFillColor(...invoiceRgb(invoicePalette.primary));
                            documentPdf.rect(margin, 7, 5, 38, 'F');
                        } else if (designId === 6) {
                            documentPdf.setFillColor(...invoiceRgb(invoicePalette.primary));
                            documentPdf.rect(margin, 7, pageWidth - margin * 2, 2, 'F');
                        }
                        const logoX = designId === 4 ? (pageWidth - 86) / 2 : margin;
                        if (logoData) {
                            documentPdf.addImage(logoData, 'PNG', logoX, designId === 4 ? 5 : 8, 64, designId === 4 ? 27 : 30);
                        }
                        documentPdf.setFont('helvetica', 'bold');
                        documentPdf.setFontSize(16);
                        documentPdf.setTextColor(...invoiceRgb(designId === 3 ? '#ffffff' : invoicePalette.dark));
                        const headingX = designId === 4 ? pageWidth / 2 : pageWidth - margin;
                        const headingAlign = designId === 4 ? 'center' : 'right';
                        const headingY = designId === 4 ? 35 : 22;
                        documentPdf.text('SALES INVOICE', headingX, headingY, { align: headingAlign });
                        documentPdf.setFontSize(8);
                        documentPdf.setTextColor(...invoiceRgb(designId === 3 ? invoicePalette.light : invoicePalette.primary));
                        documentPdf.text(`CUSTOMER COPY  |  ${invoiceNo}`, headingX, headingY + 7, { align: headingAlign });
                        documentPdf.setDrawColor(...invoiceRgb(invoicePalette.primary));
                        documentPdf.setLineWidth(designId === 2 ? 0.45 : 1.2);
                        documentPdf.line(margin, 47, pageWidth - margin, 47);

                        const cardY = 52;
                        const cardHeight = 22;
                        const cardGap = 5;
                        const cardWidth = (pageWidth - margin * 2 - cardGap) / 2;
                        const drawInfoCard = (x, firstLabel, firstValue, secondLabel, secondValue) => {
                            const neutralCards = designId === 1 || designId === 4;
                            documentPdf.setFillColor(...invoiceRgb(neutralCards ? '#f0f2f5' : invoicePalette.pale));
                            documentPdf.setDrawColor(...invoiceRgb(neutralCards ? '#d5deea' : invoicePalette.tint));
                            documentPdf.setLineWidth(0.35);
                            if (designId === 2 || designId === 6) {
                                documentPdf.rect(x, cardY, cardWidth, cardHeight, 'F');
                                documentPdf.setDrawColor(...invoiceRgb(invoicePalette.primary));
                                documentPdf.line(x, cardY, x + cardWidth, cardY);
                            } else {
                                documentPdf.roundedRect(x, cardY, cardWidth, cardHeight, designId === 4 ? 8 : 3, designId === 4 ? 8 : 3, 'FD');
                            }
                            documentPdf.setFontSize(7);
                            documentPdf.setTextColor(...invoiceRgb(neutralCards ? '#123766' : invoicePalette.primary));
                            documentPdf.setFont('helvetica', 'bold');
                            documentPdf.text(firstLabel, x + 4, cardY + 8);
                            documentPdf.text(secondLabel, x + 4, cardY + 17);
                            documentPdf.setTextColor(...invoiceRgb(neutralCards ? '#172f4d' : invoicePalette.dark));
                            documentPdf.setFont('helvetica', 'normal');
                            documentPdf.text(documentPdf.splitTextToSize(String(firstValue ?? ''), cardWidth - 28)[0] || '-', x + 25, cardY + 8);
                            documentPdf.text(documentPdf.splitTextToSize(String(secondValue ?? ''), cardWidth - 28)[0] || '-', x + 25, cardY + 17);
                        };
                        drawInfoCard(margin, 'INVOICE NO', invoiceNo, 'DATE', saleDate);
                        const paymentLabel = isEvcPlusPayment(sale.payment_method)
                            ? `EVC Plus: ${sale.payment_number}`
                            : paymentMethodLabel;
                        drawInfoCard(margin + cardWidth + cardGap, 'CUSTOMER', sale.customer_name, 'PAYMENT', paymentLabel);
                        const pdfItemPages = [];
                        for (let itemIndex = 0; itemIndex < details.items.length; itemIndex += 35) {
                            pdfItemPages.push(details.items.slice(itemIndex, itemIndex + 35));
                        }
                        if (!pdfItemPages.length) pdfItemPages.push([]);
                        for (let itemPageIndex = 0; itemPageIndex < pdfItemPages.length; itemPageIndex += 1) {
                            if (itemPageIndex > 0) {
                                documentPdf.addPage();
                                documentPdf.setFont('helvetica', 'bold');
                                documentPdf.setFontSize(8);
                                documentPdf.setTextColor(...invoiceRgb(invoicePalette.dark));
                                documentPdf.text(`SALES INVOICE ${invoiceNo} - CONTINUED`, margin, 16);
                                documentPdf.setDrawColor(...invoiceRgb(invoicePalette.primary));
                                documentPdf.line(margin, 19, pageWidth - margin, 19);
                            }
                            const pageItems = pdfItemPages[itemPageIndex];
                            documentPdf.autoTable({
                                startY: itemPageIndex === 0 ? 80 : 23,
                                margin: { left: margin, right: margin, bottom: 14 },
                                head: [['#', 'Product', 'Qty', 'Unit', 'Unit Price', 'Amount']],
                                body: pageItems.map((item, index) => [
                                    String(itemPageIndex * 35 + index + 1),
                                    String(item.product_name ?? ''),
                                    String(item.qty),
                                    String(item.unit_type || 'PCS'),
                                    unitPrice(item.unit_price),
                                    money(item.line_total),
                                ]),
                                theme: 'grid',
                                styles: { font: 'helvetica', fontSize: 8, cellPadding: 0.5, overflow: 'ellipsize', lineColor: invoiceRgb(invoicePalette.tint), lineWidth: 0.2, textColor: invoiceRgb(invoicePalette.dark), minCellHeight: 3.4 },
                                headStyles: { fillColor: invoiceRgb(designId === 3 ? invoicePalette.primary : invoicePalette.dark), textColor: [255, 255, 255], fontStyle: 'bold', lineColor: invoiceRgb(invoicePalette.primary), lineWidth: 0.35 },
                                alternateRowStyles: { fillColor: invoiceRgb(invoicePalette.pale) },
                                columnStyles: {
                                    0: { halign: 'center', cellWidth: 9 },
                                    1: { cellWidth: 'auto' },
                                    2: { halign: 'center', cellWidth: 13 },
                                    3: { halign: 'center', cellWidth: 13 },
                                    4: { halign: 'right', cellWidth: 29 },
                                    5: { halign: 'right', cellWidth: 29 },
                                },
                                didDrawPage: () => {
                                    documentPdf.setDrawColor(...invoiceRgb(invoicePalette.primary));
                                    documentPdf.setLineWidth(0.6);
                                    documentPdf.line(margin, pageHeight - 12, pageWidth - margin, pageHeight - 12);
                                },
                            });
                        }
                        let totalY = documentPdf.lastAutoTable.finalY + 4;
                        if (totalY + 58 > pageHeight - 14) {
                            documentPdf.addPage();
                            totalY = 14;
                        }
                        const totalWidth = 82;
                        const totalHeight = 24;
                        const totalX = pageWidth - margin - totalWidth;
                        documentPdf.setFillColor(...invoiceRgb(invoicePalette.pale));
                        documentPdf.setDrawColor(...invoiceRgb(invoicePalette.tint));
                        documentPdf.roundedRect(totalX, totalY, totalWidth, totalHeight, 3, 3, 'FD');
                        documentPdf.setFillColor(...invoiceRgb(invoicePalette.primary));
                        documentPdf.roundedRect(totalX, totalY, totalWidth, 3, 1, 1, 'F');
                        documentPdf.setFont('helvetica', 'bold');
                        documentPdf.setFontSize(9);
                        documentPdf.setTextColor(...invoiceRgb('#64727b'));
                        documentPdf.text('TOTAL TO PAY', totalX + 6, totalY + 9);
                        documentPdf.setFontSize(12);
                        documentPdf.setTextColor(...invoiceRgb(invoicePalette.dark));
                        documentPdf.text(money(Number(sale.total)), totalX + 6, totalY + 19);

                        const paymentDetailsWidth = pageWidth - margin * 2 - totalWidth - 8;
                        const paymentDetailsY = totalY + (totalHeight - 18) / 2;
                        const paymentDetailsHeight = 18;
                        documentPdf.setFillColor(...invoiceRgb('#f5f7fa'));
                        documentPdf.setDrawColor(...invoiceRgb('#e1e6ed'));
                        documentPdf.roundedRect(margin, paymentDetailsY, paymentDetailsWidth, paymentDetailsHeight, 2, 2, 'FD');
                        documentPdf.setFillColor(...invoiceRgb('#c45a0a'));
                        documentPdf.rect(margin, paymentDetailsY, 2, paymentDetailsHeight, 'F');
                        documentPdf.setFont('helvetica', 'bold');
                        documentPdf.setFontSize(9);
                        documentPdf.setTextColor(...invoiceRgb('#1d2738'));
                        documentPdf.text('PAYMENT METHOD', margin + 6, paymentDetailsY + 7);
                        documentPdf.setFont('helvetica', 'normal');
                        documentPdf.setFontSize(9);
                        documentPdf.setTextColor(...invoiceRgb('#596372'));
                        documentPdf.text(`EVC PLUS: ${String(sale.shop_phone || '-')}`, margin + 6, paymentDetailsY + 13);

                        documentPdf.setFont('helvetica', 'italic');
                        documentPdf.setFontSize(10);
                        documentPdf.setTextColor(...invoiceRgb('#718198'));
                        documentPdf.text(
                            `Thank you for your business - ${String(sale.shop_name || 'Xisaabiye')}`,
                            pageWidth / 2,
                            totalY + totalHeight + 8,
                            { align: 'center' }
                        );

                        documentPdf.save(`${invoiceNo}.pdf`);
                    } catch (error) {
                        body.insertAdjacentHTML('afterbegin', `<div class="alert alert-danger" role="alert">${escapeHtml(error.message)}</div>`);
                    }
                };
            } catch (error) {
                body.innerHTML = `<div class="alert alert-danger mb-0" role="alert">${escapeHtml(error.message)}</div>`;
            }
        }

        async function renderPos() {
            try {
                const [products, customers] = await Promise.all([
                    api('products'),
                    api('customers'),
                ]);
                let posPalette;
                try {
                    posPalette = await invoiceBrandPalette();
                } catch (error) {
                    console.error('Unable to read client logo colors for POS.', error);
                }

                const cart = [];
                let activeCategory = 'all';
                let searchQuery = '';
                const categoryIcons = [
                    [/baby|diaper|kid/i, 'bi-balloon-heart'],
                    [/food|grocery|snack/i, 'bi-basket2'],
                    [/drink|beverage|water/i, 'bi-cup-straw'],
                    [/phone|mobile|electronic/i, 'bi-phone'],
                    [/cloth|fashion|wear/i, 'bi-handbag'],
                    [/beauty|hygiene|cosmetic/i, 'bi-droplet'],
                    [/toy|game/i, 'bi-puzzle'],
                    [/home|kitchen|house/i, 'bi-house'],
                ];
                const iconForCategory = category => categoryIcons.find(([pattern]) => pattern.test(category))?.[1] || 'bi-tag';
                const categories = [...new Set(products.map(product => String(product.category ?? '').trim()).filter(Boolean))]
                    .sort((left, right) => left.localeCompare(right));

                function renderCart() {
                    const total = cart.reduce((sum, item) => sum + Math.round(Number(item.unit_price) * Number(item.qty) * 100) / 100, 0);
                    document.getElementById('cartTable').innerHTML = `
                        <div class="pos-current-sale-header">
                            <h4 class="pos-current-sale-title"><i class="bi bi-cart3" aria-hidden="true"></i>Current Sale <span class="pos-cart-count">${cart.reduce((sum, item) => sum + item.qty, 0)} items</span></h4>
                            <button class="pos-clear-cart" type="button" data-cart-clear aria-label="Clear current sale" title="Clear current sale" ${cart.length ? '' : 'disabled'}><i class="bi bi-trash3" aria-hidden="true"></i></button>
                        </div>
                        <div class="pos-cart-content">
                            ${cart.length ? cart.map(item => {
                                const product = products.find(entry => Number(entry.id) === item.id);
                                const lineTotal = Math.round(Number(item.unit_price) * Number(item.qty) * 100) / 100;
                                return `
                                    <article class="pos-cart-item">
                                        <div class="pos-cart-item-info">
                                            <span class="pos-cart-item-name" title="${escapeHtml(product?.name || 'Unknown product')}">${escapeHtml(product?.name || 'Unknown product')}</span>
                                            <span class="pos-cart-item-code">${escapeHtml(product?.barcode || 'Product')}</span>
                                        </div>
                                        <strong class="pos-cart-item-line-total">${money(lineTotal)}</strong>
                                        <div class="pos-cart-item-controls">
                                            <div class="pos-quantity-control" aria-label="Quantity controls for ${escapeHtml(product?.name || 'product')}">
                                                <button type="button" data-cart-minus="${item.id}" aria-label="Decrease quantity"><i class="bi bi-dash" aria-hidden="true"></i></button>
                                                <span>${item.qty}</span>
                                                <button type="button" data-cart-plus="${item.id}" aria-label="Increase quantity"><i class="bi bi-plus" aria-hidden="true"></i></button>
                                            </div>
                                            <input class="form-control pos-cart-price" type="number" min="0" step="0.000001" value="${escapeHtml(item.unit_price)}" data-cart-price="${item.id}" aria-label="Selling price for ${escapeHtml(product?.name || 'product')}">
                                            <button class="pos-cart-remove" type="button" data-cart-remove="${item.id}" aria-label="Remove ${escapeHtml(product?.name || 'product')} from sale"><i class="bi bi-trash3" aria-hidden="true"></i></button>
                                        </div>
                                    </article>
                                `;
                            }).join('') : `
                                <div class="pos-cart-empty">
                                    <i class="bi bi-bag" aria-hidden="true"></i>
                                    <strong>Your sale is empty</strong>
                                    <span>Add products to start a sale.</span>
                                </div>
                            `}
                        </div>
                        <div class="pos-cart-summary"><span>Subtotal <span class="muted">(${cart.reduce((sum, item) => sum + item.qty, 0)} items)</span></span><strong>${money(total)}</strong></div>
                        <button class="pos-checkout-button" id="openCheckoutBtn" type="button" ${cart.length ? '' : 'disabled'}>
                            <i class="bi bi-check-circle-fill" aria-hidden="true"></i>Complete Sale
                        </button>
                    `;
                    document.getElementById('posCheckoutTotal').textContent = money(total);

                    document.querySelectorAll('#cartTable [data-cart-price]').forEach((input) => {
                        input.addEventListener('change', () => {
                            const item = cart.find(entry => entry.id === Number(input.dataset.cartPrice));
                            const price = input.value.trim();
                            if (!item) return;
                            if (!/^\d{1,10}(?:\.\d{1,6})?$/.test(price)) {
                                alert('Enter a selling price with no more than six decimal places');
                                input.value = item.unit_price;
                                return;
                            }
                            item.unit_price = price;
                            renderCart();
                        });
                    });

                    document.querySelectorAll('#cartTable [data-cart-minus]').forEach((button) => {
                        button.addEventListener('click', () => {
                            const productId = Number(button.dataset.cartMinus);
                            const entry = cart.find(item => item.id === productId);
                            if (!entry) return;
                            if (entry.qty > 1) {
                                entry.qty -= 1;
                            } else {
                                cart.splice(cart.indexOf(entry), 1);
                            }
                            renderCart();
                        });
                    });

                    document.querySelectorAll('#cartTable [data-cart-plus]').forEach((button) => {
                        button.addEventListener('click', () => {
                            const productId = Number(button.dataset.cartPlus);
                            const entry = cart.find(item => item.id === productId);
                            const product = products.find(p => Number(p.id) === productId);
                            if (!product) return;
                            if (entry) {
                                entry.qty += 1;
                            } else {
                                cart.push({ id: productId, qty: 1, unit_price: String(product.price) });
                            }
                            renderCart();
                        });
                    });
                    document.querySelectorAll('#cartTable [data-cart-remove]').forEach(button => {
                        button.addEventListener('click', () => {
                            const item = cart.find(entry => entry.id === Number(button.dataset.cartRemove));
                            if (!item) return;
                            cart.splice(cart.indexOf(item), 1);
                            renderCart();
                        });
                    });
                    document.querySelector('#cartTable [data-cart-clear]')?.addEventListener('click', () => {
                        cart.splice(0, cart.length);
                        renderCart();
                    });

                    document.getElementById('openCheckoutBtn').addEventListener('click', () => {
                        if (!cart.length) return;
                        bootstrap.Modal.getOrCreateInstance(document.getElementById('posCheckoutModal')).show();
                    });
                }

                function addProductToCart(productId) {
                    const product = products.find(item => Number(item.id) === Number(productId));
                    if (!product) return;
                    const existing = cart.find(item => item.id === Number(product.id));
                    if (existing) {
                        existing.qty += 1;
                    } else {
                        cart.push({ id: Number(product.id), qty: 1, unit_price: String(product.price) });
                    }
                    renderCart();
                }

                function renderCategories() {
                    const categoriesHost = document.getElementById('posCategoryList');
                    const options = [{ name: 'All products', value: 'all', icon: 'bi-grid' }, ...categories.map(name => ({
                        name,
                        value: name,
                        icon: iconForCategory(name),
                    }))];
                    categoriesHost.innerHTML = options.map(category => `
                        <button class="pos-category-button${activeCategory === category.value ? ' active' : ''}" type="button" data-pos-category="${escapeHtml(category.value)}">
                            <i class="bi ${category.icon}" aria-hidden="true"></i>${escapeHtml(category.name)}
                        </button>
                    `).join('');
                    categoriesHost.querySelectorAll('[data-pos-category]').forEach(button => {
                        button.addEventListener('click', () => {
                            activeCategory = button.dataset.posCategory;
                            renderCategories();
                            renderProducts();
                        });
                    });
                }

                function renderProducts() {
                    const search = searchQuery.trim().toLowerCase();
                    const filteredProducts = products.filter(product => {
                        const matchesCategory = activeCategory === 'all' || String(product.category ?? '').trim() === activeCategory;
                        const matchesSearch = !search || [product.name, product.category, product.barcode]
                            .some(value => String(value ?? '').toLowerCase().includes(search));
                        return matchesCategory && matchesSearch;
                    });
                    document.getElementById('posProductCount').textContent = `${filteredProducts.length} ${filteredProducts.length === 1 ? 'product' : 'products'}`;
                    document.getElementById('posProductGrid').innerHTML = filteredProducts.length ? filteredProducts.map(product => {
                        const stock = Number(product.qty);
                        const lowStock = stock <= Number(product.min_stock || 0);
                        const categoryIcon = iconForCategory(String(product.category || ''));
                        return `
                            <article class="pos-product-card">
                                <div class="pos-product-visual" aria-hidden="true"><i class="bi ${categoryIcon}"></i></div>
                                <h5 class="pos-product-name" title="${escapeHtml(product.name)}">${escapeHtml(product.name)}</h5>
                                <span class="pos-product-code">${escapeHtml(product.barcode || product.category || 'No barcode')}</span>
                                <span class="pos-product-stock${lowStock ? ' low' : ''}"><i class="bi ${stock > 0 ? 'bi-check-circle-fill' : 'bi-exclamation-circle-fill'}" aria-hidden="true"></i>${stock > 0 ? `${stock} in stock` : 'Out of stock'}</span>
                                <div class="pos-product-card-footer">
                                    <span class="pos-product-price">${unitPrice(product.price)}</span>
                                    <button class="pos-add-button" type="button" data-pos-add="${Number(product.id)}" aria-label="Add ${escapeHtml(product.name)} to sale">
                                        <i class="bi bi-plus-lg" aria-hidden="true"></i><span>Add</span>
                                    </button>
                                </div>
                            </article>
                        `;
                    }).join('') : `
                        <div class="pos-cart-empty" style="grid-column:1/-1">
                            <i class="bi bi-search" aria-hidden="true"></i>
                            <strong>No products found</strong>
                            <span>Try another search or category.</span>
                        </div>
                    `;
                    document.querySelectorAll('#posProductGrid [data-pos-add]').forEach(button => {
                        button.addEventListener('click', () => addProductToCart(Number(button.dataset.posAdd)));
                    });
                }

                document.getElementById('view').innerHTML = `
                    <section class="pos-screen" aria-label="Point of Sale">
                        <div class="pos-heading">
                            <div><h3>Point of Sale</h3><p>Search your products and build a sale in a few taps.</p></div>
                            <span class="pos-heading-count"><i class="bi bi-box-seam" aria-hidden="true"></i>${products.length} products available</span>
                        </div>
                        <div class="pos-workspace">
                            <section class="pos-catalog-panel" aria-label="Product catalog">
                                <div class="pos-catalog-tools">
                                    <div class="pos-search">
                                        <i class="bi bi-search" aria-hidden="true"></i>
                                        <input id="posProductSearch" class="form-control" type="search" placeholder="Search by product, barcode, or SKU..." aria-label="Search POS products" autocomplete="off">
                                    </div>
                                    <span class="pos-scan-hint"><i class="bi bi-upc-scan" aria-hidden="true"></i>Type or scan a barcode</span>
                                </div>
                                <div class="pos-category-list" id="posCategoryList" aria-label="Product categories"></div>
                                <div class="pos-catalog-summary">
                                    <h4>Products</h4>
                                    <span id="posProductCount" aria-live="polite"></span>
                                </div>
                                <div class="pos-product-grid" id="posProductGrid"></div>
                            </section>
                            <section class="pos-current-sale" aria-label="Current sale">
                                <div id="cartTable"></div>
                            </section>
                        </div>
                    </section>
                `;
                if (posPalette) {
                    const posScreen = document.querySelector('#view .pos-screen');
                    posScreen.style.setProperty('--pos-brand', posPalette.primary);
                    posScreen.style.setProperty('--pos-brand-strong', darkenBrandColor(posPalette.primary, 0.4));
                    posScreen.style.setProperty('--pos-brand-deep', darkenBrandColor(posPalette.primary, 0.32));
                    posScreen.style.setProperty('--pos-brand-soft', posPalette.pale);
                    posScreen.style.setProperty('--pos-brand-tint', posPalette.tint);
                }

                document.getElementById('posCheckoutFields').innerHTML = `
                    <label>Payment method
                        <select id="posPayment" class="form-select">
                            <option value="Cash">Cash</option>
                            <option value="Mobile Money">Mobile Money</option>
                            <option value="EVC Plus">EVC Plus</option>
                            <option value="Credit">Credit</option>
                        </select>
                    </label>
                    <label id="posPaymentNumberField" class="d-none">EVC Plus receiving number
                        <input id="posPaymentNumber" class="form-control" type="tel" inputmode="tel" maxlength="40" placeholder="Enter EVC Plus receiving number">
                    </label>
                    <label>Customer
                        <select id="posCustomer" class="form-select">
                            <option value="">Select customer</option>
                            ${customers.map(c => `<option value="${c.id}">${c.name}</option>`).join('')}
                        </select>
                    </label>
                `;

                document.getElementById('posProductSearch').addEventListener('input', (event) => {
                    searchQuery = event.target.value;
                    renderProducts();
                });
                document.getElementById('posProductSearch').addEventListener('keydown', event => {
                    if (event.key !== 'Enter') return;
                    const query = event.currentTarget.value.trim().toLowerCase();
                    if (!query) return;
                    const exactProduct = products.find(product =>
                        [product.barcode, product.name].some(value => String(value ?? '').trim().toLowerCase() === query)
                    );
                    if (!exactProduct) return;
                    event.preventDefault();
                    addProductToCart(Number(exactProduct.id));
                    event.currentTarget.value = '';
                    searchQuery = '';
                    renderProducts();
                });

                const paymentSelect = document.getElementById('posPayment');
                const paymentNumberField = document.getElementById('posPaymentNumberField');
                const paymentNumberInput = document.getElementById('posPaymentNumber');
                paymentSelect.addEventListener('change', () => {
                    const isEvcPlusPayment = paymentSelect.value === 'EVC Plus';
                    paymentNumberField.classList.toggle('d-none', !isEvcPlusPayment);
                    paymentNumberInput.required = isEvcPlusPayment;
                    if (!isEvcPlusPayment) paymentNumberInput.value = '';
                });

                renderCategories();
                renderProducts();
                renderCart();

                document.getElementById('posCheckoutForm').onsubmit = async (event) => {
                    event.preventDefault();
                    const payment = document.getElementById('posPayment').value;
                    const customerId = document.getElementById('posCustomer').value;
                    const payload = {
                        shop_id: state.shopId,
                        payment_method: payment,
                        payment_number: payment === 'EVC Plus' ? paymentNumberInput.value.trim() : null,
                        customer_id: customerId || null,
                        items: cart.map(item => {
                            return {
                                product_id: item.id,
                                qty: item.qty,
                                unit_price: item.unit_price,
                            };
                        }),
                    };

                    try {
                        const sale = await api('sale', 'POST', payload);
                        alert(`Sale completed: ${sale.invoice_no}`);
                        const modal = document.getElementById('posCheckoutModal');
                        modal.addEventListener('hidden.bs.modal', () => renderPos(), { once: true });
                        bootstrap.Modal.getInstance(modal).hide();
                    } catch (error) {
                        alert(error.message);
                    }
                };
            } catch (error) {
                document.getElementById('view').innerHTML = `<div class="card"><h3>POS unavailable</h3><p class="muted">${error.message}</p></div>`;
            }
        }

        async function renderInventory() {
            try {
                const [products, taxes, categories] = await Promise.all([api('products'), api('taxes'), api('categories')]);
                const canManageCategories = state.user?.role === 'admin' || state.user?.permissions?.includes('categories');
                document.getElementById('view').innerHTML = `
                    <div class="card">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                            <div><h3 class="mb-1">Add Product</h3><p class="muted mb-0">Choose a category from this shop's category list. New products start with zero stock; receive stock and enter its cost in Purchases.</p></div>
                            ${canManageCategories ? '<button class="btn btn-outline-primary" type="button" data-open-categories><i class="bi bi-tags me-1" aria-hidden="true"></i>Manage categories</button>' : ''}
                        </div>
                        <form id="productForm" class="form-grid">
                            <label>SKU<input name="sku" maxlength="80" required placeholder="Unique stock-keeping code"></label>
                            <label>Barcode<input name="barcode" required></label>
                            <label>Name<input name="name" required></label>
                            <label>Category
                                <select class="form-select" name="category" required ${categories.length ? '' : 'disabled'}>
                                    <option value="">${categories.length ? 'Select category' : 'No categories available'}</option>
                                    ${categories.map(category => `<option value="${escapeHtml(category.name)}">${escapeHtml(category.name)}</option>`).join('')}
                                </select>
                            </label>
                            <label>Price<input type="number" min="0" step="0.000001" name="price" required></label>
                            <label>Sale price (optional)<input type="number" min="0" step="0.000001" name="sale_price" placeholder="Leave blank for regular price"></label>
                            <label>Description<textarea name="description" maxlength="5000" rows="2" placeholder="Product details for customers"></textarea></label>
                            <label>Sizes (comma separated)<input name="size_options" list="productSizeOptions" maxlength="500" placeholder="S, M, L, XL, XXL"></label>
                            <label>Colors (comma separated)<input name="color_options" maxlength="500" placeholder="Black, Blue"></label>
                            <label class="col-12">Product photos (up to 8, PNG, JPEG or WebP; up to 4 MB each)<input class="form-control" type="file" name="images" accept="image/png,image/jpeg,image/webp" multiple></label>
                            <p class="muted small col-12 mb-0">Size and color options share the product's existing stock quantity. Track exact stock separately for each variant only after setting up a dedicated variant inventory workflow.</p>
                            <datalist id="productSizeOptions"><option value="S"><option value="M"><option value="L"><option value="XL"><option value="XXL"></datalist>
                            <label class="d-flex align-items-center gap-2"><input type="checkbox" name="is_featured" value="1"> Feature in online store</label>
                            <label>Sales tax
                                <select class="form-select" name="tax_id">
                                    <option value="">No tax</option>
                                    ${taxes.filter(tax => Number(tax.is_active) && ['sales', 'both'].includes(tax.usage_type)).map(tax => `<option value="${Number(tax.id)}">${escapeHtml(tax.name)} (${Number(tax.rate)}%)</option>`).join('')}
                                </select>
                            </label>
                            <label>Min Stock<input type="number" step="1" name="min_stock" required></label>
                            <div style="display:flex; align-items:end;"><button class="btn btn-primary" type="submit">Save</button></div>
                        </form>
                    </div>
                    <div class="card">
                        <h3>Products</h3>
                        <table>
                            <thead><tr><th>SKU</th><th>Barcode</th><th>Name</th><th>Category</th><th>Price</th><th>Availability</th><th>Status</th><th>Actions</th></tr></thead>
                            <tbody>
                                ${products.map(product => `
                                    <tr>
                                        <td>${escapeHtml(product.sku || '')}</td>
                                        <td>${escapeHtml(product.barcode)}</td>
                                        <td>${escapeHtml(product.name)}</td>
                                        <td>${escapeHtml(product.category)}</td>
                                        <td>${unitPrice(product.price)}${product.sale_price ? `<small class="d-block text-success">Sale ${unitPrice(product.sale_price)} · ${Math.round((Number(product.price) - Number(product.sale_price)) / Number(product.price) * 100)}% off</small>` : ''}</td>
                                        <td>${Number(product.qty) > 0 ? `${Number(product.qty)} available` : 'Out of stock'}</td>
                                        <td><span class="status ${product.qty <= product.min_stock ? 'danger' : ''}">${product.qty <= product.min_stock ? 'Low Stock' : 'In Stock'}</span></td>
                                        <td><button class="btn btn-outline-primary btn-sm" type="button"
                                            data-edit-product="${Number(product.id)}"
                                            data-product-name="${escapeHtml(product.name)}"
                                            data-product-category="${escapeHtml(product.category)}"
                                            data-product-sku="${escapeHtml(product.sku || product.barcode)}"
                                            data-product-barcode="${escapeHtml(product.barcode)}"
                                            data-product-price="${Number(product.price)}"
                                            data-product-sale-price="${product.sale_price === null ? '' : Number(product.sale_price)}"
                                            data-product-description="${escapeHtml(product.description || '')}"
                                            data-product-sizes="${escapeHtml(product.size_options || '')}"
                                            data-product-colors="${escapeHtml(product.color_options || '')}"
                                            data-product-featured="${Number(product.is_featured)}"
                                            data-product-visible="${Number(product.store_visible)}"
                                            data-product-image="${product.image_path ? '1' : '0'}">
                                            <i class="bi bi-pencil me-1" aria-hidden="true"></i>Store details
                                        </button></td>
                                    </tr>
                                `).join('')}
                            </tbody>
                        </table>
                    </div>
                    <div class="modal fade" id="editProductModal" tabindex="-1" aria-labelledby="editProductTitle" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <form class="modal-content" id="editProductForm">
                                <div class="modal-header">
                                    <h2 class="modal-title fs-5" id="editProductTitle">Edit Product</h2>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" name="id">
                                    <label class="form-label w-100">Product name<input class="form-control" name="name" maxlength="150" required></label>
                                    <label class="form-label w-100">Category
                                        <select class="form-select" name="category" required>
                                            <option value="">Select category</option>
                                            ${categories.map(category => `<option value="${escapeHtml(category.name)}">${escapeHtml(category.name)}</option>`).join('')}
                                        </select>
                                    </label>
                                    <label class="form-label w-100">SKU<input class="form-control" name="sku" maxlength="80" required></label>
                                    <label class="form-label w-100">Barcode<input class="form-control" name="barcode" maxlength="80" required></label>
                                    <label class="form-label w-100">Selling price<input class="form-control" type="number" name="price" min="0" step="0.000001" required></label>
                                    <label class="form-label w-100">Sale price<input class="form-control" type="number" name="sale_price" min="0" step="0.000001" placeholder="Optional"></label>
                                    <label class="form-label w-100">Product description<textarea class="form-control" name="description" maxlength="5000" rows="3"></textarea></label>
                                    <label class="form-label w-100">Sizes (comma separated)<input class="form-control" name="size_options" list="productSizeOptions" maxlength="500" placeholder="S, M, L, XL, XXL"></label>
                                    <label class="form-label w-100">Colors (comma separated)<input class="form-control" name="color_options" maxlength="500" placeholder="Black, Blue"></label>
                                    <div class="product-gallery-manager w-100">
                                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                                            <div><strong>Product image gallery</strong><p class="muted small mb-0">Photos over 512 KB are resized and compressed in supported browsers before upload.</p></div>
                                            <div class="d-flex align-items-center gap-2">
                                                <label class="btn btn-outline-primary btn-sm mb-0">Choose photos<input class="visually-hidden" type="file" id="productGalleryUpload" accept="image/png,image/jpeg,image/webp" multiple></label>
                                                <button class="btn btn-primary btn-sm" type="button" id="uploadProductGalleryButton" disabled>Upload</button>
                                            </div>
                                        </div>
                                        <div id="productImageGallery" class="product-image-gallery" aria-live="polite"></div>
                                    </div>
                                    <div class="d-flex flex-wrap gap-3">
                                        <label class="form-check-label"><input class="form-check-input me-1" type="checkbox" name="is_featured" value="1">Featured product</label>
                                        <label class="form-check-label"><input class="form-check-input me-1" type="checkbox" name="store_visible" value="1">Show in online store</label>
                                    </div>
                                    <button class="btn btn-outline-danger btn-sm" type="button" id="removeProductImage" hidden>Remove all photos</button>
                                    <p class="muted small mb-0">Stock and purchase cost are not changed here. All size and color options use product-level stock.</p>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                                    <button class="btn btn-primary" type="submit">Save Changes</button>
                                </div>
                            </form>
                        </div>
                    </div>
                `;

                const optimizeStoreProductImage = async file => {
                    if (!window.createImageBitmap || file.size <= 512 * 1024) return file;
                    const bitmap = await createImageBitmap(file);
                    try {
                        const scale = Math.min(1, 1800 / Math.max(bitmap.width, bitmap.height));
                        const canvas = document.createElement('canvas');
                        canvas.width = Math.max(1, Math.round(bitmap.width * scale));
                        canvas.height = Math.max(1, Math.round(bitmap.height * scale));
                        const context = canvas.getContext('2d');
                        if (!context) return file;
                        context.drawImage(bitmap, 0, 0, canvas.width, canvas.height);
                        const optimized = await new Promise(resolve => canvas.toBlob(resolve, 'image/webp', 0.82));
                        if (!optimized || optimized.size >= file.size) return file;
                        const baseName = file.name.replace(/\.[^.]+$/, '') || 'product-image';
                        return new File([optimized], `${baseName}.webp`, { type: 'image/webp', lastModified: file.lastModified });
                    } finally {
                        bitmap.close();
                    }
                };
                const uploadProductImages = async (productId, files, operation = 'upload', imageId = null) => {
                    if (!files || files.length === 0) return;
                    const payload = new FormData();
                    payload.append('shop_id', String(state.shopId));
                    payload.append('product_id', String(productId));
                    payload.append('operation', operation);
                    const optimizedFiles = [];
                    for (const file of Array.from(files)) {
                        optimizedFiles.push(await optimizeStoreProductImage(file));
                    }
                    if (imageId !== null) {
                        payload.append('image_id', String(imageId));
                        payload.append('image', optimizedFiles[0]);
                    } else {
                        optimizedFiles.forEach(file => payload.append('images[]', file));
                    }
                    await api('product_image_update', 'POST', payload);
                };
                const productImageGallery = document.getElementById('productImageGallery');
                const refreshProductImageGallery = async productId => {
                    const result = await api('product_images', 'GET', { product_id: productId });
                    const images = result.images || [];
                    productImageGallery.innerHTML = images.length ? images.map(image => `
                        <article class="product-image-card">
                            <img src="${escapeHtml(image.image_url)}" alt="${image.is_main ? 'Main product image' : 'Product gallery image'}" loading="lazy">
                            <div class="product-image-card-actions">
                                ${image.is_main ? '<span class="badge text-bg-success d-flex align-items-center">Main image</span>' : `<button class="btn btn-outline-primary btn-sm" type="button" data-gallery-main="${Number(image.id)}">Set main</button>`}
                                <label class="btn btn-outline-secondary btn-sm mb-0">Replace<input class="visually-hidden" type="file" accept="image/png,image/jpeg,image/webp" data-gallery-replace="${Number(image.id)}"></label>
                                <button class="btn btn-outline-danger btn-sm" type="button" data-gallery-delete="${Number(image.id)}" aria-label="Delete image">Delete</button>
                            </div>
                        </article>
                    `).join('') : '<p class="muted small mb-0">No product photos yet. Add up to 8 images.</p>';
                    document.getElementById('removeProductImage').hidden = images.length === 0;
                    document.getElementById('uploadProductGalleryButton').disabled = images.length >= 8;
                    document.getElementById('productGalleryUpload').disabled = images.length >= 8;
                };
                const galleryProductId = () => document.getElementById('editProductForm').elements.id.value;
                document.getElementById('productForm').addEventListener('submit', async (event) => {
                    event.preventDefault();
                    const formElement = event.currentTarget;
                    const form = new FormData(formElement);
                    const payload = Object.fromEntries([...form.entries()].filter(([name]) => name !== 'images'));
                    payload.shop_id = state.shopId;
                    try {
                        const product = await api('product', 'POST', payload);
                        await uploadProductImages(product.id, formElement.elements.images.files);
                        renderInventory();
                    } catch (error) {
                        alert(error.message);
                    }
                });
                document.querySelectorAll('[data-edit-product]').forEach((button) => {
                    button.addEventListener('click', () => {
                        const form = document.getElementById('editProductForm');
                        form.elements.id.value = button.dataset.editProduct;
                        form.elements.name.value = button.dataset.productName;
                        form.elements.category.value = button.dataset.productCategory;
                        form.elements.sku.value = button.dataset.productSku;
                        form.elements.barcode.value = button.dataset.productBarcode;
                        form.elements.price.value = button.dataset.productPrice;
                        form.elements.sale_price.value = button.dataset.productSalePrice;
                        form.elements.description.value = button.dataset.productDescription;
                        form.elements.size_options.value = button.dataset.productSizes;
                        form.elements.color_options.value = button.dataset.productColors;
                        form.elements.is_featured.checked = button.dataset.productFeatured === '1';
                        form.elements.store_visible.checked = button.dataset.productVisible === '1';
                        document.getElementById('productGalleryUpload').value = '';
                        document.getElementById('uploadProductGalleryButton').disabled = true;
                        document.getElementById('removeProductImage').dataset.productId = button.dataset.editProduct;
                        bootstrap.Modal.getOrCreateInstance(document.getElementById('editProductModal')).show();
                        refreshProductImageGallery(button.dataset.editProduct).catch(error => alert(error.message));
                    });
                });
                document.getElementById('editProductForm').addEventListener('submit', async (event) => {
                    event.preventDefault();
                    const form = event.currentTarget;
                    const payload = Object.fromEntries([...new FormData(form).entries()].filter(([name]) => name !== 'images'));
                    payload.shop_id = state.shopId;
                    try {
                        await api('product_update', 'POST', payload);
                        const modal = document.getElementById('editProductModal');
                        const instance = bootstrap.Modal.getInstance(modal);
                        await new Promise(resolve => {
                            modal.addEventListener('hidden.bs.modal', resolve, { once: true });
                            instance.hide();
                        });
                        renderInventory();
                    } catch (error) {
                        alert(error.message);
                    }
                });
                document.getElementById('removeProductImage').addEventListener('click', async event => {
                    if (!window.confirm('Delete all images for this product?')) return;
                    const payload = new FormData();
                    payload.append('shop_id', String(state.shopId));
                    payload.append('product_id', event.currentTarget.dataset.productId);
                    payload.append('operation', 'delete_all');
                    try {
                        await api('product_image_update', 'POST', payload);
                        await refreshProductImageGallery(event.currentTarget.dataset.productId);
                    } catch (error) {
                        alert(error.message);
                    }
                });
                document.getElementById('productGalleryUpload').addEventListener('change', event => {
                    const button = document.getElementById('uploadProductGalleryButton');
                    const fileCount = event.currentTarget.files.length;
                    button.disabled = fileCount === 0 || fileCount > 8;
                    button.textContent = fileCount > 0 ? `Upload ${fileCount} photo${fileCount === 1 ? '' : 's'}` : 'Upload';
                });
                document.getElementById('uploadProductGalleryButton').addEventListener('click', async event => {
                    const button = event.currentTarget;
                    const productId = galleryProductId();
                    const files = document.getElementById('productGalleryUpload').files;
                    try {
                        await uploadProductImages(productId, files);
                        document.getElementById('productGalleryUpload').value = '';
                        button.textContent = 'Upload';
                        await refreshProductImageGallery(productId);
                    } catch (error) {
                        alert(error.message);
                    }
                });
                productImageGallery.addEventListener('click', async event => {
                    const button = event.target.closest('[data-gallery-main],[data-gallery-delete]');
                    if (!button) return;
                    const productId = galleryProductId();
                    const imageId = button.dataset.galleryMain || button.dataset.galleryDelete;
                    if (button.hasAttribute('data-gallery-delete') && !window.confirm('Delete this product photo?')) return;
                    const payload = new FormData();
                    payload.append('shop_id', String(state.shopId));
                    payload.append('product_id', productId);
                    payload.append('image_id', imageId);
                    payload.append('operation', button.hasAttribute('data-gallery-main') ? 'set_main' : 'delete');
                    try {
                        await api('product_image_update', 'POST', payload);
                        await refreshProductImageGallery(productId);
                    } catch (error) {
                        alert(error.message);
                    }
                });
                productImageGallery.addEventListener('change', async event => {
                    const input = event.target.closest('[data-gallery-replace]');
                    if (!input || input.files.length === 0) return;
                    try {
                        await uploadProductImages(galleryProductId(), input.files, 'replace', input.dataset.galleryReplace);
                        await refreshProductImageGallery(galleryProductId());
                    } catch (error) {
                        alert(error.message);
                    }
                });
                document.querySelector('[data-open-categories]')?.addEventListener('click', () => {
                    state.page = 'categories';
                    render();
                });
            } catch (error) {
                document.getElementById('view').innerHTML = `<div class="card"><h3>Inventory unavailable</h3><p class="muted">${error.message}</p></div>`;
            }
        }

        async function renderCategories(notice = '') {
            try {
                const categories = await api('categories');
                document.getElementById('view').innerHTML = `
                    ${notice ? `<div class="alert alert-success" role="status">${escapeHtml(notice)}</div>` : ''}
                    <div class="card">
                        <h3 id="categoryFormHeading">Add Category</h3>
                        <form id="categoryForm" class="form-grid">
                            <input type="hidden" name="id">
                            <label>Category name<input class="form-control" name="name" maxlength="80" required></label>
                            <div class="d-flex align-items-end gap-2">
                                <button class="btn btn-primary" type="submit">Save Category</button>
                                <button class="btn btn-outline-secondary" id="cancelCategoryEdit" type="button" hidden>Cancel edit</button>
                            </div>
                            <p id="categoryMessage" class="col-12 mb-0" role="alert"></p>
                        </form>
                    </div>
                    <div class="card">
                        <h3>Product Categories</h3>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light"><tr><th>Category</th><th>Products</th><th>Actions</th></tr></thead>
                                <tbody>${categories.map(category => `
                                    <tr>
                                        <td class="fw-semibold">${escapeHtml(category.name)}</td>
                                        <td>${Number(category.product_count)}</td>
                                        <td class="text-nowrap">
                                            <button class="btn btn-outline-primary btn-sm" type="button" data-category-edit="${Number(category.id)}"><i class="bi bi-pencil me-1" aria-hidden="true"></i>Edit</button>
                                            <button class="btn btn-outline-danger btn-sm" type="button" data-category-delete="${Number(category.id)}"><i class="bi bi-trash me-1" aria-hidden="true"></i>Delete</button>
                                        </td>
                                    </tr>
                                `).join('') || '<tr><td colspan="3" class="text-center muted py-4">No categories yet. Add one above.</td></tr>'}</tbody>
                            </table>
                        </div>
                        <p class="muted small mb-0">Categories are specific to this shop. A category can only be deleted after its products have been moved to another category.</p>
                    </div>
                `;

                const form = document.getElementById('categoryForm');
                const message = document.getElementById('categoryMessage');
                const submit = form.querySelector('[type="submit"]');
                const cancel = document.getElementById('cancelCategoryEdit');
                const setEditing = (category = null) => {
                    form.elements.id.value = category ? category.id : '';
                    form.elements.name.value = category ? category.name : '';
                    document.getElementById('categoryFormHeading').textContent = category ? 'Edit Category' : 'Add Category';
                    submit.textContent = category ? 'Save Changes' : 'Save Category';
                    cancel.hidden = !category;
                    message.textContent = '';
                };
                form.addEventListener('submit', async (event) => {
                    event.preventDefault();
                    message.className = 'col-12 mb-0';
                    message.textContent = '';
                    try {
                        const payload = Object.fromEntries(new FormData(form).entries());
                        payload.shop_id = state.shopId;
                        await api('category', 'POST', payload);
                        await renderCategories(payload.id ? 'Category updated.' : 'Category added.');
                    } catch (error) {
                        message.classList.add('text-danger');
                        message.textContent = error.message;
                    }
                });
                cancel.addEventListener('click', () => setEditing());
                document.querySelectorAll('[data-category-edit]').forEach((button) => {
                    button.addEventListener('click', () => {
                        const category = categories.find(item => Number(item.id) === Number(button.dataset.categoryEdit));
                        if (!category) return;
                        setEditing(category);
                        form.elements.name.focus();
                    });
                });
                document.querySelectorAll('[data-category-delete]').forEach((button) => {
                    button.addEventListener('click', async () => {
                        const category = categories.find(item => Number(item.id) === Number(button.dataset.categoryDelete));
                        if (!category || !confirm(`Delete the "${category.name}" category?`)) return;
                        try {
                            await api('category_delete', 'POST', { id: Number(category.id), shop_id: state.shopId });
                            await renderCategories('Category deleted.');
                        } catch (error) {
                            message.className = 'col-12 mb-0 text-danger';
                            message.textContent = error.message;
                        }
                    });
                });
            } catch (error) {
                document.getElementById('view').innerHTML = `<div class="card"><h3>Categories unavailable</h3><p class="muted">${escapeHtml(error.message)}</p></div>`;
            }
        }

        async function renderPurchases() {
            try {
                document.getElementById('title').textContent = 'Purchases';
                const [purchases, products, suppliers, taxes] = await Promise.all([
                    api('purchases'),
                    api('products'),
                    api('suppliers'),
                    api('taxes'),
                ]);
                const categories = [...new Set(products.map(product => String(product.category || '').trim()).filter(Boolean))]
                    .sort((left, right) => left.localeCompare(right));
                const invoiceMap = new Map();
                purchases.forEach(purchase => {
                    const key = purchase.order_no
                        ? `order:${purchase.order_no}`
                        : purchase.invoice_no
                            ? `${purchase.supplier_id}:${purchase.invoice_no}`
                            : `legacy:${purchase.id}`;
                    if (!invoiceMap.has(key)) invoiceMap.set(key, { ...purchase, lines: [] });
                    invoiceMap.get(key).lines.push(purchase);
                });
                const purchaseInvoices = Array.from(invoiceMap.values());
                const totalPurchases = purchases.reduce((sum, purchase) => sum + Number(purchase.total || 0), 0);
                const unitsReceived = purchases.reduce((sum, purchase) => sum + Number(purchase.qty || 0), 0);
                const supplierPayables = suppliers.reduce((sum, supplier) => sum + Number(supplier.balance || 0), 0);

                document.getElementById('view').innerHTML = `
                    <div class="purchase-module">
                    <div class="cards purchase-summary-cards" id="purchaseSummaryCards">
                        <div class="card purchase-metric-card"><span class="purchase-metric-icon"><i class="bi bi-receipt" aria-hidden="true"></i></span><div><div class="muted">Purchase Orders</div><div class="metric">${purchaseInvoices.length}</div></div></div>
                        <div class="card purchase-metric-card"><span class="purchase-metric-icon"><i class="bi bi-currency-dollar" aria-hidden="true"></i></span><div><div class="muted">Purchase Value</div><div class="metric">${money(totalPurchases)}</div></div></div>
                        <div class="card purchase-metric-card"><span class="purchase-metric-icon"><i class="bi bi-box-seam" aria-hidden="true"></i></span><div><div class="muted">Units Received</div><div class="metric">${unitsReceived}</div></div></div>
                        <div class="card purchase-metric-card"><span class="purchase-metric-icon"><i class="bi bi-credit-card" aria-hidden="true"></i></span><div><div class="muted">Supplier Payables</div><div class="metric">${money(supplierPayables)}</div></div></div>
                    </div>
                    <div class="card purchase-orders-card" id="purchaseOrdersCard">
                        <div class="purchase-section-heading">
                            <div><h3>Purchase Orders</h3><p>Review and manage orders received into inventory.</p></div>
                            <div class="d-flex gap-2">
                                <button class="btn btn-outline-secondary" type="button" id="refreshPurchaseOrders" aria-label="Refresh purchase orders"><i class="bi bi-arrow-clockwise" aria-hidden="true"></i></button>
                                <button class="btn btn-outline-primary" type="button" id="exportPurchaseOrders"><i class="bi bi-download me-1" aria-hidden="true"></i>Export</button>
                                <button class="btn btn-primary" type="button" id="newPurchaseOrder"><i class="bi bi-plus-lg me-1" aria-hidden="true"></i>New Purchase Order</button>
                            </div>
                        </div>
                        <div class="purchase-filter-panel" id="purchaseOrderFilters">
                            <div class="purchase-filter-title"><i class="bi bi-funnel" aria-hidden="true"></i>Filter orders</div>
                            <div class="row g-2">
                            <div class="col-md-4"><input class="form-control" id="filterPurchaseSearch" type="search" placeholder="Search supplier or invoice" aria-label="Search supplier or invoice"></div>
                            <div class="col-md-2"><input class="form-control" id="filterPurchaseInvoice" placeholder="Supplier Invoice #" aria-label="Filter by supplier invoice number"></div>
                            <div class="col-md-2"><input class="form-control" id="filterPurchaseOrder" placeholder="Order Number" aria-label="Filter by order number"></div>
                            <div class="col-md-2"><select class="form-select" id="filterPurchaseStatus" aria-label="Filter by status"><option value="">All statuses</option><option value="received">Received</option></select></div>
                            <div class="col-md-2"><select class="form-select" id="filterPurchaseType" aria-label="Filter by purchase type"><option value="">All types</option><option value="local">Local</option><option value="international">International</option></select></div>
                            <div class="col-md-3"><select class="form-select" id="filterPurchaseSupplier" aria-label="Filter by supplier"><option value="">All suppliers</option>${suppliers.map(supplier => `<option value="${Number(supplier.id)}">${escapeHtml(supplier.name)}</option>`).join('')}</select></div>
                            <div class="col-md-3"><select class="form-select" id="filterPurchaseCategory" aria-label="Filter by category"><option value="">All categories</option>${categories.map(category => `<option value="${escapeHtml(category.toLowerCase())}">${escapeHtml(category)}</option>`).join('')}</select></div>
                            <div class="col-md-3"><label class="form-label mb-0 small" for="filterPurchaseFrom">From Date</label><input class="form-control" id="filterPurchaseFrom" type="date"></div>
                            <div class="col-md-3"><label class="form-label mb-0 small" for="filterPurchaseTo">To Date</label><input class="form-control" id="filterPurchaseTo" type="date"></div>
                            <div class="col-md-3 d-flex align-items-end"><button class="btn btn-outline-secondary" type="button" id="clearPurchaseFilters">Clear Filters</button></div>
                            </div>
                        </div>
                        <div class="table-responsive purchase-table-wrap">
                            <table class="table table-hover align-middle">
                                <thead class="table-light"><tr><th>Order #</th><th>Order Date</th><th>Supplier Name</th><th>Invoice #</th><th>Destination</th><th>Type</th><th>Received (PC)</th><th>Total</th><th>Status</th><th>Actions</th></tr></thead>
                                <tbody id="purchaseOrderRows">
                                    ${purchaseInvoices.length ? purchaseInvoices.map(purchase => {
                                        const invoiceQty = purchase.lines.reduce((sum, line) => sum + Number(line.qty), 0);
                                        const invoiceTotal = purchase.lines.reduce((sum, line) => sum + Number(line.total), 0);
                                        const lineCategories = [...new Set(purchase.lines.map(line => String(line.category || '').toLowerCase()).filter(Boolean))].join(',');
                                        const orderNo = purchase.order_no || purchase.invoice_no || `PUR-${purchase.id}`;
                                        const purchaseDate = String(purchase.purchase_date || purchase.purchased_at || '').slice(0, 10);
                                        return `
                                            <tr data-order="${escapeHtml(orderNo.toLowerCase())}" data-invoice="${escapeHtml(String(purchase.invoice_no || '').toLowerCase())}" data-search="${escapeHtml(`${orderNo} ${purchase.supplier_name || ''} ${purchase.invoice_no || ''}`.toLowerCase())}" data-status="received" data-type="${escapeHtml(String(purchase.purchase_type || 'Local').toLowerCase())}" data-supplier="${Number(purchase.supplier_id || 0)}" data-category="${escapeHtml(lineCategories)}" data-date="${escapeHtml(purchaseDate)}">
                                                <td class="fw-semibold">${escapeHtml(orderNo)}</td>
                                                <td>${escapeHtml(purchaseDate)}</td>
                                                <td>${escapeHtml(purchase.supplier_name || '-')}</td>
                                                <td>${escapeHtml(purchase.invoice_no || '-')}</td>
                                                <td>${escapeHtml(purchase.destination || 'Store')}</td>
                                                <td><span class="badge text-bg-secondary">${escapeHtml(purchase.purchase_type || 'Local')}</span></td>
                                                <td class="text-success fw-semibold">${invoiceQty} / ${invoiceQty} (100%)</td>
                                                <td class="fw-semibold">${money(invoiceTotal)}</td>
                                                <td><span class="badge text-bg-success">Received</span></td>
                                                <td class="text-nowrap">
                                                    <button class="btn btn-outline-primary btn-sm me-1" type="button" data-view-order="${Number(purchase.id)}" title="View order details" aria-label="View order ${escapeHtml(orderNo)}"><i class="bi bi-eye" aria-hidden="true"></i></button>
                                                    ${purchase.invoice_no ? `<button class="btn btn-outline-secondary btn-sm me-1" type="button" data-edit-purchase="${escapeHtml(purchase.invoice_no)}" data-supplier-id="${Number(purchase.supplier_id)}" data-purchase-date="${escapeHtml(purchase.purchase_date || '')}" title="Edit order"><i class="bi bi-pencil" aria-hidden="true"></i></button><button class="btn btn-outline-danger btn-sm" type="button" data-delete-purchase="${escapeHtml(purchase.invoice_no)}" data-supplier-id="${Number(purchase.supplier_id)}" title="Delete order"><i class="bi bi-trash3" aria-hidden="true"></i></button>` : ''}
                                                </td>
                                            </tr>
                                        `;
                                    }).join('') : '<tr><td colspan="10" class="text-center muted py-4">No purchase orders recorded yet</td></tr>'}
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card purchase-form-card d-none" id="purchaseOrderFormCard">
                        <div class="purchase-section-heading">
                            <div class="purchase-form-heading"><i class="bi bi-file-earmark-plus" aria-hidden="true"></i><div><h3>Create Purchase Order</h3><p>Enter supplier details and add the items to receive into stock.</p></div></div>
                            <button class="btn btn-outline-secondary" type="button" id="cancelPurchaseOrder">Back to Orders</button>
                        </div>
                        <form id="purchaseForm" class="form-grid purchase-form-grid" enctype="multipart/form-data" data-no-popup="true">
                            <label>Order Number<input class="form-control" value="Auto-generated on save" readonly><small class="muted">Auto-generated</small></label>
                            <label>Purchase Date<input type="date" name="purchase_date" value="${new Date(Date.now() - new Date().getTimezoneOffset() * 60000).toISOString().slice(0, 10)}" required></label>
                            <label>Purchase Order Type<select class="form-select" name="purchase_type" required><option value="Local">Local</option><option value="International">International</option></select></label>
                            <label>Supplier
                                <input type="hidden" name="supplier_id" id="purchaseSupplier">
                                <div class="purchase-product-search">
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-search" aria-hidden="true"></i></span>
                                        <input class="form-control" type="search" id="purchaseSupplierSearch" placeholder="Search supplier" autocomplete="off" aria-label="Search suppliers by name" aria-autocomplete="list" aria-expanded="false" aria-controls="purchaseSupplierResults" required>
                                    </div>
                                    <div class="purchase-product-results" id="purchaseSupplierResults" role="listbox" hidden></div>
                                </div>
                            </label>
                            <label>Supplier Invoice #<input class="form-control" type="text" maxlength="100" name="invoice_no" required></label>
                            <label>Deliver To<input class="form-control" name="destination" value="Store" maxlength="100" required></label>
                            <label>Payment Terms (Optional)<input class="form-control" name="payment_terms" maxlength="100" placeholder="e.g. Net 30"></label>
                            <label>Due Date (Optional)<input class="form-control" type="date" name="due_date"></label>
                            <label>Invoice Discount<input class="form-control" id="purchaseDiscount" type="number" name="discount_amount" min="0" step="0.01" value="0.00"></label>
                            <label>Shipping Cost<input class="form-control" id="purchaseShipping" type="number" name="shipping_cost" min="0" step="0.01" value="0.00"></label>
                            <div class="col-12 purchase-item-builder">
                                <div class="card border purchase-item-panel">
                                    <div class="purchase-item-panel-heading">
                                        <i class="bi bi-bag-plus" aria-hidden="true"></i>
                                        <div><h4>Add Items</h4><small>Search a product, press Enter to select the first result, then enter quantity and cost.</small></div>
                                    </div>
                                    <div class="purchase-item-entry" id="purchaseItemEntry">
                                        <label class="purchase-product-field">Product or ingredient
                                            <div class="purchase-product-search">
                                                <div class="input-group">
                                                    <span class="input-group-text"><i class="bi bi-search" aria-hidden="true"></i></span>
                                                    <input class="form-control" type="search" data-new-product placeholder="Search by name or barcode" autocomplete="off" aria-label="Search products by name or barcode" aria-autocomplete="list" aria-expanded="false" aria-controls="purchaseProductResults">
                                                </div>
                                                <div class="purchase-product-results" id="purchaseProductResults" role="listbox" hidden></div>
                                            </div>
                                            <small class="small text-danger" data-product-feedback role="status" aria-live="polite"></small>
                                        </label>
                                        <label class="purchase-unit-field">Unit
                                            <select class="form-select" disabled aria-label="Unit"><option>Piece</option></select>
                                        </label>
                                        <label>Qty<input class="form-control" data-new-qty type="number" min="1" step="1" placeholder="0" aria-label="Quantity"></label>
                                        <label>Unit Cost
                                            <div class="input-group"><span class="input-group-text">$</span><input class="form-control" data-new-cost type="number" min="0.000001" step="0.000001" placeholder="0.00" aria-label="Unit cost"></div>
                                        </label>
                                        <label>Amount<output data-new-amount>$0.00</output></label>
                                        <label class="purchase-average-field">Avg Cost<output data-new-average-cost>—</output></label>
                                        <label class="purchase-margin-field">Margin %<output data-new-margin>—</output></label>
                                        <div class="purchase-add-field"><button class="btn btn-primary" type="button" id="addPurchaseLine"><i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Add to Order</button></div>
                                    </div>
                                </div>
                                <h5 class="purchase-order-items-title mt-3">Order Items</h5>
                                <div class="table-responsive" id="purchaseLineTableWrap"><table class="table align-middle mb-0" id="purchaseLineTable">
                                    <thead><tr><th>Product Name</th><th>Unit</th><th>Qty</th><th>Unit Cost</th><th>Amount</th><th>Avg Cost</th><th>Margin %</th><th>Purchase Tax</th><th><span class="visually-hidden">Actions</span></th></tr></thead>
                                    <tbody id="purchaseLines"></tbody>
                                </table></div>
                            </div>
                            <div class="col-12 purchase-return-total purchase-order-total" id="purchaseOrderTotals">
                                <div class="purchase-order-total-grid">
                                    <div><small>Product Subtotal</small><strong id="purchaseSubtotal">$0.00</strong></div>
                                    <div><small>Invoice Discount</small><strong id="purchaseDiscountTotal">-$0.00</strong></div>
                                    <div><small>Shipping</small><strong id="purchaseShippingTotal">$0.00</strong></div>
                                    <div><small>Purchase Tax</small><strong id="purchaseTaxTotal">$0.00</strong></div>
                                    <div class="purchase-order-grand-total"><small>Total Payable</small><strong id="purchaseGrandTotal">$0.00</strong></div>
                                </div>
                            </div>
                            <label class="col-12">
                                <input class="form-control" type="file" name="attachment" accept="application/pdf,image/png,image/jpeg,image/webp">
                            </label>
                            <label class="col-12">Remarks (Optional)<textarea class="form-control" name="remarks" maxlength="500" rows="2"></textarea></label>
                            <div class="purchase-form-submit"><button class="btn btn-primary" type="submit"><i class="bi bi-check2-circle me-1" aria-hidden="true"></i>Create Purchase Order</button></div>
                        </form>
                    </div>
                    </div>
                `;

                const applyPurchaseFilters = () => {
                    const searchFilter = document.getElementById('filterPurchaseSearch').value.trim().toLowerCase();
                    const invoiceFilter = document.getElementById('filterPurchaseInvoice').value.trim().toLowerCase();
                    const orderFilter = document.getElementById('filterPurchaseOrder').value.trim().toLowerCase();
                    const statusFilter = document.getElementById('filterPurchaseStatus').value;
                    const typeFilter = document.getElementById('filterPurchaseType').value;
                    const supplierFilter = document.getElementById('filterPurchaseSupplier').value;
                    const categoryFilter = document.getElementById('filterPurchaseCategory').value;
                    const fromDate = document.getElementById('filterPurchaseFrom').value;
                    const toDate = document.getElementById('filterPurchaseTo').value;
                    document.querySelectorAll('#purchaseOrderRows tr[data-order]').forEach(row => {
                        const matches = row.dataset.search.includes(searchFilter)
                            && row.dataset.invoice.includes(invoiceFilter)
                            && row.dataset.order.includes(orderFilter)
                            && (!statusFilter || row.dataset.status === statusFilter)
                            && (!typeFilter || row.dataset.type === typeFilter)
                            && (!supplierFilter || row.dataset.supplier === supplierFilter)
                            && (!categoryFilter || row.dataset.category.split(',').includes(categoryFilter))
                            && (!fromDate || row.dataset.date >= fromDate)
                            && (!toDate || row.dataset.date <= toDate);
                        row.classList.toggle('d-none', !matches);
                    });
                };
                document.querySelectorAll('#purchaseOrderFilters input, #purchaseOrderFilters select').forEach(filter => {
                    filter.addEventListener('input', applyPurchaseFilters);
                    filter.addEventListener('change', applyPurchaseFilters);
                });
                if (state.purchaseSupplierFilter) {
                    document.getElementById('filterPurchaseSupplier').value = state.purchaseSupplierFilter;
                    applyPurchaseFilters();
                    state.purchaseSupplierFilter = '';
                }
                document.getElementById('clearPurchaseFilters').addEventListener('click', () => {
                    document.querySelectorAll('#purchaseOrderFilters input, #purchaseOrderFilters select').forEach(filter => {
                        filter.value = '';
                    });
                    state.purchaseSupplierFilter = '';
                    applyPurchaseFilters();
                });
                document.getElementById('refreshPurchaseOrders').addEventListener('click', renderPurchases);
                document.getElementById('exportPurchaseOrders').addEventListener('click', async () => {
                    try {
                        await exportExcel([
                            ['Order Number', 'Date', 'Supplier', 'Supplier Invoice', 'Destination', 'Type', 'Quantity', 'Total'],
                            ...purchaseInvoices.map(purchase => [
                                purchase.order_no || purchase.invoice_no || `PUR-${purchase.id}`,
                                purchase.purchase_date || '',
                                purchase.supplier_name || '',
                                purchase.invoice_no || '',
                                purchase.destination || 'Store',
                                purchase.purchase_type || 'Local',
                                purchase.lines.reduce((sum, line) => sum + Number(line.qty || 0), 0),
                                purchase.lines.reduce((sum, line) => sum + Number(line.total || 0), 0),
                            ]),
                        ], 'Purchase Orders', 'purchase-orders.xlsx');
                    } catch (error) {
                        alert(error.message);
                    }
                });
                document.getElementById('newPurchaseOrder').addEventListener('click', () => {
                    document.getElementById('purchaseSummaryCards').classList.add('d-none');
                    document.getElementById('purchaseOrdersCard').classList.add('d-none');
                    document.getElementById('purchaseOrderFormCard').classList.remove('d-none');
                    document.getElementById('title').textContent = 'New Purchase Order';
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                });
                document.getElementById('cancelPurchaseOrder').addEventListener('click', () => {
                    document.getElementById('purchaseForm').reset();
                    document.getElementById('purchaseLines').replaceChildren();
                    supplierIdInput.value = '';
                    supplierSearch.value = '';
                    supplierSearch.setCustomValidity('');
                    supplierResults.hidden = true;
                    productResults.hidden = true;
                    selectedPurchaseProduct = null;
                    newQtyInput.setCustomValidity('');
                    newCostInput.setCustomValidity('');
                    productFeedback.textContent = '';
                    updatePurchaseSummary();
                    document.getElementById('purchaseOrderFormCard').classList.add('d-none');
                    document.getElementById('purchaseSummaryCards').classList.remove('d-none');
                    document.getElementById('purchaseOrdersCard').classList.remove('d-none');
                    document.getElementById('title').textContent = 'Purchases';
                });

                const newProductSearch = document.querySelector('[data-new-product]');
                const productResults = document.getElementById('purchaseProductResults');
                const supplierSearch = document.getElementById('purchaseSupplierSearch');
                const supplierIdInput = document.getElementById('purchaseSupplier');
                const supplierResults = document.getElementById('purchaseSupplierResults');
                const newQtyInput = document.querySelector('[data-new-qty]');
                const newCostInput = document.querySelector('[data-new-cost]');
                const productFeedback = document.querySelector('[data-product-feedback]');
                const purchaseDateInput = document.querySelector('#purchaseForm [name="purchase_date"]');
                const dueDateInput = document.querySelector('#purchaseForm [name="due_date"]');
                const purchaseDiscountInput = document.getElementById('purchaseDiscount');
                const purchaseShippingInput = document.getElementById('purchaseShipping');
                let selectedPurchaseProduct = null;
                let activeProductResult = -1;
                let activeSupplierResult = -1;
                const updatePurchaseSummary = () => {
                    const rows = Array.from(document.querySelectorAll('#purchaseLines [data-purchase-line]'));
                    const lineSubtotals = rows.map(row => {
                        const qty = Number(row.querySelector('[data-line-qty]').value) || 0;
                        const cost = Number(row.querySelector('[data-line-cost]').value) || 0;
                        return Math.round(qty * cost * 100);
                    });
                    const subtotalCents = lineSubtotals.reduce((sum, amount) => sum + amount, 0);
                    const discountValue = purchaseDiscountInput.value === '' ? 0 : Number(purchaseDiscountInput.value);
                    const shippingValue = purchaseShippingInput.value === '' ? 0 : Number(purchaseShippingInput.value);
                    const discountCents = Math.round((Number.isFinite(discountValue) ? discountValue : 0) * 100);
                    const shippingCents = Math.round((Number.isFinite(shippingValue) ? shippingValue : 0) * 100);
                    purchaseDiscountInput.setCustomValidity(
                        !Number.isFinite(discountValue) || discountValue < 0 || discountCents > subtotalCents
                            ? 'Invoice discount cannot exceed the product subtotal.'
                            : ''
                    );
                    purchaseShippingInput.setCustomValidity(
                        !Number.isFinite(shippingValue) || shippingValue < 0
                            ? 'Shipping cost must be zero or greater.'
                            : ''
                    );
                    let allocatedDiscountCents = 0;
                    let allocatedShippingCents = 0;
                    let taxCents = 0;
                    let totalCents = 0;
                    rows.forEach((row, index) => {
                        const remainingDiscountCents = discountCents - allocatedDiscountCents;
                        const remainingShippingCents = shippingCents - allocatedShippingCents;
                        const lineDiscountCents = index === rows.length - 1
                            ? remainingDiscountCents
                            : Math.min(remainingDiscountCents, subtotalCents > 0 ? Math.round(discountCents * lineSubtotals[index] / subtotalCents) : 0);
                        const lineShippingCents = index === rows.length - 1
                            ? remainingShippingCents
                            : Math.min(remainingShippingCents, subtotalCents > 0 ? Math.round(shippingCents * lineSubtotals[index] / subtotalCents) : 0);
                        allocatedDiscountCents += lineDiscountCents;
                        allocatedShippingCents += lineShippingCents;
                        const inventoryCents = lineSubtotals[index] - lineDiscountCents + lineShippingCents;
                        const taxId = Number(row.querySelector('[data-line-tax]').value);
                        const tax = taxes.find(candidate => Number(candidate.id) === taxId);
                        const lineTaxCents = tax ? Math.round(inventoryCents * Number(tax.rate) / 100) : 0;
                        taxCents += lineTaxCents;
                        totalCents += inventoryCents + lineTaxCents;
                    });
                    document.getElementById('purchaseSubtotal').textContent = money(subtotalCents / 100);
                    document.getElementById('purchaseDiscountTotal').textContent = `-${money(Math.max(0, discountCents) / 100)}`;
                    document.getElementById('purchaseShippingTotal').textContent = money(Math.max(0, shippingCents) / 100);
                    document.getElementById('purchaseTaxTotal').textContent = money(taxCents / 100);
                    document.getElementById('purchaseGrandTotal').textContent = money(totalCents / 100);
                };
                const updateDueDateConstraint = () => {
                    dueDateInput.min = purchaseDateInput.value;
                    dueDateInput.setCustomValidity(
                        dueDateInput.value && dueDateInput.value < purchaseDateInput.value
                            ? 'Due date cannot be earlier than the purchase date.'
                            : ''
                    );
                };
                purchaseDiscountInput.addEventListener('input', updatePurchaseSummary);
                purchaseShippingInput.addEventListener('input', updatePurchaseSummary);
                purchaseDateInput.addEventListener('change', updateDueDateConstraint);
                dueDateInput.addEventListener('change', updateDueDateConstraint);
                document.getElementById('purchaseForm').addEventListener('input', event => {
                    if (event.target.matches('[data-line-qty], [data-line-cost]')) updatePurchaseSummary();
                });
                document.getElementById('purchaseForm').addEventListener('change', event => {
                    if (event.target.matches('[data-line-tax]')) updatePurchaseSummary();
                });
                updateDueDateConstraint();
                updatePurchaseSummary();
                const matchingSuppliers = () => {
                    const search = supplierSearch.value.trim().toLocaleLowerCase();
                    return suppliers.filter(supplier =>
                        [supplier.name, supplier.phone]
                            .some(value => String(value || '').toLocaleLowerCase().includes(search))
                    );
                };
                const selectPurchaseSupplier = supplier => {
                    supplierIdInput.value = supplier ? String(supplier.id) : '';
                    supplierSearch.value = supplier ? supplier.name : '';
                    supplierSearch.setCustomValidity(supplier ? '' : 'Select a supplier from the search results.');
                    supplierResults.hidden = true;
                    supplierResults.innerHTML = '';
                    supplierSearch.setAttribute('aria-expanded', 'false');
                    activeSupplierResult = -1;
                };
                const renderSupplierResults = () => {
                    const matches = matchingSuppliers();
                    supplierResults.innerHTML = matches.length
                        ? matches.map((supplier, index) => `
                            <button class="purchase-product-option" type="button" role="option" aria-selected="${index === activeSupplierResult}" data-purchase-supplier="${Number(supplier.id)}">
                                <span>${escapeHtml(supplier.name)}</span>
                                <small>${supplier.phone ? `Phone: ${escapeHtml(supplier.phone)} · ` : ''}Balance: ${money(supplier.balance)}</small>
                            </button>`).join('')
                        : `<div class="purchase-product-option muted">${suppliers.length ? 'No matching suppliers' : 'No suppliers available'}</div>`;
                    supplierResults.hidden = false;
                    supplierSearch.setAttribute('aria-expanded', 'true');
                    supplierResults.querySelectorAll('[data-purchase-supplier]').forEach(option => {
                        option.addEventListener('mousedown', event => event.preventDefault());
                        option.addEventListener('click', () => {
                            const supplier = suppliers.find(candidate => Number(candidate.id) === Number(option.dataset.purchaseSupplier));
                            if (supplier) selectPurchaseSupplier(supplier);
                        });
                    });
                };
                supplierSearch.addEventListener('input', () => {
                    supplierIdInput.value = '';
                    supplierSearch.setCustomValidity('');
                    activeSupplierResult = -1;
                    renderSupplierResults();
                });
                supplierSearch.addEventListener('focus', renderSupplierResults);
                supplierSearch.addEventListener('keydown', event => {
                    const options = Array.from(supplierResults.querySelectorAll('[data-purchase-supplier]'));
                    if ((event.key === 'ArrowDown' || event.key === 'ArrowUp') && !supplierResults.hidden && options.length) {
                        event.preventDefault();
                        const direction = event.key === 'ArrowDown' ? 1 : -1;
                        activeSupplierResult = (activeSupplierResult + direction + options.length) % options.length;
                        options.forEach((option, index) => option.setAttribute('aria-selected', String(index === activeSupplierResult)));
                        options[activeSupplierResult].scrollIntoView({ block: 'nearest' });
                    } else if (event.key === 'Enter' && !supplierResults.hidden && options.length) {
                        event.preventDefault();
                        const supplier = suppliers.find(candidate => Number(candidate.id) === Number(options[Math.max(0, activeSupplierResult)].dataset.purchaseSupplier));
                        if (supplier) selectPurchaseSupplier(supplier);
                    } else if (event.key === 'Escape') {
                        supplierResults.hidden = true;
                        supplierSearch.setAttribute('aria-expanded', 'false');
                    }
                });
                supplierSearch.addEventListener('blur', () => {
                    window.setTimeout(() => {
                        supplierResults.hidden = true;
                        supplierSearch.setAttribute('aria-expanded', 'false');
                    }, 120);
                });
                const matchingProducts = query => {
                    const search = query.trim().toLocaleLowerCase();
                    return products.filter(product =>
                        [product.name, product.barcode, product.category]
                            .some(value => String(value ?? '').toLocaleLowerCase().includes(search))
                    );
                };
                const selectPurchaseProduct = product => {
                    selectedPurchaseProduct = product;
                    newProductSearch.value = product ? product.name : '';
                    productFeedback.textContent = '';
                    productResults.hidden = true;
                    productResults.innerHTML = '';
                    newProductSearch.setAttribute('aria-expanded', 'false');
                    activeProductResult = -1;
                    updateNewProductInfo();
                };
                const renderProductResults = () => {
                    const matches = matchingProducts(newProductSearch.value);
                    productResults.innerHTML = matches.length
                        ? matches.map((product, index) => `
                            <button class="purchase-product-option" type="button" role="option" aria-selected="${index === activeProductResult}" data-purchase-product="${Number(product.id)}">
                                <span>${escapeHtml(product.name)}</span>
                                <small>${product.category ? `${escapeHtml(product.category)} · ` : ''}${product.barcode ? `Barcode: ${escapeHtml(product.barcode)} · ` : ''}Stock: ${Number(product.qty || 0).toLocaleString('en-US')}</small>
                            </button>`).join('')
                        : `<div class="purchase-product-option muted">${products.length ? 'No matching products' : 'No products available'}</div>`;
                    productResults.hidden = false;
                    newProductSearch.setAttribute('aria-expanded', 'true');
                    productResults.querySelectorAll('[data-purchase-product]').forEach(option => {
                        option.addEventListener('mousedown', event => event.preventDefault());
                        option.addEventListener('click', () => {
                            const product = products.find(candidate => Number(candidate.id) === Number(option.dataset.purchaseProduct));
                            if (product) selectPurchaseProduct(product);
                        });
                    });
                };
                newProductSearch.addEventListener('input', () => {
                    selectedPurchaseProduct = null;
                    productFeedback.textContent = '';
                    activeProductResult = -1;
                    updateNewProductInfo();
                    renderProductResults();
                });
                newProductSearch.addEventListener('focus', renderProductResults);
                newProductSearch.addEventListener('keydown', event => {
                    const options = Array.from(productResults.querySelectorAll('[data-purchase-product]'));
                    if (event.key === 'ArrowDown' && !productResults.hidden && options.length) {
                        event.preventDefault();
                        activeProductResult = (activeProductResult + 1) % options.length;
                        options.forEach((option, index) => option.setAttribute('aria-selected', String(index === activeProductResult)));
                        options[activeProductResult].scrollIntoView({ block: 'nearest' });
                    } else if (event.key === 'ArrowUp' && !productResults.hidden && options.length) {
                        event.preventDefault();
                        activeProductResult = (activeProductResult - 1 + options.length) % options.length;
                        options.forEach((option, index) => option.setAttribute('aria-selected', String(index === activeProductResult)));
                        options[activeProductResult].scrollIntoView({ block: 'nearest' });
                    } else if (event.key === 'Enter' && !productResults.hidden) {
                        const chosen = products.find(product => Number(product.id) === Number(options[activeProductResult >= 0 ? activeProductResult : 0]?.dataset.purchaseProduct));
                        if (chosen) {
                            event.preventDefault();
                            selectPurchaseProduct(chosen);
                        }
                    } else if (event.key === 'Escape') {
                        productResults.hidden = true;
                        newProductSearch.setAttribute('aria-expanded', 'false');
                    }
                });
                newProductSearch.addEventListener('blur', () => {
                    window.setTimeout(() => {
                        productResults.hidden = true;
                        newProductSearch.setAttribute('aria-expanded', 'false');
                    }, 120);
                });
                const updateNewProductInfo = () => {
                    const product = selectedPurchaseProduct;
                    const averageCost = product ? Number(product.cost) : 0;
                    const sellingPrice = product ? Number(product.price) : 0;
                    const quantity = Number(newQtyInput.value) || 0;
                    const unitCost = Number(newCostInput.value) || 0;
                    document.querySelector('[data-new-amount]').textContent = money(quantity * unitCost);
                    document.querySelector('[data-new-average-cost]').textContent = product ? unitPrice(averageCost) : '—';
                    document.querySelector('[data-new-margin]').textContent = product && sellingPrice > 0
                        ? `${(((sellingPrice - averageCost) / sellingPrice) * 100).toFixed(2)}%`
                        : '—';
                };
                newQtyInput.addEventListener('input', updateNewProductInfo);
                newCostInput.addEventListener('input', updateNewProductInfo);

                const addPurchaseLine = () => {
                    if (!selectedPurchaseProduct) {
                        const search = newProductSearch.value.trim().toLocaleLowerCase();
                        const matches = search ? matchingProducts(search) : [];
                        const exactMatches = matches.filter(product =>
                            [product.name, product.barcode]
                                .some(value => String(value ?? '').toLocaleLowerCase() === search)
                        );
                        const product = exactMatches.length === 1 ? exactMatches[0] : matches.length === 1 ? matches[0] : null;
                        if (product) selectPurchaseProduct(product);
                    }
                    if (!selectedPurchaseProduct) {
                        productFeedback.textContent = 'Select a product from the search results.';
                        newProductSearch.focus();
                        return;
                    }
                    newQtyInput.setCustomValidity(Number(newQtyInput.value) >= 1 ? '' : 'Enter a quantity of at least 1.');
                    newCostInput.setCustomValidity(Number(newCostInput.value) > 0 ? '' : 'Enter a unit cost greater than 0.');
                    if (![newQtyInput, newCostInput].every(input => input.reportValidity())) return;

                    const product = selectedPurchaseProduct;
                    if (!product) return;
                    const row = document.createElement('tr');
                    row.dataset.purchaseLine = 'true';
                    row.dataset.productId = String(product.id);
                    row.innerHTML = `
                        <td>${escapeHtml(product.name)}</td>
                        <td>Piece</td>
                        <td><input class="form-control" data-line-qty type="number" min="1" step="1" value="${escapeHtml(newQtyInput.value)}" required aria-label="Quantity"></td>
                        <td><input class="form-control" data-line-cost type="number" min="0.000001" step="0.000001" value="${escapeHtml(newCostInput.value)}" required aria-label="Unit cost"></td>
                        <td data-line-amount>${money(Number(newQtyInput.value) * Number(newCostInput.value))}</td>
                        <td>${unitPrice(Number(product.cost))}</td>
                        <td>${Number(product.price) > 0 ? `${(((Number(product.price) - Number(product.cost)) / Number(product.price)) * 100).toFixed(2)}%` : '—'}</td>
                        <td><select class="form-select" data-line-tax aria-label="Purchase tax">
                            <option value="">No tax</option>
                            ${taxes.filter(tax => Number(tax.is_active) && ['purchases', 'both'].includes(tax.usage_type)).map(tax => `<option value="${Number(tax.id)}">${escapeHtml(tax.name)} (${Number(tax.rate)}%)</option>`).join('')}
                        </select></td>
                        <td><button class="btn btn-outline-danger btn-sm" type="button" data-remove-purchase-line aria-label="Remove product line"><i class="bi bi-trash3" aria-hidden="true"></i></button></td>`;
                    const updateLineAmount = () => {
                        const quantity = Number(row.querySelector('[data-line-qty]').value) || 0;
                        const unitCost = Number(row.querySelector('[data-line-cost]').value) || 0;
                        row.querySelector('[data-line-amount]').textContent = money(quantity * unitCost);
                    };
                    row.querySelector('[data-line-qty]').addEventListener('input', updateLineAmount);
                    row.querySelector('[data-line-cost]').addEventListener('input', updateLineAmount);
                    row.querySelector('[data-remove-purchase-line]').addEventListener('click', () => {
                        row.remove();
                        updatePurchaseSummary();
                    });
                    document.getElementById('purchaseLines').append(row);
                    updatePurchaseSummary();
                    selectPurchaseProduct(null);
                    newProductSearch.value = '';
                    newQtyInput.value = '';
                    newCostInput.value = '';
                    updateNewProductInfo();
                    newProductSearch.focus();
                };
                document.getElementById('addPurchaseLine').addEventListener('click', addPurchaseLine);

                document.getElementById('purchaseForm').addEventListener('submit', async (event) => {
                    event.preventDefault();
                    const pendingItem = newProductSearch.value || newQtyInput.value || newCostInput.value;
                    if (pendingItem) {
                        alert('Add or clear the item you are entering before creating the purchase order.');
                        return;
                    }
                    const purchaseLines = Array.from(document.querySelectorAll('#purchaseLines [data-purchase-line]'));
                    if (purchaseLines.length === 0) {
                        alert('Add at least one product to the order.');
                        newProductSearch.focus();
                        return;
                    }
                    const payload = new FormData(event.target);
                    payload.set('shop_id', String(state.shopId));
                    payload.set('payment_method', 'Credit');
                    payload.set('items', JSON.stringify(purchaseLines.map(row => ({
                        product_id: row.dataset.productId,
                        qty: row.querySelector('[data-line-qty]').value,
                        unit_cost: row.querySelector('[data-line-cost]').value,
                        tax_id: row.querySelector('[data-line-tax]').value,
                    }))));
                    if (!payload.get('supplier_id')) {
                        alert('Select a supplier for every purchase');
                        return;
                    }
                    try {
                        const result = await api('purchase', 'POST', payload);
                        alert(`Purchase order ${result.order_no} created and received.`);
                        renderPurchases();
                    } catch (error) {
                        alert(error.message);
                    }
                });
                const purchaseById = new Map(purchaseInvoices.map(purchase => [Number(purchase.id), purchase]));
                document.querySelectorAll('[data-view-order]').forEach(button => button.addEventListener('click', () => {
                    const purchase = purchaseById.get(Number(button.dataset.viewOrder));
                    if (!purchase) return;
                    const orderNo = purchase.order_no || purchase.invoice_no || `PUR-${purchase.id}`;
                    const orderDate = String(purchase.purchase_date || purchase.purchased_at || '').slice(0, 10);
                    const orderTime = String(purchase.purchased_at || '').slice(11, 19);
                    const displayDate = /^\d{4}-\d{2}-\d{2}$/.test(orderDate)
                        ? `${orderDate.slice(5, 7)}/${orderDate.slice(8, 10)}/${orderDate.slice(0, 4)}${orderTime ? `, ${orderTime}` : ''}`
                        : orderDate || '-';
                    const storeName = document.querySelector('#shopSelect option:checked')?.textContent?.trim() || 'Store';
                    const productById = new Map(products.map(product => [Number(product.id), product]));
                    const orderTotal = purchase.lines.reduce((sum, line) => sum + Number(line.total || 0), 0);
                    const items = purchase.lines.map(line => {
                        const product = productById.get(Number(line.product_id));
                        const sellingPrice = Number(product?.price || 0);
                        const unitCost = Number(line.unit_cost || 0);
                        const margin = sellingPrice > 0 ? `${(((sellingPrice - unitCost) / sellingPrice) * 100).toFixed(1)}%` : '—';
                        return { line, product, margin };
                    });
                    const attachmentLinks = purchase.lines
                        .filter(line => line.attachment_path)
                        .map(line => `<a class="purchase-detail-doc" href="api.php?action=purchase_attachment&amp;shop_id=${Number(state.shopId)}&amp;id=${Number(line.id)}"><i class="bi bi-file-earmark-text" aria-hidden="true"></i>${escapeHtml(line.invoice_no || `Purchase ${line.id}`)}</a>`);
                    const view = document.getElementById('view');
                    view.innerHTML = `
                        <div class="purchase-module purchase-detail-page" id="purchaseDetailPage">
                            <div class="purchase-section-heading purchase-detail-heading">
                                <div><div class="muted small"><button class="btn btn-link p-0 purchase-detail-back" type="button" data-back-purchase-orders>Purchase Orders</button> <i class="bi bi-chevron-right small" aria-hidden="true"></i></div><h3 class="mb-0">${escapeHtml(orderNo)}</h3></div>
                                <div class="d-flex flex-wrap gap-2 purchase-detail-actions">
                                    <button class="btn btn-outline-primary" type="button" data-print-purchase><i class="bi bi-printer me-1" aria-hidden="true"></i>Print</button>
                                    <button class="btn btn-outline-primary" type="button" data-export-purchase><i class="bi bi-download me-1" aria-hidden="true"></i>Export</button>
                                    <button class="btn btn-outline-secondary" type="button" data-back-purchase-orders><i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Back</button>
                                </div>
                            </div>
                            <div class="card purchase-detail-meta">
                                <div class="purchase-detail-field"><small>Status</small><span class="badge text-bg-success">Received</span></div>
                                <div class="purchase-detail-field"><small>Order Date</small><strong>${escapeHtml(displayDate)}</strong></div>
                                <div class="purchase-detail-field"><small>Supplier</small><strong>${escapeHtml(purchase.supplier_name || '-')}</strong></div>
                                <div class="purchase-detail-field"><small>Store</small><strong>${escapeHtml(storeName)}</strong></div>
                                <div class="purchase-detail-field"><small>Destination</small><strong>${escapeHtml(purchase.destination || 'Store')}</strong></div>
                                <div class="purchase-detail-field"><small>Supplier Invoice</small><strong>${escapeHtml(purchase.invoice_no || '-')}</strong></div>
                                <div class="purchase-detail-field"><small>Purchase Type</small><strong>${escapeHtml(purchase.purchase_type || 'Local')}</strong></div>
                                <div class="purchase-detail-field"><small>Payment Terms</small><strong>${escapeHtml(purchase.payment_terms || '-')}</strong></div>
                                <div class="purchase-detail-field"><small>Due Date</small><strong>${escapeHtml(purchase.due_date || '-')}</strong></div>
                                <div class="purchase-detail-field"><small>Invoice Discount</small><strong>${money(purchase.discount_amount || 0)}</strong></div>
                                <div class="purchase-detail-field"><small>Shipping</small><strong>${money(purchase.shipping_cost || 0)}</strong></div>
                                <div class="purchase-detail-field"><small>Purchase Tax</small><strong>${money(purchase.lines.reduce((sum, line) => sum + Number(line.tax_amount || 0), 0))}</strong></div>
                                <div class="purchase-detail-field"><small>Payment</small><strong>${escapeHtml(purchase.payment_method || 'Credit')}</strong></div>
                                <div class="purchase-detail-field"><small>Remarks</small><strong>${escapeHtml(purchase.remarks || '-')}</strong></div>
                            </div>
                            ${attachmentLinks.length ? `<div class="card"><small class="muted text-uppercase">Documents</small><div class="mt-2">${attachmentLinks.join('')}</div></div>` : ''}
                            <div class="card p-0 overflow-hidden">
                                <div class="purchase-detail-tabs"><div class="purchase-detail-tab">Items</div></div>
                                <div class="table-responsive purchase-detail-table-wrap">
                                    <table class="table table-hover align-middle purchase-detail-items mb-0">
                                        <thead class="table-light"><tr><th>Product</th><th class="text-end">Quantity</th><th class="text-end">Unit Price</th><th class="text-end">Line Total</th><th class="text-end">Margin</th></tr></thead>
                                        <tbody>${items.map(({ line, product, margin }) => `
                                            <tr>
                                                <td><strong>${escapeHtml(line.product_name || 'Product removed')}</strong>${product?.barcode ? `<small class="d-block muted">${escapeHtml(product.barcode)}</small>` : ''}</td>
                                                <td class="purchase-detail-qty">${Number(line.qty).toLocaleString('en-US')} pcs</td>
                                                <td class="purchase-detail-price">${unitPrice(line.unit_cost)} / pcs</td>
                                                <td class="purchase-detail-total fw-semibold">${money(line.total)}</td>
                                                <td class="purchase-detail-margin text-success">${escapeHtml(margin)}</td>
                                            </tr>`).join('')}
                                        </tbody>
                                        <tfoot><tr><td colspan="3" class="text-end">Total</td><td class="purchase-detail-total text-primary">${money(orderTotal)}</td><td></td></tr></tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>`;
                    document.querySelectorAll('[data-back-purchase-orders]').forEach(backButton => backButton.addEventListener('click', renderPurchases));
                    document.querySelector('[data-print-purchase]').addEventListener('click', () => {
                        document.body.classList.add('purchase-detail-print');
                        window.addEventListener('afterprint', () => document.body.classList.remove('purchase-detail-print'), { once: true });
                        window.print();
                    });
                    document.querySelector('[data-export-purchase]').addEventListener('click', async () => {
                        const rows = [
                            ['Order Number', orderNo],
                            ['Order Date', displayDate],
                            ['Supplier', purchase.supplier_name || '-'],
                            ['Supplier Invoice', purchase.invoice_no || '-'],
                            ['Destination', purchase.destination || 'Store'],
                            ['Type', purchase.purchase_type || 'Local'],
                            ['Payment Terms', purchase.payment_terms || '-'],
                            ['Due Date', purchase.due_date || '-'],
                            ['Invoice Discount', Number(purchase.discount_amount || 0)],
                            ['Shipping', Number(purchase.shipping_cost || 0)],
                            ['Purchase Tax', purchase.lines.reduce((sum, line) => sum + Number(line.tax_amount || 0), 0)],
                            [],
                            ['Product', 'Quantity', 'Unit Price', 'Line Total', 'Margin'],
                            ...items.map(({ line, margin }) => [line.product_name || 'Product removed', Number(line.qty), Number(line.unit_cost), Number(line.total), margin]),
                            ['', '', '', orderTotal, ''],
                        ];
                        try {
                            await exportExcel(rows, 'Purchase Order', `${String(orderNo).replace(/[^a-z0-9_-]/gi, '_')}.xlsx`);
                        } catch (error) {
                            alert(error.message);
                        }
                    });
                }));
                document.querySelectorAll('[data-edit-purchase]').forEach(button => button.addEventListener('click', async () => {
                    const oldInvoiceNo = button.dataset.editPurchase;
                    const invoiceNo = prompt('Invoice number', oldInvoiceNo);
                    if (invoiceNo === null || invoiceNo.trim() === '') return;
                    const purchaseDate = prompt('Purchase date (YYYY-MM-DD)', button.dataset.purchaseDate);
                    if (purchaseDate === null || purchaseDate.trim() === '') return;
                    try {
                        await api('purchase_update', 'POST', {
                            supplier_id: button.dataset.supplierId,
                            old_invoice_no: oldInvoiceNo,
                            invoice_no: invoiceNo.trim(),
                            purchase_date: purchaseDate.trim(),
                        });
                        renderPurchases();
                    } catch (error) {
                        alert(error.message);
                    }
                }));
                document.querySelectorAll('[data-delete-purchase]').forEach(button => button.addEventListener('click', async () => {
                    if (!confirm(`Delete purchase invoice ${button.dataset.deletePurchase}? This reverses received stock and accounting entries.`)) return;
                    try {
                        await api('purchase_delete', 'POST', {
                            supplier_id: button.dataset.supplierId,
                            invoice_no: button.dataset.deletePurchase,
                        });
                        renderPurchases();
                    } catch (error) {
                        alert(error.message);
                    }
                }));
            } catch (error) {
                document.getElementById('view').innerHTML = `<div class="card"><h3>Purchases unavailable</h3><p class="muted">${error.message}</p></div>`;
            }
        }

        async function renderPurchaseReturns(notice = '') {
            try {
                const [returns, sources, suppliers, products] = await Promise.all([
                    api('purchase_returns'),
                    api('purchase_return_sources'),
                    api('suppliers'),
                    api('products'),
                ]);
                const view = document.getElementById('view');
                document.getElementById('title').textContent = 'Purchase Returns';
                const totalCredits = returns.reduce((sum, record) => sum + Number(record.total || 0), 0);
                const orders = [...new Set(sources.map(source => String(source.order_no || '')).filter(Boolean))];
                const stockedProducts = products.filter(product => Number(product.qty) > 0 && Number(product.cost) > 0);
                const today = new Date(Date.now() - new Date().getTimezoneOffset() * 60000).toISOString().slice(0, 10);

                view.innerHTML = `
                    ${notice ? `<div class="alert alert-success" role="status">${escapeHtml(notice)}</div>` : ''}
                    <div class="purchase-module">
                        <div class="cards purchase-summary-cards">
                            <div class="card purchase-metric-card"><span class="purchase-metric-icon"><i class="bi bi-arrow-return-left" aria-hidden="true"></i></span><div><div class="muted">Purchase Returns</div><div class="metric">${returns.length.toLocaleString('en-US')}</div></div></div>
                            <div class="card purchase-metric-card"><span class="purchase-metric-icon"><i class="bi bi-cash-coin" aria-hidden="true"></i></span><div><div class="muted">Supplier Credits</div><div class="metric">${money(totalCredits)}</div></div></div>
                        </div>
                        <div class="card purchase-orders-card" id="purchaseReturnsList">
                            <div class="purchase-section-heading">
                                <div><h3>Purchase Returns</h3><p>Review supplier returns and the credits posted to each supplier.</p></div>
                                <div class="d-flex flex-wrap gap-2">
                                    <button class="btn btn-outline-secondary" type="button" id="refreshPurchaseReturns" aria-label="Refresh purchase returns"><i class="bi bi-arrow-clockwise" aria-hidden="true"></i></button>
                                    <button class="btn btn-primary" type="button" id="newPurchaseReturn"><i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Create Return</button>
                                </div>
                            </div>
                            <div class="purchase-filter-panel">
                                <div class="row g-2">
                                    <div class="col-lg-5"><input class="form-control" id="purchaseReturnSearch" type="search" placeholder="Search return, order, supplier or reason" aria-label="Search purchase returns"></div>
                                    <div class="col-sm-6 col-lg-3"><select class="form-select" id="purchaseReturnSupplier" aria-label="Filter by supplier"><option value="">All suppliers</option>${suppliers.map(supplier => `<option value="${Number(supplier.id)}">${escapeHtml(supplier.name)}</option>`).join('')}</select></div>
                                    <div class="col-sm-6 col-lg-2"><select class="form-select" id="purchaseReturnType" aria-label="Filter by return type"><option value="">All return types</option><option value="order">Against order</option><option value="direct">Direct return</option></select></div>
                                    <div class="col-lg-2 d-flex align-items-center"><span class="muted small" id="purchaseReturnCount">${returns.length} returns</span></div>
                                </div>
                            </div>
                            <div class="table-responsive purchase-table-wrap">
                                <table class="table table-hover align-middle purchase-returns-table">
                                    <thead class="table-light"><tr><th>Return #</th><th>Date</th><th>Supplier</th><th>Type / Order</th><th>Reason</th><th class="text-end">Items</th><th class="text-end">Credit</th><th class="text-end">Actions</th></tr></thead>
                                    <tbody id="purchaseReturnRows">
                                        ${returns.length ? returns.map(record => `
                                            <tr data-search="${escapeHtml(`${record.return_no} ${record.source_order_no || 'Direct'} ${record.supplier_name} ${record.reason}`.toLocaleLowerCase())}" data-supplier="${Number(record.supplier_id)}" data-type="${record.source_order_no ? 'order' : 'direct'}">
                                                <td class="fw-semibold">${escapeHtml(record.return_no)}</td>
                                                <td>${escapeHtml(record.return_date)}</td>
                                                <td>${escapeHtml(record.supplier_name)}</td>
                                                <td><span class="purchase-return-type-badge">${record.source_order_no ? `Against ${escapeHtml(record.source_order_no)}` : 'Direct return'}</span></td>
                                                <td>${escapeHtml(record.reason)}</td>
                                                <td class="text-end">${Number(record.item_count).toLocaleString('en-US')}</td>
                                                <td class="text-end fw-semibold">${money(record.total)}</td>
                                                <td class="text-end"><button class="btn btn-outline-primary btn-sm" type="button" data-view-purchase-return="${Number(record.id)}" aria-label="View return ${escapeHtml(record.return_no)}"><i class="bi bi-eye me-1" aria-hidden="true"></i>View</button></td>
                                            </tr>`).join('') : '<tr><td colspan="8" class="text-center muted py-4">No purchase returns recorded yet.</td></tr>'}
                                    </tbody>
                                </table>
                            </div>
                            <p class="muted small mb-0">Returns are audit records and cannot be edited or deleted after posting.</p>
                        </div>
                        <div class="card purchase-form-card d-none" id="purchaseReturnFormCard">
                            <div class="purchase-section-heading">
                                <div class="purchase-form-heading"><i class="bi bi-arrow-return-left" aria-hidden="true"></i><div><h3>Create Purchase Return</h3><p>Returned quantities reduce on-hand stock and create a credit on the supplier account.</p></div></div>
                                <button class="btn btn-outline-secondary" type="button" id="cancelPurchaseReturn"><i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Back to Returns</button>
                            </div>
                            <div class="purchase-return-mode" role="group" aria-label="Return type">
                                <button class="btn btn-outline-primary active" type="button" data-return-mode="order" aria-pressed="true"><i class="bi bi-receipt me-1" aria-hidden="true"></i>Against an Order</button>
                                <button class="btn btn-outline-primary" type="button" data-return-mode="direct" aria-pressed="false"><i class="bi bi-box-arrow-up-right me-1" aria-hidden="true"></i>Direct Return</button>
                            </div>
                            <form id="purchaseReturnForm" class="form-grid purchase-form-grid" data-no-popup="true">
                                <input type="hidden" name="return_mode" value="order">
                                <label>Supplier<select class="form-select" name="supplier_id" id="returnSupplier" required><option value="">Select a supplier</option>${suppliers.map(supplier => `<option value="${Number(supplier.id)}">${escapeHtml(supplier.name)} · Balance ${money(supplier.balance)}</option>`).join('')}</select></label>
                                <label>Return Date<input class="form-control" type="date" name="return_date" value="${today}" required></label>
                                <label>Return Reason<select class="form-select" name="reason" required><option value="">Choose a reason</option><option>Damaged</option><option>Expired</option><option>Incorrect item</option><option>Quality issue</option><option>Other</option></select></label>
                                <label class="col-12">Remarks (Optional)<textarea class="form-control" name="remarks" maxlength="500" rows="2" placeholder="Add any details the supplier should know"></textarea></label>
                                <div class="col-12 card border purchase-item-panel mb-0">
                                    <div class="purchase-item-panel-heading"><i class="bi bi-boxes" aria-hidden="true"></i><div><h4>Add return items</h4><small>Choose the supplier and order or product, then enter the quantity to return.</small></div></div>
                                    <div class="row g-2 align-items-end">
                                        <label class="col-md-4" id="returnOrderField">Purchase Order<select class="form-select" id="returnSourceOrder"><option value="">Select an order</option></select></label>
                                        <label class="col-md-4" id="returnOrderLineField">Order Item<select class="form-select" id="returnSourceLine" disabled><option value="">Select an order first</option></select></label>
                                        <label class="col-md-8 d-none" id="returnDirectProductField">Product<select class="form-select" id="returnDirectProduct"><option value="">Select a stocked product</option>${stockedProducts.map(product => `<option value="${Number(product.id)}">${escapeHtml(product.name)} · Stock ${Number(product.qty).toLocaleString('en-US')} · Cost ${unitPrice(product.cost)}</option>`).join('')}</select></label>
                                        <label class="col-6 col-md-2">Quantity<input class="form-control" id="returnQty" type="number" min="1" step="1" placeholder="0" disabled></label>
                                        <div class="col-6 col-md-2"><button class="btn btn-primary w-100" type="button" id="addPurchaseReturnLine" disabled><i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Add item</button></div>
                                        <div class="col-12"><small class="purchase-return-stock" id="returnItemHint" role="status">Select a supplier and order to see returnable items.</small></div>
                                    </div>
                                </div>
                                <div class="col-12 table-responsive">
                                    <table class="table table-hover align-middle purchase-return-table mb-0">
                                        <thead class="table-light"><tr><th>Product</th><th>Source</th><th>Available</th><th>Return Qty</th><th class="text-end">Unit Cost</th><th class="text-end">Credit</th><th><span class="visually-hidden">Actions</span></th></tr></thead>
                                        <tbody id="purchaseReturnLines"><tr><td colspan="7" class="text-center muted py-4">Add products above to return.</td></tr></tbody>
                                    </table>
                                </div>
                                <div class="col-12 purchase-return-total"><div><span class="muted d-block small">Estimated supplier credit</span><strong id="purchaseReturnTotal">$0.00</strong></div><small class="muted">Order returns include the original purchase tax allocation. Direct returns use current product cost.</small></div>
                                <div class="col-12"><div class="alert alert-danger py-2 mb-0 d-none" id="purchaseReturnMessage" role="alert"></div></div>
                                <div class="purchase-form-submit"><button class="btn btn-outline-secondary me-2" type="button" id="cancelPurchaseReturnBottom">Cancel</button><button class="btn btn-primary" type="submit" id="submitPurchaseReturn" disabled><i class="bi bi-check2-circle me-1" aria-hidden="true"></i>Create Return</button></div>
                            </form>
                        </div>
                    </div>
                `;

                const list = document.getElementById('purchaseReturnsList');
                const formCard = document.getElementById('purchaseReturnFormCard');
                const filterRows = () => {
                    const search = document.getElementById('purchaseReturnSearch').value.trim().toLocaleLowerCase();
                    const supplierId = document.getElementById('purchaseReturnSupplier').value;
                    const type = document.getElementById('purchaseReturnType').value;
                    let visible = 0;
                    document.querySelectorAll('#purchaseReturnRows tr[data-search]').forEach(row => {
                        const matches = (!search || row.dataset.search.includes(search))
                            && (!supplierId || row.dataset.supplier === supplierId)
                            && (!type || row.dataset.type === type);
                        row.classList.toggle('d-none', !matches);
                        if (matches) visible++;
                    });
                    document.getElementById('purchaseReturnCount').textContent = `${visible} of ${returns.length} returns`;
                };
                document.getElementById('purchaseReturnSearch').addEventListener('input', filterRows);
                document.getElementById('purchaseReturnSupplier').addEventListener('change', filterRows);
                document.getElementById('purchaseReturnType').addEventListener('change', filterRows);
                document.getElementById('refreshPurchaseReturns').addEventListener('click', () => renderPurchaseReturns());
                document.getElementById('newPurchaseReturn').addEventListener('click', () => {
                    list.classList.add('d-none');
                    formCard.classList.remove('d-none');
                    document.getElementById('title').textContent = 'New Purchase Return';
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                });
                const closeForm = () => {
                    document.getElementById('purchaseReturnForm').reset();
                    returnMode = 'order';
                    returnCart = [];
                    document.querySelectorAll('[data-return-mode]').forEach(button => {
                        const selected = button.dataset.returnMode === 'order';
                        button.classList.toggle('active', selected);
                        button.setAttribute('aria-pressed', String(selected));
                    });
                    document.getElementById('purchaseReturnForm').elements.return_mode.value = 'order';
                    document.getElementById('returnOrderField').classList.remove('d-none');
                    document.getElementById('returnOrderLineField').classList.remove('d-none');
                    document.getElementById('returnDirectProductField').classList.add('d-none');
                    orderSelect.required = true;
                    sourceLineSelect.required = true;
                    directProductSelect.required = false;
                    updateOrderOptions();
                    repaintCart();
                    returnMessage.classList.add('d-none');
                    returnMessage.textContent = '';
                    list.classList.remove('d-none');
                    formCard.classList.add('d-none');
                    document.getElementById('title').textContent = 'Purchase Returns';
                };
                document.getElementById('cancelPurchaseReturn').addEventListener('click', closeForm);
                document.getElementById('cancelPurchaseReturnBottom').addEventListener('click', closeForm);

                const form = document.getElementById('purchaseReturnForm');
                const supplierSelect = document.getElementById('returnSupplier');
                const orderSelect = document.getElementById('returnSourceOrder');
                const sourceLineSelect = document.getElementById('returnSourceLine');
                const directProductSelect = document.getElementById('returnDirectProduct');
                const quantityInput = document.getElementById('returnQty');
                const addLineButton = document.getElementById('addPurchaseReturnLine');
                const itemHint = document.getElementById('returnItemHint');
                const returnMessage = document.getElementById('purchaseReturnMessage');
                let returnMode = 'order';
                let returnCart = [];
                const sourceForPurchase = purchaseId => sources.find(source => Number(source.purchase_id) === Number(purchaseId));
                const selectedSource = () => returnMode === 'order'
                    ? sourceForPurchase(sourceLineSelect.value)
                    : stockedProducts.find(product => Number(product.id) === Number(directProductSelect.value));
                const updateOrderOptions = () => {
                    const supplierId = Number(supplierSelect.value);
                    const supplierSources = sources.filter(source => Number(source.supplier_id) === supplierId);
                    const supplierOrders = [...new Set(supplierSources.map(source => String(source.order_no)))];
                    orderSelect.innerHTML = `<option value="">${supplierId ? 'Select an order' : 'Select a supplier first'}</option>${supplierOrders.map(order => {
                        const first = supplierSources.find(source => String(source.order_no) === order);
                        return `<option value="${escapeHtml(order)}">${escapeHtml(order)} · ${escapeHtml(first?.invoice_no || 'No invoice')} · ${escapeHtml(first?.purchase_date || '')}</option>`;
                    }).join('')}`;
                    sourceLineSelect.innerHTML = '<option value="">Select an order first</option>';
                    sourceLineSelect.disabled = true;
                    quantityInput.value = '';
                    quantityInput.disabled = true;
                    addLineButton.disabled = true;
                    itemHint.textContent = supplierId && supplierOrders.length === 0
                        ? 'This supplier has no purchase order quantities remaining to return.'
                        : 'Select an order to see its unreturned items and current stock.';
                };
                const updateOrderLineOptions = () => {
                    if (returnCart.length) {
                        returnCart = [];
                        repaintCart();
                        itemHint.textContent = 'The selected order changed, so the previous item selection was cleared.';
                    }
                    const supplierId = Number(supplierSelect.value);
                    const order = orderSelect.value;
                    const orderSources = sources.filter(source => Number(source.supplier_id) === supplierId && String(source.order_no) === order);
                    sourceLineSelect.innerHTML = `<option value="">Select an order item</option>${orderSources.map(source => `
                        <option value="${Number(source.purchase_id)}">${escapeHtml(source.product_name)} · Returnable ${Number(source.remaining_qty).toLocaleString('en-US')} · Stock ${Number(source.stock_qty).toLocaleString('en-US')}</option>`).join('')}`;
                    sourceLineSelect.disabled = orderSources.length === 0;
                    quantityInput.value = '';
                    quantityInput.disabled = true;
                    addLineButton.disabled = true;
                    itemHint.textContent = orderSources.length
                        ? 'Choose an item to see its maximum return quantity and purchase cost.'
                        : 'There are no unreturned items on this order.';
                };
                const updateSelectedItem = () => {
                    const selected = selectedSource();
                    const isOrder = returnMode === 'order';
                    const available = selected ? Number(isOrder ? selected.remaining_qty : selected.qty) : 0;
                    const stock = selected ? Number(isOrder ? selected.stock_qty : selected.qty) : 0;
                    const maxQuantity = Math.min(available, stock);
                    quantityInput.max = String(maxQuantity);
                    quantityInput.disabled = !selected || maxQuantity < 1;
                    quantityInput.value = '';
                    addLineButton.disabled = !selected || maxQuantity < 1;
                    if (selected) {
                        const unitCost = Number(isOrder ? selected.inventory_cost : selected.cost);
                        itemHint.textContent = `On hand: ${stock.toLocaleString('en-US')} · Maximum return: ${maxQuantity.toLocaleString('en-US')} · Unit cost: ${unitPrice(unitCost)}`;
                    }
                };
                supplierSelect.addEventListener('change', () => {
                    if (returnCart.length) {
                        returnCart = [];
                        repaintCart();
                        itemHint.textContent = 'The supplier changed, so the previous item selection was cleared.';
                    }
                    updateOrderOptions();
                });
                orderSelect.addEventListener('change', updateOrderLineOptions);
                sourceLineSelect.addEventListener('change', updateSelectedItem);
                directProductSelect.addEventListener('change', updateSelectedItem);
                document.querySelectorAll('[data-return-mode]').forEach(button => button.addEventListener('click', () => {
                    if (returnMode !== button.dataset.returnMode && returnCart.length) {
                        returnCart = [];
                        repaintCart();
                        itemHint.textContent = 'The return type changed, so the previous item selection was cleared.';
                    }
                    returnMode = button.dataset.returnMode;
                    form.elements.return_mode.value = returnMode;
                    document.querySelectorAll('[data-return-mode]').forEach(modeButton => {
                        const selected = modeButton === button;
                        modeButton.classList.toggle('active', selected);
                        modeButton.setAttribute('aria-pressed', String(selected));
                    });
                    document.getElementById('returnOrderField').classList.toggle('d-none', returnMode !== 'order');
                    document.getElementById('returnOrderLineField').classList.toggle('d-none', returnMode !== 'order');
                    document.getElementById('returnDirectProductField').classList.toggle('d-none', returnMode !== 'direct');
                    orderSelect.required = returnMode === 'order';
                    sourceLineSelect.required = returnMode === 'order';
                    directProductSelect.required = returnMode === 'direct';
                    itemHint.textContent = returnMode === 'order'
                        ? 'Select an order to see its unreturned items and current stock.'
                        : 'Direct returns use current stock and the product’s recorded unit cost.';
                    updateSelectedItem();
                }));
                const repaintCart = () => {
                    document.getElementById('purchaseReturnLines').innerHTML = returnCart.length
                        ? returnCart.map((item, index) => `
                            <tr>
                                <td class="fw-semibold">${escapeHtml(item.productName)}</td>
                                <td>${item.mode === 'order' ? `Order ${escapeHtml(item.orderNo)}` : 'Direct return'}</td>
                                <td>${Number(item.available).toLocaleString('en-US')} pcs</td>
                                <td>${Number(item.qty).toLocaleString('en-US')} pcs</td>
                                <td class="text-end">${unitPrice(item.unitCost)}</td>
                                <td class="text-end fw-semibold">${money(item.total)}</td>
                                <td class="text-end"><button class="btn btn-outline-danger btn-sm" type="button" data-remove-return-line="${index}" aria-label="Remove ${escapeHtml(item.productName)}"><i class="bi bi-trash3" aria-hidden="true"></i></button></td>
                            </tr>`).join('')
                        : '<tr><td colspan="7" class="text-center muted py-4">Add products above to return.</td></tr>';
                    document.getElementById('purchaseReturnTotal').textContent = money(returnCart.reduce((sum, item) => sum + item.total, 0));
                    document.getElementById('submitPurchaseReturn').disabled = returnCart.length === 0;
                    document.querySelectorAll('[data-remove-return-line]').forEach(button => button.addEventListener('click', () => {
                        returnCart.splice(Number(button.dataset.removeReturnLine), 1);
                        repaintCart();
                    }));
                };
                addLineButton.addEventListener('click', () => {
                    const selected = selectedSource();
                    const qty = Number(quantityInput.value);
                    const available = selected ? Number(returnMode === 'order' ? selected.remaining_qty : selected.qty) : 0;
                    const stock = selected ? Number(returnMode === 'order' ? selected.stock_qty : selected.qty) : 0;
                    if (!selected || !Number.isInteger(qty) || qty < 1 || qty > available || qty > stock) {
                        quantityInput.setCustomValidity('Enter a whole quantity within the available return limit.');
                        quantityInput.reportValidity();
                        return;
                    }
                    quantityInput.setCustomValidity('');
                    const source = returnMode === 'order' ? selected : null;
                    const product = returnMode === 'direct' ? selected : null;
                    const key = returnMode === 'order' ? `purchase:${source.purchase_id}` : `product:${product.id}`;
                    if (returnCart.some(item => item.key === key)) {
                        itemHint.textContent = 'This item is already in the return. Remove it first if you need to change its quantity.';
                        return;
                    }
                    const unitCost = Number(returnMode === 'order' ? source.inventory_cost : product.cost);
                    const taxAmount = source ? roundMoney(Number(source.tax_amount) * qty / Number(source.purchased_qty)) : 0;
                    const total = roundMoney(unitCost * qty) + taxAmount;
                    returnCart.push({
                        key,
                        mode: returnMode,
                        purchaseId: source ? Number(source.purchase_id) : null,
                        productId: source ? Number(source.product_id) : Number(product.id),
                        productName: source ? source.product_name : product.name,
                        orderNo: source ? source.order_no : '',
                        qty,
                        available,
                        unitCost,
                        total: roundMoney(total),
                    });
                    quantityInput.value = '';
                    updateSelectedItem();
                    repaintCart();
                });
                const roundMoney = amount => Math.round((amount + Number.EPSILON) * 100) / 100;
                form.addEventListener('submit', async event => {
                    event.preventDefault();
                    returnMessage.classList.add('d-none');
                    returnMessage.textContent = '';
                    const submit = document.getElementById('submitPurchaseReturn');
                    submit.disabled = true;
                    try {
                        const result = await api('purchase_return', 'POST', {
                            shop_id: state.shopId,
                            supplier_id: supplierSelect.value,
                            return_mode: returnMode,
                            source_order_no: returnMode === 'order' ? orderSelect.value : '',
                            return_date: form.elements.return_date.value,
                            reason: form.elements.reason.value,
                            remarks: form.elements.remarks.value,
                            items: returnCart.map(item => ({
                                ...(returnMode === 'order' ? { purchase_id: item.purchaseId } : { product_id: item.productId }),
                                qty: item.qty,
                            })),
                        });
                        await renderPurchaseReturns(`Return ${result.return_no} recorded. Supplier credit: ${money(result.total)}.`);
                    } catch (error) {
                        returnMessage.textContent = error.message;
                        returnMessage.classList.remove('d-none');
                        submit.disabled = returnCart.length === 0;
                    }
                });
                document.querySelectorAll('[data-view-purchase-return]').forEach(button => button.addEventListener('click', async () => {
                    try {
                        const record = await api('purchase_return_details', 'GET', { id: button.dataset.viewPurchaseReturn });
                        const rows = record.items.map(item => `
                            <tr><td><strong>${escapeHtml(item.product_name)}</strong>${item.barcode ? `<small class="d-block muted">${escapeHtml(item.barcode)}</small>` : ''}</td>
                                <td>${Number(item.qty).toLocaleString('en-US')}</td><td>${unitPrice(item.unit_cost)}</td>
                                <td class="text-end">${money(item.total)}</td></tr>`).join('');
                        view.innerHTML = `
                            <div class="purchase-module purchase-detail-page" id="purchaseReturnDetailPage">
                                <div class="purchase-section-heading">
                                    <div><div class="muted small">Purchase Returns <i class="bi bi-chevron-right small" aria-hidden="true"></i></div><h3 class="mb-0">${escapeHtml(record.return_no)}</h3></div>
                                    <div class="d-flex flex-wrap gap-2">
                                        <button class="btn btn-outline-primary" type="button" id="printPurchaseReturn"><i class="bi bi-printer me-1" aria-hidden="true"></i>Print</button>
                                        <button class="btn btn-outline-primary" type="button" id="exportPurchaseReturn"><i class="bi bi-download me-1" aria-hidden="true"></i>Export</button>
                                        <button class="btn btn-outline-secondary" type="button" id="backPurchaseReturns"><i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Back to Returns</button>
                                    </div>
                                </div>
                                <div class="card purchase-detail-meta">
                                    <div class="purchase-detail-field"><small>Supplier</small><strong>${escapeHtml(record.supplier_name)}</strong></div>
                                    <div class="purchase-detail-field"><small>Return Date</small><strong>${escapeHtml(record.return_date)}</strong></div>
                                    <div class="purchase-detail-field"><small>Return Type</small><strong>${record.source_order_no ? `Against ${escapeHtml(record.source_order_no)}` : 'Direct return'}</strong></div>
                                    <div class="purchase-detail-field"><small>Reason</small><strong>${escapeHtml(record.reason)}</strong></div>
                                    <div class="purchase-detail-field"><small>Remarks</small><strong>${escapeHtml(record.remarks || '-')}</strong></div>
                                    <div class="purchase-detail-field"><small>Supplier Credit</small><strong>${money(record.total)}</strong></div>
                                </div>
                                <div class="card p-0 overflow-hidden"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
                                    <thead class="table-light"><tr><th>Product</th><th>Quantity</th><th>Unit Cost</th><th class="text-end">Supplier Credit</th></tr></thead>
                                    <tbody>${rows}</tbody><tfoot><tr><td colspan="3" class="text-end fw-bold">Total</td><td class="text-end fw-bold">${money(record.total)}</td></tr></tfoot>
                                </table></div></div>
                            </div>`;
                        document.getElementById('backPurchaseReturns').addEventListener('click', () => renderPurchaseReturns());
                        document.getElementById('printPurchaseReturn').addEventListener('click', () => {
                            document.body.classList.add('purchase-return-print');
                            window.addEventListener('afterprint', () => document.body.classList.remove('purchase-return-print'), { once: true });
                            window.print();
                        });
                        document.getElementById('exportPurchaseReturn').addEventListener('click', async () => {
                            try {
                                await exportExcel([
                                    ['Return Number', record.return_no],
                                    ['Date', record.return_date],
                                    ['Supplier', record.supplier_name],
                                    ['Type', record.source_order_no ? `Against ${record.source_order_no}` : 'Direct return'],
                                    ['Reason', record.reason],
                                    [],
                                    ['Product', 'Quantity', 'Unit Cost', 'Supplier Credit'],
                                    ...record.items.map(item => [item.product_name, Number(item.qty), Number(item.unit_cost), Number(item.total)]),
                                    ['', '', 'Total', Number(record.total)],
                                ], 'Purchase Return', `${String(record.return_no).replace(/[^a-z0-9_-]/gi, '_')}.xlsx`);
                            } catch (error) {
                                alert(error.message);
                            }
                        });
                    } catch (error) {
                        alert(error.message);
                    }
                }));
                filterRows();
                updateOrderOptions();
                document.querySelector('[data-return-mode="order"]').click();
                repaintCart();
            } catch (error) {
                document.getElementById('view').innerHTML = `<div class="card"><h3>Purchase Returns unavailable</h3><p class="muted mb-0">${escapeHtml(error.message)}</p></div>`;
            }
        }

        async function renderSales() {
            try {
                const sales = await api('sales');
                document.getElementById('view').innerHTML = `
                    <div class="card">
                        <h3>Sales</h3>
                        <table>
                            <thead><tr><th>Invoice No</th><th>Payment</th><th>Total</th><th>Date</th></tr></thead>
                            <tbody>
                                ${sales.map(sale => `
                                    <tr><td>${escapeHtml(saleReference(sale))}</td><td>${escapeHtml(salePaymentLabel(sale.payment_method))}${isEvcPlusPayment(sale.payment_method) ? `<br><small>${escapeHtml(sale.payment_number || '')}</small>` : ''}</td><td>${money(sale.total)}</td><td>${escapeHtml(saleDateLabel(sale))}</td></tr>
                                `).join('')}
                            </tbody>
                        </table>
                    </div>
                `;
            } catch (error) {
                document.getElementById('view').innerHTML = `<div class="card"><h3>Sales unavailable</h3><p class="muted">${error.message}</p></div>`;
            }
        }

        async function renderSuppliers() {
            try {
                const suppliers = await api('suppliers');
                const totalBalance = suppliers.reduce((sum, supplier) => sum + Number(supplier.balance || 0), 0);
                document.getElementById('view').innerHTML = `
                    <div class="purchase-module">
                        <div class="supplier-summary-grid">
                            <div class="supplier-summary-card"><i class="bi bi-truck" aria-hidden="true"></i><div><span class="muted small">Suppliers</span><strong>${suppliers.length.toLocaleString('en-US')}</strong></div></div>
                            <div class="supplier-summary-card"><i class="bi bi-wallet2" aria-hidden="true"></i><div><span class="muted small">Net Supplier Balance</span><strong>${money(totalBalance)}</strong></div></div>
                        </div>
                        <div class="card purchase-orders-card">
                            <div class="purchase-section-heading">
                                <div><h3>Suppliers</h3><p>Search supplier contacts, check outstanding balances, and open their purchase history.</p></div>
                                <button class="btn btn-primary" type="button" id="showSupplierForm"><i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Add Supplier</button>
                            </div>
                            <div class="input-group mb-3">
                                <span class="input-group-text"><i class="bi bi-search" aria-hidden="true"></i></span>
                                <input class="form-control" id="supplierSearch" type="search" placeholder="Search by supplier name or phone" aria-label="Search suppliers">
                                <span class="input-group-text muted" id="supplierSearchCount">${suppliers.length} suppliers</span>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle supplier-table">
                                    <thead class="table-light"><tr><th>Supplier</th><th>Phone</th><th class="text-end">Balance</th><th class="text-end">Actions</th></tr></thead>
                                    <tbody id="supplierRows">${suppliers.map(supplier => `
                                        <tr data-supplier-search="${escapeHtml(`${supplier.name} ${supplier.phone || ''}`.toLocaleLowerCase())}">
                                            <td class="fw-semibold">${escapeHtml(supplier.name)}</td>
                                            <td>${escapeHtml(supplier.phone || '—')}</td>
                                            <td class="text-end supplier-balance">${money(supplier.balance)}</td>
                                            <td class="text-end"><button class="btn btn-outline-primary btn-sm" type="button" data-supplier-orders="${Number(supplier.id)}"><i class="bi bi-receipt me-1" aria-hidden="true"></i>Purchase orders</button></td>
                                        </tr>`).join('') || '<tr><td colspan="4" class="text-center muted py-4">No suppliers yet. Add a supplier to start creating purchase orders.</td></tr>'}</tbody>
                                </table>
                            </div>
                        </div>
                        <div class="card purchase-form-card d-none" id="supplierFormCard">
                            <div class="purchase-section-heading">
                                <div class="purchase-form-heading"><i class="bi bi-person-plus" aria-hidden="true"></i><div><h3>Add Supplier</h3><p>Enter the supplier's name, phone, and opening balance.</p></div></div>
                                <button class="btn btn-outline-secondary" type="button" id="cancelSupplierForm">Cancel</button>
                            </div>
                            <form id="supplierForm" class="form-grid" data-no-popup="true">
                                <label>Supplier name<input class="form-control" name="name" maxlength="150" autocomplete="organization" required></label>
                                <label>Phone number<input class="form-control" name="phone" maxlength="40" type="tel" autocomplete="tel"></label>
                                <label>Opening balance<input class="form-control" name="balance" type="number" min="0" step="0.01" value="0.00" required></label>
                                <div class="purchase-form-submit"><button class="btn btn-primary" type="submit" id="saveSupplier"><i class="bi bi-check2-circle me-1" aria-hidden="true"></i>Save Supplier</button></div>
                                <div class="col-12"><div class="alert alert-danger py-2 mb-0 d-none" id="supplierFormMessage" role="alert"></div></div>
                            </form>
                        </div>
                    </div>
                `;

                const supplierRows = [...document.querySelectorAll('#supplierRows tr[data-supplier-search]')];
                document.getElementById('supplierSearch').addEventListener('input', event => {
                    const query = event.target.value.trim().toLocaleLowerCase();
                    let visible = 0;
                    supplierRows.forEach(row => {
                        const matches = row.dataset.supplierSearch.includes(query);
                        row.classList.toggle('d-none', !matches);
                        if (matches) visible++;
                    });
                    document.getElementById('supplierSearchCount').textContent = `${visible} of ${suppliers.length} suppliers`;
                });
                document.getElementById('showSupplierForm').addEventListener('click', () => {
                    document.getElementById('supplierFormCard').classList.remove('d-none');
                    document.getElementById('supplierForm').elements.name.focus();
                });
                document.getElementById('cancelSupplierForm').addEventListener('click', () => {
                    document.getElementById('supplierForm').reset();
                    document.getElementById('supplierFormCard').classList.add('d-none');
                });
                document.querySelectorAll('[data-supplier-orders]').forEach(button => button.addEventListener('click', () => {
                    state.purchaseSupplierFilter = button.dataset.supplierOrders;
                    state.page = 'purchases';
                    state.navGroup = 'purchases';
                    render();
                }));
                document.getElementById('supplierForm').addEventListener('submit', async event => {
                    event.preventDefault();
                    const form = event.currentTarget;
                    const message = document.getElementById('supplierFormMessage');
                    const submit = document.getElementById('saveSupplier');
                    message.classList.add('d-none');
                    submit.disabled = true;
                    try {
                        const payload = Object.fromEntries(new FormData(form).entries());
                        payload.shop_id = state.shopId;
                        await api('supplier', 'POST', payload);
                        await renderSuppliers();
                    } catch (error) {
                        message.textContent = error.message;
                        message.classList.remove('d-none');
                        submit.disabled = false;
                    }
                });
            } catch (error) {
                document.getElementById('view').innerHTML = `<div class="card"><h3>Suppliers unavailable</h3><p class="muted">${escapeHtml(error.message)}</p></div>`;
            }
        }

        async function renderCustomers() {
            try {
                const customers = await api('customers');
                const canManageAccounts = ['admin', 'shopkeeper'].includes(state.user?.role);
                document.getElementById('view').innerHTML = `
                    <div class="card">
                        <h3>Add Customer</h3>
                        <form id="customerForm" class="form-grid">
                            <label>Name<input name="name" maxlength="150" required></label>
                            <label>Phone<input name="phone" maxlength="40"></label>
                            <label>Debt<input type="number" step="0.01" name="debt" value="0"></label>
                            <div style="display:flex; align-items:end;"><button class="btn btn-primary" type="submit">Save</button></div>
                        </form>
                    </div>
                    <div class="card">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                            <div><h3 class="mb-1">Customers</h3><p class="muted mb-0">Search customer contacts and view registered-account order history.</p></div>
                            <input class="form-control" id="customerSearchInput" type="search" placeholder="Search name, phone or email" aria-label="Search customers" style="max-width:320px">
                        </div>
                        <div class="table-responsive"><table class="table align-middle">
                            <thead><tr><th>Name</th><th>Phone</th><th>Email</th><th>Debt</th><th>Account</th><th>Online orders</th><th>Actions</th></tr></thead>
                            <tbody>${customers.map(customer => {
                                const accountStatus = String(customer.account_status || 'guest');
                                const searchable = [customer.name, customer.phone, customer.email].filter(Boolean).join(' ').toLowerCase();
                                return `<tr data-customer-row data-customer-search="${escapeHtml(searchable)}">
                                    <td>${escapeHtml(customer.name)}</td>
                                    <td>${customer.phone ? `<a href="tel:${escapeHtml(customer.phone)}">${escapeHtml(customer.phone)}</a>` : '-'}</td>
                                    <td>${customer.email ? `<a href="mailto:${escapeHtml(customer.email)}">${escapeHtml(customer.email)}</a>` : '-'}</td>
                                    <td>${money(customer.debt)}</td>
                                    <td><span class="badge ${accountStatus === 'active' ? 'text-bg-success' : accountStatus === 'disabled' ? 'text-bg-danger' : 'text-bg-light'}">${escapeHtml(accountStatus === 'guest' ? 'Guest / POS' : accountStatus)}</span></td>
                                    <td>${Number(customer.online_order_count || 0)}</td>
                                    <td class="d-flex gap-2 flex-wrap">
                                        ${Number(customer.online_order_count || 0) ? `<button class="btn btn-outline-primary btn-sm" type="button" data-customer-order-history="${Number(customer.id)}">Order history</button>` : ''}
                                        ${canManageAccounts && accountStatus !== 'guest' ? `<button class="btn btn-outline-${accountStatus === 'active' ? 'danger' : 'success'} btn-sm" type="button" data-customer-account-status="${Number(customer.id)}" data-next-status="${accountStatus === 'active' ? 'disabled' : 'active'}">${accountStatus === 'active' ? 'Disable account' : 'Enable account'}</button>` : ''}
                                    </td>
                                </tr>`;
                            }).join('')}</tbody>
                        </table></div>
                    </div>
                    <div class="modal fade" id="customerOrderHistoryModal" tabindex="-1" aria-labelledby="customerOrderHistoryTitle" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable"><div class="modal-content">
                            <div class="modal-header"><h2 class="modal-title fs-5" id="customerOrderHistoryTitle">Customer order history</h2><button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button></div>
                            <div class="modal-body" id="customerOrderHistoryBody"></div>
                        </div></div>
                    </div>
                `;

                document.getElementById('customerForm').addEventListener('submit', async (event) => {
                    event.preventDefault();
                    const payload = Object.fromEntries(new FormData(event.target).entries());
                    payload.shop_id = state.shopId;
                    await api('customer', 'POST', payload);
                    renderCustomers();
                });
                document.getElementById('customerSearchInput').addEventListener('input', event => {
                    const query = event.target.value.trim().toLowerCase();
                    document.querySelectorAll('[data-customer-row]').forEach(row => {
                        row.hidden = !row.dataset.customerSearch.includes(query);
                    });
                });
                document.getElementById('view').addEventListener('click', async event => {
                    const historyButton = event.target.closest('[data-customer-order-history]');
                    if (historyButton) {
                        historyButton.disabled = true;
                        try {
                            const orders = await api('customer_order_history', 'GET', { customer_id: historyButton.dataset.customerOrderHistory });
                            const body = document.getElementById('customerOrderHistoryBody');
                            body.innerHTML = orders.length ? orders.map(order => `
                                <article class="border-bottom py-3">
                                    <div class="d-flex justify-content-between gap-2"><strong>${escapeHtml(order.order_code)}</strong><span class="badge text-bg-light">${escapeHtml(order.status)}</span></div>
                                    <small class="text-secondary">${escapeHtml(order.created_at)} · ${escapeHtml(order.fulfillment_method)}</small>
                                    <div class="mt-2">${order.items.map(item => `<div class="d-flex justify-content-between gap-2 small"><span>${Number(item.quantity)} × ${escapeHtml(item.product_name)}</span><span>${money(item.line_total)}</span></div>`).join('')}</div>
                                    <div class="d-flex justify-content-between mt-2 fw-bold"><span>Total</span><span>${money(order.total)}</span></div>
                                </article>`).join('') : '<p class="text-secondary mb-0">No registered online orders.</p>';
                            bootstrap.Modal.getOrCreateInstance(document.getElementById('customerOrderHistoryModal')).show();
                        } catch (error) {
                            alert(error.message);
                        } finally {
                            historyButton.disabled = false;
                        }
                        return;
                    }
                    const statusButton = event.target.closest('[data-customer-account-status]');
                    if (statusButton) {
                        const nextStatus = statusButton.dataset.nextStatus;
                        if (!confirm(`${nextStatus === 'disabled' ? 'Disable' : 'Enable'} this customer account?`)) return;
                        statusButton.disabled = true;
                        try {
                            await api('customer_account_status', 'POST', {
                                customer_id: Number(statusButton.dataset.customerAccountStatus),
                                account_status: nextStatus,
                            });
                            renderCustomers();
                        } catch (error) {
                            alert(error.message);
                            statusButton.disabled = false;
                        }
                    }
                });
            } catch (error) {
                document.getElementById('view').innerHTML = `<div class="card"><h3>Customers unavailable</h3><p class="muted">${error.message}</p></div>`;
            }
        }

        async function renderExpenses() {
            try {
                const [expenses, taxes] = await Promise.all([api('expenses'), api('taxes')]);
                document.getElementById('view').innerHTML = `
                    <div class="card">
                        <h3>Add Expense</h3>
                        <form id="expenseForm" class="form-grid">
                            <label>Description<input name="description" required></label>
                            <label>Category<input name="category" required></label>
                            <label>Amount<input type="number" step="0.01" name="amount" required></label>
                            <label>Purchase tax
                                <select class="form-select" name="tax_id">
                                    <option value="">No tax</option>
                                    ${taxes.filter(tax => Number(tax.is_active) && ['purchases', 'both'].includes(tax.usage_type)).map(tax => `<option value="${Number(tax.id)}">${escapeHtml(tax.name)} (${Number(tax.rate)}%)</option>`).join('')}
                                </select>
                            </label>
                            <div style="display:flex; align-items:end;"><button class="btn btn-primary" type="submit">Save</button></div>
                        </form>
                    </div>
                    <div class="card"><table><thead><tr><th>Description</th><th>Category</th><th>Subtotal</th><th>Tax</th><th>Total</th></tr></thead><tbody>${expenses.map(e => `<tr><td>${escapeHtml(e.description)}</td><td>${escapeHtml(e.category)}</td><td>${money(e.amount)}</td><td>${money(e.tax_amount)}</td><td>${money(Number(e.amount) + Number(e.tax_amount))}</td></tr>`).join('')}</tbody></table></div>
                `;

                document.getElementById('expenseForm').addEventListener('submit', async (event) => {
                    event.preventDefault();
                    const payload = Object.fromEntries(new FormData(event.target).entries());
                    payload.shop_id = state.shopId;
                    await api('expense', 'POST', payload);
                    renderExpenses();
                });
            } catch (error) {
                document.getElementById('view').innerHTML = `<div class="card"><h3>Expenses unavailable</h3><p class="muted">${error.message}</p></div>`;
            }
        }

        async function renderAccounting() {
            try {
                const [accounts, taxes] = await Promise.all([api('accounts'), api('taxes')]);
                const escapeCell = (value) => String(value ?? '').replace(/[&<>"']/g, character => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[character]);
                const accountOptions = accounts.map(account => `<option value="${Number(account.id)}">${escapeCell(account.code)} - ${escapeCell(account.name)}</option>`).join('');

                document.getElementById('view').innerHTML = `
                    <div class="cards">
                        <div class="card"><div class="muted">Accounts</div><div class="metric">${accounts.length}</div></div>
                        <div class="card"><div class="muted">Tax Rates</div><div class="metric">${taxes.length}</div></div>
                        <div class="card"><div class="muted">Accounting</div><div class="metric">Double-entry</div></div>
                    </div>

                    <div class="card">
                        <h3>Chart of Accounts</h3>
                        <p class="muted">Create accounts with standard accounting classes and flexible account types. Opening balances are posted against opening equity.</p>
                        <form id="accountForm" class="form-grid">
                            <label>Account code<input name="code" maxlength="40" required></label>
                            <label>Account name<input name="name" maxlength="150" required></label>
                            <label>Account class
                                <select name="account_category" required>
                                    <option value="asset">Asset</option>
                                    <option value="liability">Liability</option>
                                    <option value="equity">Equity</option>
                                    <option value="income">Income</option>
                                    <option value="expense">Expense</option>
                                </select>
                            </label>
                            <label>Account type<input name="account_type" list="accountTypeOptions" maxlength="60" placeholder="Choose a standard type or enter your own" required>
                                <datalist id="accountTypeOptions">
                                    <option value="cash"><option value="bank"><option value="receivable"><option value="inventory">
                                    <option value="current_asset"><option value="fixed_asset"><option value="current_liability">
                                    <option value="payable"><option value="tax_payable"><option value="tax_receivable">
                                    <option value="equity"><option value="revenue"><option value="other_income">
                                    <option value="cost_of_sales"><option value="expense">
                                </datalist>
                            </label>
                            <label>Opening balance<input type="number" step="0.01" name="opening_balance" value="0"></label>
                            <div class="d-flex align-items-end"><button class="btn btn-primary" type="submit">Add account</button></div>
                        </form>
                        <div class="table-responsive mt-4"><table class="table table-hover align-middle">
                            <thead class="table-light"><tr><th>Code</th><th>Account</th><th>Class</th><th>Type</th><th class="text-end">Balance</th></tr></thead>
                            <tbody>${accounts.length ? accounts.map(account => `
                                <tr><td>${escapeCell(account.code)}</td><td>${escapeCell(account.name)}</td><td>${escapeCell(account.account_category)}</td><td>${escapeCell(account.account_type)}</td><td class="text-end">${money(Number(account.balance || 0))}</td></tr>
                            `).join('') : '<tr><td colspan="5" class="text-center muted">No accounts created yet</td></tr>'}</tbody>
                        </table></div>
                    </div>

                    <div class="card">
                        <h3>Manual Journal Entry</h3>
                        <form id="accountEntryForm" class="form-grid">
                            <div class="col-12 journal-entry-intro">
                                <i class="bi bi-journal-check" aria-hidden="true"></i>
                                <div><strong>Record a balanced journal entry</strong><span>Add at least two lines. Total debits must equal total credits before the entry can be posted.</span></div>
                            </div>
                            <label>Date<input class="form-control" type="date" name="entry_date" value="${new Date(Date.now() - new Date().getTimezoneOffset() * 60000).toISOString().slice(0, 10)}" required></label>
                            <label>Reference <span class="muted fw-normal">(optional)</span><input class="form-control" name="reference" maxlength="100" placeholder="e.g. JV-001"></label>
                            <label class="col-12">Entry description<input class="form-control" name="description" maxlength="255" placeholder="Briefly explain why this journal entry is being recorded" required></label>
                            <div class="col-12">
                                <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                    <div><h3 class="h6 mb-1">Journal lines</h3><p class="muted small mb-0">Choose an account and enter either a debit or a credit for each line.</p></div>
                                    <button class="btn btn-outline-secondary btn-sm flex-shrink-0" id="addJournalLine" type="button"><i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Add line</button>
                                </div>
                                <div class="table-responsive">
                                    <table class="table align-middle journal-entry-table mb-0">
                                        <thead><tr><th>Account</th><th>Line description</th><th class="text-end">Debit</th><th class="text-end">Credit</th><th><span class="visually-hidden">Actions</span></th></tr></thead>
                                        <tbody id="journalLines"></tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="col-12 journal-entry-summary" aria-live="polite">
                                <div class="journal-entry-total"><span>Total debits</span><strong id="journalDebitTotal">$0.00</strong></div>
                                <div class="journal-entry-total"><span>Total credits</span><strong id="journalCreditTotal">$0.00</strong></div>
                                <div class="journal-entry-balance" id="journalBalanceStatus" role="status"><i class="bi bi-exclamation-circle" aria-hidden="true"></i><span>Enter balanced journal lines</span></div>
                            </div>
                            <div class="col-12" id="journalEntryMessage" role="alert"></div>
                            <div class="col-12 d-flex flex-wrap justify-content-end gap-2">
                                <button class="btn btn-primary" type="submit" disabled><i class="bi bi-check2-circle me-1" aria-hidden="true"></i>Post journal</button>
                            </div>
                        </form>
                    </div>

                    <div class="card">
                        <h3>Tax Rates</h3>
                        <p class="muted">Configure your applicable rates. Sales tax posts to Output Tax Payable; purchase tax posts to Input Tax Receivable.</p>
                        <form id="taxForm" class="form-grid">
                            <label>Tax name<input class="form-control" name="name" maxlength="100" required></label>
                            <label>Rate (%)<input class="form-control" type="number" min="0" max="100" step="0.0001" name="rate" required></label>
                            <label>Applies to<select class="form-select" name="usage_type"><option value="both">Sales and purchases</option><option value="sales">Sales only</option><option value="purchases">Purchases only</option></select></label>
                            <div class="d-flex align-items-end"><button class="btn btn-primary" type="submit">Add tax rate</button></div>
                        </form>
                        <div class="table-responsive mt-4"><table class="table table-hover align-middle">
                            <thead class="table-light"><tr><th>Name</th><th>Rate</th><th>Applies to</th><th>Status</th></tr></thead>
                            <tbody>${taxes.length ? taxes.map(tax => `<tr><td>${escapeCell(tax.name)}</td><td>${Number(tax.rate).toFixed(4)}%</td><td>${escapeCell(tax.usage_type)}</td><td>${Number(tax.is_active) ? 'Active' : 'Inactive'}</td></tr>`).join('') : '<tr><td colspan="4" class="text-center muted">No tax rates configured</td></tr>'}</tbody>
                        </table></div>
                    </div>
                `;

                const addJournalLine = () => {
                    const row = document.createElement('tr');
                    row.className = 'journal-line-row';
                    row.innerHTML = `
                        <td class="journal-account-cell"><select class="form-select" data-line-account aria-label="Account" required><option value="">Select account</option>${accountOptions}</select></td>
                        <td class="journal-memo-cell"><input class="form-control" data-line-label maxlength="255" placeholder="Optional memo" aria-label="Line description"></td>
                        <td class="journal-amount-cell"><input class="form-control text-end" data-line-debit type="number" min="0" step="0.01" value="0.00" aria-label="Debit amount"></td>
                        <td class="journal-amount-cell"><input class="form-control text-end" data-line-credit type="number" min="0" step="0.01" value="0.00" aria-label="Credit amount"></td>
                        <td><button class="btn btn-outline-danger btn-sm journal-line-remove" type="button" aria-label="Remove line" title="Remove line"><i class="bi bi-trash3" aria-hidden="true"></i></button></td>`;
                    row.querySelector('button').addEventListener('click', () => {
                        if (document.querySelectorAll('#journalLines .journal-line-row').length <= 2) return;
                        row.remove();
                        updateJournalTotals();
                    });
                    row.querySelectorAll('[data-line-debit], [data-line-credit]').forEach(input => {
                        input.addEventListener('input', () => {
                            const debit = row.querySelector('[data-line-debit]');
                            const credit = row.querySelector('[data-line-credit]');
                            if (input === debit && Number(debit.value) > 0) credit.value = '0.00';
                            if (input === credit && Number(credit.value) > 0) debit.value = '0.00';
                            updateJournalTotals();
                        });
                    });
                    row.querySelector('[data-line-account]').addEventListener('change', updateJournalTotals);
                    document.getElementById('journalLines').append(row);
                    updateJournalTotals();
                };
                const updateJournalTotals = () => {
                    const rows = Array.from(document.querySelectorAll('#journalLines .journal-line-row'));
                    const debitCents = rows.reduce((total, row) => total + Math.round((Number(row.querySelector('[data-line-debit]').value) || 0) * 100), 0);
                    const creditCents = rows.reduce((total, row) => total + Math.round((Number(row.querySelector('[data-line-credit]').value) || 0) * 100), 0);
                    const filledRows = rows.filter(row => Number(row.querySelector('[data-line-account]').value) > 0
                        && (Number(row.querySelector('[data-line-debit]').value) > 0 || Number(row.querySelector('[data-line-credit]').value) > 0));
                    const balanced = rows.length >= 2 && filledRows.length >= 2 && debitCents === creditCents;
                    document.getElementById('journalDebitTotal').textContent = money(debitCents / 100);
                    document.getElementById('journalCreditTotal').textContent = money(creditCents / 100);
                    const balanceStatus = document.getElementById('journalBalanceStatus');
                    balanceStatus.classList.toggle('is-balanced', balanced);
                    balanceStatus.innerHTML = balanced
                        ? '<i class="bi bi-check-circle-fill" aria-hidden="true"></i><span>Entry is balanced</span>'
                        : '<i class="bi bi-exclamation-circle" aria-hidden="true"></i><span>Debits and credits must balance</span>';
                    document.querySelector('#accountEntryForm [type="submit"]').disabled = !balanced;
                    rows.forEach(row => {
                        row.querySelector('.journal-line-remove').disabled = rows.length <= 2;
                    });
                    return balanced;
                };
                addJournalLine();
                addJournalLine();
                document.getElementById('addJournalLine').addEventListener('click', addJournalLine);
                document.getElementById('accountForm').addEventListener('submit', async (event) => {
                    event.preventDefault();
                    const payload = Object.fromEntries(new FormData(event.target).entries());
                    payload.shop_id = state.shopId;
                    await api('account', 'POST', payload);
                    renderAccounting();
                });
                document.getElementById('accountEntryForm').addEventListener('submit', async (event) => {
                    event.preventDefault();
                    const form = event.currentTarget;
                    const message = document.getElementById('journalEntryMessage');
                    const submitButton = form.querySelector('[type="submit"]');
                    message.innerHTML = '';
                    if (!updateJournalTotals() || !form.reportValidity()) return;
                    const payload = Object.fromEntries(new FormData(form).entries());
                    payload.shop_id = state.shopId;
                    payload.lines = Array.from(form.querySelectorAll('.journal-line-row'), row => ({
                        account_id: row.querySelector('[data-line-account]').value,
                        label: row.querySelector('[data-line-label]').value,
                        debit: row.querySelector('[data-line-debit]').value,
                        credit: row.querySelector('[data-line-credit]').value,
                    }));
                    submitButton.disabled = true;
                    submitButton.innerHTML = '<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>Posting...';
                    try {
                        await api('account_entry', 'POST', payload);
                        renderAccounting();
                    } catch (error) {
                        message.innerHTML = `<div class="alert alert-danger mb-0">${escapeCell(error.message)}</div>`;
                    } finally {
                        if (form.isConnected) {
                            submitButton.innerHTML = '<i class="bi bi-check2-circle me-1" aria-hidden="true"></i>Post journal';
                            updateJournalTotals();
                        }
                    }
                });
                document.getElementById('taxForm').addEventListener('submit', async (event) => {
                    event.preventDefault();
                    const payload = Object.fromEntries(new FormData(event.currentTarget).entries());
                    payload.shop_id = state.shopId;
                    await api('tax', 'POST', payload);
                    renderAccounting();
                });
            } catch (error) {
                document.getElementById('view').innerHTML = `<div class="card"><h3>Accounting unavailable</h3><p class="muted">${error.message}</p></div>`;
            }
        }

        async function renderFinancialStatements() {
            const today = new Date();
            const localToday = new Date(today.getTime() - today.getTimezoneOffset() * 60000).toISOString().slice(0, 10);
            const monthStart = `${localToday.slice(0, 8)}01`;
            document.getElementById('view').innerHTML = `
                <div class="card">
                    <div class="row g-3 align-items-end">
                        <div class="col-12 col-md-4">
                            <label for="statementType" class="form-label">Financial statement</label>
                            <select id="statementType" class="form-select">
                                <option value="income">Income Statement (Profit &amp; Loss)</option>
                                <option value="balance">Balance Sheet</option>
                            </select>
                        </div>
                        <div id="incomePeriodFilters" class="col-12 col-md-8">
                            <div class="row g-2 align-items-end">
                                <div class="col-12 col-sm-5"><label for="statementFrom" class="form-label">From</label><input id="statementFrom" class="form-control" type="date" value="${monthStart}"></div>
                                <div class="col-12 col-sm-5"><label for="statementTo" class="form-label">Through</label><input id="statementTo" class="form-control" type="date" value="${localToday}"></div>
                                <div class="col-12 col-sm-2"><button class="btn btn-primary w-100" id="loadStatements" type="button" aria-label="Update statement"><i class="bi bi-arrow-repeat" aria-hidden="true"></i></button></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="statementNotices" aria-live="polite"></div>
                <div id="statementSummary" class="cards"></div>
                <div id="incomeStatementPanel" class="card">
                    <h3>Income Statement (Profit &amp; Loss)</h3>
                    <p class="muted" id="incomePeriod"></p>
                    <table><tbody id="incomeStatementRows"></tbody></table>
                </div>
                <div id="balanceSheetPanel" class="card d-none">
                    <h3>Balance Sheet</h3>
                    <p class="muted" id="balanceSheetDate"></p>
                    <table><tbody id="balanceSheetRows"></tbody></table>
                </div>
                <div class="card mt-3">
                    <h3>Statement Basis</h3>
                    <p class="muted mb-2">Statements use the double-entry journal. Sales, purchases, expenses, and stock adjustments post automatically. Owner equity is shown as a balancing figure because capital contributions and drawings are not separately tracked.</p>
                    <p class="muted mb-0">The balance sheet is current; the selected date range applies to the income statement. Configured transaction taxes post to tax accounts; depreciation is not automated.</p>
                </div>
            `;

            const escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g, character => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[character]);
            const button = document.getElementById('loadStatements');
            const load = async () => {
                const selectedStatement = document.getElementById('statementType').value;
                const fromDate = document.getElementById('statementFrom').value;
                const toDate = document.getElementById('statementTo').value;
                const notices = document.getElementById('statementNotices');
                const hasInvalidRange = selectedStatement === 'income' && (!fromDate || !toDate || fromDate > toDate);
                if (hasInvalidRange) {
                    notices.innerHTML = '<div class="alert alert-danger">Choose a valid income statement date range.</div>';
                    return;
                }

                button.disabled = true;
                try {
                    const data = await api('financial_statements', 'GET', {
                        from_date: fromDate || monthStart,
                        to_date: toDate || localToday,
                    });
                    const income = data.income_statement;
                    const balance = data.balance_sheet;
                    const formatAmount = (value) => money(Number(value || 0));
                    const expenseRows = income.expenses.map(expense => `<tr><td class="ps-4">${escapeHtml(expense.category)} expense</td><td class="text-end">${formatAmount(expense.total)}</td></tr>`).join('');

                    const incomeSelected = selectedStatement === 'income';
                    document.getElementById('incomePeriodFilters').classList.toggle('d-none', !incomeSelected);
                    document.getElementById('incomeStatementPanel').classList.toggle('d-none', !incomeSelected);
                    document.getElementById('balanceSheetPanel').classList.toggle('d-none', incomeSelected);
                    document.getElementById('statementSummary').innerHTML = incomeSelected ? `
                        <div class="card"><div class="muted">Revenue</div><div class="metric">${formatAmount(income.revenue)}</div></div>
                        <div class="card"><div class="muted">Gross Profit</div><div class="metric">${formatAmount(income.gross_profit)}</div></div>
                        <div class="card"><div class="muted">Operating Expenses</div><div class="metric">${formatAmount(income.total_expenses)}</div></div>
                        <div class="card"><div class="muted">Net Profit Before Tax</div><div class="metric">${formatAmount(income.net_profit_before_tax)}</div></div>
                    ` : `
                        <div class="card"><div class="muted">Cash and Bank</div><div class="metric">${formatAmount(balance.cash_and_bank)}</div></div>
                        <div class="card"><div class="muted">Accounts Receivable</div><div class="metric">${formatAmount(balance.accounts_receivable)}</div></div>
                        <div class="card"><div class="muted">Total Assets</div><div class="metric">${formatAmount(balance.total_assets)}</div></div>
                        <div class="card"><div class="muted">Total Liabilities</div><div class="metric">${formatAmount(balance.total_liabilities)}</div></div>
                    `;
                    document.getElementById('incomePeriod').textContent = `Period: ${data.period.from} to ${data.period.to}`;
                    document.getElementById('incomeStatementRows').innerHTML = `
                        <tr><th>Revenue</th><td class="text-end">${formatAmount(income.revenue)}</td></tr>
                        <tr><td>Cost of Goods Sold</td><td class="text-end">(${formatAmount(income.cost_of_goods_sold)})</td></tr>
                        <tr class="table-light"><th>Gross Profit</th><th class="text-end">${formatAmount(income.gross_profit)}</th></tr>
                        ${expenseRows || '<tr><td>Operating Expenses</td><td class="text-end">$0.00</td></tr>'}
                        <tr><td>Total Operating Expenses</td><td class="text-end">(${formatAmount(income.total_expenses)})</td></tr>
                        <tr class="table-light"><th>Net Profit Before Tax</th><th class="text-end">${formatAmount(income.net_profit_before_tax)}</th></tr>
                    `;
                    document.getElementById('balanceSheetDate').textContent = `As of ${balance.as_of}`;
                    document.getElementById('balanceSheetRows').innerHTML = `
                        <tr><th colspan="2">Assets</th></tr>
                        <tr><td>Cash and Bank</td><td class="text-end">${formatAmount(balance.cash_and_bank)}</td></tr>
                        <tr><td>Accounts Receivable</td><td class="text-end">${formatAmount(balance.accounts_receivable)}</td></tr>
                        <tr><td>Inventory at Cost</td><td class="text-end">${formatAmount(balance.inventory)}</td></tr>
                        <tr><td>Other Assets</td><td class="text-end">${formatAmount(balance.other_assets)}</td></tr>
                        <tr class="table-light"><th>Total Assets</th><th class="text-end">${formatAmount(balance.total_assets)}</th></tr>
                        <tr><th colspan="2">Liabilities and Equity</th></tr>
                        <tr><td>Accounts Payable</td><td class="text-end">${formatAmount(balance.accounts_payable)}</td></tr>
                        <tr><td>Other Liabilities</td><td class="text-end">${formatAmount(balance.other_liabilities)}</td></tr>
                        <tr><td>Owner Equity / Retained Earnings*</td><td class="text-end">${formatAmount(balance.owner_equity_balancing)}</td></tr>
                        <tr class="table-light"><th>Total Liabilities and Equity</th><th class="text-end">${formatAmount(balance.total_liabilities + balance.owner_equity_balancing)}</th></tr>
                    `;

                    const warnings = [];
                    if (incomeSelected && income.items_without_cost > 0) {
                        warnings.push(`${income.items_without_cost} sale item(s) in this period have no recorded unit cost. Cost of goods sold and profit may be understated.`);
                    }
                    if (balance.negative_stock_products > 0) {
                        warnings.push(`${balance.negative_stock_products} product(s) have negative stock; they are excluded from inventory assets.`);
                    }
                    notices.innerHTML = warnings.map(message => `<div class="alert alert-warning mb-2">${escapeHtml(message)}</div>`).join('');
                } catch (error) {
                    notices.innerHTML = `<div class="alert alert-danger">${escapeHtml(error.message)}</div>`;
                } finally {
                    button.disabled = false;
                }
            };

            button.addEventListener('click', load);
            document.getElementById('statementType').addEventListener('change', load);
            await load();
        }

        async function renderLedgers() {
            try {
                const [sales, purchases, expenses, receivables, payables, accounts, accountEntries, movements] = await Promise.all([
                    api('sales'),
                    api('purchases'),
                    api('expenses'),
                    api('receivables'),
                    api('payables'),
                    api('accounts'),
                    api('account_entries'),
                    api('stock_movements'),
                ]);
                const customerEntries = receivables.entries || [];
                const supplierEntries = payables.entries || [];
                const escapeCell = (value) => String(value ?? '-').replace(/[&<>"']/g, character => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[character]);
                const cells = (values) => values.map(value => `<td>${escapeCell(value)}</td>`).join('');
                const amountCell = (value) => Number(value || 0) ? money(value) : '-';
                const seenPurchaseInvoices = new Set();
                const purchaseLedgerRows = purchases.map(purchase => {
                    const invoiceKey = purchase.invoice_no
                        ? `${purchase.supplier_id}:${purchase.invoice_no}`
                        : `legacy:${purchase.id}`;
                    const isFirstInvoiceLine = !seenPurchaseInvoices.has(invoiceKey);
                    seenPurchaseInvoices.add(invoiceKey);
                    return [
                        purchase.purchase_date || purchase.purchased_at,
                        purchase.invoice_no || `PUR-${purchase.id}`,
                        purchase.product_name,
                        purchase.supplier_name,
                        purchase.qty,
                        unitPrice(purchase.unit_cost),
                        isFirstInvoiceLine ? money(purchase.discount_amount) : '-',
                        isFirstInvoiceLine ? money(purchase.shipping_cost) : '-',
                        isFirstInvoiceLine ? (purchase.payment_terms || '-') : '-',
                        isFirstInvoiceLine ? (purchase.due_date || '-') : '-',
                        money(purchase.total),
                        purchase.payment_method,
                    ];
                });
                const accountsReceivable = (receivables.parties || []).reduce((sum, party) => sum + Number(party.balance || 0), 0);
                const accountsPayable = (payables.parties || []).reduce((sum, party) => sum + Number(party.balance || 0), 0);
                const openingEntries = accounts.filter(account => Number(account.opening_balance) !== 0).map(account => ({
                    created_at: account.created_at,
                    account_name: account.name,
                    account_code: account.code,
                    reference_type: 'opening',
                    reference_id: account.id,
                    description: 'Opening balance',
                    entry_type: Number(account.opening_balance) >= 0 ? 'debit' : 'credit',
                    amount: Math.abs(Number(account.opening_balance)),
                }));

                const allEntries = [
                    ...sales.map(sale => ({ date: saleDateLabel(sale), ledger: 'Sales', reference: saleReference(sale), party: sale.customer_name, description: `${salePaymentLabel(sale.payment_method)} sale`, debit: 0, credit: sale.total, qty: '-' })),
                    ...purchases.map(purchase => ({ date: purchase.purchase_date || purchase.purchased_at, ledger: 'Purchases', reference: purchase.invoice_no || `PUR-${purchase.id}`, party: purchase.supplier_name || '-', description: purchase.product_name, debit: purchase.total, credit: 0, qty: purchase.qty })),
                    ...expenses.map(expense => ({ date: expense.created_at, ledger: 'Expenses', reference: `EXP-${expense.id}`, party: expense.category, description: expense.description, debit: expense.amount, credit: 0, qty: '-' })),
                    ...customerEntries.map(entry => ({ date: entry.created_at, ledger: 'Customer', reference: entry.reference_type ? `${entry.reference_type.toUpperCase()}-${entry.reference_id || entry.id}` : `AR-${entry.id}`, party: entry.party_name, description: entry.description, debit: entry.entry_type === 'charge' ? entry.amount : 0, credit: entry.entry_type === 'payment' ? entry.amount : 0, qty: '-' })),
                    ...supplierEntries.map(entry => ({ date: entry.created_at, ledger: 'Supplier', reference: entry.reference_type ? `${entry.reference_type.toUpperCase()}-${entry.reference_id || entry.id}` : `AP-${entry.id}`, party: entry.party_name, description: entry.description, debit: entry.entry_type === 'payment' ? entry.amount : 0, credit: entry.entry_type === 'charge' ? entry.amount : 0, qty: '-' })),
                    ...[...openingEntries, ...accountEntries].map(entry => ({ date: entry.created_at, ledger: 'Accounts', reference: entry.reference_type ? `${entry.reference_type.toUpperCase()}-${entry.reference_id || entry.id}` : `JRN-${entry.id}`, party: `${entry.account_code} ${entry.account_name}`, description: entry.description, debit: entry.entry_type === 'debit' ? entry.amount : 0, credit: entry.entry_type === 'credit' ? entry.amount : 0, qty: '-' })),
                    ...movements.map(movement => ({ date: movement.created_at, ledger: 'Stock', reference: `STK-${movement.id}`, party: movement.product_name, description: movement.note || movement.movement_type, debit: 0, credit: 0, qty: movement.qty })),
                ].sort((first, second) => String(second.date).localeCompare(String(first.date)));

                const cashbook = [
                    ...sales.filter(sale => sale.payment_method !== 'Credit').map(sale => ({ date: saleDateLabel(sale), description: `${salePaymentLabel(sale.payment_method)} sale`, reference: saleReference(sale), moneyIn: sale.total, moneyOut: 0 })),
                    ...customerEntries.filter(entry => entry.entry_type === 'payment').map(entry => ({ date: entry.created_at, description: `Customer payment: ${entry.party_name}`, reference: entry.reference_type ? `${entry.reference_type.toUpperCase()}-${entry.reference_id || entry.id}` : `AR-${entry.id}`, moneyIn: entry.amount, moneyOut: 0 })),
                    ...purchases.filter(purchase => purchase.payment_method === 'Cash').map(purchase => ({ date: purchase.purchase_date || purchase.purchased_at, description: `Purchase: ${purchase.product_name}`, reference: purchase.invoice_no || `PUR-${purchase.id}`, moneyIn: 0, moneyOut: purchase.total })),
                    ...expenses.map(expense => ({ date: expense.created_at, description: `Expense: ${expense.description}`, reference: `EXP-${expense.id}`, moneyIn: 0, moneyOut: expense.amount })),
                    ...supplierEntries.filter(entry => entry.entry_type === 'payment').map(entry => ({ date: entry.created_at, description: `Supplier payment: ${entry.party_name}`, reference: entry.reference_type ? `${entry.reference_type.toUpperCase()}-${entry.reference_id || entry.id}` : `AP-${entry.id}`, moneyIn: 0, moneyOut: entry.amount })),
                ].sort((first, second) => String(second.date).localeCompare(String(first.date)));

                const ledgerViews = {
                    all: { title: 'All Ledger Entries', headers: ['Date', 'Ledger', 'Reference', 'Account / Party', 'Description', 'Debit', 'Credit', 'Qty'], rows: allEntries.map(entry => [entry.date, entry.ledger, entry.reference, entry.party, entry.description, amountCell(entry.debit), amountCell(entry.credit), entry.qty]) },
                    sales: { title: 'Sales Ledger', headers: ['Date', 'Receipt', 'Customer', 'Payment', 'Total'], rows: sales.map(sale => [saleDateLabel(sale), saleReference(sale), sale.customer_name, salePaymentLabel(sale.payment_method), money(sale.total)]) },
                    purchases: { title: 'Purchase Ledger', headers: ['Date', 'Invoice No', 'Product', 'Supplier', 'Qty', 'Unit Cost', 'Discount', 'Shipping', 'Terms', 'Due Date', 'Total', 'Payment'], rows: purchaseLedgerRows },
                    expenses: { title: 'Expense Ledger', headers: ['Date', 'Reference', 'Description', 'Category', 'Amount'], rows: expenses.map(expense => [expense.created_at, `EXP-${expense.id}`, expense.description, expense.category, money(expense.amount)]) },
                    customers: { title: 'Customer Ledger', headers: ['Date', 'Customer', 'Type', 'Reference', 'Description', 'Amount'], rows: customerEntries.map(entry => [entry.created_at, entry.party_name, entry.entry_type, entry.reference_type ? `${entry.reference_type.toUpperCase()}-${entry.reference_id || entry.id}` : `AR-${entry.id}`, entry.description, money(entry.amount)]) },
                    suppliers: { title: 'Supplier Ledger', headers: ['Date', 'Supplier', 'Type', 'Reference', 'Description', 'Amount'], rows: supplierEntries.map(entry => [entry.created_at, entry.party_name, entry.entry_type, entry.reference_type ? `${entry.reference_type.toUpperCase()}-${entry.reference_id || entry.id}` : `AP-${entry.id}`, entry.description, money(entry.amount)]) },
                    cashbook: { title: 'Cashbook', headers: ['Date', 'Description', 'Reference', 'Money In', 'Money Out'], rows: cashbook.map(entry => [entry.date, entry.description, entry.reference, amountCell(entry.moneyIn), amountCell(entry.moneyOut)]) },
                    accounts: { title: 'Account Journal', headers: ['Date', 'Account', 'Reference', 'Description', 'Debit', 'Credit'], rows: [...openingEntries, ...accountEntries].map(entry => [entry.created_at, `${entry.account_code} ${entry.account_name}`, entry.reference_type ? `${entry.reference_type.toUpperCase()}-${entry.reference_id || entry.id}` : `JRN-${entry.id}`, entry.description, entry.entry_type === 'debit' ? money(entry.amount) : '-', entry.entry_type === 'credit' ? money(entry.amount) : '-']) },
                    stock: { title: 'Stock Ledger', headers: ['Date', 'Product', 'Movement', 'Reference', 'Quantity', 'Unit Cost', 'Notes'], rows: movements.map(movement => [movement.created_at, movement.product_name, movement.movement_type, `STK-${movement.id}`, movement.qty, unitPrice(movement.unit_cost), movement.note]) },
                };

                document.getElementById('view').innerHTML = `
                    <div class="cards">
                        <div class="card"><div class="muted">Ledger Types</div><div class="metric">8</div></div>
                        <div class="card"><div class="muted">Recorded Entries</div><div class="metric">${allEntries.length}</div></div>
                        <div class="card"><div class="muted">Customer Receivables</div><div class="metric">${money(accountsReceivable)}</div></div>
                        <div class="card"><div class="muted">Supplier Payables</div><div class="metric">${money(accountsPayable)}</div></div>
                    </div>
                    <div class="card">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
                            <h3 id="ledgerHeading" class="mb-0">All Ledger Entries</h3>
                            <div class="d-flex flex-wrap align-items-end gap-2">
                                <label>Ledger
                                    <select id="ledgerFilter" class="form-select" style="min-width:200px;">
                                        <option value="all">All Ledgers</option>
                                        <option value="sales">Sales Ledger</option>
                                        <option value="purchases">Purchase Ledger</option>
                                        <option value="expenses">Expense Ledger</option>
                                        <option value="customers">Customer Ledger</option>
                                        <option value="suppliers">Supplier Ledger</option>
                                        <option value="cashbook">Cashbook</option>
                                        <option value="accounts">Account Journal</option>
                                        <option value="stock">Stock Ledger</option>
                                    </select>
                                </label>
                                <label>From<input id="ledgerFrom" class="form-control" type="date"></label>
                                <label>To<input id="ledgerTo" class="form-control" type="date"></label>
                                <label>Search<input id="ledgerSearch" class="form-control" type="search" placeholder="Name, reference, description"></label>
                                <button class="btn btn-outline-success" id="exportLedgerExcel" type="button"><i class="bi bi-file-earmark-spreadsheet me-1" aria-hidden="true"></i>Excel</button>
                                <button class="btn btn-outline-danger" id="exportLedgerPdf" type="button"><i class="bi bi-file-earmark-pdf me-1" aria-hidden="true"></i>PDF</button>
                            </div>
                        </div>
                        <div class="table-responsive"><table><thead id="ledgerHeaders"></thead><tbody id="ledgerRows"></tbody></table></div>
                    </div>
                `;

                const filter = document.getElementById('ledgerFilter');
                const fromDate = document.getElementById('ledgerFrom');
                const toDate = document.getElementById('ledgerTo');
                const search = document.getElementById('ledgerSearch');
                const downloadFile = (blob, filename) => {
                    const url = URL.createObjectURL(blob);
                    const link = document.createElement('a');
                    link.href = url;
                    link.download = filename;
                    document.body.append(link);
                    link.click();
                    link.remove();
                    window.setTimeout(() => URL.revokeObjectURL(url), 1000);
                };
                const getFilteredRows = () => {
                    const selected = ledgerViews[filter.value];
                    const query = search.value.trim().toLocaleLowerCase();
                    return selected.rows.filter(row => {
                        const date = String(row[0] ?? '').slice(0, 10);
                        if (fromDate.value && date < fromDate.value) return false;
                        if (toDate.value && date > toDate.value) return false;
                        return !query || row.some(value => String(value ?? '').toLocaleLowerCase().includes(query));
                    });
                };

                const drawLedger = () => {
                    const selected = ledgerViews[filter.value];
                    const rows = getFilteredRows();
                    document.getElementById('ledgerHeading').textContent = selected.title;
                    document.getElementById('ledgerHeaders').innerHTML = `<tr>${selected.headers.map(header => `<th>${escapeCell(header)}</th>`).join('')}</tr>`;
                    document.getElementById('ledgerRows').innerHTML = rows.length
                        ? rows.map(row => `<tr>${cells(row)}</tr>`).join('')
                        : `<tr><td colspan="${selected.headers.length}">No entries in this ledger yet</td></tr>`;
                };
                filter.addEventListener('change', drawLedger);
                fromDate.addEventListener('change', drawLedger);
                toDate.addEventListener('change', drawLedger);
                search.addEventListener('input', drawLedger);
                document.getElementById('exportLedgerExcel').addEventListener('click', async () => {
                    const selected = ledgerViews[filter.value];
                    const filename = selected.title.toLowerCase().replace(/[^a-z0-9]+/g, '-') || 'ledger';
                    try {
                        await exportExcel([selected.headers, ...getFilteredRows()], selected.title, `${filename}.xlsx`);
                    } catch (error) {
                        alert(error.message);
                    }
                });
                document.getElementById('exportLedgerPdf').addEventListener('click', () => {
                    const selected = ledgerViews[filter.value];
                    const createPdf = async () => {
                        const { jsPDF } = window.jspdf;
                        const documentPdf = new jsPDF({ orientation: selected.headers.length > 6 ? 'landscape' : 'portrait' });
                        const logoOffset = await addBrandLogoToPdf(documentPdf);
                        documentPdf.text(selected.title, 14, logoOffset ? 42 : 15);
                        documentPdf.autoTable({
                            head: [selected.headers],
                            body: getFilteredRows().map(row => row.map(value => String(value ?? ''))),
                            startY: logoOffset ? 48 : 22,
                            styles: { fontSize: 8, cellPadding: 2 },
                            headStyles: { fillColor: [21, 54, 47] },
                        });
                        const filename = selected.title.toLowerCase().replace(/[^a-z0-9]+/g, '-') || 'ledger';
                        downloadFile(documentPdf.output('blob'), `${filename}.pdf`);
                    };
                    createPdf().catch(error => alert(error.message));
                });
                drawLedger();
            } catch (error) {
                document.getElementById('view').innerHTML = `<div class="card"><h3>Ledgers unavailable</h3><p class="muted">${error.message}</p></div>`;
            }
        }

        async function renderPartyAccounts(kind) {
            const isReceivable = kind === 'receivables';
            const partyType = isReceivable ? 'customer' : 'supplier';
            const title = isReceivable ? 'Accounts Receivable' : 'Accounts Payable';
            const actionLabel = isReceivable ? 'Collect Payment' : 'Pay Supplier';

            try {
                const data = await api(kind);
                const parties = data.parties || [];
                const entries = data.entries || [];
                const total = parties.reduce((sum, party) => sum + Number(party.balance || 0), 0);
                document.getElementById('view').innerHTML = `
                    <div class="cards">
                        <div class="card"><div class="muted">${title} Balance</div><div class="metric">${money(total)}</div></div>
                        <div class="card"><div class="muted">${isReceivable ? 'Customers Owing' : 'Suppliers Owed'}</div><div class="metric">${parties.filter(party => Number(party.balance) > 0).length}</div></div>
                    </div>
                    <div class="card">
                        <h3>${title} Transactions</h3>
                        <form id="partyAccountForm" class="form-grid">
                            <label>${isReceivable ? 'Customer' : 'Supplier'}
                                <select name="party_id" required>
                                    <option value="">Select ${isReceivable ? 'customer' : 'supplier'}</option>
                                    ${parties.map(party => `<option value="${party.party_id}">${escapeHtml(party.name)} - ${money(party.balance)}</option>`).join('')}
                                </select>
                            </label>
                            <label>Transaction
                                <select name="entry_type">
                                    <option value="payment">${isReceivable ? 'Payment received' : 'Payment made'}</option>
                                    <option value="charge">${isReceivable ? 'Add amount owed' : 'Add amount payable'}</option>
                                </select>
                            </label>
                            <label>Amount<input type="number" min="0.01" step="0.01" name="amount" required></label>
                            <label>Description<input name="description" required></label>
                            <div style="display:flex; align-items:end;"><button class="btn btn-primary" type="submit">${actionLabel}</button></div>
                        </form>
                    </div>
                    <div class="card">
                        <h3>Outstanding ${isReceivable ? 'Customer Balances' : 'Supplier Balances'}</h3>
                        <table><thead><tr><th>Name</th><th>Phone</th><th>Balance</th></tr></thead><tbody>
                            ${parties.length ? parties.map(party => `<tr><td>${escapeHtml(party.name)}</td><td>${escapeHtml(party.phone || '-')}</td><td>${money(party.balance)}</td></tr>`).join('') : `<tr><td colspan="3">No ${isReceivable ? 'customers' : 'suppliers'} found</td></tr>`}
                        </tbody></table>
                    </div>
                    <div class="card">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                            <h3 class="mb-0">${isReceivable ? 'Customer' : 'Supplier'} Account Activity</h3>
                            <label>${isReceivable ? 'Customer' : 'Supplier'}
                                <select id="partyActivityFilter" class="form-select">
                                    <option value="">All ${isReceivable ? 'customers' : 'suppliers'}</option>
                                    ${parties.map(party => `<option value="${party.party_id}">${escapeHtml(party.name)}</option>`).join('')}
                                </select>
                            </label>
                        </div>
                        <table><thead><tr><th>Date</th><th>Name</th><th>Type</th><th>Description</th><th>Amount</th></tr></thead><tbody id="partyActivityRows">
                            ${entries.map(entry => `<tr data-party-id="${Number(entry.party_id)}"><td>${escapeHtml(entry.created_at)}</td><td>${escapeHtml(entry.party_name)}</td><td>${escapeHtml(entry.entry_type)}</td><td>${escapeHtml(entry.description)}</td><td>${money(entry.amount)}</td></tr>`).join('')}
                            <tr id="partyActivityEmpty" ${entries.length ? 'hidden' : ''}><td colspan="5">No transactions for this account</td></tr>
                        </tbody></table>
                    </div>
                `;

                document.getElementById('partyActivityFilter').addEventListener('change', (event) => {
                    const selectedPartyId = event.target.value;
                    const activityRows = document.querySelectorAll('#partyActivityRows tr[data-party-id]');
                    let visibleCount = 0;
                    activityRows.forEach(row => {
                        row.hidden = selectedPartyId !== '' && row.dataset.partyId !== selectedPartyId;
                        if (!row.hidden) visibleCount++;
                    });
                    document.getElementById('partyActivityEmpty').hidden = visibleCount > 0;
                });

                document.getElementById('partyAccountForm').addEventListener('submit', async (event) => {
                    event.preventDefault();
                    const payload = Object.fromEntries(new FormData(event.target).entries());
                    payload.shop_id = state.shopId;
                    payload.party_type = partyType;
                    await api('party_transaction', 'POST', payload);
                    renderPartyAccounts(kind);
                });
            } catch (error) {
                document.getElementById('view').innerHTML = `<div class="card"><h3>${title} unavailable</h3><p class="muted">${error.message}</p></div>`;
            }
        }

        async function renderReports() {
            try {
                const accounts = await api('accounts');
                const today = new Date(Date.now() - new Date().getTimezoneOffset() * 60000).toISOString().slice(0, 10);
                const monthStart = `${today.slice(0, 8)}01`;
                const reports = [
                    ['trial_balance', 'Trial Balance'],
                    ['general_ledger', 'General Ledger'],
                    ['profit_loss', 'Profit and Loss'],
                    ['balance_sheet', 'Balance Sheet'],
                    ['cash_flow', 'Cash Flow Statement'],
                    ['aged_receivables', 'Aged Receivables'],
                    ['aged_payables', 'Aged Payables'],
                    ['sales_purchases_expenses', 'Sales, Purchases and Expenses'],
                    ['inventory_valuation', 'Inventory Valuation'],
                    ['tax', 'Tax Summary'],
                ];

                document.getElementById('view').innerHTML = `
                    <div class="card">
                        <h3>Accounting Reports</h3>
                        <p class="muted">Choose a report and date range. Reports are generated from the shop's double-entry journal.</p>
                        <div class="row g-3 align-items-end">
                            <div class="col-12 col-md-4"><label class="form-label" for="accountingReportType">Report</label><select class="form-select" id="accountingReportType">${reports.map(([value, label]) => `<option value="${value}">${label}</option>`).join('')}</select></div>
                            <div class="col-12 col-md-3"><label class="form-label" for="reportFrom">From</label><input class="form-control" id="reportFrom" type="date" value="${monthStart}"></div>
                            <div class="col-12 col-md-3"><label class="form-label" for="reportTo">To / As of</label><input class="form-control" id="reportTo" type="date" value="${today}"></div>
                            <div class="col-12 col-md-2"><button class="btn btn-primary w-100" id="runAccountingReport" type="button">Run report</button></div>
                            <div class="col-12 col-md-6 d-none" id="reportAccountFilter"><label class="form-label" for="reportAccount">Account</label><select class="form-select" id="reportAccount"><option value="0">All accounts</option>${accounts.map(account => `<option value="${Number(account.id)}">${escapeHtml(account.code)} - ${escapeHtml(account.name)}</option>`).join('')}</select></div>
                        </div>
                    </div>
                    <div id="accountingReportMessage" aria-live="polite"></div>
                    <div class="card d-none" id="accountingReportResult">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                            <div><h3 class="mb-1" id="accountingReportTitle"></h3><div class="muted" id="accountingReportPeriod"></div></div>
                            <div class="d-flex gap-2"><button class="btn btn-outline-success" id="exportAccountingReportExcel" type="button">Excel</button><button class="btn btn-outline-danger" id="exportAccountingReportPdf" type="button">PDF</button></div>
                        </div>
                        <p class="muted d-none" id="accountingReportNote"></p>
                        <div class="table-responsive"><table class="table table-hover align-middle"><thead class="table-light" id="accountingReportHeaders"></thead><tbody id="accountingReportRows"></tbody><tfoot class="table-light" id="accountingReportTotals"></tfoot></table></div>
                    </div>
                `;

                const reportType = document.getElementById('accountingReportType');
                const accountFilter = document.getElementById('reportAccountFilter');
                const reportButton = document.getElementById('runAccountingReport');
                const resultPanel = document.getElementById('accountingReportResult');
                const message = document.getElementById('accountingReportMessage');
                const formatCell = (value, heading) => {
                    if (typeof value !== 'number' || !Number.isFinite(value)) return escapeHtml(value);
                    if (/rate/i.test(heading)) return `${value.toFixed(4)}%`;
                    if (/quantity|units/i.test(heading)) return value.toLocaleString();
                    return money(value);
                };
                const downloadFile = (blob, filename) => {
                    const url = URL.createObjectURL(blob);
                    const link = document.createElement('a');
                    link.href = url;
                    link.download = filename;
                    document.body.append(link);
                    link.click();
                    link.remove();
                    window.setTimeout(() => URL.revokeObjectURL(url), 1000);
                };
                const runReport = async () => {
                    const fromDate = document.getElementById('reportFrom').value;
                    const toDate = document.getElementById('reportTo').value;
                    if (!fromDate || !toDate || fromDate > toDate) {
                        message.innerHTML = '<div class="alert alert-danger">Choose a valid date range.</div>';
                        resultPanel.classList.add('d-none');
                        return;
                    }
                    reportButton.disabled = true;
                    message.innerHTML = '';
                    try {
                        const report = await api('accounting_report', 'GET', {
                            report: reportType.value,
                            from_date: fromDate,
                            to_date: toDate,
                            as_of_date: toDate,
                            account_id: document.getElementById('reportAccount').value,
                        });
                        const headers = report.columns || [];
                        document.getElementById('accountingReportTitle').textContent = report.title;
                        document.getElementById('accountingReportPeriod').textContent = report.period?.as_of ? `As of ${report.period.as_of}` : `Period: ${report.period?.from || fromDate} to ${report.period?.to || toDate}`;
                        document.getElementById('accountingReportNote').textContent = report.note || '';
                        document.getElementById('accountingReportNote').classList.toggle('d-none', !report.note);
                        document.getElementById('accountingReportHeaders').innerHTML = `<tr>${headers.map(header => `<th>${escapeHtml(header)}</th>`).join('')}</tr>`;
                        document.getElementById('accountingReportRows').innerHTML = report.rows.length
                            ? report.rows.map(row => `<tr>${row.map((value, index) => `<td class="${typeof value === 'number' ? 'text-end' : ''}">${formatCell(value, headers[index] || '')}</td>`).join('')}</tr>`).join('')
                            : `<tr><td class="text-center muted" colspan="${headers.length || 1}">No entries for this report and date range</td></tr>`;
                        const totals = Object.entries(report.totals || {});
                        document.getElementById('accountingReportTotals').innerHTML = totals.length
                            ? `<tr><th colspan="${headers.length}">${totals.map(([key, value]) => `${escapeHtml(key)}: ${formatCell(Number(value), key)}`).join(' | ')}</th></tr>`
                            : '';
                        resultPanel.classList.remove('d-none');
                        document.getElementById('exportAccountingReportExcel').onclick = async () => {
                            const filename = report.title.toLowerCase().replace(/[^a-z0-9]+/g, '-') || 'accounting-report';
                            try {
                                const visibleRows = Array.from(document.getElementById('accountingReportRows').rows);
                                const filteredRows = report.rows.filter((_, index) => visibleRows[index] && !visibleRows[index].hidden);
                                await exportExcel([headers, ...filteredRows], report.title, `${filename}.xlsx`);
                            } catch (error) {
                                message.innerHTML = `<div class="alert alert-danger">${escapeHtml(error.message)}</div>`;
                            }
                        };
                        document.getElementById('exportAccountingReportPdf').onclick = async () => {
                            try {
                                const { jsPDF } = window.jspdf;
                                const pdf = new jsPDF({ orientation: headers.length > 5 ? 'landscape' : 'portrait' });
                                const logoOffset = await addBrandLogoToPdf(pdf);
                                pdf.text(report.title, 14, logoOffset ? 42 : 15);
                                const visibleRows = Array.from(document.getElementById('accountingReportRows').rows);
                                const filteredRows = report.rows.filter((_, index) => visibleRows[index] && !visibleRows[index].hidden);
                                pdf.autoTable({ head: [headers], body: filteredRows, startY: logoOffset ? 48 : 22 });
                                const filename = report.title.toLowerCase().replace(/[^a-z0-9]+/g, '-') || 'accounting-report';
                                pdf.save(`${filename}.pdf`);
                            } catch (error) {
                                message.innerHTML = `<div class="alert alert-danger">${escapeHtml(error.message)}</div>`;
                            }
                        };
                    } catch (error) {
                        resultPanel.classList.add('d-none');
                        message.innerHTML = `<div class="alert alert-danger">${escapeHtml(error.message)}</div>`;
                    } finally {
                        reportButton.disabled = false;
                    }
                };
                reportType.addEventListener('change', () => accountFilter.classList.toggle('d-none', reportType.value !== 'general_ledger'));
                reportButton.addEventListener('click', runReport);
                accountFilter.classList.toggle('d-none', reportType.value !== 'general_ledger');
                await runReport();
            } catch (error) {
                document.getElementById('view').innerHTML = `<div class="card"><h3>Reports unavailable</h3><p class="muted">${error.message}</p></div>`;
            }
        }

        async function renderEmployees(notice = '') {
            try {
                const employees = await api('employees');
                const totalSalary = employees.reduce((total, employee) => total + Number(employee.salary || 0), 0);
                const employeeModules = modules.filter(module =>
                    !['admin', 'users', 'employees'].includes(module) &&
                    (state.user.role === 'admin' || state.user.permissions.includes(module))
                );
                const moduleLabels = {
                    dashboard: 'Dashboard', pos: 'Point of Sale', purchases: 'Purchases', inventory: 'Inventory', categories: 'Categories', ai_analytics: 'AI Prompt Analytics',
                    suppliers: 'Suppliers', customers: 'Customers', receivables: 'Accounts Receivable',
                    payables: 'Accounts Payable', expenses: 'Expenses', accounting: 'Accounting',
                    statements: 'Financial Statements', ledgers: 'Ledgers', reports: 'Reports', stock: 'Stock Movements'
                };
                document.getElementById('view').innerHTML = `
                    <div class="cards">
                        <div class="card employee-stat-card"><div class="d-flex align-items-start justify-content-between"><div><div class="muted">Employees</div><div class="metric">${employees.length}</div></div><span class="employee-stat-icon"><i class="bi bi-people" aria-hidden="true"></i></span></div></div>
                        <div class="card employee-stat-card"><div class="d-flex align-items-start justify-content-between"><div><div class="muted">Monthly Payroll</div><div class="metric">${money(totalSalary)}</div></div><span class="employee-stat-icon"><i class="bi bi-wallet2" aria-hidden="true"></i></span></div></div>
                        <div class="card employee-stat-card"><div class="d-flex align-items-start justify-content-between"><div><div class="muted">Average Salary</div><div class="metric">${money(employees.length ? totalSalary / employees.length : 0)}</div></div><span class="employee-stat-icon"><i class="bi bi-graph-up-arrow" aria-hidden="true"></i></span></div></div>
                    </div>
                    ${notice ? `<div class="alert alert-success" role="status">${escapeHtml(notice)}</div>` : ''}
                    <div class="card">
                        <div class="mb-4">
                            <h3 class="mb-1">Add Employee</h3>
                            <p class="muted mb-0">Add employee details and choose which areas they can access.</p>
                        </div>
                        <form id="employeeForm" class="form-grid" data-no-popup="true">
                            <input type="hidden" name="id">
                            <label class="form-label mb-0">Name<input class="form-control" name="name" maxlength="150" autocomplete="name" required></label>
                            <label class="form-label mb-0">Role<input class="form-control" name="role" maxlength="80" required></label>
                            <label class="form-label mb-0">Monthly salary<input class="form-control" type="number" min="0" step="0.01" name="salary" required></label>
                            <div class="col-12 employee-form-section">
                                <h4 class="h6 mb-2"><i class="bi bi-person-lock me-2" aria-hidden="true"></i>Employee login</h4>
                                <p class="muted mb-3">Set an email and initial password. Share these credentials with the employee. They can access only the authorities selected below.</p>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label mb-0">Email<input class="form-control" id="employeeEmail" type="email" name="email" autocomplete="username"></label>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label mb-0">Password<input class="form-control" id="employeePassword" type="password" name="password" minlength="12" autocomplete="new-password"><small class="muted fw-normal">Use at least 12 characters. Leave blank when editing to keep the current password.</small></label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 employee-form-section">
                                <h4 class="h6 mb-2"><i class="bi bi-shield-check me-2" aria-hidden="true"></i>Employee authorities</h4>
                                <p class="muted mb-3">Select the modules this employee is allowed to use.</p>
                                <div class="authority-grid" id="employeeAuthorities">
                                    ${employeeModules.map((module, index) => `
                                        <label class="form-check employee-permission">
                                            <input class="form-check-input" type="checkbox" name="permissions[]" value="${module}" ${index === 0 ? 'checked' : ''}>
                                            <span class="form-check-label">${moduleLabels[module]}</span>
                                        </label>
                                    `).join('') || '<p class="text-danger mb-0">No authorities are available to grant. Ask the administrator to update your account.</p>'}
                                </div>
                                <small class="muted d-block mt-3">You can grant only authorities assigned to your shopkeeper account.</small>
                            </div>
                            <div class="col-12 d-flex flex-wrap gap-2 align-items-center">
                                <button class="btn btn-primary" type="submit">Create Employee &amp; Login</button>
                                <button class="btn btn-outline-secondary" id="cancelEmployeeEdit" type="button" hidden>Cancel edit</button>
                            </div>
                            <p id="employeeError" class="text-danger mb-0" role="alert"></p>
                        </form>
                    </div>
                    <div class="card">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                            <div>
                                <h3 class="mb-1">Employee Directory</h3>
                                <p class="muted mb-0">View and manage employees for this shop.</p>
                            </div>
                            <div class="input-group employee-search" role="search">
                                <span class="input-group-text bg-white"><i class="bi bi-search" aria-hidden="true"></i></span>
                                <input class="form-control" id="employeeSearch" type="search" placeholder="Search name or role" aria-label="Search employees">
                                <button class="btn" id="clearEmployeeSearch" type="button" aria-label="Clear employee search" title="Clear search"><i class="bi bi-x-lg" aria-hidden="true"></i></button>
                            </div>
                        </div>
                        <div class="table-responsive employee-directory-scroll">
                            <table class="table table-hover align-middle employee-table">
                                <thead class="table-light"><tr><th>Name</th><th>Role</th><th>Monthly Salary</th><th>Login</th><th>Authorities</th><th>Actions</th></tr></thead>
                                <tbody id="employeeRows">${employees.map(employee => `
                                    <tr data-employee-name="${escapeHtml(employee.name).toLowerCase()}" data-employee-role="${escapeHtml(employee.role).toLowerCase()}">
                                        <td class="fw-semibold">${escapeHtml(employee.name)}</td>
                                        <td><span class="badge rounded-pill text-bg-light border">${escapeHtml(employee.role)}</span></td>
                                        <td class="fw-semibold">${money(employee.salary)}</td>
                                        <td>${employee.account_id ? escapeHtml(employee.email) : '<span class="muted">No login</span>'}</td>
                                        <td>${employee.account_id ? employee.permissions.map(permission => `<span class="badge rounded-pill text-bg-light border me-1 mb-1">${escapeHtml(moduleLabels[permission] || permission)}</span>`).join('') : '<span class="muted">-</span>'}</td>
                                        <td class="text-nowrap">
                                            <button class="btn btn-outline-primary btn-sm" type="button" data-employee-edit="${Number(employee.id)}"><i class="bi bi-pencil me-1" aria-hidden="true"></i>Edit</button>
                                            <button class="btn btn-outline-danger btn-sm" type="button" data-employee-delete="${Number(employee.id)}"><i class="bi bi-trash me-1" aria-hidden="true"></i>Delete</button>
                                        </td>
                                    </tr>
                                `).join('') || '<tr><td colspan="6" class="text-center muted py-4">No employees added yet</td></tr>'}</tbody>
                            </table>
                        </div>
                        <p id="employeeNoResults" class="muted mt-3 mb-0" hidden>No employees match your search.</p>
                    </div>
                `;

                const form = document.getElementById('employeeForm');
                const cancelButton = document.getElementById('cancelEmployeeEdit');
                const setEditing = (employee = null) => {
                    form.elements.namedItem('id').value = employee ? employee.id : '';
                    form.elements.namedItem('name').value = employee ? employee.name : '';
                    form.elements.namedItem('role').value = employee ? employee.role : '';
                    form.elements.namedItem('salary').value = employee ? employee.salary : '';
                    form.elements.namedItem('email').value = employee?.email || '';
                    form.elements.namedItem('password').value = '';
                    form.elements.namedItem('email').required = !employee || Boolean(employee.account_id);
                    form.elements.namedItem('password').required = !employee;
                    form.querySelectorAll('input[name="permissions[]"]').forEach((input, index) => {
                        input.checked = employee
                            ? employee.permissions.includes(input.value)
                            : index === 0;
                    });
                    form.closest('.card').querySelector('h3').textContent = employee ? 'Edit Employee' : 'Add Employee';
                    form.querySelector('[type="submit"]').textContent = employee ? 'Update Employee' : 'Create Employee & Login';
                    cancelButton.hidden = !employee;
                };

                form.addEventListener('submit', async (event) => {
                    event.preventDefault();
                    const formData = new FormData(form);
                    const payload = Object.fromEntries(formData.entries());
                    payload.permissions = formData.getAll('permissions[]');
                    delete payload['permissions[]'];
                    payload.shop_id = state.shopId;
                    const errorBox = document.getElementById('employeeError');
                    errorBox.textContent = '';
                    if (!payload.permissions.length && (payload.email || !payload.id)) {
                        errorBox.textContent = 'Select at least one employee authority.';
                        return;
                    }
                    try {
                        await api('employee', 'POST', payload);
                        await renderEmployees(payload.id
                            ? 'Employee and login details saved.'
                            : `Login created for ${payload.email}. Share the password you entered with the employee.`);
                    } catch (error) {
                        errorBox.textContent = error.message;
                    }
                });

                cancelButton.addEventListener('click', () => setEditing());
                const employeeSearch = document.getElementById('employeeSearch');
                const filterEmployees = () => {
                    const query = employeeSearch.value.trim().toLowerCase();
                    const rows = [...document.querySelectorAll('#employeeRows tr[data-employee-name]')];
                    let visible = 0;
                    rows.forEach(row => {
                        const matches = row.dataset.employeeName.includes(query) || row.dataset.employeeRole.includes(query);
                        row.hidden = !matches;
                        if (matches) visible += 1;
                    });
                    document.getElementById('employeeNoResults').hidden = visible > 0 || employees.length === 0;
                };
                employeeSearch.addEventListener('input', filterEmployees);
                document.getElementById('clearEmployeeSearch').addEventListener('click', () => {
                    employeeSearch.value = '';
                    filterEmployees();
                    employeeSearch.focus();
                });
                document.querySelectorAll('[data-employee-edit]').forEach((button) => {
                    button.addEventListener('click', () => {
                        const employee = employees.find(item => Number(item.id) === Number(button.dataset.employeeEdit));
                        if (employee) {
                            setEditing(employee);
                            form.elements.name.focus();
                            document.getElementById('view').scrollIntoView({ behavior: 'smooth', block: 'start' });
                        }
                    });
                });
                document.querySelectorAll('[data-employee-delete]').forEach((button) => {
                    button.addEventListener('click', async () => {
                        const employee = employees.find(item => Number(item.id) === Number(button.dataset.employeeDelete));
                        if (!employee || !confirm(`Delete ${employee.name}? This cannot be undone.`)) return;
                        try {
                            await api('employee_delete', 'POST', { id: Number(employee.id), shop_id: state.shopId });
                            await renderEmployees();
                        } catch (error) {
                            document.getElementById('employeeError').textContent = error.message;
                        }
                    });
                });
            } catch (error) {
                document.getElementById('view').innerHTML = `<div class="card"><h3>Employees unavailable</h3><p class="muted">${escapeHtml(error.message)}</p></div>`;
            }
        }

        async function renderStock() {
            try {
                const [movements, products] = await Promise.all([api('stock_movements'), api('products')]);
                document.getElementById('view').innerHTML = `
                    <div class="card">
                        <h3>Adjust Stock</h3>
                        <p class="muted">Quantity adjustments update inventory value and post the difference to the inventory adjustment account.</p>
                        <form id="stockAdjustmentForm" class="form-grid">
                            <label>Product<select class="form-select" name="product_id" required><option value="">Select product</option>${products.map(product => `<option value="${Number(product.id)}">${escapeHtml(product.name)} (on hand: ${Number(product.qty)})</option>`).join('')}</select></label>
                            <label>New quantity<input class="form-control" type="number" min="0" step="1" name="qty" required></label>
                            <div class="d-flex align-items-end"><button class="btn btn-primary" type="submit">Save adjustment</button></div>
                        </form>
                    </div>
                    <div class="card">
                        <h3>Stock Movement Log</h3>
                        <table>
                            <thead><tr><th>Date</th><th>Product</th><th>Type</th><th>Qty</th><th>Note</th></tr></thead>
                            <tbody>${movements.map(item => `<tr><td>${escapeHtml(item.created_at)}</td><td>${escapeHtml(item.product_name)}</td><td>${escapeHtml(item.movement_type)}</td><td>${Number(item.qty)}</td><td>${escapeHtml(item.note || '-')}</td></tr>`).join('') || '<tr><td colspan="5" class="text-center muted">No stock movements yet</td></tr>'}</tbody>
                        </table>
                    </div>
                `;
                document.getElementById('stockAdjustmentForm').addEventListener('submit', async (event) => {
                    event.preventDefault();
                    const payload = Object.fromEntries(new FormData(event.currentTarget).entries());
                    payload.shop_id = state.shopId;
                    await api('stock_adjustment', 'POST', payload);
                    renderStock();
                });
            } catch (error) {
                document.getElementById('view').innerHTML = `<div class="card"><h3>Stock log unavailable</h3><p class="muted">${error.message}</p></div>`;
            }
        }

        async function renderAdmin() {
            try {
                const shops = await api('shops');
                document.getElementById('view').innerHTML = `
                    <div class="card">
                        <h3>New Client</h3>
                        <form id="shopForm" class="form-grid">
                            <input type="hidden" name="id">
                            <label>Name<input name="name" required></label>
                            <label>Owner<input name="owner_name" required></label>
                            <label>Phone<input name="phone"></label>
                            <label>Start time<input class="form-control" type="datetime-local" name="starts_at" required></label>
                            <label>End time<input class="form-control" type="datetime-local" name="ends_at" required></label>
                            <label class="col-12">Client logo (PNG, JPEG or WebP; up to 2 MB)<input class="form-control" id="clientLogoInput" type="file" name="logo" accept="image/png,image/jpeg,image/webp"></label>
                            <div class="col-12"><img id="clientLogoPreview" class="client-logo-preview" alt="Client logo preview" hidden></div>
                            <div class="d-flex align-items-end gap-2">
                                <button class="btn btn-primary" type="submit">Register</button>
                                <button class="btn btn-outline-secondary" id="cancelShopEdit" type="button" hidden>Cancel</button>
                            </div>
                            <p id="shopFormMessage" class="col-12 mb-0" role="status"></p>
                        </form>
                    </div>
                    <div class="card">
                        <h3>Clients</h3>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light"><tr><th>Client</th><th>Owner</th><th>Phone</th><th>Approval</th><th>Start time</th><th>End time</th><th>Active</th><th>Actions</th></tr></thead>
                                <tbody>${shops.map(shop => `
                                    <tr>
                                        <td class="fw-semibold">${escapeHtml(shop.name)}</td>
                                        <td>${escapeHtml(shop.owner_name)}</td>
                                        <td>${escapeHtml(shop.phone || '-')}</td>
                                        <td><span class="status ${shop.status === 'Approved' ? '' : 'danger'}">${escapeHtml(shop.status)}</span></td>
                                        <td>${escapeHtml(shop.starts_at || '-')}</td>
                                        <td>${escapeHtml(shop.ends_at || '-')}</td>
                                        <td><span class="badge rounded-pill ${Number(shop.is_active) ? 'text-bg-success' : 'text-bg-secondary'}">${Number(shop.is_active) ? 'Active' : Number(shop.is_expired) ? 'Expired' : Number(shop.is_scheduled) ? 'Scheduled' : 'Inactive'}</span></td>
                                        <td class="text-nowrap">
                                            <button class="btn btn-outline-primary btn-sm" type="button" data-shop-edit="${Number(shop.id)}"><i class="bi bi-pencil me-1" aria-hidden="true"></i>Edit</button>
                                            ${shop.status !== 'Approved' ? `<button class="btn btn-outline-success btn-sm" type="button" data-shop-approve="${Number(shop.id)}">Approve</button>` : ''}
                                            ${shop.status !== 'Rejected' ? `<button class="btn btn-outline-secondary btn-sm" type="button" data-shop-reject="${Number(shop.id)}">Reject</button>` : ''}
                                            ${Number(shop.is_expired) ? '<span class="small text-muted">Extend dates to reactivate</span>' : `<button class="btn ${Number(shop.manual_is_active) ? 'btn-outline-danger' : 'btn-outline-success'} btn-sm" type="button" data-shop-active="${Number(shop.id)}" data-active-state="${Number(shop.manual_is_active) ? 0 : 1}">${Number(shop.manual_is_active) ? 'Deactivate' : 'Activate'}</button>`}
                                        </td>
                                    </tr>
                                `).join('') || '<tr><td colspan="8" class="text-center muted py-4">No clients registered yet</td></tr>'}</tbody>
                            </table>
                        </div>
                        <p class="muted small mb-0">Client access starts and ends at the selected local times. At the end time, access is automatically blocked; extending the end time restores access if the client was not manually deactivated. All client records are kept.</p>
                    </div>
                `;

                const shopForm = document.getElementById('shopForm');
                const cancelShopEdit = document.getElementById('cancelShopEdit');
                const clientLogoInput = document.getElementById('clientLogoInput');
                const clientLogoPreview = document.getElementById('clientLogoPreview');
                let clientLogoPreviewUrl = '';
                const setClientLogoPreview = (url = '') => {
                    if (clientLogoPreviewUrl.startsWith('blob:')) URL.revokeObjectURL(clientLogoPreviewUrl);
                    clientLogoPreviewUrl = url;
                    clientLogoPreview.hidden = !url;
                    if (url) clientLogoPreview.src = url;
                    else clientLogoPreview.removeAttribute('src');
                };
                clientLogoInput.addEventListener('change', () => {
                    const file = clientLogoInput.files?.[0];
                    if (!file) {
                        setClientLogoPreview();
                        return;
                    }
                    const message = document.getElementById('shopFormMessage');
                    if (!['image/png', 'image/jpeg', 'image/webp'].includes(file.type) || file.size > 2097152) {
                        message.className = 'col-12 mb-0 text-danger';
                        message.textContent = 'Choose a PNG, JPEG or WebP image smaller than 2 MB.';
                        clientLogoInput.value = '';
                        setClientLogoPreview();
                        return;
                    }
                    message.textContent = '';
                    setClientLogoPreview(URL.createObjectURL(file));
                });
                const setShopEditing = (shop = null) => {
                    shopForm.elements.id.value = shop ? shop.id : '';
                    shopForm.elements.name.value = shop ? shop.name : '';
                    shopForm.elements.owner_name.value = shop ? shop.owner_name : '';
                    shopForm.elements.phone.value = shop ? shop.phone || '' : '';
                    const localDateTimeValue = value => String(value || '').replace(' ', 'T').slice(0, 16);
                    shopForm.elements.starts_at.value = shop
                        ? localDateTimeValue(shop.starts_at)
                        : new Date(Date.now() - new Date().getTimezoneOffset() * 60000).toISOString().slice(0, 16);
                    shopForm.elements.ends_at.value = shop ? localDateTimeValue(shop.ends_at) : '';
                    clientLogoInput.value = '';
                    setClientLogoPreview(shop && Number(shop.has_logo) ? `shop_logo.php?id=${encodeURIComponent(shop.id)}` : '');
                    shopForm.querySelector('[type="submit"]').textContent = shop ? 'Save Client' : 'Register';
                    const formHeading = shopForm.closest('.module-form-modal')?.querySelector('.modal-title')
                        || shopForm.closest('.card')?.querySelector('h3');
                    if (formHeading) formHeading.textContent = shop ? 'Edit Client' : 'New Client';
                    cancelShopEdit.hidden = !shop;
                };
                shopForm.addEventListener('submit', async (event) => {
                    event.preventDefault();
                    const payload = new FormData(shopForm);
                    const action = payload.get('id') ? 'shop_update' : 'shop';
                    const message = document.getElementById('shopFormMessage');
                    const logoFile = clientLogoInput.files?.[0];
                    if (action === 'shop_update') payload.set('id', shopForm.elements.id.value);
                    else payload.delete('id');
                    if (action === 'shop') payload.set('status', 'Pending');
                    message.className = 'col-12 mb-0';
                    message.textContent = '';
                    try {
                        if (logoFile) {
                            if (!['image/png', 'image/jpeg', 'image/webp'].includes(logoFile.type) || logoFile.size > 2097152) {
                                throw new Error('Choose a PNG, JPEG or WebP image smaller than 2 MB.');
                            }
                        }
                        await api(action, 'POST', payload);
                        await renderAdmin();
                    } catch (error) {
                        message.classList.add('text-danger');
                        message.textContent = error.message;
                    }
                });

                cancelShopEdit.addEventListener('click', () => setShopEditing());
                document.querySelectorAll('[data-shop-edit]').forEach(button => {
                    button.addEventListener('click', () => {
                        const shop = shops.find(item => Number(item.id) === Number(button.dataset.shopEdit));
                        if (!shop) return;
                        setShopEditing(shop);
                        const formModal = shopForm.closest('.module-form-modal');
                        if (formModal) {
                            formModal.addEventListener('shown.bs.modal', () => shopForm.elements.name.focus(), { once: true });
                            bootstrap.Modal.getOrCreateInstance(formModal).show();
                        } else {
                            shopForm.elements.name.focus();
                            shopForm.closest('.card')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
                        }
                    });
                });

                document.querySelectorAll('[data-shop-approve], [data-shop-reject]').forEach(button => {
                    button.addEventListener('click', async () => {
                        const approved = button.hasAttribute('data-shop-approve');
                        const id = Number(button.dataset.shopApprove || button.dataset.shopReject);
                        try {
                            await api('shop_status', 'POST', { id, status: approved ? 'Approved' : 'Rejected' });
                            await renderAdmin();
                        } catch (error) {
                            document.getElementById('shopFormMessage').textContent = error.message;
                        }
                    });
                });

                document.querySelectorAll('[data-shop-active]').forEach(button => {
                    button.addEventListener('click', async () => {
                        const isActive = Number(button.dataset.activeState) === 1;
                        const shop = shops.find(item => Number(item.id) === Number(button.dataset.shopActive));
                        if (!shop || (!isActive && !confirm(`Deactivate ${shop.name}? Users will lose access, but all client data will be kept.`))) return;
                        try {
                            await api('shop_active', 'POST', { id: Number(shop.id), is_active: isActive });
                            await renderAdmin();
                        } catch (error) {
                            document.getElementById('shopFormMessage').textContent = error.message;
                        }
                    });
                });
            } catch (error) {
                document.getElementById('view').innerHTML = `<div class="card"><h3>Clients unavailable</h3><p class="muted">${error.message}</p></div>`;
            }
        }

        async function renderUsers() {
            try {
                const [users, shops] = await Promise.all([api('users'), api('shops')]);
                const authorityModules = modules.filter(name => !['users', 'admin'].includes(name));
                const labels = {
                    dashboard: 'Dashboard', pos: 'Point of Sale', ecommerce: 'Online Orders', purchases: 'Purchases', inventory: 'Inventory', categories: 'Categories', ai_analytics: 'AI Prompt Analytics',
                    suppliers: 'Suppliers', customers: 'Customers', receivables: 'Accounts Receivable',
                    payables: 'Accounts Payable', expenses: 'Expenses', accounting: 'Accounting',
                    statements: 'Financial Statements', ledgers: 'Ledgers', reports: 'Reports',
                    employees: 'Employees', stock: 'Stock Movements'
                };

                document.getElementById('view').innerHTML = `
                    <div class="card">
                        <h3>Create Shopkeeper &amp; Grant Authorities</h3>
                        <form id="userForm" class="form-grid">
                            <input type="hidden" name="user_id" value="">
                            <label>Name<input name="name" required></label>
                            <label>Email<input type="email" name="email" required></label>
                            <label>Shop
                                <select name="shop_id" required>
                                    ${shops.map(shop => `<option value="${shop.id}">${escapeHtml(shop.name)}</option>`).join('')}
                                </select>
                            </label>
                            <label>Password<input id="shopkeeperPassword" name="password" type="password" minlength="12" autocomplete="new-password" required><small class="muted">At least 12 characters. Leave blank when editing to keep the current password.</small></label>
                            <label>Account status
                                <select name="is_active"><option value="1">Active</option><option value="0">Disabled</option></select>
                            </label>
                            <div class="col-12">
                                <h4 class="h6 mb-2">Allowed modules</h4>
                                <div class="authority-grid">
                                    ${authorityModules.map(module => `
                                        <label class="form-check">
                                            <input class="form-check-input" type="checkbox" name="permissions[]" value="${module}" ${module === 'dashboard' ? 'checked' : ''}>
                                            <span class="form-check-label">${labels[module]}</span>
                                        </label>
                                    `).join('')}
                                </div>
                            </div>
                            <div class="col-12"><button class="btn btn-primary" type="submit">Save Shopkeeper</button></div>
                        </form>
                    </div>
                    <div class="card">
                        <h3>Shopkeeper Accounts</h3>
                        <div class="table-responsive"><table>
                            <thead><tr><th>Name</th><th>Email</th><th>Shop</th><th>Authorities</th><th>Status</th><th></th></tr></thead>
                            <tbody>${users.length ? users.map(user => `
                                <tr>
                                    <td>${escapeHtml(user.name)}</td>
                                    <td>${escapeHtml(user.email)}</td>
                                    <td>${escapeHtml(user.shop_name)}</td>
                                    <td>${user.permissions.map(permission => escapeHtml(labels[permission] || permission)).join(', ')}</td>
                                    <td><span class="status ${user.is_active ? '' : 'danger'}">${user.is_active ? 'Active' : 'Disabled'}</span></td>
                                    <td><button class="btn btn-outline-secondary btn-sm" type="button" data-edit-user="${user.id}"><i class="bi bi-pencil" aria-hidden="true"></i> Edit</button></td>
                                </tr>
                            `).join('') : '<tr><td colspan="6">No shopkeeper accounts yet</td></tr>'}</tbody>
                        </table></div>
                    </div>
                `;

                const form = document.getElementById('userForm');
                form.addEventListener('submit', async (event) => {
                    event.preventDefault();
                    const formData = new FormData(form);
                    const payload = Object.fromEntries(formData.entries());
                    payload.permissions = formData.getAll('permissions[]');
                    delete payload['permissions[]'];
                    if (!payload.user_id) delete payload.user_id;
                    try {
                        await api('user_save', 'POST', payload);
                        renderUsers();
                    } catch (error) {
                        alert(error.message);
                    }
                });

                document.querySelectorAll('[data-edit-user]').forEach((editButton) => {
                    editButton.addEventListener('click', () => {
                        const user = users.find(item => Number(item.id) === Number(editButton.dataset.editUser));
                        if (!user) return;
                        form.elements.user_id.value = user.id;
                        form.elements.name.value = user.name;
                        form.elements.email.value = user.email;
                        form.elements.shop_id.value = user.shop_id;
                        form.elements.is_active.value = user.is_active ? '1' : '0';
                        form.elements.password.value = '';
                        form.elements.password.required = false;
                        form.querySelectorAll('input[name="permissions[]"]').forEach((input) => {
                            input.checked = user.permissions.includes(input.value);
                        });
                        form.querySelector('button[type="submit"]').textContent = 'Update Shopkeeper';
                        bootstrap.Modal.getOrCreateInstance(form.closest('.module-form-modal')).show();
                    });
                });
            } catch (error) {
                document.getElementById('view').innerHTML = `<div class="card"><h3>User management unavailable</h3><p class="muted">${escapeHtml(error.message)}</p></div>`;
            }
        }

        async function renderOnlineOrders() {
            try {
                const formatDateInput = date => {
                    const localDate = new Date(date.getTime() - date.getTimezoneOffset() * 60000);
                    return localDate.toISOString().slice(0, 10);
                };
                const endDate = formatDateInput(new Date());
                const startDate = new Date();
                startDate.setDate(startDate.getDate() - 29);
                const startDateValue = formatDateInput(startDate);
                let orders = [];
                let orderStatusFilter = 'all';
                let orderSearchFilter = '';
                let orderFilterRequest = 0;
                let orderSearchTimer = null;
                const [initialOrders, storeSettings, coupons, initialDashboard] = await Promise.all([
                    api('online_orders', 'GET', { start_date: startDateValue, end_date: endDate }),
                    api('storefront_settings'),
                    api('store_coupons'),
                    api('ecommerce_dashboard', 'GET', { start_date: startDateValue, end_date: endDate }),
                ]);
                orders = initialOrders;
                const storeUrl = new URL('store.php', window.location.href);
                storeUrl.searchParams.set('shop', String(state.shopId));
                const statusLabels = {
                    pending: 'Awaiting confirmation',
                    confirmed: 'Confirmed',
                    preparing: 'Preparing',
                    ready: 'Ready',
                    out_for_delivery: 'Out for delivery',
                    completed: 'Completed',
                    cancelled: 'Cancelled',
                };
                const allowedNext = {
                    pending: ['confirmed', 'cancelled'],
                    confirmed: ['preparing', 'cancelled'],
                    preparing: ['ready', 'cancelled'],
                    ready: ['out_for_delivery', 'completed', 'cancelled'],
                    out_for_delivery: ['completed', 'cancelled'],
                    completed: [],
                    cancelled: [],
                };
                const statusOptions = (order, value) => {
                    const nextStatuses = (allowedNext[order.status] || []).filter(status =>
                        status !== 'out_for_delivery' || order.fulfillment_method === 'delivery'
                    );
                    return [order.status, ...nextStatuses]
                    .map(status => `<option value="${status}" ${status === value ? 'selected' : ''}>${escapeHtml(statusLabels[status] || status)}</option>`)
                    .join('');
                };
                const renderDashboard = dashboard => {
                    const summary = dashboard.summary;
                    const chartValues = dashboard.daily.map(day => Number(day.completed_order_value || 0));
                    const maxValue = Math.max(1, ...chartValues);
                    const chartPoints = dashboard.daily.map((day, index) => {
                        const x = dashboard.daily.length > 1 ? 24 + index * 672 / (dashboard.daily.length - 1) : 360;
                        const y = 164 - Number(day.completed_order_value || 0) / maxValue * 132;
                        return { x, y, day };
                    });
                    const linePoints = chartPoints.map(point => `${point.x.toFixed(1)},${point.y.toFixed(1)}`).join(' ');
                    const areaPath = chartPoints.length
                        ? `M ${chartPoints[0].x.toFixed(1)} 164 L ${chartPoints.map(point => `${point.x.toFixed(1)} ${point.y.toFixed(1)}`).join(' L ')} L ${chartPoints[chartPoints.length - 1].x.toFixed(1)} 164 Z`
                        : '';
                    const bestSellerMax = Math.max(1, ...dashboard.best_sellers.map(item => Number(item.units_sold || 0)));
                    const statusStyles = {
                        pending: 'text-bg-warning',
                        confirmed: 'text-bg-primary',
                        preparing: 'text-bg-info',
                        ready: 'text-bg-info',
                        out_for_delivery: 'text-bg-info',
                        completed: 'text-bg-success',
                        cancelled: 'text-bg-danger',
                    };
                    const canOpenModule = module => state.user?.role === 'admin' || state.user?.permissions?.includes(module);
                    document.getElementById('ecommerceDashboardContent').innerHTML = `
                        <div class="ecommerce-kpi-grid" aria-label="Online order totals">
                            <div class="ecommerce-kpi" style="--ecommerce-kpi-color:#147d70"><div class="ecommerce-kpi-label"><i class="bi bi-bag" aria-hidden="true"></i>Total online orders</div><div class="ecommerce-kpi-value">${Number(summary.total_orders).toLocaleString('en-US')}</div></div>
                            <div class="ecommerce-kpi" style="--ecommerce-kpi-color:#b7791f"><div class="ecommerce-kpi-label"><i class="bi bi-hourglass-split" aria-hidden="true"></i>Pending orders</div><div class="ecommerce-kpi-value">${Number(summary.pending_orders).toLocaleString('en-US')}</div></div>
                            <div class="ecommerce-kpi" style="--ecommerce-kpi-color:#3569b0"><div class="ecommerce-kpi-label"><i class="bi bi-check2-circle" aria-hidden="true"></i>Confirmed orders</div><div class="ecommerce-kpi-value">${Number(summary.confirmed_orders).toLocaleString('en-US')}</div></div>
                            <div class="ecommerce-kpi" style="--ecommerce-kpi-color:#25805b"><div class="ecommerce-kpi-label"><i class="bi bi-box-seam" aria-hidden="true"></i>Completed orders</div><div class="ecommerce-kpi-value">${Number(summary.completed_orders).toLocaleString('en-US')}</div></div>
                            <div class="ecommerce-kpi" style="--ecommerce-kpi-color:#b64e4e"><div class="ecommerce-kpi-label"><i class="bi bi-x-circle" aria-hidden="true"></i>Cancelled orders</div><div class="ecommerce-kpi-value">${Number(summary.cancelled_orders).toLocaleString('en-US')}</div></div>
                        </div>
                        <div class="ecommerce-dashboard-panels">
                            <section class="ecommerce-dashboard-panel" aria-labelledby="ecommerceSalesTitle">
                                <div class="ecommerce-panel-heading">
                                    <div><h4 id="ecommerceSalesTitle">Online sales summary</h4><p>Completed order value during this date range</p></div>
                                    <i class="bi bi-graph-up-arrow text-success fs-5" aria-hidden="true"></i>
                                </div>
                                <div class="ecommerce-sales-value">${money(summary.completed_order_value)}</div>
                                <div class="ecommerce-sales-meta"><span>${Number(summary.completed_orders).toLocaleString('en-US')} completed orders</span><span>${money(summary.average_completed_order_value)} average order value</span></div>
                                ${chartValues.some(value => value > 0) ? `
                                    <svg class="ecommerce-chart mt-3" viewBox="0 0 720 190" role="img" aria-label="Completed online order value by day">
                                        <line class="ecommerce-chart-grid" x1="20" y1="32" x2="700" y2="32"></line>
                                        <line class="ecommerce-chart-grid" x1="20" y1="96" x2="700" y2="96"></line>
                                        <line class="ecommerce-chart-grid" x1="20" y1="164" x2="700" y2="164"></line>
                                        <path class="ecommerce-chart-area" d="${areaPath}"></path>
                                        <polyline class="ecommerce-chart-line" points="${linePoints}"></polyline>
                                        ${chartPoints.map(point => `<circle class="ecommerce-chart-point" cx="${point.x.toFixed(1)}" cy="${point.y.toFixed(1)}" r="3"><title>${escapeHtml(point.day.order_date)} · ${money(Number(point.day.completed_order_value))}</title></circle>`).join('')}
                                    </svg>
                                ` : '<div class="text-center muted py-4"><i class="bi bi-graph-up d-block fs-3 mb-2" aria-hidden="true"></i>No completed online orders in this date range.</div>'}
                                <div class="ecommerce-chart-labels"><span>${escapeHtml(dashboard.start_date)}</span><span>${escapeHtml(dashboard.end_date)}</span></div>
                                <small class="muted d-block mt-2">Operational order value only. Online orders do not create POS sales or accounting entries.</small>
                            </section>
                            <section class="ecommerce-dashboard-panel" aria-labelledby="ecommerceBestSellersTitle">
                                <div class="ecommerce-panel-heading"><div><h4 id="ecommerceBestSellersTitle">Best-selling products</h4><p>Units in completed online orders</p></div><i class="bi bi-trophy text-warning fs-5" aria-hidden="true"></i></div>
                                ${dashboard.best_sellers.length ? `<div class="ecommerce-bestsellers">${dashboard.best_sellers.map(item => {
                                    const percent = Math.max(4, Number(item.units_sold) / bestSellerMax * 100);
                                    return `<div class="ecommerce-bestseller"><span class="ecommerce-bestseller-name" title="${escapeHtml(item.product_name)}">${escapeHtml(item.product_name)}</span><span class="ecommerce-bestseller-value">${Number(item.units_sold).toLocaleString('en-US')} units · ${money(item.order_value)}</span><div class="ecommerce-bestseller-track" aria-hidden="true"><div class="ecommerce-bestseller-bar" style="width:${percent.toFixed(1)}%"></div></div></div>`;
                                }).join('')}</div>` : '<div class="text-center muted py-4"><i class="bi bi-box-seam d-block fs-3 mb-2" aria-hidden="true"></i>No completed product sales in this date range.</div>'}
                            </section>
                        </div>
                        <section class="ecommerce-dashboard-panel">
                            <div class="ecommerce-panel-heading"><div><h4>Recent orders</h4><p>Latest customer requests in the selected date range</p></div><a class="small" href="#onlineOrdersManagement">Manage orders</a></div>
                            <div class="table-responsive"><table class="table table-hover align-middle ecommerce-recent-table">
                                <thead><tr><th>Order</th><th>Customer</th><th>Date</th><th>Status</th><th class="text-end">Total</th></tr></thead>
                                <tbody>${dashboard.recent_orders.length ? dashboard.recent_orders.map(order => `<tr><td class="fw-semibold">${escapeHtml(order.order_code)}</td><td>${escapeHtml(order.customer_name)}<small class="d-block muted">${escapeHtml(order.customer_phone)}</small></td><td>${escapeHtml(order.created_at)}</td><td><span class="badge ${statusStyles[order.status] || 'text-bg-secondary'}">${escapeHtml(statusLabels[order.status] || order.status)}</span></td><td class="text-end fw-semibold">${money(order.total)}</td></tr>`).join('') : '<tr><td colspan="5" class="text-center muted py-4">No orders in this date range.</td></tr>'}</tbody>
                            </table></div>
                        </section>
                        <div class="ecommerce-shortcuts" aria-label="E-commerce management shortcuts">
                            ${canOpenModule('inventory') ? '<button class="btn btn-outline-primary" type="button" data-ecommerce-page="inventory"><i class="bi bi-images me-1" aria-hidden="true"></i>Products & images</button>' : ''}
                            ${canOpenModule('categories') ? '<button class="btn btn-outline-primary" type="button" data-ecommerce-page="categories"><i class="bi bi-tags me-1" aria-hidden="true"></i>Categories</button>' : ''}
                            <a class="btn btn-outline-primary" href="#storeCoupons"><i class="bi bi-percent me-1" aria-hidden="true"></i>Discounts & coupons</a>
                            <a class="btn btn-outline-primary" href="#storeSettings"><i class="bi bi-palette me-1" aria-hidden="true"></i>Storefront settings</a>
                            <a class="btn btn-outline-primary" href="#onlineOrdersManagement"><i class="bi bi-clipboard-check me-1" aria-hidden="true"></i>Order management</a>
                        </div>
                    `;
                    document.querySelectorAll('[data-ecommerce-page]').forEach(button => button.addEventListener('click', () => {
                        state.page = button.dataset.ecommercePage;
                        render();
                    }));
                    document.querySelectorAll('.ecommerce-shortcuts a[href="#storeCoupons"], .ecommerce-shortcuts a[href="#storeSettings"]').forEach(link => {
                        link.addEventListener('click', () => {
                            const details = document.querySelector(link.getAttribute('href'));
                            if (details instanceof HTMLDetailsElement) details.open = true;
                        });
                    });
                };
                const renderOrderCards = filteredOrders => {
                    document.getElementById('onlineOrderCount').textContent = `${filteredOrders.length} order${filteredOrders.length === 1 ? '' : 's'}`;
                    document.getElementById('onlineOrderList').innerHTML = filteredOrders.length ? filteredOrders.map(order => `
                        <article class="online-order-card">
                            <div class="online-order-card-header">
                                <div>
                                    <div class="online-order-code">${escapeHtml(order.order_code)} <span class="badge text-bg-light">${escapeHtml(statusLabels[order.status] || order.status)}</span></div>
                                    <div class="online-order-meta">${escapeHtml(order.created_at)} · ${Number(order.items.length)} line item${order.items.length === 1 ? '' : 's'} · ${money(order.total)}</div>
                                </div>
                                <form class="online-order-status-form" data-no-popup="true" data-online-order-status="${Number(order.id)}">
                                    <select class="form-select form-select-sm" name="status" aria-label="Update status for ${escapeHtml(order.order_code)}">${statusOptions(order, order.status)}</select>
                                    ${(allowedNext[order.status] || []).some(status => status !== 'out_for_delivery' || order.fulfillment_method === 'delivery') ? '<button class="btn btn-sm btn-primary" type="submit">Update status</button>' : '<span class="muted small">Final status</span>'}
                                </form>
                            </div>
                            <div class="online-order-content">
                                <div>
                                    <div><strong>${escapeHtml(order.customer_name)}</strong> · <a href="tel:${escapeHtml(order.customer_phone)}">${escapeHtml(order.customer_phone)}</a></div>
                                    ${order.customer_email ? `<div class="small">${escapeHtml(order.customer_email)}</div>` : ''}
                                    <div class="small muted mt-1">${order.fulfillment_method === 'pickup' ? 'Store pickup' : 'Delivery'} · ${escapeHtml(order.payment_method)}${order.payment_method === 'EVC Plus' ? ` to ${escapeHtml(order.payment_number || '')}` : ''}</div>
                                    ${order.fulfillment_method === 'delivery' ? `<div class="small mt-1">${escapeHtml(order.delivery_address || '')}</div>` : ''}
                                    ${order.customer_note ? `<div class="small muted mt-1">Note: ${escapeHtml(order.customer_note)}</div>` : ''}
                                </div>
                                <div>
                                    <strong class="small">Items</strong>
                                    <ul class="online-order-items mb-0">${order.items.map(item => `<li>${escapeHtml(item.quantity)} × ${escapeHtml(item.product_name)}${item.variant_options ? ` · ${escapeHtml(item.variant_options)}` : ''} — ${money(item.line_total)}</li>`).join('')}</ul>
                                    ${Number(order.discount_amount) ? `<div class="d-flex justify-content-between small mt-2"><span>Coupon ${escapeHtml(order.coupon_code || '')}</span><strong>−${money(order.discount_amount)}</strong></div>` : ''}
                                    <div class="d-flex justify-content-between small mt-2"><span>Subtotal + tax</span><strong>${money(order.total)}</strong></div>
                                </div>
                            </div>
                        </article>
                    `).join('') : '<div class="text-center muted py-5"><i class="bi bi-inbox fs-2 d-block mb-2" aria-hidden="true"></i>No online orders match this filter.</div>';

                    document.querySelectorAll('[data-online-order-status]').forEach(form => form.addEventListener('submit', async event => {
                        event.preventDefault();
                        const button = form.querySelector('button[type="submit"]');
                        if (!button) return;
                        button.disabled = true;
                        try {
                            await api('online_order_update', 'POST', {
                                order_id: Number(form.dataset.onlineOrderStatus),
                                status: form.elements.status.value,
                            });
                            await refreshDashboardAndOrders();
                        } catch (error) {
                            alert(error.message);
                            button.disabled = false;
                        }
                    }));
                };
                const refreshDashboardAndOrders = async () => {
                    const startDate = document.getElementById('ecommerceStartDate').value;
                    const endDate = document.getElementById('ecommerceEndDate').value;
                    const errorHost = document.getElementById('ecommerceDashboardError');
                    const button = document.getElementById('ecommerceApplyRange');
                    clearTimeout(orderSearchTimer);
                    orderStatusFilter = document.getElementById('onlineOrderFilter').value;
                    orderSearchFilter = document.getElementById('onlineOrderSearch').value.trim().toLowerCase();
                    const orderRequestId = ++orderFilterRequest;
                    if (!startDate || !endDate || startDate > endDate) {
                        errorHost.innerHTML = '<div class="alert alert-warning py-2 small" role="alert">Choose a valid start and end date.</div>';
                        return;
                    }
                    button.disabled = true;
                    errorHost.textContent = '';
                    try {
                        const [dashboard, filteredOrders] = await Promise.all([
                            api('ecommerce_dashboard', 'GET', { start_date: startDate, end_date: endDate }),
                            api('online_orders', 'GET', {
                                start_date: startDate,
                                end_date: endDate,
                                status: orderStatusFilter === 'all' ? '' : orderStatusFilter,
                                search: orderSearchFilter,
                            }),
                        ]);
                        renderDashboard(dashboard);
                        if (orderRequestId === orderFilterRequest) {
                            orders = filteredOrders;
                            renderOrderCards(orders);
                        }
                    } catch (error) {
                        errorHost.innerHTML = `<div class="alert alert-danger py-2 small" role="alert">${escapeHtml(error.message)}</div>`;
                    } finally {
                        button.disabled = false;
                    }
                };

                document.getElementById('view').innerHTML = `
                    <div class="ecommerce-dashboard">
                        <div class="ecommerce-dashboard-heading">
                            <div><h3>E-commerce dashboard</h3><p>Track customer orders and storefront performance. Completed order value is an operational summary, not a POS sale or accounting entry.</p></div>
                            <div class="ecommerce-dashboard-filters" aria-label="Dashboard date range">
                                <label>From<input class="form-control form-control-sm" id="ecommerceStartDate" type="date" value="${startDateValue}"></label>
                                <label>To<input class="form-control form-control-sm" id="ecommerceEndDate" type="date" value="${endDate}"></label>
                                <button class="btn btn-primary btn-sm" type="button" id="ecommerceApplyRange"><i class="bi bi-calendar-range me-1" aria-hidden="true"></i>Apply range</button>
                            </div>
                        </div>
                        <div id="ecommerceDashboardContent"></div>
                        <div id="ecommerceDashboardError" role="alert"></div>
                    </div>
                    <div class="card">
                        <div class="online-orders-header">
                            <div>
                                <h3 class="mb-1">Online Orders</h3>
                                <p>Share the customer storefront link below. New customer checkouts arrive here as requests for confirmation.</p>
                            </div>
                            <a class="btn btn-outline-primary btn-sm" href="${escapeHtml(storeUrl.toString())}" target="_blank" rel="noopener"><i class="bi bi-box-arrow-up-right me-1" aria-hidden="true"></i>Open storefront</a>
                        </div>
                        <div class="online-store-link"><i class="bi bi-link-45deg" aria-hidden="true"></i><code id="onlineStoreUrl">${escapeHtml(storeUrl.toString())}</code><button class="btn btn-sm btn-outline-secondary" type="button" id="copyOnlineStoreUrl"><i class="bi bi-copy me-1" aria-hidden="true"></i>Copy link</button></div>
                        <div class="alert alert-info py-2 small" role="note"><i class="bi bi-info-circle me-1" aria-hidden="true"></i>Orders are not stock reservations or completed sales. Confirm availability first, then process the sale in Point of Sale when it is fulfilled.</div>
                        <details class="mb-3" id="storeSettings">
                            <summary class="fw-semibold">Storefront design and fulfillment</summary>
                            <form id="storefrontSettingsForm" class="form-grid mt-3" data-no-popup="true">
                                <label>Hero title<input class="form-control" name="hero_title" maxlength="120" value="${escapeHtml(storeSettings.hero_title)}" required></label>
                                <label>Brand color<input class="form-control form-control-color" type="color" name="accent_color" value="${escapeHtml(storeSettings.accent_color)}" title="Storefront accent color" required></label>
                                <label class="col-12">Hero description<textarea class="form-control" name="hero_description" maxlength="500" rows="2">${escapeHtml(storeSettings.hero_description)}</textarea></label>
                                <label class="d-flex align-items-center gap-2"><input type="checkbox" name="delivery_enabled" value="1" ${Number(storeSettings.delivery_enabled) ? 'checked' : ''}>Enable delivery</label>
                                <label class="d-flex align-items-center gap-2"><input type="checkbox" name="pickup_enabled" value="1" ${Number(storeSettings.pickup_enabled) ? 'checked' : ''}>Enable pickup</label>
                                <div><button class="btn btn-primary" type="submit"><i class="bi bi-palette me-1" aria-hidden="true"></i>Save storefront</button></div>
                            </form>
                        </details>
                        <details class="mb-3" id="storeCoupons">
                            <summary class="fw-semibold">Discount coupons</summary>
                            <form id="storeCouponAdminForm" class="form-grid mt-3" data-no-popup="true">
                                <input type="hidden" name="id">
                                <label>Coupon code<input class="form-control" name="code" maxlength="40" pattern="[A-Za-z0-9_-]{3,40}" required></label>
                                <label>Discount type<select class="form-select" name="discount_type"><option value="percent">Percentage</option><option value="fixed">Fixed amount</option></select></label>
                                <label>Discount value<input class="form-control" type="number" name="discount_value" min="0.01" step="0.01" required></label>
                                <label>Maximum redemptions<input class="form-control" type="number" name="max_redemptions" min="1" step="1" placeholder="Unlimited"></label>
                                <label>Starts<input class="form-control" type="datetime-local" name="starts_at"></label>
                                <label>Ends<input class="form-control" type="datetime-local" name="ends_at"></label>
                                <label class="d-flex align-items-center gap-2"><input type="checkbox" name="is_active" value="1" checked>Active</label>
                                <div class="d-flex gap-2 align-items-end"><button class="btn btn-primary" type="submit">Save coupon</button><button class="btn btn-outline-secondary" type="button" id="cancelCouponEdit" hidden>Cancel edit</button></div>
                            </form>
                            <div class="table-responsive mt-3"><table class="table table-sm align-middle"><thead><tr><th>Code</th><th>Discount</th><th>Uses</th><th>Status</th><th>Actions</th></tr></thead><tbody>
                                ${coupons.map(coupon => `<tr><td><strong>${escapeHtml(coupon.code)}</strong></td><td>${Number(coupon.discount_value)}${coupon.discount_type === 'percent' ? '%' : ''}</td><td>${Number(coupon.redemption_count)}${coupon.max_redemptions ? ` / ${Number(coupon.max_redemptions)}` : ''}</td><td>${Number(coupon.is_active) ? 'Active' : 'Inactive'}</td><td><button class="btn btn-outline-primary btn-sm me-1" type="button" data-edit-store-coupon="${Number(coupon.id)}">Edit</button><button class="btn btn-outline-danger btn-sm" type="button" data-delete-store-coupon="${Number(coupon.id)}">Delete</button></td></tr>`).join('')}
                                ${coupons.length ? '' : '<tr><td colspan="5" class="text-center muted">No coupons created yet.</td></tr>'}
                            </tbody></table></div>
                        </details>
                        <div class="ecommerce-order-filters mb-3" id="onlineOrdersManagement">
                            <label class="visually-hidden" for="onlineOrderSearch">Search online orders</label>
                            <input class="form-control form-control-sm" id="onlineOrderSearch" type="search" placeholder="Search order, customer or phone">
                            <select class="form-select form-select-sm" id="onlineOrderFilter" aria-label="Filter online orders by status" style="width:auto;min-width:190px">
                                <option value="all">All order statuses</option>
                                ${Object.entries(statusLabels).map(([status, label]) => `<option value="${status}">${escapeHtml(label)}</option>`).join('')}
                            </select>
                            <span class="muted small" id="onlineOrderCount"></span>
                        </div>
                        <div class="online-order-list" id="onlineOrderList"></div>
                    </div>
                `;
                const updateOrderFilter = async () => {
                    orderStatusFilter = document.getElementById('onlineOrderFilter').value;
                    orderSearchFilter = document.getElementById('onlineOrderSearch').value.trim().toLowerCase();
                    const requestId = ++orderFilterRequest;
                    try {
                        const filteredOrders = await api('online_orders', 'GET', {
                            start_date: document.getElementById('ecommerceStartDate').value,
                            end_date: document.getElementById('ecommerceEndDate').value,
                            status: orderStatusFilter === 'all' ? '' : orderStatusFilter,
                            search: orderSearchFilter,
                        });
                        if (requestId === orderFilterRequest) {
                            orders = filteredOrders;
                            renderOrderCards(orders);
                        }
                    } catch (error) {
                        if (requestId === orderFilterRequest) {
                            document.getElementById('onlineOrderList').innerHTML = `<div class="alert alert-danger py-2 small" role="alert">${escapeHtml(error.message)}</div>`;
                        }
                    }
                };
                document.getElementById('onlineOrderFilter').addEventListener('change', updateOrderFilter);
                document.getElementById('onlineOrderSearch').addEventListener('input', () => {
                    clearTimeout(orderSearchTimer);
                    orderSearchTimer = setTimeout(updateOrderFilter, 250);
                });
                document.getElementById('ecommerceApplyRange').addEventListener('click', refreshDashboardAndOrders);
                renderDashboard(initialDashboard);
                document.getElementById('storefrontSettingsForm').addEventListener('submit', async event => {
                    event.preventDefault();
                    const form = event.currentTarget;
                    const values = Object.fromEntries(new FormData(form).entries());
                    values.delivery_enabled = form.elements.delivery_enabled.checked ? 1 : 0;
                    values.pickup_enabled = form.elements.pickup_enabled.checked ? 1 : 0;
                    try {
                        await api('storefront_settings', 'POST', values);
                        alert('Storefront settings saved.');
                        await renderOnlineOrders();
                    } catch (error) {
                        alert(error.message);
                    }
                });
                const couponForm = document.getElementById('storeCouponAdminForm');
                document.getElementById('cancelCouponEdit').addEventListener('click', () => {
                    couponForm.reset();
                    couponForm.elements.id.value = '';
                    couponForm.elements.is_active.checked = true;
                    document.getElementById('cancelCouponEdit').hidden = true;
                });
                couponForm.addEventListener('submit', async event => {
                    event.preventDefault();
                    const form = event.currentTarget;
                    const values = Object.fromEntries(new FormData(form).entries());
                    values.is_active = form.elements.is_active.checked ? 1 : 0;
                    try {
                        await api('store_coupon_save', 'POST', values);
                        alert('Coupon saved.');
                        await renderOnlineOrders();
                    } catch (error) {
                        alert(error.message);
                    }
                });
                document.querySelectorAll('[data-edit-store-coupon]').forEach(button => button.addEventListener('click', () => {
                    const coupon = coupons.find(item => Number(item.id) === Number(button.dataset.editStoreCoupon));
                    if (!coupon) return;
                    couponForm.elements.id.value = coupon.id;
                    couponForm.elements.code.value = coupon.code;
                    couponForm.elements.discount_type.value = coupon.discount_type;
                    couponForm.elements.discount_value.value = coupon.discount_value;
                    couponForm.elements.max_redemptions.value = coupon.max_redemptions || '';
                    couponForm.elements.starts_at.value = coupon.starts_at ? String(coupon.starts_at).replace(' ', 'T').slice(0, 16) : '';
                    couponForm.elements.ends_at.value = coupon.ends_at ? String(coupon.ends_at).replace(' ', 'T').slice(0, 16) : '';
                    couponForm.elements.is_active.checked = Number(coupon.is_active) === 1;
                    document.getElementById('cancelCouponEdit').hidden = false;
                    couponForm.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }));
                document.querySelectorAll('[data-delete-store-coupon]').forEach(button => button.addEventListener('click', async () => {
                    const coupon = coupons.find(item => Number(item.id) === Number(button.dataset.deleteStoreCoupon));
                    if (!coupon || !confirm(`Delete coupon ${coupon.code}? Existing order records will keep their coupon code and discount.`)) return;
                    try {
                        await api('store_coupon_delete', 'POST', { id: Number(coupon.id) });
                        await renderOnlineOrders();
                    } catch (error) {
                        alert(error.message);
                    }
                }));
                document.getElementById('copyOnlineStoreUrl').addEventListener('click', async event => {
                    try {
                        await navigator.clipboard.writeText(storeUrl.toString());
                        event.currentTarget.innerHTML = '<i class="bi bi-check2 me-1" aria-hidden="true"></i>Copied';
                    } catch (error) {
                        console.error('Unable to copy the online store link.', error);
                        alert('Copy is unavailable in this browser. Select and copy the storefront link.');
                    }
                });
                updateOrderFilter();
            } catch (error) {
                document.getElementById('view').innerHTML = `<div class="card"><h3>Online Orders unavailable</h3><p class="muted">${escapeHtml(error.message)}</p></div>`;
            }
        }

        async function renderAiAnalytics() {
            const view = document.getElementById('view');
            let page = 1;
            let status = '';
            let flagged = '';
            let search = '';
            const perPage = 25;

            const loadAnalytics = async () => {
                try {
                    const data = await api('ai_analytics', 'GET', {
                        shop_id: state.shopId,
                        status,
                        flagged,
                        search,
                        page,
                        per_page: perPage,
                    });
                    const summary = data.summary;
                    const successful = Number(summary.successful_queries || 0);
                    const total = Number(summary.total_queries || 0);
                    const successRate = total ? (successful / total * 100).toFixed(1) : '0.0';
                    const maxDailyQueries = Math.max(1, ...data.daily.map(day => Number(day.total_queries || 0)));
                    const logs = data.logs.map(log => `
                        <tr class="ai-query-log-row">
                            <td>${escapeHtml(log.created_at)}</td>
                            <td class="fw-semibold">${escapeHtml(log.model)}</td>
                            <td><span class="badge ${log.status === 'success' ? 'text-bg-success' : 'text-bg-danger'}">${escapeHtml(log.status)}</span>${Number(log.flagged) ? '<span class="ai-query-flag ms-2"><i class="bi bi-flag-fill me-1" aria-hidden="true"></i>Flagged</span>' : ''}</td>
                            <td>${Number(log.latency_ms).toLocaleString('en-US')} ms</td>
                            <td>${(Number(log.prompt_tokens) + Number(log.completion_tokens)).toLocaleString('en-US')}</td>
                            <td>${money(log.cost_usd)}</td>
                            <td>
                                <details class="ai-query-details">
                                    <summary>Inspect prompt and response</summary>
                                    <strong>Prompt</strong>
                                    <pre>${escapeHtml(log.prompt_text || '(empty prompt)')}</pre>
                                    <strong>Response</strong>
                                    <pre>${escapeHtml(log.output_text || (log.error_message || '(empty response)'))}</pre>
                                    ${log.error_message ? `<div class="text-danger small">Error: ${escapeHtml(log.error_message)}</div>` : ''}
                                </details>
                            </td>
                        </tr>
                    `).join('');
                    const pagination = data.pagination;
                    const pages = Math.max(1, Number(pagination.pages || 0));
                    const dailyHasData = data.daily.some(day => Number(day.total_queries) > 0);

                    view.innerHTML = `
                        <div class="alert alert-warning py-2 small" role="note">
                            <i class="bi bi-shield-exclamation me-1" aria-hidden="true"></i>
                            Full prompts and model responses are stored indefinitely. Avoid sending passwords, API keys, or other secrets in logged content.
                        </div>
                        <div class="cards ai-query-metrics mb-3">
                            <div class="card"><div class="muted">Total Queries</div><div class="metric">${total.toLocaleString('en-US')}</div><small class="muted">${Number(summary.failed_queries).toLocaleString('en-US')} failed</small></div>
                            <div class="card"><div class="muted">Success Rate</div><div class="metric">${successRate}%</div><small class="muted">${successful.toLocaleString('en-US')} successful</small></div>
                            <div class="card"><div class="muted">Average Latency</div><div class="metric">${Number(summary.average_latency_ms).toLocaleString('en-US')} ms</div><small class="muted">Across all recorded queries</small></div>
                            <div class="card"><div class="muted">Tokens Used</div><div class="metric">${Number(summary.total_tokens).toLocaleString('en-US')}</div><small class="muted">${Number(summary.flagged_queries).toLocaleString('en-US')} flagged queries</small></div>
                            <div class="card"><div class="muted">Estimated API Cost</div><div class="metric">${money(summary.total_cost_usd)}</div><small class="muted">Recorded model usage cost</small></div>
                        </div>
                        <div class="card">
                            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                                <div><h3 class="h5 mb-1">Query Volume · Last 7 Days</h3><p class="muted small mb-0">Successful queries are included in each day’s count.</p></div>
                                <button class="btn btn-outline-secondary btn-sm" type="button" id="refreshAiAnalytics"><i class="bi bi-arrow-clockwise me-1" aria-hidden="true"></i>Refresh</button>
                            </div>
                            ${dailyHasData ? `<div class="ai-query-trend" role="img" aria-label="Daily AI query volume for the last seven days">
                                ${data.daily.map(day => {
                                    const queryCount = Number(day.total_queries || 0);
                                    const height = queryCount ? Math.max(8, queryCount / maxDailyQueries * 100) : 2;
                                    return `<div class="ai-query-trend-day" title="${escapeHtml(day.query_date)}: ${queryCount} queries">
                                        <div class="ai-query-trend-track"><div class="ai-query-trend-bar" style="height:${height}%"></div></div>
                                        <strong>${queryCount.toLocaleString('en-US')}</strong>
                                        <small>${escapeHtml(String(day.query_date).slice(5))}</small>
                                    </div>`;
                                }).join('')}
                            </div>` : '<div class="text-center muted py-4"><i class="bi bi-bar-chart-line fs-3 d-block mb-2" aria-hidden="true"></i>No query activity recorded in the last seven days.</div>'}
                        </div>
                        <div class="card">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                                <div><h3 class="h5 mb-1">Real-Time Query Log</h3><p class="muted small mb-0">Latest ${Number(pagination.total).toLocaleString('en-US')} matching records.</p></div>
                                <span class="muted small">Page ${Number(pagination.page)} of ${pages}</span>
                            </div>
                            <form id="aiAnalyticsFilters" class="d-flex flex-wrap align-items-center gap-2 mb-3">
                                <input class="form-control form-control-sm" id="aiAnalyticsSearch" type="search" value="${escapeHtml(search)}" placeholder="Search model or prompt" aria-label="Search model or prompt" style="width:min(100%, 260px)">
                                <select class="form-select form-select-sm" id="aiAnalyticsStatus" aria-label="Filter by query status" style="width:auto;min-width:145px">
                                    <option value="">All statuses</option>
                                    <option value="success" ${status === 'success' ? 'selected' : ''}>Successful</option>
                                    <option value="failed" ${status === 'failed' ? 'selected' : ''}>Failed</option>
                                </select>
                                <select class="form-select form-select-sm" id="aiAnalyticsFlagged" aria-label="Filter flagged queries" style="width:auto;min-width:145px">
                                    <option value="">All queries</option>
                                    <option value="1" ${flagged === '1' ? 'selected' : ''}>Flagged</option>
                                    <option value="0" ${flagged === '0' ? 'selected' : ''}>Not flagged</option>
                                </select>
                                <button class="btn btn-primary btn-sm" type="submit"><i class="bi bi-search me-1" aria-hidden="true"></i>Search</button>
                            </form>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light"><tr><th>Date</th><th>Model</th><th>Status</th><th>Latency</th><th>Tokens</th><th>Cost</th><th>Prompt / Response</th></tr></thead>
                                    <tbody>${logs || `<tr><td colspan="7" class="text-center muted py-4">${total ? 'No query logs match these filters.' : 'No LLM query logs have been received yet. Configure your AI service to send events to the Xisaabiye API.'}</td></tr>`}</tbody>
                                </table>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <button class="btn btn-outline-secondary btn-sm" id="aiAnalyticsPrevious" type="button" ${page <= 1 ? 'disabled' : ''}>Previous</button>
                                <span class="muted small">${Number(pagination.total).toLocaleString('en-US')} records</span>
                                <button class="btn btn-outline-secondary btn-sm" id="aiAnalyticsNext" type="button" ${page >= pages ? 'disabled' : ''}>Next</button>
                            </div>
                        </div>
                    `;

                    document.getElementById('aiAnalyticsFilters').addEventListener('submit', event => {
                        event.preventDefault();
                        search = document.getElementById('aiAnalyticsSearch').value.trim();
                        status = document.getElementById('aiAnalyticsStatus').value;
                        flagged = document.getElementById('aiAnalyticsFlagged').value;
                        page = 1;
                        loadAnalytics();
                    });
                    document.getElementById('aiAnalyticsStatus').addEventListener('change', event => {
                        status = event.target.value;
                        page = 1;
                        loadAnalytics();
                    });
                    document.getElementById('aiAnalyticsFlagged').addEventListener('change', event => {
                        flagged = event.target.value;
                        page = 1;
                        loadAnalytics();
                    });
                    document.getElementById('aiAnalyticsPrevious').addEventListener('click', () => {
                        if (page > 1) {
                            page--;
                            loadAnalytics();
                        }
                    });
                    document.getElementById('aiAnalyticsNext').addEventListener('click', () => {
                        if (page < pages) {
                            page++;
                            loadAnalytics();
                        }
                    });
                    document.getElementById('refreshAiAnalytics').addEventListener('click', loadAnalytics);
                } catch (error) {
                    view.innerHTML = `<div class="card"><h3>AI Prompt Analytics unavailable</h3><p class="muted mb-0">${escapeHtml(error.message)}</p></div>`;
                }
            };

            await loadAnalytics();
        }

        async function render() {
            navHtml();
            const pageTitles = {
                dashboard: 'Dashboard',
                pos: 'Point of Sale',
                ecommerce: 'Online Orders',
                purchases: 'Purchases',
                inventory: 'Inventory',
                categories: 'Categories',
                suppliers: 'Suppliers',
                customers: 'Customers',
                receivables: 'Accounts Receivable',
                payables: 'Accounts Payable',
                expenses: 'Expenses',
                accounting: 'Accounting',
                statements: 'Financial Statements',
                ledgers: 'Ledgers',
                reports: 'Reports',
                employees: 'Employees',
                stock: 'Stock Movements',
                users: 'Shopkeepers & Authorities',
                admin: 'Clients',
                ai_analytics: 'AI Prompt Analytics',
                purchase_returns: 'Purchase Returns'
            };
            document.getElementById('title').textContent = pageTitles[state.page] || 'Dashboard';
            const shopSelect = document.getElementById('shopSelect');
            shopSelect.onchange = state.user?.role === 'admin' ? (event) => {
                state.shopId = Number(event.target.value);
                setAdminBranding();
                render();
            } : null;

            if (state.page === 'dashboard') return renderDashboard();
            if (state.page === 'pos') return renderPos();
            if (state.page === 'ecommerce') return renderOnlineOrders();
            if (state.page === 'purchases') return renderPurchases();
            if (state.page === 'purchase_returns') return renderPurchaseReturns();
            if (state.page === 'inventory') return renderInventory();
            if (state.page === 'categories') return renderCategories();
            if (state.page === 'suppliers') return renderSuppliers();
            if (state.page === 'customers') return renderCustomers();
            if (state.page === 'receivables') return renderPartyAccounts('receivables');
            if (state.page === 'payables') return renderPartyAccounts('payables');
            if (state.page === 'expenses') return renderExpenses();
            if (state.page === 'accounting') return renderAccounting();
            if (state.page === 'statements') return renderFinancialStatements();
            if (state.page === 'ledgers') return renderLedgers();
            if (state.page === 'reports') return renderReports();
            if (state.page === 'ai_analytics') return renderAiAnalytics();
            if (state.page === 'employees') return renderEmployees();
            if (state.page === 'stock') return renderStock();
            if (state.page === 'users') return renderUsers();
            if (state.page === 'admin') return renderAdmin();

            return renderDashboard();
        }

        document.getElementById('refreshBtn').addEventListener('click', async () => {
            await loadShops();
            render();
        });

        async function showAuth() {
            state.user = null;
            document.getElementById('appShell').classList.add('d-none');
            document.getElementById('authScreen').classList.remove('d-none');
            const host = document.getElementById('authFormHost');
            host.innerHTML = '<div class="text-center py-4"><div class="spinner-border text-success" role="status"><span class="visually-hidden">Loading</span></div></div>';

            try {
                const authState = await api('auth_state');
                const setupRequired = authState.setup_required;
                host.innerHTML = setupRequired ? `
                    <h2 class="h5">Create the first administrator</h2>
                    <p class="muted">This one-time setup account can create shopkeeper logins and grant their authorities.</p>
                    <form id="authForm" class="d-grid gap-3">
                        <input type="hidden" name="shop_id" value="1">
                        <label>Name<input class="form-control" name="name" autocomplete="name" required></label>
                        <label>Email<input class="form-control" name="email" type="email" autocomplete="email" required></label>
                        <label>Password<input class="form-control" name="password" type="password" minlength="12" autocomplete="new-password" required><small class="muted">Use at least 12 characters.</small></label>
                        <div id="authError" class="alert alert-danger d-none mb-0" role="alert"></div>
                        <button class="btn btn-primary" type="submit">Create Administrator</button>
                    </form>
                ` : `
                    <h2 class="h5">Sign in</h2>
                    <p class="muted">Use the account provided by your administrator.</p>
                    <form id="authForm" class="d-grid gap-3">
                        <label>Email<input class="form-control" name="email" type="email" autocomplete="username" required></label>
                        <label>Password<input class="form-control" name="password" type="password" autocomplete="current-password" required></label>
                        <div id="authError" class="alert alert-danger d-none mb-0" role="alert"></div>
                        <button class="btn btn-primary" type="submit">Sign in</button>
                    </form>
                `;

                document.getElementById('authForm').addEventListener('submit', async (event) => {
                    event.preventDefault();
                    const form = event.target;
                    const errorBox = document.getElementById('authError');
                    const submitButton = form.querySelector('button[type="submit"]');
                    submitButton.disabled = true;
                    errorBox.classList.add('d-none');
                    try {
                        const payload = Object.fromEntries(new FormData(form).entries());
                        await api(setupRequired ? 'setup_admin' : 'login', 'POST', payload);
                        await init();
                    } catch (error) {
                        errorBox.textContent = error.message;
                        errorBox.classList.remove('d-none');
                        submitButton.disabled = false;
                    }
                });
            } catch (error) {
                host.innerHTML = `<div class="alert alert-danger" role="alert">${escapeHtml(error.message)}</div>`;
            }
        }

        async function init() {
            try {
                const auth = await api('me');
                if (!auth.authenticated) {
                    await showAuth();
                    return;
                }

                state.user = auth.user;
                state.shopId = Number(auth.user.shop_id);
                setAdminBranding();
                if (state.user.role !== 'admin' && state.user.shop_is_active === false) {
                    state.page = 'dashboard';
                } else if (state.user.role !== 'admin' && state.user.permissions.length > 0 && !state.user.permissions.includes(state.page)) {
                    state.page = state.user.permissions.includes('dashboard') ? 'dashboard' : state.user.permissions[0];
                }
                document.getElementById('authScreen').classList.add('d-none');
                document.getElementById('appShell').classList.remove('d-none');
                document.getElementById('currentUserLabel').textContent = `${state.user.name} · ${state.user.shop_name}`;
                document.getElementById('shopPicker').classList.toggle('d-none', state.user.role !== 'admin');
                await loadShops();
                if (state.user.role !== 'admin' && state.user.shop_is_active === false) {
                    navHtml();
                    document.getElementById('title').textContent = 'Dashboard';
                    await renderDashboard();
                    return;
                }
                if (state.user.role !== 'admin' && state.user.permissions.length === 0) {
                    navHtml();
                    document.getElementById('title').textContent = 'No authorities assigned';
                    document.getElementById('view').innerHTML = '<div class="card"><h3>No authorities assigned</h3><p class="muted mb-0">Your access has been restricted. Contact your shopkeeper or administrator to request access.</p></div>';
                    return;
                }
                await render();
            } catch (error) {
                await showAuth();
            }
        }

        document.getElementById('logoutBtn').addEventListener('click', async () => {
            try {
                await api('logout', 'POST');
            } finally {
                state.page = 'dashboard';
                state.user = null;
                setAdminBranding();
                await showAuth();
            }
        });

        enableFormPopups();
        enableDataTableTools();
        init();
    </script>
</body>
</html>
