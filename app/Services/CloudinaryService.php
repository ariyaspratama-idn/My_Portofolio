<?php

namespace App\Services;

use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;

class CloudinaryService
{
    /**
     * Upload a file to Cloudinary with optimizations.
     *
     * @param \Illuminate\Http\UploadedFile $file
     * @param string $folder
     * @return string
     */
    public function upload($file, $folder = 'portfolio')
    {
        $uploadedFileUrl = Cloudinary::upload($file->getRealPath(), [
            'folder' => $folder,
            'transformation' => [
                'quality' => 'auto',
                'fetch_format' => 'auto',
            ]
        ])->getSecurePath();

        return $uploadedFileUrl;
    }

    /**
     * Delete an image from Cloudinary.
     *
     * @param string $publicId
     * @return void
     */
    public function delete($publicId)
    {
        Cloudinary::destroy($publicId);
    }
}
