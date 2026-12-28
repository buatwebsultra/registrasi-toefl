@extends('layouts.app')

@section('body-class', 'welcome-page')

@section('title', 'Sistem Informasi Pelayanan Bahasa UHO (SIPENA)')

@section('content')
<div class="registration-container">
    <div class="row pt-4 pt-md-5 mb-4 mb-md-5 align-items-center">
        <div class="col-lg-8 mx-auto text-center">
            <!-- University Logo -->
            <div class="mb-3 mb-md-4" data-aos="fade-down">
                <img src="{{ asset('logo-uho-diktisaintek-text-biru.png') }}"
                     alt="Logo UHO dan Diktisaintek"
                     class="img-fluid welcome-logo">
            </div>

            <h1 class="hero-title mb-3" style="font-size: clamp(1.75rem, 4.5vw, 2.75rem);" data-aos="fade-up" data-aos-delay="50">
                Sistem Informasi Pelayanan Bahasa UHO (SIPENA)
            </h1>
            <p class="lead text-muted px-lg-5 mb-0" data-aos="fade-up" data-aos-delay="100">
                Solusi digital terintegrasi untuk kebutuhan ujian TOEFL dan layanan bahasa di Universitas Halu Oleo.
            </p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
            <div class="card border-0 shadow-lg h-100 card-hover bg-white rounded-4">
                <div class="card-body d-flex flex-column text-center p-4 p-md-5">
                    <div class="mb-4">
                        <div class="d-inline-flex align-items-center justify-content-center bg-primary bg-opacity-10 rounded-circle p-4" style="width: 96px; height: 96px;">
                            <i class="fas fa-user-graduate fa-2x text-primary"></i>
                        </div>
                    </div>
                    <h5 class="card-title fw-bold fs-4 text-dark">Untuk Peserta</h5>
                    <p class="card-text text-muted mb-4">Buat akun peserta terlebih dahulu, lalu pilih jadwal ujian TOEFL yang tersedia, unggah bukti pembayaran, dan akses kartu ujian serta sertifikat Anda.</p>
                    <div class="d-grid gap-3 mt-auto">
                        @if(session('participant_id'))
                            <a href="{{ route('participant.test.register.form', session('participant_id')) }}" class="btn btn-primary btn-lg rounded-pill px-4 py-3 shadow-sm fw-semibold">
                                <i class="fas fa-calendar-check me-2"></i>Daftar Tes Sekarang
                            </a>
                            <a href="{{ route('participant.dashboard', session('participant_id')) }}" class="btn btn-outline-primary btn-lg rounded-pill px-4 py-3 fw-semibold">
                                <i class="fas fa-id-badge me-2"></i>Buka Dashboard Saya
                            </a>
                        @else
                            <a href="{{ route('participant.register.form') }}" class="btn btn-primary btn-lg rounded-pill px-4 py-3 shadow-sm fw-semibold">
                                <i class="fas fa-user-plus me-2"></i>Buat Akun Peserta
                            </a>
                            <a href="{{ route('participant.login') }}" class="btn btn-outline-primary btn-lg rounded-pill px-4 py-3 fw-semibold">
                                <i class="fas fa-sign-in-alt me-2"></i>Portal Peserta (Login)
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6" data-aos="fade-up" data-aos-delay="150" id="jadwal-ujian">
            <div class="card border-0 shadow-lg h-100 card-hover bg-white overflow-hidden rounded-4">
                <div class="card-body d-flex flex-column p-4 p-md-5">
                    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
                        <div class="d-flex align-items-center">
                            <div class="d-inline-flex align-items-center justify-content-center bg-success bg-opacity-10 rounded-circle p-3 me-3" style="width: 50px; height: 50px;">
                                <i class="fas fa-calendar-alt fa-lg text-success"></i>
                            </div>
                            <div>
                                <h5 class="card-title fw-bold fs-4 mb-0 text-dark">Jadwal TOEFL Terbaru</h5>
                                <small class="text-muted">Klik jadwal tersedia untuk langsung mendaftar</small>
                            </div>
                        </div>
                    </div>
                    <div class="flex-grow-1">
                        @if($latestSchedules && count($latestSchedules) > 0)
                            <div id="scheduleTableContainer" class="schedule-list-container pe-1">
                                @foreach($latestSchedules as $schedule)
                                    @php
                                        $isAvailable = $schedule->status === 'available' && $schedule->used_capacity < $schedule->capacity;
                                        $isAlmostFull = $isAvailable && $schedule->used_capacity >= $schedule->capacity * 0.8;
                                    @endphp
                                    <div class="schedule-card mb-3 p-3 bg-white rounded-3 border shadow-sm">
                                        <div class="row g-2 align-items-center">
                                            <div class="col-4 col-sm-3">
                                                <div class="schedule-date text-center bg-primary bg-opacity-10 rounded-3 py-2 px-1">
                                                    <div class="fw-bold text-primary fs-5 lh-1">{{ $schedule->date->format('d') }}</div>
                                                    <div class="text-muted small">{{ $schedule->date->format('M Y') }}</div>
                                                </div>
                                            </div>
                                            <div class="col-8 col-sm-5">
                                                <div class="fw-bold text-dark">
                                                    <i class="far fa-clock text-primary me-1"></i>
                                                    {{ $schedule->time ? \Carbon\Carbon::parse($schedule->time)->format('H:i') . ' WITA' : '-' }}
                                                </div>
                                                <div class="text-muted small">
                                                    <i class="fas fa-door-open me-1"></i>Ruang {{ $schedule->room }}
                                                </div>
                                                <div class="text-muted small">
                                                    <i class="fas fa-users me-1"></i>Kuota:
                                                    <strong class="text-dark">{{ $schedule->used_capacity }}</strong>/{{ $schedule->capacity }}
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-4 d-flex flex-sm-column align-items-center align-items-sm-end justify-content-between gap-2 mt-2 mt-sm-0">
                                                @if($isAlmostFull)
                                                    <span class="badge bg-warning text-dark rounded-pill px-3 py-2">Hampir Penuh</span>
                                                @elseif($isAvailable)
                                                    <span class="badge bg-success rounded-pill px-3 py-2">Tersedia</span>
                                                @else
                                                    <span class="badge bg-danger rounded-pill px-3 py-2">Penuh</span>
                                                @endif

                                                @if($isAvailable)
                                                    @php
                                                        $scheduleCtaUrl = session('participant_id')
                                                            ? route('participant.test.register.form', ['id' => session('participant_id'), 'schedule_id' => $schedule->id])
                                                            : route('participant.login', ['schedule_id' => $schedule->id]);
                                                    @endphp
                                                    <a href="{{ $scheduleCtaUrl }}"
                                                        class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold">
                                                        Pilih <i class="fas fa-arrow-right ms-1"></i>
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center text-muted py-5">
                                <i class="fas fa-calendar-times fa-3x opacity-25 mb-3"></i>
                                <p class="mb-0">Belum ada jadwal TOEFL yang tersedia saat ini.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-5">
        <div class="col-md-12">
            <div class="card border-0 shadow-lg bg-light rounded-4" id="panduan-pendaftaran">
                <div class="card-body p-4 p-md-5">
                    <div class="text-center mb-4 mb-md-5">
                        <h2 class="fw-bold text-primary mb-2" data-aos="fade-up">Panduan Pendaftaran</h2>
                        <p class="text-muted mb-0" data-aos="fade-up" data-aos-delay="50">Ikuti langkah-langkah berikut untuk mendaftar ujian TOEFL</p>
                    </div>
                    <div class="row g-4">
                        <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                            <div class="p-4 bg-white rounded-4 shadow-sm h-100 card-hover text-center border">
                                <div class="step-number-container mb-4 mx-auto shadow">
                                    1
                                </div>
                                <h6 class="fw-bold fs-5 mb-3">Buat Akun Peserta</h6>
                                <p class="mb-0 text-muted">Pilih jenis peserta (<strong>Mahasiswa UHO</strong> atau <strong>Peserta Umum</strong>), isi data diri &amp; akademik/instansi, unggah Pas Foto &amp; KTP, lalu review data hingga mendapatkan akun.</p>
                            </div>
                        </div>
                        <div class="col-md-4" data-aos="fade-up" data-aos-delay="150">
                            <div class="p-4 bg-white rounded-4 shadow-sm h-100 card-hover text-center border">
                                <div class="step-number-container mb-4 mx-auto shadow">
                                    2
                                </div>
                                <h6 class="fw-bold fs-5 mb-3">Daftar Tes &amp; Upload Slip</h6>
                                <p class="mb-0 text-muted">Setelah memiliki akun, pilih jadwal ujian TOEFL yang tersedia dan unggah bukti/slip pembayaran beserta waktu transaksi yang sesuai.</p>
                            </div>
                        </div>
                        <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                            <div class="p-4 bg-white rounded-4 shadow-sm h-100 card-hover text-center border">
                                <div class="step-number-container mb-4 mx-auto shadow">
                                    3
                                </div>
                                <h6 class="fw-bold fs-5 mb-3">Verifikasi &amp; Kartu Ujian</h6>
                                <p class="mb-0 text-muted">Tunggu verifikasi pembayaran dari petugas UPA Bahasa untuk mendapatkan nomor kursi, kartu ujian, dan sertifikat melalui dashboard Anda.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Gallery Section -->
    @if(isset($galleryItems) && count($galleryItems) > 0)
    <div class="row mt-5" id="galeri-kegiatan">
        <div class="col-md-12">
            <h5 class="text-center fw-bold mb-4 fs-3 text-primary" data-aos="fade-up">Galeri Kegiatan</h5>
            <div id="galleryCarousel" class="carousel slide shadow-lg rounded-4 overflow-hidden bg-dark" data-bs-ride="carousel" data-aos="zoom-in" data-aos-delay="200">
                <div class="carousel-indicators">
                    @foreach($galleryItems as $key => $item)
                        <button type="button" data-bs-target="#galleryCarousel" data-bs-slide-to="{{ $key }}" class="{{ $key == 0 ? 'active' : '' }}" aria-current="{{ $key == 0 ? 'true' : 'false' }}" aria-label="Slide {{ $key + 1 }}"></button>
                    @endforeach
                </div>
                <div class="carousel-inner">
                    @foreach($galleryItems as $key => $item)
                        <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                            <div class="ratio ratio-16x9 position-relative overflow-hidden" style="max-height: 500px;">

                                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center">
                                    @if($item->media_type == 'image')
                                        <img src="{{ $item->url }}" 
                                             class="d-block gallery-item-trigger" 
                                             alt="{{ $item->title ?? 'Gallery Image' }}" 
                                             style="max-width: 100%; max-height: 100%; width: auto; height: auto; object-fit: contain; cursor: pointer;"
                                             data-bs-toggle="modal" 
                                             data-bs-target="#galleryModal"
                                             data-type="image"
                                             data-src="{{ $item->url }}"
                                             data-title="{{ $item->title }}">
                                    @else
                                        <video src="{{ $item->url }}" 
                                               class="d-block gallery-item-trigger" 
                                               controls 
                                               style="max-width: 100%; max-height: 100%; width: auto; height: auto; object-fit: contain; cursor: pointer;"
                                               data-bs-toggle="modal" 
                                               data-bs-target="#galleryModal"
                                               data-type="video"
                                               data-src="{{ $item->url }}"
                                               data-title="{{ $item->title }}"></video>
                                    @endif
                                </div>
                            </div>
                            
                            @if($item->title)
                                <div class="carousel-caption bg-dark bg-opacity-75 rounded-3 py-2 px-3 mb-3 mb-md-4 mx-auto" style="max-width: 85%; z-index: 3;">
                                    <h5 class="fw-bold mb-1 text-white fs-6 fs-md-5">{{ $item->title }}</h5>
                                    @if($item->description)
                                        <p class="mb-0 small text-white-50">{{ $item->description }}</p>
                                    @endif
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#galleryCarousel" data-bs-slide="prev" style="z-index: 3;">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#galleryCarousel" data-bs-slide="next" style="z-index: 3;">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>
    </div>
    @endif

    <!-- FAQ Section (Dynamic from Database) -->
    @if(isset($faqItems) && count($faqItems) > 0)
    <div class="row mt-5 mb-5" id="faq">
        <div class="col-md-12">
            <div class="card border-0 shadow-lg bg-white rounded-4">
                <div class="card-body p-4 p-md-5">
                    <div class="text-center mb-4">
                        <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-2 fw-semibold mb-2">
                            <i class="fas fa-question-circle me-1"></i>FAQ
                        </span>
                        <h2 class="fw-bold text-primary mb-2" data-aos="fade-up">Pertanyaan yang Sering Diajukan</h2>
                        <p class="text-muted mb-0" data-aos="fade-up" data-aos-delay="50">
                            Temukan jawaban cepat seputar pendaftaran akun, jadwal ujian, pembayaran, hingga sertifikat TOEFL UHO.
                        </p>
                    </div>

                    <!-- Quick FAQ Search -->
                    <div class="row justify-content-center mb-4">
                        <div class="col-md-8 col-lg-6">
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 rounded-start-pill ps-3">
                                    <i class="fas fa-search text-muted"></i>
                                </span>
                                <input type="text" id="faqSearchInput" class="form-control bg-light border-start-0 rounded-end-pill py-2"
                                    placeholder="Cari pertanyaan (mis. biaya, syarat, umum, lupa password, passing grade)..."
                                    aria-label="Cari pertanyaan FAQ">
                            </div>
                        </div>
                    </div>

                    <div class="accordion accordion-flush" id="faqAccordion">
                        @foreach($faqItems as $index => $faq)
                            <div class="accordion-item border rounded-3 mb-3 overflow-hidden shadow-sm faq-item">
                                <h3 class="accordion-header" id="faqHeading{{ $index }}">
                                    <button class="accordion-button {{ $index === 0 ? '' : 'collapsed' }} fw-semibold text-dark py-3 px-4 bg-white"
                                        type="button" data-bs-toggle="collapse"
                                        data-bs-target="#faqCollapse{{ $index }}"
                                        aria-expanded="{{ $index === 0 ? 'true' : 'false' }}"
                                        aria-controls="faqCollapse{{ $index }}">
                                        <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill me-3">{{ $index + 1 }}</span>
                                        <span class="faq-question-text">{{ $faq->question }}</span>
                                    </button>
                                </h3>
                                <div id="faqCollapse{{ $index }}"
                                    class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}"
                                    aria-labelledby="faqHeading{{ $index }}"
                                    data-bs-parent="#faqAccordion">
                                    <div class="accordion-body text-muted px-4 pb-4 pt-2 border-top bg-light bg-opacity-50 faq-answer-text" style="line-height: 1.7;">
                                        {!! $faq->formatted_answer !!}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div id="faqNoResult" class="text-center text-muted py-4 d-none">
                        <i class="fas fa-search fa-2x opacity-25 mb-2"></i>
                        <p class="mb-0">Tidak ditemukan pertanyaan yang cocok dengan kata kunci tersebut.</p>
                    </div>

                    <div class="mt-4 pt-3 border-top d-flex flex-column flex-md-row align-items-center justify-content-between gap-3">
                        <div class="text-muted small text-center text-md-start">
                            <i class="fas fa-headset text-primary me-1"></i>
                            Masih punya pertanyaan lain? Hubungi Help Desk UPA Bahasa UHO (Senin – Jumat, 09:00 – 15:00 WITA).
                        </div>
                        <a href="https://wa.me/6281392955256" target="_blank" rel="noopener noreferrer"
                            class="btn btn-success rounded-pill px-4 fw-semibold shadow-sm">
                            <i class="fab fa-whatsapp me-2"></i>Tanya via WhatsApp
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

