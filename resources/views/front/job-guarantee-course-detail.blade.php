@extends('front.layouts.layout2')

@section('content')

<!-- Include SweetAlert2 CSS & JS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
<style>
    .course-detail-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 60px 0;
        margin-bottom: 40px;
    }

    .feature-badge {
        display: inline-block;
        padding: 8px 16px;
        border-radius: 5px;
        font-size: 14px;
        margin-right: 10px;
        margin-bottom: 10px;
        font-weight: 600;
    }

    .badge-success {
        background-color: #28a745;
        color: white;
    }

    .badge-info {
        background-color: #17a2b8;
        color: white;
    }

    .badge-primary {
        background-color: #007bff;
        color: white;
    }

    .course-info-card {
        background: #f8f9fa;
        padding: 30px;
        border-radius: 10px;
        margin-bottom: 30px;
    }

    .feature-list {
        list-style: none;
        padding: 0;
    }

    .feature-list li {
        padding: 12px 0;
        border-bottom: 1px solid #e0e0e0;
        display: flex;
        align-items: center;
    }

    .feature-list li:last-child {
        border-bottom: none;
    }

    .feature-list i {
        margin-right: 12px;
        font-size: 18px;
        color: #28a745;
    }

    .price-box {
        background: white;
        border: 2px solid #ff6b35;
        padding: 30px;
        border-radius: 10px;
        text-align: center;
        margin-bottom: 30px;
    }

    .price-label {
        font-size: 14px;
        color: #666;
        margin-bottom: 10px;
    }

    .price-value {
        font-size: 36px;
        font-weight: bold;
        color: #ff6b35;
        margin-bottom: 20px;
    }

    .register-btn {
        background: linear-gradient(135deg, #ff6b35 0%, #f7931e 100%);
        color: white;
        padding: 15px 30px;
        border: none;
        border-radius: 5px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        width: 100%;
        transition: transform 0.3s ease;
    }

    .register-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(255, 107, 53, 0.4);
    }

    .salary-range-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 30px;
        border-radius: 10px;
        text-align: center;
        margin-bottom: 30px;
    }

    .salary-range-card h5 {
        margin-bottom: 15px;
    }

    .salary-value {
        font-size: 24px;
        font-weight: bold;
    }

    .duration-card {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        color: white;
        padding: 30px;
        border-radius: 10px;
        text-align: center;
    }

    .duration-card h5 {
        margin-bottom: 15px;
    }

    .duration-value {
        font-size: 24px;
        font-weight: bold;
    }
</style>

