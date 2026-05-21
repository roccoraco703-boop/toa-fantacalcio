<?php

namespace Modules\Api\Services;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class JwtService
{
    private string $key;

    public function __construct()
    {
        $this->key = env('JWT_SECRET', 'TOA_SECRET_KEY_CHANGE_ME');
    }

    public function generate(array $data): string
    {
        $payload = [
            'iss'  => 'toa-fantacalcio',
            'iat'  => time(),
            'exp'  => time() + 86400,
            'data' => $data,
        ];
        return JWT::encode($payload, $this->key, 'HS256');
    }

    public function generateRefresh(array $data): string
    {
        $payload = [
            'iss'  => 'toa-fantacalcio',
            'iat'  => time(),
            'exp'  => time() + 604800,
            'type' => 'refresh',
            'data' => $data,
        ];
        return JWT::encode($payload, $this->key, 'HS256');
    }

    public function validate(string $token): object
    {
        return JWT::decode($token, new Key($this->key, 'HS256'));
    }
}
