<!DOCTYPE html>
<html lang="id">
<head><link rel="icon" type="image/png" href="{{ asset('images/Logo sinar sejahtera.png') }}">

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Lupa Sandi | Sinar Sejahtera Parepare</title>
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
  --red-primary:#991B1B;
  --ink:#082653;
  --text:#082653;--muted:#5B616E;--line:#E2E8F0;--field:#F8FAFC;
  --err:#D14343;--err-bg:#FCE9E9;--ok:#1F9D63;--ok-bg:#E3F6EC;
  --font-display:"Bricolage Grotesque","Segoe UI",system-ui,sans-serif;
  --font-body:"Instrument Sans","Segoe UI",system-ui,sans-serif;
}
*,*::before,*::after{box-sizing:border-box}
body{margin:0;font-family:var(--font-body);color:var(--text);background:#FFFFFF}
button,input{font-family:inherit}
:focus-visible{outline:3px solid var(--blue-primary);outline-offset:3px;border-radius:12px}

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
  background-image:url("{{ asset('images/bg-toko-login.jpg') }}?v=3");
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
.brand-header{display:flex;flex-direction:column;align-items:center;text-align:center;margin-bottom:22px;width:100%}
.brandbox{display:inline-flex;align-items:center;justify-content:center;gap:16px;margin-bottom:14px}
.brand-logo-emblem{width:64px;height:64px;flex-shrink:0;display:block}
.brand-sub-title{font-family:var(--font-body);font-weight:800;font-size:.78rem;color:var(--blue-primary);letter-spacing:.08em;text-transform:uppercase;margin-bottom:3px;line-height:1.2}
.brand-name{font-family:var(--font-display);font-weight:800;font-size:1.85rem;letter-spacing:-.02em;line-height:1}
.brand-name .brand-sinar,.brand-name .brand-sejahtera{color:#991B1B}
.portal-identity{display:flex;flex-direction:column;align-items:center;text-align:center;gap:4px;padding:10px 18px;background:#F8FAFC;border:1px solid #E2E8F0;border-radius:14px;width:100%;box-sizing:border-box}
.portal-title{font-family:var(--font-body);font-weight:800;font-size:.82rem;letter-spacing:.04em;color:#082653;text-transform:uppercase;line-height:1.3}
.portal-subtitle{font-family:var(--font-body);font-weight:500;font-size:.85rem;color:#64748B;line-height:1.2}
.main{width:100%;max-width:470px;display:flex;justify-content:center;position:relative;z-index:2}
.card{
  width:100%;max-width:470px;background:rgba(255, 255, 255, 0.96);
  backdrop-filter:blur(20px);-webkit-backdrop-filter:blur(20px);
  border:1.5px solid rgba(255, 255, 255, 0.85);border-radius:28px;padding:34px 30px;
  box-shadow:0 30px 80px -15px rgba(0, 0, 0, 0.6), 0 0 0 1px rgba(255, 255, 255, 0.4);
}
.card h1{font-family:var(--font-display);font-weight:800;font-size:clamp(1.75rem,4.2vw,2.15rem);letter-spacing:-.03em;line-height:1.15;margin:0;text-align:center;color:#082653}
.card h1 span{color:var(--blue-primary)}
.lead{color:var(--muted);line-height:1.6;margin:12px 0 24px;text-align:center;font-size:.94rem}
.banner{display:none;border-radius:14px;padding:12px 16px;font-weight:600;font-size:.9rem;margin-bottom:18px;line-height:1.5}
.banner.on{display:block}
.banner.err{background:var(--err-bg);color:var(--err);border:1px solid #fed7d7}
.banner.ok{background:var(--ok-bg);color:var(--ok);border:1px solid #c6f6d5}
.f{margin-bottom:20px}
.row{display:flex;justify-content:space-between;align-items:baseline;gap:10px;margin-bottom:8px}
label{font-weight:600;font-size:.9rem;color:#082653}
.box{position:relative;display:flex;align-items:center;background:var(--field);border:2px solid var(--line);border-radius:16px;transition:border-color .15s,box-shadow .15s}
.box:focus-within{border-color:var(--blue-primary);box-shadow:0 0 0 5px rgba(8, 38, 83,.15);background:#ffffff}
.box>svg{width:20px;height:20px;margin-left:16px;color:var(--muted);flex:none}
.box input{flex:1;min-width:0;border:0;outline:0;background:transparent;color:var(--text);font-size:1rem;font-weight:500;padding:16px 14px}
.box input::placeholder{color:var(--muted);opacity:.75}
.f.bad .box{border-color:var(--err);background:#fff5f5}
.msg{display:none;color:var(--err);font-size:.84rem;font-weight:500;margin-top:6px}
.f.bad .msg{display:block}
.go{
  cursor:pointer;width:100%;display:flex;align-items:center;justify-content:center;gap:10px;border:0;border-radius:18px;
  background:linear-gradient(135deg, #082653, #061c3d);
  color:#FFFFFF;font:700 1.02rem var(--font-body);padding:17px;
  box-shadow:0 16px 32px -12px rgba(8, 38, 83,.45);
  transition:filter .15s,transform .15s,box-shadow .15s;
}
.go:hover{filter:brightness(1.06);box-shadow:0 20px 36px -10px rgba(8, 38, 83,.55)}
.go:active{transform:translateY(1px)}
.go svg{width:20px;height:20px}
.go[disabled]{cursor:progress;opacity:.8}
.foot{margin:24px 0 0;text-align:center;color:var(--muted);font-size:.88rem;line-height:1.5}
.foot a{color:var(--blue-primary);font-weight:700;text-decoration:none}
.foot a:hover{text-decoration:underline}
@media (max-width:900px){
  .shell{justify-content:center;padding:24px 16px}
}
@media (max-width:480px){
  .shell{padding:16px}
  .card{padding:24px 20px;border-radius:26px}
  .brand-logo-emblem{width:56px;height:56px}
  .brand-name{font-size:1.55rem}
}
</style>
</head>
<body>
<div class="shell">
  <main class="main">
    <div class="card">
      <div class="brand-header">
        <div class="brandbox">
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
          <div class="portal-title">PEMULIHAN AKUN <span style="color:var(--blue-primary); font-weight:800;">PORTAL OWNER</span></div>
          <div class="portal-subtitle">Verifikasi tautan reset sandi melalui email terdaftar</div>
        </div>
      </div>

      <h1>Lupa <span>Kata Sandi?</span></h1>
      <p class="lead">Masukkan alamat email akun yang terdaftar. Kami akan mengirimkan tautan aman untuk mengatur ulang kata sandi Anda.</p>

      @if (session('error') || $errors->any())
        <div class="banner err on" role="alert">
          {{ session('error') ?? $errors->first() }}
        </div>
      @endif

      @if (session('status'))
        <div class="banner ok on" role="status">
          {{ session('status') }}
        </div>
      @endif

      <form id="forgotForm" action="{{ route('password.email') }}" method="POST" novalidate>
        @csrf
        <div class="f @if($errors->has('email')) bad @endif" id="f-email">
          <div class="row"><label for="email">Email terdaftar</label></div>
          <div class="box">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <rect x="3" y="5" width="18" height="14" rx="2.5"/>
              <path d="m3 7 9 6 9-6"/>
            </svg>
            <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" placeholder="contoh: owner@sinarsejahtera.com" required>
          </div>
          <div class="msg">{{ $errors->first('email') ?? 'Alamat email wajib diisi dengan format yang valid.' }}</div>
        </div>

        <button class="go" id="btnSubmitForgot" type="submit">
          <span id="forgotBtnText">Kirim Tautan Reset Sandi</span>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
        </button>
      </form>

      <p class="foot">Sudah ingat kata sandi? <a href="{{ route('login') }}">Kembali ke halaman Login</a></p>
    </div>
  </main>
</div>

<script>
document.getElementById('forgotForm').addEventListener('submit', function() {
  var btn = document.getElementById('btnSubmitForgot');
  var txt = document.getElementById('forgotBtnText');
  if (btn && txt) {
    btn.disabled = true;
    txt.textContent = 'Mengirim tautan...';
  }
});
</script>
</body>
</html>
