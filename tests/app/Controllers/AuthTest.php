<?php

namespace App\Tests\Controllers;

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

class AuthTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    protected function setUp(): void
    {
        parent::setUp();
        // Ensure database is migrated for tests
        $this->resetMigrationPath = APPPATH . 'Database/Migrations';
    }

    public function testLoginPageAccessible(): void
    {
        $result = $this->get('/login');
        $result->assertOK();
    }

    public function testLoginFailsWithWrongCredentials(): void
    {
        $result = $this->post('/login', [
            'email'    => 'wrong@example.com',
            'password' => 'wrongpassword',
        ]);
        $result->assertRedirect();
    }

    public function testRegisterPageAccessible(): void
    {
        $result = $this->get('/register');
        $result->assertOK();
    }

    public function testLogoutRequiresAuth(): void
    {
        $result = $this->get('/logout');
        $result->assertRedirect();
    }
}
