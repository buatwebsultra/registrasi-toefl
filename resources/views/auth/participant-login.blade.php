@extends('layouts.app')

@section('title', 'Login Peserta TOEFL')

@section('hide-header', 'true')
@section('hide-footer', 'true')
@section('hide-global-alerts', 'true')

@section('content')
<div class="row justify-content-center py-3">
    <div class="col-12 col-sm-10 col-md-8 col-lg-5">
        <div class="card auth-card">
            <div class="auth-card-header">
                <div class="d-inline-flex align-items-center justify-content-center bg-white bg-opacity-25 rounded-circle mb-3"
                    style="width: 64px; height: 64px;">
                    <i class="fas fa-user-graduate fa-2x text-white"></i>
                </div>
                <h4 class="fw-bold mb-1">Login Peserta TOEFL</h4>
                <p class="small mb-0 opacity-75">Masuk untuk memantau status, kartu tes, dan sertifikat Anda</p>
            </div>
            <div class="card-body p-4 p-md-5">
                <form method="POST" action="{{ route('participant.login') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="username" class="form-label fw-semibold">Nama Pengguna (NIM / NIK)</label>
                        <div class="input-group has-validation">
                            <span class="input-group-text bg-light"><i class="fas fa-user text-muted"></i></span>
                            <input type="text" class="form-control @error('username') is-invalid @enderror" id="username"
                                name="username" value="{{ old('username') }}" required autocomplete="username" autofocus
                                placeholder="Masukkan NIM, NIK, atau nama pengguna">
                            @error('username')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold">Kata Sandi</label>
                        <div class="input-group has-validation">
                            <span class="input-group-text bg-light"><i class="fas fa-lock text-muted"></i></span>
                            <input type="password" class="form-control @error('password') is-invalid @enderror"
                                id="password" name="password" required autocomplete="current-password"
                                placeholder="Masukkan kata sandi">
                            <button class="btn btn-outline-secondary" type="button" id="toggleParticipantPassword"
                                aria-label="Tampilkan atau sembunyikan kata sandi">
                                <i class="fas fa-eye"></i>
                            </button>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4 d-flex justify-content-center">
                        <x-turnstile />
                    </div>

                    <div class="d-grid mb-3">
                        <button type="submit" class="btn btn-primary btn-lg rounded-pill fw-semibold shadow-sm">
                            <i class="fas fa-sign-in-alt me-2"></i>Masuk
                        </button>
                    </div>
                </form>

                <div class="bg-light rounded-3 p-3 small text-muted mb-3">
                    <i class="fas fa-question-circle text-primary me-1"></i>
                    Lupa nama pengguna atau kata sandi? Hubungi
                    <a href="https://wa.me/6281392955256" target="_blank" rel="noopener noreferrer"
                        class="fw-semibold text-decoration-none">Help Desk UPA Bahasa (WhatsApp Only)</a>
                    untuk reset akun, lampirkan KTP, Slip Pembayaran TOEFL dari Bank Resmi, NIM, dan Nama sesuai terdaftar
                    <a href="https://pddikti.kemdiktisaintek.go.id/" target="_blank" rel="noopener noreferrer"
                        class="fw-semibold text-decoration-none">PDDIKTI</a>.
                </div>

                <div class="text-center border-top pt-3">
                    <p class="mb-2 small">
                        Belum punya akun?
                        <a href="{{ route('participant.register.form') }}" class="fw-semibold text-decoration-none">Daftar di sini</a>
                    </p>
                    <a href="{{ route('home') }}" class="small text-muted text-decoration-none">
                        <i class="fas fa-arrow-left me-1"></i>Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('modals')
    @include('auth.partials.login-error-modal')
@endsection

@section('scripts')
<script nonce="{{ $csp_nonce ?? '' }}">
    document.addEventListener('DOMContentLoaded', function () {
        const toggleBtn = document.getElementById('toggleParticipantPassword');
        const passwordInput = document.getElementById('password');
        if (toggleBtn && passwordInput) {
            toggleBtn.addEventListener('click', function () {
                const isPassword = passwordInput.type === 'password';
                passwordInput.type = isPassword ? 'text' : 'password';
                const icon = this.querySelector('i');
                icon.classList.toggle('fa-eye', !isPassword);
                icon.classList.toggle('fa-eye-slash', isPassword);
            });
        }
    });
</script>
@endsection
