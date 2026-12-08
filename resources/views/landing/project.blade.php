@extends('landing.layouts.app')

@section('content')
    <!--======  Start Page Hero Section  ======-->
    <section class="page-hero bg_cover p-r z-1" style="background-image: url('{{ asset('landing/images/innerpage/bg/page-bg.jpg') }}');">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="page-content text-center">
                        <h1>Galeri &amp; Hasil Pengerjaan Kami</h1>
                        <ul>
                            <li><a href="{{ url('/') }}">Beranda</a></li>
                            <li>Galeri</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section><!--======  End Page Hero Section  ======-->

    <!--======  Start Project Section  ======-->
    <section class="bizzen-project-sec pt-120 pb-90">
        <div class="container-fluid">
            <div class="row">
                <div class="col-xl-5">
                    <!--=== Bizzen Project Item ===-->
                    <div class="bizzen-project-item style-four mb-30" data-aos="fade-up" data-aos-duration="800">
                        <div class="project-thumbnail">
                            <img src="{{ asset('landing/images/innerpage/project/project-img1.jpg') }}" alt="Cuci Komplit dan Setrika Uap">
                            <div class="hover-content">
                                <div class="project-content">
                                    <h4><a href="{{ url('/project-details') }}">Cuci Komplit &amp; Setrika Uap</a></h4>
                                    <div class="category-button">
                                        <a href="#">Kiloan</a>
                                        <a href="#">Setrika Uap</a>
                                        <a href="#">Higienis</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-7">
                    <div class="row">
                        <div class="col-lg-6">
                            <!--=== Bizzen Project Item ===-->
                            <div class="bizzen-project-item style-four mb-30" data-aos="fade-up" data-aos-duration="1000">
                                <div class="project-thumbnail">
                                    <img src="{{ asset('landing/images/innerpage/project/project-img2.jpg') }}" alt="Perawatan Bed Cover dan Selimut">
                                    <div class="hover-content">
                                        <div class="project-content">
                                            <h4><a href="{{ url('/project-details') }}">Perawatan Bed Cover &amp; Selimut</a></h4>
                                            <div class="category-button">
                                                <a href="#">Satuan</a>
                                                <a href="#">Bed Cover</a>
                                                <a href="#">Wangi</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <!--=== Bizzen Project Item ===-->
                            <div class="bizzen-project-item style-four mb-30" data-aos="fade-up" data-aos-duration="1200">
                                <div class="project-thumbnail">
                                    <img src="{{ asset('landing/images/innerpage/project/project-img3.jpg') }}" alt="Laundry Ekspres 24 Jam">
                                    <div class="hover-content">
                                        <div class="project-content">
                                            <h4><a href="{{ url('/project-details') }}">Laundry Ekspres 24 Jam</a></h4>
                                            <div class="category-button">
                                                <a href="#">Kilat</a>
                                                <a href="#">Tepat Waktu</a>
                                                <a href="#">Prioritas</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-7">
                    <div class="row">
                        <div class="col-lg-6">
                            <!--=== Bizzen Project Item ===-->
                            <div class="bizzen-project-item style-four mb-30" data-aos="fade-up" data-aos-duration="1400">
                                <div class="project-thumbnail">
                                    <img src="{{ asset('landing/images/innerpage/project/project-img4.jpg') }}" alt="Cuci Jas dan Pakaian Formal">
                                    <div class="hover-content">
                                        <div class="project-content">
                                            <h4><a href="{{ url('/project-details') }}">Cuci Jas &amp; Pakaian Formal</a></h4>
                                            <div class="category-button">
                                                <a href="#">Satuan</a>
                                                <a href="#">Formal</a>
                                                <a href="#">Rapi</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <!--=== Bizzen Project Item ===-->
                            <div class="bizzen-project-item style-four mb-30" data-aos="fade-up" data-aos-duration="1600">
                                <div class="project-thumbnail">
                                    <img src="{{ asset('landing/images/innerpage/project/project-img5.jpg') }}" alt="Layanan Antar Jemput Rutin">
                                    <div class="hover-content">
                                        <div class="project-content">
                                            <h4><a href="{{ url('/project-details') }}">Layanan Antar-Jemput Rutin</a></h4>
                                            <div class="category-button">
                                                <a href="#">Reservasi</a>
                                                <a href="#">Antar Jemput</a>
                                                <a href="#">Praktis</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-5">
                    <!--=== Bizzen Project Item ===-->
                    <div class="bizzen-project-item style-four mb-30" data-aos="fade-up" data-aos-duration="1800">
                        <div class="project-thumbnail">
                            <img src="{{ asset('landing/images/innerpage/project/project-img6.jpg') }}" alt="Cuci Sepatu dan Tas">
                            <div class="hover-content">
                                <div class="project-content">
                                    <h4><a href="{{ url('/project-details') }}">Perawatan Sepatu &amp; Tas</a></h4>
                                    <div class="category-button">
                                        <a href="#">Khusus</a>
                                        <a href="#">Bersih</a>
                                        <a href="#">Aman</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section><!--======  End Project Section  ======-->
@endsection