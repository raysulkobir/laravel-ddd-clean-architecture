<?php

namespace Modules\Blog\Application\UseCases;

use Modules\Blog\Domain\Repositories\PostRepositoryInterface;

class GetPostsUseCase
{
    private PostRepositoryInterface $postRepository;

    public function __construct(PostRepositoryInterface $postRepository)
    {
        $this->postRepository = $postRepository;
    }

    public function execute(): array
    {
        return $this->postRepository->findAll();
    }
}
