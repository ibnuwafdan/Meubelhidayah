@extends('layouts.app')

@section('title', '- Beranda')
@section('meta_description', 'Meubel Hidayah – Toko furnitur kayu pilihan di Surabaya. Belanja kursi, meja, lemari, dan set kamar tidur berkualitas tinggi dengan harga terjangkau. Kunjungi workshop kami di Kalianak, Surabaya.')
@section('meta_keywords', 'meubel Surabaya, furnitur kayu Surabaya, toko mebel Surabaya, kursi kayu, meja makan, lemari, set kamar tidur, Meubel Hidayah, Kalianak Surabaya')
@section('og_title', 'Meubel Hidayah – Furnitur Kayu Berkualitas di Surabaya')
@section('og_description', 'Belanja furnitur kayu pilihan: kursi, meja, lemari, dan set kamar tidur. Kualitas terjamin, harga terjangkau. Workshop kami di Kalianak, Surabaya.')

@section('content')
<!-- Hero Section -->
<section style="background: linear-gradient(135deg, #F5E6D3 0%, #E8D5C0 50%, #F0E2D1 100%); padding: 100px 0; position: relative; overflow: hidden;">
    <!-- Decorative circles -->
    <div style="position: absolute; top: -80px; right: -80px; width: 300px; height: 300px; background: rgba(123,90,60,0.06); border-radius: 50%;"></div>
    <div style="position: absolute; bottom: -60px; left: -60px; width: 200px; height: 200px; background: rgba(123,90,60,0.04); border-radius: 50%;"></div>
    
    <div class="container position-relative">
        <div class="row align-items-center">
            <div class="col-lg-6 animate-in">
                <span class="badge-warm mb-3 d-inline-block">🏠 Furnitur Berkualitas Tinggi</span>
                <h1 style="font-weight: 800; font-size: 3.2rem; line-height: 1.15; color: var(--text-dark); margin-bottom: 24px; letter-spacing: -1px;">
                    Lengkapi Rumah Anda<br>
                    dengan <span style="color: var(--primary); background: linear-gradient(135deg, var(--primary), var(--accent)); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Meubel Berkualitas</span>
                </h1>
                <p style="font-size: 1.15rem; color: var(--text-muted); margin-bottom: 36px; max-width: 480px; line-height: 1.8;">
                    Desain modern, bahan pilihan, harga terbaik hanya di Meubel Hidayah. Wujudkan rumah impian Anda sekarang.
                </p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="{{ route('katalog') }}" class="btn-primary-custom text-decoration-none d-inline-flex align-items-center gap-2">
                        <i class="bi bi-bag"></i> Belanja Sekarang
                    </a>
                    <a href="{{ route('katalog') }}" class="btn-outline-custom text-decoration-none d-inline-flex align-items-center gap-2" style="background-color: rgba(255,255,255,0.7);">
                        <i class="bi bi-grid"></i> Lihat Katalog
                    </a>
                </div>
                
                <!-- Trust Badges -->
                <div class="d-flex gap-4 mt-5 flex-wrap">
                    <div class="d-flex align-items-center gap-2">
                        <div style="width: 36px; height: 36px; background: linear-gradient(135deg, #4CAF50, #66BB6A); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-size: 0.85rem;">
                            <i class="bi bi-truck"></i>
                        </div>
                        <small class="fw-semibold" style="color: var(--text-body);">Gratis Ongkir</small>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <div style="width: 36px; height: 36px; background: linear-gradient(135deg, #FF9800, #FFB74D); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-size: 0.85rem;">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <small class="fw-semibold" style="color: var(--text-body);">Garansi 1 Tahun</small>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <div style="width: 36px; height: 36px; background: linear-gradient(135deg, #2196F3, #64B5F6); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-size: 0.85rem;">
                            <i class="bi bi-headset"></i>
                        </div>
                        <small class="fw-semibold" style="color: var(--text-body);">Support 24/7</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 mt-5 mt-lg-0">
                <div class="hero-slider-wrap" style="position: relative; border-radius: 20px; overflow: hidden; box-shadow: 0 20px 60px rgba(123, 90, 60, 0.22);">
                    @php
                        $fallbackImages = [
                            'https://images.unsplash.com/photo-1586023492125-27b2c045efd7',
                            'https://images.unsplash.com/photo-1555041469-a586c61ea9bc',
                            'https://images.unsplash.com/photo-1493663284031-b7e3aefcae8e',
                        ];
                        $slides = [];
                        if(isset($heroProducts) && $heroProducts->count() > 0) {
                            foreach($heroProducts as $hp) {
                                $slides[] = [
                                    'image' => $hp->imageUrl,
                                    'name'  => $hp->name,
                                    'price' => 'Rp ' . number_format($hp->price, 0, ',', '.'),
                                ];
                            }
                        } else {
                            foreach($fallbackImages as $fi) {
                                $slides[] = ['image' => $fi, 'name' => 'Produk Unggulan', 'price' => 'Rp 750.000'];
                            }
                        }
                    @endphp

                    <!-- Slide Images -->
                    <div id="heroSlider" style="position: relative; width: 100%; height: 450px;">
                        @foreach($slides as $i => $slide)
                        <div class="hero-slide" data-index="{{ $i }}"
                             style="position: absolute; inset: 0; opacity: {{ $i === 0 ? 1 : 0 }}; transition: opacity 0.8s ease; z-index: {{ $i === 0 ? 2 : 1 }};">
                            <img src="{{ $slide['image'] }}"
                                 alt="{{ $slide['name'] }}"
                                 style="width: 100%; height: 450px; object-fit: cover; display: block;">
                            <!-- Gradient overlay -->
                            <div style="position: absolute; inset: 0; background: linear-gradient(to top, rgba(0,0,0,0.45) 0%, transparent 60%);"></div>
                        </div>
                        @endforeach

                        <!-- Floating price/label tag -->
                        <div id="heroSlideLabel" style="position: absolute; bottom: 20px; left: 20px; background: rgba(255,255,255,0.95); backdrop-filter: blur(10px); padding: 14px 20px; border-radius: 12px; box-shadow: 0 8px 24px rgba(0,0,0,0.12); z-index: 10; transition: all 0.4s ease;">
                            <small class="text-muted d-block mb-1" id="heroSlideName">{{ $slides[0]['name'] }}</small>
                            <span class="fw-bold fs-5" style="color: var(--primary);" id="heroSlidePrice">{{ $slides[0]['price'] }}</span>
                        </div>

                        <!-- Dot Navigation -->
                        <div style="position: absolute; bottom: 20px; right: 20px; display: flex; gap: 8px; z-index: 10;">
                            @foreach($slides as $i => $slide)
                            <button class="hero-dot" data-dot="{{ $i }}"
                                    style="width: {{ $i === 0 ? '28px' : '10px' }}; height: 10px; border-radius: 5px; border: none; cursor: pointer;
                                           background: {{ $i === 0 ? 'white' : 'rgba(255,255,255,0.5)' }}; transition: all 0.4s ease; padding: 0;"></button>
                            @endforeach
                        </div>

                        <!-- Prev / Next arrows -->
                        <button id="heroPrev" onclick="heroSliderNav(-1)"
                                style="position: absolute; top: 50%; left: 12px; transform: translateY(-50%); z-index: 10;
                                       background: rgba(255,255,255,0.85); border: none; border-radius: 50%; width: 36px; height: 36px;
                                       display: flex; align-items: center; justify-content: center; cursor: pointer;
                                       box-shadow: 0 2px 8px rgba(0,0,0,0.15); transition: background 0.2s;">
                            <i class="bi bi-chevron-left" style="font-size: 1rem; color: #333;"></i>
                        </button>
                        <button id="heroNext" onclick="heroSliderNav(1)"
                                style="position: absolute; top: 50%; right: 12px; transform: translateY(-50%); z-index: 10;
                                       background: rgba(255,255,255,0.85); border: none; border-radius: 50%; width: 36px; height: 36px;
                                       display: flex; align-items: center; justify-content: center; cursor: pointer;
                                       box-shadow: 0 2px 8px rgba(0,0,0,0.15); transition: background 0.2s;">
                            <i class="bi bi-chevron-right" style="font-size: 1rem; color: #333;"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
