<?php

namespace Modules\Blog\Application\DTOs;

class UpdatePostData
{
    public function __construct(
        public readonly string $title,
        public readonly string $content,
        public readonly ?string $status = null
    ) {}
}
