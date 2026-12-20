@extends('admin.layouts.master-layouts')

@section('content')
<div class="container-fluid">
	<div class="row">
		<div class="col-12">
			<!-- Header -->
			<div class="card card-primary">
				<div class="card-header">
					<h3 class="card-title">
						<i class="fas fa-certificate"></i> Job Guarantee Courses
					</h3>
					<div class="card-tools">
						<a href="{{ route('admin.job-guarantee-course.create') }}" class="btn btn-primary btn-sm">
							<i class="fas fa-plus"></i> Add New Course
						</a>
					</div>
				</div>
			</div>

			<!-- Alerts -->
			@if (session('success'))
				<div class="alert alert-success alert-dismissible fade show" role="alert">
					<i class="fas fa-check-circle"></i> {{ session('success') }}
					<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
				</div>
			@endif

			@if (session('error'))
				<div class="alert alert-danger alert-dismissible fade show" role="alert">
					<i class="fas fa-exclamation-circle"></i> {{ session('error') }}
					<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
				</div>
			@endif

			<!-- Courses Grid -->
			@forelse($courses as $course)
				<div class="card card-outline card-primary mb-3 shadow-sm">
					<div class="card-header bg-primary text-white">
						<div class="row">
							<div class="col-md-8">
								<h5 class="mb-0">
									<i class="fas fa-book"></i> {{ $course->name }}
									@if($course->placement_guarantee)
										<span class="badge badge-success">
											<i class="fas fa-check"></i> Placement Guarantee
										</span>
									@endif
									@if($course->is_refundable)
										<span class="badge badge-info">
											<i class="fas fa-redo"></i> Refundable
										</span>
									@endif
								</h5>
							</div>
							<div class="col-md-4 text-right">
								@if($course->status)
									<span class="badge badge-success">Active</span>
								@else
									<span class="badge badge-danger">Inactive</span>
								@endif
							</div>
						</div>
					</div>
					<div class="card-body">
						<!-- Course Details in List Format -->
						<div class="row">
							<div class="col-md-8">
								<!-- Course Category/Type -->
								<p class="mb-2">
									<strong style="color: #17a2b8;">
										{{ $course->target_audience ? ucfirst($course->target_audience) : '(Fresher / Experience)' }}
									</strong>
								</p>

								<!-- Course Title -->
								<p class="mb-2">
									<strong>{{ $course->name }}</strong>
								</p>

								<!-- Features/Highlights -->
								@if($course->features && count($course->features) > 0)
									<div class="mb-2">
										@foreach($course->features as $feature)
											<span class="d-block">
												<i class="fas fa-check-circle" style="color: #28a745;"></i>
												{{ $feature }}
											</span>
										@endforeach
									</div>
								@else
									<p class="text-muted mb-2">No features listed</p>
								@endif

								<!-- Duration -->
								<p class="mb-2">
									<strong>Duration:</strong>
									@if($course->duration_days)
										{{ $course->duration_days }} Days
									@else
										<span class="text-muted">Not specified</span>
									@endif
								</p>

								<!-- Salary Range -->
								<p class="mb-0">
									<strong>Minimum Starting Salary range:</strong>
									@if($course->salary_range_min || $course->salary_range_max)
										<span style="color: #e74c3c; font-weight: bold;">
											{{ $course->formatted_salary_range }}
										</span>
									@else
										<span class="text-muted">Not specified</span>
									@endif
								</p>
							</div>

							<!-- Right Side - Pricing & Actions -->
							<div class="col-md-4">
								<!-- Pricing Cards -->
								<div class="row">
									<!-- Online Fees -->
									<div class="col-12 mb-2">
										<div class="alert alert-info mb-2">
											<strong>Online Fees:</strong>
											@if($course->online_fees)
												<span style="font-size: 18px; color: #007bff; font-weight: bold;">
													{{ $course->formatted_online_fees }}
												</span>
											@else
												<span class="text-muted">Free</span>
											@endif
										</div>
									</div>

									<!-- Offline Fees -->
									<div class="col-12 mb-2">
										<div class="alert alert-warning mb-2">
											<strong>Offline Fees:</strong>
											@if($course->offline_fees)
												<span style="font-size: 18px; color: #ff9800; font-weight: bold;">
													{{ $course->formatted_offline_fees }}
												</span>
											@else
												<span class="text-muted">Free</span>
											@endif
										</div>
									</div>

									<!-- General Fees -->
									<div class="col-12 mb-3">
										<div class="alert alert-secondary mb-2">
											<strong>General Fees:</strong>
											@if($course->fees)
												<span style="font-size: 18px; color: #6c757d; font-weight: bold;">
													{{ $course->fees ? '₹' . number_format($course->fees, 0, '.', ',') : 'Free' }}
												</span>
											@else
												<span class="text-muted">Free</span>
											@endif
										</div>
									</div>
								</div>

								<!-- Action Buttons -->
								<div class="btn-group btn-group-sm w-100" role="group">
									<a href="{{ route('admin.job-guarantee-course.show', $course->id) }}" 
										class="btn btn-info" title="View Details">
										<i class="fas fa-eye"></i> View
									</a>
									<a href="{{ route('admin.job-guarantee-course.edit', $course->id) }}" 
										class="btn btn-warning" title="Edit">
										<i class="fas fa-edit"></i> Edit
									</a>
									<form action="{{ route('admin.job-guarantee-course.destroy', $course->id) }}" 
										method="POST" style="display:inline; flex: 1;">
										@csrf
										@method('DELETE')
										<button type="submit" class="btn btn-danger btn-sm w-100" 
											onclick="return confirm('Are you sure?')" title="Delete">
											<i class="fas fa-trash"></i> Delete
										</button>
									</form>
								</div>
							</div>
						</div>
					</div>
				</div>
			@empty
				<div class="card card-danger">
					<div class="card-header">
						<h3 class="card-title">No Courses Found</h3>
					</div>
					<div class="card-body text-center py-5">
						<p class="text-muted mb-3">No job guarantee courses available.</p>
						<a href="{{ route('admin.job-guarantee-course.create') }}" class="btn btn-primary">
							<i class="fas fa-plus"></i> Create First Course
						</a>
					</div>
				</div>
			@endforelse

			<!-- Pagination -->
			@if($courses->hasPages())
				<div class="d-flex justify-content-center mt-4">
					{{ $courses->links() }}
				</div>
			@endif
		</div>
	</div>
</div>

<style>
	.card-header.bg-primary {
		background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
	}
	.card-outline.card-primary:hover {
		box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15) !important;
	}
	.card-outline.card-primary {
		border-top: 3px solid #667eea;
	}
</style>
@endsection
