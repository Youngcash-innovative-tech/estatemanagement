<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientsTestimony extends Model
{
    protected $fillable = [
        'name',
        'role',
        'image',
        'message',
        'rating',
        'is_featured',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
    ];

    public function featuredProperty()
{
    return $this->belongsTo(FeaturedProperty::class);
}


}
