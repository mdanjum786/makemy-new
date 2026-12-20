<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Enquiry;
use Illuminate\Support\Facades\Validator;

class EnquiryController extends Controller
{
    public function index()
    {
        $data['enquiries'] = Enquiry::with('user')->orderBy('id', 'desc')->get();
        return view('admin.enquiry.index', $data);
    }

    public function show($id)
    {
        $data['enquiry'] = Enquiry::with('user')->findOrFail($id);
        return view('admin.enquiry.show', $data);
    }

    public function destroy($id)
    {
        try {
            $enquiry = Enquiry::findOrFail($id);
            if ($enquiry->delete()) {
                return response()->json([
                    'status' => true,
                    'msg' => 'Enquiry deleted successfully',
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'msg' => 'An error occurred while deleting the enquiry.',
            ]);
        }
    }

    public function updateStatus(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'id' => 'required|exists:enquiries,id',
                'status' => 'required|in:pending,contacted,resolved,rejected'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'errors' => $validator->messages()->get('*'),
                    'msg' => 'Validation failed',
                ]);
            }

            $enquiry = Enquiry::findOrFail($request->id);
            $enquiry->status = $request->status;
            
            if ($enquiry->save()) {
                return response()->json([
                    'status' => true,
                    'msg' => 'Enquiry status updated successfully',
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'msg' => 'An error occurred while updating the enquiry status.',
            ]);
        }
    }
}
