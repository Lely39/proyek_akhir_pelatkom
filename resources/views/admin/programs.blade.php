@extends('layouts.app')
@section('content')
<h1>Kelola program</h1>
<a class="btn btn-primary mb-3" href="{{ route('admin.programs.create') }}">Tambah program</a>
<div class="sheet table-responsive"><table class="table datatable">
    <thead><tr><th>Nama</th><th>Jenjang</th><th>Harga</th><th>Kuota</th><th>Aksi</th></tr></thead>
    <tbody>
    @foreach ($programs as $program)
        <tr>
            <td>{{ $program->nama }}</td><td>{{ $program->jenjang }}</td><td>Rp{{ number_format($program->harga, 0, ',', '.') }}</td><td>{{ $program->kuota }}</td>
            <td class="d-flex gap-2">
                <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.programs.edit', $program) }}">Ubah</a>
                <form method="post" action="{{ route('admin.programs.destroy', $program) }}" data-confirm="Hapus program ini?">
                    @csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button>
                </form>
            </td>
        </tr>
    @endforeach
</tbody></table></div>
@endsection
