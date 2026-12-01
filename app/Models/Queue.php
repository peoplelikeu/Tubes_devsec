<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Queue extends Model
{
    // Kolom yang boleh diisi melalui mass assignment.
    protected $fillable = [
        'screening_id',
        'number',
        'status',
    ];

    // Menghubungkan antrean dengan data skrining.
    public function screening(): BelongsTo
    {
        return $this->belongsTo(Screening::class);
    }
}
