<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'designation',
        'company',
        'testimonial',
        'image',
        'rating',
        'status',
        'sort_order'
    ];

    protected $casts = [
        'status' => 'boolean',
        'rating' => 'integer',
        'sort_order' => 'integer'
    ];

    // Scope for active testimonials
    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    // Scope for ordered testimonials
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order', 'asc')->orderBy('created_at', 'desc');
    }
}
