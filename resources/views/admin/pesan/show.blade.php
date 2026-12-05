@extends('layouts.admin')

@section('content')
<div class="mb-4 d-flex align-items-center gap-3">
    <a href="{{ route('admin.pesan.index') }}" class="btn btn-light rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h2 class="fw-bold mb-1" style="color: var(--text-dark);">Detail Pesan</h2>
        <p class="text-muted mb-0">Dari: {{ $message->name }}</p>
    </div>
</div>

<div class="card border-0 rounded-4" style="background: white; box-shadow: 0 10px 40px rgba(123, 90, 60, 0.08);">
    <div class="card-body p-4 p-md-5">
        <div class="row g-4 mb-4 pb-4" style="border-bottom: 1px solid var(--border-warm);">
            <div class="col-md-6">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div style="width: 48px; height: 48px; background: linear-gradient(135deg, var(--gold), var(--accent)); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 1.2rem; box-shadow: 0 4px 10px rgba(212, 167, 106, 0.3);">
                        {{ strtoupper(substr($message->name, 0, 1)) }}
                    </div>
                    <div>
                        <h5 class="fw-bold mb-0" style="color: var(--text-dark);">{{ $message->name }}</h5>
                        <small class="text-muted">{{ $message->email }}</small>
                    </div>
                </div>
            </div>
            <div class="col-md-6 text-md-end">
                <div class="d-flex flex-column align-items-md-end gap-1">
                    <span class="badge" style="background: #E8F5E9; color: #2E7D32; padding: 5px 12px; border-radius: 6px;">
                        <i class="bi bi-check2 me-1"></i> Sudah Dibaca
                    </span>
                    <small class="text-muted"><i class="bi bi-clock me-1"></i> {{ \Carbon\Carbon::parse($message->created_at)->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') }} WIB</small>
                </div>
            </div>
        </div>
        
        {{-- WhatsApp Pelanggan (besar dan mencolok) --}}
        @if($message->whatsapp)
        <div class="p-4 rounded-3 mb-4 d-flex align-items-center gap-3" style="background: #E8F5E9; border: 1px solid #A5D6A7;">
            <div style="width: 48px; height: 48px; background: #25D366; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.3rem; flex-shrink: 0;">
                <i class="bi bi-whatsapp"></i>
            </div>
            <div class="flex-grow-1">
                <p class="fw-semibold mb-0 small text-muted">No. WhatsApp Pelanggan</p>
                <h5 class="fw-bold mb-0" style="color: #1B5E20;">{{ $message->whatsapp }}</h5>
            </div>
            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $message->whatsapp) }}?text={{ urlencode('Halo ' . $message->name . ', terima kasih sudah menghubungi Meubel Hidayah. Kami menerima pesan Anda dan ingin membantu lebih lanjut.') }}" 
               target="_blank" 
               class="btn btn-sm fw-semibold d-flex align-items-center gap-2 px-4 py-2" 
               style="background: #25D366; color: white; border: none; border-radius: 10px; white-space: nowrap;">
                <i class="bi bi-whatsapp"></i> Balas Sekarang
            </a>
        </div>
        @endif
        
        <div>
            <label class="form-label small fw-semibold text-muted text-uppercase" style="letter-spacing: 0.5px;">Isi Pesan</label>
            <div class="p-4 rounded-3" style="background: var(--warm-bg); border: 1px solid var(--border-warm); line-height: 1.8; color: var(--text-body);">
                {!! nl2br(e($message->message)) !!}
            </div>
        </div>
        
        <div class="d-flex gap-3 mt-5">
            <a href="mailto:{{ $message->email }}?subject=Balasan dari Meubel Hidayah" class="btn btn-primary-custom d-flex align-items-center gap-2 px-4 py-2">
                <i class="bi bi-reply-fill"></i> Balas via Email
            </a>
            <form action="{{ route('admin.pesan.destroy', $message->id) }}" method="POST" class="ms-auto">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn d-flex align-items-center gap-2 px-4 py-2" style="background: #FFF0F0; color: #E53935; border: none; border-radius: 10px;" onclick="return confirm('Yakin ingin menghapus pesan ini?')">
                    <i class="bi bi-trash"></i> Hapus Pesan
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
