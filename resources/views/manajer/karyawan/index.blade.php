@extends('layouts.dashboard')

@section('title', 'Karyawan Divisi')

@section('content')
    <div class="mb-6"><h1 class="text-2xl font-semibold text-slate-900">Karyawan Divisi {{ auth()->user()->divisi->nama }}</h1><p class="mt-1 text-sm text-slate-500">Data ini otomatis dibatasi hanya untuk divisi Anda.</p></div>
    <div class="card overflow-hidden"><div class="overflow-x-auto"><table class="w-full min-w-[750px] text-left text-sm"><thead class="bg-slate-50 text-xs uppercase text-slate-400"><tr><th class="px-5 py-4">Kode</th><th class="px-5 py-4">Nama</th><th class="px-5 py-4">Jabatan</th><th class="px-5 py-4">Status Kerja</th><th class="px-5 py-4">Status</th></tr></thead><tbody class="divide-y divide-slate-100">@forelse($items as $item)<tr><td class="px-5 py-4 font-semibold">{{ $item->kode }}</td><td class="px-5 py-4">{{ $item->nama }}</td><td class="px-5 py-4">{{ $item->jabatan->nama }}</td><td class="px-5 py-4 capitalize">{{ $item->status_kerja }}</td><td class="px-5 py-4 capitalize">{{ $item->status }}</td></tr>@empty<tr><td colspan="5" class="px-5 py-10 text-center text-slate-400">Belum ada karyawan pada divisi ini.</td></tr>@endforelse</tbody></table></div><div class="border-t border-slate-100 p-4">{{ $items->links() }}</div></div>
@endsection
