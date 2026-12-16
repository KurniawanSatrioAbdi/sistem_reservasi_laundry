@extends('landing.layouts.app')

@section('title', 'Cek Status Cucian - Kurnia Laundry')

@section('content')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <style>.swal2-container { z-index: 100000 !important; }</style>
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
                    <div class="p-3 p-sm-4 p-md-5 mb-4" style="background: #ffffff; border: 1px solid #e9ecef; border-radius: 12px;">
                        <h3 class="mb-2 text-center">Lacak Progres Laundry Anda</h3>
                        <p class="text-muted text-center mb-4">Masukkan kode reservasi / PIN atau langsung scan QR Code tanpa perlu mengetik.</p>

                        <form id="form-cek-status" action="{{ route('cek.status') }}" method="GET" class="row g-2 align-items-center justify-content-center">
                            <div class="col-md-8">
                                <input type="text"
                                    id="input-kode-cek"
                                    name="kode"
                                    class="form_control"
                                    value="{{ $kode }}"
                                    placeholder="Masukkan Kode Reservasi atau PIN (contoh: RSV-{{ now()->format('Ymd') }}-001)"
                                    required>
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="theme-btn style-one w-100">
                                    CEK STATUS <i class="far fa-search"></i>
                                </button>
                            </div>
                        </form>

                        <div class="d-flex flex-wrap justify-content-center gap-2 mt-3">
                            <button type="button" id="btn-scan-kamera-cek" class="btn btn-outline-primary btn-sm px-3">
                                <i class="fas fa-camera me-1"></i> Scan QR Kamera
                            </button>
                            <label for="input-qr-file-cek" class="btn btn-outline-secondary btn-sm px-3 mb-0" style="cursor: pointer;">
                                <i class="fas fa-image me-1"></i> Upload Gambar QR
                            </label>
                            <input type="file" id="input-qr-file-cek" accept="image/*" class="d-none">
                        </div>

                        <div id="qr-reader-cek-wrap" class="mt-3 d-none text-center">
                            <div id="qr-reader-cek" class="mx-auto" style="width: 100%; max-width: 340px;"></div>
                            <button type="button" id="btn-stop-kamera-cek" class="btn btn-sm btn-danger mt-2">
                                Tutup Kamera
                            </button>
                        </div>
                        <div id="qr-cek-error" class="alert alert-danger mt-3 d-none mb-0 small"></div>
                    </div>

                    @if ($kode !== '' && !$reservasi)
                        <div class="alert alert-warning text-center p-4" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Kode reservasi <strong>{{ $kode }}</strong> tidak ditemukan. Pastikan penulisan kode sudah benar.
                        </div>
                    @endif

                    @if ($reservasi)
                        @php
                            $isDelivery = $reservasi->jenis_pengantaran === 'pickup_delivery';
                            $tahapan = [
                                'menunggu_konfirmasi' => ['label' => 'Menunggu Konfirmasi', 'icon' => 'fa-clock'],
                                'dijemput' => ['label' => $isDelivery ? 'Dijemput Kurir' : 'Diterima di Outlet', 'icon' => $isDelivery ? 'fa-truck' : 'fa-store'],
                                'dicuci' => ['label' => 'Sedang Dicuci', 'icon' => 'fa-tint'],
                                'selesai' => ['label' => $isDelivery ? 'Selesai (Siap Diantar)' : 'Selesai (Siap Diambil)', 'icon' => 'fa-check-circle'],
                                'diantar_diambil' => ['label' => $isDelivery ? 'Sudah Diantar Kurir' : 'Sudah Diambil Pelanggan', 'icon' => $isDelivery ? 'fa-home' : 'fa-box-open'],
                            ];
                            $urutanKeys = array_keys($tahapan);
                            $currentIndex = array_search($reservasi->status_cucian, $urutanKeys, true);
                        @endphp

                        <div class="p-3 p-sm-4 p-md-5" style="background: #ffffff; border: 1px solid #e9ecef; border-radius: 12px;">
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
                                    <div class="col-6 col-sm-4 col-md">
                                        <div class="p-2 rounded h-100 {{ $isCurrent ? 'bg-primary text-white' : ($isPassed ? 'bg-success text-white' : 'bg-light text-muted') }}">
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
                                        <tr>
                                            <th>Verifikasi Serah Terima</th>
                                            <td>
                                                @if ($reservasi->status_cucian === 'diantar_diambil')
                                                    <span class="badge bg-success">
                                                        <i class="fas fa-check-circle me-1"></i>
                                                        {{ $isDelivery ? 'Sudah Diantar Kurir' : 'Sudah Diambil Pelanggan' }}
                                                    </span>
                                                    <small class="text-muted d-block mt-1">
                                                        Terverifikasi pada {{ ($reservasi->waktu_diambil ?? $reservasi->updated_at)?->translatedFormat('d M Y, H:i') }} WIB
                                                    </small>
                                                @elseif ($reservasi->status_cucian === 'selesai')
                                                    <span class="badge bg-warning text-dark">Menunggu Verifikasi {{ $isDelivery ? 'Pengantaran' : 'Pengambilan' }}</span>
                                                    <small class="text-muted d-block mt-1">
                                                        {{ $isDelivery ? 'Kurir akan segera mengantar ke alamat Anda.' : 'Silakan ambil di outlet dengan menunjukkan QR Code / PIN.' }}
                                                    </small>
                                                @else
                                                    <span class="text-muted">Belum diverifikasi (cucian masih diproses)</span>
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

                            <div class="text-center p-3 mb-4 rounded" style="background: #f8f9fa; border: 1px dashed #cbd5e1;">
                                <div id="qrcode-cek-status" class="d-flex justify-content-center mb-2"></div>
                                <div class="small text-muted">Simpan QR Code ini untuk scan cepat tanpa mengetik</div>
                                @if ($reservasi->status_pembayaran === 'lunas' && $reservasi->kode_pengambilan)
                                    <div class="mt-2">
                                        <span class="small text-muted">PIN Pengambilan:</span>
                                        <span class="badge bg-dark px-2 py-1">{{ $reservasi->kode_pengambilan }}</span>
                                    </div>
                                @endif
                                <div class="mt-2 d-flex flex-wrap justify-content-center gap-2">
                                    <button type="button" id="btn-download-qr-cek" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-download me-1"></i> Simpan QR (PNG)
                                    </button>
                                    <a href="{{ route('reservations.detail', $reservasi->kode_reservasi) }}" class="btn btn-sm btn-primary">
                                        <i class="fas fa-ticket-alt me-1"></i> Tiket &amp; Pembayaran
                                    </a>
                                </div>
                            </div>

                            <div class="d-flex flex-wrap justify-content-between gap-2">
                                <a href="{{ route('home') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-arrow-left me-1"></i> Kembali ke Beranda
                                </a>
                                <a href="{{ route('pesan') }}" class="theme-btn style-one">
                                    Pesan Laundry Lagi <i class="far fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section><!--======  End Tracking Section  ======-->

    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        if (typeof Swal === 'undefined') {
            document.write('<script src="{{ asset('js/sweetalert2.all.min.js') }}"><\/script>');
        }
    </script>
    <script>
        (function () {
            function extractKode(decoded) {
                var text = String(decoded || '').trim();
                var match = text.match(/RSV-\d{8}-\d+/i);
                if (match) return match[0].toUpperCase();
                return text;
            }

            function submitKode(decoded) {
                var input = document.getElementById('input-kode-cek');
                var form = document.getElementById('form-cek-status');
                if (input && form) {
                    var kode = extractKode(decoded);
                    input.value = kode;
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'info',
                            title: 'QR Terbaca',
                            text: 'Memuat status pesanan ' + kode + '...',
                            allowOutsideClick: false,
                            showConfirmButton: false,
                            didOpen: function () {
                                Swal.showLoading();
                            }
                        });
                    }
                    form.submit();
                }
            }

            var errorBox = document.getElementById('qr-cek-error');
            function showQrError(msg) {
                if (errorBox) {
                    errorBox.textContent = msg;
                    errorBox.classList.remove('d-none');
                }
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Scan QR',
                        text: msg,
                        confirmButtonText: 'OK'
                    });
                }
            }

            @if ($kode !== '' && !$reservasi)
                window.addEventListener('load', function () {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Kode Tidak Ditemukan',
                            text: 'Kode reservasi "' + @json($kode) + '" tidak ditemukan. Pastikan kode atau QR Code sudah benar.',
                            confirmButtonText: 'OK'
                        });
                    }
                });
            @elseif ($reservasi && $reservasi->status_cucian === 'diantar_diambil')
                window.addEventListener('load', function () {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'success',
                            title: @json($reservasi->jenis_pengantaran === 'pickup_delivery' ? 'Terverifikasi: Sudah Diantar Kurir' : 'Terverifikasi: Sudah Diambil Pelanggan'),
                            text: @json('Pesanan ' . $reservasi->kode_reservasi . ' telah diverifikasi selesai pada ' . (($reservasi->waktu_diambil ?? $reservasi->updated_at)?->translatedFormat('d M Y, H:i') ?? '-') . ' WIB.'),
                            confirmButtonText: 'OK',
                            confirmButtonColor: '#28a745'
                        });
                    }
                });
            @endif

            // Render QR Code hasil pencarian
            var qrResultBox = document.getElementById('qrcode-cek-status');
            @if ($reservasi)
                if (qrResultBox && typeof QRCode !== 'undefined') {
                    new QRCode(qrResultBox, {
                        text: @json(route('cek.status', ['kode' => $reservasi->kode_reservasi])),
                        width: 150,
                        height: 150,
                        colorDark: '#1e293b',
                        colorLight: '#ffffff',
                        correctLevel: QRCode.CorrectLevel.H
                    });
                }

                var btnDlCek = document.getElementById('btn-download-qr-cek');
                if (btnDlCek && qrResultBox) {
                    btnDlCek.addEventListener('click', function () {
                        var canvas = qrResultBox.querySelector('canvas');
                        var img = qrResultBox.querySelector('img');
                        var dataUrl = canvas ? canvas.toDataURL('image/png') : (img ? img.src : null);
                        if (!dataUrl) return;
                        var a = document.createElement('a');
                        a.href = dataUrl;
                        a.download = 'QR-{{ $reservasi->kode_reservasi }}.png';
                        document.body.appendChild(a);
                        a.click();
                        document.body.removeChild(a);
                    });
                }
            @endif

            // Scanner Kamera & Upload Gambar QR
            var html5Qr = null;
            var wrap = document.getElementById('qr-reader-cek-wrap');
            var btnStart = document.getElementById('btn-scan-kamera-cek');
            var btnStop = document.getElementById('btn-stop-kamera-cek');
            var fileInput = document.getElementById('input-qr-file-cek');

            function stopCamera() {
                if (html5Qr && html5Qr.isScanning) {
                    html5Qr.stop().then(function () {
                        wrap.classList.add('d-none');
                    }).catch(function () {
                        wrap.classList.add('d-none');
                    });
                } else if (wrap) {
                    wrap.classList.add('d-none');
                }
            }

            if (btnStart) {
                btnStart.addEventListener('click', function () {
                    if (errorBox) errorBox.classList.add('d-none');
                    if (typeof Html5Qrcode === 'undefined') {
                        showQrError('Library scanner QR belum termuat. Silakan periksa koneksi internet.');
                        return;
                    }
                    wrap.classList.remove('d-none');
                    if (!html5Qr) {
                        html5Qr = new Html5Qrcode('qr-reader-cek');
                    }
                    html5Qr.start(
                        { facingMode: 'environment' },
                        { fps: 10, qrbox: { width: 220, height: 220 } },
                        function (decodedText) {
                            stopCamera();
                            submitKode(decodedText);
                        }
                    ).catch(function () {
                        wrap.classList.add('d-none');
                        showQrError('Kamera tidak dapat diakses. Pastikan izin kamera aktif atau gunakan Upload Gambar QR.');
                    });
                });
            }

            if (btnStop) {
                btnStop.addEventListener('click', stopCamera);
            }

            if (fileInput) {
                fileInput.addEventListener('change', function (e) {
                    if (errorBox) errorBox.classList.add('d-none');
                    var file = e.target.files && e.target.files[0];
                    if (!file) return;
                    if (typeof Html5Qrcode === 'undefined') {
                        showQrError('Library scanner QR belum termuat.');
                        return;
                    }
                    var scanner = html5Qr || new Html5Qrcode('qr-reader-cek');
                    scanner.scanFile(file, true)
                        .then(function (decodedText) {
                            submitKode(decodedText);
                        })
                        .catch(function () {
                            showQrError('QR Code tidak terbaca pada gambar tersebut. Pastikan gambar jelas.');
                        });
                });
            }

            @if (request('scan'))
                if (btnStart) btnStart.click();
            @endif
        })();
    </script>
@endsection
