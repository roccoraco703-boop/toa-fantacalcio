<?php

namespace Modules\Api\Controllers\V1;

use Modules\Api\Controllers\BaseApiController;
use Modules\Api\Services\JwtService;

class AuthController extends BaseApiController
{
    public function login()
    {
        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $credentials = [
            'email'    => $email,
            'password' => $password,
        ];

        if (!auth()->attempt($credentials)) {
            return $this->error('Invalid credentials', [], 401);
        }

        $user = auth()->user();
        $jwt  = new JwtService();

        return $this->success([
            'access_token'  => $jwt->generate(['id' => $user->id, 'email' => $user->email]),
            'refresh_token' => $jwt->generateRefresh(['id' => $user->id]),
            'expires_in'    => 86400,
            'user'          => [
                'id'    => $user->id,
                'email' => $user->email,
                'name'  => $user->name ?? null,
            ],
        ], 'Authenticated');
    }

    public function refresh()
    {
        $refreshToken = $this->request->getPost('refresh_token');
        $jwt = new JwtService();

        try {
            $decoded = $jwt->validate($refreshToken);
            if (($decoded->type ?? '') !== 'refresh') {
                return $this->error('Invalid refresh token', [], 401);
            }

            return $this->success([
                'access_token'  => $jwt->generate(['id' => $decoded->data->id]),
                'refresh_token' => $jwt->generateRefresh(['id' => $decoded->data->id]),
                'expires_in'    => 86400,
            ], 'Token refreshed');
        } catch (\Exception $e) {
            return $this->error('Invalid refresh token', [], 401);
        }
    }

    public function me()
    {
        $user = auth()->user();
        if (!$user) {
            return $this->error('Unauthorized', [], 401);
        }

        return $this->success([
            'id'    => $user->id,
            'email' => $user->email,
            'name'  => $user->name ?? null,
        ]);
    }
}
