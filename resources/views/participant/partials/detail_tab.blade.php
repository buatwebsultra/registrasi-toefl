<div class="row g-4">
    <div class="col-lg-12">
        <div class="card premium-card border-0">
            <div class="card-header p-4">
                <h5 class="mb-0 fw-bold text-primary"><i class="fas fa-user-circle me-2"></i>Profil Lengkap Peserta</h5>
            </div>
            <div class="card-body p-4">
                <div class="row g-4">
                    <div class="col-md-8 border-end-md">
                        <div class="p-4 bg-light rounded-4">
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="text-muted small fw-bold text-uppercase d-block mb-1">Nama Lengkap</label>
                                    <div class="h6 fw-bold mb-0">{{ $participant->name }}</div>
                                </div>
                                <div class="col-md-6">
                                    <label class="text-muted small fw-bold text-uppercase d-block mb-1">Username</label>
                                    <div class="h6 fw-bold mb-0 text-primary">{{ $participant->username }}</div>
                                </div>
                            </div>
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="text-muted small fw-bold text-uppercase d-block mb-1">{{ $participant->identity_label }}</label>
                                    <div class="h6 fw-bold mb-0">{{ $participant->nim }}</div>
                                </div>
                                <div class="col-md-6">
                                    <label class="text-muted small fw-bold text-uppercase d-block mb-1">E-mail</label>
                                    <div class="h6 fw-bold mb-0">{{ $participant->email }}</div>
                                </div>
                            </div>
                            <div class="row g-3 mb-4">
                                @if($participant->isGeneral())
                                    <div class="col-md-6">
                                        <label class="text-muted small fw-bold text-uppercase d-block mb-1">Jenis Peserta</label>
                                        <div class="h6 fw-bold mb-0"><span class="badge bg-info text-dark rounded-pill">Peserta Umum</span></div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="text-muted small fw-bold text-uppercase d-block mb-1">Instansi / Asal</label>
                                        <div class="h6 fw-bold mb-0">{{ $participant->institution ?? $participant->major ?? 'Umum' }}</div>
                                    </div>
                                    @if($participant->test_purpose)
                                        <div class="col-md-12">
                                            <label class="text-muted small fw-bold text-uppercase d-block mb-1">Keperluan Tes</label>
                                            <div class="h6 fw-bold mb-0">{{ $participant->test_purpose }}</div>
                                        </div>
                                    @endif
                                @else
                                    <div class="col-md-6">
                                        <label class="text-muted small fw-bold text-uppercase d-block mb-1">Program Studi</label>
                                        <div class="h6 fw-bold mb-0">{{ $participant->academic_level_display }} {{ $participant->major }}</div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="text-muted small fw-bold text-uppercase d-block mb-1">Fakultas</label>
                                        <div class="h6 fw-bold mb-0">{{ $participant->faculty }}</div>
                                    </div>
                                @endif
                            </div>
                            <div class="row g-3 {{ ($participant->hasTestRegistration() || $participant->hasCourseInfo()) ? 'mb-4' : '' }}">
                                <div class="col-md-6">
                                    <label class="text-muted small fw-bold text-uppercase d-block mb-1">TTL</label>
                                    <div class="h6 fw-bold mb-0">{{ $participant->birth_place }}, {{ $participant->birth_date->format('d M Y') }}</div>
                                </div>
                                <div class="col-md-6">
                                    <label class="text-muted small fw-bold text-uppercase d-block mb-1">Kontak</label>
                                    <div class="h6 fw-bold mb-0">{{ $participant->phone }}</div>
                                </div>
                            </div>
                            @if($participant->hasTestRegistration() || $participant->hasCourseInfo())
                                <div class="row g-3 pt-3 border-top">
                                    <div class="col-md-6">
                                        <label class="text-muted small fw-bold text-uppercase d-block mb-1">Riwayat Kursus</label>
                                        <div class="h6 fw-bold mb-0">
                                            @if($participant->has_taken_course)
                                                <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-1">
                                                    <i class="fas fa-chalkboard-teacher me-1"></i>Pernah Kursus
                                                </span>
                                            @else
                                                <span class="text-muted fw-normal">Belum Pernah</span>
                                            @endif

                                            @if($participant->course_verification_status === 'verified')
                                                <span class="badge bg-success rounded-pill ms-1"><i class="fas fa-check-circle me-1"></i>Terverifikasi Admin</span>
                                            @elseif($participant->course_verification_status === 'not_found')
                                                <span class="badge bg-danger rounded-pill ms-1"><i class="fas fa-times-circle me-1"></i>Tidak Sesuai</span>
                                            @elseif($participant->hasCourseInfo())
                                                <span class="badge bg-warning text-dark rounded-pill ms-1"><i class="fas fa-clock me-1"></i>Menunggu Pengecekan Admin</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="text-muted small fw-bold text-uppercase d-block mb-1">Keterangan Tambahan Peserta</label>
                                        <div class="small fw-semibold text-dark mb-0">{{ $participant->course_notes ?: '-' }}</div>
                                        @if($participant->course_admin_notes)
                                            <div class="small text-muted mt-1">
                                                <i class="fas fa-user-shield me-1 text-primary"></i><strong>Catatan Admin:</strong> {{ $participant->course_admin_notes }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center p-3">
                            <label class="text-muted small fw-bold text-uppercase d-block mb-3">Foto Identitas</label>
                            
                            <div id="photo-frame-trigger" class="profile-photo-frame mb-3" style="cursor: pointer;">
                                @if($participant->photo_path && (\Storage::disk('private')->exists($participant->photo_path) || \Storage::disk('public')->exists($participant->photo_path)))
                                    <img src="{{ route('participant.file.download', ['id' => $participant->id, 'type' => 'photo']) }}"
                                         alt="Foto Peserta"
                                         class="profile-photo">
                                @else
                                    <div class="d-flex align-items-center justify-content-center h-100 bg-light text-muted">
                                        <div class="text-center">
                                            <i class="fas fa-user fa-3x mb-2"></i>
                                            <div class="small">Foto Tidak Tersedia</div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                            
                            <div class="small text-muted">Klik foto untuk melihat ukuran penuh</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
