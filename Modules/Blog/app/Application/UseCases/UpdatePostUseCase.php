<?php

namespace Modules\Blog\Application\UseCases;

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\Blog\Application\DTOs\UpdatePostData;
use Modules\Blog\Domain\Entities\Post;
use Modules\Blog\Domain\Enums\PostStatus;
use Modules\Blog\Domain\Repositories\PostRepositoryInterface;
use Modules\Blog\Domain\ValueObjects\PostBody;
use Modules\Blog\Domain\ValueObjects\PostTitle;

class UpdatePostUseCase
{
    private PostRepositoryInterface $postRepository;

    public function __construct(PostRepositoryInterface $postRepository)
    {
        $this->postRepository = $postRepository;
    }

    public function execute(string $id, UpdatePostData $data): Post
    {
        $post = $this->postRepository->findById($id);

        if (!$post) {
            throw new ModelNotFoundException("Post with ID {$id} not found.");
        }

        $title = new PostTitle($data->title);
        $content = new PostBody($data->content);

        $post->update($title, $content);

        if ($data->status) {
            $status = PostStatus::tryFrom($data->status);
            if ($status === PostStatus::PUBLISHED) {
                $post->publish();
            }
        }

        $this->postRepository->save($post);

        return $this->postRepository->findById($id);
    }
}
