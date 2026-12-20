<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class InstructorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $instructors = [
            [
                'name' => 'Dr. Sarah Johnson',
                'username' => 'sarah_johnson',
                'email' => 'sarah.johnson@makemycarrier.com',
                'password' => Hash::make('password123'),
                'role_id' => 3, // Instructor role
                'status' => 1,
                'avatar' => 'instructor1.jpg',
            ],
            [
                'name' => 'Prof. Michael Chen',
                'username' => 'michael_chen',
                'email' => 'michael.chen@makemycarrier.com',
                'password' => Hash::make('password123'),
                'role_id' => 3, // Instructor role
                'status' => 1,
                'avatar' => 'instructor2.jpg',
            ],
            [
                'name' => 'Emily Rodriguez',
                'username' => 'emily_rodriguez',
                'email' => 'emily.rodriguez@makemycarrier.com',
                'password' => Hash::make('password123'),
                'role_id' => 3, // Instructor role
                'status' => 1,
                'avatar' => 'instructor3.jpg',
            ],
            [
                'name' => 'David Thompson',
                'username' => 'david_thompson',
                'email' => 'david.thompson@makemycarrier.com',
                'password' => Hash::make('password123'),
                'role_id' => 3, // Instructor role
                'status' => 1,
                'avatar' => 'instructor4.jpg',
            ],
            [
                'name' => 'Lisa Wang',
                'username' => 'lisa_wang',
                'email' => 'lisa.wang@makemycarrier.com',
                'password' => Hash::make('password123'),
                'role_id' => 3, // Instructor role
                'status' => 1,
                'avatar' => 'instructor5.jpg',
            ],
            [
                'name' => 'James Wilson',
                'username' => 'james_wilson',
                'email' => 'james.wilson@makemycarrier.com',
                'password' => Hash::make('password123'),
                'role_id' => 3, // Instructor role
                'status' => 1,
                'avatar' => 'instructor6.jpg',
            ],
        ];

        foreach ($instructors as $instructor) {
            User::create($instructor);
        }

        $this->command->info('Instructor users created successfully!');
    }
}