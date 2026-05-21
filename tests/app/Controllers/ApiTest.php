<?php

namespace App\Tests\Controllers;

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

class ApiTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    public function testApiV1Status(): void
    {
        $result = $this->get('/api/v1/status');
        $result->assertStatus(200);
        $body = json_decode($result->getBody(), true);
        $this->assertArrayHasKey('status', $body);
    }

    public function testApiLeaguesRequiresToken(): void
    {
        $result = $this->get('/api/v1/leagues');
        $result->assertStatus(401);
    }

    public function testRateLimitReturns429(): void
    {
        // Trigger rate limit by making many requests
        for ($i = 0; $i < 110; $i++) {
            $this->get('/api/v1/status');
        }
        $result = $this->get('/api/v1/status');
        $result->assertStatus(429);
    }
}
