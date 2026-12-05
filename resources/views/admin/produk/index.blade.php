@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1" style="color: var(--text-dark);">Manajemen Produk</h2>
        <p class="text-muted mb-0">Kelola katalog produk Meubel Hidayah</p>
    </div>
    <a href="{{ route('admin.produk.create') }}" class="btn btn-primary-custom d-flex align-items-center gap-2 py-2 px-4" style="border-radius: 12px; font-weight: 500; box-shadow: 0 4px 15px rgba(123, 90, 60, 0.2);">
        <i class="bi bi-plus-lg"></i> Tambah Produk
    </a>
</div>

<div class="card border-0 rounded-4" style="background: white; box-shadow: 0 10px 40px rgba(123, 90, 60, 0.08);">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="--bs-table-bg: transparent;">
                <thead style="background: var(--warm-bg);">
                    <tr>
                        <th class="ps-4 py-3 text-muted fw-semibold border-0" style="border-top-left-radius: 16px;">Produk</th>
                        <th class="py-3 text-muted fw-semibold border-0">Kategori</th>
                        <th class="py-3 text-muted fw-semibold border-0">Harga</th>
                        <th class="py-3 text-muted fw-semibold border-0">Stok</th>
                        <th class="pe-4 py-3 text-muted fw-semibold border-0 text-end" style="border-top-right-radius: 16px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                    <tr>
                        <td class="ps-4 py-3" style="border-color: var(--border-warm);">
                            <div class="d-flex align-items-center gap-3">
                                <div style="padding: 4px; border: 1px solid var(--border-warm); border-radius: 12px; background: white;">
                                    <img src="{{ $product->imageUrl }}" alt="{{ $product->name }}" class="rounded-3 object-fit-cover" width="50" height="50">
                                </div>
                                <span class="fw-bold" style="color: var(--text-dark);">{{ $product->name }}</span>
                            </div>
                        </td>
                        <td class="py-3" style="border-color: var(--border-warm);">
                            <span class="badge" style="background: var(--warm-bg-dark); color: var(--text-muted); padding: 6px 12px; border-radius: 8px;">{{ $product->category->name }}</span>
                        </td>
                        <td class="py-3 fw-medium" style="border-color: var(--border-warm); color: var(--primary);">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td class="py-3" style="border-color: var(--border-warm); color: var(--text-body);">{{ $product->stock }}</td>
                        <td class="pe-4 py-3 text-end" style="border-color: var(--border-warm);">
                            <div class="d-flex gap-2 justify-content-end">
                                <a href="{{ route('admin.produk.edit', $product->id) }}" class="btn btn-sm d-flex align-items-center justify-content-center" style="width: 36px; height: 36px; background: var(--cream); color: var(--primary); border: none; border-radius: 8px;" title="Edit" onmouseover="this.style.background='var(--primary)'; this.style.color='white';" onmouseout="this.style.background='var(--cream)'; this.style.color='var(--primary)';">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.produk.destroy', $product->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm d-flex align-items-center justify-content-center" style="width: 36px; height: 36px; background: #FFF0F0; color: #E53935; border: none; border-radius: 8px;" title="Hapus" onclick="return confirm('Yakin ingin menghapus produk ini?')" onmouseover="this.style.background='#E53935'; this.style.color='white';" onmouseout="this.style.background='#FFF0F0'; this.style.color='#E53935';">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <div class="mb-3 mx-auto" style="width: 64px; height: 64px; background: var(--cream); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-box-seam fs-2" style="color: var(--primary);"></i>
                            </div>
                            <h6 class="fw-semibold">Belum ada produk</h6>
                            <p class="small mb-0">Silakan tambah produk baru untuk ditampilkan di katalog.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
