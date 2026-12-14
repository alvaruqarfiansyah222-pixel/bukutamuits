<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Visit extends Model
{
    protected $fillable = [
        'visitor_type',
        'name',
        'nrp',
        'department',
        'study_program',
        'origin',
        'phone',
        'photo',
        'purpose',
        'letter_level',
        'letter_type',
        'meeting_with',
        'notes',
        'visited_at'
    ];

    protected $casts = [
        'visited_at' => 'datetime'
    ];
}