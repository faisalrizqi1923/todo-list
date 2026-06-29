<?php

namespace Tests\Feature;

use App\Models\Todo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TodoModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_todo_can_be_created()
    {
        $todo = Todo::create([
            'title' => 'Belajar Laravel',
            'description' => 'Buat todo list',
            'priority' => 'tinggi',
            'due_date' => '2026-07-01',
        ]);

        $this->assertDatabaseHas('todos', [
            'title' => 'Belajar Laravel',
            'is_completed' => false,
        ]);
    }

    public function test_todo_has_fillable_attributes()
    {
        $todo = new Todo();
        $fillable = ['title', 'description', 'priority', 'due_date', 'is_completed'];
        $this->assertEquals($fillable, $todo->getFillable());
    }
}
