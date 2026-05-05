<?php

namespace App\Traits;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

trait FileUploadTrait
{
    /**
     * Handle single image upload
     * 
     * @param \Illuminate\Http\UploadedFile $file
     * @param string $folder
     * @param string|null $oldPath
     * @return string|null
     */
    public function uploadImage($file, $folder, $oldPath = null)
    {
        if ($file) {
            // Delete old file if exists
            if ($oldPath && Storage::disk('public')->exists($oldPath)) {
                Storage::disk('public')->delete($oldPath);
            }

            $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('uploads/' . $folder, $filename, 'public');
            
            return $path;
        }

        return $oldPath;
    }

    /**
     * Handle multiple image uploads (for galleries)
     * 
     * @param array $files
     * @param string $folder
     * @return array
     */
    public function uploadMultipleImages($files, $folder)
    {
        $paths = [];
        foreach ($files as $file) {
            $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $paths[] = $file->storeAs('uploads/' . $folder, $filename, 'public');
        }
        return $paths;
    }

    /**
     * Delete an image from storage
     * 
     * @param string|null $path
     * @return void
     */
    public function deleteImage($path)
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
