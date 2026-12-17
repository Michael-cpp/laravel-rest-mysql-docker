<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    private function user(): User
    {
        return User::factory()->create(['email' => 'test@test.com', 'password' => 'admin']);
    }

    public function test_login_returns_a_token_for_valid_credentials(): void
    {
        $this->user();

        $response = $this->postJson('/api/login', [
            'email' => 'test@test.com',
            'password' => 'admin',
            'device_name' => 'phpunit',
        ]);

        $response->assertCreated()->assertJsonStructure(['token', 'user' => ['id', 'email']]);
        $response->assertJsonMissingPath('user.password');
        $this->assertDatabaseHas('personal_access_tokens', ['name' => 'phpunit']);
    }

    public function test_login_rejects_a_wrong_password(): void
    {
        $this->user();

        $this->postJson('/api/login', ['email' => 'test@test.com', 'password' => 'wrong'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('email');
    }

    public function test_login_requires_email_and_password(): void
    {
        $this->postJson('/api/login')
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['email', 'password']);
    }

    public function test_credentials_in_the_url_are_not_accepted(): void
    {
        $this->user();

        $this->getJson('/api/login/test@test.com/admin')->assertNotFound();
        $this->getJson('/api/login')->assertMethodNotAllowed();
    }

    public function test_login_is_limited_to_five_attempts_per_minute(): void
    {
        $this->user();
        $attempt = ['email' => 'test@test.com', 'password' => 'wrong'];

        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/api/login', $attempt)->assertUnprocessable();
        }

        $this->postJson('/api/login', $attempt)->assertTooManyRequests();
    }

    public function test_protected_routes_require_a_token(): void
    {
        $this->getJson('/api/user')->assertUnauthorized();
        $this->getJson('/api/goods')->assertUnauthorized();
        $this->postJson('/api/logout')->assertUnauthorized();
    }

    public function test_requests_without_an_accept_header_also_get_a_json_401(): void
    {
        $this->get('/api/goods')
            ->assertUnauthorized()
            ->assertJsonPath('message', 'Unauthenticated.');
    }

    public function test_user_returns_the_authenticated_user(): void
    {
        $token = $this->user()->createToken('test')->plainTextToken;

        $this->withToken($token)->getJson('/api/user')
            ->assertOk()
            ->assertJsonPath('email', 'test@test.com');
    }

    public function test_logout_revokes_the_token(): void
    {
        $token = $this->user()->createToken('test')->plainTextToken;

        $this->withToken($token)->postJson('/api/logout')->assertNoContent();
        $this->assertDatabaseCount('personal_access_tokens', 0);

        $this->app['auth']->forgetGuards();
        $this->withToken($token)->getJson('/api/user')->assertUnauthorized();
    }

    public function test_expired_tokens_are_rejected(): void
    {
        $token = $this->user()->createToken('test')->plainTextToken;

        $this->travel(config('sanctum.expiration') + 1)->minutes();

        $this->withToken($token)->getJson('/api/user')->assertUnauthorized();
    }
}
