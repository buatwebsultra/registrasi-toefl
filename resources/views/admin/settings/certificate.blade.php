@extends('layouts.app')

@section('title', 'Pengaturan Pejabat Penandatangan & Sertifikat')

@section('content')
<style nonce="{{ $csp_nonce ?? '' }}">
    :root {
        --premium-blue: #1e3a8a;
        --premium-indigo: #4338ca;
        --premium-slate: #0f172a;
    }

    .settings-header {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%);
        border-radius: 1.5rem;
        padding: 2.25rem;
        color: white;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.25);
    }

    .premium-card {
        border: none;
        border-radius: 1.25rem;
        background: white;
        box-shadow: 0 10px 20px -3px rgba(0, 0, 0, 0.05);
        overflow: hidden;
        border: 1px solid rgba(226, 232, 240, 0.8);
        margin-bottom: 1.5rem;
    }

    .premium-card .card-header {
        background: #f8fafc;
        border-bottom: 1px solid #f1f5f9;
        padding: 1.25rem 1.5rem;
    }

    .form-control-premium {
        border-radius: 0.75rem;
        padding: 0.75rem 1rem;
        border: 1px solid #cbd5e1;
        background: #f8fafc;
        transition: all 0.2s ease-in-out;
    }

    .form-control-premium:focus {
        background: white;
        border-color: #3b82f6;
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.15);
    }

    .signature-thumb-box {
        background-color: #ffffff;
        background-image: 
            linear-gradient(45deg, #f1f5f9 25%, transparent 25%), 
            linear-gradient(-45deg, #f1f5f9 25%, transparent 25%), 
            linear-gradient(45deg, transparent 75%, #f1f5f9 75%), 
            linear-gradient(-45deg, transparent 75%, #f1f5f9 75%);
        background-size: 10px 10px;
        background-position: 0 0, 0 5px, 5px -5px, -5px 0px;
        border: 1px dashed #cbd5e1;
        border-radius: 0.5rem;
        padding: 0.5rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 55px;
        min-width: 90px;
    }

    .signature-preview-box {
        background-color: #ffffff;
        background-image: 
            linear-gradient(45deg, #f1f5f9 25%, transparent 25%), 
            linear-gradient(-45deg, #f1f5f9 25%, transparent 25%), 
            linear-gradient(45deg, transparent 75%, #f1f5f9 75%), 
            linear-gradient(-45deg, transparent 75%, #f1f5f9 75%);
        background-size: 16px 16px;
        background-position: 0 0, 0 8px, 8px -8px, -8px 0px;
        border: 2px dashed #cbd5e1;
        border-radius: 1rem;
        padding: 1.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 140px;
        position: relative;
    }

    .mockup-certificate-box {
        background: #ffffff;
        border: 2px solid #e2e8f0;
        border-radius: 1rem;
        padding: 2rem;
        text-align: center;
        box-shadow: inset 0 2px 4px rgba(0,0,0,0.02);
    }

    .mockup-title {
        font-size: 0.9rem;
        font-weight: 600;
        color: #334155;
        margin-bottom: 0.5rem;
    }

    .mockup-signature-img-container {
        height: 100px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0.5rem 0;
    }

    .mockup-signature-img {
        max-height: 95px;
        max-width: 180px;
        object-fit: contain;
    }

    .mockup-name {
        font-weight: 700;
        font-size: 0.95rem;
        color: #0f172a;
        text-decoration: underline;
        margin-bottom: 0.2rem;
    }

    .mockup-nip {
        font-size: 0.825rem;
        color: #475569;
    }

    .table-signers th {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        font-weight: 700;
        color: #64748b;
        background: #f8fafc;
        border-bottom: 2px solid #e2e8f0;
    }

    .table-signers td {
        vertical-align: middle;
        padding: 1rem 1.25rem;
    }
</style>

<div class="container-fluid px-0">
    <!-- Header -->
    <div class="settings-header">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-outline-light rounded-pill px-3 mb-3">
                    <i class="fas fa-arrow-left me-2"></i>Kembali ke Dashboard
                </a>
                <h2 class="fw-bold mb-2">Pengaturan Pejabat Sertifikat & TTD Digital</h2>
                <p class="text-white-50 mb-0">
                    Kelola masa jabatan pejabat penandatangan sertifikat TOEFL. Sertifikat lama tetap menggunakan pejabat lama berdasarkan tanggal ujian, sedangkan sertifikat baru otomatis menggunakan pejabat baru.
                </p>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <button type="button" class="btn btn-primary rounded-pill px-4 py-2 shadow fw-bold" data-bs-toggle="modal" data-bs-target="#modalAddSigner">
                    <i class="fas fa-user-plus me-2"></i>Tambah Pejabat Baru
                </button>
            </div>
        </div>
    </div>

    <!-- Alert Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm border-0 mb-4" role="alert">
            <div class="d-flex align-items-center">
                <i class="fas fa-check-circle fa-lg me-3"></i>
                <div>{{ session('success') }}</div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm border-0 mb-4" role="alert">
            <div class="d-flex align-items-center">
                <i class="fas fa-exclamation-triangle fa-lg me-3"></i>
                <div>{{ session('error') }}</div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm border-0 mb-4" role="alert">
            <div class="d-flex align-items-start">
                <i class="fas fa-exclamation-circle fa-lg me-3 mt-1"></i>
                <div>
                    <strong>Periksa kembali formulir:</strong>
                    <ul class="mb-0 mt-1 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Information Card -->
    <div class="alert alert-info border-0 shadow-sm rounded-4 mb-4 p-3 bg-white border-start border-4 border-primary">
        <div class="d-flex align-items-center">
            <div class="me-3 fs-3 text-primary">
                <i class="fas fa-lightbulb"></i>
            </div>
            <div class="small">
                <strong class="text-dark d-block mb-1">Mekanisme Masa Jabatan & Keaslian Sertifikat:</strong>
                <span class="text-secondary">
                    Pejabat penandatangan pada sertifikat ditentukan berdasarkan <strong>tanggal ujian peserta</strong>. Jika Anda menambahkan pejabat baru dengan tanggal mulai tertentu, peserta yang mengikuti ujian sebelum tanggal tersebut <strong>tetap ditandatangani oleh pejabat lama</strong> (nama, NIP, dan TTD tidak berubah). Peserta dengan tanggal ujian pada atau setelah tanggal mulai pejabat baru akan otomatis menggunakan data pejabat baru.
                </span>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Left Column: Signers History Table -->
        <div class="col-xl-7 col-lg-6">
            <div class="premium-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold text-dark">
                        <i class="fas fa-history me-2 text-primary"></i>Riwayat Masa Jabatan Pejabat
                    </h5>
                    <span class="badge bg-secondary rounded-pill px-3 py-1">Total: {{ $signers->count() }} Pejabat</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-signers table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Pejabat Penandatangan</th>
                                    <th>Masa Jabatan & Status</th>
                                    <th>TTD & Stempel</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($signers as $signer)
                                    @php
                                        $badge = $signer->status_badge;
                                    @endphp
                                    <tr>
                                        <td>
                                            <div class="fw-bold text-dark fs-6">{{ $signer->name }}</div>
                                            <div class="text-muted small">NIP. {{ $signer->nip }}</div>
                                            <div class="text-primary small mt-1 font-monospace">{{ $signer->title }}</div>
                                        </td>
                                        <td>
                                            <span class="badge {{ $badge['class'] }} rounded-pill px-2.5 py-1 mb-1">
                                                {{ $badge['label'] }}
                                            </span>
                                            <div class="small text-secondary fw-semibold">
                                                {{ $signer->period_label }}
                                            </div>
                                            <div class="text-muted" style="font-size: 0.725rem;">
                                                Mulai: {{ $signer->start_date ? $signer->start_date->format('d/m/Y') : '-' }} 
                                                s.d. {{ $signer->end_date ? $signer->end_date->format('d/m/Y') : 'Sekarang' }}
                                            </div>
                                        </td>
                                        <td>
                                            <div class="signature-thumb-box">
                                                <img src="{{ $signer->getSignatureUrl() }}" 
                                                     alt="TTD {{ $signer->name }}" 
                                                     style="max-height: 40px; max-width: 80px; object-fit: contain;">
                                            </div>
                                            <div class="mt-1">
                                                @if($signer->isCustomSignature())
                                                    <span class="badge bg-light text-success border border-success-subtle" style="font-size: 0.65rem;">Kustom</span>
                                                @else
                                                    <span class="badge bg-light text-secondary border border-secondary-subtle" style="font-size: 0.65rem;">Default</span>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="text-end">
                                            <div class="d-inline-flex gap-1">
                                                <!-- Edit Button -->
                                                <button type="button" 
                                                        class="btn btn-sm btn-outline-primary rounded-pill btn-edit-signer" 
                                                        data-id="{{ $signer->id }}"
                                                        data-title="{{ $signer->title }}"
                                                        data-name="{{ $signer->name }}"
                                                        data-nip="{{ $signer->nip }}"
                                                        data-start-date="{{ $signer->start_date ? $signer->start_date->format('Y-m-d') : '' }}"
                                                        data-end-date="{{ $signer->end_date ? $signer->end_date->format('Y-m-d') : '' }}"
                                                        data-signature-url="{{ $signer->getSignatureUrl() }}"
                                                        data-is-custom="{{ $signer->isCustomSignature() ? '1' : '0' }}"
                                                        title="Edit Data Pejabat">
                                                    <i class="fas fa-edit"></i>
                                                </button>

                                                <!-- Reset Signature Button (if custom) -->
                                                @if($signer->isCustomSignature())
                                                    <button type="button" 
                                                            class="btn btn-sm btn-outline-warning rounded-pill btn-reset-signature" 
                                                            data-id="{{ $signer->id }}"
                                                            data-name="{{ $signer->name }}"
                                                            title="Kembalikan TTD ke Default Sistem">
                                                        <i class="fas fa-undo"></i>
                                                    </button>
                                                @endif

                                                <!-- Delete Button (only if count > 1) -->
                                                @if($signers->count() > 1)
                                                    <button type="button" 
                                                            class="btn btn-sm btn-outline-danger rounded-pill btn-delete-signer" 
                                                            data-id="{{ $signer->id }}"
                                                            data-name="{{ $signer->name }}"
                                                            title="Hapus Pejabat">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted">
                                            Belum ada data pejabat penandatangan.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Interactive Certificate Date Simulator -->
        <div class="col-xl-5 col-lg-6">
            <div class="premium-card">
                <div class="card-header bg-white">
                    <h5 class="mb-0 fw-bold text-dark">
                        <i class="fas fa-eye me-2 text-indigo"></i>Simulasi Tampilan Sertifikat
                    </h5>
                    <p class="text-muted small mb-0 mt-1">
                        Pilih tanggal ujian untuk menguji pejabat mana yang otomatis menandatangani sertifikat pada tanggal tersebut.
                    </p>
                </div>
                <div class="card-body p-4">
                    <!-- Date Picker for Simulation -->
                    <div class="mb-4">
                        <label class="form-label fw-bold small text-uppercase text-secondary" for="sim-date-input">
                            <i class="fas fa-calendar-alt me-1 text-primary"></i>Simulasi Tanggal Ujian Peserta
                        </label>
                        <div class="input-group">
                            <input type="date" 
                                   id="sim-date-input" 
                                   class="form-control form-control-premium" 
                                   value="{{ now()->format('Y-m-d') }}">
                            <button type="button" class="btn btn-outline-secondary px-3" id="btn-set-today">
                                Hari Ini
                            </button>
                        </div>
                        <div class="form-text mt-1 text-primary" id="sim-status-text">
                            Menampilkan penandatangan untuk tanggal ujian hari ini.
                        </div>
                    </div>

                    <!-- Certificate Mockup Block -->
                    <div class="mockup-certificate-box">
                        <div class="badge bg-light text-dark border mb-3 px-3 py-1" id="sim-badge-period">
                            Periode Aktif
                        </div>
                        <div class="mockup-title" id="sim-preview-title">
                            Head of UPA Bahasa UHO,
                        </div>
                        <div class="mockup-signature-img-container">
                            <img src="{{ asset('signature.png') }}" 
                                 id="sim-mockup-img" 
                                 class="mockup-signature-img" 
                                 alt="Signature Mockup">
                        </div>
                        <div class="mockup-name" id="sim-preview-name">
                            Nama Pejabat
                        </div>
                        <div class="mockup-nip" id="sim-preview-nip">
                            NIP. -
                        </div>
                    </div>

                    <div class="mt-3 p-3 bg-light rounded-3 small text-muted">
                        <i class="fas fa-info-circle text-primary me-1"></i>
                        Pada lembar sertifikat asli, jika admin mengatur override nama/NIP khusus pada suatu jadwal sesi, maka nama sesi tersebut yang diutamakan. Jika tidak, data pejabat di atas yang digunakan.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Hidden Action Forms for Delete & Reset -->
<form id="form-delete-signer" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>

<form id="form-reset-signer-signature" method="POST" style="display: none;">
    @csrf
</form>

<!-- Modal Tambah Pejabat Baru -->
<div class="modal fade" id="modalAddSigner" tabindex="-1" aria-labelledby="modalAddSignerLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pb-0 px-4 pt-4">
                <div>
                    <h5 class="modal-title fw-bold text-dark" id="modalAddSignerLabel">
                        <i class="fas fa-user-plus text-primary me-2"></i>Tambah Pejabat Penandatangan Baru
                    </h5>
                    <p class="text-muted small mb-0">
                        Input data pejabat baru beserta tanggal mulai masa jabatannya.
                    </p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.settings.certificate.signers.store') }}" method="POST" enctype="multipart/form-data" id="form-add-signer">
                @csrf
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <!-- Jabatan -->
                        <div class="col-12">
                            <label class="form-label fw-bold small text-uppercase text-secondary" for="add_title">
                                Jabatan Penandatangan (Bahasa Inggris) <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   id="add_title" 
                                   name="title" 
                                   class="form-control form-control-premium" 
                                   value="Head of UPA Bahasa UHO," 
                                   placeholder="Contoh: Head of UPA Bahasa UHO," 
                                   required>
                        </div>

                        <!-- Nama Lengkap & Gelar -->
                        <div class="col-md-7">
                            <label class="form-label fw-bold small text-uppercase text-secondary" for="add_name">
                                Nama Lengkap & Gelar Pejabat <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   id="add_name" 
                                   name="name" 
                                   class="form-control form-control-premium" 
                                   placeholder="Contoh: Dr. Nama Pejabat Baru, M.Hum." 
                                   required>
                        </div>

                        <!-- NIP -->
                        <div class="col-md-5">
                            <label class="form-label fw-bold small text-uppercase text-secondary" for="add_nip">
                                NIP Pejabat <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   id="add_nip" 
                                   name="nip" 
                                   class="form-control form-control-premium" 
                                   placeholder="Contoh: 19800101 200501 1 001" 
                                   required>
                        </div>

                        <!-- Tanggal Mulai Masa Jabatan -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-uppercase text-secondary" for="add_start_date">
                                Tanggal Mulai Masa Jabatan <span class="text-danger">*</span>
                            </label>
                            <input type="date" 
                                   id="add_start_date" 
                                   name="start_date" 
                                   class="form-control form-control-premium" 
                                   value="{{ now()->format('Y-m-d') }}" 
                                   required>
                            <div class="form-text text-muted">
                                Sertifikat dengan tanggal tes pada/setelah tanggal ini akan menggunakan pejabat baru.
                            </div>
                        </div>

                        <!-- Tanggal Selesai Masa Jabatan (Opsional) -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-uppercase text-secondary" for="add_end_date">
                                Tanggal Akhir Masa Jabatan (Opsional)
                            </label>
                            <input type="date" 
                                   id="add_end_date" 
                                   name="end_date" 
                                   class="form-control form-control-premium">
                            <div class="form-text text-muted">
                                Kosongkan jika pejabat baru masih aktif menjabat sampai seterusnya.
                            </div>
                        </div>

                        <!-- Checkbox Auto-Close Previous Signer -->
                        <div class="col-12">
                            <div class="form-check p-3 bg-light rounded-3 border">
                                <input class="form-check-input ms-0 me-2" 
                                       type="checkbox" 
                                       name="auto_close_previous" 
                                       id="add_auto_close_previous" 
                                       value="1" 
                                       checked>
                                <label class="form-check-label fw-semibold text-dark small" for="add_auto_close_previous">
                                    Otomatis tutup masa jabatan pejabat sebelumnya hingga 1 hari sebelum tanggal mulai ini.
                                </label>
                                <div class="text-muted" style="font-size: 0.775rem; margin-left: 1.6rem;">
                                    Rekomendasi aktif: Pejabat sebelumnya akan otomatis memiliki tanggal akhir (H-1), sehingga riwayat masa jabatan rapi dan terhubung tanpa celah.
                                </div>
                            </div>
                        </div>

                        <!-- Upload File Tanda Tangan & Stempel -->
                        <div class="col-12">
                            <label class="form-label fw-bold small text-uppercase text-secondary" for="add_signature_image">
                                Upload File Tanda Tangan Digital & Stempel
                            </label>
                            <input type="file" 
                                   id="add_signature_image" 
                                   name="signature_image" 
                                   class="form-control form-control-premium" 
                                   accept="image/png,image/jpeg,image/jpg">
                            <div class="form-text text-muted">
                                Format: <strong>PNG (Transparan disarankan)</strong> atau JPG. Max: <strong>2 MB</strong>. Biarkan kosong jika ingin menggunakan tanda tangan default sistem.
                            </div>
                        </div>

                        <!-- Add Preview Box -->
                        <div class="col-12">
                            <div class="signature-preview-box" id="add-sig-preview-box">
                                <div class="text-muted small text-center" id="add-sig-preview-empty">
                                    <i class="fas fa-signature fa-2x mb-2 d-block opacity-25"></i>
                                    Pratinjau gambar tanda tangan yang dipilih akan tampil di sini
                                </div>
                                <img src="" id="add-sig-preview-img" alt="Preview TTD Baru" style="max-height: 100px; max-width: 100%; object-fit: contain; display: none;">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0 px-4 pb-4">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">
                        <i class="fas fa-save me-2"></i>Simpan Pejabat Baru
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Pejabat -->
<div class="modal fade" id="modalEditSigner" tabindex="-1" aria-labelledby="modalEditSignerLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pb-0 px-4 pt-4">
                <div>
                    <h5 class="modal-title fw-bold text-dark" id="modalEditSignerLabel">
                        <i class="fas fa-user-edit text-primary me-2"></i>Edit Data Pejabat Penandatangan
                    </h5>
                    <p class="text-muted small mb-0">
                        Perbarui informasi nama, NIP, masa jabatan, atau ganti tanda tangan pejabat.
                    </p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="" method="POST" enctype="multipart/form-data" id="form-edit-signer">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <!-- Jabatan -->
                        <div class="col-12">
                            <label class="form-label fw-bold small text-uppercase text-secondary" for="edit_title">
                                Jabatan Penandatangan (Bahasa Inggris) <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   id="edit_title" 
                                   name="title" 
                                   class="form-control form-control-premium" 
                                   required>
                        </div>

                        <!-- Nama Lengkap & Gelar -->
                        <div class="col-md-7">
                            <label class="form-label fw-bold small text-uppercase text-secondary" for="edit_name">
                                Nama Lengkap & Gelar Pejabat <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   id="edit_name" 
                                   name="name" 
                                   class="form-control form-control-premium" 
                                   required>
                        </div>

                        <!-- NIP -->
                        <div class="col-md-5">
                            <label class="form-label fw-bold small text-uppercase text-secondary" for="edit_nip">
                                NIP Pejabat <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   id="edit_nip" 
                                   name="nip" 
                                   class="form-control form-control-premium" 
                                   required>
                        </div>

                        <!-- Tanggal Mulai Masa Jabatan -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-uppercase text-secondary" for="edit_start_date">
                                Tanggal Mulai Masa Jabatan <span class="text-danger">*</span>
                            </label>
                            <input type="date" 
                                   id="edit_start_date" 
                                   name="start_date" 
                                   class="form-control form-control-premium" 
                                   required>
                        </div>

                        <!-- Tanggal Selesai Masa Jabatan (Opsional) -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-uppercase text-secondary" for="edit_end_date">
                                Tanggal Akhir Masa Jabatan (Opsional)
                            </label>
                            <input type="date" 
                                   id="edit_end_date" 
                                   name="end_date" 
                                   class="form-control form-control-premium">
                            <div class="form-text text-muted">
                                Kosongkan jika masih aktif menjabat sampai sekarang.
                            </div>
                        </div>

                        <!-- Upload File Tanda Tangan & Stempel -->
                        <div class="col-12">
                            <label class="form-label fw-bold small text-uppercase text-secondary" for="edit_signature_image">
                                Ganti Gambar Tanda Tangan & Stempel (Opsional)
                            </label>
                            <input type="file" 
                                   id="edit_signature_image" 
                                   name="signature_image" 
                                   class="form-control form-control-premium" 
                                   accept="image/png,image/jpeg,image/jpg">
                            <div class="form-text text-muted">
                                Biarkan kosong jika tidak ingin mengubah gambar tanda tangan yang tersimpan saat ini.
                            </div>
                        </div>

                        <!-- Edit Preview Box -->
                        <div class="col-12">
                            <label class="form-label fw-bold small text-uppercase text-secondary">
                                Pratinjau Tanda Tangan Aktif Pejabat Ini
                            </label>
                            <div class="signature-preview-box">
                                <img src="" id="edit-sig-preview-img" alt="Preview TTD Pejabat" style="max-height: 100px; max-width: 100%; object-fit: contain;">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0 px-4 pb-4">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">
                        <i class="fas fa-save me-2"></i>Perbarui Pejabat
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script nonce="{{ $csp_nonce ?? '' }}">
document.addEventListener('DOMContentLoaded', function () {
    // Data signers array for client-side simulator
    const signersData = {!! json_encode($signersJson ?? []) !!};

    // Date simulator elements
    const simDateInput = document.getElementById('sim-date-input');
    const btnSetToday = document.getElementById('btn-set-today');
    const simPreviewTitle = document.getElementById('sim-preview-title');
    const simMockupImg = document.getElementById('sim-mockup-img');
    const simPreviewName = document.getElementById('sim-preview-name');
    const simPreviewNip = document.getElementById('sim-preview-nip');
    const simBadgePeriod = document.getElementById('sim-badge-period');
    const simStatusText = document.getElementById('sim-status-text');

    function resolveSignerForDate(dateStr) {
        if (!signersData || signersData.length === 0) return null;
        if (!dateStr) dateStr = new Date().toISOString().split('T')[0];

        // 1. Primary: start_date <= dateStr <= (end_date || infinity)
        for (let i = 0; i < signersData.length; i++) {
            const s = signersData[i];
            if (s.start_date && s.start_date <= dateStr) {
                if (!s.end_date || s.end_date >= dateStr) {
                    return s;
                }
            }
        }

        // 2. Earliest fallback if test date is before all signers
        let earliest = signersData[0];
        for (let i = 1; i < signersData.length; i++) {
            if (signersData[i].start_date < earliest.start_date) {
                earliest = signersData[i];
            }
        }
        if (earliest && earliest.start_date > dateStr) {
            return earliest;
        }

        // 3. Fallback: most recent signer
        return signersData[0];
    }

    function updateSimulation(dateStr) {
        const signer = resolveSignerForDate(dateStr);
        if (signer) {
            if (simPreviewTitle) simPreviewTitle.textContent = signer.title;
            if (simPreviewName) simPreviewName.textContent = signer.name;
            if (simPreviewNip) simPreviewNip.textContent = signer.nip.startsWith('NIP') ? signer.nip : 'NIP. ' + signer.nip;
            if (simMockupImg) simMockupImg.src = signer.signature_url;
            if (simBadgePeriod) simBadgePeriod.textContent = 'Masa Jabatan: ' + signer.period_label;

            const isToday = dateStr === new Date().toISOString().split('T')[0];
            if (simStatusText) {
                simStatusText.textContent = isToday
                    ? 'Menampilkan penandatangan untuk tanggal ujian hari ini (' + dateStr + ').'
                    : 'Menampilkan penandatangan untuk ujian tanggal ' + dateStr + ' (' + signer.name + ').';
            }
        }
    }

    if (simDateInput) {
        simDateInput.addEventListener('change', function () {
            updateSimulation(this.value);
        });
        // Initial run
        updateSimulation(simDateInput.value);
    }

    if (btnSetToday && simDateInput) {
        btnSetToday.addEventListener('click', function () {
            const todayStr = new Date().toISOString().split('T')[0];
            simDateInput.value = todayStr;
            updateSimulation(todayStr);
        });
    }

    // Modal Add Signer: Image Preview
    const addFileInput = document.getElementById('add_signature_image');
    const addSigPreviewImg = document.getElementById('add-sig-preview-img');
    const addSigPreviewEmpty = document.getElementById('add-sig-preview-empty');

    if (addFileInput) {
        addFileInput.addEventListener('change', function () {
            const file = this.files[0];
            if (file) {
                if (file.size > 2 * 1024 * 1024) {
                    alert('Ukuran file tanda tangan maksimal 2MB.');
                    this.value = '';
                    return;
                }
                const reader = new FileReader();
                reader.onload = function (e) {
                    if (addSigPreviewImg) {
                        addSigPreviewImg.src = e.target.result;
                        addSigPreviewImg.style.display = 'block';
                    }
                    if (addSigPreviewEmpty) {
                        addSigPreviewEmpty.style.display = 'none';
                    }
                };
                reader.readAsDataURL(file);
            }
        });
    }

    // Modal Edit Signer Setup
    const editButtons = document.querySelectorAll('.btn-edit-signer');
    const modalEditElement = document.getElementById('modalEditSigner');
    const formEditSigner = document.getElementById('form-edit-signer');
    const editTitle = document.getElementById('edit_title');
    const editName = document.getElementById('edit_name');
    const editNip = document.getElementById('edit_nip');
    const editStartDate = document.getElementById('edit_start_date');
    const editEndDate = document.getElementById('edit_end_date');
    const editSigPreviewImg = document.getElementById('edit-sig-preview-img');
    const editFileInput = document.getElementById('edit_signature_image');

    editButtons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            const id = this.getAttribute('data-id');
            const title = this.getAttribute('data-title');
            const name = this.getAttribute('data-name');
            const nip = this.getAttribute('data-nip');
            const startDate = this.getAttribute('data-start-date');
            const endDate = this.getAttribute('data-end-date');
            const signatureUrl = this.getAttribute('data-signature-url');

            if (formEditSigner) {
                formEditSigner.action = '{{ url("/admin/settings/certificate/signers") }}/' + id;
            }
            if (editTitle) editTitle.value = title || 'Head of UPA Bahasa UHO,';
            if (editName) editName.value = name || '';
            if (editNip) editNip.value = nip || '';
            if (editStartDate) editStartDate.value = startDate || '';
            if (editEndDate) editEndDate.value = endDate || '';
            if (editSigPreviewImg) editSigPreviewImg.src = signatureUrl || '{{ asset("signature.png") }}';
            if (editFileInput) editFileInput.value = '';

            const bsModal = new bootstrap.Modal(modalEditElement);
            bsModal.show();
        });
    });

    if (editFileInput) {
        editFileInput.addEventListener('change', function () {
            const file = this.files[0];
            if (file) {
                if (file.size > 2 * 1024 * 1024) {
                    alert('Ukuran file tanda tangan maksimal 2MB.');
                    this.value = '';
                    return;
                }
                const reader = new FileReader();
                reader.onload = function (e) {
                    if (editSigPreviewImg) {
                        editSigPreviewImg.src = e.target.result;
                    }
                };
                reader.readAsDataURL(file);
            }
        });
    }

    // Delete Signer Confirmation via Class Event Listener
    const deleteButtons = document.querySelectorAll('.btn-delete-signer');
    const formDelete = document.getElementById('form-delete-signer');
    deleteButtons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            const id = this.getAttribute('data-id');
            const name = this.getAttribute('data-name');
            if (confirm('Apakah Anda yakin ingin menghapus pejabat penandatangan "' + name + '"?\n\nPerhatian: Data ini tidak dapat dikembalikan.')) {
                if (formDelete) {
                    formDelete.action = '{{ url("/admin/settings/certificate/signers") }}/' + id;
                    formDelete.submit();
                }
            }
        });
    });

    // Reset Signature Confirmation via Class Event Listener
    const resetButtons = document.querySelectorAll('.btn-reset-signature');
    const formReset = document.getElementById('form-reset-signer-signature');
    resetButtons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            const id = this.getAttribute('data-id');
            const name = this.getAttribute('data-name');
            if (confirm('Kembalikan tanda tangan pejabat "' + name + '" ke gambar default sistem?')) {
                if (formReset) {
                    formReset.action = '{{ url("/admin/settings/certificate/signers") }}/' + id + '/reset-signature';
                    formReset.submit();
                }
            }
        });
    });
});
</script>
@endsection
