<?php
namespace App\Traits;

use Illuminate\Support\Facades\Storage;

trait UploadImageTrait
{
    public function uploadImage($file, $folder = 'images')
    {
        $filename = time() . '_' . $file->getClientOriginalName();
        return $file->storeAs($folder, $filename, 'public');
    }

    public function deleteImage($path)
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}