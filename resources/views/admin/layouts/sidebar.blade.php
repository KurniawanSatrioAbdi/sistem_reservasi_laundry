            <!-- ========== Left Sidebar Start ========== -->
            <div class="vertical-menu">

                <div data-simplebar class="h-100">

                    <div class="navbar-brand-box">
                        <a href="{{ route('admin.dashboard') }}" class="logo">
                            <i class="mdi mdi-album"></i>
                            <span>
                                Kurnia Laundry
                            </span>
                        </a>
                    </div>

                    <!--- Sidemenu -->
                    <div id="sidebar-menu">
                        <!-- Left Menu Start -->
                        <ul class="metismenu list-unstyled" id="side-menu">
                            <li class="menu-title">Menu</li>

                            <li>
                                <a href="{{ route('admin.dashboard') }}" class="waves-effect"><i class="mdi mdi-home-analytics"></i><span>Dashboard</span></a>
                            </li>

                            <li>
                                <a href="javascript: void(0);" class="has-arrow waves-effect"><i
                                        class="mdi mdi-table-merge-cells"></i><span>Laundry</span></a>
                                <ul class="sub-menu" aria-expanded="false">
                                    <li><a href="{{ route('admin.reservasi.index') }}">Data Reservasi</a></li>
                                    <li><a href="{{ route('admin.layanan.index') }}">Layanan &amp; Paket</a></li>
                                </ul>
                            </li>

                            <li>
                                <a href="{{ route('admin.kalender.index') }}" class="waves-effect"><i class="mdi mdi-calendar-range-outline"></i><span>Kalender Jadwal</span></a>
                            </li>

                            <li>
                                <a href="{{ route('admin.laporan.index') }}" class="waves-effect"><i class="mdi mdi-poll"></i><span>Laporan Transaksi</span></a>
                            </li>

                            <li class="menu-title">Lainnya</li>

                            <li>
                                <a href="{{ route('home') }}" target="_blank" class="waves-effect"><i class="mdi mdi-format-page-break"></i><span>Halaman Depan</span></a>
                            </li>

                        </ul>
                    </div>
                    <!-- Sidebar -->
                </div>
            </div>
            <!-- Left Sidebar End -->