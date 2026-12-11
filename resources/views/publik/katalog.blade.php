<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="icon" type="image/png" href="{{ asset('images/Logo sinar sejahtera.png') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Katalog Produk | Toko Listrik Sinar Sejahtera Parepare</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Outfit:wght@700;800;900&family=Poppins:wght@600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        :root {
            --bg-primary: #ffffff;
            --bg-secondary: #f4f7fb;
            --text-primary: #082653;
            --text-secondary: #475569;
            --blue-primary: #082653;
            --red-primary: #991B1B;
            --radius-lg: 20px;
            --radius-full: 999px;
        }

        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f8fafd;
            color: var(--text-primary);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            -webkit-font-smoothing: antialiased;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button {
            font-family: inherit;
            border: none;
            background: none;
            cursor: pointer;
        }

        /* HEADER */
        .top-header {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: #ffffff;
            border-bottom: 1px solid #e8edf4;
            box-shadow: 0 2px 12px rgba(8, 38, 83, 0.04);
        }

        .header-main {
            max-width: 1280px;
            margin: 0 auto;
            padding: 14px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .header-brand-clean {
            display: inline-flex;
            align-items: center;
            gap: 12px;
        }

        .header-bolt-badge {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2.5px solid #D4AF37;
            border-radius: 14px;
            background: #7F1D1D;
            box-shadow: 0 0 15px rgba(212, 175, 55, 0.35);
            flex-shrink: 0;
            transition: transform .25s ease;
        }

        .header-brand-clean:hover .header-bolt-badge {
            transform: scale(1.05);
        }

        .header-brand-info {
            display: flex;
            flex-direction: column;
            gap: 1px;
            white-space: nowrap;
        }

        .header-brand-sub {
            font-family: 'Outfit', sans-serif;
            font-size: 11.5px;
            font-weight: 800;
            letter-spacing: 1.8px;
            color: #082653;
        }

        .header-brand-main {
            font-family: 'Outfit', sans-serif;
            font-size: 21px;
            font-weight: 800;
            letter-spacing: -0.2px;
            line-height: 1.15;
            color: #991B1B;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .header-store-status {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 8px 14px;
            border-radius: 999px;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            font-size: 13px;
            font-weight: 600;
            color: #082653;
        }

        .store-status-left {
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .status-indicator-dot {
            width: 9px;
            height: 9px;
            border-radius: 50%;
            display: inline-block;
        }

        .status-indicator-dot.is-open {
            background: #22c55e;
            box-shadow: 0 0 8px rgba(34, 197, 94, 0.6);
        }

        .status-indicator-dot.is-closed {
            background: #991B1B;
            box-shadow: 0 0 8px rgba(153, 27, 27, 0.5);
        }

        .store-status-pill {
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
        }

        .store-status-pill.pill-open {
            background: #dcfce7;
            color: #15803d;
        }

        .store-status-pill.pill-closed {
            background: #fee2e2;
            color: #991B1B;
        }

        .header-btn-hamburger {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
        }

        .header-btn-hamburger:hover {
            background: #eff5ff;
            border-color: #bfdbfe;
        }

        /* NAV DRAWER */
        .nav-drawer-overlay {
            position: fixed;
            inset: 0;
            background: rgba(8, 22, 52, 0.45);
            backdrop-filter: blur(3px);
            z-index: 1090;
            opacity: 0;
            visibility: hidden;
            transition: all 0.2s ease;
        }

        .nav-drawer-overlay.show {
            opacity: 1;
            visibility: visible;
        }

        .nav-drawer-menu {
            position: fixed;
            top: 76px;
            right: 24px;
            width: 310px;
            max-width: calc(100vw - 32px);
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            padding: 14px;
            box-shadow: 0 24px 60px rgba(8, 38, 83, 0.18);
            display: flex;
            flex-direction: column;
            gap: 6px;
            z-index: 1100;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-8px) scale(0.98);
            transition: all 0.2s ease;
        }

        .nav-drawer-menu.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0) scale(1);
        }

        .drawer-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 14px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            color: #082653;
            transition: background 0.15s ease, color 0.15s ease;
        }

        .drawer-link:hover {
            background: #f1f5f9;
        }

        .drawer-link.active {
            background: #eff5ff;
            color: #082653;
            font-weight: 700;
        }

        .drawer-link-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 24px;
            flex-shrink: 0;
        }

        .badge-fokus {
            margin-left: auto;
            padding: 2px 8px;
            border-radius: 999px;
            background: #fee2e2;
            color: #991B1B;
            font-size: 10.5px;
            font-weight: 800;
            letter-spacing: 0.5px;
        }

        .btn-drawer-login {
            margin-top: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 12px 16px;
            border-radius: 12px;
            background: linear-gradient(135deg, #082653, #082653);
            color: #ffffff;
            font-size: 14px;
            font-weight: 700;
        }

        /* FULL CATALOG PAGE */
        main {
            flex: 1;
        }

        .catalog-page-section {
            padding: 36px 28px 72px;
        }

        .catalog-container {
            max-width: 1280px;
            margin: 0 auto;
            text-align: center;
        }

        .catalog-top-nav-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 18px;
            flex-wrap: wrap;
            gap: 10px;
        }

        .btn-back-home {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            border-radius: 999px;
            background: #ffffff;
            border: 1px solid #dbeafe;
            color: #082653;
            font-size: 13px;
            font-weight: 700;
            transition: all 0.2s ease;
        }

        .btn-back-home:hover {
            background: #eff5ff;
            color: #082653;
            border-color: #93c5fd;
        }

        .catalog-eyebrow {
            display: inline-block;
            padding: 6px 16px;
            border-radius: 999px;
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991B1B;
            font-size: 11.5px;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .catalog-main-title {
            font-family: 'Poppins', sans-serif;
            font-size: clamp(26px, 3.6vw, 38px);
            font-weight: 800;
            color: #082653;
            line-height: 1.2;
            margin-bottom: 10px;
        }

        .catalog-main-sub {
            font-size: 15px;
            line-height: 1.7;
            color: var(--text-secondary);
            max-width: 660px;
            margin: 0 auto 22px;
        }

        .catalog-search-wrap {
            width: 100%;
            max-width: 680px;
            margin: 0 auto 18px;
        }

        .catalog-search-box {
            background: #ffffff;
            border: 1.5px solid #cbd5e1;
            border-radius: var(--radius-full);
            padding: 6px 8px 6px 22px;
            display: flex;
            align-items: center;
            gap: 12px;
            box-shadow: 0 4px 20px rgba(8, 38, 83, 0.06);
            transition: all .25s ease;
        }

        .catalog-search-box:focus-within {
            border-color: #082653;
            box-shadow: 0 0 0 4px rgba(8, 38, 83, 0.15), 0 8px 24px rgba(8, 38, 83, 0.12);
        }

        .search-magnifier-icon {
            flex-shrink: 0;
            color: #94a3b8;
            font-size: 17px;
        }

        .catalog-search-input {
            flex: 1;
            border: none;
            outline: none;
            background: transparent;
            font-family: 'Inter', sans-serif;
            font-size: 15px;
            color: #082653;
        }

        .catalog-search-input::placeholder {
            color: #94a3b8;
        }

        .catalog-search-btn {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: linear-gradient(135deg, #082653, #082653);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
            transition: all .2s ease;
        }

        .catalog-search-btn:hover {
            background: linear-gradient(135deg, #061c3d, #061c3d);
            transform: scale(1.05);
        }

        /* CATEGORY PILLS */
        .category-filter-wrap {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 10px;
            max-width: 960px;
            margin: 0 auto 28px;
        }

        .category-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            border-radius: var(--radius-full);
            font-size: 13.5px;
            font-weight: 700;
            color: #475569;
            background: #ffffff;
            border: 1.5px solid #e2e8f0;
            box-shadow: 0 2px 8px rgba(8, 38, 83, 0.04);
            transition: all .2s ease;
        }

        .category-pill .category-pill-icon {
            color: #082653;
            font-size: 14px;
        }

        .category-pill:hover {
            background: #eff5ff;
            border-color: #bfdbfe;
            color: #082653;
            transform: translateY(-2px);
        }

        .category-pill.active {
            background: linear-gradient(135deg, #082653 0%, #082653 100%);
            color: #ffffff;
            border-color: #082653;
            box-shadow: 0 6px 20px rgba(8, 38, 83, 0.35);
        }

        .category-pill.active .category-pill-icon {
            color: #ffffff;
        }

        /* PRODUCTS GRID */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 24px;
            text-align: left;
        }

        .product-item-card {
            border: 1px solid #e2e8f0;
            border-radius: var(--radius-lg);
            background: #ffffff;
            box-shadow: 0 4px 20px rgba(8, 38, 83, 0.05);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            cursor: pointer;
            transition: all .3s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .product-item-card:hover {
            transform: translateY(-7px);
            border-color: #fecaca;
            box-shadow: 0 16px 36px rgba(8, 38, 83, 0.1), 0 0 20px rgba(153, 27, 27, 0.1);
        }

        .product-img-box {
            height: 205px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #ffffff;
            position: relative;
            overflow: hidden;
            border-bottom: 1px solid #f1f5f9;
        }

        .product-img-box img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            object-position: center;
            padding: 10px;
            box-sizing: border-box;
            transition: transform .4s ease;
        }

        .product-item-card:hover .product-img-box img {
            transform: scale(1.07);
        }

        .product-badge-float {
            position: absolute;
            top: 12px;
            left: 12px;
            padding: 4px 10px;
            border-radius: var(--radius-full);
            background: rgba(255, 255, 255, 0.95);
            border: 1px solid rgba(8, 38, 83, 0.3);
            font-size: 11px;
            font-weight: 800;
            color: #082653;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .product-details {
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            flex: 1;
        }

        .product-name {
            font-family: 'Poppins', sans-serif;
            font-size: 16.5px;
            font-weight: 700;
            line-height: 1.35;
            color: #082653;
            margin-bottom: 8px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .product-price {
            font-family: 'Poppins', sans-serif;
            font-size: 20px;
            font-weight: 800;
            color: #991B1B;
            margin-bottom: 10px;
        }

        .product-meta-shopee {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 14px;
            font-size: 12.5px;
            line-height: 1.3;
        }

        .product-avail-tag {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 3px 9px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 700;
        }

        .product-avail-tag.is-available {
            background: #ecfdf5;
            color: #059669;
        }

        .product-avail-tag.is-empty {
            background: #fef2f2;
            color: #991B1B;
        }

        .product-avail-tag .avail-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .product-sold-tag {
            font-size: 12px;
            font-weight: 600;
            color: #64748b;
            white-space: nowrap;
        }

        .btn-product-ask {
            margin-top: auto;
            width: 100%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 16px;
            border-radius: 12px;
            background: #082653;
            color: #ffffff;
            font-size: 13.5px;
            font-weight: 700;
            transition: background 0.2s ease;
        }

        .btn-product-ask:hover {
            background: #082653;
        }

        .empty-catalog-msg {
            display: none;
            grid-column: 1 / -1;
            padding: 48px 20px;
            text-align: center;
            background: #ffffff;
            border: 1px dashed #cbd5e1;
            border-radius: 20px;
            color: #64748b;
            font-size: 15px;
        }

        /* PRODUCT DETAIL POPUP MODAL (1 PRODUK) */
        .product-detail-overlay {
            position: fixed;
            inset: 0;
            background: rgba(8, 22, 52, 0.6);
            backdrop-filter: blur(5px);
            -webkit-backdrop-filter: blur(5px);
            z-index: 3000;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.22s ease, visibility 0.22s ease;
        }

        .product-detail-overlay.show {
            opacity: 1;
            visibility: visible;
        }

        .product-detail-card {
            background: #ffffff;
            border-radius: 26px;
            width: 100%;
            max-width: 860px;
            max-height: 92vh;
            overflow-y: auto;
            padding: 26px 28px;
            position: relative;
            box-shadow: 0 28px 70px rgba(8, 38, 83, 0.3);
            display: grid;
            grid-template-columns: 1.06fr 0.94fr;
            gap: 28px;
            align-items: center;
            transform: scale(0.96) translateY(10px);
            transition: transform 0.22s ease;
        }

        .product-detail-overlay.show .product-detail-card {
            transform: scale(1) translateY(0);
        }

        .btn-close-pd {
            position: absolute;
            top: 16px;
            right: 18px;
            width: 38px;
            height: 38px;
            border-radius: 12px;
            color: #0e2b6b;
            font-size: 22px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            z-index: 5;
        }

        .btn-close-pd:hover {
            background: #eff5ff;
            color: #082653;
        }

        .pd-main-image-wrap {
            position: relative;
            width: 100%;
            aspect-ratio: 4 / 3;
            border-radius: 18px;
            overflow: hidden;
            background: #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #e2e8f0;
        }

        .pd-category-pill {
            position: absolute;
            top: 14px;
            left: 14px;
            padding: 6px 16px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.96);
            color: #082653;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            box-shadow: 0 4px 12px rgba(8, 38, 83, 0.12);
            z-index: 2;
        }

        .pd-main-img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            object-position: center;
            padding: 12px;
            box-sizing: border-box;
            display: block;
        }

        .pd-fallback-icon {
            display: none;
            align-items: center;
            justify-content: center;
            width: 100%;
            height: 100%;
        }

        .pd-title {
            font-family: 'Poppins', sans-serif;
            font-size: 26px;
            font-weight: 800;
            color: #0b2253;
            line-height: 1.2;
            margin: 0 36px 6px 0;
        }

        .pd-price {
            font-family: 'Poppins', sans-serif;
            font-size: 27px;
            font-weight: 800;
            color: #991B1B;
            line-height: 1.2;
            margin: 0 0 14px;
        }

        .pd-desc {
            font-size: 14px;
            line-height: 1.62;
            color: #1e293b;
            margin: 0 0 18px;
        }

        .pd-spec-box {
            background: #eef4ff;
            border: 1px solid #dbeafe;
            border-radius: 18px;
            padding: 0 18px 16px;
            margin-bottom: 18px;
        }

        .pd-spec-header {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            background: linear-gradient(135deg, #0e2b6b 0%, #15398a 100%);
            color: #ffffff;
            padding: 9px 18px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 700;
            margin-left: -18px;
            margin-bottom: 12px;
        }

        .pd-spec-table {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .pd-spec-row {
            display: grid;
            grid-template-columns: 98px 14px 1fr;
            align-items: baseline;
            font-size: 13.5px;
            line-height: 1.45;
            color: #0b2253;
        }

        .pd-spec-label {
            font-weight: 500;
            color: #1e3a6e;
        }

        .pd-spec-sep {
            text-align: center;
            color: #64748b;
            font-weight: 600;
        }

        .pd-spec-val {
            font-weight: 600;
            color: #0b2253;
        }

        .pd-cta-btn {
            width: 100%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 13px 22px;
            border-radius: 999px;
            background: linear-gradient(135deg, #10327a 0%, #0a2259 100%);
            color: #ffffff;
            font-size: 14.5px;
            font-weight: 700;
            box-shadow: 0 8px 20px rgba(10, 34, 89, 0.24);
        }

        /* FOOTER */
        .site-footer {
            background: #ffffff;
            border-top: 1px solid #e2e8f0;
            padding: 22px 24px;
            text-align: center;
            font-size: 13.5px;
            color: #64748b;
        }

        .site-footer .brand-toko-listrik { color: #082653; }
        .site-footer .brand-sinar,
        .site-footer .brand-sejahtera { color: #991B1B; }

        @media (max-width: 1120px) {
            .products-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        }

        @media (max-width: 820px) {
            .products-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; }
            .product-detail-card { grid-template-columns: 1fr; padding: 18px; gap: 18px; }
            .header-store-status .store-status-city { display: none; }
        }

        @media (max-width: 640px) {
            .header-main {
                min-height: 56px;
                padding: 8px 12px;
                gap: 8px;
            }
            .header-brand-clean {
                gap: 8px;
                flex-shrink: 0;
            }
            .header-bolt-badge {
                width: 36px;
                height: 36px;
                border-radius: 10px;
            }
            .header-bolt-badge svg {
                width: 18px;
                height: 18px;
            }
            .header-brand-sub {
                font-size: 8.5px;
                letter-spacing: 0.8px;
                line-height: 1.2;
            }
            .header-brand-main {
                font-size: 14.5px;
                line-height: 1.15;
            }
        }

        @media (max-width: 540px) {
            .catalog-page-section { padding: 20px 12px 44px; }
            .catalog-main-title { font-size: 24px; }
            .catalog-main-sub { font-size: 13.5px; margin-bottom: 18px; }
            .category-filter-wrap { gap: 8px; margin-bottom: 22px; }
            .category-pill { padding: 8px 13px; font-size: 12.5px; gap: 6px; }

            /* 2 produk per baris di layar HP & tetap rapi responsif */
            .products-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 12px;
            }
            .product-item-card {
                border-radius: 14px;
            }
            .product-item-card:hover {
                transform: none;
            }
            .product-img-box {
                height: auto;
                aspect-ratio: 1 / 1;
            }
            .product-badge-float {
                top: 8px;
                left: 8px;
                padding: 3px 8px;
                font-size: 9.5px;
                letter-spacing: 0.3px;
                max-width: calc(100% - 16px);
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }
            .product-details {
                padding: 11px;
            }
            .product-name {
                font-size: 13.5px;
                line-height: 1.3;
                margin-bottom: 5px;
                min-height: 35px;
            }
            .product-price {
                font-size: 15.5px;
                margin-bottom: 7px;
            }
            .product-meta-shopee {
                gap: 4px;
                margin-bottom: 10px;
                flex-wrap: wrap;
            }
            .product-avail-tag {
                padding: 2px 7px;
                font-size: 10px;
                gap: 4px;
            }
            .product-avail-tag .avail-dot {
                width: 5px;
                height: 5px;
            }
            .product-sold-tag {
                font-size: 10.5px;
            }
            .btn-product-ask {
                padding: 8px 10px;
                font-size: 11.5px;
                border-radius: 9px;
                gap: 5px;
                white-space: nowrap;
            }
            .header-store-status { display: none; }
        }

        @media (max-width: 360px) {
            .catalog-page-section { padding: 18px 8px 40px; }
            .products-grid { gap: 8px; }
            .product-details { padding: 9px; }
            .product-name { font-size: 12.5px; min-height: 32px; }
            .product-price { font-size: 14px; }
            .btn-product-ask { font-size: 10.5px; padding: 7px 6px; }
        }
    </style>
</head>
<body>

@php
    $store = $store ?? \App\Http\Controllers\ProfilTokoController::getProfile();
    $nowWita = \Carbon\Carbon::now('Asia/Makassar');
    $isSunday = $nowWita->isSunday();
    $currentDecHour = $nowWita->hour + ($nowWita->minute / 60);
    $rawBuka = str_replace([':', ' '], '.', $store['buka'] ?? '08.00');
    $rawTutup = str_replace([':', ' '], '.', $store['tutup'] ?? '22.00');
    $bukaDec = floatval($rawBuka) > 0 ? floatval($rawBuka) : 8.0;
    $tutupDec = floatval($rawTutup) > 0 ? floatval($rawTutup) : 22.0;
    $isStoreOpen = !$isSunday && ($currentDecHour >= $bukaDec && $currentDecHour < $tutupDec);
    $jamOperasionalLabel = ($store['buka'] ?? '08.00') . '–' . ($store['tutup'] ?? '22.00');
    $activeCategory = $activeCategory ?? 'semua';
@endphp

<!-- HEADER -->
<header class="top-header">
    <div class="header-main">
        <a href="{{ route('publik.index') }}" class="header-brand-clean">
            <div class="header-bolt-badge">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#D4AF37" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M13 2 4 14h7l-1 8 9-12h-7z"></path></svg>
            </div>
            <div class="header-brand-info">
                <span class="header-brand-sub">TOKO LISTRIK</span>
                <span class="header-brand-main">Sinar Sejahtera</span>
            </div>
        </a>

        <div class="header-actions">
            <div class="header-store-status">
                <div class="store-status-left">
                    <span class="status-indicator-dot {{ $isStoreOpen ? 'is-open' : 'is-closed' }}" id="statusDot"></span>
                    <span class="store-status-city">Toko Parepare:</span>
                </div>
                <span class="store-status-pill {{ $isStoreOpen ? 'pill-open' : 'pill-closed' }}" id="statusPill">
                    {{ $isStoreOpen ? 'Buka (' . $jamOperasionalLabel . ')' : ($isSunday ? 'Tutup (Buka Senin)' : 'Tutup (Buka ' . $jamOperasionalLabel . ')') }}
                </span>
            </div>

            <button type="button" id="headerMenuBtn" class="header-btn-hamburger" aria-label="Buka menu" aria-expanded="false" onclick="toggleNavDrawer()">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#082653" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M4 7h16M4 12h16M4 17h16"></path>
                </svg>
            </button>
        </div>
    </div>

    <!-- DRAWER MENU -->
    <div class="nav-drawer-menu" id="navDrawerMenu">
        <a href="{{ route('publik.index') }}" class="drawer-link">
            <span class="drawer-link-icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#082653" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                    <polyline points="9 22 9 12 15 12 15 22"></polyline>
                </svg>
            </span>
            <span>Beranda</span>
        </a>

        <a href="{{ route('publik.katalog') }}" class="drawer-link active" onclick="toggleNavDrawer(false)">
            <span class="drawer-link-icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor">
                    <rect x="2.5" y="2.5" width="19" height="19" rx="5" fill="#082653" />
                    <circle cx="8" cy="8" r="2.2" fill="#ffffff" />
                    <circle cx="16" cy="8" r="2.2" fill="#ffffff" />
                    <circle cx="8" cy="16" r="2.2" fill="#ffffff" />
                    <circle cx="16" cy="16" r="2.2" fill="#ffffff" />
                </svg>
            </span>
            <span>Katalog Produk</span>
        </a>

        <a href="{{ route('publik.index') }}#profil" class="drawer-link">
            <span class="drawer-link-icon">
                <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="#082653" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="9.5"></circle>
                    <polyline points="12 6.5 12 12 15.5 14"></polyline>
                </svg>
            </span>
            <span>Tentang Toko</span>
        </a>

        <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($store['alamat'] ?? 'Jl. Bau Massepe No.75 Parepare') }}" target="_blank" rel="noopener noreferrer" class="drawer-link">
            <span class="drawer-link-icon">
                <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="#082653" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 21s-7-6.5-7-11.5a7 7 0 0 1 14 0c0 5-7 11.5-7 11.5z"></path>
                    <circle cx="12" cy="9.5" r="2.5"></circle>
                </svg>
            </span>
            <span>Lokasi Google Maps</span>
        </a>

        <a href="https://wa.me/{{ $store['wa_clean'] ?? '6285141366673' }}?text={{ urlencode('Halo ' . ($store['nama'] ?? 'Toko Listrik Sinar Sejahtera') . ', saya ingin bertanya mengenai perlengkapan listrik.') }}" target="_blank" rel="noopener noreferrer" class="drawer-link">
            <span class="drawer-link-icon">
                <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                </svg>
            </span>
            <span>Hubungi via WhatsApp</span>
        </a>

        <a href="{{ url('/login') }}" class="btn-drawer-login">
            <span>Login Owner</span>
            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round">
                <line x1="5" y1="12" x2="19" y2="12"></line>
                <polyline points="12 5 19 12 12 19"></polyline>
            </svg>
        </a>
    </div>
    <div class="nav-drawer-overlay" id="navDrawerOverlay" onclick="toggleNavDrawer(false)"></div>
</header>

<!-- FULL KATALOG CONTENT -->
<main>
    <section class="catalog-page-section" id="produk">
        <div class="catalog-container">
            <div class="catalog-top-nav-row">
                <a href="{{ route('publik.index') }}" class="btn-back-home">
                    <i class="fas fa-arrow-left"></i>
                    <span>Kembali ke Beranda</span>
                </a>
            </div>

            <span class="catalog-eyebrow">KATALOG ELEKTRONIK</span>
            <h1 class="catalog-main-title">Cari Perlengkapan Listrik untuk Rumah &amp; Proyek Anda</h1>
            <p class="catalog-main-sub">
                Lihat ketersediaan produk di Toko Listrik Sinar Sejahtera, Parepare. Ketik nama barang atau pilih kategori di bawah.
            </p>

            <!-- Pencarian -->
            <div class="catalog-search-wrap">
                <div class="catalog-search-box">
                    <i class="fas fa-search search-magnifier-icon"></i>
                    <input type="text" id="catalogSearchInput" class="catalog-search-input" placeholder="Contoh: kabel NYM, lampu LED, MCB, saklar Broco..." autocomplete="off" aria-label="Cari produk listrik">
                    <button type="button" class="catalog-search-btn" id="catalogSearchBtn" aria-label="Tombol cari produk">
                        <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>

            <!-- Filter Kategori (Termasuk Perlengkapan Lainnya) -->
            <div class="category-filter-wrap" id="categoryList">
                <button type="button" class="category-pill {{ $activeCategory === 'semua' ? 'active' : '' }}" data-kategori="semua">
                    <i class="fas fa-th-large category-pill-icon"></i>
                    <span>Semua Produk</span>
                </button>
                @php $hasPerlengkapanLainnya = false; @endphp
                @foreach($kategori as $kat)
                    @php
                        $kn = strtolower(trim($kat->nama_kategori));
                        if ($kn === 'perlengkapan lainnya' || $kn === 'produk lainnya') {
                            $hasPerlengkapanLainnya = true;
                        }
                        $iconClass = 'fas fa-bolt';
                        if (str_contains($kn, 'aksesoris') || str_contains($kn, 'lainnya')) {
                            $iconClass = 'fas fa-briefcase';
                        } elseif (str_contains($kn, 'kabel')) {
                            $iconClass = 'fas fa-wave-square';
                        } elseif (str_contains($kn, 'lampu')) {
                            $iconClass = 'fas fa-lightbulb';
                        } elseif (str_contains($kn, 'alat') || str_contains($kn, 'peralatan')) {
                            $iconClass = 'fas fa-tools';
                        } elseif (str_contains($kn, 'saklar') || str_contains($kn, 'kontak') || str_contains($kn, 'stop')) {
                            $iconClass = 'fas fa-toggle-on';
                        } elseif (str_contains($kn, 'gembok')) {
                            $iconClass = 'fas fa-lock';
                        }
                    @endphp
                    <button type="button" class="category-pill {{ $activeCategory === $kn ? 'active' : '' }}" data-kategori="{{ $kn }}">
                        <i class="{{ $iconClass }} category-pill-icon"></i>
                        <span>{{ $kat->nama_kategori }}</span>
                    </button>
                @endforeach
                @if(!$hasPerlengkapanLainnya)
                    <button type="button" class="category-pill {{ $activeCategory === 'perlengkapan lainnya' ? 'active' : '' }}" data-kategori="perlengkapan lainnya">
                        <i class="fas fa-briefcase category-pill-icon"></i>
                        <span>Perlengkapan Lainnya</span>
                    </button>
                @endif
            </div>

            <!-- Grid Produk -->
            <div class="products-grid" id="produkGrid">
                @forelse($produk as $item)
                    @php
                        $isAvailable = (int) ($item->stok ?? 0) > 0;
                        $terjualCount = (int) ($item->total_terjual ?? 0);
                        $terjualLabel = $terjualCount >= 1000
                            ? rtrim(rtrim(number_format($terjualCount / 1000, 1, ',', '.'), '0'), ',') . 'RB'
                            : number_format($terjualCount, 0, ',', '.');
                    @endphp
                    <article class="product-item-card"
                             data-product-id="{{ $item->id_produk }}"
                             data-kategori="{{ strtolower(trim(optional($item->kategori)->nama_kategori ?? '')) }}"
                             onclick="openProductDetailModal({{ $item->id_produk }})"
                             role="button"
                             tabindex="0"
                             aria-label="Lihat detail {{ $item->nama_produk }}">
                        <div class="product-img-box">
                            <span class="product-badge-float">
                                {{ optional($item->kategori)->nama_kategori ?? 'PRODUK LISTRIK' }}
                            </span>
                            @if($item->foto_produk)
                                <img src="{{ asset('storage/' . $item->foto_produk) }}"
                                     alt="{{ $item->nama_produk }}"
                                     loading="lazy"
                                     onerror="this.style.display='none';this.nextElementSibling.style.display='block';">
                                <svg style="display:none;" width="56" height="56" viewBox="0 0 24 24" fill="none" stroke="#082653" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18h6M10 21h4"></path><path d="M12 3a6 6 0 0 0-3.500 10.900c.6.5 1 1.200 1 2.100h5c0-.9.4-1.600 1-2.100A6 6 0 0 0 12 3z" fill="#082653" fill-opacity="0.2"></path></svg>
                            @else
                                <svg width="56" height="56" viewBox="0 0 24 24" fill="none" stroke="#082653" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18h6M10 21h4"></path><path d="M12 3a6 6 0 0 0-3.500 10.900c.6.5 1 1.200 1 2.100h5c0-.9.4-1.600 1-2.100A6 6 0 0 0 12 3z" fill="#082653" fill-opacity="0.2"></path></svg>
                            @endif
                        </div>

                        <div class="product-details">
                            <h3 class="product-name" title="{{ $item->nama_produk }}">{{ $item->nama_produk }}</h3>

                            <div class="product-price">
                                Rp {{ number_format($item->harga_jual, 0, ',', '.') }}
                            </div>

                            <div class="product-meta-shopee">
                                <span class="product-avail-tag {{ $isAvailable ? 'is-available' : 'is-empty' }}">
                                    <span class="avail-dot"></span>{{ $isAvailable ? 'Tersedia' : 'Habis' }}
                                </span>
                                <span class="product-sold-tag">{{ $terjualLabel }} terjual</span>
                            </div>

                            <a href="https://wa.me/{{ $store['wa_clean'] ?? '6285141366673' }}?text={{ urlencode('Halo ' . ($store['nama'] ?? 'Toko Listrik Sinar Sejahtera') . ', saya ingin bertanya/memesan produk: ' . $item->nama_produk) }}"
                               target="_blank" rel="noopener noreferrer"
                               onclick="event.stopPropagation();"
                               class="btn-product-ask">
                                <i class="fab fa-whatsapp"></i> Pesan via WhatsApp
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="empty-catalog-msg" style="display: block;">
                        <p>Belum ada produk yang tersedia saat ini.</p>
                    </div>
                @endforelse

                <div class="empty-catalog-msg" id="pesanKosong">
                    <p>Tidak ada produk yang cocok dengan pencarian atau kategori ini.</p>
                </div>
            </div>
        </div>
    </section>
</main>

<footer class="site-footer">
    <p>&copy; {{ date('Y') }} <strong><span class="brand-toko-listrik">Toko Listrik</span> <span class="brand-sinar">Sinar</span> <span class="brand-sejahtera">Sejahtera</span></strong>. Semua Hak Dilindungi.</p>
</footer>

<!-- MODAL DETAIL 1 PRODUK -->
<div class="product-detail-overlay" id="productDetailModal" role="dialog" aria-modal="true" aria-labelledby="pdTitle">
    <div class="product-detail-card">
        <button type="button" class="btn-close-pd" id="btnClosePdModal" aria-label="Tutup detail produk">
            <i class="fas fa-times"></i>
        </button>

        <div class="pd-gallery-col">
            <div class="pd-main-image-wrap">
                <span class="pd-category-pill" id="pdCategory">PRODUK</span>
                <img src="" alt="" id="pdMainImg" class="pd-main-img">
                <div class="pd-fallback-icon" id="pdFallbackIcon" aria-hidden="true">
                    <svg width="72" height="72" viewBox="0 0 24 24" fill="none" stroke="#082653" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18h6M10 21h4"></path><path d="M12 3a6 6 0 0 0-3.500 10.900c.6.5 1 1.200 1 2.100h5c0-.9.4-1.600 1-2.100A6 6 0 0 0 12 3z" fill="#082653" fill-opacity="0.2"></path></svg>
                </div>
            </div>
        </div>

        <div class="pd-info-col">
            <h2 class="pd-title" id="pdTitle">Nama Produk</h2>
            <div class="pd-price" id="pdPrice">Rp 0</div>
            <p class="pd-desc" id="pdDesc"></p>

            <div class="pd-spec-box">
                <div class="pd-spec-header">
                    <i class="fas fa-clipboard-list"></i>
                    <span>Spesifikasi Produk</span>
                </div>
                <div class="pd-spec-table" id="pdSpecTable"></div>
            </div>

            <button type="button" class="pd-cta-btn" id="btnPdLihatLainnya">
                <i class="fas fa-shopping-bag"></i>
                <span>Lihat Produk Lainnya</span>
                <i class="fas fa-chevron-right" style="font-size: 12px;"></i>
            </button>
        </div>
    </div>
</div>

@php
    $popupProducts = $produk->map(function ($item) {
        $nama = (string) ($item->nama_produk ?? '');
        $namaLower = strtolower($nama);
        $katNama = strtoupper(trim((string) (optional($item->kategori)->nama_kategori ?? 'PRODUK LISTRIK')));
        $satuan = (string) ($item->satuan ?? 'Pcs');

        if (str_contains($namaLower, 'gembok')) {
            preg_match('/(\d+)\s*(mm)?/i', $nama, $m);
            $ukuran = !empty($m[1]) ? $m[1] . ' mm' : 'Standar';
            $specs = [
                ['label' => 'Ukuran', 'value' => $ukuran],
                ['label' => 'Material', 'value' => 'Besi Berkualitas'],
                ['label' => 'Silinder', 'value' => 'Kuningan Anti Karat'],
                ['label' => 'Kunci', 'value' => '2 Buah'],
                ['label' => 'Penggunaan', 'value' => 'Pintu, Pagar, dan Lainnya'],
            ];
        } elseif (str_contains($namaLower, 'kabel')) {
            $specs = [
                ['label' => 'Kategori', 'value' => optional($item->kategori)->nama_kategori ?? 'Kabel'],
                ['label' => 'Konduktor', 'value' => 'Tembaga Murni Standar SNI'],
                ['label' => 'Isolasi', 'value' => 'PVC Ganda Tahan Panas'],
                ['label' => 'Satuan', 'value' => $satuan],
                ['label' => 'Penggunaan', 'value' => 'Instalasi Listrik Rumah & Proyek'],
            ];
        } elseif (str_contains($namaLower, 'lampu') || str_contains($namaLower, 'led') || str_contains($namaLower, 'pijar')) {
            $tipe = str_contains($namaLower, 'pijar') ? 'Lampu Pijar' : 'Lampu LED Hemat Energi';
            $specs = [
                ['label' => 'Kategori', 'value' => optional($item->kategori)->nama_kategori ?? 'Lampu'],
                ['label' => 'Tipe', 'value' => $tipe],
                ['label' => 'Fitting', 'value' => 'E27 Standar'],
                ['label' => 'Satuan', 'value' => $satuan],
                ['label' => 'Penggunaan', 'value' => 'Penerangan Rumah & Usaha'],
            ];
        } elseif (str_contains($namaLower, 'seri') || str_contains($namaLower, 'engkel') || str_contains($namaLower, 'steker') || str_contains($namaLower, 'pitting') || str_contains($namaLower, 'fitting') || str_contains($namaLower, 'saklar') || str_contains($namaLower, 'ob') || str_contains($namaLower, 'ib')) {
            $specs = [
                ['label' => 'Kategori', 'value' => optional($item->kategori)->nama_kategori ?? 'Perlengkapan Listrik'],
                ['label' => 'Material', 'value' => 'Bahan Kuat & Tahan Panas'],
                ['label' => 'Standar', 'value' => 'SNI (Original)'],
                ['label' => 'Satuan', 'value' => $satuan],
                ['label' => 'Penggunaan', 'value' => 'Instalasi Listrik Rumah & Gedung'],
            ];
        } else {
            $specs = [
                ['label' => 'Kategori', 'value' => optional($item->kategori)->nama_kategori ?? 'Perlengkapan Listrik'],
                ['label' => 'Kode Produk', 'value' => (string) ($item->kode_barang ?? ('ELV-' . $item->id_produk))],
                ['label' => 'Satuan', 'value' => $satuan],
                ['label' => 'Standar', 'value' => 'Original Berstandar SNI'],
                ['label' => 'Penggunaan', 'value' => 'Kebutuhan Rumah & Proyek'],
            ];
        }

        return [
            'id' => (int) $item->id_produk,
            'nama' => $nama,
            'kategori' => $katNama,
            'harga' => 'Rp ' . number_format((float) $item->harga_jual, 0, ',', '.'),
            'deskripsi' => (string) $item->deskripsi,
            'foto' => $item->foto_produk ? asset('storage/' . $item->foto_produk) : null,
            'specs' => $specs,
        ];
    })->values();
@endphp

<script>
function toggleNavDrawer(forceState) {
    const drawer = document.getElementById('navDrawerMenu');
    const overlay = document.getElementById('navDrawerOverlay');
    const btn = document.getElementById('headerMenuBtn');
    if (!drawer || !overlay) return;
    const shouldOpen = (typeof forceState === 'boolean') ? forceState : !drawer.classList.contains('show');
    drawer.classList.toggle('show', shouldOpen);
    overlay.classList.toggle('show', shouldOpen);
    if (btn) btn.setAttribute('aria-expanded', shouldOpen ? 'true' : 'false');
}

// FILTER KATEGORI & PENCARIAN
let kategoriAktif = @json($activeCategory ?: 'semua');
let kataKunciCari = '';

const searchInput = document.getElementById('catalogSearchInput');
const searchBtn = document.getElementById('catalogSearchBtn');

function filterProduk() {
    const semuaProduk = document.querySelectorAll('.product-item-card');
    let jumlahTampil = 0;

    semuaProduk.forEach(function (produk) {
        const kategori = (produk.dataset.kategori || '').toLowerCase();
        const namaProduk = (produk.querySelector('.product-name')?.textContent || '').toLowerCase();

        const cocokKategori = kategoriAktif === 'semua' || kategori === kategoriAktif;
        const cocokCari = kataKunciCari === '' || namaProduk.includes(kataKunciCari) || kategori.includes(kataKunciCari);

        if (cocokKategori && cocokCari) {
            produk.style.display = '';
            jumlahTampil++;
        } else {
            produk.style.display = 'none';
        }
    });

    const pesanKosong = document.getElementById('pesanKosong');
    if (pesanKosong) {
        pesanKosong.style.display = jumlahTampil === 0 ? 'block' : 'none';
    }
}

if (searchInput) {
    searchInput.addEventListener('input', function () {
        kataKunciCari = this.value.trim().toLowerCase();
        filterProduk();
    });
    searchInput.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            kataKunciCari = this.value.trim().toLowerCase();
            filterProduk();
        }
    });
}

