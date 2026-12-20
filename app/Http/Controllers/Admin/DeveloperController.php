<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Developer;
use \Cviebrock\EloquentSluggable\Services\SlugService;

class DeveloperController extends Controller
{
    //
     //
     public function index(){
        $data['list'] = Developer::orderBy('id', 'desc')->get()->toArray();
        return view('admin.developer.index', $data);
    }
    public function create(Request $request){
        return view('admin.developer.create');
    }
    public function store(Request $request){
        try {
            $validator = Validator::make($request->all(), [
                'name' => 'required',
                'slug' => 'required',
                'image' => 'required|image|mimes:jpeg,png,jpg,svg',
                'status' => 'required',
            ]);
        
            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'errors' => $validator->messages()->get('*'),
                    'msg' => '',
                ]);
            }
        
            $image = 'cat-' . time() . '.' . $request->image->extension();  
            $request->image->move(public_path('assets/images/developer'), $image);
            
            $developer = new Developer();
           
            $slug = SlugService::createSlug(Developer::class, 'slug', $request['slug']);
            $developer->slug = $slug;
            
            $developer->name = $request['name'];
            $developer->status = $request['status'];
            $developer->description = $request['description'];
            $developer->meta_title = $request['meta_title'];
            $developer->meta_keywords = $request['meta_keywords'];
            $developer->meta_description = $request['meta_description'];
            $developer->image = $image;
        
            if ($developer->save()) {
                return response()->json([
                    'status' => true,
                    'errors' => [],
                    'msg' => 'Developer Added successfully',
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'errors' => [$e->getMessage()],
                'msg' => 'An error occurred while adding the Developer.',
            ]);
        }
        
    }
    public function edit(Request $request, $id){
        $data['developer'] = Developer::find($id)->toArray();
        return view('admin.developer.edit', $data);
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
    
            $developer = Developer::find($request->id);
            if($request->has('image')){
                $existingImagePath = public_path('assets/images/developer/' . $request->image2);
                if (file_exists($existingImagePath)) {
                    unlink($existingImagePath);
                }
                $image = 'cat-' . time() . '.' . $request->image->extension();  
                $request->image->move(public_path('assets/images/developer'), $image);
                $developer->image = $image;
            }
            // Check if the slug has changed
            if ($developer->slug !== trim($request['slug'])) {
                $slug = SlugService::createSlug(Developer::class, 'slug', $request['slug']);
                $developer->slug = $slug;
            }
            
            $developer->name = $request['name'];
            $developer->status = $request['status'];
            $developer->meta_title = $request['meta_title'];
            $developer->meta_keywords = $request['meta_keywords'];
            $developer->meta_description = $request['meta_description'];
           
        
            if ($developer->save()) {
                return response()->json([
                    'status' => true,
                    'errors' => [],
                    'msg' => 'Developer updated successfully',
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'errors' => [$e->getMessage()],
                'msg' => 'An error occurred while adding the Developer.',
            ]);
        }
    }
}
