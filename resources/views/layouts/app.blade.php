<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title') - Akademika</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
:root{--ink:#111;--dark:#1c1c1e;--muted:#a8a8a8;--card:#f3f3f3;--line:#ededed}
body{background:#dce4ea;font-family:"Helvetica Neue",Helvetica,Arial,sans-serif;color:var(--ink);padding:40px}
.app{background:#fff;display:flex;min-height:85vh;border-radius:4px;overflow:hidden}
.side{width:210px;padding:28px 24px;border-right:1px solid var(--line);background:linear-gradient(#fff,#fafafa);display:flex;flex-direction:column}
.brand{color:var(--ink);font-size:20px;font-weight:700;text-decoration:none;margin-bottom:44px}
.nav-i{display:flex;justify-content:space-between;align-items:center;color:var(--muted);text-decoration:none;font-size:13px;font-weight:500;margin-bottom:26px}
.nav-i.on{color:var(--ink);font-weight:600}
.nav-i svg{width:16px;height:16px;fill:none;stroke:currentColor;stroke-width:1.6;stroke-linecap:round;stroke-linejoin:round}
.tip{margin-top:auto;text-align:center;font-size:11px;color:#8a8a8a;line-height:1.5;padding:18px 0 20px}
.tip svg{width:110px;height:auto;margin-bottom:8px}
.tip .btn{width:100%;font-size:12px}
.me{display:flex;align-items:center;gap:10px;padding-top:16px;border-top:1px solid var(--line)}
.me i{width:32px;height:32px;border-radius:50%;background:var(--dark);flex:none}
.me b{display:block;font-size:12px}.me small{color:var(--muted);font-size:11px}
.main{flex:1;min-width:0;padding:32px 44px}
.head{display:flex;justify-content:space-between;align-items:flex-start;gap:16px;margin-bottom:26px}
h1{font-size:34px;font-weight:700;letter-spacing:-.02em;margin:0}
.sub{color:var(--muted);font-size:14px;margin:6px 0 0}
.back{display:flex;align-items:center;justify-content:center;width:34px;height:34px;border-radius:50%;background:#f1f1f1;color:var(--ink);transition:.18s}
.back:hover{background:var(--dark);color:#fff}
.chip{background:#f1f1f1;border-radius:12px;font-size:12px;padding:7px 14px;white-space:nowrap}
.kartu{background:var(--card);border-radius:24px;padding:22px}
.kartu.putih{background:#fff;box-shadow:0 12px 32px rgba(0,0,0,.08);overflow-x:auto}
.bar{height:4px;border-radius:9px;background:#dadada;margin:10px 0 16px}.bar i{display:block;height:100%;width:38%;background:var(--ink);border-radius:9px}
.btn-dark{background:var(--dark);border:0;border-radius:14px;font-weight:600;padding:10px 22px}
.form-control,.form-select{border-radius:12px;font-size:13px}
table{font-size:13px}
.panel{display:none;width:290px;border-left:1px solid var(--line);padding:30px 26px;background:#fcfcfc}
.panel .lbl{font-size:11px;color:#8a8a8a;text-align:center}
.panel .big{font-size:60px;font-weight:800;letter-spacing:-.03em;text-align:center;line-height:1.1;margin:6px 0 2px}
.panel .note{font-size:10px;color:var(--muted);text-align:center;margin-bottom:18px}
.ghost{display:flex;align-items:center;justify-content:center;gap:8px;background:#fff;border-radius:14px;box-shadow:0 6px 18px rgba(0,0,0,.07);padding:11px;font-size:12px;font-weight:600;color:var(--ink);text-decoration:none;margin-bottom:30px}
.panel h6{font-size:13px;font-weight:700;margin:0 0 14px}
.chart{display:flex;align-items:flex-end;justify-content:space-between;height:150px;border-bottom:1px solid var(--line);padding:0 6px}
.chart div{width:34px;display:flex;flex-direction:column;align-items:center;justify-content:flex-end;height:100%;font-size:10px;color:#777}
.chart i{display:block;width:100%;border-radius:8px 8px 0 0;background:#c9c9c9;margin-top:4px}
.chart i.top{background:var(--dark)}
.xl{display:flex;justify-content:space-between;padding:6px 6px 0;font-size:11px;color:#777}.xl span{width:34px;text-align:center}
.split{height:8px;border-radius:9px;background:#dadada;margin:22px 0 8px;overflow:hidden}.split i{display:block;height:100%;background:var(--dark)}
.legend{display:flex;justify-content:space-between;font-size:11px;color:#777}
@media(min-width:1360px){.panel{display:block}}
@media(max-width:768px){body{padding:0}.app{flex-direction:column}.side{width:100%;flex-direction:row;flex-wrap:wrap;gap:18px;padding:16px}.brand,.nav-i{margin:0}.nav-i svg,.tip,.me{display:none}.main{padding:20px}.head{flex-direction:column}}
</style>
</head>
<body>
@php
  $menu = [
    ['beranda', 'beranda', 'Beranda', '<path d="M3 11l9-8 9 8M5 10v10h5v-6h4v6h5V10"/>'],
    ['nilai.index', 'nilai*', 'Nilai', '<rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4V3h6v1M9 13l2 2 4-4"/>'],
    ['mahasiswa.index', 'mahasiswa*', 'Mahasiswa', '<circle cx="9" cy="8" r="3.2"/><path d="M3 20c0-3.3 2.7-6 6-6s6 2.7 6 6M16 5a3 3 0 010 6M21 20c0-2.6-1.6-4.8-4-5.6"/>'],
    ['matakuliah.index', 'matakuliah*', 'Mata Kuliah', '<path d="M4 5a2 2 0 012-2h13v16H6a2 2 0 00-2 2zM4 19V5M8 7h7"/>'],
  ];
  $maks = max(1, max($ringkas['sebaran']));
  $persenLulus = $ringkas['jumlah'] > 0 ? round($ringkas['lulus'] / $ringkas['jumlah'] * 100) : 0;
@endphp
<div class="app">
  <aside class="side">
    <a href="{{ route('beranda') }}" class="brand">Akademika<span class="text-muted">.</span></a>
    @foreach($menu as [$rute, $pola, $label, $ikon])
      <a href="{{ route($rute) }}" class="nav-i {{ request()->is($pola) ? 'on' : '' }}"><span>{{ $label }}</span><svg viewBox="0 0 24 24">{!! $ikon !!}</svg></a>
    @endforeach

    <div class="tip">
      <svg viewBox="0 0 120 84" role="img" aria-label="Ilustrasi buku nilai">
        <g fill="#fff" stroke="#1b1b1b" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M10 22L58 28V72L10 66Z"/><path d="M62 28L110 22V66L62 72Z"/>
          <path fill="none" d="M18 36L50 40M18 46L50 50M18 56L40 59"/>
          <path fill="none" d="M60 8V16M46 12L50 18M74 12L70 18"/>
        </g>
        <text x="86" y="58" text-anchor="middle" font-family="Helvetica,Arial,sans-serif" font-size="26" font-weight="700" fill="#1b1b1b">A</text>
      </svg>
      <div>Nilai akhir = Tugas 30% + UTS 30% + UAS 40%</div>
      <a href="{{ route('nilai.index') }}" class="btn btn-dark text-white mt-3">Input Nilai</a>
    </div>

    <div class="me"><i></i><div><b>Admin</b><small>Akademik</small></div></div>
  </aside>

  <main class="main">
    <div class="head">
      <div>
        <h1>@yield('title')</h1>
        <p class="sub">Halo, selamat datang kembali!</p>
      </div>
      <div class="d-flex align-items-center gap-2">
        <a href="{{ route('beranda') }}" class="back" aria-label="Kembali ke beranda" title="Kembali ke beranda">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M11 6l-6 6 6 6"/></svg>
        </a>
        <span class="chip">{{ $ringkas['tanggal'] }}</span>
      </div>
    </div>
    @if(session('ok'))<div class="alert alert-dark py-2">{{ session('ok') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger py-2">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
    @yield('content')
  </main>

  <aside class="panel">
    <div class="lbl">Rata-rata nilai akhir</div>
    <div class="big">{{ $ringkas['rata'] }}</div>
    <div class="note">dari {{ $ringkas['jumlah'] }} penilaian</div>
    <a href="{{ route('nilai.index') }}" class="ghost">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>Input nilai baru
    </a>

    <h6>Sebaran grade</h6>
    <div class="chart">
      @foreach($ringkas['sebaran'] as $g => $total)
        <div>{{ $total }}<i class="{{ $total === $maks && $total > 0 ? 'top' : '' }}" style="height:{{ $total > 0 ? max(6, round($total / $maks * 100)) : 3 }}%"></i></div>
      @endforeach
    </div>
    <div class="xl">@foreach($ringkas['sebaran'] as $g => $total)<span>{{ $g }}</span>@endforeach</div>

    <div class="split"><i style="width:{{ $persenLulus }}%"></i></div>
    <div class="legend"><span>Lulus {{ $ringkas['lulus'] }}</span><span>Tidak lulus {{ $ringkas['tidak'] }}</span></div>
  </aside>
</div>
</body>
</html>
