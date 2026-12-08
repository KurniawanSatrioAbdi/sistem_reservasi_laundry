@extends('landing.layouts.app')

@section('content')
    <!--======  Start Page Hero Section  ======-->
    <section class="page-hero bg_cover p-r z-1" style="background-image: url('{{ asset('landing/images/innerpage/bg/page-bg.jpg') }}');">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="page-content text-center">
                        <h1>Detail Artikel</h1>
                        <ul>
                            <li><a href="{{ url('/') }}">Beranda</a></li>
                            <li>Detail Artikel</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section><!--======  End Page Hero Section  ======-->

    <!--======  Start Blog Details Section  ======-->
    <section class="bizzen-blog-standard-sec pt-120 pb-120">
        <div class="container">
            <div class="row">
                <div class="col-xl-8">
                    <div class="blog-details-wrapper">
                        <!--=== Blog Post Main ===-->
                        <div class="blog-post-main mb-70" data-aos="fade-up" data-aos-duration="1000">
                            <div class="blog-post-item">
                                <div class="post-thumbnail">
                                    <img src="{{ asset('landing/images/innerpage/blog/single-blog1.jpg') }}" alt="Cara Merawat Pakaian Putih">
                                </div>
                                <div class="post-content" data-aos="fade-up" data-aos-duration="800">
                                    <div class="post-meta">
                                        <span><i class="far fa-user"></i> Oleh <a href="#">Admin</a></span>
                                        <span><i class="far fa-tags"></i><a href="#">Perawatan Pakaian</a></span>
                                        <span><i class="far fa-comment"></i><a href="#">Komentar (03)</a></span>
                                    </div>
                                    <h4 class="title">Cara Menjaga Pakaian Putih Tetap Cerah dan Tidak Menguning</h4>
                                    <p>
                                        Pakaian berwarna putih memang memberikan kesan bersih dan rapi, tetapi perawatannya membutuhkan perhatian ekstra. Tanpa teknik pencucian yang tepat, kemeja atau kaus putih mudah menjadi kusam, kelabu, bahkan meninggalkan noda kuning di area kerah dan ketiak akibat residu keringat serta deodoran.
                                    </p>
                                    <p>
                                        Langkah paling dasar yang wajib dilakukan adalah memisahkan pakaian putih dari pakaian berwarna sebelum dicuci. Selain itu, hindari penggunaan pemutih berbahan klorin terlalu sering karena dapat melemahkan serat kain dan justru memicu warna kekuningan seiring waktu.
                                    </p>
                                    <blockquote>
                                        <div class="icon">
                                            <img src="{{ asset('landing/images/innerpage/blog/quote.png') }}" alt="quote">
                                        </div>
                                        <div class="content">
                                            <p>Merawat pakaian dengan teknik yang tepat bukan hanya membuatnya selalu tampak baru, tetapi juga memperpanjang usia pakai serat kain favorit Anda.</p>
                                            <h5>Tim Kurnia Laundry</h5>
                                        </div>
                                    </blockquote>
                                    <p>
                                        Di Kurnia Laundry, setiap pesanan pakaian putih ditangani dengan deterjen ramah serat kain dan sistem pencucian terpisah (1 mesin untuk 1 pelanggan). Suhu air dan proses pengeringan diatur secara terkontrol agar warna putih tetap cemerlang tanpa merusak tekstur bahan.
                                    </p>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="bizzen-image">
                                                <img src="{{ asset('landing/images/innerpage/blog/single-blog2.jpg') }}" alt="Proses Sortir Pakaian">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="bizzen-image">
                                                <img src="{{ asset('landing/images/innerpage/blog/single-blog3.jpg') }}" alt="Hasil Setrika Uap Rapi">
                                            </div>
                                        </div>
                                    </div>
                                    <p>
                                        Untuk hasil maksimal, segera tangani noda membandel sebelum mengering dan gunakan setrika uap agar pakaian tetap licin tanpa risiko bekas gosong. Jika Anda tidak memiliki banyak waktu, cukup lakukan reservasi online di Kurnia Laundry dan biarkan tim kami merawat pakaian Anda dengan standar higienis terbaik.
                                    </p>
                                </div>
                            </div>
                            <div class="entry-footer mt-30" data-aos="fade-up" data-aos-duration="1000">
                                <div class="tag-links">
                                    <span>Tag:</span>
                                    <a href="#">Laundry</a>
                                    <a href="#">Perawatan Pakaian</a>
                                    <a href="#">Tips Cuci</a>
                                </div>
                                <div class="social-share">
                                    <span>Bagikan:</span>
                                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                                    <a href="#"><i class="fab fa-instagram"></i></a>
                                    <a href="#"><i class="fab fa-whatsapp"></i></a>
                                    <a href="#"><i class="fab fa-twitter"></i></a>
                                </div>
                            </div>
                        </div>

                        <!--=== Comments Area ===-->
                        <div class="comments-area mb-80" data-aos="fade-up" data-aos-duration="1200">
                            <h3 class="comments-title">Komentar Populer</h3>
                            <ul class="comments-list">
                                <li>
                                    <div class="comment">
                                        <div class="comment-avatar">
                                            <img src="{{ asset('landing/images/innerpage/blog/comment1.jpg') }}" alt="Rina Wijaya">
                                        </div>
                                        <div class="comment-wrap">
                                            <div class="comment-author-content">
                                                <span class="author-name">Rina Wijaya<span class="date">12 Des, 2025</span></span>
                                                <p>Tipsnya sangat bermanfaat! Kemarin sempat cuci kemeja putih kerja di Kurnia Laundry, hasilnya benar-benar bersih dan kerahnya tidak kusam lagi.</p>
                                                <a href="#" class="reply"><i class="fas fa-reply"></i>Balas</a>
                                            </div>
                                        </div>
                                    </div>
                                    <ul class="comment-reply">
                                        <li class="comment">
                                            <div class="comment-avatar">
                                                <img src="{{ asset('landing/images/innerpage/blog/comment2.jpg') }}" alt="Admin Kurnia Laundry">
                                            </div>
                                            <div class="comment-wrap">
                                                <div class="comment-author-content">
                                                    <span class="author-name">Admin Kurnia Laundry<span class="date">12 Des, 2025</span></span>
                                                    <p>Terima kasih banyak Ibu Rina atas kepercayaannya! Kami selalu berusaha menjaga kualitas cucian agar pakaian pelanggan tetap awet dan nyaman dipakai.</p>
                                                    <a href="#" class="reply"><i class="fas fa-reply"></i>Balas</a>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                </li>
                                <li>
                                    <div class="comment">
                                        <div class="comment-avatar">
                                            <img src="{{ asset('landing/images/innerpage/blog/comment2.jpg') }}" alt="Andi Saputra">
                                        </div>
                                        <div class="comment-wrap">
                                            <div class="comment-author-content">
                                                <span class="author-name">Andi Saputra<span class="date">13 Des, 2025</span></span>
                                                <p>Baru tahu kalau pemutih klorin terlalu sering malah bikin kain cepat kuning. Ditunggu artikel tips perawatan jaket dan bahan denim juga ya!</p>
                                                <a href="#" class="reply"><i class="fas fa-reply"></i>Balas</a>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>

                        <!--=== Comment Form Wrapper ===-->
                        <div class="comment-wrapper mb-50" data-aos="fade-up" data-aos-duration="1600">
                            <h3 class="mb-30">Tinggalkan Komentar</h3>
                            <form autocomplete="off" class="comment-form">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <input type="text" class="form_control" placeholder="Nama Lengkap" name="name" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <input type="email" class="form_control" placeholder="Alamat Email" name="email" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <textarea class="form_control" placeholder="Tulis komentar Anda..." name="message" rows="5" cols="8"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <button class="theme-btn style-one">Kirim Komentar</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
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
                                    <li><a href="#">Perawatan Pakaian <span><i class="far fa-angle-right"></i></span></a></li>
                                    <li><a href="#">Tips Laundry <span><i class="far fa-angle-right"></i></span></a></li>
                                    <li><a href="#">Bed Cover &amp; Selimut <span><i class="far fa-angle-right"></i></span></a></li>
                                    <li><a href="#">Setrika Uap <span><i class="far fa-angle-right"></i></span></a></li>
                                    <li><a href="#">Penghilang Noda <span><i class="far fa-angle-right"></i></span></a></li>
                                    <li><a href="#">Reservasi Online <span><i class="far fa-angle-right"></i></span></a></li>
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