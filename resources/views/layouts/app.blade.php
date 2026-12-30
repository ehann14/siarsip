<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | SIARSIP</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F8FAFC] text-[#1E293B]">
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-20 w-60 -translate-x-full bg-[#0F172A] p-4 text-white transition-transform lg:translate-x-0">
        <p class="text-xl font-bold">SIARSIP</p>
        <p class="mb-6 text-sm text-slate-400">Arsip Digital Kelurahan</p>
        <nav class="space-y-1">
            @php($menu = [['/', '/', 'layout-dashboard', 'Dashboard'], ['arsip', 'arsip*', 'archive', 'Arsip'], ['pindai', 'pindai', 'camera', 'Scan Dokumen']])
            @can('manage-types') @php($menu[] = ['jenis-surat', 'jenis-surat*', 'tags', 'Jenis Surat']) @endcan
            @can('manage') @php($menu[] = ['laporan', 'laporan*', 'file-text', 'Laporan']) @endcan
            @can('view-logs') @php($menu[] = ['log-aktivitas', 'log-aktivitas', 'history', 'Log Aktivitas']) @endcan
            @can('manage-users') @php($menu[] = ['pengguna', 'pengguna*', 'users', 'Pengguna']) @endcan
            @can('manage-users') @php($menu[] = ['backup', 'backup*', 'database-backup', 'Backup']) @endcan
            @foreach ($menu as [$url, $pattern, $icon, $label])
                <a href="{{ url($url) }}" class="flex items-center gap-3 rounded px-3 py-2 {{ request()->is($pattern) ? 'bg-[#1E40AF]' : '' }}">
                    <i data-lucide="{{ $icon }}" class="size-5"></i> {{ $label }}
                </a>
            @endforeach
        </nav>
    </aside>
    <div class="lg:pl-60">
        <header class="flex items-center gap-3 border-b border-[#E2E8F0] bg-white px-4 py-3">
            <button id="menu-toggle" type="button" class="relative z-30 rounded bg-white p-2 lg:hidden" aria-label="Buka atau tutup menu" aria-expanded="false">
                <i data-lucide="menu" class="size-5"></i>
            </button>
            <p class="ml-auto text-right text-sm font-medium">{{ auth()->user()->name }}</p>
            <form method="post" action="{{ url('/logout') }}">
                @csrf
                <button class="flex items-center gap-2 rounded border border-[#E2E8F0] px-3 py-2 text-sm">
                    <i data-lucide="log-out" class="size-4"></i> Keluar
                </button>
            </form>
        </header>
        <main class="p-4 lg:p-8">
            @if ($errors->any())
                <div role="alert" class="mb-4 rounded border border-red-300 bg-red-50 p-3 text-sm text-red-800">
                    @foreach ($errors->all() as $error) <p>{{ $error }}</p> @endforeach
                </div>
            @endif
            @yield('content')
        </main>
    </div>
    @if (session('success'))
        <p id="toast" role="status" class="fixed right-4 bottom-4 z-40 rounded bg-green-700 px-4 py-3 text-white">{{ session('success') }}</p>
    @endif
</body>
</html>