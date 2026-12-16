<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token"
          content="{{ csrf_token() }}">

    <meta name="description"
          content="Sistem Manajemen Antrian Truk Sawit">

    <meta name="author"
          content="Manajemen Antrian Truk Sawit">

    <title>
        @yield('title', 'Manajemen Antrian Truk Sawit')
    </title>

    {{-- AdminLTE --}}
    <link rel="stylesheet"
          href="{{ asset('dist/css/adminlte.min.css') }}">

    {{-- Font Awesome --}}
    <link rel="stylesheet"
          href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}">

    {{-- Bootstrap --}}
    <link rel="stylesheet"
          href="{{ asset('plugins/bootstrap/css/bootstrap.min.css') }}">

    {{-- Style landing menggunakan style di layout --}}
    <style>

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            font-family: "Source Sans Pro", Arial, sans-serif;
            background: #f4f6f9;
            color: #343a40;
        }

        a {
            text-decoration: none;
        }

        /* =========================================================
           NAVBAR
        ========================================================= */

        .landing-navbar {
            background: #14532d;
            min-height: 72px;
            box-shadow: 0 2px 10px rgba(0,0,0,.10);
            position: sticky;
            top: 0;
            z-index: 1030;
        }

        .landing-brand {
            display: flex;
            align-items: center;
            color: #fff !important;
            font-weight: 700;
        }

        .landing-brand-icon {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            background: #fff;
            color: #198754;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 10px;
            font-size: 20px;
        }

        .landing-brand-text {
            line-height: 1.1;
        }

        .landing-brand-text strong {
            display: block;
            font-size: 17px;
        }

        .landing-brand-text small {
            display: block;
            font-size: 11px;
            opacity: .85;
            letter-spacing: .5px;
        }

        .landing-navbar .nav-link {
            color: rgba(255,255,255,.85) !important;
            padding: 25px 15px !important;
            font-weight: 500;
            transition: .2s;
        }

        .landing-navbar .nav-link:hover,
        .landing-navbar .nav-link.active {
            color: #fff !important;
            background: rgba(255,255,255,.08);
        }

        .btn-login {
            border: 1px solid rgba(255,255,255,.7);
            color: #fff !important;
            border-radius: 7px;
            padding: 8px 18px;
            font-weight: 600;
        }

        .btn-login:hover {
            background: #fff;
            color: #14532d !important;
        }

        /* =========================================================
           HERO
        ========================================================= */

        .hero-section {
            background:
                linear-gradient(
                    135deg,
                    #0f5132 0%,
                    #198754 55%,
                    #20a060 100%
                );
            color: #fff;
            min-height: 650px;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: "";
            position: absolute;
            width: 500px;
            height: 500px;
            border-radius: 50%;
            background: rgba(255,255,255,.06);
            top: -180px;
            right: -100px;
        }

        .hero-section::after {
            content: "";
            position: absolute;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: rgba(255,255,255,.04);
            bottom: -150px;
            left: -80px;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            background: rgba(255,255,255,.12);
            border: 1px solid rgba(255,255,255,.2);
            padding: 8px 15px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: .5px;
            margin-bottom: 20px;
        }

        .hero-badge i {
            margin-right: 8px;
            color: #d1fae5;
        }

        .hero-title {
            font-size: 52px;
            font-weight: 700;
            line-height: 1.08;
            margin-bottom: 22px;
        }

        .hero-title span {
            color: #d1fae5;
        }

        .hero-description {
            font-size: 18px;
            line-height: 1.7;
            max-width: 650px;
            color: rgba(255,255,255,.88);
            margin-bottom: 30px;
        }

        .btn-hero-primary {
            background: #fff;
            color: #198754 !important;
            border: none;
            padding: 12px 22px;
            border-radius: 7px;
            font-weight: 600;
            margin-right: 8px;
        }

        .btn-hero-primary:hover {
            background: #f1f1f1;
        }

        .btn-hero-outline {
            color: #fff !important;
            border: 1px solid rgba(255,255,255,.6);
            padding: 11px 22px;
            border-radius: 7px;
            font-weight: 600;
        }

        .btn-hero-outline:hover {
            background: rgba(255,255,255,.1);
        }

        .hero-statistics {
            display: flex;
            gap: 30px;
            margin-top: 45px;
        }

        .hero-stat {
            display: flex;
            align-items: center;
        }

        .hero-stat-icon {
            width: 42px;
            height: 42px;
            border-radius: 8px;
            background: rgba(255,255,255,.12);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 10px;
        }

        .hero-stat strong {
            display: block;
            font-size: 14px;
        }

        .hero-stat small {
            color: rgba(255,255,255,.7);
        }

        /* =========================================================
           DASHBOARD PREVIEW
        ========================================================= */

        .dashboard-preview {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 25px 60px rgba(0,0,0,.20);
            overflow: hidden;
            color: #343a40;
            position: relative;
            z-index: 2;
        }

        .preview-header {
            background: #f8f9fa;
            padding: 17px 20px;
            border-bottom: 1px solid #e9ecef;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .preview-header strong {
            display: block;
            font-size: 15px;
        }

        .preview-header small {
            color: #6c757d;
        }

        .preview-online {
            color: #198754;
            font-size: 12px;
            font-weight: 600;
        }

        .preview-body {
            padding: 22px;
        }

        .queue-box {
            background: #eaf7ef;
            border: 1px solid #d4edda;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            margin-bottom: 20px;
        }

        .queue-box small {
            color: #6c757d;
            display: block;
            margin-bottom: 4px;
        }

        .queue-box strong {
            color: #198754;
            font-size: 38px;
        }

        .preview-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 20px;
        }

        .preview-info-box {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 13px;
        }

        .preview-info-box small {
            display: block;
            color: #6c757d;
            margin-bottom: 3px;
        }

        .preview-info-box strong {
            font-size: 14px;
        }

        .status-menunggu {
            color: #e0a800;
        }

        .preview-progress {
            margin-bottom: 20px;
        }

        .preview-progress-title {
            display: flex;
            justify-content: space-between;
            margin-bottom: 7px;
            font-size: 13px;
        }

        .preview-flow {
            display: flex;
            justify-content: space-between;
            border-top: 1px solid #eee;
            padding-top: 18px;
        }

        .flow-item {
            text-align: center;
            color: #adb5bd;
            font-size: 11px;
        }

        .flow-item i {
            display: block;
            font-size: 18px;
            margin-bottom: 5px;
        }

        .flow-item.active {
            color: #198754;
        }

        /* =========================================================
           SECTION
        ========================================================= */

        .section-space {
            padding: 85px 0;
        }

        .section-label {
            color: #198754;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1.2px;
            margin-bottom: 10px;
        }

        .section-title {
            font-size: 36px;
            font-weight: 700;
            color: #212529;
            margin-bottom: 18px;
        }

        .section-title span {
            color: #198754;
        }

        .section-text {
            color: #6c757d;
            line-height: 1.8;
            font-size: 16px;
        }

        /* =========================================================
           PROCESS
        ========================================================= */

        .process-card {
            background: #fff;
            border-radius: 12px;
            padding: 28px;
            box-shadow: 0 8px 30px rgba(0,0,0,.07);
            border: 1px solid #e9ecef;
        }

        .process-header {
            display: flex;
            align-items: center;
            margin-bottom: 25px;
        }

        .process-icon {
            width: 48px;
            height: 48px;
            background: #eaf7ef;
            color: #198754;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
            margin-right: 13px;
        }

        .process-header h5 {
            margin: 0;
            font-weight: 700;
        }

        .process-header small {
            color: #6c757d;
        }

        .process-step {
            display: flex;
            padding: 14px 0;
            border-top: 1px solid #eee;
        }

        .process-number {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #198754;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 700;
            margin-right: 13px;
            flex-shrink: 0;
        }

        .process-step h6 {
            margin: 0 0 3px;
            font-weight: 700;
        }

        .process-step p {
            margin: 0;
            color: #6c757d;
            font-size: 13px;
        }

        /* =========================================================
           FEATURES
        ========================================================= */

        .features-section {
            background: #f8f9fa;
        }

        .feature-card {
            background: #fff;
            border: 1px solid #e9ecef;
            border-radius: 10px;
            padding: 27px;
            height: 100%;
            transition: .25s;
        }

        .feature-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 30px rgba(0,0,0,.08);
            border-color: #cce5d5;
        }

        .feature-icon {
            width: 48px;
            height: 48px;
            border-radius: 9px;
            background: #eaf7ef;
            color: #198754;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            margin-bottom: 18px;
        }

        .feature-card h5 {
            font-weight: 700;
            margin-bottom: 9px;
        }

        .feature-card p {
            color: #6c757d;
            line-height: 1.7;
            margin-bottom: 15px;
        }

        .feature-card a {
            color: #198754;
            font-size: 13px;
            font-weight: 600;
        }

        /* =========================================================
           CTA
        ========================================================= */

        .cta-section {
            padding: 65px 0;
        }

        .cta-box {
            background: #14532d;
            border-radius: 12px;
            padding: 45px;
            color: #fff;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .cta-box small {
            color: #b7e4c7;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .cta-box h2 {
            font-weight: 700;
            margin: 8px 0;
        }

        .cta-box p {
            color: rgba(255,255,255,.75);
            margin: 0;
        }

        .btn-cta {
            background: #fff;
            color: #198754 !important;
            padding: 12px 22px;
            border-radius: 7px;
            font-weight: 600;
            white-space: nowrap;
        }

        /* =========================================================
           PAGE HEADER
        ========================================================= */

        .page-header {
            background: linear-gradient(135deg, #14532d, #198754);
            color: #fff;
            padding: 75px 0;
        }

        .page-header h1 {
            font-size: 40px;
            font-weight: 700;
            margin: 8px 0 12px;
        }

        .page-header p {
            margin: 0;
            color: rgba(255,255,255,.8);
            max-width: 700px;
            font-size: 16px;
        }

        .page-header small {
            font-weight: 700;
            letter-spacing: 1px;
            color: #d1fae5;
        }

        /* =========================================================
           ABOUT
        ========================================================= */

        .about-card {
            background: #fff;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 8px 30px rgba(0,0,0,.07);
            border: 1px solid #e9ecef;
        }

        .about-icon {
            width: 58px;
            height: 58px;
            border-radius: 10px;
            background: #eaf7ef;
            color: #198754;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
            margin-bottom: 18px;
        }

        .about-card h4 {
            font-weight: 700;
        }

        .about-card p {
            color: #6c757d;
            line-height: 1.8;
        }

        .about-feature {
            background: #fff;
            padding: 28px;
            border: 1px solid #e9ecef;
            border-radius: 10px;
            height: 100%;
        }

        .about-feature > i {
            color: #198754;
            font-size: 25px;
            margin-bottom: 15px;
        }

        .about-feature h5 {
            font-weight: 700;
        }

        .about-feature p {
            color: #6c757d;
            margin: 0;
        }

        /* =========================================================
           CONTACT
        ========================================================= */

        .contact-section {
            padding: 80px 0;
        }

        .contact-item {
            display: flex;
            margin-bottom: 22px;
        }

        .contact-icon {
            width: 44px;
            height: 44px;
            border-radius: 8px;
            background: #eaf7ef;
            color: #198754;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 13px;
            flex-shrink: 0;
        }

        .contact-item small {
            color: #6c757d;
            display: block;
        }

        .contact-item strong {
            display: block;
        }

        .contact-card {
            background: #fff;
            border-radius: 12px;
            border: 1px solid #e9ecef;
            padding: 30px;
            box-shadow: 0 8px 30px rgba(0,0,0,.06);
        }

        .contact-card h4 {
            font-weight: 700;
        }

        .contact-card > p {
            color: #6c757d;
        }

        .contact-card label {
            font-weight: 600;
            font-size: 14px;
            margin-bottom: 6px;
        }

        .contact-card .form-control {
            border-radius: 6px;
            min-height: 43px;
        }

        /* =========================================================
           FOOTER
        ========================================================= */

        .landing-footer {
            background: #10251b;
            color: #fff;
            padding: 55px 0 20px;
        }

        .footer-brand {
            display: flex;
            gap: 13px;
        }

        .footer-logo {
            width: 44px;
            height: 44px;
            border-radius: 8px;
            background: #198754;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .footer-brand h5 {
            margin: 0 0 8px;
            font-weight: 700;
        }

        .footer-brand p {
            color: #aebdb4;
            line-height: 1.7;
            margin: 0;
        }

        .footer-heading {
            font-weight: 700;
            margin-bottom: 15px;
        }

        .footer-menu {
            padding: 0;
            margin: 0;
            list-style: none;
        }

        .footer-menu li {
            margin-bottom: 8px;
        }

        .footer-menu a {
            color: #aebdb4;
        }

        .footer-menu a:hover {
            color: #fff;
        }

        .footer-info div {
            display: flex;
            gap: 10px;
            color: #aebdb4;
            margin-bottom: 10px;
        }

        .footer-info i {
            color: #54c88a;
        }

        .footer-line {
            border-color: rgba(255,255,255,.1);
            margin: 35px 0 18px;
        }

        .footer-bottom {
            display: flex;
            justify-content: space-between;
            color: #84958b;
            font-size: 13px;
        }

        /* =========================================================
           RESPONSIVE
        ========================================================= */

        @media (max-width: 991px) {

            .landing-navbar .nav-link {
                padding: 10px 0 !important;
            }

            .hero-section {
                padding: 80px 0;
            }

            .hero-title {
                font-size: 42px;
            }

            .hero-statistics {
                flex-wrap: wrap;
            }

            .cta-box {
                display: block;
            }

            .btn-cta {
                display: inline-block;
                margin-top: 25px;
            }
        }

        @media (max-width: 767px) {

            .hero-title {
                font-size: 34px;
            }

            .hero-description {
                font-size: 16px;
            }

            .hero-statistics {
                gap: 18px;
            }

            .section-space {
                padding: 60px 0;
            }

            .section-title {
                font-size: 30px;
            }

            .page-header h1 {
                font-size: 32px;
            }

            .cta-box {
                padding: 30px;
            }

            .cta-box h2 {
                font-size: 25px;
            }

            .footer-bottom {
                display: block;
            }

            .footer-bottom span {
                display: block;
                margin-bottom: 5px;
            }
        }

    </style>

    @stack('styles')
</head>

<body>

    @include('layouts.landing.navbar')

    <main>
        @yield('content')
    </main>

    @include('layouts.landing.footer')


    {{-- jQuery --}}
    <script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>

    {{-- Bootstrap --}}
    <script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    {{-- AdminLTE --}}
    <script src="{{ asset('dist/js/adminlte.min.js') }}"></script>

    @stack('scripts')

</body>

</html>