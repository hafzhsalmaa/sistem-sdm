<?php

namespace App\Models;

use Database\Factories\PenilaianKinerjaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['karyawan_id', 'periode', 'nilai_kinerja', 'catatan'])]
class PenilaianKinerja extends Model
{
    /** @use HasFactory<PenilaianKinerjaFactory> */
    use HasFactory;

    protected $table = 'penilaian_kinerjas';

    protected function casts(): array
    {
        return [
            'periode' => 'date',
            'nilai_kinerja' => 'decimal:2',
        ];
    }

    public function karyawan(): BelongsTo
    {
        return $this->belongsTo(Karyawan::class);
    }
}
