<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <meta name="csrf-token"
          content="{{ csrf_token() }}">

    <meta name="description"
          content="Dashboard Admin - Manajemen Antrian Truk Sawit">

    <title>
        @yield('title', 'Dashboard Admin')
    </title>

    {{-- Google Font --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    {{-- Font Awesome --}}
    <link rel="stylesheet"
          href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}">

    {{-- Bootstrap --}}
    <link rel="stylesheet"
          href="{{ asset('plugins/bootstrap/css/bootstrap.min.css') }}">

    {{-- AdminLTE --}}
    <link rel="stylesheet"
          href="{{ asset('dist/css/adminlte.min.css') }}">

    <style>

        :root {
            --green-dark: #14532d;
            --green: #198754;
            --green-light: #eaf7ef;
            --green-soft: #f3faf6;
            --text-dark: #1f2937;
            --text-muted: #6b7280;
            --border: #e5e7eb;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: "Inter", sans-serif;
            background: #f5f7f6;
            color: var(--text-dark);
        }

        /* =====================================================
           NAVBAR
        ===================================================== */

        .main-header {
            border-bottom: 1px solid var(--border);
            background: #ffffff;
        }

        .main-header .nav-link {
            color: #4b5563;
        }

        .main-header .nav-link:hover {
            color: var(--green);
        }

        .brand-mini {
            color: var(--green) !important;
            font-size: 19px;
        }

        .user-navbar {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .user-navbar-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: var(--green-light);
            color: var(--green);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
        }

        /* =====================================================
           SIDEBAR
        ===================================================== */

        .main-sidebar {
            background: linear-gradient(
                180deg,
                #123b27 0%,
                #14532d 55%,
                #0f3d25 100%
            );
        }

        .brand-link {
            height: 65px;
            display: flex;
            align-items: center;
            border-bottom: 1px solid rgba(255,255,255,.08) !important;
        }

        .brand-image-custom {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: #ffffff;
            color: var(--green);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-left: 12px;
            margin-right: 10px;
            font-size: 18px;
        }

        .brand-text {
            color: #ffffff !important;
            font-weight: 700 !important;
            font-size: 15px;
        }

        .sidebar {
            padding-top: 10px;
        }

        .user-panel {
            border-bottom: 1px solid rgba(255,255,255,.08) !important;
            border-top: none !important;
            padding: 12px 10px 16px !important;
        }

        .user-panel .info a {
            color: #ffffff !important;
            font-weight: 600;
        }

        .user-role {
            display: block;
            color: #a7d8bb;
            font-size: 11px;
            margin-top: 2px;
        }

        .nav-header {
            color: #8fc5a5 !important;
            font-size: 10px !important;
            font-weight: 700 !important;
            letter-spacing: 1px;
            text-transform: uppercase;
            padding-left: 16px !important;
        }

        .nav-sidebar .nav-link {
            color: #d7ebe0 !important;
            border-radius: 8px;
            margin: 3px 10px;
            transition: all .2s ease;
        }

        .nav-sidebar .nav-link:hover {
            background: rgba(255,255,255,.08);
            color: #ffffff !important;
        }

        .nav-sidebar .nav-link.active {
            background: #198754 !important;
            color: #ffffff !important;
            box-shadow: 0 5px 14px rgba(25,135,84,.25);
        }

        .nav-sidebar .nav-icon {
            font-size: 15px !important;
        }

        /* =====================================================
           CONTENT
        ===================================================== */

        .content-wrapper {
            background: #f5f7f6;
        }

        .content-header {
            padding: 24px 24px 10px;
        }

        .content-header h1 {
            font-size: 24px;
            font-weight: 700;
            margin: 0;
            color: #17201b;
        }

        .breadcrumb {
            background: transparent;
            padding: 5px 0 0;
            margin: 0;
            font-size: 12px;
        }

        .breadcrumb-item a {
            color: var(--green);
        }

        /* =====================================================
           DASHBOARD CARD
        ===================================================== */

        .dashboard-welcome {
            background: linear-gradient(
                135deg,
                #14532d,
                #198754
            );
            border-radius: 14px;
            padding: 25px 28px;
            color: #ffffff;
            margin-bottom: 22px;
            position: relative;
            overflow: hidden;
        }

        .dashboard-welcome::after {
            content: "";
            position: absolute;
            width: 230px;
            height: 230px;
            border-radius: 50%;
            background: rgba(255,255,255,.06);
            right: -60px;
            top: -100px;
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
            color: rgba(255,255,255,.78);
            font-size: 13px;
            position: relative;
            z-index: 2;
        }

        .dashboard-date {
            margin-top: 13px;
            font-size: 12px;
            color: #d7f4e2;
            position: relative;
            z-index: 2;
        }

        /* =====================================================
           STAT CARD
        ===================================================== */

        .stat-card {
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid var(--border);
            padding: 20px;
            height: 100%;
            transition: all .2s ease;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0,0,0,.06);
        }

        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .stat-icon {
            width: 45px;
            height: 45px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .stat-icon.green {
            background: #eaf7ef;
            color: #198754;
        }

        .stat-icon.blue {
            background: #eaf2ff;
            color: #2563eb;
        }

        .stat-icon.orange {
            background: #fff5e6;
            color: #d97706;
        }

        .stat-icon.red {
            background: #fff0f0;
            color: #dc2626;
        }

        .stat-label {
            color: var(--text-muted);
            font-size: 12px;
            margin-top: 15px;
            margin-bottom: 5px;
        }

        .stat-value {
            color: #17201b;
            font-size: 25px;
            font-weight: 700;
        }

        .stat-description {
            font-size: 11px;
            color: #9ca3af;
            margin-top: 5px;
        }

        /* =====================================================
           PANEL
        ===================================================== */

        .dashboard-panel {
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 12px;
            box-shadow: none;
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
            color: var(--green);
            margin-right: 7px;
        }

        .dashboard-panel-body {
            padding: 20px;
        }

        /* =====================================================
           SYSTEM STATUS
        ===================================================== */

        .system-status {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px;
            border-radius: 9px;
            background: var(--green-soft);
            border: 1px solid #d7efdf;
            margin-bottom: 12px;
        }

        .status-icon {
            width: 38px;
            height: 38px;
            background: #d9f3e2;
            color: var(--green);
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

        /* =====================================================
           QUICK ACTION
        ===================================================== */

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
            border-color: #b8dec6;
            background: #f7fcf9;
            color: var(--green);
        }

        .quick-action-icon {
            width: 38px;
            height: 38px;
            border-radius: 8px;
            background: var(--green-light);
            color: var(--green);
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

        /* =====================================================
           FOOTER
        ===================================================== */

        .main-footer {
            background: #ffffff;
            border-top: 1px solid var(--border);
            color: #6b7280;
            font-size: 11px;
        }

        .main-footer strong {
            color: var(--green);
        }

        /* =====================================================
           RESPONSIVE
        ===================================================== */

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

    {{-- NAVBAR --}}
    @include('layouts.admin.navbar')

    {{-- SIDEBAR --}}
    @include('layouts.admin.sidebar')

    {{-- CONTENT --}}
    <div class="content-wrapper">

        @yield('content')

    </div>

    {{-- FOOTER --}}
    @include('layouts.admin.footer')

</div>

{{-- jQuery --}}
<script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>

{{-- Bootstrap --}}
<script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

{{-- AdminLTE --}}
<script src="{{ asset('dist/js/adminlte.min.js') }}"></script>

@stack('scripts')

</body>
</html>
