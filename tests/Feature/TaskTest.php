<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    protected function beforeRefreshingDatabase(): void
    {
        if (
            ! $this->app->environment('testing')
            || DB::connection()->getDriverName() !== 'sqlite'
            || DB::connection()->getDatabaseName() !== ':memory:'
        ) {
            throw new RuntimeException(
                'Tests must use an in-memory SQLite database.'
            );
        }
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_database_is_isolated_for_testing(): void
    {
        $this->assertTrue(app()->environment('testing'));
        $this->assertSame('sqlite', DB::connection()->getDriverName());
        $this->assertSame(':memory:', DB::connection()->getDatabaseName());

        $this->assertDatabaseCount('tasks', 0);
    }

    public function test_tasks_are_displayed_on_index_page(): void
    {
        Task::factory()->create([
            'title' => 'Write documentation',
        ]);

        Task::factory()->create([
            'title' => 'Implement feature tests',
        ]);

        $response = $this->get(route('tasks.index'));

        $response->assertOk();
        $response->assertViewIs('tasks.index');
        $response->assertSee('Write documentation');
        $response->assertSee('Implement feature tests');
    }

    public function test_empty_task_list_is_displayed(): void
    {
        $response = $this->get(route('tasks.index'));

        $response->assertOk();
        $response->assertSee('No tasks yet');

        $this->assertDatabaseCount('tasks', 0);
    }

    public function test_create_task_form_is_displayed(): void
    {
        $response = $this->get(route('tasks.create'));

        $response->assertOk();
        $response->assertViewIs('tasks.create');
        $response->assertSee('Create Task');
    }

    public function test_task_can_be_created(): void
    {
        $data = [
            'title' => 'Prepare project documentation',
            'description' => 'Write installation instructions.',
            'status' => 'pending',
            'priority' => 'high',
            'due_date' => '2026-12-02',
        ];

        $response = $this->post(route('tasks.store'), $data);

        $response->assertRedirect(route('tasks.index'));
        $response->assertSessionHas(
            'success',
            'Task created successfully.'
        );

        $this->assertDatabaseCount('tasks', 1);

        $this->assertDatabaseHas('tasks', [
            'title' => $data['title'],
            'description' => $data['description'],
            'status' => $data['status'],
            'priority' => $data['priority'],
        ]);

        $task = Task::query()->sole();

        $this->assertSame(
            '2026-12-02',
            $task->due_date->format('Y-m-d')
        );
    }

    public function test_task_details_are_displayed(): void
    {
        $task = Task::factory()->create([
            'title' => 'Database migration',
            'description' => 'Create the tasks table.',
            'status' => 'completed',
            'priority' => 'medium',
        ]);

        $response = $this->get(route('tasks.show', $task));

        $response->assertOk();
        $response->assertViewIs('tasks.show');
        $response->assertSee($task->title);
        $response->assertSee($task->description);
        $response->assertSee('Completed');
        $response->assertSee('Medium');
    }

    public function test_edit_task_form_is_displayed(): void
    {
        $task = Task::factory()->create([
            'title' => 'Update documentation',
            'description' => 'Review the README file.',
        ]);

        $response = $this->get(route('tasks.edit', $task));

        $response->assertOk();
        $response->assertViewIs('tasks.edit');
        $response->assertSee($task->title);
        $response->assertSee($task->description);
        $response->assertSee('Update Task');
    }

    public function test_task_can_be_updated(): void
    {
        $task = Task::factory()->create([
            'title' => 'Original task',
            'description' => 'Original description.',
            'status' => 'pending',
            'priority' => 'medium',
            'due_date' => '2026-12-01',
        ]);

        $data = [
            'title' => 'Updated task',
            'description' => 'Updated description.',
            'status' => 'completed',
            'priority' => 'low',
            'due_date' => '2026-12-05',
        ];

        $response = $this->put(
            route('tasks.update', $task),
            $data
        );

        $response->assertRedirect(route('tasks.index'));
        $response->assertSessionHas(
            'success',
            'Task updated successfully.'
        );

        $this->assertDatabaseCount('tasks', 1);

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => $data['title'],
            'description' => $data['description'],
            'status' => $data['status'],
            'priority' => $data['priority'],
        ]);

        $this->assertSame(
            '2026-12-05',
            $task->fresh()->due_date->format('Y-m-d')
        );
    }

    public function test_task_can_be_deleted(): void
    {
        $task = Task::factory()->create();
        $otherTask = Task::factory()->create();

        $response = $this->delete(
            route('tasks.destroy', $task)
        );

        $response->assertRedirect(route('tasks.index'));
        $response->assertSessionHas(
            'success',
            'Task deleted successfully.'
        );

        $this->assertDatabaseMissing('tasks', [
            'id' => $task->id,
        ]);

        $this->assertDatabaseHas('tasks', [
            'id' => $otherTask->id,
        ]);

        $this->assertDatabaseCount('tasks', 1);
    }

    public function test_required_fields_are_validated(): void
    {
        $response = $this
            ->from(route('tasks.create'))
            ->post(route('tasks.store'), []);

        $response->assertRedirect(route('tasks.create'));

        $response->assertSessionHasErrors([
            'title',
            'status',
            'priority',
        ]);

        $this->assertDatabaseCount('tasks', 0);
    }

    public function test_title_cannot_exceed_255_characters(): void
    {
        $response = $this->post(route('tasks.store'), [
            'title' => str_repeat('a', 256),
            'status' => 'pending',
            'priority' => 'medium',
        ]);

        $response->assertSessionHasErrors('title');

        $this->assertDatabaseCount('tasks', 0);
    }

    public function test_status_and_priority_must_be_valid(): void
    {
        $response = $this->post(route('tasks.store'), [
            'title' => 'Invalid task',
            'status' => 'invalid_status',
            'priority' => 'invalid_priority',
        ]);

        $response->assertSessionHasErrors([
            'status',
            'priority',
        ]);

        $this->assertDatabaseCount('tasks', 0);
    }

    public function test_due_date_must_be_valid(): void
    {
        foreach (['invalid-date', '02/12/2026', '2026-02-30'] as $date) {
            $response = $this->post(route('tasks.store'), [
                'title' => 'Task with invalid date',
                'status' => 'pending',
                'priority' => 'medium',
                'due_date' => $date,
            ]);

            $response->assertSessionHasErrors('due_date');
        }

        $this->assertDatabaseCount('tasks', 0);
    }

    public function test_optional_fields_can_be_null(): void
    {
        $response = $this->post(route('tasks.store'), [
            'title' => 'Simple task',
            'description' => null,
            'status' => 'pending',
            'priority' => 'medium',
            'due_date' => null,
        ]);

        $response->assertRedirect(route('tasks.index'));
        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('tasks', [
            'title' => 'Simple task',
            'description' => null,
            'status' => 'pending',
            'priority' => 'medium',
            'due_date' => null,
        ]);
    }

    public function test_invalid_update_does_not_modify_task(): void
    {
        $task = Task::factory()->create([
            'title' => 'Original task',
            'description' => 'Original description.',
            'status' => 'pending',
            'priority' => 'medium',
            'due_date' => '2026-12-02',
        ]);

        $response = $this
            ->from(route('tasks.edit', $task))
            ->put(route('tasks.update', $task), [
                'title' => '',
                'description' => 'Invalid update.',
                'status' => 'invalid_status',
                'priority' => 'invalid_priority',
                'due_date' => 'invalid-date',
            ]);

        $response->assertRedirect(route('tasks.edit', $task));

        $response->assertSessionHasErrors([
            'title',
            'status',
            'priority',
            'due_date',
        ]);

        $this->assertDatabaseCount('tasks', 1);

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Original task',
            'description' => 'Original description.',
            'status' => 'pending',
            'priority' => 'medium',
        ]);

        $this->assertSame(
            '2026-12-02',
            $task->fresh()->due_date->format('Y-m-d')
        );
    }

    public function test_missing_tasks_return_not_found(): void
    {
        $missingTaskId = 999999;

        $this->get(
            route('tasks.show', $missingTaskId)
        )->assertNotFound();

        $this->get(
            route('tasks.edit', $missingTaskId)
        )->assertNotFound();

        $this->put(route('tasks.update', $missingTaskId), [
            'title' => 'Missing task',
            'status' => 'pending',
            'priority' => 'medium',
        ])->assertNotFound();

        $this->delete(
            route('tasks.destroy', $missingTaskId)
        )->assertNotFound();
    }
}
