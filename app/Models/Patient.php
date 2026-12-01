<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Patient extends Model
{
    protected $fillable = ['name', 'birth_date', 'gender'];

    public function screenings(): HasMany
    {
        return $this->hasMany(Screening::class);
    }
}
