@extends('landing.layouts.app')

@section('content')
    <!--======  Start Page Hero Section  ======-->
    <section class="page-hero bg_cover p-r z-1" style="background-image: url('{{ asset('landing/images/innerpage/bg/page-bg.jpg') }}');">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="page-content text-center">
                        <h1>Daftar Harga &amp; Paket Langganan</h1>
                        <ul>
                            <li><a href="{{ route('home') }}">Beranda</a></li>
                            <li>Harga</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section><!--======  End Page Hero Section  ======-->

    <!--======  Start Pricing Section  ======-->
    <section class="bizzen-pricing-sec pt-115 pb-75">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-6 col-lg-8">
                    <!--=== Section Title ===-->
                    <div class="section-title text-center mb-45">
                        <span class="sub-title" data-aos="fade-down" data-aos-duration="1000">Paket Kurnia Laundry</span>
                        <h2 class="text-anm">Pilih Paket yang Sesuai Kebutuhan Anda</h2>
                    </div>
                    <div class="theme-switch-box justify-content-center mb-55" data-aos="fade-up" data-aos-duration="1200">
                        <span class="left">Bulanan</span>
                        <label class="switch" for="pricingBox">
                            <input type="checkbox" id="pricingBox">
                            <span class="slider round"></span>
                        </label>
                        <span class="right">Tahunan</span>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-xl-4 col-md-6 col-sm-12">
                    <!--=== Bizzen Pricing Item ===-->
                    <div class="bizzen-pricing-item style-one mb-40" data-aos="fade-up" data-aos-duration="1200">
                        <div class="pricing-header">
                            <h2 class="price" data-month="75rb" data-year="800rb"><span class="currency">Rp</span>75rb <span class="duration">/Bulan</span></h2>
                            <h4 class="plan">Paket Personal</h4>
                            <p>Cocok untuk mahasiswa, pekerja, atau kebutuhan cuci harian perorangan.</p>
                        </div>
                        <div class="pricing-body">
                            <h4>Apa Saja yang Didapat?</h4>
                            <ul class="check-list style-one">
                                <li class="check"><i class="fas fa-badge-check"></i>Kuota Cuci Komplit 15 Kg</li>
                                <li class="check"><i class="fas fa-badge-check"></i>Sistem 1 Mesin 1 Pelanggan</li>
                                <li class="check"><i class="fas fa-badge-check"></i>Setrika Uap &amp; Pewangi Premium</li>
                                <li class="check"><i class="fas fa-badge-check"></i>Estimasi Selesai 2–3 Hari</li>
                                <li class="uncheck"><i class="fas fa-badge-check"></i>Gratis Antar-Jemput Rutin</li>
                                <li class="uncheck"><i class="fas fa-badge-check"></i>Prioritas Pengerjaan Kilat 24 Jam</li>
                            </ul>
                        </div>
                        <div class="pricing-footer">
                            <a href="{{ route('home') }}#form-reservasi" class="theme-btn style-one">Pesan Sekarang <i class="far fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>

                <div class="col-xl-4 col-md-6 col-sm-12">
                    <!--=== Bizzen Pricing Item ===-->
                    <div class="bizzen-pricing-item style-one mb-40" data-aos="fade-up" data-aos-duration="1400">
                        <div class="ribbon">Paling Populer</div>
                        <div class="pricing-header">
                            <h2 class="price" data-month="150rb" data-year="1,6jt"><span class="currency">Rp</span>150rb <span class="duration">/Bulan</span></h2>
                            <h4 class="plan">Paket Keluarga</h4>
                            <p>Solusi hemat dan praktis untuk kebutuhan cucian keluarga setiap minggu.</p>
                        </div>
                        <div class="pricing-body">
                            <h4>Apa Saja yang Didapat?</h4>
                            <ul class="check-list style-one">
                                <li class="check"><i class="fas fa-badge-check"></i>Kuota Cuci Komplit 35 Kg</li>
                                <li class="check"><i class="fas fa-badge-check"></i>Sistem 1 Mesin 1 Pelanggan</li>
                                <li class="check"><i class="fas fa-badge-check"></i>Setrika Uap &amp; Pilihan Aroma</li>
                                <li class="check"><i class="fas fa-badge-check"></i>Gratis Antar-Jemput Rutin</li>
                                <li class="check"><i class="fas fa-badge-check"></i>Diskon 10% Cuci Bed Cover</li>
                                <li class="uncheck"><i class="fas fa-badge-check"></i>Prioritas Pengerjaan Kilat 24 Jam</li>
                            </ul>
                        </div>
                        <div class="pricing-footer">
                            <a href="{{ route('home') }}#form-reservasi" class="theme-btn style-one">Pesan Sekarang <i class="far fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>

                <div class="col-xl-4 col-md-6 col-sm-12">
                    <!--=== Bizzen Pricing Item ===-->
                    <div class="bizzen-pricing-item style-one mb-40" data-aos="fade-up" data-aos-duration="1600">
                        <div class="pricing-header">
                            <h2 class="price" data-month="275rb" data-year="3jt"><span class="currency">Rp</span>275rb <span class="duration">/Bulan</span></h2>
                            <h4 class="plan">Paket Ekspres &amp; Bisnis</h4>
                            <p>Layanan prioritas untuk keluarga besar, penginapan, atau kebutuhan mendesak.</p>
                        </div>
                        <div class="pricing-body">
                            <h4>Apa Saja yang Didapat?</h4>
                            <ul class="check-list style-one">
                                <li class="check"><i class="fas fa-badge-check"></i>Kuota Cuci Komplit 65 Kg</li>
                                <li class="check"><i class="fas fa-badge-check"></i>Sistem 1 Mesin 1 Pelanggan</li>
                                <li class="check"><i class="fas fa-badge-check"></i>Setrika Uap &amp; Packing Khusus</li>
                                <li class="check"><i class="fas fa-badge-check"></i>Gratis Antar-Jemput Prioritas</li>
                                <li class="check"><i class="fas fa-badge-check"></i>Gratis Cuci 2 Bed Cover / Bulan</li>
                                <li class="check"><i class="fas fa-badge-check"></i>Prioritas Pengerjaan Kilat 24 Jam</li>
                            </ul>
                        </div>
                        <div class="pricing-footer">
                            <a href="{{ route('home') }}#form-reservasi" class="theme-btn style-one">Pesan Sekarang <i class="far fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section><!--======  End Pricing Section  ======-->

    <!--======  Start Company Section  ======-->
    <section class="bizzen-company-sec pb-120">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <!-- Text Box -->
                    <div class="text-box text-center mb-40" data-aos="fade-up" data-aos-duration="1000">
                        <h6>Dipercaya oleh Pelanggan Setia &amp; Mitra Usaha Kami</h6>
                    </div>
                </div>
            </div>
        </div>
        <div class="container-fluid">
            <!-- Company Slider -->
            <div class="clients-slider" data-aos="fade-up" data-aos-duration="1200">
                <!-- Bizzen Client Item -->
                <div class="bizzen-client-item">
                    <div class="client-img">
                        <img src="{{ asset('landing/images/innerpage/company/client-img1.png') }}" alt="Mitra Kurnia Laundry">
                    </div>
                </div>
                <!-- Bizzen Client Item -->
                <div class="bizzen-client-item">
                    <div class="client-img">
                        <img src="{{ asset('landing/images/innerpage/company/client-img2.png') }}" alt="Mitra Kurnia Laundry">
                    </div>
                </div>
                <!-- Bizzen Client Item -->
                <div class="bizzen-client-item">
                    <div class="client-img">
                        <img src="{{ asset('landing/images/innerpage/company/client-img3.png') }}" alt="Mitra Kurnia Laundry">
                    </div>
                </div>
                <!-- Bizzen Client Item -->
                <div class="bizzen-client-item">
                    <div class="client-img">
                        <img src="{{ asset('landing/images/innerpage/company/client-img4.png') }}" alt="Mitra Kurnia Laundry">
                    </div>
                </div>
                <!-- Bizzen Client Item -->
                <div class="bizzen-client-item">
                    <div class="client-img">
                        <img src="{{ asset('landing/images/innerpage/company/client-img5.png') }}" alt="Mitra Kurnia Laundry">
                    </div>
                </div>
                <!-- Bizzen Client Item -->
                <div class="bizzen-client-item">
                    <div class="client-img">
                        <img src="{{ asset('landing/images/innerpage/company/client-img6.png') }}" alt="Mitra Kurnia Laundry">
                    </div>
                </div>
                <!-- Bizzen Client Item -->
                <div class="bizzen-client-item">
                    <div class="client-img">
                        <img src="{{ asset('landing/images/innerpage/company/client-img2.png') }}" alt="Mitra Kurnia Laundry">
                    </div>
                </div>
            </div>
        </div>
    </section><!--======  End Company Section  ======-->
@endsection