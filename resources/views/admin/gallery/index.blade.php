@extends('layouts.app')

@section('title', 'Manajemen Galeri')

@section('content')
<div class="container-fluid">
    <div class="row mb-4 align-items-center">
        <div class="col-md-8">
            <h1 class="mb-1">Manajemen Galeri (Slider)</h1>
            <p class="text-muted mb-0">Upload gambar atau video untuk ditampilkan di halaman depan.</p>
        </div>
        <div class="col-md-4 text-md-end mt-3 mt-md-0">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary shadow-sm">
                <i class="fas fa-arrow-left me-2"></i>Kembali ke Dashboard
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Form Upload -->
        <div class="col-md-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-upload me-2"></i>Upload Item Baru</h5>
                </div>
                <div class="card-body">
                    <div id="galleryUploadAlert" class="alert alert-warning border-0 rounded-3 small d-none" role="alert">
                        <i class="fas fa-exclamation-triangle me-1"></i>
                        <span id="galleryUploadAlertText"></span>
                    </div>
                    <form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data" id="galleryUploadForm">
                        @csrf
                        <div class="mb-3">
                            <label for="title" class="form-label">Judul (Opsional)</label>
                            <input type="text" class="form-control" id="title" name="title" value="{{ old('title') }}" placeholder="Contoh: Suasana Ujian">
                        </div>
                        
                        <div class="mb-3">
                            <label for="media_type" class="form-label">Tipe Media</label>
                            <select class="form-select" id="media_type" name="media_type" required>
                                <option value="image" {{ old('media_type', 'image') === 'image' ? 'selected' : '' }}>Gambar (JPG, PNG, GIF)</option>
                                <option value="video" {{ old('media_type') === 'video' ? 'selected' : '' }}>Video (MP4, MOV, AVI)</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="file" class="form-label">File</label>
                            <input type="file" class="form-control @error('file') is-invalid @enderror" id="file" name="file" accept="image/jpeg,image/png,image/jpg,image/gif" required>
                            @error('file')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Maksimal ukuran file <strong>10MB</strong>.</div>
                        </div>

                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1" checked>
                            <label class="form-check-label" for="is_active">Langsung Aktifkan</label>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100" id="gallerySubmitBtn">
                            <i class="fas fa-save me-1"></i> Simpan
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Daftar Gallery -->
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Daftar Item Galeri</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 150px;">Media</th>
                                    <th>Info</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($items as $item)
                                <tr>
                                    <td>
                                        @if($item->media_type == 'image')
                                            <img src="{{ $item->url }}" alt="{{ $item->title }}" class="img-thumbnail" style="height: 80px; width: 120px; object-fit: cover;">
                                        @else
                                            <video src="{{ $item->url }}" class="img-thumbnail" style="height: 80px; width: 120px; object-fit: cover;"></video>
                                        @endif
                                        <div class="small text-muted text-center mt-1">{{ strtoupper($item->media_type) }}</div>
                                    </td>
                                    <td>
                                        <div class="fw-bold">{{ $item->title ?? 'Tanpa Judul' }}</div>
                                        <div class="small text-muted">Diupload: {{ $item->created_at->format('d M Y') }}</div>
                                    </td>
                                    <td>
                                        @if($item->is_active)
                                            <span class="badge bg-success">Aktif</span>
                                        @else
                                            <span class="badge bg-secondary">Non-Aktif</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <!-- Toggle Status Button -->
                                            <form action="{{ route('admin.gallery.update', $item->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                @if($item->is_active)
                                                    <button type="submit" class="btn btn-sm btn-warning" title="Non-aktifkan">
                                                        <i class="fas fa-eye-slash"></i>
                                                    </button>
                                                @else
                                                    <input type="hidden" name="is_active" value="1">
                                                    <button type="submit" class="btn btn-sm btn-success" title="Aktifkan">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                @endif
                                            </form>

                                            <!-- Delete Button -->
                                            <form action="{{ route('admin.gallery.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin hapus item ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">Belum ada item galeri.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script nonce="{{ $csp_nonce ?? '' }}">
    document.addEventListener('DOMContentLoaded', function () {
        const mediaType = document.getElementById('media_type');
        const fileInput = document.getElementById('file');
        const form = document.getElementById('galleryUploadForm');
        const alertBox = document.getElementById('galleryUploadAlert');
        const alertText = document.getElementById('galleryUploadAlertText');
        const submitBtn = document.getElementById('gallerySubmitBtn');
        const maxSizeBytes = 10 * 1024 * 1024; // 10MB

        function showAlert(msg) {
            if (alertBox && alertText) {
                alertText.textContent = msg;
                alertBox.classList.remove('d-none');
            }
            if (fileInput) fileInput.classList.add('is-invalid');
        }

        function clearAlert() {
            if (alertBox) alertBox.classList.add('d-none');
            if (fileInput) fileInput.classList.remove('is-invalid');
        }

        function syncAccept() {
            if (!mediaType || !fileInput) return;
            fileInput.accept = mediaType.value === 'video'
                ? 'video/mp4,video/quicktime,video/x-msvideo'
                : 'image/jpeg,image/png,image/jpg,image/gif';
        }

        function validateSelectedFile() {
            clearAlert();
            if (!fileInput || !fileInput.files || !fileInput.files.length) return true;

            const file = fileInput.files[0];
            if (file.size > maxSizeBytes) {
                const sizeMB = (file.size / (1024 * 1024)).toFixed(2);
                showAlert(`Ukuran file terlalu besar (${sizeMB} MB). Maksimal ukuran file adalah 10 MB. Silakan kompres atau pilih file lain.`);
                return false;
            }

            const ext = file.name.split('.').pop().toLowerCase();
            const allowedImage = ['jpg', 'jpeg', 'png', 'gif'];
            const allowedVideo = ['mp4', 'mov', 'avi'];
            if (mediaType.value === 'image' && !allowedImage.includes(ext)) {
                showAlert('Format gambar tidak didukung. Gunakan JPG, PNG, atau GIF.');
                return false;
            }
            if (mediaType.value === 'video' && !allowedVideo.includes(ext)) {
                showAlert('Format video tidak didukung. Gunakan MP4, MOV, atau AVI.');
                return false;
            }

            return true;
        }

        if (mediaType) {
            mediaType.addEventListener('change', function () {
                syncAccept();
                validateSelectedFile();
            });
            syncAccept();
        }

        if (fileInput) {
            fileInput.addEventListener('change', validateSelectedFile);
        }

        if (form) {
            form.addEventListener('submit', function (e) {
                if (!validateSelectedFile()) {
                    e.preventDefault();
                    return false;
                }
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Mengunggah...';
                }
            });
        }
    });
</script>
@endsection
