@extends('admin.layouts.master-layouts')

@section('content')
<div class="container-fluid">
	<div class="row">
		<div class="col-md-12">
			<div class="card card-primary">
				<div class="card-header">
					<h3 class="card-title">{{ $jobGuaranteeCourse->name }}</h3>
					<div class="card-tools">
						<a href="{{ route('admin.job-guarantee-course.edit', $jobGuaranteeCourse->id) }}" class="btn btn-warning btn-sm">
							<i class="fas fa-edit"></i> Edit
						</a>
						<a href="{{ route('admin.job-guarantee-course.index') }}" class="btn btn-secondary btn-sm">
							<i class="fas fa-arrow-left"></i> Back
						</a>
					</div>
				</div>
				<!-- /.card-header -->
				<div class="card-body">
					<div class="row mb-4">
						<div class="col-md-6">
							@if($jobGuaranteeCourse->feature_image && file_exists(public_path('assets/images/job-guarantee-courses/' . $jobGuaranteeCourse->feature_image)))
								<img src="{{ asset('assets/images/job-guarantee-courses/' . $jobGuaranteeCourse->feature_image) }}" 
									alt="{{ $jobGuaranteeCourse->name }}" class="img-fluid rounded">
							@else
								<div class="alert alert-info">No featured image</div>
							@endif
						</div>
						<div class="col-md-6">
							<h5 class="fw-bold mb-3">Course Information</h5>
							<table class="table table-sm">
								<tr>
									<td><strong>Course Name:</strong></td>
									<td>{{ $jobGuaranteeCourse->name }}</td>
								</tr>
								<tr>
									<td><strong>Slug:</strong></td>
									<td><code>{{ $jobGuaranteeCourse->slug }}</code></td>
								</tr>
								<tr>
									<td><strong>Duration:</strong></td>
									<td>{{ $jobGuaranteeCourse->duration_days }} days</td>
								</tr>
								<tr>
									<td><strong>Status:</strong></td>
									<td>
										@if($jobGuaranteeCourse->status)
											<span class="badge bg-success">Active</span>
										@else
											<span class="badge bg-danger">Inactive</span>
										@endif
									</td>
								</tr>
								<tr>
									<td><strong>Placement Guarantee:</strong></td>
									<td>
										@if($jobGuaranteeCourse->placement_guarantee)
											<span class="badge bg-success">Yes</span>
										@else
											<span class="badge bg-danger">No</span>
										@endif
									</td>
								</tr>
								<tr>
									<td><strong>Refundable:</strong></td>
									<td>
										@if($jobGuaranteeCourse->is_refundable)
											<span class="badge bg-success">Yes</span>
										@else
											<span class="badge bg-danger">No</span>
										@endif
									</td>
								</tr>
								<tr>
									<td><strong>Created:</strong></td>
									<td>{{ $jobGuaranteeCourse->created_at->format('d M Y H:i') }}</td>
								</tr>
								<tr>
									<td><strong>Last Updated:</strong></td>
									<td>{{ $jobGuaranteeCourse->updated_at->format('d M Y H:i') }}</td>
								</tr>
							</table>
						</div>
					</div>

					<hr>

					<h5 class="fw-bold mb-3">Pricing Information</h5>
					<div class="row mb-4">
						<div class="col-md-4">
							<div class="card border-primary">
								<div class="card-body text-center">
									<h6 class="card-title">General Fees</h6>
									<h3 class="text-primary">
										@if($jobGuaranteeCourse->fees)
											₹{{ number_format($jobGuaranteeCourse->fees, 0) }}
										@else
											<small>Not specified</small>
										@endif
									</h3>
								</div>
							</div>
						</div>
						<div class="col-md-4">
							<div class="card border-success">
								<div class="card-body text-center">
									<h6 class="card-title">Online Fees</h6>
									<h3 class="text-success">
										@if($jobGuaranteeCourse->online_fees)
											₹{{ number_format($jobGuaranteeCourse->online_fees, 0) }}
										@else
											Free
										@endif
									</h3>
								</div>
							</div>
						</div>
						<div class="col-md-4">
							<div class="card border-info">
								<div class="card-body text-center">
									<h6 class="card-title">Offline Fees</h6>
									<h3 class="text-info">
										@if($jobGuaranteeCourse->offline_fees)
											₹{{ number_format($jobGuaranteeCourse->offline_fees, 0) }}
										@else
											Free
										@endif
									</h3>
								</div>
							</div>
						</div>
					</div>

					<hr>

					<h5 class="fw-bold mb-3">Salary Range</h5>
					<div class="row mb-4">
						<div class="col-md-6">
							<p><strong>Minimum:</strong> ₹{{ number_format($jobGuaranteeCourse->salary_range_min, 0) }}</p>
						</div>
						<div class="col-md-6">
							<p><strong>Maximum:</strong> ₹{{ number_format($jobGuaranteeCourse->salary_range_max, 0) }}</p>
						</div>
					</div>

					<hr>

					<h5 class="fw-bold mb-3">Description</h5>
					<div class="mb-4">
						<p>{{ $jobGuaranteeCourse->description }}</p>
					</div>

					<h5 class="fw-bold mb-3">Target Audience</h5>
					<div class="mb-4">
						<p>{{ $jobGuaranteeCourse->target_audience ?? 'Not specified' }}</p>
					</div>

					<h5 class="fw-bold mb-3">Refund Condition</h5>
					<div class="mb-4">
						<p>{{ $jobGuaranteeCourse->refund_condition ?? 'Not specified' }}</p>
					</div>

					@if($jobGuaranteeCourse->features)
						<hr>
						<h5 class="fw-bold mb-3">Course Features</h5>
						<div class="mb-4">
							<ul class="list-group">
								@foreach($jobGuaranteeCourse->features as $feature)
									<li class="list-group-item">
										<i class="fas fa-check text-success me-2"></i> {{ $feature }}
									</li>
								@endforeach
							</ul>
						</div>
					@endif

					<hr>
					<h5 class="fw-bold mb-3">SEO Information</h5>
					<div class="row">
						<div class="col-md-12">
							<table class="table table-sm">
								<tr>
									<td><strong>Meta Title:</strong></td>
									<td>{{ $jobGuaranteeCourse->meta_title ?? '-' }}</td>
								</tr>
								<tr>
									<td><strong>Meta Keywords:</strong></td>
									<td>{{ $jobGuaranteeCourse->meta_keywords ?? '-' }}</td>
								</tr>
								<tr>
									<td><strong>Meta Description:</strong></td>
									<td>{{ $jobGuaranteeCourse->meta_description ?? '-' }}</td>
								</tr>
							</table>
						</div>
					</div>
				</div>
				<!-- /.card-body -->

				<div class="card-footer">
					<a href="{{ route('admin.job-guarantee-course.edit', $jobGuaranteeCourse->id) }}" class="btn btn-warning">
						<i class="fas fa-edit"></i> Edit
					</a>
					<form action="{{ route('admin.job-guarantee-course.destroy', $jobGuaranteeCourse->id) }}" method="POST" style="display:inline;">
						@csrf
						@method('DELETE')
						<button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">
							<i class="fas fa-trash"></i> Delete
						</button>
					</form>
					<a href="{{ route('admin.job-guarantee-course.index') }}" class="btn btn-secondary">
						<i class="fas fa-arrow-left"></i> Back
					</a>
				</div>
			</div>
			<!-- /.card -->
		</div>
	</div>
</div>
@endsection
