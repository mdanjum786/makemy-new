<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Term;

class TermController extends Controller
{
    //

	public function term(){
		$term = Term::first();
		return view('admin.terms', compact('term'));
	}
    public function update_term(Request $request){
    	$config_data = Term::first();
    	if(!$config_data){
    		$config_data = new Term;
    	}
    	$config_data->terms = $request->terms;
    	
         if($config_data->save()){
         	 return response()->json([
                    'status' => true,
                    
                    'msg' => 'Term & Conditions data updated successfully',
                ]);
         }
         return response()->json([
            'status' => false,
            
            'msg' => 'Something wrong, Please try again!',
         ]);
    	//$config_data->email

    }

}
