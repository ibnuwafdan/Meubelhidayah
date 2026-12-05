@extends('layouts.app')

@section('title', '- Katalog Produk')
@section('meta_description', 'Katalog lengkap furnitur kayu Meubel Hidayah Surabaya. Temukan kursi, meja makan, lemari pakaian, set kamar tidur, dan dekorasi rumah berkualitas dengan harga terbaik.')
@section('meta_keywords', 'katalog meubel Surabaya, katalog furnitur, kursi kayu, meja makan, lemari pakaian, set kamar tidur Surabaya, furnitur murah, Meubel Hidayah')
@section('og_title', 'Katalog Furnitur Kayu – Meubel Hidayah Surabaya')
@section('og_description', 'Jelajahi ratusan pilihan furnitur kayu berkualitas: kursi, meja, lemari, hingga set kamar tidur lengkap. Harga terjangkau, langsung dari workshop Surabaya.')

@section('content')
<div class="container py-4">
    <div class="row g-4">
        <div class="col-lg-3">
            <div class="card border-0 shadow-sm mb-4 rounded-4" style="background: linear-gradient(180deg, #FFFFFF, var(--warm-bg));">
                <div class="card-body p-4">
                    <h5 class="card-title fw-bold mb-4 fs-5" style="color: var(--primary-dark);">Kategori</h5>
                    <ul class="list-unstyled mb-0 d-flex flex-column gap-2">
                        <li>
                            <a href="{{ route('katalog', array_filter(['search' => request('search'), 'sort' => request('sort')])) }}" class="text-decoration-none d-flex align-items-center gap-2 px-3 py-2 rounded-3 {{ !request('category') ? 'fw-bold' : '' }}" style="{{ !request('category') ? 'background: linear-gradient(135deg, var(--primary), var(--primary-light)); color: white;' : 'color: var(--text-body);' }}">
                                <i class="bi bi-grid-fill"></i> Semua Produk
                            </a>
                        </li>
                        @foreach($categories as $category)
                        <li>
                            <a href="{{ route('katalog', array_filter(['category' => $category->id, 'search' => request('search'), 'sort' => request('sort')])) }}" class="text-decoration-none d-flex align-items-center gap-2 px-3 py-2 rounded-3 {{ request('category') == $category->id ? 'fw-bold' : '' }}" style="{{ request('category') == $category->id ? 'background: linear-gradient(135deg, var(--primary), var(--primary-light)); color: white;' : 'color: var(--text-body); transition: all 0.2s;' }}">
                                <i class="bi bi-tag-fill" style="font-size: 0.85rem;"></i> {{ $category->name }}
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-lg-9">
            <form action="{{ route('katalog') }}" method="GET" class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
                @if(request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif
                <div class="position-relative flex-grow-1" style="max-width: 400px;">
                    <i class="bi bi-search position-absolute top-50 translate-middle-y ms-3" style="color: var(--primary);"></i>
                    <input type="text" name="search" class="form-control ps-5 rounded-pill border-0 shadow-sm py-2" placeholder="Cari produk impian Anda..." value="{{ request('search') }}" style="background: white;">
                </div>
                <div>
                    <select name="sort" class="form-select rounded-pill border-0 shadow-sm py-2 px-4" style="background-color: white; color: var(--text-dark); font-weight: 500;" onchange="this.form.submit()">
                        <option value="terbaru" {{ request('sort') == 'terbaru' || !request('sort') ? 'selected' : '' }}>Urutkan: Terbaru</option>
                        <option value="harga-rendah" {{ request('sort') == 'harga-rendah' ? 'selected' : '' }}>Harga: Rendah ke Tinggi</option>
                        <option value="harga-tinggi" {{ request('sort') == 'harga-tinggi' ? 'selected' : '' }}>Harga: Tinggi ke Rendah</option>
                    </select>
                </div>
            </form>

            @if(request('search'))
                <div class="mb-3 d-flex align-items-center gap-2">
                    <span class="text-muted">Hasil pencarian untuk:</span>
                    <span class="badge" style="background: var(--cream); color: var(--primary); padding: 6px 12px; border-radius: 8px; font-weight: 600;">
                        "{{ request('search') }}"
                    </span>
                    <a href="{{ route('katalog', array_filter(['category' => request('category'), 'sort' => request('sort')])) }}" class="text-decoration-none small fw-semibold" style="color: #E53935;">
                        <i class="bi bi-x-circle"></i> Hapus
                    </a>
                </div>
            @endif

            <div class="row g-4">
                @forelse($products as $product)
                <div class="col-md-4">
                    <div class="card h-100 border-0 rounded-4 overflow-hidden" style="background: white; box-shadow: 0 4px 20px rgba(123, 90, 60, 0.08); transition: all 0.35s ease;" onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='0 12px 30px rgba(123, 90, 60, 0.15)';" onmouseout="this.style.transform='none'; this.style.boxShadow='0 4px 20px rgba(123, 90, 60, 0.08)';">
                        <div style="position: relative;">
                            <a href="{{ route('produk.show', $product->id) }}">
                                <img src="{{ $product->imageUrl }}" class="card-img-top" alt="{{ $product->name }}" style="height: 220px; object-fit: cover;">
                            </a>
                            @if($product->stock <= 0)
                                <div class="position-absolute top-0 end-0 m-3">
                                    <span class="badge" style="background: rgba(229, 57, 53, 0.9); color: white; font-weight: 600; padding: 6px 12px; border-radius: 8px;">Habis</span>
                                </div>
                            @elseif($product->created_at->diffInDays(now()) <= 7)
                                <div class="position-absolute top-0 end-0 m-3">
                                    <span class="badge" style="background: rgba(255,255,255,0.9); color: var(--primary); backdrop-filter: blur(4px); font-weight: 600; padding: 6px 12px; border-radius: 8px;">Baru</span>
                                </div>
                            @endif
                        </div>
                        <div class="card-body d-flex flex-column p-4">
                            <span class="badge mb-2 align-self-start" style="background: var(--warm-bg-dark); color: var(--text-muted);">{{ $product->category->name }}</span>
                            <a href="{{ route('produk.show', $product->id) }}" class="text-decoration-none">
                                <h6 class="card-title fw-bold mb-2 fs-5" style="color: var(--text-dark); transition: color 0.2s;" onmouseover="this.style.color='var(--primary)'" onmouseout="this.style.color='var(--text-dark)'">{{ $product->name }}</h6>
                            </a>
                            <p class="card-text fw-bold mb-4 fs-5" style="color: var(--primary);">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                            
                            <div class="mt-auto d-flex gap-2">
                                @auth
                                @if($product->stock > 0)
                                <form action="{{ route('cart.add') }}" method="POST" class="flex-grow-1">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <button type="submit" class="btn btn-primary-custom w-100 py-2 d-flex justify-content-center align-items-center gap-2" style="font-size: 0.9rem; border-radius: 8px;">
                                        <i class="bi bi-cart-plus"></i> Keranjang
                                    </button>
                                </form>
                                @else
                                <button class="btn flex-grow-1 py-2 d-flex justify-content-center align-items-center gap-2" style="font-size: 0.9rem; border-radius: 8px; background: #f5f5f5; color: #999; border: none;" disabled>
                                    <i class="bi bi-x-circle"></i> Stok Habis
                                </button>
                                @endif
                                @else
                                <a href="{{ route('login') }}" class="btn btn-primary-custom flex-grow-1 py-2 text-center text-decoration-none d-flex justify-content-center align-items-center gap-2" style="font-size: 0.9rem; border-radius: 8px;">
                                    <i class="bi bi-cart-plus"></i> Keranjang
                                </a>
                                @endauth
                                @php $waNumber = \App\Models\Setting::get('whatsapp', '6287855160288'); @endphp
                                <a href="https://wa.me/{{ $waNumber }}?text=Halo%20saya%20tertarik%20dengan%20produk%20{{ urlencode($product->name) }}" target="_blank" class="btn py-2 d-flex align-items-center justify-content-center" style="width: 44px; border-radius: 8px; background: #25D366; color: white; border: none;" onmouseover="this.style.background='#128C7E'" onmouseout="this.style.background='#25D366'">
                                    <i class="bi bi-whatsapp"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center py-5">
                    <div class="mb-3 mx-auto" style="width: 80px; height: 80px; background: var(--cream); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-box-seam display-5" style="color: var(--accent);"></i>
                    </div>
                    <h5 class="fw-bold" style="color: var(--text-dark);">Tidak ada produk ditemukan</h5>
                    <p class="text-muted">
                        @if(request('search'))
                            Coba gunakan kata kunci lain untuk menemukan produk yang Anda cari.
                        @else
                            Produk yang Anda cari tidak ditemukan dalam kategori ini.
                        @endif
                    </p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
