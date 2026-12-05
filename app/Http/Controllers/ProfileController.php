<?php
namespace App\Http\Controllers;

use App\Traits\ImageUploadTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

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
        $path = null;

        try {
            // Validate, re-encode and store image
            $path = $this->validateAndStoreImage(
                $request->file('profile_photo'),
                'profile-photos',
                2048,
                'local'
            );

            $oldPath = $user->profile_photo_path;

            $user->profile_photo_path = $path;
            $user->save();

            // Delete previous profile picture
            if ($oldPath) {
                Storage::disk('local')->delete($oldPath);
            }

            return redirect()
                ->route('profile.show')
                ->with('success', 'Profile picture updated successfully.');
        } catch (ValidationException $ex) {
            throw $ex;
        } catch (\Throwable $ex) {
            // Remove the newly stored file if saving the user failed.
            if ($path) {
                Storage::disk('local')->delete($path);
            }

            Log::error('Failed to update profile photo.', ['user_id' => $user->id, 'exception' => $ex]);

            return redirect()
                ->route('profile.show')
                ->with('error', 'Failed to update profile picture. Please try again.');
        }
    }

    /**
     * Remove profile picture.
     */
    public function removePhoto()
    {
        $user = auth()->user();

        try {
            if ($user->profile_photo_path) {
                Storage::disk('local')->delete($user->profile_photo_path);

                $user->profile_photo_path = null;
                $user->save();
            }

            return redirect()
                ->route('profile.show')
                ->with('success', 'Profile picture removed successfully.');
        } catch (\Throwable $ex) {
            Log::error('Failed to remove profile photo.', ['user_id' => $user->id, 'exception' => $ex]);

            return redirect()
                ->route('profile.show')
                ->with('error', 'Failed to remove profile picture. Please try again.');
        }
    }

    /**
     * Display private profile photo.
     */
    public function showPhoto(Request $request)
    {
        $user = $request->user();

        $path = $user->profile_photo_path;

        // Check profile photo exists
        abort_if(empty($path), 404);

        // Allow only profile photos
        abort_unless(str_starts_with($path, 'profile-photos/'), 404);

        // Check file exists
        abort_unless(Storage::disk('local')->exists($path), 404);

        // Return private image
        return Storage::disk('local')->response($path);
    }

}
