<?php

namespace App\Models;

use Database\Factories\TurnoverFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['karyawan_id', 'status_kerja', 'tanggal_resign', 'keterangan'])]
class Turnover extends Model
{
    /** @use HasFactory<TurnoverFactory> */
    use HasFactory;

    protected $table = 'turnovers';

    protected function casts(): array
    {
        return [
            'tanggal_resign' => 'date',
        ];
    }

    public function karyawan(): BelongsTo
    {
        return $this->belongsTo(Karyawan::class);
    }
}
