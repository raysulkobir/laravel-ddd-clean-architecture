<?php

namespace Modules\Blog\Domain\Repositories;

use Modules\Blog\Domain\Entities\Post;

interface PostRepositoryInterface
{
    /**
     * @return Post[]
     */
    public function findAll(): array;

    public function findById(string $id): ?Post;

    public function findBySlug(string $slug): ?Post;

    public function save(Post $post): void;

    public function delete(string $id): void;
}
