@php
    $profile = $profile ?? \App\Http\Controllers\ProfilTokoController::getProfile();
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="icon" type="image/png" href="{{ asset('images/Logo sinar sejahtera.png') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Listrik Sinar Sejahtera</title>

    <!-- Google Fonts: Inter & Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: #f4f5f7;
            color: #14161b;
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        input, textarea, button {
            font-family: 'Inter', sans-serif;
        }

        .layout-wrapper {
            display: flex;
            min-height: 100vh;
            background: #f4f5f7;
        }

        /* ==========================================================================
           SIDEBAR (NAVBAR KIRI MODERN - LIGHT THEME DENGAN AKSEN ROYAL BLUE & MERAH)
           ========================================================================== */
        .sidebar {
            width: 264px;
            flex: none;
            box-sizing: border-box;
            padding: 26px 18px;
            display: flex;
            flex-direction: column;
            gap: 22px;
            background: #ffffff;
            border-right: 1px solid #e2e8f0;
            box-shadow: 2px 0 16px rgba(8, 38, 83, 0.04);
            min-height: 100vh;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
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
            font-family: 'Poppins', sans-serif;
            font-size: 16.5px;
            font-weight: 800;
            line-height: 1.2;
            letter-spacing: -0.3px;
            color: #991B1B;
            white-space: nowrap;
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

        /* ==========================================================================
           MAIN CONTENT CONTAINER
           ========================================================================== */
        .main-content {
            flex: 1;
            min-width: 0;
            box-sizing: border-box;
            padding: 28px 36px;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        /* Header Bar Atas */
        .page-header-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .header-title-box {
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        .header-title-box h1 {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            font-size: 26px;
            font-weight: 800;
            letter-spacing: -0.5px;
            color: #14161b;
        }

        .header-title-box p {
            margin: 0;
            font-size: 14px;
            color: #5b616e;
        }

        .header-actions-wrap {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .btn-public-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 18px;
            border: 1px solid #dce4ee;
            border-radius: 12px;
            background: #ffffff;
            font-size: 13.5px;
            font-weight: 700;
            color: #082653;
            box-shadow: 0 2px 8px rgba(8, 38, 83, 0.04);
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .btn-public-link:hover {
            background: #eff5ff;
            border-color: #082653;
            transform: translateY(-1px);
            box-shadow: 0 4px 14px rgba(8, 38, 83, 0.12);
        }

        .header-v-divider {
            width: 1px;
            height: 34px;
            background: #e2e8f0;
        }

        .owner-pill {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .owner-info {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 3px;
        }

        .owner-name {
            font-size: 15px;
            font-weight: 700;
            line-height: 1.2;
            color: #082653;
        }

        .owner-tag {
            padding: 2px 10px;
            border-radius: 20px;
            background: #ffd0d6;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.8px;
            color: #8c1226;
            display: inline-block;
        }

        .owner-avatar {
            width: 44px;
            height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #142852;
            font-family: 'Poppins', sans-serif;
            font-size: 15px;
            font-weight: 800;
            color: #ffffff;
            box-shadow: 0 2px 8px rgba(20, 40, 82, 0.2);
        }
            font-family: 'Poppins', sans-serif;
            font-size: 16px;
            font-weight: 700;
            color: #ffffff;
        }

        /* Banner Notifikasi Sukses */
        .alert-success-banner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 20px;
            border: 1px solid #bbf7d0;
            border-radius: 16px;
            background: #f0fdf4;
            color: #166534;
            font-size: 14px;
            font-weight: 600;
            box-shadow: 0 4px 14px rgba(22, 101, 52, 0.05);
            animation: fadeIn .3s ease-out;
        }

        .alert-success-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .alert-close-btn {
            background: transparent;
            border: 0;
            cursor: pointer;
            color: #166534;
            padding: 4px;
            display: flex;
            align-items: center;
            opacity: 0.7;
            transition: opacity .2s;
        }

        .alert-close-btn:hover {
            opacity: 1;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-4px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* ==========================================================================
           GRID UTAMA DUA KOLOM (FORM PENGATURAN & PRATINJAU REALTIME)
           ========================================================================== */
        .profile-grid-container {
            display: grid;
            grid-template-columns: 1.35fr 1fr;
            gap: 24px;
            align-items: flex-start;
        }

        /* ==========================================================================
           KOLOM KIRI: FORMULIR IDENTITAS & KONTAK TOKO
           ========================================================================== */
        .form-card {
            box-sizing: border-box;
            padding: 28px;
            display: flex;
            flex-direction: column;
            gap: 22px;
            border: 1px solid #e6e8ec;
            border-radius: 22px;
            background: #ffffff;
            box-shadow: 0 4px 20px rgba(8, 38, 83, 0.04);
        }

        .form-card-header {
            display: flex;
            flex-direction: column;
            gap: 4px;
            padding-bottom: 16px;
            border-bottom: 1px solid #f1f5f9;
        }

        .form-card-title {
            font-family: 'Poppins', sans-serif;
            font-size: 18px;
            font-weight: 700;
            color: #14161b;
        }

        .form-card-subtitle {
            font-size: 13px;
            color: #64748b;
        }

        /* Upload Logo Section */
        .logo-section-box {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 16px 18px;
            border: 1px solid #eef2f6;
            border-radius: 18px;
            background: #fafbfc;
        }

        .logo-preview-box {
            width: 76px;
            height: 76px;
            flex: none;
            box-sizing: border-box;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2.5px solid #D4AF37;
            border-radius: 20px;
            background: #7F1D1D;
            box-shadow: 0 0 15px rgba(212, 175, 55, 0.35);
            overflow: hidden;
            position: relative;
        }

        .logo-preview-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .logo-actions-col {
            display: flex;
            flex-direction: column;
            gap: 6px;
            align-items: flex-start;
        }

        .logo-section-label {
            font-size: 13.5px;
            font-weight: 700;
            color: #14161b;
        }

        .logo-btn-group {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn-change-logo {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            border: 1px solid #dce4ee;
            border-radius: 10px;
            background: #ffffff;
            font-size: 13px;
            font-weight: 700;
            color: #14161b;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-change-logo:hover {
            background: #eff5ff;
            border-color: #082653;
            color: #082653;
        }

        .btn-reset-logo {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            border: 1px solid #fee2e2;
            border-radius: 10px;
            background: #fff5f5;
            font-size: 12.5px;
            font-weight: 600;
            color: #991B1B;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-reset-logo:hover {
            background: #fee2e2;
        }

        .logo-help-text {
            font-size: 12px;
            color: #64748b;
        }

        /* Form Inputs */
        .field-group {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .field-label {
            font-size: 13px;
            font-weight: 700;
            color: #1e293b;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .field-label svg {
            color: #082653;
        }

        .field-input-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }

        .field-input-icon {
            position: absolute;
            left: 14px;
            width: 18px;
            height: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #64748b;
            pointer-events: none;
        }

        .field-input {
            box-sizing: border-box;
            width: 100%;
            height: 48px;
            padding: 0 16px 0 44px;
            border: 1px solid #dce4ee;
            border-radius: 12px;
            background: #ffffff;
            font-size: 14px;
            color: #14161b;
            outline: none;
            transition: all 0.2s ease;
        }

        .field-input.no-icon {
            padding-left: 16px;
        }

        .field-input:focus {
            border-color: #082653;
            box-shadow: 0 0 0 3px rgba(8, 38, 83, 0.12);
        }

        .field-textarea {
            box-sizing: border-box;
            width: 100%;
            min-height: 100px;
            padding: 12px 16px;
            border: 1px solid #dce4ee;
            border-radius: 12px;
            background: #ffffff;
            font-size: 14px;
            line-height: 1.6;
            color: #14161b;
            resize: vertical;
            outline: none;
            transition: all 0.2s ease;
        }

        .field-textarea:focus {
            border-color: #082653;
            box-shadow: 0 0 0 3px rgba(8, 38, 83, 0.12);
        }

        .field-hint {
            font-size: 12px;
            color: #64748b;
            line-height: 1.4;
        }

        .fields-2col {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        /* Form Actions */
        .form-actions-bar {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
            padding-top: 16px;
            border-top: 1px solid #f1f5f9;
        }

        .btn-cancel {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 22px;
            border: 1px solid #dce4ee;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 700;
            color: #475569;
            background: #ffffff;
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .btn-cancel:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
            color: #1e293b;
        }

        .btn-submit-save {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 28px;
            border: 0;
            border-radius: 12px;
            background: #082653;
            box-shadow: 0 6px 18px rgba(8, 38, 83, 0.24);
            font-size: 14px;
            font-weight: 700;
            color: #ffffff;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-submit-save:hover {
            background: #991B1B;
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(153, 27, 27, 0.3);
        }

        .btn-submit-save:active {
            transform: translateY(0);
        }

        /* ==========================================================================
           KOLOM KANAN: PRATINJAU REALTIME HALAMAN PUBLIK
           ========================================================================== */
        .preview-card {
            box-sizing: border-box;
            padding: 24px;
            display: flex;
            flex-direction: column;
            gap: 16px;
            border: 1px solid #e6e8ec;
            border-radius: 22px;
            background: #ffffff;
            box-shadow: 0 4px 20px rgba(8, 38, 83, 0.04);
            position: sticky;
            top: 28px;
        }

        .preview-header-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .preview-header-row h2 {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            font-size: 17px;
            font-weight: 700;
            color: #082653;
        }

        .badge-synced {
            padding: 4px 10px;
            border-radius: 20px;
            background: #e3f6ec;
            font-size: 11.5px;
            font-weight: 700;
            color: #0f7a47;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .badge-synced::before {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #0f7a47;
        }

        .preview-subtext {
            font-size: 13px;
            line-height: 1.5;
            color: #64748b;
        }

        /* Mini Navbar Publik Mockup */
        .preview-navbar-mockup {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 14px 18px;
            border-radius: 16px;
            background: #ffffff;
            border: 1.5px solid #e8edf4;
            box-shadow: 0 2px 10px rgba(8, 38, 83, 0.04);
        }

        .preview-brand-group {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }

        .preview-brand-squircle {
            width: 38px;
            height: 38px;
            flex: none;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #D4AF37;
            border-radius: 12px;
            background: #7F1D1D;
            box-shadow: 0 0 15px rgba(212, 175, 55, 0.35);
            overflow: hidden;
        }

        .preview-brand-squircle img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .preview-brand-texts {
            display: flex;
            flex-direction: column;
            gap: 3px;
            min-width: 0;
        }

        .preview-brand-sub {
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 0.6px;
            color: #082653;
            line-height: 1.2;
        }

        .preview-brand-main {
            font-family: 'Poppins', sans-serif;
            font-size: 13.5px;
            font-weight: 800;
            color: #991B1B;
            line-height: 1.2;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .preview-status-pill {
            font-size: 10px;
            font-weight: 700;
            padding: 5px 11px;
            border-radius: 20px;
            background: #dcfce7;
            color: #15803d;
            border: 1px solid #86efac;
            white-space: nowrap;
            flex-shrink: 0;
        }

        /* Deskripsi Toko Preview */
        .preview-desc-card {
            padding: 12px 14px;
            border-radius: 14px;
            background: #f8fafc;
            border: 1px solid #eef2f6;
            font-size: 13px;
            line-height: 1.6;
            color: #475569;
            word-break: break-word;
        }

        /* Preview Item Blocks */
        .preview-info-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .preview-wa-block {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 18px;
            border-radius: 999px;
            background: #16a34a;
            font-size: 13.5px;
            font-weight: 700;
            color: #ffffff;
            box-shadow: 0 6px 16px rgba(22, 163, 74, 0.28);
            word-break: break-all;
            transition: transform 0.2s;
        }

        .preview-info-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 11px 14px;
            border: 1px solid #e6e8ec;
            border-radius: 14px;
            background: #ffffff;
            font-size: 13px;
            font-weight: 600;
            color: #082653;
            word-break: break-word;
        }

        .preview-info-item.item-address {
            align-items: flex-start;
            line-height: 1.5;
        }

        .preview-icon-accent {
            flex-shrink: 0;
            color: #082653;
        }

        .preview-sync-footer {
            margin-top: 4px;
            padding: 11px 13px;
            border-radius: 12px;
            background: #f8fafc;
            border: 1px dashed rgba(8, 38, 83, 0.25);
            font-size: 12px;
            line-height: 1.5;
            color: #082653;
            display: flex;
            align-items: flex-start;
            gap: 8px;
        }

        /* ==========================================================================
           RESPONSIVE DESIGN
           ========================================================================== */
        @media (max-width: 1150px) {
            .page-header-row {
                flex-wrap: wrap;
                gap: 14px;
            }

            .profile-grid-container {
                grid-template-columns: 1fr;
            }

            .preview-card {
                position: static;
            }
        }

        @media (max-width: 860px) {
            .layout-wrapper {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                height: auto;
                position: static;
                padding: 16px;
                gap: 16px;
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

            .fields-2col {
                grid-template-columns: 1fr;
            }

            .page-header-row {
                flex-direction: column;
                align-items: flex-start;
                gap: 14px;
            }
        }

        @media (max-width: 640px) {
            .main-content {
                padding: 16px 14px calc(90px + env(safe-area-inset-bottom, 0px)) !important;
                gap: 16px !important;
            }
            .page-header-row {
                flex-direction: column;
                align-items: stretch;
                gap: 12px;
            }
            .header-title-box h1 {
                font-size: 22px;
            }
            .header-title-box p {
                font-size: 13px;
                line-height: 1.5;
            }
            .header-actions-wrap {
                width: 100%;
                box-sizing: border-box;
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                justify-content: space-between;
                gap: 10px;
                padding: 10px 12px;
                background: #ffffff;
                border: 1px solid #E2E8F0;
                border-radius: 16px;
                box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
            }
            .header-v-divider {
                display: none !important;
            }
            .header-actions-wrap .owner-pill {
                order: -1;
                flex-direction: row-reverse;
                gap: 10px;
            }
            .header-actions-wrap .owner-info {
                align-items: flex-start;
            }
            .header-actions-wrap .owner-avatar {
                width: 40px;
                height: 40px;
                font-size: 14px;
            }
            .btn-public-link {
                order: 1;
                width: 100%;
                justify-content: center;
                padding: 9px 14px;
                font-size: 13px;
            }
            .form-card,
            .preview-card {
                padding: 18px 16px;
                border-radius: 18px;
            }
            .logo-section-box {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }
            .logo-btn-group {
                flex-wrap: wrap;
                width: 100%;
            }
            .form-actions-bar {
                flex-direction: column-reverse;
                align-items: stretch;
                gap: 10px;
            }
            .btn-cancel,
            .btn-submit-save {
                width: 100%;
                justify-content: center;
                text-align: center;
            }
            .preview-navbar-mockup {
                flex-wrap: wrap;
                gap: 10px;
                padding: 12px;
            }
            .profil-toast-wrap {
                top: 72px;
                right: 12px;
                left: 12px;
                width: auto;
                max-width: none;
            }
        }

        /* ==========================================================================
           TOAST NOTIFIKASI PROFIL TOKO (SUKSES & GAGAL SESUAI REFERENSI)
           ========================================================================== */
        .profil-toast-wrap {
            position: fixed;
            top: 24px;
            right: 24px;
            z-index: 9999;
            width: calc(100vw - 32px);
            max-width: 396px;
            opacity: 0;
            transform: translateY(-14px) scale(0.98);
            pointer-events: none;
            transition: opacity 0.28s ease, transform 0.28s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .profil-toast-wrap.show {
            opacity: 1;
            transform: translateY(0) scale(1);
            pointer-events: auto;
        }

        .profil-toast-card {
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

        .profil-toast-icon {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin-top: 2px;
        }

        .profil-toast-icon.is-success {
            background: #166534;
        }

        .profil-toast-icon.is-error {
            background: #b91c1c;
        }

        .profil-toast-body {
            flex: 1;
            min-width: 0;
        }

        .profil-toast-title {
            margin: 0 0 5px;
            font-family: 'Poppins', sans-serif;
            font-size: 16px;
            font-weight: 800;
            color: #082653;
            line-height: 1.25;
        }

        .profil-toast-desc {
            margin: 0;
            font-size: 13.5px;
            line-height: 1.5;
            color: #334155;
            word-break: break-word;
        }

        .profil-toast-action {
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

        .profil-toast-action:hover {
            opacity: 0.82;
            transform: translateX(2px);
        }

        .profil-toast-close {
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

        .profil-toast-close:hover {
            background: #ede7e1;
            color: #0f172a;
        }

        .profil-toast-progress {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            height: 4px;
            background: #E2E8F0;
        }

        .profil-toast-progress-bar {
            height: 100%;
            width: 100%;
            transform-origin: left center;
            transition: width 5.5s linear;
        }

        .profil-toast-progress-bar.is-success {
            background: #166534;
        }

        .profil-toast-progress-bar.is-error {
            background: #b91c1c;
        }
    </style>
</head>

<body>
@include('partials.sidebar-theme')

<div class="layout-wrapper">

    <!-- ==========================================================================
         SIDEBAR UTAMA (LIGHT THEME)
         ========================================================================== -->
    <aside class="sidebar">

        <!-- Brand Header Toko Listrik Sinar Sejahtera -->
        <div class="sidebar-brand">
            <div class="brand-logo-squircle">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#991B1B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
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

        <!-- Navigasi Menu Sidebar -->
        <nav class="sidebar-nav-list">
            <!-- 1. Dashboard -->
            <a href="{{ route('dashboard') }}" class="nav-link-item">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#64748b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 11 12 3l9 8"></path>
                    <path d="M5 10v10h14V10"></path>
                </svg>
                Dashboard
            </a>

            <!-- 2. Profil & Informasi Toko (Aktif) -->
            <a href="{{ route('profil-toko') }}" class="nav-link-item active">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M4 9 5.500 4h13L20 9"></path>
                    <path d="M4 9a2.700 2.700 0 0 0 5.300 0 2.700 2.700 0 0 0 5.400 0A2.700 2.700 0 0 0 20 9"></path>
                    <path d="M5 12v8h14v-8"></path>
                </svg>
                Profil &amp; Informasi Toko
            </a>

            <!-- 3. Data Barang -->
            <a href="{{ route('produk.index') }}" class="nav-link-item">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#64748b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M21 8 12 3 3 8v8l9 5 9-5z"></path>
                    <path d="m3 8 9 5 9-5M12 13v8"></path>
                </svg>
                Data Barang
            </a>

            <!-- 4. Barang Masuk -->
            <a href="{{ route('barang-masuk.create') }}" class="nav-link-item">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#64748b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 3v12M7 10l5 5 5-5"></path>
                    <path d="M4 17v3h16v-3"></path>
                </svg>
                Barang Masuk
            </a>

            <!-- 5. Penjualan -->
            <a href="{{ route('penjualan.index') }}" class="nav-link-item">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#64748b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="9" cy="20" r="1.500"></circle>
                    <circle cx="18" cy="20" r="1.500"></circle>
                    <path d="M2 3h3l2.500 12h11L21 7H6"></path>
                </svg>
                Penjualan
            </a>

            <!-- 6. Laporan Stok & Penjualan -->
            <a href="{{ route('laporan.index') }}" class="nav-link-item">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#64748b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M4 20V10M10 20V4M16 20v-7M22 20H2"></path>
                </svg>
                Laporan Stok &amp; Penjualan
            </a>

            <!-- 7. Moderasi Rating & Ulasan-->
            <a href="{{ route('moderasi-ulasan') }}" class="nav-link-item">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#64748b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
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
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#991B1B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"></path>
                    </svg>
                    Logout
                </button>
            </form>
        </div>

    </aside>

    <!-- ==========================================================================
         KONTEN UTAMA PROFIL & INFORMASI TOKO
         ========================================================================== -->
    <main class="main-content">

        <!-- Baris Judul Halaman & Profil Owner -->
        <div class="page-header-row">
            <div class="header-title-box">
                <h1>Profil &amp; Informasi Toko</h1>
                <p>Data toko otomatis terperbarui langsung ke halaman publik Sinar Sejahtera.</p>
            </div>

            <div class="header-actions-wrap">
                <a href="{{ route('publik.index') }}" target="_blank" class="btn-public-link" title="Buka website publik Sinar Sejahtera">
                    <span>Lihat halaman publik</span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#082653" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
                        <polyline points="15 3 21 3 21 9"></polyline>
                        <line x1="10" y1="14" x2="21" y2="3"></line>
                    </svg>
                </a>

                <a href="{{ route('moderasi-ulasan') }}" class="owner-notif-btn" aria-label="Notifikasi ulasan" title="Notifikasi Ulasan">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#14161b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9M13.700 21a2 2 0 0 1-3.400 0"></path>
                    </svg>
                    <span class="notif-badge-dot owner-notif-dot"></span>
                </a>

                <div class="header-v-divider"></div>

                <div class="owner-pill">
                    <div class="owner-info">
                        <span class="owner-name">Hubaib Shiddiq</span>
                        <span class="owner-tag">OWNER</span>
                    </div>
                    <div class="owner-avatar">HS</div>
                </div>
            </div>
        </div>

        <!-- Toast Notifikasi Sukses & Gagal (Floating Top-Right) -->
        <div class="profil-toast-wrap" id="profilToastWrap" role="status" aria-live="polite">
            <div class="profil-toast-card">
                <div class="profil-toast-icon is-success" id="profilToastIcon" aria-hidden="true">
                    <svg id="profilToastSvgSuccess" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="20 6 9 17 4 12"></polyline>
                    </svg>
                    <svg id="profilToastSvgError" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round" style="display: none;">
                        <line x1="12" y1="6" x2="12" y2="14"></line>
                        <circle cx="12" cy="18" r="0.8" fill="#ffffff"></circle>
                    </svg>
                </div>
                <div class="profil-toast-body">
                    <h4 class="profil-toast-title" id="profilToastTitle">Profil toko berhasil disimpan</h4>
                    <p class="profil-toast-desc" id="profilToastDesc">Perubahan informasi toko sudah tersimpan dan halaman publik sudah diperbarui.</p>
                    <a href="{{ url('/') }}" target="_blank" rel="noopener noreferrer" class="profil-toast-action" id="profilToastLink">Lihat halaman publik &rarr;</a>
                    <button type="button" class="profil-toast-action" id="profilToastRetry" style="display: none;">Coba lagi</button>
                </div>
                <button type="button" class="profil-toast-close" id="btnCloseProfilToast" aria-label="Tutup notifikasi">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
                <div class="profil-toast-progress">
                    <div class="profil-toast-progress-bar is-success" id="profilToastBar"></div>
                </div>
            </div>
        </div>

        <!-- Dua Kolom: Form Input & Pratinjau Publik Realtime -->
        <div class="profile-grid-container">

            <!-- ==============================================================
                 KARTU FORMULIR PROFIL TOKO (KIRI)
                 ============================================================== -->
            <section class="form-card">
                <div class="form-card-header">
                    <h2 class="form-card-title">Identitas &amp; Kontak Toko</h2>
                    <span class="form-card-subtitle">Perubahan data akan otomatis mengupdate info toko di website publik dan tombol WhatsApp.</span>
                </div>

                <form action="{{ route('profil-toko.update') }}" method="POST" id="formProfilToko" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="reset_logo" id="resetLogoInput" value="0">

                    <div style="display: flex; flex-direction: column; gap: 20px;">

                        <!-- 1. Bagian Logo Toko -->
                        <div class="logo-section-box">
                            <div class="logo-preview-box" id="logoBoxPreview">
                                @if(!empty($profile['logo']))
                                    <img id="logoImgPreview" src="{{ asset($profile['logo']) }}" alt="Logo Toko">
                                    <svg id="logoSvgDefault" width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#D4AF37" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="display: none;">
                                        <path d="M13 2 4 14h7l-1 8 9-12h-7z"></path>
                                    </svg>
                                @else
                                    <svg id="logoSvgDefault" width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#D4AF37" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M13 2 4 14h7l-1 8 9-12h-7z"></path>
                                    </svg>
                                    <img id="logoImgPreview" src="" alt="Logo Toko" style="display: none;">
                                @endif
                            </div>

                            <div class="logo-actions-col">
                                <span class="logo-section-label">Logo Toko</span>
                                <input type="file" id="logoFileInput" name="logo" accept="image/png, image/jpeg, image/jpg, image/webp" style="display: none;">
                                <div class="logo-btn-group">
                                    <button type="button" class="btn-change-logo" onclick="document.getElementById('logoFileInput').click()">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                            <polyline points="17 8 12 3 7 8"></polyline>
                                            <line x1="12" y1="3" x2="12" y2="15"></line>
                                        </svg>
                                        Ganti logo
                                    </button>
                                    <button type="button" class="btn-reset-logo" id="btnResetLogo" onclick="resetToDefaultLogo()">
                                        Logo Standar
                                    </button>
                                </div>
                                <span class="logo-help-text">PNG, JPG, atau WEBP.</span>
                            </div>
                        </div>

                        <!-- 2. Nama Toko -->
                        <div class="field-group">
                            <label for="nama" class="field-label">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                                Nama Toko
                            </label>
                            <div class="field-input-wrap">
                                <span class="field-input-icon">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path><line x1="3" y1="6" x2="21" y2="6"></line><path d="M16 10a4 4 0 0 1-8 0"></path></svg>
                                </span>
                                <input id="nama" name="nama" type="text" class="field-input" value="{{ old('nama', $profile['nama']) }}" placeholder="Masukkan nama toko resmi" required>
                            </div>
                        </div>

                        <!-- 3. Deskripsi Singkat Toko -->
                        <div class="field-group">
                            <label for="deskripsi" class="field-label">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="21" y1="10" x2="3" y2="10"></line><line x1="21" y1="6" x2="3" y2="6"></line><line x1="21" y1="14" x2="3" y2="14"></line><line x1="21" y1="18" x2="7" y2="18"></line></svg>
                                Deskripsi Toko
                            </label>
                            <textarea id="deskripsi" name="deskripsi" rows="3" class="field-textarea" placeholder="Tuliskan profil toko yang akan ditampilkan di section Tentang Toko...">{{ old('deskripsi', $profile['deskripsi']) }}</textarea>
                        </div>

                        <!-- 4. Alamat Toko -->
                        <div class="field-group">
                            <label for="alamat" class="field-label">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2a8 8 0 0 0-8 8c0 5.25 8 12 8 12s8-6.75 8-12a8 8 0 0 0-8-8z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                                Alamat Toko
                            </label>
                            <div class="field-input-wrap">
                                <span class="field-input-icon">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                                </span>
                                <input id="alamat" name="alamat" type="text" class="field-input" value="{{ old('alamat', $profile['alamat']) }}" placeholder="Contoh: Jl. Bau Massepe No.75, Sumpang Minangae, Parepare" required>
                            </div>
                        </div>

                        <!-- 5. WhatsApp & Instagram (2 Kolom) -->
                        <div class="fields-2col">
                            <div class="field-group">
                                <label for="wa" class="field-label">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>
                                    Nomor WhatsApp
                                </label>
                                <div class="field-input-wrap">
                                    <span class="field-input-icon">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                                    </span>
                                    <input id="wa" name="wa" type="tel" class="field-input" value="{{ old('wa', $profile['wa']) }}" placeholder="0851-4136-6673" required>
                                </div>
                            </div>

                            <div class="field-group">
                                <label for="ig" class="field-label">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
                                    Instagram Toko
                                </label>
                                <div class="field-input-wrap">
                                    <span class="field-input-icon">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
                                    </span>
                                    <input id="ig" name="ig" type="text" class="field-input" value="{{ old('ig', $profile['ig']) }}" placeholder="@toko_listrik_sinar_sejahtera">
                                </div>
                            </div>
                        </div>

                        <!-- 6. Jam Buka & Jam Tutup (2 Kolom) -->
                        <div class="fields-2col">
                            <div class="field-group">
                                <label for="buka" class="field-label">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                                    Jam Buka
                                </label>
                                <div class="field-input-wrap">
                                    <span class="field-input-icon">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 14 10"></polyline></svg>
                                    </span>
                                    <input id="buka" name="buka" type="text" class="field-input" value="{{ old('buka', $profile['buka']) }}" placeholder="08.00" required>
                                </div>
                            </div>

                            <div class="field-group">
                                <label for="tutup" class="field-label">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                                    Jam Tutup
                                </label>
                                <div class="field-input-wrap">
                                    <span class="field-input-icon">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                                    </span>
                                    <input id="tutup" name="tutup" type="text" class="field-input" value="{{ old('tutup', $profile['tutup']) }}" placeholder="22.00" required>
                                </div>
                            </div>
                        </div>

                        <!-- 7. Email Akun Owner (Keamanan & Lupa Sandi) -->
                        <div class="field-group" style="padding: 16px; border-radius: 16px; background: #f8fafc; border: 1px solid #e2e8f0;">
                            <label for="owner_email" class="field-label">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#082653" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2.5"></rect><path d="m3 7 9 6 9-6"></path></svg>
                                Email Akun Owner (Pemulihan Lupa Sandi)
                            </label>
                            <div class="field-input-wrap" style="background: #ffffff;">
                                <span class="field-input-icon">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#082653" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2.5"></rect><path d="m3 7 9 6 9-6"></path></svg>
                                </span>
                                <input id="owner_email" name="owner_email" type="email" class="field-input" value="{{ old('owner_email', $ownerEmail ?? auth()->user()?->email) }}" placeholder="owner@example.com">
                            </div>
                            <span style="font-size: 12px; color: #64748b; margin-top: 2px;">Digunakan untuk masuk ke Portal Owner dan menerima tautan reset kata sandi (tidak ditampilkan ke publik).</span>
                        </div>

                        <!-- Tombol Aksi Bawah -->
                        <div class="form-actions-bar">
                            <a href="{{ route('profil-toko') }}" class="btn-cancel">Batal</a>
                            <button type="submit" class="btn-submit-save">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                                    <polyline points="17 21 17 13 7 13 7 21"></polyline>
                                    <polyline points="7 3 7 8 15 8"></polyline>
                                </svg>
                                Simpan Perubahan
                            </button>
                        </div>

                    </div>
                </form>
            </section>

            <!-- ==============================================================
                 KARTU PRATINJAU HALAMAN PUBLIK (KANAN - LIVE SYNC)
                 ============================================================== -->
            <section class="preview-card">
                <div class="preview-header-row">
                    <h2>Pratinjau Halaman Publik</h2>
                    <span class="badge-synced">Sudah tersinkron</span>
                </div>

                <span class="preview-subtext">Tampilan identitas dan kontak ini di website yang dilihat langsung oleh pelanggan</span>

                <!-- 1. Mockup Header Publik Toko -->
                <div class="preview-navbar-mockup">
                    <div class="preview-brand-group">
                        <div class="preview-brand-squircle" id="previewBrandSquircle">
                            @if(!empty($profile['logo']))
                                <img id="previewImgDefault" src="{{ asset($profile['logo']) }}" alt="Logo">
                                <svg id="previewSvgDefault" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#D4AF37" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="display: none;">
                                    <path d="M13 2 4 14h7l-1 8 9-12h-7z"></path>
                                </svg>
                            @else
                                <svg id="previewSvgDefault" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#D4AF37" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M13 2 4 14h7l-1 8 9-12h-7z"></path>
                                </svg>
                                <img id="previewImgDefault" src="" alt="Logo" style="display: none;">
                            @endif
                        </div>

                        <div class="preview-brand-texts">
                            <span class="preview-brand-sub">TOKO LISTRIK</span>
                            <span class="preview-brand-main" id="previewStoreTitle">{{ $profile['nama'] }}</span>
                        </div>
                    </div>

                    <div class="preview-status-pill" id="previewStatusPill">
                        Buka ({{ $profile['buka'] }}–{{ $profile['tutup'] }})
                    </div>
                </div>

                <!-- 2. Deskripsi Toko Preview -->
                <div class="preview-desc-card" id="previewStoreDesc">
                    {{ $profile['deskripsi'] }}
                </div>

                <!-- 3. Daftar Info & Tombol Kontak Publik -->
                <div class="preview-info-list">
                    <!-- Tombol Chat WhatsApp Hijau -->
                    <div class="preview-wa-block" id="previewWaBox">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path>
                        </svg>
                        <span>Chat WhatsApp · <strong id="previewStoreWa">{{ $profile['wa'] }}</strong></span>
                    </div>

                    <!-- Instagram -->
                    <div class="preview-info-item">
                        <svg class="preview-icon-accent" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                            <circle cx="12" cy="12" r="4"></circle>
                            <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                        </svg>
                        <span id="previewStoreIg">{{ $profile['ig'] }}</span>
                    </div>

                    <!-- Alamat Lengkap -->
                    <div class="preview-info-item item-address">
                        <svg class="preview-icon-accent" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="margin-top: 2px;">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                            <circle cx="12" cy="10" r="3"></circle>
                        </svg>
                        <span id="previewStoreAlamat">{{ $profile['alamat'] }}</span>
                    </div>

                    <!-- Jam Operasional -->
                    <div class="preview-info-item">
                        <svg class="preview-icon-accent" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="12 6 12 12 16 14"></polyline>
                        </svg>
                        <span>Buka <strong id="previewStoreJam">{{ $profile['buka'] }} – {{ $profile['tutup'] }} WITA</strong> (Senin - Sabtu)</span>
                    </div>
                </div>

                <!-- Footer Info Note -->
                <div class="preview-sync-footer">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0; margin-top:1px;"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
                    <span>Setiap perubahan yang Anda simpan akan langsung diterapkan di seluruh halaman website publik secara otomatis.</span>
                </div>

            </section>

        </div>

    </main>

</div>

<!-- ==========================================================================
     SCRIPT SINKRONISASI REALTIME PRATINJAU & PREVIEW LOGO
     ========================================================================== -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const inputNama = document.getElementById('nama');
        const inputDesc = document.getElementById('deskripsi');
        const inputAlamat = document.getElementById('alamat');
        const inputWa = document.getElementById('wa');
        const inputIg = document.getElementById('ig');
        const inputBuka = document.getElementById('buka');
        const inputTutup = document.getElementById('tutup');

        const prevTitle = document.getElementById('previewStoreTitle');
        const prevDesc = document.getElementById('previewStoreDesc');
        const prevAlamat = document.getElementById('previewStoreAlamat');
        const prevWa = document.getElementById('previewStoreWa');
        const prevIg = document.getElementById('previewStoreIg');
        const prevJam = document.getElementById('previewStoreJam');
        const prevPill = document.getElementById('previewStatusPill');

        function updatePreview() {
            if (prevTitle && inputNama) {
                prevTitle.textContent = inputNama.value.trim() || 'Toko Listrik Sinar Sejahtera';
            }
            if (prevDesc && inputDesc) {
                prevDesc.textContent = inputDesc.value.trim() || 'Toko Listrik Sinar Sejahtera menjual perlengkapan listrik untuk rumah dan usaha.';
            }
            if (prevAlamat && inputAlamat) {
                prevAlamat.textContent = inputAlamat.value.trim() || 'Jl. Bau Massepe No.75, Sumpang Minangae, Parepare';
            }
            if (prevWa && inputWa) {
                prevWa.textContent = inputWa.value.trim() || '0851-4136-6673';
            }
            if (prevIg && inputIg) {
                let igVal = inputIg.value.trim();
                if (igVal && !igVal.startsWith('@')) igVal = '@' + igVal;
                prevIg.textContent = igVal || '@toko_listrik_sinar_sejahtera';
            }
            if (prevJam && inputBuka && inputTutup) {
                const b = inputBuka.value.trim() || '08.00';
                const t = inputTutup.value.trim() || '22.00';
                prevJam.textContent = `${b} – ${t} WITA`;
                if (prevPill) {
                    prevPill.textContent = `Buka (${b}–${t})`;
                }
            }
        }

        [inputNama, inputDesc, inputAlamat, inputWa, inputIg, inputBuka, inputTutup].forEach(input => {
            if (input) {
                input.addEventListener('input', updatePreview);
                input.addEventListener('keyup', updatePreview);
                input.addEventListener('change', updatePreview);
            }
        });

        // Preview File Logo
        const logoFileInput = document.getElementById('logoFileInput');
        const logoImgPreview = document.getElementById('logoImgPreview');
        const logoSvgDefault = document.getElementById('logoSvgDefault');
        const previewImgDefault = document.getElementById('previewImgDefault');
        const previewSvgDefault = document.getElementById('previewSvgDefault');
        const resetLogoInput = document.getElementById('resetLogoInput');

        if (logoFileInput) {
            logoFileInput.addEventListener('change', function () {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        if (logoImgPreview) {
                            logoImgPreview.src = e.target.result;
                            logoImgPreview.style.display = 'block';
                        }
                        if (logoSvgDefault) logoSvgDefault.style.display = 'none';

                        if (previewImgDefault) {
                            previewImgDefault.src = e.target.result;
                            previewImgDefault.style.display = 'block';
                        }
                        if (previewSvgDefault) previewSvgDefault.style.display = 'none';

                        if (resetLogoInput) resetLogoInput.value = '0';
                    };
                    reader.readAsDataURL(file);
                }
            });
        }

        window.resetToDefaultLogo = function () {
            if (logoFileInput) logoFileInput.value = '';
            if (resetLogoInput) resetLogoInput.value = '1';

            if (logoImgPreview) logoImgPreview.style.display = 'none';
            if (logoSvgDefault) logoSvgDefault.style.display = 'block';

            if (previewImgDefault) previewImgDefault.style.display = 'none';
            if (previewSvgDefault) previewSvgDefault.style.display = 'block';
        };

        // Toast Notifikasi Sukses & Gagal Profil Toko
        const toastWrap = document.getElementById('profilToastWrap');
        const toastIcon = document.getElementById('profilToastIcon');
        const svgSuccess = document.getElementById('profilToastSvgSuccess');
        const svgError = document.getElementById('profilToastSvgError');
        const toastTitle = document.getElementById('profilToastTitle');
        const toastDesc = document.getElementById('profilToastDesc');
        const toastLink = document.getElementById('profilToastLink');
        const toastRetry = document.getElementById('profilToastRetry');
        const toastBar = document.getElementById('profilToastBar');
        const btnCloseToast = document.getElementById('btnCloseProfilToast');
        const formProfil = document.getElementById('formProfilToko');
        let toastTimer = null;

        function hideProfilToast() {
            if (toastWrap) toastWrap.classList.remove('show');
            if (toastTimer) clearTimeout(toastTimer);
        }

        function showProfilToast(type, customDesc) {
            if (!toastWrap) return;
            if (toastTimer) clearTimeout(toastTimer);

            const isError = type === 'error';
            toastIcon.className = 'profil-toast-icon ' + (isError ? 'is-error' : 'is-success');
            if (svgSuccess) svgSuccess.style.display = isError ? 'none' : 'block';
            if (svgError) svgError.style.display = isError ? 'block' : 'none';
            if (toastTitle) toastTitle.textContent = isError ? 'Profil toko gagal disimpan' : 'Profil toko berhasil disimpan';
            if (toastDesc) {
                toastDesc.textContent = customDesc || (isError
                    ? 'Terjadi gangguan koneksi. Periksa jaringan Anda lalu coba simpan lagi.'
                    : 'Perubahan informasi toko sudah tersimpan dan halaman publik sudah diperbarui.');
            }
            if (toastLink) toastLink.style.display = isError ? 'none' : 'inline-flex';
            if (toastRetry) toastRetry.style.display = isError ? 'inline-flex' : 'none';

            if (toastBar) {
                toastBar.className = 'profil-toast-progress-bar ' + (isError ? 'is-error' : 'is-success');
                toastBar.style.transition = 'none';
                toastBar.style.width = '100%';
            }

            requestAnimationFrame(function () {
                toastWrap.classList.add('show');
                if (toastBar) {
                    requestAnimationFrame(function () {
                        toastBar.style.transition = 'width 5.5s linear';
                        toastBar.style.width = '0%';
                    });
                }
            });

            toastTimer = setTimeout(hideProfilToast, 5500);
        }

        if (btnCloseToast) btnCloseToast.addEventListener('click', hideProfilToast);
        if (toastRetry) {
            toastRetry.addEventListener('click', function () {
                hideProfilToast();
                if (formProfil) {
                    if (!navigator.onLine) {
                        showProfilToast('error');
                    } else {
                        formProfil.requestSubmit ? formProfil.requestSubmit() : formProfil.submit();
                    }
                }
            });
        }

        if (formProfil) {
            formProfil.addEventListener('submit', function (e) {
                if (!navigator.onLine) {
                    e.preventDefault();
                    showProfilToast('error', 'Terjadi gangguan koneksi. Periksa jaringan Anda lalu coba simpan lagi.');
                }
            });
        }

        @if(session('success'))
            showProfilToast('success', 'Perubahan informasi toko sudah tersimpan dan halaman publik sudah diperbarui.');
        @elseif(session('error'))
            showProfilToast('error', @json(session('error')));
        @elseif($errors->any())
            showProfilToast('error', @json($errors->first()));
        @endif
    });
</script>

</body>
</html>
