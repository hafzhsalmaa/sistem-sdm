@extends('layouts.dashboard')

@section('title', $item->exists ? 'Edit Karyawan' : 'Tambah Karyawan')

@section('content')
    <div class="mx-auto max-w-4xl">
        <div><h1 class="text-2xl font-semibold text-slate-900">{{ $item->exists ? 'Edit' : 'Tambah' }} Karyawan</h1><p class="mt-1 text-sm text-slate-500">Lengkapi seluruh informasi utama karyawan.</p></div>
        <form class="card mt-6 grid gap-5 p-6 sm:grid-cols-2" method="POST" action="{{ $item->exists ? route('hrd.karyawan.update', $item) : route('hrd.karyawan.store') }}">
            @csrf @if($item->exists) @method('PUT') @endif
            @php
                $fieldClass = fn ($field) => 'form-input '.($errors->has($field) ? 'border-red-400 focus:border-red-500 focus:ring-red-100' : '');
            @endphp
            <div><label class="mb-2 block text-sm font-medium">ID Karyawan</label><input class="{{ $fieldClass('kode') }}" name="kode" value="{{ old('kode', $item->kode) }}" placeholder="Contoh: K041" required>@error('kode')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror</div>
            <div><label class="mb-2 block text-sm font-medium">Nama Karyawan</label><input class="{{ $fieldClass('nama') }}" name="nama" value="{{ old('nama', $item->nama) }}" required>@error('nama')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror</div>
            <div><label class="mb-2 block text-sm font-medium">Divisi</label><select class="{{ $fieldClass('divisi_id') }}" name="divisi_id">@foreach($divisis as $divisi)<option value="{{ $divisi->id }}" @selected((int) old('divisi_id', $item->divisi_id) === $divisi->id)>{{ $divisi->kode }} - {{ $divisi->nama }}</option>@endforeach</select>@error('divisi_id')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror</div>
            <div><label class="mb-2 block text-sm font-medium">Jabatan</label><select class="{{ $fieldClass('jabatan_id') }}" name="jabatan_id">@foreach($jabatans as $jabatan)<option value="{{ $jabatan->id }}" @selected((int) old('jabatan_id', $item->jabatan_id) === $jabatan->id)>{{ $jabatan->kode }} - {{ $jabatan->nama }}</option>@endforeach</select>@error('jabatan_id')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror</div>
            <div><label class="mb-2 block text-sm font-medium">Jenis Kelamin</label><select class="{{ $fieldClass('jenis_kelamin') }}" name="jenis_kelamin"><option value="L" @selected(old('jenis_kelamin', $item->jenis_kelamin) === 'L')>Laki-laki</option><option value="P" @selected(old('jenis_kelamin', $item->jenis_kelamin) === 'P')>Perempuan</option></select>@error('jenis_kelamin')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror</div>
            <div><label class="mb-2 block text-sm font-medium">Umur</label><input class="{{ $fieldClass('umur') }}" type="number" min="17" max="70" name="umur" value="{{ old('umur', $item->umur) }}" required>@error('umur')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror</div>
            <div><label class="mb-2 block text-sm font-medium">Tanggal Masuk</label><input class="{{ $fieldClass('tanggal_masuk') }}" type="date" name="tanggal_masuk" value="{{ old('tanggal_masuk', $item->tanggal_masuk?->format('Y-m-d')) }}" required>@error('tanggal_masuk')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror</div>
            <div><label class="mb-2 block text-sm font-medium">Status</label><select class="{{ $fieldClass('status') }}" name="status"><option value="aktif" @selected(old('status', $item->status ?? 'aktif') === 'aktif')>Aktif</option><option value="resign" @selected(old('status', $item->status) === 'resign')>Resign</option></select>@error('status')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror</div>
            <div><label class="mb-2 block text-sm font-medium">Status Kerja</label><select class="{{ $fieldClass('status_kerja') }}" name="status_kerja">@foreach(['tetap' => 'Tetap','kontrak' => 'Kontrak','percobaan' => 'Percobaan'] as $value => $label)<option value="{{ $value }}" @selected(old('status_kerja', $item->status_kerja) === $value)>{{ $label }}</option>@endforeach</select>@error('status_kerja')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror</div>
            <div class="flex gap-3 sm:col-span-2"><button class="rounded-xl bg-brand-800 px-5 py-3 text-sm font-semibold text-white hover:bg-brand-700">Simpan</button><a href="{{ route('hrd.karyawan.index') }}" class="rounded-xl bg-slate-100 px-5 py-3 text-sm font-semibold text-slate-600">Batal</a></div>
        </form>
    </div>
@endsection
