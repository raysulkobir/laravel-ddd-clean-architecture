<?php

namespace Modules\Blog\Application\UseCases;

use Illuminate\Support\Str;
use Modules\Blog\Application\DTOs\CreatePostData;
use Modules\Blog\Domain\Entities\Post;
use Modules\Blog\Domain\Enums\PostStatus;
use Modules\Blog\Domain\Repositories\PostRepositoryInterface;
use Modules\Blog\Domain\ValueObjects\PostBody;
use Modules\Blog\Domain\ValueObjects\PostTitle;

class CreatePostUseCase
{
    private PostRepositoryInterface $postRepository;

    public function __construct(PostRepositoryInterface $postRepository)
    {
        $this->postRepository = $postRepository;
    }

    public function execute(CreatePostData $data): Post
    {
        $id = Str::uuid()->toString();
        $title = new PostTitle($data->title);
        $content = new PostBody($data->content);
        $status = PostStatus::tryFrom($data->status) ?? PostStatus::DRAFT;

        $post = Post::create($id, $title, $content, $status);

        $this->postRepository->save($post);

        return $this->postRepository->findById($id);
    }
}
