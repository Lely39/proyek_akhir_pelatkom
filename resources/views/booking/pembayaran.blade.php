@extends('layouts.app')
@section('content')
<form method="post" action="{{ route('payment.store', $booking) }}" enctype="multipart/form-data" class="sheet sheet-md mx-auto">
    @csrf
    <h1 class="h3">Pembayaran {{ $booking->program->nama }}</h1>
    <p class="fs-4 fw-bold">Rp{{ number_format($booking->harga, 0, ',', '.') }}</p>
    <label class="form-label w-100">Metode pembayaran
        <select class="form-select" name="metode_bayar">
            <option value="tunai">Tunai (bayar di tempat bimbel)</option>
            <option value="transfer" @selected(old('metode_bayar') === 'transfer')>Transfer bank</option>
        </select>
    </label>
    {{-- Ganti dengan rekening asli bimbel --}}
    <p>Transfer ke: [Nama bank] [Nomor rekening] a.n. [Nama pemilik]</p>
    <label class="form-label w-100">Bukti transfer (JPG/PNG, maks. 2 MB, khusus transfer)
        <input class="form-control" type="file" name="bukti" accept=".jpg,.jpeg,.png">
    </label>
    <button class="btn btn-primary">Kirim pembayaran</button>
</form>
@endsection