(function () {
    const slidesData = @json($slides);
    const slides    = document.querySelectorAll('.hero-slide');
    const dots      = document.querySelectorAll('.hero-dot');
    const nameEl    = document.getElementById('heroSlideName');
    const priceEl   = document.getElementById('heroSlidePrice');
    let current     = 0;
    let timer       = null;

    function goTo(idx) {
        // hide old
        slides[current].style.opacity = '0';
        slides[current].style.zIndex  = '1';
        dots[current].style.width     = '10px';
        dots[current].style.background = 'rgba(255,255,255,0.5)';

        current = (idx + slides.length) % slides.length;

        // show new
        slides[current].style.opacity = '1';
        slides[current].style.zIndex  = '2';
        dots[current].style.width     = '28px';
        dots[current].style.background = 'white';

        // update label
        nameEl.textContent  = slidesData[current].name;
        priceEl.textContent = slidesData[current].price;
    }

    function startAutoPlay() {
        timer = setInterval(function () { goTo(current + 1); }, 4000);
    }

    function resetAutoPlay() {
        clearInterval(timer);
        startAutoPlay();
    }

    // dot click
    dots.forEach(function (dot) {
        dot.addEventListener('click', function () {
            goTo(parseInt(this.dataset.dot));
            resetAutoPlay();
        });
    });

    // expose nav for inline onclick
    window.heroSliderNav = function (dir) {
        goTo(current + dir);
        resetAutoPlay();
    };

    startAutoPlay();
})();
</script>

