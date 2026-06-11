<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 10)->unique();
            $table->string('nama');
            $table->string('slug', 30)->unique();
            $table->string('deskripsi')->nullable();
            $table->timestamps();
        });

        Schema::create('divisis', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 10)->unique();
            $table->string('nama');
            $table->string('deskripsi')->nullable();
            $table->timestamps();
        });

        Schema::create('jabatans', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 10)->unique();
            $table->string('nama');
            $table->unsignedTinyInteger('level')->default(1);
            $table->timestamps();
        });

        $now = now();

        DB::table('roles')->insert([
            ['kode' => 'R001', 'nama' => 'Pimpinan Perusahaan', 'slug' => 'pimpinan', 'deskripsi' => 'Akses ringkasan eksekutif perusahaan', 'created_at' => $now, 'updated_at' => $now],
            ['kode' => 'R002', 'nama' => 'Manajer Divisi', 'slug' => 'manajer', 'deskripsi' => 'Akses data dan analitik divisi', 'created_at' => $now, 'updated_at' => $now],
            ['kode' => 'R003', 'nama' => 'Admin HRD', 'slug' => 'hrd', 'deskripsi' => 'Akses administrasi dan pengelolaan SDM', 'created_at' => $now, 'updated_at' => $now],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('jabatans');
        Schema::dropIfExists('divisis');
        Schema::dropIfExists('roles');
    }
};
