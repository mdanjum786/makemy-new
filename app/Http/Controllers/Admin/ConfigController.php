<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Config;

use Illuminate\Support\Facades\Auth;
class ConfigController extends Controller
{
    //
    public function config(){
    	$config = Config::first();
    	return view('admin.config', compact('config'));
    }
    public function update(Request $request){
    	$config_data = Config::first();
    	if(!$config_data){
    		$config_data = new Config;
    	}
    	$config_data->email = $request->email;
    	$config_data->phone_no = $request->phone_no;
    	$config_data->whatsapp_no = $request->whatsapp_no;
    	   $config_data->address = $request->address;
    	   $config_data->about_us = $request->about_us;
    	$config_data->about_us_footer = $request->about_us_footer;
    	   $config_data->site_name = $request->site_name;
    	   if ($request->filled('razorpay_key_id')) {
    	       $config_data->razorpay_key_id = $request->razorpay_key_id;
    	   }
    	   if ($request->filled('razorpay_key_secret')) {
    	       $config_data->razorpay_key_secret = $request->razorpay_key_secret;
    	   }
    	if ($request->hasFile('banner_image')) {
                $banner_image = 'banner_image-' .Auth::user()->username . Auth::user()->id  . time() . '.' . $request->banner_image->extension();  
               $request->banner_image->move(public_path('assets/images'), $banner_image);
            $config_data->banner_image = $banner_image;
         }
        if ($request->hasFile('logo')) {
                $logo = 'logo-' . Auth::user()->id  . time() . '.' . $request->logo->extension();  
               $request->logo->move(public_path('assets/images'), $logo);
            $config_data->logo = $logo;
         }
         if ($request->hasFile('footer_logo')) {
                $footer_logo = 'footer_logo-' . Auth::user()->id  . time() . '.' . $request->footer_logo->extension();  
               $request->footer_logo->move(public_path('assets/images'), $footer_logo);
            $config_data->footer_logo = $footer_logo;
         }

          if ($request->hasFile('fav_icon')) {
                $fav_icon = 'fav_icon-' . Auth::user()->id  . time() . '.' . $request->fav_icon->extension();  
               $request->fav_icon->move(public_path('assets/images'), $fav_icon);
            $config_data->fav_icon = $fav_icon;
         }
         if($config_data->save()){
         	 return response()->json([
                    'status' => true,
                    
                    'msg' => 'Config data updated successfully',
                ]);
         }
         return response()->json([
            'status' => false,
            
            'msg' => 'Something wrong, Please try again!',
         ]);
    	//$config_data->email = $request->email;
    }
}
