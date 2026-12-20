<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Partner;

class PartnerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $partners = [
            [
                'name' => 'Microsoft',
                'logo' => 'microsoft-logo.png',
                'website_url' => 'https://microsoft.com',
                'description' => 'Technology partner for cloud solutions and development tools',
                'sort_order' => 1,
                'status' => 1,
            ],
            [
                'name' => 'Google',
                'logo' => 'google-logo.png',
                'website_url' => 'https://google.com',
                'description' => 'Search and cloud technology partner',
                'sort_order' => 2,
                'status' => 1,
            ],
            [
                'name' => 'Amazon Web Services',
                'logo' => 'aws-logo.png',
                'website_url' => 'https://aws.amazon.com',
                'description' => 'Cloud computing and infrastructure partner',
                'sort_order' => 3,
                'status' => 1,
            ],
            [
                'name' => 'IBM',
                'logo' => 'ibm-logo.png',
                'website_url' => 'https://ibm.com',
                'description' => 'Enterprise solutions and AI technology partner',
                'sort_order' => 4,
                'status' => 1,
            ],
            [
                'name' => 'Oracle',
                'logo' => 'oracle-logo.png',
                'website_url' => 'https://oracle.com',
                'description' => 'Database and enterprise software partner',
                'sort_order' => 5,
                'status' => 1,
            ],
            [
                'name' => 'Salesforce',
                'logo' => 'salesforce-logo.png',
                'website_url' => 'https://salesforce.com',
                'description' => 'CRM and cloud platform partner',
                'sort_order' => 6,
                'status' => 1,
            ],
        ];

        foreach ($partners as $partner) {
            Partner::create($partner);
        }

        $this->command->info('Partners created successfully!');
    }
}