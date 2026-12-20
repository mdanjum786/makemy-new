@extends('front.layouts.layout2')
@section('content')

<!-- Enquiry Form Section -->
<section class="enquiry-form-section py-5" style="background: #f8f9fa; min-height: 100vh;">
  <div class="container">
    <div class="row">
      <!-- Sidebar -->
      <div class="col-lg-3 col-md-4 mb-4">
        @include('front.user.user-sidebar')
      </div>
      
      <!-- Main Content -->
      <div class="col-lg-9 col-md-8">
        <div class="enquiry-form-content">
          <!-- Enquiry Form Header -->
          <div class="card mb-4" style="border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <div class="card-header bg-white border-0 py-3">
              <h5 class="fw-bold mb-0">
                <i class="fa fa-question-circle me-2 text-primary"></i>Submit Enquiry
              </h5>
              <p class="text-muted mb-0">We're here to help! Submit your enquiry and we'll get back to you soon.</p>
            </div>
            <div class="card-body">
              
              <!-- Enquiry Type Selection -->
              <div class="mb-4">
                <h6 class="fw-bold mb-3">Select Enquiry Type</h6>
                <div class="row">
                  <div class="col-md-4 mb-3">
                    <div class="enquiry-type-card" data-type="course">
                      <div class="enquiry-icon">
                        <i class="fa fa-graduation-cap"></i>
                      </div>
                      <h6>Course Enquiry</h6>
                      <p class="text-muted small">Questions about courses, curriculum, or enrollment</p>
                      <span class="priority-badge priority-medium">Medium</span>
                    </div>
                  </div>
                  <div class="col-md-4 mb-3">
                    <div class="enquiry-type-card" data-type="technical">
                      <div class="enquiry-icon">
                        <i class="fa fa-cogs"></i>
                      </div>
                      <h6>Technical Support</h6>
                      <p class="text-muted small">Platform issues, login problems, or technical help</p>
                      <span class="priority-badge priority-high">High</span>
                    </div>
                  </div>
                  <div class="col-md-4 mb-3">
                    <div class="enquiry-type-card" data-type="general">
                      <div class="enquiry-icon">
                        <i class="fa fa-question-circle"></i>
                      </div>
                      <h6>General Inquiry</h6>
                      <p class="text-muted small">General questions, feedback, or suggestions</p>
                      <span class="priority-badge priority-low">Low</span>
                    </div>
                  </div>
                </div>
              </div>
              
              <!-- Enquiry Form -->
              <div class="card" style="border: 1px solid #e9ecef;">
                <div class="card-header bg-light">
                  <h6 class="fw-bold mb-0">
                    <i class="fa fa-edit me-2"></i>Enquiry Details
                  </h6>
                </div>
                <div class="card-body">
                  <form class="enquiry-form" id="enquiryForm">
                    @csrf
                    <input type="hidden" name="enquiry_type" id="enquiry_type" value="">
                    
                    <div class="row">
                      <div class="col-md-6 mb-3">
                        <label for="name" class="form-label fw-bold">Full Name <span class="text-danger">*</span></label>
                        <div class="input-group">
                          <span class="input-group-text"><i class="fa fa-user"></i></span>
                          <input type="text" class="form-control" id="name" name="name" placeholder="Enter your full name" value="{{ Auth::user()->name ?? '' }}" required>
                        </div>
                        <div class="invalid-feedback"></div>
                      </div>
                      
                      <div class="col-md-6 mb-3">
                        <label for="email" class="form-label fw-bold">Email Address <span class="text-danger">*</span></label>
                        <div class="input-group">
                          <span class="input-group-text"><i class="fa fa-envelope"></i></span>
                          <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email" value="{{ Auth::user()->email ?? '' }}" required>
                        </div>
                        <div class="invalid-feedback"></div>
                      </div>
                    </div>
                    
                    <div class="row">
                      <div class="col-md-6 mb-3">
                        <label for="phone" class="form-label fw-bold">Phone Number</label>
                        <div class="input-group">
                          <span class="input-group-text"><i class="fa fa-phone"></i></span>
                          <input type="tel" class="form-control" id="phone" name="phone" placeholder="Enter your phone number" value="{{ Auth::user()->contact_no ?? '' }}">
                        </div>
                        <div class="invalid-feedback"></div>
                      </div>
                      
                      <div class="col-md-6 mb-3">
                        <label for="subject" class="form-label fw-bold">Subject <span class="text-danger">*</span></label>
                        <div class="input-group">
                          <span class="input-group-text"><i class="fa fa-tag"></i></span>
                          <input type="text" class="form-control" id="subject" name="subject" placeholder="Brief subject of your enquiry" required>
                        </div>
                        <div class="invalid-feedback"></div>
                      </div>
                    </div>
                    
                    <div class="mb-3">
                      <label for="message" class="form-label fw-bold">Message <span class="text-danger">*</span></label>
                      <div class="input-group">
                        <span class="input-group-text"><i class="fa fa-comment"></i></span>
                        <textarea class="form-control" id="message" name="message" rows="6" placeholder="Please describe your enquiry in detail..." required></textarea>
                      </div>
                      <div class="invalid-feedback"></div>
                    </div>
                    
                    <!-- Course-specific fields (hidden by default) -->
                    <div class="mb-3" id="course-fields" style="display: none;">
                      <div class="alert alert-info">
                        <h6 class="fw-bold mb-3"><i class="fa fa-info-circle me-2"></i>Course Enquiry Details</h6>
                        <div class="row">
                          <div class="col-md-6 mb-3">
                            <label for="course_interest" class="form-label fw-bold">Course of Interest</label>
                            <div class="input-group">
                              <span class="input-group-text"><i class="fa fa-book"></i></span>
                              <select class="form-control" id="course_interest" name="course_interest">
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
                          <div class="col-md-6 mb-3">
                            <label for="contact_time" class="form-label fw-bold">Preferred Contact Time</label>
                            <div class="input-group">
                              <span class="input-group-text"><i class="fa fa-clock"></i></span>
                              <select class="form-control" id="contact_time" name="contact_time">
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
                    <div class="mb-3" id="technical-fields" style="display: none;">
                      <div class="alert alert-warning">
                        <h6 class="fw-bold mb-3"><i class="fa fa-exclamation-triangle me-2"></i>Technical Support Details</h6>
                        <div class="row">
                          <div class="col-md-6 mb-3">
                            <label for="issue_type" class="form-label fw-bold">Issue Type</label>
                            <div class="input-group">
                              <span class="input-group-text"><i class="fa fa-bug"></i></span>
                              <select class="form-control" id="issue_type" name="issue_type">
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
                          <div class="col-md-6 mb-3">
                            <label for="device_info" class="form-label fw-bold">Device/Browser</label>
                            <div class="input-group">
                              <span class="input-group-text"><i class="fa fa-desktop"></i></span>
                              <input type="text" class="form-control" id="device_info" name="device_info" placeholder="e.g., Chrome on Windows 10">
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    
                    <div class="row">
                      <div class="col-md-6 mb-3">
                        <label for="priority" class="form-label fw-bold">Priority Level</label>
                        <div class="input-group">
                          <span class="input-group-text"><i class="fa fa-flag"></i></span>
                          <select class="form-control" id="priority" name="priority">
                            <option value="low">Low - General questions</option>
                            <option value="medium" selected>Medium - Course related</option>
                            <option value="high">High - Urgent technical issues</option>
                          </select>
                        </div>
                      </div>
                      
                      <div class="col-md-6 mb-3 d-flex align-items-end">
                        <div class="form-check">
                          <input class="form-check-input" type="checkbox" name="follow_up" id="follow_up" checked>
                          <label class="form-check-label" for="follow_up">
                            I would like to receive follow-up communications about this enquiry
                          </label>
                        </div>
                      </div>
                    </div>
                    
                    <!-- Submit Button -->
                    <div class="d-flex justify-content-end">
                      <button type="button" class="btn btn-secondary me-2">Cancel</button>
                      <button type="submit" class="btn theme-orange">
                        <i class="fa fa-paper-plane me-2"></i>Submit Enquiry
                      </button>
                    </div>
                    
                    <!-- Response Message -->
                    <div class="res-msg mt-3"></div>
                  </form>
                </div>
              </div>
              
              <!-- Enquiry Guidelines -->
              <div class="card mt-4" style="border: 1px solid #e9ecef; background: #f8f9fa;">
                <div class="card-body">
                  <h6 class="fw-bold mb-3">
                    <i class="fa fa-info-circle me-2 text-info"></i>Enquiry Guidelines
                  </h6>
                  <ul class="list-unstyled mb-0">
                    <li class="mb-2"><i class="fa fa-check text-success me-2"></i>Be specific and detailed in your message</li>
                    <li class="mb-2"><i class="fa fa-check text-success me-2"></i>Include relevant course or technical details</li>
                    <li class="mb-2"><i class="fa fa-check text-success me-2"></i>We typically respond within 24-48 hours</li>
                    <li class="mb-2"><i class="fa fa-check text-success me-2"></i>For urgent technical issues, select "High" priority</li>
                    <li class="mb-0"><i class="fa fa-check text-success me-2"></i>Check your email for our response</li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<style>
