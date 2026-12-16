@extends('admin.layouts.app')

@section('title', 'Layanan & Paket')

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
                <h4 class="mb-0 font-size-18">Layanan &amp; Paket</h4>

                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item active">Layanan &amp; Paket</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- end page title -->

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0 pl-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                        <h4 class="card-title mb-2 mb-sm-0">Daftar Layanan</h4>
                        <a href="javascript:void(0);" class="btn btn-primary btn-sm waves-effect waves-light" data-toggle="modal" data-target="#modalTambahLayanan">
                            <i class="mdi mdi-plus mr-1"></i> Tambah Layanan
                        </a>
                    </div>

                    <table id="basic-datatable" class="table dt-responsive nowrap">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Layanan</th>
                                <th>Satuan</th>
                                <th>Harga</th>
                                <th>Estimasi</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($layanans as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $item->nama_layanan }}</td>
                                    <td>{{ $item->satuan }}</td>
                                    <td>Rp {{ number_format($item->harga, 0, ',', '.') }} / {{ $item->satuan }}</td>
                                    <td>{{ $item->estimasi_hari }} Hari</td>
                                    <td>
                                        @if ($item->status === 'aktif')
                                            <span class="badge badge-soft-success">Aktif</span>
                                        @else
                                            <span class="badge badge-soft-danger">Nonaktif</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="javascript:void(0);"
                                            class="btn btn-warning btn-sm"
                                            data-toggle="modal"
                                            data-target="#modalEditLayanan"
                                            data-action="{{ route('admin.layanan.update', $item->id) }}"
                                            data-nama="{{ $item->nama_layanan }}"
                                            data-satuan="{{ $item->satuan }}"
                                            data-harga="{{ $item->harga }}"
                                            data-estimasi="{{ $item->estimasi_hari }}"
                                            data-status="{{ $item->status }}">
                                            <i class="mdi mdi-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.layanan.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus layanan {{ $item->nama_layanan }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="mdi mdi-delete"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div> <!-- end card body-->
            </div> <!-- end card -->
        </div><!-- end col-->
    </div>

    <!-- Modal Tambah Layanan -->
    <div class="modal fade" id="modalTambahLayanan" tabindex="-1" role="dialog" aria-labelledby="modalTambahLayananLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form action="{{ route('admin.layanan.store') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalTambahLayananLabel">Tambah Layanan</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Nama Layanan</label>
                            <input type="text" name="nama_layanan" class="form-control" value="{{ old('nama_layanan') }}" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>Satuan</label>
                                <select name="satuan" class="form-control" required>
                                    <option value="Kg" {{ old('satuan', 'Kg') === 'Kg' ? 'selected' : '' }}>Kg</option>
                                    <option value="Pcs" {{ old('satuan') === 'Pcs' ? 'selected' : '' }}>Pcs</option>
                                </select>
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Harga (Rp)</label>
                                <input type="number" min="0" name="harga" class="form-control" value="{{ old('harga') }}" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 form-group mb-0">
                                <label>Estimasi (Hari)</label>
                                <input type="number" min="1" name="estimasi_hari" class="form-control" value="{{ old('estimasi_hari', 2) }}" required>
                            </div>
                            <div class="col-md-6 form-group mb-0">
                                <label>Status</label>
                                <select name="status" class="form-control" required>
                                    <option value="aktif" {{ old('status', 'aktif') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                                    <option value="nonaktif" {{ old('status') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Edit Layanan -->
    <div class="modal fade" id="modalEditLayanan" tabindex="-1" role="dialog" aria-labelledby="modalEditLayananLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form id="formEditLayanan" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalEditLayananLabel">Edit Layanan</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Nama Layanan</label>
                            <input type="text" name="nama_layanan" id="edit_nama_layanan" class="form-control" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>Satuan</label>
                                <select name="satuan" id="edit_satuan" class="form-control" required>
                                    <option value="Kg">Kg</option>
                                    <option value="Pcs">Pcs</option>
                                </select>
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Harga (Rp)</label>
                                <input type="number" min="0" name="harga" id="edit_harga" class="form-control" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 form-group mb-0">
                                <label>Estimasi (Hari)</label>
                                <input type="number" min="1" name="estimasi_hari" id="edit_estimasi_hari" class="form-control" required>
                            </div>
                            <div class="col-md-6 form-group mb-0">
                                <label>Status</label>
                                <select name="status" id="edit_status" class="form-control" required>
                                    <option value="aktif">Aktif</option>
                                    <option value="nonaktif">Nonaktif</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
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

    <script>
        $(document).ready(function () {
            $('#modalEditLayanan').on('show.bs.modal', function (event) {
                var button = $(event.relatedTarget);

                $('#formEditLayanan').attr('action', button.data('action'));
                $('#edit_nama_layanan').val(button.data('nama'));
                $('#edit_satuan').val(button.data('satuan'));
                $('#edit_harga').val(button.data('harga'));
                $('#edit_estimasi_hari').val(button.data('estimasi'));
                $('#edit_status').val(button.data('status'));
            });

            @if (request('aksi') === 'tambah')
                $('#modalTambahLayanan').modal('show');
            @endif
        });
    </script>
@endpush
