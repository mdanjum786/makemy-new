<section class="section bg-soft"><div class="container">
    @include('front.partials.head', ['title' => 'Why students choose us'])
    <div class="row g-4">
        @foreach([
            ['users', 'Mentorship', 'Placed candidates guide you, share their experience and help you build confidence and soft skills.'],
            ['gift', 'Referrals', 'Refer a fresher and get a ₹5,000 bonus once they are placed and their salary has started.'],
            ['file-text', 'Resume preparation', 'We review, write and edit your resume until it is clear, concise and free of errors.'],
            ['circle-help', 'Instant help', 'Get help and feedback on your questions while you train.'],
            ['building-2', 'Company network', 'Around 500+ IT and non-IT companies are associated with us.'],
            ['messages-square', 'Technical discussions', 'Daily mock interviews and technical practice with HR and placed students.'],
        ] as [$icon, $title, $text])
        <div class="col-md-6 col-lg-4"><div class="why h-100"><x-icon :name="$icon" size="34" /><h3>{{ $title }}</h3><p class="mb-0">{{ $text }}</p></div></div>
        @endforeach
    </div>
</div></section>
