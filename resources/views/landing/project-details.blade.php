@extends('landing.layouts.app')
@section('content')
                    <!--======  Start Page Hero Section  ======-->
                    <section class="page-hero bg_cover p-r z-1" style="background-image: url(/landing/images/innerpage/bg/page-bg.jpg);">
                        <div class="container">
                            <div class="row justify-content-center">
                                <div class="col-lg-10">
                                    <div class="page-content text-center">
                                        <h1>Marketing strategy partners</h1>
                                        <ul>
                                            <li><a href="{{ url('/') }}">Home</a></li>
                                            <li>Project Details</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section><!--======  End Page Hero Section  ======-->
                    <!--======  Start Project Details Section  ======-->
                    <section class="bizzen-project-details-sec pt-120 pb-120">
                        <div class="container">
                            <!--=== Project Details Wrapper ===-->
                            <div class="project-details-wrapper">
                                <div class="project-main">
                                    <!--=== Project Thumbnail ===-->
                                    <div class="project-thumbnail mb-50" data-aos="fade-up" data-aos-duration="1000">
                                        <img src="{{ asset('landing/images/innerpage/project/project-single1.jpg') }}" alt="project image">
                                    </div>
                                    <!--=== Project Content ===-->
                                    <div class="project-content">
                                        <div class="row">
                                            <div class="col-lg-8 order-2 order-lg-1" data-aos="fade-up" data-aos-duration="1000">
                                                <h4 class="title">Our Digital Product Design Masterpieces</h4>
                                                <p>Nam posuere mauris enim, quis pretium elit placerat id  Fusce egestas nisi vel ipsum vehicula facilisis In pulvinar imperdiet venenatis  Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Donec eu pulvinar lorem. Etiam vestibulum ligula quis nisl feugiat, consectetur placerat augue vestibulum  Nulla aliquam elit eu diam pharetra.</p>
                                            </div>
                                            <div class="col-lg-4 order-1 order-lg-2">
                                                <div class="project-info-box" data-aos="fade-up" data-aos-duration="1200">
                                                    <h4>Project Info: </h4>
                                                    <ul>
                                                        <li>Client:<span>Ralph Edwards</span></li>
                                                        <li>Category:<span>IT Management</span></li>
                                                        <li>Location: <span>Landon</span></li>
                                                        <li>Client: <span>
                                                            <a href="#"><i class="fab fa-facebook-f"></i></a>
                                                            <a href="#"><i class="fab fa-twitter"></i></a>
                                                        <a href="#"><i class="fab fa-linkedin-in"></i></a></span></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                        <h3 data-aos="fade-up" data-aos-duration="1400">Interesting facts in Development</h3>
                                        <p>Pellentesque egestas rutrum nibh facilisis ultrices. Phasellus in magna ut orci malesuada sollicitudin. Aenean faucibus scelerisque convallis. Quisque interdum mauris id nunc molestie, ac tincidunt erat gravida. Nullam dui libero, mollis ac quam et, venenatis tincidunt quam. Proin nec volutpat ligula, id porttitor augue. Proin id volutpat massa. Vivamus tincidunt nunc justo, ac aliquam ex molestie id.</p>
                                        <div class="row" data-aos="fade-up" data-aos-duration="1600">
                                            <div class="col-xl-4 col-md-6">
                                                <ul class="check-list style-one mb-30">
                                                    <li><i class="far fa-check"></i>Branding and design Identity</li>
                                                    <li><i class="far fa-check"></i>Web site Marketing Solutions</li>
                                                </ul>
                                            </div>
                                            <div class="col-xl-4 col-md-6">
                                                <ul class="check-list style-one mb-30">
                                                    <li><i class="far fa-check"></i>Branding and design Identity </li>
                                                    <li><i class="far fa-check"></i>Web site Marketing Solutions</li>
                                                </ul>
                                            </div>
                                            <div class="col-xl-4 col-md-6">
                                                <ul class="check-list style-one mb-30">
                                                    <li><i class="far fa-check"></i>Branding and design Identity</li>
                                                    <li><i class="far fa-check"></i>Web site Marketing Solutions</li>
                                                </ul>
                                            </div>
                                        </div>
                                        <h3 data-aos="fade-up" data-aos-duration="1800">The Results of Our Project</h3>
                                        <p data-aos="fade-up" data-aos-duration="2000">Pellentesque egestas rutrum nibh facilisis ultrices. Phasellus in magna ut orci malesuada sollicitudin. Aenean faucibus scelerisque convallis. Quisque interdum mauris id nunc molestie, ac tincidunt erat gravida. Nullam dui libero, mollis ac quam et, venenatis tincidunt quam. Proin nec volutpat ligula, id porttitor augue. Proin id volutpat massa. Vivamus tincidunt nunc justo, ac aliquam ex molestie id.</p>
                                        <div class="row">
                                            <div class="col-lg-4">
                                                <!--=== Bizzen Content Item ===-->
                                                <div class="bizzen-content-item" data-aos="fade-up" data-aos-duration="2100">
                                                    <div class="content">
                                                        <h4><span class="icon"><img src="{{ asset('landing/images/innerpage/project/check.jpg') }}" alt="check icon"></span> Support clients</h4>
                                                        <p>Pellentesque egestas rutrum nibh facilisis ultrices. Phasellus in magna ut orci malesuada sollicitudin. </p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-4">
                                                <!--=== Bizzen Content Item ===-->
                                                <div class="bizzen-content-item" data-aos="fade-up" data-aos-duration="2200">
                                                    <div class="content">
                                                        <h4><span class="icon"><img src="{{ asset('landing/images/innerpage/project/check.jpg') }}" alt="check icon"></span>Solve problems</h4>
                                                        <p>Pellentesque egestas rutrum nibh facilisis ultrices. Phasellus in magna ut orci malesuada sollicitudin. </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <!--=== Bizzen Image ===-->
                                                <div class="bizzen-image mb-30" data-aos="fade-up" data-aos-duration="2400">
                                                    <img src="{{ asset('landing/images/innerpage/project/project-single2.jpg') }}" alt="Project Image">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <!--=== Bizzen Image ===-->
                                                <div class="bizzen-image mb-30" data-aos="fade-up" data-aos-duration="2600">
                                                    <img src="{{ asset('landing/images/innerpage/project/project-single2.jpg') }}" alt="Project Image">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--=== Post Navigation Wrapper ===-->
                            <div class="post-navigation-wrapper mt-60" data-aos="fade-up" data-aos-duration="2600">
                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="post-navigation-item prev-item">
                                            <div class="thumbnail">
                                                <img src="{{ asset('landing/images/innerpage/project/prev.jpg') }}" alt="prev">
                                            </div>
                                            <div class="content">
                                                <h4><a href="{{ url('/project-details') }}">Prev</a></h4>
                                                <p>Analytic Solutions</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="icon text-center">
                                            <img src="{{ asset('landing/images/innerpage/project/grid.png') }}" alt="icon">
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="post-navigation-item next-item">
                                            <div class="thumbnail">
                                                <img src="{{ asset('landing/images/innerpage/project/prev.jpg') }}" alt="prev">
                                            </div>
                                            <div class="content">
                                                <h4><a href="{{ url('/project-details') }}">Next</a></h4>
                                                <p>Software Development</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section><!--======  End Project Details Section  ======-->
                
@endsection