.enquiry-type-card {
  border: 2px solid #e9ecef;
  border-radius: 10px;
  padding: 20px;
  text-align: center;
  cursor: pointer;
  transition: all 0.3s ease;
  background: white;
  position: relative;
}

.enquiry-type-card:hover {
  border-color: #e38b00;
  transform: translateY(-2px);
  box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.enquiry-type-card.selected {
  border-color: #e38b00;
  background: #fff8f0;
}

.enquiry-icon {
  font-size: 48px;
  color: #e38b00;
  margin-bottom: 15px;
}

.enquiry-type-card.selected .enquiry-icon {
  color: #e38b00;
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

@endsection

@push('scripts')
<script type="text/javascript">
$(document).ready(function(){
    console.log('Enquiry form script loaded');
    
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
            $('#priority').val('medium');
        } else if (type === 'technical') {
            $('#technical-fields').show();
            $('#priority').val('high');
        } else {
            $('#priority').val('low');
        }
    });
    
    // Form validation and submission
    $('#enquiryForm').validate({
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
        errorElement: 'div',
        errorPlacement: function(error, element) {
            error.addClass('invalid-feedback');
            error.insertAfter(element);
        },
        highlight: function(element, errorClass, validClass) {
            $(element).addClass('is-invalid').removeClass('is-valid');
        },
        unhighlight: function(element, errorClass, validClass) {
            $(element).removeClass('is-invalid').addClass('is-valid');
        },
        submitHandler: function(form) {
            console.log('Enquiry form submitted');
            var _this = $('#enquiryForm');
            var form_data = _this.serialize();
            
            $.ajax({
                type: 'POST',
                url: "{{route('front.submit-enquiry')}}",
                data: form_data,
                beforeSend: function() {
                    _this.find('[type="submit"]').prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-2"></i>Submitting...');
                    $('.res-msg').html('');
                },
                success: function(response) {
                    console.log('Response:', response);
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
                                const field = _this.find(`[name="${key}"]`);
                                field.addClass('is-invalid');
                                field.siblings('.invalid-feedback').text(value[0]);
                            });
                        }
                        $('.res-msg').html(`<div class="alert alert-danger">${response.msg}</div>`);
                    }
                },
                complete: function() {
                    _this.find('[type="submit"]').prop('disabled', false).html('<i class="fa fa-paper-plane me-2"></i>Submit Enquiry');
                },
                error: function(xhr, status, error) {
                    console.log('Error:', error);
                    $('.res-msg').html(`<div class="alert alert-danger">Something went wrong. Please try again.</div>`);
                }
            });
            return false;
        }
    });
});
</script>
@endpush
