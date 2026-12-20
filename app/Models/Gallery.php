<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Property;
use App\Models\Course;

class Gallery extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'image',
        'property_id',
        'course_id'
    ];
    
    // Define the relationship with Property
    public function property()
    {
        return $this->belongsTo(Property::class);
    }
    
    // Define the relationship with Course
    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