if (searchBtn) {
    searchBtn.addEventListener('click', function () {
        if (searchInput) {
            kataKunciCari = searchInput.value.trim().toLowerCase();
            filterProduk();
        }
    });
}

document.querySelectorAll('.category-pill').forEach(function (button) {
    button.addEventListener('click', function () {
        kategoriAktif = button.dataset.kategori || 'semua';
        document.querySelectorAll('.category-pill').forEach(function (item) {
            item.classList.remove('active');
        });
        button.classList.add('active');
        filterProduk();
    });
});

// Terapkan filter awal jika dibuka dengan ?kategori=...
filterProduk();

// POPUP DETAIL 1 PRODUK
const catalogProductsData = @json($popupProducts);
const pdModal = document.getElementById('productDetailModal');
const btnClosePdModal = document.getElementById('btnClosePdModal');
const btnPdLihatLainnya = document.getElementById('btnPdLihatLainnya');

function renderProductDetail(index) {
    if (!catalogProductsData || catalogProductsData.length === 0) return;
    const item = catalogProductsData[index];
    if (!item) return;

    document.getElementById('pdCategory').textContent = item.kategori || 'PRODUK';
    document.getElementById('pdTitle').textContent = item.nama || '';
    document.getElementById('pdPrice').textContent = item.harga || 'Rp 0';
    document.getElementById('pdDesc').textContent = item.deskripsi || '';

    const elImg = document.getElementById('pdMainImg');
    const elFallback = document.getElementById('pdFallbackIcon');
    if (item.foto) {
        elImg.src = item.foto;
        elImg.alt = item.nama || 'Foto produk';
        elImg.style.display = 'block';
        elFallback.style.display = 'none';
        elImg.onerror = function () {
            elImg.style.display = 'none';
            elFallback.style.display = 'flex';
        };
    } else {
        elImg.style.display = 'none';
        elFallback.style.display = 'flex';
    }

    const elSpecTable = document.getElementById('pdSpecTable');
    elSpecTable.textContent = '';
    (item.specs || []).forEach(function (spec) {
        const row = document.createElement('div');
        row.className = 'pd-spec-row';

        const lbl = document.createElement('span');
        lbl.className = 'pd-spec-label';
        lbl.textContent = spec.label || '';

        const sep = document.createElement('span');
        sep.className = 'pd-spec-sep';
        sep.textContent = ':';

        const val = document.createElement('span');
        val.className = 'pd-spec-val';
        val.textContent = spec.value || '-';

        row.appendChild(lbl);
        row.appendChild(sep);
        row.appendChild(val);
        elSpecTable.appendChild(row);
    });
}

function openProductDetailModal(productId) {
    const idx = catalogProductsData.findIndex(function (p) { return Number(p.id) === Number(productId); });
    if (idx === -1 || !pdModal) return;
    renderProductDetail(idx);
    pdModal.classList.add('show');
    document.body.style.overflow = 'hidden';
}

function closeProductDetailModal() {
    if (!pdModal) return;
    pdModal.classList.remove('show');
    document.body.style.overflow = '';
}

if (btnClosePdModal) btnClosePdModal.addEventListener('click', closeProductDetailModal);
if (btnPdLihatLainnya) btnPdLihatLainnya.addEventListener('click', closeProductDetailModal);
if (pdModal) {
    pdModal.addEventListener('click', function (e) {
        if (e.target === pdModal) closeProductDetailModal();
    });
}

document.querySelectorAll('.product-item-card').forEach(function (card) {
    card.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            const pid = card.getAttribute('data-product-id');
            if (pid) openProductDetailModal(pid);
        }
    });
});

window.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
        toggleNavDrawer(false);
        closeProductDetailModal();
    }
});
</script>
</body>
</html>
