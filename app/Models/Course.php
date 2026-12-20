<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Cviebrock\EloquentSluggable\Sluggable;
use App\Models\Gallery;
use App\Models\Category;
use App\Models\CourseCurriculum;
use App\Models\User;

class Course extends Model
{
	use HasFactory;
	use SoftDeletes;
	use Sluggable;
	protected $dates = ['deleted_at'];
	
	protected $fillable = [
		'name',
		'slug',
		'category_id',
		'instructor_id',
		'feature_image',
		'description',
		'price',
		'offer_price',
		'lessions',
		'enroll_students',
		'feature',
		'trending',
		'status',
		'meta_title',
		'meta_keywords',
		'meta_description'
	];
	
	public function sluggable(): array
	{
		return [
			'slug' => [
				'source' => 'name',
			]
		];
	}
 
	
	public function category()
	{
		return $this->belongsTo(Category::class);
	}
  
	// Define the relationship
	public function galleries()
	{
		return $this->hasMany(Gallery::class);
	}
	
	// Define the curriculum relationship
	public function curriculums()
	{
		return $this->hasMany(CourseCurriculum::class)->ordered();
	}
	
	// Define the active curriculum relationship
	public function activeCurriculums()
	{
		return $this->hasMany(CourseCurriculum::class)->active()->ordered();
	}

	// Instructor relationship
	public function instructor()
	{
		return $this->belongsTo(User::class, 'instructor_id');
	}
	
	// Accessor for formatted price
	public function getFormattedPriceAttribute()
	{
		if ($this->offer_price && $this->offer_price > 0) {
			return '₹' . number_format($this->offer_price, 2);
		}
		return '₹' . number_format($this->price, 2);
	}
	
	// Accessor for discount percentage
	public function getDiscountPercentageAttribute()
	{
		if ($this->offer_price && $this->price > $this->offer_price) {
			return round((($this->price - $this->offer_price) / $this->price) * 100);
		}
		return 0;
	}
	
	// Check if course has discount
	public function getHasDiscountAttribute()
	{
		return $this->offer_price && $this->offer_price > 0 && $this->offer_price < $this->price;
	}
}
