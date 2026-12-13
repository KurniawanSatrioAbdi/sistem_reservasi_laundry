@extends('landing.layouts.app')
@section('content')
                <main>
                    <!--======  Start Hero Section  ======-->
                    <section class="bizzen-hero">
                        <!--=== Bizzen Hero ===-->
                        <div class="bizzen-hero_three">
                            <div class="shape shape-one"><img class="rotate360" src="{{ asset('landing/images/home-three/hero/shape1.png') }}" alt="shape"></div>
                            <div class="shape shape-two"><img class="rotate360" src="{{ asset('landing/images/home-three/hero/shape2.png') }}" alt="shape"></div>
                            <div class="container">
                                <div class="row align-items-center justify-content-center">
                                    <div class="col-xl-7 col-lg-10">
                                        <!--=== Hero Content ===-->
                                        <div class="hero-content">
                                            <span class="sub-title" data-aos="fade-down" data-aos-duration="1200">Kurnia Laundry - Bersih, Wangi, Tepat Waktu</span>
                                            <h1 class="text-anm">Cucian Bersih <span>Wangi</span> Tanpa Ribet</h1>
                                            <p data-aos="fade-up" data-aos-duration="1200">Serahkan cucian harian, selimut, sampai bed cover ke Kurnia Laundry. Dicuci higienis, disetrika rapi, dan bisa diantar jemput langsung ke rumah kamu.</p>
                                            <div class="hero-button d-flex flex-wrap gap-3" data-aos="fade-up" data-aos-duration="1400">
                                                <a href="#form-reservasi" class="theme-btn style-one">PESAN SEKARANG <i class="far fa-arrow-right"></i></a>
                                                <a href="{{ route('cek.status') }}" class="theme-btn style-two">CEK STATUS CUCIAN <i class="far fa-search"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-5 co-lg-8">
                                        <!--=== Hero Image Box ===-->
                                        <div class="hero-image-box">
                                            <div class="circle-shape"><img src="{{ asset('landing/images/home-three/hero/circle-shape.png') }}" alt="circle-shape"></div>
                                            <div class="bizzen-image text-center" data-aos="fade-down" data-aos-duration="1200">
                                                <img src="{{ asset('landing/images/home-three/hero/hero-img1.png') }}" alt="Kurnia Laundry">
                                            </div>
                                            <div class="arrow-shape"><img src="{{ asset('landing/images/home-three/hero/arrow.png') }}" alt="arrow"></div>
                                            <!--=== Bizzen Avatar Box ===-->
                                            <div class="bizzen-avatar-box" data-aos="fade-up" data-aos-duration="1200">
                                                <h6>Dipercaya ribuan pelanggan setia...</h6>
                                                <ul>
                                                    <li><img src="{{ asset('landing/images/home-three/hero/avatar-img1.png') }}" alt="avatar"></li>
                                                    <li><img src="{{ asset('landing/images/home-three/hero/avatar-img2.png') }}" alt="avatar"></li>
                                                    <li><img src="{{ asset('landing/images/home-three/hero/avatar-img3.png') }}" alt="avatar"></li>
                                                    <li><span>2k+</span></li>
                                                </ul>
                                            </div>
                                            <!--=== Bizzen Iconic Box ===-->
                                            <div class="bizzen-iconic-text-box" data-aos="fade-down" data-aos-duration="1200">
                                                <div class="icon">
                                                    <img src="{{ asset('landing/images/home-three/icon/icon1.svg') }}" alt="icon">
                                                </div>
                                                <div class="text">
                                                    <h3>99%</h3>
                                                    <p>Pelanggan Puas</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                    <!--======  Start Service Section  ======-->
                    <section class="bizzen-service_three">
                        <div class="service-overlay"></div>
                        <div class="container">
                            <div class="row">
                                @php
                                    $serviceIcons = [
                                        ['dark' => 'icon2.svg', 'white' => 'icon-wh-1.png'],
                                        ['dark' => 'icon3.svg', 'white' => 'icon-wh-3.png'],
                                        ['dark' => 'icon4.svg', 'white' => 'icon-wh-3.png'],
                                        ['dark' => 'icon5.svg', 'white' => 'icon-wh-4.png'],
                                    ];
                                @endphp
                                @forelse ($layanans as $index => $layanan)
                                    @php
                                        $iconSet = $serviceIcons[$index % count($serviceIcons)];
                                    @endphp
                                    <div class="col-xl-3 col-md-6 col-sm-12">
                                        <!--=== Bizzzen Service Item ===-->
                                        <div class="bizzen-service-item style-three mb-60" data-aos="fade-up" data-aos-duration="{{ 1000 + ($index % 4) * 200 }}">
                                            <div class="hover-shape">
                                                <img src="{{ asset('landing/images/home-three/icon/hover-icon.png') }}" alt="hover icon">
                                            </div>
                                            <div class="icon">
                                                <img src="{{ asset('landing/images/home-three/icon/' . $iconSet['dark']) }}" class="dark-icon" alt="icon">
                                                <img src="{{ asset('landing/images/home-three/icon/' . $iconSet['white']) }}" class="white-icon" alt="icon">
                                            </div>
                                            <div class="content">
                                                <h4><a href="#form-reservasi" onclick="pilihLayanan({{ $layanan->id }})">{{ $layanan->nama_layanan }}</a></h4>
                                                <p>Rp {{ number_format($layanan->harga, 0, ',', '.') }} / {{ $layanan->satuan }} &bull; Estimasi selesai {{ $layanan->estimasi_hari }} hari.</p>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-12 text-center mb-60">
                                        <p class="text-white">Belum ada layanan aktif tersedia saat ini.</p>
                                    </div>
                                @endforelse
                            </div>
                            <!--=== Avatar Ratings Box ===-->
                            <div class="avatar-ratings-wrapper">
                                <div class="row">
                                    <div class="col-lg-7">
                                        <!--=== Avatar Text ===-->
                                        <div class="avatar-text" data-aos="fade-up" data-aos-duration="1000">
                                            <div class="bizzen-avatar-box-two">
                                                <ul>
                                                    <li><img src="{{ asset('landing/images/home-three/service/avatar-img1.png') }}" alt="avatar"></li>
                                                    <li><img src="{{ asset('landing/images/home-three/service/avatar-img2.png') }}" alt="avatar"></li>
                                                    <li><img src="{{ asset('landing/images/home-three/service/avatar-img3.png') }}" alt="avatar"></li>
                                                    <li><img src="{{ asset('landing/images/home-three/service/avatar-img4.png') }}" alt="avatar"></li>
                                                </ul>
                                            </div>
                                            <h6>Sudah ribuan pelanggan puas dengan layanan kami. <a href="{{ url('/contact') }}">Yuk, Coba Sekarang</a></h6>
                                        </div>
                                    </div>
                                    <div class="col-lg-5">
                                        <!--=== Ratings Box ===-->
                                        <div class="rating-box" data-aos="fade-up" data-aos-duration="1200">
                                            <div class="image">
                                                <img src="{{ asset('landing/images/home-three/service/clutch-image.png') }}" alt="logo">
                                            </div>
                                            <div class="ratings-text">
                                                <div class="ratings">
                                                    <span>4.9 / 5</span>
                                                    <i class="fas fa-star"></i>
                                                    <i class="fas fa-star"></i>
                                                    <i class="fas fa-star"></i>
                                                    <i class="fas fa-star"></i>
                                                    <i class="fas fa-star"></i>
                                                </div>
                                                <p>Rating pelanggan Kurnia Laundry</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div><!--======  End Service Section  ======-->
                        <!--=== Bizzen Discussion Box ===-->
                        <div class="bizzen-discussion bg_cover pt-70 pb-60" style="background-image: url(/landing/images/home-three/bg/discussion-bg.jpg);">
                            <div class="container">
                                <div class="row">
                                    <div class="col-lg-8">
                                        <!--=== Section Title ===-->
                                        <div class="section-title text-center text-lg-start" data-aos="fade-up" data-aos-duration="1000">
                                            <h2><span class="thin">Cucian</span> <span class="text">Numpuk? Serahkan ke Kami</span></h2>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <!--=== Text Box ===-->
                                        <div class="text-box text-center text-lg-start" data-aos="fade-up" data-aos-duration="1200">
                                            <h2>5.000+ kg <span>Cucian Tiap Bulan</span></h2>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                    <!--======  Start Who We Section  ======-->
                    <section class="bizzen-we_two pt-120 pb-120">
                        <div class="container">
                            <div class="row justify-content-center">
                                <div class="col-xl-5 col-lg-10">
                                    <!--=== Bizzen Image Box ===-->
                                    <div class="bizzen-image-box mb-5 mb-xl-0">
                                        <div class="bizzen-image image-one" data-aos="fade-up" data-aos-duration="1000">
                                            <img src="{{ asset('landing/images/home-three/gallery/who-we.jpg') }}" alt="">
                                        </div>
                                        <div class="bizzen-image image-two" data-aos="fade-up" data-aos-duration="1200">
                                            <img src="{{ asset('landing/images/home-three/gallery/who-we2.jpg') }}" alt="">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-7 col-lg-10">
                                    <!--=== Bizzen Content Box ===-->
                                    <div class="bizzen-content-box">
                                        <!--=== Section Title ===-->
                                        <div class="section-title mb-30">
                                            <span class="sub-title" data-aos="fade-down" data-aos-duration="1000">TENTANG KAMI</span>
                                            <h2 class="text-anm">Laundry Terpercaya untuk Keluarga Kamu</h2>
                                        </div>
                                        <div class="content-wrap">
                                            <p data-aos="fade-up" data-aos-duration="1200">Kurnia Laundry hadir untuk membantu kamu yang sibuk. Kami memakai deterjen yang aman untuk kulit, mesin cuci modern, dan proses kerja yang rapi supaya setiap pakaian kembali dalam kondisi bersih, wangi, dan awet.</p>
                                            <div class="bizzen-iconic-left-box style-one mb-30" data-aos="fade-up" data-aos-duration="1400">
                                                <div class="icon">
                                                    <img src="{{ asset('landing/images/innerpage/icon/icon-15.svg') }}" alt="icon">
                                                </div>
                                                <div class="content">
                                                    <h3>Antar Jemput Gratis</h3>
                                                    <p>Tidak perlu keluar rumah, kurir kami siap mengambil dan mengantar cucian ke alamat kamu.</p>
                                                </div>
                                            </div>
                                            <div class="bizzen-text-box" data-aos="fade-up" data-aos-duration="1600">
                                                <div class="number">2K+</div>
                                                <div class="text">Pelanggan yang sudah kami layani</div>
                                            </div>
                                        </div>
                                        <div class="bizzen-button mt-30" data-aos="fade-up" data-aos-duration="1800">
                                            <a href="{{ url('/about') }}" class="theme-btn style-one">SELENGKAPNYA<i class="far fa-arrow-right"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section><!--======  End Who We Section  ======-->
                    <!--======  Start Features Section  ======-->
                    <section class="bizzen-features_two pt-115 pb-80 bg_cover" style="background-image: url(/landing/images/home-three/bg/features-bg.jpg);">
                        <!--=== Bizzen BG ===-->
                        <div class="bizzen-features-bg bg_cover" style="background-image: url(/landing/images/home-three/gallery/features-img.jpg);">
                            <div class="bizzen-ratings-box">
                                <h3>4.98</h3>
                                <div class="ratings">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="far fa-star"></i>
                                </div>
                                <p>Laundry favorit pelanggan</p>
                            </div>
                        </div>
                        <div class="container">
                            <div class="row">
                                <div class="col-xl-7">
                                    <!--=== Bizzen Content Box ===-->
                                    <div class="bizzen-content-box">
                                        <div class="section-title text-white mb-40">
                                            <span class="sub-title" data-aos="fade-down" data-aos-duration="1000">KENAPA KURNIA LAUNDRY</span>
                                            <h2 class="text-anm">Cucian Beres, Hidup Lebih Santai</h2>
                                        </div>
                                    </div>
                                    <!--=== Bizzen Features List ===-->
                                    <div class="bizzen-features-list">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <!--=== Bizzen Features Item ===-->
                                                <div class="bizzen-features-item style-two mb-35" data-aos="fade-up" data-aos-duration="1000">
                                                    <div class="icon">
                                                        <img src="{{ asset('landing/images/home-three/icon/check.png') }}" alt="check">
                                                    </div>
                                                    <div class="content">
                                                        <h4>Higienis</h4>
                                                        <p>Pakaian dipisah per jenis dan warna, dicuci dengan deterjen aman.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <!--=== Bizzen Features Item ===-->
                                                <div class="bizzen-features-item style-two mb-35" data-aos="fade-up" data-aos-duration="1200">
                                                    <div class="icon">
                                                        <img src="{{ asset('landing/images/home-three/icon/check.png') }}" alt="check">
                                                    </div>
                                                    <div class="content">
                                                        <h4>Tepat Waktu</h4>
                                                        <p>Cucian selesai sesuai janji, ada pilihan layanan express.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <!--=== Bizzen Features Item ===-->
                                                <div class="bizzen-features-item style-two mb-35" data-aos="fade-up" data-aos-duration="1400">
                                                    <div class="icon">
                                                        <img src="{{ asset('landing/images/home-three/icon/check.png') }}" alt="check">
                                                    </div>
                                                    <div class="content">
                                                        <h4>Harga Jelas</h4>
                                                        <p>Tarif transparan per kilo, tanpa biaya tersembunyi.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <!--=== Bizzen Features Item ===-->
                                                <div class="bizzen-features-item style-two mb-35" data-aos="fade-up" data-aos-duration="1800">
                                                    <div class="icon">
                                                        <img src="{{ asset('landing/images/home-three/icon/check.png') }}" alt="check">
                                                    </div>
                                                    <div class="content">
                                                        <h4>Garansi Cuci Ulang</h4>
                                                        <p>Kalau belum bersih atau ada yang kurang, kami cuci ulang gratis.</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section><!--======  End Features Section  ======-->
                    <!--======  Start Project Section  ======-->
                    <section class="bizzen-project_three pt-115 pb-120">
                        <div class="container">
                            <div class="row justify-content-center">
                                <div class="col-lg-7">
