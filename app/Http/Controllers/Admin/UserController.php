<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    public function index()
    {
        $data['users'] = User::orderBy('id', 'desc')->get();
        return view('admin.user.index', $data);
    }

    public function create()
    {
        return view('admin.user.create');
    }

    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'username' => 'required|string|unique:users,username',
                'password' => 'required|string|min:6|confirmed',
                'role_id' => 'required|in:1,2,3', // 1=admin, 2=front user, 3=instructor
                'status' => 'required|boolean',
                'avatar' => 'nullable|image|mimes:jpeg,png,jpg,svg|max:2048',
                'bio' => 'nullable|string|max:1000',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'errors' => $validator->messages()->get('*'),
                    'msg' => 'Validation failed',
                ]);
            }

            $user = new User();
            $user->name = $request->name;
            $user->email = $request->email;
            $user->username = $request->username;
            $user->password = Hash::make($request->password);
            $user->role_id = $request->role_id;
            $user->status = $request->status;
            $user->is_instructor = ($request->role_id == 3) ? true : false;
            $user->bio = $request->bio;
            $user->company_name = $request->company_name ?? '';
            $user->profile_link = $request->profile_link ?? '';
            $user->home_page = $request->home_page ?? '';

            // Handle avatar upload
            if ($request->hasFile('avatar')) {
                $avatar = 'user_' . time() . '.' . $request->avatar->extension();
                $request->avatar->move(public_path('assets/images/users'), $avatar);
                $user->avatar = $avatar;
            }

            if ($user->save()) {
                return response()->json([
                    'status' => true,
                    'errors' => [],
                    'msg' => 'User created successfully',
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'errors' => [$e->getMessage()],
                'msg' => 'An error occurred while creating the user.',
            ]);
        }
    }

    public function edit($id)
    {
        $data['user'] = User::findOrFail($id);
        return view('admin.user.edit', $data);
    }

    public function update(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'id' => 'required|exists:users,id',
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email,' . $request->id,
                'username' => 'required|string|unique:users,username,' . $request->id,
                'password' => 'nullable|string|min:6|confirmed',
                'role_id' => 'required|in:1,2,3',
                'status' => 'required|boolean',
                'avatar' => 'nullable|image|mimes:jpeg,png,jpg,svg|max:2048',
                'bio' => 'nullable|string|max:1000',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'errors' => $validator->messages()->get('*'),
                    'msg' => 'Validation failed',
                ]);
            }

            $user = User::findOrFail($request->id);
            $user->name = $request->name;
            $user->email = $request->email;
            $user->username = $request->username;
            $user->role_id = $request->role_id;
            $user->status = $request->status;
            $user->is_instructor = ($request->role_id == 3) ? true : false;
            $user->bio = $request->bio;
            $user->company_name = $request->company_name ?? '';
            $user->profile_link = $request->profile_link ?? '';
            $user->home_page = $request->home_page ?? '';

            // Update password if provided
            if (!empty($request->password)) {
                $user->password = Hash::make($request->password);
            }

            // Handle avatar upload
            if ($request->hasFile('avatar')) {
                // Delete old avatar if exists
                if (!empty($user->avatar) && file_exists(public_path('assets/images/users/' . $user->avatar))) {
                    unlink(public_path('assets/images/users/' . $user->avatar));
                }
                
                $avatar = 'user_' . time() . '.' . $request->avatar->extension();
                $request->avatar->move(public_path('assets/images/users'), $avatar);
                $user->avatar = $avatar;
            }

            if ($user->save()) {
                return response()->json([
                    'status' => true,
                    'errors' => [],
                    'msg' => 'User updated successfully',
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'errors' => [$e->getMessage()],
                'msg' => 'An error occurred while updating the user.',
            ]);
        }
    }

    public function updateStatus(Request $request)
    {
        $user = User::findOrFail($request->id);
        $user->status = $user->status ? 0 : 1;
        $user->save();

        return response()->json([
            'status' => true,
            'user_status' => $user->status,
            'msg' => 'User status updated successfully',
        ]);
    }

    public function destroy($id)
    {
        try {
            $user = User::findOrFail($id);
            
            // Don't allow deleting admin users
            if ($user->role_id == 1) {
                return response()->json([
                    'status' => false,
                    'msg' => 'Cannot delete admin users',
                ]);
            }

            // Delete avatar if exists
            if (!empty($user->avatar) && file_exists(public_path('assets/images/users/' . $user->avatar))) {
                unlink(public_path('assets/images/users/' . $user->avatar));
            }

            $user->delete();

            return response()->json([
                'status' => true,
                'msg' => 'User deleted successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'msg' => 'An error occurred while deleting the user.',
            ]);
        }
    }

    /**
     * Admin impersonates a front-end user.
     * Stores the original admin user ID in session so we can return later.
     */
    public function loginAsUser(Request $request, $id)
    {
        $targetUser = User::findOrFail($id);

        // Prevent impersonating another admin
        if ($targetUser->role_id == 1) {
            return back()->with('error', 'Cannot impersonate another admin.');
        }

        // Save the real admin's ID so we can restore the session
        $request->session()->put('impersonating_admin_id', Auth::id());

        // Log in as the target user
        Auth::loginUsingId($targetUser->id);

        return redirect()->route('front.dashboard')
            ->with('info', 'You are now browsing as ' . $targetUser->name . '. Use the "Return to Admin" bar to go back.');
    }

    /**
     * Return from impersonation back to the admin session.
     */
    public function returnToAdmin(Request $request)
    {
        $adminId = $request->session()->pull('impersonating_admin_id');

        if (!$adminId) {
            return redirect()->route('admin.dashboard');
        }

        Auth::loginUsingId($adminId);

        return redirect()->route('admin.user.list')
            ->with('success', 'Returned to admin session.');
    }
}
