<?php
namespace App\Traits;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\File;
use Illuminate\Validation\ValidationException;

trait ImageUploadTrait
{
    /**
     * Validate and securely store an uploaded image.
     */
    protected function validateAndStoreImage(
        UploadedFile $file,
        string $directory = 'uploads',
        int $maxSize = 2048,
        string $disk = 'public'
    ): string {

        // Laravel image validation
        validator(
            ['image' => $file],
            [
                'image' => [
                    'required',
                    File::image()
                        ->types(['jpg', 'jpeg', 'png', 'webp'])
                        ->max($maxSize),
                ],
            ],
            [
                'image.image' => 'Please upload a valid image.',
                'image.types' => 'Only JPG, JPEG, PNG and WEBP images are allowed.',
                'image.max'   => 'Image size must not exceed ' . ($maxSize / 1024) . ' MB.',
            ]
        )->validate();

        // Get actual image information
        $imageInfo = @getimagesize($file->getRealPath());

        if (! $imageInfo || empty($imageInfo['mime'])) {
            throw ValidationException::withMessages([
                'profile_photo' => 'Invalid image file.',
            ]);
        }

        // Decode image based on actual MIME type
        $image = match ($imageInfo['mime']) {
            'image/jpeg' => @imagecreatefromjpeg($file->getRealPath()),
            'image/png'  => @imagecreatefrompng($file->getRealPath()),
            'image/webp' => function_exists('imagecreatefromwebp')
                ? @imagecreatefromwebp($file->getRealPath())
                : false,
            default      => false,
        };

        if (! $image) {
            throw ValidationException::withMessages([
                'profile_photo' => 'Unable to process this image.',
            ]);
        }

        try {
            // Generate a new JPEG image
            ob_start();

            $success = imagejpeg($image, null, 85);

            $imageContent = ob_get_clean();

            if (! $success || $imageContent === false) {
                throw new \RuntimeException('Image encoding failed.');
            }

            // Generate random filename
            $filename = trim($directory, '/') . '/'
            . Str::uuid() . '.jpg';

            // Store re-encoded image
            Storage::disk($disk)->put($filename, $imageContent);

            return $filename;

        } finally {
            imagedestroy($image);
        }
    }
}
