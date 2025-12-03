<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    protected $fillable = [
        'make', 'model', 'year', 'availability'
    ];

    public function scopeAvailable($query)
    {
        return $query->where('availability', true);
    }
}
