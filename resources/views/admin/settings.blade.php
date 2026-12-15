@extends('admin.layouts.app')

@section('title', 'Settings')

@section('content')
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-flex align-items-center justify-content-between">
                <h4 class="mb-0 font-size-18">Settings</h4>

                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item active">Settings</li>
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
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title mb-4">Pengaturan Outlet Laundry</h4>

                    <form action="{{ route('admin.settings.update') }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label>Nama Outlet</label>
                            <input type="text" name="nama_outlet" class="form-control" value="{{ old('nama_outlet', $pengaturan['nama_outlet']) }}" required>
                        </div>

                        <div class="form-group">
                            <label>Nomor WhatsApp Admin (Format 62...)</label>
                            <input type="text" name="no_wa_admin" class="form-control" value="{{ old('no_wa_admin', $pengaturan['no_wa_admin']) }}" placeholder="6281234567890" required>
                            <small class="text-muted">Digunakan untuk tombol konfirmasi WhatsApp pelanggan pada halaman tiket reservasi.</small>
                        </div>

                        <div class="form-group">
                            <label>Jam Operasional</label>
                            <input type="text" name="jam_operasional" class="form-control" value="{{ old('jam_operasional', $pengaturan['jam_operasional']) }}" required>
                        </div>

                        <div class="form-group">
                            <label>Alamat Outlet</label>
                            <textarea name="alamat_outlet" class="form-control" rows="2">{{ old('alamat_outlet', $pengaturan['alamat_outlet']) }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-primary waves-effect waves-light">Simpan Pengaturan</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title mb-4">Ubah Password Akun</h4>

                    <form action="{{ route('admin.settings.password') }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label>Password Saat Ini</label>
                            <input type="password" name="current_password" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>Password Baru</label>
                            <input type="password" name="password" class="form-control" required>
                            <small class="text-muted">Minimal 5 karakter.</small>
                        </div>

                        <div class="form-group">
                            <label>Ulangi Password Baru</label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-warning waves-effect waves-light">Perbarui Password</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
