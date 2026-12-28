@php
    $pwPrefix = $prefix ?? 'adminPw';
    $pwMinLen = (int) ($minLength ?? 12);
    $strictAllowedSymbols = (bool) ($strictSymbols ?? true);
    $pwLabel = $passwordLabel ?? 'Kata Sandi Baru';
    $pwConfirmLabel = $confirmLabel ?? 'Konfirmasi Kata Sandi Baru';
@endphp

<div class="interactive-pw-widget" id="{{ $pwPrefix }}_widget"
    data-min-length="{{ $pwMinLen }}"
    data-strict-symbols="{{ $strictAllowedSymbols ? '1' : '0' }}">

    <div class="mb-3">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-1 mb-1">
            <label for="{{ $pwPrefix }}_new_password" class="form-label fw-bold mb-0">
                {{ $pwLabel }} <span class="text-danger">*</span>
            </label>
            <div class="d-flex gap-1">
                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill py-0 px-2 btn-pw-generate"
                    style="font-size: 0.76rem;">
                    <i class="fas fa-magic me-1"></i>Buat Otomatis
                </button>
                <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill py-0 px-2 btn-pw-copy d-none"
                    style="font-size: 0.76rem;">
                    <i class="fas fa-copy me-1"></i>Salin
                </button>
            </div>
        </div>
        <div class="input-group">
            <span class="input-group-text bg-light text-muted"><i class="fas fa-lock"></i></span>
            <input type="password" name="new_password" id="{{ $pwPrefix }}_new_password"
                class="form-control pw-input" required minlength="{{ $pwMinLen }}"
                placeholder="Minimal {{ $pwMinLen }} karakter (A-Z, a-z, 0-9, @$!%*?&)"
                autocomplete="new-password">
            <button type="button" class="btn btn-outline-secondary btn-pw-toggle" data-target="pw"
                aria-label="Tampilkan atau sembunyikan kata sandi">
                <i class="fas fa-eye"></i>
            </button>
        </div>
    </div>

    <!-- Live Strength & Requirements Box -->
    <div class="p-3 bg-light border rounded-3 mb-3">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="small fw-bold text-dark">
                <i class="fas fa-shield-alt text-primary me-1"></i>Syarat Kata Sandi
            </span>
            <span class="badge bg-secondary rounded-pill pw-strength-badge" style="font-size: 0.7rem;">Belum diisi</span>
        </div>

        <div class="d-flex gap-1 mb-2" style="height: 6px;">
            <div class="flex-fill rounded-pill bg-secondary bg-opacity-25 pw-seg"></div>
            <div class="flex-fill rounded-pill bg-secondary bg-opacity-25 pw-seg"></div>
            <div class="flex-fill rounded-pill bg-secondary bg-opacity-25 pw-seg"></div>
            <div class="flex-fill rounded-pill bg-secondary bg-opacity-25 pw-seg"></div>
            <div class="flex-fill rounded-pill bg-secondary bg-opacity-25 pw-seg"></div>
        </div>

        <div class="alert alert-danger py-1 px-2 small mb-2 d-none pw-invalid-alert">
            <i class="fas fa-exclamation-triangle me-1"></i><span class="pw-invalid-text"></span>
        </div>

        <div class="row g-1 small">
            <div class="col-sm-6 pw-rule" data-rule="length">
                <i class="fas fa-circle text-muted me-1" style="font-size: 0.65rem;"></i>
                <span>Minimal {{ $pwMinLen }} karakter (<strong class="pw-char-count">0</strong>/{{ $pwMinLen }})</span>
            </div>
            <div class="col-sm-6 pw-rule" data-rule="upper">
                <i class="fas fa-circle text-muted me-1" style="font-size: 0.65rem;"></i>
                <span>Huruf besar (<code>A–Z</code>)</span>
            </div>
            <div class="col-sm-6 pw-rule" data-rule="lower">
                <i class="fas fa-circle text-muted me-1" style="font-size: 0.65rem;"></i>
                <span>Huruf kecil (<code>a–z</code>)</span>
            </div>
            <div class="col-sm-6 pw-rule" data-rule="digit">
                <i class="fas fa-circle text-muted me-1" style="font-size: 0.65rem;"></i>
                <span>Angka (<code>0–9</code>)</span>
            </div>
            <div class="col-12 pw-rule" data-rule="symbol">
                <i class="fas fa-circle text-muted me-1" style="font-size: 0.65rem;"></i>
                <span>Simbol khusus (<code>@$!%*?&amp;</code>)</span>
            </div>
        </div>
    </div>

    <div class="mb-3">
        <label for="{{ $pwPrefix }}_new_password_confirmation" class="form-label fw-bold">
            {{ $pwConfirmLabel }} <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <span class="input-group-text bg-light text-muted"><i class="fas fa-check-double"></i></span>
            <input type="password" name="new_password_confirmation" id="{{ $pwPrefix }}_new_password_confirmation"
                class="form-control pw-confirm-input" required minlength="{{ $pwMinLen }}"
                placeholder="Ketik ulang kata sandi baru" autocomplete="new-password">
            <button type="button" class="btn btn-outline-secondary btn-pw-toggle" data-target="confirm"
                aria-label="Tampilkan atau sembunyikan konfirmasi kata sandi">
                <i class="fas fa-eye"></i>
            </button>
        </div>
        <div class="small mt-1 pw-match-feedback"></div>
    </div>
