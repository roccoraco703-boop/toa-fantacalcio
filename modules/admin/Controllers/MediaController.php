<?php

namespace Modules\Admin\Controllers;

use App\Controllers\BaseController;

class MediaController extends BaseController
{
    public function index()
    {
        $files = [];
        $path = WRITEPATH . 'uploads';
        if (is_dir($path)) {
            foreach (scandir($path) as $file) {
                if ($file !== '.' && $file !== '..' && $file !== 'index.html') {
                    $files[] = $file;
                }
            }
        }
        return view('Modules\Admin\Views\media', ['title' => 'Media', 'files' => $files]);
    }

    public function upload()
    {
        $file = $this->request->getFile('media');
        if ($file && $file->isValid()) {
            $file->move(WRITEPATH . 'uploads');
        }
        return redirect()->to('/admin/media');
    }

    public function delete(string $name)
    {
        $path = WRITEPATH . 'uploads/' . $name;
        if (file_exists($path)) {
            unlink($path);
        }
        return redirect()->to('/admin/media');
    }
}
