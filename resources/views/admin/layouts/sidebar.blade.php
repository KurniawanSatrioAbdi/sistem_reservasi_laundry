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

                            <li class="{{ request()->routeIs('admin.dashboard') ? 'mm-active' : '' }}">
                                <a href="{{ route('admin.dashboard') }}" class="waves-effect {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                                    <i class="mdi mdi-home-analytics"></i>
                                    <span>Dashboard</span>
                                </a>
                            </li>

                            <li class="{{ request()->routeIs('admin.reservasi.*') ? 'mm-active' : '' }}">
                                <a href="{{ route('admin.reservasi.index') }}" class="waves-effect {{ request()->routeIs('admin.reservasi.*') ? 'active' : '' }}">
                                    <i class="mdi mdi-table-merge-cells"></i>
                                    <span>Data Reservasi</span>
                                </a>
                            </li>

                            <li class="{{ request()->routeIs('admin.layanan.*') ? 'mm-active' : '' }}">
                                <a href="{{ route('admin.layanan.index') }}" class="waves-effect {{ request()->routeIs('admin.layanan.*') ? 'active' : '' }}">
                                    <i class="mdi mdi-format-list-bulleted-type"></i>
                                    <span>Layanan &amp; Paket</span>
                                </a>
                            </li>

                            <li class="{{ request()->routeIs('admin.laporan.*') ? 'mm-active' : '' }}">
                                <a href="{{ route('admin.laporan.index') }}" class="waves-effect {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
                                    <i class="mdi mdi-poll"></i>
                                    <span>Laporan Transaksi</span>
                                </a>
                            </li>

                        </ul>
                    </div>
                    <!-- Sidebar -->
                </div>
            </div>
            <!-- Left Sidebar End -->
