<aside class="main-sidebar sidebar-dark-success elevation-4 pegawai-sidebar">

    {{-- BRAND --}}
    <a href="{{ route('pegawai.dashboard') }}"
       class="brand-link text-decoration-none">

        <div class="d-flex align-items-center px-2">

            <div
                style="
                    width:42px;
                    height:42px;
                    border-radius:12px;
                    background:linear-gradient(135deg,#059669,#10b981);
                    display:flex;
                    align-items:center;
                    justify-content:center;
                    margin-right:10px;
                "
            >
                <i class="fas fa-truck text-white"></i>
            </div>

            <div>

                <span class="brand-text font-weight-bold text-white">
                    MANAJEMEN ANTRIAN
                </span>

                <small
                    class="d-block"
                    style="
                        color:#94a3b8;
                        font-size:10px;
                        letter-spacing:1px;
                    "
                >
                    TRUK SAWIT
                </small>

            </div>

        </div>

    </a>


    {{-- SIDEBAR --}}
    <div class="sidebar">

        {{-- USER --}}
        <div class="user-panel mt-3 pb-3 mb-2 d-flex">

            <div class="image">

                <div class="pegawai-avatar" style="background-color: #059669; color: white; display: flex; align-items: center; justify-content: center; font-weight: bold; border-radius: 50%; width: 33px; height: 33px;">

                    {{ strtoupper(substr(Auth::user()->name ?? 'P', 0, 1)) }}

                </div>

            </div>

            <div class="info">

                <a href="#"
                   class="d-block text-white text-decoration-none">

                    {{ Auth::user()->name ?? 'Pegawai' }}

                </a>

                <small class="text-muted">

                    <i class="fas fa-circle text-success"
                       style="font-size:7px;"></i>

                    Pegawai

                </small>

            </div>

        </div>


        {{-- MENU --}}
        <nav class="mt-2">

            <ul class="nav nav-pills nav-sidebar flex-column"
                data-widget="treeview"
                role="menu"
                data-accordion="false">


                {{-- DASHBOARD --}}
                <li class="nav-item">

                    <a href="{{ route('pegawai.dashboard') }}"
                       class="nav-link {{ request()->routeIs('pegawai.dashboard') ? 'active bg-success' : '' }}">

                        <i class="nav-icon fas fa-tachometer-alt"></i>

                        <p>
                            Dashboard
                        </p>

                    </a>

                </li>


                {{-- OPERASIONAL --}}
                <li class="sidebar-section text-success font-weight-bold px-3 pt-2 pb-1" style="font-size: 11px; text-transform: uppercase; letter-spacing: .5px;">
                    Operasional
                </li>

                {{-- TRUK --}}
                <li class="nav-item">

                    <a href="{{ route('pegawai.truk.index') }}"
                       class="nav-link {{ request()->routeIs('pegawai.truk.*') ? 'active bg-success' : '' }}">

                        <i class="nav-icon fas fa-truck"></i>

                        <p>
                            Data Truk
                        </p>

                    </a>

                </li>

                <li class="nav-item">
                    <a href="{{ route('pegawai.antrian.index') }}"
                       class="nav-link {{ request()->routeIs('pegawai.antrian.*') ? 'active bg-success' : '' }}">
                        <i class="nav-icon fas fa-list-ol"></i>
                        <p>Antrian Truk</p>
                    </a>
                </li>

                {{-- TIMBANGAN --}}
                <li class="nav-item">

                    <a href="{{ route('pegawai.timbangan.index') }}"
                       class="nav-link {{ request()->routeIs('pegawai.timbangan.*') ? 'active bg-success' : '' }}">

                        <i class="nav-icon fas fa-weight-hanging"></i>

                        <p>
                            Timbangan
                        </p>

                    </a>

                </li>

                <li class="nav-item">

                    <a href="{{ route('pegawai.bongkar.index') }}"
                       class="nav-link {{ request()->routeIs('pegawai.bongkar.*') ? 'active bg-success' : '' }}"
                    >

                        <i class="nav-icon fas fa-truck-loading"></i>

                        <p>
                            Bongkar
                        </p>

                    </a>

                </li>


                {{-- LAPORAN --}}
                <li class="sidebar-section text-success font-weight-bold px-3 pt-2 pb-1" style="font-size: 11px; text-transform: uppercase; letter-spacing: .5px;">
                    Laporan
                </li>

                <li class="nav-item">

                    <a href="{{ route('pegawai.laporan.index') }}"
                       class="nav-link {{ request()->routeIs('pegawai.laporan.*') ? 'active bg-success' : '' }}">

                        <i class="nav-icon fas fa-chart-bar"></i>

                        <p>
                            Laporan
                        </p>

                    </a>

                </li>


                {{-- SISTEM --}}
                <li class="sidebar-section text-success font-weight-bold px-3 pt-2 pb-1" style="font-size: 11px; text-transform: uppercase; letter-spacing: .5px;">
                    Sistem
                </li>


                {{-- LOGOUT --}}
                <li class="nav-item mt-2">

                    <form action="{{ route('logout') }}"
                          method="POST">

                        @csrf

                        <button type="submit"
                                class="nav-link border-0 bg-transparent w-100 text-left">

                            <i class="nav-icon fas fa-sign-out-alt text-danger"></i>

                            <p class="text-danger">
                                Keluar
                            </p>

                        </button>

                    </form>

                </li>

            </ul>

        </nav>

    </div>

</aside>