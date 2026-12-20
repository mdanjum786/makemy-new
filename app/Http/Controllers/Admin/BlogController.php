<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blog;
use \Cviebrock\EloquentSluggable\Services\SlugService;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class BlogController extends Controller
{
       //

    // $property = Property::find(1);
    // $property->amenities()->attach($amenityId);
    //
     //
     //
     public function index(){
        $data['list'] = Blog::orderBy('id', 'desc')->get()->toArray();
       // dd($data);
        return view('admin.blog.index', $data);
    }
    public function create(Request $request){
      
        
        return view('admin.blog.create');
    }
    public function store(Request $request){

        try {
          //  dd($request->all());
            $validator = Validator::make($request->all(), [
                'name' => 'required',
                'slug' => 'required',
              
                'description' => 'required',
                'feature_image' => 'required|image|mimes:jpeg,png,jpg,svg',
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

          
        
            $image = 'blog' . time() . '.' . $request->feature_image->extension();  
            $request->feature_image->move(public_path('assets/images/blog'), $image);
            $blog = new Blog();
            $blog->name = $request['name'];
            $blog->feature_image = $image;
            $blog->description = $request['description'];
            
            $blog->status = $request['status'] ?? 0;
            $blog->meta_title = $request['meta_title'];
            $blog->meta_keywords = $request['meta_keywords'];
            $blog->meta_description = $request['meta_description'];
            $blog->feature = $request['feature'] ?? 0;
            
            $slug = SlugService::createSlug(Blog::class, 'slug', $request['slug']);
            $blog->slug = $slug;
            
            
            if ($blog->save()) {
              
              
                return response()->json([
                    'status' => true,
                    'errors' => [],
                    'msg' => 'Blog Added successfully',
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'errors' => [$e->getMessage()],
                'msg' => 'An error occurred while adding the Blog.',
            ]);
        }
        
    }
    public function edit(Request $request, $id){
      
        $data['course'] = Blog::find($id)->toArray();
      //dd($data);
        return view('admin.blog.edit', $data);
    }
    public function update(Request $request){
       
        try {
           
              $validator = Validator::make($request->all(), [
                  'name' => 'required',
                  'slug' => 'required',
        
                  'description' => 'required',
                  'feature_image' => 'image|mimes:jpeg,png,jpg,svg',
                 
                  'status' => 'required',
              ]);
          
              if ($validator->fails()) {
                  return response()->json([
                      'status' => false,
                      'errors' => $validator->messages()->get('*'),
                      'msg' => '',
                  ]);
              }
  
             
          
            
                
              
              $blog = Blog::find($request['id']);
            
              if($request->hasfile('feature_image')){
                if(!empty($blog->feature_image)){

                
                $existingImagePath = public_path('assets/images/blog' . $blog->feature_image);
                if (file_exists($existingImagePath)) {
                    unlink($existingImagePath);
                }
            }
                 $image = 'blog-feature_image' . time() . '.' . $request->feature_image->extension();
                $request->feature_image->move(public_path('assets/images/blog'), $image);
                $blog->feature_image = $image;
              }
              $blog->name = $request['name'];
             
              $blog->description = $request['description'];
              $blog->status = $request['status'] ?? 0;
              $blog->feature = $request['feature'] ?? 0;
              $blog->meta_title = $request['meta_title'];
              $blog->meta_keywords = $request['meta_keywords'];
              $blog->meta_description = $request['meta_description'];

              if($request['slug'] != $blog->slug){
                $slug = SlugService::createSlug(Blog::class, 'slug', $request['slug']);
                $blog->slug = $slug;
              }
              
              if ($blog->save()) {
                
                 
                  return response()->json([
                      'status' => true,
                      'errors' => [],
                      'msg' => 'Blog updated successfully',
                  ]);
              }
          } catch (\Exception $e) {
              return response()->json([
                  'status' => false,
                  'errors' => [$e->getMessage()],
                  'msg' => 'An error occurred while adding the Blog.',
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
      $blog = Blog::find($request->id);
      if($blog->status){
        $blog->status = 0;
      }else{
         $blog->status = 1;
      }
      $blog->save();
       return response()->json([
          'status' => true,
          'blog_status' => $blog->status,
          'msg' => 'Blog Status updated successfully',
        ]);
    }

    public function destroy($id)
    {
        try {
            $blog = Blog::findOrFail($id);
            
            // Delete feature image if exists
            if (!empty($blog->feature_image) && file_exists(public_path('assets/images/blog/' . $blog->feature_image))) {
                unlink(public_path('assets/images/blog/' . $blog->feature_image));
            }

            $blog->delete();

            return response()->json([
                'status' => true,
                'msg' => 'Blog deleted successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'msg' => 'An error occurred while deleting the blog.',
            ]);
        }
    }

    //
}
