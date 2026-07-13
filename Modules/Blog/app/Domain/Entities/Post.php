<?php

namespace Modules\Blog\Domain\Entities;

use DateTimeInterface;
use Modules\Blog\Domain\Enums\PostStatus;
use Modules\Blog\Domain\ValueObjects\PostBody;
use Modules\Blog\Domain\ValueObjects\PostTitle;

class Post
{
    private string $id;
    private PostTitle $title;
    private PostBody $content;
    private PostStatus $status;
    private ?DateTimeInterface $createdAt;
    private ?DateTimeInterface $updatedAt;

    public function __construct(
        string $id,
        PostTitle $title,
        PostBody $content,
        PostStatus $status,
        ?DateTimeInterface $createdAt = null,
        ?DateTimeInterface $updatedAt = null
    ) {
        $this->id = $id;
        $this->title = $title;
        $this->content = $content;
        $this->status = $status;
        $this->createdAt = $createdAt;
        $this->updatedAt = $updatedAt;
    }

    public static function create(
        string $id,
        PostTitle $title,
        PostBody $content,
        PostStatus $status = PostStatus::DRAFT
    ): self {
        return new self($id, $title, $content, $status);
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getTitle(): PostTitle
    {
        return $this->title;
    }

    public function getContent(): PostBody
    {
        return $this->content;
    }

    public function getStatus(): PostStatus
    {
        return $this->status;
    }

    public function getCreatedAt(): ?DateTimeInterface
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): ?DateTimeInterface
    {
        return $this->updatedAt;
    }

    public function update(PostTitle $title, PostBody $content): void
    {
        $this->title = $title;
        $this->content = $content;
    }

    public function publish(): void
    {
        $this->status = PostStatus::PUBLISHED;
    }

    public function isPublished(): bool
    {
        return $this->status === PostStatus::PUBLISHED;
    }
}
