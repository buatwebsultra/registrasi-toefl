@extends('layouts.app')

@section('title', 'Kelola FAQ')

@section('content')
<div class="container-fluid px-0">
    <div class="row mb-4 align-items-center g-3">
        <div class="col-md-8">
            <h1 class="h3 fw-bold mb-1">Manajemen FAQ (Frequently Asked Questions)</h1>
            <p class="text-muted mb-0">Tambah, ubah, atur urutan, aktifkan/nonaktifkan, atau hapus pertanyaan yang tampil di halaman utama.</p>
        </div>
        <div class="col-md-4 text-md-end">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary rounded-pill px-4">
                <i class="fas fa-arrow-left me-2"></i>Kembali ke Dashboard
            </a>
        </div>
    </div>

    <div class="row g-4">
        <!-- Form Tambah FAQ Baru -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-primary text-white py-3 px-4">
                    <h5 class="mb-0 fw-bold"><i class="fas fa-plus-circle me-2"></i>Tambah FAQ Baru</h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.faqs.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="question" class="form-label fw-semibold">Pertanyaan <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('question') is-invalid @enderror"
                                id="question" name="question" value="{{ old('question') }}"
                                placeholder="Contoh: Berapa biaya tes TOEFL?" maxlength="255" required>
                            @error('question')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="answer" class="form-label fw-semibold">Jawaban <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('answer') is-invalid @enderror"
                                id="answer" name="answer" rows="6"
                                placeholder="Tulis jawaban lengkap. Gunakan baris baru untuk poin-poin, dan URL (https://...) otomatis menjadi tautan."
                                required>{{ old('answer') }}</textarea>
                            @error('answer')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Baris baru dan tautan <code>https://...</code> otomatis diformat di beranda.</div>
                        </div>

                        <div class="row g-3 mb-3 align-items-center">
                            <div class="col-6">
                                <label for="sort_order" class="form-label fw-semibold">Urutan Tampil</label>
                                <input type="number" class="form-control" id="sort_order" name="sort_order"
                                    value="{{ old('sort_order', $nextOrder) }}" min="0" max="9999">
                            </div>
                            <div class="col-6 pt-3">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1" checked>
                                    <label class="form-check-label fw-semibold" for="is_active">Langsung Aktif</label>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 rounded-pill py-2 fw-semibold shadow-sm">
                            <i class="fas fa-save me-1"></i>Simpan FAQ
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Daftar FAQ -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-white py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2 border-bottom">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-question-circle text-primary me-2"></i>Daftar FAQ ({{ $faqs->count() }})
                    </h5>
                    <a href="{{ url('/#faq') }}" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                        <i class="fas fa-external-link-alt me-1"></i>Lihat di Beranda
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light text-muted small text-uppercase">
                                <tr>
                                    <th class="ps-4" style="width: 75px;">Urutan</th>
                                    <th>Pertanyaan &amp; Jawaban</th>
                                    <th style="width: 110px;">Status</th>
                                    <th class="text-end pe-4" style="width: 150px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($faqs as $faq)
                                    <tr>
                                        <td class="ps-4">
                                            <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-2 fw-bold">
                                                #{{ $faq->sort_order }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="fw-bold text-dark mb-1">{{ $faq->question }}</div>
                                            <div class="small text-muted" style="white-space: pre-line; max-height: 4.5em; overflow: hidden;">{{ \Illuminate\Support\Str::limit($faq->answer, 180) }}</div>
                                        </td>
                                        <td>
                                            @if($faq->is_active)
                                                <span class="badge bg-success rounded-pill px-3 py-2">Aktif</span>
                                            @else
                                                <span class="badge bg-secondary rounded-pill px-3 py-2">Non-Aktif</span>
                                            @endif
                                        </td>
                                        <td class="text-end pe-4">
                                            <div class="d-inline-flex gap-1">
                                                <!-- Edit Button -->
                                                <button type="button" class="btn btn-sm btn-outline-primary btn-edit-faq"
                                                    data-id="{{ $faq->id }}"
                                                    data-url="{{ route('admin.faqs.update', $faq->id) }}"
                                                    data-question="{{ $faq->question }}"
                                                    data-answer="{{ $faq->answer }}"
                                                    data-sort-order="{{ $faq->sort_order }}"
                                                    data-is-active="{{ $faq->is_active ? '1' : '0' }}"
                                                    title="Edit FAQ">
                                                    <i class="fas fa-edit"></i>
                                                </button>

                                                <!-- Toggle Status -->
                                                <form action="{{ route('admin.faqs.update', $faq->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="hidden" name="action" value="toggle_status">
                                                    @if($faq->is_active)
                                                        <button type="submit" class="btn btn-sm btn-outline-warning" title="Non-aktifkan">
                                                            <i class="fas fa-eye-slash"></i>
                                                        </button>
                                                    @else
                                                        <button type="submit" class="btn btn-sm btn-outline-success" title="Aktifkan">
                                                            <i class="fas fa-eye"></i>
                                                        </button>
                                                    @endif
                                                </form>

                                                <!-- Delete Button -->
                                                <form action="{{ route('admin.faqs.destroy', $faq->id) }}" method="POST"
                                                    class="d-inline form-delete-faq">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus FAQ">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-5">
                                            <i class="fas fa-question-circle fa-3x opacity-25 mb-3 d-block"></i>
                                            Belum ada item FAQ. Tambahkan FAQ baru di formulir sebelah kiri.
                                        </td>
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

