@extends('front.layouts.front-userdashboard-layout')
@section('content')

<style type="text/css">
	  #preview {
            width: 200px;
            height: 200px;
            border: 2px dashed #ccc;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: 10px;
        }
        #preview img {
            max-width: 100%;
            max-height: 100%;
        }
        .success{
        	color:green;
        	font-size: 13px;
        }
        .error{
        	color:red;
        	font-size: 13px;
        }
</style>
 <div class="dashborad-box mb-0 stat">
                            <h4 class="heading pt-0">Profile Update</h4>
                            <div class="section-inforamation">
                                <form class="profile-form" id="profile-form">
                                	@csrf
                                    <div class="row">
                                        <div class="col-sm-12 input-parent">
                                            <div class="form-group">
                                                <label>Full Name</label>
                                                <input type="text" class="form-control" placeholder="Enter your Full name" value="{{Auth::user()->name ?? '' }}" name="name">
                                            </div>
                                            <div class="input-error"></div>
                                        </div>
                                        <div class="col-sm-6 input-parent">
                                            <div class="form-group">
                                                <label>Email</label>
                                                <input type="text" class="form-control" placeholder="Enter your email name" value="{{Auth::user()->email ?? '' }}" readonly="">
                                            </div>
                                            <div class="input-error"></div>
                                        </div>
                                        <div class="col-sm-6 input-parent">
                                            <div class="form-group">
                                                <label>Username</label>
                                                <input type="text" class="form-control" placeholder="Enter your username name" value="{{Auth::user()->username ?? '' }}" readonly="">
                                            </div>
                                            <div class="input-error"></div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label>Contact No</label>
                                                <input type="text" class="form-control" placeholder="Contact No" value="{{Auth::user()->contact_no ?? '' }}" name="contact_no">
                                            </div>
                                            <div class="input-error"></div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label>Whatsapp no</label>
                                                <input type="text" class="form-control" placeholder="Whatsapp No" value="{{Auth::user()->whatsapp_no ?? '' }}" name="whatsapp_no">
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <label>Profile Image</label>
                                                <input type="file" name="profile_image" class="form-control" accept=".jpg, .jpeg, .png, .gif, .svg" id="imageInput">
                                            </div>
                                            <div id="preview">
                                            	@if(!empty(Auth::user()->profile_image))
                                            	<img src="{{url('assets/images/profile')}}/{{Auth::user()->profile_image}}">
                                            	@endif
                                            </div>
                                        </div>
                                        <!-- <div class="col-lg-12">
                                            <div class="form-group">
                                                <label>About Yourself</label>
                                                <textarea name="address" class="form-control" placeholder="Write about userself"></textarea>
                                            </div>
                                        </div> -->
                                    </div>
                                    <div class="password-section">
                                        <h6>Update Password</h6>
                                        <div class="row">
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label>New Password</label>
                                                    <input type="password" class="form-control" placeholder="Write new password" name="password" id="password">
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label>Repeat Password</label>
                                                    <input type="password" class="form-control" placeholder="Write same password again" name="confirm_password" id="confirm_password">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-outline-light btn-lg mt-2">Submit</button>
                                    <div class="mt-2">
                                    	<div class="res-msg"></div>
                                    </div>
                                </form>
                            </div>
                        </div>
@endsection
@push('scripts')
<script type="text/javascript">
	$(function(){

		$('#imageInput').on('change', function() {
    
    const files = this.files;
    for (let i = 0; i < files.length; i++) {
        const reader = new FileReader();
        reader.onload = function(e) {
            $('#preview').html(`<img src="${e.target.result}"  class="image-preview">
             </div>
            `);
        }
        reader.readAsDataURL(files[i]);
    }
});
		$('.profile-form').validate({
        rules: {
            name: {
                required: true
            },
            contact_no:{
            	required:true
            },
            whatsapp_no:{
            	required:true
            },

            confirm_password: {
                equalTo: '#password'
            },
          
        },
        messages: {
           
        },
        submitHandler: function(form) {
            var _this = $(form); // Capture the form context
           // var form_data = _this.serialize(); // Serialize form data
            var form_data = new FormData(form);
            $.ajax({
                type: 'POST',
                url: "{{route('front.update-profile')}}",
                data: form_data,
                cache: false,
				contentType: false,
				processData: false,
                beforeSend: function() {
                    _this.find('[type="submit"]').prop('disabled', true);
                    _this.find('[type="submit"]').text('Please Wait...')
                },
                success: function(response) {
                    console.log('Response:', response);
                    if (response.status) {
                        $('.res-msg').html(`<span class="success">${response.msg}</span>`);
                        //_this[0].reset();
                    }else{
                    	let errors = response.errors;
	                    if (errors) {
	                        $.each(errors, function(key, value) {
	                            _this.find(`[name="${key}"]`).closest('.input-parent').find('.input-error').text(value[0]);
	                        });
	                    }

	                     $('.res-msg').html(`<span class="error">${response.msg}</span>`);
                    }
                    
                },
                complete: function() {
                   _this.find('[type="submit"]').prop('disabled', false);
                   _this.find('[type="submit"]').text('Submit')
                }
            });
            return false; // Prevent default form submission
        }
    });
	});
</script>
@endpush