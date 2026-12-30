@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<section class="relative overflow-hidden rounded-2xl bg-navy p-6 text-white lg:p-8">
    {{-- Lengkung emas seperti pada logo --}}
    <div class="pointer-events-none absolute -bottom-6 -left-16 h-56 w-[120%] -rotate-3 rounded-[50%] border-b-4 border-gold/70" aria-hidden="true"></div>
    <div class="relative flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p id="salam" class="text-blue-200">Selamat datang</p>
            <h1 class="text-2xl font-extrabold lg:text-3xl" style="color:#fff">{{ auth()->user()->name }}</h1>
            <div class="mt-5 flex flex-wrap gap-2">
                <a href="{{ route('archives.scan') }}" class="inline-flex items-center gap-2 rounded-lg bg-gold px-4 py-2.5 text-sm font-bold text-[#0b2367] hover:brightness-110">
                    <i data-lucide="camera" class="size-4"></i> Scan dokumen
                </a>
                <a href="{{ route('archives.create') }}" class="inline-flex items-center gap-2 rounded-lg border border-white/40 px-4 py-2.5 text-sm font-bold hover:bg-white/10">
                    <i data-lucide="archive" class="size-4"></i> Tambah arsip
                </a>
            </div>
        </div>
        <div>@include('partials.jam', ['besar' => true])</div>
    </div>
</section>

<dl class="mt-4 grid grid-cols-2 gap-3 lg:grid-cols-5">
    @foreach ($stats as $label => $value)
        <div class="card {{ $loop->first ? 'col-span-2 lg:col-span-1' : '' }}" style="border-top:3px solid {{ $loop->first ? '#ffb81c' : '#0a4fd1' }}">
            <dt class="text-sm text-muted">{{ $label }}</dt>
            <dd class="mt-1 text-3xl font-extrabold text-heading">{{ number_format($value, 0, ',', '.') }}</dd>
        </div>
    @endforeach
</dl>

<div class="mt-4 grid gap-4 lg:grid-cols-2">
    <section class="card">
        <h2 class="mb-4 font-semibold">Arsip 6 bulan terakhir</h2>
        @if (array_sum($monthly) === 0)
            <p class="grid h-40 place-items-center rounded-lg bg-paper px-4 text-center text-sm text-muted">Grafik muncul setelah arsip pertama disimpan.</p>
        @else
            <div class="flex h-40 items-stretch gap-2 sm:gap-4">
                @foreach ($monthly as $month => $total)
                    <div class="flex flex-1 flex-col items-center text-xs">
                        <div class="flex w-full flex-1 flex-col items-center justify-end">
                            <span class="mb-1 font-semibold">{{ $total }}</span>
                            <div class="w-full max-w-10 rounded-t-md {{ $loop->last ? 'bg-gold' : 'bg-brand' }}" style="height: {{ $total / max($monthly) * 80 }}%"></div>
                        </div>
                        <span class="mt-2 text-muted">{{ $month }}</span>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    <section class="card">
        <h2 class="mb-3 font-semibold">Ringkasan jenis surat</h2>
        @forelse ($categories as $row)
            <p class="flex justify-between gap-3 border-b border-line py-2 text-sm last:border-0">
                <span>{{ $row->name }}</span><span class="rounded-full bg-sky px-3 font-semibold text-heading">{{ $row->total }}</span>
            </p>
        @empty
            <p class="grid h-40 place-items-center rounded-lg bg-paper px-4 text-center text-sm text-muted">Belum ada arsip. Mulai dengan tombol "Tambah arsip".</p>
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