<?php

namespace Modules\Blog\Application\UseCases;

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\Blog\Domain\Repositories\PostRepositoryInterface;

class DeletePostUseCase
{
    private PostRepositoryInterface $postRepository;

    public function __construct(PostRepositoryInterface $postRepository)
    {
        $this->postRepository = $postRepository;
    }

    public function execute(string $id): void
    {
        $post = $this->postRepository->findById($id);

        if (!$post) {
            throw new ModelNotFoundException("Post with ID {$id} not found.");
        }

        $this->postRepository->delete($id);
    }
}
