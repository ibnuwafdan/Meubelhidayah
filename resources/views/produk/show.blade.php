@extends('layouts.app')

@section('title', '- ' . $product->name)
@section('meta_description', Str::limit(strip_tags($product->description), 155))
@section('meta_keywords', $product->name . ', furnitur kayu, meubel Surabaya, ' . ($product->category->name ?? '') . ', Meubel Hidayah')
@section('og_type', 'product')
@section('og_title', $product->name . ' – Meubel Hidayah Surabaya')
@section('og_description', Str::limit(strip_tags($product->description), 200))
@section('og_image', $product->imageUrl ?? asset('images/og-default.jpg'))
@section('og_url', url()->current())

@section('structured_data')
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@@type": "Product",
    "name": "{{ $product->name }}",
    "description": "{{ Str::limit(strip_tags($product->description), 300) }}",
    "image": "{{ $product->imageUrl ?? asset('images/og-default.jpg') }}",
    "url": "{{ url()->current() }}",
    "brand": {
        "@@type": "Brand",
        "name": "Meubel Hidayah"
    },
    "offers": {
        "@@type": "Offer",
        "priceCurrency": "IDR",
        "price": "{{ $product->price }}",
        "availability": "{{ $product->stock > 0 ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock' }}",
        "seller": {
            "@@type": "Organization",
            "name": "Meubel Hidayah"
        }
    },
    "category": "{{ $product->category->name ?? 'Furnitur' }}"
}
</script>
@endsection


@section('content')
<section class="py-5" style="background: linear-gradient(135deg, var(--warm-bg) 0%, var(--cream) 100%); min-height: 80vh;">
    <div class="container py-4">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none fw-semibold" style="color: var(--primary);">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ route('katalog') }}" class="text-decoration-none fw-semibold" style="color: var(--primary);">Katalog</a></li>
                <li class="breadcrumb-item active text-muted" aria-current="page">{{ $product->name }}</li>
            </ol>
        </nav>

        <div class="row g-5">
            <!-- Product Image -->
            <div class="col-lg-6">
                <div class="card border-0 rounded-4 overflow-hidden" style="box-shadow: 0 10px 40px rgba(123, 90, 60, 0.08);">
                    <img src="{{ $product->imageUrl }}" alt="{{ $product->name }}" class="img-fluid w-100" style="object-fit: cover; aspect-ratio: 4/3;">
                </div>
            </div>

            <!-- Product Details -->
            <div class="col-lg-6">
                <div class="d-flex flex-column h-100 justify-content-center">
                    <span class="badge-warm mb-3 d-inline-block align-self-start">{{ $product->category->name }}</span>
                    
                    <h1 class="fw-bold mb-3" style="font-size: 2.5rem; color: var(--text-dark); line-height: 1.2;">
                        {{ $product->name }}
                    </h1>
                    
                    <h3 class="fw-bold mb-4" style="color: var(--primary);">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </h3>
                    
                    <p class="text-muted mb-4" style="font-size: 1.1rem; line-height: 1.8;">
                        {{ $product->description }}
                    </p>
                    
                    <div class="d-flex align-items-center gap-3 mb-5">
                        <span class="text-muted"><i class="bi bi-box-seam me-2"></i> Stok:</span>
                        <span class="badge {{ $product->stock > 0 ? 'bg-success' : 'bg-danger' }} rounded-pill px-3 py-2">
                            {{ $product->stock > 0 ? $product->stock . ' Tersedia' : 'Habis' }}
                        </span>
                    </div>

                    <hr style="border-color: var(--border-warm); opacity: 0.5;" class="mb-4">

                    <!-- Action Buttons -->
                    <div class="d-flex flex-column flex-sm-row gap-3">
                        <!-- Add to Cart Form -->
                        @auth
                        @if($product->stock > 0)
                        <form action="{{ route('cart.add') }}" method="POST" class="flex-grow-1">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <button type="submit" class="btn btn-primary-custom w-100 py-3">
                                <i class="bi bi-cart-plus me-2"></i> Tambah ke Keranjang
                            </button>
                        </form>
                        @else
                        <button class="btn flex-grow-1 py-3" style="background: #f5f5f5; color: #999; border: none; border-radius: 10px;" disabled>
                            <i class="bi bi-x-circle me-2"></i> Stok Habis
                        </button>
                        @endif
                        @else
                        {{-- Tamu belum login --}}
                        <a href="{{ route('login') }}" class="btn btn-primary-custom flex-grow-1 py-3 d-flex justify-content-center align-items-center gap-2">
                            <i class="bi bi-person-check"></i> Login untuk Beli
                        </a>
                        @endauth

                        <!-- Tanya via WA Button -->
                        @php
                            $waMessage = "Halo, saya tertarik dengan produk *{$product->name}*. Apakah bisa dibantu informasi lebih lanjut?";
                            $waUrl = "https://api.whatsapp.com/send/?phone={$whatsapp}&text=" . urlencode($waMessage);
                        @endphp
                        <a href="{{ $waUrl }}" target="_blank" class="btn py-3 px-4 fw-semibold d-flex justify-content-center align-items-center gap-2 flex-grow-1 flex-sm-grow-0" style="background-color: #25D366; color: white; border-radius: 12px; transition: all 0.3s;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 5px 15px rgba(37, 211, 102, 0.3)';" onmouseout="this.style.transform='none'; this.style.boxShadow='none';">
                            <i class="bi bi-whatsapp"></i> Tanya via WA
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
