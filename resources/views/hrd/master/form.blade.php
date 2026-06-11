@extends('layouts.dashboard')

@php $label = $type === 'divisi' ? 'Divisi' : 'Jabatan'; @endphp
@section('title', ($item->exists ? 'Edit ' : 'Tambah ').$label)

@section('content')
    <div class="mx-auto max-w-xl"><h1 class="text-2xl font-semibold">{{ $item->exists ? 'Edit' : 'Tambah' }} {{ $label }}</h1><form class="card mt-6 space-y-5 p-6" method="POST" action="{{ $item->exists ? route('hrd.'.$type.'.update', $item) : route('hrd.'.$type.'.store') }}">@csrf @if($item->exists) @method('PUT') @endif
        <div><label class="mb-2 block text-sm font-medium">ID {{ $label }}</label><input class="form-input" name="kode" value="{{ old('kode', $item->kode) }}" required>@error('kode')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror</div>
        <div><label class="mb-2 block text-sm font-medium">Nama {{ $label }}</label><input class="form-input" name="nama" value="{{ old('nama', $item->nama) }}" required>@error('nama')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror</div>
        @if($type === 'divisi')<div><label class="mb-2 block text-sm font-medium">Deskripsi</label><textarea class="form-input" name="deskripsi">{{ old('deskripsi', $item->deskripsi) }}</textarea>@error('deskripsi')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror</div>@else<div><label class="mb-2 block text-sm font-medium">Level</label><input class="form-input" type="number" min="1" max="10" name="level" value="{{ old('level', $item->level ?? 1) }}" required>@error('level')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror</div>@endif
        <div class="flex gap-3"><button class="rounded-xl bg-brand-800 px-5 py-3 text-sm font-semibold text-white">Simpan</button><a class="rounded-xl bg-slate-100 px-5 py-3 text-sm font-semibold" href="{{ route('hrd.'.$type.'.index') }}">Batal</a></div>
    </form></div>
@endsection
