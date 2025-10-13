<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;

class ImageUploadService
{
    public function upload($file, $directory = 'menu_items')
    {
        return $file->store($directory, 'public');
    }

    public function delete($path)
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }
}
