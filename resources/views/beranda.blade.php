<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Akademika</title>
<style>
*{box-sizing:border-box}
body{margin:0;background:#dde0e0;color:#222;font-family:"Helvetica Neue",Helvetica,Arial,sans-serif;padding:56px 24px}
.card{max-width:1060px;margin:0 auto;background:#fff;border-radius:22px;padding:26px 44px 40px;box-shadow:0 34px 44px -26px rgba(0,0,0,.35)}
nav{display:grid;grid-template-columns:1fr auto 1fr;align-items:center;gap:16px}
.logo{font-weight:700;font-size:20px;color:#222;text-decoration:none}
.links{display:flex;gap:34px;font-size:13px;font-weight:600}
.links a{color:#333;text-decoration:none;padding-bottom:2px}
.links a.on{text-decoration:underline;text-underline-offset:4px}
.links a:hover{text-decoration:underline;text-underline-offset:4px}
.ico{justify-self:end;display:flex;color:#333}
.ico svg{width:22px;height:22px}
.hero{display:grid;grid-template-columns:1fr 1fr;align-items:center;gap:40px;min-height:420px;margin-top:8px}
.hero svg{width:100%;max-width:440px;height:auto;justify-self:center}
h1{font-size:clamp(26px,3vw,34px);line-height:1.2;margin:0 0 18px;font-weight:700;letter-spacing:-.01em}
.hero p{font-size:14px;line-height:1.6;color:#555;margin:0 0 24px;max-width:340px}
.btn{display:inline-block;border:1px solid #444;border-radius:999px;padding:7px 24px;font-size:13px;color:#222;text-decoration:none;transition:.18s}
.btn:hover{background:#1c1c1e;color:#fff}
.btn:focus-visible,.links a:focus-visible{outline:2px solid #222;outline-offset:3px}
.s{fill:#fff;stroke:#1b1b1b;stroke-width:2.2;stroke-linecap:round;stroke-linejoin:round}
.d{fill:#1b1b1b;stroke:#1b1b1b;stroke-width:2.2;stroke-linejoin:round}
.l{fill:none;stroke:#1b1b1b;stroke-width:2.2;stroke-linecap:round;stroke-linejoin:round}
@media(max-width:760px){body{padding:0}.card{border-radius:0;padding:20px}nav{grid-template-columns:1fr auto}.links{grid-column:1/-1;order:3;gap:20px;flex-wrap:wrap}.hero{grid-template-columns:1fr;gap:8px}.hero svg{max-width:320px}}
</style>
</head>
<body>
<div class="card">
  <nav>
    <a href="{{ route('beranda') }}" class="logo">Akademika.</a>
    <div class="links">
      <a href="{{ route('beranda') }}" class="on">Beranda</a>
      <a href="{{ route('mahasiswa.index') }}">Mahasiswa</a>
      <a href="{{ route('matakuliah.index') }}">Mata Kuliah</a>
      <a href="{{ route('nilai.index') }}">Nilai</a>
    </div>
    <a href="{{ route('nilai.index') }}" class="ico" aria-label="Buka dashboard" title="Dashboard">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/></svg>
    </a>
  </nav>

  <section class="hero">
    <svg viewBox="0 0 420 380" role="img" aria-label="Ilustrasi mahasiswa kewalahan dikelilingi kertas nilai yang beterbangan">
      <defs>
        <g id="kertas"><path class="s" d="M0 0H30L40 10V56H0Z"/><path class="l" d="M30 0V10H40M7 24H33M7 33H33M7 42H22"/></g>
        <g id="kertasA"><path class="s" d="M0 0H30L40 10V56H0Z"/><path class="l" d="M30 0V10H40M8 44H32"/><text x="20" y="36" text-anchor="middle" font-family="Helvetica,Arial,sans-serif" font-size="22" font-weight="700" fill="#1b1b1b">A</text></g>
      </defs>
      <use href="#kertas" transform="translate(52 66) rotate(-18)"/>
      <use href="#kertasA" transform="translate(262 28) rotate(14)"/>
      <use href="#kertas" transform="translate(326 134) rotate(-8)"/>
      <use href="#kertasA" transform="translate(30 178) rotate(10)"/>
      <use href="#kertas" transform="translate(318 246) rotate(-22)"/>
      <use href="#kertas" transform="translate(118 14) rotate(8)"/>
      <path class="l" d="M168 80l-9-6M156 100l-10-2M252 82l9-6M266 62l8-8M178 62l-4-9M244 60l4-9"/>
      <path class="l" d="M300 120l8 3M60 150l8 2M290 215l7 5"/>

      <!-- tumpukan buku -->
      <rect class="s" x="38" y="352" width="100" height="20" rx="2"/><path class="l" d="M48 352v20M126 352v20"/>
      <rect class="d" x="46" y="334" width="86" height="18" rx="2"/><path d="M58 343h30" stroke="#fff" stroke-width="2" stroke-linecap="round"/>
      <rect class="s" x="42" y="318" width="92" height="16" rx="2" transform="rotate(-3 88 326)"/>

      <!-- tubuh -->
      <path class="d" d="M172 250H248L274 372H216L210 298L204 372H146Z"/>
      <path class="l" stroke="#fff" d="M210 298L204 372" opacity=".0"/>
      <path class="s" d="M182 166Q210 180 238 166L248 256H172Z"/>
      <path class="l" d="M198 168L210 188L222 168M210 188V254"/>
      <path class="d" d="M172 248H248V258H172Z"/>

      <!-- lengan terangkat -->
      <path class="l" stroke-width="17" d="M186 178L152 152L146 110"/>
      <path class="l" stroke="#fff" stroke-width="12.6" d="M186 178L152 152L146 110"/>
      <path class="l" stroke-width="17" d="M234 178L268 152L274 110"/>
      <path class="l" stroke="#fff" stroke-width="12.6" d="M234 178L268 152L274 110"/>
      <circle class="s" cx="145" cy="98" r="9"/><path class="l" d="M138 88L135 78M145 87V75M152 88L155 78"/>
      <circle class="s" cx="275" cy="98" r="9"/><path class="l" d="M268 88L265 78M275 87V75M282 88L285 78"/>

      <!-- kepala -->
      <path class="l" d="M202 146V166M218 146V166"/>
      <circle class="s" cx="210" cy="121" r="27"/>
      <path class="d" d="M183 117Q182 90 210 90Q238 90 237 117Q224 104 210 105Q196 104 183 117Z"/>
      <circle class="l" cx="200" cy="124" r="8"/><circle class="l" cx="220" cy="124" r="8"/><path class="l" d="M208 123H212M192 123L184 120M228 123L236 120"/>
      <circle cx="200" cy="124" r="1.8" fill="#1b1b1b"/><circle cx="220" cy="124" r="1.8" fill="#1b1b1b"/>
      <ellipse class="l" cx="210" cy="142" rx="4" ry="5"/>
    </svg>

    <div>
      <h1>Nilai tercatat rapi,<br>tanpa kertas berserakan.</h1>
      <p>Catat nilai tugas, UTS, dan UAS. Grade, status kelulusan, dan IPK dihitung otomatis.</p>
      <a href="{{ route('nilai.index') }}" class="btn">Masuk ke Dashboard</a>
    </div>
  </section>
</div>
</body>
</html>
