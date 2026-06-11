@extends('layouts.dashboard')

@section('title', $content['title'])

@section('content')
    <section class="relative overflow-hidden rounded-3xl bg-brand-800 px-6 py-8 text-white shadow-xl shadow-brand-900/10 sm:px-9">
        <div class="absolute -right-10 -top-24 h-64 w-64 rounded-full bg-pink-300/20 blur-2xl"></div>
        <div class="relative max-w-2xl">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-pink-200">{{ $content['eyebrow'] }}</p>
            <h1 class="mt-3 text-2xl font-semibold tracking-tight sm:text-3xl">{{ $content['title'] }}</h1>
            <p class="mt-3 text-sm leading-6 text-pink-50/75">{{ $content['description'] }}</p>
        </div>
    </section>

    <section class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($content['stats'] as $stat)
            @php
                $tones = [
                    'maroon' => ['bg' => 'bg-brand-100', 'text' => 'text-brand-700', 'bar' => 'bg-brand-600'],
                    'blue' => ['bg' => 'bg-sky-100', 'text' => 'text-sky-700', 'bar' => 'bg-sky-500'],
                    'pink' => ['bg' => 'bg-pink-100', 'text' => 'text-pink-700', 'bar' => 'bg-pink-500'],
                    'gray' => ['bg' => 'bg-slate-100', 'text' => 'text-slate-600', 'bar' => 'bg-slate-400'],
                ];
                $tone = $tones[$stat['tone']];
            @endphp
            <article class="card p-5">
                <div class="flex items-start justify-between">
                    <div><p class="text-sm font-medium text-slate-500">{{ $stat['label'] }}</p><p class="mt-3 text-3xl font-semibold text-slate-900">{{ $stat['value'] }}</p></div>
                    <span class="grid h-10 w-10 place-items-center rounded-xl {{ $tone['bg'] }} {{ $tone['text'] }}"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19V9M10 19V5M16 19v-7M22 19H2"/></svg></span>
                </div>
                <div class="mt-5 flex items-center gap-2 text-xs text-slate-400"><span class="h-1.5 w-1.5 rounded-full {{ $tone['bar'] }}"></span>{{ $stat['change'] }}</div>
            </article>
        @endforeach
    </section>

    <section class="mt-6 grid gap-6 xl:grid-cols-[1.4fr_1fr]">
        <article class="card p-6">
            <div><h2 class="font-semibold text-slate-900">Grafik Kedisiplinan per Divisi</h2><p class="mt-1 text-xs text-slate-400">Periode {{ $attendancePeriod->translatedFormat('F Y') }}</p></div>
            <div class="mt-7 space-y-5">
                @foreach ($departmentCards as $department)
                    <div>
                        <div class="mb-2 flex justify-between text-xs"><span class="font-semibold text-slate-600">{{ $department['nama'] }}</span><span class="text-slate-400">{{ $department['persentase_kehadiran'] }}% hadir</span></div>
                        <div class="flex h-3 overflow-hidden rounded-full bg-slate-100">
                            <div class="bg-brand-700" style="width: {{ $department['persentase_kehadiran'] }}%"></div>
                            <div class="bg-gray-300" style="width: {{ $department['persentase_ketidakhadiran'] }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </article>

        <article class="card p-6">
            <h2 class="font-semibold text-slate-900">Insight Utama</h2>
            <p class="mt-1 text-xs text-slate-400">Hasil pengolahan otomatis data SDM</p>
            <div class="mt-6 space-y-4">
                <div class="rounded-xl bg-sky-50 p-4"><p class="text-xs text-sky-600">Kehadiran tertinggi</p><p class="mt-1 font-semibold text-sky-900">{{ $insightCards['kehadiran_tertinggi']['divisi'] }} - {{ $insightCards['kehadiran_tertinggi']['nilai'] }}%</p></div>
                <div class="rounded-xl bg-pink-50 p-4"><p class="text-xs text-pink-600">Karyawan berkinerja tinggi</p><p class="mt-1 font-semibold text-pink-900">{{ $insightCards['jumlah_kinerja_tinggi'] }} orang</p></div>
                <div class="rounded-xl bg-slate-100 p-4"><p class="text-xs text-slate-500">Turnover perusahaan/cakupan</p><p class="mt-1 font-semibold text-slate-900">{{ $insightCards['persentase_turnover'] }}% ({{ $insightCards['jumlah_resign'] }} resign)</p></div>
            </div>
        </article>
    </section>

    <section class="mt-6">
        <div class="mb-4"><h2 class="font-semibold text-slate-900">Informasi Department</h2><p class="mt-1 text-xs text-slate-400">Perbandingan kehadiran, ketidakhadiran, keterlambatan, dan kinerja.</p></div>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ($departmentCards as $department)
                <article class="card flex h-full flex-col p-5 transition duration-200 hover:-translate-y-0.5 hover:border-brand-100 hover:shadow-md">
                    <div class="flex min-h-16 items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-xs font-semibold tracking-wide text-brand-700">{{ $department['kode'] }}</p>
                            <h3 class="mt-1 text-sm font-semibold leading-5 text-slate-900">{{ $department['nama'] }}</h3>
                        </div>
                        <span class="shrink-0 rounded-lg bg-brand-50 px-2.5 py-1.5 text-xs font-medium text-brand-700">
                            {{ $department['jumlah_karyawan'] }} karyawan
                        </span>
                    </div>
                    <dl class="mt-4 grid flex-1 grid-cols-2 gap-x-4 gap-y-4 border-t border-slate-100 pt-4 text-sm">
                        <div><dt class="text-xs text-slate-400">Kehadiran</dt><dd class="mt-1 font-semibold text-emerald-700">{{ $department['persentase_kehadiran'] }}%</dd></div>
                        <div><dt class="text-xs text-slate-400">Tidak Hadir</dt><dd class="mt-1 font-semibold text-red-600">{{ $department['persentase_ketidakhadiran'] }}%</dd></div>
                        <div><dt class="text-xs text-slate-400">Keterlambatan</dt><dd class="mt-1 font-semibold text-amber-700">{{ $department['persentase_keterlambatan'] }}%</dd></div>
                        <div><dt class="text-xs text-slate-400">Rata-rata Kinerja</dt><dd class="mt-1 font-semibold text-sky-700">{{ $department['rata_rata_kinerja'] }}</dd></div>
                    </dl>
                </article>
            @endforeach
        </div>
    </section>

    <section class="card mt-6 overflow-hidden">
        <div class="border-b border-slate-100 px-6 py-5"><h2 class="font-semibold text-slate-900">Top 5 Karyawan Berkinerja Tertinggi</h2><p class="mt-1 text-xs text-slate-400">Periode {{ $performancePeriod->translatedFormat('F Y') }}</p></div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[650px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase text-slate-400"><tr><th class="px-6 py-4">Peringkat</th><th class="px-6 py-4">Karyawan</th><th class="px-6 py-4">Divisi</th><th class="px-6 py-4">Nilai</th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($topPerformers as $employee)
                        <tr><td class="px-6 py-4 font-semibold text-brand-700">#{{ $loop->iteration }}</td><td class="px-6 py-4 font-medium">{{ $employee['kode'] }} - {{ $employee['nama'] }}</td><td class="px-6 py-4 text-slate-500">{{ $employee['divisi'] }}</td><td class="px-6 py-4 font-semibold">{{ $employee['nilai_kinerja'] }}</td></tr>
                    @empty
                        <tr><td colspan="4" class="px-6 py-10 text-center text-slate-400">Belum ada data penilaian.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
