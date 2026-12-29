<?php
namespace Database\Seeders;

use App\Models\{Program, User};
use Illuminate\Database\Seeder;

/** Data awal: akun admin, akun siswa, dan contoh program. */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::forceCreate(['name' => 'Admin', 'email' => 'admin@bimbel.test', 'password' => 'password', 'role' => 'admin']);
        User::create(['name' => 'Siswa', 'email' => 'siswa@bimbel.test', 'password' => 'password']);

        $programs = [
            ['Calistung Ceria', 'SD', 'Senin & Rabu, 15.00', 250000],
            ['Matematika Intensif', 'SMP', 'Selasa & Kamis, 16.00', 350000],
            ['Persiapan UTBK', 'SMA', 'Sabtu, 09.00', 600000],
            ['Persiapan CPNS', 'SMA', 'Sabtu, 09.00', 600000],
        ];
        foreach ($programs as [$nama, $jenjang, $jadwal, $harga]) {
            Program::create(compact('nama', 'jenjang', 'jadwal', 'harga') + [
                'kuota' => 15,
                'deskripsi' => "Kelas $nama dengan tutor berpengalaman. Biaya per bulan.",
            ]);
        }
    }
}
