@extends('front.layouts.layout2')
@section('title', 'Forgot password | MakeMyCareers')

@section('content')
<section class="section bg-soft"><div class="container"><div class="row justify-content-center"><div class="col-md-8 col-lg-5">
    <h1 class="h2 mb-4">Forgot password</h1>
    <div class="form-card border">
    <p>Enter your email address and we will send you a link to set a new password.</p>
    <form id="forget-password" autocomplete="off">
        @csrf
        <div class="mb-3 error-parent"><label class="form-label" for="email">Email address</label><input class="form-control" type="email" id="email" name="email" autocomplete="email"><div class="error-msg"></div></div>
        <button type="submit" class="btn btn-accent w-100 mb-3">Send link<span class="loading ms-2" style="display:none"><span class="spinner-border spinner-border-sm" aria-hidden="true"></span></span></button>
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
        $('#forget-password').validate({
            rules:{
                email:{
                    required:true,
                    email:true
                }
            },
            submitHandler:function(form){
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                let _this = $('#forget-password');
                let form_data = $('#forget-password').serialize();
             $.ajax({
                type: 'POST',
                url: "{{route('front.forget_password_link')}}", // Your server endpoint
                data:form_data,
                beforeSend:function(){
                    _this.find('[type="submit"]').prop('disabled', true);
                    _this.find('.loading').show();

                },
                success: function(response) {
                    console.log('response ',response);
                    if(response.status){
                         $('.res-msg').html(`<span class="success">${response.msg}</span>`);
                         // setTimeout(function(){
                         //    window.location.href = "{{url('dashboard')}}";
                         // },2000);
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
            return false; // Prevent default form submission
            }
        });
    </script>
 
  @endpush