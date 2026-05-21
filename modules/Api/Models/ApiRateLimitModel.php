<?php

namespace Modules\Api\Models;

use CodeIgniter\Model;

class ApiRateLimitModel extends Model
{
    protected $table = 'api_rate_limits';
    protected $primaryKey = 'id';
    protected $allowedFields = ['ip_address', 'endpoint', 'requests', 'expires_at'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';

    public function check(string $ip, string $endpoint, int $limit, int $windowSeconds): bool
    {
        $expires = date('Y-m-d H:i:s', time() + $windowSeconds);

        $existing = $this->where('ip_address', $ip)
            ->where('endpoint', $endpoint)
            ->where('expires_at >', date('Y-m-d H:i:s'))
            ->first();

        if ($existing) {
            if ($existing['requests'] >= $limit) {
                return false;
            }
            $this->update($existing['id'], ['requests' => $existing['requests'] + 1]);
            return true;
        }

        $this->insert([
            'ip_address' => $ip,
            'endpoint'   => $endpoint,
            'requests'   => 1,
            'expires_at' => $expires,
        ]);
        return true;
    }
}