<!--=== Section Title ===-->
                                    <div class="section-title text-center mb-60">
                                        <span class="sub-title" data-aos="fade-down" data-aos-duration="1000">LAYANAN KAMI</span>
                                        <h2 class="text-anm">Semua Kebutuhan Laundry dalam Satu Tempat</h2>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--=== Project Slider ===-->
                        <div class="project-slider">
                            <!--=== Bizzen Project Item ===-->
                            <div class="bizzen-project-item style-three">
                                <div class="project-thumbnail" style="border: 1px solid #e2e8f0; border-radius: 12px; overflow: hidden;">
                                    <img src="{{ asset('landing/images/home-three/project/project-img1.jpg') }}" alt="Cuci Kiloan">
                                    <div class="hover-overlay"></div>
                                    <div class="hover-content">
                                        <div class="project-content">
                                            <div class="content">
                                                <a href="#">Harian</a>
                                                <h4><a href="{{ url('/service-details') }}">Cuci Kiloan</a></h4>
                                            </div>
                                            <div class="icon-button">
                                                <a href="{{ url('/service-details') }}" class="icon-btn"><i class="far fa-arrow-right"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--=== Bizzen Project Item ===-->
                            <div class="bizzen-project-item style-three">
                                <div class="project-thumbnail" style="border: 1px solid #e2e8f0; border-radius: 12px; overflow: hidden;">
                                    <img src="{{ asset('landing/images/home-three/project/project-img2.jpg') }}" alt="Cuci Setrika">
                                    <div class="hover-overlay"></div>
                                    <div class="hover-content">
                                        <div class="project-content">
                                            <div class="content">
                                                <a href="#">Harian</a>
                                                <h4><a href="{{ url('/service-details') }}">Cuci Setrika</a></h4>
                                            </div>
                                            <div class="icon-button">
                                                <a href="{{ url('/service-details') }}" class="icon-btn"><i class="far fa-arrow-right"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--=== Bizzen Project Item ===-->
                            <div class="bizzen-project-item style-three">
                                <div class="project-thumbnail" style="border: 1px solid #e2e8f0; border-radius: 12px; overflow: hidden;">
                                    <img src="{{ asset('landing/images/home-three/project/project-img3.jpg') }}" alt="Laundry Express">
                                    <div class="hover-overlay"></div>
                                    <div class="hover-content">
                                        <div class="project-content">
                                            <div class="content">
                                                <a href="#">Cepat</a>
                                                <h4><a href="{{ url('/service-details') }}">Laundry Express</a></h4>
                                            </div>
                                            <div class="icon-button">
                                                <a href="{{ url('/service-details') }}" class="icon-btn"><i class="far fa-arrow-right"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--=== Bizzen Project Item ===-->
                            <div class="bizzen-project-item style-three">
                                <div class="project-thumbnail" style="border: 1px solid #e2e8f0; border-radius: 12px; overflow: hidden;">
                                    <img src="{{ asset('landing/images/home-three/project/project-img4.jpg') }}" alt="Cuci Bed Cover">
                                    <div class="hover-overlay"></div>
                                    <div class="hover-content">
                                        <div class="project-content">
                                            <div class="content">
                                                <a href="#">Satuan</a>
                                                <h4><a href="{{ url('/service-details') }}">Bed Cover & Selimut</a></h4>
                                            </div>
                                            <div class="icon-button">
                                                <a href="{{ url('/service-details') }}" class="icon-btn"><i class="far fa-arrow-right"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--=== Bizzen Project Item ===-->
                            <div class="bizzen-project-item style-three">
                                <div class="project-thumbnail" style="border: 1px solid #e2e8f0; border-radius: 12px; overflow: hidden;">
                                    <img src="{{ asset('landing/images/home-three/project/project-img5.jpg') }}" alt="Cuci Sepatu">
                                    <div class="hover-overlay"></div>
                                    <div class="hover-content">
                                        <div class="project-content">
                                            <div class="content">
                                                <a href="#">Satuan</a>
                                                <h4><a href="{{ url('/service-details') }}">Cuci Sepatu & Tas</a></h4>
                                            </div>
                                            <div class="icon-button">
                                                <a href="{{ url('/service-details') }}" class="icon-btn"><i class="far fa-arrow-right"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--=== Bizzen Project Item ===-->
                            <div class="bizzen-project-item style-three">
                                <div class="project-thumbnail" style="border: 1px solid #e2e8f0; border-radius: 12px; overflow: hidden;">
                                    <img src="{{ asset('landing/images/home-three/project/project-img3.jpg') }}" alt="Cuci Gordyn">
                                    <div class="hover-overlay"></div>
                                    <div class="hover-content">
                                        <div class="project-content">
                                            <div class="content">
                                                <a href="#">Satuan</a>
                                                <h4><a href="{{ url('/service-details') }}">Gordyn & Karpet</a></h4>
                                            </div>
                                            <div class="icon-button">
                                                <a href="{{ url('/service-details') }}" class="icon-btn"><i class="far fa-arrow-right"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section><!--======  End Project Section  ======-->
                    <!--======  Start Process Section  ======-->
                    <section class="bizzen-process_two pt-115 pb-5 pb-lg-0">
                        <div class="container">
                            <div class="row align-items-end">
                                <div class="col-lg-6">
                                    <!--=== Section Title ===-->
                                    <div class="section-title mb-50">
                                        <span class="sub-title" data-aos="fade-down" data-aos-duration="1000">ALUR LAYANAN</span>
                                        <h2 class="text-anm">Cara Kerja Kurnia Laundry</h2>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <!--=== Text Box ===-->
                                    <div class="text-box float-lg-end mb-60" data-aos="fade-up" data-aos-duration="1000">
                                        <p>Cukup 4 langkah mudah, cucian kamu sudah kembali bersih dan wangi tanpa repot.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--=== Process Wrapper ===-->
                        <div class="process-wrapper pb-5 pb-lg-0">
                            <div class="row">
                                <div class="col-lg-3 col-md-6 col-sm-12 item-column">
                                    <!--=== Bizzen Process Item ===-->
                                    <div class="bizzen-process-item style-two" data-aos="fade-up" data-aos-duration="1000">
                                        <div class="content">
                                            <h4><span>01.</span> Pesan & Jemput</h4>
                                            <p>Hubungi kami lewat WhatsApp atau datang langsung. Kurir akan menjemput cucian ke alamat kamu.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-12 item-column">
                                    <!--=== Bizzen Process Item ===-->
                                    <div class="bizzen-process-item  style-two item-active" data-aos="fade-up" data-aos-duration="1200">
                                        <div class="content">
                                            <h4><span>02. </span>Timbang & Pilah</h4>
                                            <p>Cucian ditimbang, dicatat, lalu dipisah berdasarkan warna dan jenis kain.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-12 item-column">
                                    <!--=== Bizzen Process Item ===-->
                                    <div class="bizzen-process-item style-two" data-aos="fade-up" data-aos-duration="1400">
                                        <div class="content">
                                            <h4><span>03. </span>Cuci & Setrika</h4>
                                            <p>Dicuci dengan deterjen aman dan pewangi pilihan, dikeringkan, lalu disetrika rapi.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-12 item-column">
                                    <!--=== Bizzen Process Item ===-->
                                    <div class="bizzen-process-item style-two" data-aos="fade-up" data-aos-duration="1600">
                                        <div class="content">
                                            <h4><span>04. </span>Antar Kembali</h4>
                                            <p>Cucian dikemas rapi dan diantar kembali ke rumah kamu tepat waktu.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section><!--======  End Process Section  ======-->
                    <!--====== Start Pricing Section  ======-->
                    <section class="bizzen-pricing-_two pt-115 pb-120">
                        <div class="container">
                            <div class="row justify-content-center">
                                <div class="col-xl-7 col-lg-10">
                                    <!--=== Section Title  ===-->
                                    <div class="section-title text-center mb-60">
                                        <span class="sub-title">DAFTAR HARGA</span>
                                        <h2 class="text-anm">Harga Terjangkau, Hasil Maksimal</h2>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-12">
                                    <!--=== Pricing Wrapper  ===-->
                                    <div class="pricing-wrapper" data-aos="fade-up" data-aos-duration="1200">
                                        <div class="table-responsive">
                                            <div class="table-area">
                                                <div class="bizzen-pricing-item style-two">
                                                    <!--=== Pricing Header  ===-->
                                                    <div class="pricing-header-wrap">
                                                        <div class="pricing-title">
                                                            <a href="#form-reservasi" class="book-call-widget">
                                                                <div class="thumb">
                                                                    <img src="{{ asset('landing/images/home-three/gallery/support.jpg') }}" alt="admin">
                                                                </div>
                                                                <div class="content">
                                                                    <h6>Pesan Online</h6>
                                                                </div>
                                                            </a>
                                                        </div>
                                                        @forelse ($layanans as $index => $layanan)
                                                            <div class="pricing-header {{ $index === 1 ? 'bg-active' : '' }}">
                                                                <span class="plan">{{ $layanan->nama_layanan }}</span>
                                                                <h2 class="price">
                                                                    <span class="currency">Rp</span>{{ number_format($layanan->harga, 0, ',', '.') }}<span class="duration">/{{ $layanan->satuan }}</span>
                                                                </h2>
                                                                <div class="pricing-button">
                                                                    <a href="#form-reservasi" onclick="pilihLayanan({{ $layanan->id }})" class="theme-btn style-two">Pesan</a>
                                                                </div>
                                                            </div>
                                                        @empty
                                                            <div class="pricing-header">
                                                                <span class="plan">Belum ada paket layanan</span>
                                                            </div>
                                                        @endforelse
                                                    </div>
                                                    <!--=== Pricing Body  ===-->
                                                    <div class="pricing-body">
                                                        <!--=== Pricing Body Item  ===-->
                                                        <div class="pricing-body-item">
                                                            <div class="pricing-title">Satuan Hitung</div>
                                                            @foreach ($layanans as $index => $layanan)
                                                                <div class="pricing-list {{ $index === 1 ? 'bg-active' : '' }}">{{ $layanan->satuan }}</div>
                                                            @endforeach
                                                        </div>
                                                        <!--=== Pricing Body Item  ===-->
                                                        <div class="pricing-body-item">
                                                            <div class="pricing-title">Estimasi Selesai</div>
                                                            @foreach ($layanans as $index => $layanan)
                                                                <div class="pricing-list {{ $index === 1 ? 'bg-active' : '' }}">{{ $layanan->estimasi_hari }} Hari</div>
                                                            @endforeach
                                                        </div>
                                                        <!--=== Pricing Body Item  ===-->
                                                        <div class="pricing-body-item">
                                                            <div class="pricing-title">Dicuci dengan deterjen aman</div>
                                                            @foreach ($layanans as $index => $layanan)
                                                                <div class="pricing-list {{ $index === 1 ? 'bg-active' : '' }}"><i class="fas fa-check-circle"></i></div>
                                                            @endforeach
                                                        </div>
                                                        <!--=== Pricing Body Item  ===-->
                                                        <div class="pricing-body-item">
                                                            <div class="pricing-title">Pewangi pilihan</div>
                                                            @foreach ($layanans as $index => $layanan)
                                                                <div class="pricing-list {{ $index === 1 ? 'bg-active' : '' }}"><i class="fas fa-check-circle"></i></div>
                                                            @endforeach
                                                        </div>
                                                        <!--=== Pricing Body Item  ===-->
                                                        <div class="pricing-body-item">
                                                            <div class="pricing-title">Antar jemput tersedia</div>
                                                            @foreach ($layanans as $index => $layanan)
                                                                <div class="pricing-list {{ $index === 1 ? 'bg-active' : '' }}"><i class="fas fa-check-circle"></i></div>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section><!--====== End Pricing Section  ======-->
                    <!--====== Start Reservasi Online Section ======-->
                    <section id="form-reservasi" class="bizzen-contact_two pt-80 pb-120">
                        <div class="container">
                            <div class="row justify-content-center">
                                <div class="col-xl-7 col-lg-10">
                                    <div class="section-title text-center mb-50">
                                        <span class="sub-title">RESERVASI ONLINE</span>
                                        <h2 class="text-anm">Pesan Laundry Sekarang</h2>
                                    </div>
                                </div>
                            </div>
                            <div class="row justify-content-center align-items-start">
                                <div class="col-xl-5 col-lg-10 mb-5 mb-xl-0">
                                    <div class="contact-wrapper p-4 p-md-5 mb-4" style="background: #f7f7f7; border-radius: 12px;">
                                        <h3 class="mb-3">Sudah Punya Kode Reservasi?</h3>
                                        <p class="mb-4">Pantau status cucian Anda secara langsung (Menunggu Konfirmasi, Dijemput, Dicuci, hingga Selesai) menggunakan kode reservasi.</p>
                                        <form action="{{ route('cek.status') }}" method="GET">
                                            <div class="form-group mb-3">
                                                <input type="text" name="kode" class="form_control" placeholder="Masukkan Kode (contoh: RSV-{{ now()->format('Ymd') }}-001)" required>
                                            </div>
                                            <button type="submit" class="theme-btn style-one w-100">CEK STATUS CUCIAN <i class="far fa-search"></i></button>
                                        </form>
                                    </div>
                                    <div class="bizzen-info-left-box mb-3">
                                        <div class="icon">
                                            <i class="far fa-clock"></i>
                                        </div>
                                        <div class="content">
                                            <h5>Jam Operasional</h5>
                                            <p>Senin - Minggu: 07:00 - 21:00 WIB</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-7 col-lg-10">
                                    <div class="contact-wrapper p-4 p-md-5" style="background: #ffffff; border: 1px solid #e9ecef; border-radius: 12px;">
                                        <h3 class="mb-2">Form Pemesanan Laundry</h3>
                                        <p class="mb-4">Isi data di bawah ini untuk penjemputan kurir atau datang langsung ke outlet kami.</p>

                                        @if (session('reservasi_sukses'))
                                            <div class="alert alert-success mb-4" role="alert">
                                                <h5 class="mb-1"><i class="fas fa-check-circle me-1"></i> Reservasi Berhasil Dikirim!</h5>
                                                <p class="mb-2">
                                                    Kode Reservasi Anda: <strong class="fs-5">{{ session('reservasi_sukses') }}</strong><br>
                                                    Simpan kode ini untuk memantau status cucian Anda. Admin kami akan segera mengonfirmasi pesanan Anda.
                                                </p>
                                                <a href="{{ route('cek.status', ['kode' => session('reservasi_sukses')]) }}" class="btn btn-sm btn-success">
                                                    <i class="fas fa-search me-1"></i> Cek Status Cucian Sekarang
                                                </a>
                                            </div>
                                        @endif

                                        @if ($errors->any())
                                            <div class="alert alert-danger mb-4" role="alert">
                                                <strong>Mohon periksa kembali input Anda:</strong>
                                                <ul class="mb-0 mt-1">
                                                    @foreach ($errors->all() as $error)
                                                        <li>{{ $error }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif

                                        <form class="contact-form" action="{{ route('reservations.store') }}" method="POST">
                                            @csrf
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group mb-3">
                                                        <label class="form-label fw-semibold">Nama Lengkap *</label>
                                                        <input type="text" class="form_control" name="nama_pelanggan" value="{{ old('nama_pelanggan') }}" placeholder="Nama Anda" required>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group mb-3">
                                                        <label class="form-label fw-semibold">Nomor WhatsApp *</label>
                                                        <input type="text" class="form_control" name="no_wa" value="{{ old('no_wa') }}" placeholder="0812xxxxxxxx" required>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group mb-3">
                                                        <label class="form-label fw-semibold">Pilih Paket Layanan *</label>
                                                        <select name="layanan_id" id="landing_layanan_id" class="form_control" required>
                                                            <option value="">-- Pilih Paket Layanan --</option>
                                                            @foreach ($layanans as $layanan)
                                                                <option value="{{ $layanan->id }}" {{ old('layanan_id') == $layanan->id ? 'selected' : '' }}>
                                                                    {{ $layanan->nama_layanan }} - Rp {{ number_format($layanan->harga, 0, ',', '.') }}/{{ $layanan->satuan }} ({{ $layanan->estimasi_hari }} hari)
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group mb-3">
                                                        <label class="form-label fw-semibold">Jenis Pengantaran *</label>
                                                        <select name="jenis_pengantaran" class="form_control" required>
                                                            <option value="pickup_delivery" {{ old('jenis_pengantaran', 'pickup_delivery') === 'pickup_delivery' ? 'selected' : '' }}>Antar Jemput Kurir (Pickup &amp; Delivery)</option>
                                                            <option value="drop_off" {{ old('jenis_pengantaran') === 'drop_off' ? 'selected' : '' }}>Antar Sendiri ke Outlet (Drop Off)</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group mb-3">
                                                        <label class="form-label fw-semibold">Tanggal Jemput / Masuk *</label>
                                                        <input type="date" class="form_control" name="tanggal_jemput" min="{{ now()->format('Y-m-d') }}" value="{{ old('tanggal_jemput', now()->format('Y-m-d')) }}" required>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group mb-3">
                                                        <label class="form-label fw-semibold">Pilih Jam *</label>
                                                        <select name="jam_jemput" class="form_control" required>
                                                            <option value="08:00 - 10:00" {{ old('jam_jemput') === '08:00 - 10:00' ? 'selected' : '' }}>08:00 - 10:00 WIB</option>
                                                            <option value="10:00 - 12:00" {{ old('jam_jemput', '10:00 - 12:00') === '10:00 - 12:00' ? 'selected' : '' }}>10:00 - 12:00 WIB</option>
                                                            <option value="13:00 - 15:00" {{ old('jam_jemput') === '13:00 - 15:00' ? 'selected' : '' }}>13:00 - 15:00 WIB</option>
                                                            <option value="15:00 - 17:00" {{ old('jam_jemput') === '15:00 - 17:00' ? 'selected' : '' }}>15:00 - 17:00 WIB</option>
                                                            <option value="17:00 - 19:00" {{ old('jam_jemput') === '17:00 - 19:00' ? 'selected' : '' }}>17:00 - 19:00 WIB</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <div class="form-group mb-3">
                                                        <label class="form-label fw-semibold">Alamat Lengkap *</label>
                                                        <textarea class="form_control" name="alamat" rows="2" placeholder="Tulis alamat lengkap beserta patokan untuk penjemputan kurir" required>{{ old('alamat') }}</textarea>
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <div class="form-group mb-4">
                                                        <label class="form-label fw-semibold">Catatan Tambahan (Opsional)</label>
                                                        <textarea class="form_control" name="catatan" rows="2" placeholder="Contoh: Pisahkan pakaian putih, pilih pewangi lavender">{{ old('catatan') }}</textarea>
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <button type="submit" class="theme-btn style-one">KIRIM RESERVASI <i class="far fa-arrow-right"></i></button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section><!--====== End Reservasi Online Section ======-->
                    <script>
                        function pilihLayanan(id) {
                            var select = document.getElementById('landing_layanan_id');
                            if (select) {
                                select.value = id;
                            }
                        }
                        @if ($errors->any())
                            document.addEventListener('DOMContentLoaded', function () {
                                var target = document.getElementById('form-reservasi');
                                if (target) {
                                    target.scrollIntoView({ behavior: 'smooth' });
                                }
                            });
                        @endif
                    </script>
                    <!--======  Start Faq Section  ======-->
                    <section class="bizzen-faq_one bg_cover pt-120 pb-70" style="background-image: url(/landing/images/home-three/bg/faq-bg.jpg);">
                        <div class="container">
                            <div class="row align-items-center justify-content-center">
                                <div class="col-xl-6 col-lg-10">
                                    <!--=== Bizzen Content Box ===-->
                                    <div class="bizzen-content-box mb-50">
                                        <!--=== Section Title ===-->
                                        <div class="section-title text-white mb-40">
                                            <span class="sub-title" data-aos="fade-down" data-aos-duration="1000">FAQ</span>
                                            <h2 class="text-anm">Pertanyaan yang Sering Ditanyakan</h2>
                                        </div>
                                        <!--=== Accordion ===-->
                                        <div class="accordion" id="accordionOne">
                                            <!--=== Accordion Card ===-->
                                            <div class="accordion-card style-one mb-25" data-aos="fade-up" data-aos-duration="1000">
                                                <div class="accordion-header">
                                                    <h6 class="accordion-title" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="false">
                                                        Berapa lama cucian selesai?
                                                    </h6>
                                                </div>
                                                <div id="collapse1" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                                                    <div class="accordion-content">
                                                        <p>Layanan reguler selesai dalam 2 sampai 3 hari. Untuk layanan express, cucian bisa selesai dalam hitungan jam.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <!--=== Accordion Card ===-->
                                            <div class="accordion-card style-one mb-25" data-aos="fade-up" data-aos-duration="1200">
                                                <div class="accordion-header">
                                                    <h6 class="accordion-title" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="true">
                                                        Apakah ada layanan antar jemput?
                                                    </h6>
                                                </div>
                                                <div id="collapse2" class="accordion-collapse collapse show" data-bs-parent="#accordionOne">
                                                    <div class="accordion-content">
                                                        <p>Ada. Kurir kami menjemput dan mengantar cucian ke alamat kamu sesuai jangkauan area layanan.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <!--=== Accordion Card ===-->
                                            <div class="accordion-card style-one mb-25" data-aos="fade-up" data-aos-duration="1400">
                                                <div class="accordion-header">
                                                    <h6 class="accordion-title" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="false">
                                                        Bagaimana kalau pakaian rusak atau hilang?
                                                    </h6>
                                                </div>
                                                <div id="collapse3" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                                                    <div class="accordion-content">
                                                        <p>Setiap cucian kami catat dan periksa. Jika terjadi masalah, segera hubungi kami dan akan kami tangani sesuai ketentuan layanan.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <!--=== Accordion Card ===-->
                                            <div class="accordion-card style-one mb-25" data-aos="fade-up" data-aos-duration="1600">
                                                <div class="accordion-header">
                                                    <h6 class="accordion-title" data-bs-toggle="collapse" data-bs-target="#collapse4" aria-expanded="false">
                                                        Bisa cuci selimut dan bed cover?
                                                    </h6>
                                                </div>
                                                <div id="collapse4" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                                                    <div class="accordion-content">
                                                        <p>Bisa. Kami melayani cuci satuan untuk selimut, bed cover, gordyn, jaket, sepatu, dan tas.</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-6 col-lg-10">
                                    <!--=== Bizzen Image ===-->
                                    <div class="bizzen-image mb-50" data-aos="fade-up" data-aos-duration="1000">
                                        <img src="{{ asset('landing/images/home-three/faq/faq-img1.jpg') }}" alt="faq image">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section><!--======  End Faq Section  ======-->
                    <!--======  Start Blog Section  ======-->
                    <section class="bizzen-blog-sec pt-115 pb-80">
                        <div class="container">
                            <div class="row justify-content-center">
                                <div class="col-xl-7">
                                    <!--=== Section Title ===-->
                                    <div class="section-title text-center mb-60">
                                        <span class="sub-title" data-aos="fade-up" data-aos-duration="1000">TIPS & INFO</span>
                                        <h2 class="text-anm">Tips Merawat Pakaian Kesayangan</h2>
                                    </div>
                                </div>
                            </div>
                            <div class="row justify-content-center">
                                <div class="col-xl-4 col-md-6 col-sm-12">
                                    <!--=== Blog Post Item ===-->
                                    <div class="bizzen-blog-post-item style-three mb-40" data-aos="fade-up" data-aos-duration="1000">
                                        <div class="post-thumbnail">
                                            <img src="{{ asset('landing/images/home-three/blog/blog-img1.jpg') }}" alt="Post Thumbnail">
                                            <div class="date">21 <span>juli</span></div>
                                        </div>
                                        <div class="post-content">
                                            <div class="post-meta">
                                                <span><i class="far fa-user"></i>Oleh Admin</span>
                                                <span><i class="far fa-comments"></i>(03) Komentar</span>
                                            </div>
                                            <h4 class="title"><a href="{{ url('/news-details') }}">Cara Mencuci Pakaian Putih Agar Tidak Kusam</a></h4>
                                            <p>Pisahkan pakaian putih dari pakaian berwarna dan jangan terlalu lama merendamnya supaya tetap cerah.</p>
                                            <a href="{{ url('/news-details') }}" class="read-more style-one">BACA SELENGKAPNYA <i class="far fa-arrow-right"></i></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-md-6 col-sm-12">
                                    <!--=== Blog Post Item ===-->
                                    <div class="bizzen-blog-post-item style-three mb-40" data-aos="fade-up" data-aos-duration="1200">
                                        <div class="post-thumbnail">
                                            <img src="{{ asset('landing/images/home-three/blog/blog-img2.jpg') }}" alt="Post Thumbnail">
                                            <div class="date">21 <span>juli</span></div>
                                        </div>
                                        <div class="post-content">
                                            <div class="post-meta">
                                                <span><i class="far fa-user"></i>Oleh Admin</span>
                                                <span><i class="far fa-comments"></i>(03) Komentar</span>
                                            </div>
                                            <h4 class="title"><a href="{{ url('/news-details') }}">Kenapa Bed Cover Perlu Dicuci Rutin</a></h4>
                                            <p>Bed cover menyimpan debu dan tungau. Cuci setiap 1 sampai 2 bulan sekali agar tidur lebih nyaman.</p>
                                            <a href="{{ url('/news-details') }}" class="read-more style-one">BACA SELENGKAPNYA <i class="far fa-arrow-right"></i></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-md-6 col-sm-12">
                                    <!--=== Blog Post Item ===-->
                                    <div class="bizzen-blog-post-item style-three mb-40" data-aos="fade-up" data-aos-duration="1400">
                                        <div class="post-thumbnail">
                                            <img src="{{ asset('landing/images/home-three/blog/blog-img3.jpg') }}" alt="Post Thumbnail">
                                            <div class="date">21 <span>juli</span></div>
                                        </div>
                                        <div class="post-content">
                                            <div class="post-meta">
                                                <span><i class="far fa-user"></i>Oleh Admin</span>
                                                <span><i class="far fa-comments"></i>(03) Komentar</span>
                                            </div>
                                            <h4 class="title"><a href="{{ url('/news-details') }}">Membaca Label Perawatan di Baju Kamu</a></h4>
                                            <p>Simbol di label baju menunjukkan suhu cuci dan cara perawatan yang tepat supaya kain awet.</p>
                                            <a href="{{ url('/news-details') }}" class="read-more style-one">BACA SELENGKAPNYA <i class="far fa-arrow-right"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section><!--======  End Blog Section  ======-->
                </main>
@endsection