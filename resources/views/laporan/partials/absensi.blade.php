<section class="card mt-6 overflow-hidden">
    <div class="border-b border-slate-100 px-6 py-5">
        <h2 class="font-semibold text-slate-900">Laporan Absensi</h2>
        <p class="mt-1 text-sm text-slate-500">{{ $attendances->count() }} catatan absensi sesuai periode.</p>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full min-w-[800px] text-left text-sm">
            <thead class="bg-brand-800 text-xs uppercase text-white">
                <tr><th class="px-5 py-4">Karyawan</th><th class="px-5 py-4">Divisi</th><th class="px-5 py-4">Periode</th><th class="px-5 py-4 text-center">Hari Kerja</th><th class="px-5 py-4 text-center">Hadir</th><th class="px-5 py-4 text-center">Tidak Hadir</th><th class="px-5 py-4 text-center">Terlambat</th><th class="px-5 py-4 text-center">Kehadiran</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($attendances as $attendance)
                    <tr class="hover:bg-brand-50/50">
                        <td class="px-5 py-4 font-medium">{{ $attendance->karyawan->nama }}</td>
                        <td class="px-5 py-4">{{ $attendance->karyawan->divisi->nama }}</td>
                        <td class="px-5 py-4">{{ $attendance->periode->translatedFormat('F Y') }}</td>
                        <td class="px-5 py-4 text-center">{{ $attendance->hari_kerja }}</td>
                        <td class="px-5 py-4 text-center">{{ $attendance->hadir }}</td>
                        <td class="px-5 py-4 text-center">{{ $attendance->hari_kerja - $attendance->hadir }}</td>
                        <td class="px-5 py-4 text-center">{{ $attendance->terlambat }}</td>
                        <td class="px-5 py-4 text-center font-semibold">{{ $attendance->hari_kerja ? round($attendance->hadir / $attendance->hari_kerja * 100, 1) : 0 }}%</td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="px-6 py-10 text-center text-slate-400">Tidak ada data absensi sesuai filter.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
