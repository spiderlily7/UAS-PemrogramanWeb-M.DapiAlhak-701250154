<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title') - Akademika</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
:root{--ink:#111;--dark:#1c1c1e;--muted:#a8a8a8;--card:#f3f3f3;--line:#ededed}
body{background:#dce4ea;font-family:"DM Sans",system-ui,sans-serif;color:var(--ink);padding:40px}
.app{background:#fff;display:flex;min-height:85vh;border-radius:4px;overflow:hidden}
.side{width:200px;padding:28px 24px;border-right:1px solid var(--line);background:linear-gradient(#fff,#fafafa)}
.side a{display:block;color:var(--muted);text-decoration:none;font-size:13px;font-weight:500;margin-bottom:28px}
.side a.on{color:var(--ink);font-weight:600}
.main{flex:1;padding:32px 48px}
h1{font-size:34px;font-weight:700;letter-spacing:-.02em}
.kartu{background:var(--card);border-radius:24px;padding:22px}
.kartu.putih{background:#fff;box-shadow:0 12px 32px rgba(0,0,0,.08)}
.bar{height:4px;border-radius:9px;background:#dadada;margin:10px 0 16px}.bar i{display:block;height:100%;width:38%;background:var(--ink);border-radius:9px}
.btn-dark{background:var(--dark);border:0;border-radius:14px;font-weight:600;padding:10px 22px}
.form-control,.form-select{border-radius:12px;font-size:13px}
table{font-size:13px}
@media(max-width:768px){body{padding:0}.app{flex-direction:column}.side{width:100%;display:flex;gap:20px;padding:16px}.side a{margin:0}.main{padding:20px}}
</style>
</head>
<body>
<div class="app">
  <aside class="side">
    <a href="{{ route('beranda') }}" class="d-block mb-5" style="color:var(--ink);font-size:20px;font-weight:700;margin-bottom:0">Akademika<span class="text-muted">.</span></a>
    <a href="{{ route('nilai.index') }}" class="{{ request()->is('nilai*') ? 'on' : '' }}">Nilai</a>
    <a href="{{ route('mahasiswa.index') }}" class="{{ request()->is('mahasiswa*') ? 'on' : '' }}">Mahasiswa</a>
    <a href="{{ route('matakuliah.index') }}" class="{{ request()->is('matakuliah*') ? 'on' : '' }}">Mata Kuliah</a>
  </aside>
  <main class="main">
    <h1 class="mb-4">@yield('title')</h1>
    @if(session('ok'))<div class="alert alert-dark py-2">{{ session('ok') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger py-2">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
    @yield('content')
  </main>
</div>
</body>
</html>
