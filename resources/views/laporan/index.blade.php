<!DOCTYPE html>
<html lang="id">
<head><link rel="icon" type="image/png" href="{{ asset('images/Logo sinar sejahtera.png') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Listrik Sinar Sejahtera </title>

    <!-- Google Fonts: Inter & Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Poppins:wght@600;700;800&amp;display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: #f4f5f7;
            color: #14161b;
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

        .layout-container {
            display: flex;
            min-height: 1080px;
            font-family: 'Inter', sans-serif;
            background: #f4f5f7;
        }

        /* Sidebar Nav Item Hover Effect (Light Theme) */
        .sidebar-link {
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

        .sidebar-link svg {
            stroke: #64748b !important;
            transition: stroke 0.2s ease, transform 0.2s ease;
        }

        .sidebar-link:hover:not(.active) {
            background: #f1f5f9;
            color: #082653;
        }

        .sidebar-link:hover:not(.active) svg {
            stroke: #082653 !important;
            transform: scale(1.05);
        }

        .sidebar-link.active {
            background: linear-gradient(135deg, #082653 0%, #0f3469 100%) !important;
            font-weight: 700;
            color: #ffffff !important;
            box-shadow: 0 4px 14px rgba(8, 38, 83, 0.35);
        }

        .sidebar-link.active svg {
            stroke: #ffffff !important;
        }

        .sidebar-logout-btn {
            margin-top: auto;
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
        }

        .sidebar-logout-btn svg {
            stroke: #991B1B !important;
        }

        .sidebar-logout-btn:hover {
            background: #ffe4e6;
            border-color: #fca5a5;
            color: #b91c1c;
        }

        /* Filter Tab Item */
        .period-tab-btn {
            padding: 10px 24px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            color: #3d4350;
            display: inline-block;
            transition: all 0.2s ease;
        }

        .period-tab-btn:hover:not(.active) {
            background: #eff5ff;
            color: #082653;
        }

        .period-tab-btn.active {
            background: #082653;
            font-weight: 700;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(8, 38, 83, 0.2);
        }

        .btn-unduh {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 22px;
            border: 0;
            border-radius: 14px;
            background: linear-gradient(135deg, #082653 0%, #0f3469 100%);
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            font-weight: 700;
            color: #ffffff;
            cursor: pointer;
            box-shadow: 0 4px 14px rgba(8, 38, 83, 0.3);
            transition: all 0.2s ease;
        }

        .btn-unduh svg {
            stroke: #ffffff !important;
        }

        .btn-unduh:hover {
            background: linear-gradient(135deg, #991B1B 0%, #7F1D1D 100%);
            color: #ffffff;
            box-shadow: 0 6px 18px rgba(8, 38, 83, 0.4);
            transform: translateY(-1px);
        }

        .btn-unduh:hover svg {
            stroke: #ffffff !important;
        }

        /* Donut Segment Animation (Berputar Mengisi 360° Saat Fitur Dibuka) */
        .donut-sweep-circle {
            stroke-dasharray: 478;
            stroke-dashoffset: 478;
            animation: donutSweepReveal 1.35s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        @keyframes donutSweepReveal {
            from {
                stroke-dashoffset: 478;
            }
            to {
                stroke-dashoffset: 0;
            }
        }

        .donut-segment {
            transition: stroke-width 0.2s ease, opacity 0.2s ease;
            cursor: pointer;
        }

        .donut-segment:hover {
            stroke-width: 34;
            opacity: 0.9;
        }

        /* Responsive Mobile & Tablet untuk Laporan */
        .laporan-table-scroll {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        @media (max-width: 1120px) {
            .laporan-top-header,
            .period-filter-row {
                flex-wrap: wrap !important;
                gap: 12px !important;
            }
            .laporan-kpi-row {
                display: grid !important;
                grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
                gap: 12px !important;
            }
            .laporan-mid-row {
                flex-direction: column !important;
            }
        }

        @media (max-width: 768px) {
            .main-content-col {
                padding: 16px 14px calc(90px + env(safe-area-inset-bottom, 0px)) !important;
                gap: 16px !important;
            }
            .laporan-top-header {
                flex-direction: column !important;
                align-items: stretch !important;
                gap: 12px !important;
            }
            .laporan-top-header h1 {
                font-size: 22px !important;
            }
            .laporan-top-header > div:first-child span {
                font-size: 13px !important;
                line-height: 1.5;
            }
            .laporan-top-actions {
                width: 100%;
                box-sizing: border-box;
                justify-content: space-between;
                flex-wrap: wrap;
                gap: 10px !important;
                padding: 10px 12px;
                background: #ffffff;
                border: 1px solid #E2E8F0;
                border-radius: 16px;
                box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
            }
            .laporan-top-actions > a.laporan-public-btn {
                order: 1;
                width: 100%;
                justify-content: center;
                padding: 9px 14px !important;
                box-sizing: border-box;
            }
            .laporan-top-actions > div:last-child {
                order: -1;
                flex-direction: row-reverse;
                gap: 10px !important;
            }
            .laporan-top-actions > div:last-child > div:first-child {
                align-items: flex-start !important;
            }
            .laporan-top-actions > div:last-child > div:last-child {
                width: 40px !important;
                height: 40px !important;
                font-size: 14px !important;
            }
            .laporan-top-divider {
                display: none !important;
            }
            .period-filter-row {
                flex-direction: column !important;
                align-items: stretch !important;
                gap: 12px !important;
            }
            .laporan-period-tabs {
                width: 100%;
                display: grid !important;
                grid-template-columns: repeat(3, 1fr);
                box-sizing: border-box;
            }
            .laporan-period-tabs .period-tab-btn {
                text-align: center;
                padding: 9px 10px;
                font-size: 13px;
            }
            .laporan-period-actions {
                justify-content: space-between;
                flex-wrap: wrap;
            }
            .laporan-donut-wrap {
                flex-direction: column !important;
                align-items: center !important;
                gap: 18px !important;
            }
            .laporan-donut-wrap > div {
                width: 100%;
            }
            .laporan-table-min {
                min-width: 580px;
            }
            /* Penjualan Hari Ini: muat rapi 4 kolom di layar HP tanpa terpotong */
            .laporan-sales-head,
            .laporan-sales-row {
                min-width: 0 !important;
                grid-template-columns: 46px minmax(0, 1fr) auto auto !important;
                gap: 8px !important;
                padding: 11px 14px !important;
            }
            .laporan-sales-head span {
                font-size: 10px !important;
                letter-spacing: 0.5px !important;
            }
            .laporan-sales-row span {
                font-size: 12.5px !important;
                white-space: nowrap;
            }
            .laporan-sales-row span:nth-child(2) {
                white-space: normal;
                word-break: break-word;
                line-height: 1.35;
            }
            /* Perubahan Stok & Laporan Stok: tampilan kartu ringkas di mobile */
            .laporan-stok-head {
                display: none !important;
            }
            .laporan-stok-row {
                min-width: 0 !important;
                grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
                gap: 8px 6px !important;
                padding: 14px 14px !important;
            }
            .laporan-stok-row > :nth-child(1) {
                grid-column: 1 / 4;
                font-size: 13.5px !important;
                line-height: 1.35;
            }
            .laporan-stok-row > :nth-child(6) {
                grid-column: 4;
                grid-row: 1;
                justify-self: end !important;
                padding: 3px 10px !important;
                font-size: 11px !important;
            }
            .laporan-stok-row > :nth-child(2),
            .laporan-stok-row > :nth-child(3),
            .laporan-stok-row > :nth-child(4),
            .laporan-stok-row > :nth-child(5) {
                grid-row: 2;
                text-align: center !important;
                background: #f8fafc;
                border: 1px solid #eceef2;
                border-radius: 10px;
                padding: 6px 4px;
                font-size: 12.5px !important;
                display: flex;
                flex-direction: column;
                gap: 2px;
            }
            .laporan-stok-row > :nth-child(2)::before { content: 'Awal'; font-size: 10px; font-weight: 700; color: #64748b; }
            .laporan-stok-row > :nth-child(3)::before { content: 'Masuk'; font-size: 10px; font-weight: 700; color: #64748b; }
            .laporan-stok-row > :nth-child(4)::before { content: 'Terjual'; font-size: 10px; font-weight: 700; color: #64748b; }
            .laporan-stok-row > :nth-child(5)::before { content: 'Akhir'; font-size: 10px; font-weight: 700; color: #64748b; }
        }

        @media (max-width: 480px) {
            .laporan-kpi-row {
                grid-template-columns: 1fr !important;
            }
            .btn-unduh {
                width: 100%;
                justify-content: center;
            }
        }

        /* Media Print Styling (Hanya Tabel yang Muncul di PDF) */
        @media print {
            @page {
                margin: 0;
            }
            body {
                background: #ffffff !important;
                margin: 0 !important;
                padding: 12mm !important;
                box-sizing: border-box !important;
            }
            .sidebar-col,
            .laporan-top-header,
            .laporan-top-actions,
            .period-filter-row,
            .laporan-kpi-row,
            .laporan-print-hide,
            .btn-unduh,
            .top-right-owner button {
                display: none !important;
            }
            .layout-container {
                display: block !important;
                min-height: auto !important;
                background: #ffffff !important;
            }
            .main-content-col {
                background: #ffffff !important;
                padding: 0 !important;
                gap: 16px !important;
            }
            .laporan-mid-row {
                display: block !important;
            }
            .laporan-table-scroll {
                overflow: visible !important;
            }
            .laporan-table-min {
                min-width: 0 !important;
            }
            .laporan-stok-head,
            .laporan-stok-row {
                display: grid !important;
                grid-template-columns: minmax(0,2.2fr) repeat(4, minmax(0,1fr)) 96px !important;
                gap: 10px !important;
                padding: 10px 16px !important;
                align-items: center !important;
                page-break-inside: avoid;
                break-inside: avoid;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .laporan-stok-row > :nth-child(n) {
                grid-column: auto !important;
                grid-row: auto !important;
                font-size: 12.5px !important;
            }
            .laporan-stok-row > :nth-child(2),
            .laporan-stok-row > :nth-child(3),
            .laporan-stok-row > :nth-child(4),
            .laporan-stok-row > :nth-child(5) {
                display: block !important;
                text-align: right !important;
                background: transparent !important;
                border: none !important;
                border-radius: 0 !important;
                padding: 0 !important;
            }
            .laporan-stok-row > :nth-child(6) {
                justify-self: start !important;
                padding: 3px 11px !important;
                font-size: 11px !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .laporan-stok-row > :nth-child(n)::before {
                content: none !important;
            }
            .laporan-sales-head,
            .laporan-sales-row {
                display: grid !important;
                grid-template-columns: 64px minmax(0,2.4fr) 90px 110px !important;
                gap: 10px !important;
                padding: 10px 16px !important;
                align-items: center !important;
                page-break-inside: avoid;
                break-inside: avoid;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .laporan-sales-row span {
                font-size: 12.5px !important;
            }
        }
    </style>
</head>
<body>
@include('partials.sidebar-theme')

<div class="layout-container">

    <!-- ==========================================================================
       SIDEBAR (NAVBAR KIRI)
       ========================================================================== -->
    <div class="sidebar-col" style="width: 264px; flex: none; box-sizing: border-box; padding: 26px 18px; display: flex; flex-direction: column; gap: 22px; background: #ffffff; border-right: 1px solid #e2e8f0; box-shadow: 2px 0 16px rgba(8, 38, 83, 0.04); min-height: 100vh; position: sticky; top: 0; height: 100vh; overflow-y: auto;">
        
        <!-- Brand Logo Header (Sesuai Gambar 2) -->
        <div class="sidebar-brand" style="display: flex; align-items: center; gap: 12px; padding: 0 6px">
            <div class="brand-logo-squircle" style="width: 44px; height: 44px; display: flex; align-items: center; justify-content: center; border: 2px solid #D4AF37; border-radius: 14px; background: #7F1D1D; box-shadow: 0 0 15px rgba(212, 175, 55, 0.35);">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#D4AF37" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M13 2 4 14h7l-1 8 9-12h-7z"></path>
                </svg>
            </div>
            <div style="display: flex; flex-direction: column; gap: 5px; white-space: nowrap;">
                <span class="brand-badge-top" style="font-family: 'Outfit', sans-serif; font-size: 11px; font-weight: 800; letter-spacing: 1.5px; color: #082653; line-height: 1.1;">TOKO LISTRIK</span>
                <span class="brand-name-main" style="font-family: 'Outfit', sans-serif; font-size: 16.5px; font-weight: 800; line-height: 1.1; letter-spacing: -0.2px; color: #991B1B;">Sinar Sejahtera</span>
            </div>
        </div>

        <div class="sidebar-divider" style="height: 1px; background: #e2e8f0"></div>

        <span class="menu-heading" style="padding: 0 6px; font-size: 11px; font-weight: 700; letter-spacing: 2px; color: #64748b">MENU UTAMA</span>

        <!-- Menu List -->
        <div style="display: flex; flex-direction: column; gap: 6px">
            <!-- 1. Dashboard -->
            <a href="{{ route('dashboard') }}" class="sidebar-link">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 11 12 3l9 8"></path>
                    <path d="M5 10v10h14V10"></path>
                </svg>
                Dashboard
            </a>

            <!-- 2. Profil & Informasi Toko -->
            <a href="{{ route('profil-toko') }}" class="sidebar-link">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M4 9 5.500 4h13L20 9"></path>
                    <path d="M4 9a2.700 2.700 0 0 0 5.300 0 2.700 2.700 0 0 0 5.400 0A2.700 2.700 0 0 0 20 9"></path>
                    <path d="M5 12v8h14v-8"></path>
                </svg>
                Profil &amp; Informasi Toko
            </a>

            <!-- 3. Data Barang -->
            <a href="{{ route('produk.index') }}" class="sidebar-link">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M21 8 12 3 3 8v8l9 5 9-5z"></path>
                    <path d="m3 8 9 5 9-5M12 13v8"></path>
                </svg>
                Data Barang
            </a>

            <!-- 4. Barang Masuk -->
            <a href="{{ route('barang-masuk.create') }}" class="sidebar-link">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 3v12M7 10l5 5 5-5"></path>
                    <path d="M4 17v3h16v-3"></path>
                </svg>
                Barang Masuk
            </a>

            <!-- 5. Penjualan -->
            <a href="{{ route('penjualan.index') }}" class="sidebar-link">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="9" cy="20" r="1.500"></circle>
                    <circle cx="18" cy="20" r="1.500"></circle>
                    <path d="M2 3h3l2.500 12h11L21 7H6"></path>
                </svg>
                Penjualan
            </a>

            <!-- 6. Laporan Stok & Penjualan (ACTIVE) -->
            <a href="{{ route('laporan.index') }}" class="sidebar-link active">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M4 20V10M10 20V4M16 20v-7M22 20H2"></path>
                </svg>
                Laporan Stok &amp; Penjualan
            </a>

            <!-- 7. Moderasi Rating & Ulasan-->
            <a href="{{ route('moderasi-ulasan') }}" class="sidebar-link">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m12 3 2.700 5.600 6.100.8-4.500 4.300 1.100 6.100L12 17l-5.400 2.800 1.100-6.100L3.200 9.400l6.100-.8z"></path>
                </svg>
                Moderasi Rating &amp; Ulasan
            </a>
        </div>

        <!-- Logout Button -->
        <div style="margin-top: auto; padding-top: 10px;">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="sidebar-logout-btn">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#ff9b9b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"></path>
                    </svg>
                    Logout
                </button>
            </form>
        </div>
    </div>

    <!-- ==========================================================================
       MAIN CONTENT
       ========================================================================== -->
    <div class="main-content-col" style="flex: 1; min-width: 0; box-sizing: border-box; padding: 28px 32px; display: flex; flex-direction: column; gap: 18px">

        <!-- Top Header: Title & Owner Profile -->
        <div class="laporan-top-header" style="display: flex; align-items: center; justify-content: space-between; gap: 16px">
            <div style="flex: 1; min-width: 0; display: flex; flex-direction: column; gap: 2px">
                <h1 style="margin: 0; font-family: 'Poppins', sans-serif; font-size: 26px; font-weight: 800; color: #14161b">Laporan Stok &amp; Penjualan</h1>
                <span style="font-size: 14px; color: #5b616e">Pantau pergerakan stok dan performa penjualan toko</span>
            </div>

            <!-- Top Right Profile Component -->
            <div class="laporan-top-actions" style="display: flex; align-items: center; gap: 18px">
                <a href="{{ route('publik.index') }}" target="_blank" class="laporan-public-btn" style="padding: 10px 18px; border-radius: 12px; background: #ffffff; border: 1px solid #e6e8ec; font-size: 13px; font-weight: 700; color: #14161b; display: inline-flex; align-items: center; gap: 8px;">
                    Lihat website publik
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6M15 3h6v6M10 14 21 3"/></svg>
                </a>

                <a href="{{ route('moderasi-ulasan') }}" class="owner-notif-btn" aria-label="Notifikasi ulasan" title="Notifikasi Ulasan">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#14161b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9M13.700 21a2 2 0 0 1-3.400 0"></path>
                    </svg>
                    <span class="notif-badge-dot owner-notif-dot"></span>
                </a>

                <div class="laporan-top-divider" style="width: 1px; height: 36px; background: #E2E8F0"></div>

                <!-- Profil Owner (Persis Gambar 2) -->
                <div style="display: flex; align-items: center; gap: 12px">
                    <div style="display: flex; flex-direction: column; align-items: flex-end; gap: 2px">
                        <span style="font-size: 15px; font-weight: 700; line-height: 1.2; color: #082653">Hubaib Shiddiq</span>
                        <span style="padding: 2px 10px; border-radius: 20px; background: #ffd0d6; font-size: 11px; font-weight: 800; letter-spacing: 0.8px; color: #8c1226; display: inline-block;">OWNER</span>
                    </div>
                    <div style="width: 44px; height: 44px; display: flex; align-items: center; justify-content: center; border-radius: 50%; background: #142852; font-family: 'Poppins', sans-serif; font-size: 15px; font-weight: 800; color: #ffffff; box-shadow: 0 2px 8px rgba(20, 40, 82, 0.2);">
                        HS
                    </div>
                </div>
            </div>
        </div>

        <!-- Period Filter Row & Download Button -->
        <div class="period-filter-row" style="display: flex; align-items: center; justify-content: space-between; gap: 16px">
            <div class="laporan-period-tabs" style="display: flex; gap: 4px; padding: 4px; border: 1px solid #e6e8ec; border-radius: 16px; background: #ffffff">
                <a href="{{ route('laporan.index', ['periode' => 'hari_ini']) }}" class="period-tab-btn {{ $periode === 'hari_ini' ? 'active' : '' }}">Hari Ini</a>
                <a href="{{ route('laporan.index', ['periode' => 'minggu_ini']) }}" class="period-tab-btn {{ $periode === 'minggu_ini' ? 'active' : '' }}">Minggu Ini</a>
                <a href="{{ route('laporan.index', ['periode' => 'bulan_ini']) }}" class="period-tab-btn {{ $periode === 'bulan_ini' ? 'active' : '' }}">Bulan Ini</a>
            </div>

            <div class="laporan-period-actions" style="display: flex; align-items: center; gap: 12px">
                <span style="font-size: 13px; color: #5b616e">{{ $dateLabel }}</span>
                <button type="button" class="btn-unduh" onclick="window.print()" title="Cetak atau Unduh Laporan (PDF)">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 4v12M7 11l5 5 5-5"></path>
                        <path d="M4 18v2h16v-2"></path>
                    </svg>
                    Unduh Laporan
                </button>
            </div>
        </div>

        <!-- 4 KPI Stat Cards Row -->
        <div class="laporan-kpi-row" style="display: flex; gap: 14px">
            <!-- 1. Total Omzet -->
            <div style="flex: 1; min-width: 0; box-sizing: border-box; padding: 18px 20px; display: flex; flex-direction: column; gap: 6px; border: 1px solid #e6e8ec; border-radius: 18px; background: #ffffff">
                <div style="display: flex; align-items: center; justify-content: space-between">
                    <span style="font-size: 12px; font-weight: 700; letter-spacing: 1px; color: #4a505c">{{ $kpi['omzet_title'] }}</span>
                    <div style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; border-radius: 11px; background: {{ $kpi['omzet_icon_bg'] }}">
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="{{ $kpi['omzet_icon_stroke'] }}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 7a2 2 0 0 1 2-2h13v4"></path>
                            <path d="M3 7v11a2 2 0 0 0 2 2h15V9H5a2 2 0 0 1-2-2z"></path>
                            <circle cx="16.500" cy="14.500" r="1.200"></circle>
                        </svg>
                    </div>
                </div>
                <span style="font-family: 'Poppins', sans-serif; font-size: 26px; font-weight: 800; line-height: 1.2; color: #14161b">Rp {{ number_format($kpi['total_omzet'], 0, ',', '.') }}</span>
                <span style="align-self: flex-start; padding: 3px 10px; border-radius: 20px; background: {{ $kpi['omzet_badge_bg'] }}; font-size: 12px; font-weight: 700; color: {{ $kpi['omzet_badge_color'] }}">{{ $kpi['omzet_growth'] }}</span>
            </div>

            <!-- 2. Estimasi Laba Bersih -->
            <div style="flex: 1; min-width: 0; box-sizing: border-box; padding: 18px 20px; display: flex; flex-direction: column; gap: 6px; border: 1px solid #e6e8ec; border-radius: 18px; background: #ffffff">
                <div style="display: flex; align-items: center; justify-content: space-between">
                    <span style="font-size: 12px; font-weight: 700; letter-spacing: 1px; color: #4a505c">ESTIMASI LABA BERSIH</span>
                    <div style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; border-radius: 11px; background: {{ $kpi['margin_icon_bg'] }}">
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="{{ $kpi['margin_icon_stroke'] }}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="9"></circle>
                            <path d="M12 7v10M9.500 9.500c0-1 1-1.500 2.500-1.500s2.500.7 2.500 1.700-1 1.500-2.500 1.800-2.500.8-2.500 1.800 1 1.700 2.500 1.700 2.500-.5 2.500-1.500"></path>
                        </svg>
                    </div>
                </div>
                <span style="font-family: 'Poppins', sans-serif; font-size: 26px; font-weight: 800; line-height: 1.2; color: #14161b">Rp {{ number_format($kpi['estimasi_laba'], 0, ',', '.') }}</span>
                <span style="align-self: flex-start; padding: 3px 10px; border-radius: 20px; background: {{ $kpi['margin_badge_bg'] }}; font-size: 12px; font-weight: 700; color: {{ $kpi['margin_badge_color'] }}">{{ $kpi['margin'] }}</span>
            </div>

            <!-- 3. Transaksi -->
            <div style="flex: 1; min-width: 0; box-sizing: border-box; padding: 18px 20px; display: flex; flex-direction: column; gap: 6px; border: 1px solid #e6e8ec; border-radius: 18px; background: #ffffff">
                <div style="display: flex; align-items: center; justify-content: space-between">
                    <span style="font-size: 12px; font-weight: 700; letter-spacing: 1px; color: #4a505c">TRANSAKSI</span>
                    <div style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; border-radius: 11px; background: {{ $kpi['transaksi_icon_bg'] }}">
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="{{ $kpi['transaksi_icon_stroke'] }}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="9" cy="20" r="1.500"></circle>
                            <circle cx="18" cy="20" r="1.500"></circle>
                            <path d="M2 3h3l2.500 12h11L21 7H6"></path>
                        </svg>
                    </div>
                </div>
                <span style="font-family: 'Poppins', sans-serif; font-size: 26px; font-weight: 800; line-height: 1.2; color: #14161b">{{ $kpi['transaksi'] }}</span>
                <span style="align-self: flex-start; padding: 3px 10px; border-radius: 20px; background: {{ $kpi['transaksi_badge_bg'] }}; font-size: 12px; font-weight: 700; color: {{ $kpi['transaksi_badge_color'] }}">{{ $kpi['transaksi_desc'] }}</span>
            </div>

            <!-- 4. Barang Terjual -->
            <div style="flex: 1; min-width: 0; box-sizing: border-box; padding: 18px 20px; display: flex; flex-direction: column; gap: 6px; border: 1px solid #e6e8ec; border-radius: 18px; background: #ffffff">
                <div style="display: flex; align-items: center; justify-content: space-between">
                    <span style="font-size: 12px; font-weight: 700; letter-spacing: 1px; color: #4a505c">BARANG TERJUAL</span>
                    <div style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; border-radius: 11px; background: {{ $kpi['barang_terjual_icon_bg'] }}">
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="{{ $kpi['barang_terjual_icon_stroke'] }}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21 8 12 3 3 8v8l9 5 9-5z"></path>
                            <path d="m3 8 9 5 9-5M12 13v8"></path>
                        </svg>
                    </div>
                </div>
                <span style="font-family: 'Poppins', sans-serif; font-size: 26px; font-weight: 800; line-height: 1.2; color: #14161b">{{ $kpi['barang_terjual'] }}</span>
                <span style="font-size: 12px; color: #5b616e">{{ $kpi['barang_terjual_desc'] }}</span>
            </div>
        </div>

        @if($periode === 'hari_ini')
            <!-- ==============================================================
                 TAMPILAN KHUSUS HARI INI (PERSIS MOCKUP TERBARU)
                 ============================================================== -->
            
            <!-- Middle Row: Penjualan Hari Ini & Barang Terjual Hari Ini -->
            <div class="laporan-mid-row" style="display: flex; gap: 20px; align-items: stretch">

                <!-- Card Kiri: Penjualan Hari Ini (Tabel Transaksi Jam, Barang, Jumlah, Total) -->
                <div style="flex: 1.5; min-width: 0; overflow: hidden; border: 1px solid #e6e8ec; border-radius: 22px; background: #ffffff">
                    <div style="display: flex; align-items: center; justify-content: space-between; padding: 20px 24px 14px">
                        <h2 style="margin: 0; font-family: 'Poppins', sans-serif; font-size: 17px; font-weight: 700; color: #14161b">Penjualan hari ini</h2>
                        <span style="font-size: 13px; color: #5b616e">{{ count($penjualanHariIni) }} transaksi</span>
                    </div>

                    <div class="laporan-table-scroll">
                        <!-- Header Grid -->
                        <div class="laporan-table-min laporan-sales-head" style="display: grid; grid-template-columns: 80px minmax(0,2.4fr) 110px 130px; gap: 12px; padding: 12px 20px; background: #f4f5f7">
                            <span style="font-size: 11px; font-weight: 700; letter-spacing: 1.5px; color: #4a505c">JAM</span>
                            <span style="font-size: 11px; font-weight: 700; letter-spacing: 1.5px; color: #4a505c">BARANG</span>
                            <span style="font-size: 11px; font-weight: 700; letter-spacing: 1.5px; color: #4a505c; text-align: right">JUMLAH</span>
                            <span style="font-size: 11px; font-weight: 700; letter-spacing: 1.5px; color: #4a505c; text-align: right">TOTAL</span>
                        </div>

                        <!-- Transaction Rows -->
                        @forelse($penjualanHariIni as $trx)
                            <div class="laporan-table-min laporan-sales-row" style="display: grid; grid-template-columns: 80px minmax(0,2.4fr) 110px 130px; align-items: center; gap: 12px; padding: 14px 20px; border-top: 1px solid #eceef2">
                                <span style="font-size: 13px; font-weight: 700; color: #082653">{{ $trx['jam'] }}</span>
                                <span style="font-size: 14px; font-weight: 600; color: #14161b">{{ $trx['barang'] }}</span>
                                <span style="text-align: right; font-size: 14px; color: #3d4350">{{ $trx['jumlah'] }}</span>
                                <span style="text-align: right; font-size: 14px; font-weight: 700; color: #14161b">{{ $trx['total'] }}</span>
                            </div>
                        @empty
                            <div style="padding: 32px 20px; text-align: center; color: #64748b; font-size: 13.5px; border-top: 1px solid #eceef2;">
                                Belum ada transaksi penjualan pada periode ini.
                            </div>
                        @endforelse
                    </div>

                    <!-- Total Hari Ini Footer -->
                    <div style="display: flex; align-items: center; justify-content: space-between; padding: 16px 20px; border-top: 2px solid #14161b">
                        <span style="font-size: 15px; font-weight: 700; color: #14161b">Total hari ini</span>
                        <span style="font-family: 'Poppins', sans-serif; font-size: 20px; font-weight: 800; color: #14161b">{{ $penjualanHariIniTotal }}</span>
                    </div>
                </div>

                <!-- Card Kanan: Barang Terjual Hari Ini (3 Jenis) -->
                <div class="laporan-print-hide" style="flex: 1; min-width: 0; box-sizing: border-box; padding: 22px 24px; display: flex; flex-direction: column; gap: 14px; border: 1px solid #e6e8ec; border-radius: 22px; background: #ffffff">
                    <div style="display: flex; align-items: center; justify-content: space-between">
                        <h2 style="margin: 0; font-family: 'Poppins', sans-serif; font-size: 17px; font-weight: 700; color: #14161b">Barang terjual hari ini</h2>
                        <span style="font-size: 13px; color: #5b616e">{{ count($barangTerjualHariIni) }} jenis</span>
                    </div>

                    <div style="display: flex; flex-direction: column">
                        @forelse($barangTerjualHariIni as $item)
                            <div style="display: flex; align-items: center; gap: 14px; padding: 12px 0; border-top: 1px solid #eceef2">
                                <div style="width: 34px; height: 34px; flex: none; display: flex; align-items: center; justify-content: center; border-radius: 50%; background: {{ $item['rank'] === 1 ? '#082653' : ($item['rank'] === 2 ? '#082653' : '#eff5ff') }}; font-size: 14px; font-weight: 800; color: {{ $item['rank'] <= 2 ? '#ffffff' : '#082653' }}">
                                    {{ $item['rank'] }}
                                </div>
                                <div style="flex: 1; min-width: 0; display: flex; flex-direction: column">
                                    <span style="font-size: 14px; font-weight: 700; color: #14161b">{{ $item['nama'] }}</span>
                                    <span style="font-size: 12px; color: #5b616e">{{ $item['terjual'] }}</span>
                                </div>
                                <span style="font-size: 14px; font-weight: 700; color: #14161b">{{ $item['omzet'] }}</span>
                            </div>
                        @empty
                            <div style="padding: 28px 0; text-align: center; color: #64748b; font-size: 13px; border-top: 1px solid #eceef2;">
                                Belum ada barang terjual.
                            </div>
                        @endforelse
                    </div>
                </div>

            </div>

            <!-- Bottom Section: Perubahan Stok Hari Ini Table -->
            <div style="overflow: hidden; border: 1px solid #e6e8ec; border-radius: 22px; background: #ffffff">
                <div style="display: flex; align-items: center; justify-content: space-between; padding: 20px 24px 14px">
                    <h2 style="margin: 0; font-family: 'Poppins', sans-serif; font-size: 17px; font-weight: 700; color: #14161b">Perubahan stok hari ini</h2>
                    <span style="font-size: 13px; color: #5b616e">Barang yang bergerak hari ini</span>
                </div>

                <div class="laporan-table-scroll">
                    <!-- Table Header Grid -->
                    <div class="laporan-table-min laporan-stok-head" style="display: grid; grid-template-columns: minmax(0,2.2fr) repeat(4, minmax(0,1fr)) 120px; gap: 12px; padding: 12px 20px; background: #f4f5f7">
                        <span style="font-size: 11px; font-weight: 700; letter-spacing: 1.5px; color: #4a505c">BARANG</span>
                        <span style="font-size: 11px; font-weight: 700; letter-spacing: 1.5px; color: #4a505c; text-align: right">STOK AWAL</span>
                        <span style="font-size: 11px; font-weight: 700; letter-spacing: 1.5px; color: #4a505c; text-align: right">MASUK</span>
                        <span style="font-size: 11px; font-weight: 700; letter-spacing: 1.5px; color: #4a505c; text-align: right">TERJUAL</span>
                        <span style="font-size: 11px; font-weight: 700; letter-spacing: 1.5px; color: #4a505c; text-align: right">STOK AKHIR</span>
                        <span style="font-size: 11px; font-weight: 700; letter-spacing: 1.5px; color: #4a505c">STATUS</span>
                    </div>

                    <!-- Table Rows Grid -->
                    @forelse($perubahanStok as $row)
                        <div class="laporan-table-min laporan-stok-row" style="display: grid; grid-template-columns: minmax(0,2.2fr) repeat(4, minmax(0,1fr)) 120px; align-items: center; gap: 12px; padding: 14px 20px; border-top: 1px solid #eceef2">
                            <span style="font-size: 14px; font-weight: 600; color: #14161b">{{ $row['barang'] }}</span>
                            <span style="text-align: right; font-size: 14px; font-weight: 500; color: #14161b">{{ $row['stok_awal'] }}</span>
                            
                            <!-- Masuk -->
                            <span style="text-align: right; font-size: 14px; font-weight: 500; color: {{ $row['masuk'] > 0 ? '#0f7a47' : '#5b616e' }}">
                                {{ $row['masuk'] > 0 ? '+' . $row['masuk'] : '0' }}
                            </span>

                            <!-- Terjual -->
                            <span style="text-align: right; font-size: 14px; font-weight: 500; color: #991B1B">
                                {{ $row['terjual'] }}
                            </span>

                            <!-- Stok Akhir -->
                            <span style="text-align: right; font-size: 14px; font-weight: 700; color: #14161b">
                                {{ $row['stok_akhir'] }}
                            </span>

                            <!-- Status Badge -->
                            <span style="justify-self: start; padding: 4px 14px; border-radius: 20px; background: {{ $row['status_bg'] }}; font-size: 12px; font-weight: 700; color: {{ $row['status_color'] }}">
                                {{ $row['status'] }}
                            </span>
                        </div>
                    @empty
                        <div style="padding: 32px 20px; text-align: center; color: #64748b; font-size: 13.5px; border-top: 1px solid #eceef2;">
                            Belum ada riwayat pergerakan stok barang hari ini.
                        </div>
                    @endforelse
                </div>
            </div>

        @else
            <!-- ==============================================================
                 TAMPILAN MINGGU INI & BULAN INI (DENGAN DONUT CHART)
                 ============================================================== -->
            
            <!-- Middle Row: Omzet 7 Hari Terakhir & Produk Terlaris -->
            <div class="laporan-mid-row laporan-print-hide" style="display: flex; gap: 20px; align-items: stretch">

                <!-- Card Kiri: Omzet 7 hari terakhir (Donut Chart & Legend) -->
                <div style="flex: 1.4; min-width: 0; box-sizing: border-box; padding: 22px 24px; display: flex; flex-direction: column; gap: 14px; border: 1px solid #e6e8ec; border-radius: 22px; background: #ffffff">
                    <div style="display: flex; align-items: center; justify-content: space-between">
                        <h2 style="margin: 0; font-family: 'Poppins', sans-serif; font-size: 17px; font-weight: 700; color: #14161b">Omzet 7 hari terakhir</h2>
                        <span style="font-size: 13px; color: #5b616e">{{ $donutRataRata }}</span>
                    </div>

                    <div class="laporan-donut-wrap" style="display: flex; align-items: center; gap: 26px">
                        @if(!empty($donutSegments))
                            <!-- SVG Donut Chart -->
                            <svg width="210" height="210" viewBox="0 0 200 200" role="img" aria-label="Diagram lingkaran omzet" style="flex: none">
                                <defs>
                                    <mask id="donutSweepMask">
                                        <circle class="donut-sweep-circle" cx="100" cy="100" r="76" fill="none" stroke="#ffffff" stroke-width="38" transform="rotate(-90 100 100)"></circle>
                                    </mask>
                                </defs>

                                <!-- Track Circle Background -->
                                <circle cx="100" cy="100" r="76" fill="none" stroke="#f1f2f4" stroke-width="30"></circle>

                                <!-- Segmen Donut Senin s/d Minggu (Animasi Berputar Mengisi Saat Dibuka) -->
                                <g mask="url(#donutSweepMask)">
                                    @foreach($donutSegments as $seg)
                                        <circle class="donut-segment" cx="100" cy="100" r="76" fill="none" stroke="{{ $seg['color'] }}" stroke-width="30" stroke-dasharray="{{ $seg['dasharray'] }}" stroke-dashoffset="{{ $seg['dashoffset'] }}" transform="rotate(-90 100 100)">
                                            <title>{{ $seg['hari'] }}: {{ $seg['nominal'] }} ({{ $seg['persen'] }})</title>
                                        </circle>
                                    @endforeach
                                </g>

                                <!-- Center Text -->
                                <text x="100" y="98" text-anchor="middle" font-family="'Poppins', sans-serif" font-size="21" font-weight="800" fill="#14161b">{{ $donutTotal }}</text>
                                <text x="100" y="119" text-anchor="middle" font-family="'Inter', sans-serif" font-size="12" fill="#5b616e">7 hari terakhir</text>
                            </svg>

                            <!-- Legend List Breakdown -->
                            <div style="flex: 1; min-width: 0; display: flex; flex-direction: column">
                                @foreach($donutSegments as $seg)
                                    <div style="display: flex; align-items: center; gap: 10px; padding: 8px 0; border-top: 1px solid #eceef2">
                                        <span style="width: 12px; height: 12px; flex: none; border-radius: 4px; background: {{ $seg['color'] }}; border: 1px solid rgba(20,22,27,0.12)"></span>
                                        <span style="flex: 1; display: flex; align-items: center; gap: 8px; font-size: 14px; {{ $seg['is_highest'] ? 'font-weight: 700; color: #14161b' : 'font-weight: 600; color: #14161b' }}">
                                            {{ $seg['hari'] }}
                                            @if($seg['is_highest'])
                                                <span style="padding: 2px 8px; border-radius: 20px; background: #eff5ff; font-size: 11px; font-weight: 700; color: #082653">Tertinggi</span>
                                            @endif
                                        </span>
                                        <span style="font-size: 13px; color: #5b616e">{{ $seg['nominal'] }}</span>
                                        <span style="width: 40px; text-align: right; font-size: 14px; font-weight: 700; color: #14161b">{{ $seg['persen'] }}</span>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div style="padding: 40px 16px; width: 100%; text-align: center; color: #64748b; font-size: 13.5px;">
                                Belum ada data transaksi penjualan pada periode ini.
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Card Kanan: Produk terlaris (3 teratas) -->
                <div style="flex: 1; min-width: 0; box-sizing: border-box; padding: 22px 24px; display: flex; flex-direction: column; gap: 14px; border: 1px solid #e6e8ec; border-radius: 22px; background: #ffffff">
                    <div style="display: flex; align-items: center; justify-content: space-between">
                        <h2 style="margin: 0; font-family: 'Poppins', sans-serif; font-size: 17px; font-weight: 700; color: #14161b">Produk terlaris</h2>
                        <span style="font-size: 13px; color: #5b616e">{{ count($produkTerlaris) }} teratas</span>
                    </div>

                    <div style="display: flex; flex-direction: column">
                        @forelse($produkTerlaris as $item)
                            <div style="display: flex; align-items: center; gap: 14px; padding: 12px 0; border-top: 1px solid #eceef2">
                                <div style="width: 34px; height: 34px; flex: none; display: flex; align-items: center; justify-content: center; border-radius: 50%; background: {{ $item['rank'] === 1 ? '#082653' : ($item['rank'] === 2 ? '#082653' : '#eff5ff') }}; font-size: 14px; font-weight: 800; color: {{ $item['rank'] <= 2 ? '#ffffff' : '#082653' }}">
                                    {{ $item['rank'] }}
                                </div>
                                <div style="flex: 1; min-width: 0; display: flex; flex-direction: column">
                                    <span style="font-size: 14px; font-weight: 700; color: #14161b">{{ $item['nama'] }}</span>
                                    <span style="font-size: 12px; color: #5b616e">{{ $item['terjual'] }}</span>
                                </div>
                                <span style="font-size: 14px; font-weight: 700; color: #14161b">{{ $item['omzet'] }}</span>
                            </div>
                        @empty
                            <div style="padding: 28px 0; text-align: center; color: #64748b; font-size: 13px; border-top: 1px solid #eceef2;">
                                Belum ada produk terjual.
                            </div>
                        @endforelse
                    </div>
                </div>

            </div>

            <!-- Bottom Section: Laporan Stok Table -->
            <div style="overflow: hidden; border: 1px solid #e6e8ec; border-radius: 22px; background: #ffffff">
                <div style="display: flex; align-items: center; justify-content: space-between; padding: 20px 24px 14px">
                    <h2 style="margin: 0; font-family: 'Poppins', sans-serif; font-size: 17px; font-weight: 700; color: #14161b">Laporan stok</h2>
                    <span style="font-size: 13px; color: #5b616e">Pergerakan stok bulan ini</span>
                </div>

                <div class="laporan-table-scroll">
                    <!-- Table Header Grid -->
                    <div class="laporan-table-min laporan-stok-head" style="display: grid; grid-template-columns: minmax(0,2.2fr) repeat(4, minmax(0,1fr)) 120px; gap: 12px; padding: 12px 20px; background: #f4f5f7">
                        <span style="font-size: 11px; font-weight: 700; letter-spacing: 1.5px; color: #4a505c">BARANG</span>
                        <span style="font-size: 11px; font-weight: 700; letter-spacing: 1.5px; color: #4a505c; text-align: right">STOK AWAL</span>
                        <span style="font-size: 11px; font-weight: 700; letter-spacing: 1.5px; color: #4a505c; text-align: right">MASUK</span>
                        <span style="font-size: 11px; font-weight: 700; letter-spacing: 1.5px; color: #4a505c; text-align: right">TERJUAL</span>
                        <span style="font-size: 11px; font-weight: 700; letter-spacing: 1.5px; color: #4a505c; text-align: right">STOK AKHIR</span>
                        <span style="font-size: 11px; font-weight: 700; letter-spacing: 1.5px; color: #4a505c">STATUS</span>
                    </div>

                    <!-- Table Rows Grid -->
                    @forelse($laporanStok as $row)
                        <div class="laporan-table-min laporan-stok-row" style="display: grid; grid-template-columns: minmax(0,2.2fr) repeat(4, minmax(0,1fr)) 120px; align-items: center; gap: 12px; padding: 14px 20px; border-top: 1px solid #eceef2">
                        <span style="font-size: 14px; font-weight: 600; color: #14161b">{{ $row['barang'] }}</span>
                        <span style="text-align: right; font-size: 14px; font-weight: 500; color: #14161b">{{ $row['stok_awal'] }}</span>
                        
                        <!-- Masuk -->
                        <span style="text-align: right; font-size: 14px; font-weight: 500; color: {{ $row['masuk'] > 0 ? '#0f7a47' : '#5b616e' }}">
                            {{ $row['masuk'] > 0 ? '+' . $row['masuk'] : '0' }}
                        </span>

                        <!-- Terjual -->
                        <span style="text-align: right; font-size: 14px; font-weight: 500; color: {{ $row['terjual'] > 0 ? '#991B1B' : '#5b616e' }}">
                            {{ $row['terjual'] > 0 ? '-' . $row['terjual'] : '0' }}
                        </span>

                        <!-- Stok Akhir -->
                        <span style="text-align: right; font-size: 14px; font-weight: 700; color: {{ $row['status'] === 'Menipis' ? '#991B1B' : '#14161b' }}">
                            {{ $row['stok_akhir'] }}
                        </span>

                        <!-- Status Badge -->
                        <span style="justify-self: start; padding: 4px 14px; border-radius: 20px; background: {{ $row['status_bg'] }}; font-size: 12px; font-weight: 700; color: {{ $row['status_color'] }}">
                            {{ $row['status'] }}
                        </span>
                    </div>
                @empty
                    <div style="padding: 32px 20px; text-align: center; color: #64748b; font-size: 13.5px; border-top: 1px solid #eceef2;">
                        Belum ada data stok barang.
                    </div>
                @endforelse
                </div>
            </div>
        @endif

    </div>

</div>

</body>
</html>
