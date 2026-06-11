@extends('layouts.dashboard')

@php
    $labels = ['absensi' => 'Absensi', 'penilaian-kinerja' => 'Penilaian Kinerja', 'turnover' => 'Turnover'];
    $label = $labels[$type];
@endphp
@section('title', $label)

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div><h1 class="text-2xl font-semibold">{{ $label }}</h1><p class="mt-1 text-sm text-slate-500">Kelola data {{ strtolower($label) }} seluruh perusahaan.</p></div>
        <a href="{{ route('hrd.'.$type.'.create') }}" class="rounded-xl bg-brand-800 px-4 py-2.5 text-sm font-semibold text-white">Tambah Data</a>
    </div>

    @if($type !== 'penilaian-kinerja')
        <form method="GET" class="card mb-5 grid gap-3 p-4 {{ $type === 'absensi' ? 'md:grid-cols-[1fr_200px_120px_130px_auto]' : 'md:grid-cols-[1fr_200px_160px_auto]' }}">
            <input class="form-input" name="search" value="{{ request('search') }}" placeholder="Cari ID atau nama karyawan">
            <select class="form-input" name="divisi"><option value="">Semua divisi</option>@foreach($divisis as $divisi)<option value="{{ $divisi->id }}" @selected((int)request('divisi') === $divisi->id)>{{ $divisi->nama }}</option>@endforeach</select>
            @if($type === 'absensi')
                <select class="form-input" name="bulan"><option value="">Bulan</option>@foreach(range(1,12) as $month)<option value="{{ $month }}" @selected((int)request('bulan') === $month)>{{ \Carbon\Carbon::create(null, $month)->translatedFormat('F') }}</option>@endforeach</select>
                <input class="form-input" type="number" name="tahun" value="{{ request('tahun') }}" placeholder="Tahun">
            @else
                <select class="form-input" name="status"><option value="">Semua status</option><option value="aktif" @selected(request('status') === 'aktif')>Aktif</option><option value="resign" @selected(request('status') === 'resign')>Resign</option></select>
            @endif
            <div class="flex gap-2"><button class="rounded-xl bg-slate-800 px-4 py-3 text-sm font-semibold text-white">Filter</button><a href="{{ route('hrd.'.$type.'.index') }}" class="rounded-xl bg-slate-100 px-4 py-3 text-sm font-semibold">Reset</a></div>
        </form>
    @endif

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[900px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-400"><tr><th class="px-5 py-4">Karyawan</th><th class="px-5 py-4">Divisi</th>@if($type === 'absensi')<th class="px-5 py-4">Bulan</th><th class="px-5 py-4">Tahun</th><th class="px-5 py-4">Hari Kerja</th><th class="px-5 py-4">Hadir</th><th class="px-5 py-4">Terlambat</th>@elseif($type === 'penilaian-kinerja')<th class="px-5 py-4">Periode</th><th class="px-5 py-4">Nilai</th><th class="px-5 py-4">Catatan</th>@else<th class="px-5 py-4">Status Kerja</th><th class="px-5 py-4">Tanggal Resign</th><th class="px-5 py-4">Keterangan</th>@endif<th class="px-5 py-4">Aksi</th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($items as $item)
                        <tr class="hover:bg-slate-50/70"><td class="px-5 py-4 font-medium">{{ $item->karyawan->kode }} - {{ $item->karyawan->nama }}</td><td class="px-5 py-4">{{ $item->karyawan->divisi->nama }}</td>
                            @if($type === 'absensi')
                                <td class="px-5 py-4">{{ $item->periode->translatedFormat('F') }}</td><td class="px-5 py-4">{{ $item->periode->year }}</td><td class="px-5 py-4">{{ $item->hari_kerja }}</td><td class="px-5 py-4">{{ $item->hadir }}</td><td class="px-5 py-4">{{ $item->terlambat }}</td>
                            @elseif($type === 'penilaian-kinerja')
                                <td class="px-5 py-4">{{ $item->periode->format('m/Y') }}</td><td class="px-5 py-4 font-semibold">{{ $item->nilai_kinerja }}</td><td class="max-w-xs truncate px-5 py-4">{{ $item->catatan }}</td>
                            @else
                                <td class="px-5 py-4"><span class="rounded-full px-3 py-1 text-xs font-semibold {{ $item->status_kerja === 'aktif' ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700' }}">{{ ucfirst($item->status_kerja) }}</span></td><td class="px-5 py-4">{{ $item->tanggal_resign?->format('d/m/Y') ?? '-' }}</td><td class="px-5 py-4">{{ $item->keterangan ?? '-' }}</td>
                            @endif
                            <td class="px-5 py-4"><div class="flex gap-3">@if($type !== 'penilaian-kinerja')<a class="font-semibold text-brand-700" href="{{ route('hrd.'.$type.'.show', $item) }}">Detail</a>@endif<a class="font-semibold text-sky-700" href="{{ route('hrd.'.$type.'.edit', $item) }}">Edit</a><form method="POST" action="{{ route('hrd.'.$type.'.destroy', $item) }}" onsubmit="return confirm('Hapus data ini?')">@csrf @method('DELETE')<button class="font-semibold text-red-600">Hapus</button></form></div></td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="px-5 py-12 text-center text-slate-400">Data tidak ditemukan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 p-4">{{ $items->links() }}</div>
    </div>
@endsection
