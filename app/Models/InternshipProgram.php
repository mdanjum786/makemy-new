<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InternshipProgram extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'internship_programs';

    protected $fillable = [
        'title',
        'slug',
        'banner_image',
        'subtitle',
        'description',
        'features',
        'benefits',
        'faqs',
        'internship_types',
        'interns_trained',
        'placement_rate',
        'partner_companies',
        'avg_rating',
        'fee',
        'fee_label',
        'meta_title',
        'meta_keywords',
        'meta_description',
        'status',
        'sort_order',
    ];

    protected $casts = [
        'features'          => 'array',
        'benefits'          => 'array',
        'faqs'              => 'array',
        'internship_types'  => 'array',
        'status'            => 'boolean',
        'fee'               => 'decimal:2',
    ];

    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('created_at', 'desc');
    }

    public function enrollments()
    {
        return $this->hasMany(\App\Models\InternshipEnrollment::class);
    }

    public function hasFee(): bool
    {
        return $this->fee > 0;
    }
}
