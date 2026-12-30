<?php

namespace App\Models;

use App\Models\Concerns\HasCourseType;
use Illuminate\Database\Eloquent\Casts\Attribute;

/** Rows of the courses table with type "job_guarantee". */
class JobGuaranteeCourse extends Course
{
	use HasCourseType;

	const TYPE = Course::JOB_GUARANTEE;

	// The admin form calls the price "fees"
	protected function fees(): Attribute
	{
		return Attribute::make(
			get: fn ($value, array $attributes) => $attributes['price'] ?? null,
			set: fn ($value) => ['price' => $value],
		);
	}

	public function getFillable()
	{
		return array_merge(parent::getFillable(), ['fees']);
	}

	// Accessor for formatted salary range
	public function getFormattedSalaryRangeAttribute()
	{
		if ($this->salary_range_min && $this->salary_range_max) {
			return '₹' . number_format($this->salary_range_min, 0) . ' - ₹' . number_format($this->salary_range_max, 0);
		}
		return 'Not specified';
	}

	// Salary for the public site, e.g. "₹25,000 to ₹65,000 a month".
	// The admin form has no month/year choice: amounts under 2 lakh are monthly, larger ones yearly.
	public function getSalaryTextAttribute()
	{
		$amounts = array_unique(array_filter([(float) $this->salary_range_min, (float) $this->salary_range_max]));
		if (!$amounts) {
			return null;
		}
		$period = max($amounts) < 200000 ? 'a month' : 'a year';
		return implode(' to ', array_map(fn ($amount) => '₹' . number_format($amount), $amounts)) . ' ' . $period;
	}

	// Duration for the public site. Admins type "60-90", "120Days", "45 to 60 Days" or "6 to 9 Month".
	public function getDurationTextAttribute()
	{
		$text = trim((string) $this->duration_days);
		if ($text === '') {
			return null;
		}
		$text = preg_replace('/(\d)\s*-\s*(\d)/', '$1 to $2', $text);
		$text = preg_replace('/(\d)\s*([a-z])/i', '$1 $2', $text);
		if (!preg_match('/day|week|month|year/i', $text)) {
			$text .= ' days';
		}
		$text = strtolower($text);
		return preg_match('/^1 /', $text) ? $text : preg_replace('/\b(day|week|month|year)\b/', '$1s', $text);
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
}
