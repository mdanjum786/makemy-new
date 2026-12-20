<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;

use App\Models\User;
use App\Models\Enquiry;
use App\Models\InternshipProgram;
use App\Models\InternshipEnrollment;
use App\Models\InternshipCertificate;
use App\Models\Config;

class InternshipSeeder extends Seeder
{
    public function run(): void
    {
        // ── 1. Config (Razorpay test keys + site name) ──────────────
        $config = Config::first();
        if (!$config) {
            $config = new Config();
        }
        $config->site_name           = 'MakeMyCareers';
        $config->razorpay_key_id     = 'rzp_test_REPLACE_WITH_YOUR_KEY';
        $config->razorpay_key_secret = 'REPLACE_WITH_YOUR_SECRET';
        $config->save();

        $this->command->info('✔  Config updated (add real Razorpay test keys in Admin → Config)');

        // ── 2. Internship Programs ───────────────────────────────────
        $programs = $this->seedPrograms();
        $this->command->info('✔  ' . count($programs) . ' internship programs seeded');

        // ── 3. Users (one per scenario) ──────────────────────────────
        $users = $this->seedUsers();
        $this->command->info('✔  ' . count($users) . ' test users seeded');

        // ── 4. Enquiries ─────────────────────────────────────────────
        $enquiries = $this->seedEnquiries($users, $programs);
        $this->command->info('✔  ' . count($enquiries) . ' enquiries seeded');

        // ── 5. Enrollments (all statuses) ────────────────────────────
        $enrollments = $this->seedEnrollments($users, $programs, $enquiries);
        $this->command->info('✔  ' . count($enrollments) . ' enrollments seeded');

        // ── 6. Certificate (published) for completed enrollment ──────
        $this->seedCertificate($enrollments, $users, $programs);
        $this->command->info('✔  Certificate seeded and published');

        $this->command->newLine();
        $this->command->line('─────────────────────────────────────────────────');
        $this->command->info('Test credentials:');
        foreach ($users as $label => $user) {
            $this->command->line("  [{$label}]  {$user->email}  /  password: password");
        }
        $this->command->line('─────────────────────────────────────────────────');
    }

    // ── Programs ──────────────────────────────────────────────────────

    private function seedPrograms(): array
    {
        $definitions = [
            [
                'title'             => 'Full-Stack Web Development Internship',
                'slug'              => 'full-stack-web-development-internship',
                'subtitle'          => 'Build production-ready apps with React & Laravel',
                'description'       => 'A 3-month hands-on internship covering front-end (React), back-end (Laravel), databases, REST APIs, deployment and agile workflows.',
                'fee'               => 4999.00,
                'fee_label'         => 'Enrolment Fee',
                'interns_trained'   => '800+',
                'placement_rate'    => '96%',
                'partner_companies' => '60+',
                'avg_rating'        => '4.9',
                'features' => [
                    'fa fa-laptop-code | Hands-On Projects | Ship real features to live apps every week',
                    'fa fa-users | Pair Programming | Work alongside senior engineers daily',
                    'fa fa-certificate | Certificate | Industry-recognised on completion',
                    'fa fa-briefcase | Placement Support | Dedicated placement calls & resume reviews',
                ],
                'benefits' => [
                    'fa fa-rocket | Job-Ready Skills | Build a portfolio employers actually want to see',
                    'fa fa-book | Modern Tech Stack | React 18, Laravel 11, MySQL, Docker, GitHub Actions',
                    'fa fa-handshake-o | Referral Network | Get warm intros to our hiring partners',
                ],
                'faqs' => [
                    ['question' => 'What are the prerequisites?', 'answer' => 'Basic HTML/CSS and any programming language.'],
                    ['question' => 'Is it online or offline?',    'answer' => 'Fully online with live sessions.'],
                    ['question' => 'How long is the program?',    'answer' => '12 weeks, 20 hrs/week.'],
                ],
                'internship_types'  => ['React Frontend', 'Laravel Backend', 'Full-Stack', 'DevOps'],
                'status'            => true,
                'sort_order'        => 1,
            ],
            [
                'title'             => 'Data Science & ML Internship',
                'slug'              => 'data-science-ml-internship',
                'subtitle'          => 'From raw data to production ML pipelines',
                'description'       => 'Master Python, pandas, scikit-learn, TensorFlow and end-to-end ML deployment over 10 weeks with real datasets.',
                'fee'               => 5999.00,
                'fee_label'         => 'Programme Fee',
                'interns_trained'   => '400+',
                'placement_rate'    => '92%',
                'partner_companies' => '35+',
                'avg_rating'        => '4.8',
                'features' => [
                    'fa fa-bar-chart | Real Datasets | Work with datasets from our industry partners',
                    'fa fa-flask | Model Deployment | Deploy models to AWS & GCP',
                    'fa fa-certificate | Certificate | Verified digital certificate on completion',
                ],
                'benefits' => [
                    'fa fa-rocket | Industry Projects | Tackle real business problems',
                    'fa fa-book | Python & ML Stack | Pandas, Sklearn, TensorFlow, MLflow',
                ],
                'faqs' => [
                    ['question' => 'Do I need ML experience?', 'answer' => 'No — we start from Python basics.'],
                    ['question' => 'Will I build projects?',   'answer' => 'Yes, 3 end-to-end capstone projects.'],
                ],
                'internship_types'  => ['Python / Data Analysis', 'Machine Learning', 'Deep Learning', 'Data Engineering'],
                'status'            => true,
                'sort_order'        => 2,
            ],
            [
                'title'             => 'UI/UX Design Internship',
                'slug'              => 'ui-ux-design-internship',
                'subtitle'          => 'Design products people love — for free',
                'description'       => 'An 8-week free programme covering Figma, user research, prototyping, accessibility and portfolio building.',
                'fee'               => 0.00,         // FREE program
                'fee_label'         => 'Enrolment Fee',
                'interns_trained'   => '300+',
                'placement_rate'    => '89%',
                'partner_companies' => '25+',
                'avg_rating'        => '4.7',
                'features' => [
                    'fa fa-paint-brush | Figma Mastery | Design systems, auto-layout, components',
                    'fa fa-users | User Research | Interviews, surveys, usability testing',
                    'fa fa-certificate | Portfolio | Graduate with 5 case studies',
                ],
                'benefits' => [
                    'fa fa-rocket | Free Program | No cost — just your time and dedication',
                    'fa fa-book | Industry Tools | Figma, Maze, Notion, Miro',
                ],
                'faqs' => [
                    ['question' => 'Is this really free?', 'answer' => 'Yes, completely free.'],
                    ['question' => 'What tools do I need?', 'answer' => 'Just a laptop with Figma (free plan).'],
                ],
                'internship_types'  => ['UI Design', 'UX Research', 'Product Design', 'Interaction Design'],
                'status'            => true,
                'sort_order'        => 3,
            ],
        ];

        $result = [];
        foreach ($definitions as $def) {
            $result[] = InternshipProgram::updateOrCreate(
                ['slug' => $def['slug']],
                $def
            );
        }
        return $result;
    }

