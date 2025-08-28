<?php

use App\Models\User;
use Laravel\Lumen\Testing\DatabaseTransactions;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use DatabaseTransactions;

    public function setUp(): void
    {
        parent::setUp();
        $this->artisan('migrate');
    }

    public function test_a_user_can_register()
    {
        $userData = [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ];

        $response = $this->post('/auth/register', $userData);

        $this->seeInDatabase('users', [
            'email' => 'test@example.com',
        ]);

        $resposeContent = $response->response->getContent();

        $responseData = json_decode($resposeContent, true);

        $this->assertArrayHasKey('user', $responseData);

        $this->assertEquals('Test User', $responseData['user']['name']);

        $response->assertResponseStatus(201);
    }
}
