<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#071426">
    <title>ReloxGutix | Catálogo Oficial de Relojes</title>
    <style>
        :root {
            color-scheme: dark;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: #071426;
            color: #e8f4ff;
            font-synthesis: none;
            text-rendering: optimizeLegibility;
            --page: #071426;
            --panel: #0c1d32;
            --panel-soft: #102640;
            --line: rgba(165, 194, 219, .15);
            --muted: #9fb3c8;
            --aqua: #6ee7d2;
            --aqua-dark: #133e45;
            --blue: #16395d;
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-width: 320px;
            min-height: 100vh;
            margin: 0;
            background:
                radial-gradient(ellipse at 50% -18%, rgba(32, 91, 135, .42), transparent 55%),
                var(--page);
        }

        button,
        input {
            font: inherit;
        }

        button {
            cursor: pointer;
        }

        button:focus-visible,
        input:focus-visible {
            outline: 2px solid var(--aqua);
            outline-offset: 3px;
        }

        [hidden] {
            display: none !important;
        }

        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }

        .page-width {
            width: min(1180px, calc(100% - 48px));
            margin: 0 auto;
        }

        .site-header {
            min-height: 82px;
            border-bottom: 1px solid var(--line);
            background: rgba(7, 20, 38, .68);
        }

        .header-inner {
            min-height: 82px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            color: #f2f8fc;
            text-decoration: none;
        }

        .brand-mark {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            border: 1px solid rgba(110, 231, 210, .4);
            border-radius: 13px;
            background: linear-gradient(145deg, rgba(110, 231, 210, .17), rgba(22, 57, 93, .6));
            color: var(--aqua);
        }

        .brand-mark svg {
            width: 23px;
            height: 23px;
        }

        .brand-name {
            display: block;
            font-size: .94rem;
            font-weight: 800;
            letter-spacing: .12em;
        }

        .brand-caption {
            display: block;
            margin-top: 3px;
            color: var(--muted);
            font-size: .65rem;
            letter-spacing: .16em;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .trm-indicator {
            padding: 8px 12px;
            border: 1px solid var(--line);
            border-radius: 999px;
            color: #b7c8d8;
            font-size: .78rem;
            white-space: nowrap;
        }

        .trm-indicator strong {
            color: var(--aqua);
            font-weight: 650;
        }

        .cart-trigger {
            min-height: 42px;
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 0 14px;
            border: 1px solid rgba(110, 231, 210, .42);
            border-radius: 12px;
            background: rgba(110, 231, 210, .08);
            color: #eafffb;
            font-weight: 650;
            transition: background .18s ease, border-color .18s ease;
        }

        .cart-trigger:hover {
            border-color: var(--aqua);
            background: rgba(110, 231, 210, .15);
        }

        .cart-trigger svg {
            width: 19px;
            height: 19px;
            color: var(--aqua);
        }

        .cart-count {
            min-width: 21px;
            height: 21px;
            display: grid;
            place-items: center;
            padding: 0 5px;
            border-radius: 999px;
            background: var(--aqua);
            color: #08201f;
            font-size: .72rem;
            font-weight: 800;
        }

        main {
            padding: 58px 0 80px;
        }

        .hero {
            max-width: 760px;
            margin-bottom: 34px;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--aqua);
            font-size: .72rem;
            font-weight: 750;
            letter-spacing: .16em;
            text-transform: uppercase;
        }

        .eyebrow::before {
            width: 20px;
            height: 1px;
            background: var(--aqua);
            content: "";
        }

        h1 {
            margin: 14px 0 10px;
            color: #f1f7fc;
            font-size: clamp(2rem, 5vw, 3.2rem);
            letter-spacing: -.045em;
            line-height: 1.12;
        }

        .hero p {
            max-width: 600px;
            margin: 0;
            color: #a9bbce;
            font-size: 1.02rem;
            line-height: 1.7;
        }

        .catalog-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 22px;
        }

        .search-box {
            width: min(100%, 440px);
            min-height: 48px;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0 14px;
            border: 1px solid var(--line);
            border-radius: 12px;
            background: rgba(12, 29, 50, .85);
            color: var(--muted);
        }

        .search-box:focus-within {
            border-color: rgba(110, 231, 210, .58);
        }

        .search-box svg {
            width: 18px;
            height: 18px;
            flex: 0 0 auto;
        }

        .search-box input {
            width: 100%;
            border: 0;
            outline: 0;
            background: transparent;
            color: #e8f4ff;
            font-size: .92rem;
        }

        .search-box input::placeholder {
            color: #758ba2;
        }

        .result-count {
            color: var(--muted);
            font-size: .82rem;
        }

        .store-notice {
            min-height: 1.4em;
            margin: -8px 0 12px;
            color: var(--aqua);
            font-size: .84rem;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        .product-card {
            min-width: 0;
            overflow: hidden;
            border: 1px solid var(--line);
            border-radius: 17px;
            background: linear-gradient(155deg, rgba(16, 38, 64, .93), rgba(10, 25, 43, .97));
            transition: transform .18s ease, border-color .18s ease, box-shadow .18s ease;
        }

        .product-card:hover {
            transform: translateY(-3px);
            border-color: rgba(110, 231, 210, .35);
            box-shadow: 0 16px 38px rgba(0, 0, 0, .2);
        }

        .product-visual {
            min-height: 176px;
            position: relative;
            display: grid;
            place-items: center;
            overflow: hidden;
            border-bottom: 1px solid rgba(165, 194, 219, .1);
            background:
                radial-gradient(circle at 50% 62%, rgba(42, 102, 133, .4), transparent 48%),
                linear-gradient(150deg, rgba(22, 57, 93, .75), rgba(9, 25, 43, .8));
        }

        .product-visual::before,
        .product-visual::after {
            position: absolute;
            width: 180px;
            height: 180px;
            border: 1px solid rgba(110, 231, 210, .08);
            border-radius: 50%;
            content: "";
        }

        .product-visual::after {
            width: 220px;
            height: 220px;
        }

        .watch-icon {
            width: 88px;
            height: 112px;
            z-index: 1;
            color: #a9d8d5;
            filter: drop-shadow(0 10px 12px rgba(0, 0, 0, .32));
        }

        .brand-tag {
            position: absolute;
            top: 14px;
            left: 15px;
            z-index: 2;
            padding: 6px 9px;
            border: 1px solid rgba(185, 218, 228, .17);
            border-radius: 999px;
            background: rgba(7, 20, 38, .55);
            color: #c9dce8;
            font-size: .68rem;
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        .stock-tag {
            position: absolute;
            right: 14px;
            bottom: 13px;
            z-index: 2;
            color: #aec4d9;
            font-size: .72rem;
        }

        .stock-tag.out {
            color: #f6b6a9;
        }

        .product-content {
            padding: 17px 17px 16px;
        }

        .product-content h2 {
            margin: 0 0 5px;
            color: #f0f6fb;
            font-size: 1.08rem;
            font-weight: 680;
        }

        .product-sku {
            margin: 0;
            color: #849aaf;
            font-size: .76rem;
            letter-spacing: .035em;
        }

        .product-price {
            margin-top: 17px;
            color: #f2f8fc;
            font-size: 1.28rem;
            font-weight: 750;
            letter-spacing: -.02em;
        }

        .product-usd {
            min-height: 1.3em;
            margin: 3px 0 0;
            color: #84d9ce;
            font-size: .78rem;
        }

        .product-action {
            margin-top: 15px;
        }

        .add-button,
        .checkout-button {
            width: 100%;
            min-height: 44px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border: 1px solid transparent;
            border-radius: 10px;
            background: var(--aqua);
            color: #082320;
            font-size: .86rem;
            font-weight: 750;
            transition: background .18s ease, transform .18s ease;
        }

        .add-button:hover:not(:disabled),
        .checkout-button:hover:not(:disabled) {
            transform: translateY(-1px);
            background: #8af0df;
        }

        .add-button:disabled,
        .checkout-button:disabled {
            cursor: not-allowed;
            border-color: var(--line);
            background: #203449;
            color: #8598ab;
        }

        .add-button svg {
            width: 16px;
            height: 16px;
        }

        .empty-results {
            grid-column: 1 / -1;
            padding: 46px 20px;
            border: 1px dashed rgba(165, 194, 219, .2);
            border-radius: 16px;
            color: var(--muted);
            text-align: center;
        }

        .site-footer {
            margin-top: 52px;
            padding-top: 20px;
            border-top: 1px solid var(--line);
            color: #71869b;
            font-size: .78rem;
        }

        .icon-sprite {
            position: absolute;
            width: 0;
            height: 0;
            overflow: hidden;
        }

        .backdrop {
            position: fixed;
            inset: 0;
            z-index: 10;
            background: rgba(1, 8, 17, .7);
            backdrop-filter: blur(3px);
        }

        .cart-drawer {
            width: min(450px, 100%);
            height: 100dvh;
            position: fixed;
            top: 0;
            right: 0;
            z-index: 11;
            display: flex;
            flex-direction: column;
            border-left: 1px solid var(--line);
            background: #0a192a;
            box-shadow: -20px 0 60px rgba(0, 0, 0, .3);
            animation: slide-in .2s ease-out;
        }

        .drawer-header,
        .drawer-footer {
            padding: 20px 22px;
            border-bottom: 1px solid var(--line);
        }

        .drawer-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .drawer-header h2 {
            margin: 0;
            font-size: 1.12rem;
        }

        .drawer-subtitle {
            margin: 5px 0 0;
            color: var(--muted);
            font-size: .79rem;
        }

        .icon-button {
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            border: 1px solid var(--line);
            border-radius: 10px;
            background: rgba(255, 255, 255, .035);
            color: #d7e5ef;
        }

        .icon-button:hover {
            border-color: rgba(110, 231, 210, .45);
            color: var(--aqua);
        }

        .icon-button svg {
            width: 18px;
            height: 18px;
        }

        .cart-items {
            flex: 1;
            overflow-y: auto;
            padding: 8px 22px 20px;
        }

        .cart-empty {
            margin-top: 32px;
            color: var(--muted);
            text-align: center;
        }

        .cart-item {
            padding: 17px 0;
            border-bottom: 1px solid var(--line);
        }

        .cart-item-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
        }

        .cart-item-name {
            margin: 0;
            font-size: .94rem;
            font-weight: 680;
        }

        .cart-item-sku {
            margin: 4px 0 0;
            color: var(--muted);
            font-size: .72rem;
        }

        .cart-item-price {
            margin: 12px 0;
            color: #dce9f2;
            font-size: .85rem;
            font-weight: 650;
        }

        .cart-item-bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .quantity-control {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 4px;
            border: 1px solid var(--line);
            border-radius: 9px;
        }

        .quantity-control button {
            width: 28px;
            height: 28px;
            border: 0;
            border-radius: 6px;
            background: rgba(255, 255, 255, .06);
            color: #dce9f2;
            font-size: 1rem;
        }

        .quantity-control button:hover:not(:disabled) {
            background: var(--aqua-dark);
            color: var(--aqua);
        }

        .quantity-control button:disabled {
            cursor: not-allowed;
            opacity: .38;
        }

        .quantity-value {
            min-width: 14px;
            color: #f2f7fb;
            font-size: .84rem;
            text-align: center;
        }

        .remove-button {
            padding: 6px 0;
            border: 0;
            background: transparent;
            color: #d99a95;
            font-size: .77rem;
        }

        .remove-button:hover {
            color: #ffc4bb;
            text-decoration: underline;
        }

        .cart-line-total {
            color: var(--aqua);
            font-size: .84rem;
            font-weight: 700;
        }

        .drawer-footer {
            border-top: 1px solid var(--line);
            border-bottom: 0;
            background: rgba(5, 15, 27, .65);
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin: 8px 0;
            color: #a9bbce;
            font-size: .84rem;
        }

        .total-row strong {
            color: #eef6fb;
            font-weight: 680;
        }

        .total-row.final {
            margin-top: 13px;
            padding-top: 13px;
            border-top: 1px solid var(--line);
            color: #f3f8fc;
            font-size: .94rem;
        }

        .total-row.final strong {
            color: var(--aqua);
            font-size: 1.03rem;
        }

        .cart-footnote {
            margin: 12px 0 16px;
            color: #8297aa;
            font-size: .72rem;
            line-height: 1.5;
        }

        .storage-notice {
            margin: 0 0 10px;
            color: #f6c875;
            font-size: .75rem;
        }

        .order-backdrop {
            position: fixed;
            inset: 0;
            z-index: 20;
            display: grid;
            place-items: center;
            overflow-y: auto;
            padding: 20px;
            background: rgba(1, 8, 17, .78);
            backdrop-filter: blur(4px);
        }

        .order-dialog {
            width: min(520px, 100%);
            max-height: calc(100dvh - 40px);
            overflow-y: auto;
            padding: 25px;
            border: 1px solid rgba(110, 231, 210, .24);
            border-radius: 18px;
            background: #0c1d32;
            box-shadow: 0 25px 80px rgba(0, 0, 0, .45);
        }

        .order-dialog h2 {
            margin: 0 0 7px;
        }

        .order-code {
            margin: 0 0 20px;
            color: var(--muted);
            font-size: .82rem;
        }

        .order-lines {
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .order-lines li {
            display: flex;
            justify-content: space-between;
            gap: 14px;
            padding: 12px 0;
            border-bottom: 1px solid var(--line);
            color: #dce8f1;
            font-size: .84rem;
        }

        .order-totals {
            margin: 14px 0 18px;
        }

        .demo-note {
            padding: 11px 12px;
            border: 1px solid rgba(246, 200, 117, .2);
            border-radius: 9px;
            background: rgba(120, 78, 9, .12);
            color: #e9c987;
            font-size: .76rem;
            line-height: 1.55;
        }

        .order-close {
            width: 100%;
            min-height: 42px;
            margin-top: 18px;
            border: 1px solid var(--line);
            border-radius: 10px;
            background: rgba(255, 255, 255, .04);
            color: #e8f4ff;
            font-weight: 650;
        }

        .order-close:hover {
            border-color: rgba(110, 231, 210, .5);
        }

        body.no-scroll {
            overflow: hidden;
        }

        @keyframes slide-in {
            from { transform: translateX(14px); opacity: .6; }
            to { transform: translateX(0); opacity: 1; }
        }

        @media (max-width: 900px) {
            .product-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 600px) {
            .page-width {
                width: min(100% - 30px, 480px);
            }

            .site-header,
            .header-inner {
                min-height: 72px;
            }

            .header-inner {
                gap: 10px;
            }

            .brand-mark {
                width: 37px;
                height: 37px;
            }

            .brand-name {
                font-size: .78rem;
            }

            .brand-caption {
                font-size: .58rem;
            }

            .header-actions {
                gap: 8px;
            }

            .trm-indicator {
                max-width: 125px;
                padding: 7px 9px;
                overflow: hidden;
                font-size: .68rem;
                text-overflow: ellipsis;
            }

            .cart-trigger {
                min-height: 39px;
                gap: 6px;
                padding: 0 9px;
                font-size: .78rem;
            }

            main {
                padding-top: 38px;
            }

            .hero {
                margin-bottom: 27px;
            }

            .hero p {
                font-size: .92rem;
            }

            .catalog-toolbar {
                align-items: flex-start;
                flex-direction: column;
                gap: 10px;
            }

            .search-box {
                width: 100%;
            }

            .product-grid {
                grid-template-columns: 1fr;
                gap: 13px;
            }

            .product-card {
                display: grid;
                grid-template-columns: 112px minmax(0, 1fr);
            }

            .product-visual {
                min-height: 100%;
                grid-row: 1;
                border-right: 1px solid rgba(165, 194, 219, .1);
                border-bottom: 0;
            }

            .watch-icon {
                width: 53px;
                height: 76px;
            }

            .product-visual::before {
                width: 130px;
                height: 130px;
            }

            .product-visual::after {
                width: 160px;
                height: 160px;
            }

            .brand-tag {
                top: 8px;
                left: 7px;
                max-width: 96px;
                overflow: hidden;
                padding: 5px 7px;
                font-size: .56rem;
                text-overflow: ellipsis;
                white-space: nowrap;
            }

            .stock-tag {
                right: auto;
                bottom: 8px;
                left: 8px;
                font-size: .63rem;
            }

            .product-content {
                padding: 13px;
            }

            .product-content h2 {
                font-size: .96rem;
            }

            .product-price {
                margin-top: 12px;
                font-size: 1.08rem;
            }

            .product-action {
                margin-top: 11px;
            }

            .add-button {
                min-height: 39px;
                font-size: .76rem;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
</head>
<body>
    <svg class="icon-sprite" aria-hidden="true" focusable="false">
        <symbol id="watch-symbol" viewBox="0 0 100 130">
            <path d="M37 3h26l5 23H32L37 3Zm-5 101h36l-5 23H37l-5-23Z" fill="currentColor" opacity=".8"/>
            <rect x="20" y="23" width="60" height="84" rx="18" fill="#102b43" stroke="currentColor" stroke-width="4"/>
            <circle cx="50" cy="65" r="25" fill="#0a1d30" stroke="currentColor" stroke-width="3"/>
            <path d="M50 47v19l13 8" fill="none" stroke="#6ee7d2" stroke-linecap="round" stroke-width="3"/>
            <circle cx="50" cy="65" r="3" fill="#6ee7d2"/>
        </symbol>
        <symbol id="bag-symbol" viewBox="0 0 24 24">
            <path d="M5 8h14l1 13H4L5 8Z" fill="none" stroke="currentColor" stroke-linejoin="round" stroke-width="1.7"/>
            <path d="M9 9V6a3 3 0 0 1 6 0v3" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.7"/>
        </symbol>
        <symbol id="search-symbol" viewBox="0 0 24 24">
            <circle cx="10.8" cy="10.8" r="6.8" fill="none" stroke="currentColor" stroke-width="1.7"/>
            <path d="m16 16 4.2 4.2" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.7"/>
        </symbol>
        <symbol id="close-symbol" viewBox="0 0 24 24">
            <path d="m6 6 12 12M18 6 6 18" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.8"/>
        </symbol>
        <symbol id="plus-symbol" viewBox="0 0 24 24">
            <path d="M12 5v14M5 12h14" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.8"/>
        </symbol>
    </svg>

    <header class="site-header">
        <div class="page-width header-inner">
            <a class="brand" href="/" aria-label="ReloxGutix, inicio">
                <span class="brand-mark">
                    <svg aria-hidden="true"><use href="#watch-symbol"></use></svg>
                </span>
                <span>
                    <span class="brand-name">RELOXGUTIX</span>
                    <span class="brand-caption">DISTRIBUCIÓN OFICIAL</span>
                </span>
            </a>

            <div class="header-actions">
                <div class="trm-indicator" aria-live="polite">
                    @if ($trmCop !== null && $trmCop > 0)
                        <strong>TRM ref: ${{ number_format($trmCop, 2, ',', '.') }} COP</strong>
                        <span class="sr-only">1 USD = {{ number_format($trmCop, 2, ',', '.') }} COP</span>
                    @else
                        <strong>TRM no disponible</strong>
                        <span class="sr-only">No fue posible consultar una tasa de cambio válida.</span>
                    @endif
                </div>
                <button class="cart-trigger" id="cartToggle" type="button" aria-controls="cartDrawer" aria-expanded="false">
                    <svg aria-hidden="true"><use href="#bag-symbol"></use></svg>
                    <span>Mi carrito</span>
                    <span class="cart-count" id="cartCount">0</span>
                </button>
            </div>
        </div>
    </header>

    <main class="page-width">
        <section class="hero" aria-labelledby="page-title">
            <span class="eyebrow">Relojería seleccionada · Colombia</span>
            <h1 id="page-title">ReloxGutix — Catálogo Oficial de Relojes</h1>
            <p>Distribución y venta de relojería para quienes valoran el diseño, la precisión y la calidad en cada detalle.</p>
        </section>

        <section aria-label="Catálogo">
            <h2 class="sr-only">Catálogo de relojes</h2>
            <div class="catalog-toolbar">
                <label class="search-box">
                    <svg aria-hidden="true"><use href="#search-symbol"></use></svg>
                    <span class="sr-only">Buscar por nombre o marca</span>
                    <input id="catalogSearch" type="search" placeholder="Buscar por nombre o marca..." autocomplete="off">
                </label>
                <span class="result-count" id="resultCount" aria-live="polite"></span>
            </div>
            <p class="store-notice" id="storeNotice" role="status" aria-live="polite"></p>

            <div class="product-grid" id="productGrid">
                @forelse ($relojes as $reloj)
                    <article
                        class="product-card"
                        data-product-card
                        data-name="{{ $reloj->nombre }}"
                        data-brand="{{ $reloj->marca }}"
                    >
                        <div class="product-visual">
                            <span class="brand-tag">{{ $reloj->marca }}</span>
                            <svg class="watch-icon" aria-hidden="true"><use href="#watch-symbol"></use></svg>
                            <span class="stock-tag {{ $reloj->stock > 0 && $reloj->activo ? '' : 'out' }}">
                                {{ $reloj->activo ? ($reloj->stock > 0 ? 'En stock' : 'Agotado') : 'No disponible' }}
                            </span>
                        </div>
                        <div class="product-content">
                            <h2>{{ $reloj->nombre }}</h2>
                            <p class="product-sku">SKU: {{ $reloj->sku }}</p>
                            <div class="product-price">${{ number_format((float) $reloj->precio_cop, 0, ',', '.') }} COP</div>
                            <p class="product-usd">
                                @if ($trmCop !== null && $trmCop > 0)
                                    ≈ US$ {{ number_format((float) $reloj->precio_cop / $trmCop, 2, '.', ',') }}
                                @else
                                    Conversión a USD no disponible
                                @endif
                            </p>
                            <p class="product-sku">Unidades en stock: {{ $reloj->stock }}</p>
                            <div class="product-action">
                                <button
                                    class="add-button"
                                    type="button"
                                    data-add-to-cart
                                    data-product-id="{{ $reloj->id }}"
                                    aria-label="Agregar {{ $reloj->nombre }} al carrito"
                                    @disabled(! $reloj->activo || $reloj->stock < 1)
                                >
                                    <svg aria-hidden="true"><use href="#plus-symbol"></use></svg>
                                    Agregar al carrito
                                </button>
                            </div>
                        </div>
                    </article>
                @empty
                    <p class="empty-results">Aún no hay relojes registrados en el catálogo.</p>
                @endforelse
                <p class="empty-results" id="noSearchResults" hidden>No encontramos relojes con ese nombre o marca.</p>
            </div>
        </section>

        <footer class="site-footer">
            <span>ReloxGutix · Distribución y venta de relojería en Colombia</span>
        </footer>
    </main>

    <div class="backdrop" id="cartBackdrop" hidden></div>
    <aside class="cart-drawer" id="cartDrawer" role="dialog" aria-modal="true" aria-labelledby="cartTitle" hidden>
        <div class="drawer-header">
            <div>
                <h2 id="cartTitle">Carrito de Compras</h2>
                <p class="drawer-subtitle">Revisa tus relojes antes de continuar.</p>
            </div>
            <button class="icon-button" id="cartClose" type="button" aria-label="Cerrar carrito">
                <svg aria-hidden="true"><use href="#close-symbol"></use></svg>
            </button>
        </div>
        <div class="cart-items" id="cartItems"></div>
        <div class="drawer-footer">
            <p class="storage-notice" id="storageNotice" role="status" aria-live="polite"></p>
            <div class="total-row">
                <span>Subtotal (COP)</span>
                <strong id="subtotalCop">$0 COP</strong>
            </div>
            <div class="total-row" id="subtotalUsdRow">
                <span>Subtotal aprox. (USD)</span>
                <strong id="subtotalUsd">—</strong>
            </div>
            <div class="total-row final">
                <span>Total a pagar (COP)</span>
                <strong id="totalCop">$0 COP</strong>
            </div>
            <div class="total-row final" id="totalUsdRow">
                <span>Total aprox. (USD)</span>
                <strong id="totalUsd">—</strong>
            </div>
            <p class="cart-footnote">El total corresponde al valor de los productos; no incluye envío.</p>
            <button class="checkout-button" id="checkoutButton" type="button" disabled>Confirmar Pedido</button>
        </div>
    </aside>

    <div class="order-backdrop" id="orderBackdrop" hidden>
        <section class="order-dialog" role="dialog" aria-modal="true" aria-labelledby="orderTitle">
            <h2 id="orderTitle">Resumen de pedido</h2>
            <p class="order-code" id="orderCode"></p>
            <ul class="order-lines" id="orderLines"></ul>
            <div class="order-totals">
                <div class="total-row final">
                    <span>Total (COP)</span>
                    <strong id="orderTotalCop"></strong>
                </div>
                <div class="total-row" id="orderTotalUsdRow">
                    <span>Total aprox. (USD)</span>
                    <strong id="orderTotalUsd"></strong>
                </div>
            </div>
            <p class="demo-note">Este es un resumen demostrativo. No se envió un pedido ni se reservó o descontó inventario.</p>
            <button class="order-close" id="orderClose" type="button">Volver al catálogo</button>
        </section>
    </div>

    <script>
        const products = @js($relojes->map(fn ($reloj) => [
            'id' => $reloj->id,
            'name' => $reloj->nombre,
            'brand' => $reloj->marca,
            'sku' => $reloj->sku,
            'priceCop' => (float) $reloj->precio_cop,
            'stock' => (int) $reloj->stock,
            'active' => (bool) $reloj->activo,
        ])->values());
        const copPerUsd = @js($trmCop);
        const cartStorageKey = 'reloxgutix-cart-v1';
        const cartToggle = document.getElementById('cartToggle');
        const cartDrawer = document.getElementById('cartDrawer');
        const cartBackdrop = document.getElementById('cartBackdrop');
        const cartItems = document.getElementById('cartItems');
        const cartCount = document.getElementById('cartCount');
        const checkoutButton = document.getElementById('checkoutButton');
        const storageNotice = document.getElementById('storageNotice');
        const storeNotice = document.getElementById('storeNotice');
        const searchInput = document.getElementById('catalogSearch');
        const productCards = [...document.querySelectorAll('[data-product-card]')];
        const noSearchResults = document.getElementById('noSearchResults');
        let cart = restoreCart();
        let noticeTimeout;

        const copFormatter = new Intl.NumberFormat('es-CO', {
            style: 'currency',
            currency: 'COP',
            maximumFractionDigits: 0
        });
        const usdFormatter = new Intl.NumberFormat('en-US', {
            style: 'currency',
            currency: 'USD',
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });

        function priceInCents(product) {
            return Math.round(product.priceCop * 100);
        }

        function formatCop(cents) {
            return `${copFormatter.format(cents / 100)} COP`;
        }

        function formatUsd(cents) {
            if (!Number.isFinite(copPerUsd) || copPerUsd <= 0) {
                return null;
            }

            return usdFormatter.format(cents / 100 / copPerUsd);
        }

        function announce(message) {
            storeNotice.textContent = message;
            window.clearTimeout(noticeTimeout);
            noticeTimeout = window.setTimeout(() => {
                storeNotice.textContent = '';
            }, 4000);
        }

        function restoreCart() {
            try {
                const storedCart = JSON.parse(localStorage.getItem(cartStorageKey) || '{}');
                if (!storedCart || typeof storedCart !== 'object' || Array.isArray(storedCart)) {
                    return {};
                }

                return Object.entries(storedCart).reduce((restored, [id, value]) => {
                    const product = products.find((item) => String(item.id) === id);
                    const quantity = Number(value);
                    if (product && product.active && Number.isInteger(quantity) && quantity > 0 && product.stock > 0) {
                        restored[id] = Math.min(quantity, product.stock);
                    }

                    return restored;
                }, {});
            } catch {
                storageNotice.textContent = 'No fue posible recuperar el carrito guardado en este navegador.';
                return {};
            }
        }

        function persistCart() {
            try {
                localStorage.setItem(cartStorageKey, JSON.stringify(cart));
                storageNotice.textContent = '';
            } catch {
                storageNotice.textContent = 'No fue posible guardar el carrito; seguirá disponible mientras mantengas esta página abierta.';
            }
        }

        function cartRows() {
            return Object.entries(cart)
                .map(([id, quantity]) => ({
                    product: products.find((item) => String(item.id) === id),
                    quantity
                }))
                .filter((row) => row.product && row.quantity > 0);
        }

        function cartTotalCents() {
            return cartRows().reduce((total, row) => total + priceInCents(row.product) * row.quantity, 0);
        }

        function makeTextElement(tag, className, text) {
            const element = document.createElement(tag);
            if (className) {
                element.className = className;
            }
            element.textContent = text;
            return element;
        }

        function makeCartButton(label, text, action, id, disabled = false, className = '') {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = className;
            button.textContent = text;
            button.setAttribute('aria-label', label);
            button.dataset.cartAction = action;
            button.dataset.productId = id;
            button.disabled = disabled;
            return button;
        }

        function renderCart() {
            cartItems.replaceChildren();
            const rows = cartRows();
            const count = rows.reduce((total, row) => total + row.quantity, 0);
            const totalCents = cartTotalCents();
            cartCount.textContent = String(count);
            cartToggle.setAttribute('aria-label', `Abrir carrito, ${count} ${count === 1 ? 'producto' : 'productos'}`);
            checkoutButton.disabled = rows.length === 0;

            if (rows.length === 0) {
                cartItems.append(makeTextElement('p', 'cart-empty', 'Tu carrito está vacío. Agrega un reloj para comenzar.'));
            }

            rows.forEach(({ product, quantity }) => {
                const id = String(product.id);
                const item = document.createElement('article');
                item.className = 'cart-item';

                const top = document.createElement('div');
                top.className = 'cart-item-top';
                const titleBlock = document.createElement('div');
                titleBlock.append(
                    makeTextElement('p', 'cart-item-name', product.name),
                    makeTextElement('p', 'cart-item-sku', `${product.brand} · SKU ${product.sku}`)
                );
                top.append(
                    titleBlock,
                    makeCartButton(`Eliminar ${product.name}`, 'Eliminar', 'remove', id, false, 'remove-button')
                );

                const linePrice = priceInCents(product) * quantity;
                item.append(top);
                item.append(makeTextElement('p', 'cart-item-price', `${formatCop(priceInCents(product))} por unidad`));

                const bottom = document.createElement('div');
                bottom.className = 'cart-item-bottom';
                const quantityControl = document.createElement('div');
                quantityControl.className = 'quantity-control';
                quantityControl.append(
                    makeCartButton(`Disminuir ${product.name}`, '−', 'decrease', id),
                    makeTextElement('span', 'quantity-value', String(quantity)),
                    makeCartButton(`Aumentar ${product.name}`, '+', 'increase', id, quantity >= product.stock)
                );
                bottom.append(
                    quantityControl,
                    makeTextElement('strong', 'cart-line-total', formatCop(linePrice))
                );
                item.append(bottom);
                cartItems.append(item);
            });

            document.getElementById('subtotalCop').textContent = formatCop(totalCents);
            document.getElementById('totalCop').textContent = formatCop(totalCents);
            const totalUsd = formatUsd(totalCents);
            document.getElementById('subtotalUsd').textContent = totalUsd || 'No disponible';
            document.getElementById('totalUsd').textContent = totalUsd || 'No disponible';
            document.getElementById('subtotalUsdRow').hidden = !totalUsd;
            document.getElementById('totalUsdRow').hidden = !totalUsd;
        }

        function filterProducts() {
            const query = searchInput.value.trim().normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLocaleLowerCase('es-CO');
            let visible = 0;

            productCards.forEach((card) => {
                const searchable = `${card.dataset.name} ${card.dataset.brand}`
                    .normalize('NFD')
                    .replace(/[\u0300-\u036f]/g, '')
                    .toLocaleLowerCase('es-CO');
                const matches = searchable.includes(query);
                card.hidden = !matches;
                visible += matches ? 1 : 0;
            });

            document.getElementById('resultCount').textContent = `${visible} ${visible === 1 ? 'reloj' : 'relojes'}`;
            noSearchResults.hidden = visible !== 0 || productCards.length === 0;
        }

        function addProduct(id) {
            const product = products.find((item) => String(item.id) === String(id));
            if (!product || !product.active || product.stock < 1) {
                announce('Este reloj no está disponible para agregar al carrito.');
                return;
            }

            const quantity = cart[id] || 0;
            if (quantity >= product.stock) {
                announce(`Solo hay ${product.stock} unidades disponibles de ${product.name}.`);
                return;
            }

            cart[id] = quantity + 1;
            persistCart();
            renderCart();
            announce(`${product.name} se agregó al carrito.`);
        }

        function openCart() {
            cartDrawer.hidden = false;
            cartBackdrop.hidden = false;
            cartToggle.setAttribute('aria-expanded', 'true');
            document.body.classList.add('no-scroll');
            document.getElementById('cartClose').focus();
        }

        function closeCart(restoreFocus = true) {
            cartDrawer.hidden = true;
            cartBackdrop.hidden = true;
            cartToggle.setAttribute('aria-expanded', 'false');
            document.body.classList.remove('no-scroll');
            if (restoreFocus) {
                cartToggle.focus();
            }
        }

        function showOrderSummary() {
            const rows = cartRows();
            if (rows.length === 0) {
                announce('Agrega al menos un reloj antes de confirmar el pedido.');
                return;
            }

            const orderLines = document.getElementById('orderLines');
            orderLines.replaceChildren();
            rows.forEach(({ product, quantity }) => {
                const line = document.createElement('li');
                line.append(
                    makeTextElement('span', '', `${quantity} × ${product.name}`),
                    makeTextElement('strong', '', formatCop(priceInCents(product) * quantity))
                );
                orderLines.append(line);
            });

            const totalCents = cartTotalCents();
            document.getElementById('orderCode').textContent =
                `Resumen RG-${Date.now().toString(36).toUpperCase()} · ${new Date().toLocaleString('es-CO')}`;
            document.getElementById('orderTotalCop').textContent = formatCop(totalCents);
            const totalUsd = formatUsd(totalCents);
            document.getElementById('orderTotalUsd').textContent = totalUsd || 'No disponible';
            document.getElementById('orderTotalUsdRow').hidden = !totalUsd;

            closeCart(false);
            document.getElementById('orderBackdrop').hidden = false;
            document.body.classList.add('no-scroll');
            document.getElementById('orderClose').focus();
        }

        function closeOrderSummary() {
            document.getElementById('orderBackdrop').hidden = true;
            document.body.classList.remove('no-scroll');
            cartToggle.focus();
        }

        document.getElementById('productGrid').addEventListener('click', (event) => {
            const button = event.target.closest('[data-add-to-cart]');
            if (button) {
                addProduct(button.dataset.productId);
            }
        });

        cartItems.addEventListener('click', (event) => {
            const button = event.target.closest('[data-cart-action]');
            if (!button) {
                return;
            }

            const id = button.dataset.productId;
            const product = products.find((item) => String(item.id) === id);
            if (!product || !cart[id]) {
                return;
            }

            if (button.dataset.cartAction === 'remove' || (button.dataset.cartAction === 'decrease' && cart[id] <= 1)) {
                delete cart[id];
            } else if (button.dataset.cartAction === 'decrease') {
                cart[id] -= 1;
            } else if (button.dataset.cartAction === 'increase' && cart[id] < product.stock) {
                cart[id] += 1;
            }

            persistCart();
            renderCart();
        });

        cartToggle.addEventListener('click', openCart);
        document.getElementById('cartClose').addEventListener('click', () => closeCart());
        cartBackdrop.addEventListener('click', () => closeCart());
        checkoutButton.addEventListener('click', showOrderSummary);
        document.getElementById('orderClose').addEventListener('click', closeOrderSummary);
        document.getElementById('orderBackdrop').addEventListener('click', (event) => {
            if (event.target.id === 'orderBackdrop') {
                closeOrderSummary();
            }
        });
        searchInput.addEventListener('input', filterProducts);
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                if (!document.getElementById('orderBackdrop').hidden) {
                    closeOrderSummary();
                } else if (!cartDrawer.hidden) {
                    closeCart();
                }
            }
        });

        persistCart();
        renderCart();
        filterProducts();
    </script>
</body>
</html>
