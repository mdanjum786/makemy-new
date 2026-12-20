
@extends('admin.layouts.master-layouts')
@section('title', 'Developer List')

@section('content')
<style type="text/css">
	.error-msg{
		color:red;
		font-weight: 500;
	}
</style>

	<div style="display:flex;justify-content: space-between;">
	<h5>Category List</h5>
	<a href="{{route('admin.developer.add')}}" class="btn btn-primary">Add Developer</a>
	</div>

<hr>

<table class="table table-striped" id="category-list">
    <thead>
        <tr>
            <th>No</th>
            <th>Name</th>
            <th>Slug</th>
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
                <td>{{$i++}}</td>
                <td>{{$row['name'] ?? '' }}</td>
                <td>{{$row['slug'] ?? '' }}</td>
                <td><img src="{{url('assets/developer/category')}}/{{$row['image']}}" width="100" /></td>
                <td>{{($row['status'] == 1) ? 'Active'  : 'In Active' }}</td>
                <td>
                <a href="{{url('admin/developer/edit')}}/{{$row['id']}}"><i class="fas fa-edit"></i></a>
                    <a href="javascript:void(0);" style="color:red" data-id="{{$row['id']}}"><i class="fas fa-trash"></i></a>
                    <a href="javascript:void(0);" data-id="{{$row['id']}}"><i class="fas fa-solid fa-toggle-off"></i></a>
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
   		$('#category-list').DataTable();
   		$(document).on('submit', '#add-category-form', function(e){
   			e.preventDefault();
   			var formData = new FormData(this);
			let _this = $(this);
   			$.ajax({
   				type:'POST',
   				url : "{{route('admin.category.store')}}",
   				data: formData,
				cache: false,
				contentType: false,
				processData: false,
   				beforeSend:function(){
   					$('.btn-submit').prop('disabled', true);
   					$('.btn-submit').val('Please Wait...');
   				},
   				success:function(res){
   					//Swal.fire(res.msg);
   					if(res.status){
   						Swal.fire({
						  icon: "success",
						  title: "Success",
						  text: res.msg,
						 // footer: '<a href="#">Why do I have this issue?</a>'
						});
   						$('#add-category-form')[0].reset();
						$('#preview').html('Image Preview')
   					}else{
   						Swal.fire({
						  icon: "error",
						  title: "Oops...",
						  text: res.msg,
						 // footer: '<a href="#">Why do I have this issue?</a>'
						});
   						if(res.errors){
   							$.each(res.errors, function(name, error){
								console.log(name, error);
								_this.find(`[name="${name}"]`)
								.closest('.error-parent')
								.find('.error-msg').html(error[0]);
							});
   						}
   					}
   				},
   				complete:function(){
   					$('.btn-submit').prop('disabled', false);
   					$('.btn-submit').val('Submit');
   				}
   			});	
   		});

		   $('#fileInput').on('change', function(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    $('#preview').html('<img src="' + e.target.result + '" alt="Image Preview">');
                }
                reader.readAsDataURL(file);
            } else {
                $('#preview').html('Image Preview');
            }
        });
   	});

   </script>
@endpush