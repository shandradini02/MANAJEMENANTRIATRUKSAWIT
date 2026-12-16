@extends('layouts.applanding')

@section('title', 'Kontak | Manajemen Antrian Truk Sawit')

@section('content')

<section class="page-header">

    <div class="container">

        <small>
            KONTAK
        </small>

        <h1>
            Hubungi Kami
        </h1>

        <p>
            Informasi kontak dan kebutuhan komunikasi
            terkait sistem.
        </p>

    </div>

</section>


<section class="contact-section">

    <div class="container">

        <div class="row">

            <div class="col-lg-5 mb-5 mb-lg-0">

                <div class="section-label">
                    INFORMASI KONTAK
                </div>

                <h2 class="section-title">
                    Kami Siap Membantu
                </h2>

                <p class="section-text">

                    Untuk mendapatkan informasi lebih lanjut
                    mengenai sistem, silakan gunakan
                    informasi berikut.

                </p>


                <div class="mt-4">

                    <div class="contact-item">

                        <div class="contact-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>

                        <div>

                            <small>
                                Alamat
                            </small>

                            <strong>
                                Area Operasional Pabrik Kelapa Sawit
                            </strong>

                        </div>

                    </div>


                    <div class="contact-item">

                        <div class="contact-icon">
                            <i class="fas fa-phone"></i>
                        </div>

                        <div>

                            <small>
                                Telepon
                            </small>

                            <strong>
                                Bagian Pelayanan Operasional
                            </strong>

                        </div>

                    </div>


                    <div class="contact-item">

                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>

                        <div>

                            <small>
                                Email
                            </small>

                            <strong>
                                info@manajemenantrian.local
                            </strong>

                        </div>

                    </div>

                </div>

            </div>


            <div class="col-lg-7">

                <div class="contact-card">

                    <h4>
                        Kirim Pesan
                    </h4>

                    <p>
                        Formulir kontak akan dikembangkan
                        pada tahap backend.
                    </p>


                    <form>

                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label>
                                    Nama
                                </label>

                                <input type="text"
                                       class="form-control"
                                       placeholder="Masukkan nama">

                            </div>


                            <div class="col-md-6 mb-3">

                                <label>
                                    Email
                                </label>

                                <input type="email"
                                       class="form-control"
                                       placeholder="Masukkan email">

                            </div>


                            <div class="col-12 mb-3">

                                <label>
                                    Subjek
                                </label>

                                <input type="text"
                                       class="form-control"
                                       placeholder="Masukkan subjek">

                            </div>


                            <div class="col-12 mb-3">

                                <label>
                                    Pesan
                                </label>

                                <textarea class="form-control"
                                          rows="5"
                                          placeholder="Tulis pesan"></textarea>

                            </div>


                            <div class="col-12">

                                <button type="button"
                                        class="btn btn-success">

                                    <i class="fas fa-paper-plane mr-2"></i>

                                    Kirim Pesan

                                </button>

                            </div>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection