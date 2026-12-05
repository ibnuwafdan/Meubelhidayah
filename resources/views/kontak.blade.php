@extends('layouts.app')

@section('title', '- Hubungi Kami')
@section('meta_description', 'Hubungi Meubel Hidayah Surabaya. Workshop kami di Jl. Kalianak Timur Gang Lebar No. 182, Krembangan, Surabaya. Chat WhatsApp atau kirim pesan langsung dari website kami.')
@section('meta_keywords', 'kontak Meubel Hidayah, WhatsApp meubel Surabaya, alamat toko meubel Surabaya, Kalianak Surabaya, hubungi meubel Surabaya')
@section('og_title', 'Kontak – Meubel Hidayah Surabaya')
@section('og_description', 'Hubungi kami di Jl. Kalianak Timur Gang Lebar No. 182, Krembangan, Surabaya. Buka Senin–Sabtu 08.00–20.00 WIB. Chat WhatsApp sekarang!')

@section('content')
@php
    $kontakWa = \App\Models\Setting::get('whatsapp', '6287855160288');
    $kontakEmail = \App\Models\Setting::get('email', 'meubelhidayah11@gmail.com');
    $kontakAddress = \App\Models\Setting::get('address', 'Jl. Kalianak Timur Gang Lebar No. 182 RT.9/RW.7 , Krembangan , Surabaya 60178');
