@extends('layouts.crm')

@section('title', 'Kritik & Saran - CRM Owner')

@section('styles')
<style>
    .masukan-item {
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid rgba(212, 160, 71, 0.16);
        scroll-margin-top: 1rem;
    }

    .masukan-item:last-child {
        border-bottom: 0;
    }

    .masukan-isi {
        white-space: pre-line;
        overflow-wrap: anywhere;
    }
</style>
@endsection

@section('content')
<div class="container-fluid p-0">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold mb-1" style="font-family: 'Playfair Display', serif;">Kritik &amp; Saran Pelanggan</h2>
            <p class="text-muted-coffee">Baca masukan dari member dan balas langsung. Balasan tampil di akun member tersebut.</p>
        </div>
    </div>

    <div class="card-coffee">
        <div class="card-coffee-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h5 class="m-0 fw-bold"><i class="fa-solid fa-comment-dots me-2 text-warning"></i>Daftar Masukan ({{ $daftar->total() }})</h5>
            <span class="badge badge-soft-gold px-3 py-2">{{ $belumDibalas }} belum dibalas</span>
        </div>

        <div>
            @forelse($daftar as $k)
                @php($errorBalasan = $errors->getBag('balas'.$k->id))
                <article class="masukan-item" id="masukan-{{ $k->id }}">
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                        <div>
                            <span class="fw-bold text-light">{{ $k->namaPengirim() }}</span>
                            @if($k->kodePengirim())
                                <span class="text-warning fw-semibold ms-2" style="font-size: 0.85rem;">{{ $k->kodePengirim() }}</span>
                            @endif
                            <div class="text-muted-coffee" style="font-size: 0.8rem;">{{ $k->created_at->format('d/m/Y H:i') }}</div>
                        </div>
                        <div class="d-flex gap-2">
                            @if($k->jenis === 'Kritik')
                                <span class="badge bg-danger">Kritik</span>
                            @else
                                <span class="badge bg-info text-dark">Saran</span>
                            @endif
                            @if($k->balasan)
                                <span class="badge bg-success">Sudah dibalas</span>
                            @else
                                <span class="badge bg-warning text-dark">Belum dibalas</span>
                            @endif
                        </div>
                    </div>

                    <p class="masukan-isi mb-3">{{ $k->isi }}</p>

                    @if($k->balasan)
                        <div class="balasan-box mb-3"><span class="balasan-judul">Balasan {{ $k->pembalas?->name ?? 'Owner' }} · {{ $k->dibalas_pada?->format('d/m/Y H:i') }}</span>{{ $k->balasan }}</div>
                    @endif

                    <button type="button" class="btn btn-sm btn-outline-gold" data-bs-toggle="collapse" data-bs-target="#form-balas-{{ $k->id }}" aria-expanded="{{ $errorBalasan->any() ? 'true' : 'false' }}" aria-controls="form-balas-{{ $k->id }}">
                        <i class="fa-solid fa-reply me-1"></i> {{ $k->balasan ? 'Ubah Balasan' : 'Balas' }}
                    </button>

                    <div class="collapse {{ $errorBalasan->any() ? 'show' : '' }}" id="form-balas-{{ $k->id }}">
                        <form method="POST" action="{{ route('owner.kritik-saran.balas', $k) }}" class="mt-3">
                            @csrf
                            @method('PUT')
                            <label for="balasan-{{ $k->id }}" class="form-label form-label-coffee">Balasan untuk {{ $k->namaPengirim() }}</label>
                            <textarea id="balasan-{{ $k->id }}" name="balasan" rows="3" minlength="2" maxlength="1000" class="form-control form-control-coffee {{ $errorBalasan->has('balasan') ? 'is-invalid' : '' }}" placeholder="Tulis balasan Anda di sini" required>{{ $errorBalasan->any() ? old('balasan') : $k->balasan }}</textarea>
                            @if($errorBalasan->has('balasan'))
                                <div class="invalid-feedback">{{ $errorBalasan->first('balasan') }}</div>
                            @endif
                            <div class="text-end mt-2">
                                <button type="submit" class="btn btn-sm btn-gold px-3"><i class="fa-solid fa-paper-plane me-1"></i> Kirim Balasan</button>
                            </div>
                        </form>
                    </div>
                </article>
            @empty
                <div class="text-center text-muted-coffee py-5">Belum ada kritik atau saran dari member.</div>
            @endforelse
        </div>
    </div>

    @if($daftar->hasPages())
        <div class="mt-3">{{ $daftar->links('pagination::bootstrap-5') }}</div>
    @endif
</div>
@endsection
