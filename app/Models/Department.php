<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $fillable = [
        'department_name',
        'description',
        'created_at',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];
}
