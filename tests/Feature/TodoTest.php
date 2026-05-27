<?php
namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;


class TodoTest extends TestCase
{
    use RefreshDatabase;

    public function test_todo_can_be_created()
    {
       $user = User::factory()->created();
       
       $response = $this->actingAs($user)->post('/todos',[
        'title' => 'テストTodo',
        'body'=> 'テスト本文',
       ]);

       $response->assertRedirect('/todos');

       $this->assertDatabaseHas('todos', [
        'title' => 'テストTodo',
       ]);
    }

    public function test_api_can_return_todos()
{
    $user = User::factory()->create();

    $response = $this->actingAs($user, 'api')->getJson('/api/todos');

    $response->assertStatus(200);
}
}
