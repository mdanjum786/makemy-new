
@extends('admin.layouts.master-layouts')
@section('title', 'config')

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
	<h5>Config</h5>
	
	</div>

<hr>



<form class="form" id="add-amenity-form">
	@csrf
	<div class="form-group">
		<div class="form-row">
			<div class="col error-parent">
				<label>Banner Image</label>
				<input type="file" name="banner_image" class="form-control" accept="image/*">
				<div class="error-msg"></div>
        <div>
            <img src="{{url('assets/images')}}/{{$config->banner_image ?? '' }}" width="200">
        </div>
			</div>
			
		</div>
	</div>
  <div class="form-group">
    <div class="form-row">
      <div class="col error-parent">
        <label>logo</label>
        <input type="file" name="logo" class="form-control" accept="image/*">
        <div class="error-msg"></div>
         <div>
            <img src="{{url('assets/images')}}/{{$config->logo ?? '' }}" width="200">
        </div>
      </div>
      
    </div>
  </div>
    <div class="form-group">
    <div class="form-row">
      <div class="col error-parent">
        <label>footer logo</label>
        <input type="file" name="footer_logo" class="form-control" accept="image/*">
        <div class="error-msg"></div>
         <div>
            <img src="{{url('assets/images')}}/{{$config->footer_logo ?? '' }}" width="200">
        </div>
      </div>
      
    </div>
  </div>
	<div class="form-group">
		<div class="form-row">
			<div class="col error-parent">
				<label>fav Icon</label>
				<input type="file"  name="fav_icon" id="fileInput" class="form-control"  accept="image/*">
				<div id="preview">
          <img src="{{url('assets/images')}}/{{$config->fav_icon ?? '' }}" width="200">    
        </div>
				<div class="error-msg"></div>
			</div>
			
		</div>
	</div>

<!--   <div class="form-group">
    <div class="form-row">
      <div class="col error-parent">
        <label>Email</label>
        <input type="text" name="email" id="fileInput" class="form-control"  placeholder="Email">
        <div id="preview">Image Preview</div>
        <div class="error-msg"></div>
      </div>
      
    </div>
  </div> -->


  <div class="form-group">
    <div class="form-row">
      <div class="col error-parent">
        <label>Phone No</label>
        <input type="text" name="phone_no" id="phone_no" class="form-control"  placeholder="Phone No" value="{{$config->phone_no ?? '' }}">
        <!-- <div id="preview">Image Preview</div> -->
        <div class="error-msg"></div>
      </div>
      
    </div>
  </div>

  <div class="form-group">
    <div class="form-row">
      <div class="col error-parent">
        <label>Whatsapp no</label>
        <input type="text" name="whatsapp_no" id="whatsapp_no" class="form-control"  placeholder="Whatsapp no" value="{{$config->whatsapp_no ?? '' }}">
        <!-- <div id="preview">Image Preview</div> -->
        <div class="error-msg"></div>
      </div>
      
    </div>
  </div>
  <div class="form-group">
    <div class="form-row">
      <div class="col error-parent">
        <label>Email</label>
        <input type="text" name="email" id="email" class="form-control"  placeholder="Email" value="{{$config->email ?? '' }}">
        <!-- <div id="preview">Image Preview</div> -->
        <div class="error-msg"></div>
      </div>
      
    </div>
  </div>

   <div class="form-group">
    <div class="form-row">
      <div class="col error-parent">
        <label>Address</label>
        <input type="text" name="address" id="address" class="form-control"  placeholder="Address" value="{{$config->address ?? '' }}">
        <!-- <div id="preview">Image Preview</div> -->
        <div class="error-msg"></div>
      </div>
      
    </div>
  </div>

    <div class="form-group">
    <div class="form-row">
      <div class="col error-parent">
        <label>About Us</label>
        <textarea name="about_us" id="about-us" class="form-control" placeholder="About us" rows="5">{{$config->about_us ?? '' }}</textarea>
        <!-- <div id="preview">Image Preview</div> -->
        <div class="error-msg"></div>
      </div>
      
    </div>
  </div>

  <div class="form-group">
    <div class="form-row">
      <div class="col error-parent">
        <label>Footer About Us</label>
        <textarea name="about_us_footer" id="about-us-footer" class="form-control" placeholder="About us" rows="5">{{$config->about_us_footer ?? '' }}</textarea>
        <div class="error-msg"></div>
      </div>
    </div>
  </div>

  <hr>
  <h5>Site / Razorpay Settings</h5>

  <div class="form-group">
    <div class="form-row">
      <div class="col error-parent">
        <label>Site Name</label>
        <input type="text" name="site_name" class="form-control" placeholder="MakeMyCareers" value="{{$config->site_name ?? ''}}">
        <div class="error-msg"></div>
      </div>
    </div>
  </div>

  <div class="form-group">
    <div class="form-row">
      <div class="col error-parent">
        <label>Razorpay Key ID <small class="text-muted">(from Razorpay Dashboard → Settings → API Keys)</small></label>
        <input type="text" name="razorpay_key_id" class="form-control" placeholder="rzp_live_XXXXXXXXXX" value="{{$config->razorpay_key_id ?? ''}}">
        <div class="error-msg"></div>
      </div>
    </div>
  </div>

  <div class="form-group">
    <div class="form-row">
      <div class="col error-parent">
        <label>Razorpay Key Secret <small class="text-muted">(keep this confidential)</small></label>
        <input type="password" name="razorpay_key_secret" class="form-control" placeholder="••••••••••••" value="{{$config->razorpay_key_secret ?? ''}}">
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
</form>
@endSection();
@push('custom-scripts')
   
   <script type="text/javascript">
   	$(function(){

      $('#about-us').summernote({
        height:300
      });
   		
   		$(document).on('submit', '#add-amenity-form', function(e){
   			e.preventDefault();
   			var formData = new FormData(this);
			let _this = $(this);
   			$.ajax({
   				type:'POST',
   				url : "{{route('admin.config-update')}}",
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
   						//$('#add-amenity-form')[0].reset();
						//$('#preview').html('Image Preview')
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