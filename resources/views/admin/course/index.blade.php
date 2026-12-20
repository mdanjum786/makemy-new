
@extends('admin.layouts.master-layouts')
@section('title', 'Course List')

@section('content')
<style type="text/css">
	.error-msg{
		color:red;
		font-weight: 500;
	}
</style>

	<div style="display:flex;justify-content: space-between;">
	<h5>Course List</h5>
	<a href="{{route('admin.course.add')}}" class="btn btn-primary">Add Course</a>
	</div>

<hr>

<!-- Bulk Actions -->
<div class="row mb-3">
    <div class="col-md-6">
        <div class="form-group">
            <select id="bulk-action" class="form-control">
                <option value="">Select Action</option>
                <option value="activate">Activate</option>
                <option value="deactivate">Deactivate</option>
                <option value="delete">Delete</option>
            </select>
        </div>
    </div>
    <div class="col-md-6">
        <button type="button" id="apply-bulk-action" class="btn btn-secondary">Apply Action</button>
    </div>
</div>

<table class="table table-striped" id="category-list">
    <thead>
        <tr>
            <th><input type="checkbox" id="select-all"></th>
            <th>No</th>
            <th>Name</th>
            <th>Category</th>
            <th>Slug</th>
            <th>Feature</th>
            <th>Trending</th>
            <th>Image</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @if(count($list))
            @php
                $i = 1;
            @endphp
            @foreach($list as $row)
           <tr>
                <td><input type="checkbox" class="course-checkbox" value="{{$row['id']}}"></td>
                <td>{{$i++}}</td>
                <td>{{$row['name'] ?? '' }}</td>
                <td>{{$row['category']['name'] ?? '' }}</td>
                <td>{{$row['slug'] ?? '' }}</td>
                <td>{{$row['feature'] == 1 ? 'Feature'  : ''}}</td>
                <td>{{$row['trending'] == 1 ? 'Trending' : '' }}</td>
                <td><img src="{{url('assets/images/course')}}/{{$row['feature_image']}}" alt="" width="50"></td>
                <td class="status-text">{{($row['status'] == 1) ? 'Active'  : 'Inactive' }}</td>
                <td>
					<a href="{{url('admin/course/edit')}}/{{$row['id']}}" class="btn btn-sm btn-primary"><i class="fas fa-edit"></i></a>
					<a href="javascript:void(0);" class="btn btn-sm btn-danger delete-course" data-id="{{$row['id']}}"><i class="fas fa-trash"></i></a>
					<a href="javascript:void(0);" class="btn btn-sm btn-info change-status" data-id="{{$row['id']}}"><i class="fas fa-solid {{$row['status'] == 1 ? 'fa-toggle-on' : 'fa-toggle-off'}}"></i></a>
				</td>
           </tr>
           @endforeach
        @endif
    </tbody>

</table>
@endSection();
@push('custom-scripts')
   
   <script type="text/javascript">
   	$(function(){
      // Select all functionality
      $('#select-all').on('change', function() {
          $('.course-checkbox').prop('checked', $(this).prop('checked'));
      });
      
      // Individual checkbox change
      $(document).on('change', '.course-checkbox', function() {
          if (!$(this).prop('checked')) {
              $('#select-all').prop('checked', false);
          } else {
              // Check if all checkboxes are checked
              let allChecked = true;
              $('.course-checkbox').each(function() {
                  if (!$(this).prop('checked')) {
                      allChecked = false;
                      return false;
                  }
              });
              $('#select-all').prop('checked', allChecked);
          }
      });
      
      // Bulk action functionality
      $('#apply-bulk-action').on('click', function() {
          let action = $('#bulk-action').val();
          let selectedIds = [];
          
          $('.course-checkbox:checked').each(function() {
              selectedIds.push($(this).val());
          });
          
          if (!action) {
              Swal.fire({
                  icon: "warning",
                  title: "Warning",
                  text: "Please select an action",
              });
              return;
          }
          
          if (selectedIds.length === 0) {
              Swal.fire({
                  icon: "warning",
                  title: "Warning",
                  text: "Please select at least one course",
              });
              return;
          }
          
          let confirmMessage = "Are you sure you want to " + action + " the selected courses?";
          if (action === 'delete') {
              confirmMessage = "Are you sure you want to delete the selected courses? This action cannot be undone!";
          }
          
          Swal.fire({
              title: "Confirm Action",
              text: confirmMessage,
              icon: "warning",
              showCancelButton: true,
              confirmButtonColor: "#3085d6",
              cancelButtonColor: "#d33",
              confirmButtonText: "Yes, proceed!"
          }).then((result) => {
              if (result.isConfirmed) {
                  $.ajaxSetup({
                      headers: {
                          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                      }
                  });
                  
                  $.ajax({
                      type: 'POST',
                      url: "{{ route('admin.course.bulk-action') }}",
                      data: {
                          action: action,
                          course_ids: selectedIds
                      },
                      success: function(res) {
                          if (res.status) {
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
                      },
                      error: function() {
                          Swal.fire({
                              icon: "error",
                              title: "Error",
                              text: "An error occurred while processing the request",
                          });
                      }
                  });
              }
          });
      });
      
      // Delete individual course
      $(document).on('click', '.delete-course', function() {
          let id = $(this).data('id');
          let _this = $(this);
          
          Swal.fire({
              title: "Confirm Delete",
              text: "Are you sure you want to delete this course? This action cannot be undone!",
              icon: "warning",
              showCancelButton: true,
              confirmButtonColor: "#d33",
              cancelButtonColor: "#3085d6",
              confirmButtonText: "Yes, delete it!"
          }).then((result) => {
              if (result.isConfirmed) {
                  $.ajaxSetup({
                      headers: {
                          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                      }
                  });
                  
                  $.ajax({
                      type: 'DELETE',
                      url: "{{ route('admin.course.destroy', '') }}/" + id,
                      success: function(res) {
                          if (res.status) {
                              Swal.fire({
                                  icon: "success",
                                  title: "Success",
                                  text: res.msg,
                              }).then(() => {
                                  _this.closest('tr').remove();
                                  // Refresh the page to update numbering
                                  location.reload();
                              });
                          } else {
                              Swal.fire({
                                  icon: "error",
                                  title: "Error",
                                  text: res.msg,
                              });
                          }
                      },
                      error: function() {
                          Swal.fire({
                              icon: "error",
                              title: "Error",
                              text: "An error occurred while deleting the course",
                          });
                      }
                  });
              }
          });
      });
      
      // Change status functionality
      $(document).on('click', '.change-status',function(){
        let id = $(this).data('id');
        let _this = $(this);
        $.ajaxSetup({
              headers: {
                  'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              }
          });
        $.ajax({
          type:'POST',
          url:"{{route('admin.update-course-status')}}",
          data:{id:id},
          success:function(res){
            if(res.p_status){
              _this.find('i').removeClass('fa-toggle-off')
              _this.find('i').addClass('fa-toggle-on')
              _this.closest('tr').find('.status-text').text('Active')
            }else{
               _this.find('i').removeClass('fa-toggle-on')
              _this.find('i').addClass('fa-toggle-off')
              _this.closest('tr').find('.status-text').text('Inactive')
            }
                Swal.fire({
              icon: "success",
              title: "Success",
              text: res.msg,
             // footer: '<a href="#">Why do I have this issue?</a>'
            });

          }
        });
      });

   		$('#category-list').DataTable();
   	

   	});

   </script>
@endpush