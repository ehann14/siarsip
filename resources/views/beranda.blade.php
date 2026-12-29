<!doctype html>
<html lang="id">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Beranda | SIARSIP</title></head>
<body style="font-family:system-ui,sans-serif;background:#F8FAFC;color:#1E293B;padding:24px">
<h1>Selamat datang, {{ auth()->user()->name }}</h1>
<form method="post" action="{{ url('/logout') }}">@csrf<button>Keluar</button></form>
</body>
</html>