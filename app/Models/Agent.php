<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agent extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'role',
        'avatar',
        'sales',
        'rating',
        'image',
    ];


        protected $casts = [
        'rating' => 'decimal:1',
    ];


    // RELATIONSHIP: Agent has many Properties
     public function featuredProperties()
    {
        return $this->hasMany(FeaturedProperty::class);
    }
}
