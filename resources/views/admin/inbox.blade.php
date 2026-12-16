@extends('admin.layouts.app')

@section('title', 'Inbox')

@push('styles')
    <!-- Plugins css -->
    <link href="{{ asset('admin_assets/plugins/datatables/dataTables.bootstrap4.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('admin_assets/plugins/datatables/responsive.bootstrap4.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('admin_assets/plugins/datatables/buttons.bootstrap4.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('admin_assets/plugins/datatables/select.bootstrap4.css') }}" rel="stylesheet" type="text/css" />
@endpush

@section('content')
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-flex align-items-center justify-content-between">
                <h4 class="mb-0 font-size-18">Inbox Pesanan &amp; Catatan</h4>

                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item active">Inbox</li>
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
                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                        <h4 class="card-title mb-2 mb-sm-0">Pesanan Masuk &amp; Catatan Pelanggan</h4>
                        <a href="{{ route('admin.reservasi.index') }}" class="btn btn-primary btn-sm waves-effect waves-light">
                            <i class="mdi mdi-table-merge-cells mr-1"></i> Kelola Data Reservasi
                        </a>
                    </div>

                    <table id="basic-datatable" class="table dt-responsive nowrap">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode</th>
                                <th>Pelanggan</th>
                                <th>Layanan</th>
                                <th>Catatan / Pesan</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pesans as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $item->kode_reservasi }}</td>
                                    <td>{{ $item->nama_pelanggan }} ({{ $item->no_wa }})</td>
                                    <td>{{ $item->layanan->nama_layanan ?? '-' }}</td>
                                    <td>{{ $item->catatan ?: 'Menunggu konfirmasi penjemputan/layanan' }}</td>
                                    <td><span class="badge {{ $item->badge_status_cucian }}">{{ $item->label_status_cucian }}</span></td>
                                    <td>
                                        <a href="{{ route('admin.reservasi.index', ['q' => $item->kode_reservasi]) }}" class="btn btn-primary btn-sm" title="Buka di Data Reservasi">
                                            <i class="mdi mdi-eye"></i>
                                        </a>
                                        <a href="{{ $item->whatsapp_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-success btn-sm" title="Balas via WhatsApp">
                                            <i class="mdi mdi-whatsapp"></i>
                                        </a>
                                    </td>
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
