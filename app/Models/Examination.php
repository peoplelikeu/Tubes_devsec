<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Examination extends Model
{
    // Kolom yang boleh diisi melalui mass assignment.
    protected $fillable = [
        'screening_id',
        'doctor_id',
        'specialist_id',
        'examination_notes',
        'diagnosis',
        'treatment',
        'result',
        'referral_notes',
    ];

    // Relasi ke data skrining pasien.
    public function screening(): BelongsTo
    {
        return $this->belongsTo(Screening::class);
    }

    // Dokter umum yang melakukan pemeriksaan.
    public function doctor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    // Dokter spesialis tujuan rujukan.
    public function specialist(): BelongsTo
    {
        return $this->belongsTo(User::class, 'specialist_id');
    }

    // Relasi ke pemeriksaan lanjutan dokter spesialis.
    public function specialistExamination(): HasOne
    {
        return $this->hasOne(SpecialistExamination::class);
    }
}
