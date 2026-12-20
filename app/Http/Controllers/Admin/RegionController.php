<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Region;
use App\Models\Location;
use \Cviebrock\EloquentSluggable\Services\SlugService;

class RegionController extends Controller
{
    //
    public function index(){
        
        $data['list'] = Region::with('location')->orderBy('id', 'desc')->get()->toArray();
        return view('admin.region.index', $data);
    }
    public function create(Request $request){
        $data['locations'] = Location::orderBy('id', 'desc')->get()->toArray();
        return view('admin.region.create', $data);
    }
    public function store(Request $request){
        try {
            $validator = Validator::make($request->all(), [
                'name' => 'required',
                'slug' => 'required',
                'status' => 'required',
                'location_id' => 'required'
            ]);
        
            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'errors' => $validator->messages()->get('*'),
                    'msg' => '',
                ]);
            }

            
            $region = new Region();
           
            $slug = SlugService::createSlug(Region::class, 'slug', $request['slug']);
            $region->slug = $slug;
            
            $region->name = $request['name'];
            $region->status = $request['status'];
            $region->meta_title = $request['meta_title'];
            $region->meta_keywords = $request['meta_keywords'];
            $region->meta_description = $request['meta_description'];
            $region->location_id = $request['location_id'];
        
            if ($region->save()) {
                return response()->json([
                    'status' => true,
                    'errors' => [],
                    'msg' => 'Region Added successfully',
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
        $data['locations'] = Location::orderBy('id', 'desc')->get()->toArray();
        $data['region'] = Region::find($id)->toArray();
        return view('admin.region.edit', $data);
    }
    public function update(Request $request){
        try {
            $validator = Validator::make($request->all(), [
                'name' => 'required',
                'slug' => 'required',
                'status' => 'required',
                'location_id' => 'required'
            ]);
        
            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'errors' => $validator->messages()->get('*'),
                    'msg' => '',
                ]);
            }
    
            $region = Region::find($request->id);
         
            // Check if the slug has changed
            if ($region->slug !== trim($request['slug'])) {
                $slug = SlugService::createSlug(Region::class, 'slug', $request['slug']);
                $region->slug = $slug;
            }
            
            $region->name = $request['name'];
            $region->status = $request['status'];
            $region->meta_title = $request['meta_title'];
            $region->meta_keywords = $request['meta_keywords'];
            $region->meta_description = $request['meta_description'];
           
        
            if ($region->save()) {
                return response()->json([
                    'status' => true,
                    'errors' => [],
                    'msg' => 'Region updated successfully',
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'errors' => [$e->getMessage()],
                'msg' => 'An error occurred while adding the Region.',
            ]);
        }
    }
}
