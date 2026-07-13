<?php

namespace Modules\Blog\Infrastructure\Mappers;

use Modules\Blog\Domain\Entities\Post;
use Modules\Blog\Domain\Enums\PostStatus;
use Modules\Blog\Domain\ValueObjects\PostBody;
use Modules\Blog\Domain\ValueObjects\PostTitle;
use Modules\Blog\Infrastructure\Models\PostEloquentModel;

class PostMapper
{
    public static function toDomain(PostEloquentModel $model): Post
    {
        return new Post(
            id: $model->id,
            title: new PostTitle($model->title),
            content: new PostBody($model->content),
            status: PostStatus::from($model->status),
            createdAt: $model->created_at,
            updatedAt: $model->updated_at
        );
    }

    public static function toDatabaseArray(Post $post): array
    {
        return [
            'id' => $post->getId(),
            'title' => $post->getTitle()->getValue(),
            'slug' => $post->getTitle()->getSlug(),
            'content' => $post->getContent()->getValue(),
            'status' => $post->getStatus()->value,
        ];
    }
}
