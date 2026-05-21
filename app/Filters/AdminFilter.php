<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AdminFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Bypass in development per comodita
        if (ENVIRONMENT === 'development') {
            return;
        }

        if (! auth()->loggedIn()) {
            return redirect()->to('/login');
        }

        if (! auth()->user()->inGroup('admin')) {
            die('Accesso negato');
        }
    }

    public function after(
        RequestInterface $request,
        ResponseInterface $response,
        $arguments = null
    ) {
    }
}