<div class="course-detail-header">
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <h1 class="mb-3">{{ $course->name }}</h1>
                @if($course->target_audience)
                    <p class="lead">Target Audience: <strong>{{ $course->target_audience }}</strong></p>
                @endif
                <div>
                    @if($course->placement_guarantee)
                        <span class="feature-badge badge-success">
                            <i class="fas fa-check-circle"></i> 100% Placement Guarantee
                        </span>
                    @endif
                    @if($course->is_refundable)
                        <span class="feature-badge badge-info">
                            <i class="fas fa-redo"></i> 100% Refundable
                        </span>
                    @endif
                    <span class="feature-badge badge-primary">
                        <i class="fas fa-star"></i> Job Guarantee Course
                    </span>
                </div>
            </div>
            <div class="col-md-4 text-center">
                @if($course->feature_image && file_exists(public_path('assets/images/job-guarantee-courses/' . $course->feature_image)))
                    <img src="{{ asset('assets/images/job-guarantee-courses/' . $course->feature_image) }}" 
                        alt="{{ $course->name }}" class="img-fluid rounded" style="max-width: 300px; height: auto;">
                @else
                    <div class="alert alert-light">
                        <i class="fas fa-image fa-3x"></i>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<section class="container mb-5">
    <div class="row">
        <div class="col-md-8">
            <!-- Course Description -->
            @if($course->description)
                <div class="course-info-card">
                    <h3 class="mb-3">Course Overview</h3>
                    <p>{!! $course->description !!}</p>
                </div>
            @endif

            <!-- Key Features -->
            @if($course->features && count($course->features) > 0)
                <div class="course-info-card">
                    <h3 class="mb-3">What You'll Learn</h3>
                    <ul class="feature-list">
                        @foreach($course->features as $feature)
                            <li>
                                <i class="fas fa-check-circle"></i>
                                {{ $feature }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Refund Condition -->
            @if($course->refund_condition)
                <div class="course-info-card" style="background-color: #e7f3ff; border-left: 4px solid #2196F3;">
                    <h3 class="mb-3">
                        <i class="fas fa-shield-alt"></i> Refund Policy
                    </h3>
                    <p>{!!$course->refund_condition !!}</p>
                </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="col-md-4">
            <!-- Salary Range -->
            @if($course->salary_range_min || $course->salary_range_max)
                <div class="salary-range-card">
                    <h5>Expected Salary Range</h5>
                    <div class="salary-value">
                        ₹{{ number_format($course->salary_range_min, 0) }} - ₹{{ number_format($course->salary_range_max, 0) }}
                    </div>
                    <small>Per Annum (LPA)</small>
                </div>
            @endif

            <!-- Duration -->
            @if($course->duration_days)
                <div class="duration-card">
                    <h5>Course Duration</h5>
                    <div class="duration-value">{{ $course->duration_days }} Days</div>
                </div>
            @endif

            <!-- Online Fees -->
            <div class="price-box">
                <div class="price-label">Online Training Fees</div>
                @if($course->online_fees)
                    <div class="price-value">₹{{ number_format($course->online_fees, 0) }}</div>
                @else
                    <div class="price-value">Free</div>
                @endif
                @if($course->is_refundable)
                    <p class="small text-success">
                        <i class="fas fa-check"></i> 100% Refundable if placement not guaranteed
                    </p>
                @endif
                <button class="register-btn" data-bs-toggle="modal" data-bs-target="#registrationModal">
                    <i class="fas fa-user-plus"></i> Register Now
                </button>
            </div>

            <!-- Offline Fees if applicable -->
            @if($course->offline_fees)
                <div class="price-box" style="border-color: #28a745;">
                    <div class="price-label">Offline Training Fees</div>
                    <div class="price-value" style="color: #28a745;">₹{{ number_format($course->offline_fees, 0) }}</div>
                </div>
            @endif

            <!-- Quick Info -->
            <div class="course-info-card">
                <h5 class="mb-3">Quick Info</h5>
                <ul class="list-unstyled">
                    @if($course->placement_guarantee)
                        <li class="mb-2">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <strong>Placement Guarantee:</strong> Yes
                        </li>
                    @endif
                    @if($course->is_refundable)
                        <li class="mb-2">
                            <i class="fas fa-redo text-info me-2"></i>
                            <strong>Refundable:</strong> Yes
                        </li>
                    @endif
                    @if($course->duration_days)
                        <li class="mb-2">
                            <i class="fas fa-calendar text-primary me-2"></i>
                            <strong>Duration:</strong> {{ $course->duration_days }} Days
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </div>
</section>

</section>

<!-- CAROUSEL SECTION 1: Student Placements -->
@if($course->student_placements && count($course->student_placements) > 0)
<section class="py-5" style="background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="mb-3"><i class="fas fa-users"></i> Our Students Got Placed At</h2>
            <p class="text-muted">Meet our successful graduates working at top companies</p>
        </div>
        
        <div class="row">
            @foreach($course->student_placements as $index => $placement)
                @php
                    $parts = array_map('trim', explode('|', $placement));
                    $name = $parts[0] ?? 'Student';
                    $company = $parts[1] ?? 'Company';
                    $position = $parts[2] ?? 'Position';
                    $salary = $parts[3] ?? 'Salary';
                    $initials = strtoupper(substr($name, 0, 2));
                @endphp
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card h-100 shadow-sm" style="transition: all 0.3s ease;">
                        <div class="card-body text-center">
                            <div style="width: 80px; height: 80px; border-radius: 50%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; color: white; font-size: 32px; font-weight: bold;">
                                {{ $initials }}
                            </div>
                            <h5 class="card-title">{{ $name }}</h5>
                            <p class="text-primary mb-2" style="font-weight: 600; font-size: 14px;">{{ $company }}</p>
                            <p class="text-muted mb-2" style="font-size: 13px;">{{ $position }}</p>
                            <p style="font-size: 18px; font-weight: 700; color: #28a745;">{{ $salary }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- CAROUSEL SECTION 2: Companies -->
@if($course->company_logos && count($course->company_logos) > 0)
<section class="py-5" style="background-color: #f8f9fa;">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="mb-3"><i class="fas fa-building"></i> Our Students Got Place At</h2>
            <p class="text-muted">Leading companies trust our training and placements</p>
        </div>
        
        <div class="row">
            @foreach($course->company_logos as $company)
                <div class="col-lg-2 col-md-4 col-sm-6 mb-4">
                    <div class="card h-100 shadow-sm text-center" style="min-height: 150px; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.3s ease;">
                        <div class="card-body">
                            <h6 class="card-title mb-0" style="font-weight: 700; font-size: 16px;">{{ trim($company) }}</h6>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- CAROUSEL SECTION 3: Placement Highlights -->
@if($course->placement_highlights && count($course->placement_highlights) > 0)
<section class="py-5" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="mb-3 text-white"><i class="fas fa-star"></i> Why Choose Our Course?</h2>
            <p class="text-light">Proven success metrics and guarantees</p>
        </div>
        
        <div class="row">
            @foreach($course->placement_highlights as $highlight)
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card h-100 shadow-sm" style="border-left: 4px solid #667eea;">
                        <div class="card-body text-center">
                            <div style="font-size: 32px; margin-bottom: 15px; color: #667eea;">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <p class="card-text" style="font-size: 14px; line-height: 1.6;">{{ trim($highlight) }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Registration Modal -->
<div class="modal fade" id="registrationModal" tabindex="-1" role="dialog" aria-labelledby="registrationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="registrationModalLabel">Register for {{ $course->name }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="courseRegistrationForm">
                    @csrf
                    <input type="hidden" name="course_id" value="{{ $course->id }}">
                    <input type="hidden" name="course_name" value="{{ $course->name }}">
                    
                    <div class="mb-3">
                        <label for="reg_name" class="form-label">Full Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="reg_name" name="name" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="reg_email" class="form-label">Email Address <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="reg_email" name="email" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="reg_phone" class="form-label">Phone Number <span class="text-danger">*</span></label>
                        <input type="tel" class="form-control" id="reg_phone" name="phone" required>
                    </div>

                    <div class="mb-3">
                        <label for="reg_mode" class="form-label">Training Mode <span class="text-danger">*</span></label>
                        <select class="form-control" id="reg_mode" name="training_mode" required>
                            <option value="">Select Mode</option>
                            <option value="online">Online</option>
                            <option value="offline">Offline</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="reg_message" class="form-label">Message</label>
                        <textarea class="form-control" id="reg_message" name="message" rows="3" placeholder="Any questions or special requests?"></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-check"></i> Complete Registration
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Related Courses -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row mb-4">
            <div class="col-md-12">
                <h3 class="text-center mb-4">Other Job Guarantee Courses</h3>
            </div>
        </div>
        @if($relatedCourses->count() > 0)
            <div class="row">
                @foreach($relatedCourses as $relCourse)
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="card h-100 shadow-sm">
                            @if($relCourse->feature_image && file_exists(public_path('assets/images/job-guarantee-courses/' . $relCourse->feature_image)))
                                <img src="{{ asset('assets/images/job-guarantee-courses/' . $relCourse->feature_image) }}" 
                                    class="card-img-top" alt="{{ $relCourse->name }}" style="height: 200px; object-fit: cover;">
                            @else
                                <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                    <i class="fas fa-graduation-cap fa-3x text-muted"></i>
                                </div>
                            @endif
                            <div class="card-body">
                                <h5 class="card-title">{{ $relCourse->name }}</h5>
                                @if($relCourse->duration_days)
                                    <p class="card-text small">
                                        <i class="fas fa-calendar"></i> {{ $relCourse->duration_days }} Days
                                    </p>
                                @endif
                                <div class="d-flex gap-2 flex-wrap mb-3">
                                    @if($relCourse->placement_guarantee)
                                        <span class="badge bg-success">Placement</span>
                                    @endif
                                    @if($relCourse->is_refundable)
                                        <span class="badge bg-info">Refundable</span>
                                    @endif
                                </div>
                                <a href="{{ route('front.job-guarantee-course.detail', $relCourse->slug) }}" class="btn btn-sm btn-primary w-100">
                                    View Course
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

@endsection

@push('custom-scripts')
<script>
    $(document).ready(function() {
        $('#courseRegistrationForm').on('submit', function(e) {
            e.preventDefault();
            
            let form = $(this);
            let submitBtn = form.find('button[type="submit"]');
            let originalText = submitBtn.html();
            
            submitBtn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Submitting...');
            
            $.ajax({
                url: '{{ route("front.job-guarantee-course.register") }}',
                type: 'POST',
                data: form.serialize(),
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    if (response.status) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: response.msg || 'Registration successful! We will contact you soon.',
                            confirmButtonColor: '#ff6b35'
                        });
                        $('#registrationModal').modal('hide');
                        form[0].reset();
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: response.msg || 'Registration failed. Please try again.',
                            confirmButtonColor: '#ff6b35'
                        });
                    }
                },
                error: function(xhr) {
                    let errorMsg = 'Please check the form and try again.';
                    if (xhr.responseJSON?.errors) {
                        errorMsg = Object.values(xhr.responseJSON.errors).flat().join('<br>');
                    }
                    
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        html: errorMsg,
                        confirmButtonColor: '#ff6b35'
                    });
                },
                complete: function() {
                    submitBtn.prop('disabled', false).html(originalText);
                }
            });
        });
    });
</script>
@endpush
