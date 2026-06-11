@extends('layouts.dashboard')

@section('title', 'Data Karyawan')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-slate-900">Data Karyawan</h1>
            <p class="mt-1 text-sm text-slate-500">Tambah, lihat detail, edit, dan hapus data karyawan.</p>
        </div>
        <a href="{{ route('hrd.karyawan.create') }}" class="rounded-xl bg-brand-800 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-brand-700">Tambah Karyawan</a>
    </div>

    <form method="GET" class="card mb-5 grid gap-3 p-4 md:grid-cols-[1fr_220px_180px_auto]">
        <input class="form-input" name="search" value="{{ request('search') }}" placeholder="Cari ID atau nama karyawan">
        <select class="form-input" name="divisi">
            <option value="">Semua divisi</option>
            @foreach ($divisis as $divisi)
                <option value="{{ $divisi->id }}" @selected((int) request('divisi') === $divisi->id)>{{ $divisi->nama }}</option>
            @endforeach
        </select>
        <select class="form-input" name="status">
            <option value="">Semua status</option>
            <option value="aktif" @selected(request('status') === 'aktif')>Aktif</option>
            <option value="resign" @selected(request('status') === 'resign')>Resign</option>
        </select>
        <div class="flex gap-2">
            <button class="rounded-xl bg-slate-800 px-4 py-3 text-sm font-semibold text-white">Filter</button>
            <a href="{{ route('hrd.karyawan.index') }}" class="rounded-xl bg-slate-100 px-4 py-3 text-sm font-semibold text-slate-600">Reset</a>
        </div>
    </form>

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[1000px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-400">
                    <tr><th class="px-5 py-4">ID Karyawan</th><th class="px-5 py-4">Nama</th><th class="px-5 py-4">Divisi</th><th class="px-5 py-4">Jabatan</th><th class="px-5 py-4">Status</th><th class="px-5 py-4">Status Kerja</th><th class="px-5 py-4">Aksi</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($items as $item)
                        <tr class="transition hover:bg-slate-50/70">
                            <td class="px-5 py-4 font-semibold text-brand-800">{{ $item->kode }}</td>
                            <td class="px-5 py-4 font-medium text-slate-800">{{ $item->nama }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ $item->divisi->nama }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ $item->jabatan->nama }}</td>
                            <td class="px-5 py-4"><span class="rounded-full px-3 py-1 text-xs font-semibold {{ $item->status === 'aktif' ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700' }}">{{ ucfirst($item->status) }}</span></td>
                            <td class="px-5 py-4 capitalize text-slate-600">{{ $item->status_kerja }}</td>
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <a class="font-semibold text-brand-700" href="{{ route('hrd.karyawan.show', $item) }}">Detail</a>
                                    <a class="font-semibold text-sky-700" href="{{ route('hrd.karyawan.edit', $item) }}">Edit</a>
                                    <form method="POST" action="{{ route('hrd.karyawan.destroy', $item) }}" onsubmit="return confirm('Hapus data karyawan ini?')">
                                        @csrf @method('DELETE')
                                        <button class="font-semibold text-red-600">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-5 py-12 text-center text-slate-400">Data karyawan tidak ditemukan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 p-4">{{ $items->links() }}</div>
    </div>
@endsection
