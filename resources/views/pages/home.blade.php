{{-- Halaman Home: banner, keunggulan, profil, dan program. Gaya ada di public/css/app.css --}}
@extends('layouts.app')

@section('content')
@php
    // Pakai foto yang diminta. Jika belum ada, pakai hero-bimbel.jpg
    $gambar = fn ($file) => asset(file_exists(public_path("images/$file")) ? "images/$file" : 'images/hero-bimbel.jpg');
@endphp

{{-- Banner geser --}}
<div id="banner" class="carousel slide lebar-penuh" data-bs-ride="carousel">
    <div class="carousel-inner">
        @foreach ([
            ['hero-bimbel.jpg', 'Belajar Bersama di Rumah Ilmu', 'Les untuk siswa SD, SMP, dan SMA.'],
            ['banner2.jpg', 'Daftar Les Secara Online', 'Pilih program dan jadwal yang sesuai.'],
        ] as [$foto, $judul, $teks])
            <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                <div class="slide-isi" style="background-image: linear-gradient(90deg, #172047 30%, #17204700 75%), url('{{ $gambar($foto) }}')">
                    <div class="container">
                        <h1>{{ $judul }}</h1>
                        <p>{{ $teks }}</p>
                        <a class="btn btn-warning fw-bold" href="{{ route('catalog') }}">Lihat program</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#banner" data-bs-slide="prev" aria-label="Sebelumnya"><span class="carousel-control-prev-icon"></span></button>
    <button class="carousel-control-next" type="button" data-bs-target="#banner" data-bs-slide="next" aria-label="Berikutnya"><span class="carousel-control-next-icon"></span></button>
</div>

{{-- Empat kartu yang menimpa bagian bawah banner --}}
<div class="row g-3 keunggulan mb-5">
    @foreach ([
        ['mortarboard-fill', 'Pengajar', 'Belajar didampingi pengajar sesuai jenjang.'],
        ['chat-dots-fill', 'Konsultasi', 'Tanyakan kebutuhan belajar lewat halaman Kontak.'],
        ['calendar-check-fill', 'Jadwal Jelas', 'Jadwal dan biaya bisa dilihat sebelum mendaftar.'],
        ['laptop-fill', 'Daftar Online', 'Pesan les dan pantau statusnya dari website.'],
    ] as [$ikon, $judul, $teks])
        <div class="col-6 col-lg-3">
            <div class="kotak">
                <i class="bi bi-{{ $ikon }}"></i>
                <h2>{{ $judul }}</h2>
                <p>{{ $teks }}</p>
            </div>
        </div>
    @endforeach
</div>

{{-- Profil singkat --}}
<div class="row g-4 align-items-center mb-5">
    <div class="col-md-5"><img class="img-fluid rounded" src="{{ $gambar('tentang.jpg') }}" alt="Kegiatan belajar"></div>
    <div class="col-md-7">
        <h2>Rumah <span class="stabilo">Ilmu</span></h2>
        <p>Rumah Ilmu adalah bimbingan belajar untuk siswa SD, SMP, dan SMA. Kami membantu siswa memahami pelajaran sekolah secara bertahap.</p>
        <a href="{{ route('tentang') }}">Selengkapnya</a>
    </div>
</div>

{{-- Pita judul bergelombang --}}
<div class="lebar-penuh pita">
    <div class="container">
        <h2>Program Belajar Rumah Ilmu</h2>
        <p>Pilih program sesuai jenjang sekolah.</p>
        <a class="btn btn-warning fw-bold" href="{{ route('register') }}">Daftar sekarang</a>
    </div>
</div>

{{-- Kartu program dari database. Foto: sd.jpg, smp.jpg, sma.jpg --}}
<div class="row g-4">
    @forelse ($programs as $program)
        <div class="col-md-4">
            <div class="program">
                <img src="{{ $gambar(strtolower($program->jenjang) . '.jpg') }}" alt="{{ $program->nama }}">
                <div class="p-3 text-center">
                    <h3 class="h5">{{ $program->nama }}</h3>
                    <p>{{ $program->jadwal }}<br><b>Rp{{ number_format($program->harga, 0, ',', '.') }}</b> per bulan</p>
                    @if ($program->sisaKuota() > 0 && auth()->user()?->role !== 'admin')
                        <a class="btn btn-primary" href="{{ route('booking.create', $program) }}">Pesan les</a>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <p>Belum ada program.</p>
    @endforelse
</div>

{{-- Bootstrap JS untuk menggeser banner --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@endsection