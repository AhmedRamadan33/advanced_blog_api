<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PostResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'content' => $this->content,
            'slug' => $this->slug,
            'published_at' => $this->published_at,
            'likes_count' => $this->likes_count,
            'author' => new UserResource($this->whenLoaded('user')),
            'comments_count' => $this->whenLoaded('comments') ? $this->comments->count() : $this->comments_count ?? null,
        ];
    }
}
