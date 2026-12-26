<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Laravel\Sanctum\Sanctum;
use Tests\Concerns\MigratesTestDatabase;
use Tests\TestCase;

class TaskApiTest extends TestCase
{
    use DatabaseTransactions;
    use MigratesTestDatabase;

    public function test_user_can_create_update_and_delete_only_their_own_tasks(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $ownTask = $user->tasks()->create($this->taskAttributes('Owned task'));
        $otherTask = $otherUser->tasks()->create($this->taskAttributes('Private task'));
        Sanctum::actingAs($user);

        $this->getJson("/api/tasks/{$ownTask->id}")
            ->assertOk()
            ->assertJsonPath('data.title', 'Owned task');

        $this->getJson("/api/tasks/{$otherTask->id}")->assertNotFound();
        $this->patchJson("/api/tasks/{$otherTask->id}", ['title' => 'Changed'])->assertNotFound();
        $this->deleteJson("/api/tasks/{$otherTask->id}")->assertNotFound();

        $taskAttributes = $this->taskAttributes('New task');
        $taskAttributes['user_id'] = $otherUser->id;

        $created = $this->postJson('/api/tasks', $taskAttributes)
            ->assertCreated()
            ->assertJsonPath('data.user_id', $user->id);

        $createdId = $created->json('data.id');

        $this->patchJson("/api/tasks/{$createdId}", [
            'title' => 'Updated task',
            'status' => Task::STATUS_COMPLETED,
        ])->assertOk()
            ->assertJsonPath('data.title', 'Updated task')
            ->assertJsonPath('data.status', Task::STATUS_COMPLETED);

        $this->deleteJson("/api/tasks/{$createdId}")->assertNoContent();
        $this->assertDatabaseMissing('tasks', ['id' => $createdId]);
        $this->assertDatabaseHas('tasks', ['id' => $otherTask->id, 'title' => 'Private task']);
    }

    public function test_task_search_filters_sorting_and_pagination_are_applied(): void
    {
        $user = User::factory()->create();
        $user->tasks()->create($this->taskAttributes('Zeta report', Task::STATUS_PENDING, 'moyenne'));
        $user->tasks()->create($this->taskAttributes('Alpha report', Task::STATUS_IN_PROGRESS, 'élevée'));
        $user->tasks()->create($this->taskAttributes('Another task', Task::STATUS_IN_PROGRESS, 'élevée'));
        Sanctum::actingAs($user);

        $response = $this->getJson('/api/tasks?'.http_build_query([
            'search' => 'report',
            'status' => Task::STATUS_IN_PROGRESS,
            'priority' => 'élevée',
            'sort_by' => 'title',
            'sort_direction' => 'asc',
            'per_page' => 1,
        ]));

        $response->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.title', 'Alpha report')
            ->assertJsonPath('meta.total', 1)
            ->assertJsonPath('meta.per_page', 1);
    }

    public function test_dashboard_statistics_are_scoped_to_the_authenticated_user(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $user->tasks()->create($this->taskAttributes(
            'Overdue',
            Task::STATUS_PENDING,
            'faible',
            now()->subDay()->toDateString(),
        ));
        $user->tasks()->create($this->taskAttributes(
            'In progress',
            Task::STATUS_IN_PROGRESS,
            'moyenne',
        ));
        $user->tasks()->create($this->taskAttributes(
            'Completed',
            Task::STATUS_COMPLETED,
            'élevée',
            now()->subDay()->toDateString(),
        ));
        $otherUser->tasks()->create($this->taskAttributes('Other user task'));
        Sanctum::actingAs($user);

        $this->getJson('/api/dashboard')
            ->assertOk()
            ->assertJsonPath('data.stats.total', 3)
            ->assertJsonPath('data.stats.pending', 1)
            ->assertJsonPath('data.stats.in_progress', 1)
            ->assertJsonPath('data.stats.completed', 1)
            ->assertJsonPath('data.stats.overdue', 1)
            ->assertJsonCount(3, 'data.recent_tasks');
    }

    public function test_task_validation_rejects_unknown_enum_values(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/tasks', [
            'title' => 'Invalid task',
            'priority' => 'urgent',
            'status' => 'blocked',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['priority', 'status']);
    }

    /**
     * @return array{title: string, description: string, due_date: string|null, priority: string, status: string}
     */
    private function taskAttributes(
        string $title,
        string $status = Task::STATUS_PENDING,
        string $priority = 'moyenne',
        ?string $dueDate = null,
    ): array {
        return [
            'title' => $title,
            'description' => 'Task description',
            'due_date' => $dueDate,
            'priority' => $priority,
            'status' => $status,
        ];
    }
}
