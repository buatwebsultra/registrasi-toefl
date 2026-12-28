@if(session('error') || $errors->any())
<div class="modal fade" id="loginErrorModal" tabindex="-1" aria-labelledby="loginErrorModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-body p-4 p-md-5 text-center">
                <div class="d-inline-flex align-items-center justify-content-center bg-danger bg-opacity-10 rounded-circle mb-3"
                    style="width: 68px; height: 68px;">
                    <i class="fas fa-exclamation-triangle fa-2x text-danger"></i>
                </div>
                <h5 class="fw-bold text-dark mb-2" id="loginErrorModalLabel">Login Gagal</h5>

                @php
                    $errorMessages = collect();
                    if (session('error')) {
                        $errorMessages->push(session('error'));
                    }
                    foreach ($errors->all() as $err) {
                        $errorMessages->push($err);
                    }
                    $errorMessages = $errorMessages->unique()->values();
                @endphp

                @if($errorMessages->count() === 1)
                    <p class="text-muted mb-4">{{ $errorMessages->first() }}</p>
                @else
                    <ul class="list-unstyled text-muted small mb-4 text-start bg-light rounded-3 p-3">
                        @foreach($errorMessages as $msg)
                            <li class="mb-1 d-flex align-items-start">
                                <i class="fas fa-times-circle text-danger me-2 mt-1"></i>
                                <span>{{ $msg }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif

                <button type="button" class="btn btn-primary rounded-pill px-5 py-2 fw-semibold" data-bs-dismiss="modal">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<script nonce="{{ $csp_nonce ?? '' }}">
    document.addEventListener('DOMContentLoaded', function () {
        const modalEl = document.getElementById('loginErrorModal');
        if (modalEl && typeof bootstrap !== 'undefined') {
            new bootstrap.Modal(modalEl).show();
        }
    });
</script>
@endif
