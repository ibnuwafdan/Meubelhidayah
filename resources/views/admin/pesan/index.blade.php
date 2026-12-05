@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1" style="color: var(--text-dark);">Pesan Masuk</h2>
        <p class="text-muted mb-0">Pesan dari pelanggan melalui formulir kontak</p>
    </div>
    <div class="badge px-3 py-2" style="background: white; border: 1px solid var(--border-warm); color: var(--text-dark); font-weight: 500;">
        <i class="bi bi-envelope me-2" style="color: var(--primary);"></i> {{ $messages->where('is_read', false)->count() }} belum dibaca
    </div>
</div>

<div class="card border-0 rounded-4" style="background: white; box-shadow: 0 10px 40px rgba(123, 90, 60, 0.08);">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="--bs-table-bg: transparent;">
                <thead style="background: var(--warm-bg);">
                    <tr>
                        <th class="ps-4 py-3 text-muted fw-semibold border-0" style="border-top-left-radius: 16px;">Status</th>
                        <th class="py-3 text-muted fw-semibold border-0">Pengirim</th>
                        <th class="py-3 text-muted fw-semibold border-0">No. WhatsApp</th>
                        <th class="py-3 text-muted fw-semibold border-0">Tanggal</th>
                        <th class="pe-4 py-3 text-muted fw-semibold border-0 text-end" style="border-top-right-radius: 16px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($messages as $msg)
                    <tr style="{{ !$msg->is_read ? 'background: rgba(212, 167, 106, 0.05);' : '' }}">
                        <td class="ps-4 py-3" style="border-color: var(--border-warm);">
                            @if(!$msg->is_read)
                                <span class="badge" style="background: linear-gradient(135deg, var(--primary), var(--accent)); color: white; padding: 5px 10px; border-radius: 6px;">Baru</span>
                            @else
                                <span class="badge" style="background: var(--warm-bg-dark); color: var(--text-muted); padding: 5px 10px; border-radius: 6px;">Dibaca</span>
                            @endif
                        </td>
                        <td class="py-3" style="border-color: var(--border-warm);">
                            <div>
                                <span class="fw-bold d-block" style="color: var(--text-dark);">{{ $msg->name }}</span>
                                <small class="text-muted">{{ $msg->email }}</small>
                            </div>
                        </td>
                        <td class="py-3" style="border-color: var(--border-warm);">
                            @if($msg->whatsapp)
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $msg->whatsapp) }}" target="_blank" class="text-decoration-none d-inline-flex align-items-center gap-1 fw-semibold" style="color: #25D366;">
                                <i class="bi bi-whatsapp"></i> {{ $msg->whatsapp }}
                            </a>
                            @else
                            <span class="text-muted small">-</span>
                            @endif
                        </td>
                        <td class="py-3" style="border-color: var(--border-warm); color: var(--text-muted);">
                            {{ \Carbon\Carbon::parse($msg->created_at)->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') }} WIB
                        </td>
                        <td class="pe-4 py-3 text-end" style="border-color: var(--border-warm);">
                            <div class="d-flex gap-2 justify-content-end">
                                <a href="{{ route('admin.pesan.show', $msg->id) }}" class="btn btn-sm d-flex align-items-center justify-content-center" style="width: 36px; height: 36px; background: var(--cream); color: var(--primary); border: none; border-radius: 8px;" title="Baca Pesan" onmouseover="this.style.background='var(--primary)'; this.style.color='white';" onmouseout="this.style.background='var(--cream)'; this.style.color='var(--primary)';">
                                    <i class="bi bi-eye"></i>
                                </a>
                                @if($msg->whatsapp)
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $msg->whatsapp) }}" target="_blank" class="btn btn-sm d-flex align-items-center justify-content-center" style="width: 36px; height: 36px; background: #E8F5E9; color: #25D366; border: none; border-radius: 8px;" title="Balas WhatsApp" onmouseover="this.style.background='#25D366'; this.style.color='white';" onmouseout="this.style.background='#E8F5E9'; this.style.color='#25D366';">
                                    <i class="bi bi-whatsapp"></i>
                                </a>
                                @endif
                                <form action="{{ route('admin.pesan.destroy', $msg->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm d-flex align-items-center justify-content-center" style="width: 36px; height: 36px; background: #FFF0F0; color: #E53935; border: none; border-radius: 8px;" title="Hapus" onclick="return confirm('Yakin ingin menghapus pesan ini?')" onmouseover="this.style.background='#E53935'; this.style.color='white';" onmouseout="this.style.background='#FFF0F0'; this.style.color='#E53935';">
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
                                <i class="bi bi-envelope-open fs-2" style="color: var(--primary);"></i>
                            </div>
                            <h6 class="fw-semibold">Belum ada pesan masuk</h6>
                            <p class="small mb-0">Pesan dari pelanggan akan muncul di sini.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
