<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('user.index', compact('users'));
    }

    public function store(Request $request)
    {
        // Validate input
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'role' => 'required',
            'password' => 'required|min:8',
        ]);

        // Create new user
        $user = new User();
        $user->name = $request->input('name');
        $user->email = $request->input('email');
        $user->role = $request->input('role');

        // Set permissions
        $permissions = ['dashboard', 'user_list', 'employee', 'association', 'owner', 'vehicles', 'route_modules', 'rank_modules', 'fee_type', 'association_fee_list', 'provinces_and_cities'];
        foreach ($permissions as $permission) {
            $user->$permission = ($user->role === 'super_admin') ? 'yes' : ($request->has($permission) ? 'yes' : 'no');
        }

        // Handle avatar
        if ($request->hasFile('avatar')) {
            $avatarPath = $request->file('avatar')->store('uploads', ['disk' => 'public']);
            $user->user_avatar = $avatarPath;
        }

        // Hash the password before saving
        $user->password = bcrypt($request->input('password'));
        $user->save();

        return redirect()->route('user-list')->with('success', 'User created successfully');
    }

    public function delete($id)
    {
        $user = User::find($id);
        $user->delete();
        return redirect()->route('user-list')->with('success', 'User deleted successfully');
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        // Validate input
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required',
            'password' => 'nullable|min:8', // Make password optional for updates
        ]);

        $user->name = $request->input('name');
        $user->email = $request->input('email');
        $user->role = $request->input('role');

        // Set all permissions to 'yes' if the role is 'super_admin'
        $permissions = ['dashboard', 'user_list', 'employee', 'association', 'owner', 'vehicles', 'route_modules', 'rank_modules', 'fee_type', 'association_fee_list','provinces_and_cities'];
        foreach ($permissions as $permission) {
            $user->$permission = ($request->role === 'super_admin') ? 'yes' : ($request->has($permission) ? 'yes' : 'no');
        }

        // Handle avatar
        if ($request->hasFile('avatar')) {
            if ($user->user_avatar && Storage::disk('public')->exists($user->user_avatar)) {
                Storage::disk('public')->delete($user->user_avatar);
            }
            $avatarPath = $request->file('avatar')->store('uploads', ['disk' => 'public']);
            $user->user_avatar = $avatarPath;
        }

        // Hash the password if provided (for updating the password)
        if ($request->filled('password')) {
            $user->password = bcrypt($request->input('password'));
        }

        $user->save();

        return redirect()->route('user-list')->with('success', 'User updated successfully.');
    }
}
