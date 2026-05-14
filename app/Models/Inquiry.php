<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'message',
        'subject',
    ];

    // ================= RELATIONSHIPS =================

    public function featured_properties()
    {
        return $this->belongsTo(FeaturedProperty::class);
    }
}
