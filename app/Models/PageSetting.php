<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PageSetting extends Model
{
    use HasFactory;

    protected $table = 'page_settings';

    protected $fillable = [
        'page_key',
        'page_label',
        'banner_image',
        'banner_title',
        'banner_subtitle',
    ];

    /**
     * Get or create a setting row for the given page key.
     */
    public static function forPage(string $key): self
    {
        return static::firstOrNew(['page_key' => $key]);
    }

    /**
     * All registered pages with their default labels.
     */
    public static function allPages(): array
    {
        return [
            'internship_list'          => 'Internship Program – Listing Page',
            'internship_detail'        => 'Internship Program – Detail Page',
            'course_list'              => 'Course – Listing Page',
            'course_detail'            => 'Course – Detail Page',
            'blog_list'                => 'Blog – Listing Page',
            'blog_detail'              => 'Blog – Detail Page',
            'job_guarantee_course'     => 'Job Guarantee Course – Detail Page',
            'contact_us'               => 'Contact Us – Page',
            'about_us'                 => 'About Us – Page',
        ];
    }
}
