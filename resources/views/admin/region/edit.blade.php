
@extends('admin.layouts.master-layouts')
@section('title', 'Edit Location')

@section('content')
<style type="text/css">
	.error-msg{
		color:red;
		font-weight: 500;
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
	<h5>Edit Region</h5>

    <div style="display:flex;">
    <a href="{{route('admin.region.add')}}" style="margin-right:10px" class="btn btn-primary">Add Region</a>
    <a href="{{route('admin.region.list')}}" class="btn btn-primary">View Region</a>
    </div>
	
	</div>

<hr>

<form class="form" id="add-region-form">
	@csrf
	<div class="form-group">
		<div class="form-row">
			<div class="col error-parent">
				<label>Region</label>
				<input type="text" name="name" class="form-control" placeholder="region Name" value="{{$region['name'] ?? ''}}">
				<div class="error-msg"></div>
			</div>
			
		</div>
	</div>
    <div class="form-group">
		<div class="form-row">
			<div class="col error-parent">
				<label>Location</label>
				<select name="location_id" id="location_id" class="form-control">
                    <option value="">Select Location</option>
                    @if(count($locations))
                    @foreach($locations as $location)
                    <option value="{{$location['id']}}" {{$location['id'] == $region['location_id'] ? 'selected' : '' }}>{{$location['name']}}</option>
                    @endforeach
                    @endif
                   
                </select>
				<div class="error-msg"></div>
			</div>
			
		</div>
	</div>
    <div class="form-group">
		<div class="form-row">
			<div class="col error-parent">
				<label>Slug</label>
				<input type="text" name="slug" class="form-control" placeholder="Region Slug" value="{{$region['slug'] ?? '' }}">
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
					<option value="1" {{ ($region['status']  == 1) ? 'selected' : '' }}>Active</option>
					<option value="0" {{ ($region['status']  == 0) ? 'selected' : '' }} >In Active</option>
				</select>
				<div class="error-msg"></div>
			</div>
		</div>
	</div>
    <div class="form-group">
		<div class="form-row">
			<div class="col error-parent">
				<label>Meta Title</label>
				<input type="text" name="meta_title" class="form-control" placeholder="Meta Title" value="{{$region['meta_title'] ?? ''}}">
				<div class="error-msg"></div>
			</div>
			
		</div>
	</div>
    <div class="form-group">
		<div class="form-row">
			<div class="col error-parent">
				<label>Meta Keywords</label>
				<input type="text" name="meta_keywords" class="form-control" placeholder="Meta Keywords" value="{{$region['meta_keywords'] ?? ''}}">
				<div class="error-msg"></div>
			</div>
			
		</div>
	</div>
    <div class="form-group">
		<div class="form-row">
			<div class="col error-parent">
				<label>Meta Description</label>
				<input type="text" name="meta_description" class="form-control" placeholder="Meta Description" value="{{$region['meta_description'] ?? ''}}">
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
    <input type="hidden" name="id" value="{{$region['id']}}" />
    
</form>
@endSection();
@push('custom-scripts')
   
   <script type="text/javascript">
   	$(function(){
   		
   		$(document).on('submit', '#add-region-form', function(e){
   			e.preventDefault();
   			var formData = new FormData(this);
			let _this = $(this);
   			$.ajax({
   				type:'POST',
   				url : "{{route('admin.region.update')}}",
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

		  
   	});

   </script>
@endpush