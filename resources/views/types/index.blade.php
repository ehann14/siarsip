@extends('layouts.app')
@section('title', 'Jenis surat')

@section('content')
<h1 class="mb-4 text-2xl font-bold">Jenis surat</h1>
<form class="mb-4 flex gap-2" method="post" action="{{ route('types.store') }}">
    @csrf
    <input name="name" placeholder="Nama jenis surat" required>
    <button class="btn">Tambah</button>
</form>
<div class="card space-y-2">
    @foreach ($types as $type)
        <div class="flex flex-wrap items-center gap-2">
            <form method="post" action="{{ route('types.update', $type) }}" class="flex gap-2">
                @csrf @method('PUT')
                <input name="name" value="{{ $type->name }}" required aria-label="Nama jenis surat">
                <button class="btn">Simpan</button>
            </form>
            @if ($type->archives_count === 0)
                <form method="post" action="{{ route('types.destroy', $type) }}" data-confirm="Hapus jenis surat ini?">
                    @csrf @method('DELETE')
                    <button class="cursor-pointer text-red-700 underline">Hapus</button>
                </form>
            @else
                <span class="text-sm text-[#64748B]">{{ $type->archives_count }} arsip</span>
            @endif
        </div>
    @endforeach
</div>
@endsection