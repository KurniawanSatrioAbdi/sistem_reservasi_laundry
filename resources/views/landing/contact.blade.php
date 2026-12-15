@extends('landing.layouts.app')

@section('content')
    <!--======  Start Page Hero Section  ======-->
    <section class="page-hero bg_cover p-r z-1" style="background-image: url('{{ asset('landing/images/innerpage/bg/page-bg.png') }}');">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="page-content text-center">
                        <h1>Hubungi Kami</h1>
                        <ul>
                            <li><a href="{{ route('home') }}">Beranda</a></li>
                            <li>Kontak</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section><!--======  End Page Hero Section  ======-->

    <!--======  Start Contact Info Section  ======-->
    <section class="bizzen-contact-info-sec pt-105">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <!--=== Section Title ===-->
                    <div class="section-title text-center mb-50">
                        <h2>Informasi Kontak Kurnia Laundry</h2>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-xl-4 col-md-6 col-sm-12">
                    <!--=== Bizzen Info Box ===-->
                    <div class="bizzen-info-left-box mb-40">
                        <div class="icon">
                            <i class="far fa-map-marker-alt"></i>
                        </div>
                        <div class="content">
                            <h5>Alamat Kami</h5>
                            <p>Universitas PGRI Semarang, Jl. Sidodadi Timur No. 24, Karangtempel, Kec. Semarang Timur, Kota Semarang, Jawa Tengah 50232</p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6 col-sm-12">
                    <!--=== Bizzen Info Box ===-->
                    <div class="bizzen-info-left-box mb-40">
                        <div class="icon">
                            <i class="far fa-phone-alt"></i>
                        </div>
                        <div class="content">
                            <h5>Nomor Kontak</h5>
                            <p><span>Telepon / WA: <a href="tel:+6281234567890">+62 812-3456-7890</a></span></p>
                            <p><span>Email: <a href="mailto:kurnialaundry@gmail.com">kurnialaundry@gmail.com</a></span></p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6 col-sm-12">
                    <!--=== Bizzen Info Box ===-->
                    <div class="bizzen-info-left-box mb-40">
                        <div class="icon">
                            <i class="far fa-clock"></i>
                        </div>
                        <div class="content">
                            <h5>Jam Operasional</h5>
                            <p>Senin - Sabtu: 08:00 - 20:00 WIB</p>
                            <p>Minggu: 09:00 - 17:00 WIB</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section><!--======  End Contact Info Section  ======-->

    <!--======  Start Contact Section  ======-->
    <section class="bizzen-contact_two pt-80 pb-120">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-6 col-lg-10">
                    <!--=== Map Box ===-->
                    <div class="map-box mb-5 mb-xl-0" data-aos="fade-up" data-aos-duration="1300">
                        <iframe src="https://maps.google.com/maps?q=Universitas%20PGRI%20Semarang&t=&z=16&ie=UTF8&iwloc=&output=embed" loading="lazy" allowfullscreen="" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
                <div class="col-xl-6 col-lg-10">
                    <!--=== Contact Wrapper ===-->
                    <div class="contact-wrapper" data-aos="fade-left" data-aos-duration="1400">
                        <h2>Kirim Pesan</h2>
                        <form id="contact-form" class="contact-form" action="#" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <input type="text" class="form_control" placeholder="Nama Lengkap" name="name" required>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <input type="email" class="form_control" placeholder="Alamat Email" name="email" required>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <input type="text" class="form_control" placeholder="Nomor WhatsApp / Telepon" name="phone" required>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <textarea class="form_control" placeholder="Tulis pesan atau pertanyaan Anda..." name="message" rows="5" cols="8"></textarea>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <button type="submit" class="theme-btn style-one">Kirim Pesan <i class="far fa-arrow-right"></i></button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section><!--======  End Contact Section  ======-->
@endsection