@extends('layouts.app')
@section('content')
<h1>Dashboard admin</h1>
{{-- Kartu ringkasan: label => [jumlah, ikon, warna] --}}
@php
    $kartu = [
        'Total pesanan'       => [$bookings->count(), 'cart-check', '#2f45c5'],
        'Menunggu konfirmasi' => [$bookings->where('status', 'menunggu')->count(), 'hourglass-split', '#e69500'],
        'Pesanan diterima'    => [$bookings->where('status', 'diterima')->count(), 'check-circle', '#1f9d55'],
        'Pesanan ditolak'     => [$bookings->where('status', 'ditolak')->count(), 'x-circle', '#d9364c'],
        'Pesanan dibatalkan'  => [$bookings->where('status', 'dibatalkan')->count(), 'slash-circle', '#6b7280'],
        'Cek pembayaran'      => [$bookings->where('status_bayar', 'menunggu')->count(), 'wallet2', '#8b5cf6'],
        'Jumlah program'      => [$totalProgram, 'journal-text', '#0e8fa8'],
        'Pendapatan lunas'    => ['Rp' . number_format($pendapatan, 0, ',', '.'), 'cash-stack', '#15803d'],
    ];
@endphp

<div class="row g-3 mb-4">
    @foreach ($kartu as $label => [$jumlah, $ikon, $warna])
        <div class="col-6 col-lg-3">
            <div class="stat" style="border-left-color: {{ $warna }}">
                <i class="bi bi-{{ $ikon }}" style="color: {{ $warna }}"></i>
                <div>
                    <small>{{ $label }}</small>
                    <strong>{{ $jumlah }}</strong>
                </div>
            </div>
        </div>
    @endforeach
</div>

<h2 class="h4">Daftar pesanan</h2>
<div class="sheet table-responsive"><table class="table datatable">
    <thead><tr><th>Siswa</th><th>No. HP</th><th>Program</th><th>Mulai</th><th>Status</th><th>Aksi</th><th>Pembayaran</th></tr></thead>
    <tbody>
    @foreach ($bookings as $booking)
        <tr>
            <td>{{ $booking->nama_pemesan ?? $booking->user->name }}<br><small>{{ $booking->asal_sekolah }} {{ $booking->alamat }}</small></td><td>{{ $booking->no_hp }}</td><td>{{ $booking->program->nama }}</td><td>{{ $booking->tanggal_mulai }} {{ $booking->waktu }}</td><td>{{ $booking->status }}</td>
            <td class="d-flex gap-1">
            @if ($booking->status === 'menunggu')
                @foreach (['diterima' => 'Terima', 'ditolak' => 'Tolak'] as $status => $label)
                    <form method="post" action="{{ route('admin.booking.status', $booking) }}">
                        @csrf @method('PATCH')
                        <button class="btn btn-sm btn-outline-primary" name="status" value="{{ $status }}">{{ $label }}</button>
                    </form>
                @endforeach
            @endif
            </td>
            <td>{{ $booking->status_bayar }} {{ $booking->metode_bayar }}
                @if ($booking->bukti_bayar) <a href="{{ route('admin.payment.proof', $booking) }}" target="_blank">Lihat bukti</a> @endif
                @if ($booking->status_bayar === 'menunggu')
                    <form method="post" action="{{ route('admin.payment.verify', $booking) }}" class="d-flex gap-1">
                        @csrf @method('PATCH')
                        <button class="btn btn-sm btn-primary" name="status_bayar" value="lunas">Lunas</button>
                        <button class="btn btn-sm btn-outline-danger" name="status_bayar" value="belum">Tolak</button>
                    </form>
                @endif
            </td>
        </tr>
    @endforeach
</tbody></table></div>
<h2 class="h5 mt-4">Riwayat pesanan terbaru</h2>
<ul>
    @forelse ($riwayat as $baris)
        <li>{{ $baris }}</li>
    @empty
        <li>Belum ada riwayat.</li>
    @endforelse
</ul>
{{-- Rekap mingguan: grafik dan tabel --}}
<h2 class="h4 mt-5">Rekap mingguan</h2>
<a class="btn btn-primary mb-3" href="{{ route('admin.rekap.cetak') }}" target="_blank">Cetak PDF</a>
<div class="sheet mb-4">
    <canvas id="grafik-pesanan" height="100"></canvas>
</div>

<div class="sheet table-responsive">
    <table class="table">
        <thead><tr><th>Minggu</th><th>Pesanan</th><th>Diterima</th><th>Batal/Ditolak</th><th>Pendapatan</th></tr></thead>
        <tbody>
            @foreach (array_reverse($rekap) as $r)
                <tr>
                    <td>{{ $r['label'] }}</td>
                    <td>{{ $r['total'] }}</td>
                    <td>{{ $r['diterima'] }}</td>
                    <td>{{ $r['batal'] }}</td>
                    <td>Rp{{ number_format($r['pendapatan'], 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
    // Data dari controller ditampilkan sebagai grafik batang
    const rekap = @json($rekap);

    new Chart(document.getElementById('grafik-pesanan'), {
        type: 'bar',
        data: {
            labels: rekap.map(r => r.label),
            datasets: [
                {label: 'Pesanan', data: rekap.map(r => r.total), backgroundColor: '#2f45c5'},
                {label: 'Diterima', data: rekap.map(r => r.diterima), backgroundColor: '#22a861'},
                {label: 'Batal/Ditolak', data: rekap.map(r => r.batal), backgroundColor: '#e4576b'}
            ]
        },
        options: {scales: {y: {beginAtZero: true, ticks: {precision: 0}}}}
    });
</script>
@endsection
