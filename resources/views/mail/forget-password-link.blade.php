<div>
	Hi {{$user->name}},

	Click the below link to Reset Password  . <br>
	<a href="{{url('reset-password')}}/{{$user->token}}">Reset Password</a>
   
</div>
