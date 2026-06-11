<?php

namespace Database\Seeders;

use App\Models\Absensi;
use App\Models\Divisi;
use App\Models\Jabatan;
use App\Models\Karyawan;
use App\Models\PenilaianKinerja;
use App\Models\Turnover;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class KaryawanSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['K001', 'Andi Pratama', 'D003', 'J005', 'L', 28, '10/01/2021', 'tetap', 26, 25, 2, 85, 'aktif'],
            ['K002', 'Siti Aminah', 'D001', 'J002', 'P', 26, '15/03/2022', 'kontrak', 26, 24, 1, 82, 'aktif'],
            ['K003', 'Budi Santoso', 'D004', 'J007', 'L', 30, '20/06/2020', 'tetap', 26, 23, 4, 78, 'aktif'],
            ['K004', 'Rina Lestari', 'D002', 'J003', 'P', 27, '01/09/2021', 'tetap', 26, 26, 0, 90, 'aktif'],
            ['K005', 'Dimas Saputra', 'D003', 'J005', 'L', 25, '11/02/2023', 'kontrak', 26, 22, 5, 75, 'aktif'],
            ['K006', 'Fitri Handayani', 'D003', 'J004', 'P', 29, '05/12/2020', 'tetap', 26, 25, 1, 88, 'aktif'],
            ['K007', 'Rudi Hartono', 'D003', 'J005', 'L', 35, '18/04/2019', 'tetap', 26, 26, 0, 92, 'aktif'],
            ['K008', 'Maya Sari', 'D003', 'J001', 'P', 35, '08/07/2018', 'tetap', 26, 26, 0, 90, 'aktif'],
            ['K009', 'Agus Wijaya', 'D004', 'J006', 'L', 33, '22/11/2018', 'tetap', 26, 25, 1, 89, 'aktif'],
            ['K010', 'Nurul Hidayah', 'D001', 'J002', 'P', 25, '14/08/2022', 'kontrak', 26, 23, 3, 79, 'aktif'],
            ['K011', 'Eko Prasetyo', 'D003', 'J005', 'L', 31, '30/05/2021', 'tetap', 26, 24, 2, 81, 'aktif'],
            ['K012', 'Wulan Permata', 'D002', 'J003', 'P', 28, '19/02/2020', 'tetap', 26, 26, 0, 87, 'aktif'],
            ['K013', 'Fajar Ramadhan', 'D003', 'J004', 'L', 27, '10/10/2022', 'kontrak', 26, 22, 4, 76, 'aktif'],
            ['K014', 'Dewi Anggraini', 'D004', 'J001', 'P', 33, '01/12/2021', 'tetap', 26, 25, 1, 90, 'aktif'],
            ['K015', 'Arif Setiawan', 'D003', 'J005', 'L', 29, '21/01/2023', 'kontrak', 26, 21, 6, 72, 'aktif'],
            ['K016', 'Lina Marlina', 'D001', 'J002', 'P', 30, '07/08/2019', 'tetap', 26, 26, 0, 91, 'aktif'],
            ['K017', 'Wahyu Nugroho', 'D004', 'J007', 'L', 24, '12/04/2023', 'kontrak', 26, 23, 3, 77, 'aktif'],
            ['K018', 'Tiara Putri', 'D002', 'J003', 'P', 25, '17/01/2022', 'tetap', 26, 25, 1, 86, 'aktif'],
            ['K019', 'Hendra Kusuma', 'D003', 'J005', 'L', 32, '25/09/2020', 'tetap', 26, 24, 2, 83, 'aktif'],
            ['K020', 'Nabila Zahra', 'D002', 'J001', 'P', 34, '09/06/2020', 'tetap', 26, 26, 0, 92, 'aktif'],
            ['K021', 'Yanto Firmansyah', 'D003', 'J005', 'L', 34, '03/03/2019', 'tetap', 26, 25, 1, 88, 'aktif'],
            ['K022', 'Sri Wahyuni', 'D003', 'J005', 'P', 29, '16/07/2021', 'tetap', 26, 24, 2, 82, 'aktif'],
            ['K023', 'Rizky Maulana', 'D004', 'J007', 'L', 26, '23/11/2022', 'kontrak', 26, 20, 5, 70, 'resign'],
            ['K024', 'Ayu Kartika', 'D001', 'J001', 'P', 30, '05/05/2020', 'tetap', 26, 26, 0, 93, 'aktif'],
            ['K025', 'Gilang Ramadhan', 'D003', 'J004', 'L', 28, '13/10/2021', 'tetap', 26, 23, 3, 78, 'aktif'],
            ['K026', 'Citra Dewi', 'D002', 'J003', 'P', 31, '20/12/2018', 'tetap', 26, 25, 1, 90, 'aktif'],
            ['K027', 'Bayu Saputra', 'D003', 'J005', 'L', 24, '04/08/2023', 'kontrak', 26, 21, 6, 73, 'aktif'],
            ['K028', 'Melati Sari', 'D001', 'J002', 'P', 26, '29/04/2022', 'kontrak', 26, 24, 2, 81, 'aktif'],
            ['K029', 'Teguh Prakoso', 'D004', 'J007', 'L', 35, '12/01/2019', 'tetap', 26, 25, 0, 86, 'aktif'],
            ['K030', 'Intan Permatasari', 'D003', 'J004', 'P', 27, '15/06/2021', 'tetap', 26, 23, 2, 80, 'aktif'],
            ['K031', 'Reza Fahlevi', 'D003', 'J005', 'L', 30, '27/10/2020', 'tetap', 26, 26, 0, 87, 'aktif'],
            ['K032', 'Yuni Astuti', 'D001', 'J002', 'P', 25, '19/03/2023', 'kontrak', 26, 22, 4, 76, 'aktif'],
            ['K033', 'Joko Susilo', 'D004', 'J007', 'L', 33, '07/07/2018', 'tetap', 26, 24, 2, 84, 'aktif'],
            ['K034', 'Putri Maharani', 'D002', 'J003', 'P', 24, '30/09/2022', 'kontrak', 26, 25, 1, 83, 'aktif'],
            ['K035', 'Farhan Akbar', 'D003', 'J005', 'L', 28, '11/11/2021', 'tetap', 26, 20, 7, 69, 'resign'],
            ['K036', 'Riska Amalia', 'D004', 'J007', 'P', 29, '14/04/2020', 'tetap', 26, 26, 0, 88, 'aktif'],
            ['K037', 'Doni Kurniawan', 'D003', 'J005', 'L', 31, '09/09/2019', 'tetap', 26, 24, 3, 82, 'aktif'],
            ['K038', 'Anita Safitri', 'D004', 'J007', 'P', 26, '22/06/2022', 'kontrak', 26, 23, 2, 79, 'aktif'],
            ['K039', 'Heru Setiawan', 'D003', 'J005', 'L', 36, '01/02/2017', 'tetap', 26, 26, 0, 93, 'aktif'],
            ['K040', 'Salsa Nadhira', 'D002', 'J003', 'P', 25, '18/05/2023', 'kontrak', 26, 21, 5, 74, 'aktif'],
        ];

        $divisionIds = Divisi::query()->pluck('id', 'kode');
        $positionIds = Jabatan::query()->pluck('id', 'kode');

        foreach ($rows as $row) {
            [$kode, $nama, $divisi, $jabatan, $jenisKelamin, $umur, $tanggalMasuk, $statusKerja,
                $hariKerja, $hadir, $terlambat, $nilaiKinerja, $status] = $row;

            $karyawan = Karyawan::query()->updateOrCreate(
                ['kode' => $kode],
                [
                    'nama' => $nama,
                    'jenis_kelamin' => $jenisKelamin,
                    'umur' => $umur,
                    'tanggal_masuk' => Carbon::createFromFormat('d/m/Y', $tanggalMasuk)->format('Y-m-d'),
                    'status' => $status,
                    'status_kerja' => $statusKerja,
                    'divisi_id' => $divisionIds[$divisi],
                    'jabatan_id' => $positionIds[$jabatan],
                ]
            );

            Absensi::query()->updateOrCreate(
                ['karyawan_id' => $karyawan->id, 'periode' => '2025-05-01'],
                ['hari_kerja' => $hariKerja, 'hadir' => $hadir, 'terlambat' => $terlambat]
            );

            PenilaianKinerja::query()->updateOrCreate(
                ['karyawan_id' => $karyawan->id, 'periode' => '2025-05-01'],
                ['nilai_kinerja' => $nilaiKinerja, 'catatan' => null]
            );

            Turnover::query()->updateOrCreate(
                ['karyawan_id' => $karyawan->id],
                [
                    'status_kerja' => $status,
                    'tanggal_resign' => null,
                    'keterangan' => null,
                ]
            );
        }
    }
}
