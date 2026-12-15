@extends('landing.layouts.app')

@section('content')
    <!--======  Start Page Hero Section  ======-->
    <section class="page-hero bg_cover p-r z-1" style="background-image: url('{{ asset('landing/images/innerpage/bg/page-bg.jpg') }}');">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="page-content text-center">
                        <h1>Detail Hasil Pengerjaan</h1>
                        <ul>
                            <li><a href="{{ url('/') }}">Beranda</a></li>
                            <li>Detail Galeri</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section><!--======  End Page Hero Section  ======-->

    <!--======  Start Project Details Section  ======-->
    <section class="bizzen-project-details-sec pt-120 pb-120">
        <div class="container">
            <!--=== Project Details Wrapper ===-->
            <div class="project-details-wrapper">
                <div class="project-main">
                    <!--=== Project Thumbnail ===-->
                    <div class="project-thumbnail mb-50" data-aos="fade-up" data-aos-duration="1000">
                        <img src="{{ asset('landing/images/innerpage/project/project-single1.jpg') }}" alt="Hasil Cuci Komplit Kurnia Laundry">
                    </div>
                    <!--=== Project Content ===-->
                    <div class="project-content">
                        <div class="row">
                            <div class="col-lg-8 order-2 order-lg-1" data-aos="fade-up" data-aos-duration="1000">
                                <h4 class="title">Cuci Komplit &amp; Setrika Uap dengan Standar Higienis</h4>
                                <p>
                                    Layanan Cuci Komplit di Kurnia Laundry dirancang untuk memberikan hasil cucian yang bersih maksimal, lembut di kulit, dan wangi tahan lama. Setiap pesanan yang masuk melalui sistem reservasi online langsung kami tangani dengan proses sortir warna serta jenis bahan agar serat kain tetap awet dan tidak mudah rusak.
                                </p>
                            </div>
                            <div class="col-lg-4 order-1 order-lg-2">
                                <div class="project-info-box" data-aos="fade-up" data-aos-duration="1200">
                                    <h4>Info Layanan:</h4>
                                    <ul>
                                        <li>Layanan: <span>Cuci Komplit</span></li>
                                        <li>Kategori: <span>Kiloan &amp; Ekspres</span></li>
                                        <li>Estimasi: <span>24 – 48 Jam</span></li>
                                        <li>Bagikan: <span>
                                            <a href="#"><i class="fab fa-facebook-f"></i></a>
                                            <a href="#"><i class="fab fa-instagram"></i></a>
                                            <a href="#"><i class="fab fa-whatsapp"></i></a>
                                        </span></li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <h3 data-aos="fade-up" data-aos-duration="1400">Standar Pengerjaan di Kurnia Laundry</h3>
                        <p>
                            Untuk menjaga kualitas dan kepercayaan pelanggan, kami menerapkan sistem pencucian terpisah (1 mesin untuk 1 pelanggan). Penggunaan deterjen ramah lingkungan yang dipadukan dengan mesin pengering modern serta penyetrikaan uap (steam iron) memastikan pakaian bebas kusut, bebas bau apek, dan langsung siap dipakai.
                        </p>

                        <div class="row" data-aos="fade-up" data-aos-duration="1600">
                            <div class="col-xl-4 col-md-6">
                                <ul class="check-list style-one mb-30">
                                    <li><i class="far fa-check"></i>Sistem 1 Mesin 1 Pelanggan</li>
                                    <li><i class="far fa-check"></i>Sortir Warna &amp; Jenis Bahan</li>
                                </ul>
                            </div>
                            <div class="col-xl-4 col-md-6">
                                <ul class="check-list style-one mb-30">
                                    <li><i class="far fa-check"></i>Deterjen &amp; Pewangi Premium</li>
                                    <li><i class="far fa-check"></i>Penyetrikaan Uap Anti Kusut</li>
                                </ul>
                            </div>
                            <div class="col-xl-4 col-md-6">
                                <ul class="check-list style-one mb-30">
                                    <li><i class="far fa-check"></i>Packing Rapi &amp; Higienis</li>
                                    <li><i class="far fa-check"></i>Antar-Jemput Tepat Waktu</li>
                                </ul>
                            </div>
                        </div>

                        <h3 data-aos="fade-up" data-aos-duration="1800">Hasil Akhir &amp; Kepuasan Pelanggan</h3>
                        <p data-aos="fade-up" data-aos-duration="2000">
                            Sebelum pakaian dikemas dan diserahkan kembali kepada pelanggan, tim Quality Control kami melakukan pemeriksaan menyeluruh untuk memastikan tidak ada noda yang tertinggal, lipatan rapi, dan jumlah pakaian sesuai dengan catatan reservasi awal.
                        </p>

                        <div class="row">
                            <div class="col-lg-4">
                                <!--=== Bizzen Content Item ===-->
                                <div class="bizzen-content-item" data-aos="fade-up" data-aos-duration="2100">
                                    <div class="content">
                                        <h4><span class="icon"><img src="{{ asset('landing/images/innerpage/project/check.jpg') }}" alt="check icon"></span> Layanan Responsif</h4>
                                        <p>Pelanggan dapat memantau progres cucian kapan saja melalui fitur Cek Status di website kami.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <!--=== Bizzen Content Item ===-->
                                <div class="bizzen-content-item" data-aos="fade-up" data-aos-duration="2200">
                                    <div class="content">
                                        <h4><span class="icon"><img src="{{ asset('landing/images/innerpage/project/check.jpg') }}" alt="check icon"></span> Penanganan Khusus</h4>
                                        <p>Noda membandel dan pakaian berbahan sensitif ditangani dengan teknik khusus agar tetap aman.</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <!--=== Bizzen Image ===-->
                                <div class="bizzen-image mb-30" data-aos="fade-up" data-aos-duration="2400">
                                    <img src="{{ asset('landing/images/innerpage/project/project-single2.jpg') }}" alt="Proses Setrika Uap Kurnia Laundry">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <!--=== Bizzen Image ===-->
                                <div class="bizzen-image mb-30" data-aos="fade-up" data-aos-duration="2600">
                                    <img src="{{ asset('landing/images/innerpage/project/project-single3.jpg') }}" alt="Hasil Packing Rapi Kurnia Laundry">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!--=== Post Navigation Wrapper ===-->
            <div class="post-navigation-wrapper mt-60" data-aos="fade-up" data-aos-duration="2600">
                <div class="row">
                    <div class="col-lg-4">
                        <div class="post-navigation-item prev-item">
                            <div class="thumbnail">
                                <img src="{{ asset('landing/images/innerpage/project/prev.jpg') }}" alt="Sebelumnya">
                            </div>
                            <div class="content">
                                <h4><a href="{{ url('/project-details') }}">Sebelumnya</a></h4>
                                <p>Perawatan Bed Cover &amp; Selimut</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="icon text-center">
                            <a href="{{ url('/project') }}">
                                <img src="{{ asset('landing/images/innerpage/project/grid.png') }}" alt="Lihat Semua Galeri">
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="post-navigation-item next-item">
                            <div class="thumbnail">
                                <img src="{{ asset('landing/images/innerpage/project/next.jpg') }}" alt="Selanjutnya">
                            </div>
                            <div class="content">
                                <h4><a href="{{ url('/project-details') }}">Selanjutnya</a></h4>
                                <p>Laundry Ekspres 24 Jam</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section><!--======  End Project Details Section  ======-->
@endsection