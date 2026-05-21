<?php

namespace App\Controllers;

class Home extends BaseController
{
    protected $helpers = ['auth'];

    public function index(): string
    {
        return view('themes/frontend/pages/home', [
            'title'      => 'TOA Fantacalcio',
            'activeNav'  => 'home',
        ]);
    }

    public function dashboard(): string
    {
        return view('themes/frontend/pages/dashboard', [
            'title'      => 'La Tua Squadra',
            'activeNav'  => 'dashboard',
        ]);
    }

    public function live(): string
    {
        return view('themes/frontend/pages/live', [
            'title'      => 'Live',
            'activeNav'  => 'live',
        ]);
    }

    public function standings(): string
    {
        return view('themes/frontend/pages/standings', [
            'title'      => 'Classifica',
            'activeNav'  => 'standings',
        ]);
    }

    public function auction(): string
    {
        return view('themes/frontend/pages/auction', [
            'title'      => 'Asta Live',
            'activeNav'  => 'auction',
        ]);
    }

    public function download()
    {
        if (env('cms.downloadEnabled', 'true') !== 'true') {
            return redirect()->to('/');
        }

        return view('themes/frontend/pages/download', [
            'title'      => 'Scarica TOA Fantacalcio',
            'activeNav'  => 'download',
        ]);
    }

    public function package()
    {
        if (env('cms.downloadEnabled', 'true') !== 'true') {
            return $this->response->setStatusCode(404);
        }

        $root = ROOTPATH;
        $zipName = 'toa-fantacalcio-v1.0.0.zip';
        $zipPath = WRITEPATH . $zipName;

        // Cleanup old zip
        if (file_exists($zipPath)) {
            unlink($zipPath);
        }

        $zip = new \ZipArchive();
        if ($zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
            return $this->response->setStatusCode(500)->setBody('Cannot create archive');
        }

        $exclude = [
            'writable/backups',
            'writable/cache',
            'writable/debugbar',
            'writable/logs',
            'writable/session',
            'writable/uploads',
            'writable/install.lock',
            'vendor',
            'node_modules',
            '.git',
            '.gitignore',
            '.github',
            'docker/ssl',
            'public/test_*.php',
            'public/phpinfo.php',
        ];

        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($root, \RecursiveDirectoryIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::SELF_FIRST
        );

        foreach ($iterator as $file) {
            if (!$file->isFile()) {
                continue;
            }
            $absPath = $file->getPathname();
            $relPath = str_replace($root, '', $absPath);
            $relPath = ltrim($relPath, '\\/');

            $skip = false;
            foreach ($exclude as $ex) {
                if (stripos($relPath, str_replace('/', '\\', $ex)) !== false || stripos($relPath, $ex) !== false) {
                    $skip = true;
                    break;
                }
            }
            if ($skip) {
                continue;
            }

            $zip->addFile($absPath, $relPath);
        }
        $zip->close();

        return $this->response
            ->setHeader('Content-Type', 'application/zip')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $zipName . '"')
            ->setHeader('Content-Length', (string) filesize($zipPath))
            ->setHeader('Cache-Control', 'no-cache, must-revalidate')
            ->setBody(file_get_contents($zipPath));
    }
}
