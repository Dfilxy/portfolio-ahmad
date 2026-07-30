<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    use HasFactory;

    protected $fillable = [
        'position',
        'company',
        'company_logo',
        'location',
        'start_date',
        'end_date',
        'is_current',
        'description',
        'type',
        'order',
    ];

    protected $casts = [
        'description' => 'array',
        'is_current' => 'boolean',
    ];
}
