<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Laravel\Sanctum\Sanctum;
use Tests\Concerns\MigratesTestDatabase;
use Tests\TestCase;

class AdminApiTest extends TestCase
{
    use DatabaseTransactions;
    use MigratesTestDatabase;

    public function test_regular_users_cannot_access_administrator_routes(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->getJson('/api/admin/users')->assertForbidden();
        $this->getJson('/api/admin/tasks')->assertForbidden();
    }

    public function test_admin_can_list_users_and_tasks_and_update_roles(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $secondAdmin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $user = User::factory()->create();
        $task = $user->tasks()->create([
            'title' => 'Visible to admin',
            'description' => null,
            'due_date' => null,
            'priority' => 'moyenne',
            'status' => Task::STATUS_PENDING,
        ]);
        Sanctum::actingAs($admin);

        $this->getJson('/api/admin/users')
            ->assertOk()
            ->assertJsonCount(3, 'data');

        $this->getJson('/api/admin/tasks')
            ->assertOk()
            ->assertJsonPath('data.0.id', $task->id)
            ->assertJsonPath('data.0.user.id', $user->id);

        $this->patchJson("/api/admin/users/{$user->id}/role", [
            'role' => User::ROLE_ADMIN,
        ])->assertOk()
            ->assertJsonPath('data.role', User::ROLE_ADMIN);

        $this->patchJson("/api/admin/users/{$user->id}/role", [
            'role' => User::ROLE_USER,
        ])->assertOk()
            ->assertJsonPath('data.role', User::ROLE_USER);

        $this->assertDatabaseHas('users', [
            'id' => $secondAdmin->id,
            'role' => User::ROLE_ADMIN,
        ]);
    }

    public function test_last_administrator_cannot_be_demoted(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        Sanctum::actingAs($admin);

        $this->patchJson("/api/admin/users/{$admin->id}/role", [
            'role' => User::ROLE_USER,
        ])->assertUnprocessable()
            ->assertJsonValidationErrors('role');

        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
            'role' => User::ROLE_ADMIN,
        ]);
    }
}
