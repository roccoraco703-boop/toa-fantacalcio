<?php

namespace Modules\Api\Controllers\V1;

use Modules\Api\Controllers\BaseApiController;

class UploadController extends BaseApiController
{
    public function store()
    {
        $file = $this->request->getFile('file');
        if (!$file || !$file->isValid()) {
            return $this->error('Invalid file upload', [], 422);
        }

        $type = $this->request->getPost('type') ?? 'general';
        $allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/svg+xml'];
        if (!in_array($file->getMimeType(), $allowed)) {
            return $this->error('Invalid file type', [], 422);
        }

        $maxSize = 2 * 1024 * 1024; // 2MB
        if ($file->getSize() > $maxSize) {
            return $this->error('File too large (max 2MB)', [], 422);
        }

        $folder  = "uploads/{$type}/";
        $newName = $file->getRandomName();
        $path    = ROOTPATH . "public/{$folder}";

        if (!is_dir($path)) {
            mkdir($path, 0755, true);
        }

        if ($file->move($path, $newName)) {
            return $this->success([
                'url'  => base_url("{$folder}{$newName}"),
                'name' => $newName,
            ], 'File uploaded');
        }

        return $this->error('Upload failed', [], 500);
    }
}
