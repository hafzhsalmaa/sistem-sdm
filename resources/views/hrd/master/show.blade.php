@extends('layouts.dashboard')

@php $label = $type === 'divisi' ? 'Divisi' : 'Jabatan'; @endphp
@section('title', 'Detail '.$label)

@section('content')
    <div class="mx-auto max-w-2xl">
        <div class="mb-6 flex items-center justify-between"><div><p class="text-xs font-semibold uppercase tracking-wider text-brand-700">Detail {{ $label }}</p><h1 class="mt-1 text-2xl font-semibold">{{ $item->nama }}</h1></div><a href="{{ route('hrd.'.$type.'.index') }}" class="rounded-xl bg-slate-100 px-4 py-2.5 text-sm font-semibold">Kembali</a></div>
        <div class="card divide-y divide-slate-100">
            <div class="p-5"><p class="text-xs uppercase text-slate-400">ID {{ $label }}</p><p class="mt-2 font-semibold">{{ $item->kode }}</p></div>
            <div class="p-5"><p class="text-xs uppercase text-slate-400">Nama {{ $label }}</p><p class="mt-2 font-semibold">{{ $item->nama }}</p></div>
            @if($type === 'jabatan')<div class="p-5"><p class="text-xs uppercase text-slate-400">Level</p><p class="mt-2 font-semibold">{{ $item->level }}</p></div>@endif
            <div class="p-5"><p class="text-xs uppercase text-slate-400">Jumlah Karyawan</p><p class="mt-2 font-semibold">{{ $item->karyawans_count }}</p></div>
        </div>
    </div>
@endsection
