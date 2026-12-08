<!--=== Start  Header Area  ===-->
<header class="header-area header-three">
    <!--====  Header Navigation  ===-->
    <div class="header-navigation">
        <div class="container-fluid">
            <!--====  Primary Menu  ===-->
            <div class="primary-menu">
                <!--====  Site Branding  ===-->
                <div class="site-branding">
                    <a href="{{ route('home') }}" class="brand-logo"><img src="{{ asset('landing/images/home-three/logo/logo-main.png') }}" alt="Brand Logo"></a>
                </div>
                <!--=== Main Menu ===-->
                <div class="theme-nav-menu">
                    <!--=== Menu Top ===-->
                    <div class="theme-menu-top d-block d-xl-none">
                        <div class="site-branding">
                            <a href="{{ route('home') }}" class="brand-logo"><img src="{{ asset('landing/images/home-three/logo/logo-main.png') }}" alt="Brand Logo"></a>
                        </div>
                    </div>
                    <!--=== Main Menu ===-->
                    <nav class="main-menu">
                        <ul>
                            <li class="menu-item has-children"><a href="{{ route('home') }}">Home</a>
                            </li>
                            <li class="menu-item"><a href="{{ url('/about') }}">About</a></li>
                            <li class="menu-item has-children"><a href="#">Service</a>
                                <ul class="sub-menu">
                                    <li><a href="{{ url('/service') }}">Our Service</a></li>
                                    <li><a href="{{ url('/service-details') }}">Service Details</a></li>
                                </ul>
                            </li>
                            <li class="menu-item has-children"><a href="#">Projects</a>
                                <ul class="sub-menu">
                                    <li><a href="{{ url('/project') }}">Projects</a></li>
                                    <li><a href="{{ url('/project-details') }}">Project Details</a></li>
                                </ul>
                            </li>
                            <li class="menu-item has-children"><a href="#">Blog</a>
                                <ul class="sub-menu">
                                    <li><a href="{{ route('blog') }}">Blog Grid</a></li>
                                    <li><a href="{{ route('blog.standard') }}">Blog Standard</a></li>
                                    <li><a href="{{ route('blog.details') }}">Blog Details</a></li>
                                </ul>
                            </li>
                            <li class="menu-item has-children"><a href="#">Pages</a>
                                <ul class="sub-menu">
                                    <li><a href="{{ url('/team') }}">Our Team</a></li>
                                    <li><a href="{{ url('/team-details') }}">Team Details</a></li>
                                    <li><a href="{{ url('/pricing') }}">Pricing</a></li>
                                    <li><a href="{{ url('/faqs') }}">Faqs</a></li>
                                    <li><a href="{{ url('/404') }}">404</a></li>
                                </ul>
                            </li>
                            <li class="menu-item"><a href="{{ url('/contact') }}">Contact</a></li>
                            <li class="menu-item"><a href="{{ route('cek.status') }}">Cek Status</a></li>
                        </ul>
                    </nav>
                    <!--=== Nav Button ===-->
                    <div class="theme-nav-button mt-20 d-block d-md-none">
                        <a href="{{ route('home') }}#form-reservasi" class="theme-btn style-one">Pesan Sekarang<i class="far fa-arrow-right"></i></a>
                    </div>
                    <!--===  Menu Bottom ===-->
                    <div class="theme-menu-bottom mt-50 d-block d-xl-none">
                        <h5>Follow Us</h5>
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
