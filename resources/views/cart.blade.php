@extends('layouts.app')

@section('title', '- Keranjang Belanja')

@push('styles')
<style>
    .qty-btn {
        width: 32px;
        height: 32px;
        border: 1px solid var(--border-warm);
        background: white;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.2s;
        color: var(--text-dark);
    }
    .qty-btn:hover:not(:disabled) {
        background-color: var(--cream);
        border-color: var(--accent);
        color: var(--primary);
    }
    .qty-btn:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }
    .qty-value {
        width: 40px;
        text-align: center;
        font-weight: 600;
        color: var(--text-dark);
    }
    .table-custom {
        --bs-table-bg: transparent;
    }
    .table-custom th {
        font-weight: 600;
        color: var(--text-muted);
        border-bottom: 2px solid var(--border-warm);
        padding: 16px;
    }
    .table-custom td {
        vertical-align: middle;
        padding: 20px 16px;
        border-bottom: 1px solid var(--border-warm);
    }
</style>
@endpush

@section('content')
<div class="container py-5">
    @php $cartWa = \App\Models\Setting::get('whatsapp', '6287855160288'); @endphp
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none fw-semibold" style="color: var(--primary);">Beranda</a></li>
            <li class="breadcrumb-item active text-muted">Keranjang Belanja</li>
        </ol>
    </nav>

    <div class="d-flex align-items-center gap-3 mb-5">
        <div style="width: 48px; height: 48px; background: linear-gradient(135deg, var(--gold), var(--accent)); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white; box-shadow: 0 4px 15px rgba(212, 167, 106, 0.3);">
            <i class="bi bi-cart3 fs-4"></i>
        </div>
        <h2 class="fw-bold mb-0" style="color: var(--text-dark);">Keranjang Anda</h2>
    </div>

    @if(isset($cartItems) && count($cartItems) > 0)
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 rounded-4 overflow-hidden" style="background: white; box-shadow: 0 10px 40px rgba(123, 90, 60, 0.08);">
                <div class="table-responsive">
                    <table class="table table-custom mb-0">
                        <thead style="background: var(--warm-bg);">
                            <tr>
                                <th class="ps-4">Produk</th>
                                <th>Harga</th>
                                <th>Kuantitas</th>
                                <th>Subtotal</th>
                                <th class="pe-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cartItems as $item)
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center gap-3">
                                        <div style="padding: 4px; border: 1px solid var(--border-warm); border-radius: 12px; background: white;">
                                            <img src="{{ $item->product->imageUrl }}" alt="{{ $item->product->name }}" class="rounded-3" width="70" height="70" style="object-fit: cover;">
                                        </div>
                                        <div>
                                            <h6 class="fw-bold mb-1" style="color: var(--text-dark);">{{ $item->product->name }}</h6>
                                            <span class="badge" style="background: var(--warm-bg-dark); color: var(--text-muted);">{{ $item->product->category->name }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="fw-medium" style="color: var(--text-body);">Rp {{ number_format($item->product->price, 0, ',', '.') }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <form action="{{ route('cart.update', $item->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="quantity" value="{{ $item->quantity - 1 }}">
                                            <button type="submit" class="qty-btn" {{ $item->quantity <= 1 ? 'disabled' : '' }}>
                                                <i class="bi bi-dash"></i>
                                            </button>
                                        </form>
                                        <span class="qty-value">{{ $item->quantity }}</span>
                                        <form action="{{ route('cart.update', $item->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="quantity" value="{{ $item->quantity + 1 }}">
                                            <button type="submit" class="qty-btn">
                                                <i class="bi bi-plus"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                                <td class="fw-bold" style="color: var(--primary);">Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}</td>
                                <td class="pe-4 text-center">
                                    <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm rounded-3" style="width: 36px; height: 36px; background: #FFF0F0; border: 1px solid #FFCDD2; color: #E53935; transition: all 0.2s;" onmouseover="this.style.background='#FFE5E5'; this.style.transform='scale(1.05)';" onmouseout="this.style.background='#FFF0F0'; this.style.transform='scale(1)';">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card border-0 rounded-4" style="background: white; box-shadow: 0 10px 40px rgba(123, 90, 60, 0.08); position: sticky; top: 100px;">
                <div class="card-body p-4 p-lg-5">
                    <h5 class="fw-bold mb-4" style="color: var(--text-dark);">Ringkasan Belanja</h5>
                    
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Total Item</span>
                        <span class="fw-semibold text-dark">{{ $cartItems->sum('quantity') }} Produk</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Subtotal</span>
                        <span class="fw-semibold text-dark">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-4">
                        <span class="text-muted d-flex align-items-center gap-2">
                            <i class="bi bi-truck text-success"></i> Ongkos Kirim
                        </span>
                        <span class="fw-bold" style="color: #4CAF50;">Gratis</span>
                    </div>
                    
                    <hr style="border-color: var(--border-warm); border-width: 2px;">
                    
                    <div class="d-flex justify-content-between mb-5 mt-4">
                        <span class="fw-bold fs-5 text-dark">Total</span>
                        <span class="fw-bold fs-4" style="color: var(--primary);">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>

                    <form action="{{ route('cart.checkout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn w-100 py-3 d-flex align-items-center justify-content-center gap-2 rounded-3" style="background: #25D366; color: white; font-weight: 600; font-size: 1.05rem; border: none; box-shadow: 0 8px 20px rgba(37, 211, 102, 0.3); transition: all 0.3s;" onmouseover="this.style.background='#128C7E'; this.style.transform='translateY(-2px)';" onmouseout="this.style.background='#25D366'; this.style.transform='none';">
                            <i class="bi bi-whatsapp fs-5"></i> Checkout via WhatsApp
                        </button>
                    </form>
                    
                    <div class="mt-4 text-center">
                        <p class="small text-muted mb-0 d-flex align-items-center justify-content-center gap-2">
                            <i class="bi bi-shield-check" style="color: var(--primary);"></i> Transaksi Aman & Terpercaya
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @else
    <div class="text-center py-5">
        <div class="mb-4 mx-auto" style="width: 120px; height: 120px; background: linear-gradient(135deg, white, var(--cream)); border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 10px 30px rgba(123, 90, 60, 0.1);">
            <i class="bi bi-cart-x display-4" style="color: var(--accent);"></i>
        </div>
        <h3 class="fw-bold mb-3" style="color: var(--text-dark);">Keranjang Anda Kosong</h3>
        <p class="text-muted mb-5" style="max-width: 400px; margin: 0 auto; font-size: 1.1rem;">Belum ada produk di keranjang belanja Anda. Yuk, mulai cari produk furnitur impian Anda!</p>
        <a href="{{ route('katalog') }}" class="btn btn-primary-custom px-5 py-3 d-inline-flex align-items-center gap-2" style="font-size: 1.05rem;">
            <i class="bi bi-bag"></i> Mulai Belanja
        </a>
    </div>
    @endif
</div>
@endsection
