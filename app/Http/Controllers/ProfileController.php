<?php
namespace App\Http\Controllers;

use App\Traits\ImageUploadTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    use ImageUploadTrait;

    /**
     * Display logged-in user's profile.
     */
    public function show()
    {
        $user = auth()->user();

        return view('profile.show', compact('user'));
    }

    /**
     * Upload or replace profile picture.
     */
    public function updatePhoto(Request $request)
    {
        $request->validate([
            'profile_photo' => 'required|file|max:2048',
        ]);

        $user = auth()->user();

        // Validate, re-encode and store image
        $path = $this->validateAndStoreImage(
            $request->file('profile_photo'),
            'profile-photos',
            2048,
            'local'
        );

        // Delete previous profile picture.
        if ($user->profile_photo_path) {
            Storage::disk('local')->delete($user->profile_photo_path);
        }

        $user->profile_photo_path = $path;
        $user->save();

        return redirect()
            ->route('profile.show')
            ->with('success', 'Profile picture updated successfully.');
    }

    /**
     * Remove profile picture.
     */
    public function removePhoto()
    {
        $user = auth()->user();

        if ($user->profile_photo_path) {
            Storage::disk('local')->delete($user->profile_photo_path);

            $user->profile_photo_path = null;
            $user->save();
        }

        return redirect()
            ->route('profile.show')
            ->with('success', 'Profile picture removed successfully.');
    }

    /**
     * Display private profile photo.
     */
    public function showPhoto(Request $request)
    {
        $user = $request->user();

        $path = $user->profile_photo_path;

        // Check whether profile photo exists.
        abort_if(empty($path), 404);

        // Allow only profile photos.
        abort_unless(str_starts_with($path, 'profile-photos/'), 404);

        // Check whether file exists.
        abort_unless(Storage::disk('local')->exists($path), 404);

        // Return private image.
        return Storage::disk('local')->response($path);
    }

}
