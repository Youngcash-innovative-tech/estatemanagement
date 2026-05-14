<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hero extends Model
{
     protected $fillable = [
        'badge',
        'title',
        'highlight_text',
        'description',
        'background_image',
        'button_text',
        'button_link',
        'is_active',
        'subtitle',
    ];
}
