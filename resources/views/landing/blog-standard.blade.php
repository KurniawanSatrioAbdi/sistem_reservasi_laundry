@extends('landing.layouts.app')

@section('content')
    <!--======  Start Page Hero Section  ======-->
    <section class="page-hero bg_cover p-r z-1" style="background-image: url('{{ asset('landing/images/innerpage/bg/page-bg.jpg') }}');">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="page-content text-center">
                        <h1>Artikel &amp; Tips Laundry</h1>
                        <ul>
                            <li><a href="{{ url('/') }}">Beranda</a></li>
                            <li>Artikel Standard</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section><!--======  End Page Hero Section  ======-->

    <!--======  Start Blog Standard Section  ======-->
    <section class="bizzen-blog-standard-sec pt-120 pb-120">
        <div class="container">
            <div class="row">
                <div class="col-xl-8">
                    <!--=== Blog Standard Wrapper ===-->
                    <div class="blog-standard-wrapper">
                        <!--=== Bizzen Blog Post ===-->
                        <div class="bizzen-blog-post-item style-two mb-35" data-aos="fade-up" data-aos-duration="1000">
                            <div class="post-thumbnail">
                                <img src="{{ asset('landing/images/innerpage/blog/blog-std1.jpg') }}" alt="Cara Merawat Pakaian Putih">
                                <div class="date">12 <span>Des</span></div>
                            </div>
                            <div class="post-content">
                                <div class="post-meta">
                                    <span><i class="far fa-user"></i> Oleh <a href="#">Admin</a></span>
                                    <span><i class="far fa-tags"></i><a href="#">Perawatan Pakaian</a></span>
                                    <span><i class="far fa-comment"></i><a href="#">Komentar (03)</a></span>
                                </div>
                                <h4 class="title"><a href="{{ route('blog.details') }}">Cara Menjaga Pakaian Putih Tetap Cerah dan Tidak Menguning</a></h4>
                                <p>Pakaian berwarna putih sering kali mudah kusam atau menguning jika tidak dicuci dengan teknik yang tepat. Mulai dari pemisahan warna sebelum masuk mesin cuci, pemilihan deterjen yang lembut, hingga proses pengeringan yang benar, simak panduan lengkap dari tim Kurnia Laundry agar kemeja dan kaus putih Anda selalu tampak seperti baru.</p>
                                <a href="{{ route('blog.details') }}" class="theme-btn style-one">Baca Selengkapnya <i class="far fa-arrow-right"></i></a>
                            </div>
                        </div>

                        <!--=== Bizzen Blog Post ===-->
                        <div class="bizzen-blog-post-item style-two mb-35" data-aos="fade-up" data-aos-duration="1200">
                            <div class="post-thumbnail">
                                <img src="{{ asset('landing/images/innerpage/blog/blog-std2.jpg') }}" alt="Tips Cuci Bed Cover">
                                <div class="date">08 <span>Des</span></div>
                            </div>
                            <div class="post-content">
                                <div class="post-meta">
                                    <span><i class="far fa-user"></i> Oleh <a href="#">Admin</a></span>
                                    <span><i class="far fa-tags"></i><a href="#">Bed Cover &amp; Selimut</a></span>
                                    <span><i class="far fa-comment"></i><a href="#">Komentar (05)</a></span>
                                </div>
                                <h4 class="title"><a href="{{ route('blog.details') }}">Seberapa Sering Bed Cover dan Selimut Harus Dicuci?</a></h4>
                                <p>Perlengkapan tidur seperti sprei, selimut, dan bed cover dapat menumpuk debu serta keringat setiap harinya. Mencuci secara rutin menggunakan mesin berkapasitas besar dan pengeringan optimal membantu menjaga kebersihan higienis sekaligus membuat kualitas tidur keluarga Anda jauh lebih nyaman.</p>
                                <a href="{{ route('blog.details') }}" class="theme-btn style-one">Baca Selengkapnya <i class="far fa-arrow-right"></i></a>
                            </div>
                        </div>

                        <!--=== Bizzen Blog Post ===-->
                        <div class="bizzen-blog-post-item style-two mb-35" data-aos="fade-up" data-aos-duration="1600">
                            <div class="post-thumbnail">
                                <img src="{{ asset('landing/images/innerpage/blog/blog-std3.jpg') }}" alt="Keunggulan Setrika Uap">
                                <div class="date">02 <span>Des</span></div>
                            </div>
                            <div class="post-content">
                                <div class="post-meta">
                                    <span><i class="far fa-user"></i> Oleh <a href="#">Admin</a></span>
                                    <span><i class="far fa-tags"></i><a href="#">Tips Laundry</a></span>
                                    <span><i class="far fa-comment"></i><a href="#">Komentar (02)</a></span>
                                </div>
                                <h4 class="title"><a href="{{ route('blog.details') }}">Mengapa Setrika Uap Lebih Aman untuk Pakaian Berbahan Halus?</a></h4>
                                <p>Berbeda dengan setrika konvensional yang bersentuhan langsung dengan panas tinggi, setrika uap bekerja menggunakan uap air bertekanan untuk meluruskan serat kain dengan cepat. Teknik ini sangat efektif mencegah bekas gosong, kilap pada bahan gelap, serta menjaga pakaian formal tetap rapi tahan lama.</p>
                                <a href="{{ route('blog.details') }}" class="theme-btn style-one">Baca Selengkapnya <i class="far fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>

                    <div class="theme-pagination mt-30 mb-40" data-aos="fade-up" data-aos-duration="1800">
                        <ul>
                            <li><a href="#"><i class="far fa-arrow-left"></i></a></li>
                            <li><a href="#">01</a></li>
                            <li><a href="#">02</a></li>
                            <li><a href="#">03</a></li>
                            <li><a href="#"><i class="far fa-arrow-right"></i></a></li>
                        </ul>
                    </div>
                </div>

                <div class="col-xl-4">
                    <!--=== Sidebar widget Area ===-->
                    <div class="sidebar-widget-area mb-20">
                        <!--===  Sidebar Widget  ===-->
                        <div class="sidebar-widget sidebar-search-widget mb-30" data-aos="fade-up" data-aos-duration="600">
                            <div class="widget-content">
                                <form>
                                    <div class="form-group">
                                        <input type="search" class="form_control" placeholder="Cari Artikel..." name="search" required>
                                        <button class="search-btn"><i class="far fa-search"></i></button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!--===  Sidebar Widget  ===-->
                        <div class="sidebar-widget sidebar-nav-widget mb-30" data-aos="fade-up" data-aos-duration="800">
                            <h4 class="widget-title">Kategori</h4>
                            <div class="widget-content">
                                <ul>
                                    <li><a href="#">Perawatan Pakaian <span><i class="far fa-arrow-right"></i></span></a></li>
                                    <li><a href="#">Tips Laundry <span><i class="far fa-arrow-right"></i></span></a></li>
                                    <li><a href="#">Bed Cover &amp; Selimut <span><i class="far fa-arrow-right"></i></span></a></li>
                                    <li><a href="#">Setrika Uap <span><i class="far fa-arrow-right"></i></span></a></li>
                                    <li><a href="#">Penghilang Noda <span><i class="far fa-arrow-right"></i></span></a></li>
                                    <li><a href="#">Reservasi Online <span><i class="far fa-arrow-right"></i></span></a></li>
                                </ul>
                            </div>
                        </div>

                        <!--=== Sidebar Widget ===-->
                        <div class="sidebar-widget sidebar-post-widget mb-40" data-aos="fade-up" data-aos-duration="1000">
                            <h4 class="widget-title">Artikel Terbaru</h4>
                            <div class="widget-content">
                                <ul class="recent-post-list">
                                    <li class="post-thumbnail-content mb-4">
                                        <img src="{{ asset('landing/images/innerpage/blog/post-thumb1.jpg') }}" alt="Panduan Mengatasi Noda">
                                        <div class="post-title-date">
                                            <span class="posted-on"><a href="#">25 Nov 2025</a></span>
                                            <h6><a href="{{ route('blog.details') }}">Panduan Cepat Mengatasi Noda Kopi dan Tinta</a></h6>
                                        </div>
                                    </li>
                                    <li class="post-thumbnail-content mb-4">
                                        <img src="{{ asset('landing/images/innerpage/blog/post-thumb2.jpg') }}" alt="Tips Laundry Musim Hujan">
                                        <div class="post-title-date">
                                            <span class="posted-on"><a href="#">18 Nov 2025</a></span>
                                            <h6><a href="{{ route('blog.details') }}">Bebas Bau Apek di Musim Hujan dengan Pengeringan Optimal</a></h6>
                                        </div>
                                    </li>
                                    <li class="post-thumbnail-content mb-4">
                                        <img src="{{ asset('landing/images/innerpage/blog/post-thumb3.jpg') }}" alt="Reservasi Laundry Online">
                                        <div class="post-title-date">
                                            <span class="posted-on"><a href="#">10 Nov 2025</a></span>
                                            <h6><a href="{{ route('blog.details') }}">Hemat Waktu Mingguan dengan Reservasi Laundry Online</a></h6>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <!--=== Sidebar Widget ===-->
                        <div class="sidebar-widget sidebar-tag-widget mb-30" data-aos="fade-up" data-aos-duration="1200">
                            <h4 class="widget-title">Tag Populer</h4>
                            <div class="widget-content">
                                <a href="#">Laundry</a>
                                <a href="#">Tips Cuci</a>
                                <a href="#">Setrika Uap</a>
                                <a href="#">Higienis</a>
                                <a href="#">Bed Cover</a>
                                <a href="#">Reservasi</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection