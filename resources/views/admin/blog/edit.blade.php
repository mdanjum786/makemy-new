
@extends('admin.layouts.master-layouts')
@section('title', 'Edit Blog')

@section('content')
<style type="text/css">
	.error-msg{
		color:red;
		font-weight: 500;
	}
    .img-preview {
        display: flex;
         
            margin: 10px;
        }
        .remove-icon {
            cursor: pointer;
            color: red;
            margin-left: 10px;
        }
</style>
<style>
        #preview {
            width: 200px;
            height: 200px;
            border: 2px dashed #ccc;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: 10px;
        }
        img {
            max-width: 100%;
            max-height: 100%;
        }
    </style>
	<div style="display:flex;justify-content: space-between;">
	<h5>Edit Blog</h5>
	<a href="{{route('admin.blog.list')}}" class="btn btn-primary">View Blog</a>
	</div>

<hr>

<form class="form" id="add-property-form">
	@csrf
	<div class="form-group">
		<div class="form-row">
			<div class="col error-parent">
				<label>Name</label>
				<input type="text" name="name" class="form-control" placeholder="Blog Name" value="{{$course['name'] ?? '' }}">
				<div class="error-msg"></div>
			</div>
			
		</div>
	</div>
    <div class="form-group">
		<div class="form-row">
			<div class="col error-parent">
				<label>Slug</label>
				<input type="text" name="slug" class="form-control" placeholder="Blog Slug" value="{{$course['slug'] ?? '' }}">
				<div class="error-msg"></div>
			</div>
			
		</div>
	</div>

        <div class="form-group">
        <div class="form-row">
            <div class="col error-parent">
                <label>Feature</label>
               <select name="feature" class="form-control">
                   <option value="1" {{$course['feature'] == 1 ? 'selected' : '' }}>Yes</option>
                   <option value="0" {{$course['feature'] == 0 ? 'selected' : '' }}>No</option>
               </select>
            </div>
           
            
        </div>
    </div>

    <div class="form-group">
		<div class="form-row">
			<div class="col error-parent">
				<label>Feature Image</label>
				<input type="file" name="feature_image" id="fileInput" class="form-control"  accept="image/*">
				<div id="preview"><img src="{{url('assets/images/blog')}}/{{$course['feature_image']}}"></div>
				<div class="error-msg"></div>
			</div>
			
		</div>
	</div>
	

    <div class="form-group">
		<div class="form-row">
			<div class="col error-parent">
                <label>blog Description</label>
                <textarea name="description" id="description" class="form-control" rows="5">{{$course['description'] ?? '' }}</textarea>
                <div class="error-msg"></div>
			</div>
		</div>
	</div>
<div class="form-group">
		<div class="form-row">
			<div class="col error-parent">
				<label> Status </label> 
				<select class="form-control" name="status">
					<option value="">Select Status</option>
					<option value="1" {{$course['status'] == 1 ? 'selected' : '' }}>Active</option>
					<option value="0" {{$course['status'] == 0 ? 'selected' :  '' }}>In Active</option>
				</select>
				<div class="error-msg"></div>
			</div>
		</div>
	</div>
    <div class="form-group">
		<div class="form-row">
			<div class="col error-parent">
				<label>Meta Title</label>
				<input type="text" name="meta_title" class="form-control" placeholder="Meta Title" value="{{$property['meta_title'] ?? '' }}">
				<div class="error-msg"></div>
			</div>
			
		</div>
	</div>
    <div class="form-group">
		<div class="form-row">
			<div class="col error-parent">
				<label>Meta Keywords</label>
				<input type="text" name="meta_keywords" class="form-control" placeholder="Meta Keywords" value="{{$course['meta_keywords'] ?? '' }}">
				<div class="error-msg"></div>
			</div>
			
		</div>
	</div>
    <div class="form-group">
		<div class="form-row">
			<div class="col error-parent">
				<label>Meta Description</label>
				<input type="text" name="meta_description" class="form-control" placeholder="Meta Description" value="{{$course['meta_description'] ?? '' }}">
				<div class="error-msg"></div>
			</div>
			
		</div>
	</div>



 



	<div class="form-group">
		<div class="form-row">
			<div class="col">
				<input type="submit" name="submit" value="Submit" class="btn btn-primary btn-submit">
			</div>
		</div>
	</div>
    
    <input type="hidden" name="id"   value="{{$course['id']}}" />
</form>
@endSection();
@push('custom-scripts')
   
   <script type="text/javascript">

    
$(document).ready(function() {
    $(document).on('input', '[name]', function(){
        $(this).closest('.error-parent').find('.error-msg').html('');
    });
    
});
   	$(function(){




   		$('#description').summernote({
            height:300,
            
        })
        
   		$(document).on('submit', '#add-property-form', function(e){
   			e.preventDefault();
   			var formData = new FormData(this);
			let _this = $(this);
   			$.ajax({
   				type:'POST',
   				url : "{{route('admin.blog.update')}}",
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
   						// $('#add-property-form')[0].reset();
						// $('#preview').html('Image Preview')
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