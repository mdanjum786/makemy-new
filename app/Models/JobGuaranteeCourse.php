<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Cviebrock\EloquentSluggable\Sluggable;

class JobGuaranteeCourse extends Model
{
	use HasFactory;
	use SoftDeletes;
	use Sluggable;
	
	protected $table = 'job_guarantee_courses';
	protected $dates = ['deleted_at'];
	
	protected $fillable = [
		'name',
		'slug',
		'description',
		'features',
		'duration_days',
		'salary_range_min',
		'salary_range_max',
		'fees',
		'online_fees',
		'offline_fees',
		'is_refundable',
		'refund_condition',
		'target_audience',
		'placement_guarantee',
		'feature_image',
		'status',
		'sort_order',
		'meta_title',
		'meta_keywords',
		'meta_description',
		'student_placements',
		'company_logos',
		'placement_highlights'
	];

	protected $casts = [
		'features' => 'array',
		'is_refundable' => 'boolean',
		'placement_guarantee' => 'boolean',
		'status' => 'boolean',
		'student_placements' => 'array',
		'company_logos' => 'array',
		'placement_highlights' => 'array',
		'duration_days' =>'string'
	];

	public function sluggable(): array
	{
		return [
			'slug' => [
				'source' => 'name',
			]
		];
	}

	// Accessor for formatted salary range
	public function getFormattedSalaryRangeAttribute()
	{
		if ($this->salary_range_min && $this->salary_range_max) {
			return '₹' . number_format($this->salary_range_min, 0) . ' - ₹' . number_format($this->salary_range_max, 0);
		}
		return 'Not specified';
	}

	// Accessor for formatted online fees
	public function getFormattedOnlineFeesAttribute()
	{
		return $this->online_fees ? '₹' . number_format($this->online_fees, 0) : 'Not specified';
	}

	// Accessor for formatted offline fees
	public function getFormattedOfflineFeesAttribute()
	{
		return $this->offline_fees ? '₹' . number_format($this->offline_fees, 0) : 'Not specified';
	}

	// Scope for active courses
	public function scopeActive($query)
	{
		return $query->where('status', true);
	}

	// Scope for ordered courses
	public function scopeOrdered($query)
	{
		return $query->orderBy('sort_order', 'asc')->orderBy('created_at', 'desc');
	}
}
