<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'email', 'password', 'role', 'is_active'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    // Relasi akun dengan data pasien.
    public function patient(): HasOne
    {
        return $this->hasOne(Patient::class);
    }

    // Pemeriksaan yang dilakukan sebagai dokter umum.
    public function examinations(): HasMany
    {
        return $this->hasMany(Examination::class, 'doctor_id');
    }

    // Pemeriksaan spesialis yang dilakukan.
    public function specialistExaminations(): HasMany
    {
        return $this->hasMany(SpecialistExamination::class, 'specialist_id');
    }

    // Rujukan yang ditujukan kepada dokter spesialis.
    public function referrals(): HasMany
    {
        return $this->hasMany(Examination::class, 'specialist_id');
    }

    // Memeriksa status aktif akun.
    public function isActive(): bool
    {
        return (bool) $this->is_active;
    }

    // Pengaturan tipe data atribut.
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }
}
