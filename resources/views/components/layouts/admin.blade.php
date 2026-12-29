<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin | {{ config('app.name') }}</title>
    <script src="{{ asset('customer/legal-editor.js') }}" data-tinymce-api-key="{{ config('services.tinymce.api_key') }}"></script>
    <style>
        :root { color-scheme: light; font-family: Inter, ui-sans-serif, system-ui, -apple-system, sans-serif; color: #302833; background: #f8f6f3; }
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; }
        a { color: inherit; text-decoration: none; }
        button, input, select, textarea { font: inherit; }
        button:focus-visible, a:focus-visible, input:focus-visible, select:focus-visible, textarea:focus-visible { outline: 3px solid #c99353; outline-offset: 3px; }
        .shell { display: flex; min-height: 100vh; }
        .sidebar { position: sticky; top: 0; width: 252px; height: 100vh; flex-shrink: 0; display: flex; flex-direction: column; overflow-y: auto; padding: 30px 18px 22px; color: #e8e1e5; background: #29212c; }
        .brand { display: flex; align-items: center; gap: 12px; padding: 0 4px; font-size: 15px; font-weight: 750; line-height: 1.25; letter-spacing: -.02em; }
        .brand-mark { display: grid; place-items: center; width: 42px; height: 42px; flex-shrink: 0; border: 1px solid #e1ae6d; border-radius: 13px; background: #e7b779; color: #332331; font-family: Georgia, serif; font-size: 23px; font-weight: 700; }
        .brand small { display: block; margin-top: 5px; color: #b8aab8; font-size: 10px; font-weight: 600; letter-spacing: .12em; text-transform: uppercase; }
        .sidebar-divider { height: 1px; margin: 30px 4px 0; background: #ffffff19; }
        .nav-label { margin: 30px 12px 12px; color: #a596a5; font-size: 10px; text-transform: uppercase; font-weight: 750; letter-spacing: .14em; }
        .nav-link { display: flex; align-items: center; gap: 12px; min-height: 44px; margin-bottom: 5px; padding: 10px 12px; border-radius: 9px; color: #d4cad4; font-size: 13px; font-weight: 600; transition: background .15s, color .15s; }
        .nav-link:hover { background: #ffffff0d; color: #fff; }
        .nav-link.active { background: #584154; color: #fff; box-shadow: inset 3px 0 #e4b374; }
        .nav-icon { display: inline-flex; width: 19px; height: 19px; flex: none; color: #bfaeBD; }
        .nav-icon svg { width: 100%; height: 100%; fill: none; stroke: currentColor; stroke-width: 1.6; stroke-linecap: round; stroke-linejoin: round; }
        .nav-link.active .nav-icon { color: #f0c893; }
        .sidebar-note { margin: auto 4px 0; padding: 24px 10px 12px; color: #a899a8; font-size: 11px; line-height: 1.5; }
        .sidebar-note strong { display: block; color: #e0d4de; font-size: 12px; }
        .logout { padding-top: 8px; border-top: 1px solid #ffffff19; }
        .logout button { width: 100%; border: 0; background: transparent; text-align: left; cursor: pointer; }
        .main { flex: 1; min-width: 0; }
        .topbar { height: 76px; display: flex; align-items: center; justify-content: space-between; gap: 20px; padding: 0 48px; border-bottom: 1px solid #ece7e2; background: #fffefa; color: #817881; font-size: 12px; }
        .topbar-path strong { color: #544957; font-weight: 700; }
        .topbar-path span { padding: 0 9px; color: #c1b6bd; }
        .topbar-user { display: flex; align-items: center; gap: 10px; color: #342a34; font-size: 12px; font-weight: 700; }
        .topbar-user small { display: block; margin-top: 2px; color: #968b94; font-size: 10px; font-weight: 500; }
        .avatar { display: grid; place-items: center; width: 36px; height: 36px; border-radius: 50%; color: #6a4652; background: #f4e4d7; font-family: Georgia, serif; font-size: 16px; text-transform: uppercase; }
        .content { max-width: 1460px; margin: auto; padding: 44px 48px 70px; }
        .eyebrow { color: #a46b38; font-size: 10px; font-weight: 800; letter-spacing: .15em; text-transform: uppercase; }
        h1 { margin: 10px 0 9px; color: #2e2531; font-family: Georgia, 'Times New Roman', serif; font-size: clamp(32px, 4vw, 42px); font-weight: 400; letter-spacing: -.035em; line-height: 1.12; }
        .muted { margin: 0; color: #817780; font-size: 13px; line-height: 1.65; }
        .card { margin-top: 26px; padding: 28px; border: 1px solid #eee9e4; border-radius: 14px; background: #fff; box-shadow: 0 8px 28px #46323b08; }
        .card h2 { margin: 0 0 6px; color: #332a34; font-size: 16px; font-weight: 750; letter-spacing: -.02em; }
        .form-card { max-width: 590px; }
        .field { margin-top: 20px; }
        label, .field-label { display: block; margin-bottom: 8px; color: #4c414b; font-size: 12px; font-weight: 700; }
        input:not([type="checkbox"]), select, textarea { display: block; width: 100%; min-height: 44px; padding: 11px 13px; border: 1px solid #e3dce0; border-radius: 8px; background: #fff; color: #302833; font-size: 13px; }
        input::placeholder, textarea::placeholder { color: #aaa0a8; }
        textarea { resize: vertical; }
        .button { display: inline-flex; align-items: center; justify-content: center; gap: 9px; min-height: 43px; padding: 11px 19px; border: 0; border-radius: 8px; background: #513647; color: #fff; font-size: 12px; font-weight: 750; cursor: pointer; transition: background .15s; }
        .button:hover { background: #3d2936; }
        .button:disabled { opacity: .6; cursor: wait; }
        .button-icon { font-size: 19px; font-weight: 400; line-height: .8; }
        .actions { margin-top: 24px; }
        .error { margin: 7px 0 0; color: #b33647; font-size: 12px; }
        .success { margin-top: 20px; padding: 13px 15px; border: 1px solid #cce9d8; border-radius: 9px; background: #f0faf4; color: #286d4b; font-size: 13px; }
        .warning { border-color: #efdcad; background: #fff8e7; color: #815a20; }
        .login-shell { min-height: 100vh; display: grid; place-items: center; padding: 24px; background: radial-gradient(ellipse at 18% 15%, #745668 0, transparent 38%), radial-gradient(ellipse at 90% 90%, #60483e 0, transparent 37%), #29212c; }
        .login-box { width: min(100%, 450px); padding: 42px; border: 1px solid #ffffff70; border-radius: 18px; background: #fffefa; box-shadow: 0 24px 70px #100b1b55; }
        .login-box .brand { margin-bottom: 44px; }
        .login-box .brand small { color: #978993; }
        .login-box .button { width: 100%; }
        .quick-links { display: flex; gap: 12px; flex-wrap: wrap; margin-top: 24px; }
        .quick-link { padding: 12px 16px; border: 1px solid #e9e1e6; border-radius: 8px; color: #654357; font-size: 12px; font-weight: 700; }
        .quick-link:hover { background: #faf6f7; }
        .checkbox-label { display: flex; align-items: center; gap: 9px; margin: 0; font-size: 12px; cursor: pointer; }
        .checkbox-label input { width: 16px; height: 16px; margin: 0; accent-color: #624455; }
        .page-heading { display: flex; align-items: end; justify-content: space-between; gap: 20px; }
        .page-heading-note { padding: 9px 13px; border: 1px solid #ebe2dc; border-radius: 8px; background: #fffdfa; color: #8f7c80; font-size: 11px; font-weight: 700; white-space: nowrap; }
        .page-heading-note.count-filter { display: inline-flex; align-items: center; cursor: pointer; transition: background .15s, border-color .15s, color .15s; }
        .page-heading-note.count-filter:hover, .page-heading-note.count-filter[aria-pressed="true"] { border-color: #e2c6aa; background: #fbf3e9; color: #765468; }
        .page-heading-note.count-filter:disabled { opacity: .65; cursor: default; }
        .section-heading { display: flex; align-items: flex-start; gap: 13px; }
        .section-icon { display: grid; place-items: center; width: 39px; height: 39px; flex: none; border: 1px solid #f0e2d4; border-radius: 10px; background: #fbf3e9; color: #a16d42; }
        .section-icon svg, .search-icon svg { width: 19px; height: 19px; fill: none; stroke: currentColor; stroke-width: 1.6; stroke-linecap: round; stroke-linejoin: round; }
        .category-form { margin-top: 20px; }
        .category-fields { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr) 170px; align-items: end; gap: 16px; }
        .category-fields .field { margin: 0; }
        .status-field { min-height: 44px; display: flex; align-items: center; padding: 0 13px; border: 1px solid #eee8e6; border-radius: 8px; background: #fcfaf8; }
        .category-form .actions { padding-top: 19px; margin-top: 20px; border-top: 1px solid #f1ece9; }
        .form-actions { display: flex; align-items: center; gap: 16px; }
        .category-list { padding: 0; overflow: hidden; }
        .list-heading { display: flex; align-items: center; justify-content: space-between; gap: 24px; padding: 25px 28px 20px; }
        .list-heading .muted { max-width: 530px; }
        .category-search { width: 280px; max-width: 100%; flex-shrink: 0; }
        .category-search label { margin-bottom: 6px; }
        .search-input { position: relative; }
        .search-icon { position: absolute; top: 50%; left: 13px; display: flex; color: #a79aa2; transform: translateY(-50%); pointer-events: none; }
        .search-input input { padding-left: 41px; background: #fdfcfb; }
        .search-help { margin-top: 6px; font-size: 11px; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; min-width: 720px; border-collapse: collapse; text-align: left; font-size: 13px; }
        th, td { padding: 15px 18px; border-bottom: 1px solid #f1edeb; vertical-align: middle; }
        th:first-child, td:first-child { padding-left: 28px; }
        th:last-child, td:last-child { padding-right: 28px; }
        th { border-top: 1px solid #f1edeb; background: #fbf9f7; color: #9a8d95; font-size: 10px; text-transform: uppercase; font-weight: 750; letter-spacing: .09em; }
        tbody tr:hover { background: #fffdfa; }
        td.category-name { color: #392f38; font-weight: 700; }
        td.subcategory-name { padding-left: 48px; color: #5e535d; font-weight: 600; }
        .subcategory-marker { margin-right: 8px; color: #c3a9a7; }
        .category-type, .parent-name { color: #8a7f87; }
        .table-actions { display: flex; align-items: center; gap: 14px; white-space: nowrap; }
        .text-button { padding: 0; border: 0; background: none; color: #765468; font-size: 12px; font-weight: 700; cursor: pointer; }
        .text-button:hover { color: #3d2936; text-decoration: underline; }
        .text-button.danger { color: #b2545c; }
        .badge { display: inline-flex; align-items: center; gap: 6px; padding: 5px 9px; border-radius: 999px; background: #eef7ef; color: #3f7954; font-size: 10px; font-weight: 750; }
        .badge::before { width: 6px; height: 6px; border-radius: 50%; background: currentColor; content: ''; }
        .badge.inactive { background: #f5f0ef; color: #9b7475; }
        .empty-row { padding: 40px 20px; color: #8a7f87; text-align: center; }
        .table-scroll-hint { display: none; }
        .pagination, .pagination-controls { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
        .pagination { justify-content: space-between; padding: 20px 28px; color: #8a7f87; font-size: 12px; }
        .pagination button { padding: 8px 12px; border: 1px solid #e9e1e6; border-radius: 7px; background: #fff; color: #68495b; font-size: 11px; font-weight: 700; cursor: pointer; }
        .pagination button:disabled { color: #c3b9bf; cursor: default; }
        .quote-modal-backdrop { position: fixed; z-index: 100; inset: 0; display: grid; place-items: center; padding: 24px; background: #20191eaa; }
        .quote-modal-panel { width: min(100%, 760px); max-height: min(90vh, 900px); overflow-y: auto; padding: 30px; border: 1px solid #eee9e4; border-radius: 16px; background: #fffefa; box-shadow: 0 24px 80px #100b1b55; }
        .quote-modal-header { display: flex; align-items: flex-start; justify-content: space-between; gap: 20px; padding-bottom: 20px; border-bottom: 1px solid #eee9e4; }
        .quote-modal-header h2 { margin: 8px 0 5px; color: #332a34; font-family: Georgia, 'Times New Roman', serif; font-size: 25px; font-weight: 400; }
        .quote-modal-close { display: grid; place-items: center; width: 36px; height: 36px; flex: none; border: 1px solid #e9e1e6; border-radius: 8px; background: #fff; color: #68495b; font-size: 22px; cursor: pointer; }
        .quote-modal-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 20px; margin: 24px 0; }
        .quote-modal-field { min-width: 0; overflow-wrap: anywhere; }
        .quote-modal-field-wide { grid-column: 1 / -1; }
        .quote-modal-field dt { margin-bottom: 6px; color: #9a8d95; font-size: 10px; font-weight: 750; letter-spacing: .09em; text-transform: uppercase; }
        .quote-modal-field dd { margin: 0; color: #4c414b; font-size: 13px; line-height: 1.65; }
        .quote-modal-items { display: grid; gap: 6px; margin: 0; padding-left: 20px; }
        .quote-modal-message { white-space: pre-line; }
        .quote-modal-footer { display: flex; justify-content: flex-end; padding-top: 20px; border-top: 1px solid #eee9e4; }
        .dashboard-card { display: flex; justify-content: space-between; gap: 30px; background: linear-gradient(115deg, #fff 60%, #fcf4ec); }
        .dashboard-card .dashboard-title { margin-top: 12px; }
        .dashboard-mark { display: grid; place-items: center; align-self: center; width: 78px; height: 78px; flex-shrink: 0; border: 1px solid #e9d8ca; border-radius: 50%; color: #b78a64; font-family: Georgia, serif; font-size: 36px; }
        .slider-fields { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0 18px; }
        .slider-wide { grid-column: 1 / -1; }
        .slider-help { margin-top: 7px; font-size: 11px; }
        .slider-thumbnail { display: block; width: 106px; height: 60px; border-radius: 7px; object-fit: cover; background: #f1ece9; }
        .current-image { margin-top: 10px; }
        .current-image img { width: min(100%, 240px); height: 110px; border-radius: 8px; }
        .slider-preview { position: relative; overflow: hidden; min-height: 300px; display: flex; align-items: end; border-radius: 12px; background: #29212c; color: #fff; }
        .slider-preview img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
        .slider-preview::after { position: absolute; inset: 0; background: linear-gradient(90deg, #20191ee8, #20191e66); content: ''; }
        .slider-preview-content { position: relative; z-index: 1; max-width: 700px; padding: 36px; overflow-wrap: anywhere; }
        .slider-preview-label { display: inline-block; padding: 7px 10px; border: 1px solid #ffffff50; border-radius: 999px; background: #ffffff20; font-size: 10px; font-weight: 750; letter-spacing: .1em; text-transform: uppercase; }
        .slider-preview h2 { margin: 16px 0 10px; color: #fff; font-family: Georgia, serif; font-size: clamp(26px, 4vw, 40px); font-weight: 400; }
        .slider-preview p { margin: 0 0 20px; color: #f4edf1; line-height: 1.6; white-space: pre-line; }
        .slider-preview .button { cursor: default; }
        .product-section { margin-top: 30px; padding-top: 24px; border-top: 1px solid #f1ece9; }
        .product-section h3 { margin: 0 0 7px; color: #332a34; font-size: 15px; }
        .product-row { display: grid; align-items: end; gap: 12px; }
        .product-row-one { grid-template-columns: minmax(0, 1fr) auto; }
        .product-row-two { grid-template-columns: repeat(2, minmax(0, 1fr)) auto; }
        .product-row-three { grid-template-columns: repeat(3, minmax(0, 1fr)) auto; }
        .product-row > .text-button { min-height: 44px; }
        .product-add { margin-top: 16px; }
        .product-image-list { display: flex; flex-wrap: wrap; gap: 16px; margin-top: 18px; }
        .product-image-item { display: grid; justify-items: start; gap: 8px; }
        .product-image-item img { width: 120px; height: 90px; border-radius: 8px; object-fit: cover; }
        .product-detail-layout { display: grid; grid-template-columns: minmax(0, 2fr) minmax(0, 3fr); gap: 30px; }
        .product-detail-layout > div { min-width: 0; }
        .product-gallery { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); align-content: start; gap: 12px; }
        .product-gallery a:first-child { grid-column: 1 / -1; }
        .product-gallery img { display: block; width: 100%; aspect-ratio: 1; border-radius: 10px; object-fit: cover; }
        .product-description { margin: 0; color: #5e535d; line-height: 1.7; white-space: pre-line; overflow-wrap: anywhere; }
        .product-specifications { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; margin-top: 24px; }
        .product-specifications > div { padding: 16px; border: 1px solid #eee9e4; border-radius: 10px; background: #fbf9f7; overflow-wrap: anywhere; }
        .product-specifications strong { font-size: 13px; }
        .product-options { display: flex; flex-wrap: wrap; gap: 8px; }
        .product-options span { padding: 7px 11px; border: 1px solid #e9e1e6; border-radius: 999px; font-size: 12px; overflow-wrap: anywhere; }
        .product-pricing { min-width: 500px; }
        @media (max-width: 950px) {
            .content { padding-right: 30px; padding-left: 30px; }
            .topbar { padding-right: 30px; padding-left: 30px; }
            .category-fields { grid-template-columns: 1fr 1fr; }
            .status-field { width: fit-content; min-width: 170px; }
            .list-heading { align-items: stretch; flex-direction: column; gap: 16px; }
            .category-search { width: 100%; max-width: 420px; }
        }
        @media (max-width: 700px) {
            .shell { display: block; }
            .sidebar { position: relative; width: 100%; height: auto; display: grid; grid-template-columns: 1fr auto; overflow: visible; padding: 16px 18px 10px; }
            .brand-mark { width: 38px; height: 38px; }
            .sidebar-divider, .sidebar-note, .nav-label { display: none; }
            .sidebar nav { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); grid-column: 1 / -1; gap: 4px; margin: 17px -2px 0; }
            .sidebar nav .nav-link { min-width: 0; margin-bottom: 0; }
            .logout { grid-column: 2; grid-row: 1; padding: 0; border: 0; }
            .logout .nav-link { margin: 0; }
            .topbar { height: 58px; padding: 0 20px; }
            .content { padding: 32px 20px 50px; }
            .card, .login-box { padding: 24px; }
            .category-list { padding: 0; }
            .list-heading { padding: 22px 20px 18px; }
            .table-scroll-hint { display: block; padding: 0 20px 12px; color: #8a7f87; font-size: 11px; }
            .pagination { padding: 18px 20px; }
            .page-heading-note { display: none; }
            .page-heading.count-heading { align-items: flex-start; flex-direction: column; }
            .quote-modal-backdrop { padding: 12px; }
            .quote-modal-panel { max-height: 94vh; padding: 22px; }
            .quote-modal-grid { grid-template-columns: minmax(0, 1fr); gap: 16px; }
            .quote-modal-field-wide { grid-column: auto; }
            .product-detail-layout { grid-template-columns: minmax(0, 1fr); }
            .product-row-three { grid-template-columns: 1fr; gap: 0; }
            .product-row-three > .text-button { justify-self: start; }
        }
        @media (max-width: 480px) {
            .category-fields { grid-template-columns: 1fr; }
            .slider-fields { grid-template-columns: 1fr; }
            .slider-wide { grid-column: auto; }
            .slider-preview-content { padding: 24px; }
            .status-field { width: 100%; }
            .topbar-user small, .dashboard-mark { display: none; }
            .product-row-two { grid-template-columns: 1fr; gap: 0; }
            .product-row-two > .text-button { justify-self: start; }
        }
    </style>
    @livewireStyles
</head>
<body>
    @auth('admin')
        <div class="shell">
            @livewire('admin.navigation')
            <main class="main">
                <header class="topbar">
                    <div class="topbar-path">Admin panel <span>/</span> <strong>Workspace</strong></div>
                    <div class="topbar-user">
                        <span class="avatar" aria-hidden="true">{{ mb_substr(auth('admin')->user()->name, 0, 1) }}</span>
                        <span>{{ auth('admin')->user()->name }}<small>Administrator</small></span>
                    </div>
                </header>
                <div class="content">{{ $slot }}</div>
            </main>
        </div>
    @else
        <main class="login-shell"><div class="login-box">{{ $slot }}</div></main>
    @endauth
    @livewireScripts
</body>
</html>
