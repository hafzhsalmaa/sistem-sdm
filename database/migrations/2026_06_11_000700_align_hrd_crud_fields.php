<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('karyawans', function (Blueprint $table) {
            $table->enum('status', ['aktif', 'resign'])->default('aktif')->after('tanggal_masuk');
        });

        Schema::table('turnovers', function (Blueprint $table) {
            $table->renameColumn('status', 'status_kerja');
        });

        Schema::table('turnovers', function (Blueprint $table) {
            $table->renameColumn('alasan_resign', 'keterangan');
        });

        DB::table('turnovers')
            ->select(['karyawan_id', 'status_kerja'])
            ->orderBy('id')
            ->each(function (object $turnover): void {
                DB::table('karyawans')
                    ->where('id', $turnover->karyawan_id)
                    ->update(['status' => $turnover->status_kerja]);
            });
    }

    public function down(): void
    {
        Schema::table('turnovers', function (Blueprint $table) {
            $table->renameColumn('status_kerja', 'status');
        });

        Schema::table('turnovers', function (Blueprint $table) {
            $table->renameColumn('keterangan', 'alasan_resign');
        });

        Schema::table('karyawans', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
