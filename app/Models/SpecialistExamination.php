<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SpecialistExamination extends Model
{
    // Kolom yang boleh diisi melalui proses create().
    protected $fillable = [
        'examination_id',
        'specialist_id',
        'examination_notes',
        'diagnosis',
        'treatment',
        'result',
    ];

    // Relasi ke pemeriksaan awal dokter umum.
    public function examination(): BelongsTo
    {
        return $this->belongsTo(Examination::class);
    }

    // Relasi ke dokter spesialis yang melakukan pemeriksaan.
    public function specialist(): BelongsTo
    {
        return $this->belongsTo(User::class, 'specialist_id');
    }
}
