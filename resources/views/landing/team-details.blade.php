@extends('landing.layouts.app')
@section('content')
                    <!--======  Start Page Hero Section  ======-->
                    <section class="page-hero bg_cover p-r z-1" style="background-image: url(/landing/images/innerpage/bg/page-bg.jpg);">
                        <div class="container">
                            <div class="row justify-content-center">
                                <div class="col-lg-10">
                                    <div class="page-content text-center">
                                        <h1>Our Single Team Details</h1>
                                        <ul>
                                            <li><a href="{{ url('/') }}">Home</a></li>
                                            <li>Team Details</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section><!--======  End Page Hero Section  ======-->
                    <!--======  Start Team Details Section  ======-->
                    <section class="bizzen-team-details-sec pt-120 pb-100">
                        <div class="container">
                            <!--=== Team Details Wrapper ===-->
                            <div class="team-details-wrapper">
                                <div class="row justify-content-center">
                                    <div class="col-xl-5 col-lg-8">
                                        <!--=== Member Image ===-->
                                        <div class="member-image sticky-widget mb-40">
                                            <img src="{{ asset('landing/images/innerpage/team/team-single1.jpg') }}" alt="Team Single">
                                        </div>
                                    </div>
                                    <div class="col-xl-7 col-lg-8">
                                        <!--=== Member Info ===-->
                                        <div class="member-info">
                                            <h4 class="title" data-aos="fade-up" data-aos-duration="1000">Hello, I am Esther Howard</h4>
                                            <span class="position" data-aos="fade-up" data-aos-duration="1200">Marketing Coordinator</span>
                                            <p>Our mission is to empowers businesses sizes thrive businesses ev changing marketplace We are committed to the delivering exceptional value through strategic inset innovative approaches. Our consulting of our missing empower.</p>
                                            <div class="member-info-list">
                                                <div class="row g-xl-0">
                                                    <div class="col-md-6">
                                                        <!--=== Member Info Box ===-->
                                                        <div class="bizzen-member-info-box" data-aos="fade-up" data-aos-duration="1000">
                                                            <div class="icon">
                                                                <i class="far fa-user"></i>
                                                            </div>
                                                            <div class="content">
                                                                <span>Experience</span>
                                                                <h4>More Than 20 Years</h4>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <!--=== Member Info Box ===-->
                                                        <div class="bizzen-member-info-box" data-aos="fade-up" data-aos-duration="1200">
                                                            <div class="icon">
                                                                <i class="far fa-phone"></i>
                                                            </div>
                                                            <div class="content">
                                                                <span>Phone Number</span>
                                                                <h4><a href="tel:+(256)85695-75625">+(256) 85695-75625</a></h4>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <!--=== Member Info Box ===-->
                                                        <div class="bizzen-member-info-box" data-aos="fade-up" data-aos-duration="1400">
                                                            <div class="icon">
                                                                <i class="far fa-envelope"></i>
                                                            </div>
                                                            <div class="content">
                                                                <span>Email Address</span>
                                                                <h4><a href="mailto:Info@gmail.com">Info@gmail.com</a></h4>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <!--=== Member Info Box ===-->
                                                        <div class="bizzen-member-info-box" data-aos="fade-up" data-aos-duration="1400">
                                                            <div class="icon">
                                                                <i class="far fa-fax"></i>
                                                            </div>
                                                            <div class="content">
                                                                <span>Fax</span>
                                                                <h4>+6325678913</h4>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!--=== Social Box ===-->
                                            <div class="social-box" data-aos="fade-up" data-aos-duration="1400">
                                                <a href="#"><i class="fab fa-facebook-f"></i></a>
                                                <a href="#"><i class="fab fa-twitter"></i></a>
                                                <a href="#"><i class="fab fa-linkedin-in"></i></a>
                                                <a href="#"><i class="fab fa-pinterest-p"></i></a>
                                            </div>
                                            <!--=== Bizzen Contact Box ===-->
                                            <div class="bizzen-content-box" data-aos="fade-up" data-aos-duration="1600">
                                                <h3>Work experience</h3>
                                                <p>Interactively pontificate intuitive data vis-a-vis visionary vortals. Intrinsicly promote front-end communities through sustainable testing procedures. Authoritatively enable prospective meta services through cross-functional expertise.</p>
                                                <p>Our mission is to empowers businesses sizes thrive businesses ev changing marketplace We are committed to the delivering exceptional value through strategic inset innovative approaches. Our consulting of our missing empower.</p>
                                                <ul class="check-list style-one mb-40">
                                                    <li><i class="far fa-check"></i>We believe that the human essential start any successful project.</li>
                                                    <li><i class="far fa-check"></i>We believe that the human essential start any successful project.</li>
                                                    <li><i class="far fa-check"></i>We believe that the human essential start any successful project.</li>
                                                    <li><i class="far fa-check"></i>We believe that the human essential start any successful project.</li>
                                                </ul>
                                            </div>
                                            <!--=== Bizzen Contact Box ===-->
                                            <div class="bizzen-content-box" data-aos="fade-up" data-aos-duration="1800">
                                                <h3>Professional skills</h3>
                                                <p>Our mission is to empowers businesses sizes thrive businesses ev changing marketplace We are committed to the delivering exceptional value through strategic inset innovative approaches. Our consulting of our missing empower.</p>
                                                <div class="bizzen-skill-list">
                                                    <div class="bizzen-skill-item mb-20">
                                                        <div class="progress-title">
                                                            <h6>Business consultants <span>90%</span></h6>
                                                        </div>
                                                        <div class="progress">
                                                            <div class="progress-bar" style="width: 80%;"></div>
                                                        </div>
                                                    </div>
                                                    <div class="bizzen-skill-item mb-20">
                                                        <div class="progress-title">
                                                            <h6>Business consultants <span>70%</span></h6>
                                                        </div>
                                                        <div class="progress">
                                                            <div class="progress-bar" style="width: 70%;"></div>
                                                        </div>
                                                    </div>
                                                    <div class="bizzen-skill-item mb-20">
                                                        <div class="progress-title">
                                                            <h6>Business consultants <span>85%</span></h6>
                                                        </div>
                                                        <div class="progress">
                                                            <div class="progress-bar" style="width: 85%;"></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section><!--======  End Team Details Section  ======-->
                    <!--======  Start Team Contact Section  ======-->
                    <section class="bizzen-team-contact gray-color pt-120 pb-120">
                        <div class="container">
                            <div class="row justify-content-center">
                                <div class="col-xl-7">
                                    <!-- Section Title -->
                                    <div class="section-title text-center mb-60">
                                        <span class="sub-title" data-aos="fade-down" data-aos-duration="1000">Contact With Us Now</span>
                                        <h2 class="text-anm">Let’s discuss further to get better results</h2>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-12">
                                    <!-- Contact Form -->
                                    <form class="contact-form" autocomplete="off" data-aos="fade-up" data-aos-duration="1200">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type="text" class="form_control" placeholder="Enter Name" name="name" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type="email" class="form_control" placeholder="Enter Email" name="email" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type="text" class="form_control" placeholder="Enter Subject" name="subject" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type="text" class="form_control" placeholder="Enter Phone" name="phone" required>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="form-group">
                                                    <textarea class="form_control" name="message" placeholder="Enter Message" rows="9"></textarea>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="form-group text-center">
                                                    <button class="theme-btn style-one">SEND MESSAGE<i class="far fa-arrow-right"></i></button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </section><!--======  End Team Contact Section  ======-->
                
@endsection
