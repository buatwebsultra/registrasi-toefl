<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistem Informasi Pelayanan Bahasa UHO (SIPENA)')</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;800&family=Playfair+Display:wght@700;800&display=swap"
        rel="stylesheet">
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Cloudflare Turnstile Scripts -->
    <x-turnstile.scripts nonce="{{ $csp_nonce ?? '' }}" />
    <!-- Custom CSS -->
    <style nonce="{{ $csp_nonce ?? '' }}">
        body {
            font-family: 'Outfit', sans-serif;
            padding-top: 72px;
            background: radial-gradient(circle at top right, #f8fbff, #e9f0f7);
            min-height: 100vh;
            color: #2d3748;
            display: flex;
            flex-direction: column;
        }

        body.no-header {
            padding-top: 0 !important;
        }

        .app-shell-inner {
            width: 100%;
            max-width: 1200px;
            margin-left: auto;
            margin-right: auto;
            padding-left: 1rem;
            padding-right: 1rem;
        }

        .main-content-wrapper {
            flex: 1 0 auto;
            width: 100%;
            max-width: 1200px;
            margin-left: auto;
            margin-right: auto;
            padding: 1.5rem 1rem 2.5rem;
        }

        h1,
        h2,
        h3,
        .fw-bold {
            font-family: 'Outfit', sans-serif;
            letter-spacing: -0.02em;
        }

        .hero-title {
            font-family: 'Outfit', sans-serif;
            font-weight: 800;
            background: linear-gradient(135deg, #0d6efd 0%, #0056b3 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            line-height: 1.2;
        }

        /* Rounded corners for navbar as separate class */
        .navbar.rounded-custom {
            border-radius: 0 0 10px 10px !important;
        }


        .sidebar {
            min-height: calc(100vh - 56px);
        }

        .card-hover {
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1) !important;
            border-color: rgba(13, 110, 253, 0.2);
        }

        .navbar-brand img {
            max-height: 40px;
            width: auto;
        }

        @media (max-width: 576px) {
            .navbar-brand img {
                max-height: 30px;
            }
        }

        .navbar-logo {
            height: 30px;
            width: auto;
        }

        .footer-logo {
            height: 50px;
            width: auto;
        }

        .welcome-logo {
            max-width: 320px;
            height: auto;
            border: none;
            filter: drop-shadow(0 4px 6px rgba(0, 0, 0, 0.1));
            transition: transform 0.3s ease;
        }

        .welcome-logo:hover {
            transform: scale(1.05);
        }

        .w-5p {
            width: 5% !important;
        }

        .w-20p {
            width: 20% !important;
        }

        .w-35px {
            width: 35px !important;
        }

        .h-35px {
            height: 35px !important;
        }

        .w-40px {
            width: 40px !important;
        }

        .h-40px {
            height: 40px !important;
        }

        .w-60px {
            width: 60px !important;
        }

        .h-60px {
            height: 60px !important;
        }

        .w-80px {
            width: 80px !important;
        }

        .h-80px {
            height: 80px !important;
        }

        .w-100px {
            width: 100px !important;
        }

        .h-100px {
            height: 100px !important;
        }

        .w-120px {
            width: 120px !important;
        }

        .w-150px {
            width: 150px !important;
        }

        .mh-150px {
            max-height: 150px !important;
        }

        .mh-200px {
            max-height: 200px !important;
        }

        .mh-300px {
            max-height: 300px !important;
        }

        .h-300px {
            height: 300px !important;
        }

        .min-h-500px {
            min-height: 500px !important;
        }

        .fs-07rem {
            font-size: 0.7rem !important;
        }

        .fs-2rem {
            font-size: 2rem !important;
        }

        .object-cover {
            object-fit: cover !important;
        }

        .grid-4-1 {
            display: grid !important;
            grid-template-columns: 4fr 1fr !important;
            gap: 1.5rem !important;
        }

        @media (max-width: 768px) {
            .grid-4-1 {
                grid-template-columns: 1fr !important;
            }
        }

        /* Shared design-system utilities (replaces unloaded Tailwind/Animate.css classes) */
        .fw-extrabold {
            font-weight: 800 !important;
        }

        .bg-opacity-5 {
            --bs-bg-opacity: 0.05;
        }

        .text-indigo-600 {
            color: #4f46e5 !important;
        }

        .transition-all {
            transition: all 0.2s ease-in-out !important;
        }

        .border-radius-lg {
            border-radius: 0.5rem !important;
        }

        @media (min-width: 768px) {
            .border-end-md {
                border-right: 1px solid #e2e8f0 !important;
            }
        }

        .btn-master-link {
            transition: all 0.2s ease;
            background-color: #ffffff;
        }

        .btn-master-link:hover {
            background-color: #f8fafc !important;
            border-color: #cbd5e1 !important;
            transform: translateX(3px);
        }

        /* Subtle native CSS animations */
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-12px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes subtlePulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.02); }
        }

        .animate__animated {
            animation-duration: 0.4s;
            animation-fill-mode: backwards;
        }

        .animate__fadeIn {
            animation-name: fadeIn;
        }

        .animate__fadeInDown {
            animation-name: fadeInDown;
        }

        .animate__pulse {
            animation-name: subtlePulse;
        }

        /* Consistent auth & modern cards */
        .auth-card {
            border: 1px solid rgba(15, 23, 42, 0.08);
            border-radius: 1.25rem;
            box-shadow: 0 20px 45px rgba(15, 23, 42, 0.08);
            overflow: hidden;
            background: #ffffff;
        }

        .auth-card-header {
            background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
            color: #ffffff;
            padding: 2rem 2rem 1.75rem;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.12);
        }

        .navbar.app-navbar {
            width: 100%;
            min-height: 68px;
            padding-top: 0.65rem;
            padding-bottom: 0.65rem;
        }

        .navbar.app-navbar .navbar-brand {
            font-size: 1.125rem;
            letter-spacing: -0.01em;
        }

        .navbar .nav-link {
            font-size: 0.95rem;
            font-weight: 500;
            color: rgba(255, 255, 255, 0.92) !important;
            padding: 0.5rem 0.95rem;
            border-radius: 0.5rem;
            transition: background-color 0.2s ease, color 0.2s ease;
        }

        .navbar .nav-link:hover,
        .navbar .nav-link.active {
            color: #ffffff !important;
            background-color: rgba(255, 255, 255, 0.15);
        }

        .navbar .nav-btn {
            font-size: 0.92rem;
            padding: 0.45rem 1.1rem;
        }

        .app-footer {
            width: 100%;
            font-size: 0.9375rem;
            line-height: 1.65;
            flex-shrink: 0;
        }

        .app-footer a {
            transition: color 0.2s ease, opacity 0.2s ease;
        }

        .app-footer a:hover {
            opacity: 1 !important;
            color: #ffffff !important;
        }

        .bg-pattern-subtle {
            background-image: radial-gradient(rgba(255, 255, 255, 0.12) 1px, transparent 1px);
            background-size: 20px 20px;
        }

        .bg-teal-200 {
            background-color: #99f6e4 !important;
        }

        .border-dashed {
            border-style: dashed !important;
        }

        /* Custom scrollbar styling for scrollable tables */
        .table-responsive[style*="max-height"] {
            -ms-overflow-style: -ms-autohiding-scrollbar;
            /* for Internet Explorer */
            scrollbar-width: thin;
            /* for Firefox */
        }

        .table-responsive[style*="max-height"]::-webkit-scrollbar {
            width: 8px;
            /* for Chrome, Safari, and Opera */
        }

        .table-responsive[style*="max-height"]::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 4px;
        }

        .table-responsive[style*="max-height"]::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 4px;
        }

        .table-responsive[style*="max-height"]::-webkit-scrollbar-thumb:hover {
            background: #555;
        }

        /* CSS animation for auto-scrolling table */
        .marquee-table {
            animation: marqueeScroll linear infinite;
            animation-play-state: running;
        }

        .marquee-table.paused {
            animation-play-state: paused;
        }

        @keyframes marqueeScroll {
            0% {
                transform: translateY(0);
            }

            100% {
                transform: translateY(-50%);
            }
        }

        /* Sticky header for schedule table on welcome page */
        body.welcome-page #scheduleTableContainer .table thead th {
            position: sticky;
            top: 0;
            background-color: #fff;
            z-index: 10;
            border-bottom: 2px solid #dee2e6;
            /* Add border to make header separation clear */
        }


        body.welcome-page .schedule-card {
            transition: all 0.3s ease;
            border-left: 4px solid #0d6efd !important;
        }

        body.welcome-page .schedule-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1) !important;
            border-left: 4px solid #0b5ed7 !important;
        }

        /* Custom scrollbar styling for schedule cards container */
        body.welcome-page .schedule-list-container {
            scrollbar-width: thin;
            scrollbar-color: #0d6efd #f8f9fa;
        }

        body.welcome-page .schedule-list-container::-webkit-scrollbar {
            width: 8px;
        }

        body.welcome-page .schedule-list-container::-webkit-scrollbar-track {
            background: #f8f9fa;
            border-radius: 4px;
        }

        body.welcome-page .schedule-list-container::-webkit-scrollbar-thumb {
            background-color: #0d6efd;
            border-radius: 4px;
        }

        /* Smooth scroll behavior */
        html {
            scroll-behavior: smooth;
        }

        .step-number-container {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #0d6efd 0%, #00d2ff 100%);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            font-weight: 800;
            border: 4px solid #fff;
            transition: transform 0.3s ease;
        }

        .card-hover:hover .step-number-container {
            transform: scale(1.1) rotate(5deg);
        }

        .rounded-4 {
            border-radius: 1.5rem !important;
        }
    </style>
