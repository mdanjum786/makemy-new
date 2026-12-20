
@extends('admin.layouts.master-layouts')
@section('title', 'Add Slider')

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
	<h5>Add Slider</h5>
	<a href="{{route('admin.slider.list')}}" class="btn btn-primary">View Slider</a>
	</div>

<hr>

<form class="form" id="add-property-form">
	@csrf
	<div class="form-group">
		<div class="form-row">
			<div class="col error-parent">
				<label>title</label>
				<input type="text" name="title" class="form-control" placeholder="Slider title" value="{{$slider['title']}}">
				<div class="error-msg"></div>
			</div>
			<div class="col error-parent">
				<label>Sub title</label>
				<input type="text" name="sub_title" class="form-control" placeholder="Slider Sub title" value="{{$slider['sub_title']}}">
				<div class="error-msg"></div>
			</div>
		</div>
	</div>
    <div class="form-group">
		<div class="form-row">
			<div class="col error-parent">
				<label>Button Text</label>
				<input type="text" name="btn_text" class="form-control" placeholder="Button Text" value="{{$slider['btn_text']}}">
				<div class="error-msg"></div>
			</div>
			<div class="col error-parent">
				<label>Button Url</label>
				<input type="text" name="btn_url" class="form-control" placeholder="Button Url" value="{{$slider['btn_url']}}">
				<div class="error-msg"></div>
			</div>
			
		</div>
	</div>
    <!-- <div class="form-group">
		<div class="form-row">
			<div class="col error-parent">
				<label>Price</label>
				<input type="text" name="price" class="form-control" placeholder="Property Price">
				<div class="error-msg"></div>
			</div>
			
		</div>
	</div> -->

    
   
    <div class="form-group">
		<div class="form-row">
			<div class="col error-parent">
				<label> Image</label>
				<input type="file" name="image" id="fileInput" class="form-control"  accept="image/*">
				<div id="preview">
					<img src="{{url('assets/images/slider')}}/{{$slider['image']}}" alt="">
				</div>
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
					<option value="1" {{$slider['status'] == 1 ? 'selected' : '' }}>Active</option>
					<option value="0" {{$slider['status'] == 0 ? 'selected' : '' }}>In Active</option>
				</select>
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
    <input type="hidden" name="id"  id="id-location" value="{{$slider['id']}}" />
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







      
   		$(document).on('submit', '#add-property-form', function(e){
   			e.preventDefault();
   			var formData = new FormData(this);
			let _this = $(this);
   			$.ajax({
   				type:'POST',
   				url : "{{route('admin.slider.update')}}",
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
   						$('#add-property-form')[0].reset();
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