@extends('admin.layouts.master-layouts')
@section('title', 'Course Curriculum List')

@section('content')
<style type="text/css">
	.error-msg{
		color:red;
		font-weight: 500;
	}
</style>

	<div style="display:flex;justify-content: space-between;">
		<h5>Course Curriculum List</h5>
		@if($course)
			<a href="{{route('admin.course-curriculum.create', ['course_id' => $course->id])}}" class="btn btn-primary">Add Curriculum for {{$course->name}}</a>
		@else
			<a href="{{route('admin.course-curriculum.create')}}" class="btn btn-primary">Add Curriculum</a>
		@endif
	</div>

	@if($course)
		<div class="alert alert-info">
			<strong>Course:</strong> {{$course->name}}
		</div>
	@endif

<hr>

<table class="table table-striped" id="curriculum-list">
    <thead>
        <tr>
            <th>No</th>
            <th>Title</th>
            <th>Description</th>
            <th>Course</th>
            <th>Sort Order</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @if(count($curriculums))
            @php
                $i = 1;
            @endphp
            @foreach($curriculums as $curriculum)
           <tr>
                <td>{{$i++}}</td>
                <td>{{$curriculum->title}}</td>
                <td>{{Str::limit($curriculum->description, 50)}}</td>
                <td>{{$curriculum->course->name ?? 'N/A'}}</td>
                <td>{{$curriculum->sort_order}}</td>
                <td class="status-text">{{$curriculum->is_active ? 'Active' : 'Inactive'}}</td>
                <td>
					<a href="{{route('admin.course-curriculum.show', $curriculum->id)}}" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a>
					<a href="{{route('admin.course-curriculum.edit', $curriculum->id)}}" class="btn btn-sm btn-primary"><i class="fas fa-edit"></i></a>
					<a href="javascript:void(0);" class="btn btn-sm btn-danger delete-curriculum" data-id="{{$curriculum->id}}"><i class="fas fa-trash"></i></a>
					<a href="javascript:void(0);" class="btn btn-sm btn-warning change-status" data-id="{{$curriculum->id}}"><i class="fas fa-solid {{$curriculum->is_active ? 'fa-toggle-on' : 'fa-toggle-off'}}"></i></a>
				</td>
           </tr>
           @endforeach
        @else
            <tr>
                <td colspan="7" class="text-center">No curriculum found</td>
            </tr>
        @endif
    </tbody>
</table>

{{ $curriculums->links() }}

@endSection();

@push('custom-scripts')
   
   <script type="text/javascript">
   	$(function(){
      
      // Delete individual curriculum
      $(document).on('click', '.delete-curriculum', function() {
          let id = $(this).data('id');
          let _this = $(this);
          
          Swal.fire({
              title: "Confirm Delete",
              text: "Are you sure you want to delete this curriculum? This action cannot be undone!",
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
                      url: "{{ route('admin.course-curriculum.destroy', '') }}/" + id,
                      success: function(res) {
                          if (res.status) {
                              Swal.fire({
                                  icon: "success",
                                  title: "Success",
                                  text: res.msg,
                              }).then(() => {
                                  _this.closest('tr').remove();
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
                              text: "An error occurred while deleting the curriculum",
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
          url:"{{route('admin.course-curriculum.update-status')}}",
          data:{id:id},
          success:function(res){
            if(res.status){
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
            });

          }
        });
      });

   		$('#curriculum-list').DataTable();
   	

   	});

   </script>
@endpush
