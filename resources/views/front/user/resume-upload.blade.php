@extends('front.layouts.layout2')
@section('content')

<!-- Resume Upload Section -->
<section class="resume-upload-section py-5" style="background: #f8f9fa; min-height: 100vh;">
  <div class="container">
    <div class="row">
      <!-- Sidebar -->
      <div class="col-lg-3 col-md-4 mb-4">
        @include('front.user.user-sidebar')
      </div>
      
      <!-- Main Content -->
      <div class="col-lg-9 col-md-8">
        <div class="resume-upload-content">
          <!-- Resume Upload Header -->
          <div class="card mb-4" style="border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <div class="card-header bg-white border-0 py-3">
              <h5 class="fw-bold mb-0">
                <i class="fa fa-file-upload me-2 text-primary"></i>Upload Resume
              </h5>
              <p class="text-muted mb-0">Upload your resume to showcase your skills and experience</p>
            </div>
            <div class="card-body">
              
              <!-- Current Resume Section -->
              @if(!empty(Auth::user()->resume_file))
              <div class="card mb-4" style="border: 1px solid #e9ecef; background: #f8f9fa;">
                <div class="card-header bg-light">
                  <h6 class="fw-bold mb-0">
                    <i class="fa fa-file-pdf me-2 text-danger"></i>Current Resume
                  </h6>
                </div>
                <div class="card-body">
                  <div class="d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                      <i class="fa fa-file-pdf text-danger me-3" style="font-size: 2rem;"></i>
                      <div>
                        <h6 class="mb-1">{{ Auth::user()->resume_file }}</h6>
                        <small class="text-muted">
                          Uploaded on {{ Auth::user()->resume_updated_at ? \Carbon\Carbon::parse(Auth::user()->resume_updated_at)->format('M d, Y') : 'Unknown' }}
                        </small>
                      </div>
                    </div>
                    <div class="btn-group" role="group">
                      <a href="{{ url('assets/resumes/' . Auth::user()->resume_file) }}" target="_blank" class="btn btn-outline-primary btn-sm">
                        <i class="fa fa-eye me-1"></i>View
                      </a>
                      <a href="{{ url('assets/resumes/' . Auth::user()->resume_file) }}" download class="btn btn-outline-success btn-sm">
                        <i class="fa fa-download me-1"></i>Download
                      </a>
                      <button type="button" class="btn btn-outline-danger btn-sm" onclick="deleteResume()">
                        <i class="fa fa-trash me-1"></i>Delete
                      </button>
                    </div>
                  </div>
                </div>
              </div>
              @endif
              
              <!-- Upload New Resume Section -->
              <div class="card" style="border: 1px solid #e9ecef;">
                <div class="card-header bg-light">
                  <h6 class="fw-bold mb-0">
                    <i class="fa fa-cloud-upload-alt me-2"></i>Upload New Resume
                  </h6>
                </div>
                <div class="card-body">
                  <form class="resume-upload-form" id="resumeUploadForm" enctype="multipart/form-data">
                    @csrf
                    
                    <!-- File Upload Area -->
                    <div class="file-upload-area mb-4" id="file-upload-area">
                      <div class="text-center">
                        <i class="fa fa-cloud-upload-alt text-primary mb-3" style="font-size: 3rem;"></i>
                        <h5 class="fw-bold">Drop your resume here or click to browse</h5>
                        <p class="text-muted">Supported formats: PDF, DOC, DOCX (Max size: 5MB)</p>
                        <input type="file" name="resume_file" id="resume_file" accept=".pdf,.doc,.docx" class="d-none" required>
                        <button type="button" class="btn btn-outline-primary" onclick="document.getElementById('resume_file').click()">
                          <i class="fa fa-upload me-2"></i>Choose File
                        </button>
                      </div>
                    </div>
                    
                    <!-- Selected File Preview -->
                    <div class="selected-file mb-4" id="selected-file" style="display: none;">
                      <div class="alert alert-info d-flex justify-content-between align-items-center">
                        <div>
                          <i class="fa fa-file me-2"></i>
                          <span id="file-name"></span>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="clearFile()">
                          <i class="fa fa-times"></i>
                        </button>
                      </div>
                    </div>
                    
                    <!-- Resume Details -->
                    <div class="row">
                      <div class="col-md-6 mb-3">
                        <label for="resume_title" class="form-label fw-bold">Resume Title (Optional)</label>
                        <div class="input-group">
                          <span class="input-group-text"><i class="fa fa-tag"></i></span>
                          <input type="text" class="form-control" id="resume_title" name="resume_title" placeholder="e.g., Software Engineer Resume" value="{{ Auth::user()->resume_title ?? '' }}">
                        </div>
                        <div class="invalid-feedback"></div>
                      </div>
                      
                      <div class="col-md-6 mb-3">
                        <label for="resume_notes" class="form-label fw-bold">Additional Notes (Optional)</label>
                        <div class="input-group">
                          <span class="input-group-text"><i class="fa fa-sticky-note"></i></span>
                          <textarea class="form-control" id="resume_notes" name="resume_notes" rows="3" placeholder="Any additional information about your resume...">{{ Auth::user()->resume_notes ?? '' }}</textarea>
                        </div>
                        <div class="invalid-feedback"></div>
                      </div>
                    </div>
                    
                    <!-- Submit Button -->
                    <div class="d-flex justify-content-end">
                      <button type="button" class="btn btn-secondary me-2">Cancel</button>
                      <button type="submit" class="btn theme-orange">
                        <i class="fa fa-upload me-2"></i>Upload Resume
                      </button>
                    </div>
                    
                    <!-- Response Message -->
                    <div class="res-msg mt-3"></div>
                  </form>
                </div>
              </div>
              
              <!-- Resume Tips -->
              <div class="card mt-4" style="border: 1px solid #e9ecef; background: #f8f9fa;">
                <div class="card-body">
                  <h6 class="fw-bold mb-3">
                    <i class="fa fa-lightbulb me-2 text-warning"></i>Resume Tips
                  </h6>
                  <ul class="list-unstyled mb-0">
                    <li class="mb-2"><i class="fa fa-check text-success me-2"></i>Use a clear, professional format</li>
                    <li class="mb-2"><i class="fa fa-check text-success me-2"></i>Include relevant keywords for your field</li>
                    <li class="mb-2"><i class="fa fa-check text-success me-2"></i>Keep it concise (1-2 pages)</li>
                    <li class="mb-2"><i class="fa fa-check text-success me-2"></i>Update your resume regularly</li>
                    <li class="mb-0"><i class="fa fa-check text-success me-2"></i>Save as PDF for best compatibility</li>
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
.file-upload-area {
  border: 2px dashed #ddd;
  border-radius: 10px;
  padding: 40px;
  text-align: center;
  background: #f8f9fa;
  transition: all 0.3s ease;
  cursor: pointer;
}

