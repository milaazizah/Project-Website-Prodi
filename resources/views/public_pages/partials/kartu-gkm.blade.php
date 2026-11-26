@php $d = $a->dosen; @endphp
<article class="card h-100 border-0 shadow-sm card-hover dosen-kartu">
    <div class="dosen-foto">
        <img src="{{ $d->foto_url }}" alt="{{ $d->nama }}" loading="lazy">
        <span class="dosen-bidang {{ $pimpinan ? 'bidang-pimpinan' : '' }}">{{ $a->jabatan }}</span>
    </div>
    <div class="card-body text-center p-3 p-lg-4">
        <h3 class="h6 card-title fw-bold text-navy mb-1" translate="no">{{ $d->nama }}</h3>
        <div class="small text-muted">{{ $d->bidang_keahlian }}</div>
        @if($d->email)
            <a href="mailto:{{ $d->email }}" class="btn btn-sm btn-outline-primary w-100 text-truncate mt-3" translate="no">
                <i class="bi bi-envelope me-1" aria-hidden="true"></i>{{ $d->email }}
            </a>
        @endif
    </div>
</article>