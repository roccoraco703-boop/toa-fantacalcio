<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RateLimitFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $ip     = $request->getIPAddress();
        $path   = $request->getUri()->getPath();
        $key    = 'rate_limit:' . md5($ip . $path);
        $cache  = \Config\Services::cache();

        $limit  = 100; // requests per minute
        $window = 60;  // seconds

        $attempts = (int) ($cache->get($key) ?? 0);

        if ($attempts >= $limit) {
            // Log security event
            $security = new \App\Services\SecurityService();
            $security->log('warning', $ip, null, 'rate_limit_exceeded', 'Too many requests');

            $response = \Config\Services::response();
            $response->setStatusCode(429);
            $response->setBody(json_encode(['error' => 'Too many requests. Retry later.']));
            $response->setHeader('Content-Type', 'application/json');
            return $response;
        }

        $cache->save($key, $attempts + 1, $window);

        return;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return;
    }
}
