<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $casts = [
        'date_of_birth' => 'date',
        'year_level' => 'integer',
    ];

    protected $fillable = [
        'first_name',
        'last_name',
        'middle_name',
        'email',
        'phone_number',
        'date_of_birth',
        'gender',
        'course',
        'year_level',
        'address',
    ];
}
