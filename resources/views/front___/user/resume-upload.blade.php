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
        border-color: #1ec28e;
        background: #f0f8f5;
    }
    .file-upload-area.dragover {
        border-color: #1ec28e;
        background: #e8f5e8;
    }
    .upload-icon {
        font-size: 48px;
        color: #1ec28e;
        margin-bottom: 20px;
    }
    .resume-preview {
        margin-top: 20px;
        padding: 20px;
        background: #f8f9fa;
        border-radius: 10px;
        border: 1px solid #ddd;
    }
    .resume-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px;
        background: white;
        border-radius: 8px;
        margin-bottom: 10px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    .resume-info {
        display: flex;
        align-items: center;
    }
    .resume-icon {
        font-size: 24px;
        color: #1ec28e;
        margin-right: 15px;
    }
    .resume-details h6 {
        margin: 0;
        color: #333;
    }
    .resume-details small {
        color: #666;
    }
    .resume-actions {
        display: flex;
        gap: 10px;
    }
    .btn-sm {
        padding: 5px 15px;
        font-size: 12px;
    }
</style>

<div class="dashborad-box mb-0 stat">
    <h4 class="heading pt-0">Upload Resume</h4>
    <div class="section-inforamation">
        
        <!-- Current Resume Section -->
        @if(!empty(Auth::user()->resume_file))
        <div class="resume-preview">
            <h6 class="mb-3">Current Resume</h6>
            <div class="resume-item">
                <div class="resume-info">
                    <i class="fas fa-file-pdf resume-icon"></i>
                    <div class="resume-details">
                        <h6>{{ Auth::user()->resume_file }}</h6>
                        <small>Uploaded on {{ Auth::user()->resume_updated_at ? Auth::user()->resume_updated_at->format('M d, Y') : 'Unknown' }}</small>
                    </div>
                </div>
                <div class="resume-actions">
                    <a href="{{ url('assets/resumes/' . Auth::user()->resume_file) }}" target="_blank" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-eye me-1"></i>View
                    </a>
                    <a href="{{ url('assets/resumes/' . Auth::user()->resume_file) }}" download class="btn btn-outline-success btn-sm">
                        <i class="fas fa-download me-1"></i>Download
                    </a>
                    <button type="button" class="btn btn-outline-danger btn-sm" onclick="deleteResume()">
                        <i class="fas fa-trash me-1"></i>Delete
                    </button>
                </div>
            </div>
        </div>
        @endif
        
        <!-- Upload New Resume Section -->
        <div class="mt-4">
            <h6 class="mb-3">Upload New Resume</h6>
            <form class="resume-upload-form" id="resume-upload-form">
                @csrf
                
                <div class="file-upload-area" id="file-upload-area">
                    <div class="upload-icon">
                        <i class="fas fa-cloud-upload-alt"></i>
                    </div>
                    <h5>Drop your resume here or click to browse</h5>
                    <p class="text-muted">Supported formats: PDF, DOC, DOCX (Max size: 5MB)</p>
                    <input type="file" name="resume_file" id="resume_file" accept=".pdf,.doc,.docx" style="display: none;" required>
                    <button type="button" class="btn btn-outline-primary" onclick="document.getElementById('resume_file').click()">
                        <i class="fas fa-upload me-2"></i>Choose File
                    </button>
                </div>
                
                <div class="selected-file mt-3" id="selected-file" style="display: none;">
                    <div class="alert alert-info">
                        <i class="fas fa-file me-2"></i>
                        <span id="file-name"></span>
                        <span class="float-end">
                            <button type="button" class="btn btn-sm btn-outline-danger" onclick="clearFile()">
                                <i class="fas fa-times"></i>
                            </button>
                        </span>
                    </div>
                </div>
                
                <div class="form-group mt-3">
                    <label>Resume Title (Optional)</label>
                    <input type="text" class="form-control" name="resume_title" placeholder="e.g., Software Engineer Resume" value="{{ Auth::user()->resume_title ?? '' }}">
                </div>
                
                <div class="form-group mt-3">
                    <label>Additional Notes (Optional)</label>
                    <textarea class="form-control" name="resume_notes" rows="3" placeholder="Any additional information about your resume...">{{ Auth::user()->resume_notes ?? '' }}</textarea>
                </div>
                
                <button type="submit" class="btn btn-primary btn-lg mt-3">
                    <i class="fas fa-upload me-2"></i>Upload Resume
                </button>
                
                <div class="mt-3">
                    <div class="res-msg"></div>
                </div>
            </form>
        </div>
        
        <!-- Resume Tips -->
        <div class="mt-4">
            <div class="alert alert-light">
                <h6><i class="fas fa-lightbulb me-2"></i>Resume Tips:</h6>
                <ul class="mb-0">
                    <li>Use a clear, professional format</li>
                    <li>Include relevant keywords for your field</li>
                    <li>Keep it concise (1-2 pages)</li>
                    <li>Update your resume regularly</li>
                    <li>Save as PDF for best compatibility</li>
                </ul>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script type="text/javascript">
$(function(){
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
    
    // Form submission
    $('.resume-upload-form').validate({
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
        submitHandler: function(form) {
            var _this = $(form);
            var form_data = new FormData(form);
            
            $.ajax({
                type: 'POST',
                url: "{{route('front.upload-resume')}}",
                data: form_data,
                cache: false,
                contentType: false,
                processData: false,
                beforeSend: function() {
                    _this.find('[type="submit"]').prop('disabled', true);
                    _this.find('[type="submit"]').html('<i class="fas fa-spinner fa-spin me-2"></i>Uploading...');
                },
                success: function(response) {
                    if (response.status) {
                        $('.res-msg').html(`<div class="alert alert-success">${response.msg}</div>`);
                        setTimeout(function() {
                            location.reload();
                        }, 2000);
                    } else {
                        let errors = response.errors;
                        if (errors) {
                            $.each(errors, function(key, value) {
                                _this.find(`[name="${key}"]`).closest('.form-group').find('.input-error').text(value[0]);
                            });
                        }
                        $('.res-msg').html(`<div class="alert alert-danger">${response.msg}</div>`);
                    }
                },
                complete: function() {
                    _this.find('[type="submit"]').prop('disabled', false);
                    _this.find('[type="submit"]').html('<i class="fas fa-upload me-2"></i>Upload Resume');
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
            }
        });
    }
}
</script>
@endpush
