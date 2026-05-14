<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeaturedProperty extends Model
{
    protected $fillable = [
        'title',
        'description',
        'price',
        'location',
        'city',
        'type',
        'status',
        'bedrooms',
        'bathrooms',
        'area',
        'is_featured',
        'is_new',
        'is_hot',
        'main_image',
        'agent_id',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_featured' => 'boolean',
        'is_new' => 'boolean',
        'is_hot' => 'boolean',
    ];

    // ================= RELATIONSHIPS =================

    public function agent()
    {
        return $this->belongsTo(Agent::class);
    }

    public function featured_property_images()
    {
        return $this->hasMany(FeaturedPropertyImage::class);
    }

    public function inquiries()
    {
        return $this->hasMany(Inquiry::class);
    }
}
