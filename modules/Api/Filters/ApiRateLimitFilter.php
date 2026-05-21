<?php

namespace Modules\Api\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Modules\Api\Models\ApiRateLimitModel;

class ApiRateLimitFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $ip       = $request->getIPAddress();
        $endpoint = $request->getUri()->getPath();
        $model    = new ApiRateLimitModel();

        if (!$model->check($ip, $endpoint, 100, 60)) {
            return service('response')->setStatusCode(429)->setJSON([
                'success' => false,
                'message' => 'Rate limit exceeded: 100 req/min',
            ]);
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
