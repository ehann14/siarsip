@extends('layouts.app')
@section('title', $user->exists ? 'Edit pengguna' : 'Tambah pengguna')

@section('content')
<h1 class="mb-4 text-2xl font-bold">{{ $user->exists ? 'Edit pengguna' : 'Tambah pengguna' }}</h1>
<form class="card grid max-w-xl gap-3" method="post" action="{{ $user->exists ? route('users.update', $user) : route('users.store') }}">
    @csrf
    @if ($user->exists) @method('PUT') @endif
    <label>Nama<input class="w-full" name="name" value="{{ old('name', $user->name) }}" required></label>
    <label>Nama pengguna<input class="w-full" name="username" value="{{ old('username', $user->username) }}" required></label>
    <label>Peran<select class="w-full" name="role_id" required>
        @foreach ($roles as $id => $role) <option value="{{ $id }}" @selected(old('role_id', $user->role_id) == $id)>{{ $role }}</option> @endforeach
    </select></label>
    <label>Status<select class="w-full" name="is_active">
        <option value="1" @selected(old('is_active', $user->is_active))>Aktif</option>
        <option value="0" @selected(! old('is_active', $user->is_active))>Nonaktif</option>
    </select></label>
    <label>Kata sandi{{ $user->exists ? ' baru (kosongkan jika tidak diganti)' : '' }}
        <input class="w-full" type="password" name="password" minlength="8" autocomplete="new-password" @required(! $user->exists)></label>
    <label>Ulangi kata sandi<input class="w-full" type="password" name="password_confirmation" autocomplete="new-password" @required(! $user->exists)></label>
    <button class="btn">Simpan</button>
</form>
@endsection