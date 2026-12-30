# Dokumentasi Program: Sistem Pemesanan Bimbel Rumah Ilmu

## 1. Gambaran sistem

Aplikasi web untuk memesan program les SD, SMP, dan SMA. Dibuat dengan Laravel (arsitektur MVC), database MySQL, dan dijalankan memakai Laragon.

## 2. Hak akses

| Peran        | Yang dapat dilakukan                                                                                         |
| ------------ | ------------------------------------------------------------------------------------------------------------ |
| Pengunjung   | Melihat halaman publik, mendaftar, login                                                                     |
| User (siswa) | Memesan, mengubah atau membatalkan pesanan yang masih menunggu, mengunduh tiket, membayar                    |
| Admin        | Melihat dashboard, menerima atau menolak pesanan, mengesahkan pembayaran, mengelola program, mengunduh rekap |

## 3. Struktur folder

```
app/Http/Controllers/   logika aplikasi (Controller)
app/Http/Middleware/    IsAdmin, membatasi halaman admin
app/Models/             User, Program, Booking (Model)
app/Services/           TicketPdf, RekapPdf
database/migrations/    struktur tabel
database/seeders/       data awal
resources/views/        tampilan (View)
routes/web.php          daftar URL
public/css/app.css      gaya tampilan
public/images/          gambar galeri, blog, pengajar
```

## 4. Database

| Tabel    | Kolom utama                                                                                                                                      |
| -------- | ------------------------------------------------------------------------------------------------------------------------------------------------ |
| users    | id, name, email, password, role                                                                                                                  |
| programs | id, nama, jenjang, jadwal, harga, kuota, deskripsi                                                                                               |
| bookings | id, user_id, program_id, tanggal_mulai, waktu, nama_pemesan, asal_sekolah, alamat, no_hp, harga, status, metode_bayar, status_bayar, bukti_bayar |

Relasi: satu user memiliki banyak booking, dan satu program memiliki banyak booking.

- `status`: menunggu, diterima, ditolak, dibatalkan
- `status_bayar`: belum, menunggu, lunas
- `metode_bayar`: tunai, transfer

## 5. Fungsi program

| File              | Fungsi                                      | Kegunaan                                 |
| ----------------- | ------------------------------------------- | ---------------------------------------- |
| AuthController    | showLogin, login                            | Login user dan admin secara terpisah     |
| AuthController    | register, logout                            | Mendaftar akun dan keluar                |
| ProgramController | home, catalog                               | Menampilkan program                      |
| ProgramController | index, create, store, edit, update, destroy | CRUD program                             |
| ProgramController | validated                                   | Aturan validasi program                  |
| BookingController | create, konfirmasi, store                   | Form, konfirmasi, dan simpan reservasi   |
| BookingController | tiket, tiketPdf                             | Menampilkan dan mengunduh tiket          |
| BookingController | edit, update, batal                         | Mengubah dan membatalkan pesanan         |
| BookingController | index, dashboard, updateStatus              | Riwayat, dashboard, keputusan admin      |
| BookingController | rekapMingguan, cetakRekap                   | Rekap 8 minggu dan unduh PDF             |
| BookingController | catatRiwayat, bacaRiwayat                   | Menulis dan membaca file riwayat         |
| PaymentController | create, store                               | Mengirim pembayaran                      |
| PaymentController | proof, verify                               | Melihat bukti dan mengesahkan pembayaran |
| Program           | sisaKuota                                   | Menghitung sisa kursi                    |

## 6. Alur pemesanan

1. User mendaftar atau login.
2. User memilih program dan mengisi form reservasi.
3. User memeriksa data di halaman konfirmasi.
4. Sistem menyimpan pesanan dengan status `menunggu`.
5. Admin menerima atau menolak pesanan.
6. Jika diterima, user memilih pembayaran tunai atau transfer.
7. Admin mengesahkan pembayaran menjadi `lunas`.

## 7. Contoh penerapan konsep

**Percabangan:** cek kuota sebelum menyimpan.

```php
if ($program->sisaKuota() === 0) {
    return redirect()->route('booking.create', $program)->with('error', 'Kuota program sudah penuh.');
}
```

**Perulangan dan array:** menyusun rekap 8 minggu.

```php
for ($i = 0; $i < 8; $i++) {
    $awal = $mulai->copy()->addWeeks($i);
    // setiap minggu dimasukkan ke array $rekap
}
```

**Akses file:** mencatat riwayat pesanan.

```php
Storage::disk('local')->append('riwayat_pesanan.txt', now()->format('Y-m-d H:i') . " - $siswa memesan $program");
```

## 8. Library dan layanan

| Nama                       | Kegunaan                           |
| -------------------------- | ---------------------------------- |
| Bootstrap, Bootstrap Icons | Tata letak dan ikon                |
| SweetAlert2                | Popup notifikasi dan konfirmasi    |
| DataTables (dengan jQuery) | Pencarian dan pengurutan tabel     |
| Chart.js                   | Grafik rekap mingguan              |
| Dompdf                     | Membuat file PDF (tiket dan rekap) |
| Google Maps (iframe)       | Layanan eksternal untuk peta       |

## 9. Keamanan

- Password disimpan dalam bentuk hash.
- Form dilindungi token CSRF (`@csrf`).
- Input diperiksa dengan `validate`.
- Halaman admin dibatasi middleware `IsAdmin`.
- User hanya dapat membuka pesanan miliknya.
- Bukti transfer disimpan di folder yang tidak bisa diakses publik.

## 10. Cara menjalankan

1. Aktifkan Laragon (Start All) dengan PHP 8.6.
2. Buat database `bimbel` dan atur `.env`.
3. Jalankan:

```
composer install
php artisan migrate
php artisan serve
```

4. Buka http://127.0.0.1:8000

Untuk pemasangan baru dengan data contoh: `php artisan migrate --seed`.
Akun contoh: `admin@bimbel.test` dan `siswa@bimbel.test`, password `password`.
