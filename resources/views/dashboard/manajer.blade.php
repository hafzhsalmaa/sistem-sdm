@extends('layouts.dashboard')

@section('title', 'Dashboard Divisi')

@push('head')
    @vite('resources/js/manajer-dashboard.js')
@endpush

@section('content')
    <div class="space-y-6">
        <section class="relative overflow-hidden rounded-3xl bg-brand-800 px-6 py-8 text-white shadow-xl shadow-brand-900/10 sm:px-9">
            <div class="absolute -right-16 -top-24 h-64 w-64 rounded-full bg-pink-300/20 blur-2xl"></div>
            <div class="relative">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-pink-200">Dashboard Manajer Divisi</p>
                <h1 class="mt-3 text-2xl font-semibold sm:text-3xl">Kinerja Divisi {{ auth()->user()->divisi->nama }}</h1>
                <p class="mt-3 text-sm text-pink-50/75">Data dan penilaian pada halaman ini hanya mencakup karyawan divisi Anda.</p>
            </div>
        </section>

        <section class="grid gap-4 md:grid-cols-3">
            <article class="card border-rose-100 p-5">
                <p class="text-sm font-medium text-slate-500">Jumlah Karyawan</p>
                <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $jumlah_karyawan }}</p>
                <p class="mt-2 text-xs text-brand-700">Divisi {{ auth()->user()->divisi->nama }}</p>
            </article>
            <article class="card border-rose-100 p-5">
                <p class="text-sm font-medium text-slate-500">Rata-rata Nilai Kinerja</p>
                <p class="mt-3 text-3xl font-semibold text-slate-900">{{ number_format($rata_rata_kinerja, 2, ',', '.') }}</p>
                <p class="mt-2 text-xs text-slate-400">Periode {{ $periode->translatedFormat('F Y') }}</p>
            </article>
            <article class="card border-rose-100 p-5">
                <p class="text-sm font-medium text-slate-500">Kinerja Tinggi</p>
                <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $jumlah_kinerja_tinggi }}</p>
                <p class="mt-2 text-xs text-slate-400">Karyawan dengan nilai minimal 90</p>
            </article>
        </section>

        <section class="rounded-3xl border border-rose-100 bg-white p-5 shadow-sm sm:p-7">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div><h2 class="text-lg font-semibold text-slate-900">Grafik Nilai Kinerja Karyawan</h2><p class="mt-1 text-xs text-slate-400">Nilai per karyawan pada {{ $periode->translatedFormat('F Y') }}.</p></div>
                <a href="{{ route('manajer.penilaian-kinerja.create') }}" class="rounded-xl bg-brand-800 px-4 py-2.5 text-sm font-semibold text-white">Input Nilai Kinerja</a>
            </div>
            <div class="mt-6 h-80"><canvas id="managerPerformanceChart"></canvas></div>
        </section>

        <section class="card overflow-hidden">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-6 py-5">
                <div><h2 class="font-semibold text-slate-900">Daftar Karyawan Divisi</h2><p class="mt-1 text-xs text-slate-400">Seluruh anggota Divisi {{ auth()->user()->divisi->nama }}.</p></div>
                <a href="{{ route('manajer.karyawan.index') }}" class="text-sm font-semibold text-brand-700">Lihat daftar lengkap</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[750px] text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-400"><tr><th class="px-6 py-4">ID</th><th class="px-6 py-4">Nama</th><th class="px-6 py-4">Jabatan</th><th class="px-6 py-4">Status Kerja</th><th class="px-6 py-4">Nilai Kinerja</th></tr></thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($karyawans as $karyawan)
                            <tr class="hover:bg-slate-50/70"><td class="px-6 py-4 font-semibold text-brand-800">{{ $karyawan->kode }}</td><td class="px-6 py-4 font-medium text-slate-800">{{ $karyawan->nama }}</td><td class="px-6 py-4 text-slate-600">{{ $karyawan->jabatan->nama }}</td><td class="px-6 py-4 capitalize text-slate-600">{{ $karyawan->status_kerja }}</td><td class="px-6 py-4 font-semibold {{ ($karyawan->penilaianKinerjas->first()?->nilai_kinerja ?? 0) >= 90 ? 'text-brand-700' : 'text-slate-700' }}">{{ number_format((float) ($karyawan->penilaianKinerjas->first()?->nilai_kinerja ?? 0), 2, ',', '.') }}</td></tr>
                        @empty
                            <tr><td colspan="5" class="px-6 py-12 text-center text-slate-400">Belum ada karyawan pada divisi ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    <script>
        window.managerDashboard = {{ Illuminate\Support\Js::from($grafik) }};
    </script>
@endpush
