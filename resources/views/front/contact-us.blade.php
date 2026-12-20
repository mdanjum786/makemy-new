@extends('front.layouts.layout2')

@section('content')

<style>
    /* Contact Us Page Styling */
    .contact-hero {
        background: linear-gradient(135deg, #ff6b35 0%, #37856f 100%);
        padding: 100px 0 80px;
        color: #fff;
        position: relative;
        overflow: hidden;
    }
    
    .contact-hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg width="100" height="100" xmlns="http://www.w3.org/2000/svg"><circle cx="50" cy="50" r="2" fill="rgba(255,255,255,0.1)"/></svg>');
        opacity: 0.3;
    }
    
    .contact-hero-content {
        position: relative;
        z-index: 1;
    }
    
    .contact-hero h1 {
        font-size: 3.5rem;
        font-weight: 800;
        margin-bottom: 20px;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
    }
    
    .contact-hero p {
        font-size: 1.2rem;
        opacity: 0.95;
    }
    
    .breadcrumb-custom {
        background: transparent;
        padding: 0;
        margin: 0;
    }
    
    .breadcrumb-custom a {
        color: rgba(255,255,255,0.9);
        text-decoration: none;
    }
    
    .breadcrumb-custom a:hover {
        color: #fff;
    }
    
    .contact-section {
        padding: 80px 0;
        background: #f8f9fa;
    }
    
    .contact-form-card {
        background: #fff;
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        height: 100%;
    }
    
    .contact-form-card h3 {
        font-size: 2rem;
        font-weight: 700;
        color: #333;
        margin-bottom: 30px;
        padding-bottom: 15px;
        border-bottom: 3px solid #ff6b35;
    }
    
    .form-group-custom {
        margin-bottom: 25px;
    }
    
    .form-group-custom label {
        font-weight: 600;
        color: #333;
        margin-bottom: 8px;
        display: block;
    }
    
    .form-control-custom {
        width: 100%;
        padding: 15px 20px;
        border: 2px solid #e0e0e0;
        border-radius: 10px;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: #f8f9fa;
    }
    
    .form-control-custom:focus {
        outline: none;
        border-color: #ff6b35;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(255,107,53,0.1);
    }
    
    .form-control-custom textarea {
        min-height: 150px;
        resize: vertical;
    }
    
    .btn-submit-custom {
        background: linear-gradient(135deg, #ff6b35 0%, #37856f 100%);
        color: #fff;
        padding: 15px 40px;
        border: none;
        border-radius: 10px;
        font-size: 1.1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 5px 20px rgba(255,107,53,0.3);
    }
    
    .btn-submit-custom:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(255,107,53,0.4);
    }
    
    .contact-info-card {
        background: #fff;
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        height: 100%;
    }
    
    .contact-info-card h3 {
        font-size: 2rem;
        font-weight: 700;
        color: #333;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 3px solid #37856f;
    }
    
    .contact-info-card > p {
        color: #666;
        margin-bottom: 30px;
        font-size: 1.1rem;
    }
    
    .contact-info-item {
        display: flex;
        align-items: flex-start;
        margin-bottom: 30px;
        padding: 20px;
        background: #f8f9fa;
        border-radius: 15px;
        transition: all 0.3s ease;
    }
    
    .contact-info-item:hover {
        background: #fff;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        transform: translateX(5px);
    }
    
    .contact-info-icon {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #ff6b35 0%, #37856f 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 1.5rem;
        margin-right: 20px;
        flex-shrink: 0;
        box-shadow: 0 5px 15px rgba(255,107,53,0.3);
    }
    
    .contact-info-content h5 {
        font-size: 1.1rem;
        font-weight: 700;
        color: #333;
        margin-bottom: 5px;
    }
    
    .contact-info-content p {
        color: #666;
        margin: 0;
        font-size: 1rem;
        line-height: 1.6;
    }
    
    .contact-info-content a {
        color: #ff6b35;
        text-decoration: none;
        transition: color 0.3s ease;
    }
    
    .contact-info-content a:hover {
        color: #37856f;
    }
    
    .alert-custom {
        border-radius: 10px;
        padding: 15px 20px;
        margin-bottom: 20px;
        border: none;
    }
    
    .alert-success-custom {
        background: #d4edda;
        color: #155724;
        border-left: 4px solid #28a745;
    }
    
    .alert-error-custom {
        background: #f8d7da;
        color: #721c24;
        border-left: 4px solid #dc3545;
    }
    
    @media (max-width: 768px) {
        .contact-hero h1 {
            font-size: 2.5rem;
        }
        
        .contact-form-card,
        .contact-info-card {
            padding: 30px 20px;
        }
    }
</style>

<!-- Hero Section -->
@php
    $heroBg = (isset($pageSetting) && $pageSetting->banner_image && file_exists(public_path('assets/images/page-banners/'.$pageSetting->banner_image)))
        ? "background-image:url('".asset('assets/images/page-banners/'.$pageSetting->banner_image)."');background-size:cover;background-position:center;"
        : '';
