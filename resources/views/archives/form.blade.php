@extends('layouts.app')
@section('title', $archive->exists ? 'Edit arsip' : 'Tambah arsip')

@section('content')
<h1 class="mb-4 text-2xl font-bold">{{ $archive->exists ? 'Edit arsip' : 'Tambah arsip' }}</h1>
@include('archives._fields')
@endsection