</head>

<body class="@yield('body-class') @hasSection('hide-header') no-header @endif">
    @unless(View::hasSection('hide-header'))
    <!-- Full-Width Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top app-navbar shadow-sm">
        <div class="app-shell-inner d-flex flex-wrap align-items-center justify-content-between">
            <a class="navbar-brand d-flex align-items-center fw-bold" href="{{ url('/') }}">
                <img src="{{ asset('logo-uho-diktisaintek-text-putih.png') }}" alt="Logo UHO dan Diktisaintek"
                    class="me-2 me-sm-3 navbar-logo">
                <span class="d-none d-sm-inline">SIPENA UPA BAHASA UHO</span>
                <span class="d-inline d-sm-none">SIPENA UHO</span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Buka menu navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-1 gap-lg-2 py-2 py-lg-0">
                    @if(Auth::guard('web')->check())
                        <li class="nav-item">
                            @if(Auth::user()->role === 'prodi')
                                <a class="nav-link {{ request()->routeIs('prodi.dashboard') ? 'active' : '' }}"
                                    href="{{ route('prodi.dashboard') }}">
                                    <i class="fas fa-university me-1"></i>Dashboard Prodi
                                </a>
                            @else
                                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                                    href="{{ route('admin.dashboard') }}">
                                    <i class="fas fa-tachometer-alt me-1"></i>Dashboard Admin
                                </a>
                            @endif
                        </li>
                        @if(Auth::user()->isAdmin())
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.settings.certificate') ? 'active' : '' }}"
                                    href="{{ route('admin.settings.certificate') }}">
                                    <i class="fas fa-certificate me-1"></i>Pengaturan Sertifikat
                                </a>
                            </li>
                        @endif
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.profile') ? 'active' : '' }}"
                                href="{{ route('admin.profile') }}">
                                <i class="fas fa-user-circle me-1"></i>Profil
                            </a>
                        </li>
                        <li class="nav-item ms-lg-1 mt-2 mt-lg-0">
                            <a class="btn btn-light nav-btn text-danger fw-semibold rounded-pill w-100 w-lg-auto" href="#"
                                id="btn-logout-nav">
                                <i class="fas fa-sign-out-alt me-1"></i>Keluar
                            </a>
                            <form id="logout-form-nav" action="{{ route('admin.logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </li>
                    @elseif(session('participant_id'))
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">Beranda</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('participant.dashboard') ? 'active' : '' }}"
                                href="{{ route('participant.dashboard', session('participant_id')) }}">
                                <i class="fas fa-id-badge me-1"></i>Dashboard Saya
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('participant.test.register.form') ? 'active' : '' }}"
                                href="{{ route('participant.test.register.form', session('participant_id')) }}">
                                <i class="fas fa-calendar-check me-1"></i>Daftar Tes
                            </a>
                        </li>
                        <li class="nav-item ms-lg-1 mt-2 mt-lg-0">
                            <a class="btn btn-light nav-btn text-danger fw-semibold rounded-pill w-100 w-lg-auto" href="#"
                                id="btn-logout-participant-nav">
                                <i class="fas fa-sign-out-alt me-1"></i>Keluar
                            </a>
                            <form id="logout-form-participant-nav" action="{{ route('participant.logout') }}" method="POST"
                                class="d-none">
                                @csrf
                            </form>
                        </li>
                    @elseif(request()->routeIs('admin.login*'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('/') }}">Beranda</a>
                        </li>
                        <li class="nav-item ms-lg-1 mt-2 mt-lg-0">
                            <a class="btn btn-outline-light nav-btn rounded-pill fw-semibold w-100 w-lg-auto"
                                href="{{ route('participant.login') }}">
                                <i class="fas fa-user-graduate me-1"></i>Masuk sebagai Peserta
                            </a>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">Beranda</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('/#jadwal-ujian') }}">Jadwal</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('/#panduan-pendaftaran') }}">Panduan</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('/#faq') }}">FAQ</a>
                        </li>
                        <li class="nav-item ms-lg-1 mt-2 mt-lg-0">
                            <a class="btn btn-outline-light nav-btn rounded-pill fw-semibold w-100 w-lg-auto"
                                href="{{ route('participant.login') }}">
                                <i class="fas fa-sign-in-alt me-1"></i>Portal Peserta
                            </a>
                        </li>
                        <li class="nav-item mt-2 mt-lg-0">
                            <a class="btn btn-light nav-btn text-primary rounded-pill fw-bold w-100 w-lg-auto"
                                href="{{ route('participant.register.form') }}">
                                <i class="fas fa-user-plus me-1"></i>Buat Akun
                            </a>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>
    @endunless

    <!-- Main Content Container -->
    <main class="main-content-wrapper @hasSection('hide-header') d-flex flex-column justify-content-center @endif">
        @if(session('success') && !session('account_details'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 rounded-3" role="alert">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        @unless(View::hasSection('hide-global-alerts'))
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 rounded-3" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 rounded-3" role="alert">
                    <div class="d-flex align-items-start">
                        <i class="fas fa-exclamation-triangle me-2 mt-1"></i>
                        <div>
                            <strong class="d-block mb-1">Periksa kembali data yang Anda masukkan:</strong>
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif
        @endunless

        @yield('content')
    </main>

    <!-- Full-Width Footer -->
    @unless(View::hasSection('hide-footer'))
    @hasSection('minimal-footer')
        <footer class="app-footer bg-dark text-white py-4 mt-auto">
            <div class="app-shell-inner">
                <div class="d-flex flex-column flex-md-row align-items-center justify-content-between gap-3">
                    <p class="mb-0 text-light opacity-75 text-center text-md-start">
                        &copy; {{ date('Y') }} SIPENA UPA Bahasa — Universitas Halu Oleo. Hak Cipta Dilindungi.
                    </p>
                    <div class="d-flex flex-wrap align-items-center justify-content-center gap-3">
                        <a href="https://wa.me/6281392955256" target="_blank" rel="noopener noreferrer"
                            class="text-light opacity-75 text-decoration-none">
                            <i class="fab fa-whatsapp text-success me-1"></i>Help Desk: +6281392955256
                        </a>
                        <span class="text-secondary d-none d-sm-inline">|</span>
                        <a href="mailto:upabahasa@uho.ac.id" class="text-light opacity-75 text-decoration-none">
                            <i class="fas fa-envelope text-primary me-1"></i>upabahasa@uho.ac.id
                        </a>
                    </div>
                </div>
            </div>
        </footer>
    @else
        <footer class="app-footer bg-dark text-white mt-5 pt-5 pb-4">
            <div class="app-shell-inner">
                <div class="row g-4">
                    <!-- Information Section -->
                    <div class="col-md-4">
                        <div class="mb-3">
                            <img src="{{ asset('logo-uho-diktisaintek-text-putih.png') }}" alt="Logo UHO dan Diktisaintek"
                                class="mb-2 footer-logo">
                        </div>
                        <p class="text-light opacity-75 mb-0">
                            Sistem Informasi Pelayanan Bahasa (SIPENA) UPA Bahasa Universitas Halu Oleo Kendari.
                            Platform pendaftaran dan verifikasi tes TOEFL yang mudah, cepat, dan aman.
                        </p>
                    </div>

                    <!-- Quick Links Section -->
                    <div class="col-md-4">
                        <h5 class="fw-bold mb-3 text-light">Tautan Cepat</h5>
                        <div class="row">
                            <div class="col-6">
                                <ul class="list-unstyled mb-0">
                                    <li class="mb-2"><a href="{{ url('/') }}"
                                            class="text-light opacity-75 text-decoration-none">Beranda</a></li>
                                    <li class="mb-2"><a href="{{ route('participant.register.form') }}"
                                            class="text-light opacity-75 text-decoration-none">Pendaftaran</a></li>
                                    <li class="mb-2"><a href="{{ route('participant.login') }}"
                                            class="text-light opacity-75 text-decoration-none">Login Peserta</a></li>
                                </ul>
                            </div>
                            <div class="col-6">
                                <ul class="list-unstyled mb-0">
                                    <li class="mb-2"><a href="{{ url('/#jadwal-ujian') }}"
                                            class="text-light opacity-75 text-decoration-none">Jadwal Ujian</a></li>
                                    <li class="mb-2"><a href="{{ url('/#panduan-pendaftaran') }}"
                                            class="text-light opacity-75 text-decoration-none">Cara Pendaftaran</a></li>
                                    <li class="mb-2"><a href="{{ url('/#faq') }}"
                                            class="text-light opacity-75 text-decoration-none">FAQ</a></li>
                                    <li class="mb-2"><a href="{{ url('/#kontak') }}"
                                            class="text-light opacity-75 text-decoration-none">Kontak</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Information Section -->
                    <div class="col-md-4" id="kontak">
                        <h5 class="fw-bold mb-3 text-light">Kontak</h5>
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2 d-flex align-items-start">
                                <i class="fas fa-map-marker-alt text-primary me-2 mt-1"></i>
                                <span class="text-light opacity-75">Kampus Universitas Halu Oleo, Anduonohu, Kendari, Sulawesi
                                    Tenggara</span>
                            </li>
                            <li class="mb-2 d-flex align-items-center">
                                <i class="fab fa-whatsapp text-success me-2"></i>
                                <a href="https://wa.me/6281392955256" target="_blank" rel="noopener noreferrer"
                                    class="text-light opacity-75 text-decoration-none">
                                    Help Desk: +6281392955256 <small>(WhatsApp Only)</small>
                                </a>
                            </li>
                            <li class="mb-2 d-flex align-items-center">
                                <i class="fas fa-envelope text-primary me-2"></i>
                                <a href="mailto:upabahasa@uho.ac.id" class="text-light opacity-75 text-decoration-none">
                                    upabahasa@uho.ac.id
                                </a>
                            </li>
                            <li class="mb-2 d-flex align-items-center">
                                <i class="fas fa-clock text-primary me-2"></i>
                                <span class="text-light opacity-75">Senin - Jumat: 09:00 - 15:00 WITA</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <hr class="my-4 bg-secondary">

                <div class="row align-items-center">
                    <div class="col-12 text-center text-md-start">
                        <p class="mb-0 text-light opacity-75">
                            &copy; {{ date('Y') }} Sistem Informasi Pelayanan Bahasa UHO (SIPENA) - Universitas Halu Oleo.
                            Hak Cipta Dilindungi.
                        </p>
                    </div>
                </div>
            </div>
        </footer>
    @endif
    @endunless

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- AOS Animation -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <script nonce="{{ $csp_nonce ?? '' }}">
        document.addEventListener('DOMContentLoaded', function () {
            const logoutNavBtn = document.getElementById('btn-logout-nav');
            if (logoutNavBtn) {
                logoutNavBtn.addEventListener('click', function (e) {
                    e.preventDefault();
                    document.getElementById('logout-form-nav').submit();
                });
            }

            const logoutParticipantNavBtn = document.getElementById('btn-logout-participant-nav');
            if (logoutParticipantNavBtn) {
                logoutParticipantNavBtn.addEventListener('click', function (e) {
                    e.preventDefault();
                    document.getElementById('logout-form-participant-nav').submit();
                });
            }

            // Initialize AOS
            if (typeof AOS !== 'undefined') {
                AOS.init({
                    duration: 500,
                    easing: 'ease-out',
                    once: true,
                    mirror: false
                });
            }
        });
    </script>

    @yield('modals')
    @yield('scripts')
</body>

</html>