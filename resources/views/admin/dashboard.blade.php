@extends('layouts.app')
@section('content')
<h1>Dashboard admin</h1>
<p>Program: <b>{{ $totalProgram }}</b>. Pesanan: <b>{{ $bookings->count() }}</b>. Pendapatan lunas: <b>Rp{{ number_format($pendapatan, 0, ',', '.') }}</b></p>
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
