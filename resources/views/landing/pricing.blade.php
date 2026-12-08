@extends('landing.layouts.app')
@section('content')
                    <!--======  Start Page Hero Section  ======-->
                    <section class="page-hero bg_cover p-r z-1" style="background-image: url(/landing/images/innerpage/bg/page-bg.jpg);">
                        <div class="container">
                            <div class="row justify-content-center">
                                <div class="col-lg-10">
                                    <div class="page-content text-center">
                                        <h1>Our Membership & pricing</h1>
                                        <ul>
                                            <li><a href="{{ url('/') }}">Home</a></li>
                                            <li>Pricing</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section><!--======  End Page Hero Section  ======-->
                    <!--======  Start Pricing Section  ======-->
                    <section class="bizzen-pricing-sec pt-115 pb-75">
                        <div class="container">
                            <div class="row justify-content-center">
                                <div class="col-xl-6 col-lg-8">
                                    <!--=== Section Title ===-->
                                    <div class="section-title text-center mb-45">
                                        <span class="sub-title" data-aos="fade-down" data-aos-duration="1000">Our Featured Projects</span>
                                        <h2 class="text-anm">Choose The Plan That’s Right For You</h2>
                                    </div>
                                    <div class="theme-switch-box justify-content-center mb-55" data-aos="fade-up" data-aos-duration="1200">
                                        <span class="left">Monthly</span>
                                        <label class="switch" for="pricingBox">
                                            <input type="checkbox" id="pricingBox">
                                            <span class="slider round"></span>
                                        </label>
                                        <span class="right">Yearly</span>
                                    </div>
                                </div>
                            </div>
                            <div class="row justify-content-center">
                                <div class="col-xl-4 col-md-6 col-sm-12">
                                    <!--=== Bizzen Pricing Item ===-->
                                    <div class="bizzen-pricing-item style-one mb-40" data-aos="fade-up" data-aos-duration="1200">
                                        <div class="pricing-header">
                                            <h2 class="price" data-month="29" data-year="348"><span class="currency">$</span>29 <span class="duration">/Month</span></h2>
                                            <h4 class="plan">Starter Package</h4>
                                            <p>We are dedicated to guiding you on your financial journey with expertise </p>
                                        </div>
                                        <div class="pricing-body">
                                            <h4>What’s Included?</h4>
                                            <ul class="check-list style-one">
                                                <li class="check"><i class="fas fa-badge-check"></i>Unlimited Products Updates</li>
                                                <li class="check"><i class="fas fa-badge-check"></i>Custom Infrastructure</li>
                                                <li class="check"><i class="fas fa-badge-check"></i>Custom Permission</li>
                                                <li class="check"><i class="fas fa-badge-check"></i>Custom Design and Replace</li>
                                                <li class="uncheck"><i class="fas fa-badge-check"></i>Unlimited Feature Updates</li>
                                                <li class="uncheck"><i class="fas fa-badge-check"></i>24/7 Hour Customer Support</li>
                                            </ul>
                                        </div>
                                        <div class="pricing-footer">
                                            <button class="theme-btn style-one">Get Consultation<i class="far fa-arrow-right"></i></button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-md-6 col-sm-12">
                                    <!--=== Bizzen Pricing Item ===-->
                                    <div class="bizzen-pricing-item style-one mb-40" data-aos="fade-up" data-aos-duration="1400">
                                        <div class="ribbon">Most Popular</div>
                                        <div class="pricing-header">
                                            <h2 class="price" data-month="69" data-year="828"><span class="currency">$</span>69<span class="duration">/Month</span></h2>
                                            <h4 class="plan">Comprehensive Plan</h4>
                                            <p>We are dedicated to guiding you on your financial journey with expertise </p>
                                        </div>
                                        <div class="pricing-body">
                                            <h4>What’s Included?</h4>
                                            <ul class="check-list style-one">
                                                <li class="check"><i class="fas fa-badge-check"></i>Unlimited Products Updates</li>
                                                <li class="check"><i class="fas fa-badge-check"></i>Custom Infrastructure</li>
                                                <li class="check"><i class="fas fa-badge-check"></i>Custom Permission</li>
                                                <li class="check"><i class="fas fa-badge-check"></i>Custom Design and Replace</li>
                                                <li class="check"><i class="fas fa-badge-check"></i>Unlimited Feature Updates</li>
                                                <li class="uncheck"><i class="fas fa-badge-check"></i>24/7 Hour Customer Support</li>
                                            </ul>
                                        </div>
                                        <div class="pricing-footer">
                                            <button class="theme-btn style-one">Get Consultation<i class="far fa-arrow-right"></i></button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-md-6 col-sm-12">
                                    <!--=== Bizzen Pricing Item ===-->
                                    <div class="bizzen-pricing-item style-one mb-40" data-aos="fade-up" data-aos-duration="1600">
                                        <div class="pricing-header">
                                            <h2 class="price" data-month="99" data-year="1188"><span class="currency">$</span>99<span class="duration">/Month</span></h2>
                                            <h4 class="plan">Premium Plan</h4>
                                            <p>We are dedicated to guiding you on your financial journey with expertise </p>
                                        </div>
                                        <div class="pricing-body">
                                            <h4>What’s Included?</h4>
                                            <ul class="check-list style-one">
                                                <li class="check"><i class="fas fa-badge-check"></i>Unlimited Products Updates</li>
                                                <li class="check"><i class="fas fa-badge-check"></i>Custom Infrastructure</li>
                                                <li class="check"><i class="fas fa-badge-check"></i>Custom Permission</li>
                                                <li class="check"><i class="fas fa-badge-check"></i>Custom Design and Replace</li>
                                                <li class="check"><i class="fas fa-badge-check"></i>Unlimited Feature Updates</li>
                                                <li class="check"><i class="fas fa-badge-check"></i>24/7 Hour Customer Support</li>
                                            </ul>
                                        </div>
                                        <div class="pricing-footer">
                                            <button class="theme-btn style-one">Get Consultation<i class="far fa-arrow-right"></i></button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section><!--======  End Pricing Section  ======-->
                    <!--======  Start Company Section  ======-->
                    <section class="bizzen-company-sec pb-120">
                        <div class="container">
                            <div class="row">
                                <div class="col-lg-12">
                                    <!-- Text Box -->
                                    <div class="text-box text-center mb-40" data-aos="fade-up" data-aos-duration="1000">
                                        <h6>Worked with world’s famous brands and partners</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="container-fluid">
                            <!-- Company Slider -->
                            <div class="clients-slider" data-aos="fade-up" data-aos-duration="1200">
                                <!-- Bizzen Client Item -->
                                <div class="bizzen-client-item">
                                    <div class="client-img">
                                        <img src="{{ asset('landing/images/innerpage/company/client-img1.png') }}" alt="client Logo">
                                    </div>
                                </div>
                                <!-- Bizzen Client Item -->
                                <div class="bizzen-client-item">
                                    <div class="client-img">
                                        <img src="{{ asset('landing/images/innerpage/company/client-img2.png') }}" alt="client Logo">
                                    </div>
                                </div>
                                <!-- Bizzen Client Item -->
                                <div class="bizzen-client-item">
                                    <div class="client-img">
                                        <img src="{{ asset('landing/images/innerpage/company/client-img3.png') }}" alt="client Logo">
                                    </div>
                                </div>
                                <!-- Bizzen Client Item -->
                                <div class="bizzen-client-item">
                                    <div class="client-img">
                                        <img src="{{ asset('landing/images/innerpage/company/client-img4.png') }}" alt="client Logo">
                                    </div>
                                </div>
                                <!-- Bizzen Client Item -->
                                <div class="bizzen-client-item">
                                    <div class="client-img">
                                        <img src="{{ asset('landing/images/innerpage/company/client-img5.png') }}" alt="client Logo">
                                    </div>
                                </div>
                                <!-- Bizzen Client Item -->
                                <div class="bizzen-client-item">
                                    <div class="client-img">
                                        <img src="{{ asset('landing/images/innerpage/company/client-img6.png') }}" alt="client Logo">
                                    </div>
                                </div>
                                <!-- Bizzen Client Item -->
                                <div class="bizzen-client-item">
                                    <div class="client-img">
                                        <img src="{{ asset('landing/images/innerpage/company/client-img2.png') }}" alt="client Logo">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section><!--======  End Company Section  ======-->
                
@endsection
