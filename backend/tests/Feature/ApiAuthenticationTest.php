<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Auth;
use Laravel\Sanctum\Sanctum;
use Tests\Concerns\MigratesTestDatabase;
use Tests\TestCase;

class ApiAuthenticationTest extends TestCase
{
    use DatabaseTransactions;
    use MigratesTestDatabase;

    public function test_user_can_register_and_use_the_returned_token(): void
    {
        $response = $this->postJson('/api/auth/register', [
            'name' => 'Ada Lovelace',
            'email' => 'ada@example.com',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
            'role' => User::ROLE_ADMIN,
        ]);

        $this->assertSame(
            User::ROLE_USER,
            User::query()->where('email', 'ada@example.com')->value('role'),
        );

        $response->assertCreated()
            ->assertJsonStructure([
                'data' => [
                    'token',
                    'user' => ['id', 'name', 'email', 'role'],
                ],
            ])
            ->assertJsonPath('data.user.role', User::ROLE_USER)
            ->assertJsonMissingPath('data.user.password');

        $token = $response->json('data.token');

        $this->withToken($token)
            ->getJson('/api/profile')
            ->assertOk()
            ->assertJsonPath('data.email', 'ada@example.com');
    }

    public function test_login_and_logout_issue_and_revoke_a_token(): void
    {
        User::factory()->create([
            'email' => 'login@example.com',
            'password' => 'Password123',
        ]);

        $login = $this->postJson('/api/auth/login', [
            'email' => 'login@example.com',
            'password' => 'Password123',
        ])->assertOk();

        $token = $login->json('data.token');

        $this->withToken($token)
            ->getJson('/api/profile')
            ->assertOk();

        $this->withToken($token)
            ->postJson('/api/auth/logout')
            ->assertNoContent();

        $this->assertDatabaseCount('personal_access_tokens', 0);
        Auth::forgetGuards();

        $this->withToken($token)
            ->getJson('/api/profile')
            ->assertUnauthorized();
    }

    public function test_registration_and_login_validate_credentials(): void
    {
        User::factory()->create(['email' => 'taken@example.com']);

        $this->postJson('/api/auth/register', [
            'name' => 'Duplicate',
            'email' => 'taken@example.com',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors('email');

        $this->postJson('/api/auth/register', [
            'name' => 'Mismatch',
            'email' => 'mismatch@example.com',
            'password' => 'Password123',
            'password_confirmation' => 'different',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors('password');

        $this->postJson('/api/auth/login', [
            'email' => 'taken@example.com',
            'password' => 'incorrect',
        ])->assertUnauthorized();
    }

    public function test_profile_update_cannot_change_the_user_role(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_USER]);
        Sanctum::actingAs($user);

        $this->patchJson('/api/profile', [
            'name' => 'Updated name',
            'email' => 'updated@example.com',
            'role' => User::ROLE_ADMIN,
        ])->assertOk()
            ->assertJsonPath('data.name', 'Updated name')
            ->assertJsonPath('data.email', 'updated@example.com')
            ->assertJsonPath('data.role', User::ROLE_USER);
    }
}
