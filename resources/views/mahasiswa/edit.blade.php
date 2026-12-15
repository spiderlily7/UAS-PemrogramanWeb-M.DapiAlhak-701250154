@extends('layouts.app')
@section('title', 'Edit Mahasiswa')
@section('content')
<div class="kartu" style="max-width:460px">
  <strong>Ubah data</strong><div class="bar"><i></i></div>
  <form method="POST" action="{{ route('mahasiswa.update', $m) }}" class="vstack gap-2">@csrf @method('PUT')
    <input name="nim" class="form-control" placeholder="NIM" value="{{ old('nim', $m->nim) }}">
    <input name="nama" class="form-control" placeholder="Nama" value="{{ old('nama', $m->nama) }}">
    <input name="prodi" class="form-control" placeholder="Program Studi" value="{{ old('prodi', $m->prodi) }}">
    <button class="btn btn-dark text-white">Simpan Perubahan</button>
    <a href="{{ route('mahasiswa.index') }}" class="btn btn-outline-dark" style="border-radius:14px">Batal</a>
  </form>
</div>
@endsection
