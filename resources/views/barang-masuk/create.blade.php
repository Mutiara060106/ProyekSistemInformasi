<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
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
            scrollbar-width: none;
            -ms-overflow-style: none;
            z-index: 50;
        }

        .sidebar::-webkit-scrollbar,
        .modal-dialog-box::-webkit-scrollbar,
        .product-picker-list::-webkit-scrollbar {
            display: none;
            width: 0;
            height: 0;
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
            font-size: 16px;
            font-weight: 800;
            line-height: 1.2;
            letter-spacing: -0.3px;
            color: #991B1B;
            white-space: nowrap;
        }

        .sidebar-divider {
            height: 1px;
            background: #e2e8f0;
            margin: 0 6px;
        }

        .menu-heading {
            padding: 0 6px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.5px;
            color: #94a3b8;
            text-transform: uppercase;
        }

        .sidebar-nav-list {
            display: flex;
            flex-direction: column;
            gap: 6px;
            flex: 1;
        }

        .nav-link-item {
            min-height: 46px;
            box-sizing: border-box;
            padding: 10px 14px;
            border-radius: 12px;
            line-height: 1.3;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 14px;
            font-weight: 600;
            color: #475569;
            transition: all 0.2s ease;
        }

        .nav-link-item svg {
            flex-shrink: 0;
            stroke: #64748b;
            transition: stroke 0.2s ease;
        }

        .nav-link-item:hover {
            background: #f1f5f9;
            color: #082653;
        }

        .nav-link-item:hover svg {
            stroke: #082653;
        }

        /* Menu Aktif: Barang Masuk */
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
            padding-top: 16px;
            border-top: 1px solid #e2e8f0;
        }

        .btn-logout-sidebar {
            display: flex;
            align-items: center;
            gap: 12px;
            height: 46px;
            width: 100%;
            box-sizing: border-box;
            padding: 0 14px;
            border: 1px solid #fee2e2;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 700;
            color: #991B1B;
            background: #fff5f5;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-logout-sidebar:hover {
            background: #fee2e2;
            color: #991B1B;
        }

        /* ==========================================================================
           MAIN CONTENT AREA
           ========================================================================== */
        .main-content {
            flex: 1;
            min-width: 0;
            box-sizing: border-box;
            padding: 28px 32px;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        /* TOP HEADER ROW: TITLE & OWNER BADGE */
        .top-header-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .header-title-text h1 {
            margin: 0;
            font-family: var(--font-heading);
            font-size: 26px;
            font-weight: 800;
            color: var(--navy-dark);
            letter-spacing: -0.3px;
        }

        .header-title-text span {
            font-size: 14px;
            color: var(--text-muted);
        }

        .top-right-profile {
            flex: none;
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .btn-notify-bell {
            position: relative;
            width: 44px;
            height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #e1e6f0;
            border-radius: 12px;
            background: #ffffff;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-notify-bell:hover {
            border-color: #cbd5e1;
            background: #f8fafc;
        }

        .btn-notify-bell .bell-dot {
            position: absolute;
            top: 8px;
            right: 9px;
            width: 11px;
            height: 11px;
            border: 2px solid #ffffff;
            border-radius: 50%;
            background: var(--brand-red);
        }

        .profile-v-divider {
            width: 1px;
            height: 36px;
            background: #d6dded;
        }

        .owner-profile-card {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .owner-text-col {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 3px;
        }

        .owner-user-name {
            font-size: 15px;
            font-weight: 700;
            line-height: 1.2;
            color: #082653;
        }

        .owner-role-pill {
            padding: 2px 10px;
            border-radius: 20px;
            background: #ffd0d6;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.8px;
            color: #8c1226;
            display: inline-block;
        }

        .owner-avatar-circle {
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
            font-size: 16px;
            font-weight: 700;
            color: #ffffff;
        }

        /* ==========================================================================
           ALERT BANNERS (SESUAI DOKUMEN ERROR & BERHASIL)
           ========================================================================== */
        .banner-alert {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 18px;
            border-radius: 14px;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .banner-success {
            border: 1px solid #b9e4cb;
            background: #e3f6ec;
            color: #0b5c35;
        }

        .banner-error {
            border: 1px solid #ffc9c4;
            background: #ffe9e7;
            color: #8c1d18;
        }

        /* ==========================================================================
           LAYOUT GRID UTAMA (KOLOM KIRI 1.7 & KANAN 1)
           ========================================================================== */
        .bm-content-layout {
            display: flex;
            gap: 20px;
            align-items: flex-start;
        }

        .bm-left-col {
            flex: 1.7;
            min-width: 0;
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .bm-right-col {
            flex: 1;
            min-width: 0;
            position: sticky;
            top: 28px;
        }

        /* CARD PANEL */
        .card-box {
            box-sizing: border-box;
            padding: 24px;
            display: flex;
            flex-direction: column;
            gap: 16px;
            border: 1px solid var(--border-card);
            border-radius: 22px;
            background: #ffffff;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
        }

        .card-header-badge-title {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .step-circle-badge {
            width: 30px;
            height: 30px;
            flex: none;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: var(--navy-dark);
            font-size: 14px;
            font-weight: 800;
            color: #ffffff;
        }

        .card-box h2 {
            margin: 0;
            font-family: var(--font-heading);
            font-size: 18px;
            font-weight: 700;
            color: var(--navy-dark);
        }

        .card-step-desc {
            font-size: 13px;
            line-height: 1.6;
            color: var(--text-muted);
        }

        /* PILIHAN CEK BARANG DENGAN NOTA (STEP 1) */
        .check-options-row {
            display: flex;
            gap: 14px;
        }

        .option-choice-card {
            flex: 1;
            display: flex;
            align-items: center;
            gap: 14px;
            box-sizing: border-box;
            padding: 16px 18px;
            border: 1px solid #d6dcec;
            border-radius: 16px;
            background: #ffffff;
            cursor: pointer;
            transition: all 0.2s ease;
            user-select: none;
        }

        .option-choice-card:hover {
            border-color: #cbd5e1;
            background: #fafbfd;
        }

        .option-choice-card.selected {
            border: 2px solid var(--royal-blue);
            background: #eff5ff;
        }

        .choice-radio-circle {
            width: 22px;
            height: 22px;
            flex: none;
            box-sizing: border-box;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #c3cbe0;
            background: #ffffff;
            transition: all 0.2s ease;
        }

        .option-choice-card.selected .choice-radio-circle {
            background: var(--royal-blue);
            border-color: var(--royal-blue);
        }

        .choice-icon-wrap {
            width: 42px;
            height: 42px;
            flex: none;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: #eef2fb;
            transition: all 0.2s ease;
        }

        .option-choice-card.selected .choice-icon-wrap svg {
            stroke: var(--royal-blue);
        }

        .option-choice-card.selected-warning {
            border: 2px solid #991B1B !important;
            background: #fff4f5 !important;
        }

        .option-choice-card.selected-warning .choice-radio-circle {
            background: #991B1B !important;
            border-color: #991B1B !important;
        }

        .option-choice-card.selected-warning .choice-icon-wrap svg {
            stroke: #991B1B !important;
        }

        .choice-text-col {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .choice-title {
            font-size: 14px;
            font-weight: 700;
            color: var(--navy-dark);
        }

        .choice-subtitle {
            font-size: 12px;
            color: var(--text-muted);
        }

        /* FORM FIELD BLOCKS */
        .form-row-2col {
            display: flex;
            gap: 14px;
        }

        .form-field-group {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .field-label-text {
            font-size: 13px;
            font-weight: 700;
            color: var(--navy-dark);
        }

        .field-input-wrap {
            display: flex;
            align-items: center;
            gap: 10px;
            height: 48px;
            box-sizing: border-box;
            padding: 0 14px;
            border: 1px solid var(--border-input);
            border-radius: 12px;
            background: #ffffff;
            transition: all 0.2s ease;
        }

        .field-input-wrap:focus-within {
            border-color: var(--navy-dark);
            box-shadow: 0 0 0 3px rgba(31, 44, 97, 0.08);
        }

        .field-input-wrap.readonly-box {
            border-color: #e0e5f1;
            background: #f5f7fc;
        }

        .field-input-wrap.has-error {
            border: 2px solid #c62828 !important;
            background: #fff9f8 !important;
        }

        .field-input-wrap input,
        .field-input-wrap select {
            flex: 1;
            min-width: 0;
            height: 100%;
            border: 0;
            outline: 0;
            background: transparent;
            font-family: var(--font-body);
            font-size: 14px;
            color: var(--navy-dark);
        }

        .field-error-feedback {
            display: flex;
            align-items: flex-start;
            gap: 6px;
            font-size: 12px;
            font-weight: 600;
            line-height: 1.5;
            color: #991B1B;
        }

        /* ITEM ROWS (BARANG YANG MASUK) */
        .section-items-heading {
            font-size: 13px;
            font-weight: 700;
            color: var(--navy-dark);
            margin-top: 4px;
        }

        .items-dynamic-container {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .item-card-row {
            display: flex;
            flex-direction: column;
            gap: 10px;
            padding: 14px 16px;
            border: 1px solid #d6dcec;
            border-radius: 16px;
            background: #ffffff;
            transition: all 0.2s ease;
        }

        .item-card-row.has-error {
            border: 2px solid #c62828 !important;
            background: #fff9f8 !important;
        }

        .item-row-content {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .item-info-left {
            flex: 1;
            min-width: 0;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .item-icon-squircle {
            width: 44px;
            height: 44px;
            flex: none;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: #eef2fb;
        }

        .item-text-col {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .item-product-name {
            font-size: 14px;
            font-weight: 700;
            color: var(--navy-dark);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .item-current-stock {
            font-size: 12px;
            color: var(--text-muted);
        }

        /* Stepper Kuantitas */
        .stepper-quantity-control {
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
            border: 1px solid #d6dcec;
            border-radius: 10px;
            background: #ffffff;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .btn-stepper:hover {
            background: #f1f5f9;
            border-color: #cbd5e1;
        }

        .stepper-input-val {
            box-sizing: border-box;
            width: 56px;
            height: 36px;
            border: 1px solid #d6dcec;
            border-radius: 10px;
            text-align: center;
            font-family: var(--font-body);
            font-size: 14px;
            font-weight: 700;
            color: var(--navy-dark);
            outline: none;
        }

        .stepper-input-val:focus {
            border-color: var(--navy-dark);
        }

        .stepper-input-val.input-error {
            border: 2px solid #c62828 !important;
        }

        .item-unit-label {
            width: 40px;
            font-size: 13px;
            color: var(--text-muted);
        }

        .projected-stock-wrap {
            width: 120px;
            text-align: right;
        }

        .projected-stock-green {
            font-size: 12px;
            color: #0f7a47;
            font-weight: 700;
        }

        .btn-delete-row {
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

        .btn-delete-row:hover {
            background: #fee2e2;
            border-color: #fca5a5;
        }

        .btn-add-more-dashed {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            height: 48px;
            border: 1px dashed #aab4cf;
            border-radius: 14px;
            font-size: 14px;
            font-weight: 700;
            color: #3d4a73;
            background: transparent;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-add-more-dashed:hover {
            background: #f1f4fb;
            border-color: #7a8bb8;
            color: var(--navy-dark);
        }

        /* STATE TIDAK SESUAI NOTA */
        .alert-unmatched-note {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 14px 16px;
            border: 1px solid #ffd3d9;
            border-radius: 14px;
            background: #fff6f7;
            font-size: 14px;
            line-height: 1.7;
            color: #8c1226;
        }

        .supplier-contact-card {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 16px 18px;
            border: 1px solid var(--border-card);
            border-radius: 16px;
            background: #ffffff;
        }

        .supplier-icon-squircle {
            width: 50px;
            height: 50px;
            flex: none;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            background: #eef2fb;
        }

        .supplier-info-text {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .supplier-name-title {
            font-size: 15px;
            font-weight: 700;
            color: var(--navy-dark);
        }

        .supplier-meta-sub {
            font-size: 13px;
            color: var(--text-muted);
        }

        .btn-wa-supplier {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 13px 22px;
            border-radius: 40px;
            background: linear-gradient(135deg, #22b85d, #12803f);
            font-size: 14px;
            font-weight: 700;
            color: #ffffff;
            border: none;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 4px 14px rgba(34, 184, 93, 0.3);
        }

        .btn-wa-supplier:hover {
            filter: brightness(1.05);
            transform: translateY(-1px);
        }

        /* RIGHT PANEL: RINGKASAN BARANG MASUK */
        .summary-info-line {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            font-size: 14px;
            color: #3d4a73;
        }

        .summary-info-line .val-bold {
            font-weight: 600;
            color: var(--navy-dark);
            text-align: right;
        }

        .btn-submit-main {
            height: 52px;
            width: 100%;
            border: 0;
            border-radius: 14px;
            background: linear-gradient(135deg, #082653 0%, #0f3469 100%);
            box-shadow: 0 8px 20px rgba(8, 38, 83, 0.35);
            font-size: 15px;
            font-weight: 700;
            color: #ffffff;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-submit-main:hover:not(:disabled) {
            background: linear-gradient(135deg, #991B1B 0%, #7F1D1D 100%);
            transform: translateY(-1px);
            box-shadow: 0 10px 24px rgba(8, 38, 83, 0.45);
        }

        .btn-submit-main:disabled {
            background: #e3e7f1;
            color: #7a86a6;
            cursor: not-allowed;
            box-shadow: none;
        }

        .summary-subtext-note {
            font-size: 12px;
            line-height: 1.6;
            color: var(--text-muted);
        }

        .btn-cancel-action {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 46px;
            border: 1px solid #c3cbe0;
            border-radius: 14px;
            font-size: 14px;
            font-weight: 700;
            color: #3d4a73;
            background: #ffffff;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-cancel-action:hover {
            background: #f1f5f9;
        }

        /* ==========================================================================
           STATE SUCCESS (SESUAI DOKUMEN BARANG MASUK BERHASIL)
           ========================================================================== */
        .success-badges-row {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .success-badge-pill {
            padding: 5px 14px;
            border-radius: 20px;
            background: #eef2fb;
            font-size: 12px;
            font-weight: 700;
            color: var(--navy-dark);
        }

        .recorded-item-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 12px 0;
            border-top: 1px solid #edf0f7;
        }

        .recorded-item-row:first-child {
            border-top: none;
        }

        .recorded-name {
            font-size: 14px;
            font-weight: 700;
            color: var(--navy-dark);
        }

        .recorded-plus-qty {
            font-size: 14px;
            font-weight: 700;
            color: #0f7a47;
        }

        .stock-update-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 14px 16px;
            border: 1px solid var(--border-card);
            border-radius: 14px;
        }

        .stock-status-pill {
            padding: 5px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
        }

        .pill-aman {
            background: #e3f6ec;
            color: #0f7a47;
        }

        .pill-menipis {
            background: #feecee;
            color: #d92534;
        }

        .btn-record-new {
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
            border: none;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-record-new:hover {
            background: var(--navy-deep);
            transform: translateY(-1px);
        }

        /* ==========================================================================
           MODAL PILIH PRODUK
           ========================================================================== */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.45);
            backdrop-filter: blur(4px);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            padding: 20px;
        }

        .modal-overlay.active {
            display: flex;
        }

        .modal-dialog-box {
            width: 100%;
            max-width: 540px;
            border-radius: 20px;
            background: #ffffff;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.12);
            padding: 24px;
            display: flex;
            flex-direction: column;
            gap: 18px;
            max-height: 90vh;
            overflow-y: auto;
            scrollbar-width: none;
            -ms-overflow-style: none;
        }

        .modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .modal-header h3 {
            font-family: var(--font-heading);
            font-size: 18px;
            font-weight: 700;
            color: var(--navy-dark);
        }

        .btn-modal-close {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            background: transparent;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #64748b;
        }

        .modal-search-box {
            display: flex;
            align-items: center;
            gap: 10px;
            height: 44px;
            border: 1px solid #d6dcec;
            border-radius: 12px;
            padding: 0 14px;
        }

        .modal-search-box input {
            border: none;
            outline: none;
            width: 100%;
            font-size: 14px;
        }

        .product-picker-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
            max-height: 320px;
            overflow-y: auto;
            scrollbar-width: none;
            -ms-overflow-style: none;
        }

        .product-picker-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 14px;
            border: 1px solid #e3e8f4;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .product-picker-item:hover {
            border-color: #082653;
            background: #f8fbff;
        }

        /* Responsive */
        @media (min-width: 1025px) and (max-width: 1280px) {
            .top-header-row {
                flex-wrap: wrap;
                gap: 12px;
            }
            .bm-left-col,
            .bm-right-col {
                min-width: 0;
            }
        }

        @media (max-width: 1024px) {
            .top-header-row {
                flex-wrap: wrap;
                gap: 12px;
            }
            .bm-content-layout {
                flex-direction: column;
            }
            .bm-right-col {
                width: 100%;
                position: static;
            }
        }

        @media (max-width: 768px) {
            .layout-wrapper {
                flex-direction: column;
            }
            .sidebar {
                width: 100%;
                height: auto;
                min-height: auto;
                position: relative;
            }
            .check-options-row,
            .form-row-2col {
                flex-direction: column;
            }
            .main-content {
                padding: 16px 14px calc(90px + env(safe-area-inset-bottom, 0px)) !important;
                gap: 16px !important;
            }
            .top-header-row {
                flex-direction: column;
                align-items: stretch;
                gap: 12px;
            }
            .header-title-text h1 {
                font-size: 22px;
            }
            .header-title-text span {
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
                border-radius: 16px;
                box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
            }
            .profile-v-divider {
                display: none !important;
            }
            .owner-profile-card {
                order: -1;
                flex-direction: row-reverse;
                gap: 10px;
            }
            .owner-text-col {
                align-items: flex-start;
            }
            .owner-avatar-circle,
            .btn-notify-bell {
                width: 40px;
                height: 40px;
            }
            .card-box {
                padding: 18px 16px;
                border-radius: 18px;
            }
            .item-row-content {
                flex-wrap: wrap;
                gap: 12px;
            }
            .item-info-left {
                width: 100%;
            }
            .stepper-quantity-control {
                flex: 1;
            }
            .supplier-contact-card {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }
            .btn-wa-supplier {
                width: 100%;
                justify-content: center;
            }
            .success-badges-row {
                flex-wrap: wrap;
                gap: 8px;
            }
            .recorded-item-row,
            .stock-update-card {
                flex-wrap: wrap;
                gap: 8px;
            }
            .modal-dialog-box {
                padding: 18px 16px;
                border-radius: 18px;
            }
            .product-picker-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
            .product-picker-item button {
                width: 100%;
            }
        }
    </style>
</head>
<body>
@include('partials.sidebar-theme')

<div class="layout-wrapper">

    <!-- ==========================================================================
       SIDEBAR NAVIGASI
       ========================================================================== -->
    <aside class="sidebar">
        <!-- Brand Header Sinar Sejahtera -->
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
                Profil &amp; Informasi Toko
            </a>

            <!-- 3. Data Barang -->
            <a href="{{ route('produk.index') }}" class="nav-link-item">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M21 8 12 3 3 8v8l9 5 9-5z"></path>
                    <path d="m3 8 9 5 9-5M12 13v8"></path>
                </svg>
                Data Barang
            </a>

            <!-- 4. Barang Masuk (Aktif) -->
            <a href="{{ route('barang-masuk.create') }}" class="nav-link-item active">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 3v12M7 10l5 5 5-5"></path>
                    <path d="M4 17v3h16v-3"></path>
                </svg>
                Barang Masuk
            </a>

            <!-- 5. Penjualan -->
            <a href="{{ route('penjualan.index') }}" class="nav-link-item">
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
                    <path d="M4 20V10M10 20V4M16 20v-7M22 20H2"></path>
                </svg>
                Laporan Stok &amp; Penjualan
            </a>

            <!-- 7. Moderasi Rating & Ulasan -->
            <a href="{{ route('moderasi-ulasan') }}" class="nav-link-item">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m12 3 2.700 5.600 6.100.8-4.500 4.300 1.100 6.100L12 17l-5.400 2.800 1.100-6.100L3.200 9.400l6.100-.8z"></path>
                </svg>
                Moderasi Rating &amp; Ulasan
            </a>
        </nav>

        <!-- Logout -->
        <div class="sidebar-logout-wrap">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-logout-sidebar" title="Keluar dari akun owner">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                        <polyline points="16 17 21 12 16 7"></polyline>
                        <line x1="21" y1="12" x2="9" y2="12"></line>
                    </svg>
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- ==========================================================================
       MAIN CONTENT
       ========================================================================== -->
    <main class="main-content">

        <!-- TOP BAR: HEADER & PROFIL OWNER -->
        <div class="top-header-row">
            <div class="header-title-text">
                <h1>Barang Masuk</h1>
                <span>Masukkan data barang yang diterima dari supplier. Jumlah stok akan diperbarui secara otomatis setelah data berhasil disimpan.</span>
            </div>

            <!-- Top Right Profile -->
            <div class="top-right-profile">
                <a href="{{ route('moderasi-ulasan') }}" class="btn-notify-bell owner-notif-btn" aria-label="Notifikasi ulasan" title="Notifikasi Ulasan">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#14161b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9M13.700 21a2 2 0 0 1-3.400 0"></path>
                    </svg>
                    <span class="bell-dot owner-notif-dot"></span>
                </a>

                <div class="profile-v-divider"></div>

                <div class="owner-profile-card">
                    <div class="owner-text-col">
                        <span class="owner-user-name">Hubaib Shiddiq</span>
                        <span class="owner-role-pill">OWNER</span>
                    </div>
                    <div class="owner-avatar-circle">
                        HS
                    </div>
                </div>
            </div>
        </div>

        @php
            $isSuccessState = session('success') || session('last_transaksi');
            $lastTx = session('last_transaksi');
        @endphp

        <!-- ======================================================================
             JIKA TRANSAKSI BARU SAJA BERHASIL (STATE: BarangMasukBerhasil.dc.html)
             ====================================================================== -->
        @if($isSuccessState)
            <!-- BANNER BERHASIL -->
            <div class="banner-alert banner-success">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#0f7a47" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="9"></circle>
                    <path d="m8 12 3 3 5-6"></path>
                </svg>
                <span>{{ session('success') ?? 'Barang masuk berhasil disimpan. Stok sudah bertambah.' }}</span>
            </div>

            <div class="bm-content-layout">
                <!-- KIRI: BARANG MASUK YANG DICATAT -->
                <div class="bm-left-col" style="flex: 1.3;">
                    <div class="card-box">
                        <h2>Barang masuk yang dicatat</h2>

                        <div class="success-badges-row">
                            <span class="success-badge-pill">Nota {{ $lastTx['nomor_nota'] ?? 'SJ-'.date('Y-md') }}</span>
                            <span class="success-badge-pill">{{ $lastTx['nama_supplier'] ?? 'Maju jaya' }}</span>
                            <span class="success-badge-pill">{{ $lastTx['tanggal_masuk'] ?? date('d F Y') }}</span>
                        </div>

                        <div style="display: flex; flex-direction: column;">
                            @if(isset($lastTx['items']) && count($lastTx['items']) > 0)
                                @foreach($lastTx['items'] as $txItem)
                                    <div class="recorded-item-row">
                                        <span class="recorded-name">{{ $txItem['nama_produk'] }}</span>
                                        <span class="recorded-plus-qty">+{{ $txItem['jumlah_masuk'] }} {{ $txItem['satuan'] }}</span>
                                    </div>
                                @endforeach
                            @else
                                <div class="recorded-item-row">
                                    <span class="recorded-name">MCB Domae 1P 16A Schneider</span>
                                    <span class="recorded-plus-qty">+50 Pcs</span>
                                </div>
                                <div class="recorded-item-row">
                                    <span class="recorded-name">Kabel NYA 1×1.5mm Eterna</span>
                                    <span class="recorded-plus-qty">+10 Roll</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- KANAN: STOK TERBARU -->
                <div class="bm-right-col">
                    <div class="card-box">
                        <h2>Stok terbaru</h2>
                        <span class="card-step-desc">Stok sudah bertambah dan statusnya diperbarui.</span>

                        @if(isset($lastTx['items']) && count($lastTx['items']) > 0)
                            @foreach($lastTx['items'] as $txItem)
                                <div class="stock-update-card">
                                    <div style="display: flex; flex-direction: column; gap: 2px;">
                                        <span style="font-size: 14px; font-weight: 700; color: #082653;">{{ $txItem['nama_produk'] }}</span>
                                        <span style="font-size: 13px; color: #5b6b82;">Sisa stok: {{ $txItem['stok_sekarang'] }} {{ $txItem['satuan'] }}</span>
                                        @if(isset($txItem['prev_status']) && $txItem['prev_status'] === 'Menipis' && $txItem['status_stok'] === 'Aman')
                                            <span style="font-size: 12px; font-weight: 600; color: #0f7a47;">Sebelumnya Menipis ({{ $txItem['prev_stok'] }} {{ $txItem['satuan'] }})</span>
                                        @endif
                                    </div>
                                    <span class="stock-status-pill {{ $txItem['status_stok'] === 'Menipis' ? 'pill-menipis' : 'pill-aman' }}">
                                        {{ $txItem['status_stok'] }}
                                    </span>
                                </div>
                            @endforeach
                        @else
                            <div class="stock-update-card">
                                <div style="display: flex; flex-direction: column; gap: 2px;">
                                    <span style="font-size: 14px; font-weight: 700; color: #082653;">MCB Domae 1P 16A Schneider</span>
                                    <span style="font-size: 13px; color: #5b6b82;">Sisa stok: 92 Pcs</span>
                                </div>
                                <span class="stock-status-pill pill-aman">Aman</span>
                            </div>
                            <div class="stock-update-card">
                                <div style="display: flex; flex-direction: column; gap: 2px;">
                                    <span style="font-size: 14px; font-weight: 700; color: #082653;">Kabel NYA 1×1.5mm Eterna</span>
                                    <span style="font-size: 13px; color: #5b6b82;">Sisa stok: 14 Roll</span>
                                    <span style="font-size: 12px; font-weight: 600; color: #0f7a47;">Sebelumnya Menipis (4 Roll)</span>
                                </div>
                                <span class="stock-status-pill pill-aman">Aman</span>
                            </div>
                        @endif

                        <a href="{{ route('barang-masuk.create') }}" class="btn-record-new">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 5v14M5 12h14"></path>
                            </svg>
                            Catat barang masuk baru
                        </a>
                    </div>
                </div>
            </div>

        @else
            <!-- ==================================================================
                 STATE AKTIF: FORM INPUT BARANG MASUK DENGAN 3 KONDISI
                 (BarangMasuk.dc.html, BarangMasukTidakSesuai.dc.html, BarangMasukError.dc.html)
                 ================================================================== -->

            <!-- TOP BANNER ERROR DINAMIS (DITAMPILKAN JIKA ADA ERROR VALIDASI) -->
            <div id="topErrorBanner" class="banner-alert banner-error" style="display: {{ (isset($errors) && $errors->any()) ? 'flex' : 'none' }};">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#991B1B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="9"></circle>
                    <path d="M12 7.500v5M12 16v.1"></path>
                </svg>
                <span id="topErrorText">{{ (isset($errors) && $errors->any()) ? $errors->first() : 'Barang masuk belum bisa disimpan. Periksa data yang belum benar.' }}</span>
            </div>

            <!-- FORM UTAMA -->
            <form id="formBarangMasuk" action="{{ route('barang-masuk.store') }}" method="POST" onsubmit="return handleFormSubmit(event)">
                @csrf

                <!-- Hidden Items Container untuk dikirim ke Backend -->
                <div id="hiddenFormInputs"></div>

                <div class="bm-content-layout">

                    <!-- KOLOM KIRI (1.7) -->
                    <div class="bm-left-col">

                        <!-- STEP 1: CEK BARANG DENGAN NOTA -->
                        <div class="card-box">
                            <div class="card-header-badge-title">
                                <span class="step-circle-badge">1</span>
                                <h2>Cek barang dengan nota</h2>
                            </div>
                            <span class="card-step-desc">Periksa barang yang datang dan cocokkan dengan nota dari supplier. Apakah barangnya sesuai nota?</span>

                            <div class="check-options-row">
                                <!-- Option 1: Sesuai Nota (Belum dicentang otomatis) -->
                                <div id="optSesuai" class="option-choice-card" onclick="setKondisiNota(true)">
                                    <span class="choice-radio-circle"></span>
                                    <div class="choice-icon-wrap">
                                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#082653" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="m5 12 5 5 9-10"></path>
                                        </svg>
                                    </div>
                                    <div class="choice-text-col">
                                        <span class="choice-title">barang sesuai nota</span>
                                        <span class="choice-subtitle">Mengisi data barang masuk</span>
                                    </div>
                                </div>

                                <!-- Option 2: Tidak Sesuai Nota -->
                                <div id="optTidakSesuai" class="option-choice-card" onclick="setKondisiNota(false)">
                                    <span class="choice-radio-circle"></span>
                                    <div class="choice-icon-wrap">
                                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#6b7a99" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M5 4h4l2 5-2.500 1.500a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"></path>
                                        </svg>
                                    </div>
                                    <div class="choice-text-col">
                                        <span class="choice-title">Tidak sesuai nota</span>
                                        <span class="choice-subtitle">Hubungi supplier dulu, barang belum dicatat</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- STEP 2A: ISI DATA BARANG MASUK (JIKA SESUAI NOTA) -->
                        <div id="step2FormContainer" class="card-box">
                            <div class="card-header-badge-title">
                                <span class="step-circle-badge">2</span>
                                <h2>Isi data barang masuk</h2>
                            </div>

                            <div class="form-row-2col">
                                <!-- Nomor Nota -->
                                <div class="form-field-group">
                                    <label for="notaInput" class="field-label-text">Nomor nota</label>
                                    <div id="wrapNota" class="field-input-wrap">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#6b7a99" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M6 3h9l4 4v14H6z"></path>
                                            <path d="M14 3v5h5M9 13h6M9 17h6"></path>
                                        </svg>
                                        <input id="notaInput" name="nomor_nota" type="text" value="{{ old('nomor_nota', '') }}" placeholder="Contoh: SJ-2026-0412" oninput="updateSummaryNota(this.value)">
                                    </div>
                                    <div id="errorNotaMsg" class="field-error-feedback" style="display: none;">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#991B1B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"></circle><path d="M12 7.500v5M12 16v.1"></path></svg>
                                        <span>Nomor nota wajib diisi.</span>
                                    </div>
                                </div>

                                <!-- Tanggal Masuk (Kosong di awal, user memilih sendiri) -->
                                <div class="form-field-group">
                                    <label class="field-label-text">Tanggal masuk</label>
                                    <div class="field-input-wrap" style="cursor: pointer; position: relative;" onclick="openDatePicker()">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#082653" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="flex-shrink: 0;">
                                            <rect x="3" y="5" width="18" height="16" rx="3"></rect>
                                            <path d="M3 10h18M8 3v4M16 3v4"></path>
                                        </svg>
                                        @php $oldTgl = old('tanggal_masuk', ''); @endphp
                                        <span id="dateDisplayText" style="font-weight: {{ $oldTgl ? '600' : '500' }}; font-size: 14px; color: {{ $oldTgl ? 'var(--navy-dark)' : '#94a3b8' }}; flex: 1;">
                                            {{ $oldTgl ? \Carbon\Carbon::parse($oldTgl)->locale('id')->isoFormat('D MMMM Y') : 'Pilih tanggal masuk...' }}
                                        </span>
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#6b7a99" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="flex-shrink: 0; opacity: 0.7;">
                                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                            <line x1="16" y1="2" x2="16" y2="6"></line>
                                            <line x1="8" y1="2" x2="8" y2="6"></line>
                                            <line x1="3" y1="10" x2="21" y2="10"></line>
                                        </svg>
                                        <input id="tglInput" name="tanggal_masuk" type="date" value="{{ $oldTgl }}" style="position: absolute; opacity: 0; width: 100%; height: 100%; top: 0; left: 0; cursor: pointer; pointer-events: none;" required onchange="handleDateChange(this.value)">
                                    </div>
                                </div>
                            </div>

                            <!-- Supplier -->
                            <div class="form-field-group">
                                <label for="supInput" class="field-label-text">Supplier/Distributor</label>
                                <div class="field-input-wrap">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#6b7a99" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="flex-shrink: 0;">
                                        <path d="M2 6h11v10H2zM13 9h4l3 3v4h-7"></path>
                                        <circle cx="7" cy="18" r="1.800"></circle>
                                        <circle cx="17" cy="18" r="1.800"></circle>
                                    </svg>
                                    <select id="supInput" name="nama_supplier" onchange="updateSummarySupplier(this.value)" required style="cursor: pointer; font-weight: 600; color: {{ old('nama_supplier') ? '#082653' : '#94a3b8' }};">
                                        <option value="" disabled {{ old('nama_supplier') ? '' : 'selected' }}>Pilih supplier/distributor...</option>
                                        @php
                                            $suppliers = [
                                                'Maju jaya',
                                                'Merapi jaya',
                                                'Sinar merapi',
                                                'Verdant',
                                                'Sinar mas',
                                                'Fanos',
                                                'Philips'
                                            ];
                                        @endphp
                                        @foreach($suppliers as $sup)
                                            <option value="{{ $sup }}" {{ old('nama_supplier') == $sup ? 'selected' : '' }}>
                                                {{ $sup }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- List Barang yang Masuk -->
                            <span id="headingItemCount" class="section-items-heading">Barang yang masuk (2)</span>

                            <div id="itemsListContainer" class="items-dynamic-container">
                                <!-- Dynamic Items via JavaScript -->
                            </div>

                            <!-- Tombol Tambah Barang -->
                            <button type="button" class="btn-add-more-dashed" onclick="openProductPickerModal()">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M12 5v14M5 12h14"></path>
                                </svg>
                                Tambah barang
                            </button>
                        </div>

                        <!-- STEP 2B: HUBUNGI SUPPLIER (JIKA TIDAK SESUAI NOTA - DARI BarangMasukTidakSesuai.dc.html) -->
                        <div id="step2UnmatchedContainer" class="card-box" style="display: none;">
                            <div class="card-header-badge-title">
                                <span class="step-circle-badge">2</span>
                                <h2>Hubungi supplier</h2>
                            </div>

                            <div class="alert-unmatched-note">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#7F1D1D" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9"></circle>
                                    <path d="M12 7.500v5M12 16v.1"></path>
                                </svg>
                                <span>Barang tidak sesuai nota. Hubungi supplier untuk menyelesaikannya. Barang belum dicatat, jadi stok tidak berubah.</span>
                            </div>

                            <div class="supplier-contact-card">
                                <div class="supplier-icon-squircle">
                                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#3d4a73" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M2 6h11v10H2zM13 9h4l3 3v4h-7"></path>
                                        <circle cx="7" cy="18" r="1.800"></circle>
                                        <circle cx="17" cy="18" r="1.800"></circle>
                                    </svg>
                                </div>
                                <div class="supplier-info-text">
                                    <span id="unmatchedSupName" class="supplier-name-title">Maju jaya</span>
                                    <span id="unmatchedSupMeta" class="supplier-meta-sub">Nota: SJ-2026-0412 • Nomor supplier: +62 812-3456-7890</span>
                                </div>
                                <a id="btnWaLink" href="https://wa.me/6281234567890?text=Halo%20Supplier,%20kami%20dari%20Toko%20Listrik%20Sinar%20Sejahtera%20ingin%20konfirmasi%20pengiriman%20nota%20yang%20tidak%20sesuai." target="_blank" rel="noopener noreferrer" class="btn-wa-supplier">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M21 11.500a8.500 8.500 0 0 1-12.600 7.400L3 20.500l1.700-5.200A8.500 8.500 0 1 1 21 11.500z"></path>
                                    </svg>
                                    Hubungi Supplier
                                </a>
                            </div>
                        </div>

                    </div>

                    <!-- KOLOM KANAN (1): RINGKASAN BARANG MASUK -->
                    <div class="bm-right-col">
                        <div class="card-box">
                            <h2>Ringkasan barang masuk</h2>

                            <div class="summary-info-line">
                                <span>Nomor nota</span>
                                <span id="summaryNotaVal" class="val-bold">—</span>
                            </div>

                            <div class="summary-info-line">
                                <span>Supplier</span>
                                <span id="summarySupVal" class="val-bold">—</span>
                            </div>

                            <div class="summary-info-line">
                                <span>Jenis barang</span>
                                <span id="summaryJenisVal" class="val-bold">0</span>
                            </div>

                            <div class="summary-info-line">
                                <span>Total masuk</span>
                                <span id="summaryTotalMasukVal" class="val-bold">0 Barang</span>
                            </div>

                            <!-- Tombol Submit -->
                            <button id="btnSubmitForm" type="submit" class="btn-submit-main">
                                Simpan Barang Masuk
                            </button>

                            <!-- Subtext Keterangan -->
                            <span id="summaryNoteHelp" class="summary-subtext-note">
                                Stok bertambah otomatis dan statusnya diperbarui setelah disimpan.
                            </span>

                            <a href="{{ route('dashboard') }}" class="btn-cancel-action">
                                Batal
                            </a>
                        </div>
                    </div>

                </div>
            </form>

        @endif

    </main>

</div>

<!-- ==========================================================================
     MODAL PILIH PRODUK UNTUK DITAMBAHKAN KE FAKTUR BARANG MASUK
     ========================================================================== -->
<div class="modal-overlay" id="productPickerModal">
    <div class="modal-dialog-box">
        <div class="modal-header">
            <h3>Pilih Produk untuk Barang Masuk</h3>
            <button type="button" class="btn-modal-close" onclick="closeProductPickerModal()">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 6 6 18M6 6l12 12"/></svg>
            </button>
        </div>

        <div class="modal-search-box">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#64748b" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
            <input type="text" id="pickerSearchInput" placeholder="Cari nama produk..." oninput="filterPickerProducts(this.value)">
        </div>

        <div class="product-picker-list" id="pickerItemsList">
            <!-- Items rendered via JavaScript -->
        </div>

        <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 10px;">
            <button type="button" class="btn-cancel-action" style="padding: 0 16px;" onclick="closeProductPickerModal()">Tutup</button>
        </div>
    </div>
</div>

<!-- ==========================================================================
     JAVASCRIPT LOGIC INTERAKTIF LENGKAP
     ========================================================================== -->
<script>
    // Database Produk dari Laravel
    const dbProducts = @json($produk ?? []);

    // Item barang masuk yang sedang aktif di formulir
    let currentItems = [];

    // Kondisi apakah barang sesuai nota (null: belum dipilih, true: Sesuai, false: Tidak Sesuai)
    let isSesuaiNota = null;

    // Inisialisasi awal formulir sesuai mockup
    document.addEventListener('DOMContentLoaded', function() {
        if (document.getElementById('itemsListContainer')) {
            initDefaultItems();
            renderItemsList();
            renderPickerList();
            updateSummaryAll();
        }
    });

    // Setup item awal (Kosong agar pengguna memasukkan data barang real)
    function initDefaultItems() {
        currentItems = [];
    }

    // Ganti status Sesuai / Tidak Sesuai Nota (State 1 vs State 2)
    function setKondisiNota(sesuai) {
        isSesuaiNota = sesuai;

        const optSesuai = document.getElementById('optSesuai');
        const optTidakSesuai = document.getElementById('optTidakSesuai');
        const step2Form = document.getElementById('step2FormContainer');
        const step2Unmatched = document.getElementById('step2UnmatchedContainer');
        const btnSubmit = document.getElementById('btnSubmitForm');
        const summaryNoteHelp = document.getElementById('summaryNoteHelp');

        if (sesuai) {
            optSesuai.classList.add('selected');
            optTidakSesuai.classList.remove('selected', 'selected-warning');
            optSesuai.querySelector('.choice-radio-circle').innerHTML = `
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m5 12 5 5 9-10"></path>
                </svg>
            `;
            optTidakSesuai.querySelector('.choice-radio-circle').innerHTML = '';

            step2Form.style.display = 'flex';
            step2Unmatched.style.display = 'none';

            btnSubmit.disabled = false;
            summaryNoteHelp.textContent = 'Stok bertambah otomatis dan statusnya diperbarui setelah disimpan.';
        } else {
            optSesuai.classList.remove('selected');
            optTidakSesuai.classList.add('selected', 'selected-warning');
            optSesuai.querySelector('.choice-radio-circle').innerHTML = '';
            optTidakSesuai.querySelector('.choice-radio-circle').innerHTML = `
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m5 12 5 5 9-10"></path>
                </svg>
            `;

            step2Form.style.display = 'none';
            step2Unmatched.style.display = 'flex';

            // Sinkronkan nama supplier & nomor nota ke card Hubungi Supplier
            const notaVal = document.getElementById('notaInput').value || '—';
            const supVal = document.getElementById('supInput').value || 'Supplier';
            document.getElementById('unmatchedSupName').textContent = supVal;
            document.getElementById('unmatchedSupMeta').textContent = `Nota: ${notaVal} • Nomor supplier: +62 812-3456-7890`;

            const waMsg = encodeURIComponent(`Halo ${supVal}, kami dari Toko Listrik Sinar Sejahtera ingin konfirmasi terkait pengiriman barang dengan nota ${notaVal} yang tidak sesuai.`);
            document.getElementById('btnWaLink').href = `https://wa.me/6281234567890?text=${waMsg}`;

            btnSubmit.disabled = true;
            summaryNoteHelp.textContent = 'Barang tidak dicatat ke stok sebelum sesuai nota.';
        }
    }

    // Render baris item barang masuk
    function renderItemsList() {
        const container = document.getElementById('itemsListContainer');
        const countHeading = document.getElementById('headingItemCount');
        if (!container) return;

        countHeading.textContent = `Barang yang masuk (${currentItems.length})`;

        if (currentItems.length === 0) {
            container.innerHTML = `
                <div style="padding: 24px; text-align: center; border: 1px dashed #d6dcec; border-radius: 16px; color: #64748b; font-size: 13px;">
                    Belum ada barang yang ditambahkan ke faktur. Klik tombol di bawah untuk menambah barang.
                </div>
            `;
            return;
        }

        let html = '';
        currentItems.forEach((item, index) => {
            const projectedStock = (parseInt(item.stok_sekarang) || 0) + (parseInt(item.jumlah) || 0);
            const isError = item.hasError || item.jumlah <= 0;

            // Icon berdasarkan nama atau kategori
            let iconSvg = `
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#6b7a99" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="7" y="3" width="10" height="18" rx="2"></rect>
                    <path d="M10 9h4v4h-4zM10 17h4"></path>
                </svg>
            `;
            if (item.nama.toLowerCase().includes('kabel')) {
                iconSvg = `
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#6b7a99" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="8" cy="12" r="5"></circle>
                        <circle cx="8" cy="12" r="1.500"></circle>
                        <path d="M13 12c4 0 3 6 8 6"></path>
                    </svg>
                `;
            } else if (item.nama.toLowerCase().includes('lampu')) {
                iconSvg = `
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#6b7a99" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M9 18h6M10 22h4M12 2a7 7 0 0 0-7 7c0 2.5 1.5 4.5 3 6h8c1.5-1.5 3-3.5 3-6a7 7 0 0 0-7-7z"></path>
                    </svg>
                `;
            }

            html += `
                <div class="item-card-row ${isError ? 'has-error' : ''}">
                    <div class="item-row-content">
                        <div class="item-info-left">
                            <div class="item-icon-squircle">
                                ${iconSvg}
                            </div>
                            <div class="item-text-col">
                                <span class="item-product-name" title="${item.nama}">${item.nama}</span>
                                <span class="item-current-stock">Stok sekarang ${item.stok_sekarang} ${item.satuan}</span>
                            </div>
                        </div>

                        <!-- Stepper Kuantitas -->
                        <div class="stepper-quantity-control">
                            <button type="button" class="btn-stepper" aria-label="Kurangi jumlah" onclick="adjustQty(${index}, -1)">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#082653" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"></path></svg>
                            </button>
                            <input type="text" class="stepper-input-val ${isError ? 'input-error' : ''}" aria-label="Jumlah masuk" value="${item.jumlah}" oninput="setCustomQty(${index}, this.value)">
                            <button type="button" class="btn-stepper" aria-label="Tambah jumlah" onclick="adjustQty(${index}, 1)">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#082653" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14M5 12h14"></path></svg>
                            </button>
                            <span class="item-unit-label">${item.satuan}</span>
                        </div>

                        <!-- Proyeksi Stok Jadi -->
                        <div class="projected-stock-wrap">
                            ${!isError ? `<span class="projected-stock-green">Stok jadi ${projectedStock} ${item.satuan}</span>` : ''}
                        </div>

                        <!-- Tombol Hapus Baris -->
                        <button type="button" class="btn-delete-row" aria-label="Hapus baris" onclick="removeItem(${index})">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#991B1B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"></path>
                            </svg>
                        </button>
                    </div>

                    ${isError ? `
                        <div style="display: flex; align-items: flex-start; gap: 6px; font-size: 13px; font-weight: 600; color: #991B1B;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#991B1B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"></circle><path d="M12 7.500v5M12 16v.1"></path></svg>
                            <span>Jumlah harus lebih dari 0.</span>
                        </div>
                    ` : ''}
                </div>
            `;
        });

        container.innerHTML = html;
        syncHiddenInputs();
        updateSummaryAll();
    }

    // Handler stepper + dan -
    function adjustQty(index, delta) {
        if (!currentItems[index]) return;
        let newQty = (parseInt(currentItems[index].jumlah) || 0) + delta;
        if (newQty < 0) newQty = 0;
        currentItems[index].jumlah = newQty;
        currentItems[index].hasError = (newQty <= 0);
        renderItemsList();
    }

    // Handler input manual kuantitas
    function setCustomQty(index, rawVal) {
        if (!currentItems[index]) return;
        const cleanVal = rawVal.replace(/[^0-9]/g, '');
        const parsed = parseInt(cleanVal);
        currentItems[index].jumlah = isNaN(parsed) ? 0 : parsed;
        currentItems[index].hasError = (currentItems[index].jumlah <= 0);
        renderItemsList();
    }

    // Hapus item dari daftar
    function removeItem(index) {
        currentItems.splice(index, 1);
        renderItemsList();
    }

    // Sinkronkan hidden form input sebelum submit
    function syncHiddenInputs() {
        const wrap = document.getElementById('hiddenFormInputs');
        if (!wrap) return;

        let inputsHtml = '';
        currentItems.forEach((item, idx) => {
            inputsHtml += `
                <input type="hidden" name="items[${idx}][id_produk]" value="${item.id_produk}">
                <input type="hidden" name="items[${idx}][jumlah]" value="${item.jumlah}">
                <input type="hidden" name="items[${idx}][harga_beli]" value="${item.harga_beli || 0}">
            `;
        });
        wrap.innerHTML = inputsHtml;
    }

    // Update real-time ringkasan di panel kanan
    function updateSummaryAll() {
        const notaInput = document.getElementById('notaInput');
        const supInput = document.getElementById('supInput');
        const summaryNota = document.getElementById('summaryNotaVal');
        const summarySup = document.getElementById('summarySupVal');
        const summaryJenis = document.getElementById('summaryJenisVal');
        const summaryTotalMasuk = document.getElementById('summaryTotalMasukVal');

        if (summaryNota) {
            summaryNota.textContent = (notaInput && notaInput.value.trim() !== '') ? notaInput.value.trim() : '—';
        }
        if (summarySup) {
            summarySup.textContent = (supInput && supInput.value.trim() !== '') ? supInput.value.trim() : '—';
        }
        if (summaryJenis) {
            summaryJenis.textContent = currentItems.length.toString();
        }

        // Hitung akumulasi masuk per satuan (misal: "50 Pcs + 10 Roll")
        if (summaryTotalMasuk) {
            if (currentItems.length === 0) {
                summaryTotalMasuk.textContent = '0 Barang';
            } else {
                const groupUnit = {};
                currentItems.forEach(item => {
                    const u = item.satuan || 'Pcs';
                    groupUnit[u] = (groupUnit[u] || 0) + (parseInt(item.jumlah) || 0);
                });
                const parts = [];
                for (const unit in groupUnit) {
                    parts.push(`${groupUnit[unit]} ${unit}`);
                }
                summaryTotalMasuk.textContent = parts.join(' + ');
            }
        }
    }

    function updateSummaryNota(val) {
        document.getElementById('summaryNotaVal').textContent = val.trim() !== '' ? val.trim() : '—';
        if (document.getElementById('unmatchedSupMeta')) {
            const sup = document.getElementById('supInput').value || 'Supplier';
            document.getElementById('unmatchedSupMeta').textContent = `Nota: ${val || '—'} • Nomor supplier: +62 812-3456-7890`;
        }
    }

    function updateSummarySupplier(val) {
        const supEl = document.getElementById('supInput');
        if (supEl) {
            supEl.style.color = val.trim() !== '' ? '#082653' : '#94a3b8';
        }
        document.getElementById('summarySupVal').textContent = val.trim() !== '' ? val.trim() : '—';
        if (document.getElementById('unmatchedSupName')) {
            document.getElementById('unmatchedSupName').textContent = val || 'Supplier';
        }
    }

    // Helper Tanggal Indonesia (Hari / Bulan / Tahun)
    function openDatePicker() {
        const inp = document.getElementById('tglInput');
        if (!inp) return;
        if (typeof inp.showPicker === 'function') {
            inp.showPicker();
        } else {
            inp.focus();
        }
    }

    function handleDateChange(val) {
        const display = document.getElementById('dateDisplayText');
        if (!display) return;
        if (!val) {
            display.textContent = 'Pilih tanggal masuk...';
            display.style.color = '#94a3b8';
            display.style.fontWeight = '500';
            return;
        }
        const d = new Date(val);
        if (isNaN(d.getTime())) {
            display.textContent = val;
            display.style.color = 'var(--navy-dark)';
            display.style.fontWeight = '600';
            return;
        }
        const bulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        // Format standar Indonesia: Tanggal dulu baru Bulan dan Tahun (misal: 22 November 2026)
        display.textContent = d.getDate() + ' ' + bulan[d.getMonth()] + ' ' + d.getFullYear();
        display.style.color = 'var(--navy-dark)';
        display.style.fontWeight = '600';
    }

    // =========================================================================
    // VALIDASI FORM SEBELUM SUBMIT (STATE: BarangMasukError.dc.html)
    // =========================================================================
    function handleFormSubmit(e) {
        const topErrorBanner = document.getElementById('topErrorBanner');
        const topErrorText = document.getElementById('topErrorText');

        if (isSesuaiNota === null) {
            e.preventDefault();
            topErrorBanner.style.display = 'flex';
            topErrorText.textContent = 'Silakan pilih terlebih dahulu apakah barang sesuai nota atau tidak pada Langkah 1.';
            window.scrollTo({ top: 0, behavior: 'smooth' });
            return false;
        }

        if (!isSesuaiNota) {
            e.preventDefault();
            alert('Barang tidak dapat dicatat ke sistem selama belum sesuai dengan nota supplier.');
            return false;
        }

        let hasError = false;
        let errorCount = 0;

        const notaInput = document.getElementById('notaInput');
        const tglInput = document.getElementById('tglInput');
        const supInput = document.getElementById('supInput');
        const wrapNota = document.getElementById('wrapNota');
        const errorNotaMsg = document.getElementById('errorNotaMsg');

        // 1. Validasi Nomor Nota
        if (!notaInput.value || notaInput.value.trim() === '') {
            hasError = true;
            errorCount++;
            wrapNota.classList.add('has-error');
            errorNotaMsg.style.display = 'flex';
        } else {
            wrapNota.classList.remove('has-error');
            errorNotaMsg.style.display = 'none';
        }

        // 2. Validasi Tanggal Masuk & Supplier
        if (!tglInput || !tglInput.value) {
            hasError = true;
            errorCount++;
        }
        if (!supInput || !supInput.value) {
            hasError = true;
            errorCount++;
        }

        // 2. Validasi Jumlah Barang
        if (currentItems.length === 0) {
            hasError = true;
            errorCount++;
            alert('Silakan tambahkan minimal 1 jenis barang yang masuk.');
        }

        currentItems.forEach((item) => {
            if (!item.jumlah || item.jumlah <= 0) {
                item.hasError = true;
                hasError = true;
                errorCount++;
            } else {
                item.hasError = false;
            }
        });

        if (hasError) {
            e.preventDefault();
            renderItemsList();
            topErrorBanner.style.display = 'flex';
            topErrorText.textContent = `Barang masuk belum bisa disimpan. Ada ${errorCount} data yang belum benar.`;
            window.scrollTo({ top: 0, behavior: 'smooth' });
            return false;
        }

        topErrorBanner.style.display = 'none';
        syncHiddenInputs();
        return true;
    }

    // =========================================================================
    // MODAL PILIH PRODUK
    // =========================================================================
    function openProductPickerModal() {
        document.getElementById('productPickerModal').classList.add('active');
        document.getElementById('pickerSearchInput').value = '';
        renderPickerList();
    }

    function closeProductPickerModal() {
        document.getElementById('productPickerModal').classList.remove('active');
    }

    function renderPickerList(filter = '') {
        const container = document.getElementById('pickerItemsList');
        if (!container) return;

        let items = dbProducts;
        if (filter.trim() !== '') {
            items = items.filter(p => p.nama_produk.toLowerCase().includes(filter.toLowerCase()));
        }

        if (items.length === 0) {
            container.innerHTML = `
                <div style="padding: 20px; text-align: center; color: #64748b; font-size: 13px;">
                    ${filter.trim() !== '' ? 'Produk tidak ditemukan.' : 'Belum ada produk di database. Silakan input produk baru lewat menu Data Barang.'}
                </div>
            `;
            return;
        }

        let html = '';
        items.forEach(p => {
            html += `
                <div class="product-picker-item" onclick="selectProductToAdd(${p.id_produk}, '${escapeHtml(p.nama_produk)}', ${p.stok || 0}, '${p.satuan || 'Pcs'}', ${p.harga_beli || 0})">
                    <div>
                        <div style="font-size: 14px; font-weight: 700; color: #082653;">${p.nama_produk}</div>
                        <div style="font-size: 12px; color: #64748b;">Stok: ${p.stok || 0} ${p.satuan || 'Pcs'} • Harga Beli: Rp ${Number(p.harga_beli || 0).toLocaleString('id-ID')}</div>
                    </div>
                    <button type="button" style="padding: 6px 14px; border-radius: 8px; border: none; background: #eef2fb; color: #082653; font-weight: 700; font-size: 13px; cursor: pointer;">
                        Pilih
                    </button>
                </div>
            `;
        });
        container.innerHTML = html;
    }

    function filterPickerProducts(query) {
        renderPickerList(query);
    }

    function selectProductToAdd(id, nama, stok, satuan, hargaBeli) {
        // Cek jika sudah ada
        const exists = currentItems.find(it => it.id_produk == id);
        if (exists) {
            exists.jumlah += 10;
        } else {
            currentItems.push({
                id_produk: id,
                nama: nama,
                stok_sekarang: stok,
                satuan: satuan,
                jumlah: 10,
                harga_beli: hargaBeli,
                hasError: false
            });
        }
        closeProductPickerModal();
        renderItemsList();
    }

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, "\\'");
    }
</script>

</body>
</html>
