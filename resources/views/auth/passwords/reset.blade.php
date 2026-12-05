@extends('layouts.app', ['hideNavbar' => true, 'hideFooter' => true])

@section('title', '- Reset Password')

@push('styles')
<style>
    .login-wrapper {
        background: linear-gradient(135deg, #5C3D2E 0%, #7B5A3C 50%, #A67C5B 100%);
        min-height: 100vh;
        width: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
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
</style>
@endpush

@section('content')
<div class="login-wrapper">
    <div class="login-container">
        <!-- Logo -->
        <div class="text-center text-white mb-4">
            <a href="{{ route('home') }}" class="text-decoration-none d-inline-flex align-items-center gap-2">
                <div style="width: 36px; height: 36px; background: rgba(255,255,255,0.2); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: white;">
                    <i class="bi bi-house-door-fill"></i>
                </div>
                <span class="fs-5 fw-bold text-white">MEUBEL HIDAYAH</span>
            </a>
        </div>

        <!-- Reset Card -->
        <div class="login-card">
            <div class="text-center mb-4">
                <h4 class="fw-bold text-dark mb-2">Buat Password Baru</h4>
                <p class="text-muted small mb-0">Silakan masukkan password baru Anda.</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger border-0 rounded-3 p-3 mb-4" style="background: #FFF0F0;">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li class="small">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('password.update') }}" method="POST">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                
                <div class="mb-3 position-relative">
                    <i class="bi bi-envelope input-icon"></i>
                    <input type="email" name="email" class="form-control login-input" placeholder="Email Anda" required value="{{ $email ?? old('email') }}" readonly>
                </div>

                <div class="mb-3 position-relative">
                    <i class="bi bi-lock input-icon"></i>
                    <input type="password" name="password" id="password" class="form-control login-input" placeholder="Password Baru (min. 6 karakter)" required>
                    <i class="bi bi-eye position-absolute" onclick="togglePassword('password', this)" style="right: 14px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #8C7B6E;"></i>
                </div>

                <div class="mb-4 position-relative">
                    <i class="bi bi-lock-fill input-icon"></i>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control login-input" placeholder="Konfirmasi Password Baru" required>
                    <i class="bi bi-eye position-absolute" onclick="togglePassword('password_confirmation', this)" style="right: 14px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #8C7B6E;"></i>
                </div>

                <button type="submit" class="btn login-btn w-100 mb-4">Simpan Password Baru</button>
            </form>
        </div>
    </div>
</div>

<script>
function togglePassword(id, icon) {
    const input = document.getElementById(id);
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
