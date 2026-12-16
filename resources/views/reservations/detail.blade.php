@extends('landing.layouts.app')

@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<style>.swal2-container { z-index: 100000 !important; }</style>
<section class="pt-150 pb-120" style="background: #f8f9fa;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="p-3 p-sm-4 p-md-5 mb-4 bg-white" style="border-radius: 12px; border: 1px solid #e9ecef;">

                    <!-- Header Kode Reservasi & Status -->
                    <div class="d-flex flex-wrap justify-content-between align-items-center border-bottom pb-3 mb-4">
                        <div>
                            <span class="text-muted small d-block">KODE RESERVASI ANDA</span>
                            <h3 class="mb-0 text-primary">{{ $reservasi->kode_reservasi }}</h3>
                        </div>
                        <div class="mt-2 mt-md-0">
                            @if ($reservasi->status_cucian === 'diantar_diambil')
                                <span class="badge bg-success px-3 py-2 fs-6">
                                    {{ $reservasi->jenis_pengantaran === 'pickup_delivery' ? 'TERVERIFIKASI: SUDAH DIANTAR' : 'TERVERIFIKASI: SUDAH DIAMBIL' }}
                                </span>
                            @elseif ($reservasi->status_pembayaran === 'lunas')
                                <span class="badge bg-success px-3 py-2 fs-6">PEMBAYARAN LUNAS</span>
                            @elseif ($reservasi->total_biaya > 0)
                                <span class="badge bg-warning text-dark px-3 py-2 fs-6">MENUNGGU PEMBAYARAN</span>
                            @else
                                <span class="badge bg-info text-dark px-3 py-2 fs-6">MENUNGGU KONFIRMASI ADMIN</span>
                            @endif
                        </div>
                    </div>

                    <!-- Stepper Alur Proses -->
                    <div class="row text-center mb-4 g-2">
                        <div class="col-12 col-sm-4">
                            <div class="p-2 rounded h-100 bg-success text-white small fw-semibold">1. Pesanan Dibuat</div>
                        </div>
                        <div class="col-12 col-sm-4">
                            <div class="p-2 rounded h-100 {{ $reservasi->total_biaya > 0 ? 'bg-success text-white' : 'bg-warning text-dark' }} small fw-semibold">
                                2. Konfirmasi & Timbang
                            </div>
                        </div>
                        <div class="col-12 col-sm-4">
                            <div class="p-2 rounded h-100 {{ $reservasi->status_pembayaran === 'lunas' ? 'bg-success text-white' : 'bg-light text-muted border' }} small fw-semibold">
                                3. Bayar & Tiket QR
                            </div>
                        </div>
                    </div>

                    <!-- Rincian Data Pemesanan -->
                    <h5 class="mb-3">Rincian Pemesanan</h5>
                    <div class="table-responsive mb-4">
                    <table class="table table-borderless mb-0">
                        <tr>
                            <td class="text-muted" style="min-width: 140px; width: 38%;">Nama Pelanggan</td>
                            <td class="fw-semibold text-break">: {{ $reservasi->nama_pelanggan }} ({{ $reservasi->no_wa }})</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Paket Layanan</td>
                            <td class="fw-semibold">: {{ $reservasi->layanan->nama_layanan }} (Rp {{ number_format($reservasi->layanan->harga, 0, ',', '.') }}/{{ $reservasi->layanan->satuan }})</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Pengantaran</td>
                            <td class="fw-semibold">: {{ $reservasi->jenis_pengantaran === 'pickup_delivery' ? 'Antar Jemput Kurir' : 'Antar Sendiri ke Outlet' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Jadwal</td>
                            <td class="fw-semibold">: {{ $reservasi->tanggal_jemput->translatedFormat('d F Y') }} ({{ $reservasi->jam_jemput }} WIB)</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Status Cucian</td>
                            <td class="fw-semibold">: {{ $reservasi->label_status_cucian }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Verifikasi Serah Terima</td>
                            <td class="fw-semibold">: {{ $reservasi->label_verifikasi_serah_terima }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Alamat</td>
                            <td>: {{ $reservasi->alamat }}</td>
                        </tr>
                        @if ($reservasi->catatan)
                        <tr>
                            <td class="text-muted">Catatan</td>
                            <td class="text-break">: {{ $reservasi->catatan }}</td>
                        </tr>
                        @endif
                    </table>
                    </div>

                    <!-- Kotak QR Code Reservasi (Selalu Tampil Sejak Pemesanan Dibuat) -->
                    <div class="p-4 rounded mb-4 text-center" style="background: #ffffff; border: 1px solid #e2e8f0;">
                        <h5 class="mb-1"><i class="fas fa-qrcode me-1 text-primary"></i> QR Code Reservasi Anda</h5>
                        <p class="text-muted small mb-3">Simpan atau screenshot QR Code ini. Cukup scan QR tanpa perlu mengetik kode saat cek status atau ambil cucian.</p>

                        <div class="d-inline-block p-3 bg-light rounded mb-3" style="border: 1px solid #e2e8f0;">
                            <div id="qrcode-reservasi" class="d-flex justify-content-center mb-2"></div>
                            <div class="small text-muted">KODE RESERVASI</div>
                            <div class="fw-bold fs-6">{{ $reservasi->kode_reservasi }}</div>
                            @if ($reservasi->status_pembayaran === 'lunas')
                                <div class="small text-muted mt-2">PIN PENGAMBILAN</div>
                                <span class="badge bg-dark fs-6 px-3 py-2">{{ $reservasi->kode_pengambilan }}</span>
                            @endif
                        </div>

                        <div class="d-flex flex-wrap justify-content-center gap-2">
                            <button type="button" id="btn-download-qr" class="btn btn-outline-primary btn-sm px-3">
                                <i class="fas fa-download me-1"></i> Simpan QR Code (PNG)
                            </button>
                            <a href="{{ route('cek.status', ['kode' => $reservasi->kode_reservasi]) }}" class="btn btn-outline-secondary btn-sm px-3">
                                <i class="fas fa-search me-1"></i> Cek Progres Cucian
                            </a>
                        </div>
                    </div>

                    <!-- Kotak Aksi Dinamis -->
                    <div class="p-4 rounded" style="background: #f7f9fc; border: 1px dashed #cbd5e1;">
                        @if ($reservasi->status_cucian === 'diantar_diambil')
                            <!-- TAHAP 4: SUDAH DIANTAR / DIAMBIL (TERVERIFIKASI) -->
                            <div class="text-center py-2">
                                <h5 class="text-success mb-1">
                                    <i class="fas fa-check-double me-1"></i>
                                    {{ $reservasi->jenis_pengantaran === 'pickup_delivery' ? 'Cucian Sudah Diantar Kurir!' : 'Cucian Sudah Diambil!' }}
                                </h5>
                                <p class="text-muted mb-3">
                                    Pesanan telah diverifikasi selesai diserahkan pada
                                    <strong>{{ ($reservasi->waktu_diambil ?? $reservasi->updated_at)?->translatedFormat('d M Y, H:i') }} WIB</strong>.<br>
                                    Status pembayaran: <strong>{{ $reservasi->status_pembayaran === 'lunas' ? 'Lunas' : 'Belum Bayar' }}</strong>
                                    (Rp {{ number_format($reservasi->total_biaya, 0, ',', '.') }}).
                                </p>
                                <div>
                                    <a href="{{ route('cek.status', ['kode' => $reservasi->kode_reservasi]) }}" class="theme-btn style-one">
                                        LIHAT RIWAYAT STATUS <i class="far fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>

                        @elseif ($reservasi->status_pembayaran === 'lunas')
                            <!-- TAHAP 3: SUDAH LUNAS -->
                            <div class="text-center py-2">
                                <h5 class="text-success mb-1"><i class="fas fa-check-circle me-1"></i> Pembayaran Lunas!</h5>
                                <p class="text-muted mb-3">
                                    Total dibayar: <strong>Rp {{ number_format($reservasi->total_biaya, 0, ',', '.') }}</strong>.<br>
                                    Tunjukkan <strong>QR Code / PIN ({{ $reservasi->kode_pengambilan }})</strong> di atas kepada
                                    {{ $reservasi->jenis_pengantaran === 'pickup_delivery' ? 'kurir saat pengantaran' : 'petugas outlet saat mengambil cucian' }}.
                                </p>

                                <div>
                                    <a href="{{ route('cek.status', ['kode' => $reservasi->kode_reservasi]) }}" class="theme-btn style-one">
                                        CEK PROGRES CUCIAN <i class="far fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>

                        @elseif ($reservasi->total_biaya > 0)
                            <!-- TAHAP 2: SUDAH DITIMBANG ADMIN -> TOMBOL BAYAR MIDTRANS -->
                            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                                <div>
                                    <span class="text-muted d-block">Berat / Jumlah Aktual: <strong>{{ $reservasi->berat_aktual }} {{ $reservasi->layanan->satuan }}</strong></span>
                                    <h4 class="mb-0 mt-1">Total Tagihan: <span class="text-primary">Rp {{ number_format($reservasi->total_biaya, 0, ',', '.') }}</span></h4>
                                </div>
                                <button id="btn-bayar-midtrans" class="theme-btn style-one mt-3 mt-md-0">
                                    BAYAR SEKARANG <i class="far fa-credit-card ms-1"></i>
                                </button>
                            </div>
                            <small class="text-muted">Mendukung pembayaran QRIS, Virtual Account Bank, dan E-Wallet melalui Midtrans Sandbox.</small>

                        @else
                            <!-- TAHAP 1: BARU DIBUAT -> KONFIRMASI WHATSAPP ADMIN -->
                            <h5 class="mb-2">Langkah Selanjutnya: Konfirmasi ke Admin</h5>
                            <p class="text-muted mb-3">
                                Pesanan Anda telah tercatat. Klik tombol WhatsApp di bawah untuk mengonfirmasi penjemputan/pengantaran. Setelah cucian ditimbang oleh admin, tombol pembayaran akan muncul otomatis di halaman ini.
                            </p>
                            @php
                                $noAdmin = \App\Models\Pengaturan::getNilai('no_wa_admin', '6281234567890');
                                $pesanWa = urlencode("Halo Admin Kurnia Laundry, saya baru saja membuat reservasi:\n\n"
                                    . "Kode: *{$reservasi->kode_reservasi}*\n"
                                    . "Nama: {$reservasi->nama_pelanggan}\n"
                                    . "Layanan: {$reservasi->layanan->nama_layanan}\n"
                                    . "Jadwal: {$reservasi->tanggal_jemput->format('d-m-Y')} ({$reservasi->jam_jemput})\n"
                                    . "Alamat: {$reservasi->alamat}\n\n"
                                    . "Mohon konfirmasinya ya, terima kasih!");
                            @endphp
                            <div class="d-flex flex-wrap gap-2">
                                <a href="https://wa.me/{{ $noAdmin }}?text={{ $pesanWa }}" target="_blank" class="btn btn-success px-4 py-2 fw-semibold">
                                    <i class="fab fa-whatsapp me-1"></i> Konfirmasi ke WhatsApp Admin
                                </a>
                                <button type="button" onclick="window.location.reload()" class="btn btn-outline-secondary px-3 py-2">
                                    <i class="fas fa-sync-alt me-1"></i> Refresh Tagihan
                                </button>
                            </div>
                        @endif
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    if (typeof Swal === 'undefined') {
        document.write('<script src="{{ asset('js/sweetalert2.all.min.js') }}"><\/script>');
    }
</script>
<script>
    (function () {
        @if ($reservasi->status_cucian === 'diantar_diambil')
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
        var qrBox = document.getElementById("qrcode-reservasi");
        if (qrBox && typeof QRCode !== "undefined") {
            new QRCode(qrBox, {
                text: @json(route('cek.status', ['kode' => $reservasi->kode_reservasi])),
                width: 170,
                height: 170,
                colorDark: "#1e293b",
                colorLight: "#ffffff",
                correctLevel: QRCode.CorrectLevel.H
            });
        }

        var btnDl = document.getElementById("btn-download-qr");
        if (btnDl && qrBox) {
            btnDl.addEventListener("click", function () {
                var canvas = qrBox.querySelector("canvas");
                var img = qrBox.querySelector("img");
                var dataUrl = canvas ? canvas.toDataURL("image/png") : (img ? img.src : null);
                if (!dataUrl) return;

                var a = document.createElement("a");
                a.href = dataUrl;
                a.download = "QR-{{ $reservasi->kode_reservasi }}.png";
                document.body.appendChild(a);
                a.click();
                document.body.removeChild(a);
            });
        }
    })();
</script>

@if ($reservasi->total_biaya > 0 && $reservasi->status_pembayaran !== 'lunas')
    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>
    <script>
        document.getElementById('btn-bayar-midtrans').addEventListener('click', function () {
            const btn = this;
            btn.disabled = true;
            btn.innerHTML = 'Memuat Pembayaran...';

            fetch("{{ route('reservations.pay', $reservasi->kode_reservasi) }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                }
            })
            .then(res => res.json())
            .then(data => {
                btn.disabled = false;
                btn.innerHTML = 'BAYAR SEKARANG <i class="far fa-credit-card ms-1"></i>';

                if (data.snap_token) {
                    window.snap.pay(data.snap_token, {
                        onSuccess: function (result) {
                            fetch("{{ route('reservations.verify_payment', $reservasi->kode_reservasi) }}", {
                                method: "POST",
                                headers: {
                                    "Content-Type": "application/json",
                                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                                },
                                body: JSON.stringify({ order_id: result.order_id })
                            }).then(function () {
                                if (typeof Swal !== 'undefined') {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Pembayaran Berhasil!',
                                        text: 'Pembayaran Anda telah terverifikasi Lunas.',
                                        confirmButtonText: 'OK',
                                        confirmButtonColor: '#28a745'
                                    }).then(function () {
                                        window.location.reload();
                                    });
                                } else {
                                    window.location.reload();
                                }
                            });
                        },
                        onPending: function () {
                            if (typeof Swal !== 'undefined') {
                                Swal.fire({
                                    icon: 'info',
                                    title: 'Menunggu Pembayaran',
                                    text: 'Menunggu penyelesaian pembayaran Anda.'
                                }).then(function () {
                                    window.location.reload();
                                });
                            } else {
                                alert("Menunggu penyelesaian pembayaran Anda.");
                                window.location.reload();
                            }
                        },
                        onError: function () {
                            if (typeof Swal !== 'undefined') {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Pembayaran Gagal',
                                    text: 'Pembayaran gagal, silakan coba lagi.'
                                });
                            } else {
                                alert("Pembayaran gagal, silakan coba lagi.");
                            }
                        }
                    });
                } else {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'error',
                            title: 'Transaksi Gagal',
                            text: data.error || 'Gagal membuat transaksi.'
                        });
                    } else {
                        alert(data.error || "Gagal membuat transaksi.");
                    }
                }
            })
            .catch(() => {
                btn.disabled = false;
                btn.innerHTML = 'BAYAR SEKARANG <i class="far fa-credit-card ms-1"></i>';
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Kesalahan Koneksi',
                        text: 'Terjadi kesalahan koneksi.'
                    });
                } else {
                    alert("Terjadi kesalahan koneksi.");
                }
            });
        });
    </script>
@endif
@endsection