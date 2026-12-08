@extends('landing.layouts.app')

@section('content')
    <!--======  Start Page Hero Section  ======-->
    <section class="page-hero bg_cover p-r z-1" style="background-image: url('{{ asset('landing/images/innerpage/bg/page-bg.jpg') }}');">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="page-content text-center">
                        <h1>Artikel &amp; Tips Perawatan Pakaian</h1>
                        <ul>
                            <li><a href="{{ url('/') }}">Beranda</a></li>
                            <li>Artikel</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section><!--======  End Page Hero Section  ======-->

    <!--======  Start Blog Grid Section  ======-->
    <section class="bizzen-blog-grid-sec pt-120 pb-120">
        <div class="container">
            <div class="row">
                <div class="col-xl-4 col-md-6 col-sm-12">
                    <!--=== Bizzen Blog Post ===-->
                    <div class="bizzen-blog-post-item style-two mb-35" data-aos="fade-up" data-aos-duration="1000">
                        <div class="post-thumbnail">
                            <img src="{{ asset('landing/images/innerpage/blog/blog-grid1.jpg') }}" alt="Cara Merawat Pakaian Putih">
                            <div class="date">12 <span>Des</span></div>
                        </div>
                        <div class="post-content">
                            <div class="post-meta">
                                <span><i class="far fa-user"></i> Oleh <a href="#">Admin</a></span>
                                <span><i class="far fa-comment"></i><a href="#">Komentar (03)</a></span>
                            </div>
                            <h4 class="title"><a href="{{ url('/news-details') }}">Cara Menjaga Pakaian Putih Tetap Cerah dan Tidak Menguning</a></h4>
                            <p>Pelajari langkah praktis merawat kemeja dan kaus putih agar tetap bersih cemerlang tanpa merusak serat kain.</p>
                            <a href="{{ url('/news-details') }}" class="read-more style-one">Baca Selengkapnya <i class="far fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6 col-sm-12">
                    <!--=== Bizzen Blog Post ===-->
                    <div class="bizzen-blog-post-item style-two mb-35" data-aos="fade-up" data-aos-duration="1200">
                        <div class="post-thumbnail">
                            <img src="{{ asset('landing/images/innerpage/blog/blog-grid2.jpg') }}" alt="Tips Cuci Bed Cover">
                            <div class="date">08 <span>Des</span></div>
                        </div>
                        <div class="post-content">
                            <div class="post-meta">
                                <span><i class="far fa-user"></i> Oleh <a href="#">Admin</a></span>
                                <span><i class="far fa-comment"></i><a href="#">Komentar (05)</a></span>
                            </div>
                            <h4 class="title"><a href="{{ url('/news-details') }}">Seberapa Sering Bed Cover dan Selimut Harus Dicuci?</a></h4>
                            <p>Menjaga kebersihan perlengkapan tidur sangat penting untuk kesehatan kulit dan kualitas istirahat keluarga Anda.</p>
                            <a href="{{ url('/news-details') }}" class="read-more style-one">Baca Selengkapnya <i class="far fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6 col-sm-12">
                    <!--=== Bizzen Blog Post ===-->
                    <div class="bizzen-blog-post-item style-two mb-35" data-aos="fade-up" data-aos-duration="1400">
                        <div class="post-thumbnail">
                            <img src="{{ asset('landing/images/innerpage/blog/blog-grid3.jpg') }}" alt="Keunggulan Setrika Uap">
                            <div class="date">02 <span>Des</span></div>
                        </div>
                        <div class="post-content">
                            <div class="post-meta">
                                <span><i class="far fa-user"></i> Oleh <a href="#">Admin</a></span>
                                <span><i class="far fa-comment"></i><a href="#">Komentar (02)</a></span>
                            </div>
                            <h4 class="title"><a href="{{ url('/news-details') }}">Mengapa Setrika Uap Lebih Aman untuk Pakaian Berbahan Halus?</a></h4>
                            <p>Ketahui perbedaan setrika uap dan setrika biasa dalam menjaga keawetan warna serta tekstur pakaian favorit Anda.</p>
                            <a href="{{ url('/news-details') }}" class="read-more style-one">Baca Selengkapnya <i class="far fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6 col-sm-12">
                    <!--=== Bizzen Blog Post ===-->
                    <div class="bizzen-blog-post-item style-two mb-35" data-aos="fade-up" data-aos-duration="1600">
                        <div class="post-thumbnail">
                            <img src="{{ asset('landing/images/innerpage/blog/blog-grid4.jpg') }}" alt="Tips Menghilangkan Noda">
                            <div class="date">25 <span>Nov</span></div>
                        </div>
                        <div class="post-content">
                            <div class="post-meta">
                                <span><i class="far fa-user"></i> Oleh <a href="#">Admin</a></span>
                                <span><i class="far fa-comment"></i><a href="#">Komentar (04)</a></span>
                            </div>
                            <h4 class="title"><a href="{{ url('/news-details') }}">Panduan Cepat Mengatasi Noda Kopi dan Tinta Sebelum Dicuci</a></h4>
                            <p>Penanganan pertama yang tepat dapat mencegah noda membandel meresap permanen ke dalam serat pakaian.</p>
                            <a href="{{ url('/news-details') }}" class="read-more style-one">Baca Selengkapnya <i class="far fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6 col-sm-12">
                    <!--=== Bizzen Blog Post ===-->
                    <div class="bizzen-blog-post-item style-two mb-35" data-aos="fade-up" data-aos-duration="1800">
                        <div class="post-thumbnail">
                            <img src="{{ asset('landing/images/innerpage/blog/blog-grid5.jpg') }}" alt="Tips Laundry Musim Hujan">
                            <div class="date">18 <span>Nov</span></div>
                        </div>
                        <div class="post-content">
                            <div class="post-meta">
                                <span><i class="far fa-user"></i> Oleh <a href="#">Admin</a></span>
                                <span><i class="far fa-comment"></i><a href="#">Komentar (06)</a></span>
                            </div>
                            <h4 class="title"><a href="{{ url('/news-details') }}">Bebas Bau Apek di Musim Hujan dengan Pengeringan Optimal</a></h4>
                            <p>Pakaian lembap saat musim hujan sering menimbulkan bau tidak sedap. Simak cara mengatasinya dengan tepat.</p>
                            <a href="{{ url('/news-details') }}" class="read-more style-one">Baca Selengkapnya <i class="far fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6 col-sm-12">
                    <!--=== Bizzen Blog Post ===-->
                    <div class="bizzen-blog-post-item style-two mb-35" data-aos="fade-up" data-aos-duration="2000">
                        <div class="post-thumbnail">
                            <img src="{{ asset('landing/images/innerpage/blog/blog-grid6.jpg') }}" alt="Reservasi Laundry Online">
                            <div class="date">10 <span>Nov</span></div>
                        </div>
                        <div class="post-content">
                            <div class="post-meta">
                                <span><i class="far fa-user"></i> Oleh <a href="#">Admin</a></span>
                                <span><i class="far fa-comment"></i><a href="#">Komentar (03)</a></span>
                            </div>
                            <h4 class="title"><a href="{{ url('/news-details') }}">Hemat Waktu Mingguan dengan Sistem Reservasi Laundry Online</a></h4>
                            <p>Atur jadwal antar-jemput cucian langsung dari ponsel Anda agar akhir pekan lebih santai bersama keluarga.</p>
                            <a href="{{ url('/news-details') }}" class="read-more style-one">Baca Selengkapnya <i class="far fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="theme-pagination text-center mt-30" data-aos="fade-up" data-aos-duration="2200">
                        <ul>
                            <li><a href="#"><i class="far fa-arrow-left"></i></a></li>
                            <li><a href="#">01</a></li>
                            <li><a href="#">02</a></li>
                            <li><a href="#">03</a></li>
                            <li><a href="#"><i class="far fa-arrow-right"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection