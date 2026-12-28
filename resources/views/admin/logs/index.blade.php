@extends('layouts.app')

@section('title', 'Log Aktivitas')

@section('content')
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="display-6">Riwayat Kegiatan</h1>
                        <p class="lead text-muted">Log lengkap aktivitas Admin, Operator, dan Peserta</p>
                    </div>
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-primary rounded-pill px-4">
                        <i class="fas fa-arrow-left me-2"></i>Kembali ke Dashboard
                    </a>
                </div>
            </div>
        </div>

        <!-- Archive & Prune Retention Section -->
        <div class="row mb-3">
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                            <div>
                                <h5 class="fw-bold mb-1">
                                    <i class="fas fa-box-archive text-primary me-2"></i>Arsip & Pembersihan Log Rutin
                                </h5>
                                <small class="text-muted">
                                    Total di database: <strong>{{ number_format($logStats['total'] ?? 0) }}</strong> baris
                                    @if(!empty($logStats['oldest_at']))
                                        &bull; Log tertua: <strong>{{ \Carbon\Carbon::parse($logStats['oldest_at'])->format('d/m/Y') }}</strong>
                                    @endif
                                    &bull; &gt;3 bulan: <strong>{{ number_format($logStats['older_than_3m'] ?? 0) }}</strong>
                                    &bull; &gt;6 bulan: <strong>{{ number_format($logStats['older_than_6m'] ?? 0) }}</strong>
                                </small>
                            </div>
                            <span class="badge bg-info bg-opacity-10 text-primary border border-primary border-opacity-25 px-3 py-2 rounded-pill">
                                <i class="fas fa-clock me-1"></i>Jadwal Otomatis: Tgl 1 tiap bulan 02:00 (Retensi {{ $defaultRetentionMonths ?? 6 }} bulan)
                            </span>
                        </div>

                        <form action="{{ route('admin.logs.prune') }}" method="POST"
                            class="row g-3 align-items-end"
                            onsubmit="return confirm('Arsipkan dan hapus log aktivitas yang lebih lama dari masa retensi yang dipilih? Data lama akan disimpan ke file arsip .csv.gz sebelum dihapus dari database.');">
                            @csrf
                            <div class="col-md-4">
                                <label for="retention_months" class="form-label fw-bold">Simpan Log Terbaru</label>
                                <select name="retention_months" id="retention_months" class="form-select">
                                    <option value="3" {{ ($defaultRetentionMonths ?? 6) === 3 ? 'selected' : '' }}>3 Bulan Terakhir ({{ number_format($logStats['older_than_3m'] ?? 0) }} log akan diarsipkan)</option>
                                    <option value="6" {{ ($defaultRetentionMonths ?? 6) === 6 ? 'selected' : '' }}>6 Bulan Terakhir ({{ number_format($logStats['older_than_6m'] ?? 0) }} log akan diarsipkan)</option>
                                    <option value="12" {{ ($defaultRetentionMonths ?? 6) === 12 ? 'selected' : '' }}>12 Bulan Terakhir</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check mb-1">
                                    <input type="hidden" name="create_archive" value="0">
                                    <input class="form-check-input" type="checkbox" name="create_archive" value="1" id="create_archive" checked>
                                    <label class="form-check-label" for="create_archive">
                                        Simpan arsip terkompresi (<code>.csv.gz</code>) sebelum hapus
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input type="hidden" name="optimize_table" value="0">
                                    <input class="form-check-input" type="checkbox" name="optimize_table" value="1" id="optimize_table">
                                    <label class="form-check-label" for="optimize_table">
                                        Optimasi tabel (<code>OPTIMIZE TABLE</code>) agar ukuran DB menyusut
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-warning w-100 rounded-pill px-4 fw-semibold">
                                    <i class="fas fa-broom me-2"></i>Arsipkan &amp; Bersihkan Log Lama
                                </button>
                            </div>
                        </form>

                        @if(!empty($archives))
                            <hr class="my-3">
                            <h6 class="fw-bold mb-2">
                                <i class="fas fa-file-zipper text-secondary me-1"></i>Arsip Tersimpan ({{ count($archives) }})
                            </h6>
                            <div class="table-responsive">
                                <table class="table table-sm align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Nama File Arsip</th>
                                            <th>Ukuran</th>
                                            <th>Dibuat</th>
                                            <th class="text-end">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($archives as $arc)
                                            <tr>
                                                <td><code>{{ $arc['filename'] }}</code></td>
                                                <td>{{ $arc['size_human'] }}</td>
                                                <td><small class="text-muted">{{ $arc['modified_at'] }}</small></td>
                                                <td class="text-end">
                                                    <a href="{{ route('admin.logs.archives.download', ['filename' => $arc['filename']]) }}"
                                                        class="btn btn-sm btn-outline-primary rounded-pill px-3 me-1">
                                                        <i class="fas fa-download me-1"></i>Unduh
                                                    </a>
                                                    <form action="{{ route('admin.logs.archives.delete', ['filename' => $arc['filename']]) }}"
                                                        method="POST" class="d-inline"
                                                        onsubmit="return confirm('Hapus file arsip {{ $arc['filename'] }} secara permanen dari server?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                                                            <i class="fas fa-trash me-1"></i>Hapus
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Search and Filter Section -->
        <div class="row mb-3">
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body">
                        <form action="{{ route('admin.logs.index') }}" method="GET" class="row g-3 align-items-end">
                            <div class="col-md-9">
                                <label for="search" class="form-label fw-bold">
                                    <i class="fas fa-search me-1"></i>Cari Log
                                </label>
                                <div class="input-group">
                                    <input type="text" name="search" id="search"
                                        class="form-control rounded-start-pill ps-4"
                                        placeholder="Cari User, Kegiatan, atau Keterangan..." value="{{ $search ?? '' }}">
                                    <button class="btn btn-primary rounded-end-pill px-4" type="submit">
                                        Cari
                                    </button>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <a href="{{ route('admin.logs.index') }}"
                                    class="btn btn-outline-secondary w-100 rounded-pill px-4">
                                    <i class="fas fa-sync-alt me-2"></i>Reset
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Date Filter and Download Section -->
        <div class="row mb-3">
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body">
                        <form action="{{ route('admin.logs.download') }}" method="POST" class="row g-3 align-items-end">
                            @csrf
                            <div class="col-md-4">
                                <label for="start_date" class="form-label fw-bold">
                                    <i class="fas fa-calendar-alt me-1"></i>Dari Tanggal
                                </label>
                                <input type="date" class="form-control" id="start_date" name="start_date"
                                    max="{{ date('Y-m-d') }}">
                                <small class="text-muted">Kosongkan untuk download semua</small>
                            </div>
                            <div class="col-md-4">
                                <label for="end_date" class="form-label fw-bold">
                                    <i class="fas fa-calendar-alt me-1"></i>Sampai Tanggal
                                </label>
                                <input type="date" class="form-control" id="end_date" name="end_date"
                                    max="{{ date('Y-m-d') }}">
                                <small class="text-muted">Kosongkan untuk download semua</small>
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-success w-100 rounded-pill px-4">
                                    <i class="fas fa-download me-2"></i>Download Log
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="ps-4">Waktu (Tanggal, Jam, Menit, Detik)</th>
                                        <th>User</th>
                                        <th>Kegiatan</th>
                                        <th>Keterangan</th>
                                        <th class="pe-4">IP Address</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($logs as $log)
                                        <tr>
                                            <td class="ps-4">
                                                <div class="fw-bold">{{ $log->created_at->format('d/m/Y') }}</div>
                                                <small class="text-muted">{{ $log->created_at->format('H:i:s') }}</small>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="rounded-circle p-2 me-2 {{ $log->user_type === 'admin' ? 'bg-primary bg-opacity-10 text-primary' : 'bg-success bg-opacity-10 text-success' }}"
                                                        style="width: 35px; height: 35px; display: flex; align-items: center; justify-content: center;">
                                                        <i
                                                            class="fas {{ $log->user_type === 'admin' ? 'fa-user-shield' : 'fa-user' }}"></i>
                                                    </div>
                                                    <div>
                                                        <div class="fw-bold">{{ $log->user_name }}</div>
                                                        <small class="text-muted text-capitalize">{{ $log->user_type }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge rounded-pill bg-secondary px-3 py-2">
                                                    {{ $log->action }}
                                                </span>
                                            </td>
                                            <td>{{ $log->description }}</td>
                                            <td class="pe-4">
                                                <small class="text-muted">{{ $log->ip_address }}</small>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-5">
                                                <i class="fas fa-info-circle fa-3x text-muted mb-3"></i>
                                                <p class="text-muted">Belum ada riwayat kegiatan tercatat.</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @if($logs->hasPages())
                        <div class="card-footer bg-white py-3 rounded-bottom-4">
                            {{ $logs->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const downloadForm = document.querySelector('form[action*="/admin/logs/download"]');

            if (downloadForm) {
                downloadForm.addEventListener('submit', async function (e) {
                    e.preventDefault(); // Prevent default form submission

                    const submitBtn = this.querySelector('button[type="submit"]');
                    const originalText = submitBtn.innerHTML;

                    // Show loading state
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Downloading...';

                    try {
                        const formData = new FormData(this);

                        // Send fetch request
                        const response = await fetch(this.action, {
                            method: 'POST',
                            body: formData,
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        });

                        if (!response.ok) {
                            throw new Error('Download failed: ' + response.statusText);
                        }

                        // Get the blob from response
                        const blob = await response.blob();

                        // Extract filename from Content-Disposition header
                        const contentDisposition = response.headers.get('Content-Disposition');
                        let filename = 'activity_logs.txt';
                        if (contentDisposition) {
                            const matches = /filename="?([^"]+)"?/.exec(contentDisposition);
                            if (matches && matches[1]) {
                                filename = matches[1];
                            }
                        }

                        // Create download link
                        const url = window.URL.createObjectURL(blob);
                        const a = document.createElement('a');
                        a.href = url;
                        a.download = filename;
                        document.body.appendChild(a);
                        a.click();

                        // Cleanup
                        window.URL.revokeObjectURL(url);
                        document.body.removeChild(a);

                        // Show success message (optional)
                        console.log('File downloaded successfully: ' + filename);

                    } catch (error) {
                        console.error('Download error:', error);
                        alert('Terjadi kesalahan saat mendownload file: ' + error.message);
                    } finally {
                        // Restore button state
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = originalText;
                    }
                });
            }
        });
    </script>
@endsection