<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Models\Property;
use App\Models\Course;

class User extends Authenticatable
{
	use HasApiTokens, HasFactory, Notifiable;

	/**
	 * The attributes that are mass assignable.
	 *
	 * @var array<int, string>
	 */
	protected $fillable = [
		'name',
		'email',
		'password',
		'username',
		'role_id',
		'status',
		'is_instructor',
		'avatar',
		'resume_file',
		'resume_title',
		'resume_notes',
		'resume_updated_at',
		'bio',
		// HR / employee details (used by HR documents)
		'employee_code',
		'phone',
		'father_name',
		'address',
		'designation',
		'department',
		'date_of_joining',
		'date_of_relieving',
		'pan_no',
		'uan_no',
		'esic_no',
		'bank_name',
		'bank_account_no',
		'ifsc_code',
	];

	/**
	 * The attributes that should be hidden for serialization.
	 *
	 * @var array<int, string>
	 */
	protected $hidden = [
		'password',
		'remember_token',
	];

	/**
	 * The attributes that should be cast.
	 *
	 * @var array<string, string>
	 */
	protected $casts = [
		'email_verified_at' => 'datetime',
		'password' => 'hashed',
		'is_instructor' => 'boolean',
		'date_of_joining' => 'date',
		'date_of_relieving' => 'date',
	];

	public function hrDocuments()
	{
		return $this->hasMany(HrDocument::class);
	}

	public function wishlists() {
		return $this->belongsToMany(Property::class, 'wishlists');
	}

	// Instructor helpers
	public function scopeInstructors($query)
	{
		return $query->where('is_instructor', true)->where('status', 1);
	}

	public function courses()
	{
		return $this->hasMany(Course::class, 'instructor_id');
	}
}
