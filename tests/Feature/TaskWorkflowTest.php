<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login(): void
    {
        foreach (['dashboard', 'all-task', 'calendar', 'settings'] as $route) {
            $this->get(route($route))->assertRedirect(route('login'));
        }

        $this->getJson(route('tasks.search'))->assertUnauthorized();
        $this->post(route('tasks.store'))->assertRedirect(route('login'));
    }

    public function test_task_details_are_saved_and_visible_only_to_the_owner(): void
    {
        $owner = User::factory()->create(['first_name' => 'Nina', 'last_name' => 'Putri']);
        $other = User::factory()->create(['first_name' => 'Dian', 'last_name' => 'Putri']);
        $data = [
            'task_name' => 'Laporan praktikum',
            'course' => 'Pemrograman Web',
            'due_date' => '2026-08-31',
            'priority' => 'High',
            'time' => '14:30',
            'status' => 'In Progress',
            'description' => 'Sertakan hasil pengujian',
            'notes' => 'Periksa format sitasi',
            'url_link' => 'https://example.com/laporan',
        ];

        $this->withSession(['user' => $owner->toArray()])
            ->post(route('tasks.store'), $data)
            ->assertRedirect(route('all-task'));

        $this->assertDatabaseHas('tasks', $data + ['user_id' => $owner->id]);
        $task = Task::firstOrFail();

        $this->get(route('tasks.detail', $task))
            ->assertOk()
            ->assertSee(array_values($data));

        $this->get(route('calendar', ['month' => '2026-08', 'view' => 'week', 'week' => 6]))
            ->assertOk()
            ->assertSee('Week 6')
            ->assertSee($task->task_name);

        $this->get(route('calendar', ['month' => 'invalid', 'view' => 'week', 'week' => 'invalid']))
            ->assertOk();

        $this->withSession(['user' => $other->toArray()])
            ->get(route('tasks.detail', $task))
            ->assertNotFound();

        $this->withSession(['user' => $owner->toArray()])
            ->from(route('tasks.detail', $task))
            ->post(route('tasks.updateStatus', $task))
            ->assertRedirect(route('tasks.detail', $task));

        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'status' => 'Done']);
    }
}