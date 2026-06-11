@extends('layouts.dashboard')

@section('title', $item->exists ? 'Edit Penilaian' : 'Input Penilaian')

@section('content')
    <div class="mx-auto max-w-2xl">
        <h1 class="text-2xl font-semibold">{{ $item->exists ? 'Edit' : 'Input' }} Penilaian Kinerja</h1>
        <p class="mt-1 text-sm text-slate-500">Pilihan karyawan hanya berasal dari Divisi {{ auth()->user()->divisi->nama }}.</p>
        <form class="card mt-6 grid gap-5 p-6 sm:grid-cols-2" method="POST" action="{{ $item->exists ? route('manajer.penilaian-kinerja.update', $item) : route('manajer.penilaian-kinerja.store') }}">
            @csrf @if($item->exists) @method('PUT') @endif
            <div class="sm:col-span-2"><label class="mb-2 block text-sm font-medium">Karyawan</label><select class="form-input" name="karyawan_id">@foreach($karyawans as $karyawan)<option value="{{ $karyawan->id }}" @selected((int)old('karyawan_id', $item->karyawan_id) === $karyawan->id)>{{ $karyawan->kode }} - {{ $karyawan->nama }}</option>@endforeach</select>@error('karyawan_id')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror</div>
            <div><label class="mb-2 block text-sm font-medium">Periode Bulan</label><select class="form-input" name="periode_bulan">@foreach(range(1,12) as $month)<option value="{{ $month }}" @selected((int)old('periode_bulan', $item->periode?->month ?? now()->month) === $month)>{{ \Carbon\Carbon::create(null, $month)->translatedFormat('F') }}</option>@endforeach</select>@error('periode_bulan')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror</div>
            <div><label class="mb-2 block text-sm font-medium">Tahun</label><input class="form-input" type="number" min="2000" max="2100" name="tahun" value="{{ old('tahun', $item->periode?->year ?? now()->year) }}" required>@error('tahun')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror</div>
            <div><label class="mb-2 block text-sm font-medium">Nilai Kinerja</label><input class="form-input" type="number" min="0" max="100" step="0.01" name="nilai_kinerja" value="{{ old('nilai_kinerja', $item->nilai_kinerja) }}" required>@error('nilai_kinerja')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror</div>
            <div class="sm:col-span-2"><label class="mb-2 block text-sm font-medium">Catatan</label><textarea class="form-input" name="catatan" rows="4">{{ old('catatan', $item->catatan) }}</textarea>@error('catatan')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror</div>
            <div class="flex gap-3 sm:col-span-2"><button class="rounded-xl bg-brand-800 px-5 py-3 text-sm font-semibold text-white">Simpan</button><a href="{{ route('manajer.penilaian-kinerja.index') }}" class="rounded-xl bg-slate-100 px-5 py-3 text-sm font-semibold">Batal</a></div>
        </form>
    </div>
@endsection
