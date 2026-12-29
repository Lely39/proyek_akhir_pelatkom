<?php
namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/** Pembayaran tunai atau transfer. */
class PaymentController extends Controller
{
    public function create(Request $request, Booking $booking)
    {
        $this->pastikanBisaBayar($request, $booking);
        return view('booking.pembayaran', compact('booking'));
    }

    public function store(Request $request, Booking $booking)
    {
        $this->pastikanBisaBayar($request, $booking);
        $data = $request->validate([
            'metode_bayar' => 'required|in:tunai,transfer',
            'bukti' => 'required_if:metode_bayar,transfer|image|mimes:jpg,jpeg,png|max:2048',
        ]);
        // Hapus bukti lama jika siswa mengirim ulang
        if ($booking->bukti_bayar) {
            Storage::disk('local')->delete($booking->bukti_bayar);
        }
        $booking->update([
            'metode_bayar' => $data['metode_bayar'],
            'bukti_bayar' => $data['metode_bayar'] === 'transfer' ? $request->file('bukti')->store('bukti', 'local') : null,
            'status_bayar' => 'menunggu',
        ]);

        return redirect()->route('booking.index')->with('success', 'Pembayaran dikirim, menunggu konfirmasi admin.');
    }

    /** Admin melihat bukti transfer (file tidak bisa diakses publik). */
    public function proof(Booking $booking)
    {
        abort_unless($booking->bukti_bayar, 404);
        return Storage::disk('local')->response($booking->bukti_bayar);
    }

    /** Admin mengesahkan (lunas) atau menolak (belum) pembayaran. */
    public function verify(Request $request, Booking $booking)
    {
        abort_unless($booking->status_bayar === 'menunggu', 422);
        $booking->update($request->validate(['status_bayar' => 'required|in:lunas,belum']));
        return back()->with('success', 'Status pembayaran diperbarui.');
    }

    /** Hanya pemilik pesanan yang sudah diterima dan belum lunas. */
    private function pastikanBisaBayar(Request $request, Booking $booking): void
    {
        abort_unless($booking->user_id === $request->user()->id, 403);
        abort_unless($booking->status === 'diterima' && $booking->status_bayar !== 'lunas', 422);
    }
}
