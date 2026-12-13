<!--=== Start  Header Area  ===-->
<header class="header-area header-three">
    <!--====  Header Navigation  ===-->
    <div class="header-navigation">
        <div class="container-fluid">
            <!--====  Primary Menu  ===-->
            <div class="primary-menu">
                <!--====  Site Branding  ===-->
                <div class="site-branding">
                    <a href="{{ route('home') }}" class="brand-logo"><img src="{{ asset('landing/images/home-three/logo/logo-main.png') }}" alt="Logo Utama"></a>
                </div>
                <!--=== Main Menu ===-->
                <div class="theme-nav-menu">
                    <!--=== Menu Top ===-->
                    <div class="theme-menu-top d-block d-xl-none">
                        <div class="site-branding">
                            <a href="{{ route('home') }}" class="brand-logo"><img src="{{ asset('landing/images/home-three/logo/logo-main.png') }}" alt="Logo Utama"></a>
                        </div>
                    </div>
                    <!--=== Main Menu ===-->
                    <nav class="main-menu">
                        <ul>
                            <li class="menu-item has-children"><a href="{{ route('home') }}">Beranda</a>
                            </li>
                            <li class="menu-item"><a href="{{ url('/about') }}">Tentang Kami</a></li>
                            <li class="menu-item has-children"><a href="#">Layanan</a>
                                <ul class="sub-menu">
                                    <li><a href="{{ url('/service') }}">Layanan Kami</a></li>
                                    <li><a href="{{ url('/service-details') }}">Detail Layanan</a></li>
                                </ul>
                            </li>
                            <li class="menu-item has-children"><a href="#">Proyek</a>
                                <ul class="sub-menu">
                                    <li><a href="{{ url('/project') }}">Daftar Proyek</a></li>
                                    <li><a href="{{ url('/project-details') }}">Detail Proyek</a></li>
                                </ul>
                            </li>
                            <li class="menu-item has-children"><a href="#">Blog</a>
                                <ul class="sub-menu">
                                    <li><a href="{{ route('blog') }}">Blog Grid</a></li>
                                    <li><a href="{{ route('blog.standard') }}">Blog Standar</a></li>
                                    <li><a href="{{ route('blog.details') }}">Detail Blog</a></li>
                                </ul>
                            </li>
                            <li class="menu-item has-children"><a href="#">Halaman</a>
                                <ul class="sub-menu">
                                    <li><a href="{{ url('/team') }}">Tim Kami</a></li>
                                    <li><a href="{{ url('/team-details') }}">Detail Tim</a></li>
                                    <li><a href="{{ url('/pricing') }}">Daftar Harga</a></li>
                                    <li><a href="{{ url('/faqs') }}">Tanya Jawab (FAQ)</a></li>
                                </ul>
                            </li>
                            <li class="menu-item"><a href="{{ url('/contact') }}">Kontak</a></li>
                            <li class="menu-item"><a href="{{ route('cek.status') }}">Cek Status</a></li>
                        </ul>
                    </nav>
                    <!--=== Nav Button ===-->
                    <div class="theme-nav-button mt-20 d-block d-md-none">
                        <a href="{{ route('home') }}#form-reservasi" class="theme-btn style-one">Pesan Sekarang<i class="far fa-arrow-right"></i></a>
                    </div>
                    <!--===  Menu Bottom ===-->
                    <div class="theme-menu-bottom mt-50 d-block d-xl-none">
                        <h5>Ikuti Kami</h5>
                        <ul class="social-link">
                            <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                            <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                            <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                            <li><a href="#"><i class="fab fa-youtube"></i></a></li>
                        </ul>
                    </div>
                </div>
                <!--=== Header Nav Right ===-->
                <div class="nav-right-item">
                    <div class="nav-button d-none d-md-block">
                        <a href="{{ route('home') }}#form-reservasi" class="theme-btn style-one">Pesan Sekarang<i class="far fa-arrow-right"></i></a>
                    </div>
                    <div class="navbar-toggler">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                </div>
            </div>
        </div>
    </div>    
</header><!--=== End  Header Area  ===-->