{{-- Kartu program les, dipakai di halaman Program Belajar --}}
<div class="row g-4">
@forelse ($programs as $program)
    @php
        // Foto sesuai jenjang, memakai hero-bimbel.jpg jika belum ada
        $foto = 'images/program-' . strtolower($program->jenjang) . '.jpg';
        $foto = file_exists(public_path($foto)) ? $foto : 'images/hero-bimbel.jpg';
        $sisa = $program->sisaKuota();
    @endphp
    <div class="col-md-6 col-lg-4">
        <div class="paket">
            <img src="{{ asset($foto) }}" alt="Program {{ $program->nama }}" loading="lazy">
            <h2>{{ $program->nama }}</h2>
            <div class="paket-isi">
                <p>{{ $program->deskripsi }}</p>
                <hr>
                <p class="mb-1">Jenjang {{ $program->jenjang }}, {{ $program->jadwal }}</p>
                <p class="mb-1">Sisa {{ $sisa }} kursi</p>
                <p class="paket-harga">Rp{{ number_format($program->harga, 0, ',', '.') }} per bulan</p>
            </div>
            @if ($sisa === 0)
                <span class="paket-tombol">Kelas penuh</span>
            @elseif (auth()->user()?->role !== 'admin')
                <a class="paket-tombol" href="{{ route('booking.create', $program) }}">
                    <i class="bi bi-arrow-right-circle-fill"></i> Daftar sekarang
                </a>
            @endif
        </div>
    </div>
@empty
    <p>Belum ada program.</p>
@endforelse

    {{-- Kartu tambahan: syarat dan ketentuan --}}
    <div class="col-md-6 col-lg-4">
        <div class="syarat">
            <h2>Syarat dan Ketentuan</h2>
            <ul>
                <li>Siswa memiliki akun sebelum memesan.</li>
                <li>Data diri diisi dengan benar.</li>
                <li>Pesanan menunggu persetujuan admin.</li>
                <li>Pembayaran dilakukan setelah pesanan diterima.</li>
                <li>Pesanan dapat diubah atau dibatalkan selama masih menunggu.</li>
            </ul>
            <a class="paket-tombol" href="{{ route('kontak') }}">Tanya admin</a>
        </div>
    </div>
</div>