<footer class="landing-footer">

    <div class="container">

        <div class="row">

            <div class="col-lg-5 mb-4 mb-lg-0">

                <div class="footer-brand">

                    <div class="footer-logo">
                        <i class="fas fa-truck"></i>
                    </div>

                    <div>

                        <h5>
                            Manajemen Antrian Truk Sawit
                        </h5>

                        <p>
                            Sistem informasi yang membantu
                            pengelolaan kendaraan, antrian,
                            penimbangan dan proses bongkar
                            secara terstruktur.
                        </p>

                    </div>

                </div>

            </div>


            <div class="col-6 col-lg-3">

                <h6 class="footer-heading">
                    Menu
                </h6>

                <ul class="footer-menu">

                    <li>
                        <a href="{{ route('landing.home') }}">
                            Beranda
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('landing.tentang') }}">
                            Tentang
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('landing.layanan') }}">
                            Layanan
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('landing.kontak') }}">
                            Kontak
                        </a>
                    </li>

                </ul>

            </div>


            <div class="col-6 col-lg-4">

                <h6 class="footer-heading">
                    Informasi
                </h6>

                <div class="footer-info">

                    <div>
                        <i class="fas fa-map-marker-alt"></i>

                        <span>
                            Area Operasional Pabrik Kelapa Sawit
                        </span>
                    </div>

                    <div>
                        <i class="fas fa-clock"></i>

                        <span>
                            Pengelolaan antrian kendaraan
                        </span>
                    </div>

                    <div>
                        <i class="fas fa-shield-alt"></i>

                        <span>
                            Sistem terstruktur dan terdokumentasi
                        </span>
                    </div>

                </div>

            </div>

        </div>


        <hr class="footer-line">


        <div class="footer-bottom">

            <span>
                © {{ date('Y') }}
                Manajemen Antrian Truk Sawit
            </span>

            <span>
                Sistem Informasi Manajemen
            </span>

        </div>

    </div>

</footer>