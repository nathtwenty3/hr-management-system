<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Position extends Model
{
    protected $fillable = [
        'position_code',
        'position_name',
        'description',
        'created_at',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];
}
