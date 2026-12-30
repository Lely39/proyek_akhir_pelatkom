# Sistem Pemesanan Bimbel Rumah Ilmu

Aplikasi web untuk memesan program les SD, SMP, dan SMA. Dibuat dengan Laravel (MVC) dan database MySQL.

## Fitur

- **Pengunjung:** melihat halaman publik, mendaftar, dan login
- **Siswa:** memesan program, mengubah atau membatalkan pesanan yang masih menunggu, membayar (tunai/transfer), dan mengunduh tiket PDF
- **Admin:** melihat dashboard, menerima atau menolak pesanan, mengesahkan pembayaran, mengelola program, dan mengunduh rekap PDF

## Kebutuhan

- Laragon dengan PHP 8.6
- MySQL
- Composer

## Instalasi

1. Clone repositori:
    ```bash
    git clone https://github.com/Lely39/proyek_akhir_pelatkom.git
    cd proyek_akhir_pelatkom
    composer install
    ```
2. Salin file konfigurasi dan buat application key:
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```
3. Buat database `bimbel`, lalu atur `.env`:
    ```
    DB_CONNECTION=mysql
    DB_DATABASE=bimbel
    DB_USERNAME=root
    DB_PASSWORD=
    ```
4. Buat tabel beserta data contoh, lalu jalankan:
    ```bash
    php artisan migrate --seed
    php artisan serve
    ```
5. Buka http://127.0.0.1:8000

## Akun Contoh

| Peran | Email             | Password |
| ----- | ----------------- | -------- |
| Admin | admin@bimbel.test | password |
| Siswa | siswa@bimbel.test | password |

## Library dan Layanan

Bootstrap, Bootstrap Icons, SweetAlert2, DataTables (jQuery), Chart.js, Dompdf, dan Google Maps (iframe).

## Dokumentasi

Struktur folder, database, fungsi program, dan alur pemesanan dijelaskan di [dokumentasi.md](dokumentasi.md).
