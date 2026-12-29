@extends('layouts.app')
@section('title', $archive->exists ? 'Edit arsip' : 'Tambah arsip')

@section('content')
<h1 class="mb-4 text-2xl font-bold">{{ $archive->exists ? 'Edit arsip' : 'Tambah arsip' }}</h1>
<form class="card grid max-w-xl gap-3" method="post" enctype="multipart/form-data"
      action="{{ $archive->exists ? route('archives.update', $archive) : route('archives.store') }}">
    @csrf
    @if ($archive->exists) @method('PUT') @endif
    @foreach (['letter_number' => 'Nomor surat', 'registration_number' => 'Nomor registrasi', 'applicant_name' => 'Nama pemohon / pihak terkait'] as $name => $label)
        <label>{{ $label }}<input class="w-full" name="{{ $name }}" value="{{ old($name, $archive->$name) }}" required></label>
    @endforeach
    <label>Jenis surat<select class="w-full" name="letter_type_id" required><option value="">Pilih</option>
        @foreach ($types as $type) <option value="{{ $type->id }}" @selected(old('letter_type_id', $archive->letter_type_id) == $type->id)>{{ $type->name }}</option> @endforeach
    </select></label>
    <label>Tanggal surat<input class="w-full" type="date" name="letter_date" value="{{ old('letter_date', $archive->letter_date?->format('Y-m-d')) }}" required></label>
    <label>Perihal / keterangan<textarea class="w-full" name="description" rows="3" required>{{ old('description', $archive->description) }}</textarea></label>
    <label>File (PDF/JPG/PNG, maks. 10 MB){{ $archive->exists ? ', kosongkan jika tidak diganti' : '' }}
        <input class="w-full" type="file" name="file" accept=".pdf,.jpg,.jpeg,.png" @required(! $archive->exists)></label>
    <button class="btn">Simpan arsip</button>
</form>
@endsection