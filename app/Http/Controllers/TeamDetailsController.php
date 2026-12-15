<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TeamDetailsController extends Controller
{
    public function index(Request $request)
    {
        $members = [
            'kurniawan' => [
                'nama' => 'Kurniawan',
                'posisi' => 'Founder & Owner Kurnia Laundry',
                'foto' => 'landing/images/innerpage/team/team-single1.jpg',
                'ringkasan' => 'Berawal dari keinginan menghadirkan layanan cuci pakaian yang bersih, rapi, dan tepat waktu, saya mendirikan Kurnia Laundry dengan mengutamakan standar higienis serta kemudahan reservasi online bagi seluruh pelanggan.',
                'pengalaman' => 'Lebih dari 5 Tahun',
                'telepon' => '+62 812-3456-7890',
                'telepon_href' => 'tel:+6281234567890',
                'email' => 'kurnialaundry@gmail.com',
                'lokasi' => 'Indonesia',
                'komitmen_1' => 'Mengelola operasional laundry harian membutuhkan ketelitian tinggi mulai dari penyortiran bahan, pemilihan deterjen yang aman, hingga pengawasan kualitas sebelum pakaian dikemas dan diantar kembali kepada pelanggan.',
                'komitmen_2' => 'Bersama tim Kurnia Laundry, saya terus mengembangkan sistem pelayanan berbasis digital agar pelanggan dapat memesan layanan antar-jemput dan memantau status cucian secara transparan.',
                'poin' => [
                    'Menerapkan standar higienis 1 mesin untuk 1 pelanggan.',
                    'Pengawasan ketat pada setiap tahap pencucian dan setrika uap.',
                    'Pengembangan layanan reservasi online dan pelacakan status cucian.',
                    'Komitmen ketepatan waktu untuk layanan reguler maupun ekspres.',
                ],
                'keahlian_deskripsi' => 'Fokus utama kami adalah menjaga kualitas perawatan berbagai jenis kain sekaligus memastikan pelayanan pelanggan berjalan cepat dan ramah.',
                'keahlian' => [
                    ['nama' => 'Manajemen Operasional Laundry', 'persen' => 95],
                    ['nama' => 'Quality Control & Perawatan Kain', 'persen' => 90],
                    ['nama' => 'Layanan & Kepuasan Pelanggan', 'persen' => 95],
                ],
            ],
            'satria' => [
                'nama' => 'Satria',
                'posisi' => 'Manajer Operasional Kurnia Laundry',
                'foto' => 'landing/images/innerpage/team/team-img6.jpg',
                'ringkasan' => 'Bertanggung jawab penuh atas kelancaran jadwal penjemputan, proses pengerjaan di outlet, serta ketepatan waktu pengantaran agar setiap pesanan reguler maupun ekspres selesai sesuai target.',
                'pengalaman' => 'Lebih dari 4 Tahun',
                'telepon' => '+62 812-3456-7891',
                'telepon_href' => 'tel:+6281234567891',
                'email' => 'satria.laundry@gmail.com',
                'lokasi' => 'Indonesia',
                'komitmen_1' => 'Setiap reservasi yang masuk melalui website maupun walk-in langsung kami jadwalkan ke mesin dan kurir secara terstruktur agar tidak ada antrean yang tertunda.',
                'komitmen_2' => 'Koordinasi yang rapi antara tim penerima, pencuci, setrika, dan kurir antar-jemput menjadi kunci utama ketepatan waktu di Kurnia Laundry.',
                'poin' => [
                    'Penjadwalan rute penjemputan dan pengantaran kurir harian yang efisien.',
                    'Pemantauan antrean mesin cuci dan pengering untuk layanan ekspres 24 jam.',
                    'Verifikasi serah terima cucian menggunakan kode reservasi & QR Code.',
                    'Evaluasi rutin kapasitas harian untuk menjaga waktu selesai tetap konsisten.',
                ],
                'keahlian_deskripsi' => 'Mengutamakan efisiensi alur kerja outlet dan koordinasi kurir agar setiap pesanan tiba tepat waktu dalam kondisi terbaik.',
                'keahlian' => [
                    ['nama' => 'Penjadwalan & Logistik Kurir', 'persen' => 96],
                    ['nama' => 'Manajemen Antrean & Kapasitas Outlet', 'persen' => 93],
                    ['nama' => 'Ketepatan Waktu Layanan Ekspres', 'persen' => 95],
                ],
            ],
            'maurix' => [
                'nama' => 'Maurix',
                'posisi' => 'Quality Control Kurnia Laundry',
                'foto' => 'landing/images/innerpage/team/team-img7.jpg',
                'ringkasan' => 'Memastikan setiap pakaian, bed cover, sepatu, dan tas melalui tahap sortir bahan, penanganan noda khusus, setrika uap higienis, hingga pengemasan rapi sebelum diserahkan ke pelanggan.',
                'pengalaman' => 'Lebih dari 4 Tahun',
                'telepon' => '+62 812-3456-7892',
                'telepon_href' => 'tel:+6281234567892',
                'email' => 'maurix.laundry@gmail.com',
                'lokasi' => 'Indonesia',
                'komitmen_1' => 'Setiap jenis kain membutuhkan perlakuan berbeda—mulai dari pakaian putih, bahan halus seperti sutra dan linen, hingga bed cover tebal yang harus bebas tungau dan bau apek.',
                'komitmen_2' => 'Sebelum dikemas rapi dan diberikan label kode reservasi, seluruh hasil cucian dicek ulang kebersihan, keharuman, dan kerapian setrikanya.',
                'poin' => [
                    'Sortir ketat pakaian putih, berwarna, dan bahan sensitif sebelum pencucian.',
                    'Penanganan noda membandel dengan formula ramah serat kain.',
                    'Kontrol suhu setrika uap agar pakaian licin tanpa merusak tekstur.',
                    'Pemeriksaan kelengkapan jumlah item serta segel kemasan higienis.',
                ],
                'keahlian_deskripsi' => 'Berpengalaman dalam perawatan berbagai jenis tekstil dan standar kebersihan akhir untuk menjamin kepuasan pelanggan.',
                'keahlian' => [
                    ['nama' => 'Sortir Bahan & Penanganan Noda', 'persen' => 96],
                    ['nama' => 'Standar Setrika Uap & Packing Higienis', 'persen' => 94],
                    ['nama' => 'Inspeksi Kelengkapan & Aroma Cucian', 'persen' => 95],
                ],
            ],
        ];

        $activeKey = strtolower((string) $request->query('member', 'kurniawan'));
        if (!array_key_exists($activeKey, $members)) {
            $activeKey = 'kurniawan';
        }

        $member = $members[$activeKey];

        return view('landing.team-details', compact('members', 'activeKey', 'member'));
    }
}