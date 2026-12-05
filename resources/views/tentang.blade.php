@extends('layouts.app')

@section('title', '- Tentang Kami')
@section('meta_description', 'Tentang Meubel Hidayah – Toko furnitur kayu terpercaya di Surabaya. Kami menghadirkan furnitur berkualitas tinggi dari bahan kayu pilihan dengan harga terjangkau langsung dari workshop kami di Kalianak, Surabaya.')
@section('meta_keywords', 'tentang Meubel Hidayah, profil toko meubel Surabaya, furnitur kayu Surabaya, workshop meubel Surabaya, Kalianak, meubel terpercaya')
@section('og_title', 'Tentang Kami – Meubel Hidayah Surabaya')
@section('og_description', 'Meubel Hidayah adalah toko furnitur kayu terpercaya di Surabaya. Furnitur berkualitas tinggi dari bahan pilihan, langsung dari workshop di Kalianak, Surabaya.')

@section('content')
<!-- Hero -->
<section class="py-5" style="background: linear-gradient(135deg, var(--warm-bg) 0%, var(--cream) 100%);">
    <div class="container py-4">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none fw-semibold" style="color: var(--primary);">Beranda</a></li>
                <li class="breadcrumb-item active text-muted">Tentang Kami</li>
            </ol>
        </nav>
        <div class="row align-items-center g-5">
            <div class="col-lg-6 animate-in">
                <span class="badge-warm mb-3 d-inline-block">Tentang Kami</span>
                <h1 class="fw-bold mb-4" style="font-size: 3rem; color: var(--text-dark); line-height: 1.2;">
                    Kisah Di Balik<br>
                    <span style="background: linear-gradient(135deg, var(--primary), var(--accent)); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Meubel Hidayah</span>
                </h1>
                <p class="text-body mb-4" style="font-size: 1.15rem; line-height: 1.8;">
                    Meubel Hidayah adalah toko furnitur terpercaya yang menyediakan berbagai produk berkualitas untuk memenuhi kebutuhan rumah Anda. Kami berkomitmen untuk memberikan produk terbaik dengan harga yang bersahabat sejak tahun 2010.
                </p>
                <p class="text-muted" style="font-size: 1.1rem; line-height: 1.8;">
                    Kami percaya bahwa setiap rumah berhak memiliki furnitur yang tidak hanya indah dipandang, tetapi juga fungsional dan tahan lama.
                </p>
            </div>
            <div class="col-lg-6">
                <div style="position: relative; padding: 20px;">
                    <div style="position: absolute; top: 0; right: 0; bottom: 40px; left: 40px; background: linear-gradient(135deg, var(--accent-light), var(--warm-bg-dark)); border-radius: 24px; z-index: 0;"></div>
                    <img src="https://images.unsplash.com/photo-1586023492125-27b2c045efd7" alt="Workshop Meubel Hidayah" class="img-fluid rounded-4 shadow-lg w-100 position-relative" style="height: 400px; object-fit: cover; z-index: 1;">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Values -->
