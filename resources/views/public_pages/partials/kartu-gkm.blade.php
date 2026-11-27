@php $d = $a->dosen; @endphp
<article class="card h-100 border-0 shadow-sm card-hover dosen-kartu">
    <div class="dosen-foto">
        <img src="{{ $a->foto_url }}" alt="{{ $a->nama_tampil }}" loading="lazy">
        <span class="dosen-bidang {{ $pimpinan ? 'bidang-pimpinan' : '' }}">{{ $a->jabatan }}</span>
    </div>
    <div class="card-body text-center p-3 p-lg-4">
        <h3 class="h6 card-title fw-bold text-navy mb-1" translate="no">{{ $a->nama_tampil }}</h3>
        @if($a->keterangan_tampil)
            <div class="small text-muted">{{ $a->keterangan_tampil }}</div>
        @endif
    </div>
</article>