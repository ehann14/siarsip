@extends('layouts.app')
@section('title', 'Scan Dokumen')

@section('content')
<h1 class="mb-4 text-2xl font-bold">Scan Dokumen</h1>
<div id="scanner" class="card mb-4 max-w-xl space-y-3">
    <p id="cam-status" role="status" class="text-sm text-[#64748B]">Tekan "Buka kamera" untuk mulai.</p>
    <video id="video" class="hidden w-full" autoplay playsinline muted></video>
    <div class="flex flex-wrap gap-2">
        <button type="button" class="btn" id="open">Buka kamera</button>
        <button type="button" class="btn" id="switch" disabled>Ganti kamera</button>
        <button type="button" class="btn" id="shot" disabled>Ambil foto</button>
        <label class="btn">Foto/gambar dari perangkat<input id="pick" type="file" accept="image/*" multiple class="hidden"></label>
    </div>
    <p class="text-sm">Sudah punya PDF? <a class="underline" href="{{ route('archives.create') }}">Unggah lewat form arsip</a>.</p>
    <div id="editor" class="hidden space-y-2">
        <p class="text-sm">Geser di atas gambar untuk menandai area potong.</p>
        <canvas id="canvas" class="w-full touch-none border border-[#E2E8F0]"></canvas>
        <button type="button" class="btn" id="crop">Potong</button>
        <button type="button" class="btn" id="rotate">Putar 90°</button>
    </div>
    <label class="block">Mode hasil scan (berlaku untuk semua halaman)
        <select id="mode" class="w-full">
            <option value="hitam-putih">Hitam-putih (teks jelas, file kecil)</option>
            <option value="abu">Abu-abu</option>
            <option value="tajam">Berwarna dipertajam</option>
            <option value="asli" selected>Asli (tanpa olahan)</option>
        </select>
    </label>
    <ol id="pages" class="grid grid-cols-3 gap-2"></ol>
</div>
@include('archives._fields', ['scan' => true])
@endsection