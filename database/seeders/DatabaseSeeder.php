<?php

namespace Database\Seeders;

use App\Models\Divisi;
use App\Models\Jabatan;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $roles = [
            ['kode' => 'R001', 'nama' => 'Pimpinan Perusahaan', 'slug' => User::ROLE_PIMPINAN, 'deskripsi' => 'Akses ringkasan eksekutif perusahaan'],
            ['kode' => 'R002', 'nama' => 'Manajer Divisi', 'slug' => User::ROLE_MANAJER, 'deskripsi' => 'Akses data dan analitik divisi'],
            ['kode' => 'R003', 'nama' => 'Admin HRD', 'slug' => User::ROLE_HRD, 'deskripsi' => 'Akses administrasi dan pengelolaan SDM'],
        ];

        foreach ($roles as $role) {
            Role::query()->updateOrCreate(['slug' => $role['slug']], $role);
        }

        $divisions = [
            ['kode' => 'D001', 'nama' => 'Human Resources Development', 'deskripsi' => 'Pengelolaan sumber daya manusia'],
            ['kode' => 'D002', 'nama' => 'Keuangan', 'deskripsi' => 'Pengelolaan keuangan dan administrasi'],
            ['kode' => 'D003', 'nama' => 'Produksi', 'deskripsi' => 'Pelaksanaan proses produksi perusahaan'],
            ['kode' => 'D004', 'nama' => 'Gudang', 'deskripsi' => 'Pengelolaan penyimpanan dan distribusi barang'],
        ];

        foreach ($divisions as $division) {
            Divisi::query()->updateOrCreate(['kode' => $division['kode']], $division);
        }

        $positions = [
            ['kode' => 'J001', 'nama' => 'Manager', 'level' => 5],
            ['kode' => 'J002', 'nama' => 'Staff HRD', 'level' => 2],
            ['kode' => 'J003', 'nama' => 'Staff Keuangan', 'level' => 2],
            ['kode' => 'J004', 'nama' => 'Staff Produksi', 'level' => 2],
            ['kode' => 'J005', 'nama' => 'Operator', 'level' => 1],
            ['kode' => 'J006', 'nama' => 'Kepala Gudang', 'level' => 4],
            ['kode' => 'J007', 'nama' => 'Staff Gudang', 'level' => 2],
        ];

        foreach ($positions as $position) {
            Jabatan::query()->updateOrCreate(['kode' => $position['kode']], $position);
        }

        $roleIds = Role::query()->pluck('id', 'slug');
        $divisionIds = Divisi::query()->pluck('id', 'kode');

        $users = [
            ['name' => 'Budi Santoso', 'email' => 'pimpinan@triosukses.co.id', 'role_id' => $roleIds[User::ROLE_PIMPINAN], 'divisi_id' => null],
            ['name' => 'Ayu Kartika', 'email' => 'manajer.hrd@triosukses.co.id', 'role_id' => $roleIds[User::ROLE_MANAJER], 'divisi_id' => $divisionIds['D001']],
            ['name' => 'Nabila Zahra', 'email' => 'manajer.keuangan@triosukses.co.id', 'role_id' => $roleIds[User::ROLE_MANAJER], 'divisi_id' => $divisionIds['D002']],
            ['name' => 'Maya Sari', 'email' => 'manajer.produksi@triosukses.co.id', 'role_id' => $roleIds[User::ROLE_MANAJER], 'divisi_id' => $divisionIds['D003']],
            ['name' => 'Dewi Anggraini', 'email' => 'manajer.gudang@triosukses.co.id', 'role_id' => $roleIds[User::ROLE_MANAJER], 'divisi_id' => $divisionIds['D004']],
            ['name' => 'Siti Rahma', 'email' => 'hrd@triosukses.co.id', 'role_id' => $roleIds[User::ROLE_HRD], 'divisi_id' => null],
        ];

        foreach ($users as $user) {
            User::query()->updateOrCreate(
                ['email' => $user['email']],
                [...$user, 'password' => 'password']
            );
        }

        $managerEmails = collect($users)
            ->where('role_id', $roleIds[User::ROLE_MANAJER])
            ->pluck('email');

        User::query()
            ->where('role_id', $roleIds[User::ROLE_MANAJER])
            ->whereNotIn('email', $managerEmails)
            ->delete();

        $this->call(KaryawanSeeder::class);

        Divisi::query()
            ->whereNotIn('kode', collect($divisions)->pluck('kode'))
            ->doesntHave('karyawans')
            ->doesntHave('users')
            ->delete();
    }
}
