@extends('landing.layouts.app')

@section('content')
    <!--======  Start Page Hero Section  ======-->
    <section class="page-hero bg_cover p-r z-1" style="background-image: url('{{ asset('landing/images/innerpage/bg/page-bg.jpg') }}');">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="page-content text-center">
                        <h1>Pertanyaan &amp; Jawaban (FAQ)</h1>
                        <ul>
                            <li><a href="{{ route('home') }}">Beranda</a></li>
                            <li>FAQ</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section><!--======  End Page Hero Section  ======-->

    <!--======  Start Faq Section  ======-->
    <section class="bizzen-faq-sec pt-115 pb-95">
        <div class="container">
            <div class="row">
                <div class="col-xl-6">
                    <div class="bizzen-content-box mb-5 mb-xl-0">
                        <div class="section-title">
                            <span class="sub-title" data-aos="fade-down" data-aos-duration="1000">FAQ</span>
                            <h2 class="text-anm">Temukan Semua Jawaban <br> Seputar Kurnia Laundry</h2>
                        </div>
                        <p data-aos="fade-up" data-aos-duration="1200">
                            Masih bingung soal cara reservasi online, estimasi pengerjaan, atau layanan antar-jemput? Berikut adalah rangkuman pertanyaan yang paling sering diajukan oleh pelanggan Kurnia Laundry.
                        </p>
                    </div>
                </div>
                <div class="col-xl-6">
                    <!--====== Accordion  ======-->
                    <div class="accordion" id="accordionOne" data-aos="fade-up" data-aos-duration="1200">
                        <!--====== Accordion Item  ======-->
                        <div class="accordion-card style-two mb-25">
                            <div class="accordion-header">
                                <h6 class="accordion-title" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="true">
                                    Apa yang membedakan Kurnia Laundry dengan laundry lainnya?
                                </h6>
                            </div>
                            <div id="collapse1" class="accordion-collapse collapse show" data-bs-parent="#accordionOne">
                                <div class="accordion-content">
                                    <p>Kurnia Laundry menerapkan sistem higienis 1 mesin untuk 1 pelanggan sehingga pakaian tidak pernah tercampur. Selain itu, Anda dapat melakukan reservasi online, memilih layanan antar-jemput, dan memantau status cucian secara langsung melalui website.</p>
                                </div>
                            </div>
                        </div>

                        <!--====== Accordion Item  ======-->
                        <div class="accordion-card style-two mb-25">
                            <div class="accordion-header">
                                <h6 class="accordion-title" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="false">
                                    Berapa lama estimasi pengerjaan cucian?
                                </h6>
                            </div>
                            <div id="collapse2" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                                <div class="accordion-content">
                                    <p>Untuk layanan reguler (Cuci Komplit maupun Cuci Kering Lipat), estimasi pengerjaan adalah 2–3 hari kerja. Jika Anda membutuhkan pakaian lebih cepat, tersedia layanan Laundry Ekspres yang selesai dalam 24 jam.</p>
                                </div>
                            </div>
                        </div>

                        <!--====== Accordion Item  ======-->
                        <div class="accordion-card style-two mb-25">
                            <div class="accordion-header">
                                <h6 class="accordion-title" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="false">
                                    Bagaimana cara melakukan reservasi dan antar-jemput?
                                </h6>
                            </div>
                            <div id="collapse3" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                                <div class="accordion-content">
                                    <p>Anda cukup mengisi formulir reservasi di halaman Beranda, memilih paket layanan, lalu menentukan jadwal penjemputan. Kurir kami akan menjemput cucian langsung ke rumah, kos, atau kantor Anda sesuai jadwal yang dipilih.</p>
                                </div>
                            </div>
                        </div>

                        <!--====== Accordion Item  ======-->
                        <div class="accordion-card style-two mb-25">
                            <div class="accordion-header">
                                <h6 class="accordion-title" data-bs-toggle="collapse" data-bs-target="#collapse4" aria-expanded="false">
                                    Bagaimana cara mengecek status pesanan laundry saya?
                                </h6>
                            </div>
                            <div id="collapse4" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                                <div class="accordion-content">
                                    <p>Setelah reservasi dikonfirmasi, Anda akan mendapatkan kode pesanan. Masukkan kode tersebut pada menu Cek Status di website kami untuk melihat progres cucian mulai dari antrean, proses cuci, setrika, hingga siap diantar.</p>
                                </div>
                            </div>
                        </div>

                        <!--====== Accordion Item  ======-->
                        <div class="accordion-card style-two mb-25">
                            <div class="accordion-header">
                                <h6 class="accordion-title" data-bs-toggle="collapse" data-bs-target="#collapse5" aria-expanded="false">
                                    Apakah Kurnia Laundry menerima cuci bed cover, jas, atau bahan sensitif?
                                </h6>
                            </div>
                            <div id="collapse5" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                                <div class="accordion-content">
                                    <p>Ya, kami menyediakan layanan cuci satuan khusus untuk bed cover, selimut, jas, kebaya, hingga pakaian berbahan halus. Setiap bahan akan disortir dan ditangani dengan deterjen serta suhu pengeringan yang sesuai.</p>
                                </div>
                            </div>
                        </div>

                        <!--====== Accordion Item  ======-->
                        <div class="accordion-card style-two mb-25">
                            <div class="accordion-header">
                                <h6 class="accordion-title" data-bs-toggle="collapse" data-bs-target="#collapse6" aria-expanded="false">
                                    Bagaimana sistem pembayaran yang tersedia?
                                </h6>
                            </div>
                            <div id="collapse6" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                                <div class="accordion-content">
                                    <p>Pembayaran dapat dilakukan secara tunai (COD) saat cucian diantar/diambil maupun melalui transfer bank dan QRIS. Untuk pelanggan rutin, tersedia juga paket langganan bulanan yang lebih hemat.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection