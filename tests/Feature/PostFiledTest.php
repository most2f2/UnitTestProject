<?php

namespace Tests\Feature;

use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PostFiledTest extends TestCase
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
        $post = 1;

        $this->getJson("/api/posts/{$post}")
            ->assertStatus(500)
            ->assertJson([
                'data' => null]);
    }
    public function test_create_without_title_post()
    {
        $payload = ['content' => 'Content...'];

        $this->postJson('/api/posts', $payload)
            ->assertStatus(422)
            ->assertJson([
                'created' => false,
            ]);
    }
    public function test_create_without_content_post()
    {
        $payload = ['title' => 'Title'];

        $this->postJson('/api/posts', $payload)
            ->assertStatus(422)
            ->assertJson([
                'created' => false,
            ]);
    }
    public function test_update_post()
    {
        $post = 1;

        $this->patchJson("/api/posts/{$post}", ['title' => 'Updated'])
            ->assertStatus(500)
            ->assertJson([
                'updated' => false,
            ]);
    }

    public function test_delete_post()
    {
        $post = 1;

        $this->deleteJson("/api/posts/{$post}")
            ->assertStatus(500);
        $this->assertDatabaseMissing('posts', ['id' => 1]);

    }



}
