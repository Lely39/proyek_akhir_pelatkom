@extends('layouts.app')
@section('content')
<h1>Pesanan saya</h1>
<div class="sheet table-responsive"><table class="table datatable">
    <thead><tr><th>Program</th><th>Mulai</th><th>Biaya</th><th>Status</th><th>Pembayaran</th><th>Aksi</th></tr></thead>
    <tbody>
    @foreach ($bookings as $booking)
        <tr><td>{{ $booking->program->nama }} <a href="{{ route('booking.ticket', $booking) }}">Lihat tiket</a></td><td>{{ $booking->tanggal_mulai }}</td><td>Rp{{ number_format($booking->harga, 0, ',', '.') }}</td><td>{{ $booking->status }}</td>
            <td>{{ $booking->status_bayar }} {{ $booking->metode_bayar }}
                @if ($booking->status === 'diterima' && $booking->status_bayar !== 'lunas')
                    <a class="btn btn-sm btn-primary" href="{{ route('payment.create', $booking) }}">Bayar</a>
                @endif
            </td>
            <td>
                @if ($booking->status === 'menunggu')
                    <a class="btn btn-sm btn-outline-primary" href="{{ route('booking.edit', $booking) }}">Ubah</a>
                    <form method="post" action="{{ route('booking.cancel', $booking) }}" class="d-inline" data-confirm="Batalkan pesanan ini?">
                        @csrf @method('PATCH')
                        <button type="submit" class="btn btn-sm btn-outline-danger">Batalkan</button>
                    </form>
                @endif
            </td></tr>
    @endforeach
</tbody></table></div>
@endsection
