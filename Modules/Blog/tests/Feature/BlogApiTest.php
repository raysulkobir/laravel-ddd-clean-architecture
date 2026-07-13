<?php

namespace Modules\Blog\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlogApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_a_blog_post(): void
    {
        $response = $this->postJson('/api/v1/blogs', [
            'title' => 'Test Post Title',
            'content' => 'This is the body content of the test post.',
            'status' => 'draft',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'title',
                    'slug',
                    'content',
                    'status',
                    'created_at',
                    'updated_at',
                ],
            ]);

        $this->assertDatabaseHas('posts', [
            'title' => 'Test Post Title',
            'slug' => 'test-post-title',
            'content' => 'This is the body content of the test post.',
            'status' => 'draft',
        ]);
    }

    public function test_can_list_blog_posts(): void
    {
        $repo = app(\Modules\Blog\Domain\Repositories\PostRepositoryInterface::class);
        
        $post1 = \Modules\Blog\Domain\Entities\Post::create(
            \Illuminate\Support\Str::uuid()->toString(),
            new \Modules\Blog\Domain\ValueObjects\PostTitle('First Post'),
            new \Modules\Blog\Domain\ValueObjects\PostBody('Content 1'),
            \Modules\Blog\Domain\Enums\PostStatus::PUBLISHED
        );
        $post2 = \Modules\Blog\Domain\Entities\Post::create(
            \Illuminate\Support\Str::uuid()->toString(),
            new \Modules\Blog\Domain\ValueObjects\PostTitle('Second Post'),
            new \Modules\Blog\Domain\ValueObjects\PostBody('Content 2'),
            \Modules\Blog\Domain\Enums\PostStatus::DRAFT
        );

        $repo->save($post1);
        $repo->save($post2);

        $response = $this->getJson('/api/v1/blogs');

        $response->assertStatus(200)
            ->assertJsonCount(2, 'data')
            ->assertJsonFragment(['title' => 'First Post'])
            ->assertJsonFragment(['title' => 'Second Post']);
    }

    public function test_can_get_single_blog_post(): void
    {
        $repo = app(\Modules\Blog\Domain\Repositories\PostRepositoryInterface::class);
        $id = \Illuminate\Support\Str::uuid()->toString();
        $post = \Modules\Blog\Domain\Entities\Post::create(
            $id,
            new \Modules\Blog\Domain\ValueObjects\PostTitle('Single Post'),
            new \Modules\Blog\Domain\ValueObjects\PostBody('Single Content')
        );
        $repo->save($post);

        $response = $this->getJson("/api/v1/blogs/{$id}");

        $response->assertStatus(200)
            ->assertJson([
                'data' => [
                    'id' => $id,
                    'title' => 'Single Post',
                    'content' => 'Single Content',
                ]
            ]);
    }

    public function test_can_update_blog_post(): void
    {
        $repo = app(\Modules\Blog\Domain\Repositories\PostRepositoryInterface::class);
        $id = \Illuminate\Support\Str::uuid()->toString();
        $post = \Modules\Blog\Domain\Entities\Post::create(
            $id,
            new \Modules\Blog\Domain\ValueObjects\PostTitle('Original Title'),
            new \Modules\Blog\Domain\ValueObjects\PostBody('Original Content')
        );
        $repo->save($post);

        $response = $this->putJson("/api/v1/blogs/{$id}", [
            'title' => 'Updated Title',
            'content' => 'Updated Content',
            'status' => 'published',
        ]);

        $response->assertStatus(200);

        $this->assertDatabaseHas('posts', [
            'id' => $id,
            'title' => 'Updated Title',
            'slug' => 'updated-title',
            'content' => 'Updated Content',
            'status' => 'published',
        ]);
    }

    public function test_can_delete_blog_post(): void
    {
        $repo = app(\Modules\Blog\Domain\Repositories\PostRepositoryInterface::class);
        $id = \Illuminate\Support\Str::uuid()->toString();
        $post = \Modules\Blog\Domain\Entities\Post::create(
            $id,
            new \Modules\Blog\Domain\ValueObjects\PostTitle('Post to Delete'),
            new \Modules\Blog\Domain\ValueObjects\PostBody('Content')
        );
        $repo->save($post);

        $response = $this->deleteJson("/api/v1/blogs/{$id}");

        $response->assertStatus(204);

        $this->assertDatabaseMissing('posts', [
            'id' => $id,
        ]);
    }
}
