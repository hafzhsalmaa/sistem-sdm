<section class="card mt-6 overflow-hidden">
    <div class="border-b border-slate-100 px-6 py-5">
        <h2 class="font-semibold text-slate-900">Laporan Turnover</h2>
        <p class="mt-1 text-sm text-slate-500">{{ $turnovers->count() }} data status turnover sesuai filter.</p>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full min-w-[750px] text-left text-sm">
            <thead class="bg-brand-800 text-xs uppercase text-white">
                <tr><th class="px-5 py-4">Karyawan</th><th class="px-5 py-4">Divisi</th><th class="px-5 py-4">Status</th><th class="px-5 py-4">Tanggal Resign</th><th class="px-5 py-4">Keterangan</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($turnovers as $turnover)
                    <tr class="hover:bg-brand-50/50">
                        <td class="px-5 py-4 font-medium">{{ $turnover->karyawan->nama }}</td>
                        <td class="px-5 py-4">{{ $turnover->karyawan->divisi->nama }}</td>
                        <td class="px-5 py-4">{{ ucfirst($turnover->status_kerja) }}</td>
                        <td class="px-5 py-4">{{ $turnover->tanggal_resign?->format('d-m-Y') ?? '-' }}</td>
                        <td class="px-5 py-4 text-slate-500">{{ $turnover->keterangan ?: '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-6 py-10 text-center text-slate-400">Tidak ada data turnover sesuai filter.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