<!-- Features Section -->
<section class="py-5" style="background-color: white;">
    <div class="container py-3">
        <div class="row text-center g-4">
            <div class="col-md-4">
                <div class="p-4 rounded-4 h-100 feature-card-yellow" style="background: linear-gradient(135deg, #FFF8E1, #FFFDE7); border: 1px solid #FFE082; transition: all 0.3s;" onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 15px 30px rgba(255, 160, 0, 0.2)';" onmouseout="this.style.transform='none'; this.style.boxShadow='none';">
                    <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #FFA000, #FFB300); border-radius: 14px; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.5rem; margin: 0 auto 20px;">
                        <i class="bi bi-star-fill"></i>
                    </div>
                    <h3 class="h5 fw-bold mb-2" style="color: var(--text-dark);">Kualitas Terbaik</h3>
                    <p class="text-muted mb-0">Bahan pilihan berkualitas tinggi yang tahan lama</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 rounded-4 h-100 feature-card-green" style="background: linear-gradient(135deg, #E8F5E9, #F1F8E9); border: 1px solid #A5D6A7; transition: all 0.3s;" onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 15px 30px rgba(67, 160, 71, 0.2)';" onmouseout="this.style.transform='none'; this.style.boxShadow='none';">
                    <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #43A047, #66BB6A); border-radius: 14px; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.5rem; margin: 0 auto 20px;">
                        <i class="bi bi-vector-pen"></i>
                    </div>
                    <h3 class="h5 fw-bold mb-2" style="color: var(--text-dark);">Desain Modern</h3>
                    <p class="text-muted mb-0">Minimalis dan elegan untuk setiap ruangan</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 rounded-4 h-100 feature-card-blue" style="background: linear-gradient(135deg, #E3F2FD, #E8EAF6); border: 1px solid #90CAF9; transition: all 0.3s;" onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 15px 30px rgba(30, 136, 229, 0.2)';" onmouseout="this.style.transform='none'; this.style.boxShadow='none';">
                    <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #1E88E5, #42A5F5); border-radius: 14px; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.5rem; margin: 0 auto 20px;">
                        <i class="bi bi-tags-fill"></i>
                    </div>
                    <h3 class="h5 fw-bold mb-2" style="color: var(--text-dark);">Harga Terjangkau</h3>
                    <p class="text-muted mb-0">Harga bersaing terbaik di kelasnya</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Popular Categories -->
<section class="py-5" style="background-color: var(--warm-bg);">
    <div class="container py-3">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <span class="badge-warm mb-2 d-inline-block">✨ Pilihan Populer</span>
                <h2 class="fw-bold mb-0" style="color: var(--text-dark);">Kategori Populer</h2>
            </div>
            <a href="{{ route('katalog') }}" class="text-decoration-none d-flex align-items-center gap-1 fw-semibold" style="color: var(--primary);">Lihat Semua <i class="bi bi-arrow-right"></i></a>
        </div>
        
        <div class="row g-4">
            @php
                $categoryImages = [
                    'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85',
                    'https://images.unsplash.com/photo-1555041469-a586c61ea9bc',
                    'https://images.unsplash.com/photo-1617806118233-18e1de247200',
                    'https://images.unsplash.com/photo-1558997519-83ea9252edf8',
                ];
            @endphp
            @foreach($categories as $index => $category)
            <div class="col-6 col-md-3">
                <a href="{{ route('katalog', ['category' => $category->id]) }}" class="text-decoration-none">
                    <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden" style="cursor: pointer;">
                        <div style="position: relative; overflow: hidden;">
                            <img src="{{ $categoryImages[$index % 4] }}" class="card-img-top" alt="{{ $category->name }}" style="height: 180px; object-fit: cover; transition: transform 0.5s;" onmouseover="this.style.transform='scale(1.08)'" onmouseout="this.style.transform='scale(1)'">
                            <div style="position: absolute; bottom: 0; left: 0; right: 0; background: linear-gradient(transparent, rgba(0,0,0,0.6)); padding: 20px 16px 12px;">
                                <h5 class="mb-0 text-white fw-semibold fs-6">{{ $category->name }}</h5>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- CTA Banner -->
<section class="py-5" style="background: linear-gradient(135deg, var(--primary-dark), var(--primary), var(--primary-light));">
    <div class="container py-4 text-center">
        <h2 class="fw-bold text-white mb-3" style="font-size: 2rem;">Siap Mewujudkan Rumah Impian Anda?</h2>
        <p class="mb-4" style="color: rgba(255,255,255,0.8); font-size: 1.1rem; max-width: 500px; margin: 0 auto;">Hubungi kami sekarang untuk konsultasi gratis tentang kebutuhan furnitur rumah Anda.</p>
        <div class="d-flex gap-3 justify-content-center flex-wrap">
            <a href="https://wa.me/{{ \App\Models\Setting::get('whatsapp', '6287855160288') }}" target="_blank" class="btn btn-success px-4 py-2 rounded-3 d-inline-flex align-items-center gap-2 fw-semibold text-decoration-none" style="font-size: 1rem;">
                <i class="bi bi-whatsapp"></i> Chat WhatsApp
            </a>
            <a href="{{ route('katalog') }}" class="btn px-4 py-2 rounded-3 d-inline-flex align-items-center gap-2 fw-semibold text-decoration-none" style="background: rgba(255,255,255,0.15); color: white; border: 1px solid rgba(255,255,255,0.3); font-size: 1rem;">
                <i class="bi bi-grid"></i> Lihat Katalog
            </a>
        </div>
    </div>
</section>
@endsection
