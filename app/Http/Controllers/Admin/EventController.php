<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Event;
use \Cviebrock\EloquentSluggable\Services\SlugService;
use Illuminate\Support\Str;
class EventController extends Controller
{
    //
    public function add(){
    	return view('admin.events.add');
    }
    public function store(Request $request){
    	$validator = Validator::make($request->all(),
	    		[
	    			'event_name' => 'required',
	    			'start_date'=> 'required',
	    			'end_date'=> 'required',
	    			'short_description'=> 'required',
	    			'description'=> 'required',
	    			'status' => 'required',
	    			'venue' => 'required',
	    		]
	    	);
	  	if($validator->fails()){
		return response()->json(
				[
		  				'status' => false,
		  				'errors' =>$validator->messages()->get('*'),
		  				'msg' => 'Please fill the required fields',
				],
			);
		}
		$slug = SlugService::createSlug(Event::class, 'slug',  $request->event_name);
		$event = new Event();
		$event->event_name = $request->event_name;
		$event->short_description = $request->short_description;
		$event->start_date = strtotime($request->start_date);
		$event->end_date = strtotime($request->end_date);
		$event->description = $request->description;
		$event->key_points = $request->key_points;
		$event->status = $request->status;
		$event->venue = $request->venue;
		$event->slug = $slug;
		if($event->save()){
			return response()->json(
				[
		  				'status' => true,
		  				'msg' => 'Event added successfully',
				],
			);
		}
		return response()->json(
				[
		  				'status' => false,
		  				'msg' => 'Something wrong, Please try again! ',
				],
			);

		// $event->event_name = $request->event_title;
		// $event->event_name = $request->event_title;
    }
    public function index(){
    	$all_event = Event::orderBy('id', 'desc')->get()->toArray();
    	$data['events'] = $all_event;
    	return view('admin.events.index', $data);
    }
    public function edit(Request $request, $id){
    	$event = Event::find($id);
    	$data['event'] = $event;
    	return view('admin.events.edit', $data);
    }
    public function update(Request $request){
    	$validator = Validator::make($request->all(),
	    		[
	    			'event_name' => 'required',
	    			'start_date'=> 'required',
	    			'end_date'=> 'required',
	    			'short_description'=> 'required',
	    			'description'=> 'required',
	    			'status' => 'required',
	    			'venue' => 'required',
	    		]
	    	);
	  	if($validator->fails()){
		return response()->json(
				[
		  				'status' => false,
		  				'errors' =>$validator->messages()->get('*'),
		  				'msg' => 'Please fill the required fields',
				],
			);
		}
		$slug =  SlugService::createSlug(Event::class, 'slug',  $request->event_name);
		$event =  Event::find($request->id);
		$event->event_name = $request->event_name;
		$event->short_description = $request->short_description;
		$event->start_date = strtotime($request->start_date);
		$event->end_date = strtotime($request->end_date);
		$event->description = $request->description;
		$event->key_points = $request->key_points;
		$event->status = $request->status;
		$event->venue = $request->venue;
		$event->slug = $slug;
		if($event->save()){
			return response()->json(
				[
		  				'status' => true,
		  				'msg' => 'Event updated successfully',
				],
			);
		}
		return response()->json(
				[
		  				'status' => false,
		  				'msg' => 'Something wrong, Please try again! ',
				],
			);
    }
}
