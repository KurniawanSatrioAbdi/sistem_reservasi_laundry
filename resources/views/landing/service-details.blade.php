@extends('landing.layouts.app')
@section('content')
                    <!--======  Start Page Hero Section  ======-->
                    <section class="page-hero bg_cover p-r z-1" style="background-image: url(/landing/images/innerpage/bg/page-bg.jpg);">
                        <div class="container">
                            <div class="row justify-content-center">
                                <div class="col-lg-10">
                                    <div class="page-content text-center">
                                        <h1>Single Services Details</h1>
                                        <ul>
                                            <li><a href="{{ url('/') }}">Home</a></li>
                                            <li>Service Details</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section><!--======  End Page Hero Section  ======-->
                    <!--======  Start Service Details Section  ======-->
                    <section class="service-details-sec pt-120 pb-95">
                        <div class="container">
                            <!--=== Service Details Wrapper ===-->
                            <div class="service-details-wrapper">
                                <!--=== Service Main ===-->
                                <div class="service-item-main mb-60">
                                    <div class="service-thumbnail mb-30" data-aos="fade-up" data-aos-duration="800">
                                        <img src="{{ asset('landing/images/innerpage/service/service-single1.jpg') }}" alt="service image">
                                    </div>
                                    <div class="service-content" data-aos="fade-up" data-aos-duration="800">
                                        <h4 class="title">Strategic planning and execution in the comprehensive process of formulating goals</h4>
                                        <p>Nam posuere mauris enim, quis pretium elit placerat id  Fusce egestas nisi vel ipsum vehicula facilisis In pulvinar imperdiet venenatis  Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Donec eu pulvinar lorem. Etiam vestibulum ligula quis nisl feugiat, consectetur placerat augue vestibulum  Nulla aliquam elit eu diam pharetra.</p>
                                        <p>Fusce egestas nisi vel ipsum vehicula facilisis. In pulvinar imperdiet venenatis. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Donec eu pulvinar lorem. Etiam vestibulum ligula quis nisl feugiat, consectetur placerat augue vestibulum.</p>
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <h3 class="mb-15">Benefits With Our Service</h3>
                                                <ul class="check-list style-two mb-40">
                                                    <li>Clear vision and direction for your business for consultings.</li>
                                                    <li>Enhanced ability to anticipate and respond to market changes.</li>
                                                    <li>Data-driven decision-making for strategic planning execution.</li>
                                                    <li>We collect require documents & send for check</li>
                                                    <li>Structured approach to achieving your business goals.</li>
                                                    <li>We check the documents & send for final approval</li>
                                                    <li>Structured approach to achieving your business goals.</li>
                                                </ul>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="bizzen-image mb-40">
                                                    <img src="{{ asset('landing/images/innerpage/service/service-single2.jpg') }}" alt="service image">
                                                </div>
                                            </div>
                                            <p>Nam posuere mauris enim, quis pretium elit placerat id  Fusce egestas nisi vel ipsum vehicula facilisis In pulvinar imperdiet venenatis  Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Donec eu pulvinar lorem. Etiam vestibulum ligula quis nisl feugiat, consectetur placerat augue vestibulum  Nulla aliquam elit eu diam pharetra  Fusce egestas nisi vel ipsum vehicula facilisis. In pulvinar imperdiet venenatis. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Donec eu pulvinar lorem. Etiam vestibulum ligula quis nisl feugiat, consectetur placerat augue vestibulum..</p>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="bizzen-image mb-60">
                                                        <img src="{{ asset('landing/images/innerpage/service/service-single3.jpg') }}" alt="service image">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="bizzen-image mb-60">
                                                        <img src="{{ asset('landing/images/innerpage/service/service-single4.jpg') }}" alt="service image">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!--=== Process Wrapper ===-->
                                <div class="process-wrapper">
                                    <div class="row">
                                        <div class="col-xl-3 col-md-6 col-sm-12">
                                            <!--=== Bizzen Process Item ===-->
                                            <div class="bizzen-process-item style-three mb-40" data-aos="fade-up" data-aos-duration="800">
                                                <div class="line"></div>
                                                <div class="number">01</div>
                                                <div class="content">
                                                    <h4>Online Application</h4>
                                                    <p>Our consultancy excels providing quick solutions tailored </p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-3 col-md-6 col-sm-12">
                                            <!--=== Bizzen Process Item ===-->
                                            <div class="bizzen-process-item style-three mb-40" data-aos="fade-up" data-aos-duration="1000">
                                                <div class="line"></div>
                                                <div class="number">02</div>
                                                <div class="content">
                                                    <h4>Pick A Plan</h4>
                                                    <p>Our consultancy excels providing quick solutions tailored </p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-3 col-md-6 col-sm-12">
                                            <!--=== Bizzen Process Item ===-->
                                            <div class="bizzen-process-item style-three mb-40" data-aos="fade-up" data-aos-duration="1200">
                                                <div class="line"></div>
                                                <div class="number">03</div>
                                                <div class="content">
                                                    <h4>Compare Quotes</h4>
                                                    <p>Our consultancy excels providing quick solutions tailored </p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-3 col-md-6 col-sm-12">
                                            <!--=== Bizzen Process Item ===-->
                                            <div class="bizzen-process-item style-three mb-40" data-aos="fade-up" data-aos-duration="1400">
                                                <div class="line"></div>
                                                <div class="number">04</div>
                                                <div class="content">
                                                    <h4>Solutions tailored</h4>
                                                    <p>Our consultancy excels providing quick solutions tailored </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!--=== Intro Wrapper ===-->
                                <div class="intro-wrapper mb-80" data-aos="fade-up" data-aos-duration="1600">
                                    <h3 class="mb-20">Kye features</h3>
                                    <p class="mb-25">Our service guides you through the entire strategic planning process, from initial goal formulation to precise execution. Start with a thorough assessment of your current position and market landscape, then help you define clear, actionable objectives aligned with your vision. Our approach includes developing detailed action plans.
