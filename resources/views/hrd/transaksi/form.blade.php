@extends('layouts.dashboard')

@php $labels = ['absensi' => 'Absensi', 'penilaian-kinerja' => 'Penilaian Kinerja', 'turnover' => 'Turnover']; $label = $labels[$type]; @endphp
@section('title', ($item->exists ? 'Edit ' : 'Tambah ').$label)

@section('content')
    <div class="mx-auto max-w-2xl">
        <h1 class="text-2xl font-semibold">{{ $item->exists ? 'Edit' : 'Tambah' }} {{ $label }}</h1>
        <form class="card mt-6 grid gap-5 p-6 sm:grid-cols-2" method="POST" action="{{ $item->exists ? route('hrd.'.$type.'.update', $item) : route('hrd.'.$type.'.store') }}">
            @csrf @if($item->exists) @method('PUT') @endif
            <div class="sm:col-span-2"><label class="mb-2 block text-sm font-medium">Karyawan</label><select class="form-input" name="karyawan_id">@foreach($karyawans as $karyawan)<option value="{{ $karyawan->id }}" @selected((int)old('karyawan_id', $item->karyawan_id) === $karyawan->id)>{{ $karyawan->kode }} - {{ $karyawan->nama }} ({{ $karyawan->divisi->nama }})</option>@endforeach</select>@error('karyawan_id')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror</div>
            @if($type === 'absensi')
                <div><label class="mb-2 block text-sm font-medium">Periode Bulan</label><select class="form-input" name="bulan">@foreach(range(1,12) as $month)<option value="{{ $month }}" @selected((int)old('bulan', $item->periode?->month ?? now()->month) === $month)>{{ \Carbon\Carbon::create(null, $month)->translatedFormat('F') }}</option>@endforeach</select>@error('bulan')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror</div>
                <div><label class="mb-2 block text-sm font-medium">Tahun</label><input class="form-input" type="number" name="tahun" value="{{ old('tahun', $item->periode?->year ?? now()->year) }}" required>@error('tahun')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror</div>
                <div><label class="mb-2 block text-sm font-medium">Hari Kerja</label><input class="form-input" type="number" name="hari_kerja" value="{{ old('hari_kerja', $item->hari_kerja) }}" required>@error('hari_kerja')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror</div>
                <div><label class="mb-2 block text-sm font-medium">Hadir</label><input class="form-input" type="number" name="hadir" value="{{ old('hadir', $item->hadir) }}" required>@error('hadir')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror</div>
                <div><label class="mb-2 block text-sm font-medium">Terlambat</label><input class="form-input" type="number" name="terlambat" value="{{ old('terlambat', $item->terlambat ?? 0) }}" required>@error('terlambat')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror</div>
            @elseif($type === 'penilaian-kinerja')
                <div><label class="mb-2 block text-sm font-medium">Periode</label><input class="form-input" type="date" name="periode" value="{{ old('periode', $item->periode?->format('Y-m-d')) }}" required></div><div><label class="mb-2 block text-sm font-medium">Nilai Kinerja</label><input class="form-input" type="number" step="0.01" min="0" max="100" name="nilai_kinerja" value="{{ old('nilai_kinerja', $item->nilai_kinerja) }}" required></div><div class="sm:col-span-2"><label class="mb-2 block text-sm font-medium">Catatan</label><textarea class="form-input" name="catatan">{{ old('catatan', $item->catatan) }}</textarea></div>
            @else
                <div><label class="mb-2 block text-sm font-medium">Status Kerja</label><select class="form-input" name="status_kerja"><option value="aktif" @selected(old('status_kerja', $item->status_kerja ?? 'aktif') === 'aktif')>Aktif</option><option value="resign" @selected(old('status_kerja', $item->status_kerja) === 'resign')>Resign</option></select>@error('status_kerja')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror</div>
                <div><label class="mb-2 block text-sm font-medium">Tanggal Resign</label><input class="form-input" type="date" name="tanggal_resign" value="{{ old('tanggal_resign', $item->tanggal_resign?->format('Y-m-d')) }}">@error('tanggal_resign')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror</div>
                <div class="sm:col-span-2"><label class="mb-2 block text-sm font-medium">Keterangan</label><textarea class="form-input" name="keterangan">{{ old('keterangan', $item->keterangan) }}</textarea>@error('keterangan')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror</div>
            @endif
            <div class="flex gap-3 sm:col-span-2"><button class="rounded-xl bg-brand-800 px-5 py-3 text-sm font-semibold text-white">Simpan</button><a href="{{ route('hrd.'.$type.'.index') }}" class="rounded-xl bg-slate-100 px-5 py-3 text-sm font-semibold">Batal</a></div>
        </form>
    </div>
@endsection
