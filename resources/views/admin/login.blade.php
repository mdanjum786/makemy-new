@auth
<script type="text/javascript">
  window.location.href = "{{url('admin/dashboard')}}"
</script>
@endauth

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin | Log in</title>
  <link rel="icon" href="{{ asset('favicon.ico') }}">

  <meta name="csrf-token" content="{{ csrf_token() }}">

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome-free/css/all.min.css')}}">
  <!-- icheck bootstrap -->
  <link rel="stylesheet" href="{{ asset('assets/plugins/icheck-bootstrap/icheck-bootstrap.min.css')}}">
  <!-- Theme style -->
  <link rel="stylesheet" href="{{ asset('assets/dist/css/adminlte.min.css')}}">
  <link rel="stylesheet" href="{{ asset('assets/css/custom.css')}}">
  <style type="text/css">
  .card-primary.card-outline {
    border-top: 3px solid #ccb284;
}
  	/* .card-primary.card-outline {
    border-top: 3px solid blue;
} */
/*.btn-primary {
    color: #fff;
    background-color: #lue;
    border-color: #blue;
    box-shadow: none;
}*/
  </style>
</head>
<body class="hold-transition login-page">
<div class="login-box">
  <!-- /.login-logo -->
  <div class="card card-outline card-primary">
    <div class="card-header text-center">
      <!-- <a href="javascript:void(0);" class="h3"><img src="{{ asset('assets/images/logo/logo.png')}}" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8" width="70"></a> -->
    </div>
    <div class="card-body">
      <p class="login-box-msg">Sign in to start your session</p>
    
      <form  method="post" id="user-login-form">
      	
        <div class="input-group mb-3">
          <input type="text" class="form-control  @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="Email" name="username" >
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-user"></span>
            </div>
          </div>
      
        </div>
        @if ($errors->has('email'))
        <div>
            <span class="text-danger">{{ $errors->first('email') }}</span>
        </div>
        @endif
        @csrf
        <div class="input-group mb-3">
          <input type="password" id="password" class="form-control  @error('password') is-invalid @enderror" value="{{ old('password') }}" placeholder="Password" name="password" autocomplete="off" >
          <div class="input-group-append type-change">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
         
        </div>

         @if ($errors->has('password'))
          <div>
            <span class="text-danger">{{ $errors->first('password') }}</span>
        </div>
        @endif
        <div class="row">
          <div class="col-6">
            <div class="icheck-primary">
             <!--  <input type="checkbox" id="remember" name="remember" value="1">
              <label for="remember">
                Remember Me
              </label> -->
            </div>
          </div>
          <!-- /.col -->
          <div class="col-6">
            <button type="submit" class="btn btn-primary btn-block btn-submit">Sign In</button>
          </div>
          <!-- /.col -->
        </div>
        <div class="row" style="margin-top: 30px ">
        	<div class="col-12">
        		<div class="response-msg"></div>
        	</div>
        </div>
      </form>

      <!-- <div class="social-auth-links text-center mt-2 mb-3">
        <a href="#" class="btn btn-block btn-primary">
          <i class="fab fa-facebook mr-2"></i> Sign in using Facebook
        </a>
        <a href="#" class="btn btn-block btn-danger">
          <i class="fab fa-google-plus mr-2"></i> Sign in using Google+
        </a>
      </div> -->
      <!-- /.social-auth-links -->

      <!-- <p class="mb-1">
        <a href="forgot-password.html">I forgot my password</a>
      </p>
      <p class="mb-0">
        <a href="register.html" class="text-center">Register a new membership</a>
      </p> -->
    </div>
    <!-- /.card-body -->
  </div>
  <!-- /.card -->
</div>
<!-- /.login-box -->

<!-- jQuery -->
<script src="{{ asset('assets/plugins/jquery/jquery.min.js')}}"></script>
<!-- Bootstrap 4 -->
<script src="{{ asset('assets/plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
<!-- AdminLTE App -->
<script src="{{ asset('assets/dist/js/adminlte.min.js')}}"></script>
<script type="text/javascript">
	$(function(){
		console.log('testt');
		$(document).on('click', '.type-change', function(){
			let input_type = $('#password').attr('type');
			if(input_type == 'password'){
				$(this).find('.fas').removeClass('fa-lock');
				$(this).find('.fas').addClass('fa-unlock');
				$('#password').attr('type','text');
			}else{
				$(this).find('.fas').removeClass('fa-unlock');
				$(this).find('.fas').addClass('fa-lock');
				$('#password').attr('type','password');
			}
		});
		$(document).on('submit', '#user-login-form', function(e){
			e.preventDefault();
			console.log('form');
			let _this = $(this);
			$.ajax({
				type:'POST',
				url: "{{route('admin.authenticateUser')}}",
				data:_this.serialize(),
				beforeSend:function(){
					$('.btn-submit').prop('disabled', true);
					$('.btn-submit').text('Please Wait...');
				},
				success:function(response){
					console.log('res ', response);
					if(response.status){
						//$('.response-msg').html(`<span class="alert alert-success">${response.msg}</span>`);
						setTimeout(function(){
							window.location.href = "{{route('admin.dashboard')}}";
						},1000);
						
					}else{
						$('.response-msg').html(`<span class="alert alert-danger">${response.msg}</span>`)
					}
					setTimeout(function(){
						$('.response-msg').html(``)
					},2000)
				},
				complete:function(){
					$('.btn-submit').prop('disabled', false);
					$('.btn-submit').text('Sign In');
				}
			});
		});
	});
</script>
</body>
</html>
