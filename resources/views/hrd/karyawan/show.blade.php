@extends('layouts.dashboard')

@section('title', 'Detail Karyawan')

@section('content')
    <div class="mx-auto max-w-4xl">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-3"><div><p class="text-xs font-semibold uppercase tracking-wider text-brand-700">Detail Karyawan</p><h1 class="mt-1 text-2xl font-semibold text-slate-900">{{ $item->nama }}</h1></div><div class="flex gap-2"><a href="{{ route('hrd.karyawan.edit', $item) }}" class="rounded-xl bg-sky-600 px-4 py-2.5 text-sm font-semibold text-white">Edit</a><a href="{{ route('hrd.karyawan.index') }}" class="rounded-xl bg-slate-100 px-4 py-2.5 text-sm font-semibold text-slate-600">Kembali</a></div></div>
        <div class="card overflow-hidden">
            <div class="grid gap-px bg-slate-100 sm:grid-cols-2">
                @foreach([
                    'ID Karyawan' => $item->kode,
                    'Nama' => $item->nama,
                    'Divisi' => $item->divisi->nama,
                    'Jabatan' => $item->jabatan->nama,
                    'Jenis Kelamin' => $item->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan',
                    'Umur' => $item->umur.' tahun',
                    'Tanggal Masuk' => $item->tanggal_masuk->translatedFormat('d F Y'),
                    'Status' => ucfirst($item->status),
                    'Status Kerja' => ucfirst($item->status_kerja),
                    'Jumlah Data Absensi' => $item->absensis->count(),
                    'Jumlah Penilaian' => $item->penilaianKinerjas->count(),
                ] as $label => $value)
                    <div class="bg-white p-5"><p class="text-xs font-medium uppercase tracking-wide text-slate-400">{{ $label }}</p><p class="mt-2 font-semibold text-slate-800">{{ $value }}</p></div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