@endphp
<section class="contact-hero" @if($heroBg) style="background:none;" @endif>
    @if($heroBg)
    <div style="position:absolute;inset:0;{{ $heroBg }}"></div>
    <div style="position:absolute;inset:0;background:linear-gradient(135deg,rgba(255,107,53,.78) 0%,rgba(55,133,111,.82) 100%);"></div>
    @endif
    <div class="container">
        <div class="contact-hero-content text-center">
            <h1>{{ $pageSetting->banner_title ?? 'Contact Us' }}</h1>
            <p class="mb-4">We'd love to hear from you. Get in touch with us today!</p>
            <nav aria-label="breadcrumb" class="d-flex justify-content-center">
                <ol class="breadcrumb breadcrumb-custom">
                    <li class="breadcrumb-item"><a href="{{url('/')}}">Home</a></li>
                    <li class="breadcrumb-item active text-white" aria-current="page">Contact Us</li>
                </ol>
            </nav>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section class="contact-section">
    <div class="container">
        <div class="row">
            <!-- Contact Form -->
            <div class="col-lg-7 col-md-12 mb-4 mb-lg-0">
                <div class="contact-form-card">
                    <h3>Send Us a Message</h3>
                    
                    <div id="success-message" class="alert-custom alert-success-custom d-none">
                        <strong>Success!</strong> Your message has been sent successfully. We'll get back to you soon!
                    </div>
                    
                    <div id="error-message" class="alert-custom alert-error-custom d-none">
                        <strong>Error!</strong> Something went wrong. Please try again later.
                    </div>
                    
                    <form id="contactform" name="contactform" method="post">
                        @csrf
                        <input type="hidden" name="enquiry_type" value="general">
                        <input type="hidden" name="priority" value="medium">
                        <input type="hidden" name="subject" value="Contact Us Form Submission">
                        
                        <div class="form-group-custom">
                            <label for="name">Full Name <span class="text-danger">*</span></label>
                            <input type="text" id="name" name="name" class="form-control-custom" placeholder="Enter your full name" required>
                        </div>
                        
                        <div class="form-group-custom">
                            <label for="email">Email Address <span class="text-danger">*</span></label>
                            <input type="email" id="email" name="email" class="form-control-custom" placeholder="Enter your email address" required>
                        </div>
                        
                        <div class="form-group-custom">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone" class="form-control-custom" placeholder="Enter your phone number">
                        </div>
                        
                        <div class="form-group-custom">
                            <label for="message">Message <span class="text-danger">*</span></label>
                            <textarea id="message" name="message" class="form-control-custom" rows="6" placeholder="Enter your message" required minlength="10"></textarea>
                        </div>
                        
                        <button type="submit" id="submit-contact" class="btn-submit-custom">
                            <i class="fa fa-paper-plane me-2"></i>Send Message
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Contact Information -->
            <div class="col-lg-5 col-md-12">
                <div class="contact-info-card">
                    <h3>Contact Details</h3>
                    <p>Please find below contact details and contact us today!</p>
                    
                    @if(isset($addresses) && $addresses->count())
                        @foreach($addresses as $addr)
                        <div class="contact-info-item">
                            <div class="contact-info-icon">
                                <i class="fa fa-map-marker"></i>
                            </div>
                            <div class="contact-info-content">
                                <h5>Address</h5>
                                <p>{{ $addr->address }}</p>
                                @if($addr->phone)
                                    <p>Phone: <a href="tel:{{ $addr->phone }}">{{ $addr->phone }}</a></p>
                                @endif
                                @if($addr->whatsapp_no)
                                    <p>WhatsApp: <a href="https://wa.me/{{ preg_replace('/[^0-9]/','', $addr->whatsapp_no) }}" target="_blank">{{ $addr->whatsapp_no }}</a></p>
                                @endif
                                @if($addr->email)
                                    <p>Email: <a href="mailto:{{ $addr->email }}">{{ $addr->email }}</a></p>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    @else
                        <div class="contact-info-item">
                            <div class="contact-info-icon">
                                <i class="fa fa-map-marker"></i>
                            </div>
                            <div class="contact-info-content">
                                <h5>Address</h5>
                                <p>{{ $config_data->address ?? '503 Old Buffalo Street Northwest #205, New York-3087' }}</p>
                            </div>
                        </div>

                        <div class="contact-info-item">
                            <div class="contact-info-icon">
                                <i class="fa fa-phone"></i>
                            </div>
                            <div class="contact-info-content">
                                <h5>Phone</h5>
                                <p><a href="tel:{{ $config_data->phone_no ?? '' }}">{{ $config_data->phone_no ?? '+821 (2365) 456 90' }}</a></p>
                            </div>
                        </div>

                        <div class="contact-info-item">
                            <div class="contact-info-icon">
                                <i class="fa fa-envelope"></i>
                            </div>
                            <div class="contact-info-content">
                                <h5>Email</h5>
                                <p><a href="mailto:{{ $config_data->email ?? '' }}">{{ $config_data->email ?? 'support@makemycarrier.com' }}</a></p>
                            </div>
                        </div>
                    @endif

                    <div class="contact-info-item">
                        <div class="contact-info-icon">
                            <i class="fa fa-clock-o"></i>
                        </div>
                        <div class="contact-info-content">
                            <h5>Business Hours</h5>
                            <p>Monday - Friday: 9:00 AM - 6:00 PM<br>Saturday: 10:00 AM - 4:00 PM<br>Sunday: Closed</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section>
    <div class="container-fluid">
        <iframe src="https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d3504.6501858439115!2d77.39100127549781!3d28.55023247570987!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2zMjjCsDMzJzAwLjgiTiA3N8KwMjMnMzYuOSJF!5e0!3m2!1sen!2sin!4v1767729224617!5m2!1sen!2sin" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>

    </div>
