@extends('admin.layouts.master-layouts')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">User Management</h3>
                <div class="card-tools">
                    <a href="{{route('admin.user.add')}}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> Add New User
                    </a>
                </div>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show">
                        {{ session('error') }}
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                    </div>
                @endif
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session('success') }}
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                    </div>
                @endif

                <table id="userTable" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Avatar</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Username</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Created At</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        <tr>
                            <td>{{$user->id}}</td>
                            <td>
                                @if($user->avatar)
                                    <img src="{{asset('assets/images/users/'.$user->avatar)}}" alt="Avatar" class="img-circle" style="width: 40px; height: 40px;">
                                @else
                                    <img src="{{asset('assets/dist/img/user2-160x160.jpg')}}" alt="Avatar" class="img-circle" style="width: 40px; height: 40px;">
                                @endif
                            </td>
                            <td>{{$user->name}}</td>
                            <td>{{$user->email}}</td>
                            <td>{{$user->username}}</td>
                            <td>
                                @if($user->role_id == 1)
                                    <span class="badge badge-danger">Admin</span>
                                @elseif($user->role_id == 2)
                                    <span class="badge badge-primary">Front User</span>
                                @elseif($user->role_id == 3)
                                    <span class="badge badge-success">Instructor</span>
                                @endif
                            </td>
                            <td>
                                <button type="button" class="btn btn-sm btn-{{$user->status ? 'success' : 'danger'}} update-status"
                                        data-id="{{$user->id}}" data-status="{{$user->status}}">
                                    {{$user->status ? 'Active' : 'Inactive'}}
                                </button>
                            </td>
                            <td>{{$user->created_at->format('d M Y')}}</td>
                            <td>
                                <a href="{{route('admin.user.edit', $user->id)}}" class="btn btn-info btn-sm" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <div class="btn-group">
                                    <button type="button" class="btn btn-primary btn-sm dropdown-toggle" data-toggle="dropdown" title="Generate HR document">
                                        <i class="fas fa-file-signature"></i>
                                    </button>
                                    <div class="dropdown-menu">
                                        @foreach(\App\Models\HrDocument::TYPES as $docType => $docLabel)
                                            <a class="dropdown-item" href="{{ route('admin.hr-document.create', ['type' => $docType, 'user_id' => $user->id]) }}">{{ $docLabel }}</a>
                                        @endforeach
                                    </div>
                                </div>
                                @if($user->role_id != 1)
                                <button type="button" class="btn btn-warning btn-sm login-as-user"
                                        data-id="{{$user->id}}" data-name="{{$user->name}}" title="Login as this user">
                                    <i class="fas fa-sign-in-alt"></i>
                                </button>
                                <button type="button" class="btn btn-danger btn-sm delete-user" data-id="{{$user->id}}" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <!-- /.card-body -->
        </div>
        <!-- /.card -->
    </div>
    <!-- /.col -->
</div>
<!-- /.row -->
@endsection

{{-- Hidden form used to POST the login-as and return-to-admin actions --}}
<form id="impersonateForm" method="POST" style="display:none;">
    @csrf
</form>

@push('custom-scripts')
<script>
$(document).ready(function() {
    $('#userTable').DataTable({
        "responsive": true,
        "lengthChange": false,
        "autoWidth": false,
        "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
    }).buttons().container().appendTo('#userTable_wrapper .col-md-6:eq(0)');

    // Update status
    $(document).on('click', '.update-status', function() {
        let userId = $(this).data('id');
        let _this = $(this);
        
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: '{{route("admin.user.update-status")}}',
            type: 'POST',
            data: {id: userId},
            success: function(res) {
                if(res.status) {
                    Swal.fire({
                        icon: "success",
                        title: "Success",
                        text: res.msg,
                    });
                    
                    if(res.user_status) {
                        _this.removeClass('btn-danger').addClass('btn-success').text('Active');
                    } else {
                        _this.removeClass('btn-success').addClass('btn-danger').text('Inactive');
                    }
                }
            }
        });
    });

    // Login as user
    $(document).on('click', '.login-as-user', function() {
        const userId   = $(this).data('id');
        const userName = $(this).data('name');

        Swal.fire({
            title: 'Login as ' + userName + '?',
            html: 'You will be switched to the front-end as <strong>' + userName + '</strong>.<br>A <em>"Return to Admin"</em> bar will appear so you can come back.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#f39c12',
            cancelButtonColor:  '#6c757d',
            confirmButtonText:  '<i class="fas fa-sign-in-alt"></i> Yes, login as user',
            cancelButtonText:   'Cancel',
        }).then((result) => {
            if (result.isConfirmed) {
                const form = $('#impersonateForm');
                form.attr('action', '{{ route("admin.user.login-as", "") }}/' + userId);
                form.submit();
            }
        });
    });

    // Delete user
    $(document).on('click', '.delete-user', function() {
        let userId = $(this).data('id');
        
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
                    url: '{{route("admin.user.delete", "")}}/' + userId,
                    type: 'DELETE',
                    success: function(res) {
                        if(res.status) {
                            Swal.fire({
                                icon: "success",
                                title: "Success",
                                text: res.msg,
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire({
                                icon: "error",
                                title: "Error",
                                text: res.msg,
                            });
                        }
                    }
                });
            }
        });
    });
});
</script>
@endpush
