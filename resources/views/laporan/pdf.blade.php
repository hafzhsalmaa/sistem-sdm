<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>
    <style>
        @page { margin: 24px; }
        body { color: #1e293b; font-family: DejaVu Sans, sans-serif; font-size: 9px; }
        h1, h2, p { margin: 0; }
        .header { border-bottom: 3px solid #651127; margin-bottom: 14px; padding-bottom: 10px; }
        .header h1 { color: #651127; font-size: 18px; }
        .header p { color: #64748b; margin-top: 4px; }
        .filters { background: #fff1f4; border: 1px solid #fecdd8; margin-bottom: 12px; padding: 7px; }
        .stats { margin-bottom: 14px; width: 100%; }
        .stats td { background: #f8fafc; border: 1px solid #e2e8f0; padding: 8px; width: 16.66%; }
        .stats small { color: #64748b; display: block; }
        .stats strong { color: #651127; font-size: 14px; }
        .section { margin-top: 14px; page-break-inside: auto; }
        .section h2 { color: #651127; font-size: 12px; margin-bottom: 6px; }
        table.data { border-collapse: collapse; width: 100%; }
        table.data th { background: #651127; color: white; font-size: 8px; padding: 6px; text-align: left; }
        table.data td { border-bottom: 1px solid #e2e8f0; padding: 5px 6px; vertical-align: top; }
        table.data tr:nth-child(even) td { background: #fff7f8; }
        .center { text-align: center; }
        .muted { color: #64748b; }
        .footer { color: #94a3b8; font-size: 8px; margin-top: 14px; text-align: right; }
    </style>
</head>
<body>
    @php
        $monthNames = [1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'];
        $selectedDivision = $divisions->firstWhere('id', $filters['divisi_id']);
    @endphp
    <div class="header">
        <h1>{{ $title }}</h1>
        <p>CV Trio Sukses Mandiri | Dicetak {{ now()->translatedFormat('d F Y H:i') }}</p>
    </div>
    <div class="filters">
        <strong>Filter:</strong>
        Divisi {{ $selectedDivision?->nama ?? 'Semua' }} |
        Bulan {{ $filters['bulan'] ? $monthNames[$filters['bulan']] : 'Semua' }} |
        Tahun {{ $filters['tahun'] ?? 'Semua' }} |
        Status {{ $filters['status'] ? ucfirst($filters['status']) : 'Semua' }}
    </div>
    <table class="stats">
        <tr>
            <td><small>Total Karyawan</small><strong>{{ $summary['total'] }}</strong></td>
            <td><small>Karyawan Aktif</small><strong>{{ $summary['aktif'] }}</strong></td>
            <td><small>Karyawan Resign</small><strong>{{ $summary['resign'] }}</strong></td>
            <td><small>Kehadiran</small><strong>{{ $summary['kehadiran'] }}%</strong></td>
            <td><small>Keterlambatan</small><strong>{{ $summary['terlambat'] }}</strong></td>
            <td><small>Rata-rata Kinerja</small><strong>{{ $summary['kinerja'] }}</strong></td>
        </tr>
    </table>

    @if ($role === 'pimpinan')
        <div class="section">
            <h2>Rekap SDM per Divisi</h2>
            <table class="data">
                <thead><tr><th>Divisi</th><th class="center">Karyawan</th><th class="center">Kehadiran</th><th class="center">Rata-rata Kinerja</th><th class="center">Resign</th><th class="center">Turnover</th></tr></thead>
                <tbody>
                    @foreach ($division_recaps as $recap)
                        <tr><td>{{ $recap['nama'] }}</td><td class="center">{{ $recap['jumlah_karyawan'] }}</td><td class="center">{{ $recap['kehadiran'] }}%</td><td class="center">{{ $recap['rata_rata_kinerja'] }}</td><td class="center">{{ $recap['resign'] }}</td><td class="center">{{ $recap['turnover'] }}%</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="section">
            <h2>Laporan Karyawan</h2>
            <table class="data">
                <thead><tr><th>ID</th><th>Nama</th><th>Divisi</th><th>Jabatan</th><th>JK</th><th>Tanggal Masuk</th><th>Status</th><th>Status Kerja</th></tr></thead>
                <tbody>
                    @foreach ($employees as $employee)
                        <tr><td>{{ $employee->kode }}</td><td>{{ $employee->nama }}</td><td>{{ $employee->divisi->nama }}</td><td>{{ $employee->jabatan->nama }}</td><td>{{ $employee->jenis_kelamin }}</td><td>{{ $employee->tanggal_masuk->format('d-m-Y') }}</td><td>{{ ucfirst($employee->status) }}</td><td>{{ ucfirst($employee->status_kerja) }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if ($role === 'hrd')
            <div class="section">
                <h2>Laporan Absensi</h2>
                <table class="data">
                    <thead><tr><th>Karyawan</th><th>Divisi</th><th>Periode</th><th class="center">Hari Kerja</th><th class="center">Hadir</th><th class="center">Tidak Hadir</th><th class="center">Terlambat</th><th class="center">Kehadiran</th></tr></thead>
                    <tbody>
                        @foreach ($attendances as $attendance)
                            <tr><td>{{ $attendance->karyawan->nama }}</td><td>{{ $attendance->karyawan->divisi->nama }}</td><td>{{ $attendance->periode->format('m-Y') }}</td><td class="center">{{ $attendance->hari_kerja }}</td><td class="center">{{ $attendance->hadir }}</td><td class="center">{{ $attendance->hari_kerja - $attendance->hadir }}</td><td class="center">{{ $attendance->terlambat }}</td><td class="center">{{ $attendance->hari_kerja ? round($attendance->hadir / $attendance->hari_kerja * 100, 1) : 0 }}%</td></tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <div class="section">
            <h2>Laporan Kinerja</h2>
            <table class="data">
                <thead><tr><th>Karyawan</th><th>Divisi</th><th>Periode</th><th class="center">Nilai</th><th>Kategori</th><th>Catatan</th></tr></thead>
                <tbody>
                    @foreach ($performances as $performance)
                        <tr><td>{{ $performance->karyawan->nama }}</td><td>{{ $performance->karyawan->divisi->nama }}</td><td>{{ $performance->periode->format('m-Y') }}</td><td class="center">{{ number_format((float) $performance->nilai_kinerja, 1) }}</td><td>{{ $performance->nilai_kinerja >= 90 ? 'Kinerja Tinggi' : 'Reguler' }}</td><td>{{ $performance->catatan ?: '-' }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if ($role === 'hrd')
            <div class="section">
                <h2>Laporan Turnover</h2>
                <table class="data">
                    <thead><tr><th>Karyawan</th><th>Divisi</th><th>Status</th><th>Tanggal Resign</th><th>Keterangan</th></tr></thead>
                    <tbody>
                        @foreach ($turnovers as $turnover)
                            <tr><td>{{ $turnover->karyawan->nama }}</td><td>{{ $turnover->karyawan->divisi->nama }}</td><td>{{ ucfirst($turnover->status_kerja) }}</td><td>{{ $turnover->tanggal_resign?->format('d-m-Y') ?? '-' }}</td><td>{{ $turnover->keterangan ?: '-' }}</td></tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    @endif

    <div class="footer">Sistem Informasi Eksekutif Manajemen SDM</div>
</body>
</html>