</section>

@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Contact Form Submission
        $('#contactform').on('submit', function(e) {
            e.preventDefault();
            
            var form = $(this);
            var submitBtn = $('#submit-contact');
            var originalText = submitBtn.html();
            var successMsg = $('#success-message');
            var errorMsg = $('#error-message');
            
            // Hide previous messages
            successMsg.addClass('d-none');
            errorMsg.addClass('d-none');
            
            // Validate form
            var name = $('#name').val().trim();
            var email = $('#email').val().trim();
            var message = $('#message').val().trim();
            
            if (!name || !email || !message) {
                errorMsg.removeClass('d-none').html('<strong>Error!</strong> Please fill in all required fields.');
                $('html, body').animate({
                    scrollTop: errorMsg.offset().top - 100
                }, 500);
                return;
            }
            
            if (message.length < 10) {
                errorMsg.removeClass('d-none').html('<strong>Error!</strong> Message must be at least 10 characters long.');
                $('html, body').animate({
                    scrollTop: errorMsg.offset().top - 100
                }, 500);
                return;
            }
            
            // Disable submit button
            submitBtn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-2"></i>Sending...');
            
            // Get form data
            var formData = form.serialize();
            
            // Submit via AJAX
            $.ajax({
                url: '{{ route("front.submit-enquiry") }}',
                type: 'POST',
                data: formData,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    console.log('Response:', response);
                    if (response.status === true || response.status === 'true') {
                        successMsg.removeClass('d-none');
                        if (response.msg) {
                            successMsg.html('<strong>Success!</strong> ' + response.msg);
                        }
                        form[0].reset();
                        // Scroll to success message
                        $('html, body').animate({
                            scrollTop: successMsg.offset().top - 100
                        }, 500);
                    } else {
                        var errorText = response.msg || response.message || 'Something went wrong. Please try again.';
                        errorMsg.removeClass('d-none').html('<strong>Error!</strong> ' + errorText);
                        $('html, body').animate({
                            scrollTop: errorMsg.offset().top - 100
                        }, 500);
                    }
                },
                error: function(xhr) {
                    console.log('Error:', xhr);
                    var errorText = 'Something went wrong. Please try again later.';
                    
                    if (xhr.responseJSON) {
                        if (xhr.responseJSON.msg) {
                            errorText = xhr.responseJSON.msg;
                        } else if (xhr.responseJSON.message) {
                            errorText = xhr.responseJSON.message;
                        } else if (xhr.responseJSON.errors) {
                            var errors = [];
                            $.each(xhr.responseJSON.errors, function(key, value) {
                                if (Array.isArray(value)) {
                                    errors.push(value[0]);
                                } else {
                                    errors.push(value);
                                }
                            });
                            errorText = errors.join('<br>');
                        }
                    } else if (xhr.status === 0) {
                        errorText = 'Network error. Please check your internet connection.';
                    } else if (xhr.status === 500) {
                        errorText = 'Server error. Please try again later.';
                    }
                    
                    errorMsg.removeClass('d-none').html('<strong>Error!</strong> ' + errorText);
                    $('html, body').animate({
                        scrollTop: errorMsg.offset().top - 100
                    }, 500);
                },
                complete: function() {
                    submitBtn.prop('disabled', false).html(originalText);
                }
            });
        });
        
        // Form validation
        $('#contactform input, #contactform textarea').on('blur', function() {
            var field = $(this);
            if (field.val().trim() === '' && field.prop('required')) {
                field.css('border-color', '#dc3545');
            } else {
                field.css('border-color', '#e0e0e0');
            }
        });
        
        $('#contactform input, #contactform textarea').on('focus', function() {
            $(this).css('border-color', '#ff6b35');
        });
    });
</script>
@endpush
