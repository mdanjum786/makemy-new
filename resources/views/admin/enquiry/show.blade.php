@extends('admin.layouts.master-layouts')
@section('title', 'Enquiry Details')

@section('content')
<style type="text/css">
	.error-msg{
		color:red;
		font-weight: 500;
	}
</style>

	<div style="display:flex;justify-content: space-between;">
	<h5>Enquiry Details</h5>
	<a href="{{ route('admin.enquiry.list') }}" class="btn btn-primary">Back to List</a>
	</div>

<hr>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Enquiry Information</h3>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th width="150">ID:</th>
                        <td>{{ $enquiry->id }}</td>
                    </tr>
                    <tr>
                        <th>Name:</th>
                        <td>{{ $enquiry->name }}</td>
                    </tr>
                    <tr>
                        <th>Email:</th>
                        <td>{{ $enquiry->email }}</td>
                    </tr>
                    <tr>
                        <th>Contact No:</th>
                        <td>{{ $enquiry->contact_no ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Subject:</th>
                        <td>{{ $enquiry->subject ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Course Interest:</th>
                        <td>{{ $enquiry->course_interest ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Enquiry Type:</th>
                        <td>
                            <span class="badge badge-{{ $enquiry->enquiry_type == 'course' ? 'primary' : ($enquiry->enquiry_type == 'technical' ? 'warning' : 'info') }}">
                                {{ ucfirst($enquiry->enquiry_type ?? 'general') }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Priority:</th>
                        <td>
                            <span class="badge badge-{{ $enquiry->priority == 'high' ? 'danger' : ($enquiry->priority == 'medium' ? 'warning' : 'success') }}">
                                {{ ucfirst($enquiry->priority ?? 'low') }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Status:</th>
                        <td>
                            <select class="form-control status-select" data-id="{{ $enquiry->id }}">
                                <option value="pending" {{ $enquiry->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="contacted" {{ $enquiry->status == 'contacted' ? 'selected' : '' }}>Contacted</option>
                                <option value="resolved" {{ $enquiry->status == 'resolved' ? 'selected' : '' }}>Resolved</option>
                                <option value="rejected" {{ $enquiry->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <th>Date:</th>
                        <td>{{ $enquiry->created_at->format('M d, Y H:i:s') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Actions</h3>
            </div>
            <div class="card-body">
                <button type="button" class="btn btn-danger btn-block delete-enquiry" data-id="{{ $enquiry->id }}">
                    <i class="fas fa-trash"></i> Delete Enquiry
                </button>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Message</h3>
            </div>
            <div class="card-body">
                <div class="well">
                    {{ $enquiry->message ?? $enquiry->msg ?? 'No message provided' }}
                </div>
            </div>
        </div>
    </div>
</div>

@if($enquiry->user)
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">User Information</h3>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th width="150">User ID:</th>
                        <td>{{ $enquiry->user->id }}</td>
                    </tr>
                    <tr>
                        <th>Name:</th>
                        <td>{{ $enquiry->user->name }}</td>
                    </tr>
                    <tr>
                        <th>Email:</th>
                        <td>{{ $enquiry->user->email }}</td>
                    </tr>
                    <tr>
                        <th>Username:</th>
                        <td>{{ $enquiry->user->username }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script src="{{ asset('assets/plugins/sweetalert2/sweetalert2.min.js') }}"></script>

<script>
$(function() {
    // Status update
    $(document).on('change', '.status-select', function() {
        var enquiryId = $(this).data('id');
        var status = $(this).val();
        var _this = $(this);

        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: '{{ route("admin.enquiry.update-status") }}',
            type: 'POST',
            data: {
                id: enquiryId,
                status: status
            },
            beforeSend: function() {
                _this.prop('disabled', true);
            },
            success: function(res) {
                if(res.status) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: res.msg,
                        showConfirmButton: false,
                        timer: 1500
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: res.msg
                    });
                }
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Something went wrong!'
                });
            },
            complete: function() {
                _this.prop('disabled', false);
            }
        });
    });

    // Delete enquiry
    $(document).on('click', '.delete-enquiry', function() {
        var enquiryId = $(this).data('id');
        
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: '/admin/enquiry/' + enquiryId,
                    type: 'DELETE',
                    success: function(res) {
                        if(res.status) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: res.msg,
                                showConfirmButton: false,
                                timer: 1500
                            }).then(() => {
                                window.location.href = '{{ route("admin.enquiry.list") }}';
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error!',
                                text: res.msg
                            });
                        }
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: 'Something went wrong!'
                        });
                    }
                });
            }
        });
    });
});
</script>
@endpush
