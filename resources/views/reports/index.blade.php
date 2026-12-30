@extends('layouts.app')
@section('title', 'Laporan')

@section('content')
<h1 class="mb-4 text-2xl font-bold">Laporan Arsip</h1>
<form class="card mb-4 flex flex-wrap items-end gap-2">
    <label>Periode<br><select name="period">
        @foreach (['harian' => 'Harian', 'bulanan' => 'Bulanan', 'tahunan' => 'Tahunan'] as $key => $label) <option value="{{ $key }}" @selected($filter['period'] === $key)>{{ $label }}</option> @endforeach
    </select></label>
    <label>Tanggal acuan<br><input type="date" name="date" value="{{ $filter['date'] }}" required></label>
    <label>Jenis surat<br><select name="type"><option value="">Semua</option>
        @foreach ($types as $t) <option value="{{ $t->id }}" @selected($filter['type'] == $t->id)>{{ $t->name }}</option> @endforeach
    </select></label>
    <label>Petugas<br><select name="user"><option value="">Semua</option>
        @foreach ($users as $u) <option value="{{ $u->id }}" @selected($filter['user'] == $u->id)>{{ $u->name }}</option> @endforeach
    </select></label>
    <button class="btn">Tampilkan</button>
</form>
<div class="mb-3 flex flex-wrap items-center gap-3">
    <p class="mr-auto">{{ $title }}: <strong>{{ $total }}</strong> arsip</p>
    <button type="button" id="export-pdf" class="btn" data-title="{{ $title }}" @disabled($total === 0 || $total > $limit)>Unduh PDF</button>
    <a class="btn" href="{{ route('reports.csv', array_filter($filter)) }}">Unduh Excel (CSV)</a>
</div>
@if ($total > $limit)
    <p class="mb-3 text-sm text-red-700">Hanya {{ $limit }} baris pertama yang tampil. Persempit filter untuk PDF, atau unduh Excel.</p>
@endif
<div class="card overflow-x-auto">
    <table id="report" class="w-full text-left text-sm">
        <thead><tr class="border-b border-[#E2E8F0]"><th class="p-2">Tanggal arsip</th><th>No. surat</th><th>No. registrasi</th><th>Jenis</th><th>Pemohon</th><th>Petugas</th></tr></thead>
        <tbody>
        @forelse ($rows as $a)
            <tr class="border-b border-[#E2E8F0]">
                <td class="p-2">{{ $a->created_at->format('d/m/Y') }}</td><td>{{ $a->letter_number }}</td><td>{{ $a->registration_number }}</td>
                <td>{{ $a->type->name }}</td><td>{{ $a->applicant_name }}</td><td>{{ $a->uploader->name }}</td>
            </tr>
        @empty
            <tr><td colspan="6" class="p-6 text-center text-[#64748B]">Tidak ada arsip pada periode ini.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection