@extends('layouts.app')
@section('title', 'Edit Mata Kuliah')
@section('content')
<div class="kartu" style="max-width:460px">
  <strong>Ubah data</strong><div class="bar"><i></i></div>
  <form method="POST" action="{{ route('matakuliah.update', $m) }}" class="vstack gap-2">@csrf @method('PUT')
    <input name="kode" class="form-control" placeholder="Kode" value="{{ old('kode', $m->kode) }}">
    <input name="nama" class="form-control" placeholder="Nama mata kuliah" value="{{ old('nama', $m->nama) }}">
    <input name="sks" type="number" class="form-control" placeholder="SKS" value="{{ old('sks', $m->sks) }}">
    <button class="btn btn-dark text-white">Simpan Perubahan</button>
    <a href="{{ route('matakuliah.index') }}" class="btn btn-outline-dark" style="border-radius:14px">Batal</a>
  </form>
</div>
@endsection
