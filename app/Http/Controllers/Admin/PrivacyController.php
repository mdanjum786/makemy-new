<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Privacy;

class PrivacyController extends Controller
{
    //
    public function privacy_policy(){
    	$privacy = Privacy::first();
    	return view('admin.privacy', compact('privacy'));
    }
    public function update_privacy(Request $request){
    	$config_data = Privacy::first();
    	if(!$config_data){
    		$config_data = new Privacy;
    	}
    	$config_data->privacy = $request->privacy;
    	
         if($config_data->save()){
         	 return response()->json([
                    'status' => true,
                    
                    'msg' => 'Privacy Policy data updated successfully',
                ]);
         }
         return response()->json([
            'status' => false,
            
            'msg' => 'Something wrong, Please try again!',
         ]);
    	//$config_data->email

    }
}
