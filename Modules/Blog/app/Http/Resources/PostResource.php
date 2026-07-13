<?php

namespace Modules\Blog\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property \Modules\Blog\Domain\Entities\Post $resource
 */
class PostResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource->getId(),
            'title' => $this->resource->getTitle()->getValue(),
            'slug' => $this->resource->getTitle()->getSlug(),
            'content' => $this->resource->getContent()->getValue(),
            'status' => $this->resource->getStatus()->value,
            'created_at' => $this->resource->getCreatedAt()?->format('Y-m-d H:i:s'),
            'updated_at' => $this->resource->getUpdatedAt()?->format('Y-m-d H:i:s'),
        ];
    }
}
