{{-- Form reservasi: tanggal, waktu, dan biodata --}}
@extends('layouts.app')
@section('content')
<form method="post" action="{{ isset($booking) ? route('booking.update', $booking) : route('booking.confirm', $program) }}" class="sheet sheet-lg mx-auto">
    @csrf
    {{-- $booking hanya ada saat mengubah pesanan --}}
    @isset($booking) @method('PATCH') @endisset
    <h1 class="h3">Reservasi {{ $program->nama }}</h1>
    <label class="form-label w-100">Tanggal mulai
        <input class="form-control" type="date" name="tanggal_mulai" min="{{ date('Y-m-d') }}" value="{{ old('tanggal_mulai', $booking->tanggal_mulai ?? '') }}" required>
    </label>
    <label class="form-label w-100">Pilihan waktu
        <select class="form-select" name="waktu">
            @foreach (['09:00', '13:00', '15:00', '16:00', '17.00'] as $jam)
                <option @selected(old('waktu', $booking->waktu ?? '') === $jam)>{{ $jam }}</option>
            @endforeach
        </select>
    </label>
    {{-- Biodata pemesan --}}
    @foreach (['nama_pemesan' => 'Nama lengkap', 'asal_sekolah' => 'Asal sekolah', 'alamat' => 'Alamat', 'no_hp' => 'Nomor HP'] as $nama => $label)
        <label class="form-label w-100">{{ $label }}
            <input class="form-control" name="{{ $nama }}" value="{{ old($nama, $booking->$nama ?? ($nama === 'nama_pemesan' ? auth()->user()->name : '')) }}" required>
        </label>
    @endforeach
    <button class="btn btn-primary">{{ isset($booking) ? 'Simpan perubahan' : 'Lanjut ke konfirmasi' }}</button>
</form>
@endsection
