<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Paket les (produk) yang ditawarkan bimbel. */
class Program extends Model
{
    protected $fillable = ['nama', 'jenjang', 'jadwal', 'harga', 'kuota', 'deskripsi'];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    /** Sisa kursi: kuota dikurangi pesanan yang tidak ditolak. */
    public function sisaKuota(): int
    {
        return max(0, $this->kuota - $this->bookings()->whereNotIn('status', ['ditolak', 'dibatalkan'])->count());
    }
}
