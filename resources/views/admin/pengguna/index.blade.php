@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1" style="color: var(--text-dark);">Manajemen Pengguna</h2>
        <p class="text-muted mb-0">Kelola daftar pelanggan yang terdaftar</p>
    </div>
</div>

<div class="card border-0 rounded-4" style="background: white; box-shadow: 0 10px 40px rgba(123, 90, 60, 0.08);">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="--bs-table-bg: transparent;">
                <thead style="background: var(--warm-bg);">
                    <tr>
                        <th class="ps-4 py-3 text-muted fw-semibold border-0" style="border-top-left-radius: 16px;">Nama Lengkap</th>
                        <th class="py-3 text-muted fw-semibold border-0">Email</th>
                        <th class="py-3 text-muted fw-semibold border-0">Peran</th>
                        <th class="py-3 text-muted fw-semibold border-0">Tanggal Daftar</th>
                        <th class="pe-4 py-3 text-muted fw-semibold border-0 text-end" style="border-top-right-radius: 16px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr>
                        <td class="ps-4 py-3 fw-bold" style="border-color: var(--border-warm); color: var(--text-dark);">
                            <div class="d-flex align-items-center gap-3">
                                <div style="width: 40px; height: 40px; background: linear-gradient(135deg, var(--gold), var(--accent)); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; box-shadow: 0 4px 10px rgba(212, 167, 106, 0.3);">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                {{ $user->name }}
                            </div>
                        </td>
                        <td class="py-3" style="border-color: var(--border-warm); color: var(--text-body);">{{ $user->email }}</td>
                        <td class="py-3" style="border-color: var(--border-warm);">
                            @if($user->isAdmin())
                                <span class="badge" style="background: #FFF0F0; color: #E53935; padding: 6px 12px; border-radius: 8px;">
                                    <i class="bi bi-shield-lock-fill me-1"></i> Admin
                                </span>
                            @else
                                <span class="badge" style="background: var(--cream); color: var(--primary); padding: 6px 12px; border-radius: 8px;">Pelanggan</span>
                            @endif
                        </td>
                        <td class="py-3" style="border-color: var(--border-warm); color: var(--text-muted);">
                            {{ \Carbon\Carbon::parse($user->created_at)->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') }} WIB
                        </td>
                        <td class="pe-4 py-3 text-end" style="border-color: var(--border-warm);">
                            @if(!$user->isAdmin())
                            <form action="{{ route('admin.pengguna.destroy', $user->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm d-flex align-items-center justify-content-center ms-auto" style="width: 36px; height: 36px; background: #FFF0F0; color: #E53935; border: none; border-radius: 8px;" title="Hapus User" onclick="return confirm('Yakin ingin menghapus pengguna ini?')" onmouseover="this.style.background='#E53935'; this.style.color='white';" onmouseout="this.style.background='#FFF0F0'; this.style.color='#E53935';">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                            @else
                            <span class="text-muted small"><i class="bi bi-lock-fill me-1"></i> Dilindungi</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <div class="mb-3 mx-auto" style="width: 64px; height: 64px; background: var(--cream); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-people fs-2" style="color: var(--primary);"></i>
                            </div>
                            <h6 class="fw-semibold">Belum ada pengguna terdaftar</h6>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
