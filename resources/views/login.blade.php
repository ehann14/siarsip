<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Masuk | SIARSIP</title>
<link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
<style>
*{box-sizing:border-box}
body{margin:0;min-height:100vh;display:grid;place-items:center;padding:16px;background:#f3f6fc;color:#172036;font-family:'Segoe UI',system-ui,sans-serif}
.kotak{display:grid;width:100%;max-width:860px;background:#fff;border:1px solid #dbe3f2;border-radius:16px;overflow:hidden;box-shadow:0 20px 50px rgba(11,35,103,.12)}
.merek{padding:32px;text-align:center;background:#e8f0fe;border-bottom:4px solid #ffb81c;display:flex;flex-direction:column;justify-content:center;align-items:center}
.merek img{width:120px;height:120px}
h1{margin:12px 0 4px;color:#0b2367;font-size:2rem}
.merek p{margin:0;color:#5b6785}
form{padding:32px}
h2{margin:0 0 20px;color:#0b2367;font-size:1.35rem}
label{display:block;margin-bottom:16px;font-size:.875rem;font-weight:600}
input{display:block;width:100%;margin-top:6px;padding:11px 12px;font:inherit;font-size:1rem;border:1px solid #c5d0e8;border-radius:8px}
button{width:100%;padding:12px;font:inherit;font-weight:600;color:#fff;background:#0a4fd1;border:0;border-radius:8px;cursor:pointer}
button:hover{background:#0b2367}
:focus-visible{outline:3px solid #ffb81c;outline-offset:2px}
.galat{margin:0 0 16px;padding:10px 12px;background:#fef2f2;border:1px solid #fca5a5;border-radius:8px;color:#991b1b;font-size:.875rem}
@media(min-width:720px){
  .kotak{grid-template-columns:1fr 1fr}
  .merek{border-bottom:0;border-right:4px solid #ffb81c}
  .merek img{width:220px;height:220px}
  form{padding:56px 44px}
}
</style>
</head>
<body>
<main class="kotak">
  <div class="merek">
    <img src="{{ asset('images/logo.png') }}" alt="Logo SIARSIP">
    <h1>SIARSIP</h1>
    <p>Arsip Digital Kelurahan</p>
  </div>
  <form method="post" action="{{ url('/login') }}">
    @csrf
    <h2>Masuk ke akun Anda</h2>
    @error('username')<p class="galat" role="alert">{{ $message }}</p>@enderror
    <label>Nama pengguna<input name="username" value="{{ old('username') }}" autocomplete="username" required autofocus></label>
    <label>Kata sandi<input type="password" name="password" autocomplete="current-password" required></label>
    <button>Masuk</button>
  </form>
</main>
</body>
</html>