<section class="py-5" style="background-color: white;">
    <div class="container py-5">
        <div class="text-center mb-5">
            <span class="badge-warm mb-2 d-inline-block">Nilai Inti</span>
            <h2 class="fw-bold" style="color: var(--text-dark);">Mengapa Memilih Kami?</h2>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card text-center p-5 h-100 border-0 rounded-4" style="background: var(--warm-bg); transition: all 0.3s;" onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 15px 30px rgba(123,90,60,0.1)';" onmouseout="this.style.transform='none'; this.style.boxShadow='none';">
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-4 mx-auto" style="width: 80px; height: 80px; background: linear-gradient(135deg, #1E88E5, #42A5F5); box-shadow: 0 4px 15px rgba(30,136,229,0.2); color: white;">
                        <i class="bi bi-gem fs-2"></i>
                    </div>
                    <h5 class="fw-bold mb-3" style="color: var(--text-dark);">Visi</h5>
                    <p class="text-muted mb-0" style="line-height: 1.7;">Menjadi penyedia furnitur terdepan yang mengutamakan desain modern dan kenyamanan untuk setiap keluarga.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-center p-5 h-100 border-0 rounded-4" style="background: var(--warm-bg); transition: all 0.3s;" onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 15px 30px rgba(123,90,60,0.1)';" onmouseout="this.style.transform='none'; this.style.boxShadow='none';">
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-4 mx-auto" style="width: 80px; height: 80px; background: linear-gradient(135deg, #FF9800, #FFB74D); box-shadow: 0 4px 15px rgba(255,152,0,0.2); color: white;">
                        <i class="bi bi-bullseye fs-2"></i>
                    </div>
                    <h5 class="fw-bold mb-3" style="color: var(--text-dark);">Misi</h5>
                    <p class="text-muted mb-0" style="line-height: 1.7;">Menyediakan furnitur berkualitas tinggi dengan harga terjangkau serta pelayanan terbaik sepenuh hati.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-center p-5 h-100 border-0 rounded-4" style="background: var(--warm-bg); transition: all 0.3s;" onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 15px 30px rgba(123,90,60,0.1)';" onmouseout="this.style.transform='none'; this.style.boxShadow='none';">
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-4 mx-auto" style="width: 80px; height: 80px; background: linear-gradient(135deg, #4CAF50, #66BB6A); box-shadow: 0 4px 15px rgba(76,175,80,0.2); color: white;">
                        <i class="bi bi-shield-check fs-2"></i>
                    </div>
                    <h5 class="fw-bold mb-3" style="color: var(--text-dark);">Garansi</h5>
                    <p class="text-muted mb-0" style="line-height: 1.7;">Setiap produk kami dilengkapi garansi kualitas hingga 1 tahun untuk ketenangan pikiran Anda.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Keunggulan -->
<section class="py-5" style="background: linear-gradient(180deg, white 0%, var(--warm-bg) 100%);">
    <div class="container py-4">
        <div class="row g-4">
            <div class="col-md-3 text-center">
                <div class="card border-0 shadow-sm p-4 h-100 rounded-4" style="background: white;">
                    <div class="mb-3 mx-auto" style="width: 60px; height: 60px; background: linear-gradient(135deg, #4CAF50, #66BB6A); border-radius: 12px; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 15px rgba(76,175,80,0.2);">
                        <i class="bi bi-truck fs-3" style="color: white;"></i>
                    </div>
                    <h6 class="fw-bold" style="color: var(--text-dark);">Gratis Ongkir</h6>
                    <p class="text-muted small mb-0">Min. Belanja Rp 1.000.000</p>
                </div>
            </div>
            <div class="col-md-3 text-center">
                <div class="card border-0 shadow-sm p-4 h-100 rounded-4" style="background: white;">
                    <div class="mb-3 mx-auto" style="width: 60px; height: 60px; background: linear-gradient(135deg, #FF9800, #FFB74D); border-radius: 12px; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 15px rgba(255,152,0,0.2);">
                        <i class="bi bi-patch-check fs-3" style="color: white;"></i>
                    </div>
                    <h6 class="fw-bold" style="color: var(--text-dark);">Garansi Produk</h6>
                    <p class="text-muted small mb-0">Hingga 1 Tahun</p>
                </div>
            </div>
            <div class="col-md-3 text-center">
                <div class="card border-0 shadow-sm p-4 h-100 rounded-4" style="background: white;">
                    <div class="mb-3 mx-auto" style="width: 60px; height: 60px; background: linear-gradient(135deg, #1E88E5, #42A5F5); border-radius: 12px; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 15px rgba(30,136,229,0.2);">
                        <i class="bi bi-arrow-repeat fs-3" style="color: white;"></i>
                    </div>
                    <h6 class="fw-bold" style="color: var(--text-dark);">Pengembalian Mudah</h6>
                    <p class="text-muted small mb-0">Dalam 7 Hari</p>
                </div>
            </div>
            <div class="col-md-3 text-center">
                <div class="card border-0 shadow-sm p-4 h-100 rounded-4" style="background: white;">
                    <div class="mb-3 mx-auto" style="width: 60px; height: 60px; background: linear-gradient(135deg, #9C27B0, #BA68C8); border-radius: 12px; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 15px rgba(156,39,176,0.2);">
                        <i class="bi bi-headset fs-3" style="color: white;"></i>
                    </div>
                    <h6 class="fw-bold" style="color: var(--text-dark);">Layanan Pelanggan</h6>
                    <p class="text-muted small mb-0">08.00 - 20.00 WIB</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
