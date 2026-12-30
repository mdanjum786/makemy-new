@extends('admin.layouts.master-layouts')

@section('content')
<div class="container-fluid">
	<div class="row">
		<div class="col-md-12">
			<div class="card card-primary">
				<div class="card-header">
					<h3 class="card-title">Edit Job Guarantee Course</h3>
				</div>
				<!-- /.card-header -->
				<!-- form start -->
<form action="{{ route('admin.job-guarantee-course.update', $jobGuaranteeCourse->id) }}" 
      method="POST" 
      enctype="multipart/form-data" 
      id="jobGuaranteeForm">

    @csrf
  
    
    <!-- Your all fields -->
					<div class="card-body">
						@if ($errors->any())
							<div class="alert alert-danger">
								<ul class="mb-0">
									@foreach ($errors->all() as $error)
										<li>{{ $error }}</li>
									@endforeach
								</ul>
							</div>
						@endif

						<!-- Basic Information -->
						<div class="row">
							<div class="col-md-6">
								<div class="mb-3">
									<label for="name" class="form-label">Course Name <span class="text-danger">*</span></label>
									<input type="text" class="form-control @error('name') is-invalid @enderror" 
										id="name" name="name" placeholder="Enter course name" 
										value="{{ old('name', $jobGuaranteeCourse->name) }}" required>
									@error('name')
										<span class="invalid-feedback">{{ $message }}</span>
									@enderror
								</div>
							</div>

							<div class="col-md-6">
								<div class="mb-3">
									<label for="slug" class="form-label">Slug</label>
									<input type="text" class="form-control @error('slug') is-invalid @enderror"
										id="slug" name="slug" placeholder="e.g., test3"
										value="{{ old('slug', $jobGuaranteeCourse->slug) }}">
									<small class="text-muted">Current URL: {{ url('/job-guarantee-course/' . $jobGuaranteeCourse->slug) }}</small>
									@error('slug')
										<span class="invalid-feedback">{{ $message }}</span>
									@enderror
								</div>
							</div>
						</div>

						<div class="row">
							<div class="col-md-6">
								<div class="mb-3">
									<label for="duration_days" class="form-label">Duration (Days)</label>
									<input type="text" class="form-control @error('duration_days') is-invalid @enderror" 
										id="duration_days" name="duration_days" placeholder="e.g., 45" 
										value="{{ old('duration_days', $jobGuaranteeCourse->duration_days) }}">
									@error('duration_days')
										<span class="invalid-feedback">{{ $message }}</span>
									@enderror
								</div>
							</div>
						</div>

						<!-- Description -->
						<div class="mb-3">
							<label for="description" class="form-label">Description</label>
							<textarea class="form-control @error('description') is-invalid @enderror" 
								id="description" name="description" rows="5" 
								placeholder="Enter course description">{{ old('description', $jobGuaranteeCourse->description) }}</textarea>
							@error('description')
								<span class="invalid-feedback">{{ $message }}</span>
							@enderror
						</div>

						<!-- Features -->
						<div class="mb-3">
							<label for="features" class="form-label">Features (One per line)</label>
							<textarea class="form-control @error('features') is-invalid @enderror" 
								id="features" name="features" rows="6" 
								placeholder="Enter course features (one per line)">{{ old('features') ? implode("\n", (array)old('features')) : implode("\n", (array)$jobGuaranteeCourse->features) }}</textarea>
							<small class="text-muted">Enter each feature on a new line</small>
							@error('features')
								<span class="invalid-feedback">{{ $message }}</span>
							@enderror
						</div>

						<!-- Salary Range -->
						<p class="text-muted small mb-2">Enter both amounts for the same period. Below 2,00,000 shows as "a month" on the website, 2,00,000 or more as "a year".</p>
						<div class="row">
							<div class="col-md-6">
								<div class="mb-3">
									<label for="salary_range_min" class="form-label">Minimum Salary Range (₹)</label>
									<input type="number" class="form-control @error('salary_range_min') is-invalid @enderror" 
										id="salary_range_min" name="salary_range_min" placeholder="e.g., 300000" min="0"
										value="{{ old('salary_range_min', $jobGuaranteeCourse->salary_range_min) }}">
									@error('salary_range_min')
										<span class="invalid-feedback">{{ $message }}</span>
									@enderror
								</div>
							</div>

							<div class="col-md-6">
								<div class="mb-3">
									<label for="salary_range_max" class="form-label">Maximum Salary Range (₹)</label>
									<input type="number" class="form-control @error('salary_range_max') is-invalid @enderror" 
										id="salary_range_max" name="salary_range_max" placeholder="e.g., 650000" min="0"
										value="{{ old('salary_range_max', $jobGuaranteeCourse->salary_range_max) }}">
									@error('salary_range_max')
										<span class="invalid-feedback">{{ $message }}</span>
									@enderror
								</div>
							</div>
						</div>

						<!-- Fees -->
						<div class="row">
							<div class="col-md-4">
								<div class="mb-3">
									<label for="fees" class="form-label">General Fees (₹)</label>
									<input type="number" class="form-control @error('fees') is-invalid @enderror" 
										id="fees" name="fees" placeholder="e.g., 4500" min="0" step="0.01"
										value="{{ old('fees', $jobGuaranteeCourse->fees) }}">
									@error('fees')
										<span class="invalid-feedback">{{ $message }}</span>
									@enderror
								</div>
							</div>

							<div class="col-md-4">
								<div class="mb-3">
									<label for="online_fees" class="form-label">Online Fees (₹)</label>
									<input type="number" class="form-control @error('online_fees') is-invalid @enderror" 
										id="online_fees" name="online_fees" placeholder="e.g., 4500" min="0" step="0.01"
										value="{{ old('online_fees', $jobGuaranteeCourse->online_fees) }}">
									@error('online_fees')
										<span class="invalid-feedback">{{ $message }}</span>
									@enderror
								</div>
							</div>

							<div class="col-md-4">
								<div class="mb-3">
									<label for="offline_fees" class="form-label">Offline Fees (₹)</label>
									<input type="number" class="form-control @error('offline_fees') is-invalid @enderror" 
										id="offline_fees" name="offline_fees" placeholder="e.g., 0 (Free)" min="0" step="0.01"
										value="{{ old('offline_fees', $jobGuaranteeCourse->offline_fees) }}">
									@error('offline_fees')
										<span class="invalid-feedback">{{ $message }}</span>
									@enderror
								</div>
							</div>
						</div>

						<!-- Refund Condition -->
						<div class="mb-3">
							<label for="refund_condition" class="form-label">Refund Condition</label>
							<textarea class="form-control @error('refund_condition') is-invalid @enderror" 
								id="refund_condition" name="refund_condition" rows="3" 
								placeholder="E.g., 100% Fees is refundable if we are not able to Place you for Online and offline">{{ old('refund_condition', $jobGuaranteeCourse->refund_condition) }}</textarea>
							@error('refund_condition')
								<span class="invalid-feedback">{{ $message }}</span>
							@enderror
						</div>

						<!-- Target Audience -->
						<div class="mb-3">
							<label for="target_audience" class="form-label">Target Audience</label>
							<input type="text" class="form-control @error('target_audience') is-invalid @enderror" 
								id="target_audience" name="target_audience" placeholder="E.g., Fresher / Experience" 
								value="{{ old('target_audience', $jobGuaranteeCourse->target_audience) }}">
							@error('target_audience')
								<span class="invalid-feedback">{{ $message }}</span>
							@enderror
						</div>

						<!-- Feature Image -->
						<div class="mb-3">
							<label for="feature_image" class="form-label">Feature Image</label>
							@if($jobGuaranteeCourse->feature_image && file_exists(public_path('assets/images/job-guarantee-courses/' . $jobGuaranteeCourse->feature_image)))
								<div class="mb-2">
									<img src="{{ asset('assets/images/job-guarantee-courses/' . $jobGuaranteeCourse->feature_image) }}" 
										alt="{{ $jobGuaranteeCourse->name }}" class="img-thumbnail" style="max-width: 200px;">
									<p class="small text-muted mt-1">Current image</p>
								</div>
							@endif
							<input type="file" class="form-control @error('feature_image') is-invalid @enderror" 
								id="feature_image" name="feature_image" accept="image/*">
							<small class="text-muted">Max size: 2MB. Supported: JPEG, PNG, JPG, GIF. Leave empty to keep current image.</small>
							@error('feature_image')
								<span class="invalid-feedback">{{ $message }}</span>
							@enderror
						</div>

						<!-- Checkboxes -->
						<div class="row">
							<div class="col-md-6">
								<div class="form-check mb-3">
									<input type="checkbox" class="form-check-input" id="is_refundable" name="is_refundable" 
										value="1" {{ old('is_refundable', $jobGuaranteeCourse->is_refundable) ? 'checked' : '' }}>
									<label class="form-check-label" for="is_refundable">
										100% Refundable Course
									</label>
								</div>
							</div>

							<div class="col-md-6">
								<div class="form-check mb-3">
									<input type="checkbox" class="form-check-input" id="placement_guarantee" name="placement_guarantee" 
										value="1" {{ old('placement_guarantee', $jobGuaranteeCourse->placement_guarantee) ? 'checked' : '' }}>
									<label class="form-check-label" for="placement_guarantee">
										100% Placement Guarantee
									</label>
								</div>
							</div>
						</div>

						<!-- Status -->
						<div class="form-check mb-3">
							<input type="checkbox" class="form-check-input" id="status" name="status" 
								value="1" {{ old('status', $jobGuaranteeCourse->status) ? 'checked' : '' }}>
							<label class="form-check-label" for="status">
								Active
							</label>
						</div>

						<!-- Sort Order -->
						<div class="mb-3">
							<label for="sort_order" class="form-label">Sort Order</label>
							<input type="number" class="form-control @error('sort_order') is-invalid @enderror" 
								id="sort_order" name="sort_order" placeholder="0" min="0"
								value="{{ old('sort_order', $jobGuaranteeCourse->sort_order) }}">
							<small class="text-muted">Lower number appears first</small>
							@error('sort_order')
								<span class="invalid-feedback">{{ $message }}</span>
							@enderror
						</div>

						<!-- SEO -->
						<hr>
						<h5>Student Placements & Companies</h5>

						<!-- Student Placements Carousel -->
						<div class="mb-4">
							<label for="student_placements" class="form-label">
								<i class="fas fa-users"></i> Student Placements for Carousel
							</label>
							<small class="text-muted d-block mb-2">Add student details who got placed (One per line in format: Name | Company | Position | Salary)</small>
							<textarea class="form-control @error('student_placements') is-invalid @enderror" 
								id="student_placements" name="student_placements" rows="5" 
								placeholder="Raj Kumar | TCS | System Analyst | ₹4.5 Lac&#10;Priya Singh | Infosys | Software Engineer | ₹5.0 Lac&#10;Amit Patel | Wipro | IT Engineer | ₹4.8 Lac">{{ old('student_placements', implode("\n", $jobGuaranteeCourse->student_placements ?? [])) }}</textarea>
							@error('student_placements')
								<span class="invalid-feedback">{{ $message }}</span>
							@enderror
							<small class="text-info">Format: Name | Company | Position | Salary</small>
						</div>

						<!-- Company Logos Carousel -->
						<div class="mb-4">
							<label for="company_logos" class="form-label">
								<i class="fas fa-building"></i> Company Logos/Names for Carousel
							</label>
							<small class="text-muted d-block mb-2">List companies where students got placed (One per line)</small>
							<textarea class="form-control @error('company_logos') is-invalid @enderror" 
								id="company_logos" name="company_logos" rows="5" 
								placeholder="TCS&#10;Infosys&#10;Wipro&#10;HCL&#10;Accenture&#10;Capgemini">{{ old('company_logos', implode("\n", $jobGuaranteeCourse->company_logos ?? [])) }}</textarea>
							@error('company_logos')
								<span class="invalid-feedback">{{ $message }}</span>
							@enderror
						</div>

						<!-- Placement Highlights -->
						<div class="mb-4">
							<label for="placement_highlights" class="form-label">
								<i class="fas fa-star"></i> Placement Highlights/Testimonials
							</label>
							<small class="text-muted d-block mb-2">Add placement highlights (One per line)</small>
							<textarea class="form-control @error('placement_highlights') is-invalid @enderror" 
								id="placement_highlights" name="placement_highlights" rows="5" 
								placeholder="100% students placed within 2 months&#10;Average salary offered: ₹4.8 Lac&#10;Highest package: ₹8.5 Lac&#10;Training provided by industry experts&#10;Guaranteed interview calls">{{ old('placement_highlights', implode("\n", $jobGuaranteeCourse->placement_highlights ?? [])) }}</textarea>
							@error('placement_highlights')
								<span class="invalid-feedback">{{ $message }}</span>
							@enderror
						</div>

						<!-- SEO -->
						<hr>
						<h5>SEO Information</h5>

						<div class="mb-3">
							<label for="meta_title" class="form-label">Meta Title</label>
							<input type="text" class="form-control @error('meta_title') is-invalid @enderror" 
								id="meta_title" name="meta_title" placeholder="Enter meta title" 
								value="{{ old('meta_title', $jobGuaranteeCourse->meta_title) }}" maxlength="255">
							@error('meta_title')
								<span class="invalid-feedback">{{ $message }}</span>
							@enderror
						</div>

						<div class="mb-3">
							<label for="meta_keywords" class="form-label">Meta Keywords</label>
							<input type="text" class="form-control @error('meta_keywords') is-invalid @enderror" 
								id="meta_keywords" name="meta_keywords" placeholder="Enter meta keywords" 
								value="{{ old('meta_keywords', $jobGuaranteeCourse->meta_keywords) }}" maxlength="255">
							@error('meta_keywords')
								<span class="invalid-feedback">{{ $message }}</span>
							@enderror
						</div>

						<div class="mb-3">
							<label for="meta_description" class="form-label">Meta Description</label>
							<textarea class="form-control @error('meta_description') is-invalid @enderror" 
								id="meta_description" name="meta_description" rows="3" 
								maxlength="500" placeholder="Enter meta description">{{ old('meta_description', $jobGuaranteeCourse->meta_description) }}</textarea>
							@error('meta_description')
								<span class="invalid-feedback">{{ $message }}</span>
							@enderror
						</div>
					</div>
					<!-- /.card-body -->


					<div class="card-footer">
						<button type="submit" class="btn btn-primary">
							<i class="fas fa-save"></i> Update Job Course
						</button>
					</div>
				</form>
			</div>
			<!-- /.card -->
		</div>
	</div>
