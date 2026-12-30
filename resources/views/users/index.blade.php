@extends('layouts.app')
@section('title', 'Pengguna')

@section('content')
<div class="mb-4 flex items-center justify-between">
    <h1 class="text-2xl font-bold">Pengguna</h1>
    <a class="btn" href="{{ route('users.create') }}">Tambah pengguna</a>
</div>
<form method="post" action="{{ route('users.type-permission') }}" class="card mb-4 flex flex-wrap items-center gap-3">
    @csrf
    <label><input type="checkbox" name="allowed" value="1" @checked($adminTypes)> Admin boleh mengelola jenis surat</label>
    <button class="btn">Simpan izin</button>
</form>
<div class="card overflow-x-auto">
    <table class="w-full text-left text-sm">
        <thead><tr class="border-b border-[#E2E8F0]"><th class="p-2">Nama</th><th>Nama pengguna</th><th>Peran</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
        @foreach ($users as $u)
            <tr class="border-b border-[#E2E8F0]">
                <td class="p-2">{{ $u->name }}</td><td>{{ $u->username }}</td><td>{{ $roles[$u->role_id] }}</td>
                <td>{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                <td class="flex gap-3 py-2">
                    <a class="underline" href="{{ route('users.edit', $u) }}">Edit</a>
                    @unless ($u->is(auth()->user()))
                        <form method="post" action="{{ route('users.destroy', $u) }}" data-confirm="Hapus pengguna ini?">
                            @csrf @method('DELETE')
                            <button class="cursor-pointer text-red-700 underline">Hapus</button>
                        </form>
                    @endunless
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    <div class="mt-3">{{ $users->links() }}</div>
</div>
@endsection