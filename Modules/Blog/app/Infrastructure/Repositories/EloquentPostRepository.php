<?php

namespace Modules\Blog\Infrastructure\Repositories;

use Modules\Blog\Domain\Entities\Post;
use Modules\Blog\Domain\Repositories\PostRepositoryInterface;
use Modules\Blog\Infrastructure\Mappers\PostMapper;
use Modules\Blog\Infrastructure\Models\PostEloquentModel;

class EloquentPostRepository implements PostRepositoryInterface
{
    public function findAll(): array
    {
        $models = PostEloquentModel::latest()->get();

        return $models->map(fn(PostEloquentModel $model) => PostMapper::toDomain($model))->toArray();
    }

    public function findById(string $id): ?Post
    {
        $model = PostEloquentModel::find($id);

        if (!$model) {
            return null;
        }

        return PostMapper::toDomain($model);
    }

    public function findBySlug(string $slug): ?Post
    {
        $model = PostEloquentModel::where('slug', $slug)->first();

        if (!$model) {
            return null;
        }

        return PostMapper::toDomain($model);
    }

    public function save(Post $post): void
    {
        PostEloquentModel::updateOrCreate(
            ['id' => $post->getId()],
            PostMapper::toDatabaseArray($post)
        );
    }

    public function delete(string $id): void
    {
        PostEloquentModel::destroy($id);
    }
}
