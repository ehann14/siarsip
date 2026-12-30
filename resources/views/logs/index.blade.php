@extends('layouts.app')
@section('title', 'Log Aktivitas')

@section('content')
<h1 class="mb-4 text-2xl font-bold">Log Aktivitas</h1>
<form class="card mb-4 flex flex-wrap items-end gap-2">
    <label>Pengguna<br><select name="user"><option value="">Semua</option>
        @foreach ($users as $u) <option value="{{ $u->id }}" @selected(request('user') == $u->id)>{{ $u->name }}</option> @endforeach
    </select></label>
    <label>Tanggal<br><input type="date" name="date" value="{{ request('date') }}"></label>
    <button class="btn">Saring</button>
    <a href="{{ route('logs.index') }}" class="py-2 underline">Reset</a>
</form>
<div class="card overflow-x-auto">
    <table class="w-full text-left text-sm">
        <thead><tr class="border-b border-[#E2E8F0]"><th class="p-2">Waktu</th><th>Pengguna</th><th>Aktivitas</th><th>No. surat</th></tr></thead>
        <tbody>
        @forelse ($logs as $log)
            <tr class="border-b border-[#E2E8F0]"><td class="p-2">{{ $log->created_at }}</td><td>{{ $log->name ?? '-' }}</td><td>{{ $log->action }}</td><td>{{ $log->letter_number ?? '-' }}</td></tr>
        @empty
            <tr><td colspan="4" class="p-6 text-center text-[#64748B]">Belum ada aktivitas.</td></tr>
        @endforelse
        </tbody>
    </table>
    <div class="mt-3">{{ $logs->links() }}</div>
</div>
@endsection