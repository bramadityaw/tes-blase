<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;

class FileStorage
{
    const IMG_DIR = '/images';
    const DOC_DIR = '/documents';
    const OPTIONS = [
        'disk' => 'public'
    ];

    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Stores the uploaded file according to its MIME type
     */
    public function put(UploadedFile $file): string
    {
        return match ($file->extension()) {
            'jpg', 'png' => $this->putImage($file),
            'pdf' => $this->putDocument($file)
        };
    }

    /**
     * Stores the uploaded image to "$APP_URL/static/images"
     */
    private function putImage(UploadedFile $file): string
    {
        return $file->storePublicly(static::IMG_DIR, options: $this::OPTIONS);
    }

    /**
     * Stores the uploaded image to "$APP_URL/static/documents"
     */
    private function putDocument(UploadedFile $file): string
    {
        return $file->storePublicly(static::DOC_DIR, options: $this::OPTIONS);
    }
}
