@extends('layouts.dashboard')

@section('title', $title)

@php
    $months = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];
    $reportRoute = $role.'.laporan';
    $pdfRoute = $role.'.laporan.pdf';
@endphp

@section('content')
    <div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-brand-700">Laporan SDM</p>
            <h1 class="mt-2 text-2xl font-semibold text-slate-900">{{ $title }}</h1>
            <p class="mt-1 text-sm text-slate-500">Data dan rekap ditampilkan sesuai cakupan hak akses akun Anda.</p>
        </div>
        <a href="{{ route($pdfRoute, request()->query()) }}"
            class="inline-flex items-center justify-center gap-2 rounded-xl bg-brand-800 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-900">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M12 3v12m0 0 4-4m-4 4-4-4M5 21h14"/>
            </svg>
            Export PDF
        </a>
    </div>

    <form method="GET" action="{{ route($reportRoute) }}" class="card mb-6 p-5">
        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-5">
            <label>
                <span class="mb-2 block text-xs font-semibold uppercase tracking-wide text-slate-500">Divisi</span>
                <select name="divisi_id" class="form-input" @disabled($role === 'manajer')>
                    @if ($role !== 'manajer')
                        <option value="">Semua divisi</option>
                    @endif
                    @foreach ($divisions as $division)
                        <option value="{{ $division->id }}" @selected((int) ($filters['divisi_id'] ?? 0) === $division->id)>
                            {{ $division->nama }}
                        </option>
                    @endforeach
                </select>
            </label>
            <label>
                <span class="mb-2 block text-xs font-semibold uppercase tracking-wide text-slate-500">Bulan</span>
                <select name="bulan" class="form-input">
                    <option value="">Semua bulan</option>
                    @foreach ($months as $number => $month)
                        <option value="{{ $number }}" @selected((int) ($filters['bulan'] ?? 0) === $number)>{{ $month }}</option>
                    @endforeach
                </select>
            </label>
            <label>
                <span class="mb-2 block text-xs font-semibold uppercase tracking-wide text-slate-500">Tahun</span>
                <input type="number" name="tahun" min="2000" max="2100" value="{{ $filters['tahun'] }}" placeholder="Semua tahun" class="form-input">
            </label>
            <label>
                <span class="mb-2 block text-xs font-semibold uppercase tracking-wide text-slate-500">Status Kerja</span>
                <select name="status" class="form-input">
                    <option value="">Semua status</option>
                    <option value="aktif" @selected($filters['status'] === 'aktif')>Aktif</option>
                    <option value="resign" @selected($filters['status'] === 'resign')>Resign</option>
                </select>
            </label>
            <div class="flex items-end gap-2">
                <button class="flex-1 rounded-xl bg-brand-800 px-4 py-3 text-sm font-semibold text-white hover:bg-brand-900">Terapkan</button>
                <a href="{{ route($reportRoute) }}" class="rounded-xl border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-600 hover:bg-slate-50">Reset</a>
            </div>
        </div>
        @error('divisi_id') <p class="mt-3 text-sm text-red-600">{{ $message }}</p> @enderror
        @error('bulan') <p class="mt-3 text-sm text-red-600">{{ $message }}</p> @enderror
        @error('tahun') <p class="mt-3 text-sm text-red-600">{{ $message }}</p> @enderror
        @error('status') <p class="mt-3 text-sm text-red-600">{{ $message }}</p> @enderror
    </form>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        @foreach ([
            ['label' => 'Total Karyawan', 'value' => $summary['total']],
            ['label' => 'Karyawan Aktif', 'value' => $summary['aktif']],
            ['label' => 'Karyawan Resign', 'value' => $summary['resign']],
            ['label' => 'Tingkat Kehadiran', 'value' => $summary['kehadiran'].'%'],
            ['label' => 'Total Keterlambatan', 'value' => $summary['terlambat']],
            ['label' => 'Rata-rata Kinerja', 'value' => $summary['kinerja']],
        ] as $stat)
            <article class="card p-5">
                <p class="text-sm text-slate-500">{{ $stat['label'] }}</p>
                <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $stat['value'] }}</p>
            </article>
        @endforeach
    </div>

    @if ($role === 'pimpinan')
        <section class="card mt-6 overflow-hidden">
            <div class="border-b border-slate-100 px-6 py-5">
                <h2 class="font-semibold text-slate-900">Rekap SDM per Divisi</h2>
                <p class="mt-1 text-sm text-slate-500">Jumlah karyawan, kehadiran, kinerja, dan turnover seluruh perusahaan.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[850px] text-left text-sm">
                    <thead class="bg-brand-800 text-xs uppercase text-white">
                        <tr>
                            <th class="px-6 py-4">Divisi</th>
                            <th class="px-6 py-4 text-center">Karyawan</th>
                            <th class="px-6 py-4 text-center">Kehadiran</th>
                            <th class="px-6 py-4 text-center">Rata-rata Kinerja</th>
                            <th class="px-6 py-4 text-center">Resign</th>
                            <th class="px-6 py-4 text-center">Turnover</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($division_recaps as $recap)
                            <tr class="hover:bg-brand-50/50">
                                <td class="px-6 py-4 font-semibold text-slate-800">{{ $recap['nama'] }}</td>
                                <td class="px-6 py-4 text-center">{{ $recap['jumlah_karyawan'] }}</td>
                                <td class="px-6 py-4 text-center">{{ $recap['kehadiran'] }}%</td>
                                <td class="px-6 py-4 text-center">{{ $recap['rata_rata_kinerja'] }}</td>
                                <td class="px-6 py-4 text-center">{{ $recap['resign'] }}</td>
                                <td class="px-6 py-4 text-center">{{ $recap['turnover'] }}%</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-6 py-10 text-center text-slate-400">Tidak ada data sesuai filter.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    @else
        @include('laporan.partials.karyawan')

        @if ($role === 'hrd')
            @include('laporan.partials.absensi')
        @endif

        @include('laporan.partials.kinerja')

        @if ($role === 'hrd')
            @include('laporan.partials.turnover')
        @endif
    @endif
@endsection
