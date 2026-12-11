<style>
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@700;800;900&display=swap');

    /* ==========================================================================
       COHESIVE OWNER WORKSPACE THEME (CLEAN WHITE #FFFFFF + BRAND NAVY #082653 + MAROON #991B1B)
       ========================================================================== */
    body,
    .layout-wrapper,
    .app-layout,
    .layout-container,
    .main-content,
    .main-content-col,
    .main-wrapper {
        background-color: #F6F8FC !important;
    }

    .main-content,
    .main-content-col,
    .main-wrapper {
        background:
            radial-gradient(circle at 96% 4%, rgba(8, 38, 83, 0.05) 0%, transparent 36%),
            radial-gradient(circle at 4% 94%, rgba(153, 27, 27, 0.035) 0%, transparent 40%),
            linear-gradient(180deg, #FFFFFF 0%, #F5F7FB 100%) !important;
    }

    /* Judul Utama Halaman & Sub-judul di Semua Fitur Owner */
    .main-content h1,
    .main-content-col h1 {
        color: #082653 !important;
        letter-spacing: -0.4px;
    }

    .main-content h2,
    .main-content-col h2 {
        color: #082653 !important;
    }

    /* Kartu Konten Putih Bersih dengan Border Slate Rapi */
    .main-content .card-box,
    .main-content .form-card,
    .main-content .preview-card,
    .main-content .stat-card,
    .main-content .stat-card-box,
    .main-content .stat-item-card,
    .main-content .metric-stat-card,
    .main-content .table-card-container,
    .main-content .log-mutasi-column,
    .main-content .chart-card,
    .main-content .review-card,
    .main-content .preview-col,
    .main-content .step-tracker-card,
    .main-wrapper .card-box,
    .main-wrapper .step-tracker-card,
    .main-content-col .card-box {
        border-color: #E2E8F0 !important;
        box-shadow: 0 6px 24px rgba(8, 38, 83, 0.045) !important;
    }

    /* Konsistensi Judul di Halaman Penjualan (.main-wrapper) */
    .main-wrapper h1,
    .main-wrapper h2 {
        color: #082653 !important;
    }

    /* Pill / Tab Aktif Seragam Brand Navy & Maroon */
    .main-content .period-tab-btn.active,
    .main-content-col .period-tab-btn.active,
    .main-content .filter-tab-btn.active,
    .main-content .tab-mutasi-pill.active,
    .main-content .chart-tab-btn.active {
        background: linear-gradient(135deg, #082653 0%, #0F3469 100%) !important;
        color: #FFFFFF !important;
        border-color: #082653 !important;
    }

    /* Badge Owner Tag Seragam Brand Maroon */
    .owner-tag,
    .owner-role-pill {
        background: #FDE8E8 !important;
        color: #991B1B !important;
    }

    /* Avatar Owner Seragam Brand Navy (Tanpa Ring Gold) */
    .owner-avatar,
    .owner-avatar-circle {
        background: #082653 !important;
        border: none !important;
        color: #FFFFFF !important;
    }

    /* Tombol Notifikasi Lonceng Seragam di Semua Halaman Owner */
    .btn-header-notif,
    .btn-notify-bell,
    .btn-notif,
    .produk-header-bell,
    .owner-notif-btn {
        position: relative !important;
        width: 44px !important;
        height: 44px !important;
        flex: none !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        border: 1px solid #E2E8F0 !important;
        border-radius: 12px !important;
        background: #FFFFFF !important;
        color: #14161B !important;
        cursor: pointer !important;
        text-decoration: none !important;
        box-sizing: border-box !important;
        padding: 0 !important;
        transition: background 0.18s ease, border-color 0.18s ease, transform 0.18s ease !important;
    }

    .btn-header-notif:hover,
    .btn-notify-bell:hover,
    .btn-notif:hover,
    .produk-header-bell:hover,
    .owner-notif-btn:hover {
        background: #F8FAFC !important;
        border-color: #CBD5E1 !important;
    }

    .btn-header-notif svg,
    .btn-notify-bell svg,
    .btn-notif svg,
    .produk-header-bell svg,
    .owner-notif-btn svg {
        width: 22px !important;
        height: 22px !important;
        stroke: #14161B !important;
    }

    .notif-badge-dot,
    .bell-dot,
    .notif-dot,
    .owner-notif-dot {
        position: absolute !important;
        top: 8px !important;
        right: 9px !important;
        width: 10px !important;
        height: 10px !important;
        border: 2px solid #FFFFFF !important;
        border-radius: 50% !important;
        background: #991B1B !important;
        box-sizing: border-box !important;
    }

    /* ==========================================================================
       SHARED SIDEBAR THEME (PUTIH BERSIH SOLID #FFFFFF)
       ========================================================================== */
    .sidebar,
    .sidebar-col {
        background: #FFFFFF !important;
        border-right: 1px solid rgba(8, 38, 83, 0.08) !important;
        box-shadow: 4px 0 24px rgba(8, 38, 83, 0.05) !important;
        scrollbar-width: none !important;
        -ms-overflow-style: none !important;
    }

    .sidebar::-webkit-scrollbar,
    .sidebar-col::-webkit-scrollbar {
        display: none !important;
        width: 0 !important;
        height: 0 !important;
    }

    /* Logo & Brand Sidebar */
    .sidebar .brand-logo-squircle,
    .sidebar-col .brand-logo-squircle,
    .sidebar-col > div:first-child > div:first-child {
        background: #7F1D1D !important;
        background-color: #7F1D1D !important;
        border: 2px solid #D4AF37 !important;
        box-shadow: 0 4px 14px rgba(212, 175, 55, 0.28) !important;
    }

    .sidebar .brand-logo-squircle svg,
    .sidebar .brand-logo-squircle svg path,
    .sidebar-col .brand-logo-squircle svg,
    .sidebar-col .brand-logo-squircle svg path {
        stroke: #D4AF37 !important;
        fill: none !important;
    }

    .sidebar .sidebar-brand,
    .sidebar-col .sidebar-brand {
        display: flex !important;
        align-items: center !important;
        gap: 12px !important;
    }

    .sidebar .brand-text-col,
    .sidebar .brand-texts,
    .sidebar .sidebar-brand > div:last-child,
    .sidebar-col .sidebar-brand > div:last-child {
        display: flex !important;
        flex-direction: column !important;
        justify-content: center !important;
        gap: 5px !important;
    }

    .sidebar .brand-badge-top,
    .sidebar .brand-badge,
    .sidebar-col .brand-badge-top {
        font-family: 'Outfit', sans-serif !important;
        letter-spacing: 1.5px !important;
        line-height: 1.1 !important;
        color: #082653 !important;
    }

    .sidebar .brand-name-main,
    .sidebar .brand-name,
    .sidebar .brand-title-main,
    .sidebar-col .brand-name-main {
        font-family: 'Outfit', sans-serif !important;
        letter-spacing: -0.2px !important;
        line-height: 1.1 !important;
        color: #991B1B !important;
        text-shadow: none !important;
    }

    .sidebar .brand-subtitle-sub {
        color: #991B1B !important;
    }

    /* Divider & Heading MENU UTAMA */
    .sidebar .sidebar-divider,
    .sidebar-col .sidebar-divider {
        height: 1px !important;
        background: linear-gradient(90deg, transparent 0%, #E2E8F0 50%, transparent 100%) !important;
    }

    .sidebar .menu-heading,
    .sidebar .sidebar-menu-heading,
    .sidebar-col .menu-heading {
        color: #78716C !important;
        opacity: 1 !important;
    }

    /* Menu Normal: Teks Charcoal Gelap & Ikon Netral */
    .sidebar .nav-link-item,
    .sidebar-col .sidebar-link {
        color: #292524 !important;
        border: 1px solid transparent !important;
        background: transparent !important;
    }

    .sidebar .nav-link-item svg,
    .sidebar-col .sidebar-link svg {
        stroke: #78716C !important;
        transition: stroke 0.2s ease, transform 0.2s ease !important;
    }

    /* Efek Hover: Warm Rose Tint */
    .sidebar .nav-link-item:hover:not(.active),
    .sidebar-col .sidebar-link:hover:not(.active) {
        background: linear-gradient(135deg, rgba(153, 27, 27, 0.08) 0%, rgba(212, 175, 55, 0.08) 100%) !important;
        border-color: rgba(153, 27, 27, 0.16) !important;
        color: #991B1B !important;
    }

    .sidebar .nav-link-item:hover:not(.active) svg,
    .sidebar-col .sidebar-link:hover:not(.active) svg {
        stroke: #991B1B !important;
        transform: scale(1.05);
    }

    /* Menu Aktif: Merah Marun Solid + Pinggiran Kiri Transparan Halus */
    .sidebar .nav-link-item.active,
    .sidebar .nav-link-item:active,
    .sidebar-col .sidebar-link.active,
    .sidebar-col .sidebar-link:active {
        background: linear-gradient(135deg, #8B1515 0%, #991B1B 100%) !important;
        border: 1px solid rgba(153, 27, 27, 0.35) !important;
        border-left: 4px solid rgba(255, 255, 255, 0.32) !important;
        color: #FFFFFF !important;
        font-weight: 700 !important;
        box-shadow: 0 8px 20px rgba(139, 21, 21, 0.22) !important;
    }

    .sidebar .nav-link-item.active svg,
    .sidebar .nav-link-item:active svg,
    .sidebar-col .sidebar-link.active svg,
    .sidebar-col .sidebar-link:active svg {
        stroke: #FFFFFF !important;
    }

    /* Tombol Logout di Sidebar */
    .sidebar .sidebar-logout-wrap {
        border-top-color: #E2E8F0 !important;
    }

    .sidebar .btn-logout-sidebar,
    .sidebar .btn-sidebar-logout,
    .sidebar-col .sidebar-logout-btn {
        background: #FEF2F2 !important;
        border: 1px solid rgba(153, 27, 27, 0.24) !important;
        color: #991B1B !important;
    }

    .sidebar .btn-logout-sidebar svg,
    .sidebar .btn-sidebar-logout svg,
    .sidebar-col .sidebar-logout-btn svg {
        stroke: #991B1B !important;
    }

    .sidebar .btn-logout-sidebar:hover,
    .sidebar .btn-sidebar-logout:hover,
    .sidebar-col .sidebar-logout-btn:hover {
        background: #991B1B !important;
        border-color: #991B1B !important;
        color: #FFFFFF !important;
    }

    .sidebar .btn-logout-sidebar:hover svg,
    .sidebar .btn-sidebar-logout:hover svg,
    .sidebar-col .sidebar-logout-btn:hover svg {
        stroke: #FFFFFF !important;
    }

    /* Mobile Top Bar, Bottom Nav Bar & Drawer Controls (Disembunyikan pada Desktop) */
    .mobile-sidebar-bar,
    .mobile-sidebar-backdrop,
    .mobile-sidebar-close,
    .mobile-bottom-nav,
    .mobile-more-sheet,
    .mobile-more-backdrop {
        display: none;
    }

    @media (min-width: 1025px) and (max-width: 1280px) {
        .sidebar,
        .sidebar-col {
            width: 232px !important;
            min-width: 232px !important;
            padding: 20px 14px !important;
        }

        .main-content,
        .main-content-col,
        .main-wrapper {
            min-width: 0 !important;
            padding: 24px 22px !important;
        }
    }

    @media (max-width: 1024px) {
        html, body {
            max-width: 100% !important;
            overflow-x: hidden !important;
        }

        body {
            flex-direction: column !important;
        }

        .layout-wrapper,
        .app-layout,
        .layout-container {
            flex-direction: column !important;
            min-height: auto !important;
            width: 100% !important;
            max-width: 100% !important;
        }

        .main-content,
        .main-content-col,
        .main-wrapper {
            width: 100% !important;
            max-width: 100% !important;
            min-width: 0 !important;
            box-sizing: border-box !important;
            padding: 18px 14px calc(88px + env(safe-area-inset-bottom, 0px)) !important;
        }

        .modal-overlay {
            z-index: 10040 !important;
        }

        .btn-header-notif,
        .btn-notify-bell,
        .btn-notif,
        .produk-header-bell,
        .owner-notif-btn {
            width: 40px !important;
            height: 40px !important;
        }

        .global-ulasan-toast-wrap,
        .produk-toast-wrap,
        .profil-toast-wrap,
        .ulasan-toast-wrap {
            left: 12px !important;
            right: 12px !important;
            width: auto !important;
            max-width: none !important;
        }

        .mobile-sidebar-bar {
            display: flex !important;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 12px 16px;
            background: #FFFFFF;
            border-bottom: 1px solid rgba(8, 38, 83, 0.08);
            box-shadow: 0 4px 16px rgba(8, 38, 83, 0.05);
            position: sticky;
            top: 0;
            z-index: 900;
            width: 100%;
            box-sizing: border-box;
        }

        .mobile-brand-wrap {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .mobile-brand-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: #7F1D1D;
            border: 2px solid #D4AF37;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(212, 175, 55, 0.28);
            flex-shrink: 0;
        }

        .mobile-brand-texts {
            display: flex;
            flex-direction: column;
            line-height: 1.15;
        }

        .mobile-brand-sub {
            font-family: 'Outfit', sans-serif;
            font-size: 8.5px;
            font-weight: 800;
            letter-spacing: 0.8px;
            color: #082653;
        }

        .mobile-brand-title {
            font-family: 'Outfit', sans-serif;
            font-size: 14.5px;
            font-weight: 800;
            letter-spacing: -0.2px;
            color: #991B1B;
        }

        .btn-mobile-sidebar-toggle {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 14px;
            border-radius: 10px;
            border: 1px solid rgba(153, 27, 27, 0.25);
            background: linear-gradient(135deg, #991B1B 0%, #B91C1C 60%, #C89B2B 100%);
            color: #FFFFFF;
            font-family: 'Inter', sans-serif;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 4px 14px rgba(153, 27, 27, 0.26);
        }

        .sidebar,
        .sidebar-col {
            display: flex !important;
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            bottom: 0 !important;
            width: 274px !important;
            max-width: 82vw !important;
            height: 100vh !important;
            min-height: 100vh !important;
            z-index: 1050 !important;
            transform: translateX(-105%) !important;
            transition: transform 0.25s cubic-bezier(0.4, 0, 0.2, 1) !important;
            overflow-y: auto !important;
            padding: 20px 16px !important;
        }

        .sidebar.mobile-open,
        .sidebar-col.mobile-open {
            transform: translateX(0) !important;
        }

        .sidebar .sidebar-nav-list,
        .sidebar .nav-links-list {
            flex-direction: column !important;
            overflow-x: visible !important;
        }

        .mobile-sidebar-backdrop.active {
            display: block !important;
            position: fixed;
            inset: 0;
            background: rgba(2, 6, 23, 0.65);
            backdrop-filter: blur(2px);
            z-index: 1040;
        }

        .mobile-sidebar-close {
            display: none;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            border-radius: 10px;
            border: 1px solid #E7E2DC;
            background: #F5F2EE;
            color: #292524;
            cursor: pointer;
            margin-left: auto;
            flex-shrink: 0;
        }

        .sidebar.mobile-open .mobile-sidebar-close,
        .sidebar-col.mobile-open .mobile-sidebar-close {
            display: inline-flex !important;
        }

        /* ======================================================================
           MOBILE BOTTOM NAVIGATION BAR (SESUAI REFERENSI + FITUR OWNER)
           ====================================================================== */
        .mobile-bottom-nav {
            display: flex !important;
            align-items: stretch;
            justify-content: space-around;
            position: fixed;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 890;
            background: #FFFFFF;
            border-top: 1px solid #E2E8F0;
            box-shadow: 0 -6px 24px rgba(8, 38, 83, 0.08);
            padding: 0 4px env(safe-area-inset-bottom, 0px);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        }

        .mobile-bottom-nav-item {
            position: relative;
            flex: 1 1 0;
            min-width: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 4px;
            padding: 10px 2px 9px;
            border: 0;
            background: transparent;
            color: #475569;
            text-decoration: none;
            font-family: inherit;
            font-size: 11px;
            font-weight: 500;
            line-height: 1.15;
            cursor: pointer;
            -webkit-tap-highlight-color: transparent;
            transition: color 0.18s ease;
        }

        .mobile-bottom-nav-item svg {
            width: 22px;
            height: 22px;
            stroke: #475569;
            stroke-width: 1.9;
            transition: stroke 0.18s ease, transform 0.18s ease;
        }

        .mobile-bottom-nav-item:active svg {
            transform: scale(0.92);
        }

        .mobile-bottom-nav-item.active {
            color: #991B1B;
            font-weight: 700;
        }

        .mobile-bottom-nav-item.active svg {
            stroke: #991B1B;
            stroke-width: 2.2;
        }

        .mobile-bottom-nav-item.active::before {
            content: '';
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 34px;
            height: 3.5px;
            border-radius: 0 0 4px 4px;
            background: #991B1B;
        }

        .mobile-bottom-nav-label {
            display: block;
            max-width: 100%;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .mobile-bottom-nav-icon-wrap {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .mobile-bottom-nav-dot {
            position: absolute;
            top: -2px;
            right: -4px;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #991B1B;
            border: 1.5px solid #FFFFFF;
            display: none;
        }

        /* Bottom Sheet Menu Lainnya untuk Fitur Owner Lainnya */
        .mobile-more-backdrop.active {
            display: block !important;
            position: fixed;
            inset: 0;
            z-index: 950;
            background: rgba(8, 38, 83, 0.42);
            backdrop-filter: blur(2px);
        }

        .mobile-more-sheet {
            display: flex !important;
            flex-direction: column;
            gap: 6px;
            position: fixed;
            left: 12px;
            right: 12px;
            bottom: calc(74px + env(safe-area-inset-bottom, 0px));
            z-index: 960;
            padding: 14px;
            border-radius: 20px;
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            box-shadow: 0 18px 42px rgba(8, 38, 83, 0.2);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            opacity: 0;
            transform: translateY(16px) scale(0.98);
            pointer-events: none;
            transition: opacity 0.2s ease, transform 0.22s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .mobile-more-sheet.active {
            opacity: 1;
            transform: translateY(0) scale(1);
            pointer-events: auto;
        }

        .mobile-more-title {
            padding: 2px 6px 8px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: #64748B;
            border-bottom: 1px solid #EEF2F7;
            margin-bottom: 2px;
        }

        .mobile-more-link {
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
            box-sizing: border-box;
            padding: 11px 12px;
            border: 0;
            border-radius: 12px;
            background: transparent;
            color: #082653;
            font-family: inherit;
            font-size: 13.5px;
            font-weight: 600;
            text-decoration: none;
            text-align: left;
            cursor: pointer;
            transition: background 0.16s ease, color 0.16s ease;
        }

        .mobile-more-link:hover,
        .mobile-more-link.active {
            background: rgba(153, 27, 27, 0.08);
            color: #991B1B;
            font-weight: 700;
        }

        .mobile-more-link svg {
            width: 19px;
            height: 19px;
            stroke: currentColor;
            flex-shrink: 0;
        }

        .mobile-more-link.is-logout {
            color: #991B1B;
            margin-top: 2px;
            border-top: 1px solid #EEF2F7;
            border-radius: 0 0 12px 12px;
            padding-top: 13px;
        }
    }

    /* Tablet / iPad Portrait & Mini Landscape (768px - 1024px) */
    @media (min-width: 768px) and (max-width: 1024px) {
        .main-content,
        .main-content-col,
        .main-wrapper {
            padding: 24px 24px calc(94px + env(safe-area-inset-bottom, 0px)) !important;
        }

        .mobile-sidebar-bar {
            padding: 14px 24px;
        }

        .mobile-bottom-nav {
            justify-content: center;
            gap: 12px;
            padding: 0 16px env(safe-area-inset-bottom, 0px);
        }

        .mobile-bottom-nav-item {
            flex: 0 1 124px;
            padding: 10px 8px 9px;
            font-size: 11.5px;
        }

        .mobile-more-sheet {
            left: auto;
            right: 24px;
            width: 340px;
            max-width: calc(100vw - 48px);
        }

        .global-ulasan-toast-wrap {
            left: auto !important;
            right: 24px !important;
            width: 396px !important;
            max-width: calc(100vw - 48px) !important;
        }
    }

    @media print {
        .mobile-sidebar-bar,
        .mobile-sidebar-backdrop,
        .mobile-sidebar-close,
        .mobile-bottom-nav,
        .mobile-more-sheet,
        .mobile-more-backdrop,
        .global-ulasan-toast-wrap {
            display: none !important;
        }
    }

    /* Badge jumlah ulasan pending di sidebar */
    .sidebar-pending-badge {
        margin-left: auto;
        min-width: 22px;
        height: 22px;
        padding: 0 7px;
        border-radius: 999px;
        background: #b91c1c;
        color: #ffffff;
        font-size: 11px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 2px 8px rgba(185, 28, 28, 0.35);
    }

    /* Toast Notifikasi Ulasan Baru Masuk (Global di Semua Halaman Admin) */
    .global-ulasan-toast-wrap {
        position: fixed;
        bottom: 24px;
        right: 24px;
        z-index: 9998;
        width: calc(100vw - 32px);
        max-width: 396px;
        opacity: 0;
        transform: translateY(16px) scale(0.97);
        pointer-events: none;
        transition: opacity 0.28s ease, transform 0.28s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .global-ulasan-toast-wrap.show {
        opacity: 1;
        transform: translateY(0) scale(1);
        pointer-events: auto;
    }

    @media (max-width: 1024px) {
        html,
        body {
            overflow-x: hidden !important;
            max-width: 100vw !important;
        }

        .global-ulasan-toast-wrap {
            bottom: calc(78px + env(safe-area-inset-bottom, 0px));
            right: 12px;
            left: 12px;
            width: auto;
            max-width: none;
        }
    }

    .global-ulasan-toast-card {
        position: relative;
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 18px;
        box-shadow: 0 16px 38px rgba(8, 38, 83, 0.14), 0 4px 12px rgba(8, 38, 83, 0.06);
        overflow: hidden;
        padding: 18px 18px 20px;
        display: flex;
        align-items: flex-start;
        gap: 14px;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    }

    .global-ulasan-toast-icon {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: #082653;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        margin-top: 2px;
    }

    .global-ulasan-toast-body {
        flex: 1;
        min-width: 0;
    }

    .global-ulasan-toast-title {
        margin: 0 0 4px;
        font-family: 'Poppins', 'Outfit', sans-serif;
        font-size: 15.5px;
        font-weight: 800;
        color: #082653;
        line-height: 1.25;
    }

    .global-ulasan-toast-desc {
        margin: 0;
        font-size: 13px;
        line-height: 1.5;
        color: #334155;
        word-break: break-word;
    }

    .global-ulasan-toast-desc strong {
        color: #0f172a;
        font-weight: 700;
    }

    .global-ulasan-toast-action {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-top: 10px;
        color: #991B1B;
        font-size: 13.5px;
        font-weight: 700;
        text-decoration: none;
        transition: opacity 0.18s ease, transform 0.18s ease;
    }

    .global-ulasan-toast-action:hover {
        opacity: 0.82;
        transform: translateX(2px);
    }

    .global-ulasan-toast-close {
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
    }

    .global-ulasan-toast-close:hover {
        background: #ede7e1;
        color: #0f172a;
    }

    .global-ulasan-toast-progress {
        position: absolute;
        left: 0;
        right: 0;
        bottom: 0;
        height: 4px;
        background: #E2E8F0;
    }

    .global-ulasan-toast-bar {
        height: 100%;
        width: 100%;
        background: #082653;
        transform-origin: left center;
        transition: width 8s linear;
    }
</style>

<!-- Mobile & Tablet Sticky Header & Toggle Button (Tampil di Layar <= 1024px) -->
<div class="mobile-sidebar-bar">
    <div class="mobile-brand-wrap">
        <div class="mobile-brand-icon">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#D4AF37" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M13 2 4 14h7l-1 8 9-12h-7z"></path>
            </svg>
        </div>
        <div class="mobile-brand-texts">
            <span class="mobile-brand-sub">TOKO LISTRIK</span>
            <span class="mobile-brand-title">Sinar Sejahtera</span>
        </div>
    </div>

    <button type="button" id="mobileSidebarToggleBtn" class="btn-mobile-sidebar-toggle" aria-label="Buka atau tutup menu navigasi" aria-expanded="false">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <line x1="3" y1="6" x2="21" y2="6"></line>
            <line x1="3" y1="12" x2="21" y2="12"></line>
            <line x1="3" y1="18" x2="21" y2="18"></line>
        </svg>
        <span>Menu</span>
    </button>
</div>

<div id="mobileSidebarBackdrop" class="mobile-sidebar-backdrop" aria-hidden="true"></div>

@php
    $isMoreGroupActive = request()->routeIs('barang-masuk.*')
        || request()->routeIs('profil-toko*')
        || request()->routeIs('moderasi-ulasan*');
@endphp

<!-- Bottom Sheet Menu Tambahan Mobile (Barang Masuk, Profil Toko, Ulasan, Akun) -->
<div id="mobileMoreBackdrop" class="mobile-more-backdrop" aria-hidden="true"></div>
<div id="mobileMoreSheet" class="mobile-more-sheet" role="dialog" aria-label="Menu Fitur Owner Lainnya">
    <div class="mobile-more-title">Menu Lainnya</div>

    <a href="{{ route('barang-masuk.create') }}" class="mobile-more-link {{ request()->routeIs('barang-masuk.*') ? 'active' : '' }}">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M12 3v12M7 10l5 5 5-5"></path>
            <path d="M4 17v3h16v-3"></path>
        </svg>
        <span>Barang Masuk</span>
    </a>

    <a href="{{ route('profil-toko') }}" class="mobile-more-link {{ request()->routeIs('profil-toko*') ? 'active' : '' }}">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M4 9 5.5 4h13L20 9"></path>
            <path d="M4 9a2.7 2.7 0 0 0 5.3 0 2.7 2.7 0 0 0 5.4 0A2.7 2.7 0 0 0 20 9"></path>
            <path d="M5 12v8h14v-8"></path>
        </svg>
        <span>Profil &amp; Informasi Toko</span>
    </a>

    <a href="{{ route('moderasi-ulasan') }}" class="mobile-more-link {{ request()->routeIs('moderasi-ulasan*') ? 'active' : '' }}" id="mobileMoreUlasanLink">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
        </svg>
        <span>Moderasi Rating &amp; Ulasan</span>
        <span class="sidebar-pending-badge" id="mobileSheetPendingBadge" style="display: none;"></span>
    </a>

    <button type="button" class="mobile-more-link" id="mobileMoreEditProfilBtn">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="8" r="4"></circle>
            <path d="M4 21a8 8 0 0 1 16 0"></path>
        </svg>
        <span>Edit Profil Akun</span>
    </button>

    <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
        @csrf
        <button type="submit" class="mobile-more-link is-logout">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"></path>
            </svg>
            <span>Logout</span>
        </button>
    </form>
</div>

<!-- Mobile Bottom Navigation Bar (5 Tombol Akses Cepat Sesuai Fitur Owner) -->
<nav class="mobile-bottom-nav" aria-label="Navigasi Cepat Mobile Owner">
    <a href="{{ route('dashboard') }}" class="mobile-bottom-nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <span class="mobile-bottom-nav-icon-wrap">
            <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M3 11 12 3l9 8"></path>
                <path d="M5 10v10h14V10"></path>
            </svg>
        </span>
        <span class="mobile-bottom-nav-label">Beranda</span>
    </a>

    <a href="{{ route('produk.index') }}" class="mobile-bottom-nav-item {{ request()->routeIs('produk.*') ? 'active' : '' }}">
        <span class="mobile-bottom-nav-icon-wrap">
            <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M21 8 12 3 3 8v8l9 5 9-5z"></path>
                <path d="m3 8 9 5 9-5M12 13v8"></path>
            </svg>
        </span>
        <span class="mobile-bottom-nav-label">Barang</span>
    </a>

    <a href="{{ route('penjualan.index') }}" class="mobile-bottom-nav-item {{ request()->routeIs('penjualan.*') ? 'active' : '' }}">
        <span class="mobile-bottom-nav-icon-wrap">
            <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="9" cy="20" r="1.5"></circle>
                <circle cx="18" cy="20" r="1.5"></circle>
                <path d="M2 3h3l2.5 12h11L21 7H6"></path>
            </svg>
        </span>
        <span class="mobile-bottom-nav-label">Penjualan</span>
    </a>

    <a href="{{ route('laporan.index') }}" class="mobile-bottom-nav-item {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
        <span class="mobile-bottom-nav-icon-wrap">
            <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M4 20V10M10 20V4M16 20v-7M22 20H2"></path>
            </svg>
        </span>
        <span class="mobile-bottom-nav-label">Laporan</span>
    </a>

    <button type="button" id="mobileBottomMoreBtn" class="mobile-bottom-nav-item {{ $isMoreGroupActive ? 'active' : '' }}" aria-expanded="false" aria-haspopup="dialog">
        <span class="mobile-bottom-nav-icon-wrap">
            <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="3" y="3" width="7" height="7" rx="1.5"></rect>
                <rect x="14" y="3" width="7" height="7" rx="1.5"></rect>
                <rect x="3" y="14" width="7" height="7" rx="1.5"></rect>
                <rect x="14" y="14" width="7" height="7" rx="1.5"></rect>
            </svg>
            <span class="mobile-bottom-nav-dot" id="mobileBottomMoreDot"></span>
        </span>
        <span class="mobile-bottom-nav-label">Lainnya</span>
    </button>
</nav>

<!-- Global Toast Notifikasi Ulasan Baru Masuk -->
<div class="global-ulasan-toast-wrap" id="globalUlasanNotifToast" role="status" aria-live="polite">
    <div class="global-ulasan-toast-card">
        <div class="global-ulasan-toast-icon" aria-hidden="true">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#D4AF37" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"></path>
                <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
            </svg>
        </div>
        <div class="global-ulasan-toast-body">
            <h4 class="global-ulasan-toast-title" id="globalUlasanToastTitle">Ulasan baru masuk!</h4>
            <p class="global-ulasan-toast-desc" id="globalUlasanToastDesc"></p>
            <a href="{{ route('moderasi-ulasan', ['filter' => 'pending']) }}" class="global-ulasan-toast-action">
                Tinjau ulasan &rarr;
            </a>
        </div>
        <button type="button" class="global-ulasan-toast-close" id="btnCloseGlobalUlasanToast" aria-label="Tutup notifikasi ulasan">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
        </button>
        <div class="global-ulasan-toast-progress">
            <div class="global-ulasan-toast-bar" id="globalUlasanToastBar"></div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var sidebarEl = document.querySelector('.sidebar, .sidebar-col');
    var toggleBtn = document.getElementById('mobileSidebarToggleBtn');
    var backdrop = document.getElementById('mobileSidebarBackdrop');
    if (!sidebarEl || !toggleBtn || !backdrop) return;

    // Tambahkan tombol tutup (X) di header logo sidebar saat mode mobile drawer
    var brandRow = sidebarEl.querySelector('.sidebar-brand') || sidebarEl.firstElementChild;
    var closeBtn = document.createElement('button');
    closeBtn.type = 'button';
    closeBtn.className = 'mobile-sidebar-close';
    closeBtn.setAttribute('aria-label', 'Tutup menu navigasi');
    closeBtn.innerHTML = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>';
    if (brandRow) {
        brandRow.appendChild(closeBtn);
    }

    function setDrawerOpen(open) {
        sidebarEl.classList.toggle('mobile-open', open);
        backdrop.classList.toggle('active', open);
        toggleBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
        document.body.style.overflow = open ? 'hidden' : '';
    }

    toggleBtn.addEventListener('click', function () {
        setDrawerOpen(!sidebarEl.classList.contains('mobile-open'));
    });

    closeBtn.addEventListener('click', function () {
        setDrawerOpen(false);
    });

    backdrop.addEventListener('click', function () {
        setDrawerOpen(false);
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && sidebarEl.classList.contains('mobile-open')) {
            setDrawerOpen(false);
        }
    });

    // Kontrol Bottom Sheet "Lainnya" di Mobile Bottom Navigation Bar
    var moreBtn = document.getElementById('mobileBottomMoreBtn');
    var moreSheet = document.getElementById('mobileMoreSheet');
    var moreBackdrop = document.getElementById('mobileMoreBackdrop');
    var moreEditProfilBtn = document.getElementById('mobileMoreEditProfilBtn');

    function setMoreSheetOpen(open) {
        if (!moreSheet || !moreBackdrop || !moreBtn) return;
        moreSheet.classList.toggle('active', open);
        moreBackdrop.classList.toggle('active', open);
        moreBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
    }

    if (moreBtn) {
        moreBtn.addEventListener('click', function () {
            if (sidebarEl.classList.contains('mobile-open')) {
                setDrawerOpen(false);
            }
            setMoreSheetOpen(!moreSheet.classList.contains('active'));
        });
    }

    if (moreBackdrop) {
        moreBackdrop.addEventListener('click', function () {
            setMoreSheetOpen(false);
        });
    }

    if (moreEditProfilBtn) {
        moreEditProfilBtn.addEventListener('click', function () {
            setMoreSheetOpen(false);
            if (typeof window.openEditProfilOwnerModal === 'function') {
                window.openEditProfilOwnerModal();
            }
        });
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && moreSheet && moreSheet.classList.contains('active')) {
            setMoreSheetOpen(false);
        }
    });
});

// ============================================================================
// REAL-TIME NOTIFIKASI ULASAN BARU MASUK (POLLING RINGAN DI SEMUA HALAMAN ADMIN)
// ============================================================================
(function () {
    var endpoint = @json(route('moderasi-ulasan.pending-notif'));
    var storageKey = 'sinar_last_seen_ulasan_id';
    var toastWrap = document.getElementById('globalUlasanNotifToast');
    var toastTitle = document.getElementById('globalUlasanToastTitle');
    var toastDesc = document.getElementById('globalUlasanToastDesc');
    var toastBar = document.getElementById('globalUlasanToastBar');
    var closeBtn = document.getElementById('btnCloseGlobalUlasanToast');
    var hideTimer = null;

    function hideGlobalUlasanToast() {
        if (toastWrap) toastWrap.classList.remove('show');
        if (hideTimer) clearTimeout(hideTimer);
    }

    function showGlobalUlasanToast(latest, pendingCount) {
        if (!toastWrap || !latest) return;
        if (hideTimer) clearTimeout(hideTimer);

        if (toastTitle) {
            toastTitle.textContent = pendingCount > 1
                ? ('Ulasan baru masuk (' + pendingCount + ' menunggu)')
                : 'Ulasan baru masuk!';
        }

        if (toastDesc) {
            toastDesc.textContent = '';
            var strongName = document.createElement('strong');
            strongName.textContent = latest.name || 'Pelanggan';
            toastDesc.appendChild(strongName);

            var stars = Math.max(1, Math.min(5, Number(latest.rating) || 5));
            var msgText = ' memberi rating ' + stars + '★';
            if (latest.text) {
                msgText += ' — "' + latest.text + '"';
            }
            toastDesc.appendChild(document.createTextNode(msgText));
        }

        if (toastBar) {
            toastBar.style.transition = 'none';
            toastBar.style.width = '100%';
        }

        requestAnimationFrame(function () {
            toastWrap.classList.add('show');
            if (toastBar) {
                requestAnimationFrame(function () {
                    toastBar.style.transition = 'width 8s linear';
                    toastBar.style.width = '0%';
                });
            }
        });

        hideTimer = setTimeout(hideGlobalUlasanToast, 8000);
    }

    function updateIndicators(pendingCount) {
        // 1. Update titik merah pada ikon lonceng notifikasi di semua halaman owner
        document.querySelectorAll('.bell-dot, .notif-dot, .notif-badge-dot, .owner-notif-dot').forEach(function (dot) {
            dot.style.display = pendingCount > 0 ? '' : 'none';
        });

        // 2. Update / tampilkan badge angka pada menu sidebar Moderasi Ulasan
        document.querySelectorAll('a[href*="moderasi-ulasan"]').forEach(function (link) {
            if (!link.closest('.sidebar, .sidebar-col')) return;
            var badge = link.querySelector('.sidebar-pending-badge');
            if (pendingCount > 0) {
                if (!badge) {
                    badge = document.createElement('span');
                    badge.className = 'sidebar-pending-badge';
                    link.appendChild(badge);
                }
                badge.textContent = pendingCount > 99 ? '99+' : String(pendingCount);
            } else if (badge) {
                badge.remove();
            }
        });

        // 3. Update badge & titik merah pada Mobile Bottom Navigation Bar (Lainnya -> Moderasi Ulasan)
        var bottomMoreDot = document.getElementById('mobileBottomMoreDot');
        if (bottomMoreDot) {
            bottomMoreDot.style.display = pendingCount > 0 ? 'block' : 'none';
        }
        var sheetBadge = document.getElementById('mobileSheetPendingBadge');
        if (sheetBadge) {
            if (pendingCount > 0) {
                sheetBadge.style.display = 'inline-flex';
                sheetBadge.textContent = pendingCount > 99 ? '99+' : String(pendingCount);
            } else {
                sheetBadge.style.display = 'none';
            }
        }
    }

    function checkPendingReviews() {
        if (document.hidden || !window.fetch) return;
        fetch(endpoint, {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            credentials: 'same-origin'
        })
        .then(function (res) {
            if (!res.ok) return null;
            return res.json();
        })
        .then(function (data) {
            if (!data) return;
            var count = Number(data.pending_count) || 0;
            updateIndicators(count);

            if (count > 0 && data.latest && Number(data.latest.id) > 0) {
                var latestId = Number(data.latest.id);
                var lastSeen = Number(localStorage.getItem(storageKey) || '0');
                if (latestId > lastSeen) {
                    localStorage.setItem(storageKey, String(latestId));
                    showGlobalUlasanToast(data.latest, count);
                }
            }
        })
        .catch(function () {});
    }

    if (closeBtn) closeBtn.addEventListener('click', hideGlobalUlasanToast);

    document.addEventListener('DOMContentLoaded', function () {
        checkPendingReviews();
        setInterval(checkPendingReviews, 8000);
    });
})();
</script>

@include('partials.edit-profil-owner-modal')
