@extends('landing.layouts.app')

@section('content')
    <!--======  Start Page Hero Section  ======-->
    <section class="page-hero bg_cover p-r z-1" style="background-image: url('{{ asset('landing/images/innerpage/bg/page-bg.jpg') }}');">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="page-content text-center">
                        <h1>Detail Profil Tim</h1>
                        <ul>
                            <li><a href="{{ url('/') }}">Beranda</a></li>
                            <li>Detail Tim</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section><!--======  End Page Hero Section  ======-->

    <!--======  Start Team Details Section  ======-->
    <style>
        .bizzen-team-details-sec .member-info-list .bizzen-member-info-box {
            height: 100%;
            padding: 18px 20px;
        }
        @media screen and (max-width: 1199.98px) {
            .bizzen-team-details-sec .member-info-list .bizzen-member-info-box {
                height: auto;
                margin-bottom: 20px;
            }
        }
        .bizzen-team-details-sec .member-info-list .bizzen-member-info-box .icon {
            margin-right: 15px;
        }
        .bizzen-team-details-sec .member-info-list .bizzen-member-info-box .content {
            min-width: 0;
            flex: 1;
        }
        .bizzen-team-details-sec .member-info-list .bizzen-member-info-box .content span {
            display: block;
            margin-bottom: 4px;
        }
        .bizzen-team-details-sec .member-info-list .bizzen-member-info-box .content h4 {
            font-size: 16px;
            line-height: 1.4;
            margin-bottom: 0;
            overflow-wrap: anywhere;
            word-break: break-word;
        }
        .bizzen-team-details-sec .team-switcher-btn {
            min-width: 140px;
            justify-content: center;
        }
        @media screen and (max-width: 575.98px) {
            .bizzen-team-details-sec .team-switcher-btn {
                min-width: 0;
                flex: 1 1 auto;
                padding-left: 16px;
                padding-right: 16px;
            }
        }
    </style>
    <section class="bizzen-team-details-sec pt-120 pb-100">
        <div class="container">
            <!--=== Team Member Switcher ===-->
            <div class="d-flex flex-wrap justify-content-center gap-3 mb-5">
                @foreach ($members as $slug => $item)
                    <a href="{{ route('team.details', ['member' => $slug]) }}"
                        class="theme-btn {{ $activeKey === $slug ? 'style-one' : 'style-two' }} team-switcher-btn">
                        {{ $item['nama'] }}
                    </a>
                @endforeach
            </div>

            <!--=== Team Details Wrapper ===-->
            <div class="team-details-wrapper">
                <div class="row justify-content-center">
                    <div class="col-xl-5 col-lg-8">
                        <!--=== Member Image ===-->
                        <div class="member-image sticky-widget mb-40">
                            <img src="{{ asset($member['foto']) }}" alt="{{ $member['nama'] }} - {{ $member['posisi'] }}">
                        </div>
                    </div>
                    <div class="col-xl-7 col-lg-8">
                        <!--=== Member Info ===-->
                        <div class="member-info">
                            <h4 class="title" data-aos="fade-up" data-aos-duration="1000">Halo, Saya {{ $member['nama'] }}</h4>
                            <span class="position" data-aos="fade-up" data-aos-duration="1200">{{ $member['posisi'] }}</span>
                            <p>
                                {{ $member['ringkasan'] }}
                            </p>
                            <div class="member-info-list">
                                <div class="row g-xl-0">
                                    <div class="col-md-6">
                                        <!--=== Member Info Box ===-->
                                        <div class="bizzen-member-info-box" data-aos="fade-up" data-aos-duration="1000">
                                            <div class="icon">
                                                <i class="far fa-user"></i>
                                            </div>
                                            <div class="content">
                                                <span>Pengalaman</span>
                                                <h4>{{ $member['pengalaman'] }}</h4>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <!--=== Member Info Box ===-->
                                        <div class="bizzen-member-info-box" data-aos="fade-up" data-aos-duration="1200">
                                            <div class="icon">
                                                <i class="far fa-phone"></i>
                                            </div>
                                            <div class="content">
                                                <span>Nomor Telepon</span>
                                                <h4><a href="{{ $member['telepon_href'] }}">{{ $member['telepon'] }}</a></h4>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <!--=== Member Info Box ===-->
                                        <div class="bizzen-member-info-box" data-aos="fade-up" data-aos-duration="1400">
                                            <div class="icon">
                                                <i class="far fa-envelope"></i>
                                            </div>
                                            <div class="content">
                                                <span>Alamat Email</span>
                                                <h4><a href="mailto:{{ $member['email'] }}">{{ $member['email'] }}</a></h4>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <!--=== Member Info Box ===-->
                                        <div class="bizzen-member-info-box" data-aos="fade-up" data-aos-duration="1400">
                                            <div class="icon">
                                                <i class="far fa-map-marker-alt"></i>
                                            </div>
                                            <div class="content">
                                                <span>Lokasi</span>
                                                <h4>{{ $member['lokasi'] }}</h4>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--=== Social Box ===-->
                            <div class="social-box" data-aos="fade-up" data-aos-duration="1400">
                                <a href="#"><i class="fab fa-facebook-f"></i></a>
                                <a href="#"><i class="fab fa-instagram"></i></a>
                                <a href="#"><i class="fab fa-whatsapp"></i></a>
                            </div>
                            <!--=== Bizzen Content Box ===-->
                            <div class="bizzen-content-box" data-aos="fade-up" data-aos-duration="1600">
                                <h3>Pengalaman &amp; Komitmen</h3>
                                <p>
                                    {{ $member['komitmen_1'] }}
                                </p>
                                <p>
                                    {{ $member['komitmen_2'] }}
                                </p>
                                <ul class="check-list style-one mb-40">
                                    @foreach ($member['poin'] as $poin)
                                        <li><i class="far fa-check"></i>{{ $poin }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            <!--=== Bizzen Content Box ===-->
                            <div class="bizzen-content-box" data-aos="fade-up" data-aos-duration="1800">
                                <h3>Keahlian Utama</h3>
                                <p>
                                    {{ $member['keahlian_deskripsi'] }}
                                </p>
                                <div class="bizzen-skill-list">
                                    @foreach ($member['keahlian'] as $skill)
                                        <div class="bizzen-skill-item mb-20">
                                            <div class="progress-title">
                                                <h6>{{ $skill['nama'] }} <span>{{ $skill['persen'] }}%</span></h6>
                                            </div>
                                            <div class="progress">
                                                <div class="progress-bar" style="width: {{ $skill['persen'] }}%;"></div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section><!--======  End Team Details Section  ======-->

    <!--======  Start Team Contact Section  ======-->
    <section class="bizzen-team-contact gray-color pt-120 pb-120">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-7">
                    <!-- Section Title -->
                    <div class="section-title text-center mb-60">
                        <span class="sub-title" data-aos="fade-down" data-aos-duration="1000">Hubungi Kami Sekarang</span>
                        <h2 class="text-anm">Ada pertanyaan seputar layanan laundry?</h2>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <!-- Contact Form -->
                    <form class="contact-form" autocomplete="off" data-aos="fade-up" data-aos-duration="1200">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="text" class="form_control" placeholder="Nama Lengkap" name="name" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="email" class="form_control" placeholder="Alamat Email" name="email" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="text" class="form_control" placeholder="Subjek Pesan" name="subject" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="text" class="form_control" placeholder="Nomor WhatsApp / Telepon" name="phone" required>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <textarea class="form_control" name="message" placeholder="Tulis pesan atau pertanyaan Anda..." rows="9"></textarea>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="form-group text-center">
                                    <button class="theme-btn style-one">KIRIM PESAN <i class="far fa-arrow-right"></i></button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section><!--======  End Team Contact Section  ======-->
@endsection