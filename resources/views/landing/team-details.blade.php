@extends('landing.layouts.app')

@section('content')
    <!--======  Start Page Hero Section  ======-->
    <section class="page-hero bg_cover p-r z-1" style="background-image: url('{{ asset('landing/images/innerpage/bg/page-bg.jpg') }}');">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="page-content text-center">
                        <h1>Detail Profil Tim</h1>
                        <ul>
                            <li><a href="{{ url('/') }}">Beranda</a></li>
                            <li>Detail Tim</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section><!--======  End Page Hero Section  ======-->

    <!--======  Start Team Details Section  ======-->
    <section class="bizzen-team-details-sec pt-120 pb-100">
        <div class="container">
            <!--=== Team Details Wrapper ===-->
            <div class="team-details-wrapper">
                <div class="row justify-content-center">
                    <div class="col-xl-5 col-lg-8">
                        <!--=== Member Image ===-->
                        <div class="member-image sticky-widget mb-40">
                            <img src="{{ asset('landing/images/innerpage/team/team-single1.jpg') }}" alt="Kurniawan - Founder & Owner Kurnia Laundry">
                        </div>
                    </div>
                    <div class="col-xl-7 col-lg-8">
                        <!--=== Member Info ===-->
                        <div class="member-info">
                            <h4 class="title" data-aos="fade-up" data-aos-duration="1000">Halo, Saya Kurniawan</h4>
                            <span class="position" data-aos="fade-up" data-aos-duration="1200">Founder &amp; Owner Kurnia Laundry</span>
                            <p>
                                Berawal dari keinginan menghadirkan layanan cuci pakaian yang bersih, rapi, dan tepat waktu, saya mendirikan Kurnia Laundry dengan mengutamakan standar higienis serta kemudahan reservasi online bagi seluruh pelanggan.
                            </p>
                            <div class="member-info-list">
                                <div class="row g-xl-0">
                                    <div class="col-md-6">
                                        <!--=== Member Info Box ===-->
                                        <div class="bizzen-member-info-box" data-aos="fade-up" data-aos-duration="1000">
                                            <div class="icon">
                                                <i class="far fa-user"></i>
                                            </div>
                                            <div class="content">
                                                <span>Pengalaman</span>
                                                <h4>Lebih dari 5 Tahun</h4>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <!--=== Member Info Box ===-->
                                        <div class="bizzen-member-info-box" data-aos="fade-up" data-aos-duration="1200">
                                            <div class="icon">
                                                <i class="far fa-phone"></i>
                                            </div>
                                            <div class="content">
                                                <span>Nomor Telepon</span>
                                                <h4><a href="tel:+6281234567890">+62 812-3456-7890</a></h4>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <!--=== Member Info Box ===-->
                                        <div class="bizzen-member-info-box" data-aos="fade-up" data-aos-duration="1400">
                                            <div class="icon">
                                                <i class="far fa-envelope"></i>
                                            </div>
                                            <div class="content">
                                                <span>Alamat Email</span>
                                                <h4><a href="mailto:kurnialaundry@gmail.com">kurnialaundry@gmail.com</a></h4>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <!--=== Member Info Box ===-->
                                        <div class="bizzen-member-info-box" data-aos="fade-up" data-aos-duration="1400">
                                            <div class="icon">
                                                <i class="far fa-map-marker-alt"></i>
                                            </div>
                                            <div class="content">
                                                <span>Lokasi</span>
                                                <h4>Indonesia</h4>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--=== Social Box ===-->
                            <div class="social-box" data-aos="fade-up" data-aos-duration="1400">
                                <a href="#"><i class="fab fa-facebook-f"></i></a>
                                <a href="#"><i class="fab fa-instagram"></i></a>
                                <a href="#"><i class="fab fa-whatsapp"></i></a>
                            </div>
                            <!--=== Bizzen Content Box ===-->
                            <div class="bizzen-content-box" data-aos="fade-up" data-aos-duration="1600">
                                <h3>Pengalaman &amp; Komitmen</h3>
                                <p>
                                    Mengelola operasional laundry harian membutuhkan ketelitian tinggi mulai dari penyortiran bahan, pemilihan deterjen yang aman, hingga pengawasan kualitas sebelum pakaian dikemas dan diantar kembali kepada pelanggan.
                                </p>
                                <p>
                                    Bersama tim Kurnia Laundry, saya terus mengembangkan sistem pelayanan berbasis digital agar pelanggan dapat memesan layanan antar-jemput dan memantau status cucian secara transparan.
                                </p>
                                <ul class="check-list style-one mb-40">
                                    <li><i class="far fa-check"></i>Menerapkan standar higienis 1 mesin untuk 1 pelanggan.</li>
                                    <li><i class="far fa-check"></i>Pengawasan ketat pada setiap tahap pencucian dan setrika uap.</li>
                                    <li><i class="far fa-check"></i>Pengembangan layanan reservasi online dan pelacakan status cucian.</li>
                                    <li><i class="far fa-check"></i>Komitmen ketepatan waktu untuk layanan reguler maupun ekspres.</li>
                                </ul>
                            </div>
                            <!--=== Bizzen Content Box ===-->
                            <div class="bizzen-content-box" data-aos="fade-up" data-aos-duration="1800">
                                <h3>Keahlian Utama</h3>
                                <p>
                                    Fokus utama kami adalah menjaga kualitas perawatan berbagai jenis kain sekaligus memastikan pelayanan pelanggan berjalan cepat dan ramah.
                                </p>
                                <div class="bizzen-skill-list">
                                    <div class="bizzen-skill-item mb-20">
                                        <div class="progress-title">
                                            <h6>Manajemen Operasional Laundry <span>95%</span></h6>
                                        </div>
                                        <div class="progress">
                                            <div class="progress-bar" style="width: 95%;"></div>
                                        </div>
                                    </div>
                                    <div class="bizzen-skill-item mb-20">
                                        <div class="progress-title">
                                            <h6>Quality Control &amp; Perawatan Kain <span>90%</span></h6>
                                        </div>
                                        <div class="progress">
                                            <div class="progress-bar" style="width: 90%;"></div>
                                        </div>
                                    </div>
                                    <div class="bizzen-skill-item mb-20">
                                        <div class="progress-title">
                                            <h6>Layanan &amp; Kepuasan Pelanggan <span>95%</span></h6>
                                        </div>
                                        <div class="progress">
                                            <div class="progress-bar" style="width: 95%;"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section><!--======  End Team Details Section  ======-->

    <!--======  Start Team Contact Section  ======-->
    <section class="bizzen-team-contact gray-color pt-120 pb-120">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-7">
                    <!-- Section Title -->
                    <div class="section-title text-center mb-60">
                        <span class="sub-title" data-aos="fade-down" data-aos-duration="1000">Hubungi Kami Sekarang</span>
                        <h2 class="text-anm">Ada pertanyaan seputar layanan laundry?</h2>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <!-- Contact Form -->
                    <form class="contact-form" autocomplete="off" data-aos="fade-up" data-aos-duration="1200">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="text" class="form_control" placeholder="Nama Lengkap" name="name" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="email" class="form_control" placeholder="Alamat Email" name="email" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="text" class="form_control" placeholder="Subjek Pesan" name="subject" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="text" class="form_control" placeholder="Nomor WhatsApp / Telepon" name="phone" required>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <textarea class="form_control" name="message" placeholder="Tulis pesan atau pertanyaan Anda..." rows="9"></textarea>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="form-group text-center">
                                    <button class="theme-btn style-one">KIRIM PESAN <i class="far fa-arrow-right"></i></button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section><!--======  End Team Contact Section  ======-->
@endsection