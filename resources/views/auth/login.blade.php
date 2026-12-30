@extends('layouts.app')
@section('content')
<form method="post" action="{{ route('login.process') }}" class="sheet sheet-sm mx-auto">
    @csrf
    <h1 class="h3">{{ $isAdmin ? 'Login Admin' : 'Login User' }}</h1>
    <input type="hidden" name="sebagai" value="{{ $isAdmin ? 'admin' : 'user' }}">
    <label class="form-label w-100">Email <input class="form-control" type="email" name="email" value="{{ old('email') }}" required></label>
    <label class="form-label w-100">Password <input class="form-control" type="password" name="password" required></label>
    <button class="btn btn-primary w-100">Masuk</button>
    @unless ($isAdmin) <p class="mt-3">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p> @endunless
</form>
@endsection
