@extends('front.layouts.layout2')
@section('title', 'Contact us | MakeMyCareers')

@section('content')
@include('front.partials.page-top', ['title' => $pageSetting->banner_title ?? 'Contact us', 'text' => $pageSetting->banner_subtitle ?? 'Ask about courses, fees or batch dates. We will get back to you soon.', 'current' => 'Contact us', 'photo' => 'desktop'])

<section class="section"><div class="container"><div class="row g-5">
    <div class="col-lg-6"><h2>Our branches</h2>
        @include('front.partials.branches')
        <h3 class="mt-5">Business hours</h3>
        <p>Monday to Friday, 9 am to 6 pm<br>Saturday, 10 am to 4 pm<br>Sunday, closed</p>
    </div>
    <div class="col-lg-6"><div class="form-card border"><h2 class="h3">Send us a message</h2>
        @include('front.partials.enquiry-form', ['id' => 'contact', 'button' => 'Send message', 'subject' => 'Contact Us Form Submission'])
    </div></div>
</div></div></section>
<iframe class="map" title="Map of the Noida head office" src="https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d3504.6501858439115!2d77.39100127549781!3d28.55023247570987!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2zMjjCsDMzJzAwLjgiTiA3N8KwMjMnMzYuOSJF!5e0!3m2!1sen!2sin!4v1767729224617!5m2!1sen!2sin" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
@endsection
