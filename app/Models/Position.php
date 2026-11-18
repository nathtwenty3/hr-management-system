<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Position extends Model
{
    protected $fillable = [
        'position_name',
        'description',
        'created_at',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
