<section class="card mt-6 overflow-hidden">
    <div class="border-b border-slate-100 px-6 py-5">
        <h2 class="font-semibold text-slate-900">Laporan Kinerja</h2>
        <p class="mt-1 text-sm text-slate-500">{{ $performances->count() }} penilaian kinerja sesuai periode.</p>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full min-w-[800px] text-left text-sm">
            <thead class="bg-brand-800 text-xs uppercase text-white">
                <tr><th class="px-5 py-4">Karyawan</th><th class="px-5 py-4">Divisi</th><th class="px-5 py-4">Periode</th><th class="px-5 py-4 text-center">Nilai</th><th class="px-5 py-4">Kategori</th><th class="px-5 py-4">Catatan</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($performances as $performance)
                    <tr class="hover:bg-brand-50/50">
                        <td class="px-5 py-4 font-medium">{{ $performance->karyawan->nama }}</td>
                        <td class="px-5 py-4">{{ $performance->karyawan->divisi->nama }}</td>
                        <td class="px-5 py-4">{{ $performance->periode->translatedFormat('F Y') }}</td>
                        <td class="px-5 py-4 text-center font-bold text-brand-800">{{ number_format((float) $performance->nilai_kinerja, 1) }}</td>
                        <td class="px-5 py-4">{{ $performance->nilai_kinerja >= 90 ? 'Kinerja Tinggi' : 'Reguler' }}</td>
                        <td class="max-w-xs px-5 py-4 text-slate-500">{{ $performance->catatan ?: '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-6 py-10 text-center text-slate-400">Tidak ada data kinerja sesuai filter.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
