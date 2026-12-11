<!DOCTYPE html>
<html lang="id">
<head><link rel="icon" type="image/png" href="{{ asset('images/Logo sinar sejahtera.png') }}">

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Toko Listrik Sinar Sejahtera</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,800&family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
:root{
  box-sizing:border-box;
  padding-top:env(safe-area-inset-top,0px);
  padding-bottom:env(safe-area-inset-bottom,0px);
  --blue-primary:#082653;
  --blue-hover:#061c3d;
  --blue-glow:rgba(8, 38, 83,0.25);
  --red-primary:#991B1B;
  --red-hover:#7F1D1D;
  --red-glow:rgba(153, 27, 27,0.35);
  --orange:#991B1B;
  --ink:#082653;
  --panel:#FFFFFF;--surface:#FFFFFF;--text:#082653;--muted:#5B616E;--line:#E2E8F0;--field:#F8FAFC;
  --err:#D14343;--err-bg:#FCE9E9;--ok:#1F9D63;--ok-bg:#E3F6EC;
  --font-display:"Bricolage Grotesque","Segoe UI",system-ui,sans-serif;
  --font-body:"Instrument Sans","Segoe UI",system-ui,sans-serif;
}
*,*::before,*::after{box-sizing:border-box}
body{
  margin:0;
  font-family:var(--font-body);
  color:var(--text);
  background:#FFFFFF;
}
button,input{font-family:inherit}
:focus-visible{outline:3px solid var(--blue-primary);outline-offset:3px;border-radius:12px}

/* Shell dengan latar belakang foto toko fisik (sedikit buram) */
.shell{
  min-height:100dvh;
  display:flex;
  align-items:center;
  justify-content:center;
  padding:36px 18px;
  position:relative;
  overflow:hidden;
  background-color:#060B16;
}
.shell::before{
  content:"";
  position:fixed;
  inset:0;
  background-image:url("{{ asset('images/bg-toko-login.jpg') }}?v={{ time() }}");
  background-size:cover;
  background-position:center center;
  background-repeat:no-repeat;
  filter:blur(3.5px);
  transform:scale(1.05);
  z-index:0;
}
.shell::after{
  content:"";
  position:fixed;
  inset:0;
  background:linear-gradient(90deg, rgba(6, 11, 22, 0.22) 0%, rgba(8, 38, 83, 0.34) 55%, rgba(6, 11, 22, 0.56) 100%);
  z-index:1;
}

