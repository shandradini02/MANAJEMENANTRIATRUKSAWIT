<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Login | Manajemen Antrian Truk Sawit</title>

    <style>
        :root {
            --green-950: #052e16;
            --green-900: #064e3b;
            --green-800: #065f46;
            --green-700: #047857;
            --green-600: #059669;
            --green-500: #10b981;
            --green-400: #34d399;
            --green-100: #d1fae5;
            --green-50: #ecfdf5;

            --white: #ffffff;
            --slate-900: #0f172a;
            --slate-700: #334155;
            --slate-600: #475569;
            --slate-500: #64748b;
            --slate-400: #94a3b8;
            --slate-200: #e2e8f0;
            --slate-100: #f1f5f9;

            --danger: #dc2626;

            --shadow:
                0 25px 70px rgba(0, 0, 0, .25);

            --radius: 24px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            min-height: 100vh;
            font-family:
                Inter,
                ui-sans-serif,
                system-ui,
                -apple-system,
                BlinkMacSystemFont,
                "Segoe UI",
                sans-serif;

            color: var(--slate-900);

            background:
                radial-gradient(
                    circle at 10% 10%,
                    rgba(16, 185, 129, .25),
                    transparent 30%
                ),
                radial-gradient(
                    circle at 90% 90%,
                    rgba(52, 211, 153, .20),
                    transparent 30%
                ),
                linear-gradient(
                    135deg,
                    #022c22 0%,
                    #064e3b 50%,
                    #052e16 100%
                );

            display: flex;
            align-items: center;
            justify-content: center;

            padding: 30px 18px;

            overflow-x: hidden;
        }

        /* =========================
           BACKGROUND
        ========================= */

        .background {
            position: fixed;
            inset: 0;
            overflow: hidden;
            pointer-events: none;
            z-index: 0;
        }

        .circle {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, .035);
            border: 1px solid rgba(255, 255, 255, .05);
        }

        .circle-1 {
            width: 420px;
            height: 420px;
            top: -200px;
            left: -160px;
        }

        .circle-2 {
            width: 500px;
            height: 500px;
            right: -240px;
            bottom: -220px;
        }

        .circle-3 {
            width: 180px;
            height: 180px;
            top: 25%;
            right: 15%;
            background: rgba(52, 211, 153, .06);
        }

        /* =========================
           MAIN
        ========================= */

        .login-container {
            width: 100%;
            max-width: 1050px;

            display: grid;
            grid-template-columns: 1.05fr .95fr;

            background: rgba(255, 255, 255, .97);

            border-radius: var(--radius);

            overflow: hidden;

            box-shadow: var(--shadow);

            position: relative;
            z-index: 1;

            animation: containerShow .7s ease;
        }

        /* =========================
           LEFT SIDE
        ========================= */

        .brand-section {
            position: relative;

            padding: 55px;

            color: white;

            display: flex;
            flex-direction: column;
            justify-content: space-between;

            min-height: 650px;

            background:
                radial-gradient(
                    circle at 15% 15%,
                    rgba(52, 211, 153, .30),
                    transparent 30%
                ),
                linear-gradient(
                    145deg,
                    #064e3b,
                    #047857 55%,
                    #065f46
                );
        }

        .brand-top {
            position: relative;
            z-index: 2;
        }

        .brand-logo {
            width: 72px;
            height: 72px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 20px;

            background: rgba(255, 255, 255, .13);

            border: 1px solid rgba(255, 255, 255, .18);

            backdrop-filter: blur(10px);

            font-size: 34px;

            box-shadow:
                0 15px 35px rgba(0, 0, 0, .15);

            margin-bottom: 30px;
        }

        .brand-title {
            font-size: 38px;
            line-height: 1.15;
            font-weight: 800;
            letter-spacing: -.8px;

            max-width: 450px;

            margin-bottom: 18px;
        }

        .brand-description {
            max-width: 430px;

            font-size: 15px;
            line-height: 1.8;

            color: rgba(255, 255, 255, .78);
        }

        .features {
            margin-top: 35px;

            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .feature {
            display: flex;
            align-items: center;
            gap: 13px;

            color: rgba(255, 255, 255, .9);

            font-size: 14px;
        }

        .feature-icon {
            width: 34px;
            height: 34px;

            display: flex;
            align-items: center;
            justify-content: center;

            flex-shrink: 0;

            border-radius: 10px;

            background: rgba(255, 255, 255, .12);

            color: #a7f3d0;
        }

        .brand-footer {
            position: relative;
            z-index: 2;

            font-size: 12px;

            color: rgba(255, 255, 255, .55);
        }

        /* decorative */
        .brand-decoration {
            position: absolute;

            width: 300px;
            height: 300px;

            right: -120px;
            bottom: -120px;

            border-radius: 50%;

            border: 1px solid rgba(255, 255, 255, .08);
        }

        .brand-decoration::before {
            content: "";

            position: absolute;

            width: 220px;
            height: 220px;

            right: 40px;
            bottom: 40px;

            border-radius: 50%;

            border: 1px solid rgba(255, 255, 255, .08);
        }

        /* =========================
           RIGHT SIDE
        ========================= */

        .form-section {
            padding: 55px;

            display: flex;
            align-items: center;

            background: #ffffff;
        }

        .form-wrapper {
            width: 100%;
            max-width: 400px;
            margin: auto;
        }

        .form-header {
            margin-bottom: 32px;
        }

        .form-header h1 {
            color: var(--green-900);

            font-size: 30px;
            line-height: 1.2;

            font-weight: 800;

            margin-bottom: 9px;
        }

        .form-header p {
            color: var(--slate-500);

            font-size: 14px;
            line-height: 1.6;
        }

        /* =========================
           ALERT
        ========================= */

        .alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;

            padding: 13px 14px;

            margin-bottom: 20px;

            border-radius: 12px;

            font-size: 13px;
            line-height: 1.5;
        }

        .alert-danger {
            color: #991b1b;

            background: #fef2f2;

            border: 1px solid #fecaca;
        }

        .alert-success {
            color: #065f46;

            background: var(--green-50);

            border: 1px solid var(--green-100);
        }

        /* =========================
           FORM
        ========================= */

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;

            color: var(--slate-700);

            font-size: 13px;
            font-weight: 700;

            margin-bottom: 8px;
        }

        .input-container {
            position: relative;
        }

        .input-icon {
            position: absolute;

            left: 15px;
            top: 50%;

            transform: translateY(-50%);

            width: 20px;

            color: var(--slate-400);

            pointer-events: none;

            transition: .2s;
        }

        .form-input {
            width: 100%;
            height: 52px;

            border: 1.5px solid var(--slate-200);

            border-radius: 13px;

            background: #f8fafc;

            color: var(--slate-900);

            font-size: 14px;

            padding:
                0 48px
                0 45px;

            outline: none;

            transition:
                border-color .2s ease,
                box-shadow .2s ease,
                background .2s ease;
        }

        .form-input::placeholder {
            color: var(--slate-400);
        }

        .form-input:hover {
            border-color: #cbd5e1;
        }

        .form-input:focus {
            background: white;

            border-color: var(--green-500);

            box-shadow:
                0 0 0 4px rgba(16, 185, 129, .10);
        }

        .input-container:focus-within .input-icon {
            color: var(--green-600);
        }

        .password-toggle {
            position: absolute;

            right: 13px;
            top: 50%;

            transform: translateY(-50%);

            border: none;
            background: transparent;

            color: var(--slate-400);

            width: 32px;
            height: 32px;

            border-radius: 8px;

            cursor: pointer;

            transition: .2s;
        }

        .password-toggle:hover {
            color: var(--green-600);
            background: var(--green-50);
        }

        .field-error {
            margin-top: 7px;

            color: var(--danger);

            font-size: 12px;
        }

        .input-error {
            border-color: #ef4444 !important;

            background: #fffafa !important;
        }

        /* =========================
           OPTIONS
        ========================= */

        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;

            margin: 5px 0 25px;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 8px;

            color: var(--slate-500);

            font-size: 13px;

            cursor: pointer;
        }

        .remember input {
            width: 16px;
            height: 16px;

            accent-color: var(--green-600);

            cursor: pointer;
        }

        .forgot-link {
            color: var(--green-600);

            text-decoration: none;

            font-size: 13px;
            font-weight: 700;
        }

        .forgot-link:hover {
            color: var(--green-800);
            text-decoration: underline;
        }

        /* =========================
           BUTTON
        ========================= */

        .login-button {
            width: 100%;
            height: 53px;

            border: none;
            border-radius: 13px;

            color: white;

            background:
                linear-gradient(
                    135deg,
                    var(--green-500),
                    var(--green-700)
                );

            font-size: 14px;
            font-weight: 800;

            cursor: pointer;

            position: relative;
            overflow: hidden;

            box-shadow:
                0 10px 25px rgba(5, 150, 105, .25);

            transition:
                transform .2s ease,
                box-shadow .2s ease,
                opacity .2s ease;
        }

        .login-button::before {
            content: "";

            position: absolute;

            top: 0;
            left: -100%;

            width: 100%;
            height: 100%;

            background:
                linear-gradient(
                    90deg,
                    transparent,
                    rgba(255, 255, 255, .18),
                    transparent
                );

            transition: .5s;
        }

        .login-button:hover::before {
            left: 100%;
        }

        .login-button:hover {
            transform: translateY(-2px);

            box-shadow:
                0 15px 30px rgba(5, 150, 105, .32);
        }

        .login-button:active {
            transform: translateY(0);
        }

        .login-button:disabled {
            cursor: wait;
            opacity: .75;
        }

        .button-content {
            display: flex;

            align-items: center;
            justify-content: center;

            gap: 9px;
        }

        .spinner {
            display: none;

            width: 18px;
            height: 18px;

            border-radius: 50%;

            border:
                2px solid rgba(255, 255, 255, .35);

            border-top-color: white;

            animation: spin .7s linear infinite;
        }

        .login-button.loading .spinner {
            display: block;
        }

        .login-button.loading .button-text {
            display: none;
        }

        /* =========================
           SECURITY
        ========================= */

        .security-info {
            display: flex;

            align-items: center;
            justify-content: center;

            gap: 7px;

            margin-top: 22px;

            color: var(--slate-400);

            font-size: 11px;
        }

        .security-dot {
            width: 7px;
            height: 7px;

            border-radius: 50%;

            background: var(--green-500);

            box-shadow:
                0 0 0 4px rgba(16, 185, 129, .10);
        }

        .copyright {
            text-align: center;

            color: var(--slate-400);

            font-size: 11px;

            margin-top: 15px;
        }

        /* =========================
           ANIMATION
        ========================= */

        @keyframes containerShow {
            from {
                opacity: 0;
                transform: translateY(25px) scale(.98);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 850px) {
            .login-container {
                max-width: 520px;

                grid-template-columns: 1fr;
            }

            .brand-section {
                min-height: auto;

                padding: 40px;
            }

            .brand-title {
                font-size: 31px;
            }

            .brand-footer {
                margin-top: 35px;
            }

            .form-section {
                padding: 40px;
            }
        }

        @media (max-width: 520px) {
            body {
                padding: 15px;
            }

            .login-container {
                border-radius: 20px;
            }

            .brand-section {
                padding: 30px 25px;
            }

            .brand-logo {
                width: 60px;
                height: 60px;

                font-size: 28px;

                margin-bottom: 22px;
            }

            .brand-title {
                font-size: 27px;
            }

            .brand-description {
                font-size: 13px;
            }

            .features {
                display: none;
            }

            .form-section {
                padding: 32px 25px;
            }

            .form-header h1 {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

    <div class="background">
        <div class="circle circle-1"></div>
        <div class="circle circle-2"></div>
        <div class="circle circle-3"></div>
    </div>

    <main class="login-container">

        {{-- =========================
             LEFT / BRAND
        ========================== --}}
        <section class="brand-section">

            <div class="brand-top">

                <div class="brand-logo">
                    🚛
                </div>

                <h2 class="brand-title">
                    Manajemen Antrian
                    Truk Sawit
                </h2>

                <p class="brand-description">
                    Sistem informasi untuk mengelola antrian,
                    sopir, truk, penimbangan, proses bongkar,
                    lokasi dan laporan secara terintegrasi.
                </p>

                <div class="features">

                    <div class="feature">
                        <span class="feature-icon">✓</span>
                        <span>Manajemen antrian truk</span>
                    </div>

                    <div class="feature">
                        <span class="feature-icon">⚖</span>
                        <span>Pencatatan proses timbangan</span>
                    </div>

                    <div class="feature">
                        <span class="feature-icon">▣</span>
                        <span>Monitoring proses bongkar</span>
                    </div>

                    <div class="feature">
                        <span class="feature-icon">▤</span>
                        <span>Laporan operasional</span>
                    </div>

                </div>

            </div>

            <div class="brand-footer">
                Sistem Manajemen Antrian Truk Sawit
                &copy; {{ date('Y') }}
            </div>

            <div class="brand-decoration"></div>

        </section>


        {{-- =========================
             RIGHT / LOGIN
        ========================== --}}
        <section class="form-section">

            <div class="form-wrapper">

                <div class="form-header">

                    <h1>Selamat Datang 👋</h1>

                    <p>
                        Masuk menggunakan akun Anda untuk
                        mengakses sistem.
                    </p>

                </div>


                {{-- SESSION SUCCESS --}}
                @if (session('success'))
                    <div class="alert alert-success">
                        <span>✓</span>

                        <span>
                            {{ session('success') }}
                        </span>
                    </div>
                @endif


                {{-- LOGIN ERROR --}}
                @if (session('error'))
                    <div class="alert alert-danger">
                        <span>⚠</span>

                        <span>
                            {{ session('error') }}
                        </span>
                    </div>
                @endif


                {{-- VALIDATION ERROR --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <span>⚠</span>

                        <div>
                            <strong>Login gagal.</strong>

                            <div>
                                {{ $errors->first() }}
                            </div>
                        </div>
                    </div>
                @endif


                <form
                    action="{{ route('login') }}"
                    method="POST"
                    id="loginForm"
                    autocomplete="on"
                >

                    @csrf


                    {{-- EMAIL --}}
                    <div class="form-group">

                        <label
                            class="form-label"
                            for="email"
                        >
                            Email
                        </label>

                        <div class="input-container">

                            <span class="input-icon">
                                <svg
                                    width="19"
                                    height="19"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                >
                                    <rect
                                        x="3"
                                        y="5"
                                        width="18"
                                        height="14"
                                        rx="2"
                                    />

                                    <path
                                        d="m3 7 9 6 9-6"
                                    />
                                </svg>
                            </span>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                class="form-input @error('email') input-error @enderror"
                                placeholder="Masukkan email Anda"
                                autocomplete="email"
                                required
                                autofocus
                            />

                        </div>

                        @error('email')
                            <div class="field-error">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    {{-- PASSWORD --}}
                    <div class="form-group">

                        <label
                            class="form-label"
                            for="password"
                        >
                            Password
                        </label>

                        <div class="input-container">

                            <span class="input-icon">

                                <svg
                                    width="19"
                                    height="19"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                >
                                    <rect
                                        x="4"
                                        y="10"
                                        width="16"
                                        height="11"
                                        rx="2"
                                    />

                                    <path
                                        d="M8 10V7a4 4 0 0 1 8 0v3"
                                    />

                                </svg>

                            </span>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-input @error('password') input-error @enderror"
                                placeholder="Masukkan password"
                                autocomplete="current-password"
                                required
                            />

                            <button
                                type="button"
                                class="password-toggle"
                                id="togglePassword"
                                aria-label="Tampilkan password"
                            >
                                <svg
                                    id="eyeOpen"
                                    width="18"
                                    height="18"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                >
                                    <path
                                        d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"
                                    />

                                    <circle
                                        cx="12"
                                        cy="12"
                                        r="3"
                                    />
                                </svg>

                                <svg
                                    id="eyeClosed"
                                    width="18"
                                    height="18"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    style="display:none;"
                                >
                                    <path
                                        d="m3 3 18 18"
                                    />

                                    <path
                                        d="M10.6 10.6a2 2 0 0 0 2.8 2.8"
                                    />

                                    <path
                                        d="M9.9 5.1A9.5 9.5 0 0 1 12 5c6.5 0 10 7 10 7a17.4 17.4 0 0 1-3.1 4.1"
                                    />

                                    <path
                                        d="M6.6 6.6C3.8 8.4 2 12 2 12s3.5 7 10 7c1.3 0 2.5-.3 3.6-.8"
                                    />

                                </svg>

                            </button>

                        </div>

                        @error('password')
                            <div class="field-error">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    {{-- OPTIONS --}}
                    <div class="form-options">

                        <label class="remember">

                            <input
                                type="checkbox"
                                name="remember"
                                value="1"
                            >

                            <span>
                                Ingat saya
                            </span>

                        </label>

                        <a
                            href="#"
                            class="forgot-link"
                            onclick="return false;"
                        >
                            Lupa password?
                        </a>

                    </div>


                    {{-- LOGIN BUTTON --}}
                    <button
                        type="submit"
                        class="login-button"
                        id="loginButton"
                    >

                        <span class="button-content">

                            <span class="button-text">
                                Masuk ke Sistem
                            </span>

                            <span class="spinner"></span>

                        </span>

                    </button>

                </form>


                <div class="security-info">

                    <span class="security-dot"></span>

                    <span>
                        Koneksi login dilindungi sistem keamanan
                    </span>

                </div>

                <div class="copyright">
                    &copy; {{ date('Y') }}
                    Manajemen Antrian Truk Sawit
                </div>

            </div>

        </section>

    </main>


    <script>
        document.addEventListener("DOMContentLoaded", function () {

            const form =
                document.getElementById("loginForm");

            const password =
                document.getElementById("password");

            const toggle =
                document.getElementById("togglePassword");

            const eyeOpen =
                document.getElementById("eyeOpen");

            const eyeClosed =
                document.getElementById("eyeClosed");

            const button =
                document.getElementById("loginButton");


            /*
            |--------------------------------------------------------------------------
            | SHOW / HIDE PASSWORD
            |--------------------------------------------------------------------------
            */

            toggle.addEventListener("click", function () {

                const isPassword =
                    password.type === "password";

                password.type =
                    isPassword ? "text" : "password";

                eyeOpen.style.display =
                    isPassword ? "none" : "block";

                eyeClosed.style.display =
                    isPassword ? "block" : "none";

                toggle.setAttribute(
                    "aria-label",
                    isPassword
                        ? "Sembunyikan password"
                        : "Tampilkan password"
                );

            });


            /*
            |--------------------------------------------------------------------------
            | LOGIN LOADING
            |--------------------------------------------------------------------------
            */

            form.addEventListener("submit", function () {

                if (!form.checkValidity()) {
                    return;
                }

                button.disabled = true;

                button.classList.add("loading");

            });


            /*
            |--------------------------------------------------------------------------
            | REMOVE ERROR WHEN USER TYPES
            |--------------------------------------------------------------------------
            */

            document
                .querySelectorAll(".form-input")
                .forEach(function (input) {

                    input.addEventListener(
                        "input",
                        function () {

                            this.classList.remove(
                                "input-error"
                            );

                        }
                    );

                });

        });
    </script>

</body>
</html>


