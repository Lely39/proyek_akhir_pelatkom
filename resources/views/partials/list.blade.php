{{-- Daftar program, dipakai di Home dan katalog --}}
<div class="row g-3">
@forelse ($programs as $program)
    @php
        $gambarProgram = match (strtoupper($program->jenjang)) {
            'SD' => 'program-sd.jpg',
            'SMP' => 'program-smp.jpg',
            'SMA' => 'program-sma.jpg',
            default => 'hero-bimbel.jpg',
        };
    @endphp
    <div class="col-md-4"><div class="sheet program-card">
        <img class="program-foto" src="{{ asset('images/' . $gambarProgram) }}" alt="Program {{ $program->nama }} jenjang {{ $program->jenjang }}" loading="lazy">
        <div class="program-body">
            <span class="program-badge">Jenjang {{ $program->jenjang }}</span>
            <h2 class="h5 mt-2">{{ $program->nama }}</h2>
            <p>{{ $program->jadwal }}<br>Sisa kursi: {{ $program->sisaKuota() }}</p>
            <p>{{ $program->deskripsi }}</p>
            <p class="fw-bold mt-auto">Rp{{ number_format($program->harga, 0, ',', '.') }}</p>
            @if (auth()->user()?->role !== 'admin' && $program->sisaKuota() > 0)
                <a class="btn btn-primary" href="{{ route('booking.create', $program) }}">Pesan les</a>
            @endif
        </div>
    </div></div>
@empty
    <p>Belum ada program.</p>
@endforelse
</div>
