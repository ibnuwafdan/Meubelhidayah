@extends('layouts.app')

@section('title', '- Riwayat Pesanan')

@section('content')
<div class="container py-5">

    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none fw-semibold" style="color:var(--primary);">Beranda</a></li>
            <li class="breadcrumb-item active text-muted">Riwayat Pesanan</li>
        </ol>
    </nav>

    <div class="d-flex align-items-center gap-3 mb-5">
        <div style="width:48px;height:48px;background:linear-gradient(135deg,var(--primary),var(--accent));border-radius:12px;display:flex;align-items:center;justify-content:center;color:white;box-shadow:0 4px 15px rgba(123,90,60,0.25);">
            <i class="bi bi-clock-history fs-4"></i>
        </div>
        <div>
            <h2 class="fw-bold mb-0" style="color:var(--text-dark);">Riwayat Pesanan</h2>
            <small class="text-muted">Semua pesanan yang pernah Anda checkout</small>
        </div>
    </div>

    @if(session('success'))
    <div class="alert d-flex align-items-center gap-3 border-0 rounded-3 mb-4" style="background:#E8F5E9;color:#2E7D32;">
        <i class="bi bi-check-circle-fill fs-5"></i> {{ session('success') }}
    </div>
    @endif
    @if(session('info'))
    <div class="alert d-flex align-items-center gap-3 border-0 rounded-3 mb-4" style="background:#E3F2FD;color:#1565C0;">
        <i class="bi bi-info-circle-fill fs-5"></i> {{ session('info') }}
    </div>
    @endif

    @if($orders->count() > 0)
    <div class="d-flex flex-column gap-4">
        @foreach($orders as $order)
        <div class="card border-0 rounded-4" style="background:white;box-shadow:0 8px 30px rgba(123,90,60,0.07);transition:all 0.3s;"
             onmouseover="this.style.boxShadow='0 12px 40px rgba(123,90,60,0.14)'"
             onmouseout="this.style.boxShadow='0 8px 30px rgba(123,90,60,0.07)'">
            <div class="card-body p-4">
                {{-- Header pesanan --}}
                <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-3">
                    <div>
                        <h6 class="fw-bold mb-1" style="color:var(--text-dark);">
                            <i class="bi bi-bag-check me-2" style="color:var(--primary);"></i>
                            Pesanan #{{ $order->order_number }}
                        </h6>
                        <small class="text-muted">
                            <i class="bi bi-calendar3 me-1"></i>
                            {{ $order->created_at->format('d M Y, H:i') }} WIB
                        </small>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge rounded-pill px-3 py-2 fw-semibold"
                              style="background:{{ $order->status_bg }};color:{{ $order->status_color }};font-size:0.82rem;">
                            @if($order->status === 'pending') ⏳
                            @elseif($order->status === 'dikonfirmasi') ✅
                            @else ❌
                            @endif
                            {{ $order->status_label }}
                        </span>
                    </div>
                </div>

                <hr style="border-color:var(--border-warm);opacity:0.6;">

                {{-- Item-item --}}
                <div class="d-flex flex-column gap-2 mb-3">
                    @foreach($order->items->take(3) as $item)
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted" style="font-size:0.9rem;">
                            <i class="bi bi-dot" style="color:var(--primary);"></i>
                            {{ $item->product_name }}
                            <span class="badge ms-1" style="background:var(--warm-bg);color:var(--text-muted);">x{{ $item->quantity }}</span>
                        </span>
                        <span class="fw-semibold" style="color:var(--text-body);font-size:0.9rem;">
                            Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                        </span>
                    </div>
                    @endforeach
                    @if($order->items->count() > 3)
                    <small class="text-muted ps-2">+{{ $order->items->count() - 3 }} produk lainnya</small>
                    @endif
                </div>

                {{-- Footer --}}
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 pt-2" style="border-top:1px solid var(--border-warm);">
                    <div>
                        <small class="text-muted">Total Pesanan</small>
                        <div class="fw-bold fs-5" style="color:var(--primary);">Rp {{ number_format($order->total, 0, ',', '.') }}</div>
                    </div>
                    <div class="d-flex gap-2 flex-wrap">
                        @if($order->status === 'pending')
                        <a href="{{ route('order.konfirmasi', $order->id) }}"
                           class="btn btn-sm d-flex align-items-center gap-1 fw-semibold rounded-3 px-3 py-2"
                           style="background:var(--primary);color:white;border:none;font-size:0.85rem;">
                            <i class="bi bi-arrow-right-circle"></i> Lanjutkan Konfirmasi
                        </a>
                        @elseif($order->status === 'dikonfirmasi')
                        <span class="btn btn-sm d-flex align-items-center gap-1 fw-semibold rounded-3 px-3 py-2"
                              style="background:#E8F5E9;color:#2E7D32;border:1px solid #A5D6A7;font-size:0.85rem;cursor:default;">
                            <i class="bi bi-check-circle-fill"></i> Dikonfirmasi
                        </span>
                        @else
                        <span class="btn btn-sm d-flex align-items-center gap-1 fw-semibold rounded-3 px-3 py-2"
                              style="background:#FFEBEE;color:#C62828;border:1px solid #FFCDD2;font-size:0.85rem;cursor:default;">
                            <i class="bi bi-x-circle-fill"></i> Dibatalkan
                        </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="text-center py-5">
        <div class="mb-4 mx-auto" style="width:110px;height:110px;background:linear-gradient(135deg,white,var(--cream));border-radius:50%;display:flex;align-items:center;justify-content:center;box-shadow:0 10px 30px rgba(123,90,60,0.1);">
            <i class="bi bi-bag-x display-4" style="color:var(--accent);"></i>
        </div>
        <h3 class="fw-bold mb-3" style="color:var(--text-dark);">Belum Ada Pesanan</h3>
        <p class="text-muted mb-5" style="max-width:380px;margin:0 auto;font-size:1.05rem;">
            Anda belum pernah melakukan pemesanan. Yuk, mulai belanja furnitur impian Anda!
        </p>
        <a href="{{ route('katalog') }}" class="btn btn-primary-custom px-5 py-3 d-inline-flex align-items-center gap-2">
            <i class="bi bi-bag"></i> Lihat Katalog
        </a>
    </div>
    @endif

</div>
@endsection