@section('modals')
<!-- Edit FAQ Modal -->
<div class="modal fade" id="editFaqModal" tabindex="-1" aria-labelledby="editFaqModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-primary text-white border-0 py-3 px-4">
                <h5 class="modal-title fw-bold" id="editFaqModalLabel">
                    <i class="fas fa-edit me-2"></i>Edit Item FAQ
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form id="editFaqForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="edit_question" class="form-label fw-semibold">Pertanyaan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_question" name="question" maxlength="255" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_answer" class="form-label fw-semibold">Jawaban <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="edit_answer" name="answer" rows="6" required></textarea>
                        <div class="form-text">Baris baru dan tautan <code>https://...</code> otomatis diformat di beranda.</div>
                    </div>
                    <div class="row g-3 align-items-center">
                        <div class="col-md-4">
                            <label for="edit_sort_order" class="form-label fw-semibold">Urutan Tampil</label>
                            <input type="number" class="form-control" id="edit_sort_order" name="sort_order" min="0" max="9999">
                        </div>
                        <div class="col-md-8 pt-md-4">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="edit_is_active" name="is_active" value="1">
                                <label class="form-check-label fw-semibold" for="edit_is_active">Tampilkan di Halaman Utama (Aktif)</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold">
                        <i class="fas fa-save me-1"></i>Simpan Perubahan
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
        const editModalEl = document.getElementById('editFaqModal');
        const editModal = editModalEl ? new bootstrap.Modal(editModalEl) : null;
        const editForm = document.getElementById('editFaqForm');

        document.querySelectorAll('.btn-edit-faq').forEach(btn => {
            btn.addEventListener('click', function () {
                if (!editForm || !editModal) return;
                editForm.action = this.dataset.url;
                document.getElementById('edit_question').value = this.dataset.question || '';
                document.getElementById('edit_answer').value = this.dataset.answer || '';
                document.getElementById('edit_sort_order').value = this.dataset.sortOrder || '0';
                document.getElementById('edit_is_active').checked = this.dataset.isActive === '1';
                editModal.show();
            });
        });

        document.querySelectorAll('.form-delete-faq').forEach(form => {
            form.addEventListener('submit', function (e) {
                if (!confirm('Apakah Anda yakin ingin menghapus item FAQ ini?')) {
                    e.preventDefault();
                }
            });
        });
    });
</script>
@endsection
