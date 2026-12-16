<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\Pengaturan;
use App\Models\Reservasi;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function login(): View
    {
        return view('login');
    }

    /**
     * Proses autentikasi login admin/staf menggunakan username atau email.
     */
    public function loginSubmit(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $loginField = filter_var($validated['username'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        if (Auth::attempt([$loginField => $validated['username'], 'password' => $validated['password']])) {
            $request->session()->regenerate();

            return redirect()->intended(route('admin.dashboard'));
        }

        return back()
            ->withErrors(['username' => 'Username atau password tidak sesuai.'])
            ->onlyInput('username');
    }

    public function register(): View
    {
        return view('register');
    }

    /**
     * Proses registrasi akun baru dan langsung login.
     */
    public function registerSubmit(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:5', 'confirmed'],
        ], [
            'first_name.required' => 'Nama depan wajib diisi.',
            'last_name.required' => 'Nama belakang wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 5 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $baseUsername = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', strstr($validated['email'], '@', true) ?: $validated['first_name']));
        $username = $baseUsername !== '' ? $baseUsername : 'user';
        $counter = 1;
        while (User::where('username', $username)->exists()) {
            $username = ($baseUsername !== '' ? $baseUsername : 'user') . $counter++;
        }

        $user = User::create([
            'name' => trim($validated['first_name'] . ' ' . $validated['last_name']),
            'username' => $username,
            'email' => $validated['email'],
            'role' => 'admin',
            'password' => $validated['password'],
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('admin.dashboard');
    }

    /**
     * Proses logout dari panel admin.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda berhasil keluar.');
    }

    /**
     * Halaman utama Dashboard Admin.
     */
    public function dashboard(): View
    {
        $totalReservasi = Reservasi::count();
        $reservasiHariIni = Reservasi::whereDate('created_at', today())->count();
        $reservasiKemarin = Reservasi::whereDate('created_at', today()->subDay())->count();
        $cucianDiproses = Reservasi::whereIn('status_cucian', ['dijemput', 'dicuci'])->count();
        $siapDiantarDiambil = Reservasi::where('status_cucian', 'selesai')->count();
        $selesaiTotal = Reservasi::whereIn('status_cucian', ['selesai', 'diantar_diambil'])->count();

        $pendapatanBulanIni = (int) Reservasi::where('status_pembayaran', 'lunas')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('total_biaya');
        $totalTagihanBulanIni = (int) Reservasi::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('total_biaya');
        $bulanLalu = now()->subMonth();
        $pendapatanBulanLalu = (int) Reservasi::where('status_pembayaran', 'lunas')
            ->whereMonth('created_at', $bulanLalu->month)
            ->whereYear('created_at', $bulanLalu->year)
            ->sum('total_biaya');

        $persenHariIni = $totalReservasi > 0 ? (int) round(($reservasiHariIni / $totalReservasi) * 100) : 0;
        $naikHariIni = $reservasiHariIni >= $reservasiKemarin;

        $persenDiproses = $totalReservasi > 0 ? (int) round(($cucianDiproses / $totalReservasi) * 100) : 0;
        $persenSiap = $totalReservasi > 0 ? (int) round(($siapDiantarDiambil / $totalReservasi) * 100) : 0;
        $persenLunasBulanIni = $totalTagihanBulanIni > 0 ? (int) round(($pendapatanBulanIni / $totalTagihanBulanIni) * 100) : 0;
        $persenSelesaiTotal = $totalReservasi > 0 ? (int) round(($selesaiTotal / $totalReservasi) * 100) : 0;

        if ($pendapatanBulanLalu > 0) {
            $selisih = (($pendapatanBulanIni - $pendapatanBulanLalu) / $pendapatanBulanLalu) * 100;
            $pertumbuhanPendapatan = ($selisih >= 0 ? '+' : '') . number_format($selisih, 1, ',', '.') . '%';
            $pertumbuhanPositif = $selisih >= 0;
        } elseif ($pendapatanBulanIni > 0) {
            $pertumbuhanPendapatan = '100% Lunas';
            $pertumbuhanPositif = true;
        } else {
            $pertumbuhanPendapatan = '0%';
            $pertumbuhanPositif = true;
        }

        $reservasiTerbaru = Reservasi::with('layanan')
            ->latest()
            ->take(5)
            ->get();

        $chartReservasi = [];
        $chartPendapatan = [];
        for ($i = 5; $i >= 0; $i--) {
            $bulan = now()->subMonths($i);
            $labelBulan = $bulan->translatedFormat('M Y');

            $totalBulan = Reservasi::whereMonth('created_at', $bulan->month)
                ->whereYear('created_at', $bulan->year)
                ->count();
            $lunasBulan = Reservasi::where('status_pembayaran', 'lunas')
                ->whereMonth('created_at', $bulan->month)
                ->whereYear('created_at', $bulan->year)
                ->count();

            $pendapatanLunas = (int) Reservasi::where('status_pembayaran', 'lunas')
                ->whereMonth('created_at', $bulan->month)
                ->whereYear('created_at', $bulan->year)
                ->sum('total_biaya');
            $belumBayar = (int) Reservasi::where('status_pembayaran', 'belum_bayar')
                ->whereMonth('created_at', $bulan->month)
                ->whereYear('created_at', $bulan->year)
                ->sum('total_biaya');

            $chartReservasi[] = [
                'y' => $labelBulan,
                'a' => $totalBulan,
                'b' => $lunasBulan,
            ];
            $chartPendapatan[] = [
                'y' => $labelBulan,
                'a' => $pendapatanLunas,
                'b' => $belumBayar,
            ];
        }

        $sparklineData = [];
        for ($i = 6; $i >= 0; $i--) {
            $hari = now()->subDays($i);
            $sparklineData[] = Reservasi::whereDate('created_at', $hari->toDateString())->count();
        }

        return view('admin.dashboard', compact(
            'totalReservasi',
            'reservasiHariIni',
            'naikHariIni',
            'persenHariIni',
            'cucianDiproses',
            'persenDiproses',
            'siapDiantarDiambil',
            'persenSiap',
            'pendapatanBulanIni',
            'persenLunasBulanIni',
            'persenSelesaiTotal',
            'pertumbuhanPendapatan',
            'pertumbuhanPositif',
            'reservasiTerbaru',
            'chartReservasi',
            'chartPendapatan',
            'sparklineData'
        ));
    }

    /**
     * Halaman daftar & manajemen reservasi laundry.
     */
    public function reservasiIndex(Request $request): View
    {
        $statusFilter = $request->query('status');
        $rawSearch = trim((string) $request->query('q', ''));
        $search = $rawSearch !== '' ? Reservasi::extractKodeFromScan($rawSearch) : '';
        $allowedStatuses = [
            'menunggu_konfirmasi',
            'dijemput',
            'dicuci',
            'selesai',
            'diantar_diambil',
        ];

        $query = Reservasi::with('layanan')->latest();

        if ($statusFilter && in_array($statusFilter, $allowedStatuses, true)) {
            $query->where('status_cucian', $statusFilter);
        } else {
            $statusFilter = null;
        }

        if ($search !== '') {
            $query->where(function ($subQuery) use ($search) {
                $subQuery->where('kode_reservasi', 'like', '%' . $search . '%')
                    ->orWhere('kode_pengambilan', 'like', '%' . $search . '%')
                    ->orWhere('nama_pelanggan', 'like', '%' . $search . '%')
                    ->orWhere('no_wa', 'like', '%' . $search . '%');
            });
        }

        $reservasis = $query->get();
        $layanans = Layanan::where('status', 'aktif')
            ->orderBy('nama_layanan')
            ->get();

        return view('admin.reservasi', compact('reservasis', 'layanans', 'statusFilter', 'search'));
    }

    /**
     * Simpan reservasi baru (walk-in / input manual admin).
     */
    public function reservasiStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_pelanggan' => ['required', 'string', 'max:255'],
            'no_wa' => ['required', 'string', 'max:25'],
            'alamat' => ['required', 'string'],
            'layanan_id' => ['required', 'exists:layanans,id'],
            'jenis_pengantaran' => ['required', 'in:pickup_delivery,drop_off'],
            'tanggal_jemput' => ['required', 'date'],
            'jam_jemput' => ['required', 'string', 'max:50'],
            'berat_aktual' => ['nullable', 'numeric', 'min:0'],
            'status_pembayaran' => ['required', 'in:belum_bayar,lunas'],
            'metode_pembayaran' => ['nullable', 'required_if:status_pembayaran,lunas', 'string', 'max:50'],
            'status_cucian' => ['required', 'in:menunggu_konfirmasi,dijemput,dicuci,selesai,diantar_diambil'],
            'catatan' => ['nullable', 'string'],
        ], [
            'metode_pembayaran.required_if' => 'Metode pembayaran wajib dipilih jika status pembayaran Lunas.',
        ]);

        $layanan = Layanan::findOrFail($validated['layanan_id']);
        $berat = isset($validated['berat_aktual']) && $validated['berat_aktual'] !== ''
            ? (float) $validated['berat_aktual']
            : null;
        $totalBiaya = $berat !== null ? (int) round($berat * $layanan->harga) : 0;

        $validated['kode_reservasi'] = Reservasi::generateKodeReservasi();
        $validated['kode_pengambilan'] = Reservasi::generateKodePengambilan();
        $validated['berat_aktual'] = $berat;
        $validated['total_biaya'] = $totalBiaya;

        if ($validated['status_cucian'] === 'diantar_diambil') {
            $validated['waktu_diambil'] = now();
        }

        if ($validated['status_pembayaran'] === 'belum_bayar') {
            $validated['metode_pembayaran'] = null;
        }

        Reservasi::create($validated);

        return redirect()
            ->route('admin.reservasi.index')
            ->with('success', 'Reservasi baru (' . $validated['kode_reservasi'] . ') berhasil ditambahkan.');
    }

    /**
     * Update timbangan aktual, total biaya otomatis, status cucian, dan pembayaran.
     */
    public function reservasiUpdate(Request $request, Reservasi $reservasi): RedirectResponse
    {
        $validated = $request->validate([
            'berat_aktual' => ['nullable', 'numeric', 'min:0'],
            'status_cucian' => ['required', 'in:menunggu_konfirmasi,dijemput,dicuci,selesai,diantar_diambil'],
            'status_pembayaran' => ['required', 'in:belum_bayar,lunas'],
            'metode_pembayaran' => ['nullable', 'required_if:status_pembayaran,lunas', 'string', 'max:50'],
            'catatan' => ['nullable', 'string'],
        ], [
            'metode_pembayaran.required_if' => 'Metode pembayaran wajib dipilih jika status pembayaran Lunas.',
        ]);

        $reservasi->load('layanan');
        $berat = isset($validated['berat_aktual']) && $validated['berat_aktual'] !== ''
            ? (float) $validated['berat_aktual']
            : null;
        $hargaSatuan = $reservasi->layanan ? $reservasi->layanan->harga : 0;
        $totalBiaya = $berat !== null ? (int) round($berat * $hargaSatuan) : 0;

        $waktuDiambil = $reservasi->waktu_diambil;
        if ($validated['status_cucian'] === 'diantar_diambil' && !$waktuDiambil) {
            $waktuDiambil = now();
        } elseif ($validated['status_cucian'] !== 'diantar_diambil') {
            $waktuDiambil = null;
        }

        $reservasi->update([
            'berat_aktual' => $berat,
            'total_biaya' => $totalBiaya,
            'status_cucian' => $validated['status_cucian'],
            'waktu_diambil' => $waktuDiambil,
            'status_pembayaran' => $validated['status_pembayaran'],
            'metode_pembayaran' => $validated['status_pembayaran'] === 'lunas' ? $validated['metode_pembayaran'] : null,
            'catatan' => $validated['catatan'] ?? null,
        ]);

        return redirect()
            ->route('admin.reservasi.index')
            ->with('success', 'Data reservasi ' . $reservasi->kode_reservasi . ' berhasil diperbarui.');
    }

    /**
     * Hapus data reservasi.
     */
    public function reservasiDestroy(Reservasi $reservasi): RedirectResponse
    {
        $kode = $reservasi->kode_reservasi;
        $reservasi->delete();

        return redirect()
            ->route('admin.reservasi.index')
            ->with('success', 'Reservasi ' . $kode . ' berhasil dihapus.');
    }

    /**
     * Halaman manajemen layanan & paket laundry.
     */
    public function layananIndex(): View
    {
        $layanans = Layanan::latest()->get();

        return view('admin.layanan', compact('layanans'));
    }

    /**
     * Tambah paket layanan baru.
     */
    public function layananStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_layanan' => ['required', 'string', 'max:255'],
            'satuan' => ['required', 'in:Kg,Pcs'],
            'harga' => ['required', 'integer', 'min:0'],
            'estimasi_hari' => ['required', 'integer', 'min:1'],
            'status' => ['required', 'in:aktif,nonaktif'],
        ]);

        Layanan::create($validated);

        return redirect()
            ->route('admin.layanan.index')
            ->with('success', 'Layanan "' . $validated['nama_layanan'] . '" berhasil ditambahkan.');
    }

    /**
     * Perbarui data paket layanan.
     */
    public function layananUpdate(Request $request, Layanan $layanan): RedirectResponse
    {
        $validated = $request->validate([
            'nama_layanan' => ['required', 'string', 'max:255'],
            'satuan' => ['required', 'in:Kg,Pcs'],
            'harga' => ['required', 'integer', 'min:0'],
            'estimasi_hari' => ['required', 'integer', 'min:1'],
            'status' => ['required', 'in:aktif,nonaktif'],
        ]);

        $layanan->update($validated);

        return redirect()
            ->route('admin.layanan.index')
            ->with('success', 'Layanan "' . $layanan->nama_layanan . '" berhasil diperbarui.');
    }

    /**
     * Hapus paket layanan jika belum digunakan di reservasi.
     */
    public function layananDestroy(Layanan $layanan): RedirectResponse
    {
        if ($layanan->reservasis()->exists()) {
            return redirect()
                ->route('admin.layanan.index')
                ->with('error', 'Layanan "' . $layanan->nama_layanan . '" tidak dapat dihapus karena masih digunakan pada data reservasi. Ubah status menjadi Nonaktif jika tidak ingin ditawarkan lagi.');
        }

        $nama = $layanan->nama_layanan;
        $layanan->delete();

        return redirect()
            ->route('admin.layanan.index')
            ->with('success', 'Layanan "' . $nama . '" berhasil dihapus.');
    }

    /**
     * Halaman kalender jadwal penjemputan dan pengerjaan laundry.
     */
    public function kalenderIndex(): View
    {
        $reservasis = Reservasi::with('layanan')
            ->orderBy('tanggal_jemput')
            ->get();

        $events = $reservasis->map(function (Reservasi $item) {
            $className = match ($item->status_cucian) {
                'menunggu_konfirmasi' => 'bg-warning',
                'dijemput' => 'bg-info',
                'dicuci' => 'bg-primary',
                'selesai' => 'bg-success',
                'diantar_diambil' => 'bg-secondary',
                default => 'bg-dark',
            };

            return [
                'id' => $item->id,
                'title' => $item->kode_reservasi . ' - ' . $item->nama_pelanggan . ' (' . $item->jam_jemput . ')',
                'start' => $item->tanggal_jemput?->format('Y-m-d'),
                'className' => $className,
                'kode' => $item->kode_reservasi,
                'pelanggan' => $item->nama_pelanggan,
                'no_wa' => $item->no_wa,
                'alamat' => $item->alamat,
                'layanan' => $item->layanan->nama_layanan ?? '-',
                'jenis' => $item->jenis_pengantaran === 'pickup_delivery' ? 'Antar Jemput' : 'Drop Off',
                'tanggal' => $item->tanggal_jemput?->format('d/m/Y') ?? '-',
                'jam' => $item->jam_jemput,
                'status' => $item->label_status_cucian,
                'pembayaran' => $item->status_pembayaran === 'lunas' ? 'Lunas' : 'Belum Bayar',
                'total' => 'Rp ' . number_format($item->total_biaya, 0, ',', '.'),
                'wa_url' => $item->whatsapp_url,
            ];
        })->values();

        return view('admin.kalender', compact('events'));
    }

    /**
     * Halaman laporan transaksi lunas berdasarkan rentang tanggal.
     */
    public function laporanIndex(Request $request): View
    {
        $tanggalAwal = $request->query('tanggal_awal', now()->startOfMonth()->format('Y-m-d'));
        $tanggalAkhir = $request->query('tanggal_akhir', now()->format('Y-m-d'));

        if ($tanggalAwal > $tanggalAkhir) {
            [$tanggalAwal, $tanggalAkhir] = [$tanggalAkhir, $tanggalAwal];
        }

        $transaksis = Reservasi::with('layanan')
            ->where('status_pembayaran', 'lunas')
            ->whereDate('tanggal_jemput', '>=', $tanggalAwal)
            ->whereDate('tanggal_jemput', '<=', $tanggalAkhir)
            ->orderBy('tanggal_jemput', 'desc')
            ->latest()
            ->get();

        $totalTransaksi = $transaksis->count();
        $totalBerat = $transaksis->sum('berat_aktual');
        $totalPendapatan = $transaksis->sum('total_biaya');

        return view('admin.laporan', compact(
            'transaksis',
            'tanggalAwal',
            'tanggalAkhir',
            'totalTransaksi',
            'totalBerat',
            'totalPendapatan'
        ));
    }

    /**
     * Endpoint JSON untuk polling notifikasi reservasi terbaru (dari landing maupun admin).
     */
    public function notifications(): JsonResponse
    {
        return response()->json(static::buildNotificationsPayload());
    }

    /**
     * Tandai notifikasi reservasi terbaru sebagai sudah dilihat di session.
     */
    public function notificationsRead(): JsonResponse
    {
        $latestId = (int) (Reservasi::max('id') ?? 0);
        session(['notif_last_seen_id' => $latestId]);

        return response()->json([
            'status' => 'ok',
            'last_seen_id' => $latestId,
        ]);
    }

    /**
     * Ganti bahasa tampilan header admin dan simpan ke session.
     */
    public function switchLanguage(string $locale): RedirectResponse
    {
        $allowed = ['id', 'en', 'es', 'de', 'it', 'ru'];
        if (in_array($locale, $allowed, true)) {
            session(['admin_locale' => $locale]);
            app()->setLocale($locale);
        }

        return back();
    }

    /**
     * Bangun data notifikasi terbaru dan jumlah belum dibaca untuk header admin.
     */
    public static function buildNotificationsPayload(): array
    {
        $lastSeenId = session('notif_last_seen_id');

        if ($lastSeenId !== null) {
            $unreadCount = Reservasi::where('id', '>', (int) $lastSeenId)->count();
        } else {
            $unreadCount = Reservasi::where('status_cucian', 'menunggu_konfirmasi')->count();
        }

        $items = Reservasi::with('layanan')
            ->latest('id')
            ->take(8)
            ->get()
            ->map(function (Reservasi $item) use ($lastSeenId) {
                $isNew = $lastSeenId !== null
                    ? $item->id > (int) $lastSeenId
                    : $item->status_cucian === 'menunggu_konfirmasi';

                $iconBg = $item->status_pembayaran === 'lunas'
                    ? 'bg-success'
                    : ($item->status_cucian === 'menunggu_konfirmasi' ? 'bg-warning' : 'bg-primary');

                return [
                    'id' => $item->id,
                    'kode_reservasi' => $item->kode_reservasi,
                    'nama_pelanggan' => $item->nama_pelanggan,
                    'layanan' => $item->layanan->nama_layanan ?? '-',
                    'jenis' => $item->jenis_pengantaran === 'pickup_delivery' ? 'Antar Jemput' : 'Walk-in / Drop Off',
                    'status_label' => $item->label_status_cucian,
                    'icon_bg' => $iconBg,
                    'is_new' => $isNew,
                    'waktu' => $item->created_at ? $item->created_at->diffForHumans() : '-',
                    'url' => route('admin.reservasi.index'),
                ];
            })
            ->values()
            ->all();

        return [
            'unread_count' => $unreadCount,
            'items' => $items,
        ];
    }

    /**
     * Halaman Inbox: Pesanan menunggu konfirmasi dan catatan pelanggan.
     */
    public function inbox(): View
    {
        $pesans = Reservasi::with('layanan')
            ->where(function ($query) {
                $query->where('status_cucian', 'menunggu_konfirmasi')
                    ->orWhereNotNull('catatan');
            })
            ->latest()
            ->get();

        return view('admin.inbox', compact('pesans'));
    }

    /**
     * Halaman Profil Akun Admin yang sedang login.
     */
    public function profile(): View
    {
        $user = Auth::user();

        return view('admin.profile', compact('user'));
    }

    /**
     * Simpan pembaruan data profil admin.
     */
    public function profileUpdate(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:100', Rule::unique('users', 'username')->ignore($user->id)],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'no_hp' => ['nullable', 'string', 'max:25'],
        ]);

        $user->update($validated);

        return redirect()
            ->route('admin.profile')
            ->with('success', 'Profil akun berhasil diperbarui.');
    }

    /**
     * Halaman Pengaturan Outlet & Keamanan Password.
     */
    public function settings(): View
    {
        $pengaturan = [
            'nama_outlet' => Pengaturan::getNilai('nama_outlet', 'Kurnia Laundry'),
            'no_wa_admin' => Pengaturan::getNilai('no_wa_admin', '6281234567890'),
            'jam_operasional' => Pengaturan::getNilai('jam_operasional', 'Senin - Minggu: 07:00 - 21:00 WIB'),
            'alamat_outlet' => Pengaturan::getNilai('alamat_outlet', ''),
        ];

        return view('admin.settings', compact('pengaturan'));
    }

    /**
     * Simpan pengaturan outlet.
     */
    public function settingsUpdate(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_outlet' => ['required', 'string', 'max:150'],
            'no_wa_admin' => ['required', 'string', 'max:25'],
            'jam_operasional' => ['required', 'string', 'max:150'],
            'alamat_outlet' => ['nullable', 'string', 'max:500'],
        ]);

        foreach ($validated as $kunci => $nilai) {
            Pengaturan::setNilai($kunci, $nilai);
        }

        return redirect()
            ->route('admin.settings')
            ->with('success', 'Pengaturan outlet berhasil disimpan.');
    }

    /**
     * Perbarui password akun admin yang sedang login.
     */
    public function passwordUpdate(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:5', 'confirmed'],
        ], [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal 5 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        $user = Auth::user();
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password saat ini tidak sesuai.']);
        }

        $user->update(['password' => $request->password]);

        return redirect()
            ->route('admin.settings')
            ->with('success', 'Password akun berhasil diubah.');
    }
}
