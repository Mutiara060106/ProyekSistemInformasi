<!DOCTYPE html>
<html lang="id">
<head><link rel="icon" type="image/png" href="{{ asset('images/Logo sinar sejahtera.png') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Listrik Sinar Sejahtera</title>

    <!-- Google Fonts: Inter & Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">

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

        button {
            font-family: 'Inter', sans-serif;
            border: none;
            cursor: pointer;
            background: none;
        }

        .layout-wrapper {
            display: flex;
            min-height: 100vh;
            background: #f4f5f7;
        }

        /* ==========================================================================
           SIDEBAR (NAVBAR KIRI MODERN - DARK THEME #14161b)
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

        .brand-name {
            font-family: 'Poppins', sans-serif;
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

        /* Warna Button Menu Ketika Diklik / Aktif Jadi Warna Biru */
        .nav-link-item.active {
            background: linear-gradient(135deg, #082653 0%, #0f3469 100%);
            font-weight: 700;
            color: #ffffff;
            box-shadow: 0 4px 14px rgba(8, 38, 83, 0.35);
        }

        .nav-link-item.active svg {
            stroke: #ffffff !important;
        }

        .nav-link-item:active {
            background: #0f3469 !important;
            color: #ffffff !important;
        }

        .nav-link-item:active svg {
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
           MAIN CONTENT CONTAINER
           ========================================================================== */
        .main-content {
            flex: 1;
            min-width: 0;
            box-sizing: border-box;
            padding: 28px 32px;
            display: flex;
            flex-direction: column;
            gap: 20px;
            overflow-y: auto;
        }

        /* ==========================================================================
           TOP HEADER BAR: JUDUL DASHBOARD & PROFIL OWNER (PERSIS REFERENSI)
           ========================================================================== */
        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .page-title-wrap h1 {
            font-family: 'Poppins', sans-serif;
            font-size: 26px;
            font-weight: 800;
            color: #14161b;
            margin: 0 0 4px 0;
            line-height: 1.2;
        }

        .page-title-wrap p {
            font-size: 14px;
            color: #5b616e;
            margin: 0;
        }

        .header-profile-wrap {
            display: flex;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
        }

        .btn-header-notif {
            position: relative;
            width: 44px;
            height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #e6e8ec;
            border-radius: 12px;
            background: #ffffff;
            color: #14161b;
            text-decoration: none;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.02);
            transition: all 0.15s ease;
        }

        .btn-header-notif:hover {
            background: #fff8f8;
            border-color: #ffd4d8;
        }

        .btn-header-notif:active {
            background: #eff5ff;
            border-color: #082653;
        }

        .notif-badge-dot {
            position: absolute;
            top: 9px;
            right: 9px;
            width: 10px;
            height: 10px;
            border: 2px solid #ffffff;
            border-radius: 50%;
            background: #991B1B;
        }

        .header-v-divider {
            width: 1px;
            height: 36px;
            background: #E2E8F0;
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

        /* STATUS TOKO PAREPARE (SESUAI GAMBAR 1) */
        .header-store-status {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 7px 10px 7px 18px;
            border: 1px solid #dfe6f1;
            border-radius: 999px;
            background: #f5f7fb;
            box-shadow: 0 1px 4px rgba(8, 38, 83, 0.03);
            transition: all .25s ease;
        }

        .header-store-status:hover {
            border-color: #cbd5e1;
            background: #ffffff;
            box-shadow: 0 4px 12px rgba(8, 38, 83, 0.06);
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
            flex-shrink: 0;
            background: rgb(47, 212, 122);
            box-shadow: rgb(47, 212, 122) 0px 0px 10px;
            transition: all .3s ease;
        }

        .status-indicator-dot.is-closed {
            background: #991B1B;
            box-shadow: #991B1B 0px 0px 10px;
        }

        .store-status-city {
            font-size: 13.5px;
            font-weight: 700;
            color: #082653;
            letter-spacing: 0.1px;
            white-space: nowrap;
        }

        .store-status-pill {
            padding: 5px 14px;
            border: 1.5px solid rgb(47, 191, 113);
            border-radius: 999px;
            background: rgba(47, 191, 113, 0.16);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.2px;
            color: #0f7a47;
            white-space: nowrap;
            transition: all .2s ease;
        }

        .store-status-pill.pill-closed {
            border: 1.5px solid rgba(153, 27, 27, 0.4);
            background: rgba(153, 27, 27, 0.1);
            color: #991B1B;
        }

        /* Hero Welcome Banner (Dengan Latar Foto Toko Sinar Sejahtera) */
        .welcome-hero-card {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: flex-start;
            padding: 24px 30px;
            border-radius: 16px;
            background:
                linear-gradient(90deg, rgba(255, 255, 255, 0.94) 0%, rgba(255, 255, 255, 0.85) 48%, rgba(255, 255, 255, 0.42) 78%, rgba(255, 255, 255, 0.25) 100%),
                url("{{ asset('images/bg-toko-login.jpg') }}") center 54% / cover no-repeat;
            box-shadow: 0 8px 26px rgba(8, 38, 83, 0.08);
            border: 1.5px solid #dce4ee;
        }

        .hero-text-content {
            position: relative;
            max-width: 880px;
            display: flex;
            flex-direction: column;
            gap: 8px;
            z-index: 1;
        }

        .hero-heading {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            font-size: 26px;
            font-weight: 800;
            letter-spacing: -0.4px;
            line-height: 1.25;
            color: #082653;
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .hero-heading span.hero-name {
            color: #991B1B;
        }

        .hero-wave-emoji {
            display: inline-block;
            font-size: 24px;
            line-height: 1;
        }

        .hero-desc {
            margin: 0;
            font-size: 14.5px;
            line-height: 1.65;
            color: #1e293b;
            font-weight: 500;
        }

        /* Grid Tengah: Ringkasan & Log Mutasi */
        .middle-dashboard-grid {
            display: flex;
            gap: 20px;
            align-items: stretch;
        }

        /* Kolom Kiri Grid Tengah (1.5fr) */
        .summary-column {
            flex: 1.5;
            min-width: 0;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .section-title-sm {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            font-size: 17px;
            font-weight: 700;
            color: #14161b;
        }

        .metrics-cards-row {
            display: flex;
            gap: 14px;
        }

        .metric-stat-card {
            flex: 1;
            box-sizing: border-box;
            padding: 18px 20px;
            display: flex;
            flex-direction: column;
            gap: 6px;
            border: 1px solid #e6e8ec;
            border-radius: 18px;
            background: #ffffff;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.02);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .metric-stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.05);
        }

        .metric-stat-card.alert-card {
            border-color: #ffd6d2;
            background: #fff1f0;
        }

        .metric-header-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .metric-card-label {
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1px;
            color: #4a505c;
        }

        .metric-icon-squircle {
            width: 38px;
            height: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
        }

        .metric-icon-squircle.green-sq { background: #e3f6ec; }
        .metric-icon-squircle.blue-sq { background: #e8eefc; }
        .metric-icon-squircle.orange-sq { background: #eff5ff; }
        .metric-icon-squircle.red-sq { background: #ffe3e0; }

        .metric-val-number {
            font-family: 'Poppins', sans-serif;
            font-size: 30px;
            font-weight: 800;
            line-height: 1.2;
            color: #14161b;
        }

        .metric-val-number.val-green { color: #0f7a47; }
        .metric-val-number.val-orange { color: #082653; }
        .metric-val-number.val-red { color: #c62828; }

        .metric-desc-text {
            font-size: 13px;
            color: #5b616e;
        }

        /* Menu Cepat Cards Sesuai Gambar 2 (Horizontal Row di Bawah Grafik) */
        .quick-actions-row {
            display: flex;
            gap: 14px;
        }

        .quick-action-btn-card {
            flex: 1;
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 16px 18px;
            border: 1px solid #e3e8f0;
            border-radius: 18px;
            background: #ffffff;
            transition: all 0.2s ease;
            box-shadow: 0 4px 14px rgba(8, 38, 83, 0.03);
            text-decoration: none;
        }

        .quick-action-btn-card:hover {
            border-color: #082653;
            background: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 8px 22px rgba(8, 38, 83, 0.12);
        }

        .quick-action-btn-card:active {
            transform: scale(0.98);
        }

        .quick-action-icon-box {
            width: 48px;
            height: 48px;
            flex: none;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            transition: transform 0.2s ease;
        }

        .quick-action-icon-box.blue-box {
            background: #e8f0fd;
            color: #082653;
        }

        .quick-action-icon-box.red-box {
            background: #ffe9ec;
            color: #7F1D1D;
        }

        .quick-action-btn-card:hover .quick-action-icon-box {
            transform: scale(1.08);
        }

        .quick-action-text-col {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .quick-action-title {
            font-size: 14.5px;
            font-weight: 700;
            color: #082653;
            line-height: 1.2;
        }

        .quick-action-desc {
            font-size: 12px;
            color: #5b6b82;
            line-height: 1.2;
        }

        /* Kolom Kanan: Log Mutasi Stok */
        .log-mutasi-column {
            flex: 1;
            min-width: 0;
            box-sizing: border-box;
            padding: 22px;
            display: flex;
            flex-direction: column;
            gap: 14px;
            border: 1px solid #e6e8ec;
            border-radius: 22px;
            background: #ffffff;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.02);
        }

        .log-header-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .badge-realtime {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
            border-radius: 20px;
            background: #e3f6ec;
            font-size: 12px;
            font-weight: 700;
            color: #0f7a47;
        }

        .pulse-realtime-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #1fae57;
            animation: pulse-green 2s infinite;
        }

        @keyframes pulse-green {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.4; transform: scale(0.85); }
        }

        .tab-mutasi-pill {
            padding: 7px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            border: 1px solid #d8e0ee;
            background: #ffffff;
            color: #3d4a73;
            transition: all 0.2s ease;
            user-select: none;
            display: inline-block;
        }

        .tab-mutasi-pill:hover:not(.active) {
            background: #f1f5f9;
            color: #082653;
        }

        .tab-mutasi-pill.active {
            background: #082653 !important;
            color: #ffffff !important;
            font-weight: 700;
            border-color: #082653 !important;
        }

        .link-lihat-semua {
            font-size: 12px;
            font-weight: 700;
            color: #082653;
            transition: color 0.2s ease;
            cursor: pointer;
        }

        .link-lihat-semua:hover {
            color: #0f3469;
            text-decoration: underline;
        }

        #mutasiListContainer {
            scrollbar-width: none;
            -ms-overflow-style: none;
        }

        #mutasiListContainer::-webkit-scrollbar {
            display: none;
            width: 0;
            height: 0;
        }

        .mutasi-empty-dashed-box {
            border: 1.5px dashed #cbd5e1;
            border-radius: 16px;
            padding: 48px 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            gap: 14px;
            background: #ffffff;
            margin: 4px 0;
            flex: 1;
            min-height: 400px;
        }

        .empty-icon-box {
            width: 56px;
            height: 56px;
            border-radius: 16px;
            background: #edf4fe;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #082653;
        }

        .empty-title {
            font-family: 'Poppins', sans-serif;
            font-size: 16px;
            font-weight: 700;
            color: #082653;
        }

        .empty-desc {
            font-size: 13px;
            color: #5b6b82;
            max-width: 290px;
            line-height: 1.55;
            margin: 0 auto;
        }

        .btn-empty-input {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 22px;
            border-radius: 12px;
            background: #082653;
            color: #ffffff;
            font-size: 13px;
            font-weight: 700;
            box-shadow: 0 4px 14px rgba(8, 38, 83, 0.3);
            transition: all 0.2s ease;
            margin-top: 4px;
        }

        .btn-empty-input:hover {
            background: #0f3469;
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(8, 38, 83, 0.4);
        }

        .btn-empty-input:active {
            transform: scale(0.98);
        }

        .mutation-item-card {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            padding: 14px 16px;
            border: 1px solid #e6e8ec;
            border-radius: 16px;
            background: #ffffff;
            transition: transform 0.2s ease;
        }

        .mutation-item-card:hover {
            transform: translateX(2px);
        }

        .mutation-item-card.alert-item {
            border-color: #ffd6d2;
            background: #fff1f0;
        }

        .mutation-icon-circle {
            width: 40px;
            height: 40px;
            flex: none;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
        }

        .mutation-icon-circle.red-circle { background: #ffd6d2; }
        .mutation-icon-circle.green-circle { background: #d7f0e1; }
        .mutation-icon-circle.orange-circle { background: #eff5ff; }

        .mutation-info-col {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .mutation-product-title {
            font-size: 14px;
            font-weight: 700;
            color: #14161b;
            word-break: break-word;
        }

        .mutation-note-text {
            font-size: 12px;
            color: #5b616e;
        }

        .mutation-status-tag {
            font-size: 12px;
            font-weight: 700;
            color: #5b616e;
        }

        .mutation-status-tag.tag-danger {
            color: #c62828;
        }

        .mutation-badge-col {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 2px;
            flex-shrink: 0;
        }

        .mutation-qty-badge {
            font-size: 15px;
            font-weight: 800;
        }

        .mutation-qty-badge.qty-red { color: #c62828; }
        .mutation-qty-badge.qty-green { color: #0f7a47; }
        .mutation-qty-badge.qty-orange { color: #082653; }

        .mutation-time-text {
            font-size: 12px;
            color: #5b616e;
        }

        .reorder-supplier-box {
            margin-top: auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 14px 16px;
            border-radius: 16px;
            background: #f4f5f7;
        }

        .reorder-text {
            font-size: 14px;
            font-weight: 600;
            color: #14161b;
        }

        .btn-send-po {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 20px;
            border-radius: 12px;
            background: linear-gradient(135deg, #B91C1C, #991B1B);
            font-size: 13px;
            font-weight: 700;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(153, 27, 27, 0.35);
            transition: all 0.2s ease;
        }

        .btn-send-po:hover {
            background: linear-gradient(135deg, #B91C1C, #7F1D1D);
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(153, 27, 27, 0.45);
        }

        .btn-send-po:active {
            background: linear-gradient(135deg, #082653, #082653);
            transform: scale(0.98);
            box-shadow: 0 2px 8px rgba(8, 38, 83, 0.45);
        }

        /* ==========================================================================
           GRAFIK OMZET PENJUALAN CARD (BAWAH)
           ========================================================================== */
        .chart-section-card {
            box-sizing: border-box;
            padding: 22px 26px;
            display: flex;
            flex-direction: column;
            gap: 14px;
            border: 1px solid #e6e8ec;
            border-radius: 22px;
            background: #ffffff;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.02);
        }

        .chart-header-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .chart-title-group {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .chart-title-group h2 {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            font-size: 17px;
            font-weight: 700;
            color: #14161b;
        }

        .chart-title-group span {
            font-size: 13px;
            color: #5b616e;
        }

        .chart-controls-group {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .badge-sample-data {
            padding: 5px 12px;
            border-radius: 20px;
            background: #ffe9ec;
            font-size: 12px;
            font-weight: 700;
            color: #8c1226;
        }

        .chart-tabs-pill {
            display: flex;
            gap: 4px;
            padding: 4px;
            border-radius: 13px;
            background: #f4f5f7;
        }

        .chart-tab-btn {
            padding: 8px 16px;
            border: 0;
            border-radius: 10px;
            background: transparent;
            font-family: 'Inter', sans-serif;
            font-size: 13px;
            font-weight: 600;
            color: #3d4350;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .chart-tab-btn:hover:not(.active) {
            color: #082653;
            background: rgba(0, 0, 0, 0.04);
        }

        .chart-tab-btn.active,
        .chart-tab-btn:active {
            background: #082653 !important;
            font-weight: 700;
            color: #ffffff !important;
        }

        .chart-svg-container {
            width: 100%;
            height: auto;
            overflow: hidden;
        }

        /* ==========================================================================
           RESPONSIVE DESIGN (TABLET & MOBILE)
           ========================================================================== */
        @media (min-width: 1025px) and (max-width: 1280px) {
            .page-header,
            .top-profile-bar {
                flex-wrap: wrap;
                gap: 14px;
            }
            .metrics-cards-row,
            .quick-actions-row {
                gap: 12px;
                min-width: 0;
            }
        }

        @media (max-width: 1100px) {
            .middle-dashboard-grid {
                flex-direction: column;
            }

            .summary-column, .log-mutasi-column {
                flex: none;
                width: 100%;
            }
        }

        @media (max-width: 1024px) {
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

            .page-header,
            .top-profile-bar {
                flex-direction: column;
                align-items: stretch;
                gap: 12px;
            }

            .header-profile-wrap {
                width: 100%;
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                justify-content: space-between;
                gap: 10px;
                background: #ffffff;
                border: 1px solid #E2E8F0;
                border-radius: 18px;
                padding: 10px 12px;
                box-sizing: border-box;
                box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
            }

            .header-store-status {
                order: -2;
                flex: 1 1 100%;
                width: 100%;
                justify-content: space-between;
                box-sizing: border-box;
                padding: 8px 12px;
                background: #f8fafc;
                border-radius: 12px;
                box-shadow: none;
            }

            .header-v-divider {
                display: none !important;
            }

            .owner-pill {
                order: -1;
                margin-left: 0 !important;
                flex-direction: row-reverse;
                gap: 10px;
            }

            .owner-pill .owner-info {
                align-items: flex-start;
            }

            .owner-pill .owner-avatar,
            .btn-header-notif {
                width: 40px;
                height: 40px;
                font-size: 14px;
            }

            .welcome-hero-card {
                flex-direction: column;
                align-items: flex-start;
                gap: 16px;
                padding: 20px;
            }

            .hero-store-svg {
                align-self: center;
            }

            .metrics-cards-row, .quick-actions-row {
                flex-direction: column;
                gap: 10px;
            }

            .chart-header-row {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }

            .chart-tabs-pill {
                flex-wrap: wrap;
                width: 100%;
            }

            .chart-svg-container {
                width: 100%;
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }

            .chart-svg-container svg {
                min-width: 520px;
            }
        }

        @media (min-width: 768px) and (max-width: 1024px) {
            .header-profile-wrap {
                flex-wrap: nowrap;
            }
            .header-store-status {
                order: 0;
                flex: 0 1 auto;
                width: auto;
            }
            .owner-pill {
                order: 0;
                flex-direction: row;
                margin-left: auto !important;
            }
            .owner-pill .owner-info {
                align-items: flex-end;
            }
            .welcome-hero-card {
                flex-direction: row;
                align-items: center;
                justify-content: space-between;
                padding: 24px 26px;
            }
            .metrics-cards-row,
            .quick-actions-row {
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 12px;
            }
        }

        @media (max-width: 600px) {
            .main-content {
                padding: 16px 14px calc(90px + env(safe-area-inset-bottom, 0px)) !important;
                gap: 16px !important;
            }
            .page-title-wrap h1 {
                font-size: 22px;
            }
            .page-title-wrap p {
                font-size: 13px;
            }
            .hero-heading {
                font-size: 20px;
            }
            .hero-desc {
                font-size: 13.5px;
            }
            .store-status-city {
                font-size: 12.5px;
            }
            .store-status-pill {
                font-size: 11.5px;
                padding: 4px 10px;
            }
            .metric-value {
                font-size: 22px;
            }
            .chart-tabs-pill {
                display: grid;
                grid-template-columns: repeat(3, 1fr);
                width: 100%;
                box-sizing: border-box;
            }
            .chart-tab-btn {
                text-align: center;
                padding: 8px 6px;
                font-size: 12.5px;
            }
            .log-header-row {
                flex-wrap: wrap;
                gap: 8px;
            }
            .reorder-supplier-box {
                flex-wrap: wrap;
                gap: 10px;
            }
            .btn-send-po {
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
         SIDEBAR UTAMA (DARK THEME SESUAI MOCKUP DESAIN)
         ========================================================================== -->
    <aside class="sidebar">

        <!-- Header Brand Sinar Sejahtera (Sesuai Gambar 2) -->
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

        <!-- Navigasi Sidebar -->
        <nav class="sidebar-nav-list">
            <!-- 1. Dashboard (Aktif) -->
            <a href="{{ route('dashboard') }}" class="nav-link-item active">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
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

            <!-- 3. Data Barang -->
            <a href="{{ route('produk.index') }}" class="nav-link-item">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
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
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#991B1B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"></path>
                    </svg>
                    Logout
                </button>
            </form>
        </div>

    </aside>

    <!-- ==========================================================================
         KONTEN UTAMA DASHBOARD OWNER
         ========================================================================== -->
    @php
        $store = \App\Http\Controllers\ProfilTokoController::getProfile();
        $nowWita = \Carbon\Carbon::now('Asia/Makassar');
        $isSunday = $nowWita->isSunday();
        $currentDecHour = $nowWita->hour + ($nowWita->minute / 60);

        $rawBuka = str_replace([':', ' '], '.', $store['buka'] ?? '08.00');
        $rawTutup = str_replace([':', ' '], '.', $store['tutup'] ?? '22.00');
        $bukaDec = floatval($rawBuka) > 0 ? floatval($rawBuka) : 8.0;
        $tutupDec = floatval($rawTutup) > 0 ? floatval($rawTutup) : 22.0;

        $isStoreOpen = (!$isSunday && $currentDecHour >= $bukaDec && $currentDecHour < $tutupDec);
        $jamOpText = ($store['buka'] ?? '08.00') . ' - ' . ($store['tutup'] ?? '22.00');
    @endphp
    <main class="main-content">

        <!-- Top Header Bar: Judul Halaman & Profil Owner -->
        <header class="page-header">
            <div class="page-title-wrap">
                <h1>Dashboard</h1>
                <p>Pantau aktivitas penjualan dan stok barang toko</p>
            </div>

            <div class="header-profile-wrap">
                <!-- Status Toko Parepare (Sesuai Gambar 1: Pill Badge) -->
                <div class="header-store-status" id="headerStoreStatus" title="Status Operasional {{ $store['nama'] ?? 'Toko Listrik Sinar Sejahtera' }} ({{ $jamOpText }} WITA)">
                    <div class="store-status-left">
                        <span class="status-indicator-dot {{ $isStoreOpen ? 'is-open' : 'is-closed' }}" id="statusDot"></span>
                        <span class="store-status-city">Toko Parepare:</span>
                    </div>
                    <span class="store-status-pill {{ $isStoreOpen ? 'pill-open' : 'pill-closed' }}" id="statusPill">
                        {{ $isStoreOpen ? 'Buka (' . $jamOpText . ')' : ($isSunday ? 'Tutup (Buka Senin)' : 'Tutup (Buka ' . $jamOpText . ')') }}
                    </span>
                </div>

                <!-- Tombol Notifikasi Bell -->
                <a href="{{ route('moderasi-ulasan') }}" class="btn-header-notif owner-notif-btn" aria-label="Notifikasi ulasan" title="Ulasan Baru">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#14161b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"></path>
                        <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                    </svg>
                    <span class="notif-badge-dot owner-notif-dot"></span>
                </a>

                <!-- Divider Vertikal -->
                <div class="header-v-divider"></div>

                <!-- Profil Owner -->
                <div class="owner-pill">
                    <div class="owner-info">
                        <span class="owner-name">Hubaib Shiddiq</span>
                        <span class="owner-tag">OWNER</span>
                    </div>
                    <div class="owner-avatar">
                        HS
                    </div>
                </div>
            </div>
        </header>

        <!-- Banner Selamat Datang Hero -->
        <section class="welcome-hero-card">
            <div class="hero-text-content">
                <h1 class="hero-heading">Halo, <span class="hero-name">Hubaib Shiddiq!</span> <span class="hero-wave-emoji" aria-hidden="true">👋</span></h1>
                <p class="hero-desc">
                    Selamat datang di {{ $store['nama'] ?? 'Toko Listrik Sinar Sejahtera' }}.<br>
                    Kelola aktivitas bisnis dengan lebih mudah lewat satu sistem. Pantau transaksi penjualan, persediaan barang, dan laporan operasional toko dalam satu tempat.
                </p>
            </div>
        </section>

        <!-- Grid Bagian Tengah: Ringkasan Penjualan & Log Mutasi -->
        <div class="middle-dashboard-grid">

            <!-- Kolom Kiri: Ringkasan & Menu Cepat -->
            <div class="summary-column">
                <h2 class="section-title-sm">Ringkasan penjualan dan persediaan</h2>

                <!-- Kartu Statistik 2x2 Baris 1 -->
                <div class="metrics-cards-row">
                    <!-- 1. Omzet Bulan Ini -->
                    <div class="metric-stat-card">
                        <div class="metric-header-row">
                            <span class="metric-card-label">OMZET BULAN INI</span>
                            <div class="metric-icon-squircle green-sq">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#0f7a47" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M3 7a2 2 0 0 1 2-2h13v4"></path>
                                    <path d="M3 7v11a2 2 0 0 0 2 2h15V9H5a2 2 0 0 1-2-2z"></path>
                                    <circle cx="16.500" cy="14.500" r="1.200"></circle>
                                </svg>
                            </div>
                        </div>
                        <span class="metric-val-number val-green">Rp {{ number_format($omzetBulanIni ?? 0, 0, ',', '.') }}</span>
                        <span class="metric-desc-text">Total penjualan bulan ini</span>
                    </div>

                    <!-- 2. Penjualan Hari Ini -->
                    <div class="metric-stat-card">
                        <div class="metric-header-row">
                            <span class="metric-card-label">PENJUALAN HARI INI</span>
                            <div class="metric-icon-squircle blue-sq">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#2a4fa8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M6 3h12v18l-3-2-3 2-3-2-3 2z"></path>
                                    <path d="M9 8h6M9 12h6"></path>
                                </svg>
                            </div>
                        </div>
                        <span class="metric-val-number">{{ $penjualanHariIni ?? 0 }}</span>
                        <span class="metric-desc-text">Transaksi hari ini</span>
                    </div>
                </div>

                <!-- Kartu Statistik 2x2 Baris 2 -->
                <div class="metrics-cards-row">
                    <!-- 3. Jumlah Produk -->
                    <div class="metric-stat-card">
                        <div class="metric-header-row">
                            <span class="metric-card-label">JUMLAH PRODUK</span>
                            <div class="metric-icon-squircle orange-sq">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#082653" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M21 8 12 3 3 8v8l9 5 9-5z"></path>
                                    <path d="m3 8 9 5 9-5M12 13v8"></path>
                                </svg>
                            </div>
                        </div>
                        <span class="metric-val-number val-orange">{{ $totalProduk ?? 0 }}</span>
                        <span class="metric-desc-text">Jenis produk terdaftar</span>
                    </div>

                    <!-- 4. Peringatan Stok (Red Card) -->
                    <div class="metric-stat-card alert-card">
                        <div class="metric-header-row">
                            <span class="metric-card-label">PERINGATAN STOK</span>
                            <div class="metric-icon-squircle red-sq">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#c62828" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M12 3 2 20h20z"></path>
                                    <path d="M12 10v4M12 17.500v.1"></path>
                                </svg>
                            </div>
                        </div>
                        <span class="metric-val-number val-red">{{ $produkStokKritis ?? 0 }} SKU</span>
                        <span class="metric-desc-text">Produk perlu diperiksa</span>
                    </div>
                </div>

                
                <!-- Grafik Omzet Penjualan (Dipindahkan ke Kolom Kiri di Atas Menu Cepat Sesuai Gambar 2) -->
                <!-- ======================================================================
             BAGIAN BAWAH: GRAFIK OMZET PENJUALAN
             ====================================================================== -->
        <section class="chart-section-card">
            <div class="chart-header-row">
                <div class="chart-title-group">
                    <h2>Grafik omzet penjualan</h2>
                    <span id="chartSubtitle">Omzet per bulan, 12 bulan terakhir</span>
                </div>

                <div class="chart-controls-group">
                    <span class="badge-sample-data" style="{{ ($omzetBulanIni ?? 0) > 0 ? 'background: #e3f6ec; color: #0f7a47;' : '' }}">
                        {{ ($omzetBulanIni ?? 0) > 0 ? 'Real-time' : 'Data contoh' }}
                    </span>

                    <div class="chart-tabs-pill">
                        <button type="button" class="chart-tab-btn" onclick="switchChartTab(this, '7d')">7 Hari</button>
                        <button type="button" class="chart-tab-btn" onclick="switchChartTab(this, '30d')">30 Hari</button>
                        <button type="button" class="chart-tab-btn active" onclick="switchChartTab(this, '12m')">12 Bulan</button>
                    </div>
                </div>
            </div>

            <!-- SVG Grafik Area Interaktif Garis Berpendar Biru Royal -> Ungu -> Merah Sesuai Gambar 2 -->
            <div class="chart-svg-container">
                <svg id="dashboardOmzetSvg" viewBox="0 0 1000 256" width="100%" role="img" aria-label="Grafik garis omzet penjualan 12 bulan terakhir">
                    <defs>
                        <!-- 1. Gradient Area Fill Hijau (Saat Grafik Naik) -->
                        <linearGradient id="omzetAreaGreen" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#16a34a" stop-opacity="0.26"></stop>
                            <stop offset="75%" stop-color="#16a34a" stop-opacity="0.08"></stop>
                            <stop offset="100%" stop-color="#16a34a" stop-opacity="0"></stop>
                        </linearGradient>

                        <!-- 2. Gradient Area Fill Merah (Saat Grafik Turun) -->
                        <linearGradient id="omzetAreaRed" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#dc2626" stop-opacity="0.24"></stop>
                            <stop offset="75%" stop-color="#dc2626" stop-opacity="0.07"></stop>
                            <stop offset="100%" stop-color="#dc2626" stop-opacity="0"></stop>
                        </linearGradient>

                        <!-- 3. Filter Efek Bayangan Lembut untuk Garis -->
                        <filter id="omzetLineGlow" x="-20%" y="-30%" width="140%" height="160%">
                            <feDropShadow dx="0" dy="3" stdDeviation="3.5" flood-color="#0f172a" flood-opacity="0.14"/>
                        </filter>
                    </defs>

                    <!-- Garis Grid Horizontal & Label Sumbu Y -->
                    <g id="chartGridY">
                        <line x1="70" y1="220" x2="960" y2="220" stroke="#e6e8ec" stroke-width="1"></line>
                        <text x="58" y="224" text-anchor="end" font-family="'Inter', sans-serif" font-size="12" fill="#5b616e">Rp 0</text>

                        <line x1="70" y1="170" x2="960" y2="170" stroke="#e6e8ec" stroke-width="1"></line>
                        <text x="58" y="174" text-anchor="end" font-family="'Inter', sans-serif" font-size="12" fill="#5b616e">Rp 5 jt</text>

                        <line x1="70" y1="120" x2="960" y2="120" stroke="#e6e8ec" stroke-width="1"></line>
                        <text x="58" y="124" text-anchor="end" font-family="'Inter', sans-serif" font-size="12" fill="#5b616e">Rp 10 jt</text>

                        <line x1="70" y1="70" x2="960" y2="70" stroke="#e6e8ec" stroke-width="1"></line>
                        <text x="58" y="74" text-anchor="end" font-family="'Inter', sans-serif" font-size="12" fill="#5b616e">Rp 15 jt</text>

                        <line x1="70" y1="20" x2="960" y2="20" stroke="#e6e8ec" stroke-width="1"></line>
                        <text x="58" y="24" text-anchor="end" font-family="'Inter', sans-serif" font-size="12" fill="#5b616e">Rp 20 jt</text>
                    </g>

                    <!-- Area Fill Per Segmen (Hijau saat Naik, Merah saat Turun) -->
                    <g id="chartAreaSegments"></g>

                    <!-- Garis Utama Per Segmen (Hijau saat Naik, Merah saat Turun) -->
                    <g id="chartLineSegments" filter="url(#omzetLineGlow)"></g>

                    <!-- Dynamic Group untuk Circles Titik Data (Hijau saat Naik, Merah saat Turun) -->
                    <g id="chartPointsGroup"></g>

                    <!-- Indikator Sorotan Titik Terakhir (Hijau jika Naik, Merah jika Turun) -->
                    <g id="chartHighlightGroup">
                        <line id="chartIndicatorLine" x1="960.0" y1="45.0" x2="960.0" y2="220" stroke="#16a34a" stroke-width="1.8" stroke-dasharray="4 4"></line>
                        <circle id="chartPulseCircle" cx="960.0" cy="45.0" r="10" fill="#16a34a" fill-opacity="0.22"></circle>
                        <circle id="chartIndicatorPoint" cx="960.0" cy="45.0" r="6" fill="#16a34a" stroke="#ffffff" stroke-width="2.5"></circle>
                        <rect id="chartBadgeRect" x="870.0" y="-1.0" width="124" height="34" rx="10" fill="#15803d"></rect>
                        <text id="chartBadgeText" x="932.0" y="21.0" text-anchor="middle" font-family="'Inter', sans-serif" font-size="13" font-weight="700" fill="#ffffff">{{ now()->locale('id')->isoFormat('MMM') }}: Rp {{ ($omzetBulanIni ?? 0) >= 1000000 ? number_format(($omzetBulanIni ?? 0)/1000000, 1, ',', '.') . ' jt' : number_format($omzetBulanIni ?? 0, 0, ',', '.') }}</text>
                    </g>

                    <!-- Label Bulan Sumbu X -->
                    <g id="chartLabelsX">
                        <text x="70.0" y="244" text-anchor="middle" font-family="'Inter', sans-serif" font-size="12" fill="#5b616e">Des</text>
                        <text x="150.9" y="244" text-anchor="middle" font-family="'Inter', sans-serif" font-size="12" fill="#5b616e">Jan</text>
                        <text x="231.8" y="244" text-anchor="middle" font-family="'Inter', sans-serif" font-size="12" fill="#5b616e">Feb</text>
                        <text x="312.7" y="244" text-anchor="middle" font-family="'Inter', sans-serif" font-size="12" fill="#5b616e">Mar</text>
                        <text x="393.6" y="244" text-anchor="middle" font-family="'Inter', sans-serif" font-size="12" fill="#5b616e">Apr</text>
                        <text x="474.5" y="244" text-anchor="middle" font-family="'Inter', sans-serif" font-size="12" fill="#5b616e">Mei</text>
                        <text x="555.5" y="244" text-anchor="middle" font-family="'Inter', sans-serif" font-size="12" fill="#5b616e">Jun</text>
                        <text x="636.4" y="244" text-anchor="middle" font-family="'Inter', sans-serif" font-size="12" fill="#5b616e">Jul</text>
                        <text x="717.3" y="244" text-anchor="middle" font-family="'Inter', sans-serif" font-size="12" fill="#5b616e">Agu</text>
                        <text x="798.2" y="244" text-anchor="middle" font-family="'Inter', sans-serif" font-size="12" fill="#5b616e">Sep</text>
                        <text x="879.1" y="244" text-anchor="middle" font-family="'Inter', sans-serif" font-size="12" fill="#5b616e">Okt</text>
                        <text x="960.0" y="244" text-anchor="middle" font-family="'Inter', sans-serif" font-size="12" fill="#5b616e">Nov</text>
                    </g>
                </svg>
            </div>
        </section>

                <!-- Menu Cepat (3 Cards Sejajar Sesuai Gambar 2) -->
                <div class="quick-actions-row">
                    <!-- 1. Tambah Produk -->
                    <a href="{{ route('produk.index') }}" class="quick-action-btn-card">
                        <div class="quick-action-icon-box blue-box">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#082653" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 5v14M5 12h14"></path>
                            </svg>
                        </div>
                        <div class="quick-action-text-col">
                            <span class="quick-action-title">Tambah Produk</span>
                            <span class="quick-action-desc">Daftarkan produk baru</span>
                        </div>
                    </a>

                    <!-- 2. Barang Masuk -->
                    <a href="{{ route('barang-masuk.create') }}" class="quick-action-btn-card">
                        <div class="quick-action-icon-box red-box">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#991B1B" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 3v12M7 10l5 5 5-5"></path>
                                <path d="M4 17v3h16v-3"></path>
                            </svg>
                        </div>
                        <div class="quick-action-text-col">
                            <span class="quick-action-title">Barang Masuk</span>
                            <span class="quick-action-desc">Input barang supplier</span>
                        </div>
                    </a>

                    <!-- 3. Penjualan -->
                    <a href="{{ route('penjualan.index') }}" class="quick-action-btn-card">
                        <div class="quick-action-icon-box blue-box">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#082653" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="9" cy="20" r="1.500"></circle>
                                <circle cx="18" cy="20" r="1.500"></circle>
                                <path d="M2 3h3l2.500 12h11L21 7H6"></path>
                            </svg>
                        </div>
                        <div class="quick-action-text-col">
                            <span class="quick-action-title">Penjualan</span>
                            <span class="quick-action-desc">Lihat transaksi toko</span>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Kolom Kanan: Log Mutasi Stok Terkini -->
            <section class="log-mutasi-column">
                <div class="log-header-row">
                    <div style="display: flex; flex-direction: column; gap: 2px;">
                        <h2 class="section-title-sm" style="margin: 0; color: #082653;">Riwayat Stok Terbaru</h2>
                        <span style="font-size: 12px; color: #5b6b82;">
                            @if(isset($mutasi) && count($mutasi) > 0)
                                {{ count($mutasi) }} catatan mutasi terbaru
                            @else
                                Catatan mutasi barang real-time
                            @endif
                        </span>
                    </div>
                    <span class="badge-realtime">
                        <span class="pulse-realtime-dot"></span>
                        Real-time
                    </span>
                </div>

                <!-- Filter Tabs: Semua, Masuk, Terjual & Link Lihat Semua -->
                <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
                    <div style="display: flex; gap: 6px;">
                        <button type="button" class="tab-mutasi-pill active" onclick="switchMutasiTab(this, 'semua')">
                            Semua @if(isset($mutasi) && count($mutasi) > 0) ({{ count($mutasi) }}) @endif
                        </button>
                        <button type="button" class="tab-mutasi-pill" onclick="switchMutasiTab(this, 'masuk')">
                            Masuk @if(isset($totalMasuk) && $totalMasuk > 0) ({{ $totalMasuk }}) @endif
                        </button>
                        <button type="button" class="tab-mutasi-pill" onclick="switchMutasiTab(this, 'terjual')">
                            Terjual @if(isset($totalTerjual) && $totalTerjual > 0) ({{ $totalTerjual }}) @endif
                        </button>
                    </div>
                    <a href="{{ route('laporan.index') }}" class="link-lihat-semua">Lihat semua</a>
                </div>

                <!-- Container List Mutasi Riil -->
                <div id="mutasiListContainer" style="display: flex; flex-direction: column; gap: 8px; max-height: 440px; overflow-y: auto; padding-right: 4px;">
                    @if(isset($mutasi) && count($mutasi) > 0)
                        @foreach($mutasi as $item)
                            @php
                                $ketParts = array_map('trim', explode('•', (string)($item['keterangan'] ?? ''), 2));
                                $ketBaris1 = $ketParts[0] ?? '';
                                $ketBaris2 = $ketParts[1] ?? '';
                            @endphp
                            @if($item['type'] === 'masuk')
                                <!-- Kartu Barang Masuk (Hijau) -->
                                <div class="mutasi-log-item" data-type="masuk" style="display: flex; align-items: center; gap: 12px; padding: 10px 14px; border: 1px solid #d1fae5; border-radius: 14px; background: #f0fdf4; transition: transform 0.2s ease;">
                                    <div style="width: 38px; height: 38px; flex: none; display: flex; align-items: center; justify-content: center; border-radius: 50%; background: #d7f0e1;">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#0f7a47" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M7 7l10 10M17 9v8H9"></path>
                                        </svg>
                                    </div>
                                    <div style="flex: 1; min-width: 0; display: flex; flex-direction: column; gap: 2px;">
                                        <span style="overflow: hidden; white-space: nowrap; text-overflow: ellipsis; font-size: 13.5px; font-weight: 700; color: #082653;" title="{{ $item['judul'] }}">{{ $item['judul'] }}</span>
                                        <span style="overflow: hidden; white-space: nowrap; text-overflow: ellipsis; font-size: 11.5px; color: #5b6b82;" title="{{ $ketBaris1 }}">{{ $ketBaris1 }}</span>
                                        @if($ketBaris2 !== '')
                                            <span style="font-size: 11.5px; font-weight: 700; color: #0f7a47;">{{ $ketBaris2 }}</span>
                                        @endif
                                    </div>
                                    <div style="flex: none; display: flex; flex-direction: column; align-items: flex-end; gap: 1px;">
                                        <span style="font-size: 14px; font-weight: 800; color: #0f7a47;">+{{ $item['jumlah'] }} {{ $item['satuan'] }}</span>
                                        <span style="font-size: 11px; color: #5b6b82;">{{ $item['waktu'] }}</span>
                                    </div>
                                </div>
                            @else
                                <!-- Kartu Penjualan (Merah) -->
                                <div class="mutasi-log-item" data-type="terjual" style="display: flex; align-items: center; gap: 12px; padding: 10px 14px; border: 1px solid #ffd3d9; border-radius: 14px; background: #fff6f7; transition: transform 0.2s ease;">
                                    <div style="width: 38px; height: 38px; flex: none; display: flex; align-items: center; justify-content: center; border-radius: 50%; background: #ffd3d9;">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#7F1D1D" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M7 17 17 7M9 7h8v8"></path>
                                        </svg>
                                    </div>
                                    <div style="flex: 1; min-width: 0; display: flex; flex-direction: column; gap: 2px;">
                                        <span style="overflow: hidden; white-space: nowrap; text-overflow: ellipsis; font-size: 13.5px; font-weight: 700; color: #082653;" title="{{ $item['judul'] }}">{{ $item['judul'] }}</span>
                                        <span style="overflow: hidden; white-space: nowrap; text-overflow: ellipsis; font-size: 11.5px; color: #5b6b82;" title="{{ $ketBaris1 }}">{{ $ketBaris1 }}</span>
                                        @if($ketBaris2 !== '')
                                            <span style="font-size: 11.5px; font-weight: 700; color: #7F1D1D;">{{ $ketBaris2 }}</span>
                                        @endif
                                    </div>
                                    <div style="flex: none; display: flex; flex-direction: column; align-items: flex-end; gap: 1px;">
                                        <span style="font-size: 14px; font-weight: 800; color: #7F1D1D;">-{{ $item['jumlah'] }} {{ $item['satuan'] }}</span>
                                        <span style="font-size: 11px; color: #5b6b82;">{{ $item['waktu'] }}</span>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    @endif
                </div>

                <!-- Box Kosong Border Putus-Putus (Tampil Jika Tidak Ada Data) -->
                <div class="mutasi-empty-dashed-box" id="emptyMutasiBox" style="{{ isset($mutasi) && count($mutasi) > 0 ? 'display: none;' : 'display: flex;' }}">
                    <div class="empty-icon-box">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#082653" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 8 12 3 3 8v8l9 5 9-5z"></path>
                            <path d="m3 8 9 5 9-5M12 13v8"></path>
                        </svg>
                    </div>

                    <div style="display: flex; flex-direction: column; gap: 4px; text-align: center;">
                        <span class="empty-title" id="emptyMutasiTitle">Belum Ada Riwayat Mutasi Stok</span>
                        <span class="empty-desc" id="emptyMutasiDesc">
                            Data mutasi stok akan otomatis tercatat secara real-time di sini saat Anda memasukkan data barang masuk atau penjualan baru.
                        </span>
                    </div>

                    <a href="{{ route('barang-masuk.create') }}" class="btn-empty-input" id="emptyMutasiBtn">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="12" y1="5" x2="12" y2="19"></line>
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                        Input Barang Masuk
                    </a>
                </div>

                <!-- Reorder Box Bawah -->
                <!-- Reorder Box Bawah (Langsung Hubungkan ke WhatsApp Supplier) -->
                @php
                    $waPoNumber = preg_replace('/\D+/', '', (string) ($store['wa_clean'] ?? $store['wa'] ?? '6285141366673'));
                    if (str_starts_with($waPoNumber, '0')) {
                        $waPoNumber = '62' . substr($waPoNumber, 1);
                    }
                    $lowStockList = \App\Models\Produk::whereColumn('stok', '<=', 'stok_minimum')
                        ->orderBy('stok', 'asc')
                        ->limit(5)
                        ->get(['nama_produk', 'stok', 'satuan']);
                    $poMessage = 'Halo Supplier, kami dari ' . ($store['nama'] ?? 'Toko Listrik Sinar Sejahtera') . ' ingin mengirimkan Purchase Order (PO) pemesanan ulang barang.';
                    if ($lowStockList->count() > 0) {
                        $poMessage .= "\n\nDaftar barang stok menipis:";
                        foreach ($lowStockList as $idx => $ls) {
                            $poMessage .= "\n" . ($idx + 1) . '. ' . $ls->nama_produk . ' (sisa stok: ' . $ls->stok . ' ' . ($ls->satuan ?? 'Pcs') . ')';
                        }
                    }
                    $poMessage .= "\n\nMohon info ketersediaan dan harga terbarunya. Terima kasih.";
                @endphp
                <div class="reorder-supplier-box">
                    <span class="reorder-text">Pesan ulang barang ke supplier?</span>
                    <a href="https://wa.me/{{ $waPoNumber }}?text={{ urlencode($poMessage) }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="btn-send-po"
                       style="white-space: nowrap;">
                        Kirim PO
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M22 2 11 13M22 2l-7 20-4-9-9-4z"></path>
                        </svg>
                    </a>
                </div>
            </section>

        </div>

    </main>

</div>

<script>
    // Tab filter interaktif untuk Log Mutasi Stok (Semua, Masuk, Terjual)
    function switchMutasiTab(el, type) {
        document.querySelectorAll('.tab-mutasi-pill').forEach(btn => btn.classList.remove('active'));
        el.classList.add('active');

        const items = document.querySelectorAll('.mutasi-log-item');
        const emptyBox = document.getElementById('emptyMutasiBox');
        let visibleCount = 0;

        items.forEach(item => {
            const itemType = item.getAttribute('data-type');
            if (type === 'semua' || itemType === type) {
                item.style.display = 'flex';
                visibleCount++;
            } else {
                item.style.display = 'none';
            }
        });

        if (emptyBox) {
            if (visibleCount === 0) {
                emptyBox.style.display = 'flex';
                const titleEl = document.getElementById('emptyMutasiTitle');
                const descEl = document.getElementById('emptyMutasiDesc');
                const actionBtn = document.getElementById('emptyMutasiBtn');

                if (type === 'masuk') {
                    if (titleEl) titleEl.textContent = 'Belum Ada Barang Masuk';
                    if (descEl) descEl.textContent = 'Belum ada riwayat stok barang masuk yang tercatat dari supplier.';
                    if (actionBtn) {
                        actionBtn.href = "{{ route('barang-masuk.create') }}";
                        actionBtn.innerHTML = `
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="12" y1="5" x2="12" y2="19"></line>
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                            </svg>
                            Input Barang Masuk
                        `;
                    }
                } else if (type === 'terjual') {
                    if (titleEl) titleEl.textContent = 'Belum Ada Transaksi Terjual';
                    if (descEl) descEl.textContent = 'Belum ada riwayat transaksi penjualan produk yang tercatat di kasir.';
                    if (actionBtn) {
                        actionBtn.href = "{{ route('penjualan.index') }}";
                        actionBtn.innerHTML = `
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="9" cy="20" r="1.5"></circle>
                                <circle cx="18" cy="20" r="1.5"></circle>
                                <path d="M2 3h3l2.5 12h11L21 7H6"></path>
                            </svg>
                            Catat Penjualan
                        `;
                    }
                } else {
                    if (titleEl) titleEl.textContent = 'Belum Ada Riwayat Mutasi Stok';
                    if (descEl) descEl.textContent = 'Data mutasi stok akan otomatis tercatat secara real-time di sini saat Anda memasukkan data barang masuk atau penjualan baru.';
                    if (actionBtn) {
                        actionBtn.href = "{{ route('barang-masuk.create') }}";
                        actionBtn.innerHTML = `
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="12" y1="5" x2="12" y2="19"></line>
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                            </svg>
                            Input Barang Masuk
                        `;
                    }
                }
            } else {
                emptyBox.style.display = 'none';
            }
        }
    }

    // Preset data grafik omzet dengan spektrum gradasi dinamis (Blue -> Indigo -> Purple -> Magenta -> Red)
    const chartDataPresets = {
        '7d': {
            subtitle: 'Omzet per hari, 7 hari terakhir',
            labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
            points: [165, 120, 145, 95, 80, 55, 65],
            badgeLabel: 'Min: Rp 1,4 jt',
            yLabels: ['Rp 0', 'Rp 500 rb', 'Rp 1 jt', 'Rp 1,5 jt', 'Rp 2 jt']
        },
        '30d': {
            subtitle: 'Tren omzet, 30 hari terakhir',
            labels: ['Tgl 1', 'Tgl 5', 'Tgl 10', 'Tgl 15', 'Tgl 20', 'Tgl 25', 'Tgl 30'],
            points: [175, 140, 105, 130, 85, 98, 52],
            badgeLabel: 'Tgl 30: Rp 1,5 jt',
            yLabels: ['Rp 0', 'Rp 5 jt', 'Rp 10 jt', 'Rp 15 jt', 'Rp 20 jt']
        },
        '12m': {
            subtitle: 'Omzet per bulan, 12 bulan terakhir',
            labels: ['Des', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov'],
            points: [140, 125, 132, 110, 118, 95, 102, 80, 88, 65, 72, 45],
            badgeLabel: '{{ now()->locale("id")->isoFormat("MMM") }}: Rp {{ ($omzetBulanIni ?? 0) >= 1000000 ? number_format(($omzetBulanIni ?? 0)/1000000, 1, ",", ".") . " jt" : number_format($omzetBulanIni ?? 0, 0, ",", ".") }}',
            yLabels: ['Rp 0', 'Rp 5 jt', 'Rp 10 jt', 'Rp 15 jt', 'Rp 20 jt']
        }
    };

    // Warna tren grafik: Hijau saat naik (y mengecil), Merah saat turun (y membesar)
    const CHART_COLOR_UP = '#16a34a';
    const CHART_COLOR_UP_DARK = '#15803d';
    const CHART_COLOR_DOWN = '#dc2626';
    const CHART_COLOR_DOWN_DARK = '#b91c1c';

    // Render grafik omzet per segmen (Hijau saat naik, Merah saat turun)
    function renderChartRange(range) {
        const preset = chartDataPresets[range];
        if (!preset) return;

        const sub = document.getElementById('chartSubtitle');
        if (sub) sub.textContent = preset.subtitle;

        const count = preset.labels.length;
        const startX = 70;
        const endX = 960;
        const stepX = (endX - startX) / (count - 1);

        const xCoords = [];
        for (let i = 0; i < count; i++) {
            xCoords.push(Math.round((startX + i * stepX) * 10) / 10);
        }

        // Render segmen area & garis: y2 <= y1 berarti omzet NAIK (Hijau), y2 > y1 berarti TURUN (Merah)
        const areaGroup = document.getElementById('chartAreaSegments');
        const lineGroup = document.getElementById('chartLineSegments');
        let areaHtml = '';
        let lineHtml = '';

        for (let i = 0; i < count - 1; i++) {
            const x1 = xCoords[i];
            const y1 = preset.points[i];
            const x2 = xCoords[i + 1];
            const y2 = preset.points[i + 1];
            const isUp = y2 <= y1;
            const segColor = isUp ? CHART_COLOR_UP : CHART_COLOR_DOWN;
            const areaGrad = isUp ? 'url(#omzetAreaGreen)' : 'url(#omzetAreaRed)';

            areaHtml += `<path d="M${x1} ${y1} L${x2} ${y2} L${x2} 220 L${x1} 220 Z" fill="${areaGrad}"></path>`;
            lineHtml += `<line x1="${x1}" y1="${y1}" x2="${x2}" y2="${y2}" stroke="${segColor}" stroke-width="4" stroke-linecap="round"></line>`;
        }

        if (areaGroup) areaGroup.innerHTML = areaHtml;
        if (lineGroup) lineGroup.innerHTML = lineHtml;

        // Render titik-titik data sesuai arah pergerakan (Hijau saat naik, Merah saat turun)
        const ptsGroup = document.getElementById('chartPointsGroup');
        if (ptsGroup) {
            let ptsHtml = '';
            for (let i = 0; i < count - 1; i++) {
                const isUpPoint = i === 0
                    ? preset.points[1] <= preset.points[0]
                    : preset.points[i] <= preset.points[i - 1];
                const ptColor = isUpPoint ? CHART_COLOR_UP : CHART_COLOR_DOWN;
                ptsHtml += `<circle cx="${xCoords[i]}" cy="${preset.points[i]}" r="4.5" fill="#ffffff" stroke="${ptColor}" stroke-width="3"></circle>`;
            }
            ptsGroup.innerHTML = ptsHtml;
        }

        // Update indikator sorotan titik terakhir (Hijau jika naik, Merah jika turun)
        const lastX = xCoords[count - 1];
        const lastY = preset.points[count - 1];
        const prevY = preset.points[count - 2];
        const isLastUp = lastY <= prevY;
        const lastColor = isLastUp ? CHART_COLOR_UP : CHART_COLOR_DOWN;
        const lastBadgeBg = isLastUp ? CHART_COLOR_UP_DARK : CHART_COLOR_DOWN_DARK;

        const indLine = document.getElementById('chartIndicatorLine');
        const pulse = document.getElementById('chartPulseCircle');
        const indPt = document.getElementById('chartIndicatorPoint');
        const badgeRect = document.getElementById('chartBadgeRect');
        const badgeText = document.getElementById('chartBadgeText');

        const badgeWidth = 128;
        const badgeX = Math.min(Math.max(lastX - badgeWidth / 2, 70), 996 - badgeWidth);

        if (indLine) {
            indLine.setAttribute('x1', lastX);
            indLine.setAttribute('y1', lastY);
            indLine.setAttribute('x2', lastX);
            indLine.setAttribute('stroke', lastColor);
        }
        if (pulse) {
            pulse.setAttribute('cx', lastX);
            pulse.setAttribute('cy', lastY);
            pulse.setAttribute('fill', lastColor);
        }
        if (indPt) {
            indPt.setAttribute('cx', lastX);
            indPt.setAttribute('cy', lastY);
            indPt.setAttribute('fill', lastColor);
        }
        if (badgeRect) {
            badgeRect.setAttribute('x', badgeX);
            badgeRect.setAttribute('y', Math.max(-1, lastY - 46));
            badgeRect.setAttribute('width', badgeWidth);
            badgeRect.setAttribute('fill', lastBadgeBg);
        }
        if (badgeText) {
            badgeText.setAttribute('x', badgeX + badgeWidth / 2);
            badgeText.setAttribute('y', Math.max(21, lastY - 24));
            badgeText.textContent = preset.badgeLabel;
        }

        // Update label sumbu X
        const labelsGroup = document.getElementById('chartLabelsX');
        if (labelsGroup) {
            let lblHtml = '';
            for (let i = 0; i < count; i++) {
                lblHtml += `<text x="${xCoords[i]}" y="244" text-anchor="middle" font-family="'Inter', sans-serif" font-size="12" fill="#5b616e">${preset.labels[i]}</text>`;
            }
            labelsGroup.innerHTML = lblHtml;
        }
    }

    // Tab switch interaktif grafik omzet
    function switchChartTab(el, range) {
        document.querySelectorAll('.chart-tab-btn').forEach(btn => btn.classList.remove('active'));
        el.classList.add('active');
        renderChartRange(range);
    }

    // Render awal grafik 12 Bulan saat halaman dibuka
    renderChartRange('12m');

    // Realtime sinkronisasi status toko & waktu Parepare (WITA / UTC+8)
    function updateStoreStatusRealtime() {
        const now = new Date();
        const utc = now.getTime() + (now.getTimezoneOffset() * 60000);
        const wita = new Date(utc + (3600000 * 8)); // Makassar / Parepare adalah WITA (UTC+8)

        const day = wita.getDay(); // 0 = Minggu, 1 = Senin, ..., 6 = Sabtu
        const hour = wita.getHours();
        const minute = wita.getMinutes();
        const timeInDec = hour + (minute / 60);

        // Jam Operasional: Senin-Sabtu 08.00 - 22.00 WITA, Minggu Tutup
        const isSunday = (day === 0);
        const isOpen = (!isSunday && timeInDec >= 8.0 && timeInDec < 22.0);

        const dot = document.getElementById('statusDot');
        const pill = document.getElementById('statusPill');

        if (!dot || !pill) return;

        if (isOpen) {
            dot.className = 'status-indicator-dot is-open';
            pill.className = 'store-status-pill pill-open';
            pill.textContent = 'Buka (08.00 - 22.00)';
        } else {
            dot.className = 'status-indicator-dot is-closed';
            pill.className = 'store-status-pill pill-closed';
            pill.textContent = isSunday ? 'Tutup (Buka Senin)' : 'Tutup (Buka 08.00 - 22.00)';
        }
    }

    updateStoreStatusRealtime();
    setInterval(updateStoreStatusRealtime, 30000); // Cek tiap 30 detik
</script>

</body>
</html>
