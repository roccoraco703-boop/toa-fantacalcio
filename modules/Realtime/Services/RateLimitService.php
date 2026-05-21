<?php

namespace Modules\Realtime\Services;

use Modules\Realtime\Models\RateLimitModel;

class RateLimitService
{
    protected $model;

    public function __construct()
    {
        $this->model = new RateLimitModel();
    }

    public function check(string $identifier, string $type, int $limit, int $windowSeconds = 60): bool
    {
        $windowStart = date('Y-m-d H:i:s', time() - $windowSeconds);

        $count = $this->model
            ->where('identifier', $identifier)
            ->where('type', $type)
            ->where('window_start >=', $windowStart)
            ->countAllResults();

        if ($count >= $limit) {
            return false;
        }

        $this->model->insert([
            'identifier'   => $identifier,
            'type'         => $type,
            'count'        => 1,
            'window_start' => date('Y-m-d H:i:s'),
        ]);

        return true;
    }

    public function allow(string $identifier, string $type, int $limit = 60, int $window = 60): void
    {
        if (!$this->check($identifier, $type, $limit, $window)) {
            throw new \RuntimeException('Rate limit exceeded');
        }
    }
}
