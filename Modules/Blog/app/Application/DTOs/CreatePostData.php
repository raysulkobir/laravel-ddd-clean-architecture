<?php

namespace Modules\Blog\Application\DTOs;

class CreatePostData
{
    public function __construct(
        public readonly string $title,
        public readonly string $content,
        public readonly string $status = 'draft'
    ) {}
}
