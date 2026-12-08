<!DOCTYPE html>
<html lang="zxx">
<head>
    @include('landing.layouts.head')
</head>
<body>

    <!--====== Start Preloader ======-->
    <div class="preloader">
        <div class="loading-wrapper">
            <div class="loading"></div>
            <div id="loading-icon"><img src="{{ asset('landing/images/loader.png') }}" alt="loader"></div>
        </div>
    </div><!--====== End Preloader ======-->
    <!--====== Start Overlay ======-->
    <div class="offcanvas__overlay"></div>

    <!-- Header Section Start -->
    @include('landing.layouts.header')

    <!--======  Smooth Wrapper  ======-->
    <div id="smooth-wrapper">
        <div id="smooth-content">
            <!-- Main Content -->
            <main>
                @yield('content')
            </main>

            <!-- Footer Section Start -->
            @include('landing.layouts.footer')
        </div>
    </div>

    <!-- Scripts -->
    @include('landing.layouts.script')
</body>
</html>
