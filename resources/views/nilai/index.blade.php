@extends('layouts.app')
@section('title', 'Input Nilai')
@section('content')
<div class="row g-4">
  <div class="col-lg-4"><div class="kartu">
    <strong>Input Nilai</strong><div class="bar"><i></i></div>
    <form method="POST" action="{{ route('nilai.store') }}" class="vstack gap-2">@csrf
      <select name="mahasiswa_id" class="form-select"><option value="">Pilih mahasiswa</option>
        @foreach($mahasiswas as $m)<option value="{{ $m->id }}" @selected(old('mahasiswa_id') == $m->id)>{{ $m->nim }} - {{ $m->nama }}</option>@endforeach
      </select>
      <select name="mata_kuliah_id" class="form-select"><option value="">Pilih mata kuliah</option>
        @foreach($matakuliahs as $k)<option value="{{ $k->id }}" @selected(old('mata_kuliah_id') == $k->id)>{{ $k->kode }} - {{ $k->nama }}</option>@endforeach
      </select>
      <input name="tugas" type="number" step="0.01" class="form-control" placeholder="Tugas (30%)" value="{{ old('tugas') }}">
      <input name="uts" type="number" step="0.01" class="form-control" placeholder="UTS (30%)" value="{{ old('uts') }}">
      <input name="uas" type="number" step="0.01" class="form-control" placeholder="UAS (40%)" value="{{ old('uas') }}">
      <button class="btn btn-dark text-white">Hitung &amp; Simpan</button>
    </form>
  </div></div>
  <div class="col-lg-8"><div class="kartu putih">
    <form method="GET" action="{{ route('nilai.index') }}" class="d-flex gap-2 mb-3">
      <input name="q" value="{{ $q ?? '' }}" class="form-control" placeholder="Cari mahasiswa, mata kuliah, grade, atau status">
      <button class="btn btn-dark text-white">Cari</button>
      @if(filled($q ?? null))<a href="{{ route('nilai.index') }}" class="btn btn-outline-dark" style="border-radius:14px">Reset</a>@endif
    </form>
    <table class="table align-middle"><thead><tr><th>Mahasiswa</th><th>Mata Kuliah</th><th>Akhir</th><th>Grade</th><th>Status</th><th></th></tr></thead><tbody>
    @forelse($items as $n)
      <tr><td>{{ $n->mahasiswa->nama }}</td><td>{{ $n->mataKuliah->nama }}</td><td>{{ $n->nilai_akhir }}</td>
      <td><strong>{{ $n->grade }}</strong></td>
      <td><span class="badge {{ $n->status === 'Lulus' ? 'text-bg-dark' : 'text-bg-light border' }}">{{ $n->status }}</span></td>
      <td class="text-nowrap"><a href="{{ route('nilai.edit', $n) }}" class="btn btn-sm btn-dark text-white me-1">Edit</a><form class="d-inline" method="POST" action="{{ route('nilai.destroy', $n) }}" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-dark">Hapus</button></form></td></tr>
    @empty <tr><td colspan="6" class="text-muted">{{ filled($q ?? null) ? 'Tidak ada hasil yang cocok.' : 'Belum ada nilai.' }}</td></tr>
    @endforelse
    </tbody></table>
  </div></div>
</div>
@endsection
