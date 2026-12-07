<!DOCTYPE html>
<html lang="id">
<head><link rel="icon" type="image/png" href="{{ asset('images/Logo sinar sejahtera.png') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Listrik Sinar Sejahtera Parepare</title>

    <!-- Google Fonts: Inter & Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">

    <style>
        /* ==========================================================================
           RESET & VARIABEL DESAIN (PERSIS REFERENSI ARTBOARD)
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
            --navy-deep: #082653;
            --orange: #082653;
            --orange-soft: #eff5ff;
            --orange-warm: #f8fbff;
            --orange-border: #dbeafe;
            --orange-text: #082653;
            --text-dark: #14161b;
            --text-muted: #5b616e;
            --text-slate: #3d4350;
            --border-card: #e6e8ec;
            --green: #0f7a47;
            --green-light: #e8f5e9;
            --red: #991B1B;
            --red-light: #fff7f6;
            --red-border: #f2b8b3;
            --font-heading: 'Poppins', sans-serif;
            --font-body: 'Inter', sans-serif;
        }

        body {
            font-family: var(--font-body);
            background: var(--bg-page);
            color: var(--text-dark);
            min-height: 100vh;
            display: flex;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button {
            font-family: inherit;
        }

        /* ==========================================================================
           LAYOUT CONTAINER
           ========================================================================== */
        .app-layout {
            display: flex;
            width: 100%;
            min-height: 100vh;
        }

        /* ==========================================================================
           SIDEBAR OWNER (PERSIS DASHBOARD & REFERENSI ARTBOARD)
           ========================================================================== */
        .sidebar {
            width: 264px;
            flex: 0 0 264px;
            background: var(--sidebar-bg);
            border-right: 1px solid #e2e8f0;
            box-shadow: 2px 0 16px rgba(8, 38, 83, 0.04);
            padding: 26px 18px;
            display: flex;
            flex-direction: column;
            gap: 22px;
            min-height: 100vh;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
            z-index: 100;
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
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #991B1B;
            border-radius: 14px;
            background: #14161b;
            box-shadow: 0 0 18px rgba(153, 27, 27, 0.35);
            flex-shrink: 0;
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
            padding: 8px 14px;
            border-radius: 12px;
            line-height: 1.3;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 14px;
            font-weight: 600;
            color: #334155;
            transition: all 0.15s ease;
        }

        .nav-link-item svg {
            flex-shrink: 0;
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
            padding-top: 12px;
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
            font-weight: 700;
            color: #ff9b9b;
            background: rgba(255, 80, 80, 0.08);
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .btn-logout-sidebar svg {
            stroke: #ff9b9b !important;
        }

        .btn-logout-sidebar:hover {
            background: rgba(255, 80, 80, 0.16);
            border-color: #ff9b9b;
        }

        /* ==========================================================================
           MAIN CONTENT AREA
           ========================================================================== */
        .main-content {
            flex: 1;
            min-width: 0;
            padding: 28px 36px 40px;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        /* Top Header */
        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .page-title-wrap h1 {
            font-family: var(--font-heading);
            font-size: 26px;
            font-weight: 800;
            color: var(--text-dark);
            margin-bottom: 2px;
        }

        .page-title-wrap p {
            font-size: 14px;
            color: var(--text-muted);
        }

        .header-profile-wrap {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .btn-notif {
            position: relative;
            width: 44px;
            height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #E2E8F0;
            border-radius: 12px;
            background: #ffffff;
            cursor: pointer;
            transition: background 0.15s;
        }

        .btn-notif:hover {
            background: #fdfaf6;
        }

        .notif-badge-dot {
            position: absolute;
            top: 8px;
            right: 9px;
            width: 11px;
            height: 11px;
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

        /* Flash Message */
        .alert-toast {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 18px;
            border-radius: 14px;
            background: var(--green-light);
            border: 1px solid #a3e9c4;
            color: var(--green);
            font-weight: 600;
            font-size: 14px;
            animation: fadeIn 0.2s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-6px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* 4 Stat Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px;
        }

        .stat-card {
            box-sizing: border-box;
            padding: 18px 20px;
            display: flex;
            flex-direction: column;
            gap: 4px;
            border: 1px solid var(--border-card);
            border-radius: 18px;
            background: #ffffff;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -10px rgba(0, 0, 0, 0.08);
        }

        .stat-card.highlight {
            border-color: #dbeafe;
            background: #f8fbff;
        }

        .stat-label {
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1px;
            color: #4a505c;
            text-transform: uppercase;
        }

        .stat-value {
            font-family: var(--font-heading);
            font-size: 30px;
            font-weight: 800;
            line-height: 1.15;
            color: var(--text-dark);
        }

        .stat-card.highlight .stat-value {
            color: #082653;
        }

        .stat-value.val-green {
            color: var(--green);
        }

        .stat-value.val-red {
            color: var(--red);
        }

        .stat-desc {
            font-size: 12px;
            color: var(--text-muted);
        }

        /* Filter Tabs */
        .filter-tabs-bar {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .filter-tab {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 18px;
            border: 1px solid #d8dbe1;
            border-radius: 12px;
            background: #ffffff;
            font-size: 14px;
            font-weight: 600;
            color: #3d4350;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .filter-tab:hover {
            border-color: #082653;
            color: #082653;
            background: #eff5ff;
        }

        .filter-tab.active {
            background: #082653;
            border-color: #082653;
            color: #ffffff;
            font-weight: 700;
            box-shadow: 0 4px 12px rgba(8, 38, 83, 0.2);
        }

        .badge-count {
            padding: 1px 8px;
            border-radius: 20px;
            font-size: 12px;
            color: #5b616e;
            background: #f1f2f4;
            transition: all 0.15s ease;
        }

        .filter-tab.active .badge-count {
            background: #082653;
            color: #ffffff;
            font-weight: 800;
        }

        /* ==========================================================================
           TWO COLUMN BODY (LEFT: MODERASI, RIGHT: PREVIEW PUBLIK)
           ========================================================================== */
        .moderation-columns {
            display: flex;
            gap: 22px;
            align-items: flex-start;
        }

        /* Left Column (Review Cards) */
        .review-list-col {
            flex: 1.6;
            min-width: 0;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .review-card {
            box-sizing: border-box;
            padding: 22px 24px;
            display: flex;
            flex-direction: column;
            gap: 14px;
            border: 1px solid var(--border-card);
            border-radius: 20px;
            background: #ffffff;
            box-shadow: 0 4px 16px -6px rgba(20, 22, 27, 0.04);
            transition: all 0.2s ease;
        }

        .review-card:hover {
            border-color: #cbd5e1;
            box-shadow: 0 10px 24px -10px rgba(20, 22, 27, 0.08);
        }

        .review-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .reviewer-info-group {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .reviewer-avatar-circle {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: linear-gradient(135deg, #082653 0%, #082653 100%);
            font-family: var(--font-heading);
            font-size: 16px;
            font-weight: 700;
            color: #ffffff;
            flex-shrink: 0;
            box-shadow: 0 2px 8px rgba(8, 38, 83, 0.15);
        }

        .reviewer-name-meta {
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        .reviewer-name-text {
            font-size: 15px;
            font-weight: 700;
            color: var(--text-dark);
        }

        .reviewer-stars-time {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .stars-row {
            display: inline-flex;
            gap: 2px;
        }

        .star-icon {
            width: 16px;
            height: 16px;
        }

        .review-time-text {
            font-size: 12px;
            color: var(--text-muted);
        }

        /* Status Badges */
        .status-badge {
            padding: 5px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .status-badge.badge-pending {
            background: #eff5ff;
            color: #082653;
            border: 1px solid #dbeafe;
        }

        .status-badge.badge-approved {
            background: var(--green-light);
            color: var(--green);
            border: 1px solid #a3e9c4;
        }

        .status-badge.badge-rejected {
            background: var(--red-light);
            color: var(--red);
            border: 1px solid #f9c5c2;
        }

        /* Review Comment */
        .review-text-content {
            font-size: 14px;
            line-height: 1.7;
            color: #2b2f38;
        }

        /* Metadata Strip (Phone & Address) */
        .review-meta-strip {
            display: flex;
            align-items: center;
            gap: 18px;
            flex-wrap: wrap;
            padding: 10px 14px;
            border-radius: 12px;
            background: #f4f5f7;
            font-size: 13px;
            color: var(--text-slate);
        }

        .meta-pill-item {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .meta-pill-item svg {
            stroke: #082653;
            flex-shrink: 0;
        }

        /* Action Buttons Row */
        .review-actions-row {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
            padding-top: 4px;
        }

        .btn-action {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 22px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .btn-reject {
            border: 1px solid var(--red-border);
            background: var(--red-light);
            color: var(--red);
        }

        .btn-reject:hover {
            background: #ffebe9;
            border-color: #e5938e;
            transform: translateY(-1px);
        }

        .btn-approve {
            border: 0;
            background: var(--green);
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(15, 122, 71, 0.2);
        }

        .btn-approve:hover {
            background: #0d6d3f;
            box-shadow: 0 6px 16px rgba(15, 122, 71, 0.3);
            transform: translateY(-1px);
        }

        .btn-reset-pending {
            border: 1.5px solid #64748b;
            background: #ffffff;
            color: #082653;
        }

        .btn-reset-pending:hover {
            background: #f1f5f9;
            border-color: #082653;
            color: #082653;
        }

        .btn-delete-review {
            border: 0;
            background: #b91c1c;
            color: #ffffff;
            padding: 10px 20px;
            box-shadow: 0 4px 12px rgba(185, 28, 28, 0.22);
        }

        .btn-delete-review:hover {
            background: #991B1B;
            box-shadow: 0 6px 16px rgba(153, 27, 27, 0.32);
            transform: translateY(-1px);
        }

        .empty-state-card {
            padding: 48px 24px;
            text-align: center;
            border: 1px dashed #d8dbe1;
            border-radius: 20px;
            background: #ffffff;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 12px;
        }

        .empty-state-icon {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: #f4f5f7;
            display: grid;
            place-items: center;
            color: #9aa0ac;
        }

        /* ==========================================================================
           RIGHT COLUMN (PREVIEW TAMPILAN PUBLIK)
           ========================================================================== */
        .preview-col {
            flex: 1;
            min-width: 0;
            box-sizing: border-box;
            padding: 24px;
            display: flex;
            flex-direction: column;
            gap: 16px;
            border: 1px solid var(--border-card);
            border-radius: 22px;
            background: #ffffff;
            box-shadow: 0 4px 20px -8px rgba(20, 22, 27, 0.05);
            position: sticky;
            top: 28px;
        }

        .preview-header-group {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .preview-header-group svg {
            stroke: #082653;
        }

        .preview-header-group h2 {
            font-family: var(--font-heading);
            font-size: 18px;
            font-weight: 700;
            color: var(--text-dark);
        }

        .preview-subtext {
            font-size: 13px;
            line-height: 1.6;
            color: var(--text-muted);
        }

        .rating-summary-banner {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 16px 18px;
            border-radius: 14px;
            background: linear-gradient(135deg, #082653 0%, #142852 100%);
            box-shadow: 0 4px 16px rgba(8, 38, 83, 0.18);
        }

        .rating-summary-number {
            font-family: var(--font-heading);
            font-size: 32px;
            font-weight: 800;
            line-height: 1;
            color: #ffffff;
        }

        .rating-summary-stars-col {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .rating-count-info {
            font-size: 12px;
            color: #d4d7de;
        }

        /* Mockup Publik Cards */
        .public-sample-card {
            display: flex;
            flex-direction: column;
            gap: 8px;
            padding: 14px 16px;
            border: 1px solid var(--border-card);
            border-radius: 14px;
            background: #fdfdfd;
        }

        .public-sample-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .public-reviewer-name {
            font-size: 14px;
            font-weight: 700;
            color: var(--text-dark);
        }

        .public-sample-comment {
            font-size: 13px;
            line-height: 1.6;
            color: var(--text-slate);
        }

        /* Privacy Disclaimer Alert */
        .privacy-box {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 12px 14px;
            border-radius: 12px;
            background: #eff5ff;
            border: 1px solid #dbeafe;
            font-size: 12px;
            line-height: 1.6;
            color: #082653;
        }

        .privacy-box svg {
            stroke: #082653;
            flex-shrink: 0;
            margin-top: 2px;
        }

        /* ==========================================================================
           RESPONSIVE MOBILE / TABLET
           ========================================================================== */
        @media (max-width: 1100px) {
            .page-header,
            .filter-tabs-bar {
                flex-wrap: wrap;
                gap: 12px;
            }
            .moderation-columns {
                flex-direction: column;
            }
            .preview-col {
                width: 100%;
                position: static;
            }
        }

        @media (max-width: 900px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .main-content {
                padding: 16px 14px calc(90px + env(safe-area-inset-bottom, 0px)) !important;
                gap: 16px !important;
            }
            .page-header {
                flex-direction: column;
                align-items: stretch;
                gap: 12px;
            }
            .page-title-wrap h1 {
                font-size: 22px;
            }
            .page-title-wrap p {
                font-size: 13px;
                line-height: 1.5;
            }
            .header-profile-wrap {
                width: 100%;
                box-sizing: border-box;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 12px;
                padding: 10px 12px;
                background: #ffffff;
                border: 1px solid #E2E8F0;
                border-radius: 16px;
                box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
            }
            .header-v-divider {
                display: none !important;
            }
            .header-profile-wrap .owner-pill {
                order: -1;
                flex-direction: row-reverse;
                gap: 10px;
            }
            .header-profile-wrap .owner-info {
                align-items: flex-start;
            }
            .header-profile-wrap .owner-avatar,
            .header-profile-wrap .btn-notif {
                width: 40px;
                height: 40px;
            }
            .filter-tabs-bar {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 8px;
                width: 100%;
                overflow: visible;
            }
            .filter-tab {
                width: 100%;
                box-sizing: border-box;
                justify-content: space-between;
                padding: 10px 12px;
                font-size: 13px;
                white-space: nowrap;
            }
            .ulasan-toast-wrap {
                top: 72px;
                right: 12px;
                left: 12px;
                width: auto;
                max-width: none;
            }
        }

        @media (max-width: 600px) {
            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px;
            }
            .stat-card {
                padding: 14px;
            }
            .stat-value {
                font-size: 24px;
            }
            .review-card,
            .preview-col {
                padding: 16px;
                border-radius: 16px;
            }
            .review-card-top {
                flex-wrap: wrap;
                gap: 10px;
            }
            .review-meta-bar {
                flex-direction: column;
                align-items: flex-start;
                gap: 6px;
            }
            .review-actions-row {
                flex-wrap: wrap;
                justify-content: stretch;
                gap: 8px;
            }
            .review-actions-row .inline-form {
                flex: 1 1 auto;
            }
            .review-actions-row .btn-action {
                width: 100%;
                justify-content: center;
                padding: 10px 14px;
                font-size: 13px;
            }
        }

        /* ==========================================================================
           TOAST NOTIFIKASI MODERASI ULASAN (DIHAPUS & DISETUJUI SESUAI REFERENSI)
           ========================================================================== */
        .ulasan-toast-wrap {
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

        .ulasan-toast-wrap.show {
            opacity: 1;
            transform: translateY(0) scale(1);
            pointer-events: auto;
        }

        .ulasan-toast-card {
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

        .ulasan-toast-icon {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin-top: 2px;
        }

        .ulasan-toast-icon.is-approved {
            background: #166534;
        }

        .ulasan-toast-icon.is-deleted {
            background: #082653;
        }

        .ulasan-toast-body {
            flex: 1;
            min-width: 0;
        }

        .ulasan-toast-title {
            margin: 0 0 5px;
            font-family: 'Poppins', sans-serif;
            font-size: 16px;
            font-weight: 800;
            color: #082653;
            line-height: 1.25;
        }

        .ulasan-toast-desc {
            margin: 0;
            font-size: 13.5px;
            line-height: 1.5;
            color: #334155;
            word-break: break-word;
        }

        .ulasan-toast-desc strong {
            color: #0f172a;
            font-weight: 700;
        }

        .ulasan-toast-action {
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

        .ulasan-toast-action:hover {
            opacity: 0.82;
            transform: translateX(2px);
        }

        .ulasan-toast-close {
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

        .ulasan-toast-close:hover {
            background: #ede7e1;
            color: #0f172a;
        }

        .ulasan-toast-progress {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            height: 4px;
            background: #E2E8F0;
        }

        .ulasan-toast-progress-bar {
            height: 100%;
            width: 100%;
            transform-origin: left center;
            transition: width 5.5s linear;
        }

        .ulasan-toast-progress-bar.is-approved {
            background: #166534;
        }

        .ulasan-toast-progress-bar.is-deleted {
            background: #082653;
        }
    </style>
</head>
<body>
@include('partials.sidebar-theme')

<div class="app-layout">

    <!-- ========================================================================
         SIDEBAR OWNER PANEL (SINAR SEJAHTERA)
         ======================================================================== -->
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

            <!-- 7. Moderasi Rating  & Ulasan (AKTIF) -->
            <a href="{{ route('moderasi-ulasan') }}" class="nav-link-item active">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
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

    <!-- ========================================================================
         AREA KERJA UTAMA
         ======================================================================== -->
    <main class="main-content">

        <!-- Top Header Bar -->
        <header class="page-header">
            <div class="page-title-wrap">
                <h1>Moderasi Rating &amp; Ulasan</h1>
                <p>Periksa ulasan dari pelanggan. Hanya ulasan yang disetujui yang tampil di halaman publik.</p>
            </div>

            <div class="header-profile-wrap">
                <a href="{{ route('moderasi-ulasan', ['filter' => 'pending']) }}" class="btn-notif owner-notif-btn" aria-label="Notifikasi ulasan" title="Lihat ulasan yang menunggu">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#14161b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9M13.700 21a2 2 0 0 1-3.400 0"></path>
                    </svg>
                    <span class="notif-badge-dot owner-notif-dot" style="{{ $countPending > 0 ? '' : 'display: none;' }}"></span>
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
        </header>

        <!-- Toast Notifikasi Moderasi Ulasan (Floating Top-Right) -->
        @php
            $uToast = session('ulasan_toast');
            if (!$uToast && session('success')) {
                $uToast = [
                    'type' => 'approved',
                    'title' => 'Berhasil',
                    'reviewer' => '',
                    'desc' => session('success'),
                    'action_text' => '',
                    'action_url' => '',
                    'action_new_tab' => false,
                ];
            }
        @endphp
        @if($uToast)
            @php $isDeletedToast = ($uToast['type'] ?? '') === 'deleted'; @endphp
            <div class="ulasan-toast-wrap" id="ulasanNoticeToast" role="status" aria-live="polite">
                <div class="ulasan-toast-card">
                    <div class="ulasan-toast-icon {{ $isDeletedToast ? 'is-deleted' : 'is-approved' }}" aria-hidden="true">
                        @if($isDeletedToast)
                            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"></path>
                            </svg>
                        @else
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                        @endif
                    </div>
                    <div class="ulasan-toast-body">
                        <h4 class="ulasan-toast-title">{{ $uToast['title'] }}</h4>
                        <p class="ulasan-toast-desc">
                            @if(!empty($uToast['reviewer']))
                                Ulasan dari <strong>{{ $uToast['reviewer'] }}</strong> {{ $uToast['desc'] }}
                            @else
                                {{ $uToast['desc'] }}
                            @endif
                        </p>
                        @if(!empty($uToast['action_text']) && !empty($uToast['action_url']))
                            <a href="{{ $uToast['action_url'] }}"
                               @if(!empty($uToast['action_new_tab'])) target="_blank" rel="noopener noreferrer" @endif
                               class="ulasan-toast-action">
                                {{ $uToast['action_text'] }} &rarr;
                            </a>
                        @endif
                    </div>
                    <button type="button" class="ulasan-toast-close" id="btnCloseUlasanToast" aria-label="Tutup notifikasi">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                    </button>
                    <div class="ulasan-toast-progress">
                        <div class="ulasan-toast-progress-bar {{ $isDeletedToast ? 'is-deleted' : 'is-approved' }}" id="ulasanToastBar"></div>
                    </div>
                </div>
            </div>
        @endif

        <!-- 4 Stat Cards Row -->
        <section class="stats-grid">
            <!-- Card 1: Menunggu -->
            <div class="stat-card highlight">
                <span class="stat-label">MENUNGGU</span>
                <span class="stat-value" id="stat-pending">{{ $countPending }}</span>
                <span class="stat-desc">Perlu diperiksa</span>
            </div>

            <!-- Card 2: Disetujui -->
            <div class="stat-card">
                <span class="stat-label">DISETUJUI</span>
                <span class="stat-value val-green" id="stat-approved">{{ $countApproved }}</span>
                <span class="stat-desc">Tampil di halaman publik</span>
            </div>

            <!-- Card 3: Ditolak -->
            <div class="stat-card">
                <span class="stat-label">DITOLAK</span>
                <span class="stat-value val-red" id="stat-rejected">{{ $countRejected }}</span>
                <span class="stat-desc">Tidak ditampilkan</span>
            </div>

            <!-- Card 4: Rating Rata-Rata -->
            <div class="stat-card">
                <span class="stat-label">RATING RATA-RATA</span>
                <span class="stat-value">{{ $avgRating }}</span>
                <span class="stat-desc">Dari ulasan yang disetujui</span>
            </div>
        </section>

        <!-- Filter Tab Buttons -->
        <nav class="filter-tabs-bar">
            <a href="{{ route('moderasi-ulasan', ['filter' => 'pending']) }}" class="filter-tab {{ $filter === 'pending' ? 'active' : '' }}">
                Menunggu
                <span class="badge-count">{{ $countPending }}</span>
            </a>
            <a href="{{ route('moderasi-ulasan', ['filter' => 'approved']) }}" class="filter-tab {{ $filter === 'approved' ? 'active' : '' }}">
                Disetujui
                <span class="badge-count">{{ $countApproved }}</span>
            </a>
            <a href="{{ route('moderasi-ulasan', ['filter' => 'rejected']) }}" class="filter-tab {{ $filter === 'rejected' ? 'active' : '' }}">
                Ditolak
                <span class="badge-count">{{ $countRejected }}</span>
            </a>
            <a href="{{ route('moderasi-ulasan', ['filter' => 'all']) }}" class="filter-tab {{ $filter === 'all' ? 'active' : '' }}">
                Semua Ulasan
                <span class="badge-count">{{ $countPending + $countApproved + $countRejected }}</span>
            </a>
        </nav>

        <!-- Two Columns Container -->
        <div class="moderation-columns">

            <!-- ================================================================
                 KOLOM KIRI: DAFTAR KARTU ULASAN (MODERASI)
                 ================================================================ -->
            <div class="review-list-col">
                @forelse($reviews as $item)
                    <article class="review-card" id="card-review-{{ $item['id'] }}">
                        <div class="review-card-header">
                            <div class="reviewer-info-group">
                                <div class="reviewer-avatar-circle">
                                    {{ $item['initial'] ?? strtoupper(substr($item['name'], 0, 2)) }}
                                </div>
                                <div class="reviewer-name-meta">
                                    <span class="reviewer-name-text">{{ $item['name'] }}</span>
                                    <div class="reviewer-stars-time">
                                        <span class="stars-row" role="img" aria-label="{{ $item['rating'] }} dari 5 bintang">
                                            @for($s = 1; $s <= 5; $s++)
                                                @if($s <= $item['rating'])
                                                    <svg class="star-icon" viewBox="0 0 24 24" fill="#f59e0b" stroke="#d97706" stroke-width="1.4" stroke-linejoin="round" aria-hidden="true">
                                                        <path d="m12 3 2.700 5.600 6.100.8-4.500 4.300 1.100 6.100L12 17l-5.400 2.800 1.100-6.100L3.200 9.400l6.100-.8z"></path>
                                                    </svg>
                                                @else
                                                    <svg class="star-icon" viewBox="0 0 24 24" fill="#ffffff" stroke="#d0b79a" stroke-width="1.4" stroke-linejoin="round" aria-hidden="true">
                                                        <path d="m12 3 2.700 5.600 6.100.8-4.500 4.300 1.100 6.100L12 17l-5.400 2.800 1.100-6.100L3.200 9.400l6.100-.8z"></path>
                                                    </svg>
                                                @endif
                                            @endfor
                                        </span>
                                        <span class="review-time-text">{{ $item['time'] ?? 'Baru saja' }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Badge Status -->
                            @if(($item['status'] ?? '') === 'approved')
                                <span class="status-badge badge-approved">Disetujui</span>
                            @elseif(($item['status'] ?? '') === 'rejected')
                                <span class="status-badge badge-rejected">Ditolak</span>
                            @else
                                <span class="status-badge badge-pending">Pending</span>
                            @endif
                        </div>

                        <!-- Review Text -->
                        <p class="review-text-content">{{ $item['text'] }}</p>

                        <!-- Detail Pelanggan (Telepon & Alamat) -->
                        <div class="review-meta-strip">
                            <span class="meta-pill-item" title="Nomor WhatsApp/HP pelanggan">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#082653" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M5 4h4l2 5-2.500 1.500a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"></path>
                                </svg>
                                {{ $item['phone'] ?? 'Tidak ada kontak' }}
                            </span>

                            <span class="meta-pill-item" title="Alamat pengulas">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#082653" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M12 22s7-6.200 7-12a7 7 0 1 0-14 0c0 5.800 7 12 7 12z"></path>
                                    <circle cx="12" cy="10" r="2.500"></circle>
                                </svg>
                                {{ $item['address'] ?? 'Parepare' }}
                            </span>
                        </div>

                        <!-- Tombol Aksi Moderasi -->
                        <div class="review-actions-row">
                            @if(($item['status'] ?? '') === 'pending')
                                <!-- Form Tolak -->
                                <form action="{{ route('moderasi-ulasan.status', $item['id']) }}" method="POST" class="inline-form" onsubmit="return handleStatusAction(event, {{ $item['id'] }}, 'rejected')">
                                    @csrf
                                    <input type="hidden" name="status" value="rejected">
                                    <button type="submit" class="btn-action btn-reject">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#991B1B" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M6 6l12 12M18 6 6 18"></path>
                                        </svg>
                                        Tolak
                                    </button>
                                </form>

                                <!-- Form Setujui -->
                                <form action="{{ route('moderasi-ulasan.status', $item['id']) }}" method="POST" class="inline-form" onsubmit="return handleStatusAction(event, {{ $item['id'] }}, 'approved')">
                                    @csrf
                                    <input type="hidden" name="status" value="approved">
                                    <button type="submit" class="btn-action btn-approve">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="m5 12 5 5 9-10"></path>
                                        </svg>
                                        Setujui
                                    </button>
                                </form>
                            @else
                                <!-- Kembalikan ke status Pending -->
                                <form action="{{ route('moderasi-ulasan.status', $item['id']) }}" method="POST" class="inline-form" onsubmit="return handleStatusAction(event, {{ $item['id'] }}, 'pending')">
                                    @csrf
                                    <input type="hidden" name="status" value="pending">
                                    <button type="submit" class="btn-action btn-reset-pending" title="Kembalikan ke antrean peninjauan">
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"></path>
                                            <path d="M3 3v5h5"></path>
                                        </svg>
                                        Tinjau Ulang (Pending)
                                    </button>
                                </form>
                            @endif

                            <!-- Hapus Ulasan Permanen -->
                            <form action="{{ route('moderasi-ulasan.destroy', $item['id']) }}" method="POST" class="inline-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-action btn-delete-review" title="Hapus ulasan ini secara permanen">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"></path>
                                    </svg>
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </article>
                @empty
                    <div class="empty-state-card">
                        <div class="empty-state-icon">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="12" y1="8" x2="12" y2="12"></line>
                                <line x1="12" y1="16" x2="12.01" y2="16"></line>
                            </svg>
                        </div>
                        <h3 style="font-size: 16px; font-weight: 700; color: #14161b;">Tidak ada ulasan pada kategori ini</h3>
                        <p style="font-size: 13px; color: #5b616e;">Semua ulasan pada filter ini telah diproses atau belum ada ulasan baru.</p>
                        <a href="{{ route('moderasi-ulasan', ['filter' => 'all']) }}" class="btn-action btn-reset-pending" style="margin-top: 8px;">
                            Lihat Semua Ulasan
                        </a>
                    </div>
                @endforelse
            </div>

            <!-- ================================================================
                 KOLOM KANAN: PREVIEW TAMPILAN PUBLIK
                 ================================================================ -->
            <aside class="preview-col">
                <div class="preview-header-group">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#082653" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"></path>
                        <circle cx="12" cy="12" r="3"></circle>
                    </svg>
                    <h2>Tampil di halaman publik</h2>
                </div>
                <p class="preview-subtext">Ulasan yang disetujui muncul seperti ini di website pelanggan.</p>

                <!-- Ringkasan Rating Publik -->
                <div class="rating-summary-banner">
                    <span class="rating-summary-number">{{ $avgRating }}</span>
                    <div class="rating-summary-stars-col">
                        <span class="stars-row" role="img" aria-label="5 dari 5 bintang">
                            @for($i = 0; $i < 5; $i++)
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="#f59e0b" stroke="#d97706" stroke-width="1.4" stroke-linejoin="round" aria-hidden="true">
                                    <path d="m12 3 2.700 5.600 6.100.8-4.500 4.300 1.100 6.100L12 17l-5.400 2.800 1.100-6.100L3.200 9.400l6.100-.8z"></path>
                                </svg>
                            @endfor
                        </span>
                        <span class="rating-count-info">Dari {{ $countApproved }} ulasan yang disetujui</span>
                    </div>
                </div>

                <!-- Contoh Ulasan Publik yang Sudah Disetujui -->
                @forelse(array_slice($publicApproved, 0, 2) as $pub)
                    <div class="public-sample-card">
                        <div class="public-sample-top">
                            <span class="public-reviewer-name">{{ $pub['name'] }}</span>
                            <span class="stars-row" role="img" aria-label="{{ $pub['rating'] }} bintang">
                                @for($s = 0; $s < ($pub['rating'] ?? 5); $s++)
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="#f59e0b" stroke="#d97706" stroke-width="1.4" stroke-linejoin="round" aria-hidden="true">
                                        <path d="m12 3 2.700 5.600 6.100.8-4.500 4.300 1.100 6.100L12 17l-5.400 2.800 1.100-6.100L3.200 9.400l6.100-.8z"></path>
                                    </svg>
                                @endfor
                            </span>
                        </div>
                        <p class="public-sample-comment">{{ $pub['text'] }}</p>
                    </div>
                @empty
                    <div class="public-sample-card">
                        <p class="public-sample-comment" style="color: #64748b; font-style: italic;">Belum ada ulasan yang disetujui untuk ditampilkan ke publik.</p>
                    </div>
                @endforelse

                <!-- Catatan Privasi Kontak -->
                <div class="privacy-box">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#082653" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="4" y="10" width="16" height="11" rx="3"></rect>
                        <path d="M8 10V7a4 4 0 0 1 8 0v3"></path>
                    </svg>
                    <span>Nomor HP dan alamat pengulas hanya terlihat oleh owner di halaman ini. Tidak ditampilkan ke publik.</span>
                </div>
            </aside>

        </div>

    </main>

</div>

<!-- ============================================================================
     INTERAKTIF AJAX MODERASI STATUS
     ============================================================================ -->
<script>
// Toast Notifikasi Moderasi Ulasan
(function () {
    var toastEl = document.getElementById('ulasanNoticeToast');
    var barEl = document.getElementById('ulasanToastBar');
    var closeBtn = document.getElementById('btnCloseUlasanToast');
    if (!toastEl) return;

    var hideTimer = null;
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
})();

function handleStatusAction(event, id, status) {
    // Biarkan form POST normal jika browser tidak support fetch
    if (!window.fetch) return true;

    event.preventDefault();
    var form = event.target;
    var card = document.getElementById('card-review-' + id);
    var token = form.querySelector('input[name="_token"]').value;

    var formData = new FormData();
    formData.append('_token', token);
    formData.append('status', status);

    // Animasi tombol
    var btn = form.querySelector('button');
    var originalHtml = btn.innerHTML;
    btn.disabled = true;
    btn.style.opacity = '0.6';
    btn.innerText = 'Memproses...';

    fetch(form.action, {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        },
        body: formData
    })
    .then(function(res) { return res.json(); })
    .then(function(data) {
        if (data.success) {
            // Efek transisi halus pada kartu
            card.style.transition = 'all 0.3s ease';
            card.style.opacity = '0';
            card.style.transform = 'scale(0.96)';

            setTimeout(function() {
                // Refresh halaman untuk memperbarui angka statistik & preview publik
                window.location.reload();
            }, 300);
        } else {
            alert(data.message || 'Gagal memperbarui status');
            btn.disabled = false;
            btn.style.opacity = '1';
            btn.innerHTML = originalHtml;
        }
    })
    .catch(function(err) {
        // Fallback jika fetch error: submit normal
        form.submit();
    });

    return false;
}
</script>

</body>
</html>
