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
        $client = Client::findOrFail($id);
        return view('admin.client.edit', compact('client'));
    }
    public function update(Request $request){
        $validator = Validator::make($request->all(), [
            'id' => 'required|integer',
            'status' => 'required|in:0,1',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,svg',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->messages()->get('*'),
                'msg' => 'Please check the form.',
            ]);
        }
        try {
            $client = Client::findOrFail($request->id);
            $oldImage = null;
            if ($request->hasFile('image')) {
                $image = 'client-' . time() . '.' . $request->image->extension();
                $request->image->move(public_path('assets/images/client'), $image);
                $oldImage = $client->image;
                $client->image = $image;
            }
            $client->status = $request->status;
            $client->save();

            if ($oldImage && is_file(public_path('assets/images/client/' . basename($oldImage)))) {
                unlink(public_path('assets/images/client/' . basename($oldImage)));
            }
            return response()->json(['status' => true, 'errors' => [], 'msg' => 'Client updated successfully']);
        } catch (\Throwable $e) {
            report($e);
            return response()->json(['status' => false, 'errors' => [], 'msg' => 'An error occurred while updating the client.']);
        }
    }
}
