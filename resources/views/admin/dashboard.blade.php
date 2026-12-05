@extends('layouts.admin')

@section('content')
<div class="mb-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
    <div>
        <h2 class="fw-bold mb-1" style="color: var(--text-dark);">Ringkasan Dashboard</h2>
        <p class="text-muted mb-0">Pantau aktivitas toko Anda hari ini</p>
    </div>
    <div class="badge px-3 py-2" style="background: white; border: 1px solid var(--border-warm); color: var(--text-dark); font-weight: 500;">
        <i class="bi bi-calendar3 me-2 text-primary"></i> {{ date('d M Y') }}
    </div>
</div>

<div class="row g-4 mb-5">
    <div class="col-md-3">
        <div class="card border-0 rounded-4 p-4 h-100" style="background: linear-gradient(135deg, #4CAF50, #81C784); color: white; box-shadow: 0 10px 30px rgba(76, 175, 80, 0.2);">
            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background: rgba(255,255,255,0.2);">
                    <i class="bi bi-box-seam fs-4"></i>
                </div>
                <h6 class="mb-0 fw-semibold" style="color: rgba(255,255,255,0.9);">Total Produk</h6>
            </div>
            <h3 class="fw-bold mb-2">{{ $totalProducts }}</h3>
            <p class="mb-0 small" style="color: rgba(255,255,255,0.8);">Terdaftar di katalog</p>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card border-0 rounded-4 p-4 h-100" style="background: linear-gradient(135deg, var(--primary), var(--accent)); color: white; box-shadow: 0 10px 30px rgba(123, 90, 60, 0.2);">
            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background: rgba(255,255,255,0.2);">
                    <i class="bi bi-tags fs-4"></i>
                </div>
                <h6 class="mb-0 fw-semibold" style="color: rgba(255,255,255,0.9);">Kategori</h6>
            </div>
            <h3 class="fw-bold mb-2">{{ $totalCategories }}</h3>
            <p class="mb-0 small" style="color: rgba(255,255,255,0.8);">Kategori produk</p>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card border-0 rounded-4 p-4 h-100" style="background: white; box-shadow: 0 10px 30px rgba(123, 90, 60, 0.08);">
            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background: rgba(106, 27, 154, 0.1); color: #6A1B9A;">
                    <i class="bi bi-people fs-4"></i>
                </div>
                <h6 class="text-muted mb-0 fw-semibold">Pelanggan</h6>
            </div>
            <h3 class="fw-bold mb-2 text-dark">{{ $totalUsers }}</h3>
            <p class="text-muted small mb-0">Akun terdaftar</p>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card border-0 rounded-4 p-4 h-100" style="background: white; box-shadow: 0 10px 30px rgba(123, 90, 60, 0.08);">
            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background: rgba(233, 30, 99, 0.1); color: #E91E63;">
                    <i class="bi bi-envelope fs-4"></i>
                </div>
                <h6 class="text-muted mb-0 fw-semibold">Pesan Baru</h6>
            </div>
            <h3 class="fw-bold mb-2 text-dark">{{ $unreadMessages }}</h3>
            <p class="text-muted small mb-0">Belum dibaca</p>
        </div>
    </div>
</div>

{{-- Recent Messages --}}
<div class="card border-0 rounded-4" style="background: white; box-shadow: 0 10px 30px rgba(123, 90, 60, 0.05);">
    <div class="card-header bg-transparent border-0 p-4 pb-0 d-flex justify-content-between align-items-center">
        <h5 class="fw-bold mb-0" style="color: var(--text-dark);">Pesan Terbaru dari Pelanggan</h5>
        <a href="{{ route('admin.pesan.index') }}" class="text-decoration-none fw-semibold small" style="color: var(--primary);">Lihat Semua <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="card-body p-4">
        @if($recentMessages->count() > 0)
            <div class="d-flex flex-column gap-3">
                @foreach($recentMessages as $msg)
                <a href="{{ route('admin.pesan.show', $msg->id) }}" class="text-decoration-none d-flex align-items-start gap-3 p-3 rounded-3" style="background: {{ !$msg->is_read ? 'rgba(212, 167, 106, 0.08)' : 'var(--warm-bg)' }}; border: 1px solid var(--border-warm); transition: all 0.2s;" onmouseover="this.style.borderColor='var(--accent)'" onmouseout="this.style.borderColor='var(--border-warm)'">
                    <div style="width: 40px; height: 40px; background: linear-gradient(135deg, var(--gold), var(--accent)); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; flex-shrink: 0;">
                        {{ strtoupper(substr($msg->name, 0, 1)) }}
                    </div>
                    <div class="flex-grow-1 overflow-hidden">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-bold small" style="color: var(--text-dark);">{{ $msg->name }}</span>
                            <small class="text-muted">{{ $msg->created_at->diffForHumans() }}</small>
                        </div>
                        <p class="mb-0 small {{ !$msg->is_read ? 'fw-semibold' : '' }}" style="color: var(--text-body); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                            @if($msg->whatsapp)
                                <span style="color: #25D366;"><i class="bi bi-whatsapp me-1"></i>{{ $msg->whatsapp }}</span> —
                            @endif
                            {{ Str::limit($msg->message, 60) }}
                        </p>
                    </div>
                    @if(!$msg->is_read)
                    <span style="width: 10px; height: 10px; background: var(--primary); border-radius: 50%; flex-shrink: 0; margin-top: 6px;"></span>
                    @endif
                </a>
                @endforeach
            </div>
        @else
            <div class="text-center py-5">
                <div class="mb-3 mx-auto" style="width: 80px; height: 80px; background: var(--warm-bg); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                    <i class="bi bi-envelope-open fs-1" style="color: var(--text-muted);"></i>
                </div>
                <h6 class="fw-semibold text-muted">Belum ada pesan masuk</h6>
                <p class="text-muted small mb-0">Pesan dari pelanggan melalui form kontak akan muncul di sini.</p>
            </div>
        @endif
    </div>
</div>
@endsection
