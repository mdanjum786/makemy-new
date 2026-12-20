<div>
	Hi {{$user->name}},

	Click the below link to verify email . <br>
	<a href="{{url('verify')}}/{{$user->token}}">Activate</a>
   
</div>