@endphp
<section class="py-5" style="background: linear-gradient(135deg, var(--warm-bg) 0%, var(--cream) 100%);">
    <div class="container py-4">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none fw-semibold" style="color: var(--primary);">Beranda</a></li>
                <li class="breadcrumb-item active text-muted">Kontak</li>
            </ol>
        </nav>
        <div class="row align-items-start g-5">
            <div class="col-lg-6 animate-in">
                <span class="badge-warm mb-3 d-inline-block">Hubungi Kami</span>
                <h1 class="fw-bold mb-4" style="font-size: 3rem; color: var(--text-dark); line-height: 1.2;">
                    Mari <span style="background: linear-gradient(135deg, var(--primary), var(--accent)); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Berbincang</span>
                </h1>
                <p class="text-body mb-5" style="font-size: 1.15rem; line-height: 1.8;">
                    Kami selalu siap membantu Anda. Jangan ragu untuk menghubungi tim kami untuk informasi lebih lanjut mengenai produk, layanan, atau kustomisasi furnitur.
                </p>
                
                <div class="d-flex flex-column gap-4">
                    <div class="d-flex align-items-center gap-4 p-3 rounded-4" style="background: white; border: 1px solid var(--border-warm); transition: all 0.3s;" onmouseover="this.style.borderColor='var(--accent)'; this.style.transform='translateX(10px)';" onmouseout="this.style.borderColor='var(--border-warm)'; this.style.transform='none';">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 56px; height: 56px; background: linear-gradient(135deg, #4CAF50, #81C784); color: white; box-shadow: 0 4px 15px rgba(76, 175, 80, 0.2);">
                            <i class="bi bi-whatsapp fs-4"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1" style="color: var(--text-dark);">WhatsApp</h6>
                            <p class="text-muted mb-0">{{ $kontakWa }}</p>
                        </div>
                    </div>
                    
                    <div class="d-flex align-items-center gap-4 p-3 rounded-4" style="background: white; border: 1px solid var(--border-warm); transition: all 0.3s;" onmouseover="this.style.borderColor='var(--accent)'; this.style.transform='translateX(10px)';" onmouseout="this.style.borderColor='var(--border-warm)'; this.style.transform='none';">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 56px; height: 56px; background: linear-gradient(135deg, var(--primary), var(--accent)); color: white; box-shadow: 0 4px 15px rgba(123, 90, 60, 0.2);">
                            <i class="bi bi-envelope fs-4"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1" style="color: var(--text-dark);">Email</h6>
                            <p class="text-muted mb-0">{{ $kontakEmail }}</p>
                        </div>
                    </div>
                    
                    <div class="d-flex align-items-center gap-4 p-3 rounded-4" style="background: white; border: 1px solid var(--border-warm); transition: all 0.3s;" onmouseover="this.style.borderColor='var(--accent)'; this.style.transform='translateX(10px)';" onmouseout="this.style.borderColor='var(--border-warm)'; this.style.transform='none';">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 56px; height: 56px; background: linear-gradient(135deg, var(--gold), var(--accent-light)); color: white; box-shadow: 0 4px 15px rgba(212, 167, 106, 0.2);">
                            <i class="bi bi-geo-alt fs-4"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1" style="color: var(--text-dark);">Alamat Workshop</h6>
                            <p class="text-muted mb-0" style="font-size: 0.95rem;">{{ $kontakAddress }}</p>
                        </div>
                    </div>
                </div>

                <div class="mt-5 p-4 rounded-4" style="background: rgba(123, 90, 60, 0.05); border: 1px solid var(--border-warm);">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <i class="bi bi-clock-history fs-4" style="color: var(--primary);"></i>
                        <h5 class="fw-bold mb-0" style="color: var(--text-dark);">Jam Operasional</h5>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Senin - Sabtu</span>
                        <span class="fw-semibold text-dark">08.00 - 20.00 WIB</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Minggu</span>
                        <span class="fw-semibold text-dark">09.00 - 17.00 WIB</span>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6">
                <div class="card border-0 rounded-4" style="background: white; box-shadow: 0 10px 40px rgba(123, 90, 60, 0.08);">
                    <div class="card-body p-4 p-md-5">
                        <h4 class="fw-bold mb-2" style="color: var(--text-dark);">Kirim Pesan</h4>
                        <p class="text-muted mb-4">Isi form di bawah dan tim kami akan segera menghubungi Anda.</p>
                        
                        @if(session('success'))
                            <div class="alert alert-success border-0 rounded-3 mb-4" style="background: #E8F5E9; color: #2E7D32;">
                                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                            </div>
                        @endif
                        
                        <form action="{{ route('kontak.send') }}" method="POST">
                            @csrf
                            <div class="mb-4">
                                <label class="form-label fw-semibold text-muted small">Nama Lengkap</label>
                                <input type="text" name="name" class="form-control py-2 px-3 bg-light border-0" placeholder="Masukkan nama Anda" required style="border-radius: 10px;" value="{{ old('name', Auth::check() ? Auth::user()->name : '') }}">
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-semibold text-muted small">Alamat Email</label>
                                <input type="email" name="email" class="form-control py-2 px-3 bg-light border-0 {{ Auth::check() ? 'bg-light' : '' }}" placeholder="email@anda.com" required style="border-radius: 10px;" value="{{ old('email', Auth::check() ? Auth::user()->email : '') }}" {{ Auth::check() ? 'readonly' : '' }}>
                                @auth
                                <div class="form-text small mt-1"><i class="bi bi-check-circle-fill me-1 text-success"></i>Email diambil dari akun Anda.</div>
                                @endauth
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-semibold text-muted small">No. WhatsApp Pelanggan</label>
                                <div class="input-group">
                                    <span class="input-group-text border-0" style="background: #f0f0f0; color: #25D366; border-top-left-radius: 10px; border-bottom-left-radius: 10px;"><i class="bi bi-whatsapp"></i></span>
                                    <input type="text" name="whatsapp" class="form-control py-2 px-3 bg-light border-0" placeholder="Contoh: 08123456789" required style="border-top-right-radius: 10px; border-bottom-right-radius: 10px;" value="{{ old('whatsapp') }}">
                                </div>
                                <div class="form-text small mt-1"><i class="bi bi-info-circle me-1"></i>Nomor ini kami gunakan untuk membalas pesan Anda lewat WhatsApp.</div>
                            </div>
                            <div class="mb-5">
                                <label class="form-label fw-semibold text-muted small">Pesan Anda</label>
                                <textarea name="message" class="form-control py-3 px-3 bg-light border-0" rows="5" placeholder="Tulis detail pesan Anda di sini..." required style="border-radius: 10px; resize: none;">{{ old('message') }}</textarea>
                            </div>
                            <button type="submit" class="btn btn-primary-custom w-100 py-3 d-flex justify-content-center align-items-center gap-2" style="font-size: 1.05rem;">
                                <i class="bi bi-send-fill"></i> Kirim Pesan Sekarang
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===== SECTION GOOGLE MAPS ===== --}}
<section class="py-5" style="background: var(--cream);">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge-warm mb-3 d-inline-block">Lokasi Workshop</span>
            <h2 class="fw-bold" style="color: var(--text-dark); font-size: 2rem;">
                Temukan <span style="background: linear-gradient(135deg, var(--primary), var(--accent)); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Kami di Sini</span>
            </h2>
            <p class="text-muted mt-2" style="font-size: 1.05rem;">Klik pada peta atau tombol di bawah untuk membuka navigasi di Google Maps</p>
        </div>

        <div class="rounded-4 overflow-hidden shadow-lg position-relative" id="maps-container" style="border: 3px solid var(--border-warm); cursor: pointer; transition: all 0.4s ease;"
            onmouseover="this.style.borderColor='var(--accent)'; this.style.boxShadow='0 20px 60px rgba(123, 90, 60, 0.25)';"
            onmouseout="this.style.borderColor='var(--border-warm)'; this.style.boxShadow='0 10px 30px rgba(0,0,0,0.1)';"
            onclick="window.open('https://www.google.com/maps/search/Jl.+Kalianak+Timur+Gang+Lebar+No.+182+RT.9+RW.7+Krembangan+Surabaya', '_blank')"
            title="Klik untuk buka di Google Maps">

            {{-- Iframe Google Maps --}}
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d991.5!2d112.7136!3d-7.2208!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2sJl.+Kalianak+Timur+Gang+Lebar+No.+182+RT.9%2FRW.7%2C+Krembangan%2C+Surabaya+60178!5e0!3m2!1sid!2sid!4v1"
                width="100%"
                height="420"
                style="border:0; display: block; pointer-events: none;"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                title="Lokasi Workshop Meubel Hidayah">
            </iframe>

            {{-- Overlay tombol klik --}}
            <div class="position-absolute bottom-0 start-0 end-0 p-4 d-flex justify-content-between align-items-end" 
                style="background: linear-gradient(to top, rgba(0,0,0,0.65) 0%, transparent 100%); pointer-events: none;">
                <div class="text-white">
                    <div class="fw-bold fs-5 mb-1"><i class="bi bi-geo-alt-fill me-2"></i>Workshop Meubel Hidayah</div>
                    <div class="small opacity-75">Jl. Kalianak Timur Gang Lebar No. 182 RT.9/RW.7, Krembangan, Surabaya</div>
                </div>
                <div class="flex-shrink-0">
                    <span class="badge text-white rounded-pill px-3 py-2 d-flex align-items-center gap-2" 
                        style="background: #4285F4; font-size: 0.85rem; box-shadow: 0 4px 15px rgba(66,133,244,0.4);">
                        <img src="https://www.google.com/favicon.ico" width="14" height="14" alt="Google" class="rounded">
                        Buka di Google Maps
                        <i class="bi bi-box-arrow-up-right"></i>
                    </span>
                </div>
            </div>

            {{-- Hover overlay --}}
            <div class="position-absolute top-0 start-0 end-0 bottom-0 d-flex align-items-center justify-content-center" 
                id="maps-hover-overlay"
                style="background: rgba(123, 90, 60, 0); transition: background 0.3s; pointer-events: none;">
            </div>
        </div>

        {{-- Tombol CTA dibawah maps --}}
        <div class="d-flex justify-content-center mt-4">
            <a href="https://www.google.com/maps/search/Jl.+Kalianak+Timur+Gang+Lebar+No.+182+RT.9+RW.7+Krembangan+Surabaya" 
                target="_blank" rel="noopener noreferrer"
                class="btn d-flex align-items-center gap-2 px-5 py-3 fw-semibold rounded-pill"
                style="background: #4285F4; color: white; box-shadow: 0 4px 20px rgba(66,133,244,0.35); text-decoration: none; transition: all 0.3s; font-size: 1rem;"
                onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 10px 30px rgba(66,133,244,0.55)';"
                onmouseout="this.style.transform='none'; this.style.boxShadow='0 4px 20px rgba(66,133,244,0.35)';">
                <img src="https://www.google.com/favicon.ico" width="20" height="20" alt="Google Maps" class="rounded">
                Buka di Google Maps
                <i class="bi bi-box-arrow-up-right"></i>
            </a>
        </div>
    </div>
</section>
@endsection
