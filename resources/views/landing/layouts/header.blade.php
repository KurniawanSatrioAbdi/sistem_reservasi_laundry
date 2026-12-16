<style>
    header.header-area.header-three,
    header.header-area.header-three .header-navigation {
        position: relative !important;
        background-color: #ffffff !important;
        box-shadow: 0 2px 15px rgba(0, 0, 0, 0.06);
        z-index: 1005 !important;
    }

    header.header-area.header-three.sticky {
        position: fixed !important;
        top: 0;
        left: 0;
        width: 100%;
        z-index: 1005 !important;
    }

    @media screen and (max-width: 1199.98px) {
        .header-navigation .theme-nav-menu .main-menu ul li {
            position: relative;
        }
        .header-navigation .theme-nav-menu .main-menu ul li .dd-trigger {
            display: flex;
            align-items: center;
            justify-content: center;
        }
    }
</style>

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
                    <div class="theme-menu-top d-flex align-items-center justify-content-between d-xl-none mb-3">
                        <div class="site-branding">
                            <a href="{{ route('home') }}" class="brand-logo"><img src="{{ asset('landing/images/home-three/logo/logo-main.png') }}" alt="Logo Utama"></a>
                        </div>
                        <div class="navbar-close" style="cursor: pointer;" aria-label="Tutup Menu">
                            <i class="far fa-times"></i>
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
                        <a href="{{ route('pesan') }}" class="theme-btn style-one">Pesan Sekarang<i class="far fa-arrow-right"></i></a>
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
                        <a href="{{ route('pesan') }}" class="theme-btn style-one">Pesan Sekarang<i class="far fa-arrow-right"></i></a>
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
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (!window.jQuery) return;
        var $ = window.jQuery;
        var $navMenu = $('.theme-nav-menu');

        // Izinkan klik langsung pada teks menu induk (href="#") di mode mobile untuk membuka submenu
        $navMenu.on('click', '.main-menu > ul > li.has-children > a', function (e) {
            if ($(window).width() <= 1199 && $(this).attr('href') === '#') {
                e.preventDefault();
                if ($(e.target).closest('.dd-trigger').length) return;
                $(this).find('.dd-trigger').trigger('click');
            }
        });
    });
</script>