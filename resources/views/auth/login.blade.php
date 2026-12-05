@extends('layouts.app', ['hideNavbar' => true, 'hideFooter' => true])

@section('title', '- Login')

@push('styles')
<style>
    .login-wrapper {
        background: linear-gradient(135deg, #5C3D2E 0%, #7B5A3C 50%, #A67C5B 100%);
        min-height: 100vh;
        width: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        position: relative;
        overflow: hidden;
    }
    
    .login-wrapper::before {
        content: '';
        position: absolute;
        top: -100px;
        right: -100px;
        width: 400px;
        height: 400px;
        background: rgba(255,255,255,0.05);
        border-radius: 50%;
        pointer-events: none;
    }
    .login-wrapper::after {
        content: '';
        position: absolute;
        bottom: -150px;
        left: -150px;
        width: 500px;
        height: 500px;
        background: rgba(255,255,255,0.03);
        border-radius: 50%;
        pointer-events: none;
    }

    .login-container {
        width: 100%;
        max-width: 480px;
        margin: 0 auto;
        padding: 40px 20px;
        z-index: 1;
    }

    html.dark-mode .login-wrapper {
        background: linear-gradient(135deg, #080C18 0%, #0D1530 50%, #111840 100%);
    }

    .login-card {
        background: #FFFBF5;
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.2);
    }
    
    html.dark-mode .login-card {
        background: #151B2E;
        box-shadow: 0 10px 40px rgba(0,0,0,0.5);
    }

    .login-input {
        background: #E8F0FE;
        border: 1px solid #D2E3FC;
        border-radius: 10px;
        padding: 12px 16px 12px 44px;
        font-size: 0.95rem;
        transition: all 0.3s;
        color: #333;
    }
    html.dark-mode .login-input {
        background: #1B2235;
        border-color: #2A3055;
        color: #E8EEFF;
    }

    .login-input:focus {
        background: #FFFFFF;
        border-color: #C8956C;
        box-shadow: 0 0 0 4px rgba(200, 149, 108, 0.12);
    }
    html.dark-mode .login-input:focus {
        background: #1B2235;
        border-color: #3A4065;
        box-shadow: 0 0 0 4px rgba(42, 48, 85, 0.4);
    }
    
    .input-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #A67C5B;
    }
    html.dark-mode .input-icon {
        color: #6B7AAB;
    }
    
    .login-btn {
        background: linear-gradient(135deg, #7B5A3C, #A67C5B);
        border: none;
        padding: 13px;
        font-weight: 600;
        border-radius: 10px;
        color: white;
        transition: all 0.3s;
    }
    .login-btn:hover {
        background: linear-gradient(135deg, #5C3D2E, #7B5A3C);
        color: white;
        transform: translateY(-2px);
    }
    
    .google-btn {
        background: #1B2235;
        color: white;
        border-radius: 10px;
        padding: 12px;
        font-weight: 500;
        transition: all 0.3s;
    }
    .google-btn:hover {
        background: #0F1626;
        color: white;
        transform: translateY(-2px);
    }
    html.dark-mode .google-btn {
        background: #2A3055;
    }
    html.dark-mode .google-btn:hover {
        background: #1F2640;
    }
    
    .separator-text {
        background: #FFFBF5;
    }
    html.dark-mode .separator-text {
        background: #151B2E;
    }
</style>
@endpush

@section('content')
<div class="login-wrapper">
    <div class="login-container">
        <!-- Top Header / Stats -->
        <div class="text-center text-white mb-4 pb-2">
            <a href="{{ route('home') }}" class="text-decoration-none d-inline-flex align-items-center gap-2 mb-4">
                <div style="width: 36px; height: 36px; background: rgba(255,255,255,0.2); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: white;">
                    <i class="bi bi-house-door-fill"></i>
                </div>
                <span class="fs-5 fw-bold text-white">MEUBEL HIDAYAH</span>
            </a>
            
            <h2 class="fw-bold mb-3">Selamat Datang di<br>Meubel Hidayah</h2>
            <p style="opacity: 0.85; font-size: 0.95rem; line-height: 1.6; margin-bottom: 30px; max-width: 400px; margin-left: auto; margin-right: auto;">
                Temukan koleksi furnitur terbaik untuk melengkapi rumah impian Anda dengan kualitas premium.
            </p>
            
            <div class="d-flex justify-content-center gap-4 mb-2">
                <div class="text-center">
                    <h4 class="fw-bold mb-0">500+</h4>
                    <small style="opacity: 0.8;">Produk</small>
                </div>
                <div style="width: 1px; background: rgba(255,255,255,0.3);"></div>
                <div class="text-center">
                    <h4 class="fw-bold mb-0">1K+</h4>
                    <small style="opacity: 0.8;">Pelanggan</small>
                </div>
                <div style="width: 1px; background: rgba(255,255,255,0.3);"></div>
                <div class="text-center">
                    <h4 class="fw-bold mb-0">5★</h4>
                    <small style="opacity: 0.8;">Rating</small>
                </div>
            </div>
        </div>

        <!-- Login Card -->
        <div class="login-card">
            <div class="text-center mb-4">
                <h4 class="fw-bold text-dark mb-1">Masuk ke Akun Anda</h4>
                <p class="text-muted small mb-0">Silakan masuk untuk melanjutkan belanja</p>
            </div>

            @if($errors->any())
                <div class="alert alert-danger border-0 rounded-3 p-3 mb-4" style="background: #FFF0F0;">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li class="small">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" autocomplete="off">
                @csrf
                <div class="mb-3 position-relative">
                    <i class="bi bi-envelope input-icon"></i>
                    <input type="email" name="email" class="form-control login-input" placeholder="admin@meubelhidayah.com" required value="{{ old('email') }}" autocomplete="off">
                </div>
                
                <div class="mb-4 position-relative">
                    <i class="bi bi-person input-icon"></i>
                    <input type="password" name="password" id="password" class="form-control login-input" placeholder="••••••••••••" required>
                    <i class="bi bi-eye position-absolute" onclick="togglePassword()" style="right: 14px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #8C7B6E;"></i>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember" style="border-color: #C8956C;">
                        <label class="form-check-label small text-muted" for="remember">Ingat saya</label>
                    </div>
                    <a href="{{ route('password.request') }}" class="small fw-semibold text-decoration-none" style="color: #4285F4;">Lupa password?</a>
                </div>

                <button type="submit" class="btn login-btn w-100 mb-4">Masuk</button>

                <div class="text-center position-relative mb-4">
                    <hr style="border-color: var(--border-warm); opacity: 0.5;">
                    <span class="position-absolute top-50 start-50 translate-middle px-3 small text-muted separator-text">atau</span>
                </div>

                <a href="{{ route('auth.google') }}" class="btn w-100 d-flex align-items-center justify-content-center gap-2 google-btn text-decoration-none">
                    <i class="bi bi-google"></i>
                    Masuk dengan Google
                </a>
            </form>

            <p class="text-center mt-4 small text-muted mb-0">
                Belum punya akun? <a href="{{ route('register') }}" class="text-decoration-none" style="color: #4285F4;">Daftar sekarang</a>
            </p>
        </div>
    </div>
</div>

<script>
function togglePassword() {
    const input = document.getElementById('password');
    const icon = event.target;
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('bi-eye', 'bi-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('bi-eye-slash', 'bi-eye');
    }
}
</script>
@endsection


