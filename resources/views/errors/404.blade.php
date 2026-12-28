@extends('layouts.app')

@section('title', 'Halaman Tidak Ditemukan')

@section('content')
    <div class="container h-100 py-5">
        <div class="row justify-content-center align-items-center">
            <div class="col-md-8 col-lg-6 text-center">
                <div class="mb-4">
                    <i class="fas fa-map-signs fa-5x text-info opacity-50"></i>
                </div>
                <h1 class="display-4 fw-bold mb-3">404</h1>
                <h2 class="h3 mb-4">Halaman Tidak Ditemukan</h2>
                <p class="lead text-muted mb-5">
                    Halaman tidak tersedia.
                    Silakan periksa kembali tautan Anda atau kembali ke halaman utama.
                </p>
                <div class="d-flex justify-content-center gap-3">
                    <a href="{{ url()->previous() }}" class="btn btn-primary btn-lg rounded-pill px-5">
                        <i class="fas fa-arrow-left me-2"></i>Kembali
                    </a>
                    <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-lg rounded-pill px-5">
                        Halaman Utama
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection