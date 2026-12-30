{{-- Template PDF tiket, dibuat oleh DomPDF --}}
<style>
    body { font-family: DejaVu Sans, sans-serif; color: #172047; }
    .kepala { background: #172047; color: #fff; padding: 16px; border-bottom: 6px solid #ffd84d; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    td { border: 1px solid #dde3f5; padding: 8px; }
</style>
<div class="kepala"><h2>RUMAH ILMU</h2>Bukti reservasi {{ $nomor }}</div>
<table>
    <tr><td>Nama</td><td>{{ $booking->nama_pemesan }}</td></tr>
    <tr><td>Asal sekolah</td><td>{{ $booking->asal_sekolah }}</td></tr>
    <tr><td>Nomor HP</td><td>{{ $booking->no_hp }}</td></tr>
    <tr><td>Alamat</td><td>{{ $booking->alamat }}</td></tr>
    <tr><td>Program</td><td>{{ $booking->program->nama }}</td></tr>
    <tr><td>Jadwal mulai</td><td>{{ $booking->tanggal_mulai }}, {{ $booking->waktu }}</td></tr>
    <tr><td>Total tagihan</td><td>Rp{{ number_format($booking->harga, 0, ',', '.') }}</td></tr>
    <tr><td>Status pesanan</td><td>{{ $booking->status }}</td></tr>
    <tr><td>Pembayaran</td><td>{{ $booking->status_bayar }}</td></tr>
</table>
<p>Pembayaran dapat dilakukan setelah admin menerima pesanan.</p>