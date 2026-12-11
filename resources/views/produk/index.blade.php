<!doctype html>
<html lang="id">
<head><link rel="icon" type="image/png" href="{{ asset('images/Logo sinar sejahtera.png') }}">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Listrik Sinar Sejahtera</title>

    <!-- Google Fonts: Inter & Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700;800&display=swap">

    <style>
        /* ==========================================================================
           RESET & VARIABEL DESAIN
           ========================================================================== */
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --bg-page: #f4f5f7;
            --sidebar-bg: #ffffff;
            --primary-blue: #082653;
            --primary-blue-hover: #061c3d;
            --primary-blue-soft: #eff5ff;
            --primary-blue-border: #dbeafe;
            --orange: #082653;
            --orange-soft: #eff5ff;
            --orange-warm: #f8fbff;
            --orange-border: #dbeafe;
            --orange-text: #082653;
            --text-dark: #14161b;
            --text-muted: #5b616e;
            --text-slate: #3d4350;
            --border-card: #e6e8ec;
            --border-subtle: #eceef2;
            --red: #991B1B;
            --red-light: #fff1f2;
            --red-border: #fecdd3;
            --red-badge-bg: #ffe4e6;
            --font-heading: 'Poppins', sans-serif;
            --font-body: 'Inter', sans-serif;
        }

        body {
            margin: 0;
            font-family: var(--font-body);
            background: var(--bg-page);
            color: var(--text-dark);
            min-height: 100vh;
            display: flex;
            -webkit-font-smoothing: antialiased;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        input, button, select {
            font-family: var(--font-body);
        }

        .layout-wrapper {
            display: flex;
            width: 100%;
            min-height: 100vh;
            background: var(--bg-page);
        }

        /* ==========================================================================
           SIDEBAR (NAVBAR KIRI DARK THEME PERSIS ARTBOARD)
           ========================================================================== */
        .sidebar {
            width: 264px;
            flex: none;
            box-sizing: border-box;
            padding: 26px 18px;
            display: flex;
            flex-direction: column;
            gap: 22px;
            background: var(--sidebar-bg);
            border-right: 1px solid #e2e8f0;
            box-shadow: 2px 0 16px rgba(8, 38, 83, 0.04);
            min-height: 100vh;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
            z-index: 40;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 6px;
        }

        .brand-logo-squircle {
            width: 44px;
            height: 44px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #991B1B;
            border-radius: 14px;
            background: #14161b;
            box-shadow: 0 0 18px rgba(153, 27, 27, 0.35);
            transition: transform .25s ease;
        }

        .brand-logo-squircle:hover {
            transform: scale(1.05);
        }

        .brand-text-col {
            display: flex;
            flex-direction: column;
            gap: 1px;
            white-space: nowrap;
        }

        .brand-badge-top {
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.6px;
            color: #082653;
            line-height: 1.2;
        }

        .brand-name-main {
            font-family: var(--font-heading);
            font-size: 16.5px;
            font-weight: 800;
            line-height: 1.2;
            letter-spacing: -0.3px;
            color: #991B1B;
            white-space: nowrap;
        }

        .brand-name {
            font-family: var(--font-heading);
            font-size: 16.5px;
            font-weight: 800;
            line-height: 1.2;
            letter-spacing: -0.3px;
            color: #991B1B;
            white-space: nowrap;
        }

        .brand-name-orange {
            color: #991B1B;
        }

        .brand-sinar {
            color: #991B1B;
        }

        .brand-sejahtera {
            color: #991B1B;
        }

        .brand-badge {
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.6px;
            color: #082653;
        }

        .sidebar-divider {
            height: 1px;
            background: #e2e8f0;
        }

        .menu-heading {
            padding: 0 6px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2px;
            color: #64748b;
        }

        .sidebar-nav-list {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .nav-link-item {
            min-height: 46px;
            box-sizing: border-box;
            padding: 6px 14px;
            border-radius: 12px;
            line-height: 1.3;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 14px;
            font-weight: 600;
            color: #334155;
            transition: all 0.2s ease;
        }

        .nav-link-item svg {
            stroke: #64748b !important;
            transition: stroke 0.2s ease, transform 0.2s ease;
        }

        .nav-link-item:hover:not(.active) {
            background: #f1f5f9;
            color: #082653;
        }

        .nav-link-item:hover:not(.active) svg {
            stroke: #082653 !important;
            transform: scale(1.05);
        }

        .nav-link-item.active {
            background: linear-gradient(135deg, #082653 0%, #0f3469 100%);
            font-weight: 700;
            color: #ffffff;
            box-shadow: 0 4px 14px rgba(8, 38, 83, 0.35);
        }

        .nav-link-item.active svg {
            stroke: #ffffff !important;
        }

        .sidebar-logout-wrap {
            margin-top: auto;
            padding-top: 10px;
        }

        .btn-logout-sidebar {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 12px;
            height: 46px;
            box-sizing: border-box;
            padding: 0 14px;
            border: 1px solid #fecdd3;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 700;
            color: #991B1B;
            background: #fff1f2;
            cursor: pointer;
            transition: all 0.2s ease;
            text-align: left;
        }

        .btn-logout-sidebar svg {
            stroke: #991B1B !important;
        }

        .btn-logout-sidebar:hover {
            background: #ffe4e6;
            border-color: #fca5a5;
            color: #b91c1c;
        }

        .btn-logout-sidebar:active {
            background: #fecdd3;
            border-color: #f87171;
            color: #991b1b;
        }

        .btn-logout-sidebar:active svg {
            stroke: #991b1b !important;
        }

        /* ==========================================================================
           MAIN CONTENT AREA
           ========================================================================== */
        .main-content {
            flex: 1;
            min-width: 0;
            box-sizing: border-box;
            padding: 30px 36px 40px;
            display: flex;
            flex-direction: column;
            gap: 22px;
            overflow-y: auto;
        }

        /* STATISTIK / SUMMARY CARDS BARANG */
        .stats-cards-row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
        }

        .stat-item-card {
            background: #ffffff;
            border: 1px solid #e6e8ec;
            border-radius: 18px;
            padding: 16px 20px;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.02);
            transition: all 0.2s ease;
        }

        .stat-item-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.05);
            border-color: #dbeafe;
        }

        .stat-icon-wrap {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .stat-icon-orange {
            background: #eff5ff;
            color: #082653;
            border: 1px solid #dbeafe;
        }

        .stat-icon-emerald {
            background: #e3f6ec;
            color: #0f7a47;
            border: 1px solid #a7f3d0;
        }

        .stat-icon-blue {
            background: #eef2ff;
            color: #4f46e5;
            border: 1px solid #c7d2fe;
        }

        .stat-icon-rose {
            background: #fff1f2;
            color: #991B1B;
            border: 1px solid #fecdd3;
        }

        .stat-info-col {
            display: flex;
            flex-direction: column;
        }

        .stat-val-text {
            font-family: 'Poppins', sans-serif;
            font-size: 22px;
            font-weight: 800;
            line-height: 1.2;
            color: #14161b;
        }

        .stat-label-text {
            font-size: 13px;
            font-weight: 700;
            color: #14161b;
            margin-top: 1px;
        }

        .stat-sub-text {
            font-size: 11.5px;
            color: #64748b;
            margin-top: 2px;
        }

        /* TOOLBAR: SEARCH, FILTER, & TAMBAH BARANG */
        .inventory-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .toolbar-left-group {
            display: flex;
            align-items: center;
            gap: 12px;
            flex: 1;
            min-width: 280px;
            flex-wrap: wrap;
        }

        .search-input-box {
            flex: 1;
            min-width: 260px;
            max-width: 520px;
            display: flex;
            align-items: center;
            gap: 12px;
            height: 48px;
            box-sizing: border-box;
            padding: 0 16px;
            border: 1.5px solid #d5dae2;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.02);
            transition: all 0.2s ease;
        }

        .search-input-box:focus-within {
            border-color: #082653;
            box-shadow: 0 0 0 3px rgba(8, 38, 83, 0.12);
        }

        .search-input-box input {
            flex: 1;
            height: 100%;
            border: 0;
            outline: 0;
            background: transparent;
            font-size: 14px;
            color: #14161b;
        }

        .category-filter-select {
            height: 48px;
            box-sizing: border-box;
            padding: 0 18px;
            border: 1.5px solid #d5dae2;
            border-radius: 14px;
            background: #ffffff;
            font-size: 14px;
            font-weight: 600;
            color: #14161b;
            outline: none;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.02);
            transition: all 0.2s ease;
        }

        .category-filter-select:focus {
            border-color: #082653;
            box-shadow: 0 0 0 3px rgba(8, 38, 83, 0.12);
        }

        .btn-add-product {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 22px;
            border-radius: 12px;
            background: linear-gradient(135deg, #082653 0%, #0f3469 100%);
            box-shadow: 0 4px 14px rgba(8, 38, 83, 0.3);
            font-size: 14px;
            font-weight: 700;
            color: #ffffff;
            border: none;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-add-product svg {
            stroke: #ffffff !important;
        }

        .btn-add-product:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(8, 38, 83, 0.4);
            background: linear-gradient(135deg, #991B1B 0%, #7F1D1D 100%);
        }

        /* ==========================================================================
           TABEL DATA BARANG (MODERN CARD LAYOUT)
           ========================================================================== */
        .table-card-container {
            overflow: hidden;
            border: 1px solid #e6e8ec;
            border-radius: 20px;
            background: #ffffff;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
        }

        .table-scrollable-wrapper {
            overflow-x: auto;
            width: 100%;
        }

        .grid-header-row,
        .grid-data-row {
            display: grid;
            grid-template-columns: minmax(280px, 2.5fr) 150px 130px 90px 135px 110px;
            gap: 14px;
            padding: 15px 22px;
            align-items: center;
        }

        .grid-header-row {
            background: #f8fafc;
            border-bottom: 1.5px solid #edf2f7;
        }

        .header-cell {
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.2px;
            color: #64748b;
            text-transform: uppercase;
        }

        .grid-data-row {
            padding: 14px 22px;
            border-top: 1px solid #f1f5f9;
            transition: all 0.18s ease;
        }

        .grid-data-row:hover {
            background: #fdfefe;
            box-shadow: inset 4px 0 0 #082653;
        }

        /* Kolom 1: Nama Barang & Thumbnail */
        .cell-product-group {
            display: flex;
            align-items: center;
            gap: 14px;
            min-width: 0;
        }

        .product-thumb-box {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.03);
            position: relative;
        }

        .product-thumb-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .thumb-icon-fallback {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f8fafc;
        }

        .product-meta-texts {
            display: flex;
            flex-direction: column;
            gap: 3px;
            min-width: 0;
        }

        .product-name-title {
            font-family: 'Poppins', sans-serif;
            font-size: 14.5px;
            font-weight: 700;
            color: #0f172a;
            line-height: 1.35;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .product-sku-tag {
            font-size: 11px;
            font-weight: 600;
            color: #64748b;
            letter-spacing: 0.3px;
        }

        /* Kolom 2: Kategori Pills */
        .category-pill-tag {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
            border: 1px solid transparent;
        }

        .cat-badge-lampu {
            background: #fffbeb;
            color: #b45309;
            border-color: #fde68a;
        }

        .cat-badge-kabel {
            background: #fff7ed;
            color: #c2410c;
            border-color: #fed7aa;
        }

        .cat-badge-saklar {
            background: #eff6ff;
            color: #061c3d;
            border-color: #bfdbfe;
        }

        .cat-badge-mcb {
            background: #ecfeff;
            color: #0e7490;
            border-color: #a5f3fc;
        }

        .cat-badge-default {
            background: #f1f5f9;
            color: #334155;
            border-color: #e2e8f0;
        }

        /* Kolom 3: Stok & Status */
        .cell-stock-container {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 3px;
        }

        .stock-qty-text {
            font-size: 14px;
            font-weight: 800;
            line-height: 1.2;
        }

        .stock-qty-safe {
            color: #0f172a;
        }

        .stock-qty-low {
            color: #991B1B;
        }

        .stock-qty-unit {
            font-size: 12px;
            font-weight: 600;
            color: #64748b;
        }

        .stock-state-pill {
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 10.5px;
            font-weight: 800;
            letter-spacing: 0.3px;
            border: 1px solid transparent;
        }

        .pill-safe {
            background: #ecfdf5;
            color: #059669;
            border-color: #a7f3d0;
        }

        .pill-low {
            background: #fffbeb;
            color: #d97706;
            border-color: #fde68a;
        }

        .pill-out {
            background: #fff1f2;
            color: #991B1B;
            border-color: #fecdd3;
        }

        /* Kolom 4: Satuan */
        .unit-badge-pill {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 8px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            font-size: 12.5px;
            font-weight: 600;
            color: #475569;
            text-align: center;
        }

        /* Kolom 5: Harga Jual */
        .price-stack {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .price-val-main {
            font-family: 'Poppins', sans-serif;
            font-size: 15px;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.2;
        }

        .price-val-buy {
            font-size: 11.5px;
            color: #64748b;
            font-weight: 500;
        }

        /* Kolom 6: Aksi Sesuai Referensi Gambar (Icon-Only Pastel Boxes) */
        .cell-actions-group {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-action-edit {
            width: 38px;
            height: 38px;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #dbeafe;
            border-radius: 11px;
            background: #eff5ff;
            color: #082653;
            cursor: pointer;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
            transition: all 0.2s ease;
            flex-shrink: 0;
        }

        .btn-action-edit:hover {
            background: #dbeafe;
            border-color: #93c5fd;
            color: #061c3d;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(8, 38, 83, 0.18);
        }

        .btn-action-delete {
            width: 38px;
            height: 38px;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #fecdd3;
            border-radius: 11px;
            background: #fff1f2;
            color: #991B1B;
            cursor: pointer;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
            transition: all 0.2s ease;
            flex-shrink: 0;
        }

        .btn-action-delete:hover {
            background: #ffe4e6;
            border-color: #fca5a5;
            color: #b91c1c;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(153, 27, 27, 0.18);
        }

        .table-footer-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 22px;
            border-top: 1.5px solid #edf2f7;
            background: #fbfcfe;
            font-size: 13px;
            color: var(--text-muted);
            flex-wrap: wrap;
            gap: 12px;
        }

        .pagination-nav {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .pagination-link {
            padding: 6px 12px;
            border: 1px solid #dce2eb;
            border-radius: 8px;
            background: #ffffff;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--text-dark);
            transition: all 0.2s ease;
        }

        .pagination-link:hover:not(.disabled) {
            border-color: var(--orange);
            color: var(--orange-text);
        }

        .pagination-link.disabled {
            opacity: 0.5;
            cursor: not-allowed;
            pointer-events: none;
        }

        /* ==========================================================================
           MODAL DIALOG TAMBAH & UBAH BARANG (PERSIS GAMBAR REFERENSI USER)
           ========================================================================== */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(20, 22, 27, 0.65);
            backdrop-filter: blur(4px);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 100;
            padding: 20px;
            box-sizing: border-box;
        }

        .modal-overlay.active {
            display: flex;
        }

        .modal-card-dialog {
            background: #ffffff;
            border-radius: 24px;
            width: 100%;
            max-width: 620px;
            max-height: 92vh;
            overflow-y: auto;
            scrollbar-width: none;
            -ms-overflow-style: none;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.2);
            padding: 30px 32px;
            display: flex;
            flex-direction: column;
            gap: 18px;
            animation: modalFadeIn 0.22s ease-out;
            position: relative;
        }

        .modal-card-dialog::-webkit-scrollbar {
            display: none;
            width: 0;
            height: 0;
        }

        @keyframes modalFadeIn {
            from {
                opacity: 0;
                transform: translateY(10px) scale(0.98);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        /* Header Modal */
        .modal-header-row {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
        }

        .modal-title-col {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .modal-title-col h2 {
            font-family: var(--font-heading);
            font-size: 24px;
            font-weight: 800;
            color: var(--text-dark);
            margin: 0;
            line-height: 1.2;
        }

        .modal-subtitle {
            font-size: 13.5px;
            color: var(--text-muted);
            line-height: 1.4;
            margin: 0;
        }

        .btn-circle-close {
            width: 36px;
            height: 36px;
            flex-shrink: 0;
            border: 1px solid #e2e8f0;
            border-radius: 50%;
            background: #ffffff;
            color: var(--text-dark);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-circle-close:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
        }

        /* Banner Peringatan / Alert Error */
        .modal-alert-error {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 11px 16px;
            background: #fff2f0;
            border: 1px solid #fecaca;
            border-radius: 12px;
            color: #991B1B;
            font-size: 13px;
            font-weight: 600;
        }

        /* Form Layout Sesuai Gambar 1 */
        .modal-form-content {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .form-row-2col {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        .form-row-3col {
            display: grid;
            grid-template-columns: 1.1fr 1.2fr 0.9fr;
            gap: 14px;
        }

        .field-block {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .field-block-label {
            font-size: 13px;
            font-weight: 700;
            color: var(--text-dark);
        }

        .field-input-box {
            width: 100%;
            height: 46px;
            padding: 0 14px;
            border: 1px solid #dce2eb;
            border-radius: 12px;
            background: #ffffff;
            font-size: 13.5px;
            color: var(--text-dark);
            outline: none;
            transition: all 0.2s ease;
        }

        .field-input-box:focus {
            border-color: #082653;
            box-shadow: 0 0 0 3px rgba(8, 38, 83, 0.12);
        }

        .field-input-box.input-has-error {
            border-color: #991B1B;
            background: #fffcfc;
        }

        .field-error-msg {
            display: flex;
            align-items: center;
            gap: 5px;
            color: #991B1B;
            font-size: 11.5px;
            font-weight: 600;
            margin-top: 2px;
        }

        /* Select styled with custom down arrow */
        select.field-input-box {
            appearance: none;
            -webkit-appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='m6 9 6 6 6-6'%3E%3C/path%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 14px center;
            padding-right: 36px;
            cursor: pointer;
        }

        /* Upload Dropzone Container */
        .upload-dropzone {
            border: 1.5px dashed #cbd5e1;
            border-radius: 16px;
            padding: 16px 18px;
            background: #f8fafc;
            cursor: pointer;
            transition: all 0.25s ease;
            position: relative;
        }

        .upload-dropzone:hover {
            border-color: #082653;
            background: #f0f6ff;
        }

        .upload-default-state {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .upload-icon-squircle {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: #eff5ff;
            color: #082653;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            border: 1px solid #dbeafe;
        }

        .upload-texts {
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        .upload-title-bold {
            font-size: 14px;
            font-weight: 700;
            color: #082653;
        }

        .upload-sub-gray {
            font-size: 12px;
            color: #64748b;
        }

        /* Active Image Preview in Modal */
        .preview-active-card {
            display: flex;
            align-items: center;
            gap: 16px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 10px 14px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
            width: 100%;
        }

        .preview-img-large {
            width: 64px;
            height: 64px;
            border-radius: 10px;
            object-fit: cover;
            border: 1px solid #e2e8f0;
            flex-shrink: 0;
            background: #f1f5f9;
        }

        .preview-info-col {
            display: flex;
            flex-direction: column;
            gap: 2px;
            flex: 1;
            min-width: 0;
        }

        .preview-badge-status {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 2px 8px;
            border-radius: 6px;
            background: #e3f6ec;
            color: #0f7a47;
            font-size: 11px;
            font-weight: 700;
            width: fit-content;
        }

        .preview-filename {
            font-size: 13px;
            font-weight: 700;
            color: #082653;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .preview-filesize {
            font-size: 11.5px;
            color: #64748b;
        }

        .btn-change-photo {
            padding: 7px 15px;
            border-radius: 8px;
            border: 1px solid #dce2eb;
            background: #f8fafc;
            color: #082653;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-change-photo:hover {
            background: #eff5ff;
            border-color: #082653;
        }

        /* Upload Area Dashed Sesuai Gambar 1 */
        .upload-dashed-card {
            border: 1.5px dashed #cbd5e1;
            border-radius: 14px;
            padding: 14px 18px;
            background: #ffffff;
            display: flex;
            align-items: center;
            gap: 14px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .upload-dashed-card:hover {
            border-color: #082653;
            background: #f8fbff;
        }

        .upload-icon-box {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: #f4f5f7;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-dark);
            flex-shrink: 0;
        }

        .upload-texts {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .upload-title-bold {
            font-size: 13.5px;
            font-weight: 700;
            color: var(--text-dark);
        }

        .upload-sub-gray {
            font-size: 12px;
            color: var(--text-muted);
        }

        .preview-uploaded-img {
            max-height: 40px;
            border-radius: 6px;
        }

        /* Tombol Aksi Batal & Simpan */
        .modal-footer-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 6px;
        }

        .btn-modal-cancel {
            padding: 10px 24px;
            border: 1px solid #d0d5dd;
            border-radius: 12px;
            background: #ffffff;
            font-size: 14px;
            font-weight: 700;
            color: var(--text-dark);
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-modal-cancel:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
        }

        .btn-modal-save {
            padding: 10px 28px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #082653 0%, #0f3469 100%);
            font-size: 14px;
            font-weight: 700;
            color: #ffffff;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 4px 14px rgba(8, 38, 83, 0.3);
        }

        .btn-modal-save:hover {
            background: linear-gradient(135deg, #991B1B 0%, #7F1D1D 100%);
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(8, 38, 83, 0.4);
        }

        /* ==========================================================================
           EMPTY STATE (KETIKA DATABASE KOSONG / BELUM ADA DATA BARANG)
           ========================================================================== */
        .empty-inventory-state {
            padding: 60px 24px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            background: #ffffff;
        }

        .empty-icon-box {
            width: 76px;
            height: 76px;
            border-radius: 20px;
            background: #eff5ff;
            border: 1px solid #dbeafe;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 16px;
        }

        .empty-title {
            font-family: var(--font-heading);
            font-size: 18px;
            font-weight: 800;
            color: #14161b;
            margin-bottom: 6px;
        }

        .empty-desc {
            font-size: 14px;
            color: #64748b;
            max-width: 440px;
            line-height: 1.6;
            margin-bottom: 22px;
        }

        .btn-empty-add {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 26px;
            border-radius: 12px;
            background: linear-gradient(135deg, #082653 0%, #0f3469 100%);
            box-shadow: 0 4px 14px rgba(8, 38, 83, 0.3);
            font-size: 14px;
            font-weight: 700;
            color: #ffffff;
            border: none;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-empty-add:hover {
            background: linear-gradient(135deg, #991B1B 0%, #7F1D1D 100%);
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(8, 38, 83, 0.4);
        }

        .btn-empty-reset {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            border-radius: 12px;
            background: #f1f5f9;
            font-size: 13.5px;
            font-weight: 600;
            color: #334155;
            transition: all 0.2s ease;
        }

        .btn-empty-reset:hover {
            background: #e2e8f0;
            color: #0f172a;
        }

        /* ==========================================================================
           MODAL KONFIRMASI HAPUS BARANG (PERSIS GAMBAR REFERENSI USER)
           ========================================================================== */
        .modal-delete-dialog {
            max-width: 420px;
            padding: 24px 24px 22px;
            gap: 0;
            text-align: center;
            align-items: center;
            border-radius: 22px;
            background: linear-gradient(180deg, #ffffff 0%, #ffffff 38%, #f8f4f0 38%, #f8f4f0 100%);
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.24);
        }

        .delete-icon-circle {
            width: 54px;
            height: 54px;
            border-radius: 50%;
            background: #b91c1c;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px;
            box-shadow: 0 6px 16px rgba(185, 28, 28, 0.24);
        }

        .delete-icon-circle svg {
            stroke: #ffffff;
        }

        .delete-modal-title {
            font-family: var(--font-heading);
            font-size: 21px;
            font-weight: 800;
            color: #082653;
            margin: 0;
            line-height: 1.25;
        }

        .delete-modal-title span {
            color: #991B1B;
        }

        .delete-item-card {
            width: 100%;
            background: #faf7f4;
            border: 1px solid #e6dfd7;
            border-radius: 16px;
            padding: 12px 14px;
            display: flex;
            align-items: center;
            gap: 12px;
            text-align: left;
            margin: 14px 0 12px;
            box-sizing: border-box;
        }

        .delete-item-icon-box {
            width: 54px;
            height: 54px;
            border-radius: 12px;
            background: #ede7e1;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            color: #991B1B;
            overflow: hidden;
            border: 1px solid #e2d9d0;
        }

        .delete-item-icon-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .delete-item-info {
            min-width: 0;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .delete-item-cat {
            font-size: 10.5px;
            font-weight: 800;
            letter-spacing: 0.6px;
            color: #991B1B;
            text-transform: uppercase;
        }

        .delete-item-name {
            font-family: var(--font-heading);
            font-size: 16px;
            font-weight: 800;
            color: #082653;
            line-height: 1.25;
            word-break: break-word;
        }

        .delete-modal-desc {
            font-size: 13px;
            color: #334155;
            line-height: 1.5;
            margin: 0 0 12px;
            padding: 0 4px;
        }

        .delete-warning-pill {
            width: 100%;
            background: #fef3c7;
            color: #92400e;
            font-size: 12.5px;
            font-weight: 600;
            padding: 9px 14px;
            border-radius: 10px;
            margin-bottom: 16px;
            box-sizing: border-box;
        }

        .delete-actions-row {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            width: 100%;
        }

        .btn-delete-cancel {
            flex: 0.85;
            height: 46px;
            border-radius: 14px;
            background: #ffffff;
            border: 1.5px solid #94a3b8;
            color: #082653;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-delete-cancel:hover {
            background: #f1f5f9;
            border-color: #082653;
        }

        .btn-delete-confirm {
            flex: 1.15;
            height: 46px;
            border-radius: 14px;
            background: #b91c1c;
            border: none;
            color: #ffffff;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 6px 16px rgba(185, 28, 28, 0.28);
            transition: all 0.2s ease;
        }

        .btn-delete-confirm:hover {
            background: #991B1B;
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(153, 27, 27, 0.36);
        }

        /* ==========================================================================
           TOAST NOTIFIKASI SUKSES (PERSIS GAMBAR REFERENSI USER)
           ========================================================================== */
        .produk-toast-wrap {
            position: fixed;
            top: 24px;
            right: 24px;
            z-index: 9999;
            width: calc(100vw - 32px);
            max-width: 392px;
            opacity: 0;
            transform: translateY(-14px) scale(0.98);
            pointer-events: none;
            transition: opacity 0.28s ease, transform 0.28s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .produk-toast-wrap.show {
            opacity: 1;
            transform: translateY(0) scale(1);
            pointer-events: auto;
        }

        .produk-toast-card {
            position: relative;
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 18px;
            box-shadow: 0 14px 34px rgba(15, 23, 42, 0.12), 0 4px 10px rgba(15, 23, 42, 0.06);
            overflow: hidden;
            padding: 18px 18px 20px;
            display: flex;
            align-items: flex-start;
            gap: 14px;
        }

        .produk-toast-icon {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: #166534;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin-top: 2px;
        }

        .produk-toast-body {
            flex: 1;
            min-width: 0;
        }

        .produk-toast-title {
            margin: 0 0 5px;
            font-family: var(--font-heading);
            font-size: 16px;
            font-weight: 800;
            color: #082653;
            line-height: 1.25;
        }

        .produk-toast-desc {
            margin: 0;
            font-size: 13.5px;
            line-height: 1.5;
            color: #334155;
            word-break: break-word;
        }

        .produk-toast-desc strong {
            color: #0f172a;
            font-weight: 700;
        }

        .produk-toast-time {
            margin-top: 8px;
            font-size: 12px;
            color: #64748b;
            font-weight: 500;
        }

        .produk-toast-close {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            border: none;
            background: transparent;
            color: #64748b;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            flex-shrink: 0;
            transition: background 0.18s ease, color 0.18s ease;
        }

        .produk-toast-close:hover {
            background: #ede7e1;
            color: #0f172a;
        }

        .produk-toast-progress {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            height: 4px;
            background: #E2E8F0;
        }

        .produk-toast-icon.is-error {
            background: #b91c1c;
        }

        .produk-toast-action {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-top: 10px;
            padding: 0;
            border: none;
            background: transparent;
            color: #991B1B;
            font-size: 13.5px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: opacity 0.18s ease, transform 0.18s ease;
        }

        .produk-toast-action:hover {
            opacity: 0.82;
            transform: translateX(2px);
        }

        .produk-toast-progress-bar {
            height: 100%;
            width: 100%;
            background: #166534;
            transform-origin: left center;
            transition: width 5s linear;
        }

        .produk-toast-progress-bar.is-error {
            background: #b91c1c;
        }

        /* Responsif Layar Kecil */
        @media (max-width: 1200px) {
            .stats-cards-row {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 900px) {
            .layout-wrapper {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                height: auto;
                min-height: auto;
                position: relative;
                padding: 16px 20px;
            }

            .sidebar-nav-list {
                flex-direction: row;
                overflow-x: auto;
                padding-bottom: 6px;
            }

            .nav-link-item {
                white-space: nowrap;
                flex: 0 0 auto;
            }

            .main-content {
                padding: 20px 16px;
            }

            .form-row-2col,
            .form-row-3col {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 640px) {
            .stats-cards-row {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px;
            }

            .stat-card-box {
                padding: 14px;
            }

            .stat-card-val {
                font-size: 22px;
            }

            .page-top-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }

            .top-right-profile {
                width: 100%;
                justify-content: space-between;
            }

            .profile-divider {
                display: none;
            }

            .inventory-toolbar {
                flex-direction: column;
                align-items: stretch;
                gap: 10px;
            }

            .toolbar-left-group {
                flex-direction: column;
                align-items: stretch;
                width: 100%;
                min-width: 0;
            }

            .search-input-box {
                flex: none;
                min-width: 0;
                max-width: 100%;
                width: 100%;
                height: 50px;
                padding: 0 16px;
            }

            .search-input-box input {
                font-size: 15px;
            }

            .category-select-box,
            .btn-add-product {
                max-width: 100%;
                width: 100%;
                justify-content: center;
            }

            .table-scrollable-wrapper {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }

            .modal-card-dialog {
                padding: 20px 16px;
                border-radius: 18px;
            }

            .modal-footer-actions,
            .delete-actions-row {
                flex-direction: column-reverse;
                gap: 10px;
            }

            .modal-footer-actions button,
            .delete-actions-row button {
                width: 100%;
            }

            .category-filter-select {
                width: 100%;
            }

            .btn-add-product {
                width: 100%;
                justify-content: center;
            }
        }

        /* ===== Perbaikan Tampilan Tablet/iPad & Mobile Halaman Data Barang ===== */
        @media (max-width: 1024px) {
            .inventory-toolbar {
                flex-wrap: wrap;
                gap: 12px;
            }

            .table-scrollable-wrapper {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }

            /* Header: judul penuh, profil owner jadi kartu rapi */
            .produk-page-header {
                flex-direction: column !important;
                align-items: stretch !important;
                gap: 12px !important;
            }

            .produk-header-profile {
                width: 100%;
                box-sizing: border-box;
                justify-content: space-between !important;
                gap: 12px !important;
                padding: 10px 12px;
                background: #ffffff;
                border: 1px solid #E2E8F0;
                border-radius: 18px;
                box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
            }

            .produk-header-divider {
                display: none !important;
            }

            .produk-owner-wrap {
                order: -1;
                flex-direction: row-reverse;
                gap: 10px !important;
            }

            .produk-owner-texts {
                align-items: flex-start !important;
            }

            .produk-owner-wrap > div:last-child {
                width: 40px !important;
                height: 40px !important;
                font-size: 14px !important;
            }

            .produk-header-bell {
                width: 40px !important;
                height: 40px !important;
            }
        }

        @media (min-width: 768px) and (max-width: 1024px) {
            .form-row-2col,
            .form-row-3col {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 640px) {
            .main-content {
                padding: 16px 14px calc(90px + env(safe-area-inset-bottom, 0px)) !important;
                gap: 16px !important;
            }

            .produk-title-wrap h1 {
                font-size: 22px !important;
            }

            .produk-title-wrap span {
                font-size: 13px !important;
                line-height: 1.5;
            }

            /* Kartu statistik ringkas 2 kolom */
            .stat-item-card {
                padding: 12px !important;
                gap: 10px !important;
                border-radius: 14px !important;
            }

            .stat-icon-wrap {
                width: 38px !important;
                height: 38px !important;
                border-radius: 11px !important;
                flex-shrink: 0;
            }

            .stat-icon-wrap svg {
                width: 19px;
                height: 19px;
            }

            .stat-info-col {
                min-width: 0;
            }

            .stat-val-text {
                font-size: 20px !important;
            }

            .stat-label-text {
                font-size: 12px !important;
            }

            .stat-sub-text {
                display: none !important;
            }

            /* Tabel berubah menjadi kartu per barang */
            .table-card-container {
                border-radius: 16px !important;
            }

            .table-scrollable-wrapper {
                overflow-x: visible !important;
            }

            .grid-header-row {
                display: none !important;
            }

            .grid-data-row {
                grid-template-columns: minmax(0, 1fr) auto !important;
                gap: 10px 12px !important;
                padding: 14px 14px !important;
                align-items: center !important;
            }

            .grid-data-row > :nth-child(1) {
                grid-column: 1 / -1;
            }

            .grid-data-row > :nth-child(2) {
                grid-column: 1;
            }

            .grid-data-row > :nth-child(3) {
                grid-column: 2;
                justify-self: end;
                align-items: flex-end;
                text-align: right;
            }

            .grid-data-row > :nth-child(4) {
                display: none !important;
            }

            .grid-data-row > :nth-child(5) {
                grid-column: 1;
            }

            .grid-data-row > :nth-child(6) {
                grid-column: 2;
                justify-self: end;
            }

            .product-name-title {
                white-space: normal !important;
                font-size: 14px !important;
                line-height: 1.35;
            }

            .table-footer-bar {
                flex-direction: column;
                align-items: center;
                text-align: center;
                padding: 12px 14px !important;
                font-size: 12px !important;
            }

            .pagination-nav {
                flex-wrap: wrap;
                justify-content: center;
            }
        }
    </style>
</head>

<body>
@include('partials.sidebar-theme')

<div class="layout-wrapper">

    <!-- ==========================================================================
         SIDEBAR (NAVBAR KIRI DARK THEME PERSIS ARTBOARD)
         ========================================================================== -->
    <aside class="sidebar">

        <!-- Logo Brand Sinar Sejahtera (Sesuai Gambar 2) -->
        <div class="sidebar-brand">
            <div class="brand-logo-squircle">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#991B1B" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M13 2 4 14h7l-1 8 9-12h-7z"></path>
                </svg>
            </div>
            <div class="brand-text-col">
                <span class="brand-badge-top">TOKO LISTRIK</span>
                <span class="brand-name-main">Sinar Sejahtera</span>
            </div>
        </div>

        <div class="sidebar-divider"></div>

        <span class="menu-heading">MENU UTAMA</span>

        <!-- Navigasi Menu -->
        <nav class="sidebar-nav-list">
            <!-- 1. Dashboard -->
            <a href="{{ route('dashboard') }}" class="nav-link-item">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 11 12 3l9 8"></path>
                    <path d="M5 10v10h14V10"></path>
                </svg>
                Dashboard
            </a>

            <!-- 2. Profil & Informasi Toko -->
            <a href="{{ route('profil-toko') }}" class="nav-link-item">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M4 9 5.500 4h13L20 9"></path>
                    <path d="M4 9a2.700 2.700 0 0 0 5.300 0 2.700 2.700 0 0 0 5.400 0A2.700 2.700 0 0 0 20 9"></path>
                    <path d="M5 12v8h14v-8"></path>
                </svg>
                Profil &amp; Informasi Toko
            </a>

            <!-- 3. Data Barang (AKTIF) -->
            <a href="{{ route('produk.index') }}" class="nav-link-item active">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M21 8 12 3 3 8v8l9 5 9-5z"></path>
                    <path d="m3 8 9 5 9-5M12 13v8"></path>
                </svg>
                Data Barang
            </a>

            <!-- 4. Barang Masuk -->
            <a href="{{ route('barang-masuk.create') }}" class="nav-link-item">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 3v12M7 10l5 5 5-5"></path>
                    <path d="M4 17v3h16v-3"></path>
                </svg>
                Barang Masuk
            </a>

            <!-- 5. Penjualan -->
            <a href="{{ route('penjualan.index') }}" class="nav-link-item">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="9" cy="20" r="1.500"></circle>
                    <circle cx="18" cy="20" r="1.500"></circle>
                    <path d="M2 3h3l2.500 12h11L21 7H6"></path>
                </svg>
                Penjualan
            </a>

            <!-- 6. Laporan Stok & Penjualan -->
            <a href="{{ route('laporan.index') }}" class="nav-link-item">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M4 20V10M10 20V4M16 20v-7M22 20H2"></path>
                </svg>
                Laporan Stok &amp; Penjualan
            </a>

            <!-- 7. Moderasi Rating & Ulasan -->
            <a href="{{ route('moderasi-ulasan') }}" class="nav-link-item">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m12 3 2.700 5.600 6.100.8-4.500 4.300 1.100 6.100L12 17l-5.400 2.800 1.100-6.100L3.200 9.400l6.100-.8z"></path>
                </svg>
                Moderasi Rating &amp; Ulasan
            </a>
        </nav>

        <!-- Tombol Logout -->
        <div class="sidebar-logout-wrap">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-logout-sidebar" title="Keluar dari akun owner">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#ff9b9b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"></path>
                    </svg>
                    Logout
                </button>
            </form>
        </div>

    </aside>

    <!-- ==========================================================================
         KONTEN UTAMA: HALAMAN DATA BARANG
         ========================================================================== -->
    <main class="main-content">

        <!-- 1. PAGE HEADER ROW (JUDUL & PROFILE OWNER) -->
        <div class="produk-page-header" style="display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap;">
            <div class="produk-title-wrap" style="display: flex; flex-direction: column; gap: 2px;">
                <h1 style="margin: 0; font-family: 'Poppins', sans-serif; font-size: 26px; font-weight: 800; color: #14161b;">Data Barang</h1>
                <span style="font-size: 14px; color: #5b616e;">Kelola katalog produk serta memperbarui informasi harga dan stok.</span>
            </div>

            <!-- Top Right: Notification & Owner Info -->
            <div class="produk-header-profile" style="display: flex; align-items: center; gap: 18px;">
                <a href="{{ route('moderasi-ulasan') }}" class="produk-header-bell owner-notif-btn" aria-label="Notifikasi ulasan" title="Notifikasi Ulasan">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#14161b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9M13.700 21a2 2 0 0 1-3.400 0"></path>
                    </svg>
                    <span class="notif-badge-dot owner-notif-dot"></span>
                </a>

                <div class="produk-header-divider" style="width: 1px; height: 36px; background: #E2E8F0;"></div>

                <div class="produk-owner-wrap" style="display: flex; align-items: center; gap: 12px;">
                    <div class="produk-owner-texts" style="display: flex; flex-direction: column; align-items: flex-end; gap: 2px;">
                        <span style="font-size: 15px; font-weight: 700; line-height: 1.2; color: #082653;">Hubaib Shiddiq</span>
                        <span style="padding: 2px 10px; border-radius: 20px; background: #ffd0d6; font-size: 11px; font-weight: 800; letter-spacing: 0.8px; color: #8c1226; display: inline-block;">OWNER</span>
                    </div>
                    <div style="width: 44px; height: 44px; display: flex; align-items: center; justify-content: center; border-radius: 50%; background: #142852; font-family: 'Poppins', sans-serif; font-size: 15px; font-weight: 800; color: #ffffff; box-shadow: 0 2px 8px rgba(20, 40, 82, 0.2);">
                        HS
                    </div>
                </div>
            </div>
        </div>

        @php
            $totalBarangCount = \App\Models\Produk::count();
            $totalStokCount = \App\Models\Produk::sum('stok');
            $totalKategoriCount = isset($kategori) ? count($kategori) : \App\Models\Kategori::count();
            $stokKritisCount = \App\Models\Produk::where(function($q) {
                $q->whereColumn('stok', '<=', 'stok_minimum')
                  ->orWhere('stok', '<=', 5);
            })->count();
        @endphp

        <!-- 2. KARTU STATISTIK RINGKASAN DATA BARANG -->
        <div class="stats-cards-row">
            <!-- Card 1: Total Barang -->
            <div class="stat-item-card">
                <div class="stat-icon-wrap stat-icon-orange">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 8 12 3 3 8v8l9 5 9-5z"></path>
                        <path d="m3 8 9 5 9-5M12 13v8"></path>
                    </svg>
                </div>
                <div class="stat-info-col">
                    <span class="stat-val-text">{{ number_format($totalBarangCount, 0, ',', '.') }}</span>
                    <span class="stat-label-text">Total Ragam Barang</span>
                    <span class="stat-sub-text">Aktif di etalase katalog</span>
                </div>
            </div>

            <!-- Card 2: Total Stok Fisik -->
            <div class="stat-item-card">
                <div class="stat-icon-wrap stat-icon-emerald">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="2" y="3" width="20" height="14" rx="2"></rect>
                        <line x1="8" y1="21" x2="16" y2="21"></line>
                        <line x1="12" y1="17" x2="12" y2="21"></line>
                    </svg>
                </div>
                <div class="stat-info-col">
                    <span class="stat-val-text">{{ number_format($totalStokCount, 0, ',', '.') }}</span>
                    <span class="stat-label-text">Total Fisik Stok</span>
                    <span class="stat-sub-text">Akumulasi seluruh barang</span>
                </div>
            </div>

            <!-- Card 3: Kategori Aktif -->
            <div class="stat-item-card">
                <div class="stat-icon-wrap stat-icon-blue">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="7" height="7" rx="1.5"></rect>
                        <rect x="14" y="3" width="7" height="7" rx="1.5"></rect>
                        <rect x="14" y="14" width="7" height="7" rx="1.5"></rect>
                        <rect x="3" y="14" width="7" height="7" rx="1.5"></rect>
                    </svg>
                </div>
                <div class="stat-info-col">
                    <span class="stat-val-text">{{ number_format($totalKategoriCount, 0, ',', '.') }}</span>
                    <span class="stat-label-text">Kategori Barang</span>
                    <span class="stat-sub-text">Kelompok produk toko</span>
                </div>
            </div>

            <!-- Card 4: Stok Kritis -->
            <div class="stat-item-card">
                <div class="stat-icon-wrap {{ $stokKritisCount > 0 ? 'stat-icon-rose' : 'stat-icon-emerald' }}">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"></path>
                        <line x1="12" y1="9" x2="12" y2="13"></line>
                        <line x1="12" y1="17" x2="12.01" y2="17"></line>
                    </svg>
                </div>
                <div class="stat-info-col">
                    <span class="stat-val-text" style="{{ $stokKritisCount > 0 ? 'color: #991B1B;' : '' }}">{{ $stokKritisCount }}</span>
                    <span class="stat-label-text">Perlu Restok</span>
                    <span class="stat-sub-text">{{ $stokKritisCount > 0 ? 'Mendekati batas minimum' : 'Semua stok dalam batas aman' }}</span>
                </div>
            </div>
        </div>

        <!-- 3. TOOLBAR: PENCARIAN, FILTER KATEGORI, & TOMBOL TAMBAH BARANG -->
        <div class="inventory-toolbar">
            <form action="{{ route('produk.index') }}" method="GET" class="toolbar-left-group" id="searchFilterForm">
                <div class="search-input-box">
                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="#64748b" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="7"></circle>
                        <path d="m20 20-4-4"></path>
                    </svg>
                    <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari nama atau kode barang..." aria-label="Cari barang">
                    @if(!empty($search))
                        <a href="{{ route('produk.index') }}" title="Hapus pencarian" style="color: #991B1B; font-size: 12.5px; font-weight: 700; text-decoration: none; padding: 2px 6px; border-radius: 6px; background: #fff7ed;">Reset</a>
                    @endif
                </div>

                <select name="kategori" class="category-filter-select" onchange="document.getElementById('searchFilterForm').submit()">
                    <option value="all">Semua Kategori</option>
                    @if(isset($kategori) && count($kategori) > 0)
                        @foreach($kategori as $kat)
                            <option value="{{ $kat->id_kategori }}" {{ (isset($id_kategori) && $id_kategori == $kat->id_kategori) ? 'selected' : '' }}>
                                {{ $kat->nama_kategori }}
                            </option>
                        @endforeach
                    @else
                        <option value="kabel" {{ ($id_kategori ?? '') == 'kabel' ? 'selected' : '' }}>Kabel</option>
                        <option value="mcb" {{ ($id_kategori ?? '') == 'mcb' ? 'selected' : '' }}>MCB &amp; Pengaman</option>
                        <option value="lampu" {{ ($id_kategori ?? '') == 'lampu' ? 'selected' : '' }}>Lampu</option>
                        <option value="saklar" {{ ($id_kategori ?? '') == 'saklar' ? 'selected' : '' }}>Saklar &amp; Stop Kontak</option>
                    @endif
                </select>
            </form>

            <button type="button" class="btn-add-product" onclick="openAddModal()">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#14161b" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
                Tambah Barang
            </button>
        </div>

        <!-- 4. TABEL MODERN DATA BARANG -->
        <div class="table-card-container">
            <div class="table-scrollable-wrapper">

                <!-- Header Tabel -->
                <div class="grid-header-row">
                    <span class="header-cell">NAMA BARANG</span>
                    <span class="header-cell">KATEGORI</span>
                    <span class="header-cell">STATUS STOK</span>
                    <span class="header-cell">SATUAN</span>
                    <span class="header-cell">HARGA JUAL</span>
                    <span class="header-cell" style="text-align: center;">AKSI</span>
                </div>

                @php
                    $hasDBProducts = isset($produk) && $produk->count() > 0;
                @endphp

                @if($hasDBProducts)
                    <!-- DATA DARI DATABASE LARAVEL -->
                    @foreach($produk as $item)
                        @php
                            $namaKat = $item->kategori->nama_kategori ?? 'Umum';
                            $isLowStock = $item->stok <= $item->stok_minimum;
                            $namaUpper = strtoupper($item->nama_produk);
                            $catClass = 'cat-badge-default';
                            $catLower = strtolower($namaKat);
                            if (str_contains($catLower, 'lampu')) $catClass = 'cat-badge-lampu';
                            elseif (str_contains($catLower, 'kabel')) $catClass = 'cat-badge-kabel';
                            elseif (str_contains($catLower, 'saklar') || str_contains($catLower, 'stop')) $catClass = 'cat-badge-saklar';
                            elseif (str_contains($catLower, 'mcb') || str_contains($catLower, 'pengaman')) $catClass = 'cat-badge-mcb';
                        @endphp

                        <div class="grid-data-row">
                            <!-- 1. Nama Barang & Thumbnail -->
                            <div class="cell-product-group">
                                <div class="product-thumb-box">
                                    @if($item->foto_produk)
                                        <img src="{{ asset('storage/' . $item->foto_produk) }}"
                                             alt="{{ $item->nama_produk }}"
                                             onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                    @endif
                                    <div class="thumb-icon-fallback" style="{{ $item->foto_produk ? 'display: none;' : 'display: flex;' }}">
                                        @if(str_contains($namaUpper, 'LAMPU') || str_contains($namaUpper, 'LED'))
                                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M9 18h6M10 21h4"></path><path d="M12 3a6 6 0 0 0-3.5 10.9c.6.5 1 1.2 1 2.1h5c0-.9.4-1.6 1-2.1A6 6 0 0 0 12 3z"></path>
                                            </svg>
                                        @elseif(str_contains($namaUpper, 'KBL') || str_contains($namaUpper, 'KABEL'))
                                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#991B1B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <circle cx="8" cy="12" r="5"></circle><circle cx="8" cy="12" r="1.5"></circle><path d="M13 12c4 0 3 6 8 6"></path>
                                            </svg>
                                        @elseif(str_contains($namaUpper, 'SAKLAR') || str_contains($namaUpper, 'KONTAK') || str_contains($namaUpper, 'BROCO'))
                                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#082653" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <rect x="4" y="4" width="16" height="16" rx="4"></rect><circle cx="12" cy="12" r="3.5"></circle>
                                            </svg>
                                        @elseif(str_contains($namaUpper, 'MCB') || str_contains($namaUpper, 'ELCB') || str_contains($namaUpper, 'PENGAMAN'))
                                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#0891b2" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <rect x="7" y="3" width="10" height="18" rx="2"></rect><path d="M10 9h4v4h-4zM10 17h4"></path>
                                            </svg>
                                        @else
                                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#082653" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                                            </svg>
                                        @endif
                                    </div>
                                </div>
                                <div class="product-meta-texts">
                                    <span class="product-name-title" title="{{ $item->nama_produk }}">{{ $item->nama_produk }}</span>
                                    <span class="product-sku-tag">ID: #{{ $item->id_produk }}</span>
                                </div>
                            </div>

                            <!-- 2. Kategori Pill -->
                            <div>
                                <span class="category-pill-tag {{ $catClass }}">{{ $namaKat }}</span>
                            </div>

                            <!-- 3. Status Stok -->
                            <div class="cell-stock-container">
                                <span class="stock-qty-text {{ $isLowStock ? 'stock-qty-low' : 'stock-qty-safe' }}">
                                    {{ $item->stok }} <span class="stock-qty-unit">{{ $item->satuan }}</span>
                                </span>
                                @if($item->stok <= 0)
                                    <span class="stock-state-pill pill-out">Habis</span>
                                @elseif($isLowStock)
                                    <span class="stock-state-pill pill-low">Stok Rendah</span>
                                @else
                                    <span class="stock-state-pill pill-safe">Aman</span>
                                @endif
                            </div>

                            <!-- 4. Satuan -->
                            <div>
                                <span class="unit-badge-pill">{{ $item->satuan }}</span>
                            </div>

                            <!-- 5. Harga Jual -->
                            <div class="price-stack">
                                <span class="price-val-main">Rp {{ number_format($item->harga_jual, 0, ',', '.') }}</span>
                                @if($item->harga_beli > 0)
                                    <span class="price-val-buy">Beli: Rp {{ number_format($item->harga_beli, 0, ',', '.') }}</span>
                                @endif
                            </div>

                            <!-- 6. Tombol Aksi (Icon-Only Sesuai Referensi Gambar) -->
                            <div class="cell-actions-group">
                                <button type="button" class="btn-action-edit" title="Ubah Barang"
                                    onclick="openEditModal({{ json_encode([
                                        'id' => $item->id_produk,
                                        'nama' => $item->nama_produk,
                                        'id_kategori' => $item->id_kategori,
                                        'satuan' => $item->satuan,
                                        'harga_beli' => (int) $item->harga_beli,
                                        'harga_jual' => (int) $item->harga_jual,
                                        'stok' => (int) $item->stok,
                                        'stok_minimum' => (int) $item->stok_minimum,
                                        'deskripsi' => $item->deskripsi,
                                        'foto' => $item->foto_produk ? asset('storage/' . $item->foto_produk) : null
                                    ]) }})">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"></path>
                                        <path d="m15 5 4 4"></path>
                                    </svg>
                                </button>

                                <button type="button" class="btn-action-delete" title="Hapus Barang"
                                    onclick="openDeleteModal('{{ route('produk.destroy', $item->id_produk) }}', '{{ addslashes($item->nama_produk) }}', '{{ $item->foto_produk ? asset('storage/' . $item->foto_produk) : '' }}', '{{ strtoupper($item->nama_produk) }}', '{{ addslashes($namaKat) }}')">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M3 6h18"></path>
                                        <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"></path>
                                        <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"></path>
                                        <line x1="10" y1="11" x2="10" y2="17"></line>
                                        <line x1="14" y1="11" x2="14" y2="17"></line>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    @endforeach

                @else
                    <!-- EMPTY STATE JIKA BELUM ADA DATA -->
                    <div class="empty-inventory-state">
                        <div class="empty-icon-box">
                            <svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="#082653" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 8 12 3 3 8v8l9 5 9-5z"></path>
                                <path d="m3 8 9 5 9-5M12 13v8"></path>
                            </svg>
                        </div>
                        <h3 class="empty-title">Belum Ada Data Barang</h3>
                        <p class="empty-desc">
                            @if(!empty($search) || (!empty($id_kategori) && $id_kategori !== 'all'))
                                Tidak ditemukan barang yang sesuai dengan kata kunci pencarian atau filter kategori yang dipilih.
                            @else
                                Daftar barang toko saat ini masih kosong. Silakan klik tombol di bawah untuk mulai memasukkan data barang asli toko Anda.
                            @endif
                        </p>
                        @if(!empty($search) || (!empty($id_kategori) && $id_kategori !== 'all'))
                            <a href="{{ route('produk.index') }}" class="btn-empty-reset">Reset Filter &amp; Pencarian</a>
                        @else
                            <button type="button" class="btn-empty-add" onclick="openAddModal()">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="12" y1="5" x2="12" y2="19"></line>
                                    <line x1="5" y1="12" x2="19" y2="12"></line>
                                </svg>
                                Tambah Barang Baru
                            </button>
                        @endif
                    </div>
                @endif

            </div>

            <!-- Footer Paginasi -->
            <div class="table-footer-bar">
                @if($hasDBProducts)
                    <span>Menampilkan {{ $produk->firstItem() ?? 1 }} - {{ $produk->lastItem() ?? $produk->count() }} dari {{ $produk->total() }} barang</span>
                    @if($produk->hasPages())
                        <div class="pagination-nav">
                            <a href="{{ $produk->previousPageUrl() ?? '#' }}" class="pagination-link {{ $produk->onFirstPage() ? 'disabled' : '' }}">&laquo; Sebelumnya</a>
                            <span>Halaman {{ $produk->currentPage() }} dari {{ $produk->lastPage() }}</span>
                            <a href="{{ $produk->nextPageUrl() ?? '#' }}" class="pagination-link {{ $produk->hasMorePages() ? '' : 'disabled' }}">Selanjutnya &raquo;</a>
                        </div>
                    @else
                        <span>Halaman 1 dari 1</span>
                    @endif
                @else
                    <span>0 barang terdaftar</span>
                    <span>Halaman 1 dari 1</span>
                @endif
            </div>

        </div>

    </main>

</div>

<!-- ==========================================================================
     MODAL TAMBAH BARANG (PERSIS SESUAI GAMBAR 1 YANG DIUNGGAH USER)
     ========================================================================== -->
<div class="modal-overlay" id="modalAdd">
    <div class="modal-card-dialog">

        <!-- Header Modal -->
        <div class="modal-header-row">
            <div class="modal-title-col">
                <h2>Tambah Barang</h2>
                <p class="modal-subtitle">Isi rincian barang, harga jual/beli, dan stok awal di bawah ini.</p>
            </div>
            <button type="button" class="btn-circle-close" onclick="closeAddModal()" title="Tutup modal">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </div>

        <!-- Banner Alert Error Dinamis -->
        <div class="modal-alert-error" id="addAlertError" style="display: none;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#991B1B" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="12" y1="8" x2="12" y2="12"></line>
                <line x1="12" y1="16" x2="12.01" y2="16"></line>
            </svg>
            <span id="addAlertErrorText">Periksa kembali. Ada 1 data yang belum benar.</span>
        </div>

        <form id="formAddProduct" action="{{ url('/data-produk') }}" method="POST" enctype="multipart/form-data" onsubmit="return validateAddForm(event)">
            @csrf

            <div class="modal-form-content">

                <!-- Baris 1: Nama Barang -->
                <div class="field-block">
                    <label class="field-block-label" for="add_nama_barang">Nama barang</label>
                    <input type="text" id="add_nama_barang" name="nama_produk" class="field-input-box" placeholder="Contoh: MCB Domae 1P 20A Schneider" required>
                </div>

                <!-- Baris 2: Kategori & Satuan -->
                <div class="form-row-2col">
                    <div class="field-block">
                        <label class="field-block-label" for="add_kategori">Kategori</label>
                        <select id="add_kategori" name="id_kategori" class="field-input-box" required>
                            <option value="" disabled selected>..Pilih kategori..</option>
                            @if(isset($kategori) && count($kategori) > 0)
                                @foreach($kategori as $kat)
                                    <option value="{{ $kat->id_kategori }}">{{ $kat->nama_kategori }}</option>
                                @endforeach
                            @else
                                <option value="MCB &amp; Pengaman">MCB &amp; Pengaman</option>
                                <option value="Kabel">Kabel</option>
                                <option value="Lampu">Lampu</option>
                                <option value="Saklar &amp; Stop Kontak">Saklar &amp; Stop Kontak</option>
                            @endif
                        </select>
                    </div>

                    <div class="field-block">
                        <label class="field-block-label" for="add_satuan">Satuan</label>
                        <select id="add_satuan" name="satuan" class="field-input-box" required>
                            <option value="" disabled selected>..Pilih satuan..</option>
                            <option value="Pcs">Pcs</option>
                            <option value="Roll">Roll</option>
                            <option value="Meter">Meter</option>
                            <option value="Set">Set</option>
                            <option value="Box">Box</option>
                            <option value="Batang">Batang</option>
                            <option value="Unit">Unit</option>
                        </select>
                    </div>
                </div>

                <!-- Baris 3: Harga Beli & Harga Jual -->
                <div class="form-row-2col">
                    <div class="field-block">
                        <label class="field-block-label" for="add_harga_beli">Harga beli</label>
                        <input type="text" inputmode="numeric" id="add_harga_beli" name="harga_beli" class="field-input-box" placeholder="Contoh: 1400000" required>
                    </div>

                    <div class="field-block">
                        <label class="field-block-label" for="add_harga_jual">Harga jual</label>
                        <input type="text" inputmode="numeric" id="add_harga_jual" name="harga_jual" class="field-input-box" placeholder="Contoh: 1600000" required>
                        <div class="field-error-msg" id="addErrHargaJual" style="display: none;">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#991B1B" stroke-width="2.5">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="12" y1="8" x2="12" y2="12"></line>
                                <line x1="12" y1="16" x2="12.01" y2="16"></line>
                            </svg>
                            <span>Harga jual wajib diisi dengan angka.</span>
                        </div>
                    </div>
                </div>

                <!-- Baris 4: Stok Awal & Stok Minimum -->
                <div class="form-row-2col">
                    <div class="field-block">
                        <label class="field-block-label" for="add_stok">Stok awal (pembelian pertama)</label>
                        <input type="number" id="add_stok" name="stok" class="field-input-box" placeholder="Contoh: 20" value="0" min="0" required>
                    </div>

                    <div class="field-block">
                        <label class="field-block-label" for="add_stok_minimum">Stok minimum (batas peringatan)</label>
                        <input type="number" id="add_stok_minimum" name="stok_minimum" class="field-input-box" placeholder="10" value="10" min="0" required>
                    </div>
                </div>

                <!-- Deskripsi Barang -->
                <div class="field-block">
                    <label class="field-block-label" for="add_deskripsi">Deskripsi</label>
                    <textarea id="add_deskripsi" name="deskripsi" class="field-input-box" rows="3" style="resize: vertical; font-family: inherit; min-height: 85px; line-height: 1.5; padding: 10px 14px;"></textarea>
                </div>

                <!-- Baris 5: Upload Foto Barang (Modern Interactive Dropzone & Preview) -->
                <div class="field-block">
                    <label class="field-block-label">Foto barang</label>
                    <div class="upload-dropzone" id="dropzoneAdd" onclick="document.getElementById('foto_tambah').click()">
                        <input type="file" name="foto_produk" id="foto_tambah" accept="image/png,image/jpeg,image/webp,image/jpg" hidden onchange="previewUploadImage(this, 'previewAdd', 'defaultStateAdd')" onclick="event.stopPropagation()">
                        
                        <div class="upload-default-state" id="defaultStateAdd">
                            <div class="upload-icon-squircle">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"></path>
                                    <polyline points="7 9 12 4 17 9"></polyline>
                                    <line x1="12" y1="4" x2="12" y2="16"></line>
                                </svg>
                            </div>
                            <div class="upload-texts">
                                <span class="upload-title-bold">Foto barang</span>
                                <span class="upload-sub-gray">Klik untuk memilih gambar PNG, JPG, atau WEBP (Maks. 2MB).</span>
                            </div>
                        </div>

                        <div id="previewAdd" style="display: none; width: 100%;"></div>
                    </div>
                </div>

                <!-- Baris 5: Tombol Batal & Simpan -->
                <div class="modal-footer-actions">
                    <button type="button" class="btn-modal-cancel" onclick="closeAddModal()">Batal</button>
                    <button type="submit" class="btn-modal-save">Simpan</button>
                </div>

            </div>
        </form>

    </div>
</div>

<!-- ==========================================================================
     MODAL UBAH BARANG
     ========================================================================== -->
<div class="modal-overlay" id="modalEdit">
    <div class="modal-card-dialog">

        <!-- Header Modal -->
        <div class="modal-header-row">
            <div class="modal-title-col">
                <h2>Ubah Data Barang</h2>
                <p class="modal-subtitle">Perbarui informasi barang di katalog toko.</p>
            </div>
            <button type="button" class="btn-circle-close" onclick="closeEditModal()" title="Tutup modal">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </div>

        <form id="formEditProduct" action="" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="modal-form-content">

                <!-- Baris 1: Nama Barang -->
                <div class="field-block">
                    <label class="field-block-label" for="edit_nama_produk">Nama barang</label>
                    <input type="text" id="edit_nama_produk" name="nama_produk" class="field-input-box" required>
                </div>

                <!-- Baris 2: Kategori & Satuan -->
                <div class="form-row-2col">
                    <div class="field-block">
                        <label class="field-block-label" for="edit_id_kategori">Kategori</label>
                        <select id="edit_id_kategori" name="id_kategori" class="field-input-box" required>
                            @if(isset($kategori) && count($kategori) > 0)
                                @foreach($kategori as $kat)
                                    <option value="{{ $kat->id_kategori }}">{{ $kat->nama_kategori }}</option>
                                @endforeach
                            @else
                                <option value="1">Kabel</option>
                                <option value="2">MCB &amp; Pengaman</option>
                                <option value="3">Lampu</option>
                                <option value="4">Saklar &amp; Stop Kontak</option>
                            @endif
                        </select>
                    </div>

                    <div class="field-block">
                        <label class="field-block-label" for="edit_satuan">Satuan</label>
                        <select id="edit_satuan" name="satuan" class="field-input-box" required>
                            <option value="Pcs">Pcs</option>
                            <option value="Roll">Roll</option>
                            <option value="Meter">Meter</option>
                            <option value="Set">Set</option>
                            <option value="Box">Box</option>
                            <option value="Batang">Batang</option>
                            <option value="Unit">Unit</option>
                        </select>
                    </div>
                </div>

                <!-- Baris 3: Harga Beli & Harga Jual -->
                <div class="form-row-2col">
                    <div class="field-block">
                        <label class="field-block-label" for="edit_harga_beli">Harga beli</label>
                        <input type="text" inputmode="numeric" id="edit_harga_beli" name="harga_beli" class="field-input-box" placeholder="Contoh: 1400000" required>
                    </div>

                    <div class="field-block">
                        <label class="field-block-label" for="edit_harga_jual">Harga jual</label>
                        <input type="text" inputmode="numeric" id="edit_harga_jual" name="harga_jual" class="field-input-box" placeholder="Contoh: 1600000" required>
                    </div>
                </div>

                <!-- Baris 4: Stok Saat Ini & Stok Minimum -->
                <div class="form-row-2col">
                    <div class="field-block">
                        <label class="field-block-label" for="edit_stok">Stok saat ini</label>
                        <input type="number" id="edit_stok" name="stok" class="field-input-box" min="0" required>
                    </div>

                    <div class="field-block">
                        <label class="field-block-label" for="edit_stok_minimum">Stok minimum (batas peringatan)</label>
                        <input type="number" id="edit_stok_minimum" name="stok_minimum" class="field-input-box" min="0" required>
                    </div>
                </div>

                <!-- Deskripsi Barang -->
                <div class="field-block">
                    <label class="field-block-label" for="edit_deskripsi">Deskripsi</label>
                    <textarea id="edit_deskripsi" name="deskripsi" class="field-input-box" rows="3" style="resize: vertical; font-family: inherit; min-height: 85px; line-height: 1.5; padding: 10px 14px;"></textarea>
                </div>

                <!-- Baris 5: Upload Foto Barang (Modern Interactive Dropzone & Preview) -->
                <div class="field-block">
                    <label class="field-block-label">Foto barang (opsional)</label>
                    <div class="upload-dropzone" id="dropzoneEdit" onclick="document.getElementById('foto_edit').click()">
                        <input type="file" name="foto_produk" id="foto_edit" accept="image/png,image/jpeg,image/webp,image/jpg" hidden onchange="previewUploadImage(this, 'previewEdit', 'defaultStateEdit')" onclick="event.stopPropagation()">
                        
                        <div class="upload-default-state" id="defaultStateEdit">
                            <div class="upload-icon-squircle">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"></path>
                                    <polyline points="7 9 12 4 17 9"></polyline>
                                    <line x1="12" y1="4" x2="12" y2="16"></line>
                                </svg>
                            </div>
                            <div class="upload-texts">
                                <span class="upload-title-bold">Ganti foto barang (opsional)</span>
                                <span class="upload-sub-gray">Klik untuk memilih gambar baru PNG, JPG, atau WEBP (Maks. 2MB).</span>
                            </div>
                        </div>

                        <div id="previewEdit" style="display: none; width: 100%;"></div>
                    </div>
                </div>

                <!-- Baris 5: Tombol Aksi -->
                <div class="modal-footer-actions">
                    <button type="button" class="btn-modal-cancel" onclick="closeEditModal()">Batal</button>
                    <button type="submit" class="btn-modal-save">Simpan Perubahan</button>
                </div>

            </div>
        </form>

    </div>
</div>

<!-- ==========================================================================
     MODAL KONFIRMASI HAPUS BARANG (PERSIS SESUAI GAMBAR REFERENSI USER)
     ========================================================================== -->
<div class="modal-overlay" id="modalDelete">
    <div class="modal-card-dialog modal-delete-dialog">

        <!-- Ikon Tempat Sampah Lingkaran Merah Solid -->
        <div class="delete-icon-circle">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"></path>
            </svg>
        </div>

        <!-- Judul Dialog -->
        <h2 class="delete-modal-title">Hapus Barang <span>dari Katalog?</span></h2>

        <!-- Kartu Ringkasan Produk -->
        <div class="delete-item-card">
            <div class="delete-item-icon-box" id="delThumbInner">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#991B1B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="4" y="11" width="16" height="10" rx="2"></rect>
                    <path d="M8 11V7a4 4 0 0 1 8 0v4"></path>
                </svg>
            </div>
            <div class="delete-item-info">
                <span class="delete-item-cat" id="delItemCatText">PRODUK LISTRIK</span>
                <span class="delete-item-name" id="delItemNameText">Nama Produk</span>
            </div>
        </div>

        <!-- Deskripsi -->
        <p class="delete-modal-desc">
            Barang ini akan dihapus dari katalog toko dan tidak akan terlihat lagi oleh pelanggan.
        </p>

        <!-- Pill Peringatan Kuning -->
        <div class="delete-warning-pill">
            Tindakan ini tidak dapat dibatalkan.
        </div>

        <!-- Form Hapus Tersembunyi -->
        <form id="formRealDelete" action="" method="POST" style="width: 100%;">
            @csrf
            @method('DELETE')

            <!-- Tombol Batal & Ya, Hapus Sekarang -->
            <div class="delete-actions-row">
                <button type="button" class="btn-delete-cancel" onclick="closeDeleteModal()">Batal</button>
                <button type="submit" class="btn-delete-confirm">Ya, Hapus Sekarang</button>
            </div>
        </form>

    </div>
</div>

<!-- TOAST NOTIFIKASI SUKSES & GAGAL -->
@php
    $hasProdukError = session('toast_error_title') || (isset($errors) && $errors->any());
    $hasProdukSuccess = session('success') && !$hasProdukError;
@endphp
@if($hasProdukSuccess || $hasProdukError)
    <div class="produk-toast-wrap" id="produkNoticeToast" role="status" aria-live="polite">
        <div class="produk-toast-card">
            <div class="produk-toast-icon {{ $hasProdukError ? 'is-error' : '' }}" aria-hidden="true">
                @if($hasProdukError)
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="6" x2="12" y2="14"></line>
                        <circle cx="12" cy="18" r="0.8" fill="#ffffff"></circle>
                    </svg>
                @else
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="20 6 9 17 4 12"></polyline>
                    </svg>
                @endif
            </div>
            <div class="produk-toast-body">
                @if($hasProdukError)
                    <h4 class="produk-toast-title">{{ session('toast_error_title', 'Barang gagal ditambahkan') }}</h4>
                    <p class="produk-toast-desc">
                        {{ session('toast_error_desc', isset($errors) && $errors->any() ? $errors->first() : 'Terjadi kesalahan saat menyimpan data barang.') }}
                    </p>
                    <button type="button" class="produk-toast-action" id="btnRetryProdukToast">Periksa kembali</button>
                @else
                    <h4 class="produk-toast-title">{{ session('toast_title', 'Berhasil') }}</h4>
                    <p class="produk-toast-desc">
                        @if(session('toast_product') && session('toast_desc'))
                            <strong>{{ session('toast_product') }}</strong> {{ session('toast_desc') }}
                        @else
                            {{ session('success') }}
                        @endif
                    </p>
                    @if(session('toast_show_catalog_link'))
                        <a href="{{ route('publik.katalog') }}" target="_blank" rel="noopener noreferrer" class="produk-toast-action">Lihat di katalog &rarr;</a>
                    @else
                        <div class="produk-toast-time">Baru saja</div>
                    @endif
                @endif
            </div>
            <button type="button" class="produk-toast-close" id="btnCloseProdukToast" aria-label="Tutup notifikasi">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
            <div class="produk-toast-progress">
                <div class="produk-toast-progress-bar {{ $hasProdukError ? 'is-error' : '' }}" id="produkToastBar"></div>
            </div>
        </div>
    </div>
@endif

<!-- SWEETALERT2 UNTUK POPUP NOTIFIKASI -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // Buka & Tutup Modal Tambah
    function openAddModal() {
        document.getElementById('modalAdd').classList.add('active');
        // Reset state error
        document.getElementById('addAlertError').style.display = 'none';
        document.getElementById('add_harga_jual').classList.remove('input-has-error');
        document.getElementById('addErrHargaJual').style.display = 'none';
    }

    function closeAddModal() {
        document.getElementById('modalAdd').classList.remove('active');
        resetUploadImage('foto_tambah', 'previewAdd', 'defaultStateAdd');
    }

    // Validasi Form Tambah Barang Sesuai Visual Gambar 1
    function validateAddForm(event) {
        const inputHargaJual = document.getElementById('add_harga_jual');
        const inputHargaBeli = document.getElementById('add_harga_beli');
        const alertBox = document.getElementById('addAlertError');
        const errHargaJual = document.getElementById('addErrHargaJual');

        if (inputHargaBeli) {
            inputHargaBeli.value = inputHargaBeli.value.trim().replace(/[^0-9]/g, '');
        }

        const val = inputHargaJual.value.trim().replace(/[^0-9]/g, '');

        if (!val || isNaN(val) || Number(val) <= 0) {
            event.preventDefault();
            alertBox.style.display = 'flex';
            inputHargaJual.classList.add('input-has-error');
            errHargaJual.style.display = 'flex';
            inputHargaJual.focus();
            return false;
        }

        // Normalisasi angka murni sebelum submit
        inputHargaJual.value = val;
        alertBox.style.display = 'none';
        inputHargaJual.classList.remove('input-has-error');
        errHargaJual.style.display = 'none';
        return true;
    }

    // Normalisasi input sebelum submit form edit
    document.addEventListener('DOMContentLoaded', function() {
        const formEdit = document.getElementById('formEditProduct');
        if (formEdit) {
            formEdit.addEventListener('submit', function() {
                const beli = document.getElementById('edit_harga_beli');
                const jual = document.getElementById('edit_harga_jual');
                if (beli) beli.value = beli.value.trim().replace(/[^0-9]/g, '');
                if (jual) jual.value = jual.value.trim().replace(/[^0-9]/g, '');
            });
        }
    });

    // Buka & Tutup Modal Ubah
    function openEditModal(data) {
        const form = document.getElementById('formEditProduct');
        form.action = "{{ url('/data-produk') }}/" + data.id;

        document.getElementById('edit_nama_produk').value = data.nama || '';
        document.getElementById('edit_id_kategori').value = data.id_kategori || '';
        document.getElementById('edit_satuan').value = data.satuan || '';
        document.getElementById('edit_harga_beli').value = Math.round(data.harga_beli) || 0;
        document.getElementById('edit_harga_jual').value = Math.round(data.harga_jual) || 0;
        document.getElementById('edit_stok').value = Math.round(data.stok) || 0;
        document.getElementById('edit_stok_minimum').value = Math.round(data.stok_minimum) || 5;
        document.getElementById('edit_deskripsi').value = data.deskripsi || '';

        // Tampilkan foto produk yang sudah ada jika ada
        if (data.foto && data.foto.trim() !== '') {
            document.getElementById('defaultStateEdit').style.display = 'none';
            const previewEdit = document.getElementById('previewEdit');
            previewEdit.style.display = 'flex';
            previewEdit.innerHTML = `
                <div style="display:flex; align-items:center; justify-content:space-between; width:100%; gap:12px;">
                    <div style="display:flex; align-items:center; gap:12px; overflow:hidden;">
                        <img src="${data.foto}" style="width:48px; height:48px; object-fit:cover; border-radius:10px; border:1px solid #e2e8f0; flex-shrink:0;" alt="Foto Produk">
                        <div style="overflow:hidden; text-align:left;">
                            <div class="upload-title-bold">Foto saat ini terpasang</div>
                            <div class="upload-sub-gray">Klik untuk mengganti gambar baru</div>
                        </div>
                    </div>
                </div>
            `;
        } else {
            resetUploadImage('foto_edit', 'previewEdit', 'defaultStateEdit');
        }

        document.getElementById('modalEdit').classList.add('active');
    }

    function closeEditModal() {
        document.getElementById('modalEdit').classList.remove('active');
        resetUploadImage('foto_edit', 'previewEdit', 'defaultStateEdit');
    }

    // Tutup modal jika klik di luar dialog
    window.addEventListener('click', function(e) {
        if (e.target.classList.contains('modal-overlay')) {
            e.target.classList.remove('active');
        }
    });

    // Preview & Handler Foto Upload
    function previewUploadImage(input, previewId, defaultStateId) {
        const file = input.files && input.files[0];
        const previewBox = document.getElementById(previewId);
        const defaultState = document.getElementById(defaultStateId);
        if (!previewBox) return;

        if (!file) {
            if (defaultState) defaultState.style.display = 'flex';
            previewBox.style.display = 'none';
            previewBox.innerHTML = '';
            return;
        }

        // Cek ekstensi & MIME type (support jpg, jpeg, png, webp)
        const validExtensions = /\.(jpe?g|png|webp)$/i;
        const validTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/jpg'];
        const isValidType = validTypes.includes(file.type.toLowerCase()) || validExtensions.test(file.name);

        if (!isValidType) {
            Swal.fire({
                icon: 'error',
                title: 'Format Tidak Sesuai',
                text: 'Harap gunakan file gambar PNG, JPG, JPEG, atau WEBP!',
                confirmButtonColor: '#082653'
            });
            input.value = '';
            if (defaultState) defaultState.style.display = 'flex';
            previewBox.style.display = 'none';
            return;
        }

        // Cek ukuran file (Maksimal 2MB = 2048 KB)
        if (file.size > 2 * 1024 * 1024) {
            Swal.fire({
                icon: 'warning',
                title: 'Ukuran Terlalu Besar',
                text: 'Ukuran gambar maksimal adalah 2MB! Ukuran file Anda: ' + (file.size / (1024 * 1024)).toFixed(2) + ' MB',
                confirmButtonColor: '#082653'
            });
            input.value = '';
            if (defaultState) defaultState.style.display = 'flex';
            previewBox.style.display = 'none';
            return;
        }

        const reader = new FileReader();
        reader.onload = function(e) {
            if (defaultState) defaultState.style.display = 'none';
            previewBox.style.display = 'flex';
            const sizeKb = (file.size / 1024).toFixed(1);
            previewBox.innerHTML = `
                <div style="display:flex; align-items:center; justify-content:space-between; width:100%; gap:12px;">
                    <div style="display:flex; align-items:center; gap:12px; overflow:hidden;">
                        <img src="${e.target.result}" style="width:48px; height:48px; object-fit:cover; border-radius:10px; border:1px solid #e2e8f0; flex-shrink:0;" alt="Preview Foto">
                        <div style="overflow:hidden; text-align:left;">
                            <div class="upload-title-bold" style="white-space:nowrap; overflow:hidden; text-overflow:ellipsis; max-width:240px;" title="${file.name}">${file.name}</div>
                            <div class="upload-sub-gray">${sizeKb} KB • Klik untuk ganti foto</div>
                        </div>
                    </div>
                    <button type="button" onclick="event.stopPropagation(); resetUploadImage('${input.id}', '${previewId}', '${defaultStateId}')" style="background:#fee2e2; border:none; color:#991B1B; padding:6px 12px; border-radius:8px; font-size:12px; font-weight:600; cursor:pointer; flex-shrink:0;">
                        Hapus
                    </button>
                </div>
            `;
        };
        reader.readAsDataURL(file);
    }

    function resetUploadImage(inputId, previewId, defaultStateId) {
        const input = document.getElementById(inputId);
        const previewBox = document.getElementById(previewId);
        const defaultState = document.getElementById(defaultStateId);
        if (input) input.value = '';
        if (previewBox) {
            previewBox.style.display = 'none';
            previewBox.innerHTML = '';
        }
        if (defaultState) defaultState.style.display = 'flex';
    }

    // Setup Drag & Drop untuk Dropzone
    document.addEventListener('DOMContentLoaded', function() {
        ['dropzoneAdd', 'dropzoneEdit'].forEach(function(zoneId) {
            const zone = document.getElementById(zoneId);
            if (!zone) return;

            ['dragenter', 'dragover'].forEach(function(eventName) {
                zone.addEventListener(eventName, function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    zone.style.borderColor = '#082653';
                    zone.style.background = '#eff6ff';
                }, false);
            });

            ['dragleave', 'drop'].forEach(function(eventName) {
                zone.addEventListener(eventName, function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    zone.style.borderColor = '';
                    zone.style.background = '';
                }, false);
            });

            zone.addEventListener('drop', function(e) {
                const dt = e.dataTransfer;
                if (dt && dt.files && dt.files.length > 0) {
                    const inputId = zoneId === 'dropzoneAdd' ? 'foto_tambah' : 'foto_edit';
                    const previewId = zoneId === 'dropzoneAdd' ? 'previewAdd' : 'previewEdit';
                    const defaultStateId = zoneId === 'dropzoneAdd' ? 'defaultStateAdd' : 'defaultStateEdit';
                    const input = document.getElementById(inputId);
                    if (input) {
                        input.files = dt.files;
                        previewUploadImage(input, previewId, defaultStateId);
                    }
                }
            }, false);
        });
    });

    function escapeHtmlAttr(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    // =========================================================================
    // MODAL KONFIRMASI HAPUS BARANG
    // =========================================================================
    function openDeleteModal(actionUrl, productName, photoUrl, namaUpper, categoryName) {
        const modal = document.getElementById('modalDelete');
        const form = document.getElementById('formRealDelete');
        const nameEl = document.getElementById('delItemNameText');
        const catEl = document.getElementById('delItemCatText');
        const thumbInner = document.getElementById('delThumbInner');

        form.action = actionUrl;
        nameEl.textContent = productName;

        const catUpper = (categoryName || 'PRODUK LISTRIK').trim().toUpperCase();
        const checkStr = ((namaUpper || '') + ' ' + catUpper).toUpperCase();
        if (catEl) {
            catEl.textContent = catUpper === 'GEMBOK' ? 'GEMBOK & KEAMANAN' : catUpper;
        }

        const fallbackSvg = checkStr.includes('GEMBOK')
            ? `<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#991B1B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="11" width="16" height="10" rx="2"></rect><path d="M8 11V7a4 4 0 0 1 8 0v4"></path></svg>`
            : (checkStr.includes('LAMPU') || checkStr.includes('LED') || checkStr.includes('PIJAR'))
                ? `<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#991B1B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18h6M10 21h4"></path><path d="M12 3a6 6 0 0 0-3.5 10.9c.6.5 1 1.2 1 2.1h5c0-.9.4-1.6 1-2.1A6 6 0 0 0 12 3z"></path></svg>`
                : (checkStr.includes('KABEL') || checkStr.includes('NYM') || checkStr.includes('SUPREME'))
                    ? `<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#991B1B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M13 2 4 14h7l-1 8 9-12h-7z"></path></svg>`
                    : `<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#991B1B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>`;

        if (photoUrl && photoUrl.trim() !== '') {
            thumbInner.innerHTML = `<img src="${escapeHtmlAttr(photoUrl)}" alt="${escapeHtmlAttr(productName)}" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"><span style="display:none;align-items:center;justify-content:center;width:100%;height:100%;">${fallbackSvg}</span>`;
        } else {
            thumbInner.innerHTML = fallbackSvg;
        }

        modal.classList.add('active');
    }

    function closeDeleteModal() {
        document.getElementById('modalDelete').classList.remove('active');
    }

    // Notifikasi Sukses & Gagal Toast Modern dari Laravel
    (function () {
        const toastEl = document.getElementById('produkNoticeToast');
        const barEl = document.getElementById('produkToastBar');
        const closeBtn = document.getElementById('btnCloseProdukToast');
        const retryBtn = document.getElementById('btnRetryProdukToast');
        if (!toastEl) return;

        let hideTimer = null;
        function hideToast() {
            toastEl.classList.remove('show');
            if (hideTimer) clearTimeout(hideTimer);
        }

        requestAnimationFrame(function () {
            toastEl.classList.add('show');
            if (barEl) {
                requestAnimationFrame(function () {
                    barEl.style.width = '0%';
                });
            }
        });

        hideTimer = setTimeout(hideToast, 5500);
        if (closeBtn) closeBtn.addEventListener('click', hideToast);
        if (retryBtn) {
            retryBtn.addEventListener('click', function () {
                hideToast();
                if (typeof openAddModal === 'function') openAddModal();
            });
        }
    })();
</script>

</body>
</html>