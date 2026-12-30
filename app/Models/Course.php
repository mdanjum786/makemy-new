<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Every type of course is a row in the `courses` table; the `type` column says which.
 *
 * Use Course for all types, or JobGuaranteeCourse / InternshipProgram to work with one type only.
 * To add a new type, add it to TYPES. For its own pages, point the routes at them.
 */
class Course extends Model
{
	use HasFactory;
	use SoftDeletes;
	use Sluggable;

	const COURSE = 'course';
	const JOB_GUARANTEE = 'job_guarantee';
	const INTERNSHIP = 'internship';

	const TYPES = [
		self::COURSE => [
			'label' => 'Course',
			'images' => 'assets/images/course',
			'page' => 'front.course.detail',
			'add' => 'admin.course.add',
			'edit' => 'admin.course.edit',
		],
		self::JOB_GUARANTEE => [
			'label' => 'Job guarantee',
			'images' => 'assets/images/job-guarantee-courses',
			'page' => 'front.job-guarantee-course.detail',
			'add' => 'admin.job-guarantee-course.create',
			'edit' => 'admin.job-guarantee-course.edit',
		],
		self::INTERNSHIP => [
			'label' => 'Internship',
			'images' => 'assets/images/internship',
			'page' => 'front.internship.detail',
			'add' => 'admin.internship-program.create',
			'edit' => 'admin.internship-program.edit',
		],
	];

	protected $table = 'courses';

	protected $attributes = ['type' => self::COURSE];

	protected $fillable = [
		'type',
		'name',
		'slug',
		'subtitle',
		'category_id',
		'instructor_id',
		'feature_image',
		'description',
		'features',
		'price',
		'offer_price',
		'lessions',
		'enroll_students',
		'feature',
		'trending',
		'status',
		'sort_order',
		'meta_title',
		'meta_keywords',
		'meta_description',
		// Job guarantee
		'duration_days',
		'salary_range_min',
		'salary_range_max',
		'online_fees',
		'offline_fees',
		'is_refundable',
		'refund_condition',
		'target_audience',
		'placement_guarantee',
		'student_placements',
		'company_logos',
		'placement_highlights',
		// Internship
		'benefits',
		'faqs',
		'internship_types',
		'interns_trained',
		'placement_rate',
		'partner_companies',
		'avg_rating',
		'fee_label',
	];

	protected $casts = [
		'features' => 'array',
		'student_placements' => 'array',
		'company_logos' => 'array',
		'placement_highlights' => 'array',
		'benefits' => 'array',
		'faqs' => 'array',
		'internship_types' => 'array',
		'is_refundable' => 'boolean',
		'placement_guarantee' => 'boolean',
	];

	public function sluggable(): array
	{
		return [
			'slug' => [
				'source' => 'name',
			]
		];
	}

	// ── Type ────────────────────────────────────────────────────────

	public function scopeOfType($query, string $type)
	{
		return $query->where($this->qualifyColumn('type'), $type);
	}

	private function typeInfo(string $key): string
	{
		return (self::TYPES[$this->type] ?? self::TYPES[self::COURSE])[$key];
	}

	public function getTypeLabelAttribute(): string
	{
		return $this->typeInfo('label');
	}

	// Public page of this course, whatever its type
	public function getUrlAttribute(): string
	{
		return route($this->typeInfo('page'), $this->slug);
	}

	public function getEditUrlAttribute(): string
	{
		return route($this->typeInfo('edit'), $this->id);
	}

	// Picture address, or null when there is no picture
	public function getImageUrlAttribute(): ?string
	{
		$path = $this->imagePath();
		return $path && is_file($path) ? asset($this->typeInfo('images') . '/' . $this->feature_image) : null;
	}

	public function deleteImage(): void
	{
		$path = $this->imagePath();
		if ($path && is_file($path)) {
			unlink($path);
		}
	}

	private function imagePath(): ?string
	{
		return $this->feature_image ? public_path($this->typeInfo('images') . '/' . $this->feature_image) : null;
	}

	// ── Lists ───────────────────────────────────────────────────────

	public function scopeActive($query)
	{
		return $query->where('status', 1);
	}

	public function scopeOrdered($query)
	{
		return $query->orderBy('sort_order')->orderBy('created_at', 'desc');
	}

	// ── Relations ───────────────────────────────────────────────────

	public function category()
	{
		return $this->belongsTo(Category::class);
	}

	public function galleries()
	{
		return $this->hasMany(Gallery::class, 'course_id');
	}

	public function curriculums()
	{
		return $this->hasMany(CourseCurriculum::class, 'course_id')->ordered();
	}

	public function activeCurriculums()
	{
		return $this->hasMany(CourseCurriculum::class, 'course_id')->active()->ordered();
	}

	public function instructor()
	{
		return $this->belongsTo(User::class, 'instructor_id');
	}

	// ── Price ───────────────────────────────────────────────────────

	public function getFormattedPriceAttribute()
	{
		if ($this->offer_price && $this->offer_price > 0) {
			return '₹' . number_format($this->offer_price, 2);
		}
		return '₹' . number_format($this->price ?? 0, 2);
	}

	public function getDiscountPercentageAttribute()
	{
		if ($this->offer_price && $this->price > $this->offer_price) {
			return round((($this->price - $this->offer_price) / $this->price) * 100);
		}
		return 0;
	}

	public function getHasDiscountAttribute()
	{
		return $this->offer_price && $this->offer_price > 0 && $this->offer_price < $this->price;
	}
}
