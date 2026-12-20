@auth
<script type="text/javascript">
  window.location.href = "{{url('dashboard')}}"
</script>
@endauth
  @extends('front.layouts.front-layouts')

  @section('content')
  <style type="text/css">
      .error{
        color:red;
        font-size: 14px;
      }
      .input-error{
        color:red;
        font-size: 14px;
      }
      .success{
        color:green;
        font-size: 14px;
      }
  </style>
 
<section class="course-sign-form-area">
    <div class="container">
        <div class="row">
            <div class="col-xl-6 col-lg-6">
                <div class="course-sign-in">
                    <div class="sign-form">
                        <div class="bd-section-title-wrapper">
                            <h2 class="sign-form-title">Welcome Back!</h2>
                            <p class="sign-desc">Sign in to continue your journey and unlock a world of
                                opportunities.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-6 col-lg-6">
                <div class="sign-form-wrapper">
                    <div class="sign-form-logo">
                        <a href="{{url('/')}}"><img src="{{asset('/')}}assets/front/images/logo.png" alt="logo"></a>
                    </div>
                    <h3 class="sign-in-title">Sign In</h3>
                    <p class="subtitle">Welcome back Wick</p>
                    <form class="login-form">
                        @csrf
                        <div class="form-input-box">
                            <div class="form-input-title">
                                <label for="emailAddress">Email/Username <span>*</span></label>
                            </div>
                            <div class="form-input">
                                <input name="username" id="emailAddress" type="text" placeholder="Email/Username">
                            </div>
                            <div class="input-error"></div>
                        </div>
                        <div class="form-input-box">
                            <div class="form-input-title">
                                <label for="password">Password <span>*</span></label>
                            </div>
                            <div class="form-input">
                                <input name="password" id="password" type="password" placeholder="Your Password">
                            </div>
                            <div class="input-error"></div>
                        </div>
                        <div class="sign-option">
                            <div class="checkout-option">
                                <input id="rememberMe" type="checkbox">
                                <label for="rememberMe">Remember me</label>
                            </div>
                            <div class="sign-forgot">
                                <a href="{{url('forget-password')}}" class="sign-link">Forgot Password?</a>
                            </div>
                        </div>
                        <div class="sign-btn">
                            <input type="submit" name="submit" value="Sign In" class="btn login-btn btn-info" />
                           <!--  <a href="sign-in.html">Sign In</a> -->
                        </div>
                        <div class="res-msg"></div>
                    </form>
                    <!-- <div class="bd-alter-sign">
                        <button><span class="btn-icon"><i class="fa-brands fa-facebook"></i></span>Facebook</button>
                        <button><span class="btn-icon"><i class="fa-brands fa-google"></i></span>Google</button>
                    </div> -->
                    <div class="bd-sign-up-label">
                        Don't have an account?<a href="{{url('register')}}" class="sign-link"> Register</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

 
  @endsection
  @push('scripts')
  <script type="text/javascript">
      $(function(){
        $('.login-form').validate({
            rules:{
                username:{
                    required:true
                },
                password:{
                    required:true
                }
            },
            submitHandler:function(form){
                let _this = $('.login-form');
                let form_data = $('.login-form').serialize();
               $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                $.ajax({
                    type: 'POST',
                    url: "{{route('front.auth-user')}}", // Your server endpoint
                    data:form_data,
                    beforeSend:function(){
                        _this.find('[type="submit"]').prop('disabled', true);
                        _this.find('.loading').show();

                    },
                    success: function(response) {
                        console.log('response ',response);
                        if(response.status){
                          $('.res-msg').html(`<span class="success">${response.msg}</span>`);
                             window.location.href = "{{url('dashboard')}}";
                            
                          return false;
                        }
                        let errors = response.errors;
                        if(errors){
                            $.each(errors, function(key, value) {
                                console.log(key, value);
                               
                                _this.find(`[name="${key}"]`).closest('.form-input-box').find('.input-error').text(value[0]);
                            }); 

                        }
                        $('.res-msg').html(`<span class="input-error">${response.msg}</span>`);
                    },
                    complete:function(){
                        _this.find('[type="submit"]').prop('disabled', false);
                        _this.find('.loading').hide();
                    },
                   
                });
                return false;
            }
        });
     
        //  $('.login-form').parsley().on('form:submit', function() {
          
        //     let _this = $('.login-form');
        //     let form_data = $('.login-form').serialize();
        //    $.ajaxSetup({
        //         headers: {
        //             'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        //         }
        //     });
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
        //                  window.location.href = "{{url('dashboard')}}";
                    	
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