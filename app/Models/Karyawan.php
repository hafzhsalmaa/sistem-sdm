<?php

namespace App\Models;

use Database\Factories\KaryawanFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['kode', 'nama', 'jenis_kelamin', 'umur', 'tanggal_masuk', 'status', 'status_kerja', 'divisi_id', 'jabatan_id'])]
class Karyawan extends Model
{
    /** @use HasFactory<KaryawanFactory> */
    use HasFactory;

    protected $table = 'karyawans';

    protected function casts(): array
    {
        return [
            'umur' => 'integer',
            'tanggal_masuk' => 'date',
        ];
    }

    public function divisi(): BelongsTo
    {
        return $this->belongsTo(Divisi::class);
    }

    public function jabatan(): BelongsTo
    {
        return $this->belongsTo(Jabatan::class);
    }

    public function absensis(): HasMany
    {
        return $this->hasMany(Absensi::class);
    }

    public function penilaianKinerjas(): HasMany
    {
        return $this->hasMany(PenilaianKinerja::class);
    }

    public function turnover(): HasOne
    {
        return $this->hasOne(Turnover::class);
    }
}
