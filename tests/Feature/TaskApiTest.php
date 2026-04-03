<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskApiTest extends TestCase
{
    use RefreshDatabase;

    // ─── GET /api/tasks ───────────────────────────────────────────────────────

    public function test_can_get_all_tasks(): void
    {
        Task::factory()->count(3)->create();

        $response = $this->getJson('/api/tasks');

        $response->assertOk()
                 ->assertJsonStructure([
                     'success',
                     'data' => [['id', 'title', 'description', 'status', 'created_at', 'updated_at']],
                 ])
                 ->assertJsonPath('success', true)
                 ->assertJsonCount(3, 'data');
    }

    public function test_returns_empty_array_when_no_tasks(): void
    {
        $response = $this->getJson('/api/tasks');

        $response->assertOk()
                 ->assertJsonPath('data', []);
    }

    // ─── POST /api/tasks ──────────────────────────────────────────────────────

    public function test_can_create_task_with_all_fields(): void
    {
        $payload = [
            'title'       => 'Write tests',
            'description' => 'Cover all endpoints with PHPUnit.',
            'status'      => 'in_progress',
        ];

        $response = $this->postJson('/api/tasks', $payload);

        $response->assertCreated()
                 ->assertJsonPath('success', true)
                 ->assertJsonPath('data.title', 'Write tests')
                 ->assertJsonPath('data.status', 'in_progress');

        $this->assertDatabaseHas('tasks', ['title' => 'Write tests']);
    }

    public function test_can_create_task_with_title_only(): void
    {
        $response = $this->postJson('/api/tasks', ['title' => 'Minimal task']);

        $response->assertCreated()
                 ->assertJsonPath('data.status', 'pending')
                 ->assertJsonPath('data.description', null);
    }

    public function test_cannot_create_task_without_title(): void
    {
        $response = $this->postJson('/api/tasks', ['description' => 'No title here']);

        $response->assertUnprocessable()
                 ->assertJsonPath('success', false)
                 ->assertJsonStructure(['errors' => ['title']]);
    }

    public function test_cannot_create_task_with_invalid_status(): void
    {
        $response = $this->postJson('/api/tasks', [
            'title'  => 'Bad status',
            'status' => 'unknown',
        ]);

        $response->assertUnprocessable()
                 ->assertJsonStructure(['errors' => ['status']]);
    }

    // ─── GET /api/tasks/{id} ─────────────────────────────────────────────────

    public function test_can_get_single_task(): void
    {
        $task = Task::factory()->create(['title' => 'Find me']);

        $response = $this->getJson("/api/tasks/{$task->id}");

        $response->assertOk()
                 ->assertJsonPath('data.id', $task->id)
                 ->assertJsonPath('data.title', 'Find me');
    }

    public function test_returns_404_for_missing_task(): void
    {
        $response = $this->getJson('/api/tasks/9999');

        $response->assertNotFound();
    }

    // ─── PUT /api/tasks/{id} ─────────────────────────────────────────────────

    public function test_can_update_task(): void
    {
        $task = Task::factory()->create(['status' => 'pending']);

        $response = $this->putJson("/api/tasks/{$task->id}", [
            'title'  => 'Updated title',
            'status' => 'done',
        ]);

        $response->assertOk()
                 ->assertJsonPath('data.title', 'Updated title')
                 ->assertJsonPath('data.status', 'done');

        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'status' => 'done']);
    }

    public function test_cannot_update_task_title_to_empty(): void
    {
        $task = Task::factory()->create();

        $response = $this->putJson("/api/tasks/{$task->id}", ['title' => '']);

        $response->assertUnprocessable()
                 ->assertJsonStructure(['errors' => ['title']]);
    }

    // ─── DELETE /api/tasks/{id} ───────────────────────────────────────────────

    public function test_can_delete_task(): void
    {
        $task = Task::factory()->create();

        $response = $this->deleteJson("/api/tasks/{$task->id}");

        $response->assertOk()
                 ->assertJsonPath('success', true);

        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }

    public function test_returns_404_when_deleting_missing_task(): void
    {
        $response = $this->deleteJson('/api/tasks/9999');

        $response->assertNotFound();
    }
}
