@extends('layouts.app')
@section('title', 'Mata Kuliah')
@section('content')
<div class="row g-4">
  <div class="col-lg-4"><div class="kartu">
    <strong>Tambah Mata Kuliah</strong><div class="bar"><i></i></div>
    <form method="POST" action="{{ route('matakuliah.store') }}" class="vstack gap-2">@csrf
      <input name="kode" class="form-control" placeholder="Kode" value="{{ old('kode') }}">
      <input name="nama" class="form-control" placeholder="Nama mata kuliah" value="{{ old('nama') }}">
      <input name="sks" type="number" class="form-control" placeholder="SKS" value="{{ old('sks') }}">
      <button class="btn btn-dark text-white">Simpan</button>
    </form>
  </div></div>
  <div class="col-lg-8"><div class="kartu putih">
    <table class="table align-middle"><thead><tr><th>Kode</th><th>Nama</th><th>SKS</th><th></th></tr></thead><tbody>
    @forelse($items as $m)
      <tr><td>{{ $m->kode }}</td><td>{{ $m->nama }}</td><td>{{ $m->sks }}</td>
      <td class="text-nowrap"><a href="{{ route('matakuliah.edit', $m) }}" class="btn btn-sm btn-dark text-white me-1">Edit</a><form class="d-inline" method="POST" action="{{ route('matakuliah.destroy', $m) }}" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-dark">Hapus</button></form></td></tr>
    @empty <tr><td colspan="4" class="text-muted">Belum ada data.</td></tr>
    @endforelse
    </tbody></table>
  </div></div>
</div>
@endsection
