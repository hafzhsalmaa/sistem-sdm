@extends('layouts.dashboard')

@php $label = $type === 'absensi' ? 'Absensi' : 'Turnover'; @endphp
@section('title', 'Detail '.$label)

@section('content')
    <div class="mx-auto max-w-2xl">
        <div class="mb-6 flex items-center justify-between"><div><p class="text-xs font-semibold uppercase tracking-wider text-brand-700">Detail {{ $label }}</p><h1 class="mt-1 text-2xl font-semibold">{{ $item->karyawan->nama }}</h1></div><a href="{{ route('hrd.'.$type.'.index') }}" class="rounded-xl bg-slate-100 px-4 py-2.5 text-sm font-semibold">Kembali</a></div>
        <div class="card divide-y divide-slate-100">
            <div class="p-5"><p class="text-xs uppercase text-slate-400">Karyawan</p><p class="mt-2 font-semibold">{{ $item->karyawan->kode }} - {{ $item->karyawan->nama }}</p></div>
            <div class="p-5"><p class="text-xs uppercase text-slate-400">Divisi</p><p class="mt-2 font-semibold">{{ $item->karyawan->divisi->nama }}</p></div>
            @if($type === 'absensi')
                <div class="p-5"><p class="text-xs uppercase text-slate-400">Periode</p><p class="mt-2 font-semibold">{{ $item->periode->translatedFormat('F Y') }}</p></div>
                <div class="grid grid-cols-3 gap-px bg-slate-100"><div class="bg-white p-5"><p class="text-xs text-slate-400">Hari Kerja</p><p class="mt-2 text-xl font-semibold">{{ $item->hari_kerja }}</p></div><div class="bg-white p-5"><p class="text-xs text-slate-400">Hadir</p><p class="mt-2 text-xl font-semibold">{{ $item->hadir }}</p></div><div class="bg-white p-5"><p class="text-xs text-slate-400">Terlambat</p><p class="mt-2 text-xl font-semibold">{{ $item->terlambat }}</p></div></div>
            @else
                <div class="p-5"><p class="text-xs uppercase text-slate-400">Status Kerja</p><p class="mt-2 font-semibold capitalize">{{ $item->status_kerja }}</p></div>
                <div class="p-5"><p class="text-xs uppercase text-slate-400">Tanggal Resign</p><p class="mt-2 font-semibold">{{ $item->tanggal_resign?->translatedFormat('d F Y') ?? '-' }}</p></div>
                <div class="p-5"><p class="text-xs uppercase text-slate-400">Keterangan</p><p class="mt-2 font-semibold">{{ $item->keterangan ?? '-' }}</p></div>
            @endif
        </div>
    </div>
@endsection
