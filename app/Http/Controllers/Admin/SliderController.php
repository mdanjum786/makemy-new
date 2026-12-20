<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Slider;
use \Cviebrock\EloquentSluggable\Services\SlugService;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class SliderController extends Controller
{
    //
      //

    // $property = Property::find(1);
    // $property->amenities()->attach($amenityId);
    //
     //
     //
     public function index(){
        $data['list'] = Slider::orderBy('id', 'desc')->get()->toArray();
       // dd($data);
        return view('admin.slider.index', $data);
    }
    public function create(Request $request){
      
        return view('admin.slider.create');
    }
    public function store(Request $request){

        try {
          //  dd($request->all());
            $validator = Validator::make($request->all(), [
             
                'image' => 'required|image|mimes:jpeg,png,jpg,svg',
               
                'status' => 'required',

                // 'amenites[]' => 'required'
            ]);
        
            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'errors' => $validator->messages()->get('*'),
                    'msg' => '',
                ]);
            }

          
        
            $image = 'slider' . time() . '.' . $request->image->extension();  
            $request->image->move(public_path('assets/images/slider'), $image);
            $slider = new Slider();
            $slider->title = $request['title'];
            $slider->image = $image;
            $slider->sub_title = $request['sub_title'];
            $slider->btn_text = $request['btn_text'];
            $slider->btn_url = $request['btn_url'];
            $slider->status = $request['status'] ?? 0;
           
         
            
            
            if ($slider->save()) {
               
              
                return response()->json([
                    'status' => true,
                    'errors' => [],
                    'msg' => 'Slider Added successfully',
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'errors' => [$e->getMessage()],
                'msg' => 'An error occurred while adding the Slider.',
            ]);
        }
        
    }
    public function edit(Request $request, $id){
      
        $data['slider'] = Slider::find($id)->toArray();
      //dd($data);
        return view('admin.slider.edit', $data);
    }
    public function update(Request $request){
       
        try {
           
              $validator = Validator::make($request->all(), [
         
                  'status' => 'required',
              ]);
          
              if ($validator->fails()) {
                  return response()->json([
                      'status' => false,
                      'errors' => $validator->messages()->get('*'),
                      'msg' => '',
                  ]);
              }
  
             
          
            
                
              
              $slider = Slider::find($request['id']);
            
              if($request->hasfile('image')){
                if(!empty($slider->image)){

                
                $existingImagePath = public_path('assets/images/slider' . $slider->image);
                if (file_exists($existingImagePath)) {
                    unlink($existingImagePath);
                }
            }
                 $image = 'slider' . time() . '.' . $request->image->extension();
                $request->image->move(public_path('assets/images/slider'), $image);
                $slider->image = $image;
              }
            $slider->title = $request['title'];
            $slider->sub_title = $request['sub_title'];
            $slider->btn_text = $request['btn_text'];
            $slider->btn_url = $request['btn_url'];
            $slider->status = $request['status'] ?? 0;

           
              
              if ($slider->save()) {
                
                 
                  return response()->json([
                      'status' => true,
                      'errors' => [],
                      'msg' => 'Slider updated successfully',
                  ]);
              }
          } catch (\Exception $e) {
              return response()->json([
                  'status' => false,
                  'errors' => [$e->getMessage()],
                  'msg' => 'An error occurred while adding the Slider.',
              ]);
          }
    }
    private function upload_gallery(Request $request, $property_id){
      

        // Handle the uploaded images
        if ($request->hasfile('images')) {
            foreach ($request->file('images') as $image) {

                $image_name = 'properties-' . time() . '.' . $request->image->extension();  
                $image->move(public_path('assets/images/property'), $image_name);
                // Store each image in the 'images' directory
                $path = $image->store('images', 'public');
                // Optionally, you can save the path to the database
            }
        }

    }
    public function update_status(Request $request){
      $slider = Slider::find($request->id);
      if($slider->status){
        $slider->status = 0;

      }else{
         $slider->status = 1;
      }
      $slider->save();
       return response()->json([
          'status' => true,
          'p_status' => $slider->status,
          'msg' => 'Slider Status updated successfully',
        ]);
    }

}
