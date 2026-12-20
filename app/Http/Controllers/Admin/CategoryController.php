<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Category;
use \Cviebrock\EloquentSluggable\Services\SlugService;
class CategoryController extends Controller
{
    //
    public function index(){
        $data['list'] = Category::orderBy('id', 'desc')->get()->toArray();
        return view('admin.category.index', $data);
    }
    public function create(Request $request){
        return view('admin.category.create');
    }
    public function store(Request $request){
        try {
            $validator = Validator::make($request->all(), [
                'name' => 'required',
                'slug' => 'required',
                'image' => 'required|image|mimes:jpeg,png,jpg',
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
            $request->image->move(public_path('assets/images/category'), $image);
            
            $category = new Category();
           
            $slug = SlugService::createSlug(Category::class, 'slug', $request['slug']);
            $category->slug = $slug;
            
            $category->name = $request['name'];
            $category->status = $request['status'];
            $category->meta_title = $request['meta_title'];
            $category->meta_keywords = $request['meta_keywords'];
            $category->meta_description = $request['meta_description'];
            $category->image = $image;
        
            if ($category->save()) {
                return response()->json([
                    'status' => true,
                    'errors' => [],
                    'msg' => 'Category Added successfully',
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'errors' => [$e->getMessage()],
                'msg' => 'An error occurred while adding the category.',
            ]);
        }
        
    }
    public function edit(Request $request, $id){
        $data['cat'] = Category::find($id)->toArray();
        return view('admin.category.edit', $data);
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
    
            $category = Category::find($request->id);
            if($request->has('image')){
                $existingImagePath = public_path('assets/images/category/' . $request->image2);
                if (file_exists($existingImagePath)) {
                    unlink($existingImagePath);
                }
                $image = 'cat-' . time() . '.' . $request->image->extension();  
                $request->image->move(public_path('assets/images/category'), $image);
                $category->image = $image;
            }
            // Check if the slug has changed
            if ($category->slug !== trim($request['slug'])) {
                $slug = SlugService::createSlug(Category::class, 'slug', $request['slug']);
                $category->slug = $slug;
            }
            
            $category->name = $request['name'];
            $category->status = $request['status'];
            $category->meta_title = $request['meta_title'];
            $category->meta_keywords = $request['meta_keywords'];
            $category->meta_description = $request['meta_description'];
           
        
            if ($category->save()) {
                return response()->json([
                    'status' => true,
                    'errors' => [],
                    'msg' => 'Category updated successfully',
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'errors' => [$e->getMessage()],
                'msg' => 'An error occurred while adding the category.',
            ]);
        }
    }
}
