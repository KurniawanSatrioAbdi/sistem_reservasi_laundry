@extends('admin.layouts.app')

@section('title', 'Data Reservasi')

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
                <h4 class="mb-0 font-size-18">Data Reservasi</h4>

                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item active">Data Reservasi</li>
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
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="card-title mb-0">Daftar Reservasi</h4>
                        <div class="d-flex align-items-center">
                            <form method="GET" action="{{ route('admin.reservasi.index') }}" class="mr-2">
                                <select name="status" class="form-control form-control-sm" onchange="this.form.submit()">
                                    <option value="">Semua Status</option>
                                    <option value="menunggu_konfirmasi" {{ $statusFilter === 'menunggu_konfirmasi' ? 'selected' : '' }}>Menunggu Konfirmasi</option>
                                    <option value="dijemput" {{ $statusFilter === 'dijemput' ? 'selected' : '' }}>Dijemput Kurir</option>
                                    <option value="dicuci" {{ $statusFilter === 'dicuci' ? 'selected' : '' }}>Sedang Dicuci</option>
                                    <option value="selesai" {{ $statusFilter === 'selesai' ? 'selected' : '' }}>Selesai</option>
                                    <option value="diantar_diambil" {{ $statusFilter === 'diantar_diambil' ? 'selected' : '' }}>Sudah Diantar/Diambil</option>
                                </select>
                            </form>
                            <a href="javascript:void(0);" class="btn btn-primary btn-sm waves-effect waves-light" data-toggle="modal" data-target="#modalTambahReservasi">
                                <i class="mdi mdi-plus mr-1"></i> Tambah Reservasi
                            </a>
                        </div>
                    </div>

                    <table id="basic-datatable" class="table dt-responsive nowrap">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode</th>
                                <th>Pelanggan</th>
                                <th>Layanan</th>
                                <th>Jadwal</th>
                                <th>Berat &amp; Biaya</th>
                                <th>Status Cucian</th>
                                <th>Pembayaran</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($reservasis as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $item->kode_reservasi }}</td>
                                    <td>{{ $item->nama_pelanggan }} ({{ $item->no_wa }})</td>
                                    <td>{{ $item->layanan->nama_layanan ?? '-' }}</td>
                                    <td>{{ $item->tanggal_jemput?->format('d/m/Y') }} {{ $item->jam_jemput }}</td>
                                    <td>
                                        {{ $item->berat_aktual !== null ? number_format((float) $item->berat_aktual, 2, ',', '.') . ' ' . ($item->layanan->satuan ?? 'Kg') : 'Belum ditimbang' }}
                                        - Rp {{ number_format($item->total_biaya, 0, ',', '.') }}
                                    </td>
                                    <td><span class="badge {{ $item->badge_status_cucian }}">{{ $item->label_status_cucian }}</span></td>
                                    <td>
                                        @if ($item->status_pembayaran === 'lunas')
                                            <span class="badge badge-soft-success">Lunas ({{ strtoupper($item->metode_pembayaran ?? '-') }})</span>
                                        @else
                                            <span class="badge badge-soft-danger">Belum Bayar</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="javascript:void(0);"
                                            class="btn btn-warning btn-sm"
                                            title="Update Timbangan & Status"
                                            data-toggle="modal"
                                            data-target="#modalUpdateReservasi"
                                            data-action="{{ route('admin.reservasi.update', $item->id) }}"
                                            data-kode="{{ $item->kode_reservasi }}"
                                            data-pelanggan="{{ $item->nama_pelanggan }}"
                                            data-alamat="{{ $item->alamat }}"
                                            data-layanan="{{ $item->layanan->nama_layanan ?? '-' }}"
                                            data-harga="{{ $item->layanan->harga ?? 0 }}"
                                            data-satuan="{{ $item->layanan->satuan ?? 'Kg' }}"
                                            data-berat="{{ $item->berat_aktual }}"
                                            data-status-cucian="{{ $item->status_cucian }}"
                                            data-status-pembayaran="{{ $item->status_pembayaran }}"
                                            data-metode-pembayaran="{{ $item->metode_pembayaran }}"
                                            data-catatan="{{ $item->catatan }}">
                                            <i class="mdi mdi-pencil"></i>
                                        </a>
                                        <a href="{{ $item->whatsapp_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-success btn-sm" title="Kirim WhatsApp">
                                            <i class="mdi mdi-whatsapp"></i>
                                        </a>
                                        <form action="{{ route('admin.reservasi.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus reservasi {{ $item->kode_reservasi }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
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

    <!-- Modal Tambah Reservasi -->
    <div class="modal fade" id="modalTambahReservasi" tabindex="-1" role="dialog" aria-labelledby="modalTambahReservasiLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <form action="{{ route('admin.reservasi.store') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalTambahReservasiLabel">Tambah Reservasi / Order Walk-in</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>Nama Pelanggan</label>
                                <input type="text" name="nama_pelanggan" class="form-control" value="{{ old('nama_pelanggan') }}" required>
                            </div>
                            <div class="col-md-6 form-group">
                                <label>No. WhatsApp</label>
                                <input type="text" name="no_wa" class="form-control" value="{{ old('no_wa') }}" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Alamat</label>
                            <textarea name="alamat" class="form-control" rows="2" required>{{ old('alamat', 'Datang langsung ke outlet') }}</textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>Layanan</label>
                                <select name="layanan_id" id="tambah_layanan_id" class="form-control" required>
                                    <option value="">-- Pilih Layanan --</option>
                                    @foreach ($layanans as $layanan)
                                        <option value="{{ $layanan->id }}"
                                            data-harga="{{ $layanan->harga }}"
                                            data-satuan="{{ $layanan->satuan }}"
                                            {{ old('layanan_id') == $layanan->id ? 'selected' : '' }}>
                                            {{ $layanan->nama_layanan }} (Rp {{ number_format($layanan->harga, 0, ',', '.') }}/{{ $layanan->satuan }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Jenis Pengantaran</label>
                                <select name="jenis_pengantaran" class="form-control" required>
                                    <option value="drop_off" {{ old('jenis_pengantaran', 'drop_off') === 'drop_off' ? 'selected' : '' }}>Drop Off</option>
                                    <option value="pickup_delivery" {{ old('jenis_pengantaran') === 'pickup_delivery' ? 'selected' : '' }}>Pickup &amp; Delivery</option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 form-group">
                                <label>Tanggal Jemput</label>
                                <input type="date" name="tanggal_jemput" class="form-control" value="{{ old('tanggal_jemput', now()->format('Y-m-d')) }}" required>
                            </div>
                            <div class="col-md-4 form-group">
                                <label>Jam Jemput</label>
                                <input type="text" name="jam_jemput" class="form-control" value="{{ old('jam_jemput', now()->format('H:i')) }}" required>
                            </div>
                            <div class="col-md-4 form-group">
                                <label>Berat Aktual (<span id="tambah_satuan_label">Kg</span>)</label>
                                <input type="number" step="0.01" min="0" name="berat_aktual" id="tambah_berat_aktual" class="form-control" value="{{ old('berat_aktual') }}">
                                <small class="text-muted">Total: <span id="tambah_total_preview">Rp 0</span></small>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 form-group">
                                <label>Status Cucian</label>
                                <select name="status_cucian" class="form-control" required>
                                    <option value="menunggu_konfirmasi" {{ old('status_cucian') === 'menunggu_konfirmasi' ? 'selected' : '' }}>Menunggu Konfirmasi</option>
                                    <option value="dijemput" {{ old('status_cucian') === 'dijemput' ? 'selected' : '' }}>Dijemput</option>
                                    <option value="dicuci" {{ old('status_cucian', 'dicuci') === 'dicuci' ? 'selected' : '' }}>Dicuci</option>
                                    <option value="selesai" {{ old('status_cucian') === 'selesai' ? 'selected' : '' }}>Selesai</option>
                                    <option value="diantar_diambil" {{ old('status_cucian') === 'diantar_diambil' ? 'selected' : '' }}>Diantar/Diambil</option>
                                </select>
                            </div>
                            <div class="col-md-4 form-group">
                                <label>Status Pembayaran</label>
                                <select name="status_pembayaran" class="form-control" required>
                                    <option value="belum_bayar" {{ old('status_pembayaran', 'belum_bayar') === 'belum_bayar' ? 'selected' : '' }}>Belum Bayar</option>
                                    <option value="lunas" {{ old('status_pembayaran') === 'lunas' ? 'selected' : '' }}>Lunas</option>
                                </select>
                            </div>
                            <div class="col-md-4 form-group">
                                <label>Metode Pembayaran</label>
                                <select name="metode_pembayaran" class="form-control">
                                    <option value="">-- Pilih Metode --</option>
                                    <option value="tunai" {{ old('metode_pembayaran') === 'tunai' ? 'selected' : '' }}>Tunai</option>
                                    <option value="qris" {{ old('metode_pembayaran') === 'qris' ? 'selected' : '' }}>QRIS</option>
                                    <option value="transfer" {{ old('metode_pembayaran') === 'transfer' ? 'selected' : '' }}>Transfer</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group mb-0">
                            <label>Catatan</label>
                            <textarea name="catatan" class="form-control" rows="2">{{ old('catatan') }}</textarea>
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

    <!-- Modal Update Timbangan & Status -->
    <div class="modal fade" id="modalUpdateReservasi" tabindex="-1" role="dialog" aria-labelledby="modalUpdateReservasiLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form id="formUpdateReservasi" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalUpdateReservasiLabel">Update Timbangan &amp; Status</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <p class="mb-1"><strong id="upd_kode"></strong> - <span id="upd_pelanggan"></span></p>
                        <p class="text-muted mb-3"><span id="upd_layanan"></span> | <span id="upd_alamat"></span></p>

                        <div class="form-group">
                            <label>Berat Aktual (<span id="upd_satuan">Kg</span>)</label>
                            <input type="number" step="0.01" min="0" name="berat_aktual" id="upd_berat_aktual" class="form-control">
                            <small class="text-muted">Harga: <span id="upd_harga_text">Rp 0</span></small>
                        </div>
                        <div class="form-group">
                            <label>Total Biaya</label>
                            <input type="text" id="upd_total_preview" class="form-control" readonly value="Rp 0">
                        </div>
                        <div class="form-group">
                            <label>Status Cucian</label>
                            <select name="status_cucian" id="upd_status_cucian" class="form-control" required>
                                <option value="menunggu_konfirmasi">Menunggu Konfirmasi</option>
                                <option value="dijemput">Dijemput</option>
                                <option value="dicuci">Dicuci</option>
                                <option value="selesai">Selesai</option>
                                <option value="diantar_diambil">Diantar/Diambil</option>
                            </select>
                        </div>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>Status Pembayaran</label>
                                <select name="status_pembayaran" id="upd_status_pembayaran" class="form-control" required>
                                    <option value="belum_bayar">Belum Bayar</option>
                                    <option value="lunas">Lunas</option>
                                </select>
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Metode Pembayaran</label>
                                <select name="metode_pembayaran" id="upd_metode_pembayaran" class="form-control">
                                    <option value="">-- Pilih Metode --</option>
                                    <option value="tunai">Tunai</option>
                                    <option value="qris">QRIS</option>
                                    <option value="transfer">Transfer</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group mb-0">
                            <label>Catatan</label>
                            <textarea name="catatan" id="upd_catatan" class="form-control" rows="2"></textarea>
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
            function formatRupiah(angka) {
                return 'Rp ' + Math.round(angka).toLocaleString('id-ID');
            }

            function hitungPreviewTambah() {
                var selected = $('#tambah_layanan_id option:selected');
                var harga = parseFloat(selected.data('harga')) || 0;
                var satuan = selected.data('satuan') || 'Kg';
                var berat = parseFloat($('#tambah_berat_aktual').val()) || 0;

                $('#tambah_satuan_label').text(satuan);
                $('#tambah_total_preview').text(formatRupiah(berat * harga));
            }

            $('#tambah_layanan_id, #tambah_berat_aktual').on('change input', hitungPreviewTambah);
            hitungPreviewTambah();

            var hargaLayananAktif = 0;

            $('#modalUpdateReservasi').on('show.bs.modal', function (event) {
                var button = $(event.relatedTarget);
                hargaLayananAktif = parseFloat(button.data('harga')) || 0;
                var satuan = button.data('satuan') || 'Kg';

                $('#formUpdateReservasi').attr('action', button.data('action'));
                $('#upd_kode').text(button.data('kode'));
                $('#upd_pelanggan').text(button.data('pelanggan'));
                $('#upd_alamat').text(button.data('alamat'));
                $('#upd_layanan').text(button.data('layanan'));
                $('#upd_satuan').text(satuan);
                $('#upd_harga_text').text(formatRupiah(hargaLayananAktif) + '/' + satuan);

                var berat = button.data('berat');
                $('#upd_berat_aktual').val(berat !== '' && berat !== null ? berat : '');
                $('#upd_status_cucian').val(button.data('status-cucian'));
                $('#upd_status_pembayaran').val(button.data('status-pembayaran'));
                $('#upd_metode_pembayaran').val(button.data('metode-pembayaran') || '');
                $('#upd_catatan').val(button.data('catatan') || '');

                var beratAngka = parseFloat(berat) || 0;
                $('#upd_total_preview').val(formatRupiah(beratAngka * hargaLayananAktif));
            });

            $('#upd_berat_aktual').on('input', function () {
                var berat = parseFloat($(this).val()) || 0;
                $('#upd_total_preview').val(formatRupiah(berat * hargaLayananAktif));
            });
        });
    </script>
@endpush
