{{-- Bukti reservasi berhasil sekaligus tagihan --}}
@extends('layouts.app')
@section('content')
<div class="sheet sheet-lg mx-auto">
    <h1 class="h3">Reservasi berhasil</h1>
    <p class="fw-bold">No. Tiket: BC-{{ str_pad($booking->id, 4, '0', STR_PAD_LEFT) }}</p>
    <table class="table">
        <tr><th>Nama</th><td>{{ $booking->nama_pemesan }}</td></tr>
        <tr><th>Program</th><td>{{ $booking->program->nama }}</td></tr>
        <tr><th>Jadwal mulai</th><td>{{ $booking->tanggal_mulai }}, {{ $booking->waktu }}</td></tr>
        <tr><th>Total tagihan</th><td>Rp{{ number_format($booking->harga, 0, ',', '.') }}</td></tr>
        <tr><th>Status pesanan</th><td>{{ $booking->status }}</td></tr>
        <tr><th>Pembayaran</th><td>{{ $booking->status_bayar }}</td></tr>
    </table>
    <p>Pembayaran dapat dilakukan setelah admin menerima pesanan.</p>
    <a class="btn btn-primary" href="{{ route('booking.ticket.pdf', $booking) }}">Cetak tiket (PDF)</a>
    <a class="btn btn-outline-secondary" href="{{ route('booking.index') }}">Pesanan saya</a>
</div>
@endsection
