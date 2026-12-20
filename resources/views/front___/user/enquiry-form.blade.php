@extends('front.layouts.front-userdashboard-layout')
@section('content')

<style type="text/css">
    .success{
        color:green;
        font-size: 13px;
    }
    .error{
        color:red;
        font-size: 13px;
    }
    .enquiry-type-card {
        border: 2px solid #e9ecef;
        border-radius: 10px;
        padding: 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
        background: white;
    }
    .enquiry-type-card:hover {
        border-color: #1ec28e;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    .enquiry-type-card.selected {
        border-color: #1ec28e;
        background: #f0f8f5;
    }
    .enquiry-icon {
        font-size: 48px;
        color: #1ec28e;
        margin-bottom: 15px;
    }
    .enquiry-type-card.selected .enquiry-icon {
        color: #1ec28e;
    }
    .priority-badge {
        position: absolute;
        top: 10px;
        right: 10px;
        font-size: 10px;
        padding: 2px 8px;
        border-radius: 12px;
    }
    .priority-high { background: #dc3545; color: white; }
    .priority-medium { background: #ffc107; color: black; }
    .priority-low { background: #28a745; color: white; }
</style>

<div class="dashborad-box mb-0 stat">
    <h4 class="heading pt-0">Submit Enquiry</h4>
    <div class="section-inforamation">
        
        <!-- Enquiry Type Selection -->
        <div class="mb-4">
            <h6 class="mb-3">Select Enquiry Type</h6>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <div class="enquiry-type-card" data-type="course">
                        <div class="enquiry-icon">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <h6>Course Enquiry</h6>
                        <p class="text-muted small">Questions about courses, curriculum, or enrollment</p>
                        <span class="priority-badge priority-medium">Medium</span>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="enquiry-type-card" data-type="technical">
                        <div class="enquiry-icon">
                            <i class="fas fa-cogs"></i>
                        </div>
                        <h6>Technical Support</h6>
                        <p class="text-muted small">Platform issues, login problems, or technical help</p>
                        <span class="priority-badge priority-high">High</span>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="enquiry-type-card" data-type="general">
                        <div class="enquiry-icon">
                            <i class="fas fa-question-circle"></i>
                        </div>
                        <h6>General Inquiry</h6>
                        <p class="text-muted small">General questions, feedback, or suggestions</p>
                        <span class="priority-badge priority-low">Low</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Enquiry Form -->
        <form class="enquiry-form" id="enquiry-form">
            @csrf
            <input type="hidden" name="enquiry_type" id="enquiry_type" value="">
            
            <div class="row">
                <div class="col-sm-6 input-parent">
                    <div class="form-group">
                        <label>Full Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" placeholder="Enter your full name" name="name" value="{{ Auth::user()->name ?? '' }}" required>
                    </div>
                    <div class="input-error"></div>
                </div>
                
                <div class="col-sm-6 input-parent">
                    <div class="form-group">
                        <label>Email Address <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" placeholder="Enter your email" name="email" value="{{ Auth::user()->email ?? '' }}" required>
                    </div>
                    <div class="input-error"></div>
                </div>
                
                <div class="col-sm-6 input-parent">
                    <div class="form-group">
                        <label>Phone Number</label>
                        <input type="tel" class="form-control" placeholder="Enter your phone number" name="phone" value="{{ Auth::user()->contact_no ?? '' }}">
                    </div>
                    <div class="input-error"></div>
                </div>
                
                <div class="col-sm-6 input-parent">
                    <div class="form-group">
                        <label>Subject <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" placeholder="Brief subject of your enquiry" name="subject" required>
                    </div>
                    <div class="input-error"></div>
                </div>
                
                <div class="col-12 input-parent">
                    <div class="form-group">
                        <label>Message <span class="text-danger">*</span></label>
                        <textarea class="form-control" rows="6" placeholder="Please describe your enquiry in detail..." name="message" required></textarea>
                    </div>
                    <div class="input-error"></div>
                </div>
                
                <!-- Course-specific fields (hidden by default) -->
                <div class="col-12" id="course-fields" style="display: none;">
                    <div class="alert alert-info">
                        <h6><i class="fas fa-info-circle me-2"></i>Course Enquiry Details</h6>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label>Course of Interest</label>
                                    <select class="form-control" name="course_interest">
                                        <option value="">Select a course</option>
                                        <option value="web-development">Web Development</option>
                                        <option value="mobile-development">Mobile Development</option>
                                        <option value="data-science">Data Science</option>
                                        <option value="digital-marketing">Digital Marketing</option>
                                        <option value="graphic-design">Graphic Design</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label>Preferred Contact Time</label>
                                    <select class="form-control" name="contact_time">
                                        <option value="">Select preferred time</option>
                                        <option value="morning">Morning (9 AM - 12 PM)</option>
                                        <option value="afternoon">Afternoon (12 PM - 5 PM)</option>
                                        <option value="evening">Evening (5 PM - 8 PM)</option>
                                        <option value="anytime">Anytime</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Technical support fields (hidden by default) -->
                <div class="col-12" id="technical-fields" style="display: none;">
                    <div class="alert alert-warning">
                        <h6><i class="fas fa-exclamation-triangle me-2"></i>Technical Support Details</h6>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label>Issue Type</label>
                                    <select class="form-control" name="issue_type">
                                        <option value="">Select issue type</option>
                                        <option value="login">Login Issues</option>
                                        <option value="video">Video Playback</option>
                                        <option value="download">Download Problems</option>
                                        <option value="payment">Payment Issues</option>
                                        <option value="mobile">Mobile App Issues</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label>Device/Browser</label>
                                    <input type="text" class="form-control" placeholder="e.g., Chrome on Windows 10" name="device_info">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-12">
                    <div class="form-group">
                        <label>Priority Level</label>
                        <select class="form-control" name="priority">
                            <option value="low">Low - General questions</option>
                            <option value="medium" selected>Medium - Course related</option>
                            <option value="high">High - Urgent technical issues</option>
                        </select>
                    </div>
                </div>
                
                <div class="col-12">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="follow_up" id="follow_up" checked>
                        <label class="form-check-label" for="follow_up">
                            I would like to receive follow-up communications about this enquiry
                        </label>
                    </div>
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary btn-lg mt-3">
                <i class="fas fa-paper-plane me-2"></i>Submit Enquiry
            </button>
            
            <div class="mt-3">
                <div class="res-msg"></div>
            </div>
        </form>
        
        <!-- Enquiry Guidelines -->
        <div class="mt-4">
            <div class="alert alert-light">
                <h6><i class="fas fa-info-circle me-2"></i>Enquiry Guidelines:</h6>
                <ul class="mb-0">
                    <li>Be specific and detailed in your message</li>
                    <li>Include relevant course or technical details</li>
                    <li>We typically respond within 24-48 hours</li>
                    <li>For urgent technical issues, select "High" priority</li>
                    <li>Check your email for our response</li>
                </ul>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script type="text/javascript">
$(function(){
    // Enquiry type selection
    $('.enquiry-type-card').on('click', function() {
        $('.enquiry-type-card').removeClass('selected');
        $(this).addClass('selected');
        
        const type = $(this).data('type');
        $('#enquiry_type').val(type);
        
        // Show/hide relevant fields
        $('#course-fields, #technical-fields').hide();
        
        if (type === 'course') {
            $('#course-fields').show();
            $('select[name="priority"]').val('medium');
        } else if (type === 'technical') {
            $('#technical-fields').show();
            $('select[name="priority"]').val('high');
        } else {
            $('select[name="priority"]').val('low');
        }
    });
    
    // Form validation and submission
    $('.enquiry-form').validate({
        rules: {
            name: {
                required: true,
                minlength: 2
            },
            email: {
                required: true,
                email: true
            },
            subject: {
                required: true,
                minlength: 5
            },
            message: {
                required: true,
                minlength: 20
            },
            enquiry_type: {
                required: true
            }
        },
        messages: {
            name: {
                required: "Please enter your full name",
                minlength: "Name must be at least 2 characters"
            },
            email: {
                required: "Please enter your email address",
                email: "Please enter a valid email address"
            },
            subject: {
                required: "Please enter a subject",
                minlength: "Subject must be at least 5 characters"
            },
            message: {
                required: "Please enter your message",
                minlength: "Message must be at least 20 characters"
            },
            enquiry_type: {
                required: "Please select an enquiry type"
            }
        },
        submitHandler: function(form) {
            var _this = $(form);
            var form_data = _this.serialize();
            
            $.ajax({
                type: 'POST',
                url: "{{route('front.submit-enquiry')}}",
                data: form_data,
                beforeSend: function() {
                    _this.find('[type="submit"]').prop('disabled', true);
                    _this.find('[type="submit"]').html('<i class="fas fa-spinner fa-spin me-2"></i>Submitting...');
                },
                success: function(response) {
                    if (response.status) {
                        $('.res-msg').html(`<div class="alert alert-success">${response.msg}</div>`);
                        _this[0].reset();
                        $('.enquiry-type-card').removeClass('selected');
                        $('#enquiry_type').val('');
                        $('#course-fields, #technical-fields').hide();
                    } else {
                        let errors = response.errors;
                        if (errors) {
                            $.each(errors, function(key, value) {
                                _this.find(`[name="${key}"]`).closest('.input-parent').find('.input-error').text(value[0]);
                            });
                        }
                        $('.res-msg').html(`<div class="alert alert-danger">${response.msg}</div>`);
                    }
                },
                complete: function() {
                    _this.find('[type="submit"]').prop('disabled', false);
                    _this.find('[type="submit"]').html('<i class="fas fa-paper-plane me-2"></i>Submit Enquiry');
                }
            });
            return false;
        }
    });
});
</script>
@endpush
