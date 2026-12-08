@extends('admin.layouts.app')

@section('title', 'Laporan Transaksi')

@push('styles')
    <!-- Plugins css -->
    <link href="{{ asset('admin_assets/plugins/datatables/dataTables.bootstrap4.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('admin_assets/plugins/datatables/responsive.bootstrap4.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('admin_assets/plugins/datatables/buttons.bootstrap4.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('admin_assets/plugins/datatables/select.bootstrap4.css') }}" rel="stylesheet" type="text/css" />
    <style>
        @media print {
            .vertical-menu,
            #page-topbar,
            .footer,
            .no-print {
                display: none !important;
            }
            .main-content {
                margin-left: 0 !important;
            }
            .page-content {
                padding: 0 !important;
            }
        }
    </style>
@endpush

@section('content')
    <!-- start page title -->
    <div class="row no-print">
        <div class="col-12">
            <div class="page-title-box d-flex align-items-center justify-content-between">
                <h4 class="mb-0 font-size-18">Laporan Transaksi</h4>

                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item active">Laporan Transaksi</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- end page title -->

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3 no-print">
                        <h4 class="card-title mb-0">Daftar Transaksi Lunas</h4>
                        <form method="GET" action="{{ route('admin.laporan.index') }}" class="form-inline">
                            <input type="date" name="tanggal_awal" class="form-control form-control-sm mr-2" value="{{ $tanggalAwal }}" required>
                            <span class="mr-2">s/d</span>
                            <input type="date" name="tanggal_akhir" class="form-control form-control-sm mr-2" value="{{ $tanggalAkhir }}" required>
                            <button type="submit" class="btn btn-primary btn-sm waves-effect waves-light mr-2">Filter</button>
                            <button type="button" onclick="window.print()" class="btn btn-success btn-sm waves-effect waves-light">
                                <i class="mdi mdi-printer mr-1"></i> Cetak
                            </button>
                        </form>
                    </div>

                    <p class="mb-3">
                        Periode: <strong>{{ \Carbon\Carbon::parse($tanggalAwal)->format('d/m/Y') }}</strong> s/d <strong>{{ \Carbon\Carbon::parse($tanggalAkhir)->format('d/m/Y') }}</strong>
                        | Total Transaksi: <strong>{{ $totalTransaksi }}</strong>
                        | Total Berat/Qty: <strong>{{ number_format((float) $totalBerat, 2, ',', '.') }}</strong>
                        | Total Pendapatan: <strong>Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</strong>
                    </p>

                    <table id="basic-datatable" class="table dt-responsive nowrap">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode</th>
                                <th>Tanggal</th>
                                <th>Pelanggan</th>
                                <th>Layanan</th>
                                <th>Berat/Qty</th>
                                <th>Metode</th>
                                <th>Total Biaya</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($transaksis as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $item->kode_reservasi }}</td>
                                    <td>{{ $item->tanggal_jemput?->format('d/m/Y') }}</td>
                                    <td>{{ $item->nama_pelanggan }}</td>
                                    <td>{{ $item->layanan->nama_layanan ?? '-' }}</td>
                                    <td>{{ $item->berat_aktual !== null ? number_format((float) $item->berat_aktual, 2, ',', '.') : '0,00' }} {{ $item->layanan->satuan ?? 'Kg' }}</td>
                                    <td><span class="badge badge-soft-success text-uppercase">{{ $item->metode_pembayaran ?? '-' }}</span></td>
                                    <td>Rp {{ number_format($item->total_biaya, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div> <!-- end card body-->
            </div> <!-- end card -->
        </div><!-- end col-->
    </div>
@endsection

@push('scripts')
    <!-- third party js -->
    <script src="{{ asset('admin_assets/plugins/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('admin_assets/plugins/datatables/dataTables.bootstrap4.js') }}"></script>
    <script src="{{ asset('admin_assets/plugins/datatables/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('admin_assets/plugins/datatables/responsive.bootstrap4.min.js') }}"></script>
    <!-- Datatables init -->
    <script src="{{ asset('admin_assets/pages/datatables-demo.js') }}"></script>
@endpush
