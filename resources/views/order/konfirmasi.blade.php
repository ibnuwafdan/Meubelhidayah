@extends('layouts.app')

@section('title', '- Konfirmasi Pesanan #' . $order->order_number)

@section('content')
<div class="container py-5" style="max-width: 760px;">

    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none fw-semibold" style="color: var(--primary);">Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('cart') }}" class="text-decoration-none fw-semibold" style="color: var(--primary);">Keranjang</a></li>
            <li class="breadcrumb-item active text-muted">Konfirmasi Pesanan</li>
        </ol>
    </nav>

    {{-- Header Step --}}
    <div class="text-center mb-5">
        <div class="d-flex justify-content-center align-items-center gap-0 mb-4">
            {{-- Step 1 --}}
            <div class="d-flex flex-column align-items-center">
                <div style="width:40px;height:40px;border-radius:50%;background:var(--primary);color:white;display:flex;align-items:center;justify-content:center;font-weight:700;">1</div>
                <small class="mt-1 fw-semibold" style="color:var(--primary);font-size:0.75rem;">Keranjang</small>
            </div>
            <div style="width:60px;height:3px;background:var(--primary);margin-bottom:18px;"></div>
            {{-- Step 2 --}}
            <div class="d-flex flex-column align-items-center">
                <div style="width:40px;height:40px;border-radius:50%;background:var(--primary);color:white;display:flex;align-items:center;justify-content:center;font-weight:700;">2</div>
                <small class="mt-1 fw-semibold" style="color:var(--primary);font-size:0.75rem;">Chat WA</small>
            </div>
            <div style="width:60px;height:3px;background:#ddd;margin-bottom:18px;"></div>
            {{-- Step 3 --}}
            <div class="d-flex flex-column align-items-center">
                <div style="width:40px;height:40px;border-radius:50%;background:#ddd;color:#999;display:flex;align-items:center;justify-content:center;font-weight:700;">3</div>
                <small class="mt-1 text-muted fw-semibold" style="font-size:0.75rem;">Selesai</small>
            </div>
        </div>

        <h2 class="fw-bold mb-2" style="color:var(--text-dark);">Konfirmasi Pesanan Anda</h2>
        <p class="text-muted mb-0">Hubungi kami via WhatsApp untuk mendiskusikan pesanan, lalu konfirmasi atau batalkan di halaman ini.</p>
    </div>

    {{-- Info Pesanan --}}
    <div class="card border-0 rounded-4 mb-4" style="background:white;box-shadow:0 10px 40px rgba(123,90,60,0.08);">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h5 class="fw-bold mb-1" style="color:var(--text-dark);">Pesanan #{{ $order->order_number }}</h5>
                    <small class="text-muted">{{ $order->created_at->format('d M Y, H:i') }} WIB</small>
                </div>
                <span class="badge rounded-pill px-3 py-2 fw-semibold"
                      style="background:{{ $order->status_bg }};color:{{ $order->status_color }};font-size:0.85rem;">
                    ⏳ {{ $order->status_label }}
                </span>
            </div>

            {{-- Tabel Item --}}
            <div class="table-responsive">
                <table class="table mb-0" style="--bs-table-bg:transparent;">
                    <thead style="background:var(--warm-bg);">
                        <tr>
                            <th class="ps-3 py-3 fw-semibold text-muted border-0" style="border-radius:8px 0 0 8px;">Produk</th>
                            <th class="py-3 fw-semibold text-muted border-0">Qty</th>
                            <th class="pe-3 py-3 fw-semibold text-muted border-0 text-end" style="border-radius:0 8px 8px 0;">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                        <tr>
                            <td class="ps-3 py-3 border-bottom" style="border-color:var(--border-warm)!important;">
                                <div class="d-flex align-items-center gap-3">
                                    @if($item->product && $item->product->imageUrl)
                                    <img src="{{ $item->product->imageUrl }}" alt="{{ $item->product_name }}"
                                         style="width:52px;height:52px;object-fit:cover;border-radius:10px;border:1px solid var(--border-warm);">
                                    @endif
                                    <div>
                                        <div class="fw-semibold" style="color:var(--text-dark);">{{ $item->product_name }}</div>
                                        <small class="text-muted">Rp {{ number_format($item->product_price, 0, ',', '.') }} / pcs</small>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 border-bottom" style="border-color:var(--border-warm)!important;">
                                <span class="badge rounded-pill" style="background:var(--warm-bg);color:var(--text-body);padding:6px 12px;">x{{ $item->quantity }}</span>
                            </td>
                            <td class="pe-3 py-3 border-bottom text-end fw-bold" style="color:var(--primary);border-color:var(--border-warm)!important;">
                                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="2" class="pt-4 ps-3 fw-bold fs-5" style="color:var(--text-dark);border:none;">Total Pesanan</td>
                            <td class="pt-4 pe-3 fw-bold fs-4 text-end" style="color:var(--primary);border:none;">
                                Rp {{ number_format($order->total, 0, ',', '.') }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    {{-- Instruksi WA --}}
    <div class="card border-0 rounded-4 mb-4" style="background:linear-gradient(135deg,#E8F5E9,#F1F8E9);border:1.5px solid #A5D6A7!important;">
        <div class="card-body p-4">
            <div class="d-flex align-items-start gap-3">
                <div style="width:44px;height:44px;border-radius:12px;background:#25D366;display:flex;align-items:center;justify-content:center;color:white;font-size:1.3rem;flex-shrink:0;">
                    <i class="bi bi-whatsapp"></i>
                </div>
                <div class="flex-grow-1">
                    <h6 class="fw-bold mb-2" style="color:#2E7D32;">Langkah Selanjutnya</h6>
                    <ol class="mb-3 ps-3" style="color:#388E3C;line-height:2;">
                        <li>Klik tombol <strong>"Chat WhatsApp"</strong> di bawah</li>
                        <li>Diskusikan pesanan Anda dengan kami (ketersediaan, ongkir, dll.)</li>
                        <li>Jika sudah deal → klik <strong>"✅ Konfirmasi Pesanan"</strong></li>
                        <li>Jika tidak jadi → klik <strong>"❌ Batalkan"</strong></li>
                    </ol>
                    <a href="{{ $waLink }}" target="_blank"
                       class="btn d-inline-flex align-items-center gap-2 fw-semibold px-4 py-2 rounded-3"
                       style="background:#25D366;color:white;border:none;box-shadow:0 4px 14px rgba(37,211,102,0.35);transition:all 0.3s;"
                       onmouseover="this.style.background='#128C7E';this.style.transform='translateY(-2px)';"
                       onmouseout="this.style.background='#25D366';this.style.transform='none';">
                        <i class="bi bi-whatsapp fs-5"></i> Chat WhatsApp Sekarang
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Tombol Konfirmasi & Batalkan --}}
    @if($order->status === 'pending')
    <div class="card border-0 rounded-4" style="background:white;box-shadow:0 10px 40px rgba(123,90,60,0.08);">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-1" style="color:var(--text-dark);">Sudah selesai chat WhatsApp?</h6>
            <p class="text-muted mb-4">Pilih salah satu sesuai hasil diskusi Anda dengan kami.</p>

            <div class="row g-3">
                <div class="col-md-7">
                    <form action="{{ route('order.konfirmasi.post', $order->id) }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="btn w-100 py-3 d-flex align-items-center justify-content-center gap-2 fw-bold rounded-3"
                                style="background:linear-gradient(135deg,#4CAF50,#66BB6A);color:white;border:none;font-size:1rem;box-shadow:0 6px 20px rgba(76,175,80,0.3);transition:all 0.3s;"
                                onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 10px 28px rgba(76,175,80,0.4)';"
                                onmouseout="this.style.transform='none';this.style.boxShadow='0 6px 20px rgba(76,175,80,0.3)';">
                            <i class="bi bi-check-circle-fill fs-5"></i>
                            Konfirmasi — Saya sudah deal via WA
                        </button>
                    </form>
                </div>
                <div class="col-md-5">
                    <form action="{{ route('order.batalkan', $order->id) }}" method="POST"
                          onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?')">
                        @csrf
                        <button type="submit"
                                class="btn w-100 py-3 d-flex align-items-center justify-content-center gap-2 fw-semibold rounded-3"
                                style="background:#FFF0F0;color:#E53935;border:1.5px solid #FFCDD2;font-size:1rem;transition:all 0.3s;"
                                onmouseover="this.style.background='#FFEBEE';this.style.transform='translateY(-2px)';"
                                onmouseout="this.style.background='#FFF0F0';this.style.transform='none';">
                            <i class="bi bi-x-circle-fill fs-5"></i>
                            Batalkan Pesanan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @else
    {{-- Sudah dikonfirmasi/dibatalkan --}}
    <div class="text-center py-3">
        <span class="badge rounded-pill px-4 py-2 fs-6"
              style="background:{{ $order->status_bg }};color:{{ $order->status_color }};">
            Pesanan ini sudah {{ $order->status_label }}
        </span>
        <div class="mt-3">
            <a href="{{ route('order.riwayat') }}" class="text-decoration-none fw-semibold" style="color:var(--primary);">
                <i class="bi bi-arrow-left me-1"></i> Lihat Semua Riwayat Pesanan
            </a>
        </div>
    </div>
    @endif

</div>
@endsection
