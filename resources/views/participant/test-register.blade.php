@extends('layouts.app')

@section('title', 'Daftar Tes TOEFL')

@section('content')
    <style nonce="{{ $csp_nonce ?? '' }}">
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

        .phase-pill.done {
            background: #ecfdf5;
            color: #065f46;
        }

        .phase-pill.active {
            background: #0d6efd;
            color: #ffffff;
        }

        .upload-preview-box img {
            max-width: 100%;
            max-height: 220px;
            border-radius: 0.75rem;
            border: 1px solid #cbd5e1;
            object-fit: contain;
            cursor: pointer;
            transition: transform 0.2s ease;
        }

        .upload-preview-box img:hover {
            transform: scale(1.02);
        }
    </style>

    <div class="py-2">
        <div class="row justify-content-center mb-3">
            <div class="col-lg-10 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h1 class="fw-bold text-primary mb-1">Pendaftaran Tes TOEFL</h1>
                    <p class="text-muted mb-0">Pilih jadwal ujian yang tersedia dan unggah bukti/slip pembayaran Anda.</p>
                </div>
                <a href="{{ route('participant.dashboard', $participant->id) }}" class="btn btn-outline-secondary rounded-pill px-4">
                    <i class="fas fa-arrow-left me-1"></i>Kembali ke Dashboard
                </a>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-10">
                <!-- 2-Phase Flow Indicator -->
                <div class="phase-banner shadow-sm">
                    <span class="phase-pill done">
                        <i class="fas fa-check-circle"></i> Tahap 1: Akun Aktif
                    </span>
                    <i class="fas fa-arrow-right text-muted d-none d-sm-inline"></i>
                    <span class="phase-pill active">
                        <i class="fas fa-calendar-check"></i> Tahap 2: Daftar Tes &amp; Upload Slip Pembayaran
                    </span>
                </div>

                <!-- Participant Summary Card -->
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-4">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                            <div>
                                <div class="small text-muted text-uppercase fw-bold mb-1">
                                    Data Akun Peserta
                                    <span class="badge bg-{{ $participant->isGeneral() ? 'info text-dark' : 'primary' }} rounded-pill ms-1">{{ $participant->participant_type_label }}</span>
                                </div>
                                <h5 class="fw-bold mb-1 text-dark">{{ $participant->name }}</h5>
                                <div class="small text-muted">
                                    <span class="me-3"><i class="fas fa-id-card me-1 text-primary"></i>{{ $participant->identity_label }}: <strong>{{ $participant->nim }}</strong></span>
                                    @if($participant->isGeneral())
                                        <span class="me-3"><i class="fas fa-building me-1 text-primary"></i>{{ $participant->institution ?? $participant->major ?? 'Umum' }}</span>
                                        @if($participant->test_purpose)
                                            <span><i class="fas fa-briefcase me-1 text-primary"></i>{{ $participant->test_purpose }}</span>
                                        @endif
                                    @else
                                        <span><i class="fas fa-university me-1 text-primary"></i>{{ $participant->faculty }} — {{ $participant->major }}</span>
                                    @endif
                                </div>
                            </div>
                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2 fw-semibold">
                                <i class="fas fa-check-circle me-1"></i>Data Diri &amp; Identitas Tersimpan
                            </span>
                        </div>
                    </div>
                </div>

                @if($schedules->isEmpty())
                    <div class="card border-0 shadow-lg rounded-4">
                        <div class="card-body p-5 text-center">
                            <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                                style="width: 80px; height: 80px;">
                                <i class="fas fa-calendar-times fa-2x text-muted"></i>
                            </div>
                            <h4 class="fw-bold text-dark mb-2">Belum Ada Jadwal Tes Tersedia</h4>
                            <p class="text-muted mb-4">Saat ini belum ada jadwal ujian TOEFL yang dibuka atau semua kuota telah penuh. Akun Anda sudah aktif — silakan cek kembali secara berkala.</p>
                            <a href="{{ route('participant.dashboard', $participant->id) }}" class="btn btn-primary rounded-pill px-4">
                                <i class="fas fa-home me-2"></i>Kembali ke Dashboard
                            </a>
                        </div>
                    </div>
                @else
                    <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                        <div class="card-header bg-white border-bottom p-4">
                            <h5 class="mb-0 fw-bold text-primary">
                                <i class="fas fa-file-invoice-dollar me-2"></i>Pilih Jadwal &amp; Upload Bukti Pembayaran
                            </h5>
                        </div>
                        <div class="card-body p-4 p-md-5">
                            <form action="{{ route('participant.test.register', $participant->id) }}" method="POST"
                                enctype="multipart/form-data" id="testRegistrationForm">
                                @csrf

                                <div class="row g-3 mb-4">
                                    <div class="col-md-7">
                                        <label for="schedule_id" class="form-label fw-semibold">
                                            Pilih Jadwal Tes Tersedia <span class="text-danger">*</span>
                                        </label>
                                        <select class="form-select @error('schedule_id') is-invalid @enderror"
                                            id="schedule_id" name="schedule_id" required>
                                            <option value="">-- Pilih jadwal ujian --</option>
                                            @foreach($schedules as $schedule)
                                                @php
                                                    $remaining = max(0, $schedule->capacity - $schedule->used_capacity);
                                                @endphp
                                                <option value="{{ $schedule->id }}"
                                                    data-date="{{ $schedule->date->format('d M Y') }}"
                                                    data-time="{{ $schedule->time ? \Carbon\Carbon::parse($schedule->time)->format('H:i') : '08:00' }}"
                                                    data-room="{{ $schedule->room }}"
                                                    data-category="{{ $schedule->category }}"
                                                    data-used="{{ $schedule->used_capacity }}"
                                                    data-capacity="{{ $schedule->capacity }}"
                                                    data-remaining="{{ $remaining }}"
                                                    {{ (string) $selectedScheduleId === (string) $schedule->id ? 'selected' : '' }}>
                                                    {{ $schedule->date->format('d M Y') }} • {{ $schedule->time ? \Carbon\Carbon::parse($schedule->time)->format('H:i') : '08:00' }} WITA — Ruang {{ $schedule->room }} (Sisa {{ $remaining }}/{{ $schedule->capacity }} kursi)
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('schedule_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-5">
                                        <label for="test_category" class="form-label fw-semibold">
                                            Kategori Tes <span class="text-danger">*</span>
                                        </label>
                                        @if($participant->isGeneral())
                                            <input type="hidden" name="test_category" value="TOEFL Equivalent">
                                            <input type="text" class="form-control bg-light fw-semibold" id="test_category"
                                                value="TOEFL Equivalent" readonly>
                                            <div class="form-text">Kategori tes otomatis <strong>TOEFL Equivalent</strong> untuk Peserta Umum.</div>
                                        @else
                                            <select class="form-select @error('test_category') is-invalid @enderror"
                                                id="test_category" name="test_category" required>
                                                <option value="">-- Pilih Kategori Tes --</option>
                                                @foreach($categories as $category)
                                                    <option value="{{ $category }}" {{ old('test_category') == $category ? 'selected' : '' }}>
                                                        {{ $category }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('test_category')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        @endif
                                    </div>
                                </div>

                                <!-- Selected Schedule Preview Box -->
                                <div id="selectedScheduleBox" class="alert alert-primary bg-primary bg-opacity-10 border-0 rounded-4 p-3 mb-4 d-none">
                                    <div class="row g-2 align-items-center small">
                                        <div class="col-6 col-md-3">
                                            <div class="text-muted">Tanggal</div>
                                            <div class="fw-bold text-dark" id="previewSchedDate">-</div>
                                        </div>
                                        <div class="col-6 col-md-3">
                                            <div class="text-muted">Waktu</div>
                                            <div class="fw-bold text-dark" id="previewSchedTime">-</div>
                                        </div>
                                        <div class="col-6 col-md-3">
                                            <div class="text-muted">Ruangan</div>
                                            <div class="fw-bold text-dark" id="previewSchedRoom">-</div>
                                        </div>
                                        <div class="col-6 col-md-3">
                                            <div class="text-muted">Sisa Kuota</div>
                                            <div class="fw-bold text-primary" id="previewSchedQuota">-</div>
                                        </div>
                                    </div>
                                </div>

                                <hr class="my-4 opacity-25">

                                <!-- Payment Time -->
                                <div class="mb-4">
                                    <label class="form-label fw-semibold d-block">
                                        Waktu Pembayaran (Sesuai Slip/Struk) <span class="text-danger">*</span>
                                    </label>
                                    <div class="row g-2 align-items-start">
                                        <div class="col-12 col-md-6">
                                            <input type="date" class="form-control @error('payment_date') is-invalid @enderror"
                                                id="payment_date" name="payment_date" value="{{ old('payment_date') }}"
                                                max="{{ date('Y-m-d') }}" required>
                                            @error('payment_date')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <div class="form-text">Tanggal transaksi pada slip pembayaran</div>
                                        </div>
                                        <div class="col-12 col-md-6">
                                            <div class="input-group">
                                                <input type="text" inputmode="numeric" maxlength="2"
                                                    class="form-control text-center time-segment @error('payment_hour') is-invalid @enderror"
                                                    id="payment_hour" name="payment_hour" data-max="23" data-next="payment_minute"
                                                    value="{{ old('payment_hour') }}" placeholder="JJ" aria-label="Jam pembayaran (00-23)" required>
                                                <span class="input-group-text fw-bold">:</span>
                                                <input type="text" inputmode="numeric" maxlength="2"
                                                    class="form-control text-center time-segment @error('payment_minute') is-invalid @enderror"
                                                    id="payment_minute" name="payment_minute" data-max="59" data-next="payment_second"
                                                    value="{{ old('payment_minute') }}" placeholder="MM" aria-label="Menit pembayaran (00-59)" required>
                                                <span class="input-group-text fw-bold">:</span>
                                                <input type="text" inputmode="numeric" maxlength="2"
                                                    class="form-control text-center time-segment @error('payment_second') is-invalid @enderror"
                                                    id="payment_second" name="payment_second" data-max="59"
                                                    value="{{ old('payment_second') }}" placeholder="DD" aria-label="Detik pembayaran (00-59)" required>
                                            </div>
                                            <div class="form-text">Ketik Jam : Menit : Detik (contoh: <code>14:35:08</code>) persis seperti di struk transfer.</div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Payment Proof Upload -->
                                <div class="mb-4">
                                    <div class="p-4 border rounded-4 bg-light bg-opacity-50">
                                        <label for="payment_proof" class="form-label fw-semibold">
                                            <i class="fas fa-receipt text-primary me-1"></i>Unggah Bukti / Slip Pembayaran <span class="text-danger">*</span>
                                        </label>
                                        <input type="file"
                                            class="form-control @error('payment_proof') is-invalid @enderror"
                                            id="payment_proof" name="payment_proof"
                                            accept="image/jpeg,image/jpg,image/png" required>
                                        @error('payment_proof')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <div class="form-text">Format JPG atau PNG (maksimal 1MB). Pastikan nominal, tanggal, dan jam transaksi terlihat jelas.</div>
                                        <div id="payment_proof_preview" class="mt-3 upload-preview-box"></div>
                                    </div>
                                </div>

                                <!-- Riwayat Kursus & Keterangan Tambahan (Opsional - Semua Peserta) -->
                                <div class="mb-4">
                                    <div class="p-4 border rounded-4 bg-white">
                                        <h6 class="fw-bold text-dark mb-1">
                                            <i class="fas fa-chalkboard-teacher text-primary me-1"></i>Riwayat Kursus &amp; Keterangan Tambahan
                                            <span class="badge bg-light text-muted border fw-normal ms-1">Opsional</span>
                                        </h6>
                                        <p class="text-muted small mb-3">
                                            Berlaku untuk semua peserta (Umum, D3, S1, S2, dan S3). Tuliskan jika Anda pernah mengikuti kursus atau ada keterangan lain yang perlu diverifikasi oleh admin.
                                        </p>

                                        @php
                                            $oldCourseVal = old('has_taken_course', $participant->has_taken_course ? '1' : '0');
                                        @endphp
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold d-block">Status Riwayat Kursus</label>
                                            <div class="d-flex flex-wrap gap-3">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="has_taken_course" id="test_course_no" value="0"
                                                        {{ (string) $oldCourseVal === '0' ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="test_course_no">Belum Pernah Kursus</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="has_taken_course" id="test_course_yes" value="1"
                                                        {{ (string) $oldCourseVal === '1' ? 'checked' : '' }}>
                                                    <label class="form-check-label fw-semibold text-primary" for="test_course_yes">Pernah Kursus</label>
                                                </div>
                                            </div>
                                        </div>

                                        <div>
                                            <label for="course_notes" class="form-label fw-semibold">
                                                Keterangan Kursus / Keterangan Lainnya <span class="text-muted fw-normal">(Opsional)</span>
                                            </label>
                                            <textarea class="form-control @error('course_notes') is-invalid @enderror"
                                                id="course_notes" name="course_notes" rows="3" maxlength="1000"
                                                placeholder="Contoh: Pernah ikut kursus TOEFL di UPA Bahasa UHO bulan ... / Pernah ikut tes sebelumnya tanggal ... / Keterangan lain yang perlu diketahui admin.">{{ old('course_notes', $participant->course_notes) }}</textarea>
                                            @error('course_notes')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-2">
                                    <a href="{{ route('participant.dashboard', $participant->id) }}"
                                        class="btn btn-outline-secondary rounded-pill px-4">
                                        Batal
                                    </a>
                                    <button type="submit" class="btn btn-primary btn-lg rounded-pill px-5 shadow-sm fw-semibold" id="submitTestBtn">
                                        <i class="fas fa-paper-plane me-2"></i>Kirim Pendaftaran Tes
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Image Preview Modal -->
    <div class="modal fade" id="imagePreviewModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">Pratinjau Bukti Pembayaran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body p-4 text-center">
                    <img id="previewModalImage" src="" alt="Pratinjau Bukti Pembayaran" class="img-fluid rounded-3 shadow-sm"
                        style="max-height: 75vh; width: auto; object-fit: contain;">
                </div>
                <div class="modal-footer border-0 pt-0 pb-4 text-center d-block">
                    <button type="button" class="btn btn-secondary px-5 py-2 rounded-pill" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Payment Error Modal -->
    <div class="modal fade" id="paymentErrorModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-body p-5 text-center">
                    <div class="mb-4">
                        <i class="fas fa-exclamation-circle fa-4x text-danger"></i>
                    </div>
                    <h4 class="fw-bold mb-3 text-danger">Slip Pembayaran Sudah Digunakan!</h4>
                    <p class="text-muted mb-4" id="paymentErrorMessage"></p>
                    <button type="button" class="btn btn-primary px-5 py-2 rounded-pill" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script nonce="{{ $csp_nonce ?? '' }}">
        document.addEventListener('DOMContentLoaded', function () {
            // Schedule preview & auto-select category
            const scheduleSelect = document.getElementById('schedule_id');
            const categorySelect = document.getElementById('test_category');
            const previewBox = document.getElementById('selectedScheduleBox');

            function syncSchedulePreview() {
                if (!scheduleSelect || !previewBox) return;
                const opt = scheduleSelect.options[scheduleSelect.selectedIndex];
                if (!opt || !opt.value) {
                    previewBox.classList.add('d-none');
                    return;
                }
                document.getElementById('previewSchedDate').textContent = opt.dataset.date || '-';
                document.getElementById('previewSchedTime').textContent = (opt.dataset.time || '-') + ' WITA';
                document.getElementById('previewSchedRoom').textContent = opt.dataset.room || '-';
                document.getElementById('previewSchedQuota').textContent = `${opt.dataset.remaining} dari ${opt.dataset.capacity} kursi`;
                previewBox.classList.remove('d-none');

                // Auto-select matching category if available (only for <select>, not fixed general input)
                if (categorySelect && categorySelect.tagName === 'SELECT' && opt.dataset.category) {
                    for (let cOpt of categorySelect.options) {
                        if (cOpt.value === opt.dataset.category) {
                            categorySelect.value = opt.dataset.category;
                            break;
                        }
                    }
                }
            }

            if (scheduleSelect) {
                scheduleSelect.addEventListener('change', syncSchedulePreview);
                syncSchedulePreview();
            }

            // Numeric time segment helpers (HH:MM:SS)
            document.querySelectorAll('.time-segment').forEach(seg => {
                seg.addEventListener('input', function () {
                    this.value = this.value.replace(/\D/g, '').slice(0, 2);
                    const max = parseInt(this.dataset.max, 10);
                    if (this.value.length === 2) {
                        let num = parseInt(this.value, 10);
                        if (num > max) this.value = String(max).padStart(2, '0');
                        if (this.dataset.next) {
                            const nextEl = document.getElementById(this.dataset.next);
                            if (nextEl) nextEl.focus();
                        }
                    }
                });
                seg.addEventListener('blur', function () {
                    if (this.value !== '') {
                        const max = parseInt(this.dataset.max, 10);
                        let num = Math.min(Math.max(parseInt(this.value, 10) || 0, 0), max);
                        this.value = String(num).padStart(2, '0');
                    }
                });
            });

            // Payment proof live preview & validation
            const paymentInput = document.getElementById('payment_proof');
            const previewEl = document.getElementById('payment_proof_preview');

            if (paymentInput && previewEl) {
                paymentInput.addEventListener('change', function () {
                    previewEl.innerHTML = '';
                    this.classList.remove('is-invalid');
                    const prevErr = this.parentNode.querySelector('.client-file-error');
                    if (prevErr) prevErr.remove();

                    const file = this.files && this.files[0];
                    if (!file) return;

                    const sizeMB = file.size / 1024 / 1024;
                    const ext = file.name.split('.').pop().toLowerCase();
                    let errMsg = '';
                    if (sizeMB > 1) {
                        errMsg = `Ukuran file terlalu besar (${sizeMB.toFixed(2)}MB). Maksimal 1MB.`;
                    } else if (!['jpg', 'jpeg', 'png'].includes(ext)) {
                        errMsg = 'Format file tidak didukung. Gunakan JPG atau PNG.';
                    }

                    if (errMsg) {
                        this.classList.add('is-invalid');
                        const err = document.createElement('div');
                        err.className = 'invalid-feedback client-file-error d-block';
                        err.textContent = errMsg;
                        this.parentNode.appendChild(err);
                        return;
                    }

                    const reader = new FileReader();
                    reader.onload = function (e) {
                        const wrapper = document.createElement('div');
                        wrapper.className = 'p-3 bg-white border rounded-3 text-center';

                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.alt = 'Pratinjau Bukti Pembayaran';
                        img.title = 'Klik untuk perbesar';
                        img.addEventListener('click', function () {
                            document.getElementById('previewModalImage').src = e.target.result;
                            new bootstrap.Modal(document.getElementById('imagePreviewModal')).show();
                        });

                        const caption = document.createElement('div');
                        caption.className = 'small text-muted mt-2';
                        caption.textContent = `${file.name} (${(file.size / 1024).toFixed(1)} KB) — Klik gambar untuk perbesar`;

                        wrapper.appendChild(img);
                        wrapper.appendChild(caption);
                        previewEl.appendChild(wrapper);
                    };
                    reader.readAsDataURL(file);
                });
            }

            // Submit guard & padding
            const form = document.getElementById('testRegistrationForm');
            const submitBtn = document.getElementById('submitTestBtn');
            if (form && submitBtn) {
                form.addEventListener('submit', function () {
                    document.querySelectorAll('.time-segment').forEach(seg => {
                        if (seg.value !== '') {
                            seg.value = String(parseInt(seg.value, 10) || 0).padStart(2, '0');
                        }
                    });
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Mengirim Pendaftaran...';
                });
            }

            @if(session('payment_error'))
                const paymentModal = new bootstrap.Modal(document.getElementById('paymentErrorModal'));
                document.getElementById('paymentErrorMessage').textContent = @json(session('payment_error'));
                paymentModal.show();
            @endif
        });
    </script>
@endsection
