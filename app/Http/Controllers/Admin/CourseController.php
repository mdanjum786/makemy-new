<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Amenity;
use App\Models\Course;
use App\Models\Region;
use App\Models\Location;
use App\Models\Developer;
use App\Models\Category;
use App\Models\Gallery;
use App\Models\CourseCurriculum;
use App\Models\User;
use \Cviebrock\EloquentSluggable\Services\SlugService;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class CourseController extends Controller
{
    //

    // $property = Property::find(1);
    // $property->amenities()->attach($amenityId);
    //
     //
     //
     public function index(){
        $data['list'] = Course::with(['category'])->orderBy('id', 'desc')->get()->toArray();
       // dd($data);
        return view('admin.course.index', $data);
    }
    public function create(Request $request){
        // $regions = Region::with('location')->orderBy('id', 'desc')->get()->toArray();
        // $developers = Developer::orderBy('id', 'desc')->get()->toArray();
        $categories = Category::orderBy('id', 'desc')->get()->toArray();
        $instructors = User::instructors()->orderBy('name')->get(['id','name'])->toArray();
       // $amenities =  Amenity::orderBy('id', 'desc')->get()->toArray();
        // dd($regions);
        
        return view('admin.course.create', compact( 'categories','instructors'));
    }
    public function store(Request $request){

        try {
          //  dd($request->all());
            $validator = Validator::make($request->all(), [
                'name' => 'required',
                'slug' => 'required',
                
                
                'category_id' => 'required',
                'instructor_id' => 'nullable|exists:users,id',
                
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

          
        
            $image = 'course-feature_image' . time() . '.' . $request->feature_image->extension();  
            $request->feature_image->move(public_path('assets/images/course'), $image);
            $course = new Course();
            $course->name = $request['name'];
            $course->feature_image = $image;
            $course->description = $request['description'];
            $course->category_id = $request['category_id'];
            $course->instructor_id = $request['instructor_id'] ?? null;
            $course->status = $request['status'] ?? 0;
            $course->meta_title = $request['meta_title'];
            $course->meta_keywords = $request['meta_keywords'];
            $course->meta_description = $request['meta_description'];
            $course->feature = $request['feature'] ?? 0;
            $course->trending = $request['trending'] ?? 0;
            $course->price = $request['price'] ?? 0;
            $course->offer_price = $request['offer_price'] ?? 0;
            $course->lessions = $request['lessions'] ?? '';
            $course->enroll_students = $request['enroll_students'] ?? '';
            
            $slug = SlugService::createSlug(Course::class, 'slug', $request['slug']);
            $course->slug = $slug;
            
            
            if ($course->save()) {
                // Handle curriculum data
                if ($request->has('curriculum_data')) {
                    $curriculumData = json_decode($request->curriculum_data, true);
                    
                    foreach ($curriculumData as $curriculumItem) {
                        if (!empty($curriculumItem['title'])) {
                            $course->curriculums()->create([
                                'title' => $curriculumItem['title'],
                                'description' => $curriculumItem['description'] ?? null,
                                'sort_order' => $curriculumItem['sort_order'] ?? 0,
                                'is_active' => $curriculumItem['is_active'] ?? true,
                                'additional_data' => !empty($curriculumItem['additional_data']) ? $curriculumItem['additional_data'] : null,
                            ]);
                        }
                    }
                }
              
                return response()->json([
                    'status' => true,
                    'errors' => [],
                    'msg' => 'Course Added successfully',
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'errors' => [$e->getMessage()],
                'msg' => 'An error occurred while adding the Course.',
            ]);
        }
        
    }
    public function edit(Request $request, $id){
      
        $data['categories'] = Category::orderBy('id', 'desc')->get()->toArray();
        $instructors = User::instructors()->orderBy('name')->get(['id','name'])->toArray();
        $course = Course::with('curriculums')->find($id);
        $data['course'] = $course->toArray();
        $data['instructors'] = $instructors;
      //dd($data);
        return view('admin.course.edit', $data);
    }
    public function update(Request $request){
       
        try {
           
              $validator = Validator::make($request->all(), [
                  'name' => 'required',
                  'slug' => 'required',
                  
                  'category_id' => 'required',
                  'instructor_id' => 'nullable|exists:users,id',
                
                  'description' => 'required',
                  'feature_image' => 'image|mimes:jpeg,png,jpg,svg',
                 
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
  
             
          
            
                
              
              $course = Course::find($request['id']);
            
              if($request->hasfile('feature_image')){
                if(!empty($course->feature_image)){

                
                $existingImagePath = public_path('assets/images/course' . $course->feature_image);
                if (file_exists($existingImagePath)) {
                    unlink($existingImagePath);
                }
            }
                 $image = 'course-feature_image' . time() . '.' . $request->feature_image->extension();
                $request->feature_image->move(public_path('assets/images/course'), $image);
                $course->feature_image = $image;
              }
              $course->name = $request['name'];
             
              $course->description = $request['description'];
              $course->category_id = $request['category_id'];
              $course->instructor_id = $request['instructor_id'] ?? null;
              $course->status = $request['status'] ?? 0;
              $course->feature = $request['feature'] ?? 0;
              $course->trending = $request['trending'] ?? 0;
              $course->meta_title = $request['meta_title'];
              $course->meta_keywords = $request['meta_keywords'];
              $course->meta_description = $request['meta_description'];
              $course->price = $request['price'] ?? 0;
            $course->offer_price = $request['offer_price'] ?? 0;
            $course->lessions = $request['lessions'] ?? '';
            $course->enroll_students = $request['enroll_students'] ?? '';

              if($request['slug'] != $course->slug){
                $slug = SlugService::createSlug(Course::class, 'slug', $request['slug']);
                $course->slug = $slug;
              }
              
              if ($course->save()) {
                
                // Handle curriculum data
                if ($request->has('curriculum_data')) {
                    $curriculumData = json_decode($request->curriculum_data, true);
                    
                    // Get existing curriculum IDs
                    $existingCurriculumIds = $course->curriculums()->pluck('id')->toArray();
                    $submittedCurriculumIds = [];
                    
                    foreach ($curriculumData as $curriculumItem) {
                        if (!empty($curriculumItem['title'])) {
                            $curriculumDataToSave = [
                                'title' => $curriculumItem['title'],
                                'description' => $curriculumItem['description'] ?? null,
                                'sort_order' => $curriculumItem['sort_order'] ?? 0,
                                'is_active' => $curriculumItem['is_active'] ?? true,
                                'additional_data' => !empty($curriculumItem['additional_data']) ? $curriculumItem['additional_data'] : null,
                            ];
                            
                            if (!empty($curriculumItem['id'])) {
                                // Update existing curriculum
                                $course->curriculums()->where('id', $curriculumItem['id'])->update($curriculumDataToSave);
                                $submittedCurriculumIds[] = $curriculumItem['id'];
                            } else {
                                // Create new curriculum
                                $curriculum = $course->curriculums()->create($curriculumDataToSave);
                                $submittedCurriculumIds[] = $curriculum->id;
                            }
                        }
                    }
                    
                    // Delete curriculum items that were removed
                    $curriculumIdsToDelete = array_diff($existingCurriculumIds, $submittedCurriculumIds);
                    if (!empty($curriculumIdsToDelete)) {
                        $course->curriculums()->whereIn('id', $curriculumIdsToDelete)->delete();
                    }
                }
                 
                  return response()->json([
                      'status' => true,
                      'errors' => [],
                      'msg' => 'Course updated successfully',
                  ]);
              }
          } catch (\Exception $e) {
              return response()->json([
                  'status' => false,
                  'errors' => [$e->getMessage()],
                  'msg' => 'An error occurred while adding the Course.',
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
      $course = Course::find($request->id);
      if($course->status){
        $course->status = 0;

      }else{
         $course->status = 1;
      }
      $course->save();
       return response()->json([
          'status' => true,
          'p_status' => $course->status,
          'msg' => 'Course Status updated successfully',
        ]);
    }
    
    public function destroy(Request $request, $id)
    {
        try {
            $course = Course::findOrFail($id);
            
            // Delete the feature image if it exists
            if (!empty($course->feature_image)) {
                $imagePath = public_path('assets/images/course/' . $course->feature_image);
                if (file_exists($imagePath)) {
                    unlink($imagePath);
                }
            }
            
            // Delete related galleries
            $course->galleries()->delete();
            
            // Delete the course
            $course->delete();
            
            return response()->json([
                'status' => true,
                'msg' => 'Course deleted successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'msg' => 'An error occurred while deleting the course.',
            ]);
        }
    }
    
    public function bulk_action(Request $request)
    {
        try {
            $action = $request->action;
            $courseIds = $request->course_ids;
            
            if (empty($courseIds)) {
                return response()->json([
                    'status' => false,
                    'msg' => 'Please select at least one course.',
                ]);
            }
            
            switch ($action) {
                case 'delete':
                    foreach ($courseIds as $id) {
                        $course = Course::find($id);
                        if ($course) {
                            // Delete the feature image if it exists
                            if (!empty($course->feature_image)) {
                                $imagePath = public_path('assets/images/course/' . $course->feature_image);
                                if (file_exists($imagePath)) {
                                    unlink($imagePath);
                                }
                            }
                            $course->galleries()->delete();
                            $course->delete();
                        }
                    }
                    $msg = 'Selected courses deleted successfully';
                    break;
                    
                case 'activate':
                    Course::whereIn('id', $courseIds)->update(['status' => 1]);
                    $msg = 'Selected courses activated successfully';
                    break;
                    
                case 'deactivate':
                    Course::whereIn('id', $courseIds)->update(['status' => 0]);
                    $msg = 'Selected courses deactivated successfully';
                    break;
                    
                default:
                    return response()->json([
                        'status' => false,
                        'msg' => 'Invalid action.',
                    ]);
            }
            
            return response()->json([
                'status' => true,
                'msg' => $msg,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'msg' => 'An error occurred while performing the action.',
            ]);
        }
    }

}