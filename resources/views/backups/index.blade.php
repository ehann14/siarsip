@extends('layouts.app')
@section('title', 'Backup')

@section('content')
<div class="mb-4 flex items-center justify-between">
    <h1 class="text-2xl font-bold">Backup</h1>
    <form method="post" action="{{ route('backups.store') }}">
        @csrf
        <button class="btn">Buat backup sekarang</button>
    </form>
</div>
<p class="card mb-4 text-sm">Backup berisi database dan dokumen warga tanpa enkripsi. Simpan salinannya di media terpisah yang aman. Pemulihan dilakukan administrator di komputer server.</p>
<div class="card overflow-x-auto">
    <table class="w-full text-left text-sm">
        <thead><tr class="border-b border-[#E2E8F0]"><th class="p-2">Nama file</th><th>Ukuran</th><th></th></tr></thead>
        <tbody>
        @forelse ($backups as $b)
            <tr class="border-b border-[#E2E8F0]"><td class="p-2">{{ $b['name'] }}</td><td>{{ $b['size'] }} MB</td>
                <td><a class="underline" href="{{ route('backups.download', $b['name']) }}">Unduh</a></td></tr>
        @empty
            <tr><td colspan="3" class="p-6 text-center text-[#64748B]">Belum ada backup.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection