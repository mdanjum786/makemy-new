@extends('admin.layouts.master-layouts')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Add New User</h3>
                <div class="card-tools">
                    <a href="{{route('admin.user.list')}}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left"></i> Back to List
                    </a>
                </div>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                <form id="userForm" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">Full Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="name" name="name" placeholder="Enter full name">
                                <div class="error-msg"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="username">Username <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="username" name="username" placeholder="Enter username">
                                <div class="error-msg"></div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="email">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="email" name="email" placeholder="Enter email">
                                <div class="error-msg"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="role_id">Role <span class="text-danger">*</span></label>
                                <select class="form-control" id="role_id" name="role_id">
                                    <option value="">Select Role</option>
                                    <option value="1">Admin</option>
                                    <option value="2">Front User</option>
                                    <option value="3">Instructor</option>
                                </select>
                                <div class="error-msg"></div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="password">Password <span class="text-danger">*</span></label>
                                <input type="password" class="form-control" id="password" name="password" placeholder="Enter password">
                                <div class="error-msg"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="password_confirmation">Confirm Password <span class="text-danger">*</span></label>
                                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Confirm password">
                                <div class="error-msg"></div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="status">Status <span class="text-danger">*</span></label>
                                <select class="form-control" id="status" name="status">
                                    <option value="">Select Status</option>
                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                                <div class="error-msg"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="avatar">Avatar</label>
                                <input type="file" class="form-control" id="avatar" name="avatar" accept="image/*">
                                <div class="error-msg"></div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <div class="form-group">
                                <label for="bio">Bio</label>
                                <textarea class="form-control" id="bio" name="bio" rows="3" placeholder="Enter bio"></textarea>
                                <div class="error-msg"></div>
                            </div>
                        </div>
                    </div>


                      <div class="row">
                        <div class="col-4">
                            <div class="form-group">
                                <label for="company_link">Company Name</label>
                                <input class="form-control" type="text" id="company_link" name="company_name" placeholder="Enter Company Name">
                                <div class="error-msg"></div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="form-group">
                                <label for="profile_link">Profile Link</label>
                                <input type="text" class="form-control" id="profile_link" name="profile_link"  placeholder="Enter Profile Link">
                                <div class="error-msg"></div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="form-group">
                                <label for="home_page">Home Page</label>
                                <input type="hidden" name="home_page" value="0">
                                <input class="form-control" type="checkbox" id="home_page"  value= "1" name="home_page" >
                                <div class="error-msg"></div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">Create User</button>
                            <a href="{{route('admin.user.list')}}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </div>
                </form>
            </div>
            <!-- /.card-body -->
        </div>
        <!-- /.card -->
    </div>
    <!-- /.col -->
</div>
<!-- /.row -->
@endsection

@push('custom-scripts')
<script>
$(document).ready(function() {
    $('#userForm').on('submit', function(e) {
        e.preventDefault();
        
        let formData = new FormData(this);
        let _this = $(this);
        
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: '{{route("admin.user.store")}}',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            beforeSend: function() {
                _this.find('[type="submit"]').prop('disabled', true).text('Creating...');
            },
            success: function(res) {
                if(res.status) {
                    Swal.fire({
                        icon: "success",
                        title: "Success",
                        text: res.msg,
                    }).then(() => {
                        window.location.href = '{{route("admin.user.list")}}';
                    });
                } else {
                    Swal.fire({
                        icon: "error",
                        title: "Error",
                        text: res.msg,
                    });
                    
                    if(res.errors) {
                        $.each(res.errors, function(name, error) {
                            _this.find(`[name="${name}"]`)
                                .closest('.form-group')
                                .find('.error-msg').html(error[0]);
                        });
                    }
                }
            },
            complete: function() {
                _this.find('[type="submit"]').prop('disabled', false).text('Create User');
            }
        });
    });

    // Clear error messages on input
    $(document).on('input', '#userForm [name]', function() {
        $(this).closest('.form-group').find('.error-msg').html('');
    });
});
</script>
@endpush
