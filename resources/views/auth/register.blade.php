@extends('layouts.app')
@section('content')
<form method="post" action="{{ route('register.process') }}" class="sheet sheet-sm mx-auto">
    @csrf
    <h1 class="h3">Daftar akun siswa</h1>
    @foreach (['name' => ['Nama', 'text'], 'email' => ['Email', 'email'], 'password' => ['Password (min. 8)', 'password'], 'password_confirmation' => ['Ulangi password', 'password']] as $field => [$label, $type])
        <label class="form-label w-100">{{ $label }} <input class="form-control" type="{{ $type }}" name="{{ $field }}" value="{{ $type === 'password' ? '' : old($field) }}" required></label>
    @endforeach
    <button class="btn btn-primary w-100">Daftar</button>
</form>
@endsection
