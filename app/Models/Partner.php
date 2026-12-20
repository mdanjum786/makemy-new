<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Partner extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'name',
        'logo',
        'website_url',
        'description',
        'sort_order',
        'status',
    ];
    
    // Scope for active partners
    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }
    
    // Scope for ordered partners
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order', 'asc');
    }
}