.file-upload-area:hover {
  border-color: #e38b00;
  background: #fff8f0;
}

.file-upload-area.dragover {
  border-color: #e38b00;
  background: #ffe8cc;
}
</style>

@endsection

@push('scripts')
<script type="text/javascript">
$(document).ready(function(){
    console.log('Resume upload form script loaded');
    
    const fileUploadArea = $('#file-upload-area');
    const fileInput = $('#resume_file');
    const selectedFile = $('#selected-file');
    const fileName = $('#file-name');
    
    // Drag and drop functionality
    fileUploadArea.on('dragover', function(e) {
        e.preventDefault();
        $(this).addClass('dragover');
    });
    
    fileUploadArea.on('dragleave', function(e) {
        e.preventDefault();
        $(this).removeClass('dragover');
    });
    
    fileUploadArea.on('drop', function(e) {
        e.preventDefault();
        $(this).removeClass('dragover');
        
        const files = e.originalEvent.dataTransfer.files;
        if (files.length > 0) {
            handleFileSelect(files[0]);
        }
    });
    
    // Click to upload
    fileUploadArea.on('click', function() {
        fileInput.click();
    });
    
    // File input change
    fileInput.on('change', function() {
        if (this.files.length > 0) {
            handleFileSelect(this.files[0]);
        }
    });
    
    function handleFileSelect(file) {
        // Validate file type
        const allowedTypes = ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
        if (!allowedTypes.includes(file.type)) {
            alert('Please select a valid file (PDF, DOC, or DOCX)');
            return;
        }
        
        // Validate file size (5MB)
        if (file.size > 5 * 1024 * 1024) {
            alert('File size must be less than 5MB');
            return;
        }
        
        fileName.text(file.name + ' (' + formatFileSize(file.size) + ')');
        selectedFile.show();
    }
    
    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }
    
    function clearFile() {
        fileInput.val('');
        selectedFile.hide();
    }
    
    // Form validation
    $('#resumeUploadForm').validate({
        rules: {
            resume_file: {
                required: true
            }
        },
        messages: {
            resume_file: {
                required: "Please select a resume file"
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
            console.log('Resume upload form submitted');
            var _this = $('#resumeUploadForm');
            var form_data = new FormData(form);
            
            $.ajax({
                type: 'POST',
                url: "{{route('front.upload-resume')}}",
                data: form_data,
                cache: false,
                contentType: false,
                processData: false,
                beforeSend: function() {
                    _this.find('[type="submit"]').prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-2"></i>Uploading...');
                    $('.res-msg').html('');
                },
                success: function(response) {
                    console.log('Response:', response);
                    if (response.status) {
                        $('.res-msg').html(`<div class="alert alert-success">${response.msg}</div>`);
                        setTimeout(function() {
                            location.reload();
                        }, 2000);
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
                    _this.find('[type="submit"]').prop('disabled', false).html('<i class="fa fa-upload me-2"></i>Upload Resume');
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

function deleteResume() {
    if (confirm('Are you sure you want to delete your current resume?')) {
        $.ajax({
            type: 'POST',
            url: "{{route('front.delete-resume')}}",
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.status) {
                    location.reload();
                } else {
                    alert('Error deleting resume: ' + response.msg);
                }
            },
            error: function(xhr, status, error) {
                console.log('Error:', error);
                alert('Something went wrong. Please try again.');
            }
        });
    }
}
</script>
@endpush
