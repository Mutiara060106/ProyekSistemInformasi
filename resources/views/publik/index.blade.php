<!doctype html>
<html lang="id">
<head> <link rel="icon" type="image/png" href="{{ asset('images/Logo sinar sejahtera.png') }}">

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="theme-color" content="#ffffff">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Toko Listrik Sinar Sejahtera</title>
 
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Outfit:wght@700;800;900&family=Poppins:wght@600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
:root {
    --navy-950: #060b16;
    --navy-900: #080f1e;
    --navy-850: #0d172e;
    --navy-800: #12213f;
    --navy-700: #1b2f57;
    --navy-600: #254278;
    --blue-primary: #082653;
    --blue-hover: #061c3d;
    --blue-light: #eff5ff;
    --blue-glow: rgba(8, 38, 83, 0.35);
    --red-primary: #991B1B;
    --red-hover: #7F1D1D;
    --red-light: #fff0f2;
    --red-glow: rgba(153, 27, 27, 0.35);
    --orange-primary: #991B1B;
    --orange-hover: #7F1D1D;
    --orange-light: #fff0f2;
    --orange-glow: rgba(153, 27, 27, 0.35);
    --gold: #f59e0b;
    --text-primary: #082653;
    --text-secondary: #4a5568;
    --text-muted: #718096;
    --border-light: #e2e8f0;
    --bg-page: #f8fafc;
    --bg-card: #ffffff;
    --radius-sm: 8px;
    --radius-md: 14px;
    --radius-lg: 20px;
    --radius-xl: 28px;
    --radius-full: 9999px;
    --shadow-soft: 0 4px 20px rgba(8, 23, 46, 0.06);
    --shadow-elevated: 0 12px 36px rgba(8, 23, 46, 0.1);
    --shadow-glow: 0 8px 30px rgba(153, 27, 27, 0.28);
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

html {
    scroll-behavior: smooth;
    scroll-padding-top: 76px;
}

body {
    font-family: 'Inter', sans-serif;
    color: var(--text-primary);
    background: #ffffff;
    line-height: 1.6;
    overflow-x: hidden;
}

a {
    text-decoration: none;
    color: inherit;
    transition: all .2s ease;
}

button {
    font: inherit;
    border: none;
    cursor: pointer;
    background: none;
    transition: all .2s ease;
}

img {
    max-width: 100%;
    display: block;
}

.site-wrapper {
    width: 100%;
    display: flex;
    flex-direction: column;
    min-height: 100vh;
}

/* ==========================================================================
   HEADER / NAVBAR
   ========================================================================== */
.top-header {
    position: sticky;
    top: 0;
    z-index: 1000;
    background: #ffffff !important;
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border-bottom: 1px solid #e8edf4 !important;
    box-shadow: 0 2px 12px rgba(8, 38, 83, 0.03);
    transition: background .3s ease;
}

.header-main {
    max-width: 1360px;
    margin: 0 auto;
    min-height: 80px;
    padding: 0 56px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 24px;
}

.header-brand-clean {
    display: inline-flex;
    align-items: center;
    gap: 14px;
    text-decoration: none;
    flex-shrink: 0;
}

.header-bolt-badge {
    width: 48px;
    height: 48px;
    box-sizing: border-box;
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
    text-transform: uppercase;
    color: #082653 !important;
    white-space: nowrap;
    line-height: 1.2;
}

.header-brand-main {
    font-family: 'Outfit', sans-serif;
    font-size: 21px;
    font-weight: 800;
    color: #991B1B !important;
    letter-spacing: -0.2px;
    line-height: 1.15;
    white-space: nowrap;
}

.header-actions {
    display: flex;
    align-items: center;
    gap: 20px;
}

.header-action {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    font-weight: 700;
    color: #334155;
    padding: 8px 16px;
    border-radius: var(--radius-full);
    border: 1px solid #e2e8f0;
    background: #f8fafc;
    transition: all .2s ease;
}

.header-action:hover {
    color: #991B1B;
    border-color: #fdba74;
    background: #fff7ed;
    transform: translateY(-1px);
}

.header-btn-hamburger {
    width: 46px;
    height: 46px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 1px solid #d8e1ef !important;
    border-radius: 14px !important;
    background: #ffffff !important;
    color: #082653 !important;
    cursor: pointer;
    transition: all .2s ease;
}

.header-btn-hamburger:hover {
    background: #f5f7fb !important;
    border-color: #cbd5e1 !important;
}

/* ==========================================================================
   STATUS TOKO PAREPARE DI HEADER (SINGKRON TEMPAT & WAKTU REALTIME)
   ========================================================================== */
.header-store-status {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    padding: 8px 10px 8px 18px;
    border: 1px solid #dfe6f1 !important;
    border-radius: 30px !important;
    background: #f5f7fb !important;
    box-shadow: none !important;
    transition: all .25s ease;
}

.header-store-status:hover {
    border-color: #cbd5e1 !important;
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
    font-size: 13px;
    font-weight: 600;
    color: #082653 !important;
    letter-spacing: 0.2px;
    white-space: nowrap;
}

.store-status-pill {
    padding: 5px 14px;
    border: 1px solid rgb(47, 191, 113) !important;
    border-radius: 20px !important;
    background: rgba(47, 191, 113, 0.16) !important;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 0.2px;
    color: #0f7a47 !important;
    white-space: nowrap;
    transition: all .2s ease;
}

.store-status-pill.pill-closed {
    border: 1px solid rgba(153, 27, 27, 0.4) !important;
    background: rgba(153, 27, 27, 0.1) !important;
    color: #d61c2f !important;
}

@media (max-width: 640px) {
    .header-store-status {
        padding: 5px 10px;
        gap: 6px;
    }
    .store-status-city {
        display: none;
    }
    .store-status-pill {
        padding: 3px 8px;
        font-size: 11px;
    }
}

/* ==========================================================================
   POPUP MENU NAVIGASI KETIKA GARIS TIGA DITEKAN (PERSIS SESUAI GAMBAR)
   ========================================================================== */
.nav-drawer-overlay {
    position: fixed;
    inset: 0;
    background: rgba(4, 9, 20, 0.55);
    backdrop-filter: blur(4px);
    -webkit-backdrop-filter: blur(4px);
    z-index: 1050;
    opacity: 0;
    visibility: hidden;
    transition: all .25s ease;
}

.nav-drawer-overlay.show {
    opacity: 1;
    visibility: visible;
}

.nav-drawer-menu {
    position: fixed;
    top: 76px;
    right: 32px;
    width: 310px;
    max-width: calc(100vw - 32px);
    background: #ffffff;
    border-radius: 22px;
    box-shadow: 0 20px 50px rgba(8, 38, 83, 0.16), 0 0 0 1px rgba(8, 38, 83, 0.08);
    z-index: 1100;
    display: flex;
    flex-direction: column;
    padding: 16px 14px 18px 14px;
    gap: 4px;
    opacity: 0;
    visibility: hidden;
    transform: translateY(-12px) scale(0.96);
    transform-origin: top right;
    transition: all .25s cubic-bezier(0.16, 1, 0.3, 1);
}

.nav-drawer-menu.show {
    opacity: 1;
    visibility: visible;
    transform: translateY(0) scale(1);
}

.drawer-link {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 12px 16px;
    border-radius: 14px;
    font-size: 15px;
    font-weight: 700;
    color: #082653;
    border: 1.5px solid transparent;
    transition: all .18s ease;
    text-decoration: none;
}

.drawer-link:hover {
    background: #eff5ff;
    color: #082653;
}

.drawer-link.active {
    background: #eff5ff;
    border-color: #bfdbfe;
    color: #082653;
}

.drawer-link-icon {
    width: 24px;
    height: 24px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.badge-fokus {
    margin-left: auto;
    background: linear-gradient(135deg, #B91C1C 0%, #991B1B 100%);
    color: #ffffff;
    font-size: 11px;
    font-weight: 800;
    padding: 3px 9px;
    border-radius: 6px;
    letter-spacing: 0.5px;
    box-shadow: 0 2px 8px rgba(153, 27, 27, 0.3);
}

.btn-drawer-login {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    width: 100%;
    margin-top: 10px;
    padding: 13.5px 20px;
    border-radius: 16px;
    background: linear-gradient(135deg, #082653 0%, #082653 100%);
    color: #ffffff;
    font-weight: 800;
    font-size: 15.5px;
    text-decoration: none;
    box-shadow: 0 6px 20px rgba(8, 38, 83, 0.35);
    transition: all .2s ease;
}

.btn-drawer-login:hover {
    background: linear-gradient(135deg, #061c3d 0%, #061c3d 100%);
    transform: translateY(-1px);
    box-shadow: 0 8px 24px rgba(8, 38, 83, 0.45);
    color: #ffffff;
}

@media (max-width: 640px) {
    .nav-drawer-menu {
        top: 68px;
        right: 16px;
        width: calc(100vw - 32px);
        max-width: 320px;
        border-radius: 20px;
        padding: 14px 12px 16px 12px;
    }
}

/* ==========================================================================
   HERO / BERANDA (SESUAI DESAIN MOCKUP USER - WHITE CLEAN MODERN)
   ========================================================================== */
.hero-section {
    position: relative;
    background: #ffffff;
    overflow: hidden;
    padding-top: 56px;
    padding-bottom: 24px;
}

/* 3 Latar Belakang Otomatis Bergantian (Crossfade 15 detik, tanpa klik) */
.hero-bg-slideshow {
    position: absolute;
    inset: 0;
    z-index: 0;
    pointer-events: none;
    overflow: hidden;
}

.hero-bg-slide {
    position: absolute;
    inset: -12px;
    background-size: cover;
    background-position: center center;
    background-repeat: no-repeat;
    opacity: 0;
    will-change: opacity, transform;
    animation: heroBgCrossfade 15s ease-in-out infinite;
}

.hero-bg-slide.slide-1 {
    background-image:
        linear-gradient(105deg, rgba(255, 255, 255, 0.88) 0%, rgba(255, 255, 255, 0.78) 46%, rgba(255, 255, 255, 0.56) 100%),
        url("{{ asset('images/bg-hero-toko.jpg') }}");
    background-position: center 54%;
    animation-delay: 0s;
}

.hero-bg-slide.slide-2 {
    background-image:
        linear-gradient(105deg, rgba(255, 255, 255, 0.86) 0%, rgba(255, 255, 255, 0.74) 48%, rgba(255, 255, 255, 0.45) 100%),
        url("{{ asset('images/hero-banner-sinar-sejahtera.jpg') }}?v={{ file_exists(public_path('images/hero-banner-sinar-sejahtera.jpg')) ? filemtime(public_path('images/hero-banner-sinar-sejahtera.jpg')) : time() }}");
    background-position: center center;
    animation-delay: 5s;
}

.hero-bg-slide.slide-3 {
    background-image:
        linear-gradient(105deg, rgba(255, 255, 255, 0.86) 0%, rgba(255, 255, 255, 0.74) 48%, rgba(255, 255, 255, 0.45) 100%),
        url("{{ asset('images/hero-banner-produk-toko.jpg') }}");
    background-position: center center;
    animation-delay: 10s;
}

@keyframes heroBgCrossfade {
    0% {
        opacity: 0;
        transform: scale(1.04);
    }
    7% {
        opacity: 1;
        transform: scale(1.02);
    }
    33% {
        opacity: 1;
        transform: scale(1.0);
    }
    40% {
        opacity: 0;
        transform: scale(1.0);
    }
    100% {
        opacity: 0;
        transform: scale(1.04);
    }
}

.hero-slide-dots {
    position: relative;
    z-index: 2;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    margin-top: 18px;
}

.hero-slide-dot {
    width: 8px;
    height: 8px;
    border-radius: 999px;
    background: rgba(8, 38, 83, 0.22);
    animation: heroDotPulse 15s ease-in-out infinite;
}

.hero-slide-dot.dot-1 { animation-delay: 0s; }
.hero-slide-dot.dot-2 { animation-delay: 5s; }
.hero-slide-dot.dot-3 { animation-delay: 10s; }

@keyframes heroDotPulse {
    0%, 40%, 100% {
        width: 8px;
        background: rgba(8, 38, 83, 0.22);
    }
    6%, 33% {
        width: 24px;
        background: #991B1B;
    }
}

.hero-bg-circle {
    position: absolute;
    width: 640px;
    height: 640px;
    right: -180px;
    top: 40px;
    border: 1px solid rgba(8, 38, 83, 0.08);
    border-radius: 50%;
    pointer-events: none;
    z-index: 1;
}

.hero-container {
    max-width: 1360px;
    margin: 0 auto;
    padding: 0 56px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 32px;
    position: relative;
    z-index: 2;
}

.hero-content {
    width: 600px;
    flex: none;
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 14px;
}

/* 1. Pill Tag Merah */
.hero-clean-tag {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 9px 18px;
    border: 1px solid rgba(255, 77, 94, 0.5);
    border-radius: 30px;
    background: rgba(153, 27, 27, 0.1);
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 1.2px;
    color: #991B1B;
}

.hero-clean-tag-dot {
    width: 9px;
    height: 9px;
    border-radius: 50%;
    background: #991B1B;
    box-shadow: 0 0 10px #991B1B;
    flex-shrink: 0;
}

/* 2. Headline Toko Listrik Sinar Sejahtera */
.hero-clean-h1 {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    font-size: 52px;
    font-weight: 800;
    line-height: 1.08;
    letter-spacing: -1.5px;
    color: #082653;
}

.hero-clean-h1 .brand-toko-listrik {
    color: #082653;
}

.hero-clean-h1 .brand-sinar,
.hero-clean-h1 .brand-sejahtera {
    color: #991B1B;
}

/* 3. Sub-tagline Merah */
.hero-clean-tagline {
    font-size: 13px;
    font-weight: 800;
    letter-spacing: 3px;
    color: #7F1D1D;
    text-transform: uppercase;
}

/* 4. Deskripsi */
.hero-clean-desc {
    margin: 0;
    max-width: 540px;
    font-size: 17px;
    line-height: 1.75;
    color: #3d4f6b;
}

/* 5. Button Hubungi WhatsApp */
.hero-clean-btn-wa {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    margin-top: 8px;
    padding: 18px 38px;
    border-radius: 40px;
    background: linear-gradient(135deg, #B91C1C, #991B1B);
    box-shadow: 0 14px 34px rgba(153, 27, 27, 0.4);
    font-size: 16px;
    font-weight: 800;
    color: #ffffff;
    text-decoration: none;
    transition: transform .2s ease, box-shadow .2s ease;
}

.hero-clean-btn-wa:hover {
    transform: translateY(-2px);
    box-shadow: 0 18px 40px rgba(153, 27, 27, 0.55);
    color: #ffffff;
}

/* 6. Stats Card */
.hero-clean-stats {
    display: inline-flex;
    align-items: center;
    margin-top: 12px;
    padding: 16px 0;
    border: 1px solid #e3e8f0;
    border-radius: 20px;
    background: #f5f7fb;
    animation: heroStatsReveal 0.65s cubic-bezier(0.16, 1, 0.3, 1) both;
}

.hero-stat-col {
    display: flex;
    flex-direction: column;
    gap: 2px;
    padding: 0 28px;
    transition: transform 0.25s ease;
    animation: heroStatColPop 0.6s cubic-bezier(0.16, 1, 0.3, 1) both;
}

.hero-stat-col:nth-child(1) { animation-delay: 0.08s; }
.hero-stat-col:nth-child(2) { animation-delay: 0.18s; }
.hero-stat-col:nth-child(3) { animation-delay: 0.28s; }

.hero-stat-col:hover {
    transform: translateY(-2px);
}

.hero-stat-col + .hero-stat-col {
    border-left: 1px solid #dfe6f1;
}

.hero-stat-val {
    font-family: 'Poppins', sans-serif;
    font-size: 28px;
    font-weight: 800;
    line-height: 1.2;
    color: #082653;
    font-variant-numeric: tabular-nums;
}

.hero-stat-val span {
    color: #d61c2f;
    display: inline-block;
}

.hero-stat-col:nth-child(3) .hero-stat-val span {
    animation: heroStarPulse 2.4s ease-in-out 1.2s infinite;
}

@keyframes heroStatsReveal {
    from {
        opacity: 0;
        transform: translateY(14px) scale(0.98);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

@keyframes heroStatColPop {
    from {
        opacity: 0;
        transform: translateY(8px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes heroStarPulse {
    0%, 100% {
        transform: scale(1) rotate(0deg);
    }
    50% {
        transform: scale(1.16) rotate(8deg);
    }
}

@media (prefers-reduced-motion: reduce) {
    .hero-clean-stats,
    .hero-stat-col,
    .hero-stat-col:nth-child(3) .hero-stat-val span {
        animation: none !important;
    }
}

.hero-stat-lbl {
    font-size: 13px;
    color: #5b616e;
    font-weight: 500;
    white-space: nowrap;
}

/* 7. Visual Kanan (Foto / Ilustrasi Perlengkapan Listrik) */
.hero-visual-svg-wrap,
.hero-visual-wrap {
    position: relative;
    flex: none;
    width: 580px;
    max-width: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.hero-visual-svg-wrap svg,
.hero-visual-wrap img,
.hero-photo-img {
    max-width: 100%;
    height: auto;
    object-fit: contain;
    filter: drop-shadow(0 14px 34px rgba(8, 38, 83, 0.12));
    transition: transform 0.3s ease;
}

.hero-visual-wrap img:hover,
.hero-photo-img:hover {
    transform: scale(1.02);
}

/* ==========================================================================
   TENTANG KAMI / PROFIL SECTION
   ========================================================================== */

.about-section {
    position: relative;
    padding: 10px 32px 18px 32px;
    background: radial-gradient(circle at 0% 0%, rgba(8, 38, 83, 0.06), transparent 38%), radial-gradient(circle at 100% 100%, rgba(153, 27, 27, 0.05), transparent 40%), linear-gradient(180deg, #ffffff 0%, #f4f7fc 100%);
    overflow: hidden;
}

.about-bg-circle {
    position: absolute;
    width: 520px;
    height: 520px;
    right: -200px;
    bottom: -260px;
    border: 1px solid rgba(8, 38, 83, 0.08);
    border-radius: 50%;
    pointer-events: none;
}

.about-container {
    max-width: 1360px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: 1.08fr 0.92fr;
    gap: 56px;
    align-items: center;
    position: relative;
    z-index: 2;
}

.about-left {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 16px;
}

.about-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 16px;
    border: 1px solid rgba(255, 77, 94, 0.4);
    border-radius: 30px;
    background: rgba(153, 27, 27, 0.08);
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 1.5px;
    color: #991B1B;
}

.about-h2 {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    font-size: 42px;
    font-weight: 800;
    line-height: 1.18;
    letter-spacing: -1.2px;
    color: #082653;
}

.about-h2 span {
    color: #d61c2f;
}

.about-h2 .brand-toko-listrik {
    color: #082653;
}

.about-h2 .brand-sinar,
.about-h2 .brand-sejahtera {
    color: #991B1B;
}

.about-desc {
    margin: 0;
    font-size: 16px;
    line-height: 1.8;
    color: #3d4f6b;
}

.about-highlights-row {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    padding-top: 4px;
}

.about-pill-check {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 9px 16px 9px 10px;
    border: 1px solid #e3e8f0;
    border-radius: 30px;
    background: #ffffff;
    box-shadow: 0 4px 12px rgba(8, 38, 83, 0.06);
    font-size: 13px;
    font-weight: 700;
    color: #082653;
    transition: all .2s ease;
}

.about-pill-check:hover {
    border-color: #ffd4d8;
    transform: translateY(-1px);
    box-shadow: 0 6px 16px rgba(153, 27, 27, 0.1);
}

.about-check-icon {
    width: 22px;
    height: 22px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: #1fae57;
    flex-shrink: 0;
}

/* Kolom Kanan */
.about-cards-col {
    display: flex;
    flex-direction: column;
    gap: 14px;
}

/* Banner Utama Toko (Light & Clean Modern Toko Sinar Sejahtera) */
.about-hero-banner {
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    padding: 22px 28px;
    border-radius: 26px;
    background: radial-gradient(circle at 92% 10%, rgba(153, 27, 27, 0.08), transparent 50%),
                radial-gradient(circle at 10% 90%, rgba(8, 38, 83, 0.08), transparent 50%),
                linear-gradient(135deg, #ffffff 0%, #f6f9fe 55%, #fff5f5 100%);
    box-shadow: 0 10px 30px rgba(8, 38, 83, 0.06), 0 1px 3px rgba(0, 0, 0, 0.02);
    border: 1px solid #e2e8f0;
}

.about-banner-circle {
    position: absolute;
    width: 260px;
    height: 260px;
    right: 20px;
    top: -110px;
    border: 1px solid rgba(8, 38, 83, 0.12);
    border-radius: 50%;
    pointer-events: none;
}

.about-banner-info {
    position: relative;
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 10px;
    z-index: 2;
}

.about-banner-sub {
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1.5px;
    color: #082653;
    text-transform: uppercase;
}

.about-banner-title {
    font-family: 'Poppins', sans-serif;
    font-size: 22px;
    font-weight: 800;
    line-height: 1.3;
    color: #082653;
}

.about-banner-tag {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 12px;
    border: 1px solid rgba(16, 185, 129, 0.4);
    border-radius: 20px;
    background: rgba(16, 185, 129, 0.1);
    font-size: 12px;
    font-weight: 700;
    color: #059669;
}

.about-banner-svg {
    position: relative;
    flex: none;
    z-index: 2;
    filter: drop-shadow(0 6px 18px rgba(8, 38, 83, 0.12));
    transition: transform .3s ease;
}

.about-hero-banner:hover .about-banner-svg {
    transform: scale(1.04);
}

/* 3 Kartu Keunggulan */
.about-feature-card {
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    gap: 16px;
    box-sizing: border-box;
    padding: 16px 20px 16px 24px;
    border: 1px solid #e8edf4;
    border-radius: 20px;
    background: #ffffff;
    box-shadow: 0 8px 22px rgba(8, 38, 83, 0.06);
    transition: all .25s ease;
}

.about-feature-card:hover {
    border-color: #ffd4d8;
    transform: translateY(-2px);
    box-shadow: 0 12px 28px rgba(153, 27, 27, 0.1);
}

.about-card-bar {
    position: absolute;
    left: 0;
    top: 18px;
    bottom: 18px;
    width: 4px;
    border-radius: 0 4px 4px 0;
    background: linear-gradient(180deg, #082653, #991B1B);
}

.about-card-icon {
    width: 54px;
    height: 54px;
    flex: none;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 16px;
    background: linear-gradient(135deg, #B91C1C, #991B1B);
    box-shadow: 0 8px 18px rgba(153, 27, 27, 0.28);
    flex-shrink: 0;
    transition: transform .25s ease;
}

.about-feature-card:hover .about-card-icon {
    transform: scale(1.06);
}

.about-card-body {
    flex: 1;
    min-width: 0;
    display: flex;
    flex-direction: column;
    gap: 3px;
}

.about-card-title {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    font-size: 16px;
    font-weight: 700;
    color: #082653;
}

.about-card-sub {
    font-size: 13px;
    line-height: 1.6;
    color: #4a5568;
}

.about-card-number {
    font-family: 'Poppins', sans-serif;
    font-size: 28px;
    font-weight: 800;
    color: #eef1f6;
    user-select: none;
}

@media (max-width: 1024px) {
    .about-container {
        grid-template-columns: 1fr;
        gap: 40px;
    }
    .about-h2 {
        font-size: 34px;
    }
}

@media (max-width: 640px) {
    .about-hero-banner {
        flex-direction: column;
        align-items: flex-start;
        padding: 20px;
    }
    .about-banner-svg {
        align-self: center;
        width: 140px;
        height: 110px;
    }
    .about-feature-card {
        padding: 14px 16px 14px 20px;
    }
    .about-card-number {
        display: none;
    }
}

/* ==========================================================================
   KEUNGGULAN KAMI
   ========================================================================== */
.benefit-section {
    padding: 18px 32px 20px;
    background: radial-gradient(circle at 100% 0%, rgba(153, 27, 27, 0.04), transparent 45%),
                radial-gradient(circle at 0% 100%, rgba(8, 38, 83, 0.05), transparent 45%),
                linear-gradient(180deg, #f8fafc 0%, #ffffff 100%);
    border-top: 1px solid #e8edf4;
    border-bottom: 1px solid #e8edf4;
    text-align: center;
}

.section-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 7px 16px;
    border-radius: var(--radius-full);
    background: rgba(153, 27, 27, 0.08);
    border: 1px solid rgba(255, 77, 94, 0.4);
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 1.5px;
    color: #991B1B;
    text-transform: uppercase;
    margin-bottom: 12px;
}

.section-title {
    font-family: 'Poppins', sans-serif;
    font-size: 36px;
    font-weight: 800;
    color: #082653;
    line-height: 1.3;
    margin-bottom: 12px;
}

.section-sub {
    font-size: 15.5px;
    line-height: 1.7;
    color: #475569;
    max-width: 640px;
    margin: 0 auto 24px;
}

.benefit-cards-grid {
    max-width: 1360px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
    text-align: left;
}

.benefit-card-col {
    padding: 32px 28px;
    border-radius: var(--radius-xl);
    background: #ffffff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 20px rgba(8, 38, 83, 0.04);
    transition: all .3s ease;
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    position: relative;
    overflow: hidden;
}

.benefit-card-col::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #082653, #991B1B);
    opacity: 0.85;
    transition: all .3s ease;
}

.benefit-card-col:hover {
    transform: translateY(-6px);
    border-color: #cbd5e1;
    box-shadow: 0 16px 36px rgba(8, 38, 83, 0.1);
}

.benefit-card-col:hover::before {
    opacity: 1;
    height: 5px;
}

.benefit-col-icon {
    width: 54px;
    height: 54px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    margin-bottom: 20px;
    transition: all .25s ease;
}

/* Card 1 & 3: Biru Royal Sinar */
.benefit-card-col.col-blue::before {
    background: #082653;
}
.benefit-card-col.col-blue .benefit-col-icon {
    background: #eff6ff;
    border: 1px solid #bfdbfe;
    color: #082653;
}
.benefit-card-col.col-blue:hover {
    border-color: #bfdbfe;
    box-shadow: 0 16px 36px rgba(8, 38, 83, 0.12);
}
.benefit-card-col.col-blue:hover .benefit-col-icon {
    background: linear-gradient(135deg, #0d346b, #082653);
    border-color: #082653;
    color: #ffffff;
    transform: scale(1.08);
    box-shadow: 0 8px 20px rgba(8, 38, 83, 0.35);
}

/* Card 2: Merah Sejahtera */
.benefit-card-col.col-red::before {
    background: #991B1B;
}
.benefit-card-col.col-red .benefit-col-icon {
    background: #fff0f2;
    border: 1px solid #ffd4d8;
    color: #991B1B;
}
.benefit-card-col.col-red:hover {
    border-color: #ffd4d8;
    box-shadow: 0 16px 36px rgba(153, 27, 27, 0.12);
}
.benefit-card-col.col-red:hover .benefit-col-icon {
    background: linear-gradient(135deg, #B91C1C, #991B1B);
    border-color: #991B1B;
    color: #ffffff;
    transform: scale(1.08);
    box-shadow: 0 8px 20px rgba(153, 27, 27, 0.35);
}

.benefit-col-title {
    font-family: 'Poppins', sans-serif;
    font-size: 19px;
    font-weight: 700;
    color: #082653;
    margin-bottom: 8px;
}

.benefit-col-desc {
    font-size: 14px;
    line-height: 1.7;
    color: #475569;
}

/* ==========================================================================
   KATALOG PRODUK SECTION
   ========================================================================== */
.catalog-section {
    padding: 18px 32px 20px;
    background: #ffffff;
    text-align: center;
}

.catalog-container {
    max-width: 1360px;
    margin: 0 auto;
}

.catalog-main-title {
    font-family: 'Poppins', sans-serif;
    font-size: 38px;
    font-weight: 800;
    color: #082653;
    line-height: 1.25;
    max-width: 760px;
    margin: 0 auto 6px;
}

.catalog-main-sub {
    font-size: 15.5px;
    line-height: 1.7;
    color: var(--text-secondary);
    max-width: 660px;
    margin: 0 auto 10px;
}

/* Search Box */
.catalog-search-wrap {
    width: 100%;
    max-width: 680px;
    margin: 0 auto 12px;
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
    cursor: pointer;
    flex-shrink: 0;
    transition: all .2s ease;
}

.catalog-search-btn:hover {
    background: linear-gradient(135deg, #061c3d, #061c3d);
    box-shadow: 0 4px 14px rgba(8, 38, 83, 0.4);
    transform: scale(1.05);
}

/* Category Filter Pills */
.category-filter-wrap {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 10px;
    max-width: 900px;
    margin: 0 auto 16px;
}

.category-pill {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 22px;
    border-radius: var(--radius-full);
    font-size: 13.5px;
    font-weight: 700;
    color: #475569;
    background: #ffffff;
    border: 1.5px solid #e2e8f0;
    cursor: pointer;
    box-shadow: 0 2px 8px rgba(8, 38, 83, 0.04);
    transition: all .2s ease;
}

.category-pill .category-pill-icon {
    color: #082653;
    font-size: 14px;
    transition: color .2s;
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

/* Products Grid */
.products-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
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
    transition: all .3s cubic-bezier(0.16, 1, 0.3, 1);
}

.product-item-card:hover {
    transform: translateY(-7px);
    border-color: #ffd4d8;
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

/* Category Badge on Image */
.product-badge-float {
    position: absolute;
    top: 12px;
    left: 12px;
    padding: 4px 10px;
    border-radius: var(--radius-full);
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(8px);
    border: 1px solid rgba(8, 38, 83, 0.3);
    font-size: 11px;
    font-weight: 800;
    color: #082653;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
}

/* Stock Status Badge on Image */
.product-stock-float {
    position: absolute;
    top: 12px;
    right: 12px;
    padding: 4px 10px;
    border-radius: var(--radius-full);
    background: rgba(255, 255, 255, 0.94);
    backdrop-filter: blur(8px);
    border: 1px solid #e2e8f0;
    font-size: 11px;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 6px;
    color: #15803d;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
}

.stock-indicator-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #22c55e;
    box-shadow: 0 0 6px #22c55e;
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

.product-desc {
    margin: 0 0 12px 0;
    min-height: 63px;
    font-size: 13px;
    line-height: 1.65;
    color: #4a5568;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
    text-align: left;
}

.product-price {
    font-family: 'Poppins', sans-serif;
    font-size: 20px;
    font-weight: 800;
    color: #d61c2f;
    margin-bottom: 16px;
}

.btn-product-ask {
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    margin-top: auto;
    padding: 12px;
    border-radius: var(--radius-md);
    background: #082653;
    font-size: 13.5px;
    font-weight: 700;
    color: #ffffff;
    transition: all .2s ease;
}

.btn-product-ask i {
    font-size: 16px;
}

.btn-product-ask:hover {
    background: linear-gradient(135deg, #25D366 0%, #128C7E 100%);
    box-shadow: 0 6px 20px rgba(37, 211, 102, 0.35);
    color: #ffffff;
    transform: translateY(-2px);
}

.empty-catalog-msg {
    grid-column: 1 / -1;
    text-align: center;
    padding: 60px 20px;
    color: #64748b;
    display: none;
}

/* ==========================================================================
   ULASAN PELANGGAN
   ========================================================================== */
.review-section {
    padding: 18px 32px 20px;
    background: #f8fafc;
    border-top: 1px solid #edf2f7;
    text-align: center;
}

.review-container {
    max-width: 980px;
    margin: 0 auto;
}

.review-summary-card {
    margin: 12px auto 14px;
    padding: 16px 24px;
    display: grid;
    grid-template-columns: 240px 1fr;
    gap: 24px;
    align-items: center;
    border: 1px solid #e2e8f0;
    border-radius: var(--radius-xl);
    background: #ffffff;
    box-shadow: 0 8px 30px rgba(8, 38, 83, 0.05);
}

.rating-score-box {
    display: flex;
    flex-direction: column;
    align-items: center;
    border-right: 1px solid #edf2f7;
    padding-right: 30px;
}

.rating-big-num {
    font-family: 'Poppins', sans-serif;
    font-size: 54px;
    font-weight: 900;
    color: #082653;
    line-height: 1;
    margin-bottom: 8px;
}

.rating-stars {
    color: #f59e0b;
    font-size: 18px;
    display: flex;
    gap: 4px;
    margin-bottom: 6px;
}

.rating-total-reviews {
    font-size: 13px;
    font-weight: 600;
    color: #64748b;
}

.rating-bars-box {
    display: flex;
    flex-direction: column;
    gap: 10px;
    text-align: left;
}

.rating-bar-row {
    display: flex;
    align-items: center;
    gap: 12px;
}

.bar-star-label {
    width: 32px;
    font-size: 13px;
    font-weight: 700;
    color: #475569;
}

.bar-track {
    flex: 1;
    height: 9px;
    border-radius: var(--radius-full);
    background: #f1f5f9;
    overflow: hidden;
}

.bar-fill {
    height: 100%;
    border-radius: var(--radius-full);
    background: linear-gradient(90deg, #082653, #991B1B);
}

.bar-percent {
    width: 42px;
    text-align: right;
    font-size: 13px;
    font-weight: 700;
    color: #475569;
}

.btn-write-review {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 14px 30px;
    border-radius: var(--radius-full);
    border: none;
    outline: none;
    background: linear-gradient(135deg, #B91C1C 0%, #991B1B 100%);
    font-size: 14.5px;
    font-weight: 800;
    color: #ffffff;
    box-shadow: 0 6px 20px rgba(153, 27, 27, 0.35);
    margin-bottom: 14px;
    cursor: pointer;
    transform: none !important;
    transition: background .2s ease, box-shadow .2s ease;
}

.btn-write-review:hover,
.btn-write-review:active,
.btn-write-review:focus {
    background: linear-gradient(135deg, #B91C1C 0%, #7F1D1D 100%);
    transform: none !important;
    box-shadow: 0 6px 20px rgba(153, 27, 27, 0.42);
    color: #ffffff;
    border: none;
    outline: none;
}

.reviews-cards-row {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
    text-align: left;
}

.user-review-card {
    padding: 24px;
    display: flex;
    flex-direction: column;
    gap: 12px;
    border: 1px solid #e2e8f0;
    border-radius: var(--radius-lg);
    background: #ffffff;
    box-shadow: 0 4px 18px rgba(8, 38, 83, 0.04);
    transform: none !important;
    transition: border-color .2s ease, box-shadow .2s ease;
}

.user-review-card:hover,
.user-review-card:active {
    border-color: #ffd4d8;
    transform: none !important;
    box-shadow: 0 8px 24px rgba(153, 27, 27, 0.08);
}

.user-review-header {
    display: flex;
    align-items: center;
    gap: 12px;
}

.user-avatar-circle {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    background: linear-gradient(135deg, #082653 0%, #082653 100%);
    color: #ffffff;
    font-family: 'Poppins', sans-serif;
    font-size: 15px;
    font-weight: 800;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.user-info-meta {
    display: flex;
    flex-direction: column;
}

.user-review-name {
    font-size: 15px;
    font-weight: 700;
    color: #082653;
    line-height: 1.25;
}

.user-badge-verified {
    font-size: 11px;
    color: #16a34a;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}

.user-review-stars {
    color: #f59e0b;
    font-size: 13px;
    display: flex;
    gap: 3px;
}

.user-review-text {
    font-size: 13.5px;
    line-height: 1.7;
    color: var(--text-secondary);
}

/* ==========================================================================
   INFORMASI TOKO / KONTAK & LOKASI
   ========================================================================== */
.contact-section {
    padding: 18px 32px 20px;
    background: #ffffff;
    border-top: 1px solid #edf2f7;
}

.contact-container {
    max-width: 1360px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: 1.05fr 0.95fr;
    gap: 32px;
    align-items: center;
}

.contact-left {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
}

.contact-pill {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 7px 16px;
    border: 1px solid rgba(255, 77, 94, 0.4);
    border-radius: var(--radius-full);
    background: rgba(153, 27, 27, 0.08);
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 1.5px;
    color: #991B1B;
    margin-bottom: 12px;
}

.contact-pill-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #991B1B;
    box-shadow: 0 0 8px #991B1B;
}

.contact-h2 {
    font-family: 'Poppins', sans-serif;
    font-size: 38px;
    font-weight: 800;
    line-height: 1.25;
    color: #082653;
    margin-bottom: 14px;
}

.contact-h2 span {
    color: #d61c2f;
}

.contact-desc {
    font-size: 15.5px;
    line-height: 1.75;
    color: var(--text-secondary);
    margin-bottom: 18px;
}

.contact-details-list {
    display: flex;
    flex-direction: column;
    gap: 14px;
    margin-bottom: 20px;
    width: 100%;
}

.contact-detail-row {
    display: flex;
    align-items: flex-start;
    gap: 16px;
    padding: 16px 20px;
    border-radius: var(--radius-md);
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    transition: all .2s ease;
}

.contact-detail-row:hover {
    background: #ffffff;
    border-color: #ffd4d8;
    box-shadow: 0 6px 20px rgba(153, 27, 27, 0.08);
}

/* Jam Operasional Card Sesuai Mockup */
.operational-hours-card {
    background: #ffffff;
    border: 1.5px solid #dce4ee;
    border-radius: var(--radius-lg);
    padding: 20px 24px;
    box-shadow: 0 4px 18px rgba(8, 38, 83, 0.04);
    transition: all .2s ease;
}

.operational-hours-card:hover {
    border-color: #ffd4d8;
    box-shadow: 0 8px 24px rgba(153, 27, 27, 0.08);
}

.operational-hours-title {
    font-family: 'Poppins', sans-serif;
    font-size: 16.5px;
    font-weight: 800;
    color: #082653;
    margin-bottom: 12px;
}

.operational-hours-table {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.operational-row {
    display: flex;
    align-items: center;
    font-size: 14.5px;
    line-height: 1.5;
}

.operational-row .op-day {
    width: 150px;
    color: #556477;
    font-weight: 500;
    flex-shrink: 0;
}

.operational-row .op-time {
    color: #082653;
    font-weight: 600;
    letter-spacing: 0.3px;
}

.operational-row .op-time.op-closed {
    color: #991B1B;
    font-weight: 700;
}

.contact-icon-bubble {
    width: 44px;
    height: 44px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 1px solid #ffd4d8;
    border-radius: 12px;
    background: #fff0f2;
    color: #991B1B;
    font-size: 18px;
}

.contact-label {
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1.2px;
    text-transform: uppercase;
    color: #94a3b8;
    margin-bottom: 2px;
}

.contact-val {
    font-size: 14.5px;
    font-weight: 600;
    color: #082653;
    line-height: 1.5;
}

.contact-buttons-row {
    display: flex;
    flex-wrap: wrap;
    gap: 14px;
}

.btn-whatsapp-large {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 14px 28px;
    border-radius: var(--radius-full);
    background: linear-gradient(135deg, #25D366 0%, #128C7E 100%);
    font-size: 14.5px;
    font-weight: 800;
    color: #ffffff;
    box-shadow: 0 6px 22px rgba(37, 211, 102, 0.35);
    transition: all .25s ease;
}

.btn-whatsapp-large:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 28px rgba(37, 211, 102, 0.5);
    color: #ffffff;
}

.btn-instagram-large {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 14px 26px;
    border-radius: var(--radius-full);
    background: #ffffff;
    border: 1.5px solid #ffd4d8;
    font-size: 14.5px;
    font-weight: 700;
    color: #d61c2f;
    transition: all .25s ease;
}

.btn-instagram-large:hover {
    background: #fff0f2;
    border-color: #991B1B;
    transform: translateY(-2px);
}

/* Map Column */
.contact-map-col {
    position: relative;
    border-radius: var(--radius-xl);
    overflow: hidden;
    box-shadow: 0 16px 45px rgba(8, 38, 83, 0.12);
    border: 1px solid #e2e8f0;
}

.contact-map-svg {
    width: 100%;
    height: 480px;
    display: block;
    object-fit: cover;
}

.contact-map-card {
    position: absolute;
    bottom: 20px;
    left: 20px;
    right: 20px;
    padding: 18px 24px;
    border-radius: var(--radius-lg);
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
    border: 1.5px solid #e2e8f0;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    box-shadow: 0 12px 36px rgba(8, 38, 83, 0.12), 0 2px 8px rgba(0, 0, 0, 0.04);
}

.map-card-name {
    display: block;
    font-family: 'Poppins', sans-serif;
    font-size: 15px;
    font-weight: 700;
    color: #082653;
    margin-bottom: 2px;
}

.map-card-address {
    font-size: 12.5px;
    color: #475569;
}

.btn-directions {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 18px;
    border-radius: var(--radius-full);
    background: linear-gradient(135deg, #B91C1C 0%, #991B1B 100%);
    font-size: 13px;
    font-weight: 700;
    color: #ffffff;
    flex-shrink: 0;
    box-shadow: 0 4px 14px rgba(153, 27, 27, 0.35);
    transition: all .2s ease;
}

.btn-directions:hover {
    transform: scale(1.05);
    background: linear-gradient(135deg, #B91C1C 0%, #7F1D1D 100%);
    box-shadow: 0 6px 18px rgba(153, 27, 27, 0.45);
    color: #ffffff;
}

/* ==========================================================================
   FOOTER
   ========================================================================== */
.site-footer {
    background: #ffffff;
    border-top: 1px solid #e8edf4;
    height: 56px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #5b616e;
    font-size: 13.5px;
    text-align: center;
    padding: 0 20px;
}

.site-footer p strong {
    color: #082653;
}

.site-footer p .brand-toko-listrik {
    color: #082653;
}

.site-footer p .brand-sinar,
.site-footer p .brand-sejahtera {
    color: #991B1B;
}

/* ==========================================================================
   MODAL TULIS ULASAN TOKO
   ========================================================================== */
.review-modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(4, 9, 20, 0.76);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    z-index: 2000;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    opacity: 0;
    visibility: hidden;
    transition: all .3s cubic-bezier(0.16, 1, 0.3, 1);
}

.review-modal-overlay.show {
    opacity: 1;
    visibility: visible;
}

.review-modal-card {
    width: 100%;
    max-width: 780px;
    background: #ffffff;
    border-radius: var(--radius-xl);
    overflow: hidden;
    box-shadow: 0 25px 60px rgba(0, 0, 0, 0.5);
    display: grid;
    grid-template-columns: 280px 1fr;
    transform: scale(0.94) translateY(10px);
    transition: all .35s cubic-bezier(0.16, 1, 0.3, 1);
}

.review-modal-overlay.show .review-modal-card {
    transform: scale(1) translateY(0);
}

.modal-left-col {
    background: linear-gradient(180deg, #ffffff 0%, #fbf9f6 58%, #f5f1eb 100%);
    padding: 30px 26px 0;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    gap: 18px;
    color: #082653;
    position: relative;
    overflow: hidden;
    border-right: 1px solid #ebe6df;
}

.modal-left-brand {
    position: relative;
    z-index: 1;
    display: flex;
    align-items: center;
    gap: 12px;
}

.modal-bolt-badge {
    width: 42px;
    height: 42px;
    border-radius: 12px;
    background: #7F1D1D;
    border: 2px solid #D4AF37;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 12px rgba(212, 175, 55, 0.25);
    flex-shrink: 0;
}

.modal-brand-text {
    font-family: 'Outfit', sans-serif;
    font-size: 15px;
    font-weight: 800;
    color: #991B1B;
    letter-spacing: -0.2px;
}

.modal-left-body {
    position: relative;
    z-index: 1;
    margin: 4px 0 0;
}

.modal-left-title {
    font-family: 'Poppins', sans-serif;
    font-size: 24px;
    font-weight: 800;
    line-height: 1.28;
    margin-bottom: 12px;
    color: #082653;
}

.modal-left-title span {
    color: #991B1B;
}

.modal-left-desc {
    font-size: 13px;
    line-height: 1.65;
    color: #334155;
    font-weight: 500;
}

.modal-left-illustration {
    position: relative;
    z-index: 1;
    margin: auto -26px 0;
    width: calc(100% + 52px);
    display: flex;
    align-items: flex-end;
    justify-content: center;
    pointer-events: none;
}

.modal-left-illustration svg {
    width: 100%;
    height: auto;
    display: block;
}

.modal-left-footer {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 11.5px;
    font-weight: 500;
    color: #cbd5e1;
    background: rgba(255, 255, 255, 0.08);
    padding: 8px 12px;
    border-radius: 10px;
    border: 1px solid rgba(255, 255, 255, 0.12);
}

.modal-right-col {
    padding: 32px 36px;
    display: flex;
    flex-direction: column;
}

.modal-header-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 20px;
}

.modal-form-title {
    font-family: 'Poppins', sans-serif;
    font-size: 20px;
    font-weight: 800;
    color: #082653;
}

.btn-modal-close-icon {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    background: #f1f5f9;
    color: #64748b;
    border: none;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all .2s;
}

.btn-modal-close-icon:hover {
    background: #e2e8f0;
    color: #082653;
}

.modal-form {
    display: flex;
    flex-direction: column;
    gap: 14px;
}

.modal-inputs-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
}

.modal-field {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.modal-label {
    font-size: 12px;
    font-weight: 700;
    color: #334155;
}

.modal-input,
.modal-textarea {
    width: 100%;
    padding: 10px 14px;
    border-radius: 10px;
    border: 1px solid #cbd5e1;
    font-family: 'Inter', sans-serif;
    font-size: 13.5px;
    color: #082653;
    outline: none;
    transition: all .2s ease;
    background: #ffffff;
}

.modal-input:focus,
.modal-textarea:focus {
    border-color: #082653;
    box-shadow: 0 0 0 3px rgba(8, 38, 83, 0.15);
}

.modal-rating-card {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px 16px;
    border-radius: 12px;
    background: #f0f7ff;
    border: 1.5px solid #dbeafe;
}

.modal-rating-head {
    font-size: 11px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    color: #082653;
    display: block;
    margin-bottom: 2px;
}

.modal-rating-feedback {
    font-size: 12.5px;
    color: #082653;
    font-weight: 700;
}

.modal-stars-interactive {
    display: flex;
    gap: 6px;
}

.star-rate-btn {
    font-size: 20px;
    color: #cbd5e1;
    cursor: pointer;
    background: none;
    border: none;
    padding: 2px;
    transition: all .15s ease;
}

.star-rate-btn.active,
.star-rate-btn:hover {
    color: #f59e0b;
    transform: scale(1.15);
}

.modal-btn-row {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 10px;
}

.btn-modal-cancel {
    padding: 10px 18px;
    border-radius: 999px;
    font-size: 13.5px;
    font-weight: 700;
    color: #64748b;
    background: none;
    border: none;
    cursor: pointer;
    transition: all .15s ease;
}

.btn-modal-cancel:hover {
    background: #f1f5f9;
    color: #082653;
}

.btn-modal-send {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 11px 22px;
    border-radius: 999px;
    background: linear-gradient(135deg, #B91C1C 0%, #991B1B 100%);
    font-size: 13.5px;
    font-weight: 800;
    color: #ffffff;
    border: none;
    box-shadow: 0 4px 16px rgba(153, 27, 27, 0.35);
    cursor: pointer;
    transition: all .2s;
}

.btn-modal-send:hover {
    background: linear-gradient(135deg, #B91C1C 0%, #7F1D1D 100%);
    transform: translateY(-1px);
    box-shadow: 0 6px 20px rgba(153, 27, 27, 0.45);
}

.btn-modal-send:disabled {
    opacity: 0.65;
    cursor: not-allowed;
    transform: none !important;
}

/* ==========================================================================
   TOAST NOTIFIKASI
   ========================================================================== */
.review-toast-container {
    position: fixed;
    bottom: 24px;
    right: 24px;
    z-index: 3000;
    opacity: 0;
    visibility: hidden;
    transform: translateY(20px);
    transition: all .3s cubic-bezier(0.16, 1, 0.3, 1);
}

.review-toast-container.show {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}

.review-toast-card {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    padding: 18px 22px;
    border-radius: var(--radius-lg);
    background: #ffffff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 16px 40px rgba(8, 38, 83, 0.16);
    position: relative;
    overflow: hidden;
    max-width: 420px;
}

.review-toast-icon {
    font-size: 22px;
    color: #22c55e;
    flex-shrink: 0;
    margin-top: 2px;
}

.toast-warning .review-toast-icon {
    color: #f59e0b;
}

.review-toast-content {
    flex: 1;
}

.review-toast-title {
    font-family: 'Poppins', sans-serif;
    font-size: 14.5px;
    font-weight: 700;
    color: #082653;
    margin-bottom: 2px;
}

.review-toast-desc {
    font-size: 12.5px;
    line-height: 1.5;
    color: #64748b;
}

.review-toast-meta {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-top: 6px;
    font-size: 12px;
}

.review-toast-stars {
    color: #f59e0b;
}

.review-toast-author {
    color: #475569;
    font-weight: 600;
}

.review-toast-close {
    color: #94a3b8;
    cursor: pointer;
}

.review-toast-close:hover {
    color: #082653;
}

.review-toast-progress {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: #f1f5f9;
}

.review-toast-progress-bar {
    height: 100%;
    background: #22c55e;
    width: 0;
}

.toast-warning .review-toast-progress-bar {
    background: #f59e0b;
}

@keyframes toastProgress {
    from { width: 100%; }
    to { width: 0%; }
}

/* ==========================================================================
   RESPONSIVE DESIGN (DESKTOP, TABLET & MOBILE LENGKAP)
   ========================================================================== */

/* 1. LAYOUT 1200px (Desktop Kecil / Laptop) */
@media (max-width: 1200px) {
    .header-main {
        padding: 10px 24px;
    }
    .hero-container {
        gap: 32px;
    }
    .products-grid {
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }
    .trust-strip-inner {
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
    }
}

/* 2. LAYOUT 1024px (Tablet Landscape) */
@media (max-width: 1024px) {
    .about-container {
        grid-template-columns: 1fr;
        gap: 36px;
    }
    .about-h2 {
        font-size: 34px;
    }
}

/* 3. LAYOUT 992px (Tablet Portrait) */
@media (max-width: 992px) {
    .hero-container {
        grid-template-columns: 1fr;
        gap: 24px;
        text-align: left;
    }
    .hero-content {
        align-items: flex-start;
        text-align: left;
        padding-bottom: 10px;
    }
    .hero-clean-tag {
        align-self: flex-start;
        text-align: left;
    }
    .hero-clean-h1 {
        text-align: left;
    }
    .hero-clean-tagline {
        text-align: left;
    }
    .hero-clean-desc {
        text-align: left;
    }
    .hero-clean-btn-wa {
        align-self: flex-start;
    }
    .hero-clean-stats {
        align-self: flex-start;
    }
    .hero-actions-modern {
        justify-content: center;
        width: 100%;
    }
    .hero-trust-card-pill {
        justify-content: center;
        flex-wrap: wrap;
        border-radius: 20px;
        gap: 14px;
    }
    .hero-visual-col {
        margin-top: 10px;
        width: 100%;
        justify-content: center;
    }
    .hero-photo-wrap {
        max-width: 460px;
    }
    .hero-main-title-modern {
        font-size: clamp(36px, 6vw, 46px);
    }
    .title-line-brand {
        justify-content: center;
    }
    .about-container {
        grid-template-columns: 1fr;
        gap: 32px;
    }
    .benefit-cards-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 18px;
    }
    .contact-container {
        grid-template-columns: 1fr;
        gap: 32px;
    }
    .review-summary-card {
        grid-template-columns: 1fr;
        text-align: center;
        gap: 24px;
    }
    .rating-score-box {
        border-right: none;
        border-bottom: 1px solid #edf2f7;
        padding-right: 0;
        padding-bottom: 20px;
    }
    .reviews-cards-row {
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
    }
    .review-modal-card {
        grid-template-columns: 1fr;
    }
    .modal-left-col {
        display: none;
    }
}

/* 4. LAYOUT 768px (Mobile Lebar / Tablet Mini) */
@media (max-width: 768px) {
    .header-main {
        padding: 10px 16px;
    }
    .hero-container,
    .hero-trust-strip,
    .about-section,
    .benefit-section,
    .catalog-section,
    .review-section,
    .contact-section,
    .site-footer {
        padding-left: 16px;
        padding-right: 16px;
    }
    .about-section,
    .benefit-section,
    .catalog-section,
    .review-section,
    .contact-section {
        padding-top: 16px;
        padding-bottom: 16px;
    }
    .hero-main-title {
        font-size: 38px;
    }
    .trust-strip-inner {
        grid-template-columns: 1fr;
        gap: 12px;
        padding: 18px 16px;
    }
    .products-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 14px;
    }
    .benefit-cards-grid,
    .reviews-cards-row {
        grid-template-columns: 1fr;
    }
    .contact-buttons-row {
        flex-direction: column;
        width: 100%;
        gap: 10px;
    }
    .btn-whatsapp-large,
    .btn-instagram-large {
        width: 100%;
        justify-content: center;
        padding: 13px 20px;
    }
    .modal-inputs-row {
        grid-template-columns: 1fr;
    }
    .modal-right-col {
        padding: 24px 20px;
    }
}

/* 5. LAYOUT 640px (Mobile Standar & Smartphone) */
@media (max-width: 640px) {
    /* Header & Drawer Nav */
    .top-header {
        position: sticky;
        top: 0;
    }
    .header-main {
        min-height: 56px;
        padding: 8px 12px;
        gap: 8px;
    }
    .header-bolt-badge {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        flex-shrink: 0;
    }
    .header-bolt-badge svg {
        width: 18px;
        height: 18px;
    }
    .header-brand-clean {
        gap: 8px;
        flex-shrink: 0;
    }
    .header-brand-info {
        display: flex;
        flex-direction: column;
        justify-content: center;
        white-space: nowrap;
    }
    .header-brand-sub {
        font-size: 8.5px;
        letter-spacing: 0.8px;
        white-space: nowrap;
        line-height: 1.2;
    }
    .header-brand-main {
        font-size: 14.5px;
        line-height: 1.15;
        white-space: nowrap;
    }
    .header-actions {
        gap: 6px;
        flex-shrink: 1;
        min-width: 0;
    }
    .header-store-status {
        padding: 3px 8px;
        gap: 5px;
        flex-shrink: 1;
        min-width: 0;
    }
    .store-status-city {
        display: none;
    }
    .store-status-pill {
        padding: 2.5px 7px;
        font-size: 9.5px;
        white-space: nowrap;
    }
    .header-btn-hamburger {
        width: 38px;
        height: 38px;
        padding: 6px;
    }
    .nav-drawer-menu {
        top: 66px;
        right: 12px;
        left: 12px;
        width: auto;
        max-width: 340px;
        margin-left: auto;
        max-height: calc(100vh - 84px);
        overflow-y: auto;
        -webkit-overflow-scrolling: touch;
        border-radius: 20px;
        padding: 12px 10px 16px 10px;
        box-shadow: 0 16px 45px rgba(0, 0, 0, 0.35);
    }
    .drawer-link {
        padding: 10px 12px;
        font-size: 14px;
        gap: 12px;
        border-radius: 12px;
    }
    .drawer-link-icon svg {
        width: 19px;
        height: 19px;
    }
    .btn-drawer-login {
        padding: 11px 16px;
        font-size: 14px;
        border-radius: 14px;
        margin-top: 8px;
    }

    /* Hero Section Sesuai Desain Baru */
    .hero-section {
        padding-top: 32px;
        padding-bottom: 14px;
    }
    .hero-container {
        flex-direction: column;
        gap: 20px;
        width: 100%;
        box-sizing: border-box;
        padding: 0 16px;
        text-align: left;
    }
    .hero-content {
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
        gap: 10px;
        align-items: stretch;
        text-align: left;
    }
    .hero-clean-tag {
        font-size: clamp(8.5px, 2.45vw, 10.5px);
        letter-spacing: 0.4px;
        padding: 6px 11px;
        gap: 7px;
        white-space: nowrap;
        max-width: 100%;
        box-sizing: border-box;
        align-self: flex-start;
        text-align: left;
    }
    .hero-clean-tag-dot {
        width: 7px;
        height: 7px;
    }
    .hero-clean-h1 {
        font-size: clamp(26px, 7.2vw, 35px);
        letter-spacing: -1px;
        line-height: 1.12;
        text-align: left;
    }
    .hero-clean-tagline {
        font-size: 11px;
        letter-spacing: 1.8px;
        text-align: left;
    }
    .hero-clean-desc {
        font-size: 14px;
        line-height: 1.6;
        text-align: left;
    }
    .hero-clean-btn-wa {
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
        justify-content: center;
        margin-top: 2px;
        padding: 13px 20px;
        font-size: 15px;
        align-self: stretch;
    }
    .hero-clean-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
        margin-top: 0;
        padding: 12px 6px;
        align-self: stretch;
        gap: 0;
    }
    .hero-stat-col {
        padding: 0 6px;
        align-items: center;
        text-align: center;
        min-width: 0;
    }
    .hero-stat-val {
        font-size: 19px;
    }
    .hero-stat-lbl {
        font-size: 10.5px;
        line-height: 1.3;
    }
    .hero-visual-svg-wrap,
    .hero-visual-wrap {
        width: 100%;
        max-width: 460px;
    }
    .title-line-brand {
        justify-content: center;
    }
    .trust-item {
        gap: 10px;
    }
    .trust-icon-box {
        width: 38px;
        height: 38px;
        font-size: 15px;
        border-radius: 10px;
    }
    .trust-title {
        font-size: 12.5px;
    }
    .trust-sub {
        font-size: 10.5px;
    }

    /* Tentang Toko (About) */
    .about-section {
        padding: 10px 14px 14px 14px;
    }
    .about-eyebrow {
        font-size: 11px;
        padding: 5px 12px;
    }
    .about-h2 {
        font-size: clamp(22px, 6.5vw, 28px);
        line-height: 1.25;
        letter-spacing: -0.6px;
    }
    .about-desc {
        font-size: 13.5px;
        line-height: 1.65;
    }
    .about-highlights-row {
        gap: 8px;
        width: 100%;
    }
    .about-pill-check {
        padding: 7px 12px;
        font-size: 11.5px;
        width: 100%;
        justify-content: flex-start;
    }
    .about-hero-banner {
        flex-direction: column;
        align-items: flex-start;
        padding: 16px 14px;
        border-radius: 18px;
        gap: 12px;
    }
    .about-banner-title {
        font-size: 16px;
    }
    .about-banner-svg {
        align-self: center;
        width: 120px;
        height: 90px;
    }
    .about-feature-card {
        padding: 12px 12px 12px 16px;
        border-radius: 16px;
        gap: 12px;
    }
    .about-card-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
    }
    .about-card-icon svg {
        width: 20px;
        height: 20px;
    }
    .about-card-title {
        font-size: 14px;
    }
    .about-card-sub {
        font-size: 12px;
        line-height: 1.5;
    }
    .about-card-number {
        display: none;
    }

    /* Keunggulan Utama (Benefit) */
    .benefit-section {
        padding: 14px 14px;
    }
    .section-title {
        font-size: clamp(21px, 6vw, 26px);
        line-height: 1.25;
        margin-bottom: 6px;
    }
    .section-sub {
        font-size: 13px;
        line-height: 1.6;
        margin-bottom: 12px;
    }
    .benefit-card-col {
        padding: 18px 14px;
        border-radius: 16px;
    }
    .benefit-col-icon {
        width: 44px;
        height: 44px;
        font-size: 18px;
        border-radius: 12px;
        margin-bottom: 12px;
    }
    .benefit-col-title {
        font-size: 16px;
    }
    .benefit-col-desc {
        font-size: 13px;
        line-height: 1.6;
    }

    /* Katalog Section */
    .catalog-section {
        padding: 14px 14px;
    }
    .catalog-main-title {
        font-size: clamp(21px, 6vw, 26px);
        line-height: 1.25;
    }
    .catalog-main-sub {
        font-size: 13px;
        line-height: 1.6;
        margin-bottom: 14px;
    }
    .catalog-search-wrap {
        margin-bottom: 12px;
    }
    .catalog-search-box {
        padding: 4px 6px 4px 14px;
    }
    .catalog-search-input {
        font-size: 13px;
    }
    .catalog-search-btn {
        width: 36px;
        height: 36px;
        font-size: 13px;
    }
    .category-filter-wrap {
        display: flex;
        flex-wrap: nowrap;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        padding: 4px 2px 10px;
        justify-content: flex-start;
        gap: 8px;
        width: 100%;
        scrollbar-width: none;
    }
    .category-filter-wrap::-webkit-scrollbar {
        display: none;
    }
    .category-pill {
        padding: 7px 14px;
        font-size: 12px;
        flex-shrink: 0;
        white-space: nowrap;
    }

    /* Produk Grid Mobile 2 Kolom Cantik */
    .products-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
    }
    .product-item-card {
        border-radius: 14px;
    }
    .product-img-box {
        height: 145px;
    }
    .product-badge-float {
        top: 6px;
        left: 6px;
        padding: 2.5px 6px;
        font-size: 9px;
    }
    .product-stock-float {
        top: 6px;
        right: 6px;
        padding: 2.5px 6px;
        font-size: 9px;
        gap: 4px;
    }
    .stock-indicator-dot {
        width: 5px;
        height: 5px;
    }
    .product-details {
        padding: 10px 8px;
    }
    .product-name {
        font-size: 12.5px;
        line-height: 1.35;
        margin-bottom: 4px;
    }
    .product-desc {
        font-size: 11px;
        line-height: 1.45;
        min-height: 48px;
        margin-bottom: 6px;
        -webkit-line-clamp: 3;
    }
    .product-price {
        font-size: 14.5px;
        margin-bottom: 8px;
    }
    .btn-product-ask {
        padding: 7.5px 6px;
        font-size: 11px;
        gap: 5px;
        border-radius: 9px;
    }

    /* Review Section */
    .review-section {
        padding: 14px 14px;
    }
    .review-summary-card {
        padding: 14px 12px;
        border-radius: 16px;
        margin: 10px auto 12px;
        gap: 14px;
    }
    .rating-big-num {
        font-size: 40px;
        margin-bottom: 2px;
    }
    .rating-stars {
        font-size: 15px;
        margin-bottom: 4px;
    }
    .rating-total-reviews {
        font-size: 11.5px;
    }
    .rating-bars-box {
        gap: 6px;
        width: 100%;
    }
    .bar-star-label {
        font-size: 11px;
        width: 24px;
    }
    .bar-track {
        height: 6px;
    }
    .bar-percent {
        font-size: 11px;
        width: 32px;
    }
    .btn-write-review {
        width: 100%;
        max-width: 280px;
        padding: 10px 18px;
        font-size: 13px;
        margin-bottom: 12px;
        border: none;
        outline: none;
        transform: none !important;
    }
    .btn-write-review:hover,
    .btn-write-review:active {
        transform: none !important;
    }
    .user-review-card {
        padding: 14px 12px;
        border-radius: 14px;
        gap: 8px;
        transform: none !important;
    }
    .user-review-card:hover,
    .user-review-card:active {
        transform: none !important;
    }
    .user-avatar-circle {
        width: 34px;
        height: 34px;
        font-size: 12.5px;
    }
    .user-review-name {
        font-size: 13px;
    }
    .user-badge-verified {
        font-size: 10px;
    }
    .user-review-text {
        font-size: 12px;
        line-height: 1.55;
    }

    /* Kontak & Lokasi */
    .contact-section {
        padding: 14px 14px 16px;
    }
    .contact-h2 {
        font-size: clamp(21px, 6vw, 26px);
        line-height: 1.25;
        margin-bottom: 8px;
    }
    .contact-desc {
        font-size: 13px;
        line-height: 1.6;
        margin-bottom: 14px;
    }
    .contact-details-list {
        gap: 10px;
        margin-bottom: 14px;
    }
    .contact-detail-row {
        padding: 10px 12px;
        gap: 10px;
        border-radius: 12px;
    }
    .contact-icon-bubble {
        width: 36px;
        height: 36px;
        font-size: 15px;
        border-radius: 10px;
    }
    .contact-label {
        font-size: 9.5px;
    }
    .contact-val {
        font-size: 12.5px;
        line-height: 1.45;
    }
    .operational-hours-card {
        padding: 12px 14px;
        border-radius: 14px;
    }
    .operational-hours-title {
        font-size: 13.5px;
        margin-bottom: 6px;
    }
    .operational-row {
        font-size: 12.5px;
        justify-content: space-between;
    }
    .operational-row .op-day {
        width: auto;
    }
    .contact-buttons-row {
        gap: 8px;
    }
    .btn-whatsapp-large,
    .btn-instagram-large {
        padding: 11px 16px;
        font-size: 13px;
    }
    .contact-map-col {
        border-radius: 16px;
    }
    .contact-map-svg {
        height: 280px;
    }
    .contact-map-card {
        bottom: 8px;
        left: 8px;
        right: 8px;
        padding: 10px 12px;
        border-radius: 12px;
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
    }
    .map-card-name {
        font-size: 13px;
    }
    .map-card-address {
        font-size: 10.5px;
    }
    .btn-directions {
        width: 100%;
        justify-content: center;
        padding: 8px 12px;
        font-size: 12px;
    }

    /* Modal Ulasan & Toast */
    .review-modal-card {
        border-radius: 18px;
        margin: 10px;
        max-height: calc(100vh - 20px);
        overflow-y: auto;
    }
    .modal-right-col {
        padding: 18px 14px;
    }
    .modal-form-title {
        font-size: 17px;
    }
    .modal-rating-card {
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
        padding: 10px 12px;
    }
    .modal-btn-row {
        flex-direction: column-reverse;
        width: 100%;
        gap: 8px;
    }
    .btn-modal-cancel,
    .btn-modal-send {
        width: 100%;
        justify-content: center;
        padding: 10px;
    }
    .review-toast-container {
        bottom: 12px;
        left: 12px;
        right: 12px;
    }
    .review-toast-card {
        padding: 12px 14px;
        border-radius: 14px;
    }

    /* Footer */
    .site-footer {
        height: auto;
        min-height: 44px;
        padding: 12px 14px;
        font-size: 11px;
        line-height: 1.5;
        text-align: center;
    }
}

/* 6. LAYOUT <= 360px (Smartphone Layar Kecil) */
@media (max-width: 360px) {
    .header-main {
        padding: 8px 8px;
    }
    .header-brand-clean {
        gap: 6px;
        flex-shrink: 0;
    }
    .header-bolt-badge {
        width: 32px;
        height: 32px;
    }
    .header-brand-info {
        white-space: nowrap;
    }
    .header-brand-sub {
        display: block !important;
        font-size: 7.5px;
        letter-spacing: 0.5px;
        white-space: nowrap;
    }
    .header-brand-main {
        font-size: 13px;
        white-space: nowrap;
    }
    .store-status-pill {
        font-size: 8.5px;
        padding: 2px 5px;
        white-space: nowrap;
    }
    .products-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 8px;
    }
    .product-img-box {
        height: auto;
        aspect-ratio: 1 / 1;
    }
    .product-details {
        padding: 9px 7px;
    }
    .product-name {
        font-size: 12px;
    }
    .product-price {
        font-size: 13.5px;
    }
    .btn-product-ask {
        font-size: 10.5px;
        padding: 7px 6px;
    }
}

/* ==========================================================================
   MODAL POPUP DETAIL PRODUK KATALOG
   ========================================================================== */
.product-item-card {
    cursor: pointer;
}

.product-meta-shopee {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    margin-bottom: 12px;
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
    padding: 26px 28px 26px;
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
    border: none;
    background: transparent;
    color: #0e2b6b;
    font-size: 22px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: background 0.15s ease, color 0.15s ease;
    z-index: 5;
}

.btn-close-pd:hover {
    background: #eff5ff;
    color: #082653;
}

.pd-gallery-col {
    display: flex;
    flex-direction: column;
    min-width: 0;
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
    color: #082653;
}

.pd-thumbs-row {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-top: 12px;
}

.pd-thumbs-list {
    display: flex;
    align-items: center;
    gap: 10px;
    flex: 1;
    min-width: 0;
    overflow-x: auto;
    padding: 2px 0;
}

.pd-thumb-btn {
    width: 78px;
    height: 66px;
    border-radius: 12px;
    overflow: hidden;
    border: 2px solid #e2e8f0;
    padding: 0;
    background: #f8fafc;
    cursor: pointer;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}

.pd-thumb-btn.active {
    border-color: #082653;
    box-shadow: 0 0 0 2px rgba(8, 38, 83, 0.18);
}

.pd-thumb-btn img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    object-position: center;
    padding: 4px;
    box-sizing: border-box;
    display: block;
}

.pd-thumb-next {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    border: 1px solid #dbeafe;
    background: #ffffff;
    color: #0e2b6b;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    box-shadow: 0 2px 8px rgba(8, 38, 83, 0.08);
    flex-shrink: 0;
    transition: background 0.15s ease, color 0.15s ease;
}

.pd-thumb-next:hover {
    background: #eff5ff;
    color: #082653;
}

.pd-info-col {
    display: flex;
    flex-direction: column;
    min-width: 0;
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
    box-shadow: 0 4px 12px rgba(14, 43, 107, 0.18);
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
    border: none;
    background: linear-gradient(135deg, #10327a 0%, #0a2259 100%);
    color: #ffffff;
    font-family: 'Inter', sans-serif;
    font-size: 14.5px;
    font-weight: 700;
    cursor: pointer;
    box-shadow: 0 8px 20px rgba(10, 34, 89, 0.24);
    transition: filter 0.15s ease, transform 0.15s ease;
}

.pd-cta-btn:hover {
    filter: brightness(1.08);
}

@media (max-width: 768px) {
    .product-detail-overlay {
        padding: 12px;
    }
    .product-detail-card {
        grid-template-columns: 1fr;
        padding: 18px;
        gap: 18px;
        border-radius: 20px;
    }
    .pd-title {
        font-size: 21px;
    }
    .pd-price {
        font-size: 22px;
    }
    .pd-thumb-btn {
        width: 64px;
        height: 54px;
    }
}
</style>
</head>

<body>

@php
    $store = $store ?? \App\Http\Controllers\ProfilTokoController::getProfile();
    $nowWita = \Carbon\Carbon::now('Asia/Makassar');
    $isSunday = $nowWita->isSunday();
    $currentDecHour = $nowWita->hour + ($nowWita->minute / 60);

    // Hitung jam operasional dinamis dari data profil toko
    $rawBuka = str_replace([':', ' '], '.', $store['buka'] ?? '08.00');
    $rawTutup = str_replace([':', ' '], '.', $store['tutup'] ?? '22.00');
    $bukaDec = floatval($rawBuka) > 0 ? floatval($rawBuka) : 8.0;
    $tutupDec = floatval($rawTutup) > 0 ? floatval($rawTutup) : 22.0;

    $isStoreOpen = !$isSunday && ($currentDecHour >= $bukaDec && $currentDecHour < $tutupDec);
    $jamOperasionalLabel = ($store['buka'] ?? '08.00') . '–' . ($store['tutup'] ?? '22.00');
@endphp

<div class="site-wrapper">

    <!-- HEADER (SESUAI GAMBAR DAN DESAIN TERBARU USER) -->
    <header class="top-header" style="background: #ffffff !important; border-bottom: 1px solid #e8edf4 !important; box-shadow: 0 2px 12px rgba(8, 38, 83, 0.03) !important;">
        <div class="header-main">
            <!-- Brand Sisi Kiri -->
            <a href="#beranda" class="header-brand-clean">
                <div class="header-bolt-badge">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#D4AF37" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M13 2 4 14h7l-1 8 9-12h-7z"></path></svg>
                </div>
                <div class="header-brand-info">
                    <span class="header-brand-sub" style="color: #082653 !important; font-weight: 800; letter-spacing: 0.6px;">TOKO LISTRIK</span>
                    <span class="header-brand-main">
                        <span style="color: #991B1B !important; font-weight: 800;">Sinar</span> <span style="color: #991B1B !important; font-weight: 800;">Sejahtera</span>
                    </span>
                </div>
            </a>

            <!-- Sisi Kanan: Status Toko di dekat Button Garis 3 -->
            <div class="header-actions">
                <!-- STATUS TOKO PAREPARE (TERSINKRON DENGAN PROFIL TOKO) -->
                <div class="header-store-status" id="headerStoreStatus" title="Status Operasional {{ $store['nama'] ?? 'Toko Listrik Sinar Sejahtera' }} ({{ $jamOperasionalLabel }} WITA)">
                    <div class="store-status-left">
                        <span class="status-indicator-dot {{ $isStoreOpen ? 'is-open' : 'is-closed' }}" id="statusDot"></span>
                        <span class="store-status-city">Toko Parepare:</span>
                    </div>
                    <span class="store-status-pill {{ $isStoreOpen ? 'pill-open' : 'pill-closed' }}" id="statusPill">
                        {{ $isStoreOpen ? 'Buka (' . $jamOperasionalLabel . ')' : ($isSunday ? 'Tutup (Buka Senin)' : 'Tutup (Buka ' . $jamOperasionalLabel . ')') }}
                    </span>
                </div>

                <!-- BUTTON HAMBURGER MENU -->
                <button type="button" id="headerMenuBtn" class="header-btn-hamburger" aria-label="Buka menu" aria-expanded="false" onclick="toggleNavDrawer()">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#082653" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M4 7h16M4 12h16M4 17h16"></path>
                    </svg>
                </button>
            </div>
        </div>

        <!-- POPUP MENU NAVIGASI KETIKA GARIS TIGA DITEKAN (PERSIS SESUAI TEMA HALAMAN PUBLIK) -->
        <div class="nav-drawer-menu" id="navDrawerMenu">
            <!-- 1. Beranda (Active State) -->
            <a href="#beranda" class="drawer-link active" onclick="toggleNavDrawer(false)">
                <span class="drawer-link-icon" style="color: #082653;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#082653" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                </span>
                <span>Beranda</span>
            </a>

            <!-- 2. Katalog Produk Utama (Pindah ke halaman full katalog) -->
            <a href="{{ route('publik.katalog') }}" class="drawer-link">
                <span class="drawer-link-icon" style="color: #082653;">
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

            <!-- 3. Tentang Toko -->
            <a href="#profil" class="drawer-link" onclick="toggleNavDrawer(false)">
                <span class="drawer-link-icon" style="color: #082653;">
                    <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="#082653" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9.5"></circle>
                        <polyline points="12 6.5 12 12 15.5 14"></polyline>
                    </svg>
                </span>
                <span>Tentang Toko</span>
            </a>

            <!-- 5. Lokasi Google Maps -->
            <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($store['alamat'] ?? 'Jl. Bau Massepe No.75 Parepare') }}" target="_blank" rel="noopener noreferrer" class="drawer-link" onclick="toggleNavDrawer(false)">
                <span class="drawer-link-icon" style="color: #082653;">
                    <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="#082653" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 21s-7-6.5-7-11.5a7 7 0 0 1 14 0c0 5-7 11.5-7 11.5z"></path>
                        <circle cx="12" cy="9.5" r="2.5"></circle>
                    </svg>
                </span>
                <span>Lokasi Google Maps</span>
            </a>

            <!-- 6. Hubungi via WhatsApp -->
            <a href="https://wa.me/{{ $store['wa_clean'] ?? '6285141366673' }}?text={{ urlencode('Halo ' . ($store['nama'] ?? 'Toko Listrik Sinar Sejahtera') . ', saya ingin bertanya mengenai perlengkapan listrik.') }}" target="_blank" rel="noopener noreferrer" class="drawer-link" onclick="toggleNavDrawer(false)">
                <span class="drawer-link-icon" style="color: #16a34a;">
                    <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                    </svg>
                </span>
                <span>Hubungi via WhatsApp</span>
            </a>

            <!-- 7. Tombol Login Owner -->
            <a href="{{ url('/login') }}" class="btn-drawer-login">
                <span>Login Owner</span>
                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                    <polyline points="12 5 19 12 12 19"></polyline>
                </svg>
            </a>
        </div>

        <!-- Overlay Gelap saat Menu Terbuka -->
        <div class="nav-drawer-overlay" id="navDrawerOverlay" onclick="toggleNavDrawer(false)"></div>
    </header>

    <main>

        <!-- BERANDA / HERO SECTION (3 LATAR BERGANTIAN OTOMATIS) -->
        <section class="hero-section" id="beranda">
            <div class="hero-bg-slideshow" aria-hidden="true">
                <div class="hero-bg-slide slide-1"></div>
                <div class="hero-bg-slide slide-2"></div>
                <div class="hero-bg-slide slide-3"></div>
            </div>
            <div class="hero-bg-circle"></div>

            <div class="hero-container">
                <!-- Kolom Kiri: Teks & Informasi Toko -->
                <div class="hero-content">
                    <!-- 2. Headline Toko Listrik Sinar Sejahtera -->
                    <h1 class="hero-clean-h1">
                        <span class="brand-toko-listrik">Toko Listrik</span><br>
                        <span class="brand-sinar">Sinar</span> <span class="brand-sejahtera">Sejahtera</span>
                    </h1>

                    <!-- 3. Sub-tagline Merah -->
                    <span class="hero-clean-tagline">
                        KATALOG &amp; INFORMASI STOK RESMI PAREPARE
                    </span>

                    <!-- 4. Deskripsi -->
                    <p class="hero-clean-desc">
                        Menyediakan berbagai kebutuhan perlengkapan instalasi listrik original berstandar SNI, harga bersaing, dan stok terpercaya untuk rumah, usaha, maupun proyek konstruksi Anda.
                    </p>

                    <!-- 5. Button Hubungi WhatsApp -->
                    <a href="https://wa.me/{{ $store['wa_clean'] ?? '6285141366673' }}?text={{ urlencode('Halo ' . ($store['nama'] ?? 'Toko Listrik Sinar Sejahtera') . ', saya ingin bertanya mengenai perlengkapan listrik.') }}" target="_blank" rel="noopener noreferrer" class="hero-clean-btn-wa">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21 11.500a8.500 8.500 0 0 1-12.600 7.400L3 20.500l1.700-5.200A8.500 8.500 0 1 1 21 11.500z"></path>
                            <path d="M9 9c.4 2.500 2.500 4.600 5.500 5.500l1.300-1.300-1.800-1-1 .8c-.7-.3-1.500-1.100-1.800-1.800l.8-1-1-1.800z"></path>
                        </svg>
                        <span>Hubungi WhatsApp</span>
                    </a>

                    <!-- 6. Kartu Statistik -->
                    @php $totalProdukHero = isset($produk) ? $produk->count() : 0; @endphp
                    <div class="hero-clean-stats">
                        <div class="hero-stat-col">
                            <span class="hero-stat-val"><em class="hero-stat-num" data-count-target="{{ $totalProdukHero }}" data-count-decimals="0" style="font-style: normal;">{{ $totalProdukHero }}</em><span>+</span></span>
                            <span class="hero-stat-lbl">Item Produk</span>
                        </div>
                        <div class="hero-stat-col">
                            <span class="hero-stat-val"><em class="hero-stat-num" data-count-target="100" data-count-decimals="0" style="font-style: normal;">100</em><span>%</span></span>
                            <span class="hero-stat-lbl">Original &amp; SNI</span>
                        </div>
                        <a href="#ulasan" class="hero-stat-col" style="text-decoration: none; color: inherit;" title="Lihat ulasan pelanggan">
                            <span class="hero-stat-val"><em class="hero-stat-num" data-count-target="{{ $avgRating ?? '4.8' }}" data-count-decimals="1" style="font-style: normal;">{{ $avgRating ?? '4.8' }}</em><span>★</span></span>
                            <span class="hero-stat-lbl">Rating Kepuasan</span>
                        </a>
                    </div>
                </div>

                <!-- Kolom Kanan: Foto Perlengkapan Listrik Baru (Sesuai Gambar User) -->
                <div class="hero-visual-wrap" style="position: relative; flex: none; width: 590px; max-width: 100%; display: flex; align-items: center; justify-content: center;">
                    @php
                        $heroImgRel = 'images/hero-electrical-showcase-2.png';
                        $heroImgFull = public_path($heroImgRel);
                        $heroImgVer = file_exists($heroImgFull) ? filemtime($heroImgFull) : time();
                    @endphp
                    <img src="{{ asset($heroImgRel) }}?v={{ $heroImgVer }}"
                         alt="Pusat Perlengkapan Listrik Sinar Sejahtera"
                         class="hero-photo-img"
                         style="width: 100%; height: auto; max-height: 480px; object-fit: contain; filter: drop-shadow(0 16px 36px rgba(8, 38, 83, 0.12));"
                         loading="eager"
                         onerror="if(!this.dataset.fb){this.dataset.fb='1';this.src='/images/hero-electrical-showcase-2.png';}else if(this.dataset.fb==='1'){this.dataset.fb='2';this.src='{{ asset('images/hero-electrical-showcase.png') }}';}">
                </div>
            </div>

            <!-- Indikator 3 Latar Otomatis -->
            <div class="hero-slide-dots" aria-hidden="true">
                <span class="hero-slide-dot dot-1"></span>
                <span class="hero-slide-dot dot-2"></span>
                <span class="hero-slide-dot dot-3"></span>
            </div>
        </section>

        <!-- TENTANG KAMI -->
        <section class="about-section" id="profil">
            <div class="about-bg-circle"></div>

            <div class="about-container">
                <!-- Kolom Kiri: Teks & Info Toko -->
                <div class="about-left">
                    <span class="about-eyebrow">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#991B1B" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M13 2 4 14h7l-1 8 9-12h-7z"></path></svg>
                        TENTANG TOKO
                    </span>

                    <h2 class="about-h2">Mengenal <span class="brand-toko-listrik">Toko Listrik</span> <span class="brand-sinar">Sinar</span> <span class="brand-sejahtera">Sejahtera</span></h2>

                    <p class="about-desc">
                        {{ $store['deskripsi'] ?? 'Toko Listrik Sinar Sejahtera menyediakan berbagai kebutuhan perlengkapan listrik untuk rumah, perkantoran, maupun usaha. Kami menawarkan beragam produk berkualitas, mulai dari kabel, lampu, saklar, stop kontak, hingga berbagai perlengkapan instalasi listrik lainnya..' }}
                    </p>

                    <p class="about-desc">
                        Melalui katalog online ini, pelanggan dapat melihat berbagai pilihan produk, mengetahui informasi harga dan ketersediaan stok, serta mendapatkan informasi produk sesuai kebutuhan kelistrikan Anda.
                    </p>

                    <div class="about-highlights-row">
                        <span class="about-pill-check">
                            <span class="about-check-icon">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 5 5 9-10"></path></svg>
                            </span>
                            Distributor Resmi Terpercaya
                        </span>
                        <span class="about-pill-check">
                            <span class="about-check-icon">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 5 5 9-10"></path></svg>
                            </span>
                            Barang Berstandar SNI
                        </span>
                        <span class="about-pill-check">
                            <span class="about-check-icon">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 5 5 9-10"></path></svg>
                            </span>
                            Bisa Eceran 
                        </span>
                    </div>
                </div>

                <!-- Kolom Kanan: Banner Toko & 3 Fitur Terstruktur -->
                <div class="about-cards-col">
                    <!-- Banner Toko Listrik Sinar Sejahtera (Light Clean) -->
                    <div class="about-hero-banner">
                        <div class="about-banner-circle"></div>
                        <div class="about-banner-info">
                            <span class="about-banner-sub">PUSAT PERLENGKAPAN INSTALASI</span>
                            <span class="about-banner-title">Kebutuhan listrik rumah,<br>gedung, sampai proyek</span>
                            <span class="about-banner-tag">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s7-6.200 7-12a7 7 0 1 0-14 0c0 5.800 7 12 7 12z"></path><circle cx="12" cy="10" r="2.500"></circle></svg>
                                Kota Parepare
                            </span>
                        </div>
                        <svg class="about-banner-svg" width="170" height="140" viewBox="0 0 150 110" role="img" aria-label="Ilustrasi toko listrik">
                            <rect x="14" y="40" width="122" height="66" rx="8" fill="#ffffff" stroke="#cbd5e1" stroke-width="1.5"></rect>
                            <path d="M8 40 20 14h110l12 26z" fill="#991B1B"></path>
                            <path d="M8 40a17 14 0 0 0 34 0 17 14 0 0 0 33 0 17 14 0 0 0 34 0z" fill="#991B1B"></path>
                            <rect x="26" y="62" width="34" height="44" rx="4" fill="#082653"></rect>
                            <rect x="76" y="62" width="48" height="26" rx="4" fill="#dbeafe" stroke="#93c5fd" stroke-width="1"></rect>
                            <rect x="52" y="20" width="46" height="16" rx="4" fill="#082653"></rect>
                            <path d="M70 22 62 29h6l-2 5 8-8h-6z" fill="#ffffff"></path>
                        </svg>
                    </div>

                    <!-- Card 01: Koleksi Produk Sangat Lengkap -->
                    <div class="about-feature-card">
                        <div class="about-card-bar"></div>
                        <div class="about-card-icon">
                            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 8 12 3 3 8v8l9 5 9-5z"></path><path d="m3 8 9 5 9-5M12 13v8"></path></svg>
                        </div>
                        <div class="about-card-body">
                            <h3 class="about-card-title">Koleksi Produk Sangat Lengkap</h3>
                            <span class="about-card-sub">Mulai dari kabel NYM/NYY, fitting lampu, pipa conduit, stop kontak, hingga panel MCB.</span>
                        </div>
                        <span class="about-card-number">01</span>
                    </div>

                    <!-- Card 02: Katalog & Informasi Terupdate -->
                    <div class="about-feature-card">
                        <div class="about-card-bar"></div>
                        <div class="about-card-icon">
                            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="5" y="4" width="14" height="17" rx="3"></rect><path d="M9 4V3h6v1M9 12l2 2 4-4"></path></svg>
                        </div>
                        <div class="about-card-body">
                            <h3 class="about-card-title">Katalog &amp; Informasi Terupdate</h3>
                            <span class="about-card-sub">Stok barang terintegrasi dengan gudang, memudahkan Anda memastikan kesiapan barang sebelum membeli.</span>
                        </div>
                        <span class="about-card-number">02</span>
                    </div>

                    <!-- Card 03: Konsultasi Instalasi Ramah -->
                    <div class="about-feature-card">
                        <div class="about-card-bar"></div>
                        <div class="about-card-icon">
                            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12a7 7 0 0 1-10.500 6L6 19.500l1-3.800A7 7 0 1 1 21 12z"></path></svg>
                        </div>
                        <div class="about-card-body">
                            <h3 class="about-card-title">Konsultasi Instalasi Ramah</h3>
                            <span class="about-card-sub">Butuh saran ukuran kabel atau kapasitas ampere MCB? Tim kami siap melayani lewat WhatsApp.</span>
                        </div>
                        <span class="about-card-number">03</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- KEUNGGULAN KAMI -->
        <section class="benefit-section">
            <span class="section-eyebrow"><i class="fas fa-bolt" style="color: #991B1B;"></i> KEUNGGULAN UTAMA</span>
            <h2 class="section-title">Mengapa Memilih <span style="color: #991B1B;">Sinar Sejahtera</span>?</h2>
            <p class="section-sub">
                Kami berkomitmen memberikan perlengkapan listrik bermutu tinggi dengan harga kompetitif dan respon pelayanan yang cepat dan bersahabat.
            </p>

            <div class="benefit-cards-grid">
                <div class="benefit-card-col col-blue">
                    <div class="benefit-col-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3 class="benefit-col-title">100% Produk Original</h3>
                    <p class="benefit-col-desc">Semua barang bersertifikasi SNI dari produsen ternama seperti Supreme, Broco, Schneider, Philips, dan Panasonic demi keselamatan instalasi listrik Anda.</p>
                </div>

                <div class="benefit-card-col col-red">
                    <div class="benefit-col-icon">
                        <i class="fas fa-wallet"></i>
                    </div>
                    <h3 class="benefit-col-title">Harga Bersaing</h3>
                    <p class="benefit-col-desc">Dapatkan harga terbaik untuk kebutuhan rumah tangga maupun pesanan partai besar bagi instalatur, kontraktor, dan berbagai proyek bangunan.</p>
                </div>

                <div class="benefit-card-col col-blue">
                    <div class="benefit-col-icon">
                        <i class="fas fa-headset"></i>
                    </div>
                    <h3 class="benefit-col-title">Pelayanan Cepat &amp; Solutif</h3>
                    <p class="benefit-col-desc">Pemesanan dan konsultasi dapat langsung dilakukan melalui WhatsApp. Kami siap membantu menghitung kebutuhan material listrik Anda.</p>
                </div>
            </div>
        </section>

        <!-- KATALOG SINAR SEJAHTERA -->
        <section class="catalog-section" id="produk">
            <div class="catalog-container">
                <span class="section-eyebrow">KATALOG ELEKTRONIK</span>
                <h2 class="catalog-main-title">Cari Perlengkapan Listrik untuk Rumah &amp; Proyek Anda</h2>
                <p class="catalog-main-sub">
                    Lihat ketersediaan produk di Toko Listrik Sinar Sejahtera, Parepare. Ketik nama barang atau pilih kategori di bawah.
                </p>

                <!-- Kotak Pencarian -->
                <div class="catalog-search-wrap">
                    <div class="catalog-search-box">
                        <i class="fas fa-search search-magnifier-icon"></i>
                        <input type="text" id="catalogSearchInput" class="catalog-search-input" placeholder="Contoh: kabel NYM, lampu LED, MCB, saklar Broco..." autocomplete="off" aria-label="Cari produk listrik">
                        <button type="button" class="catalog-search-btn" id="catalogSearchBtn" aria-label="Tombol cari produk">
                            <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                </div>

                <!-- Kategori Filter Pill Berikon (Langsung menuju halaman full katalog sesuai kategori) -->
                <div class="category-filter-wrap" id="categoryList">
                    <a href="{{ route('publik.katalog') }}" class="category-pill active" style="text-decoration: none;">
                        <i class="fas fa-th-large category-pill-icon"></i>
                        <span>Semua Produk</span>
                    </a>
                    @foreach($kategori as $kat)
                        @php
                            $kn = strtolower(trim($kat->nama_kategori));
                            $iconClass = 'fas fa-bolt';
                            if (str_contains($kn, 'aksesoris')) {
                                $iconClass = 'fas fa-plug';
                            } elseif (str_contains($kn, 'kabel')) {
                                $iconClass = 'fas fa-wave-square';
                            } elseif (str_contains($kn, 'lampu')) {
                                $iconClass = 'fas fa-lightbulb';
                            } elseif (str_contains($kn, 'gembok')) {
                                $iconClass = 'fas fa-lock';
                            } elseif (str_contains($kn, 'perlengkapan') || str_contains($kn, 'lainnya')) {
                                $iconClass = 'fas fa-briefcase';
                            } elseif (str_contains($kn, 'alat') || str_contains($kn, 'peralatan')) {
                                $iconClass = 'fas fa-tools';
                            } elseif (str_contains($kn, 'saklar') || str_contains($kn, 'kontak') || str_contains($kn, 'stop')) {
                                $iconClass = 'fas fa-toggle-on';
                            }
                        @endphp
                        <a href="{{ route('publik.katalog', ['kategori' => $kn]) }}" class="category-pill" style="text-decoration: none;">
                            <i class="{{ $iconClass }} category-pill-icon"></i>
                            <span>{{ $kat->nama_kategori }}</span>
                        </a>
                    @endforeach
                </div>

                @php
                    // Pilih 12 produk yang berbeda-beda (lintas kategori & jenis barang) agar tampilan beranda bervariasi dan rapi di desktop (4x3) maupun HP (2x6)
                    $previewTarget = 12;
                    $byKat = $produk->groupBy(function ($p) {
                        return strtolower(trim(optional($p->kategori)->nama_kategori ?? 'lainnya'));
                    })->map(fn($grp) => $grp->values());

                    $picked = collect();
                    $pickedIds = [];
                    $pickedTypes = [];

                    // Tahap 1: Round-robin lintas kategori dengan jenis/awalan nama produk yang berbeda
                    $round = 0;
                    while ($picked->count() < $previewTarget && $round < 25) {
                        $addedInRound = false;
                        foreach ($byKat as $grp) {
                            if ($picked->count() >= $previewTarget) break;
                            foreach ($grp as $cand) {
                                if (in_array($cand->id_produk, $pickedIds, true)) continue;
                                $firstWord = strtolower(strtok(trim((string) $cand->nama_produk), " \t\n\r-_/"));
                                if (in_array($firstWord, $pickedTypes, true)) continue;
                                $picked->push($cand);
                                $pickedIds[] = $cand->id_produk;
                                $pickedTypes[] = $firstWord;
                                $addedInRound = true;
                                break;
                            }
                        }
                        if (!$addedInRound) break;
                        $round++;
                    }

                    // Tahap 2: Jika masih kurang dari 12, lengkapi secara bergilir lintas kategori
                    $round = 0;
                    while ($picked->count() < $previewTarget && $round < 25) {
                        $addedInRound = false;
                        foreach ($byKat as $grp) {
                            if ($picked->count() >= $previewTarget) break;
                            foreach ($grp as $cand) {
                                if (in_array($cand->id_produk, $pickedIds, true)) continue;
                                $picked->push($cand);
                                $pickedIds[] = $cand->id_produk;
                                $addedInRound = true;
                                break;
                            }
                        }
                        if (!$addedInRound) break;
                        $round++;
                    }

                    $produkPreview = $picked;
                @endphp

                <div class="products-grid" id="produkGrid">
                    @forelse($produkPreview as $item)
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

                                @php
                                    $isAvailable = (int) ($item->stok ?? 0) > 0;
                                    $terjualCount = (int) ($item->total_terjual ?? 0);
                                    if ($terjualCount >= 1000) {
                                        $terjualLabel = rtrim(rtrim(number_format($terjualCount / 1000, 1, ',', '.'), '0'), ',') . 'RB';
                                    } else {
                                        $terjualLabel = number_format($terjualCount, 0, ',', '.');
                                    }
                                @endphp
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
                            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#082653" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin: 0 auto 12px; display:block;"><path d="M21 8 12 3 3 8v8l9 5 9-5z"></path><path d="m3 8 9 5 9-5M12 13v8"></path></svg>
                            <p>Belum ada produk yang tersedia saat ini.</p>
                        </div>
                    @endforelse

                    <div class="empty-catalog-msg" id="pesanKosong">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#082653" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin: 0 auto 12px; display:block;"><path d="M21 8 12 3 3 8v8l9 5 9-5z"></path><path d="m3 8 9 5 9-5M12 13v8"></path></svg>
                        <p>Tidak ada produk yang cocok dengan pencarian Anda.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ULASAN PELANGGAN -->
        <section class="review-section" id="ulasan">
            <div class="review-container">
                <span class="section-eyebrow">TESTIMONI PELANGGAN</span>
                <h2 class="section-title">Apa Kata Pelanggan Sinar Sejahtera?</h2>
                <p class="section-sub">
                    Kepercayaan dan kepuasan Anda dalam mendapatkan perlengkapan listrik berkualitas adalah kebanggaan kami.
                </p>

                <div class="review-summary-card">
                    <div class="rating-score-box">
                        <span class="rating-big-num">{{ $avgRating ?? '4.8' }}</span>
                        <div class="rating-stars" aria-label="Rating {{ $avgRating ?? '4.8' }} bintang">
                            @php
                                $rFloat = (float)($avgRating ?? 4.8);
                                $fullStars = floor($rFloat);
                                $halfStar = ($rFloat - $fullStars) >= 0.3 ? 1 : 0;
                            @endphp
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= $fullStars)
                                    <i class="fas fa-star"></i>
                                @elseif($i == $fullStars + 1 && $halfStar)
                                    <i class="fas fa-star-half-stroke"></i>
                                @else
                                    <i class="far fa-star" style="opacity: 0.3;"></i>
                                @endif
                            @endfor
                        </div>
                        <span class="rating-total-reviews">Berdasarkan {{ $totalApproved ?? 0 }} ulasan terverifikasi</span>
                    </div>

                    <div class="rating-bars-box">
                        <div class="rating-bar-row">
                            <span class="bar-star-label">5★</span>
                            <div class="bar-track">
                                <div class="bar-fill" style="width: {{ $starPercents[5] ?? 84 }}%;"></div>
                            </div>
                            <span class="bar-percent">{{ $starPercents[5] ?? 84 }}%</span>
                        </div>

                        <div class="rating-bar-row">
                            <span class="bar-star-label">4★</span>
                            <div class="bar-track">
                                <div class="bar-fill" style="width: {{ $starPercents[4] ?? 12 }}%;"></div>
                            </div>
                            <span class="bar-percent">{{ $starPercents[4] ?? 12 }}%</span>
                        </div>

                        <div class="rating-bar-row">
                            <span class="bar-star-label">3★</span>
                            <div class="bar-track">
                                <div class="bar-fill" style="width: {{ $starPercents[3] ?? 4 }}%;"></div>
                            </div>
                            <span class="bar-percent">{{ $starPercents[3] ?? 4 }}%</span>
                        </div>
                    </div>
                </div>

                <button type="button" class="btn-write-review" id="btnOpenReviewModal">
                    <i class="fas fa-pen-to-square"></i> Tulis Ulasan Toko
                </button>

                <div class="reviews-cards-row">
                    @forelse($approvedReviews as $rev)
                    <div class="user-review-card">
                        <div class="user-review-header">
                            <div class="user-avatar-circle">{{ $rev['initial'] ?? 'PL' }}</div>
                            <div class="user-info-meta">
                                <span class="user-review-name">{{ $rev['name'] ?? 'Pelanggan' }}</span>
                            </div>
                        </div>
                        <div class="user-review-stars">
                            @for($s = 1; $s <= 5; $s++)
                                @if($s <= ($rev['rating'] ?? 5))
                                    <i class="fas fa-star"></i>
                                @else
                                    <i class="far fa-star" style="opacity: 0.3;"></i>
                                @endif
                            @endfor
                        </div>
                        <p class="user-review-text">
                            "{{ $rev['text'] ?? '' }}"
                        </p>
                    </div>
                    @empty
                    <div class="user-review-card" style="grid-column: 1 / -1; text-align: center; padding: 36px 20px;">
                        <p class="user-review-text" style="color: #64748b; font-style: normal;">Belum ada ulasan yang disetujui. Jadilah yang pertama memberikan ulasan toko!</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </section>

        <!-- INFORMASI TOKO / KONTAK & LOKASI -->
        <section class="contact-section" id="kontak">
            <div class="contact-container">
                <div class="contact-left">
                    <div class="contact-pill">
                        <span class="contact-pill-dot"></span>
                        <span>HUBUNGI KAMI</span>
                    </div>

                    <h2 class="contact-h2">
                        Datang ke Toko atau <span>Chat Kami Langsung</span>
                    </h2>

                    <p class="contact-desc">
                        Tanya stok barang, konfirmasi harga produk, atau konsultasi kebutuhan kelistrikan. Kami siap membantu memilihkan produk yang tepat untuk Anda.
                    </p>

                    <div class="contact-details-list">
                        <div class="contact-detail-row">
                            <div class="contact-icon-bubble" style="background: linear-gradient(135deg, #DC2626 0%, #991B1B 100%); border-color: #991B1B; color: #ffffff; box-shadow: 0 6px 16px rgba(153, 27, 27, 0.28);">
                                <i class="fas fa-location-dot" style="color: #ffffff; font-size: 20px;"></i>
                            </div>
                            <div>
                                <div class="contact-label">ALAMAT TOKO</div>
                                <div class="contact-val">{{ $store['alamat_lengkap'] ?? $store['alamat'] ?? 'Jl. Bau Massepe No.75, Sumpang Minangae, Kec. Bacukiki Barat, Kota Parepare, Sulawesi Selatan 91121' }}</div>
                            </div>
                        </div>

                        <!-- Jam Operasional Toko (Tersinkron Profil Toko) -->
                        <div class="operational-hours-card">
                            <div class="operational-hours-title">Jam Operasional Toko</div>
                            <div class="operational-hours-table">
                                <div class="operational-row">
                                    <span class="op-day">Senin - Sabtu</span>
                                    <span class="op-time">: {{ $store['buka'] ?? '08.00' }} - {{ $store['tutup'] ?? '22.00' }} WITA</span>
                                </div>
                                <div class="operational-row">
                                    <span class="op-day">Minggu</span>
                                    <span class="op-time op-closed">: Tutup</span>
                                </div>
                            </div>
                        </div>

                        <div class="contact-detail-row">
                            <div class="contact-icon-bubble" style="background: linear-gradient(135deg, #25D366 0%, #16A34A 100%); border-color: #16A34A; color: #ffffff; box-shadow: 0 6px 16px rgba(37, 211, 102, 0.28);">
                                <i class="fab fa-whatsapp" style="color: #ffffff; font-size: 22px;"></i>
                            </div>
                            <div>
                                <div class="contact-label">WHATSAPP OFFICIAL</div>
                                <div class="contact-val">{{ $store['wa'] ?? '0851-4136-6673' }}</div>
                            </div>
                        </div>

                        @php
                            $igUsername = ltrim($store['ig'] ?? '@toko_listrik_sinar_sejahtera', '@');
                            $igDisplay = '@' . $igUsername;
                        @endphp
                        <div class="contact-detail-row">
                            <div class="contact-icon-bubble" style="background: linear-gradient(135deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%); border-color: #dc2743; color: #ffffff; box-shadow: 0 6px 16px rgba(220, 39, 67, 0.28);">
                                <i class="fab fa-instagram" style="color: #ffffff; font-size: 22px;"></i>
                            </div>
                            <div>
                                <div class="contact-label">INSTAGRAM TOKO</div>
                                <div class="contact-val">
                                    <a href="https://www.instagram.com/{{ $igUsername }}/" target="_blank" rel="noopener noreferrer" style="color: inherit; text-decoration: none;">
                                        {{ $igDisplay }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="contact-buttons-row">
                        <a href="https://wa.me/{{ $store['wa_clean'] ?? '6285141366673' }}?text={{ urlencode('Halo ' . ($store['nama'] ?? 'Toko Listrik Sinar Sejahtera') . ', saya ingin bertanya mengenai perlengkapan listrik.') }}"
                           target="_blank" rel="noopener noreferrer"
                           class="btn-whatsapp-large">
                            <i class="fab fa-whatsapp"></i> Chat via WhatsApp
                        </a>

                        <a href="https://www.instagram.com/{{ $igUsername }}/"
                           target="_blank" rel="noopener noreferrer"
                           class="btn-instagram-large">
                            <i class="fab fa-instagram"></i> {{ $igDisplay }}
                        </a>
                    </div>
                </div>

                <!-- Peta Lokasi Toko -->
                <div class="contact-map-col">
                    <svg class="contact-map-svg" viewBox="0 0 520 480" preserveAspectRatio="xMidYMid slice" role="img" aria-label="Ilustrasi peta lokasi toko">
                        <rect width="520" height="480" fill="#e9eef5"></rect>
                        <rect x="30" y="40" width="130" height="100" rx="12" fill="#d5e0ee"></rect>
                        <rect x="360" y="300" width="130" height="150" rx="12" fill="#d5e0ee"></rect>
                        <rect x="40" y="340" width="110" height="90" rx="12" fill="#dde6f2"></rect>
                        <rect x="340" y="50" width="120" height="90" rx="12" fill="#dde6f2"></rect>
                        <path d="M-10 220 L530 190" stroke="#ffffff" stroke-width="32" fill="none"></path>
                        <path d="M250 -10 L285 500" stroke="#ffffff" stroke-width="26" fill="none"></path>
                        <path d="M-10 380 L530 400" stroke="#cbd5e1" stroke-width="14" fill="none"></path>
                        <path d="M400 -10 L430 500" stroke="#cbd5e1" stroke-width="14" fill="none"></path>
                        <path d="M100 -10 L80 500" stroke="#cbd5e1" stroke-width="14" fill="none"></path>
                        <text x="310" y="170" font-family="'Inter', sans-serif" font-size="14" font-weight="700" fill="#475569" transform="rotate(-4 310 170)">Jl. Bau Massepe</text>
                        <circle cx="268" cy="210" r="70" fill="#991B1B" fill-opacity="0.18"></circle>
                        <circle cx="268" cy="210" r="44" fill="#991B1B" fill-opacity="0.28"></circle>
                        <path d="M268 170c-14 0-24 10-24 24 0 18 24 42 24 42s24-24 24-42c0-14-10-24-24-24z" fill="#991B1B"></path>
                        <circle cx="268" cy="194" r="9" fill="#ffffff"></circle>
                    </svg>

                    <div class="contact-map-card">
                        <div>
                            <span class="map-card-name"><span style="color: #082653; font-weight: 700;">Toko Listrik</span> <span style="color: #991B1B; font-weight: 800;">Sinar Sejahtera</span></span>
                            <span class="map-card-address">{{ $store['alamat'] ?? 'Jl. Bau Massepe No.75, Sumpang Minangae, Parepare' }}</span>
                        </div>

                        <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($store['alamat'] ?? 'Jl. Bau Massepe No.75 Parepare') }}"
                           target="_blank" rel="noopener noreferrer"
                           class="btn-directions">
                            Petunjuk Arah <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <!-- FOOTER -->
    <footer class="site-footer">
        <p>&copy; {{ date('Y') }} <strong><span class="brand-toko-listrik">Toko Listrik</span> <span class="brand-sinar">Sinar</span> <span class="brand-sejahtera">Sejahtera</span></strong> Semua Hak Dilindungi</p>
    </footer>

</div>

<!-- MODAL TULIS ULASAN TOKO -->
<div class="review-modal-overlay" id="reviewModal" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
    <div class="review-modal-card">
        <!-- Kolom Kiri Gelap & Brand Publik -->
        <div class="modal-left-col">
            <div class="modal-left-brand">
                <div class="modal-bolt-badge">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#D4AF37" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M13 2 4 14h7l-1 8 9-12h-7z"/></svg>
                </div>
                <div>
                    <div style="font-size: 11px; color: #082653; font-weight: 800; letter-spacing: 0.6px;">TOKO LISTRIK</div>
                    <div class="modal-brand-text" style="color: #991B1B; font-weight: 800;">
                        SINAR SEJAHTERA
                    </div>
                </div>
            </div>

            <div class="modal-left-body">
                <h3 class="modal-left-title">Bagikan<br><span>Pengalaman</span> Anda</h3>
                <p class="modal-left-desc">Ulasan Anda sangat berarti dalam membantu kami terus meningkatkan kualitas produk dan pelayanan bagi masyarakat Parepare.</p>
            </div>

            <!-- Ilustrasi Bohlam & Steker Listrik Minimalis -->
            <div class="modal-left-illustration" aria-hidden="true">
                <svg viewBox="0 0 280 185" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <!-- Sinar lampu oranye -->
                    <line x1="200" y1="16" x2="200" y2="33" stroke="#F59E0B" stroke-width="4" stroke-linecap="round"/>
                    <line x1="156" y1="32" x2="167" y2="43" stroke="#F59E0B" stroke-width="4" stroke-linecap="round"/>
                    <line x1="244" y1="32" x2="233" y2="43" stroke="#F59E0B" stroke-width="4" stroke-linecap="round"/>
                    <line x1="126" y1="78" x2="143" y2="78" stroke="#F59E0B" stroke-width="4" stroke-linecap="round"/>
                    <line x1="247" y1="78" x2="262" y2="78" stroke="#F59E0B" stroke-width="4" stroke-linecap="round"/>

                    <!-- Kabel merah dari bohlam -->
                    <path d="M200 130 V147 C200 165 186 173 164 174 L104 178" stroke="#991B1B" stroke-width="7" stroke-linecap="round"/>
                    <!-- Kabel biru navy dari steker -->
                    <path d="M0 155 C14 146 28 140 42 140" stroke="#082653" stroke-width="7" stroke-linecap="round"/>
                    <path d="M74 140 C104 144 128 168 168 175 L196 176" stroke="#082653" stroke-width="7" stroke-linecap="round"/>

                    <!-- Bohlam kuning -->
                    <circle cx="200" cy="78" r="32" fill="#FACC15"/>
                    <path d="M189 72 C194 79 206 79 211 72" stroke="#EA8C00" stroke-width="3.2" stroke-linecap="round"/>
                    <!-- Leher & ulir bohlam -->
                    <rect x="187" y="109" width="26" height="11" rx="3.5" fill="#78716C"/>
                    <rect x="191" y="120" width="18" height="10" rx="4" fill="#57534E"/>

                    <!-- Steker biru navy + 2 pin abu + petir kuning -->
                    <rect x="44" y="108" width="6" height="18" rx="3" fill="#78716C"/>
                    <rect x="60" y="108" width="6" height="18" rx="3" fill="#78716C"/>
                    <rect x="34" y="122" width="42" height="39" rx="10" fill="#082653"/>
                    <path d="M57 132 L49 143 H55 L53 152 L61 141 H55.5 Z" fill="#FACC15"/>
                </svg>
            </div>
        </div>

        <!-- Kolom Kanan Form -->
        <div class="modal-right-col">
            <div class="modal-header-row">
                <h3 class="modal-form-title" id="modalTitle">Tulis Ulasan Toko</h3>
                <button type="button" class="btn-modal-close-icon" id="btnCloseReviewModal" aria-label="Tutup modal">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <form id="reviewForm" class="modal-form">
                @csrf
                <div aria-hidden="true" style="position:absolute; left:-9999px; width:1px; height:1px; overflow:hidden;">
                    <label for="reviewWebsite">Website</label>
                    <input type="text" id="reviewWebsite" name="website_url" tabindex="-1" autocomplete="off" value="">
                </div>
                <div class="modal-inputs-row">
                    <div class="modal-field">
                        <label class="modal-label" for="reviewNama">Nama Lengkap</label>
                        <input type="text" id="reviewNama" name="nama_pengulas" class="modal-input" placeholder="Contoh: Andi Saputra" required minlength="2" maxlength="50" autocomplete="name">
                    </div>
                    <div class="modal-field">
                        <label class="modal-label" for="reviewHp">Nomor WhatsApp / HP</label>
                        <input type="tel" id="reviewHp" name="no_hp" class="modal-input" placeholder="Contoh: 081234567890" required minlength="9" maxlength="15" autocomplete="tel">
                    </div>
                </div>

                <div class="modal-field">
                    <label class="modal-label" for="reviewAlamat">Alamat / Wilayah</label>
                    <input type="text" id="reviewAlamat" name="alamat" class="modal-input" placeholder="Contoh: Bacukiki Barat, Parepare" required maxlength="200" autocomplete="street-address">
                </div>

                <!-- Pilihan Beri Nilai / Bintang -->
                <div class="modal-rating-card">
                    <div>
                        <span class="modal-rating-head">Beri Nilai Bintang</span>
                        <span class="modal-rating-feedback" id="ratingFeedbackText">5 dari 5, Sangat Baik</span>
                    </div>
                    <div class="modal-stars-interactive" id="starsContainer">
                        <button type="button" class="star-rate-btn active" data-score="1" aria-label="1 Bintang"><i class="fas fa-star"></i></button>
                        <button type="button" class="star-rate-btn active" data-score="2" aria-label="2 Bintang"><i class="fas fa-star"></i></button>
                        <button type="button" class="star-rate-btn active" data-score="3" aria-label="3 Bintang"><i class="fas fa-star"></i></button>
                        <button type="button" class="star-rate-btn active" data-score="4" aria-label="4 Bintang"><i class="fas fa-star"></i></button>
                        <button type="button" class="star-rate-btn active" data-score="5" aria-label="5 Bintang"><i class="fas fa-star"></i></button>
                    </div>
                </div>

                <div class="modal-field">
                    <label class="modal-label" for="reviewPesan">Ulasan &amp; Pengalaman Belanja</label>
                    <textarea id="reviewPesan" name="isi_ulasan" class="modal-textarea" rows="3" placeholder="Ceritakan pengalaman Anda mengenai kualitas produk, ketersediaan stok, harga, dan pelayanan toko (10 - 500 karakter)." required minlength="10" maxlength="500"></textarea>
                </div>

                <div class="modal-btn-row">
                    <button type="button" class="btn-modal-cancel" id="btnCancelReviewModal">Batal</button>
                    <button type="submit" class="btn-modal-send" id="btnSubmitReview">
                        <span>Kirim Ulasan</span>
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL DETAIL PRODUK KATALOG -->
<div class="product-detail-overlay" id="productDetailModal" role="dialog" aria-modal="true" aria-labelledby="pdTitle">
    <div class="product-detail-card">
        <button type="button" class="btn-close-pd" id="btnClosePdModal" aria-label="Tutup detail produk">
            <i class="fas fa-times"></i>
        </button>

        <!-- Kolom Kiri: Foto Produk -->
        <div class="pd-gallery-col">
            <div class="pd-main-image-wrap">
                <span class="pd-category-pill" id="pdCategory">PRODUK</span>
                <img src="" alt="" id="pdMainImg" class="pd-main-img">
                <div class="pd-fallback-icon" id="pdFallbackIcon" aria-hidden="true">
                    <svg width="72" height="72" viewBox="0 0 24 24" fill="none" stroke="#082653" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18h6M10 21h4"></path><path d="M12 3a6 6 0 0 0-3.500 10.900c.6.5 1 1.200 1 2.100h5c0-.9.4-1.600 1-2.100A6 6 0 0 0 12 3z" fill="#082653" fill-opacity="0.2"></path></svg>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Info & Spesifikasi Produk -->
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

<!-- TOAST NOTIFIKASI SUKSES ULASAN -->
<div class="review-toast-container" id="reviewToast" role="alert" aria-live="assertive">
    <div class="review-toast-card">
        <div class="review-toast-icon">
            <i class="fas fa-circle-check"></i>
        </div>
        <div class="review-toast-content">
            <h4 class="review-toast-title" id="toastTitle">Ulasan Berhasil Dikirim!</h4>
            <p class="review-toast-desc" id="toastDesc">Terima kasih atas ulasan Anda. Masukan Anda sangat berharga bagi Toko Listrik Sinar Sejahtera.</p>
            <div class="review-toast-meta" id="toastMeta">
                <span class="review-toast-stars" id="toastStars">★★★★★</span>
                <span class="review-toast-author" id="toastAuthor"></span>
            </div>
        </div>
        <button type="button" class="review-toast-close" id="btnCloseToast" aria-label="Tutup notifikasi">
            <i class="fas fa-times"></i>
        </button>
        <div class="review-toast-progress">
            <div class="review-toast-progress-bar" id="toastProgressBar"></div>
        </div>
    </div>
</div>

<!-- JAVASCRIPT -->
<script>
// REALTIME SINGKRONISASI STATUS TOKO & WAKTU PAREPARE (WITA / UTC+8)
function updateStoreLiveStatus() {
    try {
        const now = new Date();
        const utc = now.getTime() + (now.getTimezoneOffset() * 60000);
        const wita = new Date(utc + (3600000 * 8)); // Makassar / Parepare adalah WITA (UTC+8)

        const day = wita.getDay(); // 0 = Minggu, 1 = Senin, ..., 6 = Sabtu
        const hour = wita.getHours();
        const minute = wita.getMinutes();
        const currentDecHour = hour + (minute / 60);

        const isSunday = (day === 0);
        const isOpen = !isSunday && (currentDecHour >= 8 && currentDecHour < 22);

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
    } catch (e) {
        console.error('Store status sync error:', e);
    }
}
updateStoreLiveStatus();
setInterval(updateStoreLiveStatus, 30000); // Perbarui realtime setiap 30 detik

// MENU DRAWER HAMBURGER TOGGLE
function toggleNavDrawer(forceState) {
    const drawer = document.getElementById('navDrawerMenu');
    const overlay = document.getElementById('navDrawerOverlay');
    const btn = document.getElementById('headerMenuBtn');
    if (!drawer || !overlay) return;

    const isCurrentlyOpen = drawer.classList.contains('show');
    const shouldOpen = (typeof forceState === 'boolean') ? forceState : !isCurrentlyOpen;

    if (shouldOpen) {
        drawer.classList.add('show');
        overlay.classList.add('show');
        if (btn) btn.setAttribute('aria-expanded', 'true');
    } else {
        drawer.classList.remove('show');
        overlay.classList.remove('show');
        if (btn) btn.setAttribute('aria-expanded', 'false');
    }
}

// Tutup drawer jika tombol Escape ditekan
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        toggleNavDrawer(false);
    }
});

// SCROLL SPY AKTIFKAN NAVIGASI DRAWER
const navDrawerLinks = document.querySelectorAll('.drawer-link');
const pageSections = document.querySelectorAll('section[id]');

window.addEventListener('scroll', function () {
    let scrollPos = window.scrollY + 140;

    pageSections.forEach(function (section) {
        if (scrollPos >= section.offsetTop && scrollPos < section.offsetTop + section.offsetHeight) {
            const currentId = '#' + section.id;

            navDrawerLinks.forEach(function (link) {
                link.classList.toggle('active', link.getAttribute('href') === currentId);
            });
        }
    });
});

// FILTER KATEGORI & PENCARIAN PRODUK
let kategoriAktif = 'semua';
let kataKunciCari = '';

const searchInput = document.getElementById('catalogSearchInput');
const searchBtn = document.getElementById('catalogSearchBtn');

function filterProduk() {
    const semuaProduk = document.querySelectorAll('.product-item-card');
    let jumlahTampil = 0;

    semuaProduk.forEach(function(produk) {
        const kategori = (produk.dataset.kategori || '').toLowerCase();
        const namaProduk = (produk.querySelector('.product-name')?.textContent || '').toLowerCase();
        const deskripsi = (produk.querySelector('.product-desc')?.textContent || '').toLowerCase();
        
        const cocokKategori = kategoriAktif === 'semua' || kategori === kategoriAktif;
        const cocokCari = kataKunciCari === '' || namaProduk.includes(kataKunciCari) || kategori.includes(kataKunciCari) || deskripsi.includes(kataKunciCari);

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
    searchInput.addEventListener('input', function() {
        kataKunciCari = this.value.trim().toLowerCase();
        filterProduk();
    });
    searchInput.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            kataKunciCari = this.value.trim().toLowerCase();
            filterProduk();
        }
    });
}

if (searchBtn) {
    searchBtn.addEventListener('click', function() {
        if (searchInput) {
            kataKunciCari = searchInput.value.trim().toLowerCase();
            filterProduk();
        }
    });
}

document.querySelectorAll('.category-pill').forEach(function(button) {
    button.addEventListener('click', function() {
        kategoriAktif = button.dataset.kategori || 'semua';

        document.querySelectorAll('.category-pill').forEach(function(item) {
            item.classList.remove('active');
        });

        button.classList.add('active');
        filterProduk();
    });
});

// MODAL TULIS ULASAN TOKO
const reviewModal = document.getElementById('reviewModal');
const btnOpenReviewModal = document.getElementById('btnOpenReviewModal');
const btnCloseReviewModal = document.getElementById('btnCloseReviewModal');
const btnCancelReviewModal = document.getElementById('btnCancelReviewModal');
const reviewForm = document.getElementById('reviewForm');
const ratingFeedbackText = document.getElementById('ratingFeedbackText');
const starButtons = document.querySelectorAll('.star-rate-btn');

let selectedRating = 5;
const ratingLabels = {
    1: '1 dari 5, Sangat Kurang',
    2: '2 dari 5, Kurang',
    3: '3 dari 5, Cukup Baik',
    4: '4 dari 5, Baik',
    5: '5 dari 5, Sangat Baik'
};

function updateStars(score) {
    starButtons.forEach(btn => {
        const btnScore = parseInt(btn.dataset.score, 10);
        if (btnScore <= score) {
            btn.classList.add('active');
        } else {
            btn.classList.remove('active');
        }
    });
    if (ratingFeedbackText) {
        ratingFeedbackText.textContent = ratingLabels[score] || (score + ' dari 5');
    }
}

starButtons.forEach(btn => {
    btn.addEventListener('click', function () {
        selectedRating = parseInt(this.dataset.score, 10);
        updateStars(selectedRating);
    });

    btn.addEventListener('mouseenter', function () {
        const hoverScore = parseInt(this.dataset.score, 10);
        updateStars(hoverScore);
    });

    btn.addEventListener('mouseleave', function () {
        updateStars(selectedRating);
    });
});

function openModal() {
    if (reviewModal) {
        reviewModal.classList.add('show');
        document.body.style.overflow = 'hidden';
        setTimeout(() => {
            const inputNama = document.getElementById('reviewNama');
            if (inputNama) inputNama.focus();
        }, 150);
    }
}

function closeModal() {
    if (reviewModal) {
        reviewModal.classList.remove('show');
        document.body.style.overflow = '';
    }
}

if (btnOpenReviewModal) btnOpenReviewModal.addEventListener('click', openModal);
if (btnCloseReviewModal) btnCloseReviewModal.addEventListener('click', closeModal);
if (btnCancelReviewModal) btnCancelReviewModal.addEventListener('click', closeModal);

if (reviewModal) {
    reviewModal.addEventListener('click', function (e) {
        if (e.target === reviewModal) {
            closeModal();
        }
    });
}

window.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && reviewModal && reviewModal.classList.contains('show')) {
        closeModal();
    }
});

// TOAST NOTIFIKASI ULASAN
let toastTimeout = null;
function showToast(type, title, message, meta) {
    const toast = document.getElementById('reviewToast');
    if (!toast) return;

    const toastTitle = document.getElementById('toastTitle');
    const toastDesc = document.getElementById('toastDesc');
    const toastMeta = document.getElementById('toastMeta');
    const toastStars = document.getElementById('toastStars');
    const toastAuthor = document.getElementById('toastAuthor');
    const toastIcon = toast.querySelector('.review-toast-icon');

    if (toastTitle) toastTitle.textContent = title;
    if (toastDesc) toastDesc.textContent = message;

    if (type === 'warning') {
        toast.classList.add('toast-warning');
        if (toastIcon) toastIcon.innerHTML = `<i class="fas fa-exclamation-triangle"></i>`;
        if (toastMeta) toastMeta.style.display = 'none';
    } else {
        toast.classList.remove('toast-warning');
        if (toastIcon) toastIcon.innerHTML = `<i class="fas fa-circle-check"></i>`;
        if (toastMeta && meta) {
            toastMeta.style.display = 'flex';
            if (toastStars) {
                const count = meta.stars || 5;
                toastStars.textContent = '★'.repeat(count) + '☆'.repeat(5 - count);
            }
            if (toastAuthor) {
                toastAuthor.textContent = meta.author ? `oleh ${meta.author}` : '';
            }
        }
    }

    const bar = document.getElementById('toastProgressBar');
    if (bar) {
        bar.style.animation = 'none';
        void bar.offsetHeight; // reflow
        bar.style.animation = 'toastProgress 4.5s linear forwards';
    }

    toast.classList.add('show');

    if (toastTimeout) clearTimeout(toastTimeout);
    toastTimeout = setTimeout(() => {
        toast.classList.remove('show');
    }, 4500);
}

const btnCloseToast = document.getElementById('btnCloseToast');
if (btnCloseToast) {
    btnCloseToast.addEventListener('click', function () {
        const toast = document.getElementById('reviewToast');
        if (toast) toast.classList.remove('show');
        if (toastTimeout) clearTimeout(toastTimeout);
    });
}

if (reviewForm) {
    reviewForm.addEventListener('submit', function (e) {
        e.preventDefault();
        const namaInput = document.getElementById('reviewNama');
        const hpInput = document.getElementById('reviewHp');
        const alamatInput = document.getElementById('reviewAlamat');
        const pesanInput = document.getElementById('reviewPesan');
        const submitBtn = document.getElementById('btnSubmitReview');

        const nama = (namaInput?.value || '').trim();
        const hp = (hpInput?.value || '').trim();
        const alamat = (alamatInput?.value || '').trim();
        const ulasan = (pesanInput?.value || '').trim();

        if (!nama || nama.length < 2 || nama.length > 50) {
            showToast('warning', 'Nama Belum Sesuai', 'Silakan masukkan nama lengkap antara 2 sampai 50 karakter.');
            namaInput?.focus();
            return;
        }

        const cleanPhone = hp.replace(/[^\d+]/g, '');
        if (!cleanPhone || cleanPhone.length < 9 || cleanPhone.length > 15) {
            showToast('warning', 'Nomor HP Wajib Diisi', 'Silakan masukkan nomor telepon/WhatsApp antara 9 sampai 15 digit.');
            hpInput?.focus();
            return;
        }

        if (!alamat || alamat.length > 200) {
            showToast('warning', 'Alamat Belum Diisi', 'Silakan masukkan alamat atau wilayah Anda (maksimal 200 karakter).');
            alamatInput?.focus();
            return;
        }

        if (!ulasan || ulasan.length < 10 || ulasan.length > 500) {
            showToast('warning', 'Ulasan Belum Sesuai', 'Ceritakan pengalaman Anda minimal 10 sampai 500 karakter.');
            pesanInput?.focus();
            return;
        }

        const submittedRating = selectedRating;
        const submittedNama = nama;

        // Tampilkan state loading pada tombol submit
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span>Mengirim...</span> <i class="fas fa-spinner fa-spin"></i>';
        }

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        fetch('/kirim-ulasan', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken || '',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                nama: nama,
                hp: hp,
                alamat: alamat,
                rating: submittedRating,
                pesan: ulasan,
                website_url: (document.getElementById('reviewWebsite')?.value || '')
            })
        })
        .then(response => {
            if (!response.ok) {
                return response.json().then(data => { throw new Error(data.message || 'Gagal mengirim ulasan'); });
            }
            return response.json();
        })
        .then(data => {
            reviewForm.reset();
            selectedRating = 5;
            updateStars(5);
            closeModal();

            showToast('success', 'Ulasan Berhasil Dikirim!', data.message || 'Ulasan Anda berhasil dikirim dan menunggu moderasi admin toko.', {
                stars: submittedRating,
                author: submittedNama
            });
        })
        .catch(err => {
            console.error('Error kirim ulasan:', err);
            showToast('warning', 'Gagal Mengirim Ulasan', err.message || 'Terjadi gangguan jaringan. Silakan coba kembali.');
        })
        .finally(() => {
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<span>Kirim Ulasan</span> <i class="fas fa-paper-plane"></i>';
            }
        });
    });
}

// ==========================================================================
// MODAL POPUP DETAIL PRODUK KATALOG
// ==========================================================================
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

const catalogProductsData = @json($popupProducts);
const pdModal = document.getElementById('productDetailModal');
const btnClosePdModal = document.getElementById('btnClosePdModal');
const btnPdLihatLainnya = document.getElementById('btnPdLihatLainnya');

function renderProductDetail(index) {
    if (!catalogProductsData || catalogProductsData.length === 0) return;
    const safeIdx = ((index % catalogProductsData.length) + catalogProductsData.length) % catalogProductsData.length;
    const item = catalogProductsData[safeIdx];

    const elCat = document.getElementById('pdCategory');
    const elTitle = document.getElementById('pdTitle');
    const elPrice = document.getElementById('pdPrice');
    const elDesc = document.getElementById('pdDesc');
    const elImg = document.getElementById('pdMainImg');
    const elFallback = document.getElementById('pdFallbackIcon');
    const elSpecTable = document.getElementById('pdSpecTable');

    if (elCat) elCat.textContent = item.kategori || 'PRODUK';
    if (elTitle) elTitle.textContent = item.nama || '';
    if (elPrice) elPrice.textContent = item.harga || 'Rp 0';
    if (elDesc) elDesc.textContent = item.deskripsi || '';

    if (elImg && elFallback) {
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
    }

    if (elSpecTable) {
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
if (btnPdLihatLainnya) {
    btnPdLihatLainnya.addEventListener('click', function () {
        closeProductDetailModal();
        const produkEl = document.getElementById('produk');
        if (produkEl) produkEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
}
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
    if (e.key === 'Escape' && pdModal && pdModal.classList.contains('show')) {
        closeProductDetailModal();
    }
});

// ANIMASI ANGKA COUNT-UP PADA KARTU STATISTIK HERO SAAT HALAMAN DIBUKA
(function () {
    const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReduced) return;

    const counters = document.querySelectorAll('.hero-stat-num[data-count-target]');
    if (!counters.length) return;

    function animateCounter(el, delay) {
        const target = parseFloat(el.getAttribute('data-count-target'));
        const decimals = parseInt(el.getAttribute('data-count-decimals') || '0', 10);
        if (isNaN(target)) return;

        el.textContent = decimals > 0 ? (0).toFixed(decimals) : '0';

        const duration = 1150;
        let startTime = null;

        function step(ts) {
            if (!startTime) startTime = ts;
            const elapsed = ts - startTime;
            if (elapsed < delay) {
                requestAnimationFrame(step);
                return;
            }
            const progress = Math.min(1, (elapsed - delay) / duration);
            const eased = 1 - Math.pow(1 - progress, 3);
            const current = target * eased;
            el.textContent = decimals > 0 ? current.toFixed(decimals) : String(Math.round(current));

            if (progress < 1) {
                requestAnimationFrame(step);
            } else {
                el.textContent = decimals > 0 ? target.toFixed(decimals) : String(Math.round(target));
            }
        }

        requestAnimationFrame(step);
    }

    counters.forEach(function (el, idx) {
        animateCounter(el, idx * 120);
    });
})();

</script>

</body>
</html>
