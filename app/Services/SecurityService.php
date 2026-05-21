<?php

namespace App\Services;

use CodeIgniter\Database\BaseBuilder;

class SecurityService
{
    protected $db;
    protected $blockedIpModel;
    protected $failedLoginModel;
    protected $securityLogModel;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
        $this->blockedIpModel = new \App\Models\BlockedIpModel();
        $this->failedLoginModel = new \App\Models\FailedLoginModel();
        $this->securityLogModel = new \App\Models\SecurityLogModel();
    }

    public function log(string $level, string $ip, ?int $userId, string $action, string $message, array $context = []): void
    {
        $this->securityLogModel->insert([
            'level'      => $level,
            'ip_address' => $ip,
            'user_id'    => $userId,
            'action'     => $action,
            'message'    => $message,
            'context'    => !empty($context) ? json_encode($context) : null,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public function isBlocked(string $ip): bool
    {
        $blocked = $this->blockedIpModel
            ->where('ip_address', $ip)
            ->where('blocked_until >', date('Y-m-d H:i:s'))
            ->first();

        return $blocked !== null;
    }

    public function blockIp(string $ip, int $minutes = 60, string $reason = 'brute_force'): void
    {
        $this->blockedIpModel->insert([
            'ip_address'    => $ip,
            'reason'        => $reason,
            'blocked_until' => date('Y-m-d H:i:s', strtotime("+{$minutes} minutes")),
            'created_at'    => date('Y-m-d H:i:s'),
        ]);
    }

    public function recordFailedLogin(string $ip, ?string $username = null): int
    {
        $existing = $this->failedLoginModel
            ->where('ip_address', $ip)
            ->where('last_attempt_at >', date('Y-m-d H:i:s', strtotime('-15 minutes')))
            ->first();

        if ($existing) {
            $this->failedLoginModel->update($existing['id'], [
                'attempts'        => $existing['attempts'] + 1,
                'last_attempt_at' => date('Y-m-d H:i:s'),
            ]);
            $attempts = $existing['attempts'] + 1;
        } else {
            $this->failedLoginModel->insert([
                'ip_address'      => $ip,
                'username'        => $username,
                'attempts'        => 1,
                'last_attempt_at' => date('Y-m-d H:i:s'),
                'created_at'      => date('Y-m-d H:i:s'),
            ]);
            $attempts = 1;
        }

        if ($attempts >= 5) {
            $this->blockIp($ip, 60, 'brute_force_login');
        }

        return $attempts;
    }

    public function clearFailedLogins(string $ip): void
    {
        $this->failedLoginModel->where('ip_address', $ip)->delete();
    }
}
