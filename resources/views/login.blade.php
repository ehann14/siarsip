<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Masuk | SIARSIP</title>
<style>
body{margin:0;min-height:100vh;display:grid;place-items:center;background:#F8FAFC;color:#1E293B;font-family:system-ui,sans-serif}
form{width:min(90%,340px);background:#fff;border:1px solid #E2E8F0;border-top:6px solid #1E40AF;padding:24px}
input,button{box-sizing:border-box;width:100%;padding:10px;margin:6px 0 14px;font:inherit;border:1px solid #E2E8F0}
button{background:#1E40AF;color:#fff;cursor:pointer}
</style>
</head>
<body>
<form method="post" action="{{ url('/login') }}">
  @csrf
  <h1>SIARSIP</h1>
  <p>Arsip Digital Kelurahan</p>
  @error('username')<p role="alert">{{ $message }}</p>@enderror
  <label>Nama pengguna<input name="username" value="{{ old('username') }}" required autofocus></label>
  <label>Kata sandi<input type="password" name="password" required></label>
  <button>Masuk</button>
</form>
</body>
</html>