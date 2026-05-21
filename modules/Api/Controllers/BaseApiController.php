<?php

namespace Modules\Api\Controllers;

use CodeIgniter\RESTful\ResourceController;

class BaseApiController extends ResourceController
{
    protected function success(array $data = [], string $message = 'OK', int $status = 200)
    {
        return $this->respond([
            'success' => true,
            'message' => $message,
            'data'    => $data,
        ], $status);
    }

    protected function error(string $message = 'Error', array $errors = [], int $status = 400)
    {
        return $this->respond([
            'success' => false,
            'message' => $message,
            'errors'  => $errors,
        ], $status);
    }

    protected function paginated(array $data, int $page, int $total, int $perPage = 20)
    {
        return $this->respond([
            'success' => true,
            'data'    => $data,
            'meta'    => [
                'page'     => $page,
                'per_page' => $perPage,
                'total'    => $total,
                'pages'    => (int) ceil($total / $perPage),
            ],
        ]);
    }
}
