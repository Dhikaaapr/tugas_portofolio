<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    protected $table = 'experience';

    protected $fillable = [
        'company',
        'position',
        'start_date',
        'end_date',
        'duration',
        'description',
        'location',
        'technologies'
    ];
}
