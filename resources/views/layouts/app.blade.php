<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | SIARSIP</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    @include('partials.tema')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col overflow-y-auto border-r border-line bg-surface p-4 transition-transform lg:translate-x-0">
        <a href="{{ url('/') }}" class="mb-5 flex items-center gap-3 border-b border-line pb-4">
            <img src="{{ asset('images/logo.png') }}" alt="" class="logo size-14 shrink-0">
            <span>
                <span class="block text-xl font-extrabold text-heading">SIARSIP</span>
                <span class="block text-xs text-muted">Arsip Digital Kelurahan</span>
            </span>
        </a>
        <nav class="space-y-1" aria-label="Menu utama">
            @php($menu = [['/', '/', 'layout-dashboard', 'Dashboard'], ['arsip', 'arsip*', 'archive', 'Arsip'], ['pindai', 'pindai', 'camera', 'Scan Dokumen']])
            @can('manage-types') @php($menu[] = ['jenis-surat', 'jenis-surat*', 'tags', 'Jenis Surat']) @endcan
            @can('manage') @php($menu[] = ['laporan', 'laporan*', 'file-text', 'Laporan']) @endcan
            @can('view-logs') @php($menu[] = ['log-aktivitas', 'log-aktivitas', 'history', 'Log Aktivitas']) @endcan
            @can('manage-users') @php($menu[] = ['pengguna', 'pengguna*', 'users', 'Pengguna']) @endcan
            @can('manage-users') @php($menu[] = ['backup', 'backup*', 'database-backup', 'Backup']) @endcan
            @foreach ($menu as [$url, $pattern, $icon, $label])
                <a href="{{ url($url) }}" class="nav-link" @if (request()->is($pattern)) aria-current="page" @endif>
                    <i data-lucide="{{ $icon }}" class="size-5"></i> {{ $label }}
                </a>
            @endforeach
        </nav>
    </aside>
    <div id="backdrop" class="fixed inset-0 z-30 hidden bg-navy/40 lg:hidden"></div>

    <div class="lg:pl-64">
        <header class="sticky top-0 z-20 flex items-center gap-3 border-b border-line bg-surface px-4 py-3 lg:px-8">
            <button id="menu-toggle" type="button" class="rounded-lg border border-line p-2 lg:hidden" aria-label="Buka menu" aria-expanded="false">
                <i data-lucide="menu" class="size-5"></i>
            </button>
            <img src="{{ asset('images/logo.png') }}" alt="SIARSIP" class="logo size-9 lg:hidden">
            <div class="ml-auto flex items-center gap-2 sm:gap-3">
                {{-- Dashboard sudah punya jam besar --}}
                @unless (request()->is('/'))<div>@include('partials.jam')</div>@endunless
                <span class="hidden size-9 shrink-0 sm:grid place-items-center rounded-full bg-sky font-bold text-heading" aria-hidden="true">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                <p class="hidden text-sm font-semibold sm:block">{{ auth()->user()->name }}</p>
                <button id="tema-toggle" type="button" class="cursor-pointer rounded-lg border border-line p-2 hover:bg-sky" aria-label="Ganti mode terang atau gelap" title="Mode terang / gelap">
                    <i data-lucide="moon" class="size-5 dark:hidden"></i>
                    <i data-lucide="sun" class="hidden size-5 dark:block"></i>
                </button>
                <form method="post" action="{{ url('/logout') }}">
                    @csrf
                    <button class="flex cursor-pointer items-center gap-2 rounded-lg border border-line px-3 py-2 text-sm font-medium hover:bg-sky">
                        <i data-lucide="log-out" class="size-4"></i> Keluar
                    </button>
                </form>
            </div>
        </header>
        <main class="mx-auto max-w-7xl p-4 lg:p-8">
            @if ($errors->any())
                <div role="alert" class="mb-4 rounded-lg border border-red-300 bg-red-50 p-3 text-sm text-red-800">
                    @foreach ($errors->all() as $error) <p>{{ $error }}</p> @endforeach
                </div>
            @endif
            @yield('content')
        </main>
    </div>
    @if (session('success'))
        <p id="toast" role="status" class="fixed right-4 bottom-4 z-50 rounded-lg bg-green-700 px-4 py-3 font-medium text-white shadow-lg">{{ session('success') }}</p>
    @endif
</body>
</html>