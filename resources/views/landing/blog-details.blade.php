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
                                            <li>Blog Details</li>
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
                                    <div class="blog-details-wrapper">
                                        <!--=== Blog Post Main ===-->
                                        <div class="blog-post-main mb-70" data-aos="fade-up" data-aos-duration="1000">
                                            <div class="blog-post-item">
                                                <div class="post-thumbnail">
                                                    <img src="{{ asset('landing/images/innerpage/blog/single-blog1.jpg') }}" alt="Post Thumbnail">
                                                </div>
                                                <div class="post-content" data-aos="fade-up" data-aos-duration="800">
                                                    <div class="post-meta">
                                                        <span><i class="far fa-user"></i> By <a href="#">Admin</a></span>
                                                        <span><i class="far fa-tags"></i><a href="#">Corporate</a></span>
                                                        <span><i class="far fa-comment"></i><a href="#">Comments (03)</a></span>
                                                    </div>
                                                    <h4 class="title">Mastering change management kye lessons for businesses</h4>
                                                    <p>Tomfoolery crikey bits and bobs brilliant bamboozled down the pub amongst brolly hanky panky, cack bonnet arse over tit burke bugger all mate bodge. cillum dolore fugiat pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui official deserunt mollit anim id est laborum.Suspendisse interdum consectetur libero id faucib nisl. Lacus vel facilisis volutpat est velit egestas.</p>
                                                    <p>Tempus imperdiet nulla malesuada pellentesque elit eget gravida cum. Sit amet ris nullam eget felis. Enim praesent elementum facilisis leo. Ultricies leo integer.</p>
                                                    <blockquote>
                                                        <div class="icon">
                                                            <img src="{{ asset('landing/images/innerpage/blog/quote.png') }}" alt="quote">
                                                        </div>
                                                        <div class="content">
                                                            <p>Modern lifeblood of mobile phones and tablets today. The true potential your phone tions can provide utility. Apps come under variousof mobile.</p>
                                                            <h5>Annette Black</h5>
                                                        </div>
                                                    </blockquote>
                                                    <p>Tomfoolery crikey bits and bobs brilliant bamboozled down the pub amongst brolly hanky panky, cack bonnet arse over tit burke bugger all mate bodge. cillum dolore fugiat pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui official deserunt mollit anim id est laborum.Suspendisse interdum </p>
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="bizzen-image">
                                                                <img src="{{ asset('landing/images/innerpage/blog/single-blog2.jpg') }}" alt="Single blog">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="bizzen-image">
                                                                <img src="{{ asset('landing/images/innerpage/blog/single-blog3.jpg') }}" alt="Single blog">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <p>Tomfoolery crikey bits and bobs brilliant bamboozled down the pub amongst brolly hanky panky, cack bonnet arse over tit burke bugger all mate bodge. cillum dolore fugiat pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui official deserunt mollit anim id est laborum.Suspendisse interdum </p>
                                                </div>
                                            </div>
                                            <div class="entry-footer mt-30" data-aos="fade-up" data-aos-duration="1000">
                                                <div class="tag-links">
                                                    <span>Tag:</span>
                                                    <a href="#">Business</a>
                                                    <a href="#">Marketing</a>
                                                    <a href="#">Agency</a>
                                                </div>
                                                <div class="social-share">
                                                    <span>Share:</span>
                                                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                                                    <a href="#"><i class="fab fa-instagram"></i></a>
                                                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                                                    <a href="#"><i class="fab fa-twitter"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                        <!--=== Post Navigation ===-->
                                        <div class="comments-area mb-80" data-aos="fade-up" data-aos-duration="1200">
                                            <h3 class="comments-title">Popular Comments</h3>
                                            <ul class="comments-list">
                                                <li>
                                                    <div class="comment">
                                                        <div class="comment-avatar">
                                                            <img src="{{ asset('landing/images/innerpage/blog/comment1.jpg') }}" alt="comment author">
                                                        </div>
                                                        <div class="comment-wrap">
                                                            <div class="comment-author-content">
                                                                <span class="author-name">Mariya Dsuza<span class="date">16 Jun, 2025</span></span>
                                                                <p>Provide regular updates to donors and supporters through newsletters, social media, & the charity website, detailing how funds are being used and the impact achieved.</p>
                                                                <a href="#" class="reply"><i class="fas fa-reply"></i>Reply</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <ul class="comment-reply">
                                                        <li class="comment">
                                                            <div class="comment-avatar">
                                                                <img src="{{ asset('landing/images/innerpage/blog/comment2.jpg') }}" alt="comment author">
                                                            </div>
                                                            <div class="comment-wrap">
                                                                <div class="comment-author-content">
                                                                    <span class="author-name">Michel Phelops<span class="date">16 Jun, 2025</span></span>
                                                                    <p>Use metrics and feedback to assess the success of projects and programs, and share these results with the community to demonstrate accountability and build trust.</p>
                                                                    <a href="#" class="reply"><i class="fas fa-reply"></i>Reply</a>
                                                                </div>
                                                            </div>
                                                        </li>
                                                    </ul>
                                                </li>
                                                <li>
                                                    <div class="comment">
                                                        <div class="comment-avatar">
                                                            <img src="{{ asset('landing/images/innerpage/blog/comment2.jpg') }}" alt="comment author">
                                                        </div>
                                                        <div class="comment-wrap">
                                                            <div class="comment-author-content">
                                                                <span class="author-name">Michel Phelops<span class="date">16 Jun, 2025</span></span>
                                                                <p>Use metrics and feedback to assess the success of projects and programs, and share these results with the community to demonstrate accountability and build trust.</p>
                                                                <a href="#" class="reply"><i class="fas fa-reply"></i>Reply</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                        <!--=== Contact Wrapper ===-->
                                        <div class="comment-wrapper mb-50" data-aos="fade-up" data-aos-duration="1600">
                                            <h3 class="mb-30">Leave a Reply</h3>
                                            <form autocomplete="off" class="comment-form">
                                                <div class="row">
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <input type="text" class="form_control" placeholder="Name" name="name" required>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <input type="email" class="form_control" placeholder="Email" name="email" required>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-12">
                                                        <div class="form-group">
                                                            <textarea class="form_control" placeholder="Message" name="message" rows="5" cols="8"></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-12">
                                                        <div class="form-group">
                                                            <button class="theme-btn style-one">Submit Comment</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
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
                                                    <li><a href="#">Business Consulting <span><i class="far fa-angle-right"></i></span></a></li>
                                                    <li><a href="#">Artificial Intelligence<span><i class="far fa-angle-right"></i></span></a></li>
                                                    <li><a href="#">Marketing<span><i class="far fa-angle-right"></i></span></a></li>
                                                    <li><a href="#">Consultation<span><i class="far fa-angle-right"></i></span></a></li>
                                                    <li><a href="#">Management<span><i class="far fa-angle-right"></i></span></a></li>
                                                    <li><a href="#">Customer Engagement<span><i class="far fa-angle-right"></i></span></a></li>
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
