{{-- Header dibedakan berdasarkan role pengguna --}}
@if (auth()->user()?->role === 'admin')

    {{-- HEADER ADMIN: hanya menu pengelolaan --}}
    <nav class="admin-nav">
        <div class="container d-flex flex-wrap align-items-center gap-2 py-2">
            <a class="admin-brand me-auto" href="{{ route('admin.dashboard') }}">
                <i class="bi bi-mortarboard-fill"></i> Rumah Ilmu <span>ADMIN</span>
            </a>
            <a href="{{ route('admin.dashboard') }}" @class(['aktif' => request()->routeIs('admin.dashboard')])>
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a href="{{ route('admin.programs.index') }}" @class(['aktif' => request()->routeIs('admin.programs.*')])>
                <i class="bi bi-journal-text"></i> Kelola program
            </a>
            <form method="post" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-sm btn-danger"><i class="bi bi-box-arrow-right"></i> Keluar</button>
            </form>
        </div>
    </nav>

@else

    {{-- HEADER PENGUNJUNG DAN SISWA --}}
    <nav class="site-nav">
        <div class="container d-flex flex-wrap align-items-center gap-3 py-3">
            <a class="brand me-auto" href="{{ route('home') }}">Rumah <span>Ilmu</span><small>Belajar lebih paham, nilai naik</small></a>

            @foreach (['home' => 'Home', 'tentang' => 'Tentang Kami', 'catalog' => 'Program Belajar', 'galeri' => 'Galeri', 'blog' => 'Blog', 'kontak' => 'Kontak'] as $rute => $label)
                <a href="{{ route($rute) }}" @class(['aktif' => request()->routeIs($rute)])>{{ $label }}</a>
            @endforeach

            @auth
                <a href="{{ route('booking.index') }}">Pesanan saya</a>
                <form method="post" action="{{ route('logout') }}">@csrf<button class="btn btn-sm btn-outline-light">Keluar</button></form>
                        @else
                {{-- Login siswa dan login admin dipisah --}}
                <a class="btn btn-sm btn-outline-light" href="{{ route('login') }}">Login</a>
                <a class="btn btn-sm btn-warning" href="{{ route('admin.login') }}">Admin</a>
                <a class="btn-daftar" href="{{ route('register') }}">Pendaftaran</a>
            @endauth
        </div>
    </nav>

@endif