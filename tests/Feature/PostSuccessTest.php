<?php

namespace Tests\Feature;

use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;


class PostSuccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
    }


    public function test_get_list_posts()
    {
        $this->getJson('/api/posts')
            ->assertStatus(200);
    }

    public function test_get_single_post()
    {
        $post = Post::factory()->create();

        $this->getJson("/api/posts/{$post->id}")
            ->assertStatus(200)
            ->assertJson([
                'data' => [
                    'id' => $post->id,
                    'title' => $post->title,
                    'content' => $post->content,
                ]]);
    }
    public function test_create_post()
    {
        $payload = ['title' => 'Test Post', 'content' => 'Content...'];

        $this->postJson('/api/posts', $payload)
            ->assertStatus(201)
            ->assertJson([
                'created' => true,
            ]);
    }
    public function test_update_post()
    {
        $post = Post::factory()->create();

        $this->patchJson("/api/posts/{$post->id}", ['title' => 'Updated'])
            ->assertStatus(201)
            ->assertJson([
                'updated' => true,
            ]);
    }

    public function test_delete_post()
    {
        $post = Post::factory()->create();

        $this->deleteJson("/api/posts/{$post->id}")
            ->assertStatus(200);
        $this->assertDatabaseMissing('posts', ['id' => $post->id]);

    }


}
