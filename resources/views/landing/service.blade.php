@extends('landing.layouts.app')

@section('content')
    <!--======  Start Page Hero Section  ======-->
    <section class="page-hero bg_cover p-r z-1" style="background-image: url('{{ asset('landing/images/innerpage/bg/page-bg.jpg') }}');">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="page-content text-center">
                        <h1>Layanan Kurnia Laundry</h1>
                        <ul>
                            <li><a href="{{ url('/') }}">Beranda</a></li>
                            <li>Layanan</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section><!--======  End Page Hero Section  ======-->

    <!--======  Start About Section  ======-->
    <section class="bizzen-about-service pt-115 pb-70">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <!-- Bizzen Content Box -->
                    <div class="bizzen-content-box mb-5 mb-xl-0">
                        <div class="section-title mb-4">
                            <span class="sub-title" data-aos="fade-down" data-aos-duration="800">Layanan Kami</span>
                            <h2 class="text-anm">Perawatan Pakaian Terbaik untuk Kenyamanan Anda.</h2>
                        </div>
                        <p class="mb-30" data-aos="fade-up" data-aos-duration="1000">
                            Kurnia Laundry menyediakan beragam paket cuci dan setrika yang dapat disesuaikan dengan jadwal Anda. Cukup lakukan reservasi secara online, dan biarkan tim profesional kami menangani cucian Anda dengan bersih, rapi, dan wangi.
                        </p>
                        <div class="bizzen-button" data-aos="fade-up" data-aos-duration="1200">
                            <a href="{{ url('/contact') }}" class="theme-btn style-one">RESERVASI SEKARANG<i class="far fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="bizzen-features-list">
                        <div class="row">
                            <div class="col-md-6">
                                <!-- Bizzen Iconic Box -->
                                <div class="bizzen-iconic-box style-one mb-40" data-aos="fade-up" data-aos-duration="800">
                                    <div class="icon">
                                        <img src="{{ asset('landing/images/innerpage/icon/icon7.svg') }}" alt="Reservasi Mudah">
                                    </div>
                                    <div class="content">
                                        <h4>Reservasi Mudah</h4>
                                        <p>Pesan jadwal cuci dan antar-jemput langsung secara online tanpa perlu antre.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="bizzen-iconic-box style-one mb-40" data-aos="fade-up" data-aos-duration="1000">
                                    <div class="icon">
                                        <img src="{{ asset('landing/images/innerpage/icon/icon8.svg') }}" alt="Layanan Responsif">
                                    </div>
                                    <div class="content">
                                        <h4>Layanan Responsif</h4>
                                        <p>Tim kami siap membantu konsultasi paket dan memantau status pesanan Anda.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="bizzen-iconic-box style-one mb-40" data-aos="fade-up" data-aos-duration="1200">
                                    <div class="icon">
                                        <img src="{{ asset('landing/images/innerpage/icon/icon9.svg') }}" alt="Harga Transparan">
                                    </div>
                                    <div class="content">
                                        <h4>Harga Transparan</h4>
                                        <p>Tarif terjangkau tanpa biaya tersembunyi, jelas sesuai berat kiloan atau satuan.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="bizzen-iconic-box style-one mb-40" data-aos="fade-up" data-aos-duration="1600">
                                    <div class="icon">
                                        <img src="{{ asset('landing/images/innerpage/icon/icon10.svg') }}" alt="Antar Jemput">
                                    </div>
                                    <div class="content">
                                        <h4>Antar-Jemput Praktis</h4>
                                        <p>Nikmati kemudahan jemput dan antar cucian langsung ke rumah atau kantor Anda.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section><!--======  End About Section  ======-->

    <!--======  Start Service Section  ======-->
    <section class="bizzen-service_one pt-115 pb-115 bg_cover" style="background-image: url('{{ asset('landing/images/home-one/bg/service-bg.png') }}');">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-6 col-lg-8">
                    <!--=== Section Title ===-->
                    <div class="section-title text-center mb-60">
                        <span class="sub-title" data-aos="fade-down" data-aos-duration="1000">PILIHAN LAYANAN</span>
                        <h2 class="text-anm">Solusi Lengkap untuk Setiap Kebutuhan Cucian Anda</h2>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-3 col-md-6">
                    <!--=== Bizzen Service Item ===-->
                    <div class="bizzen-service-item style-one mb-30" data-aos="fade-up" data-aos-duration="1000">
                        <div class="service-inner-content">
                            <div class="icon">
                                <img src="{{ asset('landing/images/home-one/icon/icon1.svg') }}" alt="Cuci Komplit">
                            </div>
                            <div class="content">
                                <h4 class="title"><a href="{{ url('/service-details') }}">Cuci Komplit</a></h4>
                                <p>Pakaian dicuci bersih, dikeringkan, disetrika uap rapi, dan diberi pewangi tahan lama.</p>
                                <a href="{{ url('/service-details') }}" class="read-more style-one">LIHAT DETAIL <i class="far fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <!--=== Bizzen Service Item ===-->
                    <div class="bizzen-service-item style-one mb-30" data-aos="fade-up" data-aos-duration="1200">
                        <div class="service-inner-content">
                            <div class="icon">
                                <img src="{{ asset('landing/images/home-one/icon/icon2.svg') }}" alt="Cuci Kering Lipat">
                            </div>
                            <div class="content">
                                <h4 class="title"><a href="{{ url('/service-details') }}">Cuci Kering &amp; Lipat</a></h4>
                                <p>Cocok untuk pakaian harian yang perlu dicuci higienis, kering sempurna, dan dilipat rapi.</p>
                                <a href="{{ url('/service-details') }}" class="read-more style-one">LIHAT DETAIL <i class="far fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <!--=== Bizzen Service Item ===-->
                    <div class="bizzen-service-item style-one mb-30" data-aos="fade-up" data-aos-duration="1400">
                        <div class="service-inner-content">
                            <div class="icon">
                                <img src="{{ asset('landing/images/home-one/icon/icon3.svg') }}" alt="Laundry Ekspres">
                            </div>
                            <div class="content">
                                <h4 class="title"><a href="{{ url('/service-details') }}">Laundry Ekspres</a></h4>
                                <p>Layanan pengerjaan kilat selesai dalam 24 jam untuk kebutuhan pakaian mendesak Anda.</p>
                                <a href="{{ url('/service-details') }}" class="read-more style-one">LIHAT DETAIL <i class="far fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <!--=== Bizzen Service Item ===-->
                    <div class="bizzen-service-item style-one mb-30" data-aos="fade-up" data-aos-duration="1600">
                        <div class="service-inner-content">
                            <div class="icon">
                                <img src="{{ asset('landing/images/home-one/icon/icon4.svg') }}" alt="Cuci Satuan dan Bed Cover">
                            </div>
                            <div class="content">
                                <h4 class="title"><a href="{{ url('/service-details') }}">Cuci Satuan &amp; Bed Cover</a></h4>
                                <p>Perawatan khusus untuk bed cover, selimut, jas, kebaya, dan bahan sensitif lainnya.</p>
                                <a href="{{ url('/service-details') }}" class="read-more style-one">LIHAT DETAIL <i class="far fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <!--=== Text Box ===-->
                    <div class="text-box text-center mt-30" data-aos="fade-up" data-aos-duration="1800">
                        <p>Butuh paket khusus atau ingin konsultasi layanan? <a href="{{ url('/contact') }}">Hubungi Tim Kami <i class="far fa-arrow-right"></i></a></p>
                    </div>
                </div>
            </div>
        </div>
    </section><!--======  End Service Section  ======-->

    <!--======  Start Who We Section  ======-->
    <section class="bizzen-we_two pt-120 pb-120">
        <div class="container">
            <div class="row">
                <div class="col-xl-5">
                    <!--=== Bizzen Image Box ===-->
                    <div class="bizzen-image-box mb-5 mb-xl-0">
                        <div class="bizzen-image image-one" data-aos="fade-up" data-aos-duration="800">
                            <img src="{{ asset('landing/images/innerpage/gallery/resized (4).png') }}" alt="Proses Cuci Kurnia Laundry">
                        </div>
                        <div class="bizzen-image image-two" data-aos="fade-up" data-aos-duration="1000">
                            <img src="{{ asset('landing/images/innerpage/gallery/who-we2.jpg') }}" alt="Hasil Setrika Rapi Kurnia Laundry">
                        </div>
                    </div>
                </div>
                <div class="col-xl-7">
                    <!--=== Bizzen Content Box ===-->
                    <div class="bizzen-content-box">
                        <div class="section-title mb-30">
                            <span class="sub-title" data-aos="fade-down" data-aos-duration="800">STANDAR KUALITAS</span>
                            <h2 class="text-anm">Kami Menjaga Setiap Helai Pakaian Anda</h2>
                        </div>
                        <div class="content-wrap">
                            <p data-aos="fade-up" data-aos-duration="1000">
                                Di Kurnia Laundry, setiap pesanan melalui tahap sortir bahan, pencucian higienis menggunakan deterjen pilihan, pengeringan optimal, hingga penyetrikaan uap agar serat kain tetap awet dan nyaman dipakai.
                            </p>
                            <div class="bizzen-iconic-left-box style-one mb-30" data-aos="fade-up" data-aos-duration="1200">
                                <div class="icon">
                                    <img src="{{ asset('landing/images/innerpage/icon/icon-15.svg') }}" alt="Sistem 1 Mesin 1 Pelanggan">
                                </div>
                                <div class="content">
                                    <h3>Sistem 1 Mesin 1 Pelanggan</h3>
                                    <p>Pakaian Anda tidak pernah dicampur dengan milik orang lain demi menjaga kebersihan dan mencegah tertukar.</p>
                                </div>
                            </div>
                            <div class="bizzen-text-box" data-aos="fade-up" data-aos-duration="1400">
                                <div class="number">8.5K+</div>
                                <div class="text">Pesanan selesai dengan tingkat kepuasan tinggi</div>
                            </div>
                        </div>
                        <div class="bizzen-button mt-30" data-aos="fade-up" data-aos-duration="1600">
                            <a href="{{ url('/about') }}" class="theme-btn style-one">TENTANG KAMI<i class="far fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section><!--======  End Who We Section  ======-->
@endsection