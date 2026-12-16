@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
                        <!-- start page title -->
                        <div class="row">
                            <div class="col-12">
                                <div class="page-title-box d-flex align-items-center justify-content-between">
                                    <h4 class="mb-0 font-size-18">Dashboard</h4>

                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Kurnia Laundry</a></li>
                                            <li class="breadcrumb-item active">Dashboard</li>
                                        </ol>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- end page title -->

                        <div class="row">
                            <div class="col-md-6 col-xl-3">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="mb-4">
                                            <span class="badge badge-soft-primary float-right">Hari Ini</span>
                                            <h5 class="card-title mb-0">Reservasi Baru</h5>
                                        </div>
                                        <div class="row d-flex align-items-center mb-4">
                                            <div class="col-8">
                                                <h2 class="d-flex align-items-center mb-0">
                                                    {{ $reservasiHariIni }}
                                                </h2>
                                            </div>
                                            <div class="col-4 text-right">
                                                <span class="text-muted">{{ $persenHariIni }}% <i
                                                        class="mdi {{ $naikHariIni ? 'mdi-arrow-up text-success' : 'mdi-arrow-down text-danger' }}"></i></span>
                                            </div>
                                        </div>

                                        <div class="progress shadow-sm" style="height: 5px;">
                                            <div class="progress-bar bg-success" role="progressbar" style="width: {{ min(100, $persenHariIni) }}%;">
                                            </div>
                                        </div>
                                    </div>
                                    <!--end card body-->
                                </div><!-- end card-->
                            </div> <!-- end col-->

                            <div class="col-md-6 col-xl-3">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="mb-4">
                                            <span class="badge badge-soft-primary float-right">Proses</span>
                                            <h5 class="card-title mb-0">Cucian Diproses</h5>
                                        </div>
                                        <div class="row d-flex align-items-center mb-4">
                                            <div class="col-8">
                                                <h2 class="d-flex align-items-center mb-0">
                                                    {{ $cucianDiproses }}
                                                </h2>
                                            </div>
                                            <div class="col-4 text-right">
                                                <span class="text-muted">{{ $persenDiproses }}% <i
                                                        class="mdi mdi-arrow-down text-danger"></i></span>
                                            </div>
                                        </div>

                                        <div class="progress shadow-sm" style="height: 5px;">
                                            <div class="progress-bar bg-danger" role="progressbar" style="width: {{ min(100, $persenDiproses) }}%;">
                                            </div>
                                        </div>
                                    </div>
                                    <!--end card body-->
                                </div><!-- end card-->
                            </div> <!-- end col-->

                            <div class="col-md-6 col-xl-3">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="mb-4">
                                            <span class="badge badge-soft-primary float-right">Siap</span>
                                            <h5 class="card-title mb-0">Siap Diantar/Diambil</h5>
                                        </div>
                                        <div class="row d-flex align-items-center mb-4">
                                            <div class="col-8">
                                                <h2 class="d-flex align-items-center mb-0">
                                                    {{ $siapDiantarDiambil }}
                                                </h2>
                                            </div>
                                            <div class="col-4 text-right">
                                                <span class="text-muted">{{ $persenSiap }}% <i
                                                        class="mdi mdi-arrow-up text-success"></i></span>
                                            </div>
                                        </div>

                                        <div class="progress shadow-sm" style="height: 5px;">
                                            <div class="progress-bar bg-warning" role="progressbar" style="width: {{ min(100, $persenSiap) }}%;">
                                            </div>
                                        </div>
                                    </div>
                                    <!--end card body-->
                                </div>
                                <!--end card-->
                            </div> <!-- end col-->

                            <div class="col-md-6 col-xl-3">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="mb-4">
                                            <span class="badge badge-soft-primary float-right">Bulan Ini</span>
                                            <h5 class="card-title mb-0">Total Pendapatan</h5>
                                        </div>
                                        <div class="row d-flex align-items-center mb-4">
                                            <div class="col-8">
                                                <h4 class="d-flex align-items-center mb-0">
                                                    Rp {{ number_format($pendapatanBulanIni, 0, ',', '.') }}
                                                </h4>
                                            </div>
                                            <div class="col-4 text-right">
                                                <span class="text-muted">{{ $persenLunasBulanIni }}% <i
                                                        class="mdi {{ $persenLunasBulanIni >= 50 ? 'mdi-arrow-up text-success' : 'mdi-arrow-down text-warning' }}"></i></span>
                                            </div>
                                        </div>

                                        <div class="progress shadow-sm" style="height: 5px;">
                                            <div class="progress-bar bg-info" role="progressbar" style="width: {{ min(100, $persenLunasBulanIni) }}%;"></div>
                                        </div>
                                    </div>
                                    <!--end card body-->
                                </div><!-- end card-->
                            </div> <!-- end col-->
                        </div>
                        <!-- end row-->


                        <div class="row">
                            <div class="col-lg-9">

                                <div class="card">
                                    <div class="card-body">

                                        <div class="row">
                                            <div class="col-lg-8">
                                                <h4 class="card-title">Statistik Reservasi</h4>
                                                <p class="card-subtitle mb-4">Ringkasan layanan laundry bulan ini</p>
                                                <div id="morris-bar-example" class="morris-chart"></div>
                                            </div>

                                            <div class="col-lg-4">

                                                <h4 class="card-title">Kapasitas</h4>
                                                <p class="card-subtitle mb-4">Pengerjaan Cucian</p>

                                                <div class="text-center">
                                                    <input data-plugin="knob" data-width="165" data-height="165"
                                                        data-linecap=round data-fgColor="#7a08c2" value="{{ $persenSelesaiTotal }}"
                                                        data-skin="tron" data-angleOffset="180" data-readOnly=true
                                                        data-thickness=".15" />
                                                    <h5 class="text-muted mt-3">Persentase cucian selesai ({{ $persenSelesaiTotal }}%)</h5>


                                                    <p class="text-muted w-75 mx-auto sp-line-2">Pantau cucian masuk, proses pencucian, hingga pengantaran ke pelanggan.</p>

                                                    <div class="row mt-3">
                                                        <div class="col-6">
                                                            <p class="text-muted font-15 mb-1 text-truncate">Diproses</p>
                                                            <h4><i class="fas fa-arrow-up text-success mr-1"></i>{{ $cucianDiproses }}</h4>

                                                        </div>
                                                        <div class="col-6">
                                                            <p class="text-muted font-15 mb-1 text-truncate">Siap Antar</p>
                                                            <h4><i class="fas fa-arrow-down text-danger mr-1"></i>{{ $siapDiantarDiambil }}</h4>
                                                        </div>

                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                    <!--end card body-->
                                </div> <!-- end card-->
                            </div> <!-- end col -->

                            <div class="col-lg-3">

                                <div class="card">
                                    <div class="card-body">
                                        <div class="row align-items-center">
                                            <div class="col">
                                                <h4 class="card-title">Transaksi Masuk</h4>
                                                <p class="card-subtitle mb-4">Periode {{ now()->translatedFormat('F Y') }}</p>
                                                <div class="d-flex flex-wrap align-items-center justify-content-between">
                                                    <h4 class="mb-1 mr-2">Rp {{ number_format($pendapatanBulanIni, 0, ',', '.') }}</h4>
                                                    <span class="badge {{ $pertumbuhanPositif ? 'badge-soft-success' : 'badge-soft-danger' }} mb-1">{{ $pertumbuhanPendapatan }}</span>
                                                </div>
                                            </div>
                                        </div> <!-- end row -->

                                        <div id="sparkline1" class="mt-3"></div>
                                    </div>
                                    <!--end card body-->
                                </div>
                                <!--end card-->

                            </div><!-- end col -->

                        </div>
                        <!--end row-->


                        <div class="row">
                            <div class="col-lg-6">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="dropdown float-right position-relative">
                                            <a href="#" class="dropdown-toggle h4 text-muted" data-toggle="dropdown"
                                                aria-expanded="false">
                                                <i class="mdi mdi-dots-vertical"></i>
                                            </a>
                                            <ul class="dropdown-menu dropdown-menu-right">
                                                <li><a href="{{ route('admin.reservasi.index') }}" class="dropdown-item">Data Reservasi</a></li>
                                                <li><a href="{{ route('admin.layanan.index') }}" class="dropdown-item">Layanan &amp; Paket</a></li>
                                                <li><a href="{{ route('admin.laporan.index') }}" class="dropdown-item">Laporan Transaksi</a></li>
                                                <li class="dropdown-divider"></li>
                                                <li><a href="{{ route('home') }}" class="dropdown-item">Halaman Depan</a></li>
                                            </ul>
                                        </div>
                                        <h4 class="card-title d-inline-block">Total Pendapatan</h4>

                                        <div id="morris-line-example" class="morris-chart" style="height: 290px;"></div>

                                        <div class="row text-center mt-4">
                                            <div class="col-6">
                                                <h4>Rp {{ number_format($pendapatanBulanIni, 0, ',', '.') }}</h4>
                                                <p class="text-muted mb-0">Total Pendapatan</p>
                                            </div>
                                            <div class="col-6">
                                                <h4>{{ $reservasiHariIni }}</h4>
                                                <p class="text-muted mb-0">Reservasi Hari Ini</p>
                                            </div>
                                        </div>

                                    </div>
                                    <!--end card body-->

                                </div>
                                <!--end card-->
                            </div>
                            <!--end col-->
                            <div class="col-lg-6">
                                <div class="card">
                                    <div class="card-body">

                                        <h4 class="card-title">5 Reservasi Terbaru</h4>
                                        <p class="card-subtitle mb-4 font-size-13">Data reservasi terbaru Kurnia Laundry
                                        </p>

                                        <div class="table-responsive">
                                            <table class="table table-centered table-striped table-nowrap mb-0">
                                                <thead>
                                                    <tr>
                                                        <th>Pelanggan</th>
                                                        <th>No. WA</th>
                                                        <th>Layanan</th>
                                                        <th>Status</th>
                                                        <th>Tanggal</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @php
                                                        $avatars = ['avatar-4.jpg', 'avatar-3.jpg', 'avatar-8.jpg', 'avatar-1.jpg', 'avatar-5.jpg'];
                                                    @endphp
                                                    @forelse ($reservasiTerbaru as $index => $item)
                                                        <tr>
                                                            <td class="table-user">
                                                                <img src="{{ asset('admin_assets/images/users/' . $avatars[$index % count($avatars)]) }}" alt="table-user" class="mr-2 avatar-xs rounded-circle">
                                                                <a href="{{ route('admin.reservasi.index') }}" class="text-body font-weight-semibold">{{ $item->nama_pelanggan }}</a>
                                                            </td>
                                                            <td>
                                                                {{ $item->no_wa }}
                                                            </td>
                                                            <td>
                                                                {{ $item->layanan->nama_layanan ?? '-' }}
                                                            </td>
                                                            <td>
                                                                {{ $item->label_status_cucian }}
                                                            </td>
                                                            <td>
                                                                {{ $item->tanggal_jemput?->format('d/m/Y') }}
                                                            </td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="5" class="text-center">Belum ada data reservasi.</td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>

                                    </div>
                                    <!--end card body-->

                                </div>
                                <!--end card-->
                            </div>
                            <!--end col-->

                        </div>
                        <!--end row-->


