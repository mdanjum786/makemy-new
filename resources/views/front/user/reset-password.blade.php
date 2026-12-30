@extends('front.layouts.layout2')
@section('title', 'Set a new password | MakeMyCareers')

@section('content')
<section class="section bg-soft"><div class="container"><div class="row justify-content-center"><div class="col-md-8 col-lg-5">
    <h1 class="h2 mb-4">Set a new password</h1>
    <div class="form-card border">
    <form id="reset-form" autocomplete="off">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <div class="mb-3 error-parent"><label class="form-label" for="password">New password</label><input class="form-control" type="password" id="password" name="password" autocomplete="new-password"><div class="error-msg"></div></div>
        <div class="mb-3 error-parent"><label class="form-label" for="confirm_password">Confirm password</label><input class="form-control" type="password" id="confirm_password" name="confirm_password" autocomplete="new-password"><div class="error-msg"></div></div>
        <button type="submit" class="btn btn-accent w-100 mb-3">Save password<span class="loading ms-2" style="display:none"><span class="spinner-border spinner-border-sm" aria-hidden="true"></span></span></button>
        <div class="res-msg" role="status"></div>
    </form>
    </div>
</div></div></div></section>
@endsection

@push('styles')
<style>.error-msg,label.error{color:#b3261e;font-size:14px}.res-msg .success{color:#0a4d2a}</style>
@endpush
@push('scripts')
  <script type="text/javascript">
      $(function(){
        $.validator.addMethod("noSpace", function(value, element) {
                return value.indexOf(" ") < 0;
            }, "No spaces allowed in password");
        $('#reset-form').validate({
            rules:{
                password:{
                    required:true,
                    minlength:6,
                    noSpace:true
                },
                confirm_password:{
                    equalTo : '#password'
                }
            },
            submitHandler:function(form){
                let _this = $('#reset-form');
                let form_data = $('#reset-form').serialize();
                $.ajax({
                    type: 'POST',
                    url: "{{route('front.reset-password')}}", // Your server endpoint
                    data:form_data,
                    beforeSend:function(){
                        _this.find('[type="submit"]').prop('disabled', true);
                        _this.find('.loading').show();

                    },
                    success: function(response) {_this
                        console.log('response ',response);
                        if(response.status){
                          $('.res-msg').html(`<span class="success">${response.msg}</span>`);
                          // setTimeout(function(){
                          //    window.location.href = "{{url('dashboard')}}";
                          // },2000);
                          _this[0].reset();
                          return false;
                        }
                        let errors = response.errors;
                        if(errors){
                            $.each(errors, function(key, value) {
                                console.log(key, value);
                                _this.find(`[name="${key}"]`).removeClass('parsley-success');
                                _this.find(`[name="${key}"]`).addClass('parsley-error');
                                _this.find(`[name="${key}"]`).closest('.error-parent').find('.error-msg').text(value[0]);
                            }); 

                        }
                        $('.res-msg').html(`<span class="error-msg">${response.msg}</span>`);
                    },
                    complete:function(){
                        _this.find('[type="submit"]').prop('disabled', false);
                        _this.find('.loading').hide();
                    },
                   
                });
                return false;
            }
        });

        //$.ajaxSetup({
        //     headers: {
        //         'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        //     }
        // });
        //  $('.login-form').parsley().on('form:submit', function() {
        //    // alert('test');
        //     let _this = $('.login-form');
        //     let form_data = $('.login-form').serialize();
        //     $.ajax({
        //         type: 'POST',
        //         url: "{{route('front.auth-user')}}", // Your server endpoint
        //         data:form_data,
        //         beforeSend:function(){
        //             _this.find('[type="submit"]').prop('disabled', true);
        //             _this.find('.loading').show();

        //         },
        //         success: function(response) {
        //             console.log('response ',response);
        //             if(response.status){
        //             	 $('.res-msg').html(`<span class="success">${response.msg}</span>`);
        //             	 setTimeout(function(){
        //             	 	window.location.href = "{{url('dashboard')}}";
        //             	 },2000);
        //             	 return false;
        //             }
        //             let errors = response.errors;
        //             if(errors){
        //                 $.each(errors, function(key, value) {
        //                     console.log(key, value);
        //                     _this.find(`[name="${key}"]`).removeClass('parsley-success');
        //                     _this.find(`[name="${key}"]`).addClass('parsley-error');
        //                     _this.find(`[name="${key}"]`).closest('.error-parent').find('.error-msg').text(value[0]);
        //                 }); 

        //             }
        //             $('.res-msg').html(`<span class="error-msg">${response.msg}</span>`);
        //         },
        //         complete:function(){
        //             _this.find('[type="submit"]').prop('disabled', false);
        //             _this.find('.loading').hide();
        //         },
               
        //     });
        //     return false; // Prevent default form submission
        // });
        

       
      });
  </script>
  @endpush