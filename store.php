<?php

declare(strict_types=1);

require __DIR__ . '/config.php';

$shopId = filter_input(INPUT_GET, 'shop', FILTER_VALIDATE_INT);
if (!$shopId || $shopId < 1) {
    http_response_code(404);
}
?><!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#126c68">
    <meta name="description" content="Browse products, place an order, and track it with <?php echo htmlspecialchars((string)$shopId, ENT_QUOTES, 'UTF-8'); ?> online store.">
    <title>Online Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --store-brand: #126c68; --store-brand-dark: #123f45; --store-brand-deep: #0c3034; --store-ink: #173b36; --store-muted: #71817a; --store-bg: #fff; --store-line: #e2eae5; }
        * { box-sizing: border-box; }
        body { margin: 0; background: var(--store-bg); color: var(--store-ink); font: 14px "DM Sans", sans-serif; }
        button, input, select, textarea { font: inherit; }
        .store-header { position: sticky; z-index: 20; top: 0; border-bottom: 1px solid var(--store-line); background: rgba(255,255,255,.96); backdrop-filter: blur(14px); }
        .store-header-inner { display: flex; width: min(1320px, calc(100% - 40px)); min-height: 76px; align-items: center; justify-content: space-between; gap: 18px; margin: auto; }
        .store-brand { display: flex; min-width: 0; align-items: center; gap: 12px; color: var(--store-ink); text-decoration: none; }
        .store-logo { width: 48px; height: 48px; border: 1px solid var(--store-line); border-radius: 12px; object-fit: contain; background: #fff; }
        .store-brand-icon { display: grid; width: 46px; height: 46px; flex: 0 0 auto; place-items: center; border-radius: 12px; color: #fff; background: var(--store-brand); font-size: 21px; }
        .store-brand-name { overflow: hidden; font: 700 18px "Space Grotesk", sans-serif; text-overflow: ellipsis; white-space: nowrap; }
        .store-brand-caption { color: var(--store-muted); font-size: 11px; }
        .store-header-actions { display: flex; align-items: center; gap: 10px; }
        .store-header-button { display: inline-flex; min-height: 40px; align-items: center; gap: 8px; padding: 8px 13px; border: 1px solid var(--store-line); border-radius: 10px; color: var(--store-ink); background: #fff; font-weight: 700; }
        .store-header-button:hover { border-color: var(--store-brand); color: var(--store-brand); }
        .store-header-cart { border-color: var(--store-brand); color: #fff; background: var(--store-brand); }
        .store-header-cart:hover { color: #fff; background: var(--store-brand-dark); }
        .store-hero { position: relative; overflow: hidden; padding: clamp(32px, 6vw, 72px) 20px; color: #fff; background: linear-gradient(118deg, var(--store-brand-dark), var(--store-brand)); }
        .store-hero::after { position: absolute; top: -150px; right: 7%; width: 360px; height: 360px; border: 1px solid rgba(255,255,255,.18); border-radius: 50%; box-shadow: 0 0 0 34px rgba(255,255,255,.04), 0 0 0 70px rgba(255,255,255,.035); content: ""; pointer-events: none; }
        .store-hero-inner { position: relative; z-index: 1; width: min(1320px, 100%); margin: auto; }
        .store-eyebrow { display: inline-flex; align-items: center; gap: 7px; color: rgba(255,255,255,.78); font-size: 12px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
        .store-hero h1 { max-width: 720px; margin: 12px 0 10px; font: 700 clamp(30px, 5vw, 48px)/1.08 "Space Grotesk", sans-serif; }
        .store-hero p { max-width: 560px; margin: 0; color: rgba(255,255,255,.83); font-size: 15px; }
        .store-trust-row { display: flex; flex-wrap: wrap; gap: 18px; margin-top: 23px; color: rgba(255,255,255,.9); font-size: 12px; }
        .store-trust-row span { display: inline-flex; align-items: center; gap: 7px; }
        .store-page { width: min(1320px, calc(100% - 40px)); margin: 26px auto 70px; }
        .store-notice { display: flex; align-items: flex-start; gap: 10px; margin-bottom: 18px; padding: 12px 14px; border: 1px solid #d5e9e2; border-radius: 11px; color: #31574e; background: #eff8f4; font-size: 12px; }
        .store-notice i { margin-top: 1px; color: var(--store-brand); font-size: 16px; }
        .store-layout { display: grid; grid-template-columns: minmax(0, 1fr) 350px; align-items: start; gap: 18px; }
        .store-catalog, .store-cart-panel { min-width: 0; border: 1px solid var(--store-line); border-radius: 16px; background: #fff; box-shadow: 0 8px 24px rgba(31,67,53,.045); }
        .store-catalog { padding: 18px; }
        .store-tools { display: grid; grid-template-columns: minmax(0, 1fr) 170px; gap: 10px; }
        .store-search { position: relative; }
        .store-search i { position: absolute; top: 50%; left: 13px; color: var(--store-muted); transform: translateY(-50%); }
        .store-input { width: 100%; min-height: 44px; padding: 10px 12px; border: 1px solid var(--store-line); border-radius: 10px; color: var(--store-ink); background: #fff; }
        .store-search .store-input { padding-left: 39px; }
        .store-input:focus { border-color: var(--store-brand); outline: 0; box-shadow: 0 0 0 3px color-mix(in srgb, var(--store-brand) 15%, transparent); }
        .store-category-list { display: flex; gap: 8px; margin: 14px 0 18px; padding: 2px 0 6px; overflow-x: auto; scrollbar-width: thin; }
        .store-category { flex: 0 0 auto; min-height: 36px; padding: 7px 12px; border: 1px solid var(--store-line); border-radius: 999px; color: var(--store-ink); background: #fff; font-size: 12px; font-weight: 700; }
        .store-category.active, .store-category:hover { border-color: var(--store-brand-dark); color: #fff; background: var(--store-brand-dark); }
        .store-results-heading { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 12px; }
        .store-results-heading h2 { margin: 0; font: 700 17px "Space Grotesk", sans-serif; }
        .store-result-count { color: var(--store-muted); font-size: 12px; }
        .store-products { display: grid; grid-template-columns: repeat(auto-fill, minmax(190px, 1fr)); gap: 14px; }
        .store-product { display: flex; min-width: 0; flex-direction: column; padding: 11px; border: 1px solid var(--store-line); border-radius: 13px; transition: transform .15s, box-shadow .15s, border-color .15s; }
        .store-product:hover { transform: translateY(-2px); border-color: color-mix(in srgb, var(--store-brand) 38%, white); box-shadow: 0 9px 20px rgba(31,67,53,.08); }
        .store-product-art { position: relative; display: grid; height: 170px; place-items: center; margin-bottom: 10px; overflow: hidden; border-radius: 10px; color: var(--store-brand); background: linear-gradient(145deg, color-mix(in srgb, var(--store-brand) 9%, white), #f6f9f7); }
        .store-product-art img { width: 100%; height: 100%; object-fit: cover; transition: transform .25s ease; }
        .store-product:hover .store-product-art img { transform: scale(1.04); }
        .store-product-art i { font-size: 37px; }
        .store-product-category { overflow: hidden; color: var(--store-muted); font-size: 10px; text-overflow: ellipsis; white-space: nowrap; }
        .store-product-name { display: -webkit-box; min-height: 39px; margin: 2px 0 5px; overflow: hidden; color: var(--store-ink); font-size: 13px; font-weight: 700; line-height: 1.4; -webkit-box-orient: vertical; -webkit-line-clamp: 2; }
        .store-product-stock { margin-bottom: 10px; color: var(--store-muted); font-size: 10px; }
        .store-product-footer { display: flex; align-items: center; justify-content: space-between; gap: 8px; margin-top: auto; }
        .store-product-price { color: var(--store-brand-dark); font: 700 15px "Space Grotesk", sans-serif; }
        .store-product-old-price { margin-left: 5px; color: var(--store-muted); font-size: 11px; text-decoration: line-through; }
        .store-featured-badge { position: absolute; top: 9px; left: 9px; padding: 5px 8px; border-radius: 99px; color: #fff; background: var(--store-brand-dark); font-size: 10px; font-weight: 800; }
        .store-price-range { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin: -4px 0 12px; }
        .store-price-range label { color: var(--store-muted); font-size: 10px; font-weight: 700; }
        .store-price-range input { min-height: 36px; margin-top: 4px; padding: 7px 9px; font-size: 12px; }
        .store-product-detail-button { border: 0; padding: 0; color: var(--store-ink); background: transparent; text-align: left; }
        .store-product-detail-button:hover { color: var(--store-brand); }
        .store-coupon-form { display: grid; grid-template-columns: minmax(0,1fr) auto; gap: 7px; padding: 0 16px 13px; }
        .store-coupon-message { grid-column: 1/-1; min-height: 16px; font-size: 11px; }
        .store-coupon-message.error { color: #a52e38; }
        .store-coupon-message.success { color: #2b7049; }
        .store-sale-price { color: #b43e35; }
        .store-add-button { display: inline-flex; min-height: 34px; align-items: center; gap: 5px; padding: 6px 10px; border: 0; border-radius: 9px; color: #fff; background: var(--store-brand-dark); font-size: 11px; font-weight: 700; }
        .store-add-button:hover:not(:disabled) { background: var(--store-brand-deep); }
        .store-add-button:disabled { cursor: not-allowed; opacity: .5; }
        .store-cart-panel { position: sticky; top: 94px; overflow: hidden; }
        .store-cart-head { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 16px; color: #fff; background: linear-gradient(120deg, var(--store-brand-deep), var(--store-brand-dark)); }
        .store-cart-head h2 { display: flex; align-items: center; gap: 9px; margin: 0; font: 700 17px "Space Grotesk", sans-serif; }
        .store-cart-count { display: grid; min-width: 25px; height: 25px; place-items: center; padding: 0 7px; border-radius: 99px; color: var(--store-brand-dark); background: #fff; font: 700 11px "DM Sans", sans-serif; }
        .store-cart-items { max-height: 42vh; padding: 5px 15px; overflow-y: auto; }
        .store-empty { display: grid; min-height: 150px; place-content: center; justify-items: center; gap: 8px; color: var(--store-muted); text-align: center; }
        .store-empty i { color: color-mix(in srgb, var(--store-brand) 55%, white); font-size: 30px; }
        .store-cart-item { display: grid; grid-template-columns: 58px minmax(0,1fr); align-items: start; gap: 10px; padding: 13px 0; border-bottom: 1px solid var(--store-line); }
        .store-cart-thumb { position: relative; display: grid; width: 58px; height: 66px; place-items: center; overflow: hidden; color: var(--store-brand); background: #f3f6f3; }
        .store-cart-thumb img { width: 100%; height: 100%; object-fit: cover; }
        .store-cart-thumb i { font-size: 20px; }
        .store-cart-item-details { display: grid; min-width: 0; gap: 5px; }
        .store-cart-item-heading { display: flex; min-width: 0; align-items: flex-start; justify-content: space-between; gap: 8px; }
        .store-cart-name { min-width: 0; overflow-wrap: anywhere; font-size: 12px; font-weight: 700; }
        .store-cart-line-total { color: var(--store-brand-dark); font-size: 12px; font-weight: 800; white-space: nowrap; }
        .store-cart-option, .store-cart-unit-price { color: var(--store-muted); font-size: 10px; }
        .store-cart-old-price { margin-right: 5px; color: var(--store-muted); text-decoration: line-through; }
        .store-cart-stock-warning { color: #a4352e; font-size: 10px; font-weight: 700; }
        .store-cart-controls { display: flex; align-items: center; justify-content: space-between; gap: 8px; }
        .store-qty-control { display: inline-flex; align-items: center; gap: 8px; padding: 3px; border: 1px solid var(--store-line); border-radius: 8px; }
        .store-qty-control button, .store-remove { display: grid; width: 26px; height: 26px; place-items: center; border: 0; border-radius: 6px; color: var(--store-brand-dark); background: #f4f8f5; }
        .store-qty-control button:disabled { cursor: not-allowed; opacity: .4; }
        .store-qty-control span { min-width: 15px; font-size: 11px; font-weight: 700; text-align: center; }
        .store-remove { color: #aa4850; background: transparent; }
        .store-cart-summary { display: grid; gap: 8px; padding: 14px 16px; border-top: 1px solid var(--store-line); }
        .store-total-row { display: flex; justify-content: space-between; gap: 8px; color: var(--store-muted); font-size: 12px; }
        .store-total-row.final { color: var(--store-ink); font-size: 15px; font-weight: 800; }
        .store-checkout-button { display: flex; width: calc(100% - 30px); min-height: 46px; align-items: center; justify-content: center; gap: 8px; margin: 0 15px 15px; border: 0; border-radius: 10px; color: #fff; background: var(--store-brand-dark); font-weight: 800; }
        .store-checkout-button:hover:not(:disabled) { background: var(--store-brand-deep); }
        .store-checkout-button:disabled { cursor: not-allowed; opacity: .48; }
        .store-security-note { display: flex; gap: 8px; padding: 0 16px 15px; color: var(--store-muted); font-size: 10px; }
        .store-footer { padding: 24px 20px; border-top: 1px solid var(--store-line); color: var(--store-muted); background: #fff; font-size: 11px; text-align: center; }
        .store-modal .modal-content { border: 0; border-radius: 16px; overflow: hidden; }
        .store-modal .modal-header { color: #fff; background: var(--store-brand-dark); }
        .store-modal .modal-title { font: 700 18px "Space Grotesk", sans-serif; }
        .store-modal .btn-success { --bs-btn-bg: var(--store-brand-dark); --bs-btn-border-color: var(--store-brand-dark); --bs-btn-hover-bg: var(--store-brand-deep); --bs-btn-hover-border-color: var(--store-brand-deep); --bs-btn-active-bg: var(--store-brand-deep); --bs-btn-active-border-color: var(--store-brand-deep); }
        .store-form-label { display: grid; gap: 6px; color: var(--store-ink); font-size: 12px; font-weight: 700; }
        .store-form-grid { display: grid; grid-template-columns: repeat(2, minmax(0,1fr)); gap: 13px; }
        .store-form-full { grid-column: 1/-1; }
        .store-form-choice { display: flex; align-items: flex-start; gap: 9px; padding: 12px; border: 1px solid var(--store-line); border-radius: 10px; cursor: pointer; }
        .store-form-choice:has(input:checked) { border-color: var(--store-brand); background: color-mix(in srgb, var(--store-brand) 5%, white); }
        .store-form-choice input { accent-color: var(--store-brand); }
        .store-status-pill { display: inline-flex; align-items: center; gap: 6px; padding: 6px 9px; border-radius: 99px; color: #815d18; background: #fff6dd; font-size: 11px; font-weight: 700; text-transform: capitalize; }
        .store-tracking-summary { padding: 14px; border: 1px solid var(--store-line); border-radius: 11px; background: #f7faf8; }
        .store-checkout-summary { margin-bottom: 20px; padding: 14px; border: 1px solid var(--store-line); border-radius: 12px; background: #f8faf8; }
        .store-checkout-summary-heading { display: flex; justify-content: space-between; gap: 12px; margin-bottom: 9px; font-size: 12px; font-weight: 800; }
        .store-checkout-items { display: grid; max-height: 210px; gap: 9px; margin-bottom: 12px; overflow-y: auto; }
        .store-checkout-item { display: grid; grid-template-columns: 42px minmax(0,1fr) auto; align-items: center; gap: 9px; font-size: 11px; }
        .store-checkout-thumb { display: grid; width: 42px; height: 46px; place-items: center; overflow: hidden; color: var(--store-brand); background: #edf2ee; }
        .store-checkout-thumb img { width: 100%; height: 100%; object-fit: cover; }
        .store-checkout-item-name { overflow-wrap: anywhere; font-weight: 700; }
        .store-checkout-item-meta { color: var(--store-muted); font-size: 10px; }
        .store-checkout-totals { display: grid; gap: 7px; padding-top: 10px; border-top: 1px solid var(--store-line); }
        .store-checkout-total-row { display: flex; justify-content: space-between; gap: 12px; color: var(--store-muted); font-size: 11px; }
        .store-checkout-total-row.final { color: var(--store-ink); font-size: 14px; font-weight: 800; }
        .store-checkout-stock-warning { margin: 0 0 10px; color: #a4352e; font-size: 11px; }
        .store-tracking-progress { display: flex; flex-wrap: wrap; gap: 7px; margin: 16px 0; }
        .store-progress-step { padding: 6px 9px; border: 1px solid var(--store-line); border-radius: 99px; color: var(--store-muted); font-size: 10px; font-weight: 700; text-transform: capitalize; }
        .store-progress-step.done { border-color: var(--store-brand); color: #fff; background: var(--store-brand); }
        .store-error, .store-success { display: flex; align-items: flex-start; gap: 9px; padding: 12px; border-radius: 10px; font-size: 12px; }
        .store-error { color: #8d2932; background: #fff0f0; }
        .store-success { color: #285d46; background: #ecf8f0; }
        .store-mobile-cart { display: none; }
        .store-honeypot { position: absolute !important; left: -10000px !important; width: 1px !important; height: 1px !important; opacity: 0 !important; }
        @media (max-width: 980px) { .store-layout { grid-template-columns: minmax(0,1fr) 320px; gap: 12px; } .store-catalog { padding: 13px; } .store-products { grid-template-columns: repeat(auto-fill,minmax(150px,1fr)); gap: 9px; } }
        @media (max-width: 760px) {
            .store-header-inner, .store-page { width: min(100% - 24px, 620px); }
            .store-header-inner { min-height: 66px; }
            .store-brand-caption { display: none; }
            .store-header-button { min-height: 38px; padding: 7px 9px; font-size: 11px; }
            .store-header-button span { display: none; }
            .store-header-cart span { display: inline; }
            .store-hero { padding: 34px 16px; }
            .store-hero::after { right: -210px; }
            .store-hero h1 { font-size: 34px; }
            .store-hero p { font-size: 13px; }
            .store-trust-row { gap: 9px 14px; font-size: 10px; }
            .store-page { margin-top: 14px; }
            .store-layout { grid-template-columns: minmax(0,1fr); }
            .store-cart-panel { position: static; }
            .store-cart-items { max-height: none; }
            .store-mobile-cart { position: fixed; z-index: 19; right: 12px; bottom: 12px; left: 12px; display: flex; min-height: 50px; align-items: center; justify-content: space-between; gap: 12px; padding: 8px 14px; border: 0; border-radius: 12px; color: #fff; background: var(--store-brand-dark); box-shadow: 0 8px 24px rgba(0,0,0,.2); font-weight: 700; }
            .store-products { grid-template-columns: repeat(2,minmax(0,1fr)); }
            .store-product { padding: 8px; }
            .store-product-art { height: 125px; }
            .store-product-name { min-height: 36px; font-size: 12px; }
            .store-product-price { font-size: 13px; }
            .store-add-button { padding: 6px 8px; }
            .store-form-grid { grid-template-columns: 1fr; }
            .store-form-full { grid-column: auto; }
        }
        @media (max-width: 380px) { .store-brand-name { max-width: 130px; font-size: 15px; } .store-products { gap: 7px; } .store-product-footer { align-items: flex-start; flex-direction: column; } .store-add-button { width: 100%; justify-content: center; }         .store-tools { grid-template-columns: minmax(0,1fr); } .store-product-art { height: 105px; } }
        :root { --store-bg: #f7f5f0; --store-line: #e9e4da; --store-ink: #25241f; --store-muted: #77746b; --store-paper: #fffefa; --store-sand: #eee9df; }
        html { scroll-behavior: smooth; scroll-padding-top: 96px; }
        body { background: var(--store-bg); color: var(--store-ink); font-family: "DM Sans", sans-serif; font-size: 14px; }
        button, input, select, textarea { font-family: inherit; }
        .store-announcement { padding: 9px 16px; color: #fff; background: var(--store-brand-deep); font-size: 10px; font-weight: 600; letter-spacing: .12em; text-align: center; text-transform: uppercase; }
        .store-header { border-bottom-color: rgba(37,36,31,.08); background: rgba(255,254,250,.94); }
        .store-header-inner { position: relative; width: min(1440px, calc(100% - 64px)); min-height: 82px; }
        .store-brand { gap: 13px; }
        .store-logo { width: 44px; height: 44px; border: 0; border-radius: 50%; }
        .store-brand-icon { width: 42px; height: 42px; border-radius: 50%; background: var(--store-brand-dark); }
        .store-brand-name { color: #28271f; font: 600 18px "Playfair Display", Georgia, serif; letter-spacing: -.025em; }
        .store-brand-caption { color: #898579; font-size: 10px; letter-spacing: .03em; }
        .store-nav { display: flex; align-items: center; justify-content: center; gap: clamp(18px, 2.5vw, 36px); }
        .store-nav a { color: #4a4840; font-size: 12px; font-weight: 600; text-decoration: none; transition: color .18s ease; }
        .store-nav a:hover { color: var(--store-brand); }
        .store-header-actions { gap: 8px; }
        .store-header-button { min-height: 42px; padding: 9px 13px; border-color: transparent; border-radius: 999px; background: transparent; font-size: 11px; }
        .store-header-button:hover { border-color: transparent; color: var(--store-brand); background: #f0ede5; }
        .store-header-cart, .store-header-cart:hover { border-color: var(--store-brand-dark); color: #fff; background: var(--store-brand-dark); }
        .store-menu-toggle { display: none; width: 40px; height: 40px; place-items: center; border: 1px solid var(--store-line); border-radius: 50%; color: var(--store-ink); background: transparent; font-size: 18px; }
        .store-hero { min-height: 500px; padding: clamp(52px, 7vw, 100px) 32px; color: var(--store-ink); background: #e9e5db; }
        .store-hero::before { position: absolute; inset: 0; background: radial-gradient(ellipse at 74% 44%, rgba(255,255,255,.55), transparent 36%), linear-gradient(110deg, rgba(247,245,240,.3), transparent 65%); content: ""; pointer-events: none; }
        .store-hero::after { top: auto; right: 4%; bottom: -340px; width: 640px; height: 640px; border-color: rgba(80,73,55,.12); box-shadow: 0 0 0 35px rgba(80,73,55,.035), 0 0 0 72px rgba(80,73,55,.025); }
        .store-hero-inner { display: grid; width: min(1340px, 100%); min-height: 370px; grid-template-columns: minmax(0,1fr) minmax(330px,.82fr); align-items: center; gap: clamp(36px,8vw,130px); }
        .store-hero-copy { position: relative; z-index: 2; max-width: 650px; }
        .store-eyebrow { color: var(--store-brand-dark); font-size: 10px; letter-spacing: .2em; }
        .store-hero h1 { max-width: 660px; margin: 20px 0 17px; color: #25241f; font: 500 clamp(43px,6.1vw,76px)/1.04 "Playfair Display", Georgia, serif; letter-spacing: -.045em; }
        .store-hero p { max-width: 475px; color: #68665d; font-size: 14px; line-height: 1.8; }
        .store-hero-actions { display: flex; flex-wrap: wrap; align-items: center; gap: 12px; margin-top: 27px; }
        .store-hero-primary, .store-hero-secondary { display: inline-flex; min-height: 48px; align-items: center; justify-content: center; gap: 10px; padding: 0 22px; border: 1px solid var(--store-brand-dark); border-radius: 2px; color: #fff; background: var(--store-brand-dark); font-size: 11px; font-weight: 700; letter-spacing: .06em; text-decoration: none; text-transform: uppercase; transition: background .2s ease, color .2s ease; }
        .store-hero-primary:hover { color: #fff; background: var(--store-brand-deep); }
        .store-hero-secondary { color: var(--store-ink); background: transparent; }
        .store-hero-secondary:hover { color: #fff; background: var(--store-brand-dark); }
        .store-trust-row { gap: 20px; margin-top: 28px; color: #656258; font-size: 10px; }
        .store-trust-row span { gap: 7px; }
        .store-trust-row i { color: var(--store-brand-dark); }
        .store-hero-visual { position: relative; z-index: 1; width: min(100%, 440px); justify-self: center; }
        .store-hero-image-frame { position: relative; display: grid; min-height: 355px; place-items: center; overflow: hidden; background: #d7d0c0; }
        .store-hero-image-frame::before { position: absolute; inset: 12px; border: 1px solid rgba(255,255,255,.6); content: ""; pointer-events: none; }
        .store-hero-image-frame img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
        .store-hero-placeholder { color: rgba(255,255,255,.82); font-size: 86px; }
        .store-hero-product-tag { position: absolute; right: 20px; bottom: 20px; left: 20px; display: flex; justify-content: space-between; gap: 12px; padding: 13px 15px; color: #27261f; background: rgba(255,254,250,.93); font-size: 11px; }
        .store-hero-product-tag strong { font-family: "Playfair Display", Georgia, serif; font-size: 14px; font-weight: 600; }
        .store-hero-visual-note { margin: 11px 0 0; color: #68665d; font-size: 9px; letter-spacing: .14em; text-align: right; text-transform: uppercase; }
        .store-page { width: min(1440px, calc(100% - 64px)); margin: 0 auto 80px; }
        .store-notice { margin: 22px 0 0; padding: 11px 15px; border: 0; border-left: 2px solid var(--store-brand); border-radius: 0; color: #68665d; background: #eeece5; font-size: 10px; }
        .store-notice i { color: var(--store-brand-dark); }
        .store-layout { grid-template-columns: minmax(0,1fr) 330px; align-items: start; gap: clamp(30px,5vw,72px); margin-top: 28px; }
        .store-main-column { min-width: 0; }
        .store-category-dock { display: flex; align-items: center; gap: 21px; padding: 19px 0 21px; border-bottom: 1px solid var(--store-line); }
        .store-category-dock-label { flex: 0 0 auto; color: #817d72; font-size: 9px; font-weight: 700; letter-spacing: .14em; text-transform: uppercase; }
        .store-category-list { gap: 7px; margin: 0; padding: 0 0 3px; scrollbar-width: none; }
        .store-category-list::-webkit-scrollbar { display: none; }
        .store-category { min-height: 34px; padding: 7px 12px; border-color: transparent; border-radius: 2px; color: #5a584f; background: transparent; font-size: 10px; font-weight: 600; }
        .store-category.active, .store-category:hover { border-color: var(--store-brand-dark); color: #fff; background: var(--store-brand-dark); }
        .store-section { margin-top: clamp(44px,6vw,78px); scroll-margin-top: 105px; }
        .store-section-heading { display: flex; align-items: end; justify-content: space-between; gap: 20px; margin-bottom: 22px; }
        .store-section-kicker { display: block; margin-bottom: 8px; color: var(--store-brand-dark); font-size: 9px; font-weight: 700; letter-spacing: .19em; text-transform: uppercase; }
        .store-section-heading h2 { margin: 0; color: #292820; font: 500 clamp(27px,3vw,38px)/1.15 "Playfair Display", Georgia, serif; letter-spacing: -.025em; }
        .store-section-heading p { max-width: 420px; margin: 8px 0 0; color: #77746b; font-size: 11px; line-height: 1.7; }
        .store-section-link { display: inline-flex; flex: 0 0 auto; align-items: center; gap: 8px; padding-bottom: 4px; border-bottom: 1px solid #999487; color: #3e3c34; font-size: 10px; font-weight: 700; text-decoration: none; }
        .store-section-link:hover { border-color: var(--store-brand); color: var(--store-brand); }
        .store-gallery { display: grid; grid-auto-columns: minmax(150px,1fr); grid-auto-flow: column; gap: 13px; overflow-x: auto; padding-bottom: 12px; scrollbar-color: #c7c0b3 transparent; scrollbar-width: thin; }
        .store-gallery-card { position: relative; min-width: 0; height: clamp(190px,23vw,300px); overflow: hidden; border: 0; padding: 0; color: #fff; background: #d9d3c7; text-align: left; }
        .store-gallery-card:nth-child(3n+1) { height: clamp(215px,26vw,335px); }
        .store-gallery-card img { width: 100%; height: 100%; object-fit: cover; transition: transform .5s cubic-bezier(.2,.7,.2,1); }
        .store-gallery-card:hover img { transform: scale(1.055); }
        .store-gallery-card::after { position: absolute; inset: 30% 0 0; background: linear-gradient(transparent,rgba(20,19,16,.68)); content: ""; pointer-events: none; }
        .store-gallery-placeholder { display: grid; width: 100%; height: 100%; place-items: center; color: rgba(255,255,255,.82); background: linear-gradient(145deg,#c8c0b2,#a59b88); font-size: 44px; }
        .store-gallery-card:nth-child(3n+2) .store-gallery-placeholder { background: linear-gradient(145deg,#c3c4b8,#8f9885); }
        .store-gallery-card:nth-child(3n) .store-gallery-placeholder { background: linear-gradient(145deg,#d2bca8,#a57e65); }
        .store-gallery-caption { position: absolute; z-index: 1; right: 14px; bottom: 13px; left: 14px; display: flex; justify-content: space-between; gap: 10px; align-items: end; color: #fff; }
        .store-gallery-caption strong { font: 500 16px "Playfair Display", Georgia, serif; }
        .store-gallery-caption span { font-size: 9px; opacity: .8; }
        .store-products { grid-template-columns: repeat(4,minmax(0,1fr)); gap: 23px 15px; }
        .store-product { position: relative; padding: 0; border: 0; border-radius: 0; background: transparent; }
        .store-product:hover { transform: none; border-color: transparent; box-shadow: none; }
        .store-product-art { height: auto; aspect-ratio: 4/4.7; margin-bottom: 12px; border-radius: 0; color: #77746b; background: #ebe7de; }
        .store-product-art img { object-fit: cover; }
        .store-product:hover .store-product-art img { transform: scale(1.035); }
        .store-product-art:focus-visible, .store-gallery-card:focus-visible { outline: 2px solid var(--store-brand); outline-offset: 3px; }
        .store-product-art i { font-size: 44px; }
        .store-featured-badge, .store-sale-badge, .store-popular-badge { position: absolute; top: 11px; left: 11px; padding: 6px 9px; border-radius: 0; color: #fff; background: var(--store-brand-dark); font-size: 8px; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; }
        .store-sale-badge { left: auto; right: 11px; background: #a83b31; }
        .store-popular-badge { background: #746343; }
        .store-product-category { font-size: 9px; letter-spacing: .12em; text-transform: uppercase; }
        .store-product-name { min-height: 0; margin: 5px 0; font: 500 16px "Playfair Display", Georgia, serif; line-height: 1.35; }
        .store-product-stock { margin: 0 0 11px; color: #898579; font-size: 9px; }
        .store-product-footer { align-items: center; gap: 10px; margin-top: auto; }
        .store-product-price { color: #28271f; font: 600 13px "DM Sans", sans-serif; white-space: nowrap; }
        .store-product-old-price { color: #969185; font-size: 10px; }
        .store-sale-price { color: #a83b31; }
        .store-add-button { min-height: 34px; justify-content: center; padding: 7px 10px; border: 1px solid #38372f; border-radius: 0; color: #38372f; background: transparent; font-size: 9px; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; transition: color .18s ease, background .18s ease; }
        .store-add-button:hover:not(:disabled) { color: #fff; background: #38372f; }
        .store-add-button:disabled { opacity: .45; }
        .store-shop-all { margin-top: clamp(52px,7vw,86px); padding-top: clamp(34px,5vw,58px); border-top: 1px solid var(--store-line); scroll-margin-top: 100px; }
        .store-shop-toolbar { display: grid; grid-template-columns: minmax(0,1fr) 170px; gap: 10px; margin: 22px 0 12px; }
        .store-price-range { max-width: 430px; margin: 0 0 18px; }
        .store-price-range label { color: #77746b; font-size: 9px; letter-spacing: .04em; }
        .store-input { min-height: 43px; border-color: #e3ded3; border-radius: 0; color: var(--store-ink); background: var(--store-paper); font-size: 11px; }
        .store-input:focus { border-color: var(--store-brand); box-shadow: 0 0 0 3px color-mix(in srgb, var(--store-brand) 12%, transparent); }
        .store-search i { left: 14px; }
        .store-search .store-input { padding-left: 40px; }
        .store-results-heading { margin: 24px 0 14px; }
        .store-results-heading h2 { color: #292820; font: 500 22px "Playfair Display", Georgia, serif; }
        .store-result-count { font-size: 10px; }
        .store-layout .store-cart-panel { top: 108px; border: 1px solid #e8e2d8; border-radius: 0; background: var(--store-paper); box-shadow: 0 15px 40px rgba(47,42,30,.055); }
        .store-cart-head { padding: 18px; color: #fff; background: var(--store-brand-dark); }
        .store-cart-head h2 { font: 500 20px "Playfair Display", Georgia, serif; }
        .store-cart-count { border-radius: 50%; }
        .store-cart-items { max-height: 40vh; }
        .store-cart-item { padding: 14px 0; }
        .store-cart-name, .store-cart-line-total { font-size: 11px; }
        .store-qty-control { border-radius: 0; }
        .store-qty-control button, .store-remove { border-radius: 0; }
        .store-coupon-form { padding-top: 9px; }
        .store-coupon-form .btn-outline-success { --bs-btn-color: var(--store-brand-dark); --bs-btn-border-color: var(--store-brand-dark); --bs-btn-hover-bg: var(--store-brand-dark); --bs-btn-hover-border-color: var(--store-brand-dark); border-radius: 0; font-size: 10px; }
        .store-cart-summary { gap: 10px; }
        .store-checkout-button { border-radius: 0; background: var(--store-brand-dark); font-size: 10px; letter-spacing: .07em; text-transform: uppercase; }
        .store-footer { display: grid; grid-template-columns: 1.4fr 1fr 1fr; gap: 38px; padding: 58px max(32px,calc((100% - 1440px)/2)); border: 0; color: rgba(255,255,255,.68); background: #20231d; text-align: left; }
        .store-footer h2, .store-footer h3 { margin: 0 0 15px; color: #fff; font: 500 19px "Playfair Display", Georgia, serif; }
        .store-footer h3 { font-size: 14px; }
        .store-footer p, .store-footer a { color: rgba(255,255,255,.64); font-size: 10px; line-height: 1.9; text-decoration: none; }
        .store-footer a:hover { color: #fff; }
        .store-footer-brand { max-width: 360px; }
        .store-footer-meta { grid-column: 1/-1; padding-top: 20px; border-top: 1px solid rgba(255,255,255,.12); font-size: 9px; }
        .store-modal .modal-content { border-radius: 2px; }
        .store-modal .modal-header { background: var(--store-brand-dark); }
        .store-modal .modal-title { font: 500 21px "Playfair Display", Georgia, serif; }
        .store-modal .btn-success { --bs-btn-bg: var(--store-brand-dark); --bs-btn-border-color: var(--store-brand-dark); --bs-btn-hover-bg: var(--store-brand-deep); --bs-btn-hover-border-color: var(--store-brand-deep); border-radius: 0; }
        .store-modal .store-sale-badge.position-static { position: static; }
        .store-detail-image { max-height: 360px; object-fit: cover; background: var(--store-sand); }
        .store-detail-placeholder { display: grid; min-height: 240px; place-items: center; color: #77746b; background: var(--store-sand); font-size: 58px; }
        .store-detail-gallery { display: grid; gap: 9px; }
        .store-detail-image { width: 100%; max-height: 390px; aspect-ratio: 1/1; object-fit: cover; background: var(--store-sand); }
        .store-detail-thumbnails { display: flex; gap: 8px; overflow-x: auto; padding: 2px 2px 5px; }
        .store-detail-thumbnail { width: 62px; height: 62px; flex: 0 0 auto; overflow: hidden; border: 1px solid var(--store-line); padding: 0; background: var(--store-paper); }
        .store-detail-thumbnail.active { border: 2px solid var(--store-brand-dark); }
        .store-detail-thumbnail img { width: 100%; height: 100%; object-fit: cover; }
        .store-detail-identifiers { display: flex; flex-wrap: wrap; gap: 8px 18px; color: var(--store-muted); font-size: 10px; }
        .store-detail-identifiers strong { color: var(--store-ink); }
        .store-detail-availability { display: flex; align-items: flex-start; gap: 8px; color: var(--store-brand-dark); font-size: 11px; }
        .store-detail-availability i { flex: 0 0 auto; }
        .store-empty { min-height: 150px; color: #77746b; background: #f1eee7; font-size: 11px; }
        .store-empty i { color: var(--store-brand); }
        .store-mobile-cart { border-radius: 0; }
        .store-honeypot { position: absolute !important; left: -10000px !important; width: 1px !important; height: 1px !important; opacity: 0 !important; }
        @media (max-width: 1120px) {
            .store-header-inner { width: min(100% - 40px,1440px); }
            .store-page { width: min(100% - 40px,1440px); }
            .store-layout { grid-template-columns: minmax(0,1fr) 300px; gap: 28px; }
            .store-products { grid-template-columns: repeat(3,minmax(0,1fr)); }
            .store-hero-inner { gap: 48px; }
        }
        @media (max-width: 860px) {
            .store-header-inner { min-height: 72px; }
            .store-menu-toggle { display: grid; }
            .store-nav { position: absolute; top: calc(100% - 1px); right: -20px; left: -20px; display: none; align-items: stretch; gap: 0; padding: 8px 20px 16px; border-bottom: 1px solid var(--store-line); background: var(--store-paper); box-shadow: 0 16px 25px rgba(30,27,20,.08); }
            .store-nav.is-open { display: flex; flex-direction: column; }
            .store-nav a { padding: 13px 4px; border-bottom: 1px solid var(--store-line); }
            .store-nav a:last-child { border-bottom: 0; }
            .store-layout { grid-template-columns: minmax(0,1fr); }
            .store-layout .store-cart-panel { position: static; grid-row: 2; }
            .store-main-column { grid-row: 1; }
            .store-products { grid-template-columns: repeat(4,minmax(0,1fr)); }
        }
        @media (max-width: 640px) {
            html { scroll-padding-top: 102px; }
            .store-announcement { padding: 8px 12px; font-size: 8px; letter-spacing: .1em; }
            .store-header-inner, .store-page { width: calc(100% - 32px); }
            .store-header-inner { min-height: 66px; gap: 9px; }
            .store-brand { gap: 9px; }
            .store-brand-icon, .store-logo { width: 37px; height: 37px; }
            .store-brand-name { max-width: 145px; font-size: 16px; }
            .store-brand-caption { display: none; }
            .store-header-actions { gap: 3px; }
            .store-header-button { width: 38px; min-height: 38px; justify-content: center; padding: 6px; font-size: 11px; }
            .store-header-button span { display: none; }
            .store-header-cart { width: auto; min-width: 68px; }
            .store-header-cart span { display: inline; }
            .store-menu-toggle { width: 36px; height: 36px; }
            .store-hero { min-height: 0; padding: 42px 18px 34px; }
            .store-hero-inner { min-height: 0; grid-template-columns: minmax(0,1fr); gap: 28px; }
            .store-hero h1 { max-width: 520px; margin: 15px 0 11px; font-size: clamp(39px,12vw,58px); }
            .store-hero p { font-size: 12px; }
            .store-hero-actions { gap: 8px; margin-top: 20px; }
            .store-hero-primary, .store-hero-secondary { min-height: 43px; padding: 0 14px; font-size: 9px; }
            .store-trust-row { gap: 10px 15px; margin-top: 20px; font-size: 9px; }
            .store-hero-visual { width: min(100%,380px); }
            .store-hero-image-frame { min-height: 270px; }
            .store-hero-placeholder { font-size: 68px; }
            .store-page { margin-bottom: 54px; }
            .store-notice { margin-top: 14px; font-size: 9px; }
            .store-layout { gap: 32px; margin-top: 12px; }
            .store-category-dock { align-items: flex-start; flex-direction: column; gap: 10px; padding: 17px 0; }
            .store-category-list { width: 100%; }
            .store-section { margin-top: 42px; }
            .store-section-heading { align-items: flex-start; margin-bottom: 17px; }
            .store-section-heading h2 { font-size: 29px; }
            .store-section-heading p { font-size: 10px; }
            .store-section-link { margin-top: 21px; font-size: 9px; }
            .store-gallery { grid-auto-columns: minmax(145px,48%); gap: 9px; }
            .store-gallery-card, .store-gallery-card:nth-child(3n+1) { height: 220px; }
            .store-products { grid-template-columns: repeat(2,minmax(0,1fr)); gap: 21px 11px; }
            .store-product-art { aspect-ratio: 4/4.8; margin-bottom: 9px; }
            .store-product { padding: 0; }
            .store-product-category { font-size: 8px; }
            .store-product-name { min-height: 0; font-size: 14px; }
            .store-product-stock { margin-bottom: 8px; font-size: 8px; }
            .store-product-footer { align-items: center; flex-wrap: wrap; }
            .store-product-price { font-size: 11px; }
            .store-add-button { min-height: 32px; padding: 6px 8px; font-size: 8px; }
            .store-sale-badge, .store-featured-badge, .store-popular-badge { top: 7px; padding: 5px 6px; font-size: 7px; }
            .store-sale-badge { right: 7px; }
            .store-featured-badge, .store-popular-badge { left: 7px; }
            .store-shop-toolbar { grid-template-columns: minmax(0,1fr); }
            .store-price-range { gap: 7px; }
            .store-layout .store-cart-panel { margin-bottom: 6px; }
            .store-mobile-cart { right: 10px; bottom: 10px; left: 10px; min-height: 47px; font-size: 11px; }
            .store-footer { grid-template-columns: repeat(2,minmax(0,1fr)); gap: 22px 18px; padding: 40px 20px 76px; }
            .store-footer-brand { grid-column: 1/-1; }
            .store-footer h2 { font-size: 22px; }
            .store-footer h3 { font-size: 13px; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; animation-duration: .01ms !important; animation-iteration-count: 1 !important; }
        }
    </style>
</head>
<body data-shop-id="<?php echo htmlspecialchars((string)($shopId ?: 0), ENT_QUOTES, 'UTF-8'); ?>">
    <div class="store-announcement">A considered collection · Delivered with care</div>
    <header class="store-header">
        <div class="store-header-inner">
            <a class="store-brand" href="#top" aria-label="Store home">
                <span class="store-brand-icon" id="storeBrandIcon"><i class="bi bi-shop" aria-hidden="true"></i></span>
                <img class="store-logo d-none" id="storeLogo" alt="">
                <span class="min-w-0">
                    <span class="store-brand-name d-block" id="storeName">Online Store</span>
                    <span class="store-brand-caption">Shop securely and track your order</span>
                </span>
            </a>
            <nav class="store-nav" id="storeNavigation" aria-label="Main navigation">
                <a href="#featuredSection">Featured</a>
                <a href="#newArrivalsSection">New arrivals</a>
                <a href="#bestSellersSection">Best sellers</a>
                <a href="#storeCategoriesSection">Categories</a>
                <a href="#shopAllSection">Shop all</a>
            </nav>
            <div class="store-header-actions">
                <button class="store-menu-toggle" id="storeMenuToggle" type="button" aria-label="Open navigation menu" aria-controls="storeNavigation" aria-expanded="false"><i class="bi bi-list" aria-hidden="true"></i></button>
                <a class="store-header-button" id="customerAccountLink" href="customer.php?shop=<?php echo (int)$shopId; ?>&amp;view=login"><i class="bi bi-person-circle" aria-hidden="true"></i><span>Sign in</span></a>
                <button class="store-header-button" id="trackOrderButton" type="button" aria-label="Track order" data-bs-toggle="modal" data-bs-target="#trackOrderModal"><i class="bi bi-box-seam" aria-hidden="true"></i><span>Track order</span></button>
                <a class="store-header-button store-header-cart" href="#storeCart"><i class="bi bi-bag" aria-hidden="true"></i><span>Cart</span><strong id="headerCartCount">0</strong></a>
            </div>
        </div>
    </header>
    <div id="top"></div>
    <section class="store-hero">
        <div class="store-hero-inner">
            <div class="store-hero-copy">
                <span class="store-eyebrow"><i class="bi bi-stars" aria-hidden="true"></i> A little something special</span>
                <h1 id="storeHeroTitle">Find something you’ll love.</h1>
                <p id="storeHeroDescription">Thoughtfully selected essentials, considered details, and an easier way to shop your local favorites.</p>
                <div class="store-hero-actions">
                    <a class="store-hero-primary" href="#featuredSection">Explore the collection <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a>
                    <a class="store-hero-secondary" href="#shopAllSection">Shop all</a>
                </div>
                <div class="store-trust-row">
                    <span><i class="bi bi-shield-check" aria-hidden="true"></i> Secure ordering</span>
                    <span><i class="bi bi-box-seam" aria-hidden="true"></i> Delivery or pickup</span>
                    <span><i class="bi bi-chat-dots" aria-hidden="true"></i> Personal service</span>
                </div>
            </div>
            <div class="store-hero-visual">
                <div class="store-hero-image-frame" id="storeHeroImageFrame">
                    <i class="store-hero-placeholder bi bi-stars" id="storeHeroPlaceholder" aria-hidden="true"></i>
                    <img class="d-none" id="storeHeroImage" alt="">
                    <div class="store-hero-product-tag"><strong id="storeHeroProductName">Thoughtful finds, chosen for you</strong><span>THE COLLECTION</span></div>
                </div>
                <p class="store-hero-visual-note">Discover your next favorite</p>
            </div>
        </div>
    </section>
    <main class="store-page">
        <div class="store-notice"><i class="bi bi-info-circle-fill" aria-hidden="true"></i><span>Online orders are requests for the shop to confirm. Stock is not reserved until the shop confirms availability. Delivery fees, if any, will be confirmed by the shop.</span></div>
        <div id="storeMessage" role="status" aria-live="polite"></div>
        <div class="store-layout">
            <div class="store-main-column">
                <section class="store-category-dock" id="storeCategoriesSection" aria-label="Shop by category">
                    <span class="store-category-dock-label">Shop by category</span>
                    <div class="store-category-list" id="storeCategories" aria-label="Filter products by category"></div>
                </section>
                <section class="store-section" id="collectionGallery" aria-labelledby="galleryTitle">
                    <div class="store-section-heading">
                        <div><span class="store-section-kicker">A closer look</span><h2 id="galleryTitle">The collection</h2><p>Explore a few thoughtful finds from the shop.</p></div>
                        <a class="store-section-link" href="#shopAllSection">View all <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                    </div>
                    <div class="store-gallery" id="storeGallery" aria-label="Product image gallery"></div>
                </section>
                <section class="store-section" id="featuredSection" aria-labelledby="featuredTitle">
                    <div class="store-section-heading">
                        <div><span class="store-section-kicker">A few favorites</span><h2 id="featuredTitle">Featured products</h2><p>Shop highlights selected by the team.</p></div>
                        <a class="store-section-link" href="#shopAllSection">Shop the edit <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                    </div>
                    <div class="store-products" id="featuredProducts"></div>
                </section>
                <section class="store-section" id="newArrivalsSection" aria-labelledby="newArrivalsTitle">
                    <div class="store-section-heading">
                        <div><span class="store-section-kicker">Just arrived</span><h2 id="newArrivalsTitle">New arrivals</h2><p>Fresh additions to make everyday shopping feel special.</p></div>
                        <a class="store-section-link" href="#shopAllSection">Discover more <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                    </div>
                    <div class="store-products" id="newArrivalProducts"></div>
                </section>
                <section class="store-section" id="bestSellersSection" aria-labelledby="bestSellersTitle">
                    <div class="store-section-heading">
                        <div><span class="store-section-kicker">Loved by customers</span><h2 id="bestSellersTitle">Best sellers</h2><p>Customer favorites, ranked from the shop’s sales history.</p></div>
                        <a class="store-section-link" href="#shopAllSection">Explore best sellers <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                    </div>
                    <div class="store-products" id="bestSellerProducts"></div>
                </section>
                <section class="store-shop-all" id="shopAllSection" aria-labelledby="shopAllTitle">
                    <div class="store-section-heading">
                        <div><span class="store-section-kicker">Made for your everyday</span><h2 id="shopAllTitle">Shop all</h2><p>Find just what you’re looking for.</p></div>
                        <span class="store-result-count" id="storeResultCount"></span>
                    </div>
                    <div class="store-shop-toolbar">
                        <label class="store-search">
                            <i class="bi bi-search" aria-hidden="true"></i>
                            <input class="store-input" id="productSearch" type="search" placeholder="Search the collection..." aria-label="Search products">
                        </label>
                        <select class="store-input" id="productSort" aria-label="Sort products">
                            <option value="popular">Sort: Recommended</option>
                            <option value="featured">Featured first</option>
                            <option value="newest">Newest first</option>
                            <option value="name">Name: A to Z</option>
                            <option value="price-low">Price: Low to high</option>
                            <option value="price-high">Price: High to low</option>
                        </select>
                    </div>
                    <div class="store-price-range">
                        <label>Minimum price<input class="store-input" id="minPrice" type="number" min="0" step="0.01" inputmode="decimal" placeholder="$ Min"></label>
                        <label>Maximum price<input class="store-input" id="maxPrice" type="number" min="0" step="0.01" inputmode="decimal" placeholder="$ Max"></label>
                    </div>
                    <div class="store-products" id="storeProducts"></div>
                </section>
            </div>
            <aside class="store-cart-panel" id="storeCart" aria-label="Shopping cart">
                <div class="store-cart-head">
                    <h2><i class="bi bi-bag-check" aria-hidden="true"></i>Your cart <span class="store-cart-count" id="cartCount">0</span></h2>
                    <button class="btn btn-sm btn-link text-white text-decoration-none" type="button" id="clearCartButton" disabled>Clear</button>
                </div>
                <div class="store-cart-items" id="cartItems"></div>
                <form class="store-coupon-form" id="storeCouponForm">
                    <input class="store-input" name="coupon_code" maxlength="40" placeholder="Coupon code" aria-label="Coupon code">
                    <button class="btn btn-outline-success btn-sm" type="submit" id="applyCouponButton">Apply</button>
                    <div class="store-coupon-message" id="storeCouponMessage" role="status" aria-live="polite"></div>
                </form>
                <div class="store-cart-summary" id="cartSummary"></div>
                <button class="store-checkout-button" id="checkoutButton" type="button" data-bs-toggle="modal" data-bs-target="#checkoutModal" disabled><i class="bi bi-lock-fill" aria-hidden="true"></i> Continue to checkout</button>
                <div class="store-security-note"><i class="bi bi-shield-lock" aria-hidden="true"></i><span>Your details are shared only with this shop to manage your order.</span></div>
            </aside>
        </div>
    </main>
    <button class="store-mobile-cart" id="mobileCartButton" type="button" aria-label="Review shopping cart" disabled>
        <span><i class="bi bi-bag me-2" aria-hidden="true"></i><span id="mobileCartLabel">Your cart is empty</span></span>
        <span id="mobileCartTotal"></span>
    </button>
    <footer class="store-footer">
        <div class="store-footer-brand"><h2 id="footerStoreName">Online Store</h2><p>Thoughtful finds, friendly service, and a simple way to shop directly from your local store.</p></div>
        <div><h3>Explore</h3><a class="d-block" href="#featuredSection">Featured products</a><a class="d-block" href="#newArrivalsSection">New arrivals</a><a class="d-block" href="#bestSellersSection">Best sellers</a><a class="d-block" href="#shopAllSection">Shop all</a></div>
        <div><h3>Here to help</h3><a class="d-block" href="#top">Back to top ↑</a><button class="btn btn-link p-0 text-start text-decoration-none" style="color:rgba(255,255,255,.64);font-size:10px" type="button" data-bs-toggle="modal" data-bs-target="#trackOrderModal">Track your order</button><a class="d-block d-none" id="footerStorePhone" href="#"></a></div>
        <div class="store-footer-meta"><span id="footerCopyright"></span> · Secure online ordering · Powered by Xisaabiye</div>
    </footer>

    <div class="modal fade store-modal" id="productDetailModal" tabindex="-1" aria-labelledby="productDetailTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header"><h2 class="modal-title" id="productDetailTitle">Product details</h2><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button></div>
                <div class="modal-body" id="productDetailBody"></div>
                <div class="modal-footer"><button class="btn btn-success" id="addDetailProductButton" type="button"><i class="bi bi-bag-plus me-1" aria-hidden="true"></i>Add to cart</button></div>
            </div>
        </div>
    </div>

    <div class="modal fade store-modal" id="checkoutModal" tabindex="-1" aria-labelledby="checkoutTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <form class="modal-content" id="checkoutForm">
                <div class="modal-header">
                    <div><h2 class="modal-title" id="checkoutTitle">Your delivery details</h2><div class="small opacity-75">We’ll use these details to confirm your order.</div></div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <section class="store-checkout-summary" id="checkoutOrderSummary" aria-label="Order summary" aria-live="polite"></section>
                    <fieldset class="store-form-full border-0 p-0 mb-3">
                        <legend class="store-form-label mb-2">Checkout option</legend>
                        <div class="store-form-grid">
                            <label class="store-form-choice"><input type="radio" name="checkout_mode" value="guest" checked><span><strong>Continue as Guest</strong><small class="d-block text-secondary">No account is needed to place an order.</small></span></label>
                            <label class="store-form-choice"><input type="radio" name="checkout_mode" value="account" id="accountCheckoutChoice" disabled><span><strong>Use my account</strong><small class="d-block text-secondary" id="accountCheckoutDescription">Sign in or create an account to see your order history.</small></span></label>
                        </div>
                        <a id="checkoutAccountLink" class="small d-inline-block mt-2" href="customer.php?shop=<?php echo (int)$shopId; ?>&amp;view=login">Sign in or create an account</a>
                    </fieldset>
                    <div class="store-form-grid">
                        <label class="store-form-label">Full name<input class="store-input" name="name" autocomplete="name" maxlength="150" required></label>
                        <label class="store-form-label">Phone number<input class="store-input" name="phone" type="tel" autocomplete="tel" maxlength="40" required></label>
                        <label class="store-form-label store-form-full">Email <span class="fw-normal">(optional)</span><input class="store-input" name="email" type="email" autocomplete="email" maxlength="190"></label>
                        <fieldset class="store-form-full border-0 p-0 m-0">
                            <legend class="store-form-label mb-2">How would you like to receive your order?</legend>
                            <div class="store-form-grid">
                                <label class="store-form-choice" id="deliveryChoice"><input type="radio" name="fulfillment_method" value="delivery" checked><span><strong>Delivery</strong><small class="d-block text-secondary">We’ll confirm the delivery fee with you.</small></span></label>
                                <label class="store-form-choice" id="pickupChoice"><input type="radio" name="fulfillment_method" value="pickup"><span><strong>Store pickup</strong><small class="d-block text-secondary">Pick up after the shop confirms.</small></span></label>
                            </div>
                        </fieldset>
                        <label class="store-form-label store-form-full" id="deliveryAddressField">Delivery address<textarea class="store-input" name="delivery_address" rows="2" maxlength="1000" autocomplete="street-address" required></textarea></label>
                        <fieldset class="store-form-full border-0 p-0 m-0">
                            <legend class="store-form-label mb-2">Payment</legend>
                            <div class="store-form-grid">
                                <label class="store-form-choice"><input type="radio" name="payment_method" value="Cash" checked><span><strong>Cash</strong><small class="d-block text-secondary">Pay when you receive or collect.</small></span></label>
                                <label class="store-form-choice" id="evcChoice"><input type="radio" name="payment_method" value="EVC Plus"><span><strong>EVC Plus</strong><small class="d-block text-secondary" id="evcDescription">Pay after the shop confirms your order.</small></span></label>
                            </div>
                        </fieldset>
                        <label class="store-form-label store-form-full">Order note <span class="fw-normal">(optional)</span><textarea class="store-input" name="customer_note" rows="2" maxlength="500" placeholder="Anything the shop should know?"></textarea></label>
                        <label class="store-honeypot" aria-hidden="true">Website<input name="website" tabindex="-1" autocomplete="off"></label>
                    </div>
                    <div id="checkoutError" class="mt-3" role="alert"></div>
                    <div class="small text-secondary mt-3">Tax is estimated from listed prices. The shop will confirm availability and any delivery charge before fulfillment; your order remains pending until then.</div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-light" type="button" data-bs-dismiss="modal">Back to cart</button>
                    <button class="btn btn-success" id="placeOrderButton" type="submit"><i class="bi bi-check2-circle me-1" aria-hidden="true"></i>Place order</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade store-modal" id="orderConfirmationModal" tabindex="-1" aria-labelledby="orderConfirmationTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header"><h2 class="modal-title" id="orderConfirmationTitle"><i class="bi bi-check-circle me-2" aria-hidden="true"></i>Order request sent</h2><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button></div>
                <div class="modal-body" id="orderConfirmationBody"></div>
                <div class="modal-footer"><button class="btn btn-success" type="button" data-bs-dismiss="modal">Continue shopping</button></div>
            </div>
        </div>
    </div>

    <div class="modal fade store-modal" id="trackOrderModal" tabindex="-1" aria-labelledby="trackOrderTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header"><h2 class="modal-title" id="trackOrderTitle">Track your order</h2><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button></div>
                <div class="modal-body">
                    <form id="trackOrderForm" class="d-grid gap-3">
                        <label class="store-form-label">Order code<input class="store-input" name="order_code" placeholder="WEB-..." maxlength="32" required></label>
                        <label class="store-form-label">Phone number used at checkout<input class="store-input" name="phone" type="tel" autocomplete="tel" required></label>
                        <div id="trackOrderMessage" role="status" aria-live="polite"></div>
                        <button class="btn btn-success" type="submit"><i class="bi bi-search me-1" aria-hidden="true"></i>Find order</button>
                    </form>
                    <div id="trackOrderResult" class="mt-3"></div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (() => {
            const shopId = Number(document.body.dataset.shopId);
            const state = { shop: null, products: [], categories: [], category: 'all', search: '', searchTimer: null, sort: 'popular', minPrice: null, maxPrice: null, csrfToken: '', customer: null, cart: {}, coupon: null, detailProduct: null };
            const productIcons = [
                [/food|grocery|snack/i, 'bi-basket2'],
                [/drink|beverage|water/i, 'bi-cup-straw'],
                [/phone|mobile|electronic/i, 'bi-phone'],
                [/cloth|fashion|wear/i, 'bi-handbag'],
                [/beauty|hygiene|cosmetic/i, 'bi-droplet'],
                [/toy|game/i, 'bi-puzzle'],
                [/home|kitchen|house/i, 'bi-house'],
            ];
            const money = value => '$' + Number(value || 0).toFixed(2);
            const hasSale = product => product.sale_price !== null && Number(product.sale_price) >= 0 && Number(product.sale_price) < Number(product.price);
            const productPrice = product => hasSale(product) ? Number(product.sale_price) : Number(product.price);
            const cartKey = (productId, size = '', color = '') => JSON.stringify([Number(productId), size, color]);
            const escapeHtml = value => String(value ?? '').replace(/[&<>"']/g, character => ({
                '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;',
            })[character]);
            const iconForCategory = category => productIcons.find(([pattern]) => pattern.test(category))?.[1] || 'bi-tag';
            const storeRequest = async (action, options = {}) => {
                const url = new URL('store_api.php', window.location.href);
                url.searchParams.set('action', action);
                url.searchParams.set('shop', String(shopId));
                const response = await fetch(url, {
                    method: options.method || 'GET',
                    headers: options.body ? { 'Content-Type': 'application/json' } : {},
                    body: options.body ? JSON.stringify(options.body) : undefined,
                    credentials: 'same-origin',
                });
                const result = await response.json();
                if (!response.ok || result.success !== true) throw new Error(result.error || 'Unable to complete this request.');
                return result.data;
            };
            const cartEntries = () => Object.entries(state.cart)
                .map(([key, quantity]) => {
                    let productId = Number(key), size = '', color = '';
                    try {
                        const parsed = JSON.parse(key);
                        if (Array.isArray(parsed)) [productId, size, color] = parsed;
                    } catch (error) {
                        // Numeric keys are the original cart format.
                    }
                    return { key, product: state.products.find(product => product.id === Number(productId)), size, color, quantity: Number(quantity) };
                })
                .filter(entry => entry.product && Number.isInteger(entry.quantity) && entry.quantity > 0);
            const cartAmounts = () => {
                const entries = cartEntries();
                const subtotalCents = entries.reduce((sum, entry) => sum + Math.round(productPrice(entry.product) * entry.quantity * 100), 0);
                const regularSubtotalCents = entries.reduce((sum, entry) => sum + Math.round(Number(entry.product.price) * entry.quantity * 100), 0);
                const discountCents = state.coupon
                    ? Math.min(subtotalCents, state.coupon.discount_type === 'percent'
                        ? Math.round(subtotalCents * Number(state.coupon.discount_value) / 100)
                        : Math.round(Number(state.coupon.discount_value) * 100))
                    : 0;
                let allocatedDiscountCents = 0;
                let taxCents = 0;
                entries.forEach((entry, index) => {
                    const lineCents = Math.round(productPrice(entry.product) * entry.quantity * 100);
                    const lineDiscountCents = index === entries.length - 1
                        ? discountCents - allocatedDiscountCents
                        : Math.min(discountCents - allocatedDiscountCents, subtotalCents > 0 ? Math.round(discountCents * lineCents / subtotalCents) : 0);
                    allocatedDiscountCents += lineDiscountCents;
                    taxCents += Math.round((lineCents - lineDiscountCents) * Number(entry.product.tax_rate) / 100);
                });
                return {
                    subtotal: subtotalCents / 100,
                    saleSavings: Math.max(0, regularSubtotalCents - subtotalCents) / 100,
                    discount: discountCents / 100,
                    tax: taxCents / 100,
                    total: (subtotalCents + taxCents - discountCents) / 100,
                };
            };
            const cartStockIssues = () => {
                const quantities = new Map();
                cartEntries().forEach(entry => {
                    quantities.set(entry.product.id, (quantities.get(entry.product.id) || 0) + entry.quantity);
                });
                return [...quantities.entries()]
                    .map(([productId, quantity]) => ({
                        product: state.products.find(product => product.id === productId),
                        quantity,
                    }))
                    .filter(entry => entry.product && entry.quantity > Number(entry.product.qty));
            };
            const renderCheckoutSummary = () => {
                const entries = cartEntries();
                const amounts = cartAmounts();
                const stockIssues = cartStockIssues();
                const totalQuantity = entries.reduce((sum, entry) => sum + entry.quantity, 0);
                document.getElementById('checkoutOrderSummary').innerHTML = entries.length ? `
                    <div class="store-checkout-summary-heading"><span>Order review</span><span>${totalQuantity} ${totalQuantity === 1 ? 'item' : 'items'}</span></div>
                    <div class="store-checkout-items">${entries.map(({ product, quantity, size, color }) => `
                        <div class="store-checkout-item">
                            <span class="store-checkout-thumb">${product.image_url ? `<img src="${escapeHtml(product.image_url)}" alt="" onerror="this.hidden=true;this.nextElementSibling.classList.remove('d-none')">` : ''}<i class="bi ${iconForCategory(product.category)}${product.image_url ? ' d-none' : ''}" aria-hidden="true"></i></span>
                            <span><span class="store-checkout-item-name">${escapeHtml(product.name)}</span><span class="store-checkout-item-meta d-block">${quantity} × ${money(productPrice(product))}${size || color ? ` · ${escapeHtml([size && `Size: ${size}`, color && `Color: ${color}`].filter(Boolean).join(' · '))}` : ''}</span></span>
                            <strong>${money(productPrice(product) * quantity)}</strong>
                        </div>
                    `).join('')}</div>
                    ${stockIssues.length ? `<p class="store-checkout-stock-warning" role="alert">Update the quantity for ${stockIssues.map(entry => escapeHtml(entry.product.name)).join(', ')}; the current cart quantity exceeds available stock.</p>` : ''}
                    <div class="store-checkout-totals">
                        <div class="store-checkout-total-row"><span>Items subtotal</span><strong>${money(amounts.subtotal)}</strong></div>
                        ${amounts.saleSavings ? `<div class="store-checkout-total-row"><span>Sale savings included</span><strong>${money(amounts.saleSavings)}</strong></div>` : ''}
                        ${amounts.discount ? `<div class="store-checkout-total-row"><span>Coupon ${escapeHtml(state.coupon?.code || '')}</span><strong>−${money(amounts.discount)}</strong></div>` : ''}
                        <div class="store-checkout-total-row"><span>Estimated tax</span><strong>${money(amounts.tax)}</strong></div>
                        <div class="store-checkout-total-row final"><span>Order total</span><strong>${money(amounts.total)}</strong></div>
                    </div>
                ` : '<div class="store-empty"><i class="bi bi-bag" aria-hidden="true"></i><strong>Your cart is empty</strong><span>Add products before checkout.</span></div>';
                document.getElementById('placeOrderButton').disabled = entries.length === 0 || stockIssues.length > 0;
            };
            const setMessage = (host, text, isError = false) => {
                host.innerHTML = text ? `<div class="${isError ? 'store-error' : 'store-success'}"><i class="bi ${isError ? 'bi-exclamation-circle-fill' : 'bi-check-circle-fill'}" aria-hidden="true"></i><span>${escapeHtml(text)}</span></div>` : '';
            };
            const persistCart = () => {
                try {
                    localStorage.setItem(`xisaabiye-store-cart-${shopId}`, JSON.stringify(state.cart));
                } catch (error) {
                    console.error('Unable to save the online store cart.', error);
                }
            };
            const loadCart = () => {
                try {
                    const saved = JSON.parse(localStorage.getItem(`xisaabiye-store-cart-${shopId}`) || '{}');
                    if (saved && typeof saved === 'object' && !Array.isArray(saved)) {
                        for (const [key, quantity] of Object.entries(saved)) {
                            let productId = Number(key);
                            let legacyVariantlessItem = true;
                            try {
                                const parsed = JSON.parse(key);
                                if (Array.isArray(parsed)) {
                                    productId = Number(parsed[0]);
                                    legacyVariantlessItem = parsed.length < 3;
                                } else if (Number.isFinite(parsed)) {
                                    productId = Number(parsed);
                                }
                            } catch (error) {
                                // Numeric keys are the original cart format.
                            }
                            const product = state.products.find(item => item.id === productId);
                            const amount = Number(quantity);
                            if (product && Number.isInteger(amount) && amount > 0 && !(legacyVariantlessItem && (product.sizes.length || product.colors.length))) {
                                state.cart[key] = amount;
                            }
                        }
                    }
                } catch (error) {
                    console.error('Unable to restore the online store cart.', error);
                }
            };
            const renderCategories = () => {
                const allCategories = ['all', ...state.categories];
                document.getElementById('storeCategories').innerHTML = allCategories.map(category => `
                    <button class="store-category${state.category === category ? ' active' : ''}" type="button" data-store-category="${escapeHtml(category)}">
                        ${category === 'all' ? 'All products' : escapeHtml(category)}
                    </button>
                `).join('');
                document.querySelectorAll('[data-store-category]').forEach(button => button.addEventListener('click', () => {
                    state.category = button.dataset.storeCategory;
                    renderCategories();
                    renderProducts();
                }));
            };
            const renderProductCard = (product, badge = '') => {
                const inCart = cartEntries().filter(entry => entry.product.id === product.id).reduce((sum, entry) => sum + entry.quantity, 0);
                const sale = hasSale(product);
                const discount = sale ? Math.round((Number(product.price) - Number(product.sale_price)) / Number(product.price) * 100) : 0;
                const hasOptions = product.sizes.length > 0 || product.colors.length > 0;
                const image = product.image_url
                    ? `<img src="${escapeHtml(product.image_url)}" alt="${escapeHtml(product.name)}" loading="lazy" decoding="async" fetchpriority="low" onerror="this.remove()">`
                    : `<i class="bi ${iconForCategory(product.category)}" aria-hidden="true"></i>`;
                const statusBadge = badge
                    ? `<span class="store-popular-badge">${escapeHtml(badge)}</span>`
                    : product.featured ? '<span class="store-featured-badge">Featured</span>' : '';
                return `
                    <article class="store-product">
                        <button class="store-product-art border-0 p-0" type="button" data-product-detail="${product.id}" aria-label="View ${escapeHtml(product.name)} details">
                            ${image}
                            ${statusBadge}
                            ${sale ? `<span class="store-sale-badge">Save ${discount}%</span>` : ''}
                        </button>
                        <span class="store-product-category">${escapeHtml(product.category || 'General')}</span>
                        <button class="store-product-detail-button store-product-name" type="button" data-product-detail="${product.id}" title="${escapeHtml(product.name)}">${escapeHtml(product.name)}</button>
                        <span class="store-product-stock">${Math.max(0, product.qty - inCart)} available</span>
                        <div class="store-product-footer">
                            <span class="store-product-price ${sale ? 'store-sale-price' : ''}">${money(productPrice(product))}${sale ? `<span class="store-product-old-price">${money(product.price)}</span>` : ''}</span>
                            <button class="store-add-button" type="button" ${hasOptions ? `data-product-detail="${product.id}"` : `data-add-product="${product.id}"`} ${inCart >= product.qty ? 'disabled' : ''}><i class="bi ${hasOptions ? 'bi-sliders' : 'bi-bag-plus'}" aria-hidden="true"></i>${hasOptions ? 'Select options' : 'Add to cart'}</button>
                        </div>
                    </article>
                `;
            };
            const renderProductSection = (hostId, products, badge = '', emptyMessage = 'More products are on the way.') => {
                const host = document.getElementById(hostId);
                host.innerHTML = products.length
                    ? products.map(product => renderProductCard(product, badge)).join('')
                    : `<div class="store-empty" style="grid-column:1/-1"><i class="bi bi-stars" aria-hidden="true"></i><strong>Coming soon</strong><span>${escapeHtml(emptyMessage)}</span></div>`;
            };
            const renderImageGallery = () => {
                const products = [...state.products]
                    .sort((a, b) => Number(Boolean(b.image_url)) - Number(Boolean(a.image_url)) || Number(b.featured) - Number(a.featured))
                    .slice(0, 8);
                document.getElementById('storeGallery').innerHTML = products.map(product => `
                    <button class="store-gallery-card" type="button" data-gallery-product="${product.id}" aria-label="View ${escapeHtml(product.name)}">
                        ${product.image_url
                            ? `<img src="${escapeHtml(product.image_url)}" alt="${escapeHtml(product.name)}" loading="lazy" decoding="async" fetchpriority="low" onerror="this.remove()">`
                            : `<span class="store-gallery-placeholder"><i class="bi ${iconForCategory(product.category)}" aria-hidden="true"></i></span>`}
                        <span class="store-gallery-caption"><strong>${escapeHtml(product.name)}</strong><span>${escapeHtml(product.category || 'Discover')}</span></span>
                    </button>
                `).join('');
            };
            const renderHomeSections = () => {
                const featured = state.products.filter(product => product.featured);
                const featuredFallback = [...state.products]
                    .sort((a, b) => (Number(a.best_seller_rank) || Infinity) - (Number(b.best_seller_rank) || Infinity) || Date.parse(b.created_at) - Date.parse(a.created_at))
                    .slice(0, 4);
                const featuredSection = document.getElementById('featuredSection');
                featuredSection.hidden = state.products.length === 0;
                renderProductSection('featuredProducts', featured.length ? featured.slice(0, 4) : featuredFallback, '', 'The shop has not added any products yet.');
                featuredSection.querySelector('.store-section-heading p').textContent = featured.length
                    ? 'Shop highlights selected by the team.'
                    : 'A few favorites to get you started.';

                const newArrivals = [...state.products]
                    .sort((a, b) => (Date.parse(b.created_at) || b.id) - (Date.parse(a.created_at) || a.id))
                    .slice(0, 4);
                renderProductSection('newArrivalProducts', newArrivals, 'New');

                const bestSellers = [...state.products]
                    .filter(product => Number(product.best_seller_rank) > 0)
                    .sort((a, b) => Number(a.best_seller_rank) - Number(b.best_seller_rank))
                    .slice(0, 4);
                renderProductSection('bestSellerProducts', bestSellers, 'Bestseller', 'Customer favorites will appear here as orders are completed.');
            };
            const showProductDetail = productId => {
                const product = state.products.find(item => item.id === productId);
                if (!product) return;
                state.detailProduct = product;
                const price = productPrice(product);
                const sale = hasSale(product);
                const images = Array.isArray(product.images) && product.images.length
                    ? product.images
                    : product.image_url ? [{ image_url: product.image_url, is_main: true }] : [];
                const mainImage = images.find(image => image.is_main) || images[0];
                document.getElementById('productDetailTitle').textContent = product.name;
                document.getElementById('productDetailBody').innerHTML = `
                    <div class="store-detail-gallery mb-3">
                        ${mainImage ? `<img class="store-detail-image w-100" id="detailProductMainImage" src="${escapeHtml(mainImage.image_url)}" alt="${escapeHtml(product.name)}">` : `<div class="store-detail-placeholder"><i class="bi ${iconForCategory(product.category)}" aria-hidden="true"></i></div>`}
                        ${images.length > 1 ? `<div class="store-detail-thumbnails" role="group" aria-label="Product images">${images.map((image, index) => `<button class="store-detail-thumbnail${image === mainImage ? ' active' : ''}" type="button" data-detail-image="${escapeHtml(image.image_url)}" aria-label="View product image ${index + 1}" aria-pressed="${image === mainImage ? 'true' : 'false'}"><img src="${escapeHtml(image.image_url)}" alt="" loading="lazy"></button>`).join('')}</div>` : ''}
                    </div>
                    <div class="small text-secondary text-uppercase">${escapeHtml(product.category || 'General')}</div>
                    <div class="d-flex align-items-center gap-2 my-2"><strong class="fs-4 ${sale ? 'store-sale-price' : ''}">${money(price)}</strong>${sale ? `<span class="store-product-old-price fs-6">${money(product.price)}</span>` : ''}${sale ? `<span class="store-sale-badge position-static">Save ${Math.round((Number(product.price) - price) / Number(product.price) * 100)}%</span>` : ''}</div>
                    <p class="text-secondary">${escapeHtml(product.description || 'Available now from this store.')}</p>
                    <div class="store-detail-identifiers mb-3">
                        ${product.sku ? `<span><strong>SKU</strong> ${escapeHtml(product.sku)}</span>` : ''}
                        ${product.barcode ? `<span><strong>Barcode</strong> ${escapeHtml(product.barcode)}</span>` : ''}
                    </div>
                    <div class="store-form-grid">
                        ${product.sizes.length ? `<label class="store-form-label">Size<select class="store-input" id="detailProductSize" required><option value="">Choose a size</option>${product.sizes.map(size => `<option value="${escapeHtml(size)}">${escapeHtml(size)}</option>`).join('')}</select></label>` : ''}
                        ${product.colors.length ? `<label class="store-form-label">Color<select class="store-input" id="detailProductColor" required><option value="">Choose a color</option>${product.colors.map(color => `<option value="${escapeHtml(color)}">${escapeHtml(color)}</option>`).join('')}</select></label>` : ''}
                    </div>
                    <div class="store-detail-availability mt-3"><i class="bi bi-check-circle" aria-hidden="true"></i>${product.qty} available · Size and color options share product-level stock.</div>
                    <div class="small text-secondary mt-2">Orders are confirmed by the shop before fulfillment.</div>
                `;
                bootstrap.Modal.getOrCreateInstance(document.getElementById('productDetailModal')).show();
            };
            const addProductToCart = (product, size = '', color = '') => {
                if (!product) return;
                const productQuantity = cartEntries().filter(entry => entry.product.id === product.id).reduce((sum, entry) => sum + entry.quantity, 0);
                if (productQuantity >= product.qty) {
                    document.getElementById('storeMessage').innerHTML = `<div class="store-error"><i class="bi bi-exclamation-circle-fill" aria-hidden="true"></i><span>No more units of ${escapeHtml(product.name)} are available to add.</span></div>`;
                    return;
                }
                const key = cartKey(product.id, size, color);
                state.cart[key] = Number(state.cart[key] || 0) + 1;
                persistCart();
                renderProducts();
                renderCart();
                const detailModal = document.getElementById('productDetailModal');
                if (detailModal.classList.contains('show')) bootstrap.Modal.getOrCreateInstance(detailModal).hide();
            };
            const renderProducts = () => {
                clearTimeout(state.searchTimer);
                state.searchTimer = null;
                const search = state.search.trim().toLowerCase();
                const filtered = state.products.filter(product =>
                    (state.category === 'all' || product.category === state.category) &&
                    (!search || [product.name, product.category, product.barcode, product.description].some(value => String(value || '').toLowerCase().includes(search))) &&
                    (state.minPrice === null || productPrice(product) >= state.minPrice) &&
                    (state.maxPrice === null || productPrice(product) <= state.maxPrice)
                );
                if (state.sort === 'name') filtered.sort((a, b) => a.name.localeCompare(b.name));
                if (state.sort === 'price-low') filtered.sort((a, b) => productPrice(a) - productPrice(b));
                if (state.sort === 'price-high') filtered.sort((a, b) => productPrice(b) - productPrice(a));
                if (state.sort === 'featured') filtered.sort((a, b) => Number(b.featured) - Number(a.featured));
                if (state.sort === 'newest') filtered.sort((a, b) => (Date.parse(b.created_at) || b.id) - (Date.parse(a.created_at) || a.id));
                if (state.sort === 'popular') filtered.sort((a, b) => (Number(a.best_seller_rank) || Infinity) - (Number(b.best_seller_rank) || Infinity));
                document.getElementById('storeResultCount').textContent = `${filtered.length} ${filtered.length === 1 ? 'product' : 'products'}`;
                document.getElementById('storeProducts').innerHTML = filtered.length
                    ? filtered.map(product => renderProductCard(product)).join('')
                    : '<div class="store-empty" style="grid-column:1/-1"><i class="bi bi-search" aria-hidden="true"></i><strong>No products found</strong><span>Try a different search or category.</span></div>';
            };
            const renderCart = () => {
                const entries = cartEntries();
                const amounts = cartAmounts();
                const stockIssues = cartStockIssues();
                const totalQuantities = new Map();
                entries.forEach(entry => totalQuantities.set(entry.product.id, (totalQuantities.get(entry.product.id) || 0) + entry.quantity));
                const quantity = entries.reduce((sum, entry) => sum + entry.quantity, 0);
                renderHomeSections();
                document.getElementById('cartCount').textContent = String(quantity);
                document.getElementById('headerCartCount').textContent = String(quantity);
                document.getElementById('clearCartButton').disabled = entries.length === 0;
                document.getElementById('checkoutButton').disabled = entries.length === 0 || stockIssues.length > 0;
                document.getElementById('mobileCartButton').disabled = entries.length === 0;
                document.getElementById('mobileCartLabel').textContent = quantity ? `View cart · ${quantity} ${quantity === 1 ? 'item' : 'items'}` : 'Your cart is empty';
                document.getElementById('mobileCartTotal').textContent = quantity ? money(amounts.total) : '';
                document.getElementById('cartItems').innerHTML = entries.length ? entries.map(({ product, quantity: count, key, size, color }) => {
                    const productCount = totalQuantities.get(product.id) || 0;
                    const unitPrice = productPrice(product);
                    const outOfStock = productCount > Number(product.qty);
                    return `
                    <div class="store-cart-item">
                        <span class="store-cart-thumb">${product.image_url ? `<img src="${escapeHtml(product.image_url)}" alt="${escapeHtml(product.name)}" loading="lazy" onerror="this.hidden=true;this.nextElementSibling.classList.remove('d-none')">` : ''}<i class="bi ${iconForCategory(product.category)}${product.image_url ? ' d-none' : ''}" aria-hidden="true"></i></span>
                        <div class="store-cart-item-details">
                            <div class="store-cart-item-heading">
                                <span class="store-cart-name" title="${escapeHtml(product.name)}">${escapeHtml(product.name)}</span>
                                <strong class="store-cart-line-total">${money(unitPrice * count)}</strong>
                            </div>
                            <span class="store-cart-unit-price">${hasSale(product) ? `<span class="store-cart-old-price">${money(product.price)}</span>` : ''}${money(unitPrice)} each</span>
                            ${size || color ? `<span class="store-cart-option">${escapeHtml([size && `Size: ${size}`, color && `Color: ${color}`].filter(Boolean).join(' · '))}</span>` : ''}
                            ${outOfStock ? `<span class="store-cart-stock-warning" role="status">Only ${Number(product.qty)} available. Reduce the quantity to continue.</span>` : ''}
                            <div class="store-cart-controls">
                                <span class="store-qty-control" aria-label="Quantity">
                                    <button type="button" data-store-minus="${escapeHtml(key)}" aria-label="Decrease ${escapeHtml(product.name)}"><i class="bi bi-dash" aria-hidden="true"></i></button>
                                    <span>${count}</span>
                                    <button type="button" data-store-plus="${escapeHtml(key)}" aria-label="Increase ${escapeHtml(product.name)}" ${productCount >= product.qty ? 'disabled' : ''}><i class="bi bi-plus" aria-hidden="true"></i></button>
                                </span>
                                <button class="store-remove" type="button" data-store-remove="${escapeHtml(key)}" aria-label="Remove ${escapeHtml(product.name)}"><i class="bi bi-trash3" aria-hidden="true"></i></button>
                            </div>
                        </div>
                    </div>
                `}).join('') : '<div class="store-empty"><i class="bi bi-bag" aria-hidden="true"></i><strong>Your cart is empty</strong><span>Add products to begin an order.</span></div>';
                document.getElementById('cartSummary').innerHTML = entries.length ? `
                    <div class="store-total-row"><span>Subtotal</span><strong>${money(amounts.subtotal)}</strong></div>
                    ${amounts.saleSavings ? `<div class="store-total-row"><span>Sale savings included</span><strong>${money(amounts.saleSavings)}</strong></div>` : ''}
                    ${amounts.discount ? `<div class="store-total-row"><span>Coupon ${escapeHtml(state.coupon?.code || '')}</span><strong>−${money(amounts.discount)}</strong></div>` : ''}
                    <div class="store-total-row"><span>Estimated tax</span><strong>${money(amounts.tax)}</strong></div>
                    <div class="store-total-row final"><span>Order total</span><strong>${money(amounts.total)}</strong></div>
                    <span class="small text-secondary">Delivery charges, if any, are confirmed by the shop.</span>
                ` : '';
                renderCheckoutSummary();
                document.querySelectorAll('[data-store-minus],[data-store-plus],[data-store-remove]').forEach(button => button.addEventListener('click', () => {
                    const key = button.dataset.storeMinus || button.dataset.storePlus || button.dataset.storeRemove;
                    if (button.hasAttribute('data-store-remove') || (button.hasAttribute('data-store-minus') && Number(state.cart[key]) <= 1)) {
                        delete state.cart[key];
                    } else if (button.hasAttribute('data-store-minus')) {
                        state.cart[key] -= 1;
                    } else {
                        const entry = cartEntries().find(item => item.key === key);
                        const productQuantity = entry ? cartEntries().filter(item => item.product.id === entry.product.id).reduce((sum, item) => sum + item.quantity, 0) : 0;
                        if (entry && productQuantity < entry.product.qty) state.cart[key] += 1;
                    }
                    persistCart();
                    renderProducts();
                    renderCart();
                }));
            };
            const statusLabel = (status, fulfillmentMethod) => ({
                pending: 'Awaiting shop confirmation',
                confirmed: 'Confirmed',
                preparing: 'Being prepared',
                ready: fulfillmentMethod === 'pickup' ? 'Ready for pickup' : 'Ready for delivery',
                out_for_delivery: 'Out for delivery',
                completed: 'Completed',
                cancelled: 'Cancelled',
            }[status] || status);
            const renderTrackedOrder = order => {
                const steps = ['pending', 'confirmed', 'preparing', 'ready', 'out_for_delivery', 'completed'];
                const currentIndex = steps.indexOf(order.status);
                const isCancelled = order.status === 'cancelled';
                return `
                    <div class="store-tracking-summary">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <div><span class="small text-secondary">Order</span><div class="fw-bold">${escapeHtml(order.order_code)}</div></div>
                            <span class="store-status-pill">${escapeHtml(statusLabel(order.status, order.fulfillment_method))}</span>
                        </div>
                        <div class="small text-secondary mt-2">${escapeHtml(order.fulfillment_method === 'pickup' ? 'Store pickup' : 'Delivery')} · ${escapeHtml(order.payment_method)}</div>
                        <div class="d-flex justify-content-between small mt-2"><span>Subtotal</span><span>${money(order.subtotal)}</span></div>
                        ${Number(order.discount_amount) ? `<div class="d-flex justify-content-between small"><span>Discount${order.coupon_code ? ` (${escapeHtml(order.coupon_code)})` : ''}</span><span>−${money(order.discount_amount)}</span></div>` : ''}
                        <div class="d-flex justify-content-between small"><span>Tax</span><span>${money(order.tax_total)}</span></div>
                        <div class="d-flex justify-content-between fw-bold mt-1"><span>Total</span><span>${money(order.total)}</span></div>
                        ${order.payment_method === 'EVC Plus' && order.status === 'confirmed' ? `<div class="small mt-2">EVC Plus payment number: <strong>${escapeHtml(order.payment_number || state.shop.phone)}</strong></div>` : ''}
                    </div>
                    <div class="store-tracking-progress">${steps.map((step, index) => `
                        <span class="store-progress-step${!isCancelled && currentIndex >= index ? ' done' : ''}">${escapeHtml(statusLabel(step, order.fulfillment_method))}</span>
                    `).join('')}</div>
                    ${isCancelled ? '<div class="store-error"><i class="bi bi-x-circle" aria-hidden="true"></i><span>This order was cancelled. Contact the shop if you need help.</span></div>' : ''}
                    <div class="small text-secondary fw-bold mb-1">Items</div>
                    ${order.items.map(item => `<div class="d-flex justify-content-between gap-2 py-1 small"><span>${escapeHtml(item.quantity)} × ${escapeHtml(item.product_name)}${item.variant_options ? `<small class="d-block text-secondary">${escapeHtml(item.variant_options)}</small>` : ''}</span><strong>${money(item.line_total)}</strong></div>`).join('')}
                `;
            };
            const initialize = async () => {
                if (!shopId) throw new Error('This store link is incomplete. Ask the shop for its online-store link.');
                const data = await storeRequest('store');
                state.shop = data.shop;
                state.products = data.products;
                state.csrfToken = data.csrf_token;
                const accountData = await storeRequest('account_bootstrap');
                state.customer = accountData.customer;
                const accountLink = document.getElementById('customerAccountLink');
                accountLink.href = `customer.php?shop=${shopId}&view=${state.customer ? 'account' : 'login'}`;
                accountLink.querySelector('span').textContent = state.customer ? 'My account' : 'Sign in';
                document.getElementById('accountCheckoutChoice').disabled = !state.customer;
                document.getElementById('accountCheckoutDescription').textContent = state.customer
                    ? `Signed in as ${state.customer.name}. Orders will appear in your account.`
                    : 'Sign in or create an account to see your order history.';
                document.getElementById('checkoutAccountLink').classList.toggle('d-none', Boolean(state.customer));
                state.categories = [...new Set(state.products.map(product => product.category).filter(Boolean))].sort((a, b) => a.localeCompare(b));
                document.title = `${state.shop.name} | Online Store`;
                document.documentElement.style.setProperty('--store-brand', state.shop.accent_color);
                const colorChannels = state.shop.accent_color.match(/[0-9a-f]{2}/gi)?.map(channel => parseInt(channel, 16)) || [18, 108, 104];
                document.documentElement.style.setProperty('--store-brand-dark', `#${colorChannels.map(channel => Math.round(channel * .44).toString(16).padStart(2, '0')).join('')}`);
                document.documentElement.style.setProperty('--store-brand-deep', `#${colorChannels.map(channel => Math.round(channel * .34).toString(16).padStart(2, '0')).join('')}`);
                document.getElementById('storeName').textContent = state.shop.name;
                document.getElementById('footerStoreName').textContent = state.shop.name;
                document.getElementById('storeHeroTitle').textContent = state.shop.hero_title;
                document.getElementById('storeHeroDescription').textContent = state.shop.hero_description;
                document.getElementById('footerCopyright').textContent = `© ${new Date().getFullYear()} ${state.shop.name}`;
                const footerPhone = document.getElementById('footerStorePhone');
                if (state.shop.phone) {
                    footerPhone.href = `tel:${state.shop.phone.replace(/[^\d+]/g, '')}`;
                    footerPhone.textContent = state.shop.phone;
                    footerPhone.classList.remove('d-none');
                }
                const heroProduct = state.products.find(product => product.featured && product.image_url) || state.products.find(product => product.image_url) || state.products[0];
                if (heroProduct) {
                    document.getElementById('storeHeroProductName').textContent = heroProduct.name;
                    if (heroProduct.image_url) {
                        const heroImage = document.getElementById('storeHeroImage');
                        heroImage.alt = heroProduct.name;
                        heroImage.loading = 'eager';
                        heroImage.decoding = 'async';
                        heroImage.fetchPriority = 'high';
                        heroImage.onerror = () => heroImage.classList.add('d-none');
                        heroImage.onload = () => {
                            heroImage.classList.remove('d-none');
                            document.getElementById('storeHeroPlaceholder').classList.add('d-none');
                        };
                        heroImage.src = heroProduct.image_url;
                    } else {
                        const heroPlaceholder = document.getElementById('storeHeroPlaceholder');
                        heroPlaceholder.className = `store-hero-placeholder bi ${iconForCategory(heroProduct.category)}`;
                    }
                }
                const deliveryRadio = document.querySelector('[name="fulfillment_method"][value="delivery"]');
                const pickupRadio = document.querySelector('[name="fulfillment_method"][value="pickup"]');
                document.getElementById('deliveryChoice').classList.toggle('d-none', !state.shop.delivery_enabled);
                document.getElementById('pickupChoice').classList.toggle('d-none', !state.shop.pickup_enabled);
                deliveryRadio.disabled = !state.shop.delivery_enabled;
                pickupRadio.disabled = !state.shop.pickup_enabled;
                if (!state.shop.delivery_enabled) pickupRadio.checked = true;
                document.getElementById('storeBrandIcon').classList.toggle('d-none', Boolean(state.shop.logo_url));
                if (state.shop.logo_url) {
                    const logo = document.getElementById('storeLogo');
                    logo.alt = `${state.shop.name} logo`;
                    logo.onload = () => logo.classList.remove('d-none');
                    logo.onerror = () => document.getElementById('storeBrandIcon').classList.remove('d-none');
                    logo.src = state.shop.logo_url;
                }
                if (state.shop.phone) {
                    document.getElementById('evcDescription').textContent = `Pay to ${state.shop.phone} after the shop confirms.`;
                } else {
                    document.getElementById('evcChoice').classList.add('d-none');
                }
                loadCart();
                renderCategories();
                renderImageGallery();
                renderHomeSections();
                renderProducts();
                renderCart();
                const orderCode = new URLSearchParams(window.location.search).get('order');
                if (orderCode) {
                    document.querySelector('#trackOrderForm [name="order_code"]').value = orderCode;
                    bootstrap.Modal.getOrCreateInstance(document.getElementById('trackOrderModal')).show();
                }
            };

            document.getElementById('productSearch').addEventListener('input', event => {
                state.search = event.target.value;
                clearTimeout(state.searchTimer);
                state.searchTimer = setTimeout(renderProducts, 150);
            });
            document.getElementById('productSort').addEventListener('change', event => { state.sort = event.target.value; renderProducts(); });
            document.getElementById('minPrice').addEventListener('input', event => { state.minPrice = event.target.value === '' ? null : Number(event.target.value); renderProducts(); });
            document.getElementById('maxPrice').addEventListener('input', event => { state.maxPrice = event.target.value === '' ? null : Number(event.target.value); renderProducts(); });
            document.getElementById('storeMenuToggle').addEventListener('click', event => {
                const button = event.currentTarget;
                const navigation = document.getElementById('storeNavigation');
                const isOpen = button.getAttribute('aria-expanded') === 'true';
                button.setAttribute('aria-expanded', String(!isOpen));
                button.setAttribute('aria-label', isOpen ? 'Open navigation menu' : 'Close navigation menu');
                button.innerHTML = `<i class="bi ${isOpen ? 'bi-list' : 'bi-x-lg'}" aria-hidden="true"></i>`;
                navigation.classList.toggle('is-open', !isOpen);
            });
            document.getElementById('storeNavigation').addEventListener('click', event => {
                if (!(event.target instanceof Element) || !event.target.closest('a')) return;
                document.getElementById('storeNavigation').classList.remove('is-open');
                const button = document.getElementById('storeMenuToggle');
                button.setAttribute('aria-expanded', 'false');
                button.setAttribute('aria-label', 'Open navigation menu');
                button.innerHTML = '<i class="bi bi-list" aria-hidden="true"></i>';
            });
            document.addEventListener('click', event => {
                if (!(event.target instanceof Element)) return;
                const imageButton = event.target.closest('[data-detail-image]');
                if (imageButton) {
                    const mainImage = document.getElementById('detailProductMainImage');
                    if (mainImage) mainImage.src = imageButton.dataset.detailImage;
                    document.querySelectorAll('[data-detail-image]').forEach(button => {
                        const selected = button === imageButton;
                        button.classList.toggle('active', selected);
                        button.setAttribute('aria-pressed', String(selected));
                    });
                    return;
                }
                const button = event.target.closest('[data-product-detail], [data-gallery-product], [data-add-product]');
                if (!button || button.hasAttribute('disabled')) return;
                if (button.dataset.addProduct) {
                    const product = state.products.find(item => item.id === Number(button.dataset.addProduct));
                    if (product) addProductToCart(product);
                    return;
                }
                const productId = Number(button.dataset.productDetail || button.dataset.galleryProduct);
                if (Number.isInteger(productId)) showProductDetail(productId);
            });
            document.getElementById('addDetailProductButton').addEventListener('click', () => {
                if (!state.detailProduct) return;
                const sizeInput = document.getElementById('detailProductSize');
                const colorInput = document.getElementById('detailProductColor');
                if ((sizeInput && !sizeInput.value) || (colorInput && !colorInput.value)) {
                    if (sizeInput && !sizeInput.value) sizeInput.focus();
                    else colorInput.focus();
                    return;
                }
                addProductToCart(state.detailProduct, sizeInput?.value || '', colorInput?.value || '');
            });
            document.getElementById('clearCartButton').addEventListener('click', () => {
                state.cart = {};
                state.coupon = null;
                document.querySelector('#storeCouponForm [name="coupon_code"]').value = '';
                document.getElementById('storeCouponMessage').textContent = '';
                persistCart();
                renderProducts();
                renderCart();
            });
            document.getElementById('mobileCartButton').addEventListener('click', () => document.getElementById('storeCart').scrollIntoView({ behavior: 'smooth', block: 'center' }));
            document.getElementById('storeCouponForm').addEventListener('submit', async event => {
                event.preventDefault();
                const button = document.getElementById('applyCouponButton');
                const message = document.getElementById('storeCouponMessage');
                const code = new FormData(event.currentTarget).get('coupon_code').toString().trim().toUpperCase();
                const amounts = cartAmounts();
                message.textContent = '';
                message.className = 'store-coupon-message';
                if (!code || amounts.subtotal <= 0) {
                    message.textContent = 'Add products and enter a coupon code first.';
                    message.classList.add('error');
                    return;
                }
                button.disabled = true;
                try {
                    const coupon = await storeRequest('validate_coupon', { method: 'POST', body: {
                        csrf_token: state.csrfToken,
                        coupon_code: code,
                        subtotal: amounts.subtotal,
                    } });
                    state.coupon = coupon;
                    message.textContent = `${coupon.code} applied — you save ${money(coupon.discount_amount)}.`;
                    message.classList.add('success');
                    renderCart();
                } catch (error) {
                    state.coupon = null;
                    message.textContent = error.message;
                    message.classList.add('error');
                    renderCart();
                } finally {
                    button.disabled = false;
                }
            });
            document.querySelectorAll('input[name="fulfillment_method"]').forEach(input => input.addEventListener('change', () => {
                const delivery = document.querySelector('input[name="fulfillment_method"]:checked').value === 'delivery';
                const address = document.querySelector('[name="delivery_address"]');
                document.getElementById('deliveryAddressField').classList.toggle('d-none', !delivery);
                address.required = delivery;
            }));
            document.querySelectorAll('input[name="checkout_mode"]').forEach(input => input.addEventListener('change', () => {
                const useAccount = document.querySelector('input[name="checkout_mode"]:checked').value === 'account' && Boolean(state.customer);
                const form = document.getElementById('checkoutForm');
                ['name', 'phone', 'email'].forEach(name => {
                    const field = form.elements[name];
                    field.readOnly = useAccount;
                    if (useAccount) {
                        field.value = name === 'name' ? state.customer.name : name === 'phone' ? state.customer.phone : state.customer.email;
                    }
                });
            }));
            document.getElementById('checkoutForm').addEventListener('submit', async event => {
                event.preventDefault();
                const form = event.currentTarget;
                const button = document.getElementById('placeOrderButton');
                const errorHost = document.getElementById('checkoutError');
                setMessage(errorHost, '');
                button.disabled = true;
                button.innerHTML = '<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>Sending order...';
                const values = new FormData(form);
                const items = cartEntries().map(entry => ({
                    product_id: entry.product.id,
                    quantity: entry.quantity,
                    size: entry.size,
                    color: entry.color,
                }));
                try {
                    const result = await storeRequest('place_order', { method: 'POST', body: {
                        csrf_token: state.csrfToken,
                        name: values.get('name'),
                        phone: values.get('phone'),
                        email: values.get('email'),
                        fulfillment_method: values.get('fulfillment_method'),
                        delivery_address: values.get('delivery_address'),
                        payment_method: values.get('payment_method'),
                        customer_note: values.get('customer_note'),
                        guest_checkout: values.get('checkout_mode') !== 'account',
                        coupon_code: state.coupon?.code || '',
                        website: values.get('website'),
                        items,
                    } });
                    state.cart = {};
                    state.coupon = null;
                    document.querySelector('#storeCouponForm [name="coupon_code"]').value = '';
                    document.getElementById('storeCouponMessage').textContent = '';
                    persistCart();
                    renderCart();
                    renderProducts();
                    bootstrap.Modal.getOrCreateInstance(document.getElementById('checkoutModal')).hide();
                    const trackUrl = new URL(window.location.href);
                    trackUrl.searchParams.set('order', result.order_code);
                    document.getElementById('orderConfirmationBody').innerHTML = `
                        <div class="store-success mb-3"><i class="bi bi-check-circle-fill" aria-hidden="true"></i><span>Your request was sent to <strong>${escapeHtml(state.shop.name)}</strong>. The shop will contact you at ${escapeHtml(values.get('phone'))} to confirm availability.</span></div>
                        <div class="store-tracking-summary">
                            <div class="small text-secondary">Your order code</div>
                            <div class="d-flex align-items-center justify-content-between gap-2 mt-1"><strong class="fs-5" id="confirmedOrderCode">${escapeHtml(result.order_code)}</strong><button class="btn btn-sm btn-outline-secondary" type="button" id="copyOrderCode"><i class="bi bi-copy me-1" aria-hidden="true"></i>Copy</button></div>
                            ${Number(result.discount_amount) ? `<div class="d-flex justify-content-between mt-3"><span>Coupon ${escapeHtml(result.coupon_code)}</span><strong>−${money(result.discount_amount)}</strong></div>` : ''}
                            <div class="d-flex justify-content-between mt-3"><span>Total including tax</span><strong>${money(result.total)}</strong></div>
                            ${result.payment_method === 'EVC Plus' ? `<p class="small mt-3 mb-0">After the shop confirms, send payment to <strong>${escapeHtml(result.payment_number)}</strong>. No payment was collected on this page.</p>` : ''}
                            <p class="small text-secondary mt-3 mb-0">Save your order code and phone number to track this order later.</p>
                        </div>
                        <a class="btn btn-success w-100 mt-3" href="${escapeHtml(trackUrl.toString())}" id="trackNewOrder"><i class="bi bi-box-seam me-1" aria-hidden="true"></i>Track this order</a>
                    `;
                    document.getElementById('copyOrderCode').addEventListener('click', async () => {
                        try {
                            await navigator.clipboard.writeText(result.order_code);
                            document.getElementById('copyOrderCode').innerHTML = '<i class="bi bi-check2 me-1" aria-hidden="true"></i>Copied';
                        } catch (error) {
                            console.error('Unable to copy the online order code.', error);
                            setMessage(errorHost, 'Copy is unavailable in this browser. Please write down the order code.', true);
                        }
                    });
                    bootstrap.Modal.getOrCreateInstance(document.getElementById('orderConfirmationModal')).show();
                    form.reset();
                    document.getElementById('deliveryAddressField').classList.remove('d-none');
                    document.querySelector('[name="delivery_address"]').required = true;
                } catch (error) {
                    setMessage(errorHost, error.message, true);
                } finally {
                    button.disabled = cartEntries().length === 0 || cartStockIssues().length > 0;
                    button.innerHTML = '<i class="bi bi-check2-circle me-1" aria-hidden="true"></i>Place order';
                }
            });
            document.getElementById('trackOrderForm').addEventListener('submit', async event => {
                event.preventDefault();
                const form = event.currentTarget;
                const values = new FormData(form);
                const message = document.getElementById('trackOrderMessage');
                const resultHost = document.getElementById('trackOrderResult');
                setMessage(message, '');
                resultHost.innerHTML = '<div class="text-center text-secondary py-3"><span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>Looking up order...</div>';
                try {
                    const order = await storeRequest('track', { method: 'POST', body: {
                        csrf_token: state.csrfToken,
                        order_code: String(values.get('order_code')).trim(),
                        phone: String(values.get('phone')).trim(),
                    } });
                    resultHost.innerHTML = renderTrackedOrder(order);
                } catch (error) {
                    resultHost.innerHTML = '';
                    setMessage(message, error.message, true);
                }
            });
            document.getElementById('trackOrderModal').addEventListener('shown.bs.modal', () => {
                const code = new URLSearchParams(window.location.search).get('order');
                if (code) document.querySelector('#trackOrderForm [name="order_code"]').value = code;
                document.querySelector('#trackOrderForm [name="phone"]').focus();
            });

            initialize().catch(error => {
                console.error('Unable to load online store.', error);
                document.getElementById('storeMessage').innerHTML = `<div class="store-error"><i class="bi bi-exclamation-circle-fill" aria-hidden="true"></i><span>${escapeHtml(error.message)}</span></div>`;
                document.getElementById('storeProducts').innerHTML = '<div class="store-empty" style="grid-column:1/-1"><i class="bi bi-shop-window" aria-hidden="true"></i><strong>Store unavailable</strong><span>Refresh the page or contact the shop.</span></div>';
            });
        })();
    </script>
</body>
</html>
