<!DOCTYPE html>
<html lang="id-ID" xml:lang="id-ID">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>{{ $site->site_name }} - Sistem Presensi & Logbook Magang</title>

    <!-- Meta Tags -->
    <meta name="description" content="{{ $site->site_description }}">
    <meta name="author" content="Geeko Komputer">

    <!-- CSS Font & Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.9.0/css/all.min.css" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700&display=swap" rel="stylesheet">

    <!-- Stylesheets from Old Theme -->
    <link href="{{ asset('landing/css/scroll.css') }}" rel="stylesheet"/>
    <link href="{{ asset('landing/css/bootstrap.min.css') }}" rel="stylesheet"/>
    <link href="{{ asset('landing/css/animate.css') }}" rel="stylesheet"/>
    <link href="{{ asset('landing/css/meanmenu.css') }}" rel="stylesheet"/>
    <link href="{{ asset('landing/css/magnific-popup.min.css') }}" rel="stylesheet"/>
    <link href="{{ asset('landing/css/owl.carousel.min.css') }}" rel="stylesheet"/>
    <link href="{{ asset('landing/css/odometer.css') }}" rel="stylesheet"/>
    <link href="{{ asset('landing/css/slick.css') }}" rel="stylesheet"/>
    <link href="{{ asset('landing/css/style.css') }}" rel="stylesheet"/>
    <link href="{{ asset('landing/css/responsive.css') }}" rel="stylesheet"/>
    <link href="{{ asset('landing/css/footer.css') }}" rel="stylesheet"/>
    <link href="{{ asset('landing/css/team.css') }}" rel="stylesheet"/>
    <link href="{{ asset('landing/css/skin-blue-light.css') }}" rel="stylesheet"/>

    <style>
        body { font-family: 'Poppins', Arial, Helvetica, sans-serif; }
        .home-logo { max-height: 55px; }
        .label {
            display: inline-block;
            padding: .25em .6em;
            font-size: 75%;
            font-weight: 700;
            line-height: 1;
            color: #fff;
            text-align: center;
            white-space: nowrap;
            vertical-align: baseline;
            border-radius: .25em;
        }
        .label-success { background-color: #2EB82E !important; }
        .label-warning { background-color: #F6B310 !important; }
        .label-info { background-color: #5bc0de !important; }
        .label-danger { background-color: #DC143C !important; }
        
        .single-box.bg-005CAA {
            background: #ffffff;
            border-radius: 20px;
            padding: 25px 20px;
            margin: 10px;
            box-shadow: 0 10px 30px 0 rgba(0, 92, 170, 0.1);
            text-align: center;
            transition: all 0.4s ease;
            border: 1px solid #e1eeff;
        }
        .single-box.bg-005CAA:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px 0 rgba(0, 92, 170, 0.2);
        }
        .single-box img.card-img {
            width: 140px;
            height: 140px;
            object-fit: cover;
            border-radius: 50%;
            margin: 0 auto 15px;
            border: 4px solid #005CAA;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .single-box img.batch-img {
            max-height: 160px;
            width: 100%;
            object-fit: cover;
            border-radius: 12px;
            margin-bottom: 15px;
        }
        .single-box h3 {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #005CAA;
        }
        .single-box p {
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 6px;
            color: #555;
        }
        .main-banner {
            position: relative;
            background: linear-gradient(-45deg, #005CAA 0%, #002244 100%);
            padding-top: 140px;
            padding-bottom: 140px;
            overflow: hidden;
        }
        /* Disable old background on d-table-cell to prevent floating/misaligned cloud */
        .d-table-cell.c {
            background: none !important;
            padding-bottom: 0 !important;
        }
        /* Presisi gambar awan pas menempel di bagian bawah seperti web lama */
        .cloud-bottom {
            position: absolute;
            bottom: -1px;
            left: 0;
            width: 100%;
            height: 140px;
            background: url("{{ asset('landing/images/cloud.png') }}") repeat-x bottom center;
            background-size: 1921px 140px;
            z-index: 3;
            pointer-events: none;
        }
        @media (max-width: 991px) {
            .main-banner {
                padding-top: 110px;
                padding-bottom: 90px;
            }
            .cloud-bottom {
                height: 90px;
                background-size: auto 90px;
            }
        }
        @media (max-width: 575px) {
            .main-banner {
                padding-top: 90px;
                padding-bottom: 70px;
            }
            .cloud-bottom {
                height: 70px;
                background-size: auto 70px;
            }
        }
        .startp-nav {
            background: #ffffff;
            box-shadow: 0 2px 15px rgba(0,0,0,0.06);
        }
        .startp-nav .navbar-nav .nav-item a {
            font-weight: 600;
            font-size: 13px;
            letter-spacing: 0.5px;
        }
        .ready-to-talk {
            background: linear-gradient(135deg, #f0f8ff 0%, #e1efff 100%);
            padding: 60px 0;
            text-align: center;
        }
    </style>
</head>

<body>
    <!-- HEADER -->
    <header id="header">
        <div class="startp-mobile-nav fixed">
            <div class="logo">
                <a href="{{ url('/') }}">
                    <img src="{{ asset('content/' . ($site->site_logo ?: 'geeko1.png')) }}" class="home-logo" alt="{{ $site->site_name }}">
                </a>
            </div>
        </div>
        <div class="startp-nav fixed">
            <div class="container">
                <nav class="navbar navbar-expand-md navbar-light">
                    <a class="navbar-brand" href="{{ url('/') }}">
                        <img src="{{ asset('content/' . ($site->site_logo ?: 'geeko1.png')) }}" class="home-logo" alt="{{ $site->site_name }}">
                    </a>
                    <div class="collapse navbar-collapse mean-menu" id="navbarSupportedContent">
                        <ul class="navbar-nav nav ml-auto align-items-center">
                            <li class="nav-item">
                                <a href="#panel"><i aria-hidden="true" class="fa fa-home"></i> PANEL</a>
                            </li>
                            <li class="nav-item">
                                <a href="#fitur"><i aria-hidden="true" class="fa fa-star"></i> FITUR</a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('recruitments.create') }}"><i aria-hidden="true" class="fa fa-user-plus"></i> REKRUTMEN</a>
                            </li>
                            <li class="nav-item">
                                <a href="https://api.whatsapp.com/send?phone=6283831389500&text=Assalamualaikum%20Admin%20Geeko" target="_blank">
                                    <i aria-hidden="true" class="fa fa-comments"></i> KONTAK
                                </a>
                            </li>

                            @auth
                                <li class="nav-item ml-lg-3">
                                    <a href="{{ route('dashboard') }}" class="btn btn-primary text-white">
                                        <i class="fa fa-user me-1"></i> DASHBOARD ({{ auth()->user()->name }})
                                    </a>
                                </li>
                            @else
                                <li class="nav-item ml-lg-3">
                                    <a href="{{ route('login') }}" class="btn btn-primary text-white">
                                        <i class="fa fa-sign-in-alt me-1"></i> PRESENSI / LOGIN
                                    </a>
                                </li>
                            @endauth
                        </ul>
                    </div>
                </nav>
            </div>
        </div>
    </header>

    <!-- BERANDA / HERO -->
    <div class="main-banner">
        <div class="d-table">
            <div class="d-table-cell c">
                <div class="container">
                    <div class="row h-100 justify-content-center align-items-center">
                        <div class="col-lg-6">
                            <div class="hero-content text-center text-lg-left text-white">
                                <p class="mb-3">
                                    <img src="{{ asset('content/geeko1.png') }}" class="img-fluid" width="180px" alt="Geeko Logo">
                                </p>
                                <h1 class="text-white mb-3" style="font-weight: 700; font-size: 32px; letter-spacing: -0.5px;">
                                    {{ $site->site_name }}
                                </h1>
                                <p class="text-white-50 mb-4" style="font-size: 15px;">
                                    Sistem Absensi Selfie, Pendeteksi Radius GPS Kantor, Logbook Harian, dan Penerimaan Siswa Magang Berbasis Web.
                                </p>
                                <p class="mb-4">
                                    @auth
                                        <a href="{{ route('dashboard') }}" class="btn btn-primary mr-2 mb-2">
                                            <i aria-hidden="true" class="fa fa-tachometer-alt"></i> MASUK KE DASHBOARD
                                        </a>
                                    @else
                                        <a href="{{ route('login') }}" class="btn btn-primary mr-2 mb-2">
                                            <i aria-hidden="true" class="fa fa-sign-in-alt"></i> PRESENSI
                                        </a>
                                    @endauth
                                    <a href="{{ route('recruitments.create') }}" class="btn btn-primary mb-2">
                                        <i aria-hidden="true" class="fa fa-user-plus"></i> OPEN RECRUITMENT
                                    </a>
                                </p>

                                <div>
                                    <a href="" target="_blank" class="text-white-50" style="font-size: 13px;">
                                        <i aria-hidden="true" class="fa fa-check-circle text-success"></i> Powered by Geeko Komputer
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 mt-4 mt-lg-0 text-center">
                            <img style="border-radius: 30px; box-shadow: 0 15px 40px rgba(0,0,0,0.3);" src="{{ asset('content/pusat.jpg') }}" class="img-fluid" alt="Kantor Pusat Geeko">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Presisi Gambar Awan di Bawah Banner -->
        <div class="cloud-bottom"></div>

        <!-- Decorative Floating Shapes -->
        <div class="shape1"><img src="{{ asset('landing/images/shape1.png') }}" alt="shape"></div>
        <div class="shape2 rotateme"><img src="{{ asset('landing/images/shape2.svg') }}" alt="shape"></div>
        <div class="shape3"><img src="{{ asset('landing/images/shape3.svg') }}" alt="shape"></div>
        <div class="shape4"><img src="{{ asset('landing/images/shape4.svg') }}" alt="shape"></div>
        <div class="shape5"><img src="{{ asset('landing/images/shape5.png') }}" alt="shape"></div>
        <div class="shape6 rotateme"><img src="{{ asset('landing/images/shape4.svg') }}" alt="shape"></div>
        <div class="shape7"><img src="{{ asset('landing/images/shape4.svg') }}" alt="shape"></div>
        <div class="shape8 rotateme"><img src="{{ asset('landing/images/shape2.svg') }}" alt="shape"></div>
    </div>

    <!-- PANEL (DATA SISWA & ALUMNI MAGANG) -->
    <section class="boxes-area ptb-50" id="panel" style="background: #ffffff;">
        <div class="container">
            <div class="section-title">
                <h1><i aria-hidden="true" class="fa fa-star text-warning"></i> {{ $site->site_name }}</h1>
                <div class="bar"></div>
                <h2 style="font-size: 20px; font-weight: 600; color: #005CAA;">
                    <i aria-hidden="true" class="fa fa-user-graduate"></i> DATA SISWA & ALUMNI INTERNSHIP GEEKO
                </h2>
                <p class="text-muted">Daftar siswa magang aktif dan para alumni yang pernah menimba ilmu di PT Geeko Komputer Indonesia</p>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="boxes-slides owl-carousel owl-theme">
                        <!-- Siswa Aktif dari Database -->
                        @foreach($interns as $intern)
                            <div class="single-box bg-005CAA">
                                <img src="{{ asset('content/avatar.jpg') }}" class="card-img" alt="{{ $intern->name }}">
                                <h3><i aria-hidden="true" class="fa fa-user"></i> {{ $intern->name }}</h3>
                                <p><b>{{ $intern->internProfile?->school?->name ?? 'Sekolah Terdaftar' }}</b></p>
                                <p>{{ $intern->internProfile?->class_name ?? 'Peserta Magang' }}</p>
                                <p><small class="text-muted">{{ $intern->internProfile?->building?->name ?? 'Kantor Pusat' }}</small></p>
                                <div class="mt-2">
                                    <span class="label label-success">Active</span>
                                </div>
                            </div>
                        @endforeach

                        <!-- Batch Alumni Magang Sebelumnya -->
                        @foreach($alumniBatches as $batch)
                            <div class="single-box bg-005CAA">
                                <img src="{{ asset('content/' . $batch['photo']) }}" class="batch-img" alt="{{ $batch['school'] }}">
                                <h3><i aria-hidden="true" class="fa fa-star text-warning"></i> {{ $batch['school'] }}</h3>
                                <p class="text-primary font-weight-bold mb-2">({{ $batch['period'] }})</p>
                                <div class="text-left small mb-3 text-secondary" style="line-height: 1.5;">
                                    @foreach($batch['members'] as $idx => $member)
                                        <div>{{ $idx + 1 }}. {{ $member }}</div>
                                    @endforeach
                                </div>
                                <span class="label label-info">Alumni</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FITUR -->
    <section class="services-area ptb-50 bg-f5f5f5" id="fitur">
        <div class="container">
            <div class="row h-100 justify-content-center align-items-center">
                <div class="col-lg-6 col-md-12 services-content">
                    <div class="section-title text-left">
                        <h2><i aria-hidden="true" class="fa fa-star text-warning"></i> Fitur Unggulan</h2>
                        <div class="bar ml-0"></div>
                        <p class="ml-0">Kami selalu meningkatkan kualitas sistem dan memberikan fitur terbaik yang aman, cepat, dan mudah digunakan.</p>
                    </div>

                    <div class="row">
                        <div class="col-lg-6 col-md-6 mb-3">
                            <div class="box p-3 bg-white rounded shadow-sm d-flex align-items-center">
                                <i data-feather="check" class="text-primary mr-2"></i> <span>Berbasis Android & Web</span>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 mb-3">
                            <div class="box p-3 bg-white rounded shadow-sm d-flex align-items-center">
                                <i data-feather="chevrons-up" class="text-primary mr-2"></i> <span>Tanpa Fingerprint</span>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 mb-3">
                            <div class="box p-3 bg-white rounded shadow-sm d-flex align-items-center">
                                <i data-feather="plus" class="text-primary mr-2"></i> <span>Atur Jadwal Kerja & Shift</span>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 mb-3">
                            <div class="box p-3 bg-white rounded shadow-sm d-flex align-items-center">
                                <i data-feather="thumbs-up" class="text-primary mr-2"></i> <span>Kelola Jenis Pengguna</span>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 mb-3">
                            <div class="box p-3 bg-white rounded shadow-sm d-flex align-items-center">
                                <i data-feather="corner-right-up" class="text-primary mr-2"></i> <span>Fleksibel Dashboard</span>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 mb-3">
                            <div class="box p-3 bg-white rounded shadow-sm d-flex align-items-center">
                                <i data-feather="grid" class="text-primary mr-2"></i> <span>Absen Foto Selfie & GPS</span>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 mb-3">
                            <div class="box p-3 bg-white rounded shadow-sm d-flex align-items-center">
                                <i data-feather="zap" class="text-primary mr-2"></i> <span>Cepat & Mudah Digunakan</span>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 mb-3">
                            <div class="box p-3 bg-white rounded shadow-sm d-flex align-items-center">
                                <i data-feather="trending-up" class="text-primary mr-2"></i> <span>Logbook & Rekap Absensi</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-12 text-center mt-4 mt-lg-0">
                    <img style="border-radius: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.15);" src="{{ asset('content/pusat.jpg') }}" class="img-fluid" alt="Fitur Geeko">
                </div>
            </div>
        </div>
    </section>

    <!-- DISKRIPSI / BRANDING -->
    <section class="ready-to-talk">
        <div class="container">
            <img src="{{ asset('content/' . ($site->site_logo ?: 'geeko1.png')) }}" alt="{{ $site->site_name }}" style="max-height: 80px;" class="mb-3">
            <h3 class="text-dark font-weight-bold">{{ $site->site_name }}</h3>
            <p class="text-muted max-w-600 mx-auto">Solusi presensi digital dan pemantauan aktivitas magang yang terintegrasi secara profesional.</p>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="footer-area" id="kontak">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-12 mb-4">
                    <div class="single-footer-widget pl-lg-4">
                        <h3>Tentang Kami</h3>
                        <p class="text-muted">{{ $site->site_description }}</p>
                        <ul class="list mt-3">
                            <li><a href="{{ route('login') }}" title="Member Area"><i class="fa fa-arrow-right mr-1"></i> Area Masuk (Login)</a></li>
                            <li><a href="{{ route('recruitments.create') }}"><i class="fa fa-arrow-right mr-1"></i> Formulir Pendaftaran Magang</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4 col-md-12 mb-4">
                    <div class="single-footer-widget pl-lg-4">
                        <h3>Halaman Terkait</h3>
                        <ul class="list">
                            <li><a href="#panel"><i class="fa fa-chevron-right mr-1"></i> Panel Siswa & Alumni</a></li>
                            <li><a href="#fitur"><i class="fa fa-chevron-right mr-1"></i> Fitur & Keunggulan</a></li>
                            <li><a href="{{ route('recruitments.create') }}"><i class="fa fa-chevron-right mr-1"></i> Open Recruitment Magang</a></li>
                            <li><a href="{{ route('login') }}"><i class="fa fa-chevron-right mr-1"></i> Presensi Siswa</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4 col-md-12 mb-4">
                    <div class="single-footer-widget pl-lg-4">
                        <h3>Lokasi Kami</h3>
                        <p class="text-muted mb-2">{{ $site->site_address }}</p>
                        <ul class="list mb-3">
                            <li>
                                <a href="https://maps.app.goo.gl/UTUPK88xhS9kFeUTA" target="_blank" class="text-primary font-weight-bold">
                                    <i class="fa fa-map-marker-alt text-danger mr-1"></i> Buka di Google Maps
                                </a>
                            </li>
                        </ul>
                        <ul class="social-links d-flex list-unstyled gap-2">
                            <li class="mr-2"><a href="https://www.facebook.com/geekokomputersurabaya" target="_blank" class="facebook"><i data-feather="facebook"></i></a></li>
                            <li class="mr-2"><a href="https://www.instagram.com/geekokomputer/?hl=id" target="_blank" class="instagram"><i data-feather="instagram"></i></a></li>
                            <li><a href="https://api.whatsapp.com/send?phone=6283831389500&text=Assalamualaikum%20Admin%20Geeko" target="_blank" class="phone"><i data-feather="phone"></i></a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-12 col-md-12">
                    <div class="copyright-area text-center pt-4 border-top">
                        &copy; {{ date('Y') }} <a class="text-white font-weight-bold" href="https://app.geekokomputer.net/" target="_blank">PT Geeko Komputer Indonesia</a> &bull; Developed by <span class="text-white font-weight-bold">Mochammad Subhan Zuliananta</span> &mdash; Bachelor of Information Systems, State University of Surabaya
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <div class="go-top">
        <i data-feather="arrow-up"></i>
    </div>

    <!-- Scroll Progress Indicator -->
    <div class='progress-container'>
        <div class='progress-bar' id='progressbar'></div>
    </div>

    <script>
        window.addEventListener("scroll", function() {
            var winScroll = document.body.scrollTop || document.documentElement.scrollTop;
            var height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
            var scrolled = (winScroll / height) * 100;
            document.getElementById("progressbar").style.width = scrolled + "%";
        });
    </script>

    <!-- JavaScript Dependencies -->
    <script src="{{ asset('landing/js/jquery.min.js') }}"></script>
    <script src="{{ asset('landing/js/vendors/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('landing/js/jquery.meanmenu.min.js') }}"></script>
    <script src="{{ asset('landing/js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('landing/js/jquery.appear.js') }}"></script>
    <script src="{{ asset('landing/js/odometer.min.js') }}"></script>
    <script src="{{ asset('landing/js/slick.js') }}"></script>
    <script src="{{ asset('landing/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('landing/js/feather.min.js') }}"></script>
    <script src="{{ asset('landing/js/main.js') }}"></script>
</body>
</html>
