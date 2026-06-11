<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('role_id')->nullable()->after('password')->constrained('roles')->restrictOnDelete();
            $table->foreignId('divisi_id')->nullable()->after('role_id')->constrained('divisis')->nullOnDelete();
        });

        DB::table('users')
            ->select(['id', 'role'])
            ->orderBy('id')
            ->each(function (object $user): void {
                $roleId = DB::table('roles')->where('slug', $user->role)->value('id');
                DB::table('users')->where('id', $user->id)->update(['role_id' => $roleId]);
            });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['pimpinan', 'manajer', 'hrd'])->default('hrd')->after('password');
        });

        DB::table('users')
            ->join('roles', 'roles.id', '=', 'users.role_id')
            ->update(['users.role' => DB::raw('roles.slug')]);

        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('divisi_id');
            $table->dropConstrainedForeignId('role_id');
        });
    }
};
