@extends('layouts.app')
@section('title', 'Arsip')

@section('content')
<div class="mb-4 flex items-center justify-between">
    <h1 class="text-2xl font-bold">Arsip</h1>
    <a class="btn" href="{{ route('archives.create') }}">Tambah arsip</a>
</div>

<form class="card mb-4 flex flex-wrap items-end gap-2">
    <label>Kata kunci<br><input name="q" value="{{ request('q') }}" placeholder="Nomor, nama, perihal"></label>
    <label>Jenis<br><select name="type"><option value="">Semua</option>
        @foreach ($types as $type) <option value="{{ $type->id }}" @selected(request('type') == $type->id)>{{ $type->name }}</option> @endforeach
    </select></label>
    <label>Dari tanggal<br><input type="date" name="from" value="{{ request('from') }}"></label>
    <label>Sampai<br><input type="date" name="to" value="{{ request('to') }}"></label>
    <label>Bulan<br><input type="month" name="month" value="{{ request('month') }}"></label>
    <label>Tahun<br><input type="number" name="year" value="{{ request('year') }}" class="w-24"></label>
    <label>Urutkan<br><select name="sort">
        @foreach (['latest' => 'Terbaru', 'oldest' => 'Terlama', 'name' => 'Nama pemohon'] as $key => $label) <option value="{{ $key }}" @selected(request('sort') === $key)>{{ $label }}</option> @endforeach
    </select></label>
    <button class="btn">Cari</button>
    <a href="{{ route('archives.index') }}" class="py-2 underline">Reset</a>
</form>

<div class="card overflow-x-auto">
    <table class="w-full text-left text-sm">
        <thead><tr class="border-b border-[#E2E8F0]"><th class="p-2">No. surat</th><th>No. registrasi</th><th>Pemohon</th><th>Jenis</th><th>Tanggal</th><th></th></tr></thead>
        <tbody>
        @forelse ($archives as $a)
            <tr class="border-b border-[#E2E8F0]">
                <td class="p-2">{{ $a->letter_number }}</td><td>{{ $a->registration_number }}</td><td>{{ $a->applicant_name }}</td>
                <td>{{ $a->type->name }}</td><td>{{ $a->letter_date->format('d/m/Y') }}</td>
                <td><a class="text-[#1E40AF] underline" href="{{ route('archives.show', $a) }}">Lihat</a></td>
            </tr>
        @empty
            <tr><td colspan="6" class="p-6 text-center text-[#64748B]">Tidak ada arsip yang cocok.</td></tr>
        @endforelse
        </tbody>
    </table>
    <div class="mt-3">{{ $archives->links() }}</div>
</div>
@endsection