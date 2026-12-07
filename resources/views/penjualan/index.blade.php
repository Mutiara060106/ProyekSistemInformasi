<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Listrik Sinar Sejahtera</title>
    <link rel="icon" type="image/png" href="{{ asset('images/Logo sinar sejahtera.png') }}">

    <!-- Google Fonts: Inter & Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">

    <style>
        /* ==========================================================================
           RESET & CSS VARIABLES
           ========================================================================== */
        *, *::before, *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --bg-page: #f5f7fc;
            --sidebar-bg: #ffffff;
            --brand-red: #991B1B;
            --brand-red-hover: #c42b32;
            --navy-dark: #082653;
            --navy-deep: #172250;
            --royal-blue: #082653;
            --text-dark: #082653;
            --text-muted: #5b6b82;
            --border-card: #e3e8f4;
            --border-input: #c6cfe3;
            --font-heading: 'Poppins', sans-serif;
            --font-body: 'Inter', sans-serif;
        }

        body {
            font-family: var(--font-body);
            background: var(--bg-page);
            color: var(--text-dark);
            line-height: 1.5;
            min-height: 100vh;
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
            min-height: 100vh;
            background: var(--bg-page);
        }

        /* ==========================================================================
           SIDEBAR (NAVBAR KIRI MODERN SESUAI BRAND SINAR SEJAHTERA)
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
            z-index: 50;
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
            letter-spacing: 2px;
            color: #5b616e;
        }

        .brand-title-main {
            font-family: var(--font-heading);
            font-size: 17px;
            font-weight: 800;
            line-height: 1.15;
            color: #082653;
        }

        .brand-subtitle-sub {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.5px;
            color: #991B1B;
        }

        .sidebar-divider {
            height: 1px;
            background: #e2e8f0;
        }

        .sidebar-menu-heading {
            padding: 0 6px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.5px;
            color: #8c96a8;
        }

        .nav-links-list {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .nav-link-item {
            min-height: 46px;
            box-sizing: border-box;
            padding: 6px 14px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 14px;
            font-weight: 600;
            color: #334155;
            transition: all 0.2s ease;
        }

        .nav-link-item svg {
            flex-shrink: 0;
            stroke: #64748b;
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
            background: linear-gradient(135deg, #082653, #144bb8);
            font-weight: 700;
            color: #ffffff;
            box-shadow: 0 4px 14px rgba(8, 38, 83, 0.35);
        }

        .nav-link-item.active svg {
            stroke: #ffffff !important;
        }

        .btn-sidebar-logout {
            margin-top: auto;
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
            width: 100%;
            transition: all 0.2s ease;
        }

        .btn-sidebar-logout svg {
            stroke: #991B1B !important;
        }

        .btn-sidebar-logout:hover {
            background: #ffe4e6;
            border-color: #fca5a5;
            color: #b91c1c;
        }

        /* ==========================================================================
           MAIN CONTENT AREA
           ========================================================================== */
        .main-wrapper {
            flex: 1;
            min-width: 0;
            box-sizing: border-box;
            padding: 28px 32px;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        /* Top Header Bar */
        .top-header-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .header-title-box {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .header-title-box h1 {
            margin: 0;
            font-family: var(--font-heading);
            font-size: 26px;
            font-weight: 800;
            color: var(--navy-dark);
            letter-spacing: -0.5px;
        }

        .header-title-box span {
            font-size: 14px;
            color: var(--text-muted);
        }

        .top-right-profile {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .profile-v-divider {
            width: 1px;
            height: 36px;
            background: #E2E8F0;
        }

        .header-user-profile {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .profile-text-col {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 3px;
        }

        .profile-user-name {
            font-size: 15px;
            font-weight: 700;
            line-height: 1.2;
            color: #082653;
        }

        .profile-role-pill {
            padding: 2px 10px;
            border-radius: 20px;
            background: #ffd0d6;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.8px;
            color: #8c1226;
            display: inline-block;
        }

        .profile-avatar-circle {
            width: 44px;
            height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #142852;
            font-family: var(--font-heading);
            font-size: 15px;
            font-weight: 800;
            color: #ffffff;
            box-shadow: 0 2px 8px rgba(20, 40, 82, 0.2);
        }

        /* ==========================================================================
           PROGRESS STEP TRACKER BAR (4 TAHAP SESUAI FILE MOCKUP)
           ========================================================================== */
        .step-tracker-card {
            display: flex;
            align-items: center;
            box-sizing: border-box;
            padding: 16px 22px;
            border: 1px solid var(--border-card);
            border-radius: 18px;
            background: #ffffff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.02);
        }

        .step-node {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }

        .step-circle {
            width: 34px;
            height: 34px;
            flex: none;
            box-sizing: border-box;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-size: 14px;
            font-weight: 800;
            transition: all 0.2s ease;
        }

        /* Done Node */
        .step-circle.done {
            background: var(--navy-dark);
            color: #ffffff;
        }

        /* Active Form Node */
        .step-circle.active-red {
            background: #991B1B;
            color: #ffffff;
            box-shadow: 0 0 0 5px rgba(153, 27, 27, 0.18);
        }

        /* Error Node */
        .step-circle.error-red {
            border: 2px solid #c62828;
            background: #ffe9e7;
            color: #991B1B;
        }

        /* Pending Node */
        .step-circle.pending {
            border: 2px solid #c3cbe0;
            background: #ffffff;
            color: #5b6b82;
        }

        .step-text-wrap {
            display: flex;
            flex-direction: column;
            gap: 1px;
        }

        .step-title-text {
            font-size: 13px;
            font-weight: 700;
            color: var(--navy-dark);
        }

        .step-title-text.muted {
            color: #5b6b82;
        }

        .step-title-text.danger {
            color: #8c1d18;
        }

        .step-sub-text {
            font-size: 12px;
            color: #5b6b82;
        }

        .step-sub-text.danger {
            color: #991B1B;
        }

        .step-line-divider {
            flex: 1;
            min-width: 20px;
            height: 2px;
            margin: 0 14px;
            border-radius: 2px;
            background: #d6dcec;
        }

        .step-line-divider.completed {
            background: var(--navy-dark);
        }

        /* ==========================================================================
           ALERT BANNERS (ERROR & SUCCESS SESUAI FILE MOCKUP)
           ========================================================================== */
        .alert-banner-box {
            display: flex;
            align-items: center;
            gap: 12px;
            box-sizing: border-box;
            padding: 14px 18px;
            border-radius: 14px;
            font-size: 14px;
            font-weight: 600;
            line-height: 1.45;
            animation: slideDownFade 0.25s ease-out;
        }

        @keyframes slideDownFade {
            from { opacity: 0; transform: translateY(-6px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .alert-banner-box.alert-error {
            border: 1px solid #ffd6d2;
            background: #ffe9e7;
            color: #8c1d18;
        }

        .alert-banner-box.alert-success {
            border: 1px solid #b7ebd0;
            background: #e3f6ec;
            color: #0f7a47;
        }

        /* ==========================================================================
           TWO COLUMN LAYOUT (FORMULIR KIRI & RINGKASAN KANAN)
           ========================================================================== */
        .sales-two-col-grid {
            display: flex;
            gap: 24px;
            align-items: flex-start;
        }

        /* Card Panel Umum */
        .card-panel {
            box-sizing: border-box;
            padding: 24px;
            display: flex;
            flex-direction: column;
            border: 1px solid #e6e8ec;
            border-radius: 22px;
            background: #ffffff;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.02);
        }

        .card-panel-title {
            margin: 0;
            font-family: var(--font-heading);
            font-size: 18px;
            font-weight: 700;
            color: var(--navy-dark);
        }

        .card-panel-desc {
            font-size: 13px;
            line-height: 1.6;
            color: #5b616e;
        }

        /* Kolom Kiri: Form Catat Penjualan */
        .col-form-left {
            flex: 1.6;
            min-width: 0;
            gap: 18px;
        }

        /* Tanggal Penjualan Interactive Box */
        .form-field-group {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 700;
            color: var(--navy-dark);
        }

        .date-picker-box {
            position: relative;
            display: flex;
            align-items: center;
            gap: 10px;
            height: 46px;
            box-sizing: border-box;
            padding: 0 14px;
            border: 1px solid #e0e3e8;
            border-radius: 12px;
            background: #f5f7fc;
            font-size: 14px;
            color: #3d4350;
            cursor: pointer;
            user-select: none;
            transition: border-color 0.2s ease, background 0.2s ease;
        }

        .date-picker-box:hover {
            border-color: #082653;
            background: #eff5ff;
        }

        .date-hidden-input {
            position: absolute;
            opacity: 0;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            cursor: pointer;
        }

        /* Cari Barang Dropdown Search Container */
        .search-catalog-card {
            overflow: hidden;
            border: 2px solid #991B1B;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 8px 24px rgba(20, 22, 27, 0.08);
        }

        .search-catalog-input-row {
            display: flex;
            align-items: center;
            gap: 12px;
            height: 50px;
            box-sizing: border-box;
            padding: 0 16px;
        }

        .search-catalog-input-row input {
            flex: 1;
            height: 100%;
            border: 0;
            outline: 0;
            background: transparent;
            font-family: var(--font-body);
            font-size: 15px;
            color: var(--navy-dark);
        }

        .search-catalog-input-row input::placeholder {
            color: #8c96a8;
        }

        .search-results-list {
            display: flex;
            flex-direction: column;
            max-height: 280px;
            overflow-y: auto;
        }

        .catalog-result-row {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            border-top: 1px solid #eceef2;
            transition: background 0.15s ease;
        }

        .catalog-result-row:hover {
            background: #f8fafc;
        }

        .item-icon-box {
            width: 42px;
            height: 42px;
            flex: none;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: #f5f7fc;
            overflow: hidden;
        }

        .item-icon-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .catalog-info-col {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .catalog-product-name {
            font-size: 14px;
            font-weight: 700;
            color: var(--navy-dark);
        }

        .catalog-product-meta {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            color: #5b616e;
        }

        .badge-stok-rendah {
            padding: 2px 8px;
            border-radius: 6px;
            background: #ffe3e0;
            font-size: 11px;
            font-weight: 700;
            color: #991B1B;
        }

        .btn-add-catalog {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            border: 0;
            border-radius: 10px;
            background: #991B1B;
            font-size: 13px;
            font-weight: 700;
            color: #ffffff;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-add-catalog:hover {
            background: #c42b32;
            transform: translateY(-1px);
        }

        .btn-already-added {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            border-radius: 10px;
            background: #eceef2;
            font-size: 13px;
            font-weight: 700;
            color: #3d4350;
            user-select: none;
        }

        /* ==========================================================================
           BARANG YANG DIJUAL (LIST ITEM DALAM FORM)
           ========================================================================== */
        .sale-items-section {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .sale-items-title {
            margin: 0;
            font-size: 14px;
            font-weight: 700;
            color: var(--navy-dark);
        }

        .sale-items-container {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .sale-item-card {
            display: flex;
            flex-direction: column;
            gap: 8px;
            padding: 14px 16px;
            border: 1px solid #d8dbe1;
            border-radius: 16px;
            background: #ffffff;
            transition: border-color 0.2s ease, background 0.2s ease;
        }

        .sale-item-card.has-error {
            border-color: #ffd6d2;
            background: #fff8f8;
        }

        .sale-item-main-row {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .sale-item-info-wrap {
            flex: 1;
            min-width: 0;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .stepper-control-box {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .btn-stepper {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #d8dbe1;
            border-radius: 10px;
            background: #ffffff;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .btn-stepper:hover {
            border-color: #082653;
            background: #f0f6ff;
        }

        .input-qty-number {
            box-sizing: border-box;
            width: 56px;
            height: 36px;
            border: 1px solid #d8dbe1;
            border-radius: 10px;
            text-align: center;
            font-family: var(--font-body);
            font-size: 14px;
            font-weight: 700;
            color: var(--navy-dark);
            outline: none;
            transition: border-color 0.2s ease;
        }

        .input-qty-number.has-error {
            border-color: #c62828;
            background: #ffe9e7;
            color: #991B1B;
        }

        .item-subtotal-price {
            width: 120px;
            text-align: right;
            font-size: 14px;
            font-weight: 700;
            color: var(--navy-dark);
        }

        .btn-remove-item {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #f2b8b3;
            border-radius: 10px;
            background: #fff7f6;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-remove-item:hover {
            background: #ffd0d6;
            border-color: #991B1B;
        }

        .item-error-msg-box {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            border-radius: 8px;
            background: #ffe9e7;
            font-size: 12px;
            font-weight: 600;
            color: #991B1B;
        }

        /* Empty state inside items container */
        .empty-sale-items-box {
            border: 1.5px dashed #cbd5e1;
            border-radius: 14px;
            padding: 32px 16px;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            color: #64748b;
            font-size: 13px;
        }

        /* ==========================================================================
           KOLOM KANAN: RINGKASAN PENJUALAN
           ========================================================================== */
        .col-summary-right {
            flex: 1;
            min-width: 0;
            gap: 16px;
        }

        .summary-metric-line {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            font-size: 14px;
            color: #3d4350;
        }

        .summary-metric-val {
            font-weight: 600;
            color: var(--navy-dark);
        }

        .summary-line-separator {
            height: 1px;
            background: #eceef2;
        }

        .summary-price-container {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .summary-price-label {
            font-size: 13px;
            color: #5b616e;
        }

        .summary-price-val {
            font-family: var(--font-heading);
            font-size: 32px;
            font-weight: 800;
            color: var(--navy-dark);
            line-height: 1.2;
        }

        .btn-save-sale-submit {
            height: 52px;
            border: 0;
            border-radius: 14px;
            background: #991B1B;
            box-shadow: 0 8px 20px rgba(153, 27, 27, 0.3);
            font-size: 15px;
            font-weight: 700;
            color: #ffffff;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-save-sale-submit:hover {
            background: #c42b32;
            transform: translateY(-1px);
            box-shadow: 0 10px 24px rgba(153, 27, 27, 0.4);
        }

        .btn-save-sale-submit:active {
            transform: scale(0.98);
        }

        .btn-cancel-sale {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 46px;
            border: 1px solid #c3c8d0;
            border-radius: 14px;
            font-size: 14px;
            font-weight: 700;
            color: #3d4350;
            background: #ffffff;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-cancel-sale:hover {
            background: #f8fafc;
            border-color: #94a3b8;
        }

        .summary-note-text {
            font-size: 12px;
            line-height: 1.6;
            color: #5b616e;
        }

        /* ==========================================================================
           TAMPILAN BERHASIL DISIMPAN (SESUAI PenjualanBerhasil.dc.html)
           ========================================================================== */
        .col-success-recorded {
            flex: 1.3;
            min-width: 0;
            gap: 14px;
        }

        .col-success-stock {
            flex: 1;
            min-width: 0;
            gap: 14px;
        }

        .success-item-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 12px 0;
            border-top: 1px solid #eceef2;
        }

        .success-total-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-top: 14px;
            border-top: 2px solid var(--navy-dark);
        }

        .stock-updated-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 14px 16px;
            border: 1px solid #e6e8ec;
            border-radius: 14px;
        }

        .badge-status-pill {
            padding: 5px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
        }

        .badge-status-pill.status-aman {
            background: #e3f6ec;
            color: #0f7a47;
        }

        .badge-status-pill.status-menipis {
            background: #ffe3e0;
            color: #991B1B;
        }

        .btn-new-sale-link {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            height: 50px;
            margin-top: 4px;
            border-radius: 14px;
            background: var(--navy-dark);
            font-size: 14px;
            font-weight: 700;
            color: #ffffff;
            transition: all 0.2s ease;
        }

        .btn-new-sale-link:hover {
            background: #172250;
            transform: translateY(-1px);
            box-shadow: 0 4px 14px rgba(31, 44, 97, 0.3);
        }

        /* Responsive Design */
        @media (min-width: 1025px) and (max-width: 1280px) {
            .top-header-row {
                flex-wrap: wrap;
                gap: 12px;
            }
            .col-form-left, .col-summary-right, .col-success-recorded, .col-success-stock {
                min-width: 0;
            }
        }

        @media (max-width: 1024px) {
            .top-header-row {
                flex-wrap: wrap;
                gap: 12px;
            }
            .sales-two-col-grid {
                flex-direction: column;
            }
            .col-form-left, .col-summary-right, .col-success-recorded, .col-success-stock {
                width: 100%;
                flex: none;
            }
            .step-tracker-card {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }
        }

        @media (max-width: 768px) {
            .main-wrapper {
                padding: 16px 14px calc(90px + env(safe-area-inset-bottom, 0px)) !important;
                gap: 16px !important;
            }
            .top-header-row {
                flex-direction: column;
                align-items: stretch;
                gap: 12px;
            }
            .header-title-box h1 {
                font-size: 22px;
            }
            .header-title-box span {
                font-size: 13px;
                line-height: 1.5;
            }
            .top-right-profile {
                width: 100%;
                box-sizing: border-box;
                justify-content: space-between;
                gap: 12px;
                padding: 10px 12px;
                background: #ffffff;
                border: 1px solid #E2E8F0;
                border-radius: 18px;
                box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
            }
            .profile-v-divider {
                display: none !important;
            }
            .header-user-profile {
                order: -1;
                flex-direction: row-reverse;
                gap: 10px;
            }
            .profile-text-col {
                align-items: flex-start;
            }
            .profile-avatar-circle {
                width: 40px;
                height: 40px;
                font-size: 14px;
            }
            .step-tracker-card {
                flex-direction: column;
                align-items: stretch;
                padding: 16px 16px;
                border-radius: 16px;
                gap: 0;
                overflow-x: visible;
            }
            .step-node {
                width: 100%;
                align-items: center;
                gap: 12px;
            }
            .step-circle {
                width: 32px;
                height: 32px;
                font-size: 13px;
            }
            .step-text-wrap {
                flex: 1;
                min-width: 0;
            }
            .step-title-text {
                font-size: 13.5px;
                line-height: 1.3;
            }
            .step-sub-text {
                font-size: 12px;
                line-height: 1.35;
            }
            .step-line-divider {
                width: 2px !important;
                min-width: 2px !important;
                height: 14px !important;
                flex: none !important;
                margin: 4px 0 4px 15px !important;
                border-radius: 2px;
            }
            .card-box {
                padding: 18px 16px;
                border-radius: 18px;
            }
            .item-cart-row,
            .cart-item-row,
            .success-item-row,
            .stock-updated-card {
                flex-wrap: wrap;
                gap: 10px;
            }
            .payment-methods-row,
            .payment-options-row,
            .quick-cash-row,
            .form-row-2col {
                grid-template-columns: 1fr !important;
                flex-direction: column !important;
            }
            .btn-submit-sale,
            .btn-new-sale-link,
            .btn-add-item-dashed {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
@include('partials.sidebar-theme')

<div class="layout-wrapper">

    <!-- ==========================================================================
         SIDEBAR OWNER PANEL (SESUAI BRAND SINAR SEJAHTERA)
         ========================================================================== -->
    <aside class="sidebar">
        <!-- Logo Brand Sinar Sejahtera -->
        <div class="sidebar-brand">
            <div class="brand-logo-squircle">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#991B1B" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M13 2 4 14h7l-1 8 9-12h-7z"></path>
                </svg>
            </div>
            <div class="brand-text-col">
                <span class="brand-badge-top">TOKO LISTRIK</span>
                <span class="brand-title-main">Sinar Sejahtera</span>
            </div>
        </div>

        <div class="sidebar-divider"></div>

        <!-- Menu Utama -->
        <span class="sidebar-menu-heading">MENU UTAMA</span>

        <nav class="nav-links-list">
            <!-- 1. Dashboard -->
            <a href="{{ route('dashboard') }}" class="nav-link-item">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 11 12 3l9 8"></path>
                    <path d="M5 10v10h14V10"></path>
                </svg>
                Dashboard
            </a>

            <!-- 2. Profil & Informasi Toko -->
            <a href="{{ route('profil-toko') }}" class="nav-link-item">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M4 9 5.500 4h13L20 9"></path>
                    <path d="M4 9a2.700 2.700 0 0 0 5.300 0 2.700 2.700 0 0 0 5.400 0A2.700 2.700 0 0 0 20 9"></path>
                    <path d="M5 12v8h14v-8"></path>
                </svg>
                Profil & Informasi Toko
            </a>

            <!-- 3. Data Barang -->
            <a href="{{ route('produk.index') }}" class="nav-link-item">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M21 8 12 3 3 8v8l9 5 9-5z"></path>
                    <path d="m3 8 9 5 9-5M12 13v8"></path>
                </svg>
                Data Barang
            </a>

            <!-- 4. Barang Masuk -->
            <a href="{{ route('barang-masuk.create') }}" class="nav-link-item">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 3v12M7 10l5 5 5-5"></path>
                    <path d="M4 17v3h16v-3"></path>
                </svg>
                Barang Masuk
            </a>

            <!-- 5. Penjualan (Active) -->
            <a href="{{ route('penjualan.index') }}" class="nav-link-item active">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="9" cy="20" r="1.500"></circle>
                    <circle cx="18" cy="20" r="1.500"></circle>
                    <path d="M2 3h3l2.500 12h11L21 7H6"></path>
                </svg>
                Penjualan
            </a>

            <!-- 6. Laporan Stok & Penjualan -->
            <a href="{{ route('laporan.index') }}" class="nav-link-item">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="18" y1="20" x2="18" y2="10"></line>
                    <line x1="12" y1="20" x2="12" y2="4"></line>
                    <line x1="6" y1="20" x2="6" y2="14"></line>
                </svg>
                Laporan Stok & Penjualan
            </a>

            <!-- 7. Moderasi Rating & Ulasan -->
            <a href="{{ route('moderasi-ulasan') }}" class="nav-link-item">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                </svg>
                Moderasi Rating & Ulasan
            </a>
        </nav>

        <!-- Tombol Logout -->
        <form action="{{ route('logout') }}" method="POST" style="margin-top: auto;">
            @csrf
            <button type="submit" class="btn-sidebar-logout">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"></path>
                </svg>
                Logout
            </button>
        </form>
    </aside>

    <!-- ==========================================================================
         MAIN CONTENT WRAPPER
         ========================================================================== -->
    <main class="main-wrapper">

        <!-- Header Bar -->
        <header class="top-header-row">
            <div class="header-title-box">
                <h1>Penjualan</h1>
                <span>{{ !empty($lastSale) ? 'Catat penjualan, stok langsung berkurang otomatis.' : 'Lengkapi data penjualan pada formulir di bawah. Stok berkurang otomatis setelah disimpan.' }}</span>
            </div>

            <div class="top-right-profile">
                <a href="{{ route('moderasi-ulasan') }}" class="owner-notif-btn" aria-label="Notifikasi ulasan" title="Notifikasi Ulasan">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#14161b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9M13.700 21a2 2 0 0 1-3.400 0"></path>
                    </svg>
                    <span class="notif-badge-dot owner-notif-dot"></span>
                </a>

                <div class="profile-v-divider"></div>

                <div class="header-user-profile">
                    <div class="profile-text-col">
                        <span class="profile-user-name">Hubaib Shiddiq</span>
                        <span class="profile-role-pill">OWNER</span>
                    </div>
                    <div class="profile-avatar-circle">
                        HS
                    </div>
                </div>
            </div>
        </header>

        <!-- ======================================================================
             PROGRESS STEP TRACKER BAR (4 TAHAP SESUAI SEMUA MOCKUP)
             ====================================================================== -->
        <section class="step-tracker-card" aria-label="Tahapan proses penjualan">
            <!-- Tahap 1: Terima Pembayaran -->
            <div class="step-node">
                <div class="step-circle done">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m5 12 5 5 9-10"></path>
                    </svg>
                </div>
                <div class="step-text-wrap">
                    <span class="step-title-text">Terima pembayaran</span>
                    <span class="step-sub-text">Dari pelanggan</span>
                </div>
            </div>

            <div class="step-line-divider completed"></div>

            <!-- Tahap 2: Pilih Barang dan Jumlah -->
            <div class="step-node">
                <div class="step-circle {{ !empty($lastSale) ? 'done' : 'active-red' }}" id="stepCircle2">
                    @if(!empty($lastSale))
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m5 12 5 5 9-10"></path>
                        </svg>
                    @else
                        2
                    @endif
                </div>
                <div class="step-text-wrap">
                    <span class="step-title-text">Pilih barang dan jumlah</span>
                    <span class="step-sub-text">Harga dan total tampil otomatis</span>
                </div>
            </div>

            <div class="step-line-divider {{ !empty($lastSale) ? 'completed' : '' }}" id="stepLine2"></div>

            <!-- Tahap 3: Simpan Penjualan -->
            <div class="step-node">
                <div class="step-circle {{ !empty($lastSale) ? 'done' : 'pending' }}" id="stepCircle3">
                    @if(!empty($lastSale))
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m5 12 5 5 9-10"></path>
                        </svg>
                    @else
                        3
                    @endif
                </div>
                <div class="step-text-wrap">
                    <span class="step-title-text {{ empty($lastSale) ? 'muted' : '' }}" id="stepTitle3">{{ !empty($lastSale) ? 'Simpan penjualan' : 'Simpan penjualan' }}</span>
                    <span class="step-sub-text" id="stepSub3">{{ !empty($lastSale) ? 'Validasi dan cek stok lolos' : 'Validasi dan cek stok' }}</span>
                </div>
            </div>

            <div class="step-line-divider {{ !empty($lastSale) ? 'completed' : '' }}" id="stepLine3"></div>

            <!-- Tahap 4: Stok Terbaru -->
            <div class="step-node">
                <div class="step-circle {{ !empty($lastSale) ? 'done' : 'pending' }}" id="stepCircle4">
                    @if(!empty($lastSale))
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m5 12 5 5 9-10"></path>
                        </svg>
                    @else
                        4
                    @endif
                </div>
                <div class="step-text-wrap">
                    <span class="step-title-text {{ empty($lastSale) ? 'muted' : '' }}" id="stepTitle4">Stok terbaru</span>
                    <span class="step-sub-text">Aman atau menipis</span>
                </div>
            </div>
        </section>

        @if(!empty($lastSale))
            <!-- ==================================================================
                 TAMPILAN 2: SETELAH BERHASIL DISIMPAN (SESUAI PenjualanBerhasil.dc.html)
                 ================================================================== -->
            <!-- Banner Hijau Sukses -->
            <div class="alert-banner-box alert-success">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#0f7a47" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="9"></circle>
                    <path d="m8 12 3 3 5-6"></path>
                </svg>
                <span>Penjualan berhasil disimpan. Stok sudah diperbarui.</span>
            </div>

            <div class="sales-two-col-grid">
                <!-- Kolom Kiri: Penjualan yang Dicatat -->
                <div class="card-panel col-success-recorded">
                    <h2 class="card-panel-title">Penjualan yang dicatat</h2>

                    <div style="display: flex; flex-direction: column;">
                        @foreach($lastSale['items'] ?? [] as $rec)
                            <div class="success-item-row">
                                <div style="display: flex; flex-direction: column; gap: 2px;">
                                    <span style="font-size: 14px; font-weight: 700; color: #082653;">{{ $rec['nama_produk'] }}</span>
                                    <span style="font-size: 12px; color: #5b616e;">{{ $rec['jumlah'] }} {{ $rec['satuan'] }} × Rp {{ number_format($rec['harga_jual'], 0, ',', '.') }}</span>
                                </div>
                                <span style="font-size: 14px; font-weight: 700; color: #082653;">Rp {{ number_format($rec['subtotal'], 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="success-total-row">
                        <span style="font-size: 15px; font-weight: 700; color: #082653;">Total harga</span>
                        <span style="font-family: var(--font-heading); font-size: 26px; font-weight: 800; color: #082653;">Rp {{ number_format($lastSale['total_harga'] ?? 0, 0, ',', '.') }}</span>
                    </div>
                </div>

                <!-- Kolom Kanan: Stok Terbaru -->
                <div class="card-panel col-success-stock">
                    <h2 class="card-panel-title">Stok terbaru</h2>
                    <span class="card-panel-desc">Stok sudah berkurang dan statusnya diperbarui.</span>

                    <div style="display: flex; flex-direction: column; gap: 10px; margin-top: 4px;">
                        @foreach($lastSale['stock_updates'] ?? [] as $stk)
                            <div class="stock-updated-card">
                                <div style="display: flex; flex-direction: column; gap: 2px;">
                                    <span style="font-size: 14px; font-weight: 700; color: #082653;">{{ $stk['nama_produk'] }}</span>
                                    <span style="font-size: 13px; color: #5b616e;">Sisa stok: {{ $stk['sisa_stok'] }} {{ $stk['satuan'] }}</span>
                                </div>
                                @if(strtolower($stk['status'] ?? 'aman') === 'aman')
                                    <span class="badge-status-pill status-aman">Aman</span>
                                @else
                                    <span class="badge-status-pill status-menipis">Menipis</span>
                                @endif
                            </div>
                        @endforeach
                    </div>

                    <a href="{{ route('penjualan.reset') }}" class="btn-new-sale-link">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#9db4ff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 5v14M5 12h14"></path>
                        </svg>
                        Catat penjualan baru
                    </a>
                </div>
            </div>

        @else

            <!-- ==================================================================
                 TAMPILAN 1: FORMULIR CATAT PENJUALAN
                 (SESUAI FormPenjualan.dc.html, Penjualan.dc.html, PenjualanTidakValid.dc.html)
                 ================================================================== -->

            <!-- Banner Merah Peringatan (Stok Tidak Cukup / Data Tidak Valid) -->
            <div id="topAlertBanner" class="alert-banner-box alert-error" style="display: {{ session('error_stok') ? 'flex' : 'none' }};">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#991B1B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="9"></circle>
                    <path d="M12 7.500v5M12 16v.1"></path>
                </svg>
                <span id="topAlertText">{{ session('error_stok', 'Penjualan belum bisa disimpan. Ada barang yang stoknya tidak cukup. Ubah jumlahnya, lalu klik Simpan Penjualan lagi.') }}</span>
            </div>

            <form id="formPenjualan" action="{{ route('penjualan.store') }}" method="POST">
                @csrf

                <div class="sales-two-col-grid">

                    <!-- KOLOM KIRI: FORMULIR PENJUALAN -->
                    <div class="card-panel col-form-left">
                        <h2 class="card-panel-title">Catat penjualan</h2>
                        <span class="card-panel-desc">Terima pembayaran dari pelanggan dulu, lalu cari barang dan isi jumlahnya.</span>

                        <!-- Field Tanggal Penjualan (Tidak Manual, Tinggal Pilih Tanggal) -->
                        <div class="form-field-group">
                            <label class="form-label">Tanggal penjualan</label>
                            <div class="date-picker-box" onclick="openDatePicker()">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#5b616e" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="3" y="5" width="18" height="16" rx="3"></rect>
                                    <path d="M3 10h18M8 3v4M16 3v4"></path>
                                </svg>
                                <span id="dateDisplayText">{{ \Carbon\Carbon::now()->locale('id')->isoFormat('D MMMM Y') }}</span>
                                <input type="date" id="tanggalInput" name="tanggal_penjualan" value="{{ date('Y-m-d') }}" class="date-hidden-input" onchange="handleDateChange(this.value)">
                            </div>
                        </div>

                        <!-- Field Cari Barang Live Interaktif -->
                        <div class="form-field-group">
                            <label for="inputCariBarang" class="form-label">Cari barang</label>
                            <div class="search-catalog-card">
                                <div class="search-catalog-input-row">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#5b616e" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <circle cx="11" cy="11" r="7"></circle>
                                        <path d="m20 20-4-4"></path>
                                    </svg>
                                    <input id="inputCariBarang" type="text" placeholder="Ketik nama produk atau kode..." oninput="handleSearchCatalog(this.value)">
                                </div>

                                <!-- Hasil Pencarian Dropdown Katalog -->
                                <div id="catalogSearchResults" class="search-results-list">
                                    <!-- Di-render oleh JavaScript -->
                                </div>
                            </div>
                        </div>

                        <!-- Section: Barang yang Dijual (N) -->
                        <div class="sale-items-section">
                            <h3 class="sale-items-title" id="itemsCountTitle">Barang yang dijual (0)</h3>

                            <div id="itemsContainer" class="sale-items-container">
                                <!-- Baris-baris item barang yang dijual di-render dinamis oleh JavaScript -->
                            </div>
                        </div>
                    </div>

                    <!-- KOLOM KANAN: RINGKASAN PENJUALAN -->
                    <div class="card-panel col-summary-right">
                        <h2 class="card-panel-title">Ringkasan penjualan</h2>

                        <div class="summary-metric-line">
                            <span>Jenis barang</span>
                            <span class="summary-metric-val" id="textJenisBarang">0</span>
                        </div>

                        <div class="summary-metric-line">
                            <span>Total barang</span>
                            <span class="summary-metric-val" id="textTotalBarang">0 item</span>
                        </div>

                        <div class="summary-line-separator"></div>

                        <div class="summary-price-container">
                            <span class="summary-price-label">Total harga</span>
                            <span class="summary-price-val" id="textTotalHarga">Rp 0</span>
                        </div>

                        <button type="submit" id="btnSubmitSale" class="btn-save-sale-submit">
                            Simpan Penjualan
                        </button>

                        <button type="button" class="btn-cancel-sale" onclick="resetFormSale()">
                            Batal
                        </button>

                        <span class="summary-note-text">
                            Stok dicek otomatis sebelum penjualan disimpan.
                        </span>
                    </div>

                </div>

            </form>

        @endif

    </main>

</div>

<!-- ==============================================================================
     DATA KATALOG PRODUK DARI CONTROLLER / DATABASE & DEMO
     ============================================================================== -->
@php
    $masterProducts = [];
    if (isset($produk) && $produk->count() > 0) {
        foreach ($produk as $p) {
            $masterProducts[] = [
                'id_produk' => $p->id_produk,
                'nama_produk' => $p->nama_produk,
                'kategori' => $p->kategori->nama_kategori ?? 'Umum',
                'harga_jual' => (float) $p->harga_jual,
                'satuan' => $p->satuan ?? 'Pcs',
                'stok' => (int) $p->stok,
                'stok_minimum' => (int) ($p->stok_minimum ?? 10),
                'foto' => $p->foto_produk ? asset('storage/' . $p->foto_produk) : null,
                'icon' => str_contains(strtolower($p->nama_produk), 'kabel') ? 'cable' : (str_contains(strtolower($p->nama_produk), 'mcb') ? 'mcb' : (str_contains(strtolower($p->nama_produk), 'lampu') ? 'lamp' : 'box'))
            ];
        }
    } else {
        $masterProducts = $demoKatalog ?? [];
    }
@endphp

<script>
    // Master data produk dari server
    const catalogData = @json($masterProducts);

    // Initial items yang sedang ditambahkan di formulir penjualan (Kosong untuk input data asli)
    let saleItems = [];

    // Helper format Rupiah
    function formatRupiah(number) {
        return 'Rp ' + Number(number).toLocaleString('id-ID');
    }

    // Helper tanggal Indonesia
    function formatTanggalIndonesia(dateStr) {
        if (!dateStr) return '';
        const d = new Date(dateStr);
        if (isNaN(d)) return dateStr;
        const bulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        return d.getDate() + ' ' + bulan[d.getMonth()] + ' ' + d.getFullYear();
    }

    function openDatePicker() {
        const inp = document.getElementById('tanggalInput');
        if (!inp) return;
        if (typeof inp.showPicker === 'function') {
            inp.showPicker();
        } else {
            inp.focus();
        }
    }

    function handleDateChange(val) {
        const display = document.getElementById('dateDisplayText');
        if (display && val) {
            display.textContent = formatTanggalIndonesia(val);
        }
    }

    // Helper icon produk SVG
    function getProductIconMarkup(item) {
        if (item.foto) {
            return `<img src="${item.foto}" alt="${item.nama_produk}">`;
        }
        const name = (item.nama_produk || '').toLowerCase();
        if (item.icon === 'cable' || name.includes('kabel')) {
            return `
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#991B1B" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="8" cy="12" r="5"></circle>
                    <circle cx="8" cy="12" r="1.500"></circle>
                    <path d="M13 12c4 0 3 6 8 6"></path>
                </svg>
            `;
        }
        if (item.icon === 'mcb' || name.includes('mcb')) {
            return `
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#991B1B" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="7" y="3" width="10" height="18" rx="2"></rect>
                    <path d="M10 9h4v4h-4zM10 17h4"></path>
                </svg>
            `;
        }
        if (item.icon === 'lamp' || name.includes('lampu') || name.includes('led')) {
            return `
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#991B1B" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M9 18h6M10 21h4"></path>
                    <path d="M12 3a6 6 0 0 0-3.500 10.900c.6.5 1 1.200 1 2.100h5c0-.9.4-1.600 1-2.100A6 6 0 0 0 12 3z"></path>
                </svg>
            `;
        }
        return `
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#991B1B" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                <line x1="12" y1="22.08" x2="12" y2="12"></line>
            </svg>
        `;
    }

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    // Render hasil pencarian katalog di bawah input "Cari barang"
    function handleSearchCatalog(query) {
        const container = document.getElementById('catalogSearchResults');
        if (!container) return;

        const q = (query || '').trim().toLowerCase();
        let matches = [];

        if (q === '') {
            // Tampilkan beberapa item rekomendasi dari katalog (misal 3 teratas)
            matches = catalogData.slice(0, 4);
        } else {
            matches = catalogData.filter(p => {
                const name = (p.nama_produk || '').toLowerCase();
                const cat = (p.kategori || '').toLowerCase();
                return name.includes(q) || cat.includes(q);
            });
        }

        if (matches.length === 0) {
            container.innerHTML = `
                <div style="padding: 16px; text-align: center; font-size: 13px; color: #64748b;">
                    Tidak ada barang ditemukan untuk "${escapeHtml(query)}".
                </div>
            `;
            return;
        }

        container.innerHTML = matches.map(item => {
            const alreadyAdded = saleItems.some(si => String(si.id_produk) === String(item.id_produk));
            const isLowStock = Number(item.stok) <= Number(item.stok_minimum || 5);
            const safeNama = escapeHtml(item.nama_produk);
            const safeSatuan = escapeHtml(item.satuan || 'pcs');

            return `
                <div class="catalog-result-row">
                    <div class="item-icon-box">
                        ${getProductIconMarkup(item)}
                    </div>
                    <div class="catalog-info-col">
                        <span class="catalog-product-name">${safeNama}</span>
                        <div class="catalog-product-meta">
                            <span>${formatRupiah(item.harga_jual)} /${safeSatuan.toLowerCase()} • Stok ${Number(item.stok)} ${safeSatuan}</span>
                            ${isLowStock ? '<span class="badge-stok-rendah">Stok rendah</span>' : ''}
                        </div>
                    </div>
                    ${alreadyAdded ? `
                        <span class="btn-already-added">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#3d4350" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m5 12 5 5 9-10"></path>
                            </svg>
                            Ditambahkan
                        </span>
                    ` : `
                        <button type="button" class="btn-add-catalog" onclick="addCatalogItem(${Number(item.id_produk)})">
                            Tambah
                        </button>
                    `}
                </div>
            `;
        }).join('');
    }

    // Tambah item ke formulir penjualan
    function addCatalogItem(idProduk) {
        const found = catalogData.find(p => String(p.id_produk) === String(idProduk));
        if (!found) return;

        if (!saleItems.some(si => String(si.id_produk) === String(idProduk))) {
            saleItems.push({
                id_produk: found.id_produk,
                nama_produk: found.nama_produk,
                kategori: found.kategori,
                harga_jual: found.harga_jual,
                satuan: found.satuan,
                stok: found.stok,
                stok_minimum: found.stok_minimum || 5,
                jumlah: 1,
                foto: found.foto,
                icon: found.icon
            });
            renderSaleItems();
            handleSearchCatalog(document.getElementById('inputCariBarang').value);
        }
    }

    // Hapus item dari formulir penjualan
    function removeSaleItem(index) {
        saleItems.splice(index, 1);
        renderSaleItems();
        handleSearchCatalog(document.getElementById('inputCariBarang').value);
    }

    // Stepper Ubah Qty
    function increaseQty(index) {
        if (saleItems[index]) {
            saleItems[index].jumlah = Number(saleItems[index].jumlah || 0) + 1;
            renderSaleItems();
        }
    }

    function decreaseQty(index) {
        if (saleItems[index]) {
            const current = Number(saleItems[index].jumlah || 0);
            if (current > 1) {
                saleItems[index].jumlah = current - 1;
            } else {
                saleItems[index].jumlah = 0;
            }
            renderSaleItems();
        }
    }

    function updateQty(index, val) {
        if (saleItems[index]) {
            const num = parseInt(val, 10);
            saleItems[index].jumlah = isNaN(num) ? 0 : num;
            renderSaleItems();
        }
    }

    // Reset Form
    function resetFormSale() {
        saleItems = [];
        renderSaleItems();
        handleSearchCatalog('');
    }

    // Render Utama: Menampilkan Daftar Barang yang Dijual & Melakukan Validasi Lengkap
    function renderSaleItems() {
        const container = document.getElementById('itemsContainer');
        if (!container) return;

        // Update Counter Title
        const counterTitle = document.getElementById('itemsCountTitle');
        if (counterTitle) {
            counterTitle.textContent = `Barang yang dijual (${saleItems.length})`;
        }

        if (saleItems.length === 0) {
            container.innerHTML = `
                <div class="empty-sale-items-box">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="9" cy="20" r="1.500"></circle>
                        <circle cx="18" cy="20" r="1.500"></circle>
                        <path d="M2 3h3l2.500 12h11L21 7H6"></path>
                    </svg>
                    <span>Belum ada barang yang dipilih. Gunakan pencarian di atas untuk menambahkan barang.</span>
                </div>
            `;
            updateSummaryMetrics(0, 0, 0);
            updateValidationState(false, false);
            return;
        }

        let hasStockInsufficient = false;
        let hasInvalidData = false;
        let totalItemsCount = 0;
        let totalPriceSum = 0;

        container.innerHTML = saleItems.map((item, index) => {
            const qty = Number(item.jumlah || 0);
            const stock = Number(item.stok || 0);
            const price = Number(item.harga_jual || 0);
            const subtotal = qty * price;

            totalItemsCount += qty;
            totalPriceSum += subtotal;

            const isStockError = qty > stock;
            const isInvalidZero = qty <= 0;

            if (isStockError) hasStockInsufficient = true;
            if (isInvalidZero) hasInvalidData = true;

            const hasError = isStockError || isInvalidZero;

            const safeNama = escapeHtml(item.nama_produk);
            const safeSatuan = escapeHtml(item.satuan);

            return `
                <div class="sale-item-card ${hasError ? 'has-error' : ''}">
                    <input type="hidden" name="items[${index}][id_produk]" value="${Number(item.id_produk)}">
                    <input type="hidden" name="items[${index}][nama_produk]" value="${safeNama}">
                    <input type="hidden" name="items[${index}][harga_jual]" value="${Number(item.harga_jual)}">
                    <input type="hidden" name="items[${index}][satuan]" value="${safeSatuan}">
                    <input type="hidden" name="items[${index}][stok_saat_ini]" value="${Number(item.stok)}">

                    <div class="sale-item-main-row">
                        <!-- Icon & Info -->
                        <div class="sale-item-info-wrap">
                            <div class="item-icon-box">
                                ${getProductIconMarkup(item)}
                            </div>
                            <div style="display: flex; flex-direction: column; gap: 2px;">
                                <span style="font-size: 14px; font-weight: 700; color: #082653;">${safeNama}</span>
                                <span style="font-size: 12px; color: #5b616e;">${formatRupiah(item.harga_jual)} /${safeSatuan.toLowerCase()} • Stok ${Number(item.stok)} ${safeSatuan}</span>
                            </div>
                        </div>

                        <!-- Stepper Input -->
                        <div class="stepper-control-box">
                            <button type="button" aria-label="Kurangi jumlah" class="btn-stepper" onclick="decreaseQty(${index})">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#082653" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M5 12h14"></path>
                                </svg>
                            </button>
                            <input type="text" aria-label="Jumlah" name="items[${index}][jumlah]" class="input-qty-number ${hasError ? 'has-error' : ''}" value="${item.jumlah}" onchange="updateQty(${index}, this.value)">
                            <button type="button" aria-label="Tambah jumlah" class="btn-stepper" onclick="increaseQty(${index})">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#082653" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M12 5v14M5 12h14"></path>
                                </svg>
                            </button>
                        </div>

                        <!-- Subtotal -->
                        <span class="item-subtotal-price">${formatRupiah(subtotal)}</span>

                        <!-- Remove Button -->
                        <button type="button" aria-label="Hapus baris" class="btn-remove-item" onclick="removeSaleItem(${index})">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#991B1B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"></path>
                            </svg>
                        </button>
                    </div>

                    <!-- Inline Error Messages (Sesuai File Mockup) -->
                    ${isStockError ? `
                        <div class="item-error-msg-box">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#991B1B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="9"></circle><path d="M12 7.500v5M12 16v.1"></path>
                            </svg>
                            <span>Stok tidak cukup. Tersisa ${item.stok} ${item.satuan}, sedangkan yang diminta ${item.jumlah} ${item.satuan}.</span>
                        </div>
                    ` : ''}

                    ${isInvalidZero ? `
                        <div class="item-error-msg-box">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#991B1B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="9"></circle><path d="M12 7.500v5M12 16v.1"></path>
                            </svg>
                            <span>Jumlah harus lebih dari 0.</span>
                        </div>
                    ` : ''}
                </div>
            `;
        }).join('');

        updateSummaryMetrics(saleItems.length, totalItemsCount, totalPriceSum);
        updateValidationState(hasStockInsufficient, hasInvalidData);
    }

    // Update Angka di Ringkasan Penjualan
    function updateSummaryMetrics(distinctCount, totalQty, totalPrice) {
        const textJenis = document.getElementById('textJenisBarang');
        const textTotal = document.getElementById('textTotalBarang');
        const textHarga = document.getElementById('textTotalHarga');

        if (textJenis) textJenis.textContent = distinctCount;
        if (textTotal) textTotal.textContent = totalQty + ' item';
        if (textHarga) textHarga.textContent = formatRupiah(totalPrice);
    }

    // Update Visual State untuk Progress Tracker & Top Alert Banner Sesuai Mockup
    function updateValidationState(hasStockError, hasInvalidData) {
        const topBanner = document.getElementById('topAlertBanner');
        const topText = document.getElementById('topAlertText');
        const stepCircle3 = document.getElementById('stepCircle3');
        const stepTitle3 = document.getElementById('stepTitle3');
        const stepSub3 = document.getElementById('stepSub3');

        if (hasStockError) {
            // Tampilan Persis Penjualan_(stok_tidak_cukup)-html
            if (topBanner) {
                topBanner.style.display = 'flex';
                if (topText) topText.textContent = 'Penjualan belum bisa disimpan. Ada barang yang stoknya tidak cukup. Ubah jumlahnya, lalu klik Simpan Penjualan lagi.';
            }
            if (stepCircle3) {
                stepCircle3.className = 'step-circle error-red';
                stepCircle3.textContent = '!';
            }
            if (stepTitle3) {
                stepTitle3.className = 'step-title-text danger';
                stepTitle3.textContent = 'Simpan penjualan';
            }
            if (stepSub3) {
                stepSub3.className = 'step-sub-text danger';
                stepSub3.textContent = 'Stok tidak cukup';
            }
        } else if (hasInvalidData) {
            // Tampilan Persis Penjualan_(data_tidak_valid)-html
            if (topBanner) {
                topBanner.style.display = 'flex';
                if (topText) topText.textContent = 'Penjualan belum bisa disimpan. Ada 1 data yang belum benar. Perbaiki lalu klik Simpan Penjualan lagi.';
            }
            if (stepCircle3) {
                stepCircle3.className = 'step-circle error-red';
                stepCircle3.textContent = '!';
            }
            if (stepTitle3) {
                stepTitle3.className = 'step-title-text danger';
                stepTitle3.textContent = 'Simpan penjualan';
            }
            if (stepSub3) {
                stepSub3.className = 'step-sub-text danger';
                stepSub3.textContent = 'Data belum benar';
            }
        } else {
            // Tampilan Normal Persis Form_Catat_Penjualan-html
            if (topBanner) {
                topBanner.style.display = 'none';
            }
            if (stepCircle3) {
                stepCircle3.className = 'step-circle pending';
                stepCircle3.textContent = '3';
            }
            if (stepTitle3) {
                stepTitle3.className = 'step-title-text muted';
                stepTitle3.textContent = 'Simpan penjualan';
            }
            if (stepSub3) {
                stepSub3.className = 'step-sub-text';
                stepSub3.textContent = 'Validasi dan cek stok';
            }
        }
    }

    // Inisialisasi awal saat dokumen dimuat
    document.addEventListener('DOMContentLoaded', function() {
        renderSaleItems();
        handleSearchCatalog('');
    });
</script>

</body>
</html>
