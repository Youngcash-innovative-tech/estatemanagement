<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class About extends Model
{
    protected $fillable = [
        'title',
        'subtitle',
        'description',
        'image',

        'mission',
        'vision',

        'years_experience',
        'happy_clients',
        'properties_sold',

        'is_active',
    ];
}
