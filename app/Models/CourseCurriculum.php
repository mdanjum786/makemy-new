<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourseCurriculum extends Model
{
    use HasFactory;
    
    protected $table = 'course_curriculums';
    
    protected $fillable = [
        'course_id',
        'title',
        'description',
        'additional_data',
        'sort_order',
        'is_active'
    ];
    
    protected $casts = [
        'additional_data' => 'array',
        'is_active' => 'boolean'
    ];
    
    // Relationship with Course
    public function course()
    {
        return $this->belongsTo(Course::class);
    }
    
    // Scope for active curriculums
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
    
    // Scope for ordering
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order', 'asc');
    }
}
