<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Screening extends Model
{
    // Kolom yang boleh diisi melalui mass assignment.
    protected $fillable = [
        'patient_id',
        'main_complaint',
        'duration',
        'other_symptoms',
        'summary',
        'priority',
    ];

    // Mengubah data JSON gejala menjadi array PHP.
    protected function casts(): array
    {
        return [
            'other_symptoms' => 'array',
        ];
    }

    // Menghubungkan skrining dengan pasien.
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    // Satu skrining memiliki satu antrean.
    public function queue(): HasOne
    {
        return $this->hasOne(Queue::class);
    }

    // Satu skrining dapat memiliki beberapa pemeriksaan.
    public function examinations(): HasMany
    {
        return $this->hasMany(Examination::class);
    }
}
