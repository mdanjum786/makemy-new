<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Address;
use Illuminate\Support\Facades\Validator;

class AddressController extends Controller
{
    public function index()
    {
        $addresses = Address::orderByDesc('is_default')->orderBy('id','desc')->get();
        return view('admin.address.index', compact('addresses'));
    }

    public function create()
    {
        return view('admin.address.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'address' => 'required|string',
            'phone' => 'nullable|string',
            'email' => 'nullable|email',
            'whatsapp_no' => 'nullable|string',
        ]);

        $data['status'] = $request->has('status');
        $address = Address::create($data);

        return redirect()->route('admin.address.index')->with('success','Address added');
    }

    public function edit($id)
    {
        $address = Address::findOrFail($id);
        return view('admin.address.edit', compact('address'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'address' => 'required|string',
            'phone' => 'nullable|string',
            'email' => 'nullable|email',
            'whatsapp_no' => 'nullable|string',
        ]);
        $data['status'] = $request->has('status');
        $address = Address::findOrFail($id);
        $address->update($data);
        return redirect()->route('admin.address.index')->with('success','Address updated');
    }

    public function destroy($id)
    {
        $address = Address::findOrFail($id);
        $address->delete();
        return redirect()->route('admin.address.index')->with('success','Address deleted');
    }

    public function setDefault($id)
    {
        $address = Address::findOrFail($id);
        // unset previous defaults
        Address::where('is_default', true)->update(['is_default' => false]);
        $address->is_default = true;
        $address->save();
        return redirect()->route('admin.address.index')->with('success','Default address set');
    }
}
