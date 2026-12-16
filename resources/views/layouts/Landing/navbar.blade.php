<nav class="navbar navbar-expand-lg navbar-dark landing-navbar">

    <div class="container">

        {{-- LOGO --}}
        <a class="navbar-brand"
           href="{{ route('landing.home') }}">

            <div class="brand-wrapper">

                <div class="brand-logo">
                    <i class="bi bi-truck"></i>
                </div>

                <div class="brand-information">

                    <span class="brand-name">
                        MANAJEMEN ANTRIAN
                    </span>

                    <small>
                        TRUK SAWIT
                    </small>

                </div>

            </div>

        </a>


        {{-- MOBILE BUTTON --}}
        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#landingNavbar"
            aria-controls="landingNavbar"
            aria-expanded="false"
            aria-label="Toggle navigation">

            <span class="navbar-toggler-icon"></span>

        </button>


        {{-- MENU --}}
        <div
            class="collapse navbar-collapse"
            id="landingNavbar">

            <ul class="navbar-nav ms-auto align-items-lg-center">


                {{-- BERANDA --}}
                <li class="nav-item">

                    <a
                        href="{{ route('landing.home') }}"
                        class="nav-link {{ request()->routeIs('landing.home') ? 'active' : '' }}">

                        Beranda

                    </a>

                </li>


                {{-- TENTANG --}}
                <li class="nav-item">

                    <a
                        href="{{ route('landing.tentang') }}"
                        class="nav-link {{ request()->routeIs('landing.tentang') ? 'active' : '' }}">

                        Tentang

                    </a>

                </li>


                {{-- LAYANAN --}}
                <li class="nav-item">

                    <a
                        href="{{ route('landing.layanan') }}"
                        class="nav-link {{ request()->routeIs('landing.layanan') ? 'active' : '' }}">

                        Layanan

                    </a>

                </li>


                {{-- KONTAK --}}
                <li class="nav-item">

                    <a
                        href="{{ route('landing.kontak') }}"
                        class="nav-link {{ request()->routeIs('landing.kontak') ? 'active' : '' }}">

                        Kontak

                    </a>

                </li>


                {{-- LOGIN --}}
                <li class="nav-item ms-lg-3 mt-3 mt-lg-0">

                    @guest

                        <a
                            href="{{ route('login') }}"
                            class="btn btn-login">

                            <i class="bi bi-box-arrow-in-right"></i>

                            Login

                        </a>

                    @else

                        @if(auth()->user()->role === 'admin')

                            <a
                                href="{{ route('admin.dashboard') }}"
                                class="btn btn-login">

                                <i class="bi bi-speedometer2"></i>

                                Dashboard

                            </a>

                        @elseif(auth()->user()->role === 'pegawai')

                            <a
                                href="{{ route('pegawai.dashboard') }}"
                                class="btn btn-login">

                                <i class="bi bi-speedometer2"></i>

                                Dashboard

                            </a>

                        @endif

                    @endguest

                </li>

            </ul>

        </div>

    </div>

</nav>