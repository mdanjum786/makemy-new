<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Testimonial;

class TestimonialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $testimonials = [
            [
                'name' => 'Sarah Johnson',
                'designation' => 'Web Developer',
                'company' => 'Tech Solutions Inc.',
                'testimonial' => 'The courses at MakeMyCarrier transformed my career completely. The instructors are knowledgeable and the curriculum is up-to-date with industry standards.',
                'rating' => 5,
                'status' => 1,
                'sort_order' => 1
            ],
            [
                'name' => 'Michael Chen',
                'designation' => 'Software Engineer',
                'company' => 'Google',
                'testimonial' => 'Excellent learning platform! The hands-on projects and real-world examples helped me land my dream job at a top tech company.',
                'rating' => 5,
                'status' => 1,
                'sort_order' => 2
            ],
            [
                'name' => 'Emily Rodriguez',
                'designation' => 'UX Designer',
                'company' => 'Adobe',
                'testimonial' => 'The design courses are outstanding. I learned modern design principles and tools that are essential in today\'s market.',
                'rating' => 5,
                'status' => 1,
                'sort_order' => 3
            ],
            [
                'name' => 'David Thompson',
                'designation' => 'Data Scientist',
                'company' => 'Microsoft',
                'testimonial' => 'The data science program is comprehensive and well-structured. The instructors provide excellent support throughout the learning journey.',
                'rating' => 4,
                'status' => 1,
                'sort_order' => 4
            ],
            [
                'name' => 'Lisa Wang',
                'designation' => 'Product Manager',
                'company' => 'Amazon',
                'testimonial' => 'MakeMyCarrier helped me transition from marketing to product management. The courses are practical and immediately applicable.',
                'rating' => 5,
                'status' => 1,
                'sort_order' => 5
            ],
            [
                'name' => 'James Wilson',
                'designation' => 'Full Stack Developer',
                'company' => 'Netflix',
                'testimonial' => 'The full-stack development course is fantastic. I went from beginner to landing a senior developer role in just 6 months.',
                'rating' => 5,
                'status' => 1,
                'sort_order' => 6
            ]
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::create($testimonial);
        }
    }
}