    // ── Users ─────────────────────────────────────────────────────────

    private function seedUsers(): array
    {
        $defs = [
            'enrolled'    => ['name' => 'Arjun Enrolled',   'email' => 'arjun.enrolled@test.com'],
            'in_progress' => ['name' => 'Priya Progress',   'email' => 'priya.progress@test.com'],
            'completed'   => ['name' => 'Rahul Completed',  'email' => 'rahul.completed@test.com'],
            'pending_pay' => ['name' => 'Sneha Pending',    'email' => 'sneha.pending@test.com'],
            'free_enroll' => ['name' => 'Dev Free',         'email' => 'dev.free@test.com'],
        ];

        $users = [];
        foreach ($defs as $key => $def) {
            $users[$key] = User::updateOrCreate(
                ['email' => $def['email']],
                [
                    'name'     => $def['name'],
                    'username' => Str::slug($def['name']) . rand(10, 99),
                    'password' => Hash::make('password'),
                    'role_id'  => 2,
                    'status'   => 1,
                ]
            );
        }
        return $users;
    }

    // ── Enquiries ─────────────────────────────────────────────────────

    private function seedEnquiries(array $users, array $programs): array
    {
        $enquiries = [];
        $pairs = [
            'enrolled'    => [$users['enrolled'],    $programs[0]],
            'in_progress' => [$users['in_progress'], $programs[0]],
            'completed'   => [$users['completed'],   $programs[0]],
            'pending_pay' => [$users['pending_pay'],  $programs[1]],
            'free_enroll' => [$users['free_enroll'],  $programs[2]],
        ];

        foreach ($pairs as $key => [$user, $program]) {
            $enquiries[$key] = Enquiry::create([
                'user_id'         => $user->id,
                'name'            => $user->name,
                'email'           => $user->email,
                'contact_no'      => '9' . rand(100000000, 999999999),
                'phone'           => '9' . rand(100000000, 999999999),
                'course_interest' => $program->title,
                'subject'         => 'Internship Program Enquiry - ' . $program->title,
                'msg'             => 'Interested in the ' . $program->title . ' program.',
                'enquiry_type'    => 'course',
                'priority'        => 'medium',
                'status'          => 'contacted',
            ]);
        }
        return $enquiries;
    }

    // ── Enrollments ───────────────────────────────────────────────────

