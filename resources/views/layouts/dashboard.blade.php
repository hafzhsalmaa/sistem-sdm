<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') | SIE SDM</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body>
    <div data-sidebar-backdrop class="fixed inset-0 z-30 hidden bg-slate-950/40 backdrop-blur-sm lg:hidden"></div>

    <aside data-sidebar class="fixed inset-y-0 left-0 z-40 flex w-72 -translate-x-full flex-col bg-brand-900 text-white transition-transform duration-300 lg:translate-x-0">
        <div class="flex h-20 items-center justify-between border-b border-white/10 px-6">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                <div class="grid h-10 w-10 place-items-center rounded-xl bg-white font-bold text-brand-800">TS</div>
                <div>
                    <p class="text-sm font-semibold">Trio Sukses Mandiri</p>
                    <p class="text-[11px] text-pink-100/65">SIE Manajemen SDM</p>
                </div>
            </a>
            <button data-sidebar-close class="rounded-lg p-2 text-pink-100 hover:bg-white/10 lg:hidden" aria-label="Tutup menu">
                <span class="text-xl">&times;</span>
            </button>
        </div>

        <nav class="flex-1 space-y-1 px-4 py-6">
            <p class="mb-3 px-3 text-[10px] font-semibold uppercase tracking-[0.2em] text-pink-100/45">Menu Utama</p>
            @php
                $role = auth()->user()->roleSlug();
                $menus = match ($role) {
                    'hrd' => [
                        ['label' => 'Dashboard', 'route' => 'hrd.dashboard'],
                        ['label' => 'Data Karyawan', 'route' => 'hrd.karyawan.index'],
                        ['label' => 'Data Divisi', 'route' => 'hrd.divisi.index'],
                        ['label' => 'Data Jabatan', 'route' => 'hrd.jabatan.index'],
                        ['label' => 'Data Absensi', 'route' => 'hrd.absensi.index'],
                        ['label' => 'Penilaian Kinerja', 'route' => 'hrd.penilaian-kinerja.index'],
                        ['label' => 'Data Turnover', 'route' => 'hrd.turnover.index'],
                        ['label' => 'Laporan Seluruh Data', 'route' => 'hrd.laporan'],
                    ],
                    'manajer' => [
                        ['label' => 'Dashboard Divisi', 'route' => 'manajer.dashboard'],
                        ['label' => 'Karyawan Divisi', 'route' => 'manajer.karyawan.index'],
                        ['label' => 'Penilaian Kinerja', 'route' => 'manajer.penilaian-kinerja.index'],
                        ['label' => 'Laporan Divisi', 'route' => 'manajer.laporan'],
                    ],
                    default => [
                        ['label' => 'Dashboard Eksekutif', 'route' => 'pimpinan.dashboard'],
                        ['label' => 'Laporan Ringkas SDM', 'route' => 'pimpinan.laporan'],
                    ],
                };
            @endphp
            @foreach ($menus as $menu)
                <a href="{{ route($menu['route']) }}"
                    class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition {{ request()->routeIs($menu['route']) ? 'bg-white/12 font-medium text-white' : 'text-pink-50/70 hover:bg-white/8 hover:text-white' }}">
                    <span class="grid h-8 w-8 place-items-center rounded-lg {{ request()->routeIs($menu['route']) ? 'bg-pink-200/15 text-pink-100' : 'bg-white/5' }}">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3v18h18M7 16l4-5 4 3 5-7"/></svg>
                    </span>
                    {{ $menu['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="border-t border-white/10 p-4">
            <div class="rounded-2xl bg-white/8 p-4">
                <p class="text-xs text-pink-100/55">Masuk sebagai</p>
                <p class="mt-1 text-sm font-semibold">{{ auth()->user()->roleLabel() }}</p>
                @if (auth()->user()->divisi)
                    <p class="mt-1 text-xs text-pink-100/55">Divisi {{ auth()->user()->divisi->nama }}</p>
                @endif
            </div>
        </div>
    </aside>

    <div class="min-h-screen lg:pl-72">
        <header class="sticky top-0 z-20 flex h-20 items-center justify-between border-b border-slate-200/70 bg-white/90 px-5 backdrop-blur-md sm:px-8">
            <div class="flex items-center gap-4">
                <button data-sidebar-open class="rounded-xl border border-slate-200 p-2.5 text-slate-600 lg:hidden" aria-label="Buka menu">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <div>
                    <p class="text-xs font-medium text-slate-400">{{ now()->translatedFormat('l, d F Y') }}</p>
                    <p class="mt-0.5 text-sm font-semibold text-slate-800">Dashboard SDM</p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <button class="relative grid h-10 w-10 place-items-center rounded-xl bg-slate-100 text-slate-500" aria-label="Notifikasi">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                    <span class="absolute right-2 top-2 h-2 w-2 rounded-full border-2 border-white bg-brand-600"></span>
                </button>
                <div class="hidden text-right sm:block">
                    <p class="text-sm font-semibold text-slate-800">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-slate-400">{{ auth()->user()->roleLabel() }}</p>
                </div>
                <div class="grid h-10 w-10 place-items-center rounded-xl bg-brand-100 text-sm font-bold text-brand-800">
                    {{ collect(explode(' ', auth()->user()->name))->map(fn ($word) => mb_substr($word, 0, 1))->take(2)->join('') }}
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="rounded-xl p-2.5 text-slate-400 transition hover:bg-red-50 hover:text-red-600" title="Keluar" aria-label="Keluar">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/></svg>
                    </button>
                </form>
            </div>
        </header>

        <main class="p-5 sm:p-8">
            @if (session('success'))
                <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ session('success') }}</div>
            @endif
            @yield('content')
        </main>
    </div>
    @stack('scripts')
</body>
</html>
