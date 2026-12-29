{{-- Footer dan tombol melayang --}}
{{-- Footer: alamat, media sosial, kontak, dan tombol melayang --}}
@php
    // GANTI dengan data bimbel kamu
    $alamat = '[Alamat lengkap bimbel]';
    $telepon = '0838-2031-0695';
    $whatsapp = '6283820310695'; // awali 62, tanpa spasi
    $sosial = ['facebook' => '#', 'twitter-x' => '#', 'instagram' => '#', 'youtube' => '#'];
@endphp
<footer id="kontak" class="site-footer text-center pt-4 mt-5">
    <div class="container">
        <p class="brand">Rumah <span>ilmu</span><small>Belajar lebih paham, nilai naik</small></p>
        <div class="row g-4 py-3">
            <div class="col-md-4"><h2>Alamat Bimbel</h2><p>{{ $alamat }}</p></div>
            <div class="col-md-4"><h2>Media Sosial</h2>
                @foreach ($sosial as $nama => $tautan)
                    <a class="ikon" href="{{ $tautan }}" aria-label="{{ $nama }}"><i class="bi bi-{{ $nama }}"></i></a>
                @endforeach
            </div>
            <div class="col-md-4"><h2>Kontak</h2>
                <div class="d-flex justify-content-center gap-2">
                    <a class="kartu" href="tel:{{ str_replace('-', '', $telepon) }}">Phone :<b>{{ $telepon }}</b></a>
                    <a class="kartu" href="https://wa.me/{{ $whatsapp }}">WhatsApp :<b>{{ $telepon }}</b></a>
                </div>
            </div>
        </div>
        <div class="border-top py-4">
            &copy; {{ date('Y') }} Rumah ilmu. All Rights Reserved.
            @guest <a href="{{ route('admin.login') }}">Login admin</a> @endguest
        </div>
    </div>
</footer>
<div class="melayang">
    <a href="https://wa.me/{{ $whatsapp }}" class="melayang-wa" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
    <a href="tel:{{ str_replace('-', '', $telepon) }}" class="melayang-tel" aria-label="Telepon"><i class="bi bi-telephone-fill"></i></a>
</div>
<a href="#" class="ke-atas" aria-label="Kembali ke atas"><i class="bi bi-chevron-up"></i></a>
