@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    <h1 class="text-2xl font-bold">Dashboard</h1>
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('archives.scan') }}" class="btn"><i data-lucide="camera" class="size-4"></i> Scan dokumen</a>
        <a href="{{ route('archives.create') }}" class="btn">Tambah arsip</a>
    </div>
</div>

<dl class="grid gap-4 lg:grid-cols-3">
    <div class="rounded-xl border-b-4 border-gold bg-navy p-6 text-white">
        <dt class="text-sm text-blue-100">Total arsip</dt>
        <dd class="mt-2 text-5xl font-extrabold">{{ number_format($stats['Total arsip'], 0, ',', '.') }}</dd>
    </div>
    <div class="card grid grid-cols-2 gap-4 lg:col-span-2">
        @foreach (array_slice($stats, 1) as $label => $value)
            <div class="border-l-4 border-sky pl-4">
                <dt class="text-sm text-muted">{{ $label }}</dt>
                <dd class="text-3xl font-bold text-brand">{{ number_format($value, 0, ',', '.') }}</dd>
            </div>
        @endforeach
    </div>
</dl>

<div class="mt-4 grid gap-4 lg:grid-cols-2">
    <section class="card">
        <h2 class="mb-4 font-semibold">Arsip 6 bulan terakhir</h2>
        <div class="flex h-52 items-stretch gap-2 sm:gap-4">
            @foreach ($monthly as $month => $total)
                <div class="flex flex-1 flex-col items-center text-xs">
                    <div class="flex w-full flex-1 flex-col items-center justify-end">
                        <span class="mb-1 font-semibold">{{ $total }}</span>
                        <div class="w-full max-w-10 rounded-t-md {{ $loop->last ? 'bg-gold' : 'bg-brand' }}"
                             style="height: {{ max(2, $total / max(1, max($monthly)) * 85) }}%"></div>
                    </div>
                    <span class="mt-2 text-muted">{{ $month }}</span>
                </div>
            @endforeach
        </div>
    </section>

    <section class="card">
        <h2 class="mb-3 font-semibold">Ringkasan jenis surat</h2>
        @forelse ($categories as $row)
            <p class="flex justify-between gap-3 border-b border-line py-2 text-sm last:border-0">
                <span>{{ $row->name }}</span><span class="rounded-full bg-sky px-3 font-semibold text-heading">{{ $row->total }}</span>
            </p>
        @empty
            <p class="text-sm text-muted">Belum ada arsip. Mulai dengan tombol "Tambah arsip".</p>
        @endforelse
    </section>
</div>

<section class="card mt-4">
    <h2 class="mb-3 font-semibold">Aktivitas terbaru</h2>
    @forelse ($activities as $row)
        <div class="flex flex-wrap justify-between gap-2 border-b border-line py-3 text-sm last:border-0">
            <p><span class="font-semibold">{{ $row->name ?? 'Pengguna dihapus' }}</span>: {{ $row->action }}</p>
            <p class="text-muted">{{ \Illuminate\Support\Carbon::parse($row->created_at)->format('d/m/Y H:i') }}</p>
        </div>
    @empty
        <p class="text-sm text-muted">Belum ada aktivitas pengarsipan.</p>
    @endforelse
</section>
@endsection