    private function seedEnrollments(array $users, array $programs, array $enquiries): array
    {
        $now = Carbon::now();

        $defs = [
            // Paid, status = enrolled
            'enrolled' => [
                'user'           => $users['enrolled'],
                'program'        => $programs[0],
                'enquiry'        => $enquiries['enrolled'],
                'payment_status' => 'paid',
                'status'         => 'enrolled',
                'fee_paid'       => $programs[0]->fee,
                'razorpay_order_id'   => 'order_test_enrolled_001',
                'razorpay_payment_id' => 'pay_test_enrolled_001',
                'razorpay_signature'  => 'sig_test_enrolled_001',
                'payment_at'     => $now->copy()->subDays(5),
                'start_date'     => $now->copy()->subDays(3),
            ],
            // Paid, status = in_progress
            'in_progress' => [
                'user'           => $users['in_progress'],
                'program'        => $programs[0],
                'enquiry'        => $enquiries['in_progress'],
                'payment_status' => 'paid',
                'status'         => 'in_progress',
                'fee_paid'       => $programs[0]->fee,
                'razorpay_order_id'   => 'order_test_inprog_001',
                'razorpay_payment_id' => 'pay_test_inprog_001',
                'razorpay_signature'  => 'sig_test_inprog_001',
                'payment_at'     => $now->copy()->subDays(30),
                'start_date'     => $now->copy()->subDays(28),
            ],
            // Paid, status = completed  ← certificate will be generated for this one
            'completed' => [
                'user'           => $users['completed'],
                'program'        => $programs[0],
                'enquiry'        => $enquiries['completed'],
                'payment_status' => 'paid',
                'status'         => 'completed',
                'fee_paid'       => $programs[0]->fee,
                'razorpay_order_id'   => 'order_test_done_001',
                'razorpay_payment_id' => 'pay_test_done_001',
                'razorpay_signature'  => 'sig_test_done_001',
                'payment_at'     => $now->copy()->subDays(90),
                'start_date'     => $now->copy()->subDays(88),
                'end_date'       => $now->copy()->subDays(4),
                'completed_at'   => $now->copy()->subDays(4),
                'admin_notes'    => 'Completed all modules. Excellent performance.',
            ],
            // Pending payment (enquiry submitted, not yet paid)
            'pending_pay' => [
                'user'           => $users['pending_pay'],
                'program'        => $programs[1],
                'enquiry'        => $enquiries['pending_pay'],
                'payment_status' => 'pending',
                'status'         => 'enrolled',
                'fee_paid'       => 0,
            ],
            // Free program enrollment (no payment required)
            'free_enroll' => [
                'user'           => $users['free_enroll'],
                'program'        => $programs[2],
                'enquiry'        => $enquiries['free_enroll'],
                'payment_status' => 'paid',   // free = auto-paid at ₹0
                'status'         => 'in_progress',
                'fee_paid'       => 0,
                'payment_at'     => $now->copy()->subDays(10),
                'start_date'     => $now->copy()->subDays(8),
            ],
        ];

        $enrollments = [];
        foreach ($defs as $key => $d) {
            $enrollments[$key] = InternshipEnrollment::updateOrCreate(
                [
                    'user_id'               => $d['user']->id,
                    'internship_program_id' => $d['program']->id,
                ],
                array_filter([
                    'enquiry_id'           => $d['enquiry']->id,
                    'fee_paid'             => $d['fee_paid'],
                    'razorpay_order_id'    => $d['razorpay_order_id']    ?? null,
                    'razorpay_payment_id'  => $d['razorpay_payment_id']  ?? null,
                    'razorpay_signature'   => $d['razorpay_signature']   ?? null,
                    'payment_status'       => $d['payment_status'],
                    'payment_at'           => $d['payment_at']           ?? null,
                    'status'               => $d['status'],
                    'start_date'           => $d['start_date']           ?? null,
                    'end_date'             => $d['end_date']             ?? null,
                    'completed_at'         => $d['completed_at']         ?? null,
                    'admin_notes'          => $d['admin_notes']          ?? null,
                ], fn($v) => $v !== null)
            );
        }
        return $enrollments;
    }

    // ── Certificate ───────────────────────────────────────────────────

    private function seedCertificate(array $enrollments, array $users, array $programs): void
    {
        $enrollment = $enrollments['completed'];

        InternshipCertificate::updateOrCreate(
            ['enrollment_id' => $enrollment->id],
            [
                'user_id'                => $users['completed']->id,
                'internship_program_id'  => $programs[0]->id,
                'certificate_number'     => 'CERT-2026-00001',
                'issued_by_company'      => 'MakeMyCareers Pvt. Ltd.',
                'issued_by_name'         => 'Anjum Khan',
                'issued_by_designation'  => 'CEO & Founder',
                'issue_date'             => Carbon::now()->subDays(2)->toDateString(),
                'is_published'           => true,    // ← user can see & download this
                'logo_path'              => null,
                'signature_path'         => null,
                'certificate_file'       => null,
            ]
        );
    }
}
