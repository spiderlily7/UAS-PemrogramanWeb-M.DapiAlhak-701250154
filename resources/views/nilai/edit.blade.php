@extends('layouts.app')
@section('title', 'Edit Nilai')
@section('content')
<div class="kartu" style="max-width:460px">
  <strong>{{ $n->mahasiswa->nama }}</strong>
  <div class="text-muted small">{{ $n->mataKuliah->kode }} - {{ $n->mataKuliah->nama }}</div>
  <div class="bar"><i></i></div>
  <form method="POST" action="{{ route('nilai.update', $n) }}" class="vstack gap-2">@csrf @method('PUT')
    <input name="tugas" type="number" step="0.01" class="form-control" placeholder="Tugas (30%)" value="{{ old('tugas', $n->tugas) }}">
    <input name="uts" type="number" step="0.01" class="form-control" placeholder="UTS (30%)" value="{{ old('uts', $n->uts) }}">
    <input name="uas" type="number" step="0.01" class="form-control" placeholder="UAS (40%)" value="{{ old('uas', $n->uas) }}">
    <button class="btn btn-dark text-white">Hitung &amp; Simpan Ulang</button>
    <a href="{{ route('nilai.index') }}" class="btn btn-outline-dark" style="border-radius:14px">Batal</a>
  </form>
</div>
@endsection
