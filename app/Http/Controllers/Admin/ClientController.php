<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Client;
use \Cviebrock\EloquentSluggable\Services\SlugService;

class ClientController extends Controller
{
     public function index(){
        $data['list'] = Client::orderBy('id', 'desc')->get()->toArray();
        return view('admin.client.index', $data);
    }
    public function create(Request $request){
        return view('admin.client.create');
    }
    public function store(Request $request){
        try {
            $validator = Validator::make($request->all(), [
                'status' => 'required',
                'image' => 'required|image|mimes:jpeg,png,jpg,svg'
            ]);
        
            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'errors' => $validator->messages()->get('*'),
                    'msg' => '',
                ]);
            }
        
            $image = 'client-' . time() . '.' . $request->image->extension();  
            $request->image->move(public_path('assets/images/client'), $image);
            
            $client = new Client();
           
          
            $client->image = $image;
            $client->status = $request->status;

        
            if ($client->save()) {
                return response()->json([
                    'status' => true,
                    'errors' => [],
                    'msg' => 'Client Added successfully',
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'errors' => [$e->getMessage()],
                'msg' => 'An error occurred while adding the Client.',
            ]);
        }
        
    }
    public function edit(Request $request, $id){
        $data['amenity'] = Amenity::find($id)->toArray();
        return view('admin.amenity.edit', $data);
    }
    public function update(Request $request){
        try {
            $validator = Validator::make($request->all(), [
                'name' => 'required',
            ]);
        
            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'errors' => $validator->messages()->get('*'),
                    'msg' => '',
                ]);
            }
    
            $amenity = Amenity::find($request->id);
            if($request->has('image')){
                $existingImagePath = public_path('assets/images/amenity/' . $request->image2);
                if (file_exists($existingImagePath)) {
                    unlink($existingImagePath);
                }
                $image = 'amenity-' . time() . '.' . $request->image->extension();  
                $request->image->move(public_path('assets/images/amenity'), $image);
                $amenity->image = $image;
            }

            
            $amenity->name = $request['name'];
           
           
        
            if ($amenity->save()) {
                return response()->json([
                    'status' => true,
                    'errors' => [],
                    'msg' => 'Amenity updated successfully',
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'errors' => [$e->getMessage()],
                'msg' => 'An error occurred while adding the Amenity.',
            ]);
        }
    }
}
