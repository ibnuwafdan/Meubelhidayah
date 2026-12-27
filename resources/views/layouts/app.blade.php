<!DOCTYPE html>
<html lang="id" prefix="og: https://ogp.me/ns#" id="html-root">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">

    {{-- ===== SEO: Title ===== --}}
    <title>@yield('seo_title', 'Meubel Hidayah') @yield('title')</title>

    {{-- ===== Favicon ===== --}}
    <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('favicon.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}?v=2">

    {{-- ===== SEO: Core Meta Tags ===== --}}
    <meta name="description" content="@yield('meta_description', 'Meubel Hidayah – Toko furnitur kayu berkualitas di Surabaya. Temukan koleksi lengkap kursi, meja, lemari, dan set kamar tidur dengan harga terjangkau. Pesan via WhatsApp!')">
    <meta name="keywords" content="@yield('meta_keywords', 'meubel Surabaya, furnitur kayu, toko mebel Surabaya, kursi kayu, meja makan, lemari pakaian, set kamar tidur, Meubel Hidayah, furnitur murah Surabaya, Kalianak')">
    <meta name="author" content="Meubel Hidayah">
    <meta name="robots" content="@yield('meta_robots', 'index, follow')">
    <link rel="canonical" href="@yield('canonical', url()->current())">

    {{-- ===== SEO: Open Graph (WhatsApp, Facebook, Telegram preview) ===== --}}
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:site_name" content="Meubel Hidayah">
    <meta property="og:title" content="@yield('og_title', 'Meubel Hidayah – Furnitur Kayu Berkualitas Surabaya')">
    <meta property="og:description" content="@yield('og_description', 'Temukan koleksi furnitur kayu pilihan: kursi, meja, lemari, dan set kamar tidur. Harga terjangkau, kualitas terjamin. Hubungi kami via WhatsApp!')">
    <meta property="og:image" content="@yield('og_image', asset('images/og-default.jpg'))">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:url" content="@yield('og_url', url()->current())">
    <meta property="og:locale" content="id_ID">

    {{-- ===== SEO: Twitter Card ===== --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('og_title', 'Meubel Hidayah – Furnitur Kayu Berkualitas Surabaya')">
    <meta name="twitter:description" content="@yield('og_description', 'Temukan koleksi furnitur kayu pilihan di Surabaya. Harga terjangkau, kualitas terjamin.')">
    <meta name="twitter:image" content="@yield('og_image', asset('images/og-default.jpg'))">

    {{-- ===== SEO: JSON-LD Structured Data (Google Rich Results) ===== --}}
    {{-- Jika halaman punya @section('structured_data') sendiri, itu akan dirender di sini --}}
    {{-- Jika tidak, JSON-LD FurnitureStore default di bawah akan digunakan --}}
    @hasSection('structured_data')
        @yield('structured_data')
    @else
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "FurnitureStore",
        "name": "Meubel Hidayah",
        "description": "Toko furnitur kayu berkualitas di Surabaya. Koleksi lengkap kursi, meja, lemari, dan set kamar tidur dengan harga terjangkau.",
        "url": "{{ url('/') }}",
        "telephone": "+6287855160288",
        "email": "meubelhidayah11@gmail.com",
        "address": {
            "@@type": "PostalAddress",
            "streetAddress": "Jl. Kalianak Timur Gang Lebar No. 182 RT.9/RW.7",
            "addressLocality": "Krembangan",
            "addressRegion": "Surabaya",
            "postalCode": "60178",
            "addressCountry": "ID"
        },
        "openingHoursSpecification": [
            {
                "@@type": "OpeningHoursSpecification",
                "dayOfWeek": ["Monday","Tuesday","Wednesday","Thursday","Friday","Saturday"],
                "opens": "08:00",
                "closes": "20:00"
            },
            {
                "@@type": "OpeningHoursSpecification",
                "dayOfWeek": "Sunday",
                "opens": "09:00",
                "closes": "17:00"
            }
        ],
        "priceRange": "Rp 500.000 - Rp 20.000.000",
        "areaServed": "Surabaya"
    }
    </script>
    @endif



    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary: #7B5A3C;
            --primary-dark: #5C3D2E;
            --primary-light: #A67C5B;
            --accent: #C8956C;
            --accent-light: #E8C9A8;
            --gold: #D4A76A;
            --cream: #FDF6EE;
            --warm-bg: #F9F3ED;
            --warm-bg-dark: #F0E6DA;
            --text-dark: #2D2319;
            --text-body: #5A4A3F;
            --text-muted: #8C7B6E;
            --border-warm: #E8DDD2;
            --green-accent: #4CAF50;
            --shadow-soft: 0 2px 20px rgba(123, 90, 60, 0.08);
            --shadow-card: 0 4px 24px rgba(123, 90, 60, 0.12);
            --shadow-hover: 0 8px 32px rgba(123, 90, 60, 0.18);
            /* Dark mode card/surface colors */
            --surface: #ffffff;
            --surface-2: #f9f3ed;
        }

        /* ======== DARK MODE VARIABLES ======== */
        html.dark-mode {
            --cream: #0F1117;
            --warm-bg: #0D0F18;
            --warm-bg-dark: #131622;
            --text-dark: #E8EEFF;
            --text-body: #B8C5E8;
            --text-muted: #6B7AAB;
            --border-warm: #2A3055;
            --shadow-soft: 0 2px 20px rgba(0, 0, 0, 0.4);
            --shadow-card: 0 4px 24px rgba(0, 0, 0, 0.5);
            --shadow-hover: 0 8px 32px rgba(15, 30, 80, 0.6);
            --surface: #151B2E;
            --surface-2: #1B2235;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--warm-bg);
            color: var(--text-body);
            overflow-x: hidden;
            -webkit-tap-highlight-color: transparent;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            transition: background-color 0.35s ease, color 0.35s ease;
        }

        /* ======== NAVBAR ======== */
        .navbar-custom {
            background: linear-gradient(135deg, rgba(255,255,255,0.95), rgba(253,246,238,0.95));
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border-warm);
            box-shadow: 0 2px 16px rgba(123, 90, 60, 0.06);
            padding: 14px 0;
            transition: all 0.35s ease;
        }

        html.dark-mode .navbar-custom {
            background: linear-gradient(135deg, rgba(15,17,30,0.98), rgba(13,15,24,0.98));
            box-shadow: 0 2px 16px rgba(0, 0, 0, 0.5);
            border-bottom: 1px solid rgba(42,48,85,0.8);
        }

        .navbar-brand {
            font-weight: 800;
            color: var(--primary) !important;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.2rem;
            letter-spacing: -0.5px;
        }

        .navbar-brand .brand-icon {
            width: 38px;
            height: 38px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.1rem;
        }

        .nav-link {
            color: var(--text-body) !important;
            font-weight: 500;
            font-size: 0.95rem;
            padding: 8px 16px !important;
            border-radius: 8px;
            transition: all 0.3s;
            position: relative;
        }

        .nav-link:hover {
            color: var(--primary) !important;
            background-color: rgba(123, 90, 60, 0.06);
        }

        .nav-link.active {
            color: var(--primary) !important;
            background-color: rgba(123, 90, 60, 0.1);
            font-weight: 600;
        }

        .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: 2px;
            left: 50%;
            transform: translateX(-50%);
            width: 20px;
            height: 3px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
            border-radius: 2px;
        }

        .nav-icons .btn-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            border: 1px solid var(--border-warm);
            background: white;
            color: var(--text-body);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
            position: relative;
        }

        html.dark-mode .nav-icons .btn-icon {
            background: #1B2235;
            color: var(--text-body);
            border-color: #2A3055;
        }

        .nav-icons .btn-icon:hover {
            border-color: var(--accent);
            color: var(--primary);
            background: var(--cream);
            transform: translateY(-1px);
        }

        /* Dark mode toggle button special styling */
        #dark-mode-toggle {
            cursor: pointer;
            font-size: 1.1rem;
        }

        #dark-mode-toggle .icon-sun,
        #dark-mode-toggle .icon-moon { transition: all 0.3s ease; }

        /* Show moon in light mode, sun in dark mode */
        #dark-mode-toggle .icon-moon { display: inline-block; }
        #dark-mode-toggle .icon-sun  { display: none; }
        html.dark-mode #dark-mode-toggle .icon-moon { display: none; }
        html.dark-mode #dark-mode-toggle .icon-sun  { display: inline-block; }

        html.dark-mode #dark-mode-toggle {
            border-color: var(--accent);
            color: var(--gold);
        }

        /* ======== BUTTONS ======== */
        .btn-primary-custom {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: white;
            border: none;
            padding: 12px 28px;
            font-weight: 600;
            font-family: 'Outfit', sans-serif;
            border-radius: 10px;
            transition: all 0.3s;
            box-shadow: 0 4px 12px rgba(123, 90, 60, 0.25);
        }

        .btn-primary-custom:hover {
            background: linear-gradient(135deg, var(--primary-dark), var(--primary));
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(123, 90, 60, 0.35);
        }

        .btn-outline-custom {
            background-color: transparent;
            color: var(--primary);
            border: 2px solid var(--accent);
            padding: 11px 28px;
            font-weight: 600;
            font-family: 'Outfit', sans-serif;
            border-radius: 10px;
            transition: all 0.3s;
        }

        .btn-outline-custom:hover {
            background: linear-gradient(135deg, var(--primary), var(--accent));
            color: white;
            border-color: transparent;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(123, 90, 60, 0.3);
        }

        /* ======== CARDS ======== */
        .card {
            border: 1px solid var(--border-warm) !important;
            transition: all 0.35s ease;
            background-color: var(--surface);
            color: var(--text-body);
        }

        html.dark-mode .card {
            background-color: var(--surface);
        }

        .card:hover {
            box-shadow: var(--shadow-hover);
            transform: translateY(-4px);
        }

        /* ======== MAIN CONTENT ======== */
        main {
            flex: 1;
        }

        /* ======================================================
           DARK MODE — COMPREHENSIVE OVERRIDES (SEMUA HALAMAN)
           ====================================================== */

        /* --- Teks Umum --- */
        html.dark-mode .bg-white,
        html.dark-mode .bg-light {
            background-color: var(--surface) !important;
        }
        html.dark-mode .text-dark,
        html.dark-mode .text-body {
            color: var(--text-dark) !important;
        }
        html.dark-mode .text-muted {
            color: #9E8E7E !important;
        }
        html.dark-mode .fw-semibold.text-dark,
        html.dark-mode .fw-bold.text-dark {
            color: var(--text-dark) !important;
        }

        /* --- Border --- */
        html.dark-mode .border,
        html.dark-mode .border-bottom,
        html.dark-mode .border-top {
            border-color: var(--border-warm) !important;
        }
        html.dark-mode hr {
            border-color: var(--border-warm);
            opacity: 0.5;
        }

        /* --- Dropdown (navbar user menu) --- */
        html.dark-mode .dropdown-menu {
            background-color: #1F2640;
            border-color: var(--border-warm);
        }
        html.dark-mode .dropdown-item {
            color: var(--text-body);
        }
        html.dark-mode .dropdown-item:hover {
            background-color: rgba(123, 90, 60, 0.15);
            color: var(--accent);
        }
        html.dark-mode .dropdown-divider {
            border-color: var(--border-warm);
        }

        /* --- Form Inputs --- */
        html.dark-mode .form-control,
        html.dark-mode .form-select {
            background-color: #1B2235 !important;
            border-color: var(--border-warm) !important;
            color: var(--text-body) !important;
        }
        html.dark-mode .form-control::placeholder {
            color: var(--text-muted);
            opacity: 1;
        }
        html.dark-mode .form-label {
            color: var(--text-muted);
        }
        html.dark-mode .form-text {
            color: var(--text-muted);
        }
        html.dark-mode .input-group-text {
            background-color: #1B2235;
            border-color: var(--border-warm);
            color: var(--text-muted);
        }

        /* --- Shadow boxes / info boxes (kontak page) --- */
        html.dark-mode [style*="background: white"],
        html.dark-mode [style*="background:white"],
        html.dark-mode [style*="background-color: white"],
        html.dark-mode [style*="background-color:white"] {
            background-color: var(--surface) !important;
            background: var(--surface) !important;
        }
        html.dark-mode [style*="background: rgba(255,255,255"] {
            background: rgba(21, 27, 46, 0.97) !important;
        }

        /* --- Section backgrounds --- */
        html.dark-mode section[style*="background-color: white"],
        html.dark-mode section[style*="background: white"] {
            background-color: var(--surface) !important;
            background: var(--surface) !important;
        }

        /* --- Hero section (home) --- */
        html.dark-mode section[style*="background: linear-gradient(135deg, #F5E6D3"],
        html.dark-mode section[style*="background: linear-gradient(135deg, var(--warm-bg)"] {
            background: linear-gradient(135deg, #0D0F18 0%, #131622 50%, #0D0F18 100%) !important;
        }

        /* --- Feature cards (home: kuning, hijau, biru light) --- */
        html.dark-mode .feature-card-yellow {
            background: linear-gradient(135deg, #101828, #0D1520) !important;
            border-color: #1F3055 !important;
        }
        html.dark-mode .feature-card-green {
            background: linear-gradient(135deg, #0D1525, #0A1020) !important;
            border-color: #1A2A55 !important;
        }
        html.dark-mode .feature-card-blue {
            background: linear-gradient(135deg, #0D1530, #0A1025) !important;
            border-color: #1A2A65 !important;
        }

        /* --- Category cards on home page (gradient bg image overlay sudah oke) --- */
        html.dark-mode .card.border-0.shadow-sm {
            background-color: var(--surface) !important;
        }

        /* --- Katalog: sidebar filter card --- */
        html.dark-mode [style*="background: linear-gradient(180deg, #FFFFFF"] {
            background: linear-gradient(180deg, var(--surface), var(--surface-2)) !important;
        }

        /* --- Katalog: product cards (white bg hardcoded) --- */
        html.dark-mode .card[style*="background: white"] {
            background: var(--surface) !important;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3) !important;
        }

        /* --- Katalog: sold out / disabled button --- */
        html.dark-mode [style*="background: #f5f5f5"] {
            background: #1F2640 !important;
            color: var(--text-muted) !important;
        }

        /* --- Kategori badge pada card produk --- */
        html.dark-mode [style*="background: var(--warm-bg-dark)"] {
            background: #1F2640 !important;
        }

        /* --- Search bar & sort dropdown (katalog) --- */
        html.dark-mode .form-control[style*="background: white"],
        html.dark-mode .form-select[style*="background-color: white"] {
            background: #1F2640 !important;
            background-color: #1F2640 !important;
            color: var(--text-body) !important;
        }
        html.dark-mode .shadow-sm.rounded-pill {
            background: #1F2640 !important;
        }

        /* --- Floating price tag di hero home --- */
        html.dark-mode [style*="background: rgba(255,255,255,0.95)"][style*="backdrop-filter"] {
            background: rgba(21, 27, 46, 0.97) !important;
        }
        html.dark-mode [style*="background: rgba(255,255,255,0.95)"] .text-muted,
        html.dark-mode [style*="background: rgba(255,255,255,0.7)"] .text-muted {
            color: var(--text-muted) !important;
        }

        /* --- Tentang: values cards background --- */
        html.dark-mode .card[style*="background: var(--warm-bg)"] {
            background: var(--surface-2) !important;
        }

        /* --- Tentang: icon circle (white/cream bg) --- */
        html.dark-mode [style*="background: linear-gradient(135deg, white, var(--cream))"] {
            background: linear-gradient(135deg, #1F2640, #1E1A16) !important;
        }

        /* --- Tentang: decorative bg behind image --- */
        html.dark-mode [style*="background: linear-gradient(135deg, var(--accent-light), var(--warm-bg-dark))"] {
            background: linear-gradient(135deg, #0F1A3C, #0A1228) !important;
        }

        /* --- Kontak: info boxes (white bg) --- */
        html.dark-mode [style*="background: white; border: 1px solid var(--border-warm)"] {
            background: var(--surface) !important;
        }

        /* --- Kontak: jam operasional box --- */
        html.dark-mode [style*="background: rgba(123, 90, 60, 0.05)"] {
            background: rgba(123, 90, 60, 0.12) !important;
        }

        /* --- Kontak: form card --- */
        html.dark-mode .card[style*="box-shadow: 0 10px 40px"] {
            background: var(--surface) !important;
        }

        /* --- Kontak: maps section bg --- */
        html.dark-mode section[style*="background: var(--cream)"] {
            background: var(--surface-2) !important;
        }

        /* --- Cart: table card & summary card --- */
        html.dark-mode .card[style*="background: white; box-shadow"] {
            background: var(--surface) !important;
        }
        html.dark-mode thead[style*="background: var(--warm-bg)"] {
            background: var(--surface-2) !important;
        }
        html.dark-mode .qty-btn {
            background: #1B2235 !important;
            border-color: var(--border-warm) !important;
            color: var(--text-body) !important;
        }
        html.dark-mode .qty-btn:hover:not(:disabled) {
            background: #1F2640 !important;
        }

        /* --- Cart: image wrapper --- */
        html.dark-mode [style*="padding: 4px; border: 1px solid var(--border-warm); border-radius: 12px; background: white"] {
            background: var(--surface-2) !important;
        }

        /* --- Cart: empty state circle --- */
        html.dark-mode [style*="background: linear-gradient(135deg, white, var(--cream))"] {
            background: linear-gradient(135deg, var(--surface), var(--surface-2)) !important;
        }

        /* --- Product Detail: image card --- */
        html.dark-mode .col-lg-6 .card.border-0.rounded-4 {
            background: var(--surface) !important;
        }

        /* --- "Baru" badge (putih di atas produk) --- */
        html.dark-mode [style*="background: rgba(255,255,255,0.9)"][style*="color: var(--primary)"] {
            background: rgba(21, 27, 46, 0.95) !important;
        }

        /* --- Keunggulan (tentang) cards: white bg --- */
        html.dark-mode .card.border-0.shadow-sm.p-4 {
            background: var(--surface) !important;
        }

        /* --- Alerts global --- */
        html.dark-mode .alert-success {
            background: #0D2218 !important;
            color: #66BB8A !important;
            border-color: #1B5E35 !important;
        }
        html.dark-mode .alert-danger {
            background: #220D0D !important;
            color: #EF9A9A !important;
            border-color: #5E1B1B !important;
        }
        html.dark-mode .alert-warning {
            background: #1A1500 !important;
            color: #FFD54F !important;
            border-color: #5E4A00 !important;
        }
        html.dark-mode .alert-info {
            background: #071525 !important;
            color: #64B5F6 !important;
            border-color: #0D3255 !important;
        }
        html.dark-mode [style*="background: #E8F5E9"] {
            background: #1A2E1A !important;
            color: #7BC97B !important;
        }

        /* --- Modal --- */
        html.dark-mode .modal-content {
            background-color: #151B2E;
            border-color: #2A3055;
            color: var(--text-dark);
        }
        html.dark-mode .modal-header,
        html.dark-mode .modal-footer {
            border-color: var(--border-warm);
        }

        /* --- Table --- */
        html.dark-mode .table {
            color: var(--text-body);
        }
        html.dark-mode .table > :not(caption) > * > * {
            background-color: transparent !important;
            border-color: var(--border-warm);
            color: var(--text-body);
        }

        /* --- Breadcrumb --- */
        html.dark-mode .breadcrumb-item.active {
            color: var(--text-muted) !important;
        }
        html.dark-mode .breadcrumb-item + .breadcrumb-item::before {
            color: var(--text-muted);
        }

        /* --- badge-warm (tag) --- */
        html.dark-mode .badge-warm {
            background: #1F2640;
            border-color: var(--border-warm);
        }

        /* --- Scrollbar --- */
        html.dark-mode ::-webkit-scrollbar-track {
            background: var(--warm-bg);
        }

        /* ======== FOOTER ======== */
        .footer-main {
            background: linear-gradient(135deg, var(--primary-dark), var(--primary));
            color: rgba(255,255,255,0.85);
            padding: 60px 0 30px;
            margin-top: auto;
        }

        html.dark-mode .footer-main {
            background: linear-gradient(135deg, #080C18, #0D1128);
            border-top: 1px solid #2A3055;
        }
        /* Footer text tetap putih & jelas di dark mode */
        html.dark-mode .footer-main h5,
        html.dark-mode .footer-main p,
        html.dark-mode .footer-main span,
        html.dark-mode .footer-main li {
            color: #E8EEFF;
        }
        html.dark-mode .footer-main a {
            color: rgba(184, 197, 232, 0.85) !important;
        }
        html.dark-mode .footer-main a:hover {
            color: #7EB8FF !important;
        }
        html.dark-mode .footer-bottom {
            background-color: rgba(0, 10, 30, 0.35);
            border-top: 1px solid #2A3055;
        }
        html.dark-mode .footer-bottom p,
        html.dark-mode .footer-bottom span,
        html.dark-mode .footer-bottom small {
            color: rgba(184, 197, 232, 0.75) !important;
        }

        .footer-main h5 {
            color: white;
            font-weight: 700;
            margin-bottom: 20px;
            font-size: 1.1rem;
        }

        .footer-main a {
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            transition: color 0.3s;
            display: block;
            padding: 4px 0;
            font-size: 0.95rem;
        }

        .footer-main a:hover {
            color: var(--gold);
        }

        .footer-bottom {
            background-color: rgba(0,0,0,0.15);
            padding: 18px 0;
        }

        .footer-social a {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            border: 1px solid rgba(255,255,255,0.2);
            color: rgba(255,255,255,0.8);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
            text-decoration: none;
        }

        .footer-social a:hover {
            background: var(--gold);
            border-color: var(--gold);
            color: white;
            transform: translateY(-3px);
        }

        /* ======== BADGE / TAG ======== */
        .badge-warm {
            background: var(--cream);
            color: var(--primary);
            border: 1px solid var(--border-warm);
            font-weight: 500;
            padding: 5px 12px;
            border-radius: 6px;
            font-size: 0.8rem;
        }

        /* ======== FORM INPUTS ======== */
        .form-control:focus, .form-select:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(200, 149, 108, 0.15);
        }

        /* ======== ANIMATIONS ======== */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .animate-in {
            animation: fadeInUp 0.6s ease-out forwards;
        }

        /* --- CTA Banner Section (home - gradient coklat) --- */
        html.dark-mode section[style*="background: linear-gradient(135deg, var(--primary-dark), var(--primary)"] {
            background: linear-gradient(135deg, #080C18, #0D1530, #111840) !important;
            border-top: 1px solid #2A3055;
            border-bottom: 1px solid #2A3055;
        }

        /* --- Features Section (background white) --- */
        html.dark-mode section[style*="background-color: white"] {
            background-color: var(--surface) !important;
        }

        /* --- Feature cards di home (kuning, hijau, biru) --- */
        html.dark-mode .feature-card-yellow {
            background: linear-gradient(135deg, #1C1A08, #17150A) !important;
            border-color: #3A3010 !important;
        }
        html.dark-mode .feature-card-green {
            background: linear-gradient(135deg, #0C1C10, #0A1508) !important;
            border-color: #1A3520 !important;
        }
        html.dark-mode .feature-card-blue {
            background: linear-gradient(135deg, #0A1525, #0D1530) !important;
            border-color: #1A2A50 !important;
        }

        /* --- Teks di atas CTA (headings & paragraphs) tetap putih --- */
        html.dark-mode section[style*="background: linear-gradient(135deg, var(--primary-dark), var(--primary)"] h2,
        html.dark-mode section[style*="background: linear-gradient(135deg, var(--primary-dark), var(--primary)"] p {
            color: #E8EEFF !important;
        }
        /* --- Tentang: Keunggulan section (gradient white to warm-bg) --- */
        html.dark-mode section[style*="background: linear-gradient(180deg, white"] {
            background: linear-gradient(180deg, var(--surface) 0%, var(--warm-bg) 100%) !important;
        }

        /* --- Tentang: Keunggulan cards (background: white) --- */
        html.dark-mode .card[style*="background: white"] {
            background-color: var(--surface) !important;
        }

        /* --- Teks h6 di keunggulan cards --- */
        html.dark-mode .card[style*="background: white"] h6,
        html.dark-mode .card.border-0.shadow-sm h6 {
            color: var(--text-dark) !important;
        }
        html.dark-mode .card[style*="background: white"] p,
        html.dark-mode .card.border-0.shadow-sm p {
            color: var(--text-muted) !important;
        }
        /* ======== TEKS GLOBAL DARK MODE ======== */
        /* Pastikan semua heading terlihat jelas */
        html.dark-mode h1,
        html.dark-mode h2,
        html.dark-mode h3,
        html.dark-mode h4,
        html.dark-mode h5,
        html.dark-mode h6 {
            color: var(--text-dark);
        }
        /* Pastikan semua paragraf terlihat */
        html.dark-mode p:not([class]),
        html.dark-mode li:not([class]) {
            color: var(--text-body);
        }
        /* Label dan small text */
        html.dark-mode label {
            color: var(--text-body);
        }
        /* Section dengan bg yang spesifik */
        html.dark-mode [style*='background: var(--warm-bg)'],
        html.dark-mode [style*='background-color: var(--warm-bg)'] {
            background: var(--warm-bg) !important;
        }
        /* Harga produk & angka penting */
        html.dark-mode [style*='color: var(--primary)'] {
            color: #7EB8FF !important;
        }

        /* ======== SCROLLBAR ======== */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: var(--warm-bg); }
        ::-webkit-scrollbar-thumb { background: var(--accent-light); border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--accent); }
    </style>
    <script>
        // Apply dark mode BEFORE first paint to prevent flash
        (function() {
            if (localStorage.getItem('darkMode') === '1') {
                document.getElementById('html-root').classList.add('dark-mode');
            }
        })();
    </script>
    @stack('styles')
</head>
<body>
    @if(!isset($hideNavbar))
    <nav class="navbar navbar-expand-lg navbar-custom sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <span class="brand-icon"><i class="bi bi-house-door-fill"></i></span>
                MEUBEL HIDAYAH
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
                <ul class="navbar-nav gap-1">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('katalog') ? 'active' : '' }}" href="{{ route('katalog') }}">Katalog</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('tentang') ? 'active' : '' }}" href="{{ route('tentang') }}">Tentang Kami</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('kontak') ? 'active' : '' }}" href="{{ route('kontak') }}">Kontak</a>
                    </li>
                </ul>
            </div>

            <div class="nav-icons d-flex align-items-center gap-2">
                {{-- Tombol Dark Mode --}}
                <button id="dark-mode-toggle" class="btn-icon" type="button" onclick="toggleDarkMode()" title="Ganti Tampilan">
                    <i class="bi bi-moon-stars-fill icon-moon"></i>
                    <i class="bi bi-sun-fill icon-sun"></i>
                </button>
                @auth
                    <a href="{{ route('cart') }}" class="btn-icon text-decoration-none">
                        <i class="bi bi-cart2"></i>
                        @php
                            $cartCount = Auth::user()->cart ? Auth::user()->cart->items->sum('quantity') : 0;
                        @endphp
                        @if($cartCount > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill" style="font-size: 0.55rem; background: linear-gradient(135deg, #E53935, #FF5722);">
                            {{ $cartCount }}
                        </span>
                        @endif
                    </a>
                    <div class="dropdown">
                        <button class="btn-icon dropdown-toggle border-0" type="button" data-bs-toggle="dropdown" style="cursor:pointer;">
                            <i class="bi bi-person"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-3 mt-2">
                            <li class="px-3 py-2 border-bottom">
                                <span class="fw-bold text-dark">{{ Auth::user()->name }}</span><br>
                                <small class="text-muted">{{ Auth::user()->email }}</small>
                            </li>
                            @if(Auth::user()->isAdmin())
                            <li><a class="dropdown-item py-2" href="{{ route('admin.dashboard') }}"><i class="bi bi-shield-lock me-2"></i>Admin Panel</a></li>
                            @endif
                            <li><a class="dropdown-item py-2" href="{{ route('order.riwayat') }}"><i class="bi bi-clock-history me-2"></i>Riwayat Pesanan</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger py-2"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary-custom btn-sm d-flex align-items-center gap-2 px-3 py-2">
                        <i class="bi bi-person"></i> Masuk
                    </a>
                @endauth
            </div>
        </div>
    </nav>
    @endif

    <main>
        {{-- Global flash for storefront --}}
        @if(session('success'))
        <div class="container mt-3">
            <div class="alert alert-success border-0 rounded-3 p-3 d-flex align-items-center gap-2 shadow-sm" style="background: #0D2218; color: #66BB8A; border: 1px solid #1B5E35;" role="alert">
                <i class="bi bi-check-circle-fill fs-5"></i>
                <span class="fw-medium">{{ session('success') }}</span>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
        </div>
        @endif
        @if(session('error'))
        <div class="container mt-3">
            <div class="alert alert-danger border-0 rounded-3 p-3 d-flex align-items-center gap-2 shadow-sm" style="background: #FFF0F0; color: #E53935;" role="alert">
                <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                <span class="fw-medium">{{ session('error') }}</span>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
        </div>
        @endif
        @yield('content')
    </main>

    @if(!isset($hideFooter))
    @php
        $footerWa = \App\Models\Setting::get('whatsapp', '6287855160288');
        $footerEmail = \App\Models\Setting::get('email', 'info@meubelhidayah.com');
        $footerAddress = \App\Models\Setting::get('address', 'Jl. Kalianak Timur Gang Lebar No. 182 RT.9/RW.7 , Krembangan , Surabaya 60178');
    @endphp
    <div class="footer-main">
        <div class="container">
            <div class="row g-4 mb-5">
                <div class="col-lg-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="brand-icon" style="background: linear-gradient(135deg, var(--gold), var(--accent)); width: 36px; height: 36px; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white;">
                            <i class="bi bi-house-door-fill"></i>
                        </span>
                        <span class="fw-bold text-white fs-5">MEUBEL HIDAYAH</span>
                    </div>
                    <p style="color: rgba(255,255,255,0.65); line-height: 1.8; font-size: 0.95rem;">
                        Menyediakan furnitur berkualitas tinggi dengan desain modern untuk melengkapi setiap ruangan di rumah Anda.
                    </p>
                    <div class="footer-social d-flex gap-2 mt-3">
                        <a href="#"><i class="bi bi-facebook"></i></a>
                        <a href="#"><i class="bi bi-instagram"></i></a>
                        <a href="#"><i class="bi bi-tiktok"></i></a>
                        <a href="#"><i class="bi bi-youtube"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-6">
                    <h5>Menu</h5>
                    <a href="{{ route('home') }}">Beranda</a>
                    <a href="{{ route('katalog') }}">Katalog</a>
                    <a href="{{ route('tentang') }}">Tentang Kami</a>
                    <a href="{{ route('kontak') }}">Kontak</a>
                </div>
                <div class="col-lg-3 col-6">
                    <h5>Kategori</h5>
                    @php $footerCategories = \App\Models\Category::take(5)->get(); @endphp
                    @foreach($footerCategories as $cat)
                        <a href="{{ route('katalog', ['category' => $cat->id]) }}">{{ $cat->name }}</a>
                    @endforeach
                </div>
                <div class="col-lg-3">
                    <h5>Hubungi Kami</h5>
                    <div class="d-flex flex-column gap-2" style="font-size: 0.95rem;">
                        <span><i class="bi bi-whatsapp me-2" style="color: var(--gold);"></i> {{ $footerWa }}</span>
                        <span><i class="bi bi-envelope me-2" style="color: var(--gold);"></i> {{ $footerEmail }}</span>
                        <span><i class="bi bi-geo-alt me-2" style="color: var(--gold);"></i> {{ $footerAddress }}</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="container text-center">
                <small style="color: rgba(255,255,255,0.5);">&copy; 2026 Meubel Hidayah. All rights reserved.</small>
            </div>
        </div>
    </div>
    @endif

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleDarkMode() {
            const html = document.getElementById('html-root');
            const isDark = html.classList.toggle('dark-mode');
            localStorage.setItem('darkMode', isDark ? '1' : '0');
        }
    </script>
    @stack('scripts')
</body>
</html>
