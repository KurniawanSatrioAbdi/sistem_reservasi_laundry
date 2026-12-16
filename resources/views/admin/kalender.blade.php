@extends('admin.layouts.app')

@section('title', 'Kalender Jadwal')

@push('styles')
    <!-- Plugins css -->
    <link href="{{ asset('admin_assets/plugins/fullcalendar/css/fullcalendar.min.css') }}" rel="stylesheet" />
    <style>
        .external-event.fc-event,
        .fc-event.bg-primary,
        .fc-event.bg-warning,
        .fc-event.bg-info,
        .fc-event.bg-success,
        .fc-event.bg-secondary,
        .fc-event.bg-primary .fc-content,
        .fc-event.bg-warning .fc-content,
        .fc-event.bg-info .fc-content,
        .fc-event.bg-success .fc-content,
        .fc-event.bg-secondary .fc-content {
            color: #ffffff !important;
        }
        @media (max-width: 575.98px) {
            .fc-toolbar {
                display: flex;
                flex-wrap: wrap;
                justify-content: center;
                gap: 6px;
            }
            .fc-toolbar .fc-left,
            .fc-toolbar .fc-center,
            .fc-toolbar .fc-right {
                float: none !important;
                margin-bottom: 6px;
            }
            .fc-toolbar h2 {
                font-size: 16px;
            }
        }
    </style>
@endpush

@section('content')
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-flex align-items-center justify-content-between">
                <h4 class="mb-0 font-size-18">Kalender Jadwal</h4>

                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item active">Kalender Jadwal</li>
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
                    <div class="row">
                        <div class="col-xl-2 col-lg-3 col-md-4">
                            <h4 class="font-size-14 mt-2">Keterangan Status</h4>
                            <div id="external-events" class="mt-3">
                                <div class="external-event fc-event bg-warning" data-class="bg-warning">
                                    <i class="mdi mdi-checkbox-blank-circle font-size-11 mr-2"></i>Menunggu Konfirmasi
                                </div>
                                <div class="external-event fc-event bg-info" data-class="bg-info">
                                    <i class="mdi mdi-checkbox-blank-circle font-size-11 mr-2"></i>Dijemput Kurir
                                </div>
                                <div class="external-event fc-event bg-primary" data-class="bg-primary">
                                    <i class="mdi mdi-checkbox-blank-circle font-size-11 mr-2"></i>Sedang Dicuci
                                </div>
                                <div class="external-event fc-event bg-success" data-class="bg-success">
                                    <i class="mdi mdi-checkbox-blank-circle font-size-11 mr-2"></i>Selesai
                                </div>
                                <div class="external-event fc-event bg-secondary" data-class="bg-secondary">
                                    <i class="mdi mdi-checkbox-blank-circle font-size-11 mr-2"></i>Diantar / Diambil
                                </div>
                            </div>

                            <div class="mt-4">
                                <a href="{{ route('admin.reservasi.index') }}" class="btn btn-primary btn-block btn-sm waves-effect waves-light">
                                    <i class="mdi mdi-plus mr-1"></i> Kelola Reservasi
                                </a>
                            </div>
                        </div>

                        <div id="calendar" class="col-xl-10 col-lg-9 col-md-8 mt-4 mt-md-0"></div>
                    </div>
                </div> <!-- end card-body-->
            </div> <!-- end card-->
        </div> <!-- end col-->
    </div> <!-- end row-->

    <!-- Modal Detail Jadwal -->
    <div class="modal fade" id="modalDetailJadwal" tabindex="-1" role="dialog" aria-labelledby="modalDetailJadwalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalDetailJadwalLabel">Detail Jadwal Reservasi</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <table class="table table-bordered table-sm mb-0">
                        <tbody>
                            <tr>
                                <th style="width: 38%;">Kode Reservasi</th>
                                <td id="cal_kode">-</td>
                            </tr>
                            <tr>
                                <th>Pelanggan</th>
                                <td id="cal_pelanggan">-</td>
                            </tr>
                            <tr>
                                <th>No. WhatsApp</th>
                                <td id="cal_wa">-</td>
                            </tr>
                            <tr>
                                <th>Alamat</th>
                                <td id="cal_alamat">-</td>
                            </tr>
                            <tr>
                                <th>Layanan</th>
                                <td id="cal_layanan">-</td>
                            </tr>
                            <tr>
                                <th>Pengantaran</th>
                                <td id="cal_jenis">-</td>
                            </tr>
                            <tr>
                                <th>Jadwal</th>
                                <td id="cal_jadwal">-</td>
                            </tr>
                            <tr>
                                <th>Status Cucian</th>
                                <td id="cal_status">-</td>
                            </tr>
                            <tr>
                                <th>Total &amp; Bayar</th>
                                <td id="cal_total">-</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <a id="cal_wa_link" href="#" target="_blank" rel="noopener noreferrer" class="btn btn-success btn-sm">
                        <i class="mdi mdi-whatsapp mr-1"></i> WhatsApp
                    </a>
                    <a href="{{ route('admin.reservasi.index') }}" class="btn btn-primary btn-sm">Buka Data Reservasi</a>
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <!-- calendar js -->
    <script src="{{ asset('admin_assets/plugins/moment/moment.js') }}"></script>
    <script src="{{ asset('admin_assets/plugins/jquery-ui/jquery-ui.min.js') }}"></script>
    <script src="{{ asset('admin_assets/plugins/fullcalendar/js/fullcalendar.min.js') }}"></script>

    <script>
        $(document).ready(function () {
            var jadwalEvents = @json($events);

            $('#calendar').fullCalendar({
                header: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'month,basicWeek,basicDay'
                },
                editable: false,
                eventLimit: true,
                events: jadwalEvents,
                eventClick: function (event) {
                    $('#cal_kode').text(event.kode);
                    $('#cal_pelanggan').text(event.pelanggan);
                    $('#cal_wa').text(event.no_wa);
                    $('#cal_alamat').text(event.alamat);
                    $('#cal_layanan').text(event.layanan);
                    $('#cal_jenis').text(event.jenis);
                    $('#cal_jadwal').text(event.tanggal + ' (' + event.jam + ')');
                    $('#cal_status').text(event.status);
                    $('#cal_total').text(event.total + ' - ' + event.pembayaran);
                    $('#cal_wa_link').attr('href', event.wa_url);
                    $('#modalDetailJadwal').modal('show');
                }
            });
        });
    </script>
@endpush
