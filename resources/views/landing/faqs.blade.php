@extends('landing.layouts.app')
@section('content')
                    <!--======  Start Page Hero Section  ======-->
                    <section class="page-hero bg_cover p-r z-1" style="background-image: url(/landing/images/innerpage/bg/page-bg.jpg);">
                        <div class="container">
                            <div class="row justify-content-center">
                                <div class="col-lg-10">
                                    <div class="page-content text-center">
                                        <h1>Questions & Answers</h1>
                                        <ul>
                                            <li><a href="{{ url('/') }}">Home</a></li>
                                            <li>FAQ</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section><!--======  End Page Hero Section  ======-->
                    <!--======  Start Faq Section  ======-->
                    <section class="bizzen-faq-sec pt-115 pb-95">
                        <div class="container">
                            <div class="row">
                                <div class="col-xl-6">
                                    <div class="bizzen-content-box mb-5 mb-xl-0">
                                        <div class="section-title">
                                            <span class="sub-title" data-aos="fade-down" data-aos-duration="1000">Faq</span>
                                            <h2 class="text-anm">Get Every Single <br> Answer From Here</h2>
                                        </div>
                                        <p data-aos="fade-up" data-aos-duration="1200">Our mission is to empowers businesses off our all size too thrive in businesses ever changing marketplaces. In today's dynamicis business environment, the key to success lies. Exceptionalis values through out strategic </p>
                                    </div>
                                </div>
                                <div class="col-xl-6">
                                    <!--====== Accordion  ======-->
                                    <div class="accordion" id="accordionOne" data-aos="fade-up" data-aos-duration="1200">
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
                                        <!--====== Accordion Item  ======-->
                                        <div class="accordion-card style-two mb-25">
                                            <div class="accordion-header">
                                                <h6 class="accordion-title" data-bs-toggle="collapse" data-bs-target="#collapse5" aria-expanded="false">
                                                    What do you look for in a founding team?
                                                </h6>
                                            </div>
                                            <div id="collapse5" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                                                <div class="accordion-content">
                                                    <p>There are many variations of passages of Lom Ipsum available, but the majority have suffered alteration in form, by injected humor, or randomized</p>
                                                </div>
                                            </div>
                                        </div>
                                        <!--====== Accordion Item  ======-->
                                        <div class="accordion-card style-two mb-25">
                                            <div class="accordion-header">
                                                <h6 class="accordion-title" data-bs-toggle="collapse" data-bs-target="#collapse6" aria-expanded="false">
                                                    Do you recommend Pay as you go or Pre pay?
                                                </h6>
                                            </div>
                                            <div id="collapse6" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                                                <div class="accordion-content">
                                                    <p>There are many variations of passages of Lom Ipsum available, but the majority have suffered alteration in form, by injected humor, or randomized</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                
@endsection