</p>
                                    <p class="mb-25">Formulating and implementing business goals. We begin with an in-depth analysis of your business and market to identify opportunities and challenges. From there, we work with you to define clear, actionable.</p>
                                    <div class="bizzen-image-box">
                                        <img src="{{ asset('landing/images/innerpage/service/intro-img1.jpg') }}" alt="intro image">
                                        <div class="play-button">
                                            <a href="https://www.youtube.com/watch?v=H7jpB4WnAH8" class="video-popup"><img src="{{ asset('landing/images/innerpage/service/play-btn.png') }}" alt="play button"></a>
                                        </div>
                                    </div>
                                </div>
                                <!--=== Faq Wrapper ===-->
                                <div class="faq-wrapper">
                                    <div class="row">
                                        <div class="col-xl-6">
                                            <div class="section-title">
                                                <span class="sub-title" data-aos="fade-down" data-aos-duration="1000">Faq</span>
                                                <h2 class="text-anm">Get Every Single <br> Answer From Here</h2>
                                            </div>
                                            <div class="bizzen-button mt-40 mb-5 mb-xl-0" data-aos="fade-up" data-aos-duration="1200">
                                                <a href="{{ url('/faqs') }}" class="theme-btn style-one">See ALL <i class="far fa-arrow-right"></i></a>
                                            </div>
                                        </div>
                                        <div class="col-xl-6">
                                            <!--====== Accordion  ======-->
                                            <div class="accordion" id="accordionOne" data-aos="fade-up" data-aos-duration="1000">
                                                <!--====== Accordion Item  ======-->
                                                <div class="accordion-card style-two mb-25">
                                                    <div class="accordion-header">
                                                        <h6 class="accordion-title" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="true">
                                                            What my product from the competition?
                                                        </h6>
                                                    </div>
                                                    <div id="collapse1" class="accordion-collapse collapse show" data-bs-parent="#accordionOne">
                                                        <div class="accordion-content">
                                                            <p>There are many variations of passages of Lom Ipsum available, but the majority have suffered alteration in form, by injected humor, or randomized</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!--====== Accordion Item  ======-->
                                                <div class="accordion-card style-two mb-25">
                                                    <div class="accordion-header">
                                                        <h6 class="accordion-title" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="false">
                                                            How much powering do my suppliers have?
                                                        </h6>
                                                    </div>
                                                    <div id="collapse2" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                                                        <div class="accordion-content">
                                                            <p>There are many variations of passages of Lom Ipsum available, but the majority have suffered alteration in form, by injected humor, or randomized</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!--====== Accordion Item  ======-->
                                                <div class="accordion-card style-two mb-25">
                                                    <div class="accordion-header">
                                                        <h6 class="accordion-title" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="false">
                                                            Does my business have a moat around it?
                                                        </h6>
                                                    </div>
                                                    <div id="collapse3" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                                                        <div class="accordion-content">
                                                            <p>There are many variations of passages of Lom Ipsum available, but the majority have suffered alteration in form, by injected humor, or randomized</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!--====== Accordion Item  ======-->
                                                <div class="accordion-card style-two mb-25">
                                                    <div class="accordion-header">
                                                        <h6 class="accordion-title" data-bs-toggle="collapse" data-bs-target="#collapse4" aria-expanded="false">
                                                            Can a business consultant guarantee results?
                                                        </h6>
                                                    </div>
                                                    <div id="collapse4" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                                                        <div class="accordion-content">
                                                            <p>There are many variations of passages of Lom Ipsum available, but the majority have suffered alteration in form, by injected humor, or randomized</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section><!--======  End Service Details Section  ======-->
                
@endsection
