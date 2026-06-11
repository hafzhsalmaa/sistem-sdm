# SIE Manajemen SDM

Sistem Informasi Eksekutif Manajemen SDM untuk CV Trio Sukses Mandiri.

## Teknologi

- Laravel 13
- Blade dan Tailwind CSS 4
- MySQL (`sistemsdm`)
- Vite

## Hak Akses

- Pimpinan Perusahaan
- Manajer Divisi
- Admin HRD

Setiap pengguna diarahkan ke dashboard sesuai role dan tidak dapat membuka
dashboard role lain.

## Struktur Database

Database MySQL menggunakan nama `sistemsdm` dengan tabel utama:

- `users` terhubung ke `roles`, dan pengguna manajer terhubung ke `divisis`
- `karyawans` terhubung ke `divisis` dan `jabatans`
- `absensis` menyimpan hari kerja, kehadiran, dan keterlambatan per periode
- `penilaian_kinerjas` menyimpan nilai kinerja per periode
- `turnovers` menyimpan status aktif atau resign

Seeder menyediakan 40 data simulasi karyawan dari `K001` sampai `K040`,
termasuk data absensi, kinerja, keterlambatan, dan turnover periode Mei 2026.

## Service Dashboard

`App\Services\DashboardDataService` menangani pengolahan data dashboard
berdasarkan rumus subbab 3.2. Method `getDashboardData()` menghasilkan
insight card, data grafik, kartu department, dan tabel lima karyawan dengan
kinerja tertinggi. Parameter `divisiId` dapat diberikan untuk membatasi hasil
ke satu divisi, seperti pada dashboard Manajer Divisi.

## Menjalankan Project

```bash
composer install
npm install
php artisan migrate --seed
npm run build
php artisan serve
```

Untuk pengembangan frontend, jalankan `npm run dev` pada terminal terpisah.

Konfigurasi database bawaan:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sistemsdm
DB_USERNAME=root
DB_PASSWORD=
```

## Akun Demo

| Role | Email | Password |
| --- | --- | --- |
| Pimpinan Perusahaan | `pimpinan@triosukses.co.id` | `password` |
| Manajer Operasional | `manajer.operasional@triosukses.co.id` | `password` |
| Manajer Keuangan | `manajer.keuangan@triosukses.co.id` | `password` |
| Manajer Pemasaran | `manajer.pemasaran@triosukses.co.id` | `password` |
| Manajer SDM | `manajer.sdm@triosukses.co.id` | `password` |
| Manajer Logistik | `manajer.logistik@triosukses.co.id` | `password` |
| Admin HRD | `hrd@triosukses.co.id` | `password` |

## Verifikasi

```bash
php artisan test
vendor/bin/pint --test
npm run build
```
