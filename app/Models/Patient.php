<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Patient extends Model
{
    // Kolom yang boleh diisi melalui mass assignment.
    protected $fillable = [
        'user_id',
        'name',
        'birth_date',
        'gender',
    ];

    // Relasi satu pasien dengan banyak riwayat skrining.
    public function screenings(): HasMany
    {
        return $this->hasMany(Screening::class);
    }

    // Relasi data pasien dengan akun pengguna.
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
