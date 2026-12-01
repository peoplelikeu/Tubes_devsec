<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Queue extends Model
{
    protected $fillable = ['screening_id', 'number', 'status'];

    public function screening(): BelongsTo
    {
        return $this->belongsTo(Screening::class);
    }
}
