<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role_id', 'divisi_id'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_PIMPINAN = 'pimpinan';

    public const ROLE_MANAJER = 'manajer';

    public const ROLE_HRD = 'hrd';

    public function dashboardRoute(): string
    {
        return match ($this->roleSlug()) {
            self::ROLE_PIMPINAN => 'pimpinan.dashboard',
            self::ROLE_MANAJER => 'manajer.dashboard',
            self::ROLE_HRD => 'hrd.dashboard',
            default => 'login',
        };
    }

    public function roleLabel(): string
    {
        return $this->role?->nama ?? 'Pengguna';
    }

    public function roleSlug(): ?string
    {
        return $this->role?->slug;
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function divisi(): BelongsTo
    {
        return $this->belongsTo(Divisi::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
