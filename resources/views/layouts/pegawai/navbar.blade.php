<nav class="main-header navbar navbar-expand navbar-light pegawai-navbar">

    {{-- LEFT --}}
    <ul class="navbar-nav">

        <li class="nav-item">

            <a class="nav-link"
               data-widget="pushmenu"
               href="#"
               role="button">

                <i class="fas fa-bars"></i>

            </a>

        </li>

        <li class="nav-item d-none d-md-inline-block">

            <a href="{{ route('pegawai.dashboard') }}"
               class="nav-link font-weight-bold">

                Dashboard Pegawai

            </a>

        </li>

    </ul>


    {{-- RIGHT --}}
    <ul class="navbar-nav ml-auto">

        {{-- Website --}}
        <li class="nav-item d-none d-md-block">

            <a href="{{ route('landing.home') }}"
               class="nav-link">

                <i class="fas fa-globe mr-1"></i>
                Website

            </a>

        </li>


        {{-- USER --}}
        <li class="nav-item dropdown">

            <a class="nav-link"
               data-toggle="dropdown"
               href="#">

                <span class="pegawai-avatar mr-2">

                    {{ strtoupper(substr(Auth::user()->name ?? 'P', 0, 1)) }}

                </span>

                <span class="d-none d-md-inline">

                    {{ Auth::user()->name ?? 'Pegawai' }}

                </span>

                <i class="fas fa-chevron-down ml-1"
                   style="font-size: 10px;"></i>

            </a>


            <div class="dropdown-menu dropdown-menu-right shadow border-0">

                <div class="dropdown-header">

                    <strong>
                        {{ Auth::user()->name ?? 'Pegawai' }}
                    </strong>

                    <br>

                    <small class="text-muted">
                        Pegawai
                    </small>

                </div>

                <div class="dropdown-divider"></div>


                {{-- Logout --}}
                <form action="{{ route('logout') }}"
                      method="POST">

                    @csrf

                    <button type="submit"
                            class="dropdown-item text-danger">

                        <i class="fas fa-sign-out-alt mr-2"></i>

                        Keluar

                    </button>

                </form>

            </div>

        </li>

    </ul>

</nav>