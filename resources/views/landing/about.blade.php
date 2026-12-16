@extends('landing.layouts.app')

@section('content')
    <!--======  Start Page Hero Section  ======-->
    <section class="page-hero bg_cover p-r z-1" style="background-image: url('{{ asset('landing/images/innerpage/bg/page-bg.jpg') }}');">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="page-content text-center">
                        <h1>Tentang Kurnia Laundry</h1>
                        <ul>
                            <li><a href="{{ url('/') }}">Beranda</a></li>
                            <li>Tentang Kami</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section><!--======  End Page Hero Section  ======-->

    <!--======  Start About Section  ======-->
    <section class="bizzen-about_three pt-120">
        <div class="container">
            <!-- About Wrapper -->
            <div class="about-wrapper">
                <div class="row">
                    <div class="col-lg-5">
                        <!--=== Bizzen Item List ===-->
                        <div class="bizzen-item-list">
                            <div class="bizzen-iconic-item style-one" data-aos="fade-up" data-aos-duration="800">
                                <div class="icon">
                                    <img src="{{ asset('landing/images/innerpage/icon/icon1.svg') }}" alt="Misi Kurnia Laundry">
                                </div>
                                <div class="content">
                                    <h4>Misi Kami</h4>
                                    <p>Menghadirkan layanan cuci dan setrika berkualitas tinggi dengan sistem reservasi online yang cepat, praktis, dan tepat waktu.</p>
                                </div>
                            </div>
                            <div class="bizzen-iconic-item style-one" data-aos="fade-up" data-aos-duration="1000">
                                <div class="icon">
                                    <img src="{{ asset('landing/images/innerpage/icon/icon2.svg') }}" alt="Visi Kurnia Laundry">
                                </div>
                                <div class="content">
                                    <h4>Visi Kami</h4>
                                    <p>Menjadi jasa reservasi laundry terpercaya pilihan utama masyarakat dengan standar kebersihan higienis dan pelayanan ramah.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <!--=== Bizzen Content Box ===-->
                        <div class="bizzen-content-box">
                            <div class="section-title">
                                <span class="sub-title" data-aos="fade-down" data-aos-duration="800">Tentang Kami</span>
                                <h2 class="text-anm">Solusi Reservasi Laundry Praktis, Bersih, dan Tepat Waktu.</h2>
                            </div>
                            <p class="mb-4" data-aos="fade-up" data-aos-duration="1000">
                                Kurnia Laundry hadir untuk memudahkan rutinitas Anda dalam merawat pakaian sehari-hari tanpa harus repot antre. Melalui sistem reservasi online, Anda dapat menjadwalkan penjemputan atau pengantaran cucian kapan saja sesuai kebutuhan.
                            </p>
                            <p class="mb-4" data-aos="fade-up" data-aos-duration="1200">
                                Kami menggunakan deterjen ramah lingkungan, mesin cuci modern, serta proses pencucian terpisah (1 mesin untuk 1 pelanggan) agar pakaian tetap higienis, wangi tahan lama, dan terawat. Baik untuk pakaian harian, selimut, bed cover, hingga layanan ekspres, tim profesional kami siap memberikan hasil terbaik.
                            </p>
                            <div class="bizzen-button" data-aos="fade-up" data-aos-duration="1400">
                                <a href="{{ url('/contact') }}" class="theme-btn style-one">HUBUNGI KAMI<i class="far fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section><!--======  End About Section  ======-->

    <!--======  Start Counter Section  ======-->
    <section class="bizzen-counter-sec pt-105 pb-70">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-6 col-sm-12">
                    <!-- Bizzen Counter Item -->
                    <div class="bizzen-counter-item style-three mb-40" data-aos="fade-up" data-aos-duration="800">
                        <div class="content">
                            <h2><span class="counter">1500</span>+</h2>
                            <p>Pelanggan Puas</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-12">
                    <!-- Bizzen Counter Item -->
                    <div class="bizzen-counter-item style-three mb-40" data-aos="fade-up" data-aos-duration="1000">
                        <div class="content">
                            <h2><span class="counter">8500</span>+</h2>
                            <p>Pesanan Selesai</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-12">
                    <!-- Bizzen Counter Item -->
                    <div class="bizzen-counter-item style-three mb-40" data-aos="fade-up" data-aos-duration="1200">
                        <div class="content">
                            <h2><span class="counter">99</span>%</h2>
                            <p>Tepat Waktu</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-12">
                    <!-- Bizzen Counter Item -->
                    <div class="bizzen-counter-item style-three mb-40" data-aos="fade-up" data-aos-duration="1400">
                        <div class="content">
                            <h2><span class="counter">24</span> Jam</h2>
                            <p>Layanan Ekspres</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section><!--======  End Counter Section  ======-->

    <!--======  Start Features Section  ======-->
    <section class="bizzen-features_one gray-color pt-115 pb-120">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-8 col-lg-10">
                    <!--=== Section Title ===-->
                    <div class="section-title text-center mb-50">
                        <span class="sub-title" data-aos="fade-down" data-aos-duration="1000">KEUNGGULAN KAMI</span>
                        <h2 class="text-anm">Mengapa Memilih Kurnia Laundry?</h2>
                    </div>
                </div>
            </div>
            <!--=== Features Wrapper ===-->
            <div class="features-wrapper">
                <div class="row">
                    <div class="col-xl-3 col-md-6 col-sm-12 item-column">
                        <!--=== Bizzen Features Item ===-->
                        <div class="bizzen-features-item style-one text-center" data-aos="fade-up" data-aos-duration="800">
                            <div class="content">
                                <h4>Reservasi Online</h4>
                                <div class="icon">
                                    <img src="{{ asset('landing/images/innerpage/icon/icon3.svg') }}" alt="Reservasi Online">
                                </div>
                                <p>Pesan jadwal cuci atau antar-jemput dengan mudah langsung melalui website tanpa perlu antre.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 col-sm-12 item-column">
                        <!--=== Bizzen Features Item ===-->
                        <div class="bizzen-features-item style-one text-center" data-aos="fade-up" data-aos-duration="1000">
                            <div class="content">
                                <h4>Higienis &amp; Terpisah</h4>
                                <div class="icon">
                                    <img src="{{ asset('landing/images/innerpage/icon/icon4.svg') }}" alt="Higienis dan Terpisah">
                                </div>
                                <p>Setiap pesanan dicuci terpisah (1 mesin 1 pelanggan) agar pakaian tidak tertukar dan tetap higienis.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 col-sm-12 item-column">
                        <!--=== Bizzen Features Item ===-->
                        <div class="bizzen-features-item style-one text-center" data-aos="fade-up" data-aos-duration="1200">
                            <div class="content">
                                <h4>Deterjen Premium</h4>
                                <div class="icon">
                                    <img src="{{ asset('landing/images/innerpage/icon/icon5.svg') }}" alt="Deterjen Premium">
                                </div>
                                <p>Menggunakan deterjen berkualitas dan pewangi pilihan yang lembut di serat kain serta aman untuk kulit.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 col-sm-12 item-column">
                        <!--=== Bizzen Features Item ===-->
                        <div class="bizzen-features-item style-one text-center" data-aos="fade-up" data-aos-duration="1400">
                            <div class="content">
                                <h4>Tepat Waktu</h4>
                                <div class="icon">
                                    <img src="{{ asset('landing/images/innerpage/icon/icon6.svg') }}" alt="Tepat Waktu">
                                </div>
                                <p>Estimasi pengerjaan jelas dan transparan, tersedia paket reguler maupun kilat sesuai kebutuhan Anda.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section><!--======  End Features Section  ======-->

    <!--======  Start Commitment Section  ======-->
    <section class="bizzen-grow-sec pt-120 pb-70">
        <div class="container">
            <div class="row">
                <div class="col-xl-6">
                    <!--=== Bizzen Content Box ===-->
                    <div class="bizzen-content-box">
                        <div class="section-title mb-4">
                            <span class="sub-title" data-aos="fade-down" data-aos-duration="800">Komitmen Kualitas</span>
                            <h2 class="text-anm">Pakaian Bersih, Rapi, dan Siap Pakai Setiap Hari.</h2>
                        </div>
                        <p data-aos="fade-up" data-aos-duration="1000">
                            Kami memahami betapa berharganya waktu Anda. Serahkan urusan cucian kepada Kurnia Laundry dan nikmati kemudahan reservasi, transparansi harga, serta hasil setrika uap yang rapi dan wangi.
                        </p>
                        <div class="bizzen-button mb-40" data-aos="fade-up" data-aos-duration="1200">
                            <a href="{{ url('/contact') }}" class="theme-btn style-one">RESERVASI SEKARANG <i class="far fa-arrow-right"></i></a>
                        </div>
                        <div class="counter-wrap">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="bizzen-counter-item mb-40" data-aos="fade-up" data-aos-duration="1400">
                                        <div class="content">
                                            <h2><span class="counter">100</span>%</h2>
                                            <p>Garansi Bersih &amp; Rapi</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="bizzen-counter-item mb-40" data-aos="fade-up" data-aos-duration="1600">
                                        <div class="content">
                                            <h2><span class="counter">5</span>+</h2>
                                            <p>Pilihan Paket Layanan</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6">
                    <!--=== Bizzen Image ===-->
                    <div class="bizzen-image mb-50" data-aos="fade-up" data-aos-duration="1000">
                        <img src="{{ asset('landing/images/innerpage/gallery/pakaian bersih.png') }}" alt="Kurnia Laundry">
                    </div>
                </div>
            </div>
        </div>
    </section><!--======  End Commitment Section  ======-->

