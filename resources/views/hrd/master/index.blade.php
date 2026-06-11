@extends('layouts.dashboard')

@php $label = $type === 'divisi' ? 'Divisi' : 'Jabatan'; @endphp
@section('title', 'Data '.$label)

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div><h1 class="text-2xl font-semibold">Data {{ $label }}</h1><p class="mt-1 text-sm text-slate-500">Kelola master {{ strtolower($label) }} perusahaan.</p></div>
        <a href="{{ route('hrd.'.$type.'.create') }}" class="rounded-xl bg-brand-800 px-4 py-2.5 text-sm font-semibold text-white">Tambah {{ $label }}</a>
    </div>
    <form method="GET" class="card mb-5 flex flex-col gap-3 p-4 sm:flex-row">
        <input class="form-input flex-1" name="search" value="{{ request('search') }}" placeholder="Cari ID atau nama {{ strtolower($label) }}">
        <button class="rounded-xl bg-slate-800 px-5 py-3 text-sm font-semibold text-white">Cari</button>
        <a href="{{ route('hrd.'.$type.'.index') }}" class="rounded-xl bg-slate-100 px-5 py-3 text-center text-sm font-semibold text-slate-600">Reset</a>
    </form>
    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[650px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-400"><tr><th class="px-5 py-4">ID {{ $label }}</th><th class="px-5 py-4">Nama {{ $label }}</th>@if($type === 'jabatan')<th class="px-5 py-4">Level</th>@endif<th class="px-5 py-4">Karyawan</th><th class="px-5 py-4">Aksi</th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($items as $item)
                        <tr class="hover:bg-slate-50/70"><td class="px-5 py-4 font-semibold text-brand-800">{{ $item->kode }}</td><td class="px-5 py-4 font-medium">{{ $item->nama }}</td>@if($type === 'jabatan')<td class="px-5 py-4">{{ $item->level }}</td>@endif<td class="px-5 py-4">{{ $item->karyawans_count }}</td><td class="px-5 py-4"><div class="flex gap-3"><a class="font-semibold text-brand-700" href="{{ route('hrd.'.$type.'.show', $item) }}">Detail</a><a class="font-semibold text-sky-700" href="{{ route('hrd.'.$type.'.edit', $item) }}">Edit</a><form method="POST" action="{{ route('hrd.'.$type.'.destroy', $item) }}" onsubmit="return confirm('Hapus data ini?')">@csrf @method('DELETE')<button class="font-semibold text-red-600">Hapus</button></form></div></td></tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-12 text-center text-slate-400">Data tidak ditemukan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 p-4">{{ $items->links() }}</div>
    </div>
@endsection
