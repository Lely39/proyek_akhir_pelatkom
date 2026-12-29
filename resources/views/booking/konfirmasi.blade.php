{{-- Konfirmasi: siswa memeriksa data sebelum disimpan --}}
@extends('layouts.app')
@section('content')
<div class="sheet sheet-lg mx-auto">
    <h1 class="h3">Konfirmasi pemesanan</h1>
    <table class="table">
        <tr><th>Program</th><td>{{ $program->nama }} ({{ $program->jenjang }})</td></tr>
        @foreach ($data as $kunci => $nilai)
            <tr><th>{{ ucwords(str_replace('_', ' ', $kunci)) }}</th><td>{{ $nilai }}</td></tr>
        @endforeach
        <tr><th>Biaya per bulan</th><td>Rp{{ number_format($program->harga, 0, ',', '.') }}</td></tr>
    </table>
    <form method="post" action="{{ route('booking.store', $program) }}">
        @csrf
        {{-- Data dikirim ulang lewat input tersembunyi --}}
        @foreach ($data as $kunci => $nilai)
            <input type="hidden" name="{{ $kunci }}" value="{{ $nilai }}">
        @endforeach
        <button type="button" class="btn btn-outline-secondary" onclick="history.back()">Ubah data</button>
        <button class="btn btn-primary">Konfirmasi pesanan</button>
    </form>
</div>
@endsection
