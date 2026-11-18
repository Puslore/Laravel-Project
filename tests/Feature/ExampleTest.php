<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_application_returns_a_successful_response(): void
    {
        $this->get('/')->assertOk();
    }

    public function test_api_returns_published_posts(): void
    {
        $category = Category::create(['name' => 'General']);
        $tag = Tag::create(['name' => 'Laravel']);

        $post = $category->posts()->create([
            'title' => 'First Post',
            'body' => 'Body text',
            'is_published' => true,
            'published_at' => now(),
        ]);
        $post->tags()->attach($tag->id);

        $response = $this->getJson('/api/posts');
        $response->assertOk()
            ->assertJsonFragment(['title' => 'First Post'])
            ->assertJsonFragment(['name' => 'General'])
            ->assertJsonFragment(['name' => 'Laravel']);
    }

    public function test_post_can_be_created_via_api(): void
    {
        $category = Category::create(['name' => 'General']);
        $tag = Tag::create(['name' => 'Laravel']);

        $response = $this->postJson('/api/posts', [
            'category_id' => $category->id,
            'title' => 'New Title',
            'body' => 'New Body',
            'is_published' => true,
            'tags' => [$tag->id],
        ]);

        $response->assertCreated();
        $this->assertDatabaseHas('posts', ['title' => 'New Title']);
    }

    public function test_post_soft_delete_and_restore(): void
    {
        $category = Category::create(['name' => 'General']);
        $post = $category->posts()->create([
            'title' => 'To Delete',
            'body' => 'Body',
            'is_published' => true,
        ]);

        $this->deleteJson("/api/posts/{$post->id}")->assertNoContent();
        $this->assertSoftDeleted('posts', ['id' => $post->id]);

        $this->patch("/posts/{$post->id}/restore")->assertRedirect();
        $this->assertNotSoftDeleted('posts', ['id' => $post->id]);
    }
}
