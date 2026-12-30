{{-- Template PDF rekap mingguan --}}
<style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
    h2, p { text-align: center; }
    table { width: 100%; border-collapse: collapse; }
    th, td { border: 1px solid #555; padding: 7px; text-align: center; }
    th { background: #e8ecfd; }
</style>
<h2>Rumah Ilmu</h2>
<p>Rekap pesanan mingguan, dicetak {{ now()->format('d/m/Y H:i') }}</p>
<table>
    <tr><th>Minggu</th><th>Pesanan</th><th>Diterima</th><th>Batal/Ditolak</th><th>Pendapatan</th></tr>
    @foreach ($rekap as $r)
        <tr>
            <td>{{ $r['label'] }}</td>
            <td>{{ $r['total'] }}</td>
            <td>{{ $r['diterima'] }}</td>
            <td>{{ $r['batal'] }}</td>
            <td>Rp{{ number_format($r['pendapatan'], 0, ',', '.') }}</td>
        </tr>
    @endforeach
</table>