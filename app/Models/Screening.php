<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Screening extends Model
{
    protected $fillable = ['patient_id', 'main_complaint', 'duration', 'other_symptoms', 'summary', 'priority'];

    protected $casts = ['other_symptoms' => 'array'];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function queue(): HasOne
    {
        return $this->hasOne(Queue::class);
    }
}
