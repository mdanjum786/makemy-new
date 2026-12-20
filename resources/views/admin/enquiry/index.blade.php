@extends('admin.layouts.master-layouts')
@section('title', 'Enquiry List')

@section('content')
<style type="text/css">
	.error-msg{
		color:red;
		font-weight: 500;
	}
</style>

	<div style="display:flex;justify-content: space-between;">
	<h5>Enquiry List</h5>
	</div>

<hr>

<div class="table-responsive">
    <table class="table table-bordered table-striped" id="enquiry-list">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                        <th>Contact No</th>
                <th>Subject</th>
                <th>Course Interest</th>
                <th>Type</th>
                <th>Status</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($enquiries as $enquiry)
            <tr>
                <td>{{ $enquiry->id }}</td>
                <td>{{ $enquiry->name }}</td>
                <td>{{ $enquiry->email }}</td>
                            <td>{{ $enquiry->contact_no ?? 'N/A' }}</td>
                <td>{{ Str::limit($enquiry->subject ?? 'N/A', 30) }}</td>
                <td>{{ Str::limit($enquiry->course_interest ?? 'N/A', 20) }}</td>
                <td>
                    <span class="badge badge-{{ $enquiry->enquiry_type == 'course' ? 'primary' : ($enquiry->enquiry_type == 'technical' ? 'warning' : 'info') }}">
                        {{ ucfirst($enquiry->enquiry_type ?? 'general') }}
                    </span>
                </td>
                <td>
                    <select class="form-control status-select" data-id="{{ $enquiry->id }}">
                        <option value="pending" {{ $enquiry->status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="contacted" {{ $enquiry->status == 'contacted' ? 'selected' : '' }}>Contacted</option>
                        <option value="resolved" {{ $enquiry->status == 'resolved' ? 'selected' : '' }}>Resolved</option>
                        <option value="rejected" {{ $enquiry->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>
                </td>
                <td>{{ $enquiry->created_at->format('M d, Y H:i') }}</td>
                <td>
                    <a href="{{ route('admin.enquiry.show', $enquiry->id) }}" class="btn btn-sm btn-info">
                        <i class="fas fa-eye"></i> View
                    </a>
                    <button type="button" class="btn btn-sm btn-danger delete-enquiry" data-id="{{ $enquiry->id }}">
                        <i class="fas fa-trash"></i> Delete
                    </button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('assets/plugins/sweetalert2/sweetalert2.min.js') }}"></script>

<script>
$(function() {
    // Initialize DataTable
    $('#enquiry-list').DataTable({
        "responsive": true,
        "autoWidth": false,
        "order": [[0, "desc"]]
    });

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
                                location.reload();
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
