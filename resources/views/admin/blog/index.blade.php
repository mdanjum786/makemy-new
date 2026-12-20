@extends('admin.layouts.master-layouts')
@section('title', 'Blog List')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Blog Management</h3>
                <div class="card-tools">
                    <a href="{{route('admin.blog.add')}}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> Add New Blog
                    </a>
                </div>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                <table id="blogTable" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Title</th>
                            <th>Slug</th>
                            <th>Category</th>
                            <th>Author</th>
                            <th>Featured</th>
                            <th>Status</th>
                            <th>Created At</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(count($list))
                            @foreach($list as $row)
                            <tr>
                                <td>{{$row['id']}}</td>
                                <td>
                                    @if($row['feature_image'])
                                        <img src="{{asset('assets/images/blog/'.$row['feature_image'])}}" alt="Blog Image" class="img-circle" style="width: 40px; height: 40px; object-fit: cover;">
                                    @else
                                        <img src="{{asset('assets/dist/img/user2-160x160.jpg')}}" alt="No Image" class="img-circle" style="width: 40px; height: 40px;">
                                    @endif
                                </td>
                                <td>{{$row['name'] ?? ''}}</td>
                                <td>{{$row['slug'] ?? 'N/A'}}</td>
                                <td>
                                    @if(isset($row['category_id']))
                                        <span class="badge badge-info">Category {{$row['category_id']}}</span>
                                    @else
                                        <span class="badge badge-secondary">No Category</span>
                                    @endif
                                </td>
                                <td>
                                    @if(isset($row['user_id']))
                                        <span class="badge badge-primary">User {{$row['user_id']}}</span>
                                    @else
                                        <span class="badge badge-secondary">No Author</span>
                                    @endif
                                </td>
                                <td>
                                    @if($row['feature'] == 1)
                                        <span class="badge badge-success">Featured</span>
                                    @else
                                        <span class="badge badge-secondary">Normal</span>
                                    @endif
                                </td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-{{$row['status'] ? 'success' : 'danger'}} change-status" 
                                            data-id="{{$row['id']}}" data-status="{{$row['status']}}">
                                        {{$row['status'] ? 'Active' : 'Inactive'}}
                                    </button>
                                </td>
                                <td>{{date('d M Y', strtotime($row['created_at']))}}</td>
                                <td>
                                    <a href="{{route('admin.blog.edit', $row['id'])}}" class="btn btn-info btn-sm">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button type="button" class="btn btn-danger btn-sm delete-blog" data-id="{{$row['id']}}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        @endif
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

@push('custom-scripts')
<script>
$(document).ready(function() {
    $('#blogTable').DataTable({
        "responsive": true,
        "lengthChange": false,
        "autoWidth": false,
        "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
    }).buttons().container().appendTo('#blogTable_wrapper .col-md-6:eq(0)');

    // Update status
    $(document).on('click', '.change-status', function() {
        let blogId = $(this).data('id');
        let _this = $(this);
        
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: '{{route("admin.update-blog-status")}}',
            type: 'POST',
            data: {id: blogId},
            success: function(res) {
                if(res.status) {
                    Swal.fire({
                        icon: "success",
                        title: "Success",
                        text: res.msg,
                    });
                    
                    if(res.blog_status) {
                        _this.removeClass('btn-danger').addClass('btn-success').text('Active');
                    } else {
                        _this.removeClass('btn-success').addClass('btn-danger').text('Inactive');
                    }
                }
            }
        });
    });

    // Delete blog
    $(document).on('click', '.delete-blog', function() {
        let blogId = $(this).data('id');
        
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
                    url: '{{route("admin.blog.delete", "")}}/' + blogId,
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