</div>

@once
    <script nonce="{{ $csp_nonce ?? '' }}">
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.interactive-pw-widget').forEach(function (widget) {
                const minLen = parseInt(widget.dataset.minLength || '12', 10);
                const strictSymbols = widget.dataset.strictSymbols === '1';
                const pwInput = widget.querySelector('.pw-input');
                const confInput = widget.querySelector('.pw-confirm-input');
                const genBtn = widget.querySelector('.btn-pw-generate');
                const copyBtn = widget.querySelector('.btn-pw-copy');
                const badge = widget.querySelector('.pw-strength-badge');
                const segs = widget.querySelectorAll('.pw-seg');
                const charCount = widget.querySelector('.pw-char-count');
                const invalidAlert = widget.querySelector('.pw-invalid-alert');
                const invalidText = widget.querySelector('.pw-invalid-text');
                const matchFeedback = widget.querySelector('.pw-match-feedback');
                const form = widget.closest('form');
                const submitBtn = form ? form.querySelector('button[type="submit"]') : null;

                function updateAll() {
                    const val = pwInput.value || '';
                    const confVal = confInput.value || '';
                    if (charCount) charCount.textContent = val.length;

                    const checks = {
                        length: val.length >= minLen,
                        upper: /[A-Z]/.test(val),
                        lower: /[a-z]/.test(val),
                        digit: /\d/.test(val),
                        symbol: /[@$!%*?&]/.test(val),
                    };

                    const invalidChars = strictSymbols ? (val.match(/[^A-Za-z\d@$!%*?&]/g) || []) : [];
                    const hasInvalid = invalidChars.length > 0;

                    if (invalidAlert && invalidText) {
                        if (hasInvalid) {
                            const uniqueBad = [...new Set(invalidChars)].join(' ');
                            invalidText.textContent = `Karakter "${uniqueBad}" tidak diizinkan. Gunakan hanya huruf, angka, dan simbol: @$!%*?&`;
                            invalidAlert.classList.remove('d-none');
                        } else {
                            invalidAlert.classList.add('d-none');
                        }
                    }

                    let score = 0;
                    Object.keys(checks).forEach(function (key) {
                        const ok = checks[key];
                        if (ok) score++;
                        const ruleEl = widget.querySelector(`.pw-rule[data-rule="${key}"]`);
                        if (!ruleEl) return;
                        const icon = ruleEl.querySelector('i');
                        if (ok) {
                            ruleEl.classList.remove('text-muted');
                            ruleEl.classList.add('text-success', 'fw-semibold');
                            if (icon) icon.className = 'fas fa-check-circle text-success me-1';
                        } else {
                            ruleEl.classList.remove('text-success', 'fw-semibold');
                            ruleEl.classList.add('text-muted');
                            if (icon) icon.className = 'fas fa-circle text-muted me-1';
                        }
                    });

                    const barColor = hasInvalid
                        ? 'bg-danger'
                        : (score <= 2 ? 'bg-danger' : (score <= 4 ? 'bg-warning' : 'bg-success'));

                    segs.forEach(function (seg, idx) {
                        seg.className = 'flex-fill rounded-pill pw-seg ' + (idx < score && val.length > 0 ? barColor : 'bg-secondary bg-opacity-25');
                    });

                    if (badge) {
                        if (!val.length) {
                            badge.className = 'badge bg-secondary rounded-pill pw-strength-badge';
                            badge.textContent = 'Belum diisi';
                        } else if (hasInvalid) {
                            badge.className = 'badge bg-danger rounded-pill pw-strength-badge';
                            badge.textContent = 'Karakter Tidak Valid';
                        } else if (score <= 2) {
                            badge.className = 'badge bg-danger rounded-pill pw-strength-badge';
                            badge.textContent = 'Lemah';
                        } else if (score <= 4) {
                            badge.className = 'badge bg-warning text-dark rounded-pill pw-strength-badge';
                            badge.textContent = 'Hampir Lengkap';
                        } else {
                            badge.className = 'badge bg-success rounded-pill pw-strength-badge';
                            badge.textContent = 'Kuat & Memenuhi Syarat';
                        }
                    }

                    if (copyBtn) {
                        copyBtn.classList.toggle('d-none', val.length === 0);
                    }

                    const pwValid = score === 5 && !hasInvalid;
                    if (val.length > 0) {
                        pwInput.classList.toggle('is-valid', pwValid);
                        pwInput.classList.toggle('is-invalid', !pwValid);
                    } else {
                        pwInput.classList.remove('is-valid', 'is-invalid');
                    }

                    const matches = val.length > 0 && confVal === val;
                    if (confVal.length > 0) {
                        confInput.classList.toggle('is-valid', matches);
                        confInput.classList.toggle('is-invalid', !matches);
                        if (matchFeedback) {
                            matchFeedback.innerHTML = matches
                                ? '<span class="text-success"><i class="fas fa-check-circle me-1"></i>Konfirmasi kata sandi cocok.</span>'
                                : '<span class="text-danger"><i class="fas fa-times-circle me-1"></i>Konfirmasi kata sandi belum cocok.</span>';
                        }
                    } else {
                        confInput.classList.remove('is-valid', 'is-invalid');
                        if (matchFeedback) matchFeedback.innerHTML = '';
                    }

                    if (submitBtn) {
                        submitBtn.disabled = !(pwValid && matches);
                    }
                }

                pwInput.addEventListener('input', updateAll);
                confInput.addEventListener('input', updateAll);

                widget.querySelectorAll('.btn-pw-toggle').forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        const targetInput = this.dataset.target === 'confirm' ? confInput : pwInput;
                        const isPw = targetInput.type === 'password';
                        targetInput.type = isPw ? 'text' : 'password';
                        const icon = this.querySelector('i');
                        if (icon) {
                            icon.classList.toggle('fa-eye', !isPw);
                            icon.classList.toggle('fa-eye-slash', isPw);
                        }
                    });
                });

                if (genBtn) {
                    genBtn.addEventListener('click', function () {
                        const upper = 'ABCDEFGHJKLMNPQRSTUVWXYZ';
                        const lower = 'abcdefghijkmnopqrstuvwxyz';
                        const digits = '23456789';
                        const specials = '@$!%*?&';
                        const all = upper + lower + digits + specials;
                        const targetLen = Math.max(minLen + 2, 14);
                        const chars = [
                            upper[Math.floor(Math.random() * upper.length)],
                            upper[Math.floor(Math.random() * upper.length)],
                            lower[Math.floor(Math.random() * lower.length)],
                            lower[Math.floor(Math.random() * lower.length)],
                            digits[Math.floor(Math.random() * digits.length)],
                            digits[Math.floor(Math.random() * digits.length)],
                            specials[Math.floor(Math.random() * specials.length)],
                            specials[Math.floor(Math.random() * specials.length)],
                        ];
                        while (chars.length < targetLen) {
                            chars.push(all[Math.floor(Math.random() * all.length)]);
                        }
                        const generated = chars.sort(() => 0.5 - Math.random()).join('');
                        pwInput.value = generated;
                        confInput.value = generated;
                        pwInput.type = 'text';
                        confInput.type = 'text';
                        widget.querySelectorAll('.btn-pw-toggle i').forEach(i => i.className = 'fas fa-eye-slash');
                        updateAll();
                    });
                }

                if (copyBtn) {
                    copyBtn.addEventListener('click', function () {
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

                // Reset state cleanly when modal opens
                const parentModal = widget.closest('.modal');
                if (parentModal) {
                    parentModal.addEventListener('show.bs.modal', function () {
                        pwInput.value = '';
                        confInput.value = '';
                        pwInput.type = 'password';
                        confInput.type = 'password';
                        widget.querySelectorAll('.btn-pw-toggle i').forEach(i => i.className = 'fas fa-eye');
                        updateAll();
                    });
                }

                updateAll();
            });
        });
    </script>
@endonce
