@extends('layouts.dashboard')

@section('title', 'Dashboard Eksekutif')

@push('head')
    @vite('resources/js/pimpinan-dashboard.js')
@endpush

@section('content')
    <div class="space-y-6">
        <section class="grid gap-4 xl:grid-cols-3">
            <article class="rounded-2xl border border-rose-200 bg-white p-5 shadow-[0_8px_24px_rgba(136,19,55,0.05)]">
                <div class="flex items-center gap-3">
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-sky-50 text-sky-600">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v4M4.93 4.93l2.83 2.83M2 12h4M4.93 19.07l2.83-2.83M12 18a6 6 0 1 0 0-12 6 6 0 0 0 0 12zM12 18v4M19.07 19.07l-2.83-2.83M18 12h4M19.07 4.93l-2.83 2.83"/></svg>
                    </span>
                    <h2 class="text-lg font-semibold text-brand-800">Kehadiran Karyawan</h2>
                </div>
                <p class="mt-4 text-sm leading-6 text-slate-500">
                    <strong class="text-brand-800">Divisi {{ $insight_cards['kehadiran_tertinggi']['divisi'] }}</strong>
                    memiliki tingkat kehadiran tertinggi sebesar
                    <strong class="text-slate-800">{{ number_format($insight_cards['kehadiran_tertinggi']['nilai'], 2, ',', '.') }}%</strong>.
                </p>
            </article>

            <article class="rounded-2xl border border-rose-200 bg-white p-5 shadow-[0_8px_24px_rgba(136,19,55,0.05)]">
                <div class="flex items-center gap-3">
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-blue-50 text-blue-600">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M5 3h10l4 4v14H5z"/><path d="M15 3v5h5" fill="white" opacity=".65"/></svg>
                    </span>
                    <h2 class="text-lg font-semibold text-brand-800">Kinerja Karyawan</h2>
                </div>
                <p class="mt-4 text-sm leading-6 text-slate-500">
                    <strong class="text-brand-800">Divisi {{ $insight_cards['kinerja_tinggi_terbanyak']['divisi'] }}</strong>
                    memiliki jumlah karyawan berkinerja tinggi terbanyak,
                    yaitu <strong class="text-slate-800">{{ $insight_cards['kinerja_tinggi_terbanyak']['jumlah'] }} karyawan</strong>.
                </p>
            </article>

            <article class="rounded-2xl border border-rose-200 bg-white p-5 shadow-[0_8px_24px_rgba(136,19,55,0.05)]">
                <div class="flex items-center gap-3">
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-cyan-50 text-cyan-700">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 17l5-5-5-5M15 12H3M14 3h6v18h-6"/></svg>
                    </span>
                    <h2 class="text-lg font-semibold italic text-brand-800">Turnover Karyawan</h2>
                </div>
                <p class="mt-4 text-sm leading-6 text-slate-500">
                    <strong class="italic text-brand-800">Turnover</strong> sebesar
                    <strong class="text-slate-800">{{ number_format($insight_cards['persentase_turnover'], 2, ',', '.') }}%</strong>
                    dengan jumlah resign sebanyak
                    <strong class="text-slate-800">{{ $insight_cards['jumlah_resign'] }} karyawan</strong>.
                </p>
            </article>
        </section>

        <section class="rounded-3xl border border-rose-100 bg-white p-5 shadow-sm sm:p-8">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div><h2 class="text-lg font-semibold text-slate-900">Kehadiran Karyawan Tahun {{ $year }}</h2><p class="mt-1 text-xs text-slate-400">Persentase hadir dan keterlambatan Januari sampai Desember.</p></div>
                <span class="rounded-full bg-brand-50 px-3 py-1.5 text-xs font-semibold text-brand-700">Data {{ $year }}</span>
            </div>
            <div class="mt-7 h-80"><canvas id="attendanceChart"></canvas></div>
        </section>

        <section class="rounded-3xl border border-rose-100 bg-white p-5 shadow-sm sm:p-8">
            <div><h2 class="text-lg font-semibold text-slate-900">Department</h2><p class="mt-1 text-xs text-slate-400">Ringkasan kedisiplinan karyawan pada setiap divisi.</p></div>
            <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                @foreach ($department_cards as $department)
                    <article class="h-full rounded-2xl border border-rose-300 bg-white px-4 py-4 transition duration-200 hover:-translate-y-0.5 hover:shadow-md">
                        <h3 class="text-xs font-semibold leading-4 text-brand-700">{{ $department['nama'] }}</h3>
                        <div class="mt-2 grid grid-cols-[3.5rem_minmax(0,1fr)] items-center">
                            <div class="border-r border-slate-200/80 pr-3">
                                <p class="text-4xl font-semibold leading-none tracking-tight text-black">{{ $department['jumlah_karyawan'] }}</p>
                            </div>
                            <dl class="min-w-0 space-y-2 pl-3 text-[10px] leading-4">
                                <div class="flex items-center justify-between gap-2">
                                    <dt class="truncate text-slate-500">Persentase Kehadiran</dt>
                                    <dd class="shrink-0 font-semibold text-slate-900">{{ number_format($department['persentase_kehadiran'], 2, ',', '.') }}%</dd>
                                </div>
                                <div class="flex items-center justify-between gap-2">
                                    <dt class="truncate text-slate-500">Persentase Ketidakhadiran</dt>
                                    <dd class="shrink-0 font-semibold text-slate-900">{{ number_format($department['persentase_ketidakhadiran'], 2, ',', '.') }}%</dd>
                                </div>
                                <div class="flex items-center justify-between gap-2">
                                    <dt class="truncate text-slate-500">Persentase Keterlambatan</dt>
                                    <dd class="shrink-0 font-semibold text-slate-900">{{ number_format($department['persentase_keterlambatan'], 2, ',', '.') }}%</dd>
                                </div>
                            </dl>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

        <section class="grid gap-6 2xl:grid-cols-2">
            <article class="flex h-[30rem] flex-col rounded-3xl border border-rose-100 bg-white p-5 shadow-sm sm:p-7">
                <div><h2 class="text-lg font-semibold italic text-slate-900">Turnover Karyawan</h2><p class="mt-1 text-xs text-slate-400">Jumlah karyawan resign per bulan tahun 2023-2025.</p></div>
                <div class="mt-5 min-h-0 flex-1 overflow-y-auto pr-2">
                    <div class="h-[32rem]"><canvas id="turnoverChart"></canvas></div>
                </div>
                <p class="mt-3 shrink-0 text-center text-xs text-slate-400">Data 2023 dan 2024 merupakan data simulasi. Data 2025 berasal dari database.</p>
            </article>

            <article class="h-[30rem] rounded-3xl border border-rose-100 bg-white p-5 shadow-sm sm:p-7">
                <div><h2 class="text-lg font-semibold text-slate-900">Rata-rata Kinerja Karyawan</h2><p class="mt-1 text-xs text-slate-400">Perbandingan nilai rata-rata per divisi sepanjang {{ $year }}.</p></div>
                <div class="mt-6 h-[22rem]"><canvas id="performanceChart"></canvas></div>
            </article>
        </section>

        <section class="rounded-3xl border border-rose-100 bg-white p-5 shadow-sm sm:p-8">
            <div><h2 class="text-lg font-semibold text-slate-900">Daftar Karyawan dengan Kinerja Tertinggi</h2><p class="mt-1 text-xs text-slate-400">Lima nilai kinerja tertinggi dari database.</p></div>
            <div class="mt-6 overflow-x-auto">
                <table class="w-full min-w-[650px] border-separate border-spacing-y-2 text-left text-sm">
                    <thead><tr class="bg-brand-700 text-xs text-white"><th class="rounded-l-xl px-6 py-3">No</th><th class="px-6 py-3">Nama Karyawan</th><th class="px-6 py-3">Divisi</th><th class="rounded-r-xl px-6 py-3 text-center">Nilai Kinerja</th></tr></thead>
                    <tbody>
                        @forelse ($top_performers as $employee)
                            <tr class="{{ $loop->even ? 'bg-rose-50' : 'bg-white' }}">
                                <td class="rounded-l-xl px-6 py-3 font-medium">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</td>
                                <td class="px-6 py-3 font-medium text-slate-800">{{ $employee['nama'] }}</td>
                                <td class="px-6 py-3 text-slate-600">{{ $employee['divisi'] }}</td>
                                <td class="rounded-r-xl px-6 py-3 text-center font-semibold text-brand-800">{{ number_format($employee['nilai_kinerja'], 0) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-6 py-10 text-center text-slate-400">Belum ada data penilaian kinerja.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    <script>
        window.executiveDashboard = {
            attendance: {{ Illuminate\Support\Js::from($attendance_chart) }},
            turnover: {{ Illuminate\Support\Js::from($turnover_chart) }},
            performance: {{ Illuminate\Support\Js::from($performance_chart) }},
        };
    </script>
@endpush
