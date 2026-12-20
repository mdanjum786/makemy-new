<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\SoftDeletes;
use Cviebrock\EloquentSluggable\Sluggable;
class Blog extends Model
{
    use HasFactory;
    use Sluggable;
    use SoftDeletes;
    
    protected $dates = ['deleted_at'];
    
    protected $fillable = [
        'name',
        'slug',
        'category_id',
        'feature_image',
        'feature',
        'description',
        'user_id',
        'status',
        'meta_title',
        'meta_keywords',
        'meta_description',
    ];
    
    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'name',
            ]
        ];
    }
    
    // Relationship with User (author)
    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    
    // Relationship with Category
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
    
    // Scope for active blogs
    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }
    
    // Scope for featured blogs
    public function scopeFeatured($query)
    {
        return $query->where('feature', 1);
    }
}
