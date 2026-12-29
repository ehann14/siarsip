@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<h1 class="mb-4 text-2xl font-bold">Dashboard</h1>

<dl class="grid grid-cols-2 gap-3 lg:grid-cols-5">
    @foreach ($stats as $label => $value)
        <div class="rounded-lg border border-[#E2E8F0] bg-white p-4">
            <dt class="text-sm text-[#64748B]">{{ $label }}</dt>
            <dd class="text-3xl font-bold text-[#1E40AF]">{{ number_format($value, 0, ',', '.') }}</dd>
        </div>
    @endforeach
</dl>

<div class="mt-6 grid gap-6 lg:grid-cols-2">
    <section class="rounded-lg border border-[#E2E8F0] bg-white p-4">
        <h2 class="mb-3 font-semibold">Arsip 6 bulan terakhir</h2>
        @foreach ($monthly as $month => $total)
            <div class="mb-2 flex items-center gap-2 text-sm">
                <span class="w-20">{{ $month }}</span>
                <div class="h-3 flex-1 bg-slate-100">
                    <div class="h-3 bg-[#3B82F6]" style="width: {{ $total / max(1, max($monthly)) * 100 }}%"></div>
                </div>
                <span class="w-8 text-right">{{ $total }}</span>
            </div>
        @endforeach
    </section>

    <section class="rounded-lg border border-[#E2E8F0] bg-white p-4">
        <h2 class="mb-3 font-semibold">Ringkasan jenis surat</h2>
        @forelse ($categories as $row)
            <p class="flex justify-between border-b border-[#E2E8F0] py-1 text-sm"><span>{{ $row->name }}</span><span>{{ $row->total }}</span></p>
        @empty
            <p class="text-sm text-[#64748B]">Belum ada arsip.</p>
        @endforelse
    </section>
</div>

<section class="mt-6 rounded-lg border border-[#E2E8F0] bg-white p-4">
    <h2 class="mb-3 font-semibold">Aktivitas terbaru</h2>
    @forelse ($activities as $row)
        <p class="border-b border-[#E2E8F0] py-2 text-sm">{{ $row->name ?? 'Pengguna dihapus' }}: {{ $row->action }} <span class="text-[#64748B]">({{ \Illuminate\Support\Carbon::parse($row->created_at)->format('d/m/Y H:i') }})</span></p>
    @empty
        <p class="text-sm text-[#64748B]">Belum ada aktivitas pengarsipan.</p>
    @endforelse
</section>
@endsection