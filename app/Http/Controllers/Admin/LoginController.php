<?php

namespace App\Http\Controllers\Admin;
use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    //
    public function index(){

        // $user = User::create([
        //     'name' => 'Admin',
        //     'email' => 'admin@admin.com',
        //     'username' => 'admin',
        //     'role_id' => 1,
        //     'status' => 1,
        //     'password' => Hash::make('P@ssw0rd'), // Encrypt the password
        // ]);
        if(Auth::check()){
            return redirect('admin/dashboard');//->route('admin.dashboard');
        }

    	return view('admin.login');
    }
}
