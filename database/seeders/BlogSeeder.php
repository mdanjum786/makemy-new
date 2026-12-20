<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Blog;
use App\Models\User;
use App\Models\Category;
use Carbon\Carbon;

class BlogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get or create a default user for blog posts
        $user = User::first();
        if (!$user) {
            $user = User::create([
                'name' => 'Admin User',
                'email' => 'admin@makemycarrier.com',
                'username' => 'admin',
                'password' => bcrypt('password'),
                'role_id' => 1,
                'status' => 1,
            ]);
        }

        $blogPosts = [
            [
                'name' => '10 Proven Strategies to Excel in Online Learning',
                'feature_image' => 'blog-thumb1.png',
                'description' => '<p>Online learning has become increasingly popular, especially in recent years. Whether you\'re a student pursuing a degree or a professional looking to upskill, mastering online learning can significantly impact your success.</p>
                
                <h3>1. Create a Dedicated Study Space</h3>
                <p>Having a specific area for studying helps your brain associate that space with learning. Choose a quiet, well-lit area with minimal distractions.</p>
                
                <h3>2. Set Clear Goals and Deadlines</h3>
                <p>Break down your learning objectives into smaller, manageable tasks. Set specific deadlines for each task to maintain momentum.</p>
                
                <h3>3. Develop a Consistent Schedule</h3>
                <p>Consistency is key in online learning. Create a daily or weekly schedule that works for you and stick to it.</p>
                
                <h3>4. Engage Actively in Discussions</h3>
                <p>Participate in online forums, discussion boards, and virtual study groups. Active engagement enhances understanding and retention.</p>
                
                <h3>5. Use Multiple Learning Resources</h3>
                <p>Don\'t rely solely on course materials. Supplement your learning with additional resources like videos, articles, and practice exercises.</p>
                
                <h3>6. Practice Time Management</h3>
                <p>Use time management techniques like the Pomodoro Technique to maintain focus and productivity during study sessions.</p>
                
                <h3>7. Take Regular Breaks</h3>
                <p>Short breaks help prevent mental fatigue and improve overall learning efficiency.</p>
                
                <h3>8. Seek Help When Needed</h3>
                <p>Don\'t hesitate to reach out to instructors, classmates, or online communities when you encounter difficulties.</p>
                
                <h3>9. Review and Reflect</h3>
                <p>Regularly review your progress and reflect on what\'s working and what needs improvement.</p>
                
                <h3>10. Stay Motivated</h3>
                <p>Keep your long-term goals in mind and celebrate small achievements along the way.</p>
                
                <p>By implementing these strategies, you can maximize your online learning experience and achieve your educational goals more effectively.</p>',
                'feature' => 1,
                'status' => 1,
                'meta_title' => '10 Proven Strategies to Excel in Online Learning',
                'meta_keywords' => 'online learning, education, study tips, productivity, e-learning',
                'meta_description' => 'Discover 10 proven strategies to excel in online learning and maximize your educational success.',
                'created_at' => Carbon::now()->subDays(5),
            ],
            [
                'name' => 'The Future of Education: Trends Shaping Learning Experience',
                'feature_image' => 'blog-thumb2.png',
                'description' => '<p>Education is evolving rapidly, driven by technological advancements and changing societal needs. Understanding these trends can help educators and learners prepare for the future.</p>
                
                <h3>Artificial Intelligence in Education</h3>
                <p>AI is revolutionizing education through personalized learning experiences, automated grading, and intelligent tutoring systems.</p>
                
                <h3>Virtual and Augmented Reality</h3>
                <p>VR and AR technologies are creating immersive learning environments that enhance understanding and engagement.</p>
                
                <h3>Microlearning</h3>
                <p>Short, focused learning modules are becoming increasingly popular, catering to busy schedules and shorter attention spans.</p>
                
                <h3>Gamification</h3>
                <p>Game-based learning elements are being integrated into educational platforms to increase motivation and engagement.</p>
                
                <h3>Blockchain in Education</h3>
                <p>Blockchain technology is being used for secure credential verification and transparent academic records.</p>
                
                <p>These trends are reshaping how we approach education and learning in the digital age.</p>',
                'feature' => 1,
                'status' => 1,
                'meta_title' => 'The Future of Education: Trends Shaping Learning Experience',
                'meta_keywords' => 'education trends, AI in education, VR learning, microlearning, gamification',
                'meta_description' => 'Explore the latest trends shaping the future of education and learning experiences.',
                'created_at' => Carbon::now()->subDays(8),
            ],
            [
                'name' => 'Essential Soft Skills for Professional Success',
                'feature_image' => 'blog-thumb3.png',
                'description' => '<p>While technical skills are important, soft skills are often the key differentiator in professional success. Here are the essential soft skills every professional should develop.</p>
                
                <h3>Communication Skills</h3>
                <p>Effective communication, both written and verbal, is crucial for collaboration and leadership.</p>
                
                <h3>Emotional Intelligence</h3>
                <p>Understanding and managing emotions, both yours and others\', leads to better workplace relationships.</p>
                
                <h3>Adaptability</h3>
                <p>Being flexible and open to change is essential in today\'s rapidly evolving work environment.</p>
                
                <h3>Problem-Solving</h3>
                <p>Critical thinking and creative problem-solving skills are highly valued by employers.</p>
                
                <h3>Leadership</h3>
                <p>Even if you\'re not in a management position, leadership skills help you influence and inspire others.</p>
                
                <h3>Teamwork</h3>
                <p>Collaboration and the ability to work effectively in teams is essential in most professional settings.</p>
                
                <p>Developing these soft skills can significantly enhance your career prospects and professional relationships.</p>',
                'feature' => 0,
                'status' => 1,
                'meta_title' => 'Essential Soft Skills for Professional Success',
                'meta_keywords' => 'soft skills, communication, leadership, teamwork, professional development',
                'meta_description' => 'Discover the essential soft skills that can enhance your professional success and career growth.',
                'created_at' => Carbon::now()->subDays(12),
            ],
            [
                'name' => 'How to Build a Successful Career in Technology',
                'feature_image' => 'blog-thumb1.png',
                'description' => '<p>The technology industry offers numerous opportunities for career growth and development. Here\'s a comprehensive guide to building a successful career in tech.</p>
                
                <h3>Choose Your Path</h3>
                <p>Identify your interests and strengths to choose the right technology career path - whether it\'s software development, data science, cybersecurity, or IT management.</p>
                
                <h3>Continuous Learning</h3>
                <p>The tech industry evolves rapidly, so commit to lifelong learning through courses, certifications, and staying updated with industry trends.</p>
                
                <h3>Build a Portfolio</h3>
                <p>Create a portfolio of projects that demonstrate your skills and expertise to potential employers.</p>
                
                <h3>Network Effectively</h3>
                <p>Attend industry events, join professional organizations, and connect with other professionals in your field.</p>
                
                <h3>Develop Specialized Skills</h3>
                <p>Focus on developing expertise in specific technologies or domains that are in high demand.</p>
                
                <h3>Stay Current</h3>
                <p>Follow industry news, participate in online communities, and engage with the latest technologies and methodologies.</p>
                
                <p>With dedication and the right approach, you can build a rewarding and successful career in technology.</p>',
                'feature' => 1,
                'status' => 1,
                'meta_title' => 'How to Build a Successful Career in Technology',
                'meta_keywords' => 'technology career, software development, IT, career growth, tech industry',
                'meta_description' => 'Learn how to build a successful career in technology with practical tips and strategies.',
                'created_at' => Carbon::now()->subDays(15),
            ],
            [
                'name' => 'The Power of Lifelong Learning in Career Development',
                'feature_image' => 'blog-thumb2.png',
                'description' => '<p>In today\'s rapidly changing world, lifelong learning is not just a choice but a necessity for career success and personal growth.</p>
                
                <h3>Why Lifelong Learning Matters</h3>
                <p>Continuous learning helps you stay relevant, adapt to changes, and seize new opportunities in your career.</p>
                
                <h3>Benefits of Continuous Education</h3>
                <ul>
                    <li>Enhanced job security and career advancement</li>
                    <li>Increased earning potential</li>
                    <li>Improved problem-solving abilities</li>
                    <li>Greater confidence and self-esteem</li>
                    <li>Expanded professional network</li>
                </ul>
                
                <h3>How to Implement Lifelong Learning</h3>
                <p>Set learning goals, allocate time for education, and choose learning methods that work best for you.</p>
                
                <h3>Learning Resources</h3>
                <p>Utilize online courses, workshops, conferences, books, and mentorship opportunities to continue your education.</p>
                
                <p>Embrace lifelong learning as a key component of your career development strategy.</p>',
                'feature' => 0,
                'status' => 1,
                'meta_title' => 'The Power of Lifelong Learning in Career Development',
                'meta_keywords' => 'lifelong learning, career development, continuous education, professional growth',
                'meta_description' => 'Discover the importance of lifelong learning in career development and how to implement it effectively.',
                'created_at' => Carbon::now()->subDays(18),
            ],
            [
                'name' => 'Digital Marketing Skills Every Professional Should Know',
                'feature_image' => 'blog-thumb3.png',
                'description' => '<p>Digital marketing has become essential across all industries. Understanding key digital marketing concepts can benefit professionals in any field.</p>
                
                <h3>Content Marketing</h3>
                <p>Learn to create valuable, relevant content that attracts and engages your target audience.</p>
                
                <h3>Social Media Marketing</h3>
                <p>Understand how to effectively use social media platforms for brand building and customer engagement.</p>
                
                <h3>Email Marketing</h3>
                <p>Master the art of email marketing for lead nurturing and customer retention.</p>
                
                <h3>SEO Fundamentals</h3>
                <p>Learn basic search engine optimization to improve online visibility.</p>
                
                <h3>Analytics and Data</h3>
                <p>Understand how to measure and analyze marketing performance using various tools and metrics.</p>
                
                <p>These digital marketing skills can enhance your professional value and open up new career opportunities.</p>',
                'feature' => 0,
                'status' => 1,
                'meta_title' => 'Digital Marketing Skills Every Professional Should Know',
                'meta_keywords' => 'digital marketing, content marketing, social media, SEO, analytics',
                'meta_description' => 'Essential digital marketing skills that can benefit professionals in any industry.',
                'created_at' => Carbon::now()->subDays(22),
            ],
            [
                'name' => 'Building Resilience: Key to Professional Success',
                'feature_image' => 'blog-thumb1.png',
                'description' => '<p>Resilience is the ability to bounce back from setbacks and adapt to change. It\'s a crucial skill for professional success in today\'s dynamic work environment.</p>
                
                <h3>Understanding Resilience</h3>
                <p>Resilience involves developing mental toughness and the ability to handle stress and adversity effectively.</p>
                
                <h3>Strategies for Building Resilience</h3>
                <ul>
                    <li>Develop a growth mindset</li>
                    <li>Practice stress management techniques</li>
                    <li>Build strong support networks</li>
                    <li>Learn from failures and setbacks</li>
                    <li>Maintain work-life balance</li>
                </ul>
                
                <h3>Benefits of Resilience</h3>
                <p>Resilient professionals are better equipped to handle challenges, maintain productivity, and achieve long-term success.</p>
                
                <p>Invest in building your resilience to enhance your professional capabilities and career longevity.</p>',
                'feature' => 0,
                'status' => 1,
                'meta_title' => 'Building Resilience: Key to Professional Success',
                'meta_keywords' => 'resilience, professional success, stress management, growth mindset',
                'meta_description' => 'Learn how to build resilience and use it as a key factor in achieving professional success.',
                'created_at' => Carbon::now()->subDays(25),
            ],
            [
                'name' => 'The Art of Effective Networking in the Digital Age',
                'feature_image' => 'blog-thumb2.png',
                'description' => '<p>Networking has evolved significantly with the rise of digital platforms. Learn how to build meaningful professional relationships online and offline.</p>
                
                <h3>Digital Networking Strategies</h3>
                <p>Leverage LinkedIn, professional forums, and online communities to expand your network.</p>
                
                <h3>Building Authentic Connections</h3>
                <p>Focus on creating genuine relationships rather than just collecting contacts.</p>
                
                <h3>Following Up Effectively</h3>
                <p>Develop a system for following up with new connections to maintain relationships.</p>
                
                <h3>Providing Value</h3>
                <p>Offer help and share valuable information with your network to strengthen relationships.</p>
                
                <h3>Attending Events</h3>
                <p>Participate in industry events, conferences, and meetups to expand your network.</p>
                
                <p>Effective networking can open doors to new opportunities and accelerate your career growth.</p>',
                'feature' => 0,
                'status' => 1,
                'meta_title' => 'The Art of Effective Networking in the Digital Age',
                'meta_keywords' => 'networking, professional relationships, LinkedIn, career growth',
                'meta_description' => 'Master the art of effective networking in the digital age to accelerate your career growth.',
                'created_at' => Carbon::now()->subDays(28),
            ],
            [
                'name' => 'Mastering Time Management for Career Success',
                'feature_image' => 'blog-thumb3.png',
                'description' => '<p>Effective time management is crucial for career success and personal well-being. Learn proven techniques to maximize your productivity.</p>
                
                <h3>Setting Priorities</h3>
                <p>Use frameworks like the Eisenhower Matrix to prioritize tasks based on urgency and importance.</p>
                
                <h3>Time Blocking</h3>
                <p>Allocate specific time blocks for different activities to improve focus and productivity.</p>
                
                <h3>Eliminating Distractions</h3>
                <p>Identify and minimize distractions that hinder your productivity.</p>
                
                <h3>Delegation Skills</h3>
                <p>Learn to delegate tasks effectively to free up time for high-priority activities.</p>
                
                <h3>Using Technology</h3>
                <p>Leverage productivity tools and apps to streamline your workflow.</p>
                
                <p>Mastering time management can significantly improve your career performance and work-life balance.</p>',
                'feature' => 0,
                'status' => 1,
                'meta_title' => 'Mastering Time Management for Career Success',
                'meta_keywords' => 'time management, productivity, career success, work-life balance',
                'meta_description' => 'Learn effective time management techniques to enhance your career success and productivity.',
                'created_at' => Carbon::now()->subDays(30),
            ],
        ];

        foreach ($blogPosts as $post) {
            Blog::create($post);
        }

        $this->command->info('Blog posts seeded successfully!');
    }
}
