<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
class AuthController extends Controller
{
    //
     public function AuthenticateUser(Request $request)
    {
       try{
	    	$validator = Validator::make($request->all(),
	    		[
	    			'username' => 'required',
	    			'password' => 'required'
	    		]
	    	);
	    	if($validator->fails()){
	    		return response()->json(
	    			[
	  	  				'status' => false,
	  	  				'errors' =>$validator->messages()->get('*'),
	  	  				'msg' => 'username and password is required',
	    			],
	    		);
	    	}
	    	$username = $request->username;
	    	$type = filter_var($username , FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
	    	if (Auth::attempt([$type => $request->username, 'password' => $request->password, 'status' => 1, 'role_id' => 1])) {
	    		$request->session()->regenerate();
	   			return response()->json(
	   				[
	   					'status'  => true,
	   					'msg' => 'User logged successfully',
	   				],
	   			);
			}
			return response()->json(
					[
						'status' => false,
						'msg' => 'User Credentials is invalid'
					],
			
			);
    	}catch(\Exception $e){
    		return response()->json(
    			[
    				'status' => false,
    				'msg' => 'Somthing wrong, please try again!'
    			]
    		);
    	}
    	
    }
    public function logout(Request $request) {
    	if(Auth::check()){
    		 	$user_role = Auth::user()->role_id;
	        Auth::logout();

	        if($user_role == 2 || $user_role == 3){
	        	return redirect('/login');
	        }
	        return redirect('/admin');
    	}

    	return redirect('/login');
   
    }
	public function update_password(Request $request){
		$validator = Validator::make($request->all(),
	    		[
	    			'password' => 'required|string|min:6|confirmed',
	    			'password_confirmation' => 'required'
	    		]
	    	);
	    	if($validator->fails()){
	    		return response()->json(
	    			[
	  	  				'status' => false,
	  	  				'errors' =>$validator->messages()->get('*'),
	  	  				'msg' => '',
	    			],
	    		);
	    	}

			$user = Auth::user();
			$user->password = Hash::make($request->password);
			$user->save();
		
			return response()->json(
				[
						'status' => true,
						'errors' =>'',
						'msg' => 'Password updated successfully',
				],
			);
	}
}
