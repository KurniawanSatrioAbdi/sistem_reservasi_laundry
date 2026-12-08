@extends('landing.layouts.app')

@section('title', 'Cek Status Cucian - Kurnia Laundry')

@section('content')
    <!--======  Start Page Hero Section  ======-->
    <section class="page-hero bg_cover p-r z-1" style="background-image: url(/landing/images/innerpage/bg/page-bg.jpg);">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="page-content text-center">
                        <h1>Cek Status Cucian</h1>
                        <ul>
                            <li><a href="{{ route('home') }}">Home</a></li>
                            <li>Cek Status Cucian</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section><!--======  End Page Hero Section  ======-->

    <!--======  Start Tracking Section  ======-->
    <section class="pt-100 pb-120">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-8 col-lg-10">
                    <div class="p-4 p-md-5 mb-4" style="background: #ffffff; border: 1px solid #e9ecef; border-radius: 12px;">
                        <h3 class="mb-2 text-center">Lacak Progres Laundry Anda</h3>
                        <p class="text-muted text-center mb-4">Masukkan kode reservasi yang Anda terima saat pemesanan (contoh: <code>RSV-{{ now()->format('Ymd') }}-001</code>).</p>

                        <form action="{{ route('cek.status') }}" method="GET" class="row g-2 align-items-center justify-content-center">
                            <div class="col-md-8">
                                <input type="text"
                                    name="kode"
                                    class="form_control"
                                    value="{{ $kode }}"
                                    placeholder="Masukkan Kode Reservasi (contoh: RSV-{{ now()->format('Ymd') }}-001)"
                                    required>
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="theme-btn style-one w-100">
                                    CEK STATUS <i class="far fa-search"></i>
                                </button>
                            </div>
                        </form>
                    </div>

                    @if ($kode !== '' && !$reservasi)
                        <div class="alert alert-warning text-center p-4" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Kode reservasi <strong>{{ $kode }}</strong> tidak ditemukan. Pastikan penulisan kode sudah benar.
                        </div>
                    @endif

                    @if ($reservasi)
                        @php
                            $tahapan = [
                                'menunggu_konfirmasi' => ['label' => 'Menunggu Konfirmasi', 'icon' => 'fa-clock'],
                                'dijemput' => ['label' => 'Dijemput Kurir', 'icon' => 'fa-truck'],
                                'dicuci' => ['label' => 'Sedang Dicuci', 'icon' => 'fa-tint'],
                                'selesai' => ['label' => 'Selesai (Siap Antar/Ambil)', 'icon' => 'fa-check-circle'],
                                'diantar_diambil' => ['label' => 'Sudah Diantar/Diambil', 'icon' => 'fa-box-open'],
                            ];
                            $urutanKeys = array_keys($tahapan);
                            $currentIndex = array_search($reservasi->status_cucian, $urutanKeys, true);
                        @endphp

                        <div class="p-4 p-md-5" style="background: #ffffff; border: 1px solid #e9ecef; border-radius: 12px;">
                            <div class="d-flex flex-wrap justify-content-between align-items-center border-bottom pb-3 mb-4">
                                <div>
                                    <span class="text-muted small d-block">Kode Reservasi</span>
                                    <h4 class="mb-0">{{ $reservasi->kode_reservasi }}</h4>
                                </div>
                                <div class="mt-2 mt-sm-0 text-sm-end">
                                    <span class="badge bg-primary fs-6 px-3 py-2">
                                        {{ $reservasi->label_status_cucian }}
                                    </span>
                                </div>
                            </div>

                            <!-- Progres Tahapan -->
                            <div class="row text-center mb-4 g-2">
                                @foreach ($tahapan as $key => $info)
                                    @php
                                        $stepIndex = array_search($key, $urutanKeys, true);
                                        $isPassed = $currentIndex !== false && $stepIndex <= $currentIndex;
                                        $isCurrent = $currentIndex !== false && $stepIndex === $currentIndex;
                                    @endphp
                                    <div class="col">
                                        <div class="p-2 rounded {{ $isCurrent ? 'bg-primary text-white' : ($isPassed ? 'bg-success text-white' : 'bg-light text-muted') }}">
                                            <i class="fas {{ $info['icon'] }} mb-1 d-block"></i>
                                            <small class="d-block fw-semibold" style="font-size: 12px;">{{ $info['label'] }}</small>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="table-responsive">
                                <table class="table table-bordered mb-4">
                                    <tbody>
                                        <tr>
                                            <th style="width: 35%;">Nama Pelanggan</th>
                                            <td>{{ $reservasi->nama_pelanggan }}</td>
                                        </tr>
                                        <tr>
                                            <th>Paket Layanan</th>
                                            <td>
                                                {{ $reservasi->layanan->nama_layanan ?? '-' }}
                                                (Rp {{ number_format($reservasi->layanan->harga ?? 0, 0, ',', '.') }}/{{ $reservasi->layanan->satuan ?? 'Kg' }})
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Jenis Pengantaran</th>
                                            <td>{{ $reservasi->jenis_pengantaran === 'pickup_delivery' ? 'Antar Jemput Kurir (Pickup & Delivery)' : 'Antar Sendiri ke Outlet (Drop Off)' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Jadwal Jemput / Masuk</th>
                                            <td>{{ $reservasi->tanggal_jemput?->format('d M Y') }} ({{ $reservasi->jam_jemput }})</td>
                                        </tr>
                                        <tr>
                                            <th>Berat / Jumlah Aktual</th>
                                            <td>
                                                @if ($reservasi->berat_aktual !== null)
                                                    {{ number_format((float) $reservasi->berat_aktual, 2, ',', '.') }} {{ $reservasi->layanan->satuan ?? 'Kg' }}
                                                @else
                                                    <span class="text-muted">Belum ditimbang oleh admin</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Total Tagihan</th>
                                            <td>
                                                <strong class="text-primary">
                                                    Rp {{ number_format($reservasi->total_biaya, 0, ',', '.') }}
                                                </strong>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Status Pembayaran</th>
                                            <td>
                                                @if ($reservasi->status_pembayaran === 'lunas')
                                                    <span class="badge bg-success">Lunas ({{ strtoupper($reservasi->metode_pembayaran ?? '-') }})</span>
                                                @else
                                                    <span class="badge bg-danger">Belum Bayar</span>
                                                @endif
                                            </td>
                                        </tr>
                                        @if ($reservasi->catatan)
                                            <tr>
                                                <th>Catatan</th>
                                                <td>{{ $reservasi->catatan }}</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex flex-wrap justify-content-between gap-2">
                                <a href="{{ route('home') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-arrow-left me-1"></i> Kembali ke Beranda
                                </a>
                                <a href="{{ route('home') }}#form-reservasi" class="theme-btn style-one">
                                    Pesan Laundry Lagi <i class="far fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section><!--======  End Tracking Section  ======-->
@endsection