/* Brand & Portal Header */
.brand-header{
  display:flex;
  flex-direction:column;
  align-items:center;
  text-align:center;
  margin-bottom:22px;
  width:100%;
}
.brandbox{
  display:inline-flex;
  align-items:center;
  justify-content:center;
  gap:16px;
  margin-bottom:14px;
}
.brand-logo-emblem{
  width:64px;
  height:64px;
  flex-shrink:0;
  display:block;
}
.brand-sub-title{
  font-family:var(--font-body);
  font-weight:800;
  font-size:.78rem;
  color:var(--blue-primary);
  letter-spacing:.08em;
  text-transform:uppercase;
  margin-bottom:3px;
  line-height:1.2;
}
.brand-name{
  font-family:var(--font-display);
  font-weight:800;
  font-size:1.85rem;
  letter-spacing:-.02em;
  line-height:1;
  white-space:nowrap;
}
.brand-name .brand-sinar,
.brand-name .brand-sejahtera{color:#991B1B}

/* Identitas Toko & Portal Internal */
.portal-identity{
  display:flex;
  flex-direction:column;
  align-items:center;
  text-align:center;
  gap:4px;
  padding:10px 18px;
  background:#F8FAFC;
  border:1px solid #E2E8F0;
  border-radius:14px;
  width:100%;
  box-sizing:border-box;
}
.portal-title{
  font-family:var(--font-body);
  font-weight:800;
  font-size:.82rem;
  letter-spacing:.04em;
  color:#082653;
  text-transform:uppercase;
  line-height:1.3;
  white-space:nowrap;
  max-width:100%;
}
.portal-subtitle{
  font-family:var(--font-body);
  font-weight:500;
  font-size:.85rem;
  color:#64748B;
  line-height:1.2;
}

/* Card Form */
.main{width:100%;max-width:470px;display:flex;justify-content:center;position:relative;z-index:2}
.card{
  width:100%;
  max-width:470px;
  background:rgba(255, 255, 255, 0.96);
  backdrop-filter:blur(20px);
  -webkit-backdrop-filter:blur(20px);
  border:1.5px solid rgba(255, 255, 255, 0.85);
  border-radius:28px;
  padding:34px 30px;
  box-shadow:0 30px 80px -15px rgba(0, 0, 0, 0.6), 0 0 0 1px rgba(255, 255, 255, 0.4);
}
.card h1{
  font-family:var(--font-display);
  font-weight:800;
  font-size:clamp(1.9rem,4.5vw,2.4rem);
  letter-spacing:-.03em;
  line-height:1.15;
  margin:0;
  text-align:center;
  color:#082653;
}
.card h1 span{color:var(--blue-primary)}
.lead{
  color:var(--muted);
  line-height:1.6;
  margin:12px 0 24px;
  text-align:center;
  font-size:.95rem;
}

.banner{display:none;border-radius:14px;padding:12px 16px;font-weight:600;font-size:.92rem;margin-bottom:18px;line-height:1.45}
.banner.on{display:block}
.banner.err{background:var(--err-bg);color:var(--err);border:1px solid #fed7d7}
.banner.ok{background:var(--ok-bg);color:var(--ok);border:1px solid #c6f6d5}

.f{margin-bottom:18px}
.row{display:flex;justify-content:space-between;align-items:baseline;gap:10px;margin-bottom:8px}
label{font-weight:600;font-size:.9rem;color:#082653}
.forgot{color:var(--blue-primary);font-weight:600;font-size:.88rem;text-decoration:none}
.forgot:hover{text-decoration:underline}
.box{position:relative;display:flex;align-items:center;background:var(--field);border:2px solid var(--line);border-radius:16px;transition:border-color .15s,box-shadow .15s}
.box:focus-within{border-color:var(--blue-primary);box-shadow:0 0 0 5px rgba(8, 38, 83,.15);background:#ffffff}
.box>svg{width:20px;height:20px;margin-left:16px;color:var(--muted);flex:none}
.box input{flex:1;min-width:0;border:0;outline:0;background:transparent;color:var(--text);font-size:1.02rem;font-weight:500;padding:16px 14px}
.box input::placeholder{color:var(--muted);opacity:.75}
.box input[type="password"]::-ms-reveal,
.box input[type="password"]::-ms-clear,
.box input::-webkit-credentials-auto-fill-button{display:none !important;visibility:hidden;pointer-events:none}
.eye{cursor:pointer;border:0;background:transparent;color:var(--muted);width:48px;height:48px;display:grid;place-items:center;border-radius:12px;margin-right:2px}
.eye svg{width:21px;height:21px}
.eye:hover{color:var(--text)}
.f.bad .box{border-color:var(--err);background:#fff5f5}
.msg{display:none;color:var(--err);font-size:.84rem;font-weight:500;margin-top:6px}
.f.bad .msg{display:block}
.caps{display:none;color:#7F1D1D;font-size:.84rem;font-weight:600;margin-top:6px}
.caps.on{display:block}

.meta{display:flex;justify-content:space-between;align-items:center;gap:12px;margin:4px 0 22px}
.chk{display:flex;align-items:center;gap:10px;cursor:pointer;font-weight:500;color:var(--muted);font-size:.92rem}
.chk input{position:absolute;opacity:0;width:0;height:0}
.chk span{width:22px;height:22px;border-radius:7px;border:2px solid var(--line);background:var(--field);display:grid;place-items:center;transition:all .15s;flex:none}
.chk span svg{width:14px;height:14px;color:#ffffff;opacity:0}
.chk input:checked+span{background:var(--blue-primary);border-color:var(--blue-primary)}
.chk input:checked+span svg{opacity:1}
.chk input:focus-visible+span{outline:3px solid var(--blue-primary);outline-offset:3px}
.did{font-family:ui-monospace,"SFMono-Regular",Menlo,Consolas,monospace;font-size:.82rem;color:var(--muted)}

.go{
  cursor:pointer;width:100%;display:flex;align-items:center;justify-content:center;gap:10px;border:0;border-radius:18px;
  background:linear-gradient(135deg, #B91C1C, #991B1B);
  color:#FFFFFF;
  font:700 1.05rem var(--font-body);
  padding:18px;
  white-space:nowrap;
  box-shadow:0 16px 32px -12px rgba(153, 27, 27,.55);
  transition:filter .15s,transform .15s,box-shadow .15s;
}
.go:hover{filter:brightness(1.05);box-shadow:0 20px 36px -10px rgba(153, 27, 27,.75)}
.go:active{transform:translateY(1px)}
.go svg{width:20px;height:20px}
.go[disabled]{cursor:progress;filter:saturate(.7)}
.spin{display:none;width:20px;height:20px;border-radius:50%;border:3px solid rgba(255,255,255,.35);border-top-color:#ffffff;animation:sp .7s linear infinite}
.go.load .spin{display:block}.go.load .arr{display:none}
@keyframes sp{to{transform:rotate(360deg)}}
.foot{margin:26px 0 0;text-align:center;color:var(--muted);font-size:.86rem;line-height:1.5}
.foot a{color:var(--blue-primary);font-weight:700;text-decoration:none}
.foot a:hover{text-decoration:underline}

@media (max-width:900px){
  .shell{justify-content:center;padding:24px 16px}
}
@media (max-width:640px){
  .shell{
    min-height:100svh;
    align-items:flex-start;
    padding:18px 14px 28px;
    overflow-y:auto;
  }
}
@media (max-width:480px){
  .shell{padding:14px 12px 24px}
  .card{padding:20px 16px;border-radius:22px}
  .brand-header{margin-bottom:14px}
  .brandbox{gap:11px;margin-bottom:10px;max-width:100%}
  .brand-logo-emblem{width:46px;height:46px}
  .brand-sub-title{font-size:.66rem;letter-spacing:.07em;margin-bottom:2px}
  .brand-name{font-size:clamp(1.12rem,5.1vw,1.45rem)}
  .portal-identity{padding:8px 10px;gap:3px;border-radius:12px}
  .portal-title{font-size:clamp(8.5px,2.45vw,.72rem);letter-spacing:.02em}
  .portal-subtitle{font-size:.72rem}
  .card h1{font-size:clamp(1.38rem,6.2vw,1.7rem)}
  .lead{font-size:.82rem;line-height:1.48;margin:8px 0 16px}
  .f{margin-bottom:14px}
  label,.forgot{font-size:.82rem}
  .box{border-radius:14px}
  .box>svg{width:18px;height:18px;margin-left:12px}
  .box input{font-size:16px;padding:13px 12px}
  .eye{width:42px;height:42px}
  .meta{margin:2px 0 16px}
  .chk{font-size:.82rem;gap:8px}
  .chk span{width:20px;height:20px}
  .did{font-size:.74rem}
  .go{font-size:clamp(.84rem,3.6vw,.95rem);padding:14px 16px;gap:8px;border-radius:15px}
  .go svg{width:18px;height:18px;flex-shrink:0}
  .foot{font-size:.78rem;margin:18px 0 0}
}
@media (prefers-reduced-motion:reduce){.spin{animation-duration:2s}}
</style>
</head>
<body>
<div class="shell">

  <main class="main">
    <div class="card">
      
      <!-- Brand & Portal Info -->
      <div class="brand-header">
        <div class="brandbox">
          <!-- Logo Squircle Penuh & Presisi (Hitam + Outline Oranye) -->
          <svg width="64" height="64" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" class="brand-logo-emblem" aria-label="Logo Sinar Sejahtera">
            <defs>
              <filter id="elvoraGlow" x="-20%" y="-20%" width="140%" height="140%">
                <feDropShadow dx="0" dy="3" stdDeviation="4" flood-color="#D4AF37" flood-opacity="0.32"/>
              </filter>
            </defs>
            <rect x="3" y="3" width="58" height="58" rx="18" ry="18" fill="#7F1D1D" stroke="#D4AF37" stroke-width="3.2" filter="url(#elvoraGlow)"/>
            <path d="M35 14L20 34H31L28 50L44 28H32.5L35 14Z" fill="none" stroke="#D4AF37" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
          <div style="display:flex; flex-direction:column; align-items:flex-start; text-align:left;">
            <div class="brand-sub-title">TOKO LISTRIK</div>
            <div class="brand-name"><span class="brand-sinar">SINAR</span> <span class="brand-sejahtera">SEJAHTERA</span></div>
          </div>
        </div>

        <div class="portal-identity">
          <div class="portal-title">PORTAL INTERNAL <span style="color:var(--blue-primary); font-weight:800;">TOKO LISTRIK</span> <span style="color:#991B1B; font-weight:800;">SINAR SEJAHTERA</span></div>
          <div class="portal-subtitle">Jl. Bau Massepe, Parepare</div>
        </div>
      </div>

      <h1>Selamat datang<span> Owner</span></h1>
      <p class="lead">Masukkan akun terdaftar untuk membuka dashboard kasir, rekonsiliasi omzet, dan kontrol inventaris gudang.</p>

      @if (session('error') || $errors->any())
        <div class="banner err on" id="errBox" role="alert">
          {{ session('error') ?? $errors->first() }}
        </div>
      @else
        <div class="banner err" id="errBox" role="alert"></div>
      @endif

      @if (session('status') || session('success'))
        <div class="banner ok on" id="okBox" role="status">
          {{ session('status') ?? session('success') }}
        </div>
      @else
        <div class="banner ok" id="okBox" role="status"></div>
      @endif

      <form id="form" action="{{ route('login.post') }}" method="POST" autocomplete="off" novalidate>
        @csrf

        <div class="f @if($errors->has('username') || session('error_type') === 'username') bad @endif" id="f-user">
          <div class="row"><label for="user">Username</label></div>
          <div class="box">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>
            <input id="user" name="username" value="{{ old('username') }}" autocomplete="off" autocapitalize="none" spellcheck="false" placeholder="Masukkan Username" autofocus required>
          </div>
          <div class="msg">{{ $errors->first('username') ?? 'Username wajib diisi.' }}</div>
        </div>

        <div class="f @if($errors->has('password') || session('error_type') === 'password') bad @endif" id="f-pass">
          <div class="row">
            <label for="pass">Password</label>
            <a class="forgot" href="{{ route('password.request') }}">Lupa password?</a>
          </div>
          <div class="box">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="11" width="16" height="10" rx="2.5"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/></svg>
            <input id="pass" name="password" type="password" value="" autocomplete="new-password" placeholder="Masukkan Password" required>
            <button class="eye" id="eye" type="button" aria-label="Tampilkan Pasword" aria-pressed="false">
              <svg id="eyeI" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
            </button>
          </div>
          <div class="msg">{{ $errors->first('password') ?? 'Password wajib diisi.' }}</div>
          <div class="caps" id="caps">Caps Lock sedang aktif.</div>
        </div>

        <div class="meta">
          <label class="chk">
            <input type="checkbox" id="remember" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
            <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg></span>
            Ingat perangkat ini
          </label>
        </div>

        <button class="go" id="go" type="submit">
          <span id="goT">Masuk ke Dashboard Owner</span>
          <svg class="arr" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
          <span class="spin" aria-hidden="true"></span>
        </button>
      </form>

      <p class="foot">Halaman ini khusus pemilik toko. Pelanggan bisa melihat produk di <a href="{{ url('/') }}">Halaman publik</a>.</p>
    </div>
  </main>
</div>

<script>
var $ = function(id) { return document.getElementById(id); };

// Pastikan username & kata sandi tetap kosong saat halaman dibuka (cegah autofill otomatis browser)
// dan langsung fokus ke kolom username tanpa menggeser posisi logo/header
function focusUsernameField() {
  var u = $('user');
  if (!u) return;
  try {
    u.focus({ preventScroll: true });
  } catch (err) {
    u.focus();
  }
}

document.addEventListener('DOMContentLoaded', focusUsernameField);

window.addEventListener('pageshow', function() {
  @if(!old('username'))
    if ($('user')) $('user').value = '';
  @endif
  if ($('pass')) $('pass').value = '';
  focusUsernameField();
});
var EYE_ON = '<path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>';
var EYE_OFF = '<path d="M3 3l18 18M10.6 5.1A10 10 0 0 1 12 5c6.4 0 10 7 10 7a17 17 0 0 1-3.2 4.1M6.5 6.6C3.6 8.4 2 12 2 12s3.6 7 10 7a9.8 9.8 0 0 0 4.4-1M9.9 9.9a3 3 0 0 0 4.2 4.2"/>';

$('eye').addEventListener('click', function() {
  var show = $('pass').type === 'password';
  $('pass').type = show ? 'text' : 'password';
  $('eyeI').innerHTML = show ? EYE_OFF : EYE_ON;
  this.setAttribute('aria-pressed', show);
  this.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
});

$('pass').addEventListener('keyup', function(e) {
  $('caps').classList.toggle('on', !!(e.getModifierState && e.getModifierState('CapsLock')));
});
$('pass').addEventListener('blur', function() {
  $('caps').classList.remove('on');
});

['user', 'pass'].forEach(function(id) {
  $(id).addEventListener('input', function() {
    $('f-' + id).classList.remove('bad');
    var errBox = $('errBox');
    if (errBox) errBox.classList.remove('on');
  });
});

$('form').addEventListener('submit', function(e) {
  var u = $('user').value.trim();
  var p = $('pass').value;
  var bad = null;

  $('f-user').classList.toggle('bad', !u);
  $('f-pass').classList.toggle('bad', !p);

  if (!u) bad = 'user';
  else if (!p) bad = 'pass';

  if (bad) {
    e.preventDefault();
    $(bad).focus();
    return;
  }

  // Feedback animasi tombol saat login diproses
  var b = $('go');
  b.disabled = true;
  b.classList.add('load');
  $('goT').textContent = 'Memeriksa akun...';

  // Biarkan form POST ke backend Laravel secara normal
});
</script>
</body>
</html>
