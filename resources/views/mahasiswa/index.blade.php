@extends('layouts.app')
@section('title', 'Data Mahasiswa')
@section('content')
<div class="row g-4">
  <div class="col-lg-4"><div class="kartu">
    <strong>Tambah Mahasiswa</strong><div class="bar"><i></i></div>
    <form method="POST" action="{{ route('mahasiswa.store') }}" class="vstack gap-2">@csrf
      <input name="nim" class="form-control" placeholder="NIM" value="{{ old('nim') }}">
      <input name="nama" class="form-control" placeholder="Nama" value="{{ old('nama') }}">
      <input name="prodi" class="form-control" placeholder="Program Studi" value="{{ old('prodi') }}">
      <button class="btn btn-dark text-white">Simpan</button>
    </form>
  </div></div>
  <div class="col-lg-8"><div class="kartu putih">
    <form method="GET" action="{{ route('mahasiswa.index') }}" class="d-flex gap-2 mb-3">
      <input name="q" value="{{ $q ?? '' }}" class="form-control" placeholder="Cari nama, NIM, atau prodi">
      <button class="btn btn-dark text-white">Cari</button>
      @if(filled($q ?? null))<a href="{{ route('mahasiswa.index') }}" class="btn btn-outline-dark" style="border-radius:14px">Reset</a>@endif
    </form>
    <table class="table align-middle"><thead><tr><th>NIM</th><th>Nama</th><th>Prodi</th><th>IPK</th><th></th></tr></thead><tbody>
    @forelse($items as $m)
      <tr><td>{{ $m->nim }}</td><td>{{ $m->nama }}</td><td>{{ $m->prodi }}</td><td><strong>{{ number_format($m->ipk(), 2) }}</strong></td>
      <td class="text-nowrap"><a href="{{ route('mahasiswa.edit', $m) }}" class="btn btn-sm btn-dark text-white me-1">Edit</a><form class="d-inline" method="POST" action="{{ route('mahasiswa.destroy', $m) }}" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-dark">Hapus</button></form></td></tr>
    @empty <tr><td colspan="5" class="text-muted">{{ filled($q ?? null) ? 'Tidak ada hasil yang cocok.' : 'Belum ada data.' }}</td></tr>
    @endforelse
    </tbody></table>
  </div></div>
</div>
@endsection
