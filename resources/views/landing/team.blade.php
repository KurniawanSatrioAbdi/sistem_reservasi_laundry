@extends('landing.layouts.app')

@section('content')
    <!--======  Start Page Hero Section  ======-->
    <section class="page-hero bg_cover p-r z-1" style="background-image: url('{{ asset('landing/images/innerpage/bg/page-bg.jpg') }}');">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="page-content text-center">
                        <h1>Tim Profesional Kurnia Laundry</h1>
                        <ul>
                            <li><a href="{{ url('/') }}">Beranda</a></li>
                            <li>Tim Kami</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section><!--======  End Page Hero Section  ======-->

    <!--======  Start Team Section  ======-->
    <section class="bizzen-team pt-115 pb-80">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-4 col-md-6 col-sm-12">
                    <!--=== Bizzen Team Item ===-->
                    <div class="bizzen-team-item style-one mb-30" data-aos="fade-up" data-aos-duration="1000">
                        <div class="member-image">
                            <img src="{{ asset('landing/images/innerpage/team/resized (13).png') }}" alt="Kurniawan">
                            <div class="hover-content">
                                <div class="content-wrap">
                                    <div class="social-box">
                                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                                        <a href="#"><i class="fab fa-instagram"></i></a>
                                        <a href="#"><i class="fab fa-whatsapp"></i></a>
                                    </div>
                                    <div class="member-info text-center">
                                        <h4 class="title"><a href="{{ route('team.details', ['member' => 'kurniawan']) }}">Kurniawan</a></h4>
                                        <span class="position">Founder &amp; Owner</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6 col-sm-12">
                    <!--=== Bizzen Team Item ===-->
                    <div class="bizzen-team-item style-one mb-30" data-aos="fade-up" data-aos-duration="1200">
                        <div class="member-image">
                            <img src="{{ asset('landing/images/innerpage/team/resized (12).png') }}" alt="Satria">
                            <div class="hover-content">
                                <div class="content-wrap">
                                    <div class="social-box">
                                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                                        <a href="#"><i class="fab fa-instagram"></i></a>
                                        <a href="#"><i class="fab fa-whatsapp"></i></a>
                                    </div>
                                    <div class="member-info text-center">
                                        <h4 class="title"><a href="{{ route('team.details', ['member' => 'satria']) }}">Satria</a></h4>
                                        <span class="position">Manajer Operasional</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6 col-sm-12">
                    <!--=== Bizzen Team Item ===-->
                    <div class="bizzen-team-item style-one mb-30" data-aos="fade-up" data-aos-duration="1400">
                        <div class="member-image">
                            <img src="{{ asset('landing/images/innerpage/team/team-img7.jpg') }}" alt="Maurix">
                            <div class="hover-content">
                                <div class="content-wrap">
                                    <div class="social-box">
                                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                                        <a href="#"><i class="fab fa-instagram"></i></a>
                                        <a href="#"><i class="fab fa-whatsapp"></i></a>
                                    </div>
                                    <div class="member-info text-center">
                                        <h4 class="title"><a href="{{ route('team.details', ['member' => 'maurix']) }}">Maurix</a></h4>
                                        <span class="position">Quality Control</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section><!--======  End Team Section  ======-->
@endsection