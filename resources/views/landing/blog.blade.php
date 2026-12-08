@extends('landing.layouts.app')
@section('content')
                    <!--======  Start Page Hero Section  ======-->
                    <section class="page-hero bg_cover p-r z-1" style="background-image: url(/landing/images/innerpage/bg/page-bg.jpg);">
                        <div class="container">
                            <div class="row justify-content-center">
                                <div class="col-lg-10">
                                    <div class="page-content text-center">
                                        <h1>Explore Our Latest News</h1>
                                        <ul>
                                            <li><a href="{{ url('/') }}">Home</a></li>
                                            <li>Blog Grid</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section><!--======  End Page Hero Section  ======-->
                    <!--======  Start Blog Grid Section  ======-->
                    <section class="bizzen-blog-grid-sec pt-120 pb-120">
                        <div class="container">
                            <div class="row">
                                <div class="col-xl-4 col-md-6 col-sm-12">
                                    <!--=== Bizzen Blog Post ===-->
                                    <div class="bizzen-blog-post-item style-two mb-35" data-aos="fade-up" data-aos-duration="1000">
                                        <div class="post-thumbnail">
                                            <img src="{{ asset('landing/images/innerpage/blog/blog-grid1.jpg') }}" alt="Blog Grid">
                                            <div class="date">21 <span>july</span></div>
                                        </div>
                                        <div class="post-content">
                                            <div class="post-meta">
                                                <span><i class="far fa-user"></i> By <a href="#">Admin</a></span>
                                                <span><i class="far fa-comment"></i><a href="#">Comments (03)</a></span>
                                            </div>
                                            <h4 class="title"><a href="{{ url('/news-details') }}">Mastering change management kye lessons for businesses</a></h4>
                                            <p>Our mission is to empowers businesses off our all size too thrive in an businesses ever changing </p>
                                            <a href="{{ url('/news-details') }}" class="read-more style-one">Read More <i class="far fa-arrow-right"></i></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-md-6 col-sm-12">
                                    <!--=== Bizzen Blog Post ===-->
                                    <div class="bizzen-blog-post-item style-two mb-35" data-aos="fade-up" data-aos-duration="1200">
                                        <div class="post-thumbnail">
                                            <img src="{{ asset('landing/images/innerpage/blog/blog-grid2.jpg') }}" alt="Blog Grid">
                                            <div class="date">21 <span>july</span></div>
                                        </div>
                                        <div class="post-content">
                                            <div class="post-meta">
                                                <span><i class="far fa-user"></i> By <a href="#">Admin</a></span>
                                                <span><i class="far fa-comment"></i><a href="#">Comments (03)</a></span>
                                            </div>
                                            <h4 class="title"><a href="{{ url('/news-details') }}">Harness digital transformation a roadmap for businesses</a></h4>
                                            <p>Our mission is to empowers businesses off our all size too thrive in an businesses ever changing </p>
                                            <a href="{{ url('/news-details') }}" class="read-more style-one">Read More <i class="far fa-arrow-right"></i></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-md-6 col-sm-12">
                                    <!--=== Bizzen Blog Post ===-->
                                    <div class="bizzen-blog-post-item style-two mb-35" data-aos="fade-up" data-aos-duration="1400">
                                        <div class="post-thumbnail">
                                            <img src="{{ asset('landing/images/innerpage/blog/blog-grid3.jpg') }}" alt="Blog Grid">
                                            <div class="date">21 <span>july</span></div>
                                        </div>
                                        <div class="post-content">
                                            <div class="post-meta">
                                                <span><i class="far fa-user"></i> By <a href="#">Admin</a></span>
                                                <span><i class="far fa-comment"></i><a href="#">Comments (03)</a></span>
                                            </div>
                                            <h4 class="title"><a href="{{ url('/news-details') }}">Why every entrepreneur needs solid digital marketing</a></h4>
                                            <p>Our mission is to empowers businesses off our all size too thrive in an businesses ever changing </p>
                                            <a href="{{ url('/news-details') }}" class="read-more style-one">Read More <i class="far fa-arrow-right"></i></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-md-6 col-sm-12">
                                    <!--=== Bizzen Blog Post ===-->
                                    <div class="bizzen-blog-post-item style-two mb-35" data-aos="fade-up" data-aos-duration="1600">
                                        <div class="post-thumbnail">
                                            <img src="{{ asset('landing/images/innerpage/blog/blog-grid4.jpg') }}" alt="Blog Grid">
                                            <div class="date">21 <span>july</span></div>
                                        </div>
                                        <div class="post-content">
                                            <div class="post-meta">
                                                <span><i class="far fa-user"></i> By <a href="#">Admin</a></span>
                                                <span><i class="far fa-comment"></i><a href="#">Comments (03)</a></span>
                                            </div>
                                            <h4 class="title"><a href="{{ url('/news-details') }}">What consultants should know about working with nonprofits</a></h4>
                                            <p>Our mission is to empowers businesses off our all size too thrive in an businesses ever changing </p>
                                            <a href="{{ url('/news-details') }}" class="read-more style-one">Read More <i class="far fa-arrow-right"></i></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-md-6 col-sm-12">
                                    <!--=== Bizzen Blog Post ===-->
                                    <div class="bizzen-blog-post-item style-two mb-35" data-aos="fade-up" data-aos-duration="1800">
                                        <div class="post-thumbnail">
                                            <img src="{{ asset('landing/images/innerpage/blog/blog-grid5.jpg') }}" alt="Blog Grid">
                                            <div class="date">21 <span>july</span></div>
                                        </div>
                                        <div class="post-content">
                                            <div class="post-meta">
                                                <span><i class="far fa-user"></i> By <a href="#">Admin</a></span>
                                                <span><i class="far fa-comment"></i><a href="#">Comments (03)</a></span>
                                            </div>
                                            <h4 class="title"><a href="{{ url('/news-details') }}">Innovative solutions for business success dynamic from today</a></h4>
                                            <p>Our mission is to empowers businesses off our all size too thrive in an businesses ever changing </p>
                                            <a href="{{ url('/news-details') }}" class="read-more style-one">Read More <i class="far fa-arrow-right"></i></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-md-6 col-sm-12">
                                    <!--=== Bizzen Blog Post ===-->
                                    <div class="bizzen-blog-post-item style-two mb-35" data-aos="fade-up" data-aos-duration="2000">
                                        <div class="post-thumbnail">
                                            <img src="{{ asset('landing/images/innerpage/blog/blog-grid6.jpg') }}" alt="Blog Grid">
                                            <div class="date">21 <span>july</span></div>
                                        </div>
                                        <div class="post-content">
                                            <div class="post-meta">
                                                <span><i class="far fa-user"></i> By <a href="#">Admin</a></span>
                                                <span><i class="far fa-comment"></i><a href="#">Comments (03)</a></span>
                                            </div>
                                            <h4 class="title"><a href="{{ url('/news-details') }}">Spending Habits, 13 Tips for grow Your Money.</a></h4>
                                            <p>Our mission is to empowers businesses off our all size too thrive in an businesses ever changing </p>
                                            <a href="{{ url('/news-details') }}" class="read-more style-one">Read More <i class="far fa-arrow-right"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="theme-pagination text-center mt-30" data-aos="fade-up" data-aos-duration="2200">
                                        <ul>
                                            <li><a href="#"><i class="far fa-arrow-left"></i></a></li>
                                            <li><a href="#">01</a></li>
                                            <li><a href="#">02</a></li>
                                            <li><a href="#">03</a></li>
                                            <li><a href="#"><i class="far fa-arrow-right"></i></a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                
@endsection
