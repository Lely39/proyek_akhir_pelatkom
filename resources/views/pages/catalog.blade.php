{{-- Halaman Program Belajar: pita judul dan daftar program --}}
@extends('layouts.app')

@section('content')
<div id="katalog" class="lebar-penuh pita pita-atas">
    <div class="container">
        <small class="label">PROGRAM BELAJAR</small>
        <h1>Program Bimbingan Belajar Rumah Ilmu</h1>
        <p>Pilih program sesuai jenjang sekolah.</p>
        <a class="btn btn-warning fw-bold" href="{{ route('register') }}">Daftar sekarang</a>
    </div>
</div>

{{-- Kartu program ada di resources/views/partials/list.blade.php --}}
@include('partials.list')
@endsection