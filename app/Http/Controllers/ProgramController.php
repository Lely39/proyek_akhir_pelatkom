<?php
namespace App\Http\Controllers;

use App\Models\Program;
use Illuminate\Http\Request;

/** Halaman Home, katalog, dan CRUD program les. */
class ProgramController extends Controller
{
    public function home()
    {
        return view('pages.home', ['programs' => Program::latest()->get()]);
    }

    public function catalog()
    {
        return view('pages.catalog', ['programs' => Program::orderBy('jenjang')->get()]);
    }

    public function index()
    {
        return view('admin.programs', ['programs' => Program::latest()->get()]);
    }

    public function create()
    {
        return view('admin.form', ['program' => new Program]);
    }

    public function store(Request $request)
    {
        Program::create($this->validated($request));
        return redirect()->route('admin.programs.index')->with('success', 'Program ditambahkan.');
    }

    public function edit(Program $program)
    {
        return view('admin.form', compact('program'));
    }

    public function update(Request $request, Program $program)
    {
        $program->update($this->validated($request));
        return redirect()->route('admin.programs.index')->with('success', 'Program diperbarui.');
    }

    public function destroy(Program $program)
    {
        // Program yang sudah dipesan tidak boleh dihapus agar riwayat tetap ada
        if ($program->bookings()->exists()) {
            return back()->with('error', 'Program sudah memiliki pesanan.');
        }
        $program->delete();
        return back()->with('success', 'Program dihapus.');
    }

    /** Aturan validasi untuk tambah dan ubah program. */
    private function validated(Request $request): array
    {
        return $request->validate([
            'nama' => 'required|max:100',
            'jenjang' => 'required|in:SD,SMP,SMA',
            'jadwal' => 'required|max:100',
            'harga' => 'required|integer|min:0',
            'kuota' => 'required|integer|min:1',
            'deskripsi' => 'required',
        ]);
    }
}