<!-- Gallery Modal -->
<div class="modal fade" id="galleryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content bg-transparent border-0 shadow-none">
            <div class="modal-body p-0 text-center position-relative">
                <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3 z-3" data-bs-dismiss="modal" aria-label="Close"></button>
                <div id="modalContentWrapper" class="d-flex align-items-center justify-content-center" style="min-height: 80vh;">
                    <!-- Content injected via JS -->
                </div>
                <div id="modalCaption" class="text-white mt-3 fw-bold fs-5"></div>
            </div>
        </div>
    </div>
</div>

<script nonce="{{ $csp_nonce ?? '' }}">
document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('scheduleTableContainer');
    if (container) {
        const schedules = @json($latestSchedules ?? []);
        // Only show scrollbar if there are more than 5 schedules
        if (schedules.length > 5) {
            // Set fixed height to enable scrolling
            container.style.maxHeight = '300px';
            container.style.overflowY = 'auto';
            // Add custom scrollbar styling for modern look
            container.style.cssText += 'scrollbar-width: thin; scrollbar-color: #0d6efd #f0f0f0;';
        }
    }

    // Gallery Modal Logic
    const galleryModal = document.getElementById('galleryModal');
    if (galleryModal) {
        galleryModal.addEventListener('show.bs.modal', function (event) {
            const triggerEl = event.relatedTarget;
            const type = triggerEl.getAttribute('data-type');
            const src = triggerEl.getAttribute('data-src');
            const title = triggerEl.getAttribute('data-title') || '';
            const wrapper = document.getElementById('modalContentWrapper');
            const caption = document.getElementById('modalCaption');

            wrapper.innerHTML = '';
            caption.textContent = title;

            if (type === 'image') {
                const img = document.createElement('img');
                img.src = src;
                img.className = 'img-fluid rounded shadow-lg';
                img.style.maxHeight = '85vh';
                img.style.objectFit = 'contain';
                wrapper.appendChild(img);
            } else if (type === 'video') {
                const video = document.createElement('video');
                video.src = src;
                video.controls = true;
                video.autoplay = true;
                video.className = 'img-fluid rounded shadow-lg';
                video.style.maxHeight = '85vh';
                video.style.maxWidth = '100%';
                wrapper.appendChild(video);
            }
        });

        // Stop video when modal closes
        galleryModal.addEventListener('hidden.bs.modal', function () {
            const wrapper = document.getElementById('modalContentWrapper');
            wrapper.innerHTML = ''; 
        });
    }

    // FAQ live search filter
    const faqSearchInput = document.getElementById('faqSearchInput');
    const faqNoResult = document.getElementById('faqNoResult');
    if (faqSearchInput) {
        faqSearchInput.addEventListener('input', function () {
            const query = this.value.trim().toLowerCase();
            const items = document.querySelectorAll('#faqAccordion .faq-item');
            let visibleCount = 0;

            items.forEach(item => {
                const text = item.textContent.toLowerCase();
                const matches = !query || text.includes(query);
                item.classList.toggle('d-none', !matches);
                if (matches) visibleCount++;
            });

            if (faqNoResult) {
                faqNoResult.classList.toggle('d-none', visibleCount > 0);
            }
        });
    }
});
</script>
@endsection