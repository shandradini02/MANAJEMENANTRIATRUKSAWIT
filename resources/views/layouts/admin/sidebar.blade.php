<aside class="main-sidebar sidebar-dark-success elevation-4">

    <!-- BRAND -->
    <a href="{{ route('admin.dashboard') }}"
       class="brand-link text-decoration-none">

        <span class="brand-image img-circle elevation-3"
              style="
                opacity:.9;
                width:35px;
                height:35px;
                display:inline-flex;
                align-items:center;
                justify-content:center;
                background:#28a745;
              ">

            <i class="fas fa-truck text-white"></i>

        </span>

        <span class="brand-text font-weight-light">
            Antrian Sawit
        </span>

    </a>


    <!-- SIDEBAR -->
    <div class="sidebar">

        <!-- USER PANEL -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">

            <div class="image">

                <div class="img-circle elevation-2 bg-success"
                     style="
                        width:34px;
                        height:34px;
                        display:flex;
                        align-items:center;
                        justify-content:center;
                     ">

                    <i class="fas fa-user text-white"></i>

                </div>

            </div>

            <div class="info">

                <a href="#"
                   class="d-block text-white text-decoration-none">

                    {{ auth()->user()->name ?? 'Administrator' }}

                </a>

                <small class="text-success">

                    <i class="fas fa-circle"
                       style="font-size:7px;"></i>

                    Administrator

                </small>

            </div>

        </div>


        <!-- MENU -->
        <nav class="mt-2">

            <ul class="nav nav-pills nav-sidebar flex-column"
                data-widget="treeview"
                role="menu"
                data-accordion="false">


                <!-- DASHBOARD -->
                <li class="nav-item">

                    <a href="{{ route('admin.dashboard') }}"
                       class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">

                        <i class="nav-icon fas fa-tachometer-alt"></i>

                        <p>Dashboard</p>

                    </a>

                </li>


                <!-- MASTER DATA -->
                <li class="nav-header">
                    MASTER DATA
                </li>


                <!-- DATA SOPIR -->
                <li class="nav-item">

                    <a href="{{ route('admin.sopir.index') }}"
                       class="nav-link {{ request()->routeIs('admin.sopir.*') ? 'active' : '' }}">

                        <i class="nav-icon fas fa-user-tie"></i>

                        <p>Data Sopir</p>

                    </a>

                </li>


                <!-- SISTEM -->
                <li class="nav-header">
                    SISTEM
                </li>


                <!-- INFORMASI -->
                <li class="nav-item">

                    <a href="{{ route('admin.informasi.index') }}"
                       class="nav-link {{ request()->routeIs('admin.informasi.*') ? 'active' : '' }}">

                        <i class="nav-icon fas fa-info-circle"></i>

                        <p>Informasi Sistem</p>

                    </a>

                </li>


                <!-- AKUN -->
                <li class="nav-item">

                    <a href="{{ route('admin.akun.index') }}"
                       class="nav-link {{ request()->routeIs('admin.akun.*') ? 'active' : '' }}">

                        <i class="nav-icon fas fa-users-cog"></i>

                        <p>Akun</p>

                    </a>

                </li>


                <!-- LOGOUT -->
                <li class="nav-item mt-2">

                    <form action="{{ route('logout') }}"
                          method="POST">

                        @csrf

                        <button type="submit"
                                class="nav-link btn btn-link text-left w-100"
                                style="
                                    border:none;
                                    text-decoration:none;
                                ">

                            <i class="nav-icon fas fa-sign-out-alt"></i>

                            <p>Logout</p>

                        </button>

                    </form>

                </li>

            </ul>

        </nav>

    </div>

</aside>