{{-- Halaman Tentang, Galeri, Blog, dan Kontak. $halaman dikirim dari routes/web.php --}}
@extends('layouts.app')
@section('content')
@switch($halaman)
    @case('tentang')
    <h1>Tentang Kami</h1>
    <div class="sheet mb-4">
        <p>Rumah Ilmu adalah bimbingan belajar untuk siswa SD, SMP, dan SMA. Kami membantu siswa memahami pelajaran sekolah dengan cara yang sederhana, bertahap, dan menyenangkan.</p>
        <p>Di Rumah Ilmu, siswa dapat bertanya dengan nyaman, berlatih soal secara rutin, dan membangun rasa percaya diri untuk menghadapi ujian.</p>
        <a class="btn btn-primary" href="{{ route('catalog') }}">Lihat program belajar</a>
    </div>

    <h2>Tenaga Pengajar</h2>
    {{-- GANTI dengan data pengajar asli. Foto disimpan di public/images/pengajar --}}
    @php
        $pengajar = [
            ['nama' => '[anisa]', 'bidang' => 'Calistung dan Tematik SD', 'foto' => 'pengajar1.jpg'],
            ['nama' => '[aisyah]', 'bidang' => 'Matematika SMP', 'foto' => 'pengajar2.jpg'],
            ['nama' => '[putri]', 'bidang' => 'Persiapan UTBK SMA', 'foto' => 'pengajar3.jpg'],
        ];
    @endphp
    <div class="row g-3">
        @foreach ($pengajar as $guru)
            <div class="col-md-4">
                <div class="sheet text-center">
                    <img class="foto mb-3" src="{{ asset('images/pengajar/' . $guru['foto']) }}" alt="Foto {{ $guru['nama'] }}">
                    <h3 class="h5">{{ $guru['nama'] }}</h3>
                    <p class="mb-0">{{ $guru['bidang'] }}</p>
                </div>
            </div>
        @endforeach
    </div>
    @break
    @case('galeri')
    <h1>Galeri</h1>
    {{-- Semua foto jpg, jpeg, png, webp di public/images/galeri tampil otomatis --}}
    <div class="galeri">
        @forelse (glob(public_path('images/galeri/*.{jpg,JPG,jpeg,png,webp}'), GLOB_BRACE) as $foto)
            <a href="{{ asset('images/galeri/' . rawurlencode(basename($foto))) }}" target="_blank">
                <img src="{{ asset('images/galeri/' . rawurlencode(basename($foto))) }}" alt="Kegiatan belajar di Rumah Ilmu" loading="lazy">
            </a>
        @empty
            <p>Belum ada foto.</p>
        @endforelse
    </div>
    @break
    @case('blog')
    <h1>Blog Rumah Ilmu</h1>
    {{-- Tambah artikel: salin satu blok di array $artikel. Foto di public/images/blog --}}
    @php
        $artikel = [
            [
                'foto' => 'blog1.jpg',
                'tanggal' => '7 Desember 2026',
                'judul' => 'Membangun Kebiasaan Belajar Anak di Rumah',
                'ringkasan' => 'Kebiasaan belajar tidak harus dimulai dengan waktu yang lama.',
                'isi' => [
                    'Mulailah dengan 20 menit pada jam yang sama setiap hari. Jadwal yang tetap membuat anak lebih siap karena sudah tahu kapan waktunya belajar.',
                    'Siapkan tempat yang tenang dan jauhkan gawai yang tidak dipakai. Setelah selesai, ajak anak menceritakan satu hal yang baru dipahaminya.',
                    'Hargai usahanya, bukan hanya nilainya, supaya anak tidak takut mencoba.',
                ],
            ],
            [
                'foto' => 'blog2.jpg',
                'tanggal' => '14 Desember 2026',
                'judul' => 'Cara Menyenangkan Belajar Matematika',
                'ringkasan' => 'Matematika terasa lebih mudah jika dikaitkan dengan kegiatan sehari-hari.',
                'isi' => [
                    'Ajak anak menghitung uang kembalian, membagi kue, atau mengukur panjang meja. Contoh nyata membantu anak memahami arti angka.',
                    'Kerjakan soal dari yang mudah ke yang sulit. Saat jawabannya salah, telusuri langkahnya bersama untuk menemukan bagian yang keliru.',
                ],
            ],
            [
                'foto' => 'blog3.jpg',
                'tanggal' => '21 Desember 2026',
                'judul' => 'Persiapan Menghadapi Ujian Tanpa Panik',
                'ringkasan' => 'Persiapan yang dicicil membantu siswa lebih tenang saat ujian.',
                'isi' => [
                    'Bagi materi menjadi bagian kecil dan buat jadwal beberapa minggu sebelum ujian. Dahulukan materi yang belum dikuasai.',
                    'Berlatihlah dengan batas waktu, lalu bahas soal yang salah. Tidur yang cukup juga penting agar tetap fokus.',
                ],
            ],
        ];
    @endphp

    @foreach ($artikel as $post)
        <article class="sheet row g-3 mx-0 mb-3">
            <div class="col-sm-3">
                <img class="foto" src="{{ asset('images/blog/' . $post['foto']) }}" alt="{{ $post['judul'] }}">
            </div>
            <div class="col-sm-9">
                <small class="tanggal">{{ $post['tanggal'] }}</small>
                <h2 class="h5 mt-1">{{ $post['judul'] }}</h2>
                <p>{{ $post['ringkasan'] }}</p>
                <details>
                    <summary>Baca selengkapnya</summary>
                    @foreach ($post['isi'] as $paragraf)
                        <p class="mt-2">{{ $paragraf }}</p>
                    @endforeach
                </details>
            </div>
        </article>
    @endforeach
    @break
    @case('kontak')
        @php
            // GANTI dengan data bimbel kamu
            $telepon = '0838-2031-0695';
            $wa = '6283820310695';
            $alamat = 'Semarang, Jawa Tengah';
        @endphp
        <section class="hero mb-5">
            <p class="mb-1">HUBUNGI KAMI</p>
            <h1>Konsultasikan dengan Bimbel Cerdas</h1>
            <a class="btn btn-primary" href="{{ route('register') }}">Daftar Sekarang</a>
        </section>
        <div class="row g-4 mb-5">
            <div class="col-md-6">
                <h2>Kontak Kami</h2>
                @foreach (['whatsapp' => $telepon, 'telephone-fill' => $telepon, 'geo-alt-fill' => $alamat] as $ikon => $teks)
                    <p class="d-flex align-items-center gap-3"><span class="bulat"><i class="bi bi-{{ $ikon }}"></i></span>{{ $teks }}</p>
                @endforeach
            </div>
            <div class="col-md-6">
                <iframe class="peta" title="Lokasi bimbel" src="https://maps.google.com/maps?q={{ urlencode($alamat) }}&output=embed" loading="lazy"></iframe>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-md-6">
                {{-- Simpan foto sebagai public/images/kontak.jpg --}}
                <img class="foto h-100" src="{{ asset('images/kontak.jpg') }}" alt="Siswa belajar">
            </div>
            <div class="col-md-6">
                <form class="sheet" id="form-pesan" data-wa="{{ $wa }}">
                    <h2 class="h4">Tulis Pesan Anda</h2>
                    <p>Pesan akan dikirim lewat WhatsApp.</p>
                    <input class="form-control mb-2" name="Nama" placeholder="Nama" required>
                    <input class="form-control mb-2" type="email" name="Email" placeholder="E-mail" required>
                    <input class="form-control mb-2" name="No HP" placeholder="Nomor HP" required>
                    <textarea class="form-control mb-3" name="Pesan" placeholder="Pesan" rows="6" required></textarea>
                    <button class="btn btn-primary">Kirim Pesan</button>
                </form>
            </div>
        </div>
        <script>
            // Gabungkan isian form menjadi satu pesan WhatsApp
            document.getElementById('form-pesan').addEventListener('submit', event => {
                event.preventDefault();
                const teks = [...new FormData(event.target)].map(([k, v]) => k + ': ' + v).join('\n');
                window.open('https://wa.me/' + event.target.dataset.wa + '?text=' + encodeURIComponent(teks), '_blank');
            });
        </script>
        @break
@endswitch
@endsection
