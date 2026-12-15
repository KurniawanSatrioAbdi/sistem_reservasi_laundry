<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Login Admin - Kurnia Laundry</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
    <meta content="MyraStudio" name="author" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />

    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ asset('admin_assets/images/favicon.ico') }}">

    <!-- App css -->
    <link href="{{ asset('admin_assets/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('admin_assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('admin_assets/css/theme.min.css') }}" rel="stylesheet" type="text/css" />

</head>

<body>
 
    <div>
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="d-flex align-items-center min-vh-100">
                        <div class="w-100 d-block bg-white shadow-lg rounded my-5">
                            <div class="row">
                                <div class="col-lg-5 d-none d-lg-flex align-items-center justify-content-center rounded-left p-4" style="background: linear-gradient(160deg, #f4f8fc 0%, #e6f0fa 100%); border-right: 1px solid #eef2f7;">
                                    <div class="text-center">
                                        <img src="{{ asset('landing/images/home-three/logo/logo-main.png') }}" alt="Kurnia Laundry" class="img-fluid mb-3" style="max-width: 240px;">
                                        <p class="text-muted font-size-13 mb-0">Panel Admin Sistem Reservasi Laundry</p>
                                    </div>
                                </div>
                                <div class="col-lg-7">
                                    <div class="p-5">
                                        <div class="text-center mb-5">
                                            <a href="{{ route('home') }}" class="d-inline-block">
                                                <img src="{{ asset('landing/images/home-three/logo/logo-main.png') }}" alt="Kurnia Laundry" style="height: 44px; width: auto;">
                                            </a>
                                        </div>
                                        <h1 class="h5 mb-1">Selamat Datang!</h1>
                                        <p class="text-muted mb-4">Masukkan username dan password untuk mengakses panel admin Kurnia Laundry.</p>

                                        @if (session('success'))
                                            <div class="alert alert-success" role="alert">
                                                {{ session('success') }}
                                            </div>
                                        @endif

                                        @if ($errors->any())
                                            <div class="alert alert-danger" role="alert">
                                                <ul class="mb-0 pl-3">
                                                    @foreach ($errors->all() as $error)
                                                        <li>{{ $error }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif

                                        <form class="user" action="{{ route('login.post') }}" method="POST">
                                            @csrf
                                            <div class="form-group">
                                                <input type="text" name="username" value="{{ old('username') }}" class="form-control form-control-user" id="exampleInputEmail" placeholder="Username atau Email" required>
                                            </div>
                                            <div class="form-group">
                                                <input type="password" name="password" class="form-control form-control-user" id="exampleInputPassword" placeholder="Password" required>
                                            </div>
                                            <button type="submit" class="btn btn-success btn-block waves-effect waves-light"> Masuk </button>

                                            <div class="text-center mt-4">
                                                <h5 class="text-muted font-size-16">Masuk menggunakan</h5>
                                            
                                                <ul class="list-inline mt-3 mb-0">
                                                    <li class="list-inline-item">
                                                        <a href="javascript: void(0);" class="social-list-item border-primary text-primary"><i class="mdi mdi-facebook"></i></a>
                                                    </li>
                                                    <li class="list-inline-item">
                                                        <a href="javascript: void(0);" class="social-list-item border-danger text-danger"><i class="mdi mdi-google"></i></a>
                                                    </li>
                                                    <li class="list-inline-item">
                                                        <a href="javascript: void(0);" class="social-list-item border-info text-info"><i class="mdi mdi-twitter"></i></a>
                                                    </li>
                                                    <li class="list-inline-item">
                                                        <a href="javascript: void(0);" class="social-list-item border-secondary text-secondary"><i class="mdi mdi-github-circle"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            
                                        </form>

                                        <div class="row mt-4">
                                            <div class="col-12 text-center">
                                                <p class="text-muted mb-2"><a href="{{ route('home') }}" class="text-muted font-weight-medium ml-1">Kembali ke Halaman Utama</a></p>
                                                <p class="text-muted mb-0">Belum punya akun? <a href="{{ route('register') }}" class="text-muted font-weight-medium ml-1"><b>Daftar</b></a></p>
                                            </div> <!-- end col -->
                                        </div>
                                        <!-- end row -->
                                    </div> <!-- end .padding-5 -->
                                </div> <!-- end col -->
                            </div> <!-- end row -->
                        </div> <!-- end .w-100 -->
                    </div> <!-- end .d-flex -->
                </div> <!-- end col-->
            </div> <!-- end row -->
        </div>
        <!-- end container -->
    </div>
    <!-- end page -->

    <!-- jQuery  -->
    <script src="{{ asset('admin_assets/js/jquery.min.js') }}"></script>
    <script src="{{ asset('admin_assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('admin_assets/js/metismenu.min.js') }}"></script>
    <script src="{{ asset('admin_assets/js/waves.js') }}"></script>
    <script src="{{ asset('admin_assets/js/simplebar.min.js') }}"></script>

    <!-- App js -->
    <script src="{{ asset('admin_assets/js/theme.js') }}"></script>

</body>

</html>