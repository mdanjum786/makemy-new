<?php

namespace App\Models;

use App\Models\Concerns\HasCourseType;
use Illuminate\Database\Eloquent\Casts\Attribute;

/**
 * Rows of the courses table with type "internship".
 *
 * The internship pages and forms say title, banner_image and fee.
 * In the table these are name, feature_image and price, the same as every other course.
 */
class InternshipProgram extends Course
{
    use HasCourseType;

    const TYPE = Course::INTERNSHIP;

    public function getFillable()
    {
        return array_merge(parent::getFillable(), ['title', 'banner_image', 'fee']);
    }

    protected function title(): Attribute
    {
        return $this->sameAs('name');
    }

    protected function bannerImage(): Attribute
    {
        return $this->sameAs('feature_image');
    }

    protected function fee(): Attribute
    {
        return Attribute::make(
            get: fn ($value, array $attributes) => number_format((float) ($attributes['price'] ?? 0), 2, '.', ''),
            set: fn ($value) => ['price' => $value ?: 0],
        );
    }

    // No return type: Laravel would take it for a field of its own
    private function sameAs(string $column)
    {
        return Attribute::make(
            get: fn ($value, array $attributes) => $attributes[$column] ?? null,
            set: fn ($value) => [$column => $value],
        );
    }

    public function enrollments()
    {
        return $this->hasMany(InternshipEnrollment::class, 'course_id');
    }

    public function hasFee(): bool
    {
        return $this->fee > 0;
    }
}
