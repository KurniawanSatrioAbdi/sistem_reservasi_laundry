@extends('landing.layouts.app')

@section('title', 'Pesan Laundry - Kurnia Laundry')

@section('content')
    <!--======  Start Page Hero Section  ======-->
    <section class="page-hero bg_cover p-r z-1" style="background-image: url(/landing/images/innerpage/bg/page-bg.jpg);">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="page-content text-center">
                        <h1>Pesan Laundry Sekarang</h1>
                        <ul>
                            <li><a href="{{ route('home') }}">Home</a></li>
                            <li>Pesan Sekarang</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section><!--======  End Page Hero Section  ======-->

    <!--====== Start Reservasi Online Section ======-->
    <section class="bizzen-contact_two pt-100 pb-120">
        <div class="container">
            <div class="row justify-content-center align-items-start">
                <div class="col-xl-5 col-lg-10 mb-5 mb-xl-0">
                    <div class="contact-wrapper p-3 p-sm-4 p-md-5 mb-4" style="background: #f7f7f7; border-radius: 12px;">
                        <h3 class="mb-3">Sudah Punya Kode / QR Reservasi?</h3>
                        <p class="mb-4">Pantau status cucian Anda secara langsung (Menunggu Konfirmasi, Dijemput, Dicuci, hingga Selesai) menggunakan kode atau scan QR Code.</p>
                        <form action="{{ route('cek.status') }}" method="GET">
                            <div class="form-group mb-3">
                                <input type="text" name="kode" class="form_control" placeholder="Masukkan Kode (contoh: RSV-{{ now()->format('Ymd') }}-001)" required>
                            </div>
                            <button type="submit" class="theme-btn style-one w-100">CEK STATUS CUCIAN <i class="far fa-search"></i></button>
                            <a href="{{ route('cek.status', ['scan' => 1]) }}" class="btn btn-outline-dark w-100 mt-2">
                                <i class="fas fa-qrcode me-1"></i> Scan QR Reservasi
                            </a>
                        </form>
                    </div>
                    <div class="bizzen-info-left-box mb-3">
                        <div class="icon">
                            <i class="far fa-clock"></i>
                        </div>
                        <div class="content">
                            <h5>Jam Operasional</h5>
                            <p>{{ \App\Models\Pengaturan::getNilai('jam_operasional', 'Senin - Minggu: 07:00 - 21:00 WIB') }}</p>
                        </div>
                    </div>
                </div>

                <div class="col-xl-7 col-lg-10">
                    <div class="contact-wrapper p-3 p-sm-4 p-md-5" style="background: #ffffff; border: 1px solid #e9ecef; border-radius: 12px;">
                        <h3 class="mb-2">Form Pemesanan Laundry</h3>
                        <p class="mb-4">Isi data di bawah ini untuk penjemputan kurir atau datang langsung ke outlet kami.</p>

                        @if ($errors->any())
                            <div class="alert alert-danger mb-4" role="alert">
                                <strong>Mohon periksa kembali input Anda:</strong>
                                <ul class="mb-0 mt-1">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form class="contact-form" action="{{ route('reservations.store') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label fw-semibold">Nama Lengkap *</label>
                                        <input type="text" class="form_control" name="nama_pelanggan" value="{{ old('nama_pelanggan') }}" placeholder="Nama Anda" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label fw-semibold">Nomor WhatsApp *</label>
                                        <input type="text" class="form_control" name="no_wa" value="{{ old('no_wa') }}" placeholder="0812xxxxxxxx" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label fw-semibold">Pilih Paket Layanan *</label>
                                        @php
                                            $activeLayananId = old('layanan_id', $selectedLayananId);
                                        @endphp
                                        <select name="layanan_id" id="landing_layanan_id" class="form_control" required>
                                            <option value="">-- Pilih Paket Layanan --</option>
                                            @foreach ($layanans as $layanan)
                                                <option value="{{ $layanan->id }}" {{ (string) $activeLayananId === (string) $layanan->id ? 'selected' : '' }}>
                                                    {{ $layanan->nama_layanan }} - Rp {{ number_format($layanan->harga, 0, ',', '.') }}/{{ $layanan->satuan }} ({{ $layanan->estimasi_hari }} hari)
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label fw-semibold">Jenis Pengantaran *</label>
                                        <select name="jenis_pengantaran" class="form_control" required>
                                            <option value="pickup_delivery" {{ old('jenis_pengantaran', 'pickup_delivery') === 'pickup_delivery' ? 'selected' : '' }}>Antar Jemput Kurir (Pickup &amp; Delivery)</option>
                                            <option value="drop_off" {{ old('jenis_pengantaran') === 'drop_off' ? 'selected' : '' }}>Antar Sendiri ke Outlet (Drop Off)</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label fw-semibold">Tanggal Jemput / Masuk *</label>
                                        <input type="date" class="form_control" name="tanggal_jemput" min="{{ now()->format('Y-m-d') }}" value="{{ old('tanggal_jemput', now()->format('Y-m-d')) }}" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label fw-semibold">Pilih Jam *</label>
                                        <select name="jam_jemput" class="form_control" required>
                                            <option value="08:00 - 10:00" {{ old('jam_jemput') === '08:00 - 10:00' ? 'selected' : '' }}>08:00 - 10:00 WIB</option>
                                            <option value="10:00 - 12:00" {{ old('jam_jemput', '10:00 - 12:00') === '10:00 - 12:00' ? 'selected' : '' }}>10:00 - 12:00 WIB</option>
                                            <option value="13:00 - 15:00" {{ old('jam_jemput') === '13:00 - 15:00' ? 'selected' : '' }}>13:00 - 15:00 WIB</option>
                                            <option value="15:00 - 17:00" {{ old('jam_jemput') === '15:00 - 17:00' ? 'selected' : '' }}>15:00 - 17:00 WIB</option>
                                            <option value="17:00 - 19:00" {{ old('jam_jemput') === '17:00 - 19:00' ? 'selected' : '' }}>17:00 - 19:00 WIB</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group mb-3">
                                        <label class="form-label fw-semibold">Alamat Lengkap *</label>
                                        <textarea class="form_control" name="alamat" rows="2" placeholder="Tulis alamat lengkap beserta patokan untuk penjemputan kurir" required>{{ old('alamat') }}</textarea>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group mb-4">
                                        <label class="form-label fw-semibold">Catatan Tambahan (Opsional)</label>
                                        <textarea class="form_control" name="catatan" rows="2" placeholder="Contoh: Pisahkan pakaian putih, pilih pewangi lavender">{{ old('catatan') }}</textarea>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="theme-btn style-one">KIRIM RESERVASI <i class="far fa-arrow-right"></i></button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section><!--====== End Reservasi Online Section ======-->
@endsection
