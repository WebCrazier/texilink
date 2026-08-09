<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Avatar;

class AvatarController extends Controller
{
    public function updateAvatar(Request $request)
    {
        // Validate the image upload
        $request->validate([
            'avatar' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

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
