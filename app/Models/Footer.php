<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;



class Footer extends Model
{
    protected $fillable = [
        'company_name',
        'description',

        'facebook',
        'twitter',
        'instagram',
        'linkedin',

        'email',
        'phone',
        'address',

        'copyright',

        'is_active',
    ];
}

