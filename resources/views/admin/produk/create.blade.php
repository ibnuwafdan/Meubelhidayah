@extends('layouts.admin')

@section('content')
<div class="mb-4 d-flex align-items-center gap-3">
    <a href="{{ route('admin.produk.index') }}" class="btn btn-light rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h2 class="fw-bold mb-1" style="color: var(--text-dark);">Tambah Produk</h2>
        <p class="text-muted mb-0">Masukkan detail produk baru</p>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4 p-md-5">
        @if($errors->any())
            <div class="alert alert-danger border-0 rounded-3 p-3 mb-4" style="background: #FFF0F0; color: #E53935;">
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $error)
                        <li class="small fw-medium">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.produk.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="row g-4">
                <div class="col-md-12">
                    <label class="form-label fw-semibold text-dark">Nama Produk</label>
                    <input type="text" name="name" class="form-control py-2 px-3 bg-light border-0" placeholder="Contoh: Sofa Minimalis 3 Dudukan" required value="{{ old('name') }}" style="border-radius: 10px;">
                </div>
                
                <div class="col-md-12">
                    <label class="form-label fw-semibold text-dark">Kategori</label>
                    <select name="category_id" class="form-select py-2 px-3 bg-light border-0" required style="border-radius: 10px;">
                        <option value="">Pilih Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div class="col-md-6">
                    <label class="form-label fw-semibold text-dark">Harga (Rp)</label>
                    <input type="number" name="price" class="form-control py-2 px-3 bg-light border-0" placeholder="Contoh: 1500000" required value="{{ old('price') }}" style="border-radius: 10px;">
                </div>
                
                <div class="col-md-6">
                    <label class="form-label fw-semibold text-dark">Stok</label>
                    <input type="number" name="stock" class="form-control py-2 px-3 bg-light border-0" placeholder="Contoh: 10" required value="{{ old('stock') }}" style="border-radius: 10px;">
                </div>
                
                <div class="col-md-12">
                    <label class="form-label fw-semibold text-dark">Deskripsi</label>
                    <textarea name="description" class="form-control py-2 px-3 bg-light border-0" rows="4" placeholder="Tuliskan deskripsi lengkap produk..." required style="border-radius: 10px; resize: none;">{{ old('description') }}</textarea>
                </div>
                
                <div class="col-md-12">
                    <label class="form-label fw-semibold text-dark">Gambar Produk</label>
                    <div class="p-4 rounded-3 text-center" style="background: var(--warm-bg); border: 2px dashed var(--border-warm); cursor: pointer; transition: all 0.3s;" onclick="document.getElementById('image_file').click()" onmouseover="this.style.borderColor='var(--accent)'" onmouseout="this.style.borderColor='var(--border-warm)'">
                        <i class="bi bi-cloud-arrow-up display-6 d-block mb-2" style="color: var(--primary);"></i>
                        <p class="fw-semibold mb-1" style="color: var(--text-dark);">Klik untuk upload gambar</p>
                        <small class="text-muted">Format: JPG, PNG, WebP (Maks. 2MB)</small>
                        <input type="file" name="image_file" id="image_file" class="d-none" accept="image/jpeg,image/png,image/webp" onchange="previewImage(this)">
                    </div>
                    <div id="image_preview" class="mt-3 d-none">
                        <img id="preview_img" src="" class="rounded-3" style="max-height: 200px; object-fit: cover; border: 2px solid var(--border-warm);">
                    </div>
                </div>
                
                <div class="col-md-12">
                    <label class="form-label fw-semibold text-muted small">Atau masukkan URL Gambar (opsional)</label>
                    <input type="url" name="imageUrl" class="form-control py-2 px-3 bg-light border-0" placeholder="Contoh: https://images.unsplash.com/..." value="{{ old('imageUrl') }}" style="border-radius: 10px;">
                    <div class="form-text small">Jika file gambar diupload, URL ini akan diabaikan.</div>
                </div>
            </div>

            <div class="d-flex justify-content-end mt-5">
                <button type="submit" class="btn btn-primary-custom d-flex align-items-center gap-2 px-4 py-2" style="border-radius: 10px;">
                    <i class="bi bi-save"></i> Simpan Produk
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('preview_img').src = e.target.result;
            document.getElementById('image_preview').classList.remove('d-none');
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
@endsection
