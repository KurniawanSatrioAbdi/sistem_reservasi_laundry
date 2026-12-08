@extends('landing.layouts.app')
@section('content')
                    <!--======  Start Page Hero Section  ======-->
                    <section class="page-hero bg_cover p-r z-1" style="background-image: url(/landing/images/innerpage/bg/page-bg.jpg);">
                        <div class="container">
                            <div class="row justify-content-center">
                                <div class="col-lg-10">
                                    <div class="page-content text-center">
                                        <h1>Looks like you took a wrong turn</h1>
                                        <ul>
                                            <li><a href="{{ url('/') }}">Home</a></li>
                                            <li>404</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section><!--======  End Page Hero Section  ======-->
                    <!--======  Start 404 Section  ======-->
                    <section class="bizzen-error-sec pt-120 pb-120">
                        <div class="container">
                            <div class="row justify-content-center">
                                <div class="col-lg-10">
                                    <!--=== Bizzen Content Box ===-->
                                    <div class="bizzen-content-box text-center">
                                        <div class="bizzen-image mb-35" data-aos="fade-up" data-aos-duration="1000">
                                            <img src="{{ asset('landing/images/innerpage/404/404.png') }}" alt="404 Error">
                                        </div>
                                        <h1 data-aos="fade-up" data-aos-duration="1200"><span>Oops!</span> Page not found</h1>
                                        <p data-aos="fade-up" data-aos-duration="1400">The page you are looking for does not exist</p>
                                        <div class="bizzen-button" data-aos-duration="1600">
                                            <a href="{{ url('/') }}" class="theme-btn style-one">Back To Home</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section><!--======  End 404 Section  ======-->
                
@endsection
