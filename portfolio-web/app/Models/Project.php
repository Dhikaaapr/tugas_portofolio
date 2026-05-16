<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'title',
        'description',
        'short_description',
        'image_url',
        'technologies',
        'github_link',
        'live_link',
        'category'
    ];
}
