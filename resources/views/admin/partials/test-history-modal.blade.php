<!-- Participant Test History Quick-View Modal -->
<div class="modal fade" id="participantHistoryModal" tabindex="-1" aria-labelledby="participantHistoryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-primary text-white border-0">
                <div>
                    <h5 class="modal-title fw-bold mb-0" id="participantHistoryModalLabel">
                        <i class="fas fa-history me-2"></i>Riwayat Tes Peserta
                    </h5>
                    <div class="small opacity-75" id="historyModalSubtitle">-</div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light small text-muted text-uppercase">
                            <tr>
                                <th class="ps-4 py-3">Tanggal &amp; Ruangan</th>
                                <th class="py-3">Kategori</th>
                                <th class="py-3">Kehadiran</th>
                                <th class="py-3">Skor</th>
                                <th class="py-3">Status</th>
                                <th class="pe-4 py-3 text-end">Detail</th>
                            </tr>
                        </thead>
                        <tbody id="historyModalBody">
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">Memuat riwayat tes...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer bg-light border-0">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

@once
    <script nonce="{{ $csp_nonce ?? '' }}">
        document.addEventListener('DOMContentLoaded', function () {
            const modalEl = document.getElementById('participantHistoryModal');
            if (!modalEl) return;

            const subtitleEl = document.getElementById('historyModalSubtitle');
            const bodyEl = document.getElementById('historyModalBody');

            function escHtml(str) {
                return String(str ?? '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;');
            }

            document.addEventListener('click', function (e) {
                const trigger = e.target.closest('.btn-view-test-history');
                if (!trigger) return;

                const name = trigger.getAttribute('data-name') || '-';
                const nim = trigger.getAttribute('data-nim') || '-';
                let records = [];
                try {
                    records = JSON.parse(trigger.getAttribute('data-history') || '[]');
                } catch (err) {
                    records = [];
                }

                if (subtitleEl) {
                    subtitleEl.textContent = `${name} (${nim}) • Total ${records.length} kali pendaftaran tes`;
                }

                if (!records.length) {
                    bodyEl.innerHTML = '<tr><td colspan="6" class="text-center py-4 text-muted">Belum ada riwayat tes.</td></tr>';
                } else {
                    bodyEl.innerHTML = records.map(function (rec) {
                        const attClass = rec.attendance === 'present'
                            ? 'bg-success bg-opacity-10 text-success'
                            : (rec.attendance === 'absent'
                                ? 'bg-danger bg-opacity-10 text-danger'
                                : (rec.attendance === 'permission'
                                    ? 'bg-warning bg-opacity-10 text-dark'
                                    : 'bg-secondary bg-opacity-10 text-secondary'));

                        const statusClass = rec.status === 'confirmed'
                            ? 'bg-success bg-opacity-10 text-success'
                            : (rec.status === 'pending'
                                ? 'bg-warning bg-opacity-10 text-dark'
                                : (rec.status === 'registered'
                                    ? 'bg-info bg-opacity-10 text-primary'
                                    : 'bg-danger bg-opacity-10 text-danger'));

                        let scoreHtml = '<span class="text-muted">-</span>';
                        if (rec.score !== null && rec.score !== undefined) {
                            const scoreColor = rec.passed ? 'text-success' : 'text-danger';
                            const subScore = (rec.l || rec.s || rec.r)
                                ? `<div class="text-muted" style="font-size:0.72rem;">L:${escHtml(rec.l ?? '-')} S:${escHtml(rec.s ?? '-')} R:${escHtml(rec.r ?? '-')}</div>`
                                : '';
                            const validIcon = rec.validated
                                ? ' <i class="fas fa-check-circle text-primary small" title="Tervalidasi"></i>'
                                : ' <span class="badge bg-secondary bg-opacity-10 text-secondary" style="font-size:0.65rem;">Draft</span>';
                            scoreHtml = `<div class="fw-bold ${scoreColor}">${escHtml(rec.score)}${validIcon}</div>${subScore}`;
                        }

                        const currentBadge = rec.is_current
                            ? ' <span class="badge bg-primary ms-1" style="font-size:0.68rem;">Saat Ini</span>'
                            : '';

                        return `
                            <tr class="${rec.is_current ? 'table-primary bg-opacity-25' : ''}">
                                <td class="ps-4">
                                    <div class="fw-bold text-dark">${escHtml(rec.date)}</div>
                                    <div class="small text-muted">${escHtml(rec.time)} &bull; <span class="fw-semibold text-dark">${escHtml(rec.room)}</span></div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">${escHtml(rec.category)}</span>${currentBadge}
                                </td>
                                <td>
                                    <span class="badge ${attClass} rounded-pill px-2">${escHtml(rec.attendance_label)}</span>
                                </td>
                                <td>${scoreHtml}</td>
                                <td>
                                    <span class="badge ${statusClass} rounded-pill px-2">${escHtml(rec.status_label)}</span>
                                </td>
                                <td class="pe-4 text-end">
                                    <a href="${escHtml(rec.details_url)}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                        <i class="fas fa-eye me-1"></i>Lihat
                                    </a>
                                </td>
                            </tr>
                        `;
                    }).join('');
                }

                const bsModal = bootstrap.Modal.getOrCreateInstance(modalEl);
                bsModal.show();
            });
        });
    </script>
@endonce
