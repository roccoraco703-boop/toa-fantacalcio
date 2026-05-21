<?php

namespace Modules\Admin\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Modules\Core\Libraries\Events;
use Psr\Log\LoggerInterface;

class Dashboard extends Controller
{
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);

        Events::on('admin_access', static function ($data): void {
            $user = $data['user'] ?? 'sconosciuto';
            log_message('info', "[HOOK] Accesso area admin da: {$user}");
        });
    }

    public function index()
    {
        $user = auth()->user();

        Events::trigger('admin_access', [
            'user' => $user ? ($user->email ?? 'id_' . $user->id) : 'ospite',
        ]);

        return view('Modules\Admin\Views\dashboard');
    }
}