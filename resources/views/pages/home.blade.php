@extends('layouts.app')
@section('content')
<section class="hero mb-5">
    <div class="row align-items-center g-4">
        <div class="col-lg-6">
            <h1>Belajar lebih paham, nilai naik.</h1>
            <p class="mt-3">Les tambahan untuk SD, SMP, dan SMA. Pilih jadwal lalu pesan secara online.</p>
            <a class="btn btn-primary mt-2" href="{{ route('catalog') }}">Lihat semua program</a>
        </div>
        <div class="col-lg-6">
            <img class="hero-foto" src="{{ asset('images/hero-bimbel.jpg') }}" alt="Tutor mendampingi siswa belajar di Rumah Ilmu">
        </div>
    </div>
</section>
@include('partials.list')
@endsection
