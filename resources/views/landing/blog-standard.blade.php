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
                                            <li>Blog Standard</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section><!--======  End Page Hero Section  ======-->
                    <!--======  Start Blog Grid Section  ======-->
                    <section class="bizzen-blog-standard-sec pt-120 pb-120">
                        <div class="container">
                            <div class="row">
                                <div class="col-xl-8">
                                    <!--=== Blog Standard Wrapper ===-->
                                    <div class="blog-standard-wrapper">
                                        <!--=== Bizzen Blog Post ===-->
                                        <div class="bizzen-blog-post-item style-two mb-35" data-aos="fade-up" data-aos-duration="1000">
                                            <div class="post-thumbnail">
                                                <img src="{{ asset('landing/images/innerpage/blog/blog-std1.jpg') }}" alt="Blog Grid">
                                                <div class="date">21 <span>july</span></div>
                                            </div>
                                            <div class="post-content">
                                                <div class="post-meta">
                                                    <span><i class="far fa-user"></i> By <a href="#">Admin</a></span>
                                                    <span><i class="far fa-tags"></i><a href="#">Corporate</a></span>
                                                    <span><i class="far fa-comment"></i><a href="#">Comments (03)</a></span>
                                                </div>
                                                <h4 class="title"><a href="{{ url('/news-details') }}">Mastering change management kye lessons for businesses</a></h4>
                                                <p>Our mission is to empowers businesses size to thrive in an businesses ever changing marketplace. committed to the delivering exceptionals the value through strategic inset, innovative approaches. Our consulting of our missing empower businesses of all sizes to thrive. Committed to the delivering exceptional</p>
                                                <a href="{{ url('/news-details') }}" class="theme-btn style-one">Read More <i class="far fa-arrow-right"></i></a>
                                            </div>
                                        </div>
                                        <!--=== Bizzen Blog Post ===-->
                                        <div class="bizzen-blog-post-item style-two mb-35" data-aos="fade-up" data-aos-duration="1200">
                                            <div class="post-thumbnail">
                                                <img src="{{ asset('landing/images/innerpage/blog/blog-std2.jpg') }}" alt="Blog Grid">
                                                <div class="date">21 <span>july</span></div>
                                            </div>
                                            <div class="post-content">
                                                <div class="post-meta">
                                                    <span><i class="far fa-user"></i> By <a href="#">Admin</a></span>
                                                    <span><i class="far fa-tags"></i><a href="#">Corporate</a></span>
                                                    <span><i class="far fa-comment"></i><a href="#">Comments (03)</a></span>
                                                </div>
                                                <h4 class="title"><a href="{{ url('/news-details') }}">Harness digital transformation a roadmap for businesses</a></h4>
                                                <p>Our mission is to empowers businesses size to thrive in an businesses ever changing marketplace. committed to the delivering exceptionals the value through strategic inset, innovative approaches. Our consulting of our missing empower businesses of all sizes to thrive. Committed to the delivering exceptional</p>
                                                <a href="{{ url('/news-details') }}" class="theme-btn style-one">Read More <i class="far fa-arrow-right"></i></a>
                                            </div>
                                        </div>
                                        <!--=== Bizzen Blog Post ===-->
                                        <div class="bizzen-blog-post-item style-two mb-35" data-aos="fade-up" data-aos-duration="1600">
                                            <div class="post-thumbnail">
                                                <img src="{{ asset('landing/images/innerpage/blog/blog-std3.jpg') }}" alt="Blog Grid">
                                                <div class="date">21 <span>july</span></div>
                                            </div>
                                            <div class="post-content">
                                                <div class="post-meta">
                                                    <span><i class="far fa-user"></i> By <a href="#">Admin</a></span>
                                                    <span><i class="far fa-tags"></i><a href="#">Corporate</a></span>
                                                    <span><i class="far fa-comment"></i><a href="#">Comments (03)</a></span>
                                                </div>
                                                <h4 class="title"><a href="{{ url('/news-details') }}">Why every entrepreneur needs solid digital marketing</a></h4>
                                                <p>Our mission is to empowers businesses size to thrive in an businesses ever changing marketplace. committed to the delivering exceptionals the value through strategic inset, innovative approaches. Our consulting of our missing empower businesses of all sizes to thrive. Committed to the delivering exceptional</p>
                                                <a href="{{ url('/news-details') }}" class="theme-btn style-one">Read More <i class="far fa-arrow-right"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="theme-pagination mt-30 mb-40" data-aos="fade-up" data-aos-duration="1800">
                                        <ul>
                                            <li><a href="#"><i class="far fa-arrow-left"></i></a></li>
                                            <li><a href="#">01</a></li>
                                            <li><a href="#">02</a></li>
                                            <li><a href="#">03</a></li>
                                            <li><a href="#"><i class="far fa-arrow-right"></i></a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="col-xl-4">
                                    <!--=== Sidebar widget Area ===-->
                                    <div class="sidebar-widget-area mb-20">
                                        <!--===  Sidebar Widget  ===-->
                                        <div class="sidebar-widget sidebar-search-widget mb-30" data-aos="fade-up" data-aos-duration="600">
                                            <div class="widget-content">
                                                <form>
                                                    <div class="form-group">
                                                        <input type="search" class="form_control" placeholder="Enter Keyword" name="search" required>
                                                        <button class="search-btn"><i class="far fa-search"></i></button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                        <!--===  Sidebar Widget  ===-->
                                        <div class="sidebar-widget sidebar-nav-widget mb-30" data-aos="fade-up" data-aos-duration="800">
                                            <h4 class="widget-title">Category</h4>
                                            <div class="widget-content">
                                                <ul>
                                                    <li><a href="#">Business Consulting <span><i class="far fa-arrow-right"></i></span></a></li>
                                                    <li><a href="#">Artificial Intelligence<span><i class="far fa-arrow-right"></i></span></a></li>
                                                    <li><a href="#">Marketing<span><i class="far fa-arrow-right"></i></span></a></li>
                                                    <li><a href="#">Consultation<span><i class="far fa-arrow-right"></i></span></a></li>
                                                    <li><a href="#">Management<span><i class="far fa-arrow-right"></i></span></a></li>
                                                    <li><a href="#">Customer Engagement<span><i class="far fa-arrow-right"></i></span></a></li>
                                                </ul>
                                            </div>
                                        </div>
                                        <!--=== Sidebar Widget ===-->
                                        <div class="sidebar-widget sidebar-post-widget mb-40" data-aos="fade-up" data-aos-duration="1000">
                                            <h4 class="widget-title">Recent Posts</h4>
                                            <div class="widget-content">
                                                <ul class="recent-post-list">
                                                    <li class="post-thumbnail-content mb-4">
                                                        <img src="{{ asset('landing/images/innerpage/blog/post-thumb1.jpg') }}" alt="post thumb">
                                                        <div class="post-title-date">
                                                            <span class="posted-on"><a href="#">Jun 15, 2025</a></span>
                                                            <h6><a href="{{ url('/news-details') }}">Social Media Brand Tips business</a></h6>
                                                        </div>
                                                    </li>
                                                    <li class="post-thumbnail-content mb-4">
                                                        <img src="{{ asset('landing/images/innerpage/blog/post-thumb2.jpg') }}" alt="post thumb">
                                                        <div class="post-title-date">
                                                            <span class="posted-on"><a href="#">Jun 15, 2025</a></span>
                                                            <h6><a href="{{ url('/news-details') }}">Scaling Your Business with Expert Agency</a></h6>
                                                        </div>
                                                    </li>
                                                    <li class="post-thumbnail-content mb-4">
                                                        <img src="{{ asset('landing/images/innerpage/blog/post-thumb3.jpg') }}" alt="post thumb">
                                                        <div class="post-title-date">
                                                            <span class="posted-on"><a href="#">Jun 15, 2025</a></span>
                                                            <h6><a href="{{ url('/news-details') }}">Business Trends in the Digital Landscape</a></h6>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <!--=== Sidebar Widget ===-->
                                        <div class="sidebar-widget sidebar-tag-widget mb-30" data-aos="fade-up" data-aos-duration="1200">
                                            <h4 class="widget-title">Popular Tags</h4>
                                            <div class="widget-content">
                                                <a href="#">Corporate</a>
                                                <a href="#">Advisor</a>
                                                <a href="#">Economy</a>
                                                <a href="#">Finance</a>
                                                <a href="#">Marketing</a>
                                                <a href="#">Data</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                
@endsection
