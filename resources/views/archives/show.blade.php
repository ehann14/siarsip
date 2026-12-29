@extends('layouts.app')
@section('title', 'Detail arsip')

@section('content')
<div class="mb-4 flex flex-wrap items-center gap-3">
    <h1 class="mr-auto text-2xl font-bold">{{ $archive->letter_number }}</h1>
    <a href="{{ route('archives.index') }}" class="underline">Kembali</a>
    <a href="{{ route('archives.download', $archive) }}" class="btn">Unduh</a>
    @can('manage')
        <a href="{{ route('archives.edit', $archive) }}" class="btn">Edit</a>
        <form method="post" action="{{ route('archives.destroy', $archive) }}" data-confirm="Hapus arsip ini?">
            @csrf @method('DELETE')
            <button class="cursor-pointer rounded bg-red-700 px-3 py-2 text-white">Hapus</button>
        </form>
    @endcan
</div>
<dl class="card grid gap-2 sm:grid-cols-2">
    @foreach (['Nomor registrasi' => $archive->registration_number, 'Jenis surat' => $archive->type->name, 'Nama pemohon' => $archive->applicant_name,
        'Tanggal surat' => $archive->letter_date->format('d/m/Y'), 'Tanggal pengarsipan' => $archive->created_at->format('d/m/Y H:i'),
        'Petugas pengunggah' => $archive->uploader->name, 'Keterangan' => $archive->description] as $label => $value)
        <div><dt class="text-sm text-[#64748B]">{{ $label }}</dt><dd>{{ $value }}</dd></div>
    @endforeach
</dl>
<div class="card mt-4">
    @if (str_ends_with($archive->file_path, '.pdf'))
        <iframe src="{{ route('archives.preview', $archive) }}" class="h-[70vh] w-full" title="Preview dokumen"></iframe>
    @else
        <img src="{{ route('archives.preview', $archive) }}" class="max-w-full" alt="Preview dokumen">
    @endif
</div>
<section class="card mt-4">
    <h2 class="font-semibold">Riwayat aktivitas</h2>
    @foreach ($logs as $log) <p class="text-sm">{{ $log->created_at }}: {{ $log->name }}, {{ $log->action }}</p> @endforeach
</section>
@endsection