<!--======  Start Team Section  ======-->
    <section class="bizzen-team-sec gray-color p-r z-1 pt-115 pb-70">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-8">
                    <!--=== Section Title ===-->
                    <div class="section-title text-center mb-60">
                        <span class="sub-title" data-aos="fade-down" data-aos-duration="800">Tim Kami</span>
                        <h2 class="text-anm">Dikerjakan oleh Tenaga Profesional &amp; Berpengalaman</h2>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-xl-4 col-md-6 col-sm-12">
                    <!--=== Bizzen Team Item ===-->
                    <div class="bizzen-team-item style-two mb-40" data-aos="fade-up" data-aos-duration="800">
                        <div class="member-image">
                            <img src="{{ asset('landing/images/innerpage/team/resized (10).png') }}" alt="Kurniawan">
                            <div class="hover-content">
                                <div class="social-box">
                                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                                    <a href="#"><i class="fab fa-instagram"></i></a>
                                    <a href="#"><i class="fab fa-whatsapp"></i></a>
                                </div>
                            </div>
                        </div>
                        <div class="member-info">
                            <h4><a href="{{ route('team.details', ['member' => 'kurniawan']) }}">Kurniawan</a></h4>
                            <span class="position">Founder &amp; Owner</span>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6 col-sm-12">
                    <!--=== Bizzen Team Item ===-->
                    <div class="bizzen-team-item style-two mb-40" data-aos="fade-up" data-aos-duration="1000">
                        <div class="member-image">
                            <img src="{{ asset('landing/images/innerpage/team/resized (11).png') }}" alt="Satria">
                            <div class="hover-content">
                                <div class="social-box">
                                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                                    <a href="#"><i class="fab fa-instagram"></i></a>
                                    <a href="#"><i class="fab fa-whatsapp"></i></a>
                                </div>
                            </div>
                        </div>
                        <div class="member-info">
                            <h4><a href="{{ route('team.details', ['member' => 'satria']) }}">Satria</a></h4>
                            <span class="position">Manajer Operasional</span>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6 col-sm-12">
                    <!--=== Bizzen Team Item ===-->
                    <div class="bizzen-team-item style-two mb-40" data-aos="fade-up" data-aos-duration="1200">
                        <div class="member-image">
                            <img src="{{ asset('landing/images/innerpage/team/team-img3.jpg') }}" alt="Maurix">
                            <div class="hover-content">
                                <div class="social-box">
                                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                                    <a href="#"><i class="fab fa-instagram"></i></a>
                                    <a href="#"><i class="fab fa-whatsapp"></i></a>
                                </div>
                            </div>
                        </div>
                        <div class="member-info">
                            <h4><a href="{{ route('team.details', ['member' => 'maurix']) }}">Maurix</a></h4>
                            <span class="position">Quality Control</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section><!--======  End Team Section  ======-->

    <!--======  Start Testimonial Section  ======-->
    <section class="bizzen-testimonial_three pt-115 pb-120">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <!--=== Section Title ===-->
                    <div class="section-title mb-60">
                        <span class="sub-title" data-aos="fade-up" data-aos-duration="800">Testimoni</span>
                        <h2 class="text-anm">Apa Kata Pelanggan Kami?</h2>
                    </div>
                </div>
                <div class="col-lg-6">
                    <!--=== Testimonial Arrows ===-->
                    <div class="testimonial-arrows mb-60" data-aos="fade-up" data-aos-duration="800"></div>
                </div>
            </div>
            <!--=== Testimonial Slider ===-->
            <div class="testimonial-slider-three" data-aos="fade-up" data-aos-duration="1000">
                <!-- Bizzen Testimonial Item -->
                <div class="bizzen-testimonial-item style-three">
                    <div class="testimonial-content">
                        <div class="quote-ratings-wrap">
                            <div class="quote">
                                <img src="{{ asset('landing/images/innerpage/testimonial/quote.png') }}" alt="quote">
                            </div>
                            <div class="ratings">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                        <p>“Sangat terbantu dengan sistem reservasi online-nya. Cucian dijemput tepat waktu, hasilnya bersih, rapi, dan wanginya awet banget!”</p>
                        <div class="author-thumb-item">
                            <div class="author-thumb">
                                <img src="{{ asset('landing/images/innerpage/testimonial/resized (2).png') }}" alt="Pelanggan Kurnia Laundry">
                            </div>
                            <div class="author-info">
                                <h5>Rina Wijaya</h5>
                                <span class="position">Ibu Rumah Tangga</span>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Bizzen Testimonial Item -->
                <div class="bizzen-testimonial-item style-three">
                    <div class="testimonial-content">
                        <div class="quote-ratings-wrap">
                            <div class="quote">
                                <img src="{{ asset('landing/images/innerpage/testimonial/quote.png') }}" alt="quote">
                            </div>
                            <div class="ratings">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                        <p>“Layanan ekspres 24 jam-nya benar-benar penyelamat saat butuh kemeja kerja cepat. Packing rapi dan tidak pernah ada pakaian yang tertukar.”</p>
                        <div class="author-thumb-item">
                            <div class="author-thumb">
                                <img src="{{ asset('landing/images/innerpage/testimonial/resized (3).png') }}" alt="Pelanggan Kurnia Laundry">
                            </div>
                            <div class="author-info">
                                <h5>Andi Saputra</h5>
                                <span class="position">Karyawan Swasta</span>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Bizzen Testimonial Item -->
                <div class="bizzen-testimonial-item style-three">
                    <div class="testimonial-content">
                        <div class="quote-ratings-wrap">
                            <div class="quote">
                                <img src="{{ asset('landing/images/innerpage/testimonial/quote.png') }}" alt="quote">
                            </div>
                            <div class="ratings">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star-half-alt"></i>
                            </div>
                        </div>
                        <p>“Harga transparan dan pelayanannya ramah. Cuci bed cover di sini hasilnya empuk dan harum, pasti jadi langganan terus.”</p>
                        <div class="author-thumb-item">
                            <div class="author-thumb">
                                <img src="{{ asset('landing/images/innerpage/testimonial/resized (3).png') }}" alt="Pelanggan Kurnia Laundry">
                            </div>
                            <div class="author-info">
                                <h5>Nadia Putri</h5>
                                <span class="position">Mahasiswa</span>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Bizzen Testimonial Item -->
                <div class="bizzen-testimonial-item style-three">
                    <div class="testimonial-content">
                        <div class="quote-ratings-wrap">
                            <div class="quote">
                                <img src="{{ asset('landing/images/innerpage/testimonial/quote.png') }}" alt="quote">
                            </div>
                            <div class="ratings">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                        <p>“Praktis banget buat yang sibuk. Tinggal reservasi dari HP, kurir datang jemput, dan besoknya pakaian sudah kembali rapi siap masuk lemari.”</p>
                        <div class="author-thumb-item">
                            <div class="author-thumb">
                                <img src="{{ asset('landing/images/innerpage/testimonial/resized (3).png') }}" alt="Pelanggan Kurnia Laundry">
                            </div>
                            <div class="author-info">
                                <h5>Fajar Nugroho</h5>
                                <span class="position">Wiraswasta</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section><!--======  End Testimonial Section  ======-->
@endsection