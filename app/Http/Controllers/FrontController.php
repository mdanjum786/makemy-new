<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

use App\Models\Course;
use App\Models\Category;
use App\Models\Gallery;
use App\Models\User;
use App\Models\Enquiry;
use App\Models\Privacy;
use App\Models\Term;
use App\Models\Slider;
use App\Models\Blog;
use App\Models\Partner;
use App\Models\Testimonial;
use App\Models\JobGuaranteeCourse;
use App\Models\InternshipProgram;
use App\Models\InternshipEnrollment;
use App\Models\Config;
use App\Models\PageSetting;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Mail\VerifyEmail;
use App\Mail\ForgetPassword;
use App\Mail\InternshipWelcomeMail;
use App\Mail\InternshipPaymentLinkMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Crypt;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use \Cviebrock\EloquentSluggable\Services\SlugService;
// use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class FrontController extends Controller
{
    //
    protected $event;

    public function __construct()
    {
       
    }
    public function index(Request $request){
     
        // Get active sliders
        $sliders = Slider::where('status', 1)->orderBy('id', 'desc')->get();
        
        // Get featured courses
        $featuredCourses = Course::with(['category', 'instructor'])
            ->where('status', 1)
            ->where('feature', 1)
            ->orderBy('id', 'desc')
            ->limit(6)
            ->get();
            
        // Get recent courses
        $recentCourses = Course::with(['category', 'instructor'])
            ->where('status', 1)
            ->orderBy('id', 'desc')
            ->limit(8)
            ->get();
            
        // Get categories for course filtering
        $categories = Category::where('status', 1)->orderBy('name', 'asc')->get();
        
        // Get recent blogs
        $recentBlogs = Blog::where('status', 1)
            ->orderBy('id', 'desc')
            ->limit(6)
            ->get();
            
        // Get instructor count
        $instructorCount = User::where('role_id', 3)->where('status', 1)->count();
        
        // Get student count (front users)
        $studentCount = User::where('role_id', 2)->where('status', 1)->count();
        
        // Get total courses count
        $totalCourses = Course::where('status', 1)->count();
        
        // Get featured instructors
        $featuredInstructors = User::where('role_id', 3)
            ->where('status', 1)
            ->orderBy('id', 'desc')
            ->limit(6)
            ->get();
            
        // Get active partners
        $partners = Partner::active()->ordered()->get();

        //dd($partners);

        $student_profiles_data = User::where('role_id', 2)->where('status', 1)->where('home_page', 1)->get();
        //dd($student_profiles_data);
        
        // Get testimonials
        $testimonials = Testimonial::active()->ordered()->get();
        
        // Get all active courses for dropdown
        $allCourses = Course::where('status', 1)->orderBy('name', 'asc')->get();

        // Get job guarantee courses
        $jobGuaranteeCourses = JobGuaranteeCourse::active()->ordered()->get();

        // Get internship programs
        $internships = InternshipProgram::active()->ordered()->limit(3)->get();
        
        return view('front.home', compact(
            'sliders', 
            'featuredCourses', 
            'recentCourses', 
            'categories', 
            'recentBlogs',
            'instructorCount',
            'studentCount',
            'totalCourses',
            'featuredInstructors',
            'partners',
            'testimonials',
            'allCourses',
            'student_profiles_data',
            'jobGuaranteeCourses',
            'internships'
        ));
    }
    public function detail(Request $request, $slug){
        $detail = Property::with(['amenities','category', 'location', 'region', 'developer', 'galleries' , 'user'])
        ->where('status', 1)
        ->where('slug', $slug)
        ->first();
        if (!$detail) {
            abort(404); // This will trigger a 404 error response
        }
        $detail = $detail->toArray();
        $similer_props = Property::with(['amenities','category', 'location', 'region', 'developer', 'galleries','user'])
        ->where('status', 1)
        ->where('location_id', $detail['location_id'])
        ->orderBy('id', 'desc')
        ->limit(6)
        ->get()->toArray();
        $faeture_props = Property::with(['amenities','category', 'location', 'region', 'developer', 'galleries'])
        ->where('status', 1)
        ->where('feature', 1)
        ->orderBy('id', 'desc')
        ->limit(4)
        ->get()->toArray();
        $recent_props = Property::with(['amenities','category', 'location', 'region', 'developer', 'galleries'])
        ->where('status', 1)
        ->orderBy('id', 'desc')
        ->limit(4)
        ->get()->toArray();

        return view('front.detail', compact('detail', 'faeture_props', 'similer_props', 'recent_props'));
    }
    public function propertyList(Request $request){
      
       $ptype = '';
       $location_slug = '';
       $type = '';
       $keysearch = '';
        $query = Property::with(['amenities','category', 'location', 'region', 'developer', 'galleries', 'user']);
        $query->where('status', 1);
        if ($request->filled('location')) {
            
            $location_slug = $request['location'];
            $location = Location::where('slug', $request['location'])->first();
            // dd($location);
            if($location){
                $query->where('location_id', $location->id);
            }
           
        }
        if ($request->filled('p-type')) {
            $ptype = $request['p-type'];
            $category = Category::where('slug', $request['p-type'])->first();
           // dd($category);
            if($category){
                $query->where('category_id', $category->id);
            }
           
        }
        if ($request->filled('type')) {
            $type = $request['type'];
            $query->where('type', $request['type']);
        
        }
        if ($request->filled('sort')) {
            $sort = $request['sort'];
        
        }else{
            $query->orderBy('id', 'desc');
        }

        if ($request->filled('q')) {
            $keysearch = $request['q'];
            $query->where('name', 'like', '%' . $request['q'] . '%');
        }

        $properties = $query->paginate(12);
        // if($locations){
        //     $posts->appends(['location' => $request->location]);	
        // }
        if($request->has('location')){
            $properties->appends(['location' => $request['location']]);
        }
         if($request->has('q')){
         $properties->appends(['q' => $request['q']]);
        }
         if($request->has('p-type')){
         $properties->appends(['p-type' => $request['p-type']]);
        }
        if($request->has('type')){
         $properties->appends(['type' => $request['type']]);
        }
      //dd($properties);
       // dd($properties);//{{ $properties->links('vendor.pagination.bootstrap-4') }}
       $locations = Location::where('status', 1)->get()->toArray();
       //$locations = Region::with('location')->where('status', 1)->get()->toArray();
       $propety_types = Category::where('status', 1)->get()->toArray();
    	return view('front.list', compact('properties', 'locations', 'propety_types', 'ptype', 'location_slug', 'type','keysearch'));
    }
     public function login(){
    	return view('front.login');
    }
     public function register(){
    	return view('front.register');
    }
    public function userAuth(Request $request){
        try{
            $validator = Validator::make($request->all(),
                [
                    'username' => 'required',
                    'password' => 'required'
                ]
            );
            if($validator->fails()){
                return response()->json(
                    [
                        'status' => false,
                        'errors' =>$validator->messages()->get('*'),
                        'msg' => 'username and password is required',
                    ],
                );
            }
            $username = $request->username;
            $type = filter_var($username , FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
            if (Auth::attempt([$type => $request->username, 'password' => $request->password, 'status' => 1], $request->boolean('remember'))) {
                $request->session()->regenerate();
                return response()->json(
                    [
                        'status'  => true,
                        'msg' => 'You are logged in.',
                    ],
                );
            }
            return response()->json(
                    [
                        'status' => false,
                        'msg' => 'The details are not correct, or the account is not activated yet.'
                    ],
            
            );
        }catch(\Exception $e){
            return response()->json(
                [
                    'status' => false,
                    'msg' => 'Something went wrong, please try again.'
                ]
            );
        }
    }
    public function userRegister(Request $request){
       // dd($request->all());
          try{
            $validator = Validator::make($request->all(),
                [
                    'name' => 'required|string|max:191',
                    'username' => ['required', 'regex:/^[A-Za-z0-9._-]{3,50}$/', 'unique:users'],
                    'email' => 'required|email|max:191|unique:users',
                    'password' => 'required|string|min:8',
                    'confirm_password' => 'required|same:password',
                ]
            );
            if($validator->fails()){
                return response()->json(
                    [
                        'status' => false,
                        'errors' =>$validator->messages()->get('*'),
                        'msg' => 'Please check the form.',
                    ],
                );
            }
            // Save and send together: if the email cannot be sent, the account is not kept,
            // so the student can simply try again.
            DB::transaction(function () use ($request) {
                $user = new User();
                $user->name = $request->name;
                $user->email = $request->email;
                $user->username = $request->username;
                $user->password = Hash::make($request->password);
                $user->role_id = 2;
                $user->save();

                $user->token = $this->makeAccountToken($user, 'verify', now()->addDays(3));
                Mail::to($user->email)->send(new VerifyEmail($user));
            });

            return response()->json(
                [
                    'status' => true,
                    'msg' => 'You are registered. Please open the link we emailed you to activate your account.',
                ],
            );
        }catch(\Throwable $e){
            report($e);
            return response()->json(
                [
                    'status' => false,
                    'msg' => 'Something went wrong, please try again.',
                ]
            );
        }
    }

    /**
     * Links sent by email carry a signed token. The key comes from APP_KEY, never from the code.
     */
    private function accountTokenKey(): string
    {
        return hash_hmac('sha256', 'account-link', (string) config('app.key'));
    }

    private function passwordFingerprint(User $user): string
    {
        return hash_hmac('sha256', (string) $user->password, $this->accountTokenKey());
    }

    private function makeAccountToken(User $user, string $purpose, $expiresAt): string
    {
        $data = [
            'sub' => (string) $user->id,
            'email' => $user->email,
            'purpose' => $purpose,
            'exp' => $expiresAt->getTimestamp(),
        ];
        if ($purpose === 'reset') {
            // Changes with the password, so a reset link works only once.
            $data['pwd'] = $this->passwordFingerprint($user);
        }

        return JWT::encode($data, $this->accountTokenKey(), 'HS256');
    }

    /** Returns the user the token was made for, or null if it is wrong, expired or already used. */
    private function userFromAccountToken(?string $token, string $purpose): ?User
    {
        try {
            $data = JWT::decode((string) $token, new Key($this->accountTokenKey(), 'HS256'));
        } catch (\Throwable $e) {
            return null;
        }
        if (($data->purpose ?? null) !== $purpose) {
            return null;
        }
        $user = User::where('id', $data->sub ?? 0)->where('email', $data->email ?? '')->first();
        if ($user && $purpose === 'reset' && !hash_equals($this->passwordFingerprint($user), (string) ($data->pwd ?? ''))) {
            return null;
        }

        return $user;
    }

    public function validateUsername(Request $request)
    {
        $username = $request->get('username');
        $exists = User::where('username', $username)->exists();
        if($exists){
            return "false";
        }
        return "true";
       
        
    }
     public function validateEmail(Request $request)
    {
        $email = $request->get('email');
        $exists = User::where('email', $email)->exists();
        if($exists){
            return "false";
        }
        return "true";
       
        
    }
    public function verifyUserByToken(Request $request, $token){
        $user = $this->userFromAccountToken($token, 'verify');
        if(!$user){
            return redirect()->route('front.user.verified-user')->with(['msg' => 'This link is not valid or has expired. Use "Forgot password" on the login page to get a new one.', 'status' => false]);
        }
        if($user->status){
            return redirect()->route('front.user.verified-user')->with(['msg' => 'Your account is already active. You can log in.', 'status' => true]);
        }
        $user->status = 1;
        $user->save();
        return redirect()->route('front.user.verified-user')->with(['msg' => 'Your account is active. You can log in now.', 'status' => true]);
    }
    public function verified_user(Request $request){
        return view('front.user.verified-user');
    }
    public function forget_password(Request $request){
         return view('front.user.forget-password');
    }
    public function forget_password_link(Request $request){
        //forget-password-link
        try{
            $user = User::where('email',$request->email)->first();
            if($user){
                $user->token = $this->makeAccountToken($user, 'reset', now()->addHour());
                Mail::to($user->email)->send(new ForgetPassword($user));
                 return response()->json(
                    [
                        'status' => true,
                        'msg' => 'We have emailed you a link to set a new password. It works for one hour.',
                        // 'url' => url('/') . '/thankyou/' . md5($user->id)
                    ],
                );
            }
             return response()->json(
                    [
                        'status' => false,
                        'msg' => 'User not found',
                        // 'url' => url('/') . '/thankyou/' . md5($user->id)
                    ],
            );

        }catch(\Throwable $e){
            report($e);
             return response()->json(
                    [
                        'status' => false,
                        'msg' => 'Something went wrong, please try again.',
                        // 'url' => url('/') . '/thankyou/' . md5($user->id)
                    ],
            );
        }
        
    }

    public function reset_password_form(Request $request, $token){
      

      return view('front.user.reset-password', compact('token'));
    }

    public function reset_password(Request $request){
        $validator = Validator::make($request->all(), [
            'password' => 'required|string|min:6',
            'confirm_password' => 'required|same:password',
        ]);
        if($validator->fails()){
            return response()->json(
                [
                    'status' => false,
                    'errors' => $validator->messages()->get('*'),
                    'msg' => 'Please check the password fields.',
                ],
            );
        }
        try{
            $user = $this->userFromAccountToken($request->token, 'reset');
            if(!$user){
                return response()->json(
                    [
                        'status' => false,
                        'msg' => 'This link is not valid or has expired. Please ask for a new one.',
                    ],
                );
            }
            // Opening the emailed link also proves the address, so this activates the account.
            $user->status = 1;
            $user->password = Hash::make($request->password);
            $user->save();
            return response()->json(
                [
                    'status' => true,
                    'msg' => 'Your password is changed. You can log in now.',
                ],
            );
        }catch(\Throwable $e){
            report($e);
            return response()->json(
                [
                    'status' => false,
                    'msg' => 'Something went wrong, please try again.',
                ],
            );
        }
    }
    public function dashboard(){
        $enrolled = InternshipEnrollment::where('user_id', Auth::id())->where('payment_status', 'paid')->count();
        $enquiries = Enquiry::where('user_id', Auth::id())->latest('id')->limit(4)->get();
        return view('front.user.dashboard', compact('enrolled', 'enquiries'));
    }
    public function profile(Request $request){
         return view('front.user.profile');
    }
    public function update_profile(Request $request){
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:191',
            'phone' => ['required', 'regex:/^[0-9+ \-]{10,16}$/'],
            'bio' => 'nullable|string|max:1000',
            'profile_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'msg' => 'Please check your details.',
                'errors' => $validator->errors(),
            ]);
        }
        try {
            $user = Auth::user();
            $oldPhoto = null;
            if ($request->hasFile('profile_image')) {
                $photo = 'user_' . $user->id . '_' . time() . '.' . $request->file('profile_image')->extension();
                $request->file('profile_image')->move(public_path('assets/images/users'), $photo);
                $oldPhoto = $user->avatar;
                $user->avatar = $photo;
            }
            $user->name = $request->name;
            $user->phone = $request->phone;
            $user->bio = $request->bio;
            $user->save();

            if ($oldPhoto && is_file(public_path('assets/images/users/' . basename($oldPhoto)))) {
                unlink(public_path('assets/images/users/' . basename($oldPhoto)));
            }

            return response()->json(['status' => true, 'msg' => 'Your profile is saved.']);
        } catch (\Throwable $e) {
            report($e);
            return response()->json(['status' => false, 'msg' => 'Something went wrong, please try again.']);
        }
    }

    public function my_properties(Request $request){
        $properties = Property::with(['amenities','category', 'location', 'region', 'developer', 'galleries'])
        ->where('user_id', Auth::user()->id)->get()->toArray();
        return view('front.user.my-properties', compact('properties'));
    }
    public function add_property(){
        $regions = Region::with('location')->orderBy('id', 'desc')->get()->toArray();
        $developers = Developer::orderBy('id', 'desc')->get()->toArray();
        $categories = Category::orderBy('id', 'desc')->get()->toArray();
        $amenities =  Amenity::orderBy('id', 'desc')->get()->toArray();
        // dd($regions);
        
        return view('front.user.add-property', compact('regions', 'developers', 'categories', 'amenities'));
    }
    public function store_property(Request $request){
         try {
          //  dd($request->all());
            $validator = Validator::make($request->all(), [
                'name' => 'required',
                'slug' => 'required',
                'price' => 'required',
                'type' => 'required',
                'category_id' => 'required',
                'developer_id' => 'required',
                'region_id' => 'required',
                'description' => 'required',
                'feature_image' => 'required|image|mimes:jpeg,png,jpg,svg',
                'bed' => 'required',
                'bath' => 'required',
                'garage' => 'required',
                'status' => 'required',
                'size' => 'required',
                // 'amenites[]' => 'required'
            ],[
                'region_id.required' => 'The location field is required.',
                // 'amenites[].required' => 'Please select amenities'
            ]);
        
            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'errors' => $validator->messages()->get('*'),
                    'msg' => '',
                ]);
            }

            if($request->hasfile('floor_plan')){
                $image = 'properties-floor_plan' . time() . '.' . $request->floor_plan->extension();  
            }
        
            $image = 'properties-feature_image' . time() . '.' . $request->feature_image->extension();  
            $request->feature_image->move(public_path('assets/images/property'), $image);
            $property = new Property();
            $property->name = $request['name'];
            $property->feature_image = $image;
            $property->type = $request['type'];
            $property->description = $request['description'];
            $property->location_id = $request['location_id'];
            $property->region_id = $request['region_id'];
            $property->developer_id = $request['developer_id'];
            $property->category_id = $request['category_id'];
            $property->user_id = Auth::user()->id;
            $property->price = $request['price'];
            $property->bath = $request['bath'];
            $property->bed = $request['bed'];
            $property->garage = $request['garage'];
            $property->size = $request['size'] ;
            $property->status = $request['status'] ?? 0;
            $property->meta_title = $request['meta_title'];
            $property->meta_keywords = $request['meta_keywords'];
            $property->meta_description = $request['meta_description'];
            
            $slug = SlugService::createSlug(Property::class, 'slug', $request['slug']);
            $property->slug = $slug;
              // Loop through the questions and answers
              $faq = [];

              if(isset($request['faq']['question'])){
                //echo 'ddkkkkkkk';
        foreach($request['faq']['question'] as $index => $question) {
            if (isset($request['faq']['answer'][$index])) {
                $answer = $request['faq']['answer'][$index];

                // Check if both question and answer are not empty
                if (!empty($question) && !empty($answer)) {
                    // Create a new FAQ entry
                   // echo 'testtt';
                    $faq[] = [
                        'question' => $question,
                        'answer' => $answer,
                    ];
                }
            }
        }
    }
    //dd($request['faq']);
        $property->faq = '';
        if(count($faq)){
            $property->faq = json_encode($faq);
        }
            
            if ($property->save()) {
                $i= 1;
                $gal_data =[];
                if ($request->hasfile('image_gal')) {
                    foreach ($request->file('image_gal') as $gal_image) {
                        $image_name = 'properties-' .$i++ . $property->id . Auth::user()->id . '.' . time() . '.' . $gal_image->extension();  
                        $gal_image->move(public_path('assets/images/property'), $image_name);
                        $gal_data[]=[
                            'image' => $image_name,
                            'property_id' =>$property->id,
                            'created_at' => Carbon::now(),
                            'updated_at' => Carbon::now()
                        ];
                    }
                }
                if(count($gal_data)){
                    Gallery::insert($gal_data);
                }
                $amenities = explode(',', $request->amenity);
               // dd($amenities);
                $property->amenities()->attach($amenities);
                return response()->json([
                    'status' => true,
                    'errors' => [],
                    'msg' => 'Property Added successfully',
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'errors' => [$e->getMessage()],
                'msg' => 'An error occurred while adding the Property.',
            ]);
        }
        
    }
    public function edit_properties(Request $request, $id){
        $data['regions'] = Region::with('location')->orderBy('id', 'desc')->get()->toArray();
        $data['developers'] = Developer::orderBy('id', 'desc')->get()->toArray();
        $data['categories'] = Category::orderBy('id', 'desc')->get()->toArray();
        $data['amenities'] =  Amenity::orderBy('id', 'desc')->get()->toArray();
        $data['property'] =Property::whereRaw('MD5(id) = ?', [$id])
                    ->with(['galleries', 'amenities'])
                    ->first();
                    if(!$data['property']){
                        abort(404); 
                    }
                 $data['property'] =  $data['property']->toArray();
                   // dd($data);

            
        return view('front.user.edit-property', $data);
    }

    public function update_property(Request $request){

        try {
            //  dd($request->all());
              $validator = Validator::make($request->all(), [
                  'name' => 'required',
                  'slug' => 'required',
                  'price' => 'required',
                  'type' => 'required',
                  'category_id' => 'required',
                  'developer_id' => 'required',
                  'region_id' => 'required',
                  'description' => 'required',
                  'feature_image' => 'image|mimes:jpeg,png,jpg,svg',
                  'bed' => 'required',
                  'bath' => 'required',
                  'garage' => 'required',
                  'status' => 'required',
                  'size' => 'required',
                  // 'amenites[]' => 'required'
              ],[
                  'region_id.required' => 'The location field is required.',
                  // 'amenites[].required' => 'Please select amenities'
              ]);
          
              if ($validator->fails()) {
                  return response()->json([
                      'status' => false,
                      'errors' => $validator->messages()->get('*'),
                      'msg' => '',
                  ]);
              }
  
             
          
            
                
              
              $property = Property::find($request['id']);
              if($request->hasfile('floor_plan')){
                if(isset($property->floor_plan) && !empty($property->floor_plan)){

                $existingImagePath = public_path('assets/images/property' . $property->floor_plan);
                if (file_exists($existingImagePath)) {
                    unlink($existingImagePath);
                }
            }
                $floor_plan = 'properties-floor_plan' . time() . '.' . $request->floor_plan->extension(); 
                $request->floor_plan->move(public_path('assets/images/property'), $floor_plan);
                $property->floor_plan =  $floor_plan;
            }
              if($request->hasfile('feature_image')){
                if(!empty($property->feature_image)){

                
                $existingImagePath = public_path('assets/images/property' . $property->feature_image);
                if (file_exists($existingImagePath)) {
                    unlink($existingImagePath);
                }
            }
                 $image = 'properties-feature_image' . time() . '.' . $request->feature_image->extension();
                $request->feature_image->move(public_path('assets/images/property'), $image);
                $property->feature_image = $image;
              }
              $property->name = $request['name'];
             
              $property->type = $request['type'];
              $property->description = $request['description'];
              $property->location_id = $request['location_id'];
              $property->region_id = $request['region_id'];
              $property->developer_id = $request['developer_id'];
              $property->category_id = $request['category_id'];
              $property->price = $request['price'];
              $property->bath = $request['bath'];
              $property->bed = $request['bed'];
              $property->garage = $request['garage'];
              $property->size = $request['size'] ;
              $property->status = $request['status'] ?? 0;
              $property->meta_title = $request['meta_title'];
              $property->meta_keywords = $request['meta_keywords'];
              $property->meta_description = $request['meta_description'];

              if($request['slug'] != $property->slug){
                $slug = SlugService::createSlug(Property::class, 'slug', $request['slug']);
                $property->slug = $slug;
              }
              
           
                // Loop through the questions and answers
                $faq = [];
  
                if(isset($request['faq']['question'])){
                  //echo 'ddkkkkkkk';
          foreach($request['faq']['question'] as $index => $question) {
              if (isset($request['faq']['answer'][$index])) {
                  $answer = $request['faq']['answer'][$index];
  
                  // Check if both question and answer are not empty
                  if (!empty($question) && !empty($answer)) {
                      // Create a new FAQ entry
                     // echo 'testtt';
                      $faq[] = [
                          'question' => $question,
                          'answer' => $answer,
                      ];
                  }
              }
          }
      }
      //dd($request['faq']);
          $property->faq = '';
          if(count($faq)){
              $property->faq = json_encode($faq);
          }
              
              if ($property->save()) {
                  $i= 1;
                  $gal_data =[];
                  if ($request->hasfile('image_gal')) {
                      foreach ($request->file('image_gal') as $gal_image) {
                          $image_name = 'properties-' .$i++ . $property->id . Auth::user()->id . '.' . time() . '.' . $gal_image->extension();  
                          $gal_image->move(public_path('assets/images/property'), $image_name);
                          $gal_data[]=[
                              'image' => $image_name,
                              'property_id' =>$property->id,
                              'created_at' => Carbon::now(),
                              'updated_at' => Carbon::now()
                          ];
                      }
                  }
                  if(count($gal_data)){
                      Gallery::insert($gal_data);
                  }
                 
                  if($request->filled('amenity')){
                    $amenities = explode(',', $request->amenity);
                    // dd($amenities);
                     $property->amenities()->sync($amenities);
                  }
                 
                  return response()->json([
                      'status' => true,
                      'errors' => [],
                      'msg' => 'Property updated successfully',
                  ]);
              }
          } catch (\Exception $e) {
              return response()->json([
                  'status' => false,
                  'errors' => [$e->getMessage()],
                  'msg' => 'An error occurred while adding the Property.',
              ]);
          }
    }

    public function toggleWishlist(Request $request) {
        $user = auth()->user();
        if (!$user) {
            return response()->json(['message' => 'Your are not logged in' ,'status' =>false]);
        }
        $wishlistExists = $user->wishlists()->where('property_id', $request->id)->exists();

        if ($wishlistExists) {
            return response()->json(['message' => 'This property is already in your wishlist.', 'status' =>false]);
        } else {
            $user->wishlists()->toggle($request->id);
            return response()->json(['message' => 'Wishlist added successfully.', 'status' =>true]);
        }
    }
    public function property_enquiry(Request $request){
        try{
            $enquiry = new Enquiry();

            $enquiry->name = $request->name;
            $enquiry->contact_no = $request->contact_no;
            $enquiry->email = $request->email;
            $enquiry->msg = $request->msg;
            $enquiry->user_id = $request->user_id;
            if($enquiry->save()){
                return response()->json([
                  'status' => true,
                 
                  'msg' => 'Propery Enquiry submitted successfully',
              ]);
            }
             return response()->json([
                  'status' => false,
                 
                  'msg' => 'Something wrong, please try again!',
              ]);

        }catch(\Exception $e){
             return response()->json([
                  'status' => false,
                 
                  'msg' => 'Something wrong, please try again!',
              ]);
        }
    }
    public function my_enquiry(Request $request){
        $query = Enquiry::query();
        if(Auth::user()->role_id == 2){
            $query->where('user_id', Auth::user()->id);
        }
        $query->orderBy('id', 'desc');
        $enquiry_list =$query->get()->toArray();
        return view('front.user.my_enquiry', compact('enquiry_list'));
    }
    public function fav_list(Request $request){
        $wishlists = Auth::user()->wishlists->toArray();
        
       // dd($wishlists);
         return view('front.user.fav-list', compact('wishlists'));
    }
    public function privacy_policy(){
        $privacy = Privacy::first();
        return view('front.privacy-policy', compact('privacy'));
    }

      public function terms(){
        $terms = Term::first();
        return view('front.terms', compact('terms'));
    }
    public function course_list(Request $request){
        // Build query for courses
        $query = Course::with(['category', 'instructor'])
            ->where('status', 1)
            ->orderBy('id', 'desc');

        // Get courses with pagination (12 courses per page)
        $courses = $query->paginate(12);

        $pageSetting = PageSetting::forPage('course_list');
        $jobCourses = JobGuaranteeCourse::active()->ordered()->get();
        return view('front.course-list', compact('courses', 'jobCourses', 'pageSetting'));
    }
       public function course_detail(Request $request, $slug){
        $course = Course::with(['category', 'galleries', 'activeCurriculums','instructor'])
            ->where('slug', $slug)
            ->where('status', 1)
            ->first();
            
        if (!$course) {
            abort(404);
        }
        
        // Get related courses from the same category
        $relatedCourses = Course::with('category')
            ->where('category_id', $course->category_id)
            ->where('id', '!=', $course->id)
            ->where('status', 1)
            ->limit(3)
            ->get();

        $pageSetting = PageSetting::forPage('course_detail');
            
        return view('front.course-detail', compact('course', 'relatedCourses', 'pageSetting'));
    }

    public function blog_list(Request $request)
    {
        $blogs = Blog::with(['author', 'category'])
            ->where('status', 1)
            ->when($request->search, fn ($query, $search) => $query->where('name', 'like', '%'.$search.'%'))
            ->when($request->category, fn ($query, $category) => $query->where('category_id', $category))
            ->orderBy('id', 'desc')
            ->paginate(9)
            ->withQueryString();

        // Get recent blogs for sidebar
        $recentBlogs = Blog::with(['author'])
            ->where('status', 1)
            ->orderBy('id', 'desc')
            ->limit(5)
            ->get();

        // Get categories for filtering
        $categories = Category::where('status', 1)->orderBy('name', 'asc')->get();

        $pageSetting = PageSetting::forPage('blog_list');
        return view('front.blog-list', compact('blogs', 'recentBlogs', 'categories', 'pageSetting'));
    }

    public function blog_detail(Request $request, $slug)
    {
        $blog = Blog::with(['author', 'category'])
            ->where('slug', $slug)
            ->where('status', 1)
            ->first();
            
        if (!$blog) {
            abort(404);
        }
        
        // Get related blogs from the same category (if category_id exists)
        $relatedBlogs = collect();
        if ($blog->category_id) {
            $relatedBlogs = Blog::with(['author'])
                ->where('category_id', $blog->category_id)
                ->where('id', '!=', $blog->id)
                ->where('status', 1)
                ->limit(3)
                ->get();
        }
        
        // If no related blogs found by category, get recent blogs instead
        if ($relatedBlogs->isEmpty()) {
            $relatedBlogs = Blog::with(['author'])
                ->where('id', '!=', $blog->id)
                ->where('status', 1)
                ->orderBy('id', 'desc')
                ->limit(3)
                ->get();
        }

        // Get recent blogs for sidebar
        $recentBlogs = Blog::with(['author'])
            ->where('status', 1)
            ->where('id', '!=', $blog->id)
            ->orderBy('id', 'desc')
            ->limit(5)
            ->get();

        // Get categories for sidebar
        $categories = Category::where('status', 1)->orderBy('name', 'asc')->get();

        $pageSetting = PageSetting::forPage('blog_detail');

        return view('front.blog-detail', compact('blog', 'relatedBlogs', 'recentBlogs', 'categories', 'pageSetting'));
    }

    // Change Password Methods
    public function change_password()
    {
        return view('front.user.change-password');
    }

    public function update_password(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'current_password' => 'required',
            'password' => 'required|min:8|confirmed',
            'password_confirmation' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'msg' => 'Validation failed',
                'errors' => $validator->errors()
            ]);
        }

        $user = Auth::user();

        // Check current password
        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json([
                'status' => false,
                'msg' => 'Current password is incorrect'
            ]);
        }

        // Update password
        $user->password = Hash::make($request->password);
        $user->save();

        return response()->json([
            'status' => true,
            'msg' => 'Password updated successfully'
        ]);
    }

    // Resume Upload Methods
    public function resume_upload()
    {
        return view('front.user.resume-upload');
    }

    public function upload_resume(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'resume_file' => 'required|file|mimes:pdf,doc,docx|max:5120', // 5MB max
            'resume_title' => 'nullable|string|max:255',
            'resume_notes' => 'nullable|string|max:1000'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'msg' => 'Validation failed',
                'errors' => $validator->errors()
            ]);
        }

        $user = Auth::user();

        // Handle file upload
        if ($request->hasFile('resume_file')) {
            $file = $request->file('resume_file');
            $filename = time() . '_' . $user->id . '_' . $file->getClientOriginalName();
            
            // Create directory if it doesn't exist
            $uploadPath = public_path('assets/resumes');
            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }
            
            $file->move($uploadPath, $filename);
            
            // Delete old resume if exists
            if ($user->resume_file && file_exists(public_path('assets/resumes/' . $user->resume_file))) {
                unlink(public_path('assets/resumes/' . $user->resume_file));
            }
            
            // Update user record
            $user->resume_file = $filename;
            $user->resume_title = $request->resume_title;
            $user->resume_notes = $request->resume_notes;
            $user->resume_updated_at = now();
            $user->save();
        }

        return response()->json([
            'status' => true,
            'msg' => 'Resume uploaded successfully'
        ]);
    }

    public function delete_resume(Request $request)
    {
        $user = Auth::user();
        
        if ($user->resume_file && file_exists(public_path('assets/resumes/' . $user->resume_file))) {
            unlink(public_path('assets/resumes/' . $user->resume_file));
        }
        
        $user->resume_file = null;
        $user->resume_title = null;
        $user->resume_notes = null;
        $user->resume_updated_at = null;
        $user->save();

        return response()->json([
            'status' => true,
            'msg' => 'Resume deleted successfully'
        ]);
    }

    // Enquiry Form Methods
    public function enquiry_form()
    {
        $courseNames = JobGuaranteeCourse::where('status', 1)->pluck('name')
            ->merge(Course::where('status', 1)->pluck('name'))->unique()->sort()->values();
        return view('front.user.enquiry-form', compact('courseNames'));
    }

    public function submit_enquiry(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:10',
            'enquiry_type' => 'required|in:course,technical,general',
            'priority' => 'required|in:low,medium,high',
            'course_interest' => 'nullable|string|max:255'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'msg' => 'Validation failed',
                'errors' => $validator->errors()
            ]);
        }

        // Create enquiry record
        $enquiry = new Enquiry();
        $enquiry->user_id = Auth::id(); // Will be null if user is not logged in
        $enquiry->name = $request->name;
        $enquiry->email = $request->email;
        $enquiry->contact_no = $request->phone; // Use contact_no field
        $enquiry->phone = $request->phone; // Also set phone field
        $enquiry->subject = $request->subject;
        $enquiry->msg = $request->message; // Use msg field
        $enquiry->message = $request->message; // Also set message field
        $enquiry->enquiry_type = $request->enquiry_type;
        $enquiry->priority = $request->priority;
        $enquiry->course_interest = $request->course_interest;
        $enquiry->contact_time = $request->contact_time;
        $enquiry->issue_type = $request->issue_type;
        $enquiry->device_info = $request->device_info;
        $enquiry->follow_up = $request->has('follow_up') ? 1 : 0;
        $enquiry->status = 'pending';
        $enquiry->save();

        // Send notification email to admin (you can implement this)
        // Mail::to('admin@makemycarrier.com')->send(new EnquiryNotification($enquiry));

        return response()->json([
            'status' => true,
            'msg' => 'Your enquiry has been submitted successfully. We will get back to you within 24-48 hours.'
        ]);
    }

    // Join Us Form Submission
    public function submit_join_us(Request $request)
    {
        try {
            \Log::info('Join Us form submission received', $request->all());
            \Log::info('Database connection test', ['connection' => config('database.default')]);
            
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'phone' => 'required|string|max:20',
                'course_interest' => 'required|string|max:255',
            ]);

            if ($validator->fails()) {
                \Log::error('Join Us form validation failed', $validator->errors()->toArray());
                return response()->json([
                    'status' => false,
                    'msg' => 'Validation failed',
                    'errors' => $validator->errors()
                ]);
            }

            // Create enquiry record - using the correct column names from the database
            $enquiry = new Enquiry();
            $enquiry->name = $request->name;
            $enquiry->email = $request->email;
            $enquiry->contact_no = $request->phone; // Using contact_no instead of phone
            $enquiry->course_interest = $request->course_interest;
            $enquiry->subject = 'Join Us - Talk With Our Expert';
            $enquiry->msg = "User wants to talk with our expert about: " . $request->course_interest; // Using msg instead of message
            $enquiry->enquiry_type = 'course';
            $enquiry->priority = 'medium';
            $enquiry->status = 'pending';
            $enquiry->user_id = null; // Since this is a public form
            $enquiry->save();
            
            \Log::info('Join Us enquiry saved successfully', ['enquiry_id' => $enquiry->id]);
            return response()->json([
                'status' => true,
                'msg' => 'Thank you for your interest! Our expert will contact you within 24 hours.'
            ]);
        } catch (\Exception $e) {
            \Log::error('Join Us form submission error', ['error' => $e->getMessage()]);
            return response()->json([
                'status' => false,
                'msg' => 'An error occurred. Please try again later.' . $e->getMessage()
            ]);
        }
    }

    /**
     * Display job guarantee course detail
     */
    public function job_guarantee_course_detail($slug)
    {
        $course = JobGuaranteeCourse::where('slug', $slug)
            ->where('status', true)
            ->firstOrFail();

        // Get related courses (other active courses)
        $relatedCourses = JobGuaranteeCourse::where('status', true)
            ->where('id', '!=', $course->id)
            ->active()
            ->ordered()
            ->limit(3)
            ->get();

        return view('front.job-guarantee-course-detail', compact('course', 'relatedCourses'));
    }

    /**
     * Handle job guarantee course registration
     */
    public function job_guarantee_course_register(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email',
                'phone' => 'required|string|max:20',
                'course_name' => 'required|string',
                'training_mode' => 'required|in:online,offline',
                'message' => 'nullable|string'
            ]);

            // Create enquiry record
            $enquiry = new Enquiry();
            $enquiry->name = $validated['name'];
            $enquiry->email = $validated['email'];
            $enquiry->contact_no = $validated['phone'];
            $enquiry->course_interest = $validated['course_name'];
            $enquiry->subject = 'Job Guarantee Course Registration - ' . $validated['course_name'];
            $enquiry->msg = 'Training Mode: ' . ucfirst($validated['training_mode']) . '\nMessage: ' . ($validated['message'] ?? '');
            $enquiry->enquiry_type = 'course';
            $enquiry->priority = 'high';
            $enquiry->status = 'pending';
            $enquiry->user_id = auth()->check() ? auth()->id() : null;
            $enquiry->save();

            // Send confirmation email (optional)
            // Mail::to($validated['email'])->send(new CourseRegistrationConfirmation($validated));

            \Log::info('Job Guarantee Course registration saved', ['enquiry_id' => $enquiry->id]);

            return response()->json([
                'status' => true,
                'msg' => 'Thank you for registering! We will contact you within 24 hours to confirm your registration.'
            ]);
        } catch (\Exception $e) {
            \Log::error('Job Guarantee Course registration error', ['error' => $e->getMessage()]);
            return response()->json([
                'status' => false,
                'msg' => 'An error occurred. Please try again later.'
            ], 500);
        }
    }

    /**
     * Display internship program listing page
     */
    public function internship_list()
    {
        $config_data  = \App\Models\Config::first();
        $programs     = InternshipProgram::active()->ordered()->paginate(9);
        $pageSetting  = PageSetting::forPage('internship_list');
        return view('front.internship-list', compact('config_data', 'programs', 'pageSetting'));
    }

    /**
     * Display internship program detail page
     */
    public function internship_detail($slug)
    {
        $config_data = \App\Models\Config::first();
        $internship  = InternshipProgram::active()->where('slug', $slug)->firstOrFail();
        $pageSetting = PageSetting::forPage('internship_detail');

        // Other active programs for sidebar/related section
        $otherPrograms = InternshipProgram::active()
            ->where('id', '!=', $internship->id)
            ->ordered()
            ->limit(4)
            ->get();

        return view('front.internship-detail', compact('config_data', 'internship', 'pageSetting', 'otherPrograms'));
    }

    /**
     * Display internship program page (legacy single-page, kept for backward compat)
     */
    public function internship()
    {
        // The old single page showed one program and its own form. The list has every program.
        return redirect()->route('front.internship.list');
    }

    /**
     * Send OTP for verification
     */
    public function sendOtp(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'type' => 'required|in:email,phone',
                'value' => 'required',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'msg' => 'Validation failed',
                    'errors' => $validator->errors()
                ]);
            }

            $otp = rand(100000, 999999);
            $type = $request->type;
            $value = $request->value;

            // Store OTP in session
            $request->session()->put('otp_' . $type, [
                'value' => $value,
                'otp' => $otp,
                'expires_at' => now()->addMinutes(10)
            ]);

            // For demo purposes, we'll just log the OTP (in production, you'd send actual email/SMS)
            \Log::info('OTP sent', ['type' => $type, 'value' => $value, 'otp' => $otp]);

            // In a real scenario, you'd send the OTP via email/SMS here
            // Example for email:
            // Mail::to($value)->send(new OtpMail($otp));

            return response()->json([
                'status' => true,
                'msg' => 'OTP sent successfully! Please check your ' . $type . '. (For demo: OTP is ' . $otp . ')'
            ]);
        } catch (\Exception $e) {
            \Log::error('OTP send error', ['error' => $e->getMessage()]);
            return response()->json([
                'status' => false,
                'msg' => 'An error occurred. Please try again later.'
            ]);
        }
    }

    /**
     * Verify OTP
     */
    public function verifyOtp(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'type' => 'required|in:email,phone',
                'value' => 'required',
                'otp' => 'required|digits:6',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'msg' => 'Validation failed',
                    'errors' => $validator->errors()
                ]);
            }

            $sessionOtp = $request->session()->get('otp_' . $request->type);

            if (!$sessionOtp) {
                return response()->json([
                    'status' => false,
                    'msg' => 'OTP expired or not sent. Please request a new OTP.'
                ]);
            }

            if ($sessionOtp['value'] != $request->value) {
                return response()->json([
                    'status' => false,
                    'msg' => 'Invalid OTP request.'
                ]);
            }

            if (now()->greaterThan($sessionOtp['expires_at'])) {
                return response()->json([
                    'status' => false,
                    'msg' => 'OTP expired. Please request a new OTP.'
                ]);
            }

            if ($sessionOtp['otp'] != $request->otp) {
                return response()->json([
                    'status' => false,
                    'msg' => 'Invalid OTP. Please try again.'
                ]);
            }

            // Mark as verified in session
            $request->session()->put('verified_' . $request->type, $request->value);

            return response()->json([
                'status' => true,
                'msg' => $request->type . ' verified successfully!'
            ]);
        } catch (\Exception $e) {
            \Log::error('OTP verify error', ['error' => $e->getMessage()]);
            return response()->json([
                'status' => false,
                'msg' => 'An error occurred. Please try again later.'
            ]);
        }
    }

    /**
     * Handle internship enquiry submission.
     * Creates user if not exists, stores enquiry, sends payment link by email.
     */
    public function internship_enquiry(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'name'             => 'required|string|max:255',
                'email'            => 'required|email|max:255',
                'phone'            => 'required|string|digits:10|regex:/^[6-9]\d{9}$/',
                'internship_type'  => 'required|string|max:255',
                'internship_id'    => 'nullable|integer|exists:internship_programs,id',
                'message'          => 'nullable|string',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'msg'    => 'Validation failed',
                    'errors' => $validator->errors()
                ]);
            }

            // ── Find or create the user ───────────────────────────
            $isNewUser   = false;
            $rawPassword = null;
            $user = User::where('email', $request->email)->first();

            if (!$user) {
                $isNewUser   = true;
                $rawPassword = Str::random(10);
                $user = User::create([
                    'name'     => $request->name,
                    'email'    => $request->email,
                    'username' => Str::slug($request->name) . rand(100, 999),
                    'password' => Hash::make($rawPassword),
                    'role_id'  => 2,
                    'status'   => 1,
                ]);
            }

            // ── Store enquiry ──────────────────────────────────────
            $enquiry                   = new Enquiry();
            $enquiry->user_id          = $user->id;
            $enquiry->name             = $request->name;
            $enquiry->email            = $request->email;
            $enquiry->contact_no       = $request->phone;
            $enquiry->phone            = $request->phone;
            $enquiry->course_interest  = $request->internship_type;
            $enquiry->subject          = 'Internship Program Enquiry - ' . $request->internship_type;
            $enquiry->msg              = $request->message ?: 'Interested in ' . $request->internship_type . ' internship';
            $enquiry->message          = $enquiry->msg;
            $enquiry->enquiry_type     = 'course';
            $enquiry->priority         = 'medium';
            $enquiry->status           = 'pending';
            $enquiry->save();

            // ── Build payment URL ──────────────────────────────────
            $program = $request->internship_id
                ? InternshipProgram::find($request->internship_id)
                : null;

            $paymentToken = base64_encode(json_encode([
                'user_id'    => $user->id,
                'enquiry_id' => $enquiry->id,
                'program_id' => $program?->id,
                'exp'        => now()->addHours(48)->timestamp,
            ]));

            $paymentUrl = route('front.internship.payment', ['token' => $paymentToken]);

            // ── Send email ─────────────────────────────────────────
            try {
                if ($isNewUser) {
                    Mail::to($user->email)->send(new InternshipWelcomeMail($user, $rawPassword, $paymentUrl));
                } elseif ($program) {
                    Mail::to($user->email)->send(new InternshipPaymentLinkMail($user, $program, $paymentUrl));
                }
            } catch (\Exception $mailEx) {
                \Log::error('Internship enquiry mail error', ['error' => $mailEx->getMessage()]);
            }

            // no OTP session to clear

            \Log::info('Internship enquiry saved', ['enquiry_id' => $enquiry->id, 'user_id' => $user->id]);

            $msg = $program && $program->hasFee()
                ? 'Thank you! A payment link has been sent to your email. Please check your inbox to complete enrolment.'
                : 'Thank you for your enquiry! Our team will contact you within 24 hours.';

            return response()->json(['status' => true, 'msg' => $msg, 'payment_url' => $paymentUrl]);

        } catch (\Exception $e) {
            \Log::error('Internship enquiry submission error', ['error' => $e->getMessage()]);
            return response()->json(['status' => false, 'msg' => 'An error occurred. Please try again later.']);
        }
    }

    /**
     * Show internship payment page
     */
    public function internship_payment(Request $request, $token)
    {
        try {
            $data = json_decode(base64_decode($token), true);
            if (!$data || now()->timestamp > $data['exp']) {
                abort(403, 'This payment link has expired.');
            }

            $user    = User::findOrFail($data['user_id']);
            $program = $data['program_id'] ? InternshipProgram::findOrFail($data['program_id']) : InternshipProgram::active()->ordered()->firstOrFail();
            $enquiry = isset($data['enquiry_id']) ? \App\Models\Enquiry::find($data['enquiry_id']) : null;

            // Check if already enrolled
            $enrolled = InternshipEnrollment::where('user_id', $user->id)
                ->where('internship_program_id', $program->id)
                ->where('payment_status', 'paid')
                ->first();

            if ($enrolled) {
                return redirect()->route('front.dashboard')->with('info', 'You are already enrolled in this program.');
            }

            $config_data = Config::first();

            return view('front.internship-payment', compact('user', 'program', 'enquiry', 'token', 'config_data'));

        } catch (\Exception $e) {
            abort(404);
        }
    }

    /**
     * Create Razorpay order
     */
    public function internship_create_order(Request $request)
    {
        try {
            $data = json_decode(base64_decode($request->token), true);
            if (!$data || now()->timestamp > $data['exp']) {
                return response()->json(['status' => false, 'msg' => 'Payment link expired.']);
            }

            $program     = InternshipProgram::findOrFail($data['program_id']);
            $config      = Config::first();
            $keyId       = $config?->getRazorpayKeyId();
            $keySecret   = $config?->getRazorpayKeySecret();

            if (empty($keyId) || empty($keySecret)) {
                \Log::error('Razorpay credentials not configured', [
                    'keyId_empty' => empty($keyId),
                    'keySecret_empty' => empty($keySecret),
                ]);
                return response()->json(['status' => false, 'msg' => 'Payment gateway not configured. Please contact support.']);
            }

            // Log the credentials format for debugging
            \Log::info('Razorpay credentials being used', [
                'keyId_preview' => substr($keyId, 0, 30),
                'keyId_length' => strlen($keyId),
                'keyId_pattern' => preg_match('/^rzp_(test|live)_/', $keyId) ? 'matches' : 'does_not_match',
            ]);

            $amountPaise = (int) round($program->fee * 100);

            // Call Razorpay API to create order
            $client = new \GuzzleHttp\Client();
            $response = $client->post('https://api.razorpay.com/v1/orders', [
                'auth' => [$keyId, $keySecret],
                'json' => [
                    'amount'   => $amountPaise,
                    'currency' => 'INR',
                    'receipt'  => 'intern_' . $data['user_id'] . '_' . time(),
                    'notes'    => [
                        'program'  => $program->title,
                        'user_id'  => $data['user_id'],
                    ],
                ],
                'verify' => false,
            ]);

            $order = json_decode($response->getBody(), true);

            return response()->json([
                'status'   => true,
                'order_id' => $order['id'],
                'amount'   => $amountPaise,
                'key_id'   => $keyId,
                'name'     => $config->site_name ?? 'MakeMyCareers',
                'program'  => $program->title,
            ]);

        } catch (\GuzzleHttp\Exception\ClientException $e) {
            $response = $e->getResponse();
            $errorBody = json_decode($response->getBody(), true);
            \Log::error('Razorpay API Error (401)', [
                'status' => $response->getStatusCode(),
                'error' => $errorBody['error']['description'] ?? 'Unknown error',
                'code' => $errorBody['error']['code'] ?? '',
            ]);
            return response()->json(['status' => false, 'msg' => 'Authentication failed with Razorpay. Please verify your API credentials.']);
        } catch (\Exception $e) {
            \Log::error('Razorpay create order error', ['error' => $e->getMessage()]);
            return response()->json(['status' => false, 'msg' => 'Could not initiate payment. Please try again.']);
        }
    }

    /**
     * Verify Razorpay payment and enroll the user
     */
    public function internship_verify_payment(Request $request)
    {
        try {
            $data = json_decode(base64_decode($request->token), true);
            if (!$data || now()->timestamp > $data['exp']) {
                return response()->json(['status' => false, 'msg' => 'Payment token expired.']);
            }

            $config    = Config::first();
            $keySecret = $config?->getRazorpayKeySecret();

            // Verify signature
            $expectedSig = hash_hmac('sha256',
                $request->razorpay_order_id . '|' . $request->razorpay_payment_id,
                $keySecret
            );

            if ($expectedSig !== $request->razorpay_signature) {
                return response()->json(['status' => false, 'msg' => 'Payment verification failed. Please contact support.']);
            }

            $program = InternshipProgram::findOrFail($data['program_id']);

            // Create or update enrollment
            $enrollment = InternshipEnrollment::firstOrNew([
                'user_id'                => $data['user_id'],
                'internship_program_id'  => $program->id,
            ]);

            $enrollment->enquiry_id          = $data['enquiry_id'] ?? null;
            $enrollment->fee_paid            = $program->fee;
            $enrollment->razorpay_order_id   = $request->razorpay_order_id;
            $enrollment->razorpay_payment_id = $request->razorpay_payment_id;
            $enrollment->razorpay_signature  = $request->razorpay_signature;
            $enrollment->payment_status      = 'paid';
            $enrollment->payment_at          = now();
            $enrollment->status              = 'enrolled';
            $enrollment->save();

            // Mark enquiry as contacted
            if ($enrollment->enquiry_id) {
                \App\Models\Enquiry::where('id', $enrollment->enquiry_id)->update(['status' => 'contacted']);
            }

            // Auto-login the user if not logged in
            if (!auth()->check()) {
                auth()->loginUsingId($data['user_id']);
            }

            $request->session()->put('paid_enrollment', $enrollment->id);

            \Log::info('Internship payment verified', ['enrollment_id' => $enrollment->id]);

            return response()->json([
                'status'  => true,
                'msg'     => 'Payment successful! You are now enrolled.',
                'redirect'=> route('front.internship.enrollment.success', $enrollment->id),
            ]);

        } catch (\Exception $e) {
            \Log::error('Razorpay verify payment error', ['error' => $e->getMessage()]);
            return response()->json(['status' => false, 'msg' => 'Payment verification failed. Please contact support.']);
        }
    }

    /**
     * Enrollment success page
     */
    public function internship_enrollment_success(Request $request, $enrollmentId)
    {
        // A receipt is private: only the student it belongs to, or the person who has just paid, may open it.
        $justPaid = (int) $request->session()->get('paid_enrollment') === (int) $enrollmentId;
        if (!$justPaid && !Auth::check()) {
            return redirect()->route('front.login');
        }
        $enrollment  = InternshipEnrollment::with(['program', 'user'])
            ->when(!$justPaid, fn ($query) => $query->where('user_id', Auth::id()))
            ->findOrFail($enrollmentId);
        $config_data = Config::first();
        return view('front.internship-enrollment-success', compact('enrollment', 'config_data'));
    }

    /**
     * User's enrolled internships (dashboard page)
     */
    public function my_internships(Request $request)
    {
        $enrollments = InternshipEnrollment::with(['program', 'certificate'])
            ->where('user_id', Auth::id())
            ->where('payment_status', 'paid')
            ->latest()
            ->get();
        $config_data = Config::first();
        return view('front.user.my-internships', compact('enrollments', 'config_data'));
    }

    /**
     * Download internship certificate (if published)
     */
    public function download_certificate(Request $request, $enrollmentId)
    {
        $enrollment = InternshipEnrollment::with(['certificate', 'program', 'user'])
            ->where('user_id', Auth::id())
            ->findOrFail($enrollmentId);

        $certificate = $enrollment->certificate;
        if (!$certificate || !$certificate->is_published) {
            return back()->with('error', 'Certificate is not available yet.');
        }

        if ($certificate->certificate_file) {
            $path = public_path('assets/certificates/' . $certificate->certificate_file);
            // Certificates made in the admin panel are web pages, so those use the page below.
            if (strtolower(pathinfo($path, PATHINFO_EXTENSION)) === 'pdf' && file_exists($path)) {
                return response()->download($path, 'Certificate-' . $certificate->certificate_number . '.pdf');
            }
        }

        // No PDF file yet – show the web certificate
        $config_data = Config::first();
        return view('front.internship-certificate', compact('certificate', 'enrollment', 'config_data'));
    }
}
