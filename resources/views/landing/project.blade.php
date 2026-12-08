@extends('landing.layouts.app')
@section('content')
                    <!--======  Start Page Hero Section  ======-->
                    <section class="page-hero bg_cover p-r z-1" style="background-image: url(/landing/images/innerpage/bg/page-bg.jpg);">
                        <div class="container">
                            <div class="row justify-content-center">
                                <div class="col-lg-10">
                                    <div class="page-content text-center">
                                        <h1>Our Most Recent Project</h1>
                                        <ul>
                                            <li><a href="{{ url('/') }}">Home</a></li>
                                            <li>Projects</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section><!--======  End Page Hero Section  ======-->
                    <!--======  Start Project Section  ======-->
                    <section class="bizzen-project-sec pt-120 pb-90">
                        <div class="container-fluid">
                            <div class="row">
                                <div class="col-xl-5">
                                    <!--=== Bizzen Project Item ===-->
                                    <div class="bizzen-project-item style-four mb-30" data-aos="fade-up" data-aos-duration="800">
                                        <div class="project-thumbnail">
                                            <img src="{{ asset('landing/images/innerpage/project/project-img1.jpg') }}" alt="Project Image">
                                            <div class="hover-content">
                                                <div class="project-content">
                                                    <h4><a href="{{ url('/project-details') }}">Marketing Strategy</a></h4>
                                                    <div class="category-button">
                                                        <a href="#">Business</a>
                                                        <a href="#">Finance</a>
                                                        <a href="#">Marketing</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-7">
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <!--=== Bizzen Project Item ===-->
                                            <div class="bizzen-project-item style-four mb-30" data-aos="fade-up" data-aos-duration="1000">
                                                <div class="project-thumbnail">
                                                    <img src="{{ asset('landing/images/innerpage/project/project-img2.jpg') }}" alt="Project Image">
                                                    <div class="hover-content">
                                                        <div class="project-content">
                                                            <h4><a href="{{ url('/project-details') }}">Marketing Strategy</a></h4>
                                                            <div class="category-button">
                                                                <a href="#">Business</a>
                                                                <a href="#">Finance</a>
                                                                <a href="#">Marketing</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <!--=== Bizzen Project Item ===-->
                                            <div class="bizzen-project-item style-four mb-30" data-aos="fade-up" data-aos-duration="1200">
                                                <div class="project-thumbnail">
                                                    <img src="{{ asset('landing/images/innerpage/project/project-img3.jpg') }}" alt="Project Image">
                                                    <div class="hover-content">
                                                        <div class="project-content">
                                                            <h4><a href="{{ url('/project-details') }}">Marketing Strategy</a></h4>
                                                            <div class="category-button">
                                                                <a href="#">Business</a>
                                                                <a href="#">Finance</a>
                                                                <a href="#">Marketing</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-7">
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <!--=== Bizzen Project Item ===-->
                                            <div class="bizzen-project-item style-four mb-30" data-aos="fade-up" data-aos-duration="1400">
                                                <div class="project-thumbnail">
                                                    <img src="{{ asset('landing/images/innerpage/project/project-img4.jpg') }}" alt="Project Image">
                                                    <div class="hover-content">
                                                        <div class="project-content">
                                                            <h4><a href="{{ url('/project-details') }}">Marketing Strategy</a></h4>
                                                            <div class="category-button">
                                                                <a href="#">Business</a>
                                                                <a href="#">Finance</a>
                                                                <a href="#">Marketing</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <!--=== Bizzen Project Item ===-->
                                            <div class="bizzen-project-item style-four mb-30" data-aos="fade-up" data-aos-duration="1600">
                                                <div class="project-thumbnail">
                                                    <img src="{{ asset('landing/images/innerpage/project/project-img5.jpg') }}" alt="Project Image">
                                                    <div class="hover-content">
                                                        <div class="project-content">
                                                            <h4><a href="{{ url('/project-details') }}">Marketing Strategy</a></h4>
                                                            <div class="category-button">
                                                                <a href="#">Business</a>
                                                                <a href="#">Finance</a>
                                                                <a href="#">Marketing</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-5">
                                    <!--=== Bizzen Project Item ===-->
                                    <div class="bizzen-project-item style-four mb-30" data-aos="fade-up" data-aos-duration="1800">
                                        <div class="project-thumbnail">
                                            <img src="{{ asset('landing/images/innerpage/project/project-img6.jpg') }}" alt="Project Image">
                                            <div class="hover-content">
                                                <div class="project-content">
                                                    <h4><a href="{{ url('/project-details') }}">Marketing Strategy</a></h4>
                                                    <div class="category-button">
                                                        <a href="#">Business</a>
                                                        <a href="#">Finance</a>
                                                        <a href="#">Marketing</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section><!--======  End Project Section  ======-->
                
@endsection
