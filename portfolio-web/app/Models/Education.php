<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Education extends Model
{
    protected $table = 'education';

    protected $fillable = [
        'school_name',
        'location',
        'degree',
        'field_of_study',
        'gpa',
        'start_year',
        'end_year',
        'description',
        'achievements'
    ];
}
