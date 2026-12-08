@extends('landing.layouts.app')
@section('content')
                    <!--======  Start Page Hero Section  ======-->
                    <section class="page-hero bg_cover p-r z-1" style="background-image: url(/landing/images/innerpage/bg/page-bg.jpg);">
                        <div class="container">
                            <div class="row justify-content-center">
                                <div class="col-lg-10">
                                    <div class="page-content text-center">
                                        <h1>Our offerings & Services</h1>
                                        <ul>
                                            <li><a href="{{ url('/') }}">Home</a></li>
                                            <li>Services</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section><!--======  End Page Hero Section  ======-->
                    <!--======  Start About Section  ======-->
                    <section class="bizzen-about-service pt-115 pb-70">
                        <div class="container">
                            <div class="row">
                                <div class="col-lg-6">
                                    <!-- Bizzen Content Box -->
                                    <div class="bizzen-content-box mb-5 mb-xl-0">
                                        <div class="section-title mb-4">
                                            <span class="sub-title" data-aos="fade-down" data-aos-duration="800">About Us</span>
                                            <h2 class="text-anm">25k+ Clients And Still Expanding.</h2>
                                        </div>
                                        <p class="mb-30" data-aos="fade-up" data-aos-duration="1000">Your success is our mission. As business advisors, we offer expert guidance, unlocking your potential for growth and profitability</p>
                                        <div class="bizzen-button" data-aos="fade-up" data-aos-duration="1200">
                                            <a href="{{ url('/contact') }}" class="theme-btn style-one">REQUEST A CALL BACK<i class="far fa-arrow-right"></i></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="bizzen-features-list">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <!-- Bizzen Iconic Box -->
                                                <div class="bizzen-iconic-box style-one mb-40" data-aos="fade-up" data-aos-duration="800">
                                                    <div class="icon">
                                                        <img src="{{ asset('landing/images/innerpage/icon/icon7.svg') }}" alt="icon">
                                                    </div>
                                                    <div class="content">
                                                        <h4>Expert Advisor</h4>
                                                        <p>Domination. At the end of the day, going forward, a new normal </p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="bizzen-iconic-box style-one mb-40" data-aos="fade-up" data-aos-duration="1000">
                                                    <div class="icon">
                                                        <img src="{{ asset('landing/images/innerpage/icon/icon8.svg') }}" alt="icon">
                                                    </div>
                                                    <div class="content">
                                                        <h4>Effective Support</h4>
                                                        <p>Domination. At the end of the day, going forward, a new normal </p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="bizzen-iconic-box style-one mb-40" data-aos="fade-up" data-aos-duration="1200">
                                                    <div class="icon">
                                                        <img src="{{ asset('landing/images/innerpage/icon/icon9.svg') }}" alt="icon">
                                                    </div>
                                                    <div class="content">
                                                        <h4>Low Fees</h4>
                                                        <p>Domination. At the end of the day, going forward, a new normal </p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="bizzen-iconic-box style-one mb-40" data-aos="fade-up" data-aos-duration="1600">
                                                    <div class="icon">
                                                        <img src="{{ asset('landing/images/innerpage/icon/icon10.svg') }}" alt="icon">
                                                    </div>
                                                    <div class="content">
                                                        <h4>Loan Facility</h4>
                                                        <p>Domination. At the end of the day, going forward, a new normal </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section><!--======  End About Section  ======-->
                    <!--======  Start Service Section  ======-->
                    <section class="bizzen-service_one pt-115 pb-115 bg_cover" style="background-image: url(/landing/images/home-one/bg/service-bg.png);">
                        <div class="container">
                            <div class="row justify-content-center">
                                <div class="col-xl-6 col-lg-8">
                                    <!--=== Section Title ===-->
                                    <div class="section-title text-center mb-60">
                                        <span class="sub-title" data-aos="fade-down" data-aos-duration="1000">OUR SERVICES</span>
                                        <h2 class="text-anm">How Can We Help You In The Sector</h2>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-xl-3 col-md-6">
                                    <!--=== Bizzen Service Item ===-->
                                    <div class="bizzen-service-item style-one mb-30" data-aos="fade-up" data-aos-duration="1000">
                                        <div class="service-inner-content">
                                            <div class="icon">
                                                <img src="{{ asset('landing/images/home-one/icon/icon1.svg') }}" alt="icon">
                                            </div>
                                            <div class="content">
                                                <h4 class="title"><a href="{{ url('/service-details') }}">Business Consulting</a></h4>
                                                <p>Delivering fast, effective solutions to overcome complex business challenges with ease.</p>
                                                <a href="{{ url('/service-details') }}" class="read-more style-one">GET STARTED <i class="far fa-arrow-right"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-3 col-md-6">
                                    <!--=== Bizzen Service Item ===-->
                                    <div class="bizzen-service-item style-one mb-30" data-aos="fade-up" data-aos-duration="1200">
                                        <div class="service-inner-content">
                                            <div class="icon">
                                                <img src="{{ asset('landing/images/home-one/icon/icon2.svg') }}" alt="icon">
                                            </div>
                                            <div class="content">
                                                <h4 class="title"><a href="{{ url('/service-details') }}">Finance Management</a></h4>
                                                <p>Accelerate your growth with our rapid, strategic and results-driven Business solutions.</p>
                                                <a href="{{ url('/service-details') }}" class="read-more style-one">GET STARTED <i class="far fa-arrow-right"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-3 col-md-6">
                                    <!--=== Bizzen Service Item ===-->
                                    <div class="bizzen-service-item style-one mb-30" data-aos="fade-up" data-aos-duration="1400">
                                        <div class="service-inner-content">
                                            <div class="icon">
                                                <img src="{{ asset('landing/images/home-one/icon/icon3.svg') }}" alt="icon">
                                            </div>
                                            <div class="content">
                                                <h4 class="title"><a href="{{ url('/service-details') }}">Invest Process</a></h4>
                                                <p>Providing smart, fast, and scalable solutions tailored your Consulting business needs.</p>
                                                <a href="{{ url('/service-details') }}" class="read-more style-one">GET STARTED <i class="far fa-arrow-right"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-3 col-md-6">
                                    <!--=== Bizzen Service Item ===-->
                                    <div class="bizzen-service-item style-one mb-30" data-aos="fade-up" data-aos-duration="1600">
                                        <div class="service-inner-content">
                                            <div class="icon">
                                                <img src="{{ asset('landing/images/home-one/icon/icon4.svg') }}" alt="icon">
                                            </div>
                                            <div class="content">
                                                <h4 class="title"><a href="{{ url('/service-details') }}">Life Insurance</a></h4>
                                                <p>Your shortcut to powerful, reliable results through our fast Business consulting approach.</p>
                                                <a href="{{ url('/service-details') }}" class="read-more style-one">GET STARTED <i class="far fa-arrow-right"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-12">
                                    <!--=== Text Box ===-->
                                    <div class="text-box text-center mt-30" data-aos="fade-up" data-aos-duration="1800">
                                        <p>We Strive To Lead The way In The <a href="{{ url('/service') }}">business Know All Services <i class="far fa-arrow-right"></i></a></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section><!--======  End Service Section  ======-->
                    <!--======  Start Who We Section  ======-->
                    <section class="bizzen-we_two pt-120 pb-120">
                        <div class="container">
                            <div class="row">
                                <div class="col-xl-5">
                                    <!--=== Bizzen Image Box ===-->
                                    <div class="bizzen-image-box mb-5 mb-xl-0">
                                        <div class="bizzen-image image-one" data-aos="fade-up" data-aos-duration="800">
                                            <img src="{{ asset('landing/images/innerpage/gallery/who-we.jpg') }}" alt="">
                                        </div>
                                        <div class="bizzen-image image-two" data-aos="fade-up" data-aos-duration="1000">
                                            <img src="{{ asset('landing/images/innerpage/gallery/who-we2.jpg') }}" alt="">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-7">
                                    <!--=== Bizzen Content Box ===-->
                                    <div class="bizzen-content-box">
                                        <div class="section-title mb-30">
                                            <span class="sub-title" data-aos="fade-down" data-aos-duration="800">WHO WE ARE</span>
                                            <h2 class="text-anm">We compare the reality of your strategy</h2>
                                        </div>
                                        <div class="content-wrap">
                                            <p data-aos="fade-up" data-aos-duration="1000">Our mission is to empowers businesses off our all size too thrive in an businesses ever changing marketplaces. In today's dynamicis business environment, the key to success lies. Exceptionalis values through out strategic innovative consult business</p>
                                            <div class="bizzen-iconic-left-box style-one mb-30" data-aos="fade-up" data-aos-duration="1200">
                                                <div class="icon">
                                                    <img src="{{ asset('landing/images/innerpage/icon/icon-15.svg') }}" alt="icon">
                                                </div>
                                                <div class="content">
                                                    <h3>Marketing Strategy </h3>
                                                    <p>Our mission is to empowers businesses off our all size too thrive in an businesses</p>
                                                </div>
                                            </div>
                                            <div class="bizzen-text-box" data-aos="fade-up" data-aos-duration="1400">
                                                <div class="number">465K</div>
                                                <div class="text">Projects completed in last 5 years</div>
                                            </div>
                                        </div>
                                        <div class="bizzen-button mt-30" data-aos="fade-up" data-aos-duration="1600">
                                            <a href="{{ url('/about') }}" class="theme-btn style-one">MORE ABOUT US<i class="far fa-arrow-right"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section><!--======  End Who We Section  ======-->
                
@endsection
