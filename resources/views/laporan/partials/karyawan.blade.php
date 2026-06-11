<section class="card mt-6 overflow-hidden">
    <div class="border-b border-slate-100 px-6 py-5">
        <h2 class="font-semibold text-slate-900">Laporan Karyawan</h2>
        <p class="mt-1 text-sm text-slate-500">{{ $employees->count() }} data karyawan sesuai filter.</p>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full min-w-[950px] text-left text-sm">
            <thead class="bg-brand-800 text-xs uppercase text-white">
                <tr><th class="px-5 py-4">ID</th><th class="px-5 py-4">Nama</th><th class="px-5 py-4">Divisi</th><th class="px-5 py-4">Jabatan</th><th class="px-5 py-4">JK</th><th class="px-5 py-4">Tanggal Masuk</th><th class="px-5 py-4">Status</th><th class="px-5 py-4">Status Kerja</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($employees as $employee)
                    <tr class="hover:bg-brand-50/50">
                        <td class="px-5 py-4 font-semibold">{{ $employee->kode }}</td>
                        <td class="px-5 py-4">{{ $employee->nama }}</td>
                        <td class="px-5 py-4">{{ $employee->divisi->nama }}</td>
                        <td class="px-5 py-4">{{ $employee->jabatan->nama }}</td>
                        <td class="px-5 py-4">{{ $employee->jenis_kelamin }}</td>
                        <td class="px-5 py-4">{{ $employee->tanggal_masuk->format('d-m-Y') }}</td>
                        <td class="px-5 py-4"><span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $employee->status === 'aktif' ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700' }}">{{ ucfirst($employee->status) }}</span></td>
                        <td class="px-5 py-4">{{ ucfirst($employee->status_kerja) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="px-6 py-10 text-center text-slate-400">Tidak ada data karyawan sesuai filter.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
