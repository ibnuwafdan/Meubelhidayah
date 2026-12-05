@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1" style="color: var(--text-dark);">Manajemen Kategori</h2>
        <p class="text-muted mb-0">Kelola daftar kategori produk</p>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card border-0 rounded-4 h-100" style="background: white; box-shadow: 0 10px 40px rgba(123, 90, 60, 0.08);">
            <div class="card-body p-4 p-lg-5">
                <div class="mb-4 d-flex align-items-center gap-3">
                    <div style="width: 48px; height: 48px; background: linear-gradient(135deg, var(--gold), var(--accent)); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white; box-shadow: 0 4px 15px rgba(212, 167, 106, 0.3);">
                        <i class="bi bi-tags fs-4"></i>
                    </div>
                    <h5 class="fw-bold mb-0" style="color: var(--text-dark);">Tambah Kategori Baru</h5>
                </div>
                
                @if($errors->any())
                    <div class="alert alert-danger border-0 rounded-3 p-3 mb-4" style="background: #FFF0F0; color: #E53935;">
                        <ul class="mb-0 ps-3">
                            @foreach($errors->all() as $error)
                                <li class="small fw-medium">{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.kategori.store') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="form-label small fw-semibold text-muted">Nama Kategori</label>
                        <input type="text" name="name" class="form-control py-2 px-3 bg-light border-0" placeholder="Contoh: Kamar Tidur" required style="border-radius: 10px;">
                    </div>
                    <button type="submit" class="btn btn-primary-custom w-100 py-3 d-flex align-items-center justify-content-center gap-2" style="border-radius: 10px; font-weight: 600;">
                        <i class="bi bi-plus-lg"></i> Tambah Kategori
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card border-0 rounded-4" style="background: white; box-shadow: 0 10px 40px rgba(123, 90, 60, 0.08);">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="--bs-table-bg: transparent;">
                        <thead style="background: var(--warm-bg);">
                            <tr>
                                <th class="ps-4 py-3 text-muted fw-semibold border-0" style="border-top-left-radius: 16px;">Nama Kategori</th>
                                <th class="py-3 text-muted fw-semibold border-0">Jumlah Produk</th>
                                <th class="pe-4 py-3 text-muted fw-semibold border-0 text-end" style="border-top-right-radius: 16px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($categories as $category)
                            <tr>
                                <td class="ps-4 py-3 fw-bold" style="border-color: var(--border-warm); color: var(--text-dark);">
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="bi bi-tag-fill" style="color: var(--gold); font-size: 0.9rem;"></i> {{ $category->name }}
                                    </div>
                                </td>
                                <td class="py-3" style="border-color: var(--border-warm);">
                                    <span class="badge" style="background: var(--cream); color: var(--primary); padding: 6px 12px; border-radius: 8px;">{{ $category->products_count }} Produk</span>
                                </td>
                                <td class="pe-4 py-3 text-end" style="border-color: var(--border-warm);">
                                    <form action="{{ route('admin.kategori.destroy', $category->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm d-flex align-items-center justify-content-center ms-auto" style="width: 36px; height: 36px; background: #FFF0F0; color: #E53935; border: none; border-radius: 8px;" title="Hapus" onclick="return confirm('Yakin ingin menghapus kategori ini?')" onmouseover="this.style.background='#E53935'; this.style.color='white';" onmouseout="this.style.background='#FFF0F0'; this.style.color='#E53935';">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center py-5 text-muted">
                                    <div class="mb-3 mx-auto" style="width: 64px; height: 64px; background: var(--cream); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                        <i class="bi bi-tags fs-2" style="color: var(--primary);"></i>
                                    </div>
                                    <h6 class="fw-semibold">Belum ada kategori terdaftar</h6>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
