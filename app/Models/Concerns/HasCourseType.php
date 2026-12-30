<?php

namespace App\Models\Concerns;

/** For a Course model that only reads and writes one type. The model sets the TYPE constant. */
trait HasCourseType
{
	protected static function bootHasCourseType(): void
	{
		static::addGlobalScope('type', fn ($query) => $query->where('courses.type', static::TYPE));
		static::creating(fn ($course) => $course->type = static::TYPE);
	}

	public function initializeHasCourseType(): void
	{
		$this->attributes['type'] = static::TYPE;
		$this->mergeCasts(['status' => 'boolean']);
	}
}
