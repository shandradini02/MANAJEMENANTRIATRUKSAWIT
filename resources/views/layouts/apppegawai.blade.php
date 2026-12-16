<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Dashboard Pegawai - Manajemen Antrian Truk Sawit">
    <title>
        @yield('title', 'Dashboard Pegawai')
    </title>

    {{-- Google Font --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Font Awesome --}}
    <link rel="stylesheet" href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}">

    {{-- Bootstrap --}}
    <link rel="stylesheet" href="{{ asset('plugins/bootstrap/css/bootstrap.min.css') }}">

    {{-- AdminLTE --}}
    <link rel="stylesheet" href="{{ asset('dist/css/adminlte.min.css') }}">

    <style>
        /* =========================================================
            COLOR THEME - GREEN PALETTE (SAWIT THEME)
        ========================================================= */
        :root {
            --green-darkest: #064e3b;  /* Hijau Tua Pekat (Sidebar / Utama) */
            --green-dark: #065f46;     /* Hijau Gelap */
            --green-primary: #10b981;  /* Hijau Utama / Emerald */
            --green-light: #d1fae5;    /* Hijau Sangat Muda (Background soft) */
            --green-soft: #ecfdf5;     /* Hijau Sangat Soft */
            --green-hover: #047857;    /* Hijau Hover */
            
            --cyan: #0891b2;
            --orange: #f59e0b;
            --red: #ef4444;
            
            --text-dark: #1f2937;
            --text-muted: #6b7280;
            --border: #e5e7eb;
            --background: #f4fbf7;     /* Background halaman sedikit nuansa hijau muda terang */
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: "Inter", sans-serif;
            background: var(--background);
            color: var(--text-dark);
        }

        /* =========================================================
            NAVBAR
        ========================================================= */
        .main-header {
            border-bottom: 1px solid var(--border);
            background: #ffffff;
        }

        .main-header .nav-link {
            color: #4b5563;
            transition: .2s ease;
        }

        .main-header .nav-link:hover {
            color: var(--green-primary);
        }

        .brand-mini {
            color: var(--green-primary) !important;
            font-size: 19px;
        }

        /* =========================================================
            USER NAVBAR
        ========================================================= */
        .user-navbar {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .user-navbar-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--green-primary), var(--green-dark));
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: 700;
        }

        /* =========================================================
            SIDEBAR
        ========================================================= */
        .main-sidebar {
            background: linear-gradient(180deg, #064e3b 0%, #065f46 45%, #047857 100%);
        }

        .brand-link {
            height: 65px;
            display: flex;
            align-items: center;
            border-bottom: 1px solid rgba(255,255,255,.10) !important;
        }

        .brand-image-custom {
            width: 38px;
            height: 38px;
            border-radius: 11px;
            background: linear-gradient(135deg, #10b981, #059669);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-left: 12px;
            margin-right: 10px;
            font-size: 18px;
            box-shadow: 0 5px 15px rgba(16, 185, 129, 0.3);
        }

        .brand-text {
            color: #ffffff !important;
            font-weight: 700 !important;
            font-size: 15px;
        }

        .sidebar {
            padding-top: 10px;
        }

        /* =========================================================
            USER PANEL
        ========================================================= */
        .user-panel {
            border-bottom: 1px solid rgba(255,255,255,.09) !important;
            border-top: none !important;
            padding: 12px 10px 16px !important;
        }

        .user-panel .info a {
            color: #ffffff !important;
            font-weight: 600;
        }

        .user-role {
            display: block;
            color: #a7f3d0;
            font-size: 11px;
            margin-top: 2px;
        }

        /* =========================================================
            SIDEBAR HEADER
        ========================================================= */
        .nav-header {
            color: #6ee7b7 !important;
            font-size: 10px !important;
            font-weight: 700 !important;
            letter-spacing: 1px;
            text-transform: uppercase;
            padding-left: 16px !important;
        }

        /* =========================================================
            SIDEBAR MENU
        ========================================================= */
        .nav-sidebar .nav-link {
            color: #d1fae5 !important;
            border-radius: 9px;
            margin: 3px 10px;
            transition: all .2s ease;
        }

        .nav-sidebar .nav-link:hover {
            background: rgba(255,255,255,.10);
            color: #ffffff !important;
            transform: translateX(2px);
        }

        /* ACTIVE GREEN */
        .nav-sidebar .nav-link.active {
            background: linear-gradient(135deg, #10b981, #059669) !important;
            color: #ffffff !important;
            box-shadow: 0 6px 16px rgba(16, 185, 129, 0.3);
        }

        .nav-sidebar .nav-icon {
            font-size: 15px !important;
        }

        /* =========================================================
            CONTENT
        ========================================================= */
        .content-wrapper {
            background: linear-gradient(180deg, #f0fdf4 0%, #f4fbf7 100%);
        }

        .content-header {
            padding: 24px 24px 10px;
        }

        .content-header h1 {
            font-size: 24px;
            font-weight: 700;
            margin: 0;
            color: var(--green-darkest);
        }

        .breadcrumb {
            background: transparent;
            padding: 5px 0 0;
            margin: 0;
            font-size: 12px;
        }

        .breadcrumb-item a {
            color: var(--green-primary);
        }

        /* =========================================================
            WELCOME DASHBOARD
        ========================================================= */
        .dashboard-welcome {
            background: linear-gradient(135deg, #065f46 0%, #10b981 48%, #047857 100%);
            border-radius: 15px;
            padding: 25px 28px;
            color: #ffffff;
            margin-bottom: 22px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(16, 185, 129, 0.2);
        }

        .dashboard-welcome::before {
            content: "";
            position: absolute;
            width: 280px;
            height: 280px;
            border-radius: 50%;
            background: rgba(255,255,255,.07);
            right: -80px;
            top: -130px;
        }

        .dashboard-welcome::after {
            content: "";
            position: absolute;
            width: 170px;
            height: 170px;
            border-radius: 50%;
            background: rgba(255,255,255,.1);
            left: 35%;
            bottom: -120px;
        }

        .dashboard-welcome h3 {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 7px;
            position: relative;
            z-index: 2;
        }

        .dashboard-welcome p {
            margin: 0;
            color: rgba(255,255,255,.85);
            font-size: 13px;
            position: relative;
            z-index: 2;
        }

        .dashboard-date {
            margin-top: 13px;
            font-size: 12px;
            color: #d1fae5;
            position: relative;
            z-index: 2;
        }

        /* =========================================================
            STAT CARD
        ========================================================= */
        .stat-card {
            background: #ffffff;
            border-radius: 13px;
            border: 1px solid var(--border);
            padding: 20px;
            height: 100%;
            transition: all .2s ease;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 28px rgba(6, 78, 59, 0.08);
        }

        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .stat-icon {
            width: 45px;
            height: 45px;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .stat-icon.green {
            background: var(--green-light);
            color: var(--green-dark);
        }

        .stat-icon.blue {
            background: #e0f2fe;
            color: #0284c7;
        }

        .stat-icon.purple {
            background: #ede9fe;
            color: #7c3aed;
        }

        .stat-icon.cyan {
            background: #cffafe;
            color: var(--cyan);
        }

        .stat-icon.orange {
            background: #fef3c7;
            color: #d97706;
        }

        .stat-label {
            color: var(--text-muted);
            font-size: 12px;
            margin-top: 15px;
            margin-bottom: 5px;
        }

        .stat-value {
            color: var(--green-darkest);
            font-size: 25px;
            font-weight: 700;
        }

        .stat-description {
            font-size: 11px;
            color: #9ca3af;
            margin-top: 5px;
        }

        /* =========================================================
            PANEL
        ========================================================= */
        .dashboard-panel {
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 13px;
            box-shadow: 0 5px 20px rgba(6, 78, 59, 0.04);
            margin-bottom: 20px;
        }

        .dashboard-panel-header {
            padding: 17px 20px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .dashboard-panel-title {
            margin: 0;
            font-size: 14px;
            font-weight: 700;
            color: #1f2937;
        }

        .dashboard-panel-title i {
            color: var(--green-primary);
            margin-right: 7px;
        }

        .dashboard-panel-body {
            padding: 20px;
        }

        /* =========================================================
            SYSTEM STATUS
        ========================================================= */
        .system-status {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px;
            border-radius: 10px;
            background: var(--green-soft);
            border: 1px solid #a7f3d0;
            margin-bottom: 12px;
        }

        .status-icon {
            width: 38px;
            height: 38px;
            background: linear-gradient(135deg, #10b981, #059669);
            color: #ffffff;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .system-status strong {
            display: block;
            font-size: 13px;
        }

        .system-status small {
            color: var(--text-muted);
            font-size: 11px;
        }

        /* =========================================================
            QUICK ACTION
        ========================================================= */
        .quick-action {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px;
            border: 1px solid var(--border);
            border-radius: 9px;
            margin-bottom: 10px;
            color: #374151;
            transition: .2s;
        }

        .quick-action:hover {
            border-color: #a7f3d0;
            background: #f0fdf4;
            color: var(--green-primary);
            text-decoration: none;
            transform: translateX(2px);
        }

        .quick-action-icon {
            width: 38px;
            height: 38px;
            border-radius: 9px;
            background: var(--green-light);
            color: var(--green-dark);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .quick-action strong {
            display: block;
            font-size: 12px;
        }

        .quick-action small {
            color: #9ca3af;
            font-size: 10px;
        }

        /* =========================================================
            BUTTON THEME
        ========================================================= */
        .btn-pegawai {
            background: linear-gradient(135deg, #10b981, #059669);
            border: none;
            color: #ffffff;
            border-radius: 8px;
            font-weight: 600;
            transition: .2s ease;
        }

        .btn-pegawai:hover {
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 7px 18px rgba(16, 185, 129, 0.25);
        }

        /* =========================================================
            BADGE
        ========================================================= */
        .badge-pegawai {
            background: var(--green-light);
            color: var(--green-darkest);
            border-radius: 7px;
            padding: 6px 10px;
            font-size: 10px;
            font-weight: 700;
        }

        /* =========================================================
            FOOTER
        ========================================================= */
        .main-footer {
            background: #ffffff;
            border-top: 1px solid var(--border);
            color: #6b7280;
            font-size: 11px;
        }

        .main-footer strong {
            color: var(--green-primary);
        }

        /* =========================================================
            SCROLLBAR
        ========================================================= */
        .main-sidebar::-webkit-scrollbar {
            width: 5px;
        }

        .main-sidebar::-webkit-scrollbar-track {
            background: rgba(255,255,255,.03);
        }

        .main-sidebar::-webkit-scrollbar-thumb {
            background: rgba(16, 185, 129, 0.45);
            border-radius: 10px;
        }

        /* =========================================================
            RESPONSIVE
        ========================================================= */
        @media (max-width: 767px) {
            .content-header {
                padding: 20px 15px 8px;
            }
            .content {
                padding: 0 15px;
            }
            .dashboard-welcome {
                padding: 22px;
            }
            .stat-card {
                margin-bottom: 15px;
            }
        }
    </style>

    @stack('styles')
</head>

<body class="hold-transition sidebar-mini layout-fixed">

<div class="wrapper">

    {{-- =====================================================
         NAVBAR PEGAWAI
    ====================================================== --}}
    @include('layouts.pegawai.navbar')

    {{-- =====================================================
         SIDEBAR PEGAWAI
    ====================================================== --}}
    @include('layouts.pegawai.sidebar')

    {{-- =====================================================
         CONTENT
    ====================================================== --}}
    <div class="content-wrapper">
        @yield('content')
    </div>

    {{-- =====================================================
         FOOTER PEGAWAI
    ====================================================== --}}
    @include('layouts.pegawai.footer')

</div>

{{-- =========================================================
    JAVASCRIPT
========================================================= --}}
<script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('dist/js/adminlte.min.js') }}"></script>

@stack('scripts')

</body>
</html>