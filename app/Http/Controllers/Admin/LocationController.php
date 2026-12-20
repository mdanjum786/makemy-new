<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Location;
use \Cviebrock\EloquentSluggable\Services\SlugService;

class LocationController extends Controller
{
    //
     //
     public function index(){
        $data['list'] = Location::orderBy('id', 'desc')->get()->toArray();
        return view('admin.location.index', $data);
    }
    public function create(Request $request){
        return view('admin.location.create');
    }
    public function store(Request $request){
        try {
            $validator = Validator::make($request->all(), [
                'name' => 'required',
                'slug' => 'required',
                'status' => 'required',
            ]);
        
            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'errors' => $validator->messages()->get('*'),
                    'msg' => '',
                ]);
            }

            
            $location = new Location();
           
            $slug = SlugService::createSlug(Location::class, 'slug', $request['slug']);
            $location->slug = $slug;
            
            $location->name = $request['name'];
            $location->status = $request['status'];
            $location->meta_title = $request['meta_title'];
            $location->meta_keywords = $request['meta_keywords'];
            $location->meta_description = $request['meta_description'];
            if($request->has('image')){
                // $existingImagePath = public_path('assets/images/location/' . $request->image2);
                // if (file_exists($existingImagePath)) {
                //     unlink($existingImagePath);
                // }
                $image = 'amenity-' . time() . '.' . $request->image->extension();  
                $request->image->move(public_path('assets/images/location'), $image);
                $location->image = $image;
            }
           
        
            if ($location->save()) {
                return response()->json([
                    'status' => true,
                    'errors' => [],
                    'msg' => 'location Added successfully',
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'errors' => [$e->getMessage()],
                'msg' => 'An error occurred while adding the location.',
            ]);
        }
        
    }
    public function edit(Request $request, $id){
        $data['location'] = Location::find($id)->toArray();
        return view('admin.location.edit', $data);
    }
    public function update(Request $request){
        try {
            $validator = Validator::make($request->all(), [
                'name' => 'required',
                'slug' => 'required',
                'status' => 'required',
            ]);
        
            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'errors' => $validator->messages()->get('*'),
                    'msg' => '',
                ]);
            }
    
            $location = Location::find($request->id);
         
            // Check if the slug has changed
            if ($location->slug !== trim($request['slug'])) {
                $slug = SlugService::createSlug(Location::class, 'slug', $request['slug']);
                $location->slug = $slug;
            }
            
            $location->name = $request['name'];
            $location->status = $request['status'];
            $location->meta_title = $request['meta_title'];
            $location->meta_keywords = $request['meta_keywords'];
            $location->meta_description = $request['meta_description'];
            if($request->has('image')){
                // $existingImagePath = public_path('assets/images/amenity/' . $request->image2);
                // if (file_exists($existingImagePath)) {
                //     unlink($existingImagePath);
                // }
                $image = 'location-' . time() . '.' . $request->image->extension();  
                $request->image->move(public_path('assets/images/location'), $image);
                $location->image = $image;
            }
           
        
            if ($location->save()) {
                return response()->json([
                    'status' => true,
                    'errors' => [],
                    'msg' => 'Location updated successfully',
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'errors' => [$e->getMessage()],
                'msg' => 'An error occurred while adding the Location.',
            ]);
        }
    }
}