@endsection

@push('scripts')
    <!-- Sparkline Js-->
    <script src="{{ asset('admin_assets/plugins/jquery-sparkline/jquery.sparkline.min.js') }}"></script>

    <!-- Chart Js-->
    <script src="{{ asset('admin_assets/plugins/jquery-knob/jquery.knob.min.js') }}"></script>

    <!-- Chart Custom Js-->
    <script src="{{ asset('admin_assets/pages/knob-chart-demo.js') }}"></script>

    <!-- Morris Js-->
    <script src="{{ asset('admin_assets/plugins/morris-js/morris.min.js') }}"></script>

    <!-- Raphael Js-->
    <script src="{{ asset('admin_assets/plugins/raphael/raphael.min.js') }}"></script>

    <!-- Grafik Statistik & Pendapatan Laundry -->
    <script>
        $(function () {
            'use strict';

            var dataReservasi = @json($chartReservasi);
            var dataPendapatan = @json($chartPendapatan);
            var dataSparkline = @json($sparklineData);

            if ($('#morris-bar-example').length) {
                Morris.Bar({
                    element: 'morris-bar-example',
                    barColors: ['#ebeef1', '#00c2b2'],
                    data: dataReservasi,
                    xkey: 'y',
                    ykeys: ['a', 'b'],
                    hideHover: 'auto',
                    gridLineColor: '#eef0f2',
                    resize: true,
                    barSizeRatio: 0.4,
                    labels: ['Total Reservasi', 'Sudah Lunas']
                });
            }

            if ($('#morris-line-example').length) {
                Morris.Line({
                    element: 'morris-line-example',
                    gridLineColor: '#eef0f2',
                    lineColors: ['#00c2b2', '#f15050'],
                    data: dataPendapatan,
                    xkey: 'y',
                    ykeys: ['a', 'b'],
                    parseTime: false,
                    hideHover: 'auto',
                    resize: true,
                    labels: ['Pendapatan Lunas (Rp)', 'Belum Bayar (Rp)']
                });
            }

            function drawSparkline() {
                if (!$('#sparkline1').length || !$.fn.sparkline) return;
                $('#sparkline1').sparkline(dataSparkline, {
                    type: 'line',
                    width: '100%',
                    height: '297',
                    lineColor: '#1991eb',
                    fillColor: 'rgba(25,118,210,0.18)',
                    highlightLineColor: 'rgba(0,0,0,.1)',
                    highlightSpotColor: 'rgba(0,0,0,.2)',
                    maxSpotColor: false,
                    minSpotColor: false,
                    spotColor: false,
                    lineWidth: 1
                });
            }

            drawSparkline();
            var resizeTimer;
            $(window).on('resize', function () {
                clearTimeout(resizeTimer);
                resizeTimer = setTimeout(drawSparkline, 300);
            });
        });
    </script>
@endpush
