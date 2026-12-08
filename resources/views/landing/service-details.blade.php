@extends('landing.layouts.app')

@section('content')
    <!--======  Start Page Hero Section  ======-->
    <section class="page-hero bg_cover p-r z-1" style="background-image: url('{{ asset('landing/images/innerpage/bg/page-bg.jpg') }}');">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="page-content text-center">
                        <h1>Detail Layanan Laundry</h1>
                        <ul>
                            <li><a href="{{ url('/') }}">Beranda</a></li>
                            <li>Detail Layanan</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section><!--======  End Page Hero Section  ======-->

    <!--======  Start Service Details Section  ======-->
    <section class="service-details-sec pt-120 pb-95">
        <div class="container">
            <!--=== Service Details Wrapper ===-->
            <div class="service-details-wrapper">
                <!--=== Service Main ===-->
                <div class="service-item-main mb-60">
                    <div class="service-thumbnail mb-30" data-aos="fade-up" data-aos-duration="800">
                        <img src="{{ asset('landing/images/innerpage/service/service-single1.jpg') }}" alt="Detail Layanan Kurnia Laundry">
                    </div>
                    <div class="service-content" data-aos="fade-up" data-aos-duration="800">
                        <h4 class="title">Perawatan Pakaian Menyeluruh dengan Sistem Reservasi Online yang Praktis</h4>
                        <p>
                            Layanan Kurnia Laundry dirancang untuk memberikan kemudahan maksimal bagi Anda yang memiliki aktivitas padat. Mulai dari pencucian harian, penyetrikaan uap, hingga perawatan khusus untuk bed cover dan pakaian berbahan sensitif, semuanya ditangani secara teliti oleh tenaga berpengalaman.
                        </p>
                        <p>
                            Kami menerapkan standar kebersihan tinggi dengan sistem 1 mesin untuk 1 pelanggan agar pakaian tidak tercampur dan tetap higienis. Menggunakan deterjen ramah lingkungan serta pewangi premium, pakaian Anda akan kembali bersih, lembut, rapi, dan harum tahan lama.
                        </p>
                        <div class="row">
                            <div class="col-lg-6">
                                <h3 class="mb-15">Keunggulan Layanan Kami</h3>
                                <ul class="check-list style-two mb-40">
                                    <li>Sistem reservasi online yang cepat tanpa perlu antre di outlet.</li>
                                    <li>Pencucian higienis dengan konsep 1 mesin khusus untuk 1 pelanggan.</li>
                                    <li>Deterjen berkualitas tinggi yang aman untuk serat kain dan kulit.</li>
                                    <li>Penyetrikaan uap (steam iron) agar pakaian rapi dan bebas kusut.</li>
                                    <li>Pilihan paket fleksibel: reguler, kilat 24 jam, kiloan, dan satuan.</li>
                                    <li>Layanan antar-jemput cucian tepat waktu sesuai jadwal reservasi.</li>
                                    <li>Pemantauan status pesanan secara transparan melalui website.</li>
                                </ul>
                            </div>
                            <div class="col-lg-6">
                                <div class="bizzen-image mb-40">
                                    <img src="{{ asset('landing/images/innerpage/service/service-single2.jpg') }}" alt="Proses Pencucian Kurnia Laundry">
                                </div>
                            </div>
                            <p>
                                Setiap pesanan yang masuk akan melalui tahap penyortiran warna dan jenis bahan terlebih dahulu untuk mencegah kelunturan maupun kerusakan kain. Setelah dicuci dan dikeringkan dengan suhu yang terkontrol, tim Quality Control kami memastikan setiap helai pakaian sudah bersih sempurna, terlipat atau tergantung rapi, dan dikemas dengan baik sebelum diantar kembali ke tangan Anda.
                            </p>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="bizzen-image mb-60">
                                        <img src="{{ asset('landing/images/innerpage/service/service-single3.jpg') }}" alt="Setrika Uap Rapi">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="bizzen-image mb-60">
                                        <img src="{{ asset('landing/images/innerpage/service/service-single4.jpg') }}" alt="Packing Higienis Kurnia Laundry">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!--=== Process Wrapper ===-->
                <div class="process-wrapper">
                    <div class="row">
                        <div class="col-xl-3 col-md-6 col-sm-12">
                            <!--=== Bizzen Process Item ===-->
                            <div class="bizzen-process-item style-three mb-40" data-aos="fade-up" data-aos-duration="800">
                                <div class="line"></div>
                                <div class="number">01</div>
                                <div class="content">
                                    <h4>Reservasi Online</h4>
                                    <p>Isi form reservasi, pilih paket layanan, dan tentukan jadwal Anda.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6 col-sm-12">
                            <!--=== Bizzen Process Item ===-->
                            <div class="bizzen-process-item style-three mb-40" data-aos="fade-up" data-aos-duration="1000">
                                <div class="line"></div>
                                <div class="number">02</div>
                                <div class="content">
                                    <h4>Jemput / Antar</h4>
                                    <p>Kurir kami menjemput cucian atau Anda dapat mengantarnya ke outlet.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6 col-sm-12">
                            <!--=== Bizzen Process Item ===-->
                            <div class="bizzen-process-item style-three mb-40" data-aos="fade-up" data-aos-duration="1200">
                                <div class="line"></div>
                                <div class="number">03</div>
                                <div class="content">
                                    <h4>Cuci &amp; Setrika</h4>
                                    <p>Pakaian diproses secara higienis, dikeringkan, dan disetrika uap rapi.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6 col-sm-12">
                            <!--=== Bizzen Process Item ===-->
                            <div class="bizzen-process-item style-three mb-40" data-aos="fade-up" data-aos-duration="1400">
                                <div class="line"></div>
                                <div class="number">04</div>
                                <div class="content">
                                    <h4>Siap Pakai</h4>
                                    <p>Pesanan dikemas rapi dan diantar kembali tepat waktu ke alamat Anda.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!--=== Intro Wrapper ===-->
                <div class="intro-wrapper mb-80" data-aos="fade-up" data-aos-duration="1600">
                    <h3 class="mb-20">Fitur Utama Layanan</h3>
                    <p class="mb-25">
                        Melalui integrasi sistem reservasi digital di Kurnia Laundry, Anda tidak perlu lagi menebak kapan cucian selesai. Setiap pesanan mendapatkan kode reservasi yang dapat digunakan pada menu Cek Status untuk mengetahui progres pengerjaan secara real-time, mulai dari antrean, proses cuci, setrika, hingga siap diambil atau diantar.
                    </p>
                    <p class="mb-25">
                        Kami juga menyediakan pilihan aroma pewangi serta catatan khusus bagi pelanggan yang memiliki kebutuhan perawatan tertentu, seperti pakaian bayi, bahan sutra, atau penanganan noda membandel.
                    </p>
                    <div class="bizzen-image-box">
                        <img src="{{ asset('landing/images/innerpage/service/intro-img1.jpg') }}" alt="Video Profil Kurnia Laundry">
                        <div class="play-button">
                            <a href="https://www.youtube.com/watch?v=H7jpB4WnAH8" class="video-popup">
                                <img src="{{ asset('landing/images/innerpage/service/play-btn.png') }}" alt="Putar Video">
                            </a>
                        </div>
                    </div>
                </div>

                <!--=== Faq Wrapper ===-->
                <div class="faq-wrapper">
                    <div class="row">
                        <div class="col-xl-6">
                            <div class="section-title">
                                <span class="sub-title" data-aos="fade-down" data-aos-duration="1000">FAQ</span>
                                <h2 class="text-anm">Pertanyaan yang Sering <br> Diajukan Pelanggan</h2>
                            </div>
                            <div class="bizzen-button mt-40 mb-5 mb-xl-0" data-aos="fade-up" data-aos-duration="1200">
                                <a href="{{ url('/faqs') }}" class="theme-btn style-one">LIHAT SEMUA <i class="far fa-arrow-right"></i></a>
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <!--====== Accordion  ======-->
                            <div class="accordion" id="accordionOne" data-aos="fade-up" data-aos-duration="1000">
                                <!--====== Accordion Item  ======-->
                                <div class="accordion-card style-two mb-25">
                                    <div class="accordion-header">
                                        <h6 class="accordion-title" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="true">
                                            Berapa lama estimasi pengerjaan laundry?
                                        </h6>
                                    </div>
                                    <div id="collapse1" class="accordion-collapse collapse show" data-bs-parent="#accordionOne">
                                        <div class="accordion-content">
                                            <p>Untuk paket reguler estimasi pengerjaan adalah 2–3 hari kerja. Jika Anda membutuhkan pakaian lebih cepat, tersedia layanan Laundry Ekspres yang selesai dalam 24 jam.</p>
                                        </div>
                                    </div>
                                </div>
                                <!--====== Accordion Item  ======-->
                                <div class="accordion-card style-two mb-25">
                                    <div class="accordion-header">
                                        <h6 class="accordion-title" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="false">
                                            Apakah pakaian saya dicampur dengan pelanggan lain?
                                        </h6>
                                    </div>
                                    <div id="collapse2" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                                        <div class="accordion-content">
                                            <p>Tidak. Kurnia Laundry menerapkan sistem 1 mesin untuk 1 pelanggan sehingga kebersihan tetap terjaga dan risiko pakaian tertukar dapat dihindari.</p>
                                        </div>
                                    </div>
                                </div>
                                <!--====== Accordion Item  ======-->
                                <div class="accordion-card style-two mb-25">
                                    <div class="accordion-header">
                                        <h6 class="accordion-title" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="false">
                                            Bagaimana cara mengecek status reservasi saya?
                                        </h6>
                                    </div>
                                    <div id="collapse3" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                                        <div class="accordion-content">
                                            <p>Anda cukup memasukkan kode reservasi atau nomor telepon pada halaman Cek Status di website kami untuk melihat progres cucian secara langsung.</p>
                                        </div>
                                    </div>
                                </div>
                                <!--====== Accordion Item  ======-->
                                <div class="accordion-card style-two mb-25">
                                    <div class="accordion-header">
                                        <h6 class="accordion-title" data-bs-toggle="collapse" data-bs-target="#collapse4" aria-expanded="false">
                                            Apakah tersedia layanan antar-jemput cucian?
                                        </h6>
                                    </div>
                                    <div id="collapse4" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                                        <div class="accordion-content">
                                            <p>Ya, kami menyediakan layanan antar-jemput langsung ke rumah, kos, maupun kantor Anda. Cukup pilih opsi antar-jemput saat melakukan reservasi online.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section><!--======  End Service Details Section  ======-->
@endsection