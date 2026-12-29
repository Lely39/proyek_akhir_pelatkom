<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Pemesanan paket les oleh siswa. */
class Booking extends Model
{
    protected $fillable = ['user_id', 'program_id', 'tanggal_mulai', 'waktu', 'nama_pemesan', 'asal_sekolah',
        'alamat', 'no_hp', 'harga', 'status', 'metode_bayar', 'status_bayar', 'bukti_bayar'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function program()
    {
        return $this->belongsTo(Program::class);
    }
}
