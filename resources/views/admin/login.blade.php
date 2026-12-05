@extends('layouts.app', ['hideNavbar' => true, 'hideFooter' => true])

@section('title', '- Login Admin')

@section('content')
<div class="d-flex min-vh-100 align-items-center justify-content-center p-4" style="background: var(--warm-bg);">
    <div class="w-100 bg-white rounded-4 p-5" style="max-width: 420px; box-shadow: 0 20px 60px rgba(123, 90, 60, 0.1);">
        <div class="text-center mb-5">
            <a href="{{ route('home') }}" class="text-decoration-none d-inline-flex align-items-center gap-2 mb-4" style="color: var(--primary);">
                <div style="width: 48px; height: 48px; background: linear-gradient(135deg, var(--gold), var(--accent)); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white; box-shadow: 0 4px 15px rgba(212, 167, 106, 0.3);">
                    <i class="bi bi-house-door-fill fs-4"></i>
                </div>
                <span class="fs-4 fw-bold" style="letter-spacing: 1px;">M HIDAYAH</span>
            </a>
            <h3 class="fw-bold mb-2" style="color: var(--text-dark);">Login Admin</h3>
            <p class="text-muted small">Masuk untuk mengelola Meubel Hidayah</p>
        </div>

        @if($errors->any())
            <div class="alert alert-danger border-0 rounded-3 p-3 mb-4 d-flex align-items-center gap-2" style="background: #FFF0F0; color: #E53935;">
                <i class="bi bi-exclamation-circle-fill"></i>
                <ul class="mb-0 ps-2" style="list-style-type: none;">
                    @foreach($errors->all() as $error)
                        <li class="small fw-medium">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.login.post') }}" method="POST" autocomplete="off">
            @csrf
            <div class="mb-4">
                <label class="form-label small fw-semibold text-muted">Email</label>
                <div class="input-group">
                    <span class="input-group-text border-0" style="background: var(--cream); color: var(--primary); border-top-left-radius: 10px; border-bottom-left-radius: 10px;"><i class="bi bi-envelope-fill"></i></span>
                    <input type="email" name="email" class="form-control py-2 px-3 bg-light border-0" placeholder="Masukkan email admin" required value="{{ old('email') }}" autocomplete="off" style="border-top-right-radius: 10px; border-bottom-right-radius: 10px;">
                </div>
            </div>
            
            <div class="mb-4">
                <label class="form-label small fw-semibold text-muted">Password</label>
                <div class="input-group">
                    <span class="input-group-text border-0" style="background: var(--cream); color: var(--primary); border-top-left-radius: 10px; border-bottom-left-radius: 10px;"><i class="bi bi-lock-fill"></i></span>
                    <input type="password" name="password" id="password" class="form-control py-2 px-3 bg-light border-0" placeholder="Masukkan password" required>
                    <span class="input-group-text border-0 cursor-pointer" onclick="togglePassword()" style="background: var(--light-bg); border-top-right-radius: 10px; border-bottom-right-radius: 10px; cursor: pointer;">
                        <i class="bi bi-eye text-muted" id="toggle-icon"></i>
                    </span>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-5">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember" style="accent-color: var(--primary);">
                    <label class="form-check-label small text-muted" for="remember">Ingat saya</label>
                </div>
                <a href="#" class="small text-decoration-none fw-medium" style="color: var(--primary);">Lupa password?</a>
            </div>

            <button type="submit" class="btn btn-primary-custom w-100 mb-4 py-3 fw-bold" style="border-radius: 10px; box-shadow: 0 4px 15px rgba(123, 90, 60, 0.2); letter-spacing: 0.5px;">MASUK</button>
            
            <p class="text-center small text-muted mb-0">Hanya untuk administrator yang sah.</p>
        </form>
    </div>
</div>

<script>
function togglePassword() {
    const input = document.getElementById('password');
    const icon = document.getElementById('toggle-icon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('bi-eye');
        icon.classList.add('bi-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('bi-eye-slash');
        icon.classList.add('bi-eye');
    }
}
</script>
@endsection
