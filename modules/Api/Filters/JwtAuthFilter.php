<?php

namespace Modules\Api\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Modules\Api\Services\JwtService;

class JwtAuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $authHeader = $request->getHeaderLine('Authorization');
        if (!str_starts_with($authHeader, 'Bearer ')) {
            return service('response')->setStatusCode(401)->setJSON([
                'success' => false,
                'message' => 'Unauthorized: Bearer token required',
            ]);
        }

        $token = substr($authHeader, 7);
        $jwt = new JwtService();

        try {
            $decoded = $jwt->validate($token);
            $request->setHeader('X-User-Id', (string) ($decoded->data->id ?? 0));
        } catch (\Exception $e) {
            return service('response')->setStatusCode(401)->setJSON([
                'success' => false,
                'message' => 'Unauthorized: ' . $e->getMessage(),
            ]);
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
