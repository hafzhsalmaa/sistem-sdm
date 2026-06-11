<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('absensis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('karyawan_id')->constrained('karyawans')->cascadeOnDelete();
            $table->date('periode');
            $table->unsignedTinyInteger('hari_kerja');
            $table->unsignedTinyInteger('hadir');
            $table->unsignedTinyInteger('terlambat')->default(0);
            $table->timestamps();

            $table->unique(['karyawan_id', 'periode']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('absensis');
    }
};