</div>
@endsection

@push('custom-scripts')
<script>
$(document).ready(function() {

    $('#description').summernote({ height: 300 });
    $('#refund_condition').summernote({ height: 150 });

    $('#jobGuaranteeForm').on('submit', function(e) {
        e.preventDefault();

        // Sync Summernote HTML content back to the hidden textareas before building FormData
        $('#description').val($('#description').summernote('code'));
        $('#refund_condition').val($('#refund_condition').summernote('code'));

        let formData = new FormData(this);
        let submitBtn = $(this).find('button[type="submit"]');

        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            beforeSend: function() {
                submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Updating...');
            },
            success: function(res) {
                Swal.fire('Success', res.msg || 'Updated!', 'success')
                    .then(() => window.location.href = "{{ route('admin.job-guarantee-course.index') }}");
            },
            error: function(xhr) {
                if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                    let msgs = Object.values(xhr.responseJSON.errors).flat().join('\n');
                    Swal.fire('Validation Error', msgs, 'warning');
                } else {
                    Swal.fire('Error', xhr.responseJSON?.message || 'Update failed. Please try again.', 'error');
                }
                submitBtn.prop('disabled', false).html('<i class="fas fa-save"></i> Update Job Course');
            },
            complete: function() {
                submitBtn.prop('disabled', false).html('<i class="fas fa-save"></i> Update Job Course');
            }
        });
    });
});
</script>
@endpush


