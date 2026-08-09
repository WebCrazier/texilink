<?php

namespace App\Http\Controllers;

use App\Models\Association;
use App\Models\Avatar;
use App\Models\RoutesModules;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Support\Facades\Storage;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function dashboard()
    {
        $totalUsers = User::count();
        $totalVehicles = Vehicle::count();
        $totalRoutes = RoutesModules::count();
        $totalAssociation = Association::count();
        return view('dashboard.index', compact('totalUsers','totalVehicles','totalRoutes','totalAssociation'));
    }

    public function updateAvatar(Request $request)
    {


        $user = Auth::user();

        // Check if the user already has an avatar
        $avatar = $user->avatar;

        // If an avatar exists, delete the old one
        if ($avatar && $avatar->avatar_path) {
            Storage::delete('public/avatars/' . $avatar->avatar_path);
        }

        // Store the new avatar
        $avatarName = time() . '.' . $request->avatar->extension();
        $request->avatar->storeAs('avatars', $avatarName, 'public');

        // Update or create the avatar record
        Avatar::updateOrCreate(
            ['user_id' => $user->id],
            ['avatar_path' => $avatarName]
        );

        return back()->with('success', 'Avatar updated successfully.');
    }


}
