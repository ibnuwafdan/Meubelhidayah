@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1" style="color: var(--text-dark);">Pengaturan Sistem</h2>
        <p class="text-muted mb-0">Konfigurasi website dan informasi toko Anda</p>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 rounded-4" style="background: white; box-shadow: 0 10px 40px rgba(123, 90, 60, 0.08);">
            <div class="card-body p-4 p-md-5">
                <form action="{{ route('admin.pengaturan.store') }}" method="POST">
                    @csrf
                    
                    @if($errors->any())
                        <div class="alert alert-danger border-0 rounded-3 p-3 mb-4" style="background: #FFF0F0; color: #E53935;">
                            <ul class="mb-0 ps-3">
                                @foreach($errors->all() as $error)
                                    <li class="small fw-medium">{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="d-flex align-items-center gap-3 mb-4 pb-3" style="border-bottom: 1px solid var(--border-warm);">
                        <div style="width: 40px; height: 40px; background: linear-gradient(135deg, var(--gold), var(--accent)); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: white;">
                            <i class="bi bi-shop fs-5"></i>
                        </div>
                        <h5 class="fw-bold mb-0" style="color: var(--text-dark);">Informasi Toko</h5>
                    </div>
                    
                    <div class="row g-4 mb-5">
                        <div class="col-md-12">
                            <label class="form-label fw-semibold text-muted small">Nama Toko</label>
                            <input type="text" name="store_name" class="form-control py-2 px-3 bg-light border-0" value="{{ $settings['store_name'] ?? 'Meubel Hidayah' }}" required style="border-radius: 10px;">
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted small">Nomor WhatsApp (Untuk Pesanan)</label>
                            <div class="input-group">
                                <span class="input-group-text border-0" style="background: var(--cream); color: var(--primary); border-top-left-radius: 10px; border-bottom-left-radius: 10px;"><i class="bi bi-whatsapp"></i> +</span>
                                <input type="text" name="whatsapp" class="form-control py-2 px-3 bg-light border-0" value="{{ $settings['whatsapp'] ?? '6287855160288' }}" required style="border-top-right-radius: 10px; border-bottom-right-radius: 10px;">
                            </div>
                            <div class="form-text small mt-2">Gunakan format 62xxx tanpa tanda +</div>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted small">Email Toko</label>
                            <div class="input-group">
                                <span class="input-group-text border-0" style="background: var(--cream); color: var(--primary); border-top-left-radius: 10px; border-bottom-left-radius: 10px;"><i class="bi bi-envelope"></i></span>
                                <input type="email" name="email" class="form-control py-2 px-3 bg-light border-0" value="{{ $settings['email'] ?? 'info@meubelhidayah.com' }}" required style="border-top-right-radius: 10px; border-bottom-right-radius: 10px;">
                            </div>
                        </div>
                        
                        <div class="col-md-12">
                            <label class="form-label fw-semibold text-muted small">Alamat Toko</label>
                            <textarea name="address" class="form-control py-3 px-3 bg-light border-0" rows="3" required style="border-radius: 10px; resize: none;">{{ $settings['address'] ?? '' }}</textarea>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-3 mb-4 pb-3 mt-2" style="border-bottom: 1px solid var(--border-warm);">
                        <div style="width: 40px; height: 40px; background: linear-gradient(135deg, var(--primary), var(--accent)); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: white;">
                            <i class="bi bi-truck fs-5"></i>
                        </div>
                        <h5 class="fw-bold mb-0" style="color: var(--text-dark);">Pengaturan Pengiriman</h5>
                    </div>
                    
                    <div class="row g-4 mb-4">
                        <div class="col-md-12">
                            <label class="form-label fw-semibold text-muted small">Batas Minimum Gratis Ongkir (Rp)</label>
                            <div class="input-group">
                                <span class="input-group-text border-0" style="background: var(--cream); color: var(--primary); border-top-left-radius: 10px; border-bottom-left-radius: 10px;">Rp</span>
                                <input type="number" name="free_shipping_min" class="form-control py-2 px-3 bg-light border-0" value="{{ $settings['free_shipping_min'] ?? '1000000' }}" required style="border-top-right-radius: 10px; border-bottom-right-radius: 10px;">
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mt-5">
                        <button type="submit" class="btn btn-primary-custom d-flex align-items-center justify-content-center gap-2 py-3 px-5" style="border-radius: 10px; font-weight: 600; box-shadow: 0 4px 15px rgba(123, 90, 60, 0.2);">
                            <i class="bi bi-save"></i> Simpan Pengaturan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card border-0 rounded-4" style="background: var(--warm-bg-dark); color: var(--text-dark); box-shadow: 0 10px 40px rgba(123, 90, 60, 0.08);">
            <div class="card-body p-4">
                <div class="mb-4">
                    <i class="bi bi-info-circle fs-3" style="color: var(--primary);"></i>
                    <h5 class="fw-bold mt-2">Informasi Penting</h5>
                </div>
                <p class="small text-muted mb-3" style="line-height: 1.6;">
                    Pengaturan yang Anda simpan di sini akan langsung terlihat oleh pelanggan di seluruh halaman website, seperti halaman Kontak, Footer, dan Keranjang Belanja.
                </p>
                <ul class="list-unstyled small text-muted mb-0" style="line-height: 1.8;">
                    <li><i class="bi bi-check2 text-success me-2"></i> Pastikan nomor WhatsApp aktif.</li>
                    <li><i class="bi bi-check2 text-success me-2"></i> Periksa kembali batas minimum ongkir.</li>
                    <li><i class="bi bi-check2 text-success me-2"></i> Alamat toko tampil di halaman kontak.</li>
                    <li><i class="bi bi-check2 text-success me-2"></i> Email tampil di footer website.</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
