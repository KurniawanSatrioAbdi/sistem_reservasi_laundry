            <header id="page-topbar">
                <div class="navbar-header">

                    <div class="d-flex align-items-left">
                        <button type="button" class="btn btn-sm mr-2 d-lg-none px-3 font-size-16 header-item waves-effect"
                            id="vertical-menu-btn">
                            <i class="fa fa-fw fa-bars"></i>
                        </button>

                        <div class="dropdown d-none d-sm-inline-block">
                            <button type="button" class="btn header-item waves-effect"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="mdi mdi-plus"></i> Buat Baru
                                <i class="mdi mdi-chevron-down d-none d-sm-inline-block"></i>
                            </button>
                            <div class="dropdown-menu">

                                <!-- item-->
                                <a href="{{ route('admin.reservasi.index', ['aksi' => 'tambah']) }}" class="dropdown-item notify-item">
                                    Tambah Reservasi
                                </a>

                                <!-- item-->
                                <a href="{{ route('admin.reservasi.index', ['aksi' => 'verifikasi']) }}" class="dropdown-item notify-item">
                                    Verifikasi PIN / QR
                                </a>

                                <!-- item-->
                                <a href="{{ route('admin.layanan.index', ['aksi' => 'tambah']) }}" class="dropdown-item notify-item">
                                    Tambah Layanan
                                </a>

                                <!-- item-->
                                <a href="{{ route('admin.laporan.index') }}" class="dropdown-item notify-item">
                                    Laporan Transaksi
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex align-items-center">

                        <div class="dropdown d-none d-sm-inline-block ml-2">
                            <button type="button" class="btn header-item noti-icon waves-effect"
                                id="page-header-search-dropdown" data-toggle="dropdown" aria-haspopup="true"
                                aria-expanded="false">
                                <i class="mdi mdi-magnify"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right p-0"
                                aria-labelledby="page-header-search-dropdown">

                                <form class="p-3" action="{{ route('admin.reservasi.index') }}" method="GET">
                                    <div class="form-group m-0">
                                        <div class="input-group">
                                            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari kode, nama, WA, PIN..."
                                                aria-label="Pencarian Reservasi">
                                            <div class="input-group-append">
                                                <button class="btn btn-primary" type="submit"><i
                                                        class="mdi mdi-magnify"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                        @php
                            $idFlagSrc = "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 3 2'%3E%3Crect width='3' height='1' fill='%23ce1126'/%3E%3Crect y='1' width='3' height='1' fill='%23ffffff'/%3E%3C/svg%3E";
                            $languages = [
                                'id' => ['name' => 'Indonesia', 'flag' => $idFlagSrc],
                                'en' => ['name' => 'English', 'flag' => asset('admin_assets/images/flags/us.jpg')],
                                'es' => ['name' => 'Spanish', 'flag' => asset('admin_assets/images/flags/spain.jpg')],
                                'de' => ['name' => 'German', 'flag' => asset('admin_assets/images/flags/germany.jpg')],
                                'it' => ['name' => 'Italian', 'flag' => asset('admin_assets/images/flags/italy.jpg')],
                                'ru' => ['name' => 'Russian', 'flag' => asset('admin_assets/images/flags/russia.jpg')],
                            ];
                            $currentLangCode = $activeLocale ?? 'id';
                            $currentLang = $languages[$currentLangCode] ?? $languages['id'];
                        @endphp

                        <div class="dropdown d-inline-block">
                            <button type="button" class="btn header-item waves-effect"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <img class="" src="{{ $currentLang['flag'] }}" alt="Header Language" height="16" style="border: 1px solid #e9ecef;">
                                <span class="d-none d-sm-inline-block ml-1">{{ $currentLang['name'] }}</span>
                                <i class="mdi mdi-chevron-down d-none d-sm-inline-block"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-right">
                                @foreach ($languages as $code => $lang)
                                    <a href="{{ route('admin.lang', $code) }}" class="dropdown-item notify-item {{ $currentLangCode === $code ? 'active' : '' }}">
                                        <img src="{{ $lang['flag'] }}" alt="{{ $lang['name'] }}" class="mr-1" height="12" style="border: 1px solid #e9ecef;">
                                        <span class="align-middle">{{ $lang['name'] }}</span>
                                    </a>
                                @endforeach
                            </div>
                        </div>

                        <div class="dropdown d-inline-block">
                            <button type="button" class="btn header-item noti-icon waves-effect"
                                id="page-header-notifications-dropdown" data-toggle="dropdown" aria-haspopup="true"
                                aria-expanded="false">
                                <i class="mdi mdi-bell"></i>
                                <span id="notif-badge-count" class="badge badge-danger badge-pill {{ ($notifUnreadCount ?? 0) > 0 ? '' : 'd-none' }}">
                                    {{ $notifUnreadCount ?? 0 }}
                                </span>
                            </button>
                            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right p-0"
                                style="min-width: 300px; max-width: calc(100vw - 24px);"
                                aria-labelledby="page-header-notifications-dropdown">
                                <div class="p-3">
                                    <div class="row align-items-center">
                                        <div class="col">
                                            <h6 class="m-0"> Notifikasi Reservasi </h6>
                                        </div>
                                        <div class="col-auto">
                                            <a href="{{ route('admin.reservasi.index') }}" class="small"> Lihat Semua</a>
                                        </div>
                                    </div>
                                </div>
                                <div id="notif-list-container" style="max-height: 260px; overflow-y: auto;">
                                    @forelse ($notifItems ?? [] as $notif)
                                        <a href="{{ $notif['url'] }}" class="text-reset notification-item">
                                            <div class="media {{ $notif['is_new'] ? 'bg-light' : '' }}">
                                                <div class="avatar-xs mr-3">
                                                    <span class="avatar-title {{ $notif['icon_bg'] }} rounded-circle">
                                                        <i class="mdi mdi-washing-machine"></i>
                                                    </span>
                                                </div>
                                                <div class="media-body">
                                                    <h6 class="mt-0 mb-1">
                                                        {{ $notif['nama_pelanggan'] }}
                                                        @if ($notif['is_new'])
                                                            <span class="badge badge-soft-danger ml-1">Baru</span>
                                                        @endif
                                                    </h6>
                                                    <p class="font-size-12 mb-1">
                                                        {{ $notif['kode_reservasi'] }} &bull; {{ $notif['layanan'] }} ({{ $notif['status_label'] }})
                                                    </p>
                                                    <p class="font-size-12 mb-0 text-muted">
                                                        <i class="mdi mdi-clock-outline"></i> {{ $notif['waktu'] }}
                                                    </p>
                                                </div>
                                            </div>
                                        </a>
                                    @empty
                                        <div class="p-3 text-center text-muted font-size-13">
                                            Belum ada notifikasi reservasi.
                                        </div>
                                    @endforelse
                                </div>
                                <div class="p-2 border-top">
                                    <a class="btn btn-sm btn-light btn-block text-center" href="{{ route('admin.reservasi.index') }}">
                                        <i class="mdi mdi-arrow-down-circle mr-1"></i> Kelola Semua Reservasi
                                    </a>
                                </div>
                            </div>
                        </div>

                        <script>
                            document.addEventListener('DOMContentLoaded', function () {
                                var bellBtn = document.getElementById('page-header-notifications-dropdown');
                                var badgeEl = document.getElementById('notif-badge-count');
                                var listEl = document.getElementById('notif-list-container');
                                var fetchUrl = @json(route('admin.notifications'));
                                var readUrl = @json(route('admin.notifications.read'));
                                var csrfToken = @json(csrf_token());

                                function escapeHtml(str) {
                                    return String(str || '')
                                        .replace(/&/g, '&amp;')
                                        .replace(/</g, '&lt;')
                                        .replace(/>/g, '&gt;')
                                        .replace(/"/g, '&quot;')
                                        .replace(/'/g, '&#039;');
                                }

                                function renderNotifications(data) {
                                    if (!badgeEl || !listEl) return;

                                    if (data.unread_count > 0) {
                                        badgeEl.textContent = data.unread_count;
                                        badgeEl.classList.remove('d-none');
                                    } else {
                                        badgeEl.textContent = '0';
                                        badgeEl.classList.add('d-none');
                                    }

                                    if (!data.items || data.items.length === 0) {
                                        listEl.innerHTML = '<div class="p-3 text-center text-muted font-size-13">Belum ada notifikasi reservasi.</div>';
                                        return;
                                    }

                                    var html = '';
                                    data.items.forEach(function (item) {
                                        html += '<a href="' + escapeHtml(item.url) + '" class="text-reset notification-item">'
                                            + '<div class="media ' + (item.is_new ? 'bg-light' : '') + '">'
                                            + '<div class="avatar-xs mr-3">'
                                            + '<span class="avatar-title ' + escapeHtml(item.icon_bg) + ' rounded-circle">'
                                            + '<i class="mdi mdi-washing-machine"></i>'
                                            + '</span></div>'
                                            + '<div class="media-body">'
                                            + '<h6 class="mt-0 mb-1">' + escapeHtml(item.nama_pelanggan)
                                            + (item.is_new ? ' <span class="badge badge-soft-danger ml-1">Baru</span>' : '')
                                            + '</h6>'
                                            + '<p class="font-size-12 mb-1">' + escapeHtml(item.kode_reservasi) + ' &bull; ' + escapeHtml(item.layanan) + ' (' + escapeHtml(item.status_label) + ')</p>'
                                            + '<p class="font-size-12 mb-0 text-muted"><i class="mdi mdi-clock-outline"></i> ' + escapeHtml(item.waktu) + '</p>'
                                            + '</div></div></a>';
                                    });
                                    listEl.innerHTML = html;
                                }

                                if (bellBtn) {
                                    bellBtn.addEventListener('click', function () {
                                        fetch(readUrl, {
                                            method: 'POST',
                                            headers: {
                                                'X-CSRF-TOKEN': csrfToken,
                                                'Accept': 'application/json'
                                            }
                                        }).then(function () {
                                            if (badgeEl) {
                                                badgeEl.textContent = '0';
                                                badgeEl.classList.add('d-none');
                                            }
                                        }).catch(function () {});
                                    });
                                }

                                setInterval(function () {
                                    fetch(fetchUrl, { headers: { 'Accept': 'application/json' } })
                                        .then(function (res) { return res.ok ? res.json() : null; })
                                        .then(function (data) {
                                            if (data) renderNotifications(data);
                                        })
                                        .catch(function () {});
                                }, 5000);
                            });
                        </script>

                        <div class="dropdown d-inline-block ml-2">
                            <button type="button" class="btn header-item waves-effect"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <img class="rounded-circle header-profile-user" src="{{ asset('admin_assets/images/users/avatar-2.jpg') }}"
                                    alt="Header Avatar">
                                <span class="d-none d-sm-inline-block ml-1">{{ Auth::user()->name ?? 'Admin' }}</span>
                                <i class="mdi mdi-chevron-down d-none d-sm-inline-block"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-right">
                                <a class="dropdown-item d-flex align-items-center justify-content-between"
                                    href="javascript:void(0)">
                                    <span>Inbox</span>
                                    <span>
                                        <span class="badge badge-pill badge-info">3</span>
                                    </span>
                                </a>
                                <a class="dropdown-item d-flex align-items-center justify-content-between"
                                    href="javascript:void(0)">
                                    <span>Profile</span>
                                    <span>
                                        <span class="badge badge-pill badge-warning">1</span>
                                    </span>
                                </a>
                                <a class="dropdown-item d-flex align-items-center justify-content-between"
                                    href="javascript:void(0)">
                                    Settings
                                </a>
                                <a class="dropdown-item d-flex align-items-center justify-content-between"
                                    href="javascript:void(0)">
                                    <span>Lock Account</span>
                                </a>
                                <form action="{{ route('logout') }}" method="POST" class="m-0">
                                    @csrf
                                    <button type="submit" class="dropdown-item d-flex align-items-center justify-content-between">
                                        <span>Log Out</span>
                                    </button>
                                </form>
                            </div>
                        </div>

                    </div>
                </div>
            </header>
