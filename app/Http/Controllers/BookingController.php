<?php
namespace App\Http\Controllers;

use App\Models\{Booking, Program};
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/** Pemesanan user dan pengelolaan pesanan oleh admin. */
class BookingController extends Controller
{
    /** Menampilkan form reservasi. */
    public function create(Program $program)
    {
        return view('booking.form', compact('program'));
    }

    /** Halaman konfirmasi: data diperiksa, belum disimpan. */
    public function konfirmasi(Request $request, Program $program)
    {
        $data = $this->validasiReservasi($request);
        return view('booking.konfirmasi', compact('program', 'data'));
    }

    /** Menyimpan reservasi setelah dikonfirmasi. */
    public function store(Request $request, Program $program)
    {
        $data = $this->validasiReservasi($request);
        if ($program->sisaKuota() === 0) {
            return redirect()->route('booking.create', $program)->with('error', 'Kuota program sudah penuh.');
        }
        $booking = $program->bookings()->create($data + ['user_id' => $request->user()->id, 'harga' => $program->harga]);
        $this->catatRiwayat($request->user()->name, $program->nama);

        return redirect()->route('booking.ticket', $booking)->with('success', 'Reservasi berhasil.');
    }

    /** Halaman tiket atau tagihan, hanya untuk pemiliknya. */
    public function tiket(Request $request, Booking $booking)
    {
        abort_unless($booking->user_id === $request->user()->id, 403);
        return view('booking.tiket', compact('booking'));
    }

    /** Mengunduh tiket dalam bentuk PDF, hanya untuk pemiliknya. */
    public function tiketPdf(Request $request, Booking $booking)
    {
        abort_unless($booking->user_id === $request->user()->id, 403);
        $nomor = 'BC-' . str_pad($booking->id, 4, '0', STR_PAD_LEFT);

        return Pdf::loadView('pdf.tiket', compact('booking', 'nomor'))
            ->download("tiket-$nomor.pdf");
    }

    /** Form ubah reservasi. */
    public function edit(Request $request, Booking $booking)
    {
        $this->pastikanBisaDiubah($request, $booking);
        return view('booking.form', ['program' => $booking->program, 'booking' => $booking]);
    }

    /** Menyimpan perubahan reservasi. */
    public function update(Request $request, Booking $booking)
    {
        $this->pastikanBisaDiubah($request, $booking);
        $booking->update($this->validasiReservasi($request));
        return redirect()->route('booking.index')->with('success', 'Pesanan diperbarui.');
    }

    /** Membatalkan pesanan tanpa menghapus riwayatnya di database. */
    public function batal(Request $request, Booking $booking)
    {
        abort_unless($booking->user_id === $request->user()->id, 403);
        if ($booking->status !== 'menunggu') {
            return redirect()->route('booking.index')->with('error', 'Pesanan ini tidak dapat dibatalkan.');
        }
        $booking->update(['status' => 'dibatalkan']);
        return redirect()->route('booking.index')->with('success', 'Pesanan dibatalkan.');
    }

    /** Daftar pesanan milik user. */
    public function index(Request $request)
    {
        $bookings = Booking::with('program')
            ->where('user_id', $request->user()->id)
            ->where('status', '!=', 'dibatalkan')
            ->latest()
            ->get();
        return view('booking.riwayat', compact('bookings'));
    }

    /** Dashboard admin. */
    public function dashboard()
    {
        return view('admin.dashboard', [
            'riwayat' => $this->bacaRiwayat(),
            'rekap' => $this->rekapMingguan(),
            'bookings' => Booking::with('user', 'program')->latest()->get(),
            'totalProgram' => Program::count(),
            'pendapatan' => Booking::where('status_bayar', 'lunas')->sum('harga'),
        ]);
    }

    /** Mengunduh rekap mingguan dalam bentuk PDF. */
    public function cetakRekap()
    {
        return Pdf::loadView('pdf.rekap', ['rekap' => $this->rekapMingguan()])
            ->download('rekap-' . now()->format('Y-m-d') . '.pdf');
    }

    /** Admin menerima atau menolak pesanan. */
    public function updateStatus(Request $request, Booking $booking)
    {
        // Status hanya bisa diputuskan sekali
        abort_unless($booking->status === 'menunggu', 422);
        $booking->update($request->validate(['status' => 'required|in:diterima,ditolak']));
        return back()->with('success', 'Status pesanan diperbarui.');
    }

    /** Hanya pemilik, dan hanya selama pesanan masih menunggu. */
    private function pastikanBisaDiubah(Request $request, Booking $booking): void
    {
        abort_unless($booking->user_id === $request->user()->id, 403);
        abort_unless($booking->status === 'menunggu', 422);
    }

    /** Aturan validasi form reservasi. */
    private function validasiReservasi(Request $request): array
    {
        return $request->validate([
            'tanggal_mulai' => 'required|date|after_or_equal:today',
            'waktu' => 'required|in:09:00,13:00,15:00,16:00,17:00',
            'nama_pemesan' => 'required|max:100',
            'asal_sekolah' => 'required|max:100',
            'alamat' => 'required|max:255',
            'no_hp' => 'required|digits_between:10,15',
        ]);
    }

    /** Akses file: menambahkan satu baris ke file riwayat. */
    private function catatRiwayat(string $siswa, string $program): void
    {
        Storage::disk('local')->append('riwayat_pesanan.txt', now()->format('Y-m-d H:i') . " - $siswa memesan $program");
    }

    /** Membaca file riwayat menjadi array, maksimal 5 baris terbaru. */
    private function bacaRiwayat(): array
    {
        $isi = Storage::disk('local')->get('riwayat_pesanan.txt');
        if ($isi === null) {
            return [];
        }
        return array_slice(array_reverse(explode("\n", trim($isi))), 0, 5);
    }

    /** Merekap pesanan 8 minggu terakhir berdasarkan tanggal pemesanan. */
    private function rekapMingguan(): array
    {
        $mulai = now()->startOfWeek()->subWeeks(7);
        $pesanan = Booking::where('created_at', '>=', $mulai)->get();

        $rekap = [];
        for ($i = 0; $i < 8; $i++) {
            $awal = $mulai->copy()->addWeeks($i);
            $akhir = $awal->copy()->endOfWeek();
            $minggu = $pesanan->whereBetween('created_at', [$awal, $akhir]);

            $rekap[] = [
                'label' => $awal->format('d/m') . ' - ' . $akhir->format('d/m'),
                'total' => $minggu->count(),
                'diterima' => $minggu->where('status', 'diterima')->count(),
                'batal' => $minggu->whereIn('status', ['ditolak', 'dibatalkan'])->count(),
                'pendapatan' => $minggu->where('status_bayar', 'lunas')->sum('harga'),
            ];
        }

        return $rekap;
    }
}