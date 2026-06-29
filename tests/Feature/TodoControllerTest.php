<?php

namespace Tests\Feature;

use App\Models\Todo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TodoControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_returns_view()
    {
        $response = $this->get('/');
        $response->assertStatus(200);
    }

    public function test_store_creates_todo()
    {
        $response = $this->postJson('/todos', [
            'title' => 'Belajar Laravel',
            'priority' => 'tinggi',
            'due_date' => '2026-07-10',
        ]);

        $response->assertStatus(201)
            ->assertJsonFragment(['title' => 'Belajar Laravel']);
    }

    public function test_store_validation_fails()
    {
        $response = $this->postJson('/todos', []);
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['title']);
    }

    public function test_update_todo()
    {
        $todo = Todo::factory()->create();

        $response = $this->putJson("/todos/{$todo->id}", [
            'title' => 'Updated Title',
            'priority' => 'rendah',
        ]);

        $response->assertStatus(200)
            ->assertJsonFragment(['title' => 'Updated Title']);
    }

    public function test_toggle_todo()
    {
        $todo = Todo::factory()->create(['is_completed' => false]);

        $response = $this->patchJson("/todos/{$todo->id}/toggle");

        $response->assertStatus(200);
        $this->assertDatabaseHas('todos', ['id' => $todo->id, 'is_completed' => true]);
    }

    public function test_destroy_todo()
    {
        $todo = Todo::factory()->create();

        $response = $this->deleteJson("/todos/{$todo->id}");

        $response->assertStatus(200);
        $this->assertDatabaseMissing('todos', ['id' => $todo->id]);
    }
}
