@extends('layouts.admin')

@section('content')
<div class="mb-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
    <div>
        <h2 class="fw-bold mb-1" style="color: var(--text-dark);">Manajemen Pesanan</h2>
        <p class="text-muted mb-0">Semua pesanan yang masuk dari pelanggan via checkout WA</p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <span class="badge px-3 py-2 rounded-pill" style="background:#FFF3E0;color:#E65100;font-size:0.82rem;">
            ⏳ Menunggu: {{ $orders->where('status','pending')->count() }}
        </span>
        <span class="badge px-3 py-2 rounded-pill" style="background:#E8F5E9;color:#2E7D32;font-size:0.82rem;">
            ✅ Dikonfirmasi: {{ $orders->where('status','dikonfirmasi')->count() }}
        </span>
        <span class="badge px-3 py-2 rounded-pill" style="background:#FFEBEE;color:#C62828;font-size:0.82rem;">
            ❌ Dibatalkan: {{ $orders->where('status','dibatalkan')->count() }}
        </span>
    </div>
</div>

@if(session('success'))
<div class="alert border-0 rounded-3 mb-4 d-flex align-items-center gap-2" style="background:#E8F5E9;color:#2E7D32;">
    <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
</div>
@endif

<div class="card border-0 rounded-4" style="background:white;box-shadow:0 10px 30px rgba(123,90,60,0.07);">
    <div class="card-body p-0">
        @if($orders->count() > 0)
        <div class="table-responsive">
            <table class="table mb-0" style="--bs-table-bg:transparent;">
                <thead style="background:var(--warm-bg);">
                    <tr>
                        <th class="ps-4 py-3 fw-semibold text-muted border-0">No. Pesanan</th>
                        <th class="py-3 fw-semibold text-muted border-0">Pelanggan</th>
                        <th class="py-3 fw-semibold text-muted border-0">Item</th>
                        <th class="py-3 fw-semibold text-muted border-0">Total</th>
                        <th class="py-3 fw-semibold text-muted border-0">Tanggal</th>
                        <th class="py-3 fw-semibold text-muted border-0 text-center">Status</th>
                        <th class="pe-4 py-3 fw-semibold text-muted border-0 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                    <tr style="transition:background 0.2s;" onmouseover="this.style.background='var(--warm-bg)'" onmouseout="this.style.background='transparent'">
                        <td class="ps-4 py-3 border-bottom" style="border-color:var(--border-warm)!important;">
                            <span class="fw-bold" style="color:var(--primary);font-size:0.9rem;">{{ $order->order_number }}</span>
                        </td>
                        <td class="py-3 border-bottom" style="border-color:var(--border-warm)!important;">
                            <div class="fw-semibold" style="color:var(--text-dark);font-size:0.9rem;">{{ $order->user->name }}</div>
                            <small class="text-muted">{{ $order->user->email }}</small>
                        </td>
                        <td class="py-3 border-bottom" style="border-color:var(--border-warm)!important;">
                            <span class="badge rounded-pill" style="background:var(--warm-bg);color:var(--text-body);">
                                {{ $order->items->count() }} produk
                            </span>
                        </td>
                        <td class="py-3 border-bottom fw-bold" style="color:var(--primary);border-color:var(--border-warm)!important;">
                            Rp {{ number_format($order->total, 0, ',', '.') }}
                        </td>
                        <td class="py-3 border-bottom" style="border-color:var(--border-warm)!important;">
                            <div style="font-size:0.85rem;color:var(--text-body);">{{ $order->created_at->format('d M Y') }}</div>
                            <small class="text-muted">{{ $order->created_at->format('H:i') }} WIB</small>
                        </td>
                        <td class="py-3 border-bottom text-center" style="border-color:var(--border-warm)!important;">
                            <span class="badge rounded-pill px-3 py-2 fw-semibold"
                                  style="background:{{ $order->status_bg }};color:{{ $order->status_color }};font-size:0.78rem;">
                                @if($order->status === 'pending') ⏳
                                @elseif($order->status === 'dikonfirmasi') ✅
                                @else ❌
                                @endif
                                {{ $order->status_label }}
                            </span>
                        </td>
                        <td class="pe-4 py-3 border-bottom text-center" style="border-color:var(--border-warm)!important;">
                            <button class="btn btn-sm rounded-3 px-3 py-1"
                                    style="background:var(--warm-bg);color:var(--primary);border:1px solid var(--border-warm);font-size:0.82rem;"
                                    data-bs-toggle="modal" data-bs-target="#orderModal{{ $order->id }}">
                                <i class="bi bi-eye me-1"></i> Detail
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="text-center py-5">
            <div class="mb-3 mx-auto" style="width:80px;height:80px;background:var(--warm-bg);border-radius:50%;display:flex;align-items:center;justify-content:center;">
                <i class="bi bi-bag-x fs-1" style="color:var(--text-muted);"></i>
            </div>
            <h6 class="fw-semibold text-muted">Belum ada pesanan</h6>
            <p class="text-muted small">Pesanan pelanggan akan muncul di sini setelah mereka melakukan checkout.</p>
        </div>
        @endif
    </div>
</div>

{{-- Modals Detail Order --}}
@foreach($orders as $order)
<div class="modal fade" id="orderModal{{ $order->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content border-0 rounded-4" style="box-shadow:0 20px 60px rgba(0,0,0,0.15);">
            <div class="modal-header border-0 pb-0" style="background:var(--warm-bg);border-radius:16px 16px 0 0;">
                <div>
                    <h5 class="modal-title fw-bold" style="color:var(--text-dark);">Pesanan #{{ $order->order_number }}</h5>
                    <small class="text-muted">{{ $order->created_at->format('d M Y, H:i') }} WIB</small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                {{-- Info Pelanggan --}}
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="p-3 rounded-3" style="background:var(--warm-bg);">
                            <div class="fw-semibold mb-1" style="color:var(--text-muted);font-size:0.8rem;">PELANGGAN</div>
                            <div class="fw-bold" style="color:var(--text-dark);">{{ $order->user->name }}</div>
                            <small class="text-muted">{{ $order->user->email }}</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 rounded-3" style="background:var(--warm-bg);">
                            <div class="fw-semibold mb-1" style="color:var(--text-muted);font-size:0.8rem;">STATUS</div>
                            <span class="badge rounded-pill px-3 py-2 fw-semibold"
                                  style="background:{{ $order->status_bg }};color:{{ $order->status_color }};">
                                {{ $order->status_label }}
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Item Pesanan --}}
                <h6 class="fw-bold mb-3" style="color:var(--text-dark);">Item Pesanan</h6>
                <div class="d-flex flex-column gap-2 mb-4">
                    @foreach($order->items as $item)
                    <div class="d-flex align-items-center gap-3 p-3 rounded-3" style="background:var(--warm-bg);">
                        @if($item->product && $item->product->imageUrl)
                        <img src="{{ $item->product->imageUrl }}" alt="{{ $item->product_name }}"
                             style="width:48px;height:48px;object-fit:cover;border-radius:8px;">
                        @endif
                        <div class="flex-grow-1">
                            <div class="fw-semibold" style="color:var(--text-dark);">{{ $item->product_name }}</div>
                            <small class="text-muted">Rp {{ number_format($item->product_price, 0, ',', '.') }} × {{ $item->quantity }}</small>
                        </div>
                        <div class="fw-bold" style="color:var(--primary);">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</div>
                    </div>
                    @endforeach
                </div>

                <div class="d-flex justify-content-between align-items-center p-3 rounded-3" style="background:linear-gradient(135deg,var(--cream),var(--warm-bg));">
                    <span class="fw-bold fs-6" style="color:var(--text-dark);">Total Pesanan</span>
                    <span class="fw-bold fs-5" style="color:var(--primary);">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-sm px-4 py-2 rounded-3"
                        style="background:var(--warm-bg);color:var(--text-body);border:1px solid var(--border-warm);"
                        data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endforeach

@endsection
