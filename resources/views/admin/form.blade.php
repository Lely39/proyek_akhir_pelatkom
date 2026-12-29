@extends('layouts.app')
@section('content')
{{-- Satu form untuk tambah dan ubah --}}
<form method="post" class="sheet sheet-lg mx-auto" action="{{ $program->exists ? route('admin.programs.update', $program) : route('admin.programs.store') }}">
    @csrf
    @if ($program->exists) @method('PUT') @endif
    <h1 class="h3">{{ $program->exists ? 'Ubah' : 'Tambah' }} program</h1>
    @foreach (['nama' => 'text', 'jadwal' => 'text', 'harga' => 'number', 'kuota' => 'number'] as $field => $type)
        <label class="form-label w-100">{{ ucfirst($field) }} <input class="form-control" type="{{ $type }}" name="{{ $field }}" value="{{ old($field, $program->$field) }}" required></label>
    @endforeach
    <label class="form-label w-100">Jenjang <select class="form-select" name="jenjang">
        @foreach (['SD', 'SMP', 'SMA'] as $jenjang)
            <option @selected(old('jenjang', $program->jenjang) === $jenjang)>{{ $jenjang }}</option>
        @endforeach
    </select></label>
    <label class="form-label w-100">Deskripsi <textarea class="form-control" name="deskripsi" required>{{ old('deskripsi', $program->deskripsi) }}</textarea></label>
    <button class="btn btn-primary">Simpan</button>
</form>
@endsection
