@extends('layouts.app')

@section('title', 'Buat Akun Peserta TOEFL')

@section('content')
    <style nonce="{{ $csp_nonce ?? '' }}">
        .review-field {
            transition: all 0.2s ease;
        }

        .review-field:hover {
            padding-left: 4px;
            color: #0d6efd !important;
        }

        .review-thumb-container {
            width: 100% !important;
            height: 160px !important;
            border: 2px solid #dee2e6 !important;
            border-radius: 10px !important;
            overflow: hidden !important;
            background-color: #f8f9fa !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            margin-bottom: 10px !important;
            position: relative !important;
            cursor: pointer !important;
            transition: all 0.25s ease !important;
        }

        .review-thumb-container:hover {
            border-color: #0d6efd !important;
            box-shadow: 0 0 15px rgba(13, 110, 253, 0.18) !important;
            transform: translateY(-2px);
        }

        .review-thumb-container img {
            max-width: 100% !important;
            max-height: 100% !important;
            width: auto !important;
            height: auto !important;
            object-fit: contain !important;
            display: block !important;
        }

        /* Live Camera Selfie Capture Widget */
        .selfie-stage-box {
            position: relative;
            width: 100%;
            max-width: 320px;
            aspect-ratio: 3 / 4;
            margin: 0 auto;
            border-radius: 1rem;
            overflow: hidden;
            background: #0f172a;
            border: 3px solid #cbd5e1;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.14);
        }

        .selfie-stage-box.camera-live {
            border-color: #0d6efd;
        }

        .selfie-stage-box video {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .selfie-stage-box video.mirrored {
            transform: scaleX(-1);
        }

        .selfie-face-guide {
            position: absolute;
            inset: 0;
            pointer-events: none;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }

        .selfie-face-oval {
            width: 62%;
            height: 60%;
            border: 2.5px dashed rgba(255, 255, 255, 0.9);
            border-radius: 50% 50% 46% 46%;
            box-shadow: 0 0 0 9999px rgba(15, 23, 42, 0.32);
        }

        .selfie-angle-pill {
            position: absolute;
            top: 0.65rem;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(15, 23, 42, 0.82);
            color: #ffffff;
            font-size: 0.78rem;
            font-weight: 700;
            padding: 0.3rem 0.8rem;
            border-radius: 9999px;
            white-space: nowrap;
            z-index: 4;
        }

        .selfie-camera-placeholder {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 1.25rem;
            color: #e2e8f0;
            background: linear-gradient(160deg, #1e293b 0%, #0f172a 100%);
            z-index: 5;
        }

        .selfie-slot-card {
            border: 2px solid #e2e8f0;
            border-radius: 0.9rem;
            background: #ffffff;
            padding: 0.65rem;
            transition: all 0.2s ease;
        }

        .selfie-slot-card.active-slot {
            border-color: #0d6efd;
            box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.14);
        }

        .selfie-slot-card.captured-slot {
            border-color: #10b981;
            background: #f0fdf4;
        }

        .selfie-slot-preview {
            width: 100%;
            aspect-ratio: 3 / 4;
            border-radius: 0.65rem;
            overflow: hidden;
            background: #f1f5f9;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #94a3b8;
            cursor: pointer;
            margin-bottom: 0.5rem;
        }

        .selfie-slot-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .phase-banner {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.75rem;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 1rem;
            padding: 0.85rem 1.25rem;
            margin-bottom: 1.5rem;
        }

        .phase-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.4rem 0.9rem;
            border-radius: 9999px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .phase-pill.active {
            background: #0d6efd;
            color: #ffffff;
        }

        .phase-pill.upcoming {
            background: #f1f5f9;
            color: #64748b;
        }

        /* Interactive 5-step stepper */
        .wizard-stepper {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 0.5rem;
            margin-bottom: 1rem;
        }

        .wizard-step-item {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 0.75rem;
            padding: 0.6rem 0.4rem;
            text-align: center;
            transition: all 0.2s ease;
            cursor: default;
        }

        .wizard-step-item.clickable {
            cursor: pointer;
        }

        .wizard-step-item.clickable:hover {
            border-color: #0d6efd;
            background: #eff6ff;
        }

        .wizard-step-item.active {
            background: #0d6efd;
            border-color: #0d6efd;
            color: #ffffff;
            box-shadow: 0 6px 14px rgba(13, 110, 253, 0.22);
        }

        .wizard-step-item.completed {
            background: #ecfdf5;
            border-color: #10b981;
            color: #065f46;
        }

        .wizard-step-num {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 26px;
            height: 26px;
            border-radius: 50%;
            font-weight: 700;
            font-size: 0.8rem;
            margin-bottom: 0.2rem;
            background: rgba(15, 23, 42, 0.08);
        }

        .wizard-step-item.active .wizard-step-num {
            background: rgba(255, 255, 255, 0.25);
            color: #ffffff;
        }

        .wizard-step-item.completed .wizard-step-num {
            background: #10b981;
            color: #ffffff;
        }

        .wizard-step-label {
            display: block;
            font-size: 0.75rem;
            font-weight: 600;
            line-height: 1.15;
        }

        @media (max-width: 576px) {
            .wizard-step-label {
                font-size: 0.65rem;
            }
            .wizard-step-item {
                padding: 0.45rem 0.2rem;
            }
        }

        .upload-preview-box img {
            max-width: 100%;
            max-height: 160px;
            border-radius: 0.5rem;
            border: 1px solid #cbd5e1;
            object-fit: contain;
            cursor: pointer;
            transition: transform 0.2s ease;
        }

        .upload-preview-box img:hover {
            transform: scale(1.02);
        }

        /* Participant Type Selector Cards */
        .participant-type-card {
            display: block;
            border: 2px solid #e2e8f0;
            border-radius: 1rem;
            padding: 1rem 1.25rem;
            background: #ffffff;
            cursor: pointer;
            transition: all 0.2s ease;
            height: 100%;
        }

        .participant-type-card:hover {
            border-color: #93c5fd;
            background: #f8fbff;
        }

        .participant-type-radio:checked + .participant-type-card {
            border-color: #0d6efd;
            background: #eff6ff;
            box-shadow: 0 6px 16px rgba(13, 110, 253, 0.14);
        }

        .participant-type-icon {
            width: 44px;
            height: 44px;
            border-radius: 0.75rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            background: #e2e8f0;
            color: #475569;
            flex-shrink: 0;
            transition: all 0.2s ease;
        }

        .participant-type-radio:checked + .participant-type-card .participant-type-icon {
            background: #0d6efd;
            color: #ffffff;
        }

        /* Interactive Password Strength & Checklist Widget */
        .pw-checker-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 0.85rem;
            padding: 0.9rem 1rem;
            margin-top: 0.65rem;
            transition: border-color 0.25s ease, background-color 0.25s ease;
        }

        .pw-checker-card.is-all-valid {
            background: #f0fdf4;
            border-color: #86efac;
        }

        .pw-strength-segments {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 0.3rem;
            margin: 0.45rem 0 0.7rem;
        }

        .pw-segment {
            height: 6px;
            border-radius: 9999px;
            background: #e2e8f0;
            transition: background-color 0.25s ease, transform 0.2s ease;
        }

        .pw-segment.filled-weak { background: #ef4444; }
        .pw-segment.filled-fair { background: #f59e0b; }
        .pw-segment.filled-good { background: #3b82f6; }
        .pw-segment.filled-strong { background: #10b981; }

        .pw-rules-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.4rem 0.75rem;
            list-style: none;
            padding: 0;
            margin: 0;
        }

        @media (max-width: 576px) {
            .pw-rules-grid {
                grid-template-columns: 1fr;
            }
        }

        .pw-rule-item {
            display: flex;
            align-items: center;
            gap: 0.45rem;
            font-size: 0.8rem;
            color: #64748b;
            transition: color 0.2s ease, transform 0.2s ease;
        }

        .pw-rule-item.met {
            color: #15803d;
            font-weight: 600;
        }

        .pw-rule-item.met i {
            color: #16a34a;
            transform: scale(1.1);
        }

        .pw-rule-item i {
            font-size: 0.85rem;
            transition: transform 0.2s ease, color 0.2s ease;
        }
    </style>

    <div class="py-2">
        <div class="row justify-content-center mb-3">
            <div class="col-lg-10 text-center text-md-start">
                <h1 class="fw-bold text-primary mb-1">Buat Akun Peserta TOEFL</h1>
                <p class="text-muted mb-0">Lengkapi data diri, data akademik, dan berkas identitas untuk membuat akun terlebih dahulu sebelum mendaftar jadwal tes.</p>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-10">
                <!-- 2-Phase Flow Indicator -->
                <div class="phase-banner shadow-sm">
                    <span class="phase-pill active">
                        <i class="fas fa-user-plus"></i> Tahap 1: Buat Akun
                    </span>
                    <i class="fas fa-arrow-right text-muted d-none d-sm-inline"></i>
                    <span class="phase-pill upcoming">
                        <i class="fas fa-calendar-check"></i> Tahap 2: Pilih Jadwal &amp; Upload Bukti Bayar
                    </span>
                    <span class="ms-md-auto small text-muted">
                        Sudah punya akun? <a href="{{ route('participant.login') }}" class="fw-semibold text-decoration-none">Masuk di sini</a>
                    </span>
                </div>

                @if(session('intended_schedule_id'))
                    <div class="alert alert-info border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center gap-2">
                        <i class="fas fa-calendar-alt text-primary"></i>
                        <div class="small">
                            Jadwal ujian yang Anda pilih dari beranda sudah disimpan. Selesaikan pembuatan akun terlebih dahulu, lalu lanjutkan ke <strong>Daftar Tes</strong>.
                        </div>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-warning border-0 shadow-sm rounded-3 mb-4 d-flex align-items-start gap-2">
                        <i class="fas fa-info-circle mt-1 text-warning"></i>
                        <div class="small">
                            <strong>Catatan:</strong> Karena alasan keamanan browser, silakan pilih ulang berkas Pas Foto dan KTP di
                            <strong>Langkah 3 (Identitas)</strong> sebelum mengirim ulang formulir.
                        </div>
                    </div>
                @endif

                <div id="wizardClientAlert" class="alert alert-danger border-0 shadow-sm rounded-3 mb-4 d-none" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i><span id="wizardClientAlertText"></span>
                </div>

                <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="card-header bg-white border-bottom p-4">
                        <!-- Stepper Indicator -->
                        <div class="wizard-stepper" id="wizardStepper" role="tablist" aria-label="Tahapan Pembuatan Akun">
                            <button type="button" class="wizard-step-item active" data-target-step="1">
                                <span class="wizard-step-num">1</span>
                                <span class="wizard-step-label">Data Diri</span>
                            </button>
                            <button type="button" class="wizard-step-item" data-target-step="2">
                                <span class="wizard-step-num">2</span>
                                <span class="wizard-step-label" id="stepperStep2Label">Akademik</span>
                            </button>
                            <button type="button" class="wizard-step-item" data-target-step="3">
                                <span class="wizard-step-num">3</span>
                                <span class="wizard-step-label">Foto &amp; KTP</span>
                            </button>
                            <button type="button" class="wizard-step-item" data-target-step="4">
                                <span class="wizard-step-num">4</span>
                                <span class="wizard-step-label">Akun</span>
                            </button>
                            <button type="button" class="wizard-step-item" data-target-step="5">
                                <span class="wizard-step-num">5</span>
                                <span class="wizard-step-label">Review</span>
                            </button>
                        </div>
                        <div class="progress" style="height: 6px;">
                            <div class="progress-bar" id="progressBar" role="progressbar" style="width: 20%"
                                aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>

                    <div class="card-body p-4 p-md-5">
                        <form action="{{ route('participant.register') }}" method="POST" enctype="multipart/form-data"
                            id="registrationForm">
                            @csrf

                            <!-- Step 1: Data Diri -->
                            <div id="step1" class="form-step">
                                <h4 class="mb-3 fw-bold">1. Informasi Data Diri</h4>

                                <!-- Participant Type Selector -->
                                @php
                                    $selectedType = old('participant_type', 'mahasiswa');
                                @endphp
                                <div class="mb-4">
                                    <label class="form-label fw-semibold d-block mb-2">
                                        Jenis Peserta <span class="text-danger">*</span>
                                    </label>
                                    <div class="row g-3">
                                        <div class="col-12 col-sm-6">
                                            <input type="radio" class="btn-check participant-type-radio"
                                                name="participant_type" id="type_mahasiswa" value="mahasiswa"
                                                {{ $selectedType === 'mahasiswa' ? 'checked' : '' }} required>
                                            <label class="participant-type-card" for="type_mahasiswa">
                                                <div class="d-flex align-items-center gap-3">
                                                    <span class="participant-type-icon">
                                                        <i class="fas fa-user-graduate"></i>
                                                    </span>
                                                    <div>
                                                        <div class="fw-bold text-dark">Mahasiswa UHO</div>
                                                        <div class="small text-muted">Menggunakan NIM, Fakultas &amp; Prodi</div>
                                                    </div>
                                                </div>
                                            </label>
                                        </div>
                                        <div class="col-12 col-sm-6">
                                            <input type="radio" class="btn-check participant-type-radio"
                                                name="participant_type" id="type_umum" value="umum"
                                                {{ $selectedType === 'umum' ? 'checked' : '' }} required>
                                            <label class="participant-type-card" for="type_umum">
                                                <div class="d-flex align-items-center gap-3">
                                                    <span class="participant-type-icon">
                                                        <i class="fas fa-user-tie"></i>
                                                    </span>
                                                    <div>
                                                        <div class="fw-bold text-dark">Peserta Umum</div>
                                                        <div class="small text-muted">Alumni / Instansi / Masyarakat Umum (NIK)</div>
                                                    </div>
                                                </div>
                                            </label>
                                        </div>
                                    </div>
                                    @error('participant_type')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="row">
                                    <div class="col-md-6" id="nimInputCol">
                                        <div class="mb-3">
                                            <label for="nim" class="form-label fw-semibold">
                                                <span id="nimFieldLabel">NIM (Nomor Induk Mahasiswa)</span> <span class="text-danger">*</span>
                                            </label>
                                            <input type="text" class="form-control font-monospace text-uppercase @error('nim') is-invalid @enderror"
                                                id="nim" name="nim" value="{{ old('nim') }}" required
                                                placeholder="Contoh: B1B122001" maxlength="30" autocomplete="off">
                                            @error('nim')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <div id="nimSmartFeedback" class="small mt-1"></div>
                                            <div class="form-text" id="nimFieldHelp">
                                                Masukkan NIM aktif tanpa spasi (umumnya 9 karakter, mis. <code>B1B122001</code>).
                                                <a href="https://pddikti.kemdiktisaintek.go.id/" target="_blank" rel="noopener noreferrer" class="text-decoration-none fw-semibold">
                                                    Cek NIM di PDDIKTI <i class="fas fa-external-link-alt" style="font-size: 0.72rem;"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6" id="nimConfirmCol">
                                        <div class="mb-3">
                                            <label for="nim_confirmation" class="form-label fw-semibold">
                                                Konfirmasi NIM (Ketik Ulang) <span class="text-danger">*</span>
                                            </label>
                                            <input type="text" class="form-control font-monospace text-uppercase @error('nim_confirmation') is-invalid @enderror"
                                                id="nim_confirmation" name="nim_confirmation" value="{{ old('nim_confirmation') }}" required
                                                placeholder="Ketik ulang NIM Anda tanpa copy-paste" maxlength="30" autocomplete="off">
                                            @error('nim_confirmation')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <div id="nimConfirmFeedback" class="small mt-1"></div>
                                            <div class="form-text">Ketik ulang secara manual untuk memastikan tidak ada salah ketik angka/huruf.</div>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label for="name" class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
                                                value="{{ old('name') }}" required placeholder="Contoh: Budi Santoso">
                                            @error('name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <div class="form-text">Nama lengkap sesuai identitas resmi / PDDIKTI / ijazah</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="gender" class="form-label fw-semibold">Jenis Kelamin <span class="text-danger">*</span></label>
                                            <select class="form-select @error('gender') is-invalid @enderror" id="gender" name="gender" required>
                                                <option value="">Pilih Jenis Kelamin</option>
                                                <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Laki-laki</option>
                                                <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Perempuan</option>
                                            </select>
                                            @error('gender')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="birth_place" class="form-label fw-semibold">Tempat Lahir <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control @error('birth_place') is-invalid @enderror" id="birth_place" name="birth_place"
                                                value="{{ old('birth_place') }}" required placeholder="Contoh: Kendari">
                                            @error('birth_place')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="birth_date" class="form-label fw-semibold">Tanggal Lahir <span class="text-danger">*</span></label>
                                            <input type="date" class="form-control @error('birth_date') is-invalid @enderror" id="birth_date" name="birth_date"
                                                value="{{ old('birth_date') }}" max="{{ date('Y-m-d') }}" required>
                                            @error('birth_date')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="email" class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email"
                                                value="{{ old('email') }}" required placeholder="contoh@email.com">
                                            @error('email')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <div class="form-text">Email aktif yang dapat dihubungi</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="phone" class="form-label fw-semibold">Nomor WhatsApp Aktif <span class="text-danger">*</span></label>
                                            <input type="text" inputmode="numeric" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone"
                                                value="{{ old('phone') }}" required placeholder="Contoh: 081234567890">
                                            @error('phone')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <div class="form-text">Nomor WhatsApp aktif untuk komunikasi</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end mt-4">
                                    <button type="button" class="btn btn-primary rounded-pill px-4 btn-next" data-step="1">
                                        <span id="step1NextLabel">Lanjut ke Informasi Akademik</span> <i class="fas fa-arrow-right ms-1"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Step 2: Informasi Akademik / Instansi -->
                            <div id="step2" class="form-step" style="display: none;">
                                <div id="studentAcademicSection">
                                    <h4 class="mb-3 fw-bold">2. Informasi Akademik</h4>
                                    <p class="text-muted small mb-3">Data fakultas dan program studi digunakan untuk penentuan jenjang tes dan passing grade sertifikat Anda.</p>

                                    <div id="nimPrefixAutoBanner" class="alert alert-success bg-success bg-opacity-10 border-0 rounded-3 small py-2 px-3 mb-3 d-none">
                                        <i class="fas fa-magic me-1 text-success"></i>
                                        <span id="nimPrefixAutoText"></span>
                                    </div>

                                    <div id="nimPrefixMismatchAlert" class="alert alert-danger border-danger rounded-3 small py-3 px-3 mb-3 d-none">
                                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                                            <div>
                                                <i class="fas fa-ban me-1 text-danger"></i>
                                                <span id="nimPrefixMismatchText"></span>
                                            </div>
                                            <div class="d-flex flex-wrap gap-2">
                                                <button type="button" class="btn btn-sm btn-primary rounded-pill px-3 d-none" id="btnAutoFixProdiFromNim">
                                                    <i class="fas fa-magic me-1"></i><span id="btnAutoFixProdiLabel">Pilih Prodi Sesuai NIM</span>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-3 btn-jump-step" data-jump-step="1">
                                                    <i class="fas fa-edit me-1"></i>Perbaiki NIM
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="faculty_id" class="form-label fw-semibold">Fakultas <span class="text-danger">*</span></label>
                                                <select class="form-select @error('faculty_id') is-invalid @enderror" id="faculty_id" name="faculty_id" required>
                                                    <option value="">Pilih Fakultas</option>
                                                    @foreach($faculties as $faculty)
                                                        <option value="{{ $faculty->id }}" {{ old('faculty_id') == $faculty->id ? 'selected' : '' }}>
                                                            {{ $faculty->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('faculty_id')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="study_program_id" class="form-label fw-semibold">Program Studi <span class="text-danger">*</span></label>
                                                <select class="form-select @error('study_program_id') is-invalid @enderror" id="study_program_id" name="study_program_id" required>
                                                    <option value="">Pilih Program Studi</option>
                                                    @foreach($studyPrograms as $program)
                                                        <option value="{{ $program->id }}" {{ old('study_program_id') == $program->id ? 'selected' : '' }}
                                                            data-faculty-id="{{ $program->faculty_id }}"
                                                            data-nim-prefix="{{ $program->nim_prefix ?? '' }}">
                                                            {{ $program->name }} ({{ $program->level }})
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('study_program_id')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div id="generalInstitutionSection" style="display: none;">
                                    <h4 class="mb-3 fw-bold">2. Informasi Instansi / Asal Peserta Umum</h4>
                                    <div class="alert alert-info border-0 bg-info bg-opacity-10 rounded-3 small mb-4">
                                        <i class="fas fa-info-circle me-1 text-primary"></i>
                                        Sebagai <strong>Peserta Umum</strong>, Anda tidak perlu memilih Fakultas atau Program Studi UHO.
                                    </div>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="institution" class="form-label fw-semibold">Asal Instansi / Universitas / Pekerjaan <span class="text-muted fw-normal">(Opsional)</span></label>
                                                <input type="text" class="form-control @error('institution') is-invalid @enderror"
                                                    id="institution" name="institution" value="{{ old('institution') }}"
                                                    placeholder="Contoh: Alumni UHO / Pemprov Sultra / Umum" maxlength="255">
                                                @error('institution')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                                <div class="form-text">Jika dikosongkan, akan tercatat sebagai <strong>Umum</strong>.</div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="test_purpose" class="form-label fw-semibold">Keperluan Tes <span class="text-danger">*</span></label>
                                                <select class="form-select @error('test_purpose') is-invalid @enderror" id="test_purpose" name="test_purpose">
                                                    <option value="">-- Pilih Keperluan Tes --</option>
                                                    <option value="Melamar Kerja / CPNS / BUMN" {{ old('test_purpose') === 'Melamar Kerja / CPNS / BUMN' ? 'selected' : '' }}>Melamar Kerja / CPNS / BUMN</option>
                                                    <option value="Beasiswa / Studi Lanjut" {{ old('test_purpose') === 'Beasiswa / Studi Lanjut' ? 'selected' : '' }}>Beasiswa / Studi Lanjut</option>
                                                    <option value="Sertifikasi Dosen" {{ old('test_purpose') === 'Sertifikasi Dosen' ? 'selected' : '' }}>Sertifikasi Dosen</option>
                                                    <option value="Lainnya" {{ old('test_purpose') === 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                                                </select>
                                                @error('test_purpose')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                                <div class="form-text">Pilih tujuan penggunaan sertifikat TOEFL Anda.</div>
                                            </div>
                                        </div>
                                        <div class="col-md-12 {{ old('test_purpose') === 'Lainnya' ? '' : 'd-none' }}" id="testPurposeOtherWrapper">
                                            <div class="mb-3">
                                                <label for="test_purpose_other" class="form-label fw-semibold">Sebutkan Keperluan Tes Lainnya <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control @error('test_purpose_other') is-invalid @enderror"
                                                    id="test_purpose_other" name="test_purpose_other" value="{{ old('test_purpose_other') }}"
                                                    placeholder="Contoh: Persyaratan Kenaikan Jabatan / Evaluasi Kemampuan Bahasa Inggris" maxlength="255">
                                                @error('test_purpose_other')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between mt-4">
                                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4 btn-prev" data-step="2">
                                        <i class="fas fa-arrow-left me-1"></i>Kembali
                                    </button>
                                    <button type="button" class="btn btn-primary rounded-pill px-4 btn-next" id="btn-next-step-2" data-step="2">
                                        Lanjut ke Foto &amp; KTP <i class="fas fa-arrow-right ms-1"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Step 3: Dokumen Identitas (Selfie Kamera 3 Sudut & KTP) -->
                            <div id="step3" class="form-step" style="display: none;">
                                <h4 class="mb-2 fw-bold">3. Ambil Pas Foto Selfie (3 Sudut) &amp; Unggah KTP</h4>
                                <p class="text-muted small mb-4">
                                    Berlaku untuk <strong>semua peserta</strong> (Umum, D3, S1, S2, dan S3). Pas foto diambil langsung dari <strong>kamera HP / laptop</strong> Anda untuk verifikasi identitas dan ditampilkan pada <strong>Kartu Tes Peserta</strong>. <strong>Bukti pembayaran akan diunggah pada tahap Daftar Tes</strong> setelah akun dibuat.
                                </p>

                                <!-- Selfie 3 Sudut Kamera Section -->
                                <div class="p-3 p-md-4 border rounded-4 bg-light bg-opacity-50 mb-4">
                                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                                        <div>
                                            <h5 class="fw-bold mb-1 text-dark">
                                                <i class="fas fa-camera text-primary me-2"></i>Pas Foto Selfie Kamera (3 Sudut Wajib) <span class="text-danger">*</span>
                                            </h5>
                                            <p class="small text-muted mb-0">Ambil foto wajah <strong>Tampak Muka Depan</strong>, <strong>Samping Kiri</strong>, dan <strong>Samping Kanan</strong> dengan pencahayaan terang dan tanpa masker/kacamata hitam.</p>
                                        </div>
                                        <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-2 fw-semibold" id="selfieProgressBadge">
                                            0 / 3 Foto Tersimpan
                                        </span>
                                    </div>

                                    @if($errors->has('photo') || $errors->has('photo_front_data') || $errors->has('photo_left') || $errors->has('photo_left_data') || $errors->has('photo_right') || $errors->has('photo_right_data'))
                                        <div class="alert alert-danger py-2 px-3 small rounded-3 mb-3">
                                            <i class="fas fa-exclamation-circle me-1"></i>
                                            {{ $errors->first('photo') ?: ($errors->first('photo_front_data') ?: ($errors->first('photo_left') ?: ($errors->first('photo_left_data') ?: ($errors->first('photo_right') ?: $errors->first('photo_right_data'))))) }}
                                        </div>
                                    @endif

                                    <div id="selfieClientError" class="alert alert-danger py-2 px-3 small rounded-3 mb-3 d-none">
                                        <i class="fas fa-exclamation-triangle me-1"></i><span id="selfieClientErrorText"></span>
                                    </div>

                                    <div id="cameraErrorAlert" class="alert alert-warning py-2 px-3 small rounded-3 mb-3 d-none">
                                        <i class="fas fa-video-slash me-1"></i><span id="cameraErrorText"></span>
                                    </div>

                                    <!-- Hidden Base64 Inputs populated by live camera capture -->
                                    <input type="hidden" name="photo_front_data" id="photo_front_data" value="{{ old('photo_front_data') }}">
                                    <input type="hidden" name="photo_left_data" id="photo_left_data" value="{{ old('photo_left_data') }}">
                                    <input type="hidden" name="photo_right_data" id="photo_right_data" value="{{ old('photo_right_data') }}">

                                    <div class="row g-4 align-items-start">
                                        <!-- Live Camera Viewport -->
                                        <div class="col-lg-5 text-center">
                                            <div class="selfie-stage-box mb-3" id="selfieStageBox">
                                                <span class="selfie-angle-pill" id="selfieActiveAnglePill">1/3: Tampak Muka Depan</span>
                                                <video id="selfieVideo" class="mirrored" autoplay playsinline muted></video>
                                                <div class="selfie-face-guide d-none" id="selfieFaceGuide">
                                                    <div class="selfie-face-oval"></div>
                                                </div>
                                                <div class="selfie-camera-placeholder" id="selfieCameraPlaceholder">
                                                    <i class="fas fa-camera fa-3x text-primary mb-3"></i>
                                                    <div class="fw-bold mb-1">Kamera Belum Aktif</div>
                                                    <p class="small opacity-75 mb-3">Klik tombol di bawah untuk mengaktifkan kamera HP/Laptop Anda.</p>
                                                    <button type="button" class="btn btn-primary rounded-pill px-4 fw-semibold" id="btnStartCameraOverlay">
                                                        <i class="fas fa-video me-1"></i>Aktifkan Kamera
                                                    </button>
                                                </div>
                                            </div>

                                            <div class="small fw-semibold text-primary mb-2" id="selfieInstructionText">
                                                Hadap lurus ke kamera, wajah dan bahu terlihat jelas di dalam bingkai.
                                            </div>

                                            <div class="d-flex flex-wrap justify-content-center gap-2">
                                                <button type="button" class="btn btn-primary rounded-pill px-4 fw-semibold d-none" id="btnCaptureSelfie">
                                                    <i class="fas fa-camera me-1"></i><span id="btnCaptureLabel">Ambil Foto Depan</span>
                                                </button>
                                                <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3 d-none" id="btnSwitchCamera" title="Ganti Kamera Depan/Belakang">
                                                    <i class="fas fa-sync-alt me-1"></i>Ganti Kamera
                                                </button>
                                                <button type="button" class="btn btn-outline-danger btn-sm rounded-pill px-3 d-none" id="btnStopCamera">
                                                    <i class="fas fa-stop me-1"></i>Tutup Kamera
                                                </button>
                                            </div>

                                            <canvas id="selfieCaptureCanvas" width="480" height="640" class="d-none"></canvas>
                                        </div>

                                        <!-- 3 Angle Captured Preview Cards -->
                                        <div class="col-lg-7">
                                            <div class="row g-3">
                                                <div class="col-4">
                                                    <div class="selfie-slot-card active-slot h-100" id="slot_card_front" data-angle="front">
                                                        <div class="selfie-slot-preview" id="slot_preview_front" title="Klik untuk perbesar">
                                                            <i class="fas fa-user fa-2x mb-1"></i>
                                                            <span style="font-size: 0.7rem;">Belum diambil</span>
                                                        </div>
                                                        <div class="text-center">
                                                            <div class="fw-bold small text-dark mb-1">1. Muka Depan</div>
                                                            <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill d-block mb-2" style="font-size: 0.68rem;" id="slot_status_front">Wajib</span>
                                                            <button type="button" class="btn btn-sm btn-outline-primary w-100 rounded-pill py-1 btn-select-angle" data-angle="front" style="font-size: 0.75rem;">
                                                                <i class="fas fa-camera me-1"></i><span id="slot_btn_front">Ambil</span>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-4">
                                                    <div class="selfie-slot-card h-100" id="slot_card_left" data-angle="left">
                                                        <div class="selfie-slot-preview" id="slot_preview_left" title="Klik untuk perbesar">
                                                            <i class="fas fa-arrow-left fa-2x mb-1"></i>
                                                            <span style="font-size: 0.7rem;">Belum diambil</span>
                                                        </div>
                                                        <div class="text-center">
                                                            <div class="fw-bold small text-dark mb-1">2. Samping Kiri</div>
                                                            <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill d-block mb-2" style="font-size: 0.68rem;" id="slot_status_left">Wajib</span>
                                                            <button type="button" class="btn btn-sm btn-outline-primary w-100 rounded-pill py-1 btn-select-angle" data-angle="left" style="font-size: 0.75rem;">
                                                                <i class="fas fa-camera me-1"></i><span id="slot_btn_left">Ambil</span>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-4">
                                                    <div class="selfie-slot-card h-100" id="slot_card_right" data-angle="right">
                                                        <div class="selfie-slot-preview" id="slot_preview_right" title="Klik untuk perbesar">
                                                            <i class="fas fa-arrow-right fa-2x mb-1"></i>
                                                            <span style="font-size: 0.7rem;">Belum diambil</span>
                                                        </div>
                                                        <div class="text-center">
                                                            <div class="fw-bold small text-dark mb-1">3. Samping Kanan</div>
                                                            <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill d-block mb-2" style="font-size: 0.68rem;" id="slot_status_right">Wajib</span>
                                                            <button type="button" class="btn btn-sm btn-outline-primary w-100 rounded-pill py-1 btn-select-angle" data-angle="right" style="font-size: 0.75rem;">
                                                                <i class="fas fa-camera me-1"></i><span id="slot_btn_right">Ambil</span>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Fallback Camera Input for devices/browsers without live getUserMedia -->
                                            <div id="cameraFallbackSection" class="mt-3 p-3 bg-white border rounded-3 d-none">
                                                <div class="small fw-bold text-dark mb-2">
                                                    <i class="fas fa-mobile-alt text-primary me-1"></i>Mode Kamera Langsung Perangkat (Alternatif)
                                                </div>
                                                <div class="row g-2">
                                                    <div class="col-md-4">
                                                        <label for="photo" class="form-label small fw-semibold mb-1">1. Muka Depan</label>
                                                        <input type="file" class="form-control form-control-sm fallback-selfie-input" id="photo" name="photo"
                                                            accept="image/jpeg,image/jpg,image/png" capture="user" data-angle="front">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label for="photo_left" class="form-label small fw-semibold mb-1">2. Samping Kiri</label>
                                                        <input type="file" class="form-control form-control-sm fallback-selfie-input" id="photo_left" name="photo_left"
                                                            accept="image/jpeg,image/jpg,image/png" capture="user" data-angle="left">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label for="photo_right" class="form-label small fw-semibold mb-1">3. Samping Kanan</label>
                                                        <input type="file" class="form-control form-control-sm fallback-selfie-input" id="photo_right" name="photo_right"
                                                            accept="image/jpeg,image/jpg,image/png" capture="user" data-angle="right">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="alert alert-info border-0 bg-info bg-opacity-10 rounded-3 small mt-3 mb-0 py-2 px-3">
                                                <i class="fas fa-info-circle text-primary me-1"></i>
                                                Ketiga foto selfie ini digunakan untuk verifikasi identitas peserta dan akan dicetak pada <strong>Kartu Tes Peserta</strong>.
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- KTP Upload Section -->
                                <div class="p-3 p-md-4 border rounded-4 bg-light bg-opacity-50">
                                    <label for="ktp" class="form-label fw-semibold">
                                        <i class="fas fa-id-card text-primary me-1"></i>Unggah KTP / Kartu Identitas <span class="text-danger">*</span>
                                    </label>
                                    <input type="file" class="form-control @error('ktp') is-invalid @enderror"
                                        id="ktp" name="ktp" accept="image/jpeg,image/jpg,image/png" required>
                                    @error('ktp')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">Pastikan foto KTP jelas dan terbaca (format JPG/PNG, maks 1MB).</div>
                                    <div id="ktp_preview" class="mt-2 upload-preview-box"></div>
                                </div>

                                <div class="d-flex justify-content-between mt-4">
                                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4 btn-prev" data-step="3">
                                        <i class="fas fa-arrow-left me-1"></i>Kembali
                                    </button>
                                    <button type="button" class="btn btn-primary rounded-pill px-4 btn-next" data-step="3">
                                        Lanjut ke Akun <i class="fas fa-arrow-right ms-1"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Step 4: Informasi Akun -->
                            <div id="step4" class="form-step" style="display: none;">
                                <h4 class="mb-1 fw-bold">4. Informasi Akun &amp; Buat Kata Sandi</h4>
                                <p class="text-muted small mb-4">Nama pengguna otomatis menggunakan <strong>NIM</strong> (Mahasiswa D3, S1, S2, S3) atau <strong>NIK</strong> (Peserta Umum). Anda cukup membuat kata sandi untuk masuk ke Portal Peserta.</p>

                                <div class="row g-4 align-items-stretch">
                                    <!-- Kolom Kiri: Form Username (Otomatis NIM/NIK), Kata Sandi, Konfirmasi -->
                                    <div class="col-lg-6 d-flex flex-column gap-3">
                                        <div>
                                            <label for="username" class="form-label fw-semibold">
                                                <span id="usernameFieldLabel">Nama Pengguna (Otomatis NIM)</span> <span class="text-danger">*</span>
                                            </label>
                                            <div class="input-group has-validation">
                                                <span class="input-group-text bg-light text-primary"><i class="fas fa-id-badge"></i></span>
                                                <input type="text" class="form-control bg-light fw-bold font-monospace text-primary @error('username') is-invalid @enderror"
                                                    id="username" name="username" value="{{ old('nim') }}" required readonly
                                                    placeholder="Otomatis terisi dari NIM / NIK Anda" autocomplete="username">
                                                @error('username')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <div class="form-text" id="usernameAutoHelp">Otomatis menggunakan <strong>NIM</strong> Anda dari Tahap 1. Tidak perlu membuat username baru.</div>
                                            <div id="username-availability-feedback" class="mt-1 small"></div>
                                        </div>

                                        <div>
                                            <div class="d-flex justify-content-between align-items-center mb-1">
                                                <label for="password" class="form-label fw-semibold mb-0">
                                                    Kata Sandi <span class="text-danger">*</span>
                                                </label>
                                                <div class="d-flex gap-1">
                                                    <button type="button" class="btn btn-sm btn-outline-primary rounded-pill py-0 px-2"
                                                        style="font-size: 0.78rem;" id="generatePasswordBtn">
                                                        <i class="fas fa-magic me-1"></i>Buat Otomatis
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill py-0 px-2 d-none"
                                                        style="font-size: 0.78rem;" id="copyPasswordBtn">
                                                        <i class="fas fa-copy me-1"></i>Salin
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="input-group has-validation">
                                                <span class="input-group-text bg-light text-muted"><i class="fas fa-lock"></i></span>
                                                <input type="password"
                                                    class="form-control @error('password') is-invalid @enderror"
                                                    id="password" name="password" required
                                                    placeholder="Minimal 12 karakter" autocomplete="new-password">
                                                <button class="btn btn-outline-secondary" type="button" id="togglePassword"
                                                    aria-label="Tampilkan atau sembunyikan kata sandi">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                @error('password')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div>
                                            <label for="password_confirmation" class="form-label fw-semibold">
                                                Konfirmasi Kata Sandi <span class="text-danger">*</span>
                                            </label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-light text-muted"><i class="fas fa-check-double"></i></span>
                                                <input type="password" class="form-control" id="password_confirmation"
                                                    name="password_confirmation" required placeholder="Ketik ulang kata sandi"
                                                    autocomplete="new-password">
                                                <button class="btn btn-outline-secondary" type="button" id="toggleConfirmPassword"
                                                    aria-label="Tampilkan atau sembunyikan konfirmasi kata sandi">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </div>
                                            <div id="password-match-feedback" class="small mt-1 collapse"></div>
                                        </div>
                                    </div>

                                    <!-- Kolom Kanan: Panel Interaktif Kekuatan & Syarat Kata Sandi -->
                                    <div class="col-lg-6">
                                        <div class="pw-checker-card h-100 mt-0 d-flex flex-column justify-content-between" id="pwCheckerCard">
                                            <div>
                                                <div class="d-flex justify-content-between align-items-center mb-1">
                                                    <span class="fw-bold text-dark small">
                                                        <i class="fas fa-shield-alt text-primary me-1"></i>Syarat &amp; Kekuatan Kata Sandi
                                                    </span>
                                                    <span class="badge bg-secondary rounded-pill" id="pwStrengthBadge">Belum diisi</span>
                                                </div>
                                                <div class="pw-strength-segments" aria-hidden="true">
                                                    <div class="pw-segment" data-seg="1"></div>
                                                    <div class="pw-segment" data-seg="2"></div>
                                                    <div class="pw-segment" data-seg="3"></div>
                                                    <div class="pw-segment" data-seg="4"></div>
                                                    <div class="pw-segment" data-seg="5"></div>
                                                </div>
                                                <ul class="pw-rules-grid mt-3" id="pwRulesList">
                                                    <li class="pw-rule-item" data-rule="length" style="grid-column: 1 / -1;">
                                                        <i class="far fa-circle"></i>
                                                        <span>Minimal 12 karakter (<span id="pwCharCount">0</span>/12)</span>
                                                    </li>
                                                    <li class="pw-rule-item" data-rule="upper">
                                                        <i class="far fa-circle"></i>
                                                        <span>Huruf besar (<code>A-Z</code>)</span>
                                                    </li>
                                                    <li class="pw-rule-item" data-rule="lower">
                                                        <i class="far fa-circle"></i>
                                                        <span>Huruf kecil (<code>a-z</code>)</span>
                                                    </li>
                                                    <li class="pw-rule-item" data-rule="digit">
                                                        <i class="far fa-circle"></i>
                                                        <span>Angka (<code>0-9</code>)</span>
                                                    </li>
                                                    <li class="pw-rule-item" data-rule="symbol">
                                                        <i class="far fa-circle"></i>
                                                        <span>Simbol (<code>@$!%*?&amp;</code>)</span>
                                                    </li>
                                                </ul>
                                                <div id="pwInvalidCharAlert" class="small text-danger mt-2 d-none">
                                                    <i class="fas fa-exclamation-triangle me-1"></i>
                                                    <span id="pwInvalidCharText"></span>
                                                </div>
                                            </div>
                                            <div class="border-top pt-2 mt-3 small text-muted">
                                                <i class="fas fa-lightbulb text-warning me-1"></i>
                                                Tips: Gunakan tombol <strong>Buat Otomatis</strong> lalu <strong>Salin</strong> agar kata sandi langsung memenuhi semua syarat keamanan.
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between mt-4">
                                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4 btn-prev" data-step="4">
                                        <i class="fas fa-arrow-left me-1"></i>Kembali
                                    </button>
                                    <button type="button" class="btn btn-primary rounded-pill px-4 btn-next" id="btn-next-step-4" data-step="4">
                                        Lanjut ke Review Data <i class="fas fa-arrow-right ms-1"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Step 5: Review & Konfirmasi -->
                            <div id="step5" class="form-step" style="display: none;">
                                <h4 class="mb-2 text-primary fw-bold"><i class="fas fa-check-circle me-2"></i>5. Review Kebenaran Data</h4>
                                <p class="text-muted mb-4">Pastikan seluruh data diri dan akademik Anda sudah benar sebelum membuat akun. Setelah akun dibuat, Anda akan langsung diarahkan untuk memilih jadwal dan mendaftar tes.</p>

                                <div class="review-section mb-4">
                                    <div class="card bg-light border-0 rounded-4 p-4 shadow-sm mb-3">
                                        <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-3">
                                            <h5 class="fw-bold mb-0"><i class="fas fa-user me-2 text-primary"></i>Informasi Data Diri</h5>
                                            <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 btn-jump-step" data-jump-step="1">
                                                <i class="fas fa-edit me-1"></i>Ubah
                                            </button>
                                        </div>
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <p class="mb-1 text-muted small">Jenis Peserta</p>
                                                <p class="fw-bold mb-0 text-primary review-field" data-source="participant_type">-</p>
                                            </div>
                                            <div class="col-md-6">
                                                <p class="mb-1 text-muted small" id="reviewNimLabel">NIM</p>
                                                <div class="d-flex flex-wrap align-items-center gap-2">
                                                    <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 font-monospace fs-6 px-3 py-2 review-field"
                                                        style="letter-spacing: 0.16em;" data-source="nim">-</span>
                                                    <a href="https://pddikti.kemdiktisaintek.go.id/" target="_blank" rel="noopener noreferrer"
                                                        id="reviewPddiktiLink" class="small text-decoration-none fw-semibold">
                                                        Cek PDDIKTI <i class="fas fa-external-link-alt" style="font-size: 0.7rem;"></i>
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <p class="mb-1 text-muted small">Nama Lengkap</p>
                                                <p class="fw-bold mb-0 text-dark review-field" data-source="name">-</p>
                                            </div>
                                            <div class="col-md-6">
                                                <p class="mb-1 text-muted small">Jenis Kelamin</p>
                                                <p class="fw-bold mb-0 text-dark review-field" data-source="gender">-</p>
                                            </div>
                                            <div class="col-md-6">
                                                <p class="mb-1 text-muted small">Tempat, Tanggal Lahir</p>
                                                <p class="fw-bold mb-0 text-dark review-field" data-source="birth_info">-</p>
                                            </div>
                                            <div class="col-md-6">
                                                <p class="mb-1 text-muted small">Email</p>
                                                <p class="fw-bold mb-0 text-dark review-field" data-source="email">-</p>
                                            </div>
                                            <div class="col-md-6">
                                                <p class="mb-1 text-muted small">Nomor WhatsApp</p>
                                                <p class="fw-bold mb-0 text-dark review-field" data-source="phone">-</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="card bg-light border-0 rounded-4 p-4 shadow-sm mb-3">
                                        <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-3">
                                            <h5 class="fw-bold mb-0"><i class="fas fa-graduation-cap me-2 text-primary"></i><span id="reviewStep2Title">Informasi Akademik</span></h5>
                                            <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 btn-jump-step" data-jump-step="2">
                                                <i class="fas fa-edit me-1"></i>Ubah
                                            </button>
                                        </div>
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <p class="mb-1 text-muted small" id="reviewAcademicLabel">Fakultas / Program Studi</p>
                                                <p class="fw-bold mb-0 text-dark review-field" data-source="academic_info">-</p>
                                            </div>
                                            <div class="col-md-6 d-none" id="reviewTestPurposeCol">
                                                <p class="mb-1 text-muted small">Keperluan Tes</p>
                                                <p class="fw-bold mb-0 text-dark review-field" data-source="test_purpose">-</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="card bg-light border-0 rounded-4 p-4 shadow-sm mb-3">
                                        <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-3">
                                            <h5 class="fw-bold mb-0"><i class="fas fa-id-badge me-2 text-primary"></i>Berkas Identitas</h5>
                                            <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 btn-jump-step" data-jump-step="3">
                                                <i class="fas fa-edit me-1"></i>Ubah
                                            </button>
                                        </div>
                                        <p class="mb-3 text-muted small"><i class="fas fa-camera me-1"></i>Klik gambar untuk melihat pratinjau penuh</p>
                                        <div class="row g-3">
                                            <div class="col-6 col-md-3">
                                                <div class="review-thumb-container" id="review_photo_front_thumb" title="Klik untuk perbesar">
                                                    <i class="fas fa-user-circle fa-2x"></i>
                                                </div>
                                                <div class="text-center">
                                                    <span class="badge bg-primary rounded-pill">Selfie Depan</span>
                                                </div>
                                            </div>
                                            <div class="col-6 col-md-3">
                                                <div class="review-thumb-container" id="review_photo_left_thumb" title="Klik untuk perbesar">
                                                    <i class="fas fa-user-circle fa-2x"></i>
                                                </div>
                                                <div class="text-center">
                                                    <span class="badge bg-primary rounded-pill">Samping Kiri</span>
                                                </div>
                                            </div>
                                            <div class="col-6 col-md-3">
                                                <div class="review-thumb-container" id="review_photo_right_thumb" title="Klik untuk perbesar">
                                                    <i class="fas fa-user-circle fa-2x"></i>
                                                </div>
                                                <div class="text-center">
                                                    <span class="badge bg-primary rounded-pill">Samping Kanan</span>
                                                </div>
                                            </div>
                                            <div class="col-6 col-md-3">
                                                <div class="review-thumb-container" id="review_ktp_thumb" title="Klik untuk perbesar">
                                                    <i class="fas fa-id-card fa-2x"></i>
                                                </div>
                                                <div class="text-center">
                                                    <span class="badge bg-dark rounded-pill">KTP / Identitas</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="card bg-light border-0 rounded-4 p-4 shadow-sm mb-4">
                                        <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-3">
                                            <h5 class="fw-bold mb-0"><i class="fas fa-key me-2 text-primary"></i>Informasi Akun</h5>
                                        </div>
                                        <p class="mb-1 text-muted small">Nama Pengguna (Username)</p>
                                        <p class="fw-bold mb-0 review-field text-primary fs-5 font-monospace" data-source="username">-</p>
                                        <p class="small text-muted mt-2 mb-0"><i class="fas fa-info-circle me-1"></i>Nama pengguna otomatis mengikuti NIM/NIK Anda. Gunakan nama pengguna dan kata sandi ini untuk masuk kembali ke Portal Peserta.</p>
                                    </div>
                                </div>

                                <!-- NIM Verification & Disclaimer Checkboxes -->
                                <div class="card border-primary bg-primary bg-opacity-10 rounded-4 p-3 p-md-4 mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="nimReviewCheckbox" required>
                                        <label class="form-check-label fw-semibold text-dark" for="nimReviewCheckbox" id="nimReviewCheckboxLabel" style="line-height:1.5;">
                                            Saya telah memeriksa NIM saya karakter demi karakter dan memastikan sudah sesuai dengan KTM / PDDIKTI.
                                        </label>
                                    </div>
                                </div>

                                <div class="card border-warning bg-warning bg-opacity-10 rounded-4 p-4 mb-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="disclaimerCheckbox" required>
                                        <label class="form-check-label fw-bold text-danger" for="disclaimerCheckbox" style="line-height:1.5;">
                                            Informasi ini saya isi dengan sebenar-benarnya sesuai data asli. Saya bersedia menanggung risiko sepenuhnya atas kesalahan informasi yang saya berikan tanpa melibatkan atau menuntut pihak UPA Bahasa Universitas Halu Oleo.
                                        </label>
                                    </div>
                                </div>

                                <div class="mb-4 d-flex justify-content-center justify-content-md-start">
                                    <x-turnstile />
                                </div>

                                <div class="d-flex flex-wrap justify-content-between gap-2 mt-4">
                                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4 btn-prev" data-step="5">
                                        <i class="fas fa-arrow-left me-1"></i>Kembali
                                    </button>
                                    <button type="submit" class="btn btn-success btn-lg rounded-pill px-5 shadow-sm fw-semibold" id="finalSubmitBtn" disabled>
                                        <i class="fas fa-user-check me-2"></i>Buat Akun Sekarang
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Image Preview Modal -->
    <div class="modal fade" id="imagePreviewModal" tabindex="-1" aria-labelledby="imagePreviewModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold" id="imagePreviewModalLabel">Pratinjau Dokumen</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body p-4 text-center">
                    <img id="previewModalImage" src="" alt="Preview Full" class="img-fluid rounded-3 shadow-sm"
                        style="max-height: 75vh; width: auto; object-fit: contain;">
                </div>
                <div class="modal-footer border-0 pt-0 pb-4 text-center d-block">
                    <button type="button" class="btn btn-secondary px-5 py-2 rounded-pill" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <script nonce="{{ $csp_nonce ?? '' }}">
        let currentStep = 1;
        let maxVisitedStep = 1;
        const totalSteps = 5;

        function hideWizardAlert() {
            const box = document.getElementById('wizardClientAlert');
            if (box) box.classList.add('d-none');
        }

        function showWizardAlert(message) {
            const box = document.getElementById('wizardClientAlert');
            const text = document.getElementById('wizardClientAlertText');
            if (box && text) {
                text.textContent = message;
                box.classList.remove('d-none');
                box.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }

        function updateProgressBar() {
            const pct = (currentStep / totalSteps) * 100;
            const bar = document.getElementById('progressBar');
            bar.style.width = pct + '%';
            bar.setAttribute('aria-valuenow', pct);

            document.querySelectorAll('#wizardStepper .wizard-step-item').forEach(btn => {
                const stepNum = parseInt(btn.getAttribute('data-target-step'), 10);
                btn.classList.remove('active', 'completed', 'clickable');
                if (stepNum === currentStep) {
                    btn.classList.add('active');
                } else if (stepNum < currentStep || stepNum <= maxVisitedStep) {
                    btn.classList.add('completed', 'clickable');
                }
            });
        }

        function showStep(step) {
            hideWizardAlert();
            if (step !== 3 && typeof window.stopSelfieCamera === 'function') {
                window.stopSelfieCamera();
            }
            for (let i = 1; i <= totalSteps; i++) {
                document.getElementById('step' + i).style.display = 'none';
            }
            document.getElementById('step' + step).style.display = 'block';
            currentStep = step;
            if (step > maxVisitedStep) maxVisitedStep = step;
            updateProgressBar();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function isValidEmail(email) {
            return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
        }

        function normalizeNimValue(val) {
            return (val || '').toUpperCase().replace(/\s+/g, '');
        }

        function analyzeStudentNim(rawNim) {
            const nim = normalizeNimValue(rawNim);
            if (!nim) return { valid: false, error: 'NIM wajib diisi.', warning: null, suggestion: null };

            if (!/^[A-Z0-9]+$/.test(nim)) {
                return { valid: false, error: 'NIM hanya boleh berisi huruf dan angka tanpa spasi atau simbol.', warning: null, suggestion: null };
            }

            if (/^\d+$/.test(nim)) {
                return {
                    valid: false,
                    error: 'NIM Mahasiswa UHO harus diawali huruf kode fakultas (mis. B1B122001), bukan NIK atau nomor HP. Jika Anda Peserta Umum, pilih "Peserta Umum" di atas.',
                    warning: null,
                    suggestion: null,
                };
            }

            if (nim.length < 9 || nim.length > 10) {
                return {
                    valid: false,
                    error: `Panjang NIM saat ini ${nim.length} karakter. NIM Mahasiswa UHO umumnya 9 karakter (atau 10 karakter untuk program khusus/S3).`,
                    warning: null,
                    suggestion: null,
                };
            }

            // Detect common I/O vs 1/0 confusion in numeric positions
            if (!nim.startsWith('HA1A1') && !/^\d$/.test(nim[1])) {
                let suggested = null;
                if (nim[1] === 'I' || nim[1] === 'L') suggested = nim[0] + '1' + nim.slice(2);
                else if (nim[1] === 'O') suggested = nim[0] + '0' + nim.slice(2);
                return {
                    valid: false,
                    error: `Karakter ke-2 NIM ("${nim[1]}") seharusnya angka jenjang (mis. 1, 2, atau 3), bukan huruf.`,
                    warning: null,
                    suggestion: suggested,
                };
            }

            const head = nim.slice(0, -5);
            const lastFive = nim.slice(-5);
            if (!/^\d{5}$/.test(lastFive)) {
                const fixedTail = lastFive.replace(/O/g, '0').replace(/[IL]/g, '1');
                const suggested = /^\d{5}$/.test(fixedTail) ? head + fixedTail : null;
                return {
                    valid: false,
                    error: '5 karakter terakhir NIM harus berupa angka (0–9), bukan huruf O atau I.',
                    warning: null,
                    suggestion: suggested,
                };
            }

            const stdRegex = /^(?:[A-Z][0-9][A-Z0-9][0-9A-Z]\d{5}|[A-Z][0-9][A-Z0-9]{3}\d{5}|HA1A1\d{5})$/;
            if (!stdRegex.test(nim)) {
                return {
                    valid: false,
                    error: 'Format NIM Mahasiswa UHO tidak sesuai. Contoh: B1B122001, F1A222032, atau G2M124016.',
                    warning: null,
                    suggestion: null,
                };
            }

            let warning = null;
            if (nim.length === 10 && !nim.startsWith('G3') && !nim.startsWith('HA1A1')) {
                warning = 'NIM Anda berjumlah 10 karakter. Pastikan tidak ada kelebihan angka (NIM S1/D3/S2 UHO umumnya 9 karakter).';
            }

            return { valid: true, error: null, warning, suggestion: null };
        }

        function isValidNim(nim) {
            const clean = normalizeNimValue(nim);
            if (getSelectedParticipantType() === 'umum') {
                return /^[A-Z0-9]{5,30}$/.test(clean);
            }
            return analyzeStudentNim(clean).valid;
        }

        function formatSpacedCode(val) {
            const clean = normalizeNimValue(val);
            return clean ? clean.split('').join(' ') : '-';
        }

        function isValidPhone(phone) {
            return /^08\d{8,}$/.test(phone);
        }

        function formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
        }

        function showPreviewModal(src, title) {
            const modalEl = document.getElementById('imagePreviewModal');
            const modalImg = document.getElementById('previewModalImage');
            const modalTitle = document.getElementById('imagePreviewModalLabel');
            if (modalEl && modalImg && modalTitle) {
                modalImg.src = src;
                modalTitle.textContent = title;
                new bootstrap.Modal(modalEl).show();
            }
        }

        function setupFilePreview(inputId, previewId, modalTitle) {
            const input = document.getElementById(inputId);
            const preview = document.getElementById(previewId);
            if (!input || !preview) return;

            input.addEventListener('change', function () {
                const file = this.files[0];
                preview.innerHTML = '';
                this.classList.remove('is-invalid');
                const existingErr = this.parentNode.querySelector('.client-file-error');
                if (existingErr) existingErr.remove();

                if (!file) return;

                const fileSizeMB = file.size / 1024 / 1024;
                const ext = file.name.split('.').pop().toLowerCase();
                let errMsg = '';
                if (fileSizeMB > 1) {
                    errMsg = 'Ukuran file terlalu besar (' + fileSizeMB.toFixed(2) + 'MB). Maksimal 1MB.';
                } else if (!['jpg', 'jpeg', 'png'].includes(ext)) {
                    errMsg = 'Format file tidak didukung. Gunakan JPG atau PNG.';
                }

                if (errMsg) {
                    this.classList.add('is-invalid');
                    const errDiv = document.createElement('div');
                    errDiv.className = 'invalid-feedback client-file-error d-block';
                    errDiv.textContent = errMsg;
                    this.parentNode.appendChild(errDiv);
                    return;
                }

                if (file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        const wrapper = document.createElement('div');
                        wrapper.className = 'p-2 bg-white border rounded-3 text-center';

                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.alt = modalTitle;
                        img.title = 'Klik untuk perbesar';
                        img.addEventListener('click', () => showPreviewModal(e.target.result, modalTitle));

                        const meta = document.createElement('div');
                        meta.className = 'small text-muted mt-1 text-truncate';
                        meta.textContent = `${file.name} (${formatFileSize(file.size)})`;

                        wrapper.appendChild(img);
                        wrapper.appendChild(meta);
                        preview.appendChild(wrapper);
                    };
                    reader.readAsDataURL(file);
                }
            });
        }

        function displayReviewThumbnail(inputId, targetId, title) {
            const input = document.getElementById(inputId);
            const target = document.getElementById(targetId);
            if (!target) return;

            if (input && input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    target.innerHTML = `<img src="${e.target.result}" alt="${title}">`;
                    target.onclick = () => showPreviewModal(e.target.result, title);
                };
                reader.readAsDataURL(input.files[0]);
            } else {
                target.innerHTML = '<i class="fas fa-times-circle text-danger fa-2x"></i>';
                target.onclick = null;
            }
        }

        function getSelectedParticipantType() {
            const checked = document.querySelector('input[name="participant_type"]:checked');
            return checked ? checked.value : 'mahasiswa';
        }

        function syncTestPurposeOtherUI() {
            const isGeneral = getSelectedParticipantType() === 'umum';
            const purposeSelect = document.getElementById('test_purpose');
            const otherWrapper = document.getElementById('testPurposeOtherWrapper');
            const otherInput = document.getElementById('test_purpose_other');
            if (!purposeSelect || !otherWrapper || !otherInput) return;

            const showOther = isGeneral && purposeSelect.value === 'Lainnya';
            otherWrapper.classList.toggle('d-none', !showOther);
            otherInput.required = showOther;
            if (!showOther) {
                otherInput.classList.remove('is-invalid');
            }
        }

        function syncParticipantTypeUI() {
            const isGeneral = getSelectedParticipantType() === 'umum';
            const nimLabel = document.getElementById('nimFieldLabel');
            const nimInput = document.getElementById('nim');
            const nimHelp = document.getElementById('nimFieldHelp');
            const nimInputCol = document.getElementById('nimInputCol');
            const nimConfirmCol = document.getElementById('nimConfirmCol');
            const nimConfirmInput = document.getElementById('nim_confirmation');
            const nimSmartFeedback = document.getElementById('nimSmartFeedback');
            const nimConfirmFeedback = document.getElementById('nimConfirmFeedback');
            const step2Label = document.getElementById('stepperStep2Label');
            const step1NextLabel = document.getElementById('step1NextLabel');
            const studentSection = document.getElementById('studentAcademicSection');
            const generalSection = document.getElementById('generalInstitutionSection');
            const facultySelect = document.getElementById('faculty_id');
            const programSelect = document.getElementById('study_program_id');
            const purposeSelect = document.getElementById('test_purpose');

            if (isGeneral) {
                if (nimLabel) nimLabel.textContent = 'NIK / Nomor Identitas';
                if (nimInput) nimInput.placeholder = 'Contoh: 7471012345670001';
                if (nimHelp) nimHelp.innerHTML = 'Masukkan NIK (16 digit) atau nomor identitas resmi sesuai KTP';
                if (nimInputCol) {
                    nimInputCol.classList.remove('col-md-6');
                    nimInputCol.classList.add('col-md-12');
                }
                if (nimConfirmCol) nimConfirmCol.classList.add('d-none');
                if (nimConfirmInput) {
                    nimConfirmInput.required = false;
                    nimConfirmInput.classList.remove('is-invalid', 'is-valid');
                }
                if (nimSmartFeedback) nimSmartFeedback.innerHTML = '';
                if (nimConfirmFeedback) nimConfirmFeedback.innerHTML = '';
                if (step2Label) step2Label.textContent = 'Instansi';
                if (step1NextLabel) step1NextLabel.textContent = 'Lanjut ke Informasi Instansi';
                if (studentSection) studentSection.style.display = 'none';
                if (generalSection) generalSection.style.display = 'block';
                if (facultySelect) {
                    facultySelect.required = false;
                    facultySelect.classList.remove('is-invalid');
                }
                if (programSelect) {
                    programSelect.required = false;
                    programSelect.classList.remove('is-invalid');
                }
                if (purposeSelect) purposeSelect.required = true;
            } else {
                if (nimLabel) nimLabel.textContent = 'NIM (Nomor Induk Mahasiswa)';
                if (nimInput) nimInput.placeholder = 'Contoh: B1B122001';
                if (nimHelp) nimHelp.innerHTML = 'Masukkan NIM aktif tanpa spasi (umumnya 9 karakter, mis. <code>B1B122001</code>). <a href="https://pddikti.kemdiktisaintek.go.id/" target="_blank" rel="noopener noreferrer" class="text-decoration-none fw-semibold">Cek NIM di PDDIKTI <i class="fas fa-external-link-alt" style="font-size: 0.72rem;"></i></a>';
                if (nimInputCol) {
                    nimInputCol.classList.remove('col-md-12');
                    nimInputCol.classList.add('col-md-6');
                }
                if (nimConfirmCol) nimConfirmCol.classList.remove('d-none');
                if (nimConfirmInput) nimConfirmInput.required = true;
                if (step2Label) step2Label.textContent = 'Akademik';
                if (step1NextLabel) step1NextLabel.textContent = 'Lanjut ke Informasi Akademik';
                if (studentSection) studentSection.style.display = 'block';
                if (generalSection) generalSection.style.display = 'none';
                if (facultySelect) facultySelect.required = true;
                if (programSelect) programSelect.required = true;
                if (purposeSelect) {
                    purposeSelect.required = false;
                    purposeSelect.classList.remove('is-invalid');
                }
            }
            syncTestPurposeOtherUI();
            if (typeof updateNimRealtimeFeedback === 'function') updateNimRealtimeFeedback();
            if (typeof checkNimProgramMatch === 'function') checkNimProgramMatch(false);
            if (typeof syncAutoUsernameFromNim === 'function') syncAutoUsernameFromNim(false);
        }

        function populateReview() {
            const isGeneral = getSelectedParticipantType() === 'umum';

            ['name', 'email', 'phone', 'username'].forEach(id => {
                const input = document.getElementById(id);
                const reviewEl = document.querySelector(`.review-field[data-source="${id}"]`);
                if (input && reviewEl) reviewEl.textContent = input.value || '-';
            });

            const nimInputEl = document.getElementById('nim');
            const nimCleanVal = normalizeNimValue(nimInputEl ? nimInputEl.value : '');
            const nimReviewEl = document.querySelector('.review-field[data-source="nim"]');
            if (nimReviewEl) {
                nimReviewEl.textContent = isGeneral ? (nimCleanVal || '-') : formatSpacedCode(nimCleanVal);
            }
            const reviewPddiktiLink = document.getElementById('reviewPddiktiLink');
            if (reviewPddiktiLink) {
                reviewPddiktiLink.classList.toggle('d-none', isGeneral);
            }
            const nimReviewCheckboxLabel = document.getElementById('nimReviewCheckboxLabel');
            if (nimReviewCheckboxLabel) {
                nimReviewCheckboxLabel.innerHTML = isGeneral
                    ? `Saya telah memeriksa NIK / Nomor Identitas (<strong class="font-monospace">${nimCleanVal || '-'}</strong>) dan memastikan sudah sesuai dengan KTP.`
                    : `Saya telah memeriksa NIM (<strong class="font-monospace text-primary">${nimCleanVal || '-'}</strong>) karakter demi karakter dan memastikan sudah sesuai dengan KTM / PDDIKTI.`;
            }

            const typeReview = document.querySelector('.review-field[data-source="participant_type"]');
            if (typeReview) typeReview.textContent = isGeneral ? 'Umum' : 'Mahasiswa UHO';

            const reviewNimLabel = document.getElementById('reviewNimLabel');
            if (reviewNimLabel) reviewNimLabel.textContent = isGeneral ? 'NIK / No. Identitas' : 'NIM';

            const genderInput = document.getElementById('gender');
            const genderReview = document.querySelector('.review-field[data-source="gender"]');
            if (genderInput && genderReview) {
                genderReview.textContent = genderInput.value === 'male' ? 'Laki-laki' : (genderInput.value === 'female' ? 'Perempuan' : '-');
            }

            const bPlace = document.getElementById('birth_place').value;
            const bDate = document.getElementById('birth_date').value;
            const birthReview = document.querySelector('.review-field[data-source="birth_info"]');
            if (birthReview) birthReview.textContent = bPlace && bDate ? `${bPlace}, ${bDate}` : '-';

            const reviewStep2Title = document.getElementById('reviewStep2Title');
            const reviewAcademicLabel = document.getElementById('reviewAcademicLabel');
            const academicReview = document.querySelector('.review-field[data-source="academic_info"]');
            const reviewPurposeCol = document.getElementById('reviewTestPurposeCol');
            const purposeReview = document.querySelector('.review-field[data-source="test_purpose"]');

            if (isGeneral) {
                if (reviewStep2Title) reviewStep2Title.textContent = 'Informasi Instansi & Keperluan Tes';
                if (reviewAcademicLabel) reviewAcademicLabel.textContent = 'Asal Instansi / Pekerjaan';
                const instVal = (document.getElementById('institution')?.value || '').trim();
                if (academicReview) academicReview.textContent = instVal || 'Umum';
                if (reviewPurposeCol) reviewPurposeCol.classList.remove('d-none');
                if (purposeReview) {
                    const pVal = document.getElementById('test_purpose')?.value || '';
                    const pOther = (document.getElementById('test_purpose_other')?.value || '').trim();
                    purposeReview.textContent = (pVal === 'Lainnya' && pOther) ? `Lainnya — ${pOther}` : (pVal || '-');
                }
            } else {
                if (reviewStep2Title) reviewStep2Title.textContent = 'Informasi Akademik';
                if (reviewAcademicLabel) reviewAcademicLabel.textContent = 'Fakultas / Program Studi';
                if (reviewPurposeCol) reviewPurposeCol.classList.add('d-none');
                const facultySelect = document.getElementById('faculty_id');
                const programSelect = document.getElementById('study_program_id');
                if (academicReview && facultySelect.selectedIndex >= 0 && programSelect.selectedIndex >= 0) {
                    academicReview.textContent = `${facultySelect.options[facultySelect.selectedIndex].text.trim()} / ${programSelect.options[programSelect.selectedIndex].text.trim()}`;
                }
            }

            if (typeof window.renderReviewSelfieThumbs === 'function') {
                window.renderReviewSelfieThumbs();
            }
            displayReviewThumbnail('ktp', 'review_ktp_thumb', 'Pratinjau KTP / Identitas');
        }

        function addClientError(field, message) {
            field.classList.add('is-invalid');
            const inputGroup = field.closest('.input-group');
            const container = inputGroup ? inputGroup.parentNode : field.parentNode;
            if (container && !container.querySelector('.client-val-error')) {
                const err = document.createElement('div');
                err.className = 'invalid-feedback client-val-error d-block';
                err.textContent = message;
                container.appendChild(err);
            }
        }

        function validateStep(step) {
            let isValid = true;
            const stepElement = document.getElementById('step' + step);
            stepElement.querySelectorAll('.client-val-error').forEach(e => e.remove());
            stepElement.querySelectorAll('.form-control, .form-select').forEach(f => f.classList.remove('is-invalid'));

            const requiredFields = stepElement.querySelectorAll('[required]');
            requiredFields.forEach(field => {
                if (field.type === 'checkbox' || field.type === 'radio') return;
                if (field.offsetParent === null) return; // Skip hidden fields (e.g. faculty/prodi for general participants)
                if (field.type === 'file') {
                    if (!field.files || !field.files.length) {
                        addClientError(field, 'File wajib diunggah.');
                        isValid = false;
                    } else {
                        const file = field.files[0];
                        const sizeMB = file.size / 1024 / 1024;
                        const ext = file.name.split('.').pop().toLowerCase();
                        if (sizeMB > 1) {
                            addClientError(field, 'Ukuran file melebihi batas maksimal 1MB.');
                            isValid = false;
                        } else if (!['jpg', 'jpeg', 'png'].includes(ext)) {
                            addClientError(field, 'Format file tidak didukung. Gunakan JPG atau PNG.');
                            isValid = false;
                        }
                    }
                } else if (!field.value.trim()) {
                    addClientError(field, 'Bidang ini wajib diisi.');
                    isValid = false;
                } else if (field.type === 'email' && !isValidEmail(field.value)) {
                    addClientError(field, 'Format email tidak valid.');
                    isValid = false;
                }
            });

            if (step === 1) {
                const nimField = document.getElementById('nim');
                const nimConfField = document.getElementById('nim_confirmation');
                const isGeneral = getSelectedParticipantType() === 'umum';
                const cleanNim = normalizeNimValue(nimField.value);
                nimField.value = cleanNim;

                if (cleanNim) {
                    if (isGeneral) {
                        if (!/^[A-Z0-9]{5,30}$/.test(cleanNim)) {
                            addClientError(nimField, 'Format NIK / No. Identitas tidak valid (minimal 5 karakter huruf/angka tanpa spasi).');
                            isValid = false;
                        }
                    } else {
                        const analysis = analyzeStudentNim(cleanNim);
                        if (!analysis.valid) {
                            addClientError(nimField, analysis.error);
                            isValid = false;
                        }
                    }
                }

                if (!isGeneral && nimConfField) {
                    const cleanConf = normalizeNimValue(nimConfField.value);
                    nimConfField.value = cleanConf;
                    if (!cleanConf) {
                        addClientError(nimConfField, 'Konfirmasi NIM wajib diisi.');
                        isValid = false;
                    } else if (cleanConf !== cleanNim) {
                        addClientError(nimConfField, 'Konfirmasi NIM tidak sama dengan NIM yang Anda masukkan.');
                        isValid = false;
                    }
                }

                const phoneField = document.getElementById('phone');
                if (phoneField.value.trim() && !isValidPhone(phoneField.value.trim())) {
                    addClientError(phoneField, 'Nomor WhatsApp harus diawali 08 dan minimal 10 digit.');
                    isValid = false;
                }
            }

            if (step === 2) {
                const isGeneral = getSelectedParticipantType() === 'umum';
                if (!isGeneral && typeof window.checkNimProgramMatch === 'function') {
                    const matchResult = window.checkNimProgramMatch(false);
                    if (!matchResult.ok) {
                        const targetField = matchResult.field === 'faculty'
                            ? document.getElementById('faculty_id')
                            : document.getElementById('study_program_id');
                        if (targetField) {
                            addClientError(targetField, matchResult.message);
                        }
                        isValid = false;
                    }
                }
            }

            if (step === 3) {
                const selfieErrBox = document.getElementById('selfieClientError');
                const selfieErrText = document.getElementById('selfieClientErrorText');
                if (selfieErrBox) selfieErrBox.classList.add('d-none');

                const missingAngles = [];
                const angleDefs = [
                    { key: 'front', dataId: 'photo_front_data', fileId: 'photo', label: 'Tampak Muka Depan' },
                    { key: 'left', dataId: 'photo_left_data', fileId: 'photo_left', label: 'Tampak Samping Kiri' },
                    { key: 'right', dataId: 'photo_right_data', fileId: 'photo_right', label: 'Tampak Samping Kanan' },
                ];
                angleDefs.forEach(a => {
                    const hasData = !!(document.getElementById(a.dataId)?.value || '').trim();
                    const fileEl = document.getElementById(a.fileId);
                    const hasFile = !!(fileEl && fileEl.files && fileEl.files.length > 0);
                    if (!hasData && !hasFile) {
                        missingAngles.push(a.label);
                    }
                });
                if (missingAngles.length > 0) {
                    if (selfieErrBox && selfieErrText) {
                        selfieErrText.textContent = 'Mohon ambil foto selfie kamera untuk sudut: ' + missingAngles.join(', ') + '.';
                        selfieErrBox.classList.remove('d-none');
                        selfieErrBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                    isValid = false;
                }
            }

            if (step === 4) {
                if (typeof window.syncAutoUsernameFromNim === 'function') {
                    window.syncAutoUsernameFromNim(false);
                }
                const usernameVal = (document.getElementById('username')?.value || '').trim();
                if (!usernameVal || !/^[A-Za-z0-9_]+$/.test(usernameVal)) {
                    addClientError(document.getElementById('username'), 'Nama pengguna (NIM/NIK) belum valid. Silakan periksa kembali Tahap 1.');
                    isValid = false;
                }
                const pw = document.getElementById('password').value;
                const pwConf = document.getElementById('password_confirmation').value;
                const pwRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{12,}$/;
                if (!pwRegex.test(pw)) {
                    addClientError(document.getElementById('password'), 'Kata sandi minimal 12 karakter dengan huruf besar, huruf kecil, angka, dan simbol (@$!%*?&).');
                    isValid = false;
                }
                if (pw !== pwConf) {
                    addClientError(document.getElementById('password_confirmation'), 'Konfirmasi kata sandi tidak cocok.');
                    isValid = false;
                }
            }

            if (step === 5) {
                const nimReviewCb = document.getElementById('nimReviewCheckbox');
                if (nimReviewCb && !nimReviewCb.checked) {
                    nimReviewCb.classList.add('is-invalid');
                    isValid = false;
                }
                const disclaimer = document.getElementById('disclaimerCheckbox');
                if (!disclaimer.checked) {
                    disclaimer.classList.add('is-invalid');
                    isValid = false;
                }
            }

            return isValid;
        }

        document.addEventListener('DOMContentLoaded', function () {
            // Participant Type toggle listeners
            document.querySelectorAll('input[name="participant_type"]').forEach(radio => {
                radio.addEventListener('change', syncParticipantTypeUI);
            });
            const purposeSelect = document.getElementById('test_purpose');
            if (purposeSelect) {
                purposeSelect.addEventListener('change', syncTestPurposeOtherUI);
            }
            syncParticipantTypeUI();

            // Next / Prev buttons
            document.querySelectorAll('.btn-next').forEach(btn => {
                btn.addEventListener('click', function () {
                    const step = parseInt(this.getAttribute('data-step'), 10);
                    if (validateStep(step) && step < totalSteps) {
                        if (step + 1 === 2) checkNimProgramMatch(true);
                        if (step + 1 === 4 && typeof window.syncAutoUsernameFromNim === 'function') window.syncAutoUsernameFromNim(true);
                        if (step + 1 === 5) populateReview();
                        showStep(step + 1);
                    }
                });
            });

            document.querySelectorAll('.btn-prev').forEach(btn => {
                btn.addEventListener('click', function () {
                    const step = parseInt(this.getAttribute('data-step'), 10);
                    if (step > 1) showStep(step - 1);
                });
            });

            document.querySelectorAll('#wizardStepper .wizard-step-item').forEach(btn => {
                btn.addEventListener('click', function () {
                    const target = parseInt(this.getAttribute('data-target-step'), 10);
                    if (target === currentStep) return;
                    if (target < currentStep) {
                        showStep(target);
                    } else if (target <= maxVisitedStep) {
                        if (!validateStep(currentStep)) return;
                        if (target === 2) checkNimProgramMatch(true);
                        if (target === 4 && typeof window.syncAutoUsernameFromNim === 'function') window.syncAutoUsernameFromNim(true);
                        if (target === 5) populateReview();
                        showStep(target);
                    }
                });
            });

            document.querySelectorAll('.btn-jump-step').forEach(btn => {
                btn.addEventListener('click', function () {
                    showStep(parseInt(this.getAttribute('data-jump-step'), 10));
                });
            });

            // File previews & Live 3-Angle Camera Selfie Controller
            setupFilePreview('ktp', 'ktp_preview', 'Pratinjau KTP / Identitas');

            (function initSelfieCameraModule() {
                const angles = {
                    front: {
                        pill: '1/3: Tampak Muka Depan',
                        btnText: 'Ambil Foto Depan',
                        instruction: 'Hadap lurus ke kamera, wajah dan bahu terlihat jelas di dalam bingkai.',
                        dataId: 'photo_front_data',
                        fileId: 'photo',
                        title: 'Selfie Tampak Muka Depan',
                    },
                    left: {
                        pill: '2/3: Tampak Samping Kiri',
                        btnText: 'Ambil Foto Samping Kiri',
                        instruction: 'Tolehkan kepala ke samping KIRI sehingga profil wajah sisi kiri terlihat jelas.',
                        dataId: 'photo_left_data',
                        fileId: 'photo_left',
                        title: 'Selfie Tampak Samping Kiri',
                    },
                    right: {
                        pill: '3/3: Tampak Samping Kanan',
                        btnText: 'Ambil Foto Samping Kanan',
                        instruction: 'Tolehkan kepala ke samping KANAN sehingga profil wajah sisi kanan terlihat jelas.',
                        dataId: 'photo_right_data',
                        fileId: 'photo_right',
                        title: 'Selfie Tampak Samping Kanan',
                    },
                };

                const angleOrder = ['front', 'left', 'right'];
                let activeAngle = 'front';
                let currentStream = null;
                let facingMode = 'user';

                const videoEl = document.getElementById('selfieVideo');
                const stageBox = document.getElementById('selfieStageBox');
                const placeholderEl = document.getElementById('selfieCameraPlaceholder');
                const faceGuideEl = document.getElementById('selfieFaceGuide');
                const pillEl = document.getElementById('selfieActiveAnglePill');
                const instrEl = document.getElementById('selfieInstructionText');
                const btnStartOverlay = document.getElementById('btnStartCameraOverlay');
                const btnCapture = document.getElementById('btnCaptureSelfie');
                const btnCaptureLabel = document.getElementById('btnCaptureLabel');
                const btnSwitch = document.getElementById('btnSwitchCamera');
                const btnStop = document.getElementById('btnStopCamera');
                const canvasEl = document.getElementById('selfieCaptureCanvas');
                const progressBadge = document.getElementById('selfieProgressBadge');
                const cameraErrAlert = document.getElementById('cameraErrorAlert');
                const cameraErrText = document.getElementById('cameraErrorText');
                const fallbackSection = document.getElementById('cameraFallbackSection');
                const selfieClientErr = document.getElementById('selfieClientError');

                function getAngleDataUrl(angleKey) {
                    return (document.getElementById(angles[angleKey].dataId)?.value || '').trim();
                }

                function setActiveAngle(angleKey) {
                    activeAngle = angleKey;
                    const cfg = angles[angleKey];
                    if (pillEl) pillEl.textContent = cfg.pill;
                    if (btnCaptureLabel) btnCaptureLabel.textContent = cfg.btnText;
                    if (instrEl) instrEl.textContent = cfg.instruction;

                    angleOrder.forEach(k => {
                        const card = document.getElementById('slot_card_' + k);
                        if (card) card.classList.toggle('active-slot', k === angleKey);
                    });
                }

                function updateSlotUI(angleKey, dataUrl) {
                    const card = document.getElementById('slot_card_' + angleKey);
                    const preview = document.getElementById('slot_preview_' + angleKey);
                    const status = document.getElementById('slot_status_' + angleKey);
                    const btnSpan = document.getElementById('slot_btn_' + angleKey);
                    if (!preview) return;

                    if (dataUrl) {
                        preview.innerHTML = `<img src="${dataUrl}" alt="${angles[angleKey].title}">`;
                        preview.onclick = () => showPreviewModal(dataUrl, angles[angleKey].title);
                        if (card) card.classList.add('captured-slot');
                        if (status) {
                            status.className = 'badge bg-success rounded-pill d-block mb-2';
                            status.textContent = 'Tersimpan ✓';
                        }
                        if (btnSpan) btnSpan.textContent = 'Ulangi';
                    } else {
                        if (card) card.classList.remove('captured-slot');
                        if (status) {
                            status.className = 'badge bg-secondary bg-opacity-10 text-secondary rounded-pill d-block mb-2';
                            status.textContent = 'Wajib';
                        }
                        if (btnSpan) btnSpan.textContent = 'Ambil';
                    }

                    let count = 0;
                    angleOrder.forEach(k => {
                        const hasData = !!getAngleDataUrl(k);
                        const fileEl = document.getElementById(angles[k].fileId);
                        const hasFile = !!(fileEl && fileEl.files && fileEl.files.length > 0);
                        if (hasData || hasFile) count++;
                    });

                    if (progressBadge) {
                        progressBadge.textContent = `${count} / 3 Foto Tersimpan`;
                        progressBadge.className = count === 3
                            ? 'badge bg-success text-white rounded-pill px-3 py-2 fw-semibold'
                            : 'badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-2 fw-semibold';
                    }
                    if (count === 3 && selfieClientErr) {
                        selfieClientErr.classList.add('d-none');
                    }
                }

                window.stopSelfieCamera = function () {
                    if (currentStream) {
                        currentStream.getTracks().forEach(t => t.stop());
                        currentStream = null;
                    }
                    if (videoEl) videoEl.srcObject = null;
                    if (stageBox) stageBox.classList.remove('camera-live');
                    if (faceGuideEl) faceGuideEl.classList.add('d-none');
                    if (placeholderEl) placeholderEl.classList.remove('d-none');
                    if (btnCapture) btnCapture.classList.add('d-none');
                    if (btnSwitch) btnSwitch.classList.add('d-none');
                    if (btnStop) btnStop.classList.add('d-none');
                };

                async function startSelfieCamera() {
                    if (cameraErrAlert) cameraErrAlert.classList.add('d-none');

                    if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                        if (cameraErrAlert && cameraErrText) {
                            cameraErrText.textContent = 'Browser tidak mendukung kamera live pada koneksi ini (pastikan menggunakan HTTPS atau localhost). Silakan gunakan Mode Kamera Langsung Perangkat di sebelah kanan.';
                            cameraErrAlert.classList.remove('d-none');
                        }
                        if (fallbackSection) fallbackSection.classList.remove('d-none');
                        return;
                    }

                    window.stopSelfieCamera();

                    try {
                        currentStream = await navigator.mediaDevices.getUserMedia({
                            video: {
                                facingMode: { ideal: facingMode },
                                width: { ideal: 720 },
                                height: { ideal: 960 },
                            },
                            audio: false,
                        });

                        videoEl.srcObject = currentStream;
                        videoEl.classList.toggle('mirrored', facingMode === 'user');
                        await videoEl.play();

                        if (stageBox) stageBox.classList.add('camera-live');
                        if (placeholderEl) placeholderEl.classList.add('d-none');
                        if (faceGuideEl) faceGuideEl.classList.remove('d-none');
                        if (btnCapture) btnCapture.classList.remove('d-none');
                        if (btnSwitch) btnSwitch.classList.remove('d-none');
                        if (btnStop) btnStop.classList.remove('d-none');
                    } catch (err) {
                        let msg = 'Tidak dapat mengakses kamera. Pastikan izin kamera di browser telah diizinkan dan kamera tidak sedang digunakan aplikasi lain.';
                        if (err && err.name === 'NotAllowedError') {
                            msg = 'Akses kamera ditolak. Klik ikon gembok/kamera di bilah alamat browser Anda untuk mengizinkan kamera, lalu coba lagi.';
                        } else if (err && err.name === 'NotFoundError') {
                            msg = 'Kamera tidak ditemukan pada perangkat ini. Pastikan webcam/kamera HP aktif.';
                        }
                        if (cameraErrAlert && cameraErrText) {
                            cameraErrText.textContent = msg;
                            cameraErrAlert.classList.remove('d-none');
                        }
                        if (fallbackSection) fallbackSection.classList.remove('d-none');
                    }
                }

                function captureCurrentAngle() {
                    if (!videoEl || !canvasEl || !videoEl.videoWidth || !videoEl.videoHeight) return;

                    const targetW = 480;
                    const targetH = 640;
                    canvasEl.width = targetW;
                    canvasEl.height = targetH;

                    const ctx = canvasEl.getContext('2d');
                    const vw = videoEl.videoWidth;
                    const vh = videoEl.videoHeight;
                    const targetRatio = targetW / targetH;
                    const sourceRatio = vw / vh;

                    let sx = 0, sy = 0, sw = vw, sh = vh;
                    if (sourceRatio > targetRatio) {
                        sw = vh * targetRatio;
                        sx = (vw - sw) / 2;
                    } else {
                        sh = vw / targetRatio;
                        sy = (vh - sh) / 2;
                    }

                    ctx.save();
                    if (facingMode === 'user') {
                        ctx.translate(targetW, 0);
                        ctx.scale(-1, 1);
                    }
                    ctx.drawImage(videoEl, sx, sy, sw, sh, 0, 0, targetW, targetH);
                    ctx.restore();

                    const dataUrl = canvasEl.toDataURL('image/jpeg', 0.85);
                    const hiddenInput = document.getElementById(angles[activeAngle].dataId);
                    if (hiddenInput) hiddenInput.value = dataUrl;

                    const fallbackFile = document.getElementById(angles[activeAngle].fileId);
                    if (fallbackFile) fallbackFile.value = '';

                    updateSlotUI(activeAngle, dataUrl);

                    // Auto-advance to next uncaptured angle, or stop camera if all 3 complete
                    const nextMissing = angleOrder.find(k => !getAngleDataUrl(k));
                    if (nextMissing) {
                        setActiveAngle(nextMissing);
                    } else {
                        window.stopSelfieCamera();
                    }
                }

                if (btnStartOverlay) btnStartOverlay.addEventListener('click', startSelfieCamera);
                if (btnCapture) btnCapture.addEventListener('click', captureCurrentAngle);
                if (btnStop) btnStop.addEventListener('click', window.stopSelfieCamera);
                if (btnSwitch) {
                    btnSwitch.addEventListener('click', function () {
                        facingMode = facingMode === 'user' ? 'environment' : 'user';
                        startSelfieCamera();
                    });
                }

                document.querySelectorAll('.btn-select-angle').forEach(btn => {
                    btn.addEventListener('click', function () {
                        const angle = this.getAttribute('data-angle');
                        setActiveAngle(angle);
                        if (!currentStream) {
                            startSelfieCamera();
                        }
                    });
                });

                // Handle fallback file inputs (capture="user") by reading into preview & base64
                document.querySelectorAll('.fallback-selfie-input').forEach(input => {
                    input.addEventListener('change', function () {
                        const angle = this.getAttribute('data-angle');
                        const file = this.files && this.files[0];
                        if (!file) return;
                        if (file.size / 1024 / 1024 > 1) {
                            alert('Ukuran foto terlalu besar (maksimal 1MB).');
                            this.value = '';
                            return;
                        }
                        const reader = new FileReader();
                        reader.onload = function (e) {
                            updateSlotUI(angle, e.target.result);
                        };
                        reader.readAsDataURL(file);
                    });
                });

                // Restore any previously captured photos from old() after validation redirect
                angleOrder.forEach(k => {
                    const existing = getAngleDataUrl(k);
                    if (existing) updateSlotUI(k, existing);
                });
                const firstMissing = angleOrder.find(k => !getAngleDataUrl(k)) || 'front';
                setActiveAngle(firstMissing);

                window.renderReviewSelfieThumbs = function () {
                    angleOrder.forEach(k => {
                        const target = document.getElementById('review_photo_' + k + '_thumb');
                        if (!target) return;
                        const dataUrl = getAngleDataUrl(k);
                        if (dataUrl) {
                            target.innerHTML = `<img src="${dataUrl}" alt="${angles[k].title}">`;
                            target.onclick = () => showPreviewModal(dataUrl, angles[k].title);
                        } else {
                            displayReviewThumbnail(angles[k].fileId, 'review_photo_' + k + '_thumb', angles[k].title);
                        }
                    });
                };

                window.addEventListener('beforeunload', window.stopSelfieCamera);
            })();

            // Faculty -> Study Program filtering (Safari-safe) & NIM Prefix Auto-Match / Cross-Check
            const nimInputEl = document.getElementById('nim');
            const nimConfEl = document.getElementById('nim_confirmation');
            const nimSmartFeedbackEl = document.getElementById('nimSmartFeedback');
            const nimConfirmFeedbackEl = document.getElementById('nimConfirmFeedback');
            const facultySelect = document.getElementById('faculty_id');
            const studyProgramSelect = document.getElementById('study_program_id');
            const nimPrefixAutoBanner = document.getElementById('nimPrefixAutoBanner');
            const nimPrefixAutoText = document.getElementById('nimPrefixAutoText');
            const nimPrefixMismatchAlert = document.getElementById('nimPrefixMismatchAlert');
            const nimPrefixMismatchText = document.getElementById('nimPrefixMismatchText');
            const btnAutoFixProdiFromNim = document.getElementById('btnAutoFixProdiFromNim');
            const btnAutoFixProdiLabel = document.getElementById('btnAutoFixProdiLabel');
            const nextBtnStep2 = document.getElementById('btn-next-step-2');
            let suggestedProdiMatch = null;

            function setStep2Blocked(blocked, message, suggestedMatch) {
                suggestedProdiMatch = suggestedMatch || null;
                if (nextBtnStep2) nextBtnStep2.disabled = !!blocked;

                if (blocked && nimPrefixMismatchAlert && nimPrefixMismatchText) {
                    nimPrefixMismatchText.innerHTML = message;
                    nimPrefixMismatchAlert.classList.remove('d-none');

                    if (btnAutoFixProdiFromNim && btnAutoFixProdiLabel) {
                        if (suggestedProdiMatch) {
                            btnAutoFixProdiLabel.textContent = `Pilih ${suggestedProdiMatch.option.text.trim()}`;
                            btnAutoFixProdiFromNim.classList.remove('d-none');
                        } else {
                            btnAutoFixProdiFromNim.classList.add('d-none');
                        }
                    }
                } else if (nimPrefixMismatchAlert) {
                    nimPrefixMismatchAlert.classList.add('d-none');
                    if (btnAutoFixProdiFromNim) btnAutoFixProdiFromNim.classList.add('d-none');
                }
            }

            if (btnAutoFixProdiFromNim) {
                btnAutoFixProdiFromNim.addEventListener('click', function () {
                    if (!suggestedProdiMatch) return;
                    facultySelect.value = suggestedProdiMatch.option.dataset.facultyId;
                    filterStudyPrograms();
                    studyProgramSelect.value = suggestedProdiMatch.option.value;
                    facultySelect.classList.remove('is-invalid');
                    studyProgramSelect.classList.remove('is-invalid');
                    document.getElementById('step2')?.querySelectorAll('.client-val-error').forEach(e => e.remove());
                    window.checkNimProgramMatch(false);
                });
            }

            function filterStudyPrograms() {
                const selectedFacultyId = facultySelect.value;
                for (let option of studyProgramSelect.options) {
                    if (option.value === '') continue;
                    const matches = !selectedFacultyId || option.dataset.facultyId === selectedFacultyId;
                    option.hidden = !matches;
                    option.disabled = !matches;
                }
                const currentOpt = studyProgramSelect.options[studyProgramSelect.selectedIndex];
                if (currentOpt && currentOpt.disabled) studyProgramSelect.value = '';
            }

            window.updateNimRealtimeFeedback = function () {
                if (!nimInputEl) return;
                const clean = normalizeNimValue(nimInputEl.value);
                if (nimInputEl.value !== clean) nimInputEl.value = clean;

                const isGeneral = getSelectedParticipantType() === 'umum';
                if (isGeneral) {
                    if (nimSmartFeedbackEl) nimSmartFeedbackEl.innerHTML = '';
                    nimInputEl.classList.remove('is-valid', 'is-invalid');
                    return;
                }

                if (!clean) {
                    if (nimSmartFeedbackEl) nimSmartFeedbackEl.innerHTML = '';
                    nimInputEl.classList.remove('is-valid', 'is-invalid');
                    updateNimConfirmFeedback();
                    return;
                }

                const analysis = analyzeStudentNim(clean);
                if (!analysis.valid) {
                    nimInputEl.classList.remove('is-valid');
                    if (clean.length >= 4) nimInputEl.classList.add('is-invalid');
                    let html = `<span class="text-danger"><i class="fas fa-exclamation-circle me-1"></i>${analysis.error}</span>`;
                    if (analysis.suggestion) {
                        html += ` <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2 rounded-pill ms-1" id="applyNimSuggestionBtn" data-suggestion="${analysis.suggestion}">Gunakan <strong>${analysis.suggestion}</strong></button>`;
                    }
                    if (nimSmartFeedbackEl) {
                        nimSmartFeedbackEl.innerHTML = html;
                        const applyBtn = document.getElementById('applyNimSuggestionBtn');
                        if (applyBtn) {
                            applyBtn.addEventListener('click', function () {
                                nimInputEl.value = this.getAttribute('data-suggestion');
                                updateNimRealtimeFeedback();
                            });
                        }
                    }
                } else if (analysis.warning) {
                    nimInputEl.classList.remove('is-invalid');
                    nimInputEl.classList.add('is-valid');
                    if (nimSmartFeedbackEl) {
                        nimSmartFeedbackEl.innerHTML = `<span class="text-warning text-dark"><i class="fas fa-exclamation-triangle text-warning me-1"></i>${analysis.warning}</span>`;
                    }
                } else {
                    nimInputEl.classList.remove('is-invalid');
                    nimInputEl.classList.add('is-valid');
                    if (nimSmartFeedbackEl) {
                        nimSmartFeedbackEl.innerHTML = `<span class="text-success"><i class="fas fa-check-circle me-1"></i>Format NIM UHO valid (${clean.length} karakter).</span>`;
                    }
                }

                updateNimConfirmFeedback();
            };

            function updateNimConfirmFeedback() {
                if (!nimConfEl || !nimConfirmFeedbackEl) return;
                if (getSelectedParticipantType() === 'umum') {
                    nimConfirmFeedbackEl.innerHTML = '';
                    return;
                }
                const cleanNim = normalizeNimValue(nimInputEl ? nimInputEl.value : '');
                const cleanConf = normalizeNimValue(nimConfEl.value);
                if (nimConfEl.value !== cleanConf) nimConfEl.value = cleanConf;

                if (!cleanConf) {
                    nimConfEl.classList.remove('is-valid', 'is-invalid');
                    nimConfirmFeedbackEl.innerHTML = '';
                    return;
                }
                if (cleanConf === cleanNim) {
                    nimConfEl.classList.remove('is-invalid');
                    nimConfEl.classList.add('is-valid');
                    nimConfirmFeedbackEl.innerHTML = '<span class="text-success"><i class="fas fa-check-circle me-1"></i>Konfirmasi NIM cocok.</span>';
                } else {
                    nimConfEl.classList.remove('is-valid');
                    nimConfEl.classList.add('is-invalid');
                    nimConfirmFeedbackEl.innerHTML = '<span class="text-danger"><i class="fas fa-times-circle me-1"></i>NIM belum sama, mohon periksa kembali.</span>';
                }
            }

            window.checkNimProgramMatch = function (allowAutoSelect) {
                if (!nimPrefixAutoBanner || !nimPrefixMismatchAlert) return { ok: true };
                if (!allowAutoSelect) nimPrefixAutoBanner.classList.add('d-none');

                if (getSelectedParticipantType() === 'umum') {
                    nimPrefixAutoBanner.classList.add('d-none');
                    setStep2Blocked(false);
                    return { ok: true };
                }

                const cleanNim = normalizeNimValue(nimInputEl ? nimInputEl.value : '');
                if (cleanNim.length < 4) {
                    setStep2Blocked(false);
                    return { ok: true };
                }

                // Find all study programs whose nim_prefix matches the student's NIM
                const matches = [];
                for (let opt of studyProgramSelect.options) {
                    if (!opt.value || !opt.dataset.nimPrefix) continue;
                    const prefixes = opt.dataset.nimPrefix.split(',').map(p => p.trim().toUpperCase()).filter(Boolean);
                    for (const pref of prefixes) {
                        if (cleanNim.startsWith(pref)) {
                            matches.push({ option: opt, prefix: pref });
                            break;
                        }
                    }
                }

                const uniqueSuggested = matches.length === 1 ? matches[0] : null;

                // Auto-select Fakultas & Prodi if still blank and NIM uniquely matches 1 Prodi
                if (allowAutoSelect && !studyProgramSelect.value && uniqueSuggested) {
                    facultySelect.value = uniqueSuggested.option.dataset.facultyId;
                    filterStudyPrograms();
                    studyProgramSelect.value = uniqueSuggested.option.value;
                    if (nimPrefixAutoText) {
                        nimPrefixAutoText.innerHTML = `Fakultas &amp; Program Studi <strong>${uniqueSuggested.option.text.trim()}</strong> otomatis dipilih berdasarkan awalan NIM <code>${uniqueSuggested.prefix}</code>. Pastikan sudah sesuai.`;
                    }
                    nimPrefixAutoBanner.classList.remove('d-none');
                    setStep2Blocked(false);
                    return { ok: true };
                }

                const selectedFacultyId = facultySelect.value;
                const selectedOpt = studyProgramSelect.options[studyProgramSelect.selectedIndex];
                const actualPrefix = cleanNim.slice(0, 4);

                // 1. Check selected Study Program first (strict block if prefix differs)
                if (selectedOpt && selectedOpt.value) {
                    const spPrefixes = (selectedOpt.dataset.nimPrefix || '')
                        .split(',')
                        .map(p => p.trim().toUpperCase())
                        .filter(Boolean);

                    if (spPrefixes.length > 0) {
                        const isMatch = spPrefixes.some(pref => cleanNim.startsWith(pref));
                        if (!isMatch) {
                            const suggestedInfo = uniqueSuggested
                                ? ` Awalan NIM Anda cocok dengan <strong>${uniqueSuggested.option.text.trim()}</strong>.`
                                : '';
                            const msgHtml = `<strong>NIM tidak sesuai dengan Program Studi yang dipilih!</strong> Awalan NIM Anda (<code>${actualPrefix}</code>) berbeda dengan kode NIM <strong>${selectedOpt.text.trim()}</strong> (<code>${spPrefixes.join(' / ')}</code>).${suggestedInfo} Anda tidak dapat melanjutkan sebelum NIM atau Fakultas/Prodi sesuai.`;
                            const plainMsg = `Format NIM (${actualPrefix}) tidak sesuai dengan Program Studi ${selectedOpt.text.trim()} (kode NIM: ${spPrefixes.join(' / ')}).`;
                            setStep2Blocked(true, msgHtml, uniqueSuggested);
                            return { ok: false, field: 'program', message: plainMsg };
                        }
                    } else if (!selectedOpt.text.toUpperCase().includes('UMUM') && matches.length > 0) {
                        // Selected prodi has no nim_prefix, yet the NIM clearly belongs to another mapped prodi
                        const ownerList = matches.map(m => m.option.text.trim()).join(' / ');
                        const msgHtml = `<strong>NIM tidak sesuai dengan Program Studi yang dipilih!</strong> Awalan NIM Anda (<code>${actualPrefix}</code>) terdaftar untuk <strong>${ownerList}</strong>, bukan <strong>${selectedOpt.text.trim()}</strong>. Mohon perbaiki NIM atau pilih Prodi yang sesuai.`;
                        const plainMsg = `Format NIM (${actualPrefix}) terdaftar untuk ${ownerList}, bukan ${selectedOpt.text.trim()}.`;
                        setStep2Blocked(true, msgHtml, uniqueSuggested);
                        return { ok: false, field: 'program', message: plainMsg };
                    }
                } else if (selectedFacultyId && matches.length > 0) {
                    // 2. Faculty already selected (Prodi not chosen yet): warn & block if Faculty doesn't own the NIM prefix
                    const facultyMatches = matches.some(m => m.option.dataset.facultyId === selectedFacultyId);
                    if (!facultyMatches) {
                        const selectedFacText = facultySelect.options[facultySelect.selectedIndex]?.text?.trim() || 'Fakultas terpilih';
                        const ownerList = matches.map(m => m.option.text.trim()).join(' / ');
                        const msgHtml = `<strong>NIM tidak sesuai dengan Fakultas yang dipilih!</strong> Awalan NIM Anda (<code>${actualPrefix}</code>) tidak termasuk dalam <strong>${selectedFacText}</strong> (terdaftar untuk <strong>${ownerList}</strong>). Silakan pilih Fakultas/Prodi yang sesuai atau perbaiki NIM Anda.`;
                        const plainMsg = `Format NIM (${actualPrefix}) tidak sesuai dengan ${selectedFacText}.`;
                        setStep2Blocked(true, msgHtml, uniqueSuggested);
                        return { ok: false, field: 'faculty', message: plainMsg };
                    }
                }

                setStep2Blocked(false);
                return { ok: true };
            };

            if (nimInputEl) {
                nimInputEl.addEventListener('input', window.updateNimRealtimeFeedback);
                nimInputEl.addEventListener('blur', function () {
                    window.updateNimRealtimeFeedback();
                    window.checkNimProgramMatch(false);
                });
            }
            if (nimConfEl) {
                nimConfEl.addEventListener('input', updateNimConfirmFeedback);
                // Prevent copy-paste / drag-drop into confirmation field to force manual re-entry
                ['paste', 'drop'].forEach(evt => {
                    nimConfEl.addEventListener(evt, function (e) {
                        e.preventDefault();
                        if (nimConfirmFeedbackEl) {
                            nimConfirmFeedbackEl.innerHTML = '<span class="text-warning text-dark"><i class="fas fa-keyboard text-warning me-1"></i>Mohon ketik ulang NIM secara manual (copy-paste dinonaktifkan).</span>';
                        }
                    });
                });
            }

            facultySelect.addEventListener('change', function () {
                filterStudyPrograms();
                window.checkNimProgramMatch(false);
            });
            studyProgramSelect.addEventListener('change', function () {
                window.checkNimProgramMatch(false);
            });
            if (facultySelect.value) filterStudyPrograms();
            window.updateNimRealtimeFeedback();

            // Auto-sync Username directly from NIM (Mahasiswa D3/S1/S2/S3) or NIK (Peserta Umum)
            const usernameInput = document.getElementById('username');
            const usernameFieldLabel = document.getElementById('usernameFieldLabel');
            const usernameAutoHelp = document.getElementById('usernameAutoHelp');
            const usernameFeedback = document.getElementById('username-availability-feedback');
            const nextBtnStep4 = document.getElementById('btn-next-step-4');
            let lastCheckedAutoUsername = '';

            async function checkUsernameAvailability(username) {
                if (!username) return;
                if (usernameFeedback) {
                    usernameFeedback.innerHTML = '<span class="text-muted"><i class="fas fa-spinner fa-spin me-1"></i>Memeriksa ketersediaan akun...</span>';
                }
                if (nextBtnStep4) nextBtnStep4.disabled = true;
                try {
                    const res = await fetch(`{{ route('participant.check-username') }}?username=${encodeURIComponent(username)}`);
                    const data = await res.json();
                    if (data.available) {
                        usernameInput.classList.remove('is-invalid');
                        usernameInput.classList.add('is-valid');
                        if (usernameFeedback) usernameFeedback.innerHTML = `<span class="text-success"><i class="fas fa-check-circle me-1"></i>${data.message}</span>`;
                        if (nextBtnStep4) nextBtnStep4.disabled = false;
                    } else {
                        usernameInput.classList.remove('is-valid');
                        usernameInput.classList.add('is-invalid');
                        if (usernameFeedback) usernameFeedback.innerHTML = `<span class="text-danger"><i class="fas fa-times-circle me-1"></i>${data.message}</span>`;
                        if (nextBtnStep4) nextBtnStep4.disabled = true;
                    }
                } catch (e) {
                    if (usernameFeedback) usernameFeedback.innerHTML = '<span class="text-warning"><i class="fas fa-exclamation-triangle me-1"></i>Gagal memeriksa ketersediaan akun.</span>';
                    if (nextBtnStep4) nextBtnStep4.disabled = false;
                }
            }

            window.syncAutoUsernameFromNim = function (triggerCheck) {
                if (!usernameInput) return;
                const isGeneral = getSelectedParticipantType() === 'umum';
                const cleanId = normalizeNimValue(nimInputEl ? nimInputEl.value : '');
                usernameInput.value = cleanId;

                if (usernameFieldLabel) {
                    usernameFieldLabel.textContent = isGeneral
                        ? 'Nama Pengguna (Otomatis NIK)'
                        : 'Nama Pengguna (Otomatis NIM)';
                }
                if (usernameAutoHelp) {
                    usernameAutoHelp.innerHTML = isGeneral
                        ? 'Otomatis menggunakan <strong>NIK / No. Identitas</strong> Anda dari Tahap 1. Tidak perlu membuat username baru.'
                        : 'Otomatis menggunakan <strong>NIM</strong> Anda dari Tahap 1 (berlaku untuk D3, S1, S2, dan S3). Tidak perlu membuat username baru.';
                }

                if (!cleanId) {
                    usernameInput.classList.remove('is-valid', 'is-invalid');
                    if (usernameFeedback) usernameFeedback.innerHTML = '';
                    if (nextBtnStep4) nextBtnStep4.disabled = false;
                    return;
                }

                if (triggerCheck && cleanId !== lastCheckedAutoUsername) {
                    lastCheckedAutoUsername = cleanId;
                    checkUsernameAvailability(cleanId);
                }
            };

            if (nimInputEl) {
                nimInputEl.addEventListener('input', function () {
                    lastCheckedAutoUsername = '';
                    window.syncAutoUsernameFromNim(false);
                });
            }
            window.syncAutoUsernameFromNim(false);

            // Password toggles & generator
            function setupPasswordToggle(inputId, toggleId) {
                const btn = document.getElementById(toggleId);
                const input = document.getElementById(inputId);
                if (btn && input) {
                    btn.addEventListener('click', function () {
                        const isPw = input.type === 'password';
                        input.type = isPw ? 'text' : 'password';
                        const icon = this.querySelector('i');
                        icon.classList.toggle('fa-eye', !isPw);
                        icon.classList.toggle('fa-eye-slash', isPw);
                    });
                }
            }
            setupPasswordToggle('password', 'togglePassword');
            setupPasswordToggle('password_confirmation', 'toggleConfirmPassword');

            const pwInput = document.getElementById('password');
            const pwConf = document.getElementById('password_confirmation');
            const matchFeedback = document.getElementById('password-match-feedback');
            const pwCard = document.getElementById('pwCheckerCard');
            const pwBadge = document.getElementById('pwStrengthBadge');
            const pwCharCount = document.getElementById('pwCharCount');
            const pwSegments = document.querySelectorAll('#pwCheckerCard .pw-segment');
            const pwInvalidAlert = document.getElementById('pwInvalidCharAlert');
            const pwInvalidText = document.getElementById('pwInvalidCharText');
            const copyPwBtn = document.getElementById('copyPasswordBtn');

            function updatePasswordChecker() {
                const val = pwInput.value || '';
                const checks = {
                    length: val.length >= 12,
                    upper: /[A-Z]/.test(val),
                    lower: /[a-z]/.test(val),
                    digit: /\d/.test(val),
                    symbol: /[@$!%*?&]/.test(val),
                };

                // Detect unsupported characters (outside A-Za-z0-9@$!%*?&)
                const invalidChars = val.match(/[^A-Za-z\d@$!%*?&]/g);
                const hasInvalidChars = !!(invalidChars && invalidChars.length > 0);

                if (pwCharCount) pwCharCount.textContent = val.length;

                let score = 0;
                Object.keys(checks).forEach(rule => {
                    const met = checks[rule];
                    if (met) score++;
                    const li = document.querySelector(`#pwRulesList .pw-rule-item[data-rule="${rule}"]`);
                    if (li) {
                        li.classList.toggle('met', met);
                        const icon = li.querySelector('i');
                        if (icon) {
                            icon.className = met ? 'fas fa-check-circle' : 'far fa-circle';
                        }
                    }
                });

                // Invalid character feedback
                if (pwInvalidAlert && pwInvalidText) {
                    if (hasInvalidChars) {
                        const uniqueInvalid = [...new Set(invalidChars)].map(c => c === ' ' ? 'spasi' : `"${c}"`).join(', ');
                        pwInvalidText.textContent = `Karakter tidak didukung (${uniqueInvalid}). Gunakan hanya huruf, angka, dan simbol @$!%*?&.`;
                        pwInvalidAlert.classList.remove('d-none');
                    } else {
                        pwInvalidAlert.classList.add('d-none');
                    }
                }

                // Strength segments & badge
                const allValid = score === 5 && !hasInvalidChars;
                if (pwCard) pwCard.classList.toggle('is-all-valid', allValid);
                if (copyPwBtn) copyPwBtn.classList.toggle('d-none', val.length === 0);

                let fillClass = '';
                let badgeText = 'Belum diisi';
                let badgeClass = 'bg-secondary';

                if (val.length === 0) {
                    score = 0;
                } else if (hasInvalidChars) {
                    fillClass = 'filled-weak';
                    badgeText = 'Karakter Tidak Valid';
                    badgeClass = 'bg-danger';
                } else if (score <= 2) {
                    fillClass = 'filled-weak';
                    badgeText = score === 1 ? 'Sangat Lemah' : 'Lemah';
                    badgeClass = 'bg-danger';
                } else if (score === 3) {
                    fillClass = 'filled-fair';
                    badgeText = 'Cukup';
                    badgeClass = 'bg-warning text-dark';
                } else if (score === 4) {
                    fillClass = 'filled-good';
                    badgeText = 'Hampir Kuat';
                    badgeClass = 'bg-primary';
                } else {
                    fillClass = 'filled-strong';
                    badgeText = 'Sangat Kuat ✓';
                    badgeClass = 'bg-success';
                }

                pwSegments.forEach((seg, idx) => {
                    seg.className = 'pw-segment';
                    if (val.length > 0 && idx < score && fillClass) {
                        seg.classList.add(fillClass);
                    }
                });

                if (pwBadge) {
                    pwBadge.textContent = badgeText;
                    pwBadge.className = `badge rounded-pill ${badgeClass}`;
                }

                if (val.length > 0) {
                    pwInput.classList.toggle('is-valid', allValid);
                    pwInput.classList.toggle('is-invalid', hasInvalidChars);
                } else {
                    pwInput.classList.remove('is-valid', 'is-invalid');
                }
            }

            function checkPwMatch() {
                if (!pwConf.value) {
                    matchFeedback.classList.remove('show');
                    pwConf.classList.remove('is-valid', 'is-invalid');
                    return;
                }
                matchFeedback.classList.add('show');
                if (pwInput.value === pwConf.value) {
                    matchFeedback.textContent = 'Kata sandi cocok ✓';
                    matchFeedback.className = 'small mt-1 collapse show text-success fw-semibold';
                    pwConf.classList.remove('is-invalid');
                    pwConf.classList.add('is-valid');
                } else {
                    matchFeedback.textContent = 'Kata sandi tidak cocok ✕';
                    matchFeedback.className = 'small mt-1 collapse show text-danger fw-semibold';
                    pwConf.classList.remove('is-valid');
                    pwConf.classList.add('is-invalid');
                }
            }

            pwInput.addEventListener('input', function () {
                updatePasswordChecker();
                checkPwMatch();
            });
            pwConf.addEventListener('input', checkPwMatch);
            updatePasswordChecker();

            if (copyPwBtn) {
                copyPwBtn.addEventListener('click', function () {
                    if (!pwInput.value) return;
                    navigator.clipboard.writeText(pwInput.value).then(() => {
                        const orig = this.innerHTML;
                        this.innerHTML = '<i class="fas fa-check me-1"></i>Tersalin!';
                        this.classList.replace('btn-outline-secondary', 'btn-success');
                        setTimeout(() => {
                            this.innerHTML = orig;
                            this.classList.replace('btn-success', 'btn-outline-secondary');
                        }, 1600);
                    });
                });
            }

            const genBtn = document.getElementById('generatePasswordBtn');
            if (genBtn) {
                genBtn.addEventListener('click', function () {
                    const upper = 'ABCDEFGHJKLMNPQRSTUVWXYZ';
                    const lower = 'abcdefghijkmnopqrstuvwxyz';
                    const digits = '23456789';
                    const specials = '@$!%*?&';
                    const all = upper + lower + digits + specials;
                    let chars = [
                        upper[Math.floor(Math.random() * upper.length)],
                        upper[Math.floor(Math.random() * upper.length)],
                        lower[Math.floor(Math.random() * lower.length)],
                        lower[Math.floor(Math.random() * lower.length)],
                        digits[Math.floor(Math.random() * digits.length)],
                        digits[Math.floor(Math.random() * digits.length)],
                        specials[Math.floor(Math.random() * specials.length)],
                        specials[Math.floor(Math.random() * specials.length)],
                    ];
                    while (chars.length < 14) {
                        chars.push(all[Math.floor(Math.random() * all.length)]);
                    }
                    const pwd = chars.sort(() => 0.5 - Math.random()).join('');
                    pwInput.value = pwd;
                    pwConf.value = pwd;
                    pwInput.type = 'text';
                    pwConf.type = 'text';
                    document.querySelector('#togglePassword i').className = 'fas fa-eye-slash';
                    document.querySelector('#toggleConfirmPassword i').className = 'fas fa-eye-slash';
                    updatePasswordChecker();
                    checkPwMatch();
                });
            }

            // NIM Review & Disclaimer checkboxes toggle
            const nimReviewCb = document.getElementById('nimReviewCheckbox');
            const disclaimerCb = document.getElementById('disclaimerCheckbox');
            const submitBtn = document.getElementById('finalSubmitBtn');
            function syncFinalSubmitState() {
                if (!submitBtn) return;
                const nimOk = !nimReviewCb || nimReviewCb.checked;
                const discOk = !disclaimerCb || disclaimerCb.checked;
                submitBtn.disabled = !(nimOk && discOk);
            }
            if (nimReviewCb) {
                nimReviewCb.addEventListener('change', function () {
                    if (this.checked) this.classList.remove('is-invalid');
                    syncFinalSubmitState();
                });
            }
            if (disclaimerCb) {
                disclaimerCb.addEventListener('change', function () {
                    if (this.checked) this.classList.remove('is-invalid');
                    syncFinalSubmitState();
                });
            }
            syncFinalSubmitState();

            // Submit validation & double-submit guard
            const form = document.getElementById('registrationForm');
            form.addEventListener('submit', function (e) {
                if (currentStep !== totalSteps) {
                    e.preventDefault();
                    populateReview();
                    showStep(totalSteps);
                    return false;
                }
                for (let s = 1; s <= totalSteps; s++) {
                    if (!validateStep(s)) {
                        e.preventDefault();
                        showStep(s);
                        showWizardAlert('Harap lengkapi semua data yang wajib diisi sebelum membuat akun.');
                        return false;
                    }
                }
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Membuat Akun...';
            });

            // Auto-open first step with server-side validation errors
            let initialStep = 1;
            for (let i = 1; i <= totalSteps; i++) {
                const stepEl = document.getElementById('step' + i);
                if (stepEl && stepEl.querySelector('.is-invalid')) {
                    initialStep = i;
                    break;
                }
            }
            showStep(initialStep);
        });
    </script>
@endsection
