@extends('layouts.app')
@section('content')
<style>
    @page { size: A4; margin: 15mm; }
    @media print {
        body * { visibility: hidden; }
        #area-cetak, #area-cetak * { visibility: visible; }
        #area-cetak { position: absolute; top: 0; left: 0; width: 100%; }
        .no-print { display: none !important; }
    }
</style>

<button type="button" class="btn btn-primary mb-3 no-print" onclick="window.print()">Cetak / Simpan PDF</button>

<div id="area-cetak">
    <h1 class="text-center">Rumah Ilmu</h1>
    <p class="text-center">Rekap pesanan mingguan, dicetak {{ now()->format('d/m/Y H:i') }}</p>

    <div class="sheet table-responsive"><table class="table table-bordered text-center">
        <thead><tr><th>Minggu</th><th>Pesanan</th><th>Diterima</th><th>Batal/Ditolak</th><th>Pendapatan</th></tr></thead>
        <tbody>
        @foreach ($rekap as $r)
            <tr>
                <td>{{ $r['label'] }}</td><td>{{ $r['total'] }}</td><td>{{ $r['diterima'] }}</td><td>{{ $r['batal'] }}</td><td>Rp{{ number_format($r['pendapatan'], 0, ',', '.') }}</td>
            </tr>
        @endforeach
        </tbody>
        <tfoot class="fw-bold">
            <tr>
                <td>Total</td>
                <td>{{ collect($rekap)->sum('total') }}</td>
                <td>{{ collect($rekap)->sum('diterima') }}</td>
                <td>{{ collect($rekap)->sum('batal') }}</td>
                <td>Rp{{ number_format(collect($rekap)->sum('pendapatan'), 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table></div>
</div>
@endsection