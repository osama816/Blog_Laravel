<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PostResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'content' => $this->content,
            'image' => $this->image ? asset('storage/' . $this->image) : null,
            'user_id' => $this->user_id,
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
            'deleted_at' => $this->deleted_at?->format('Y-m-d H:i:s'),
            
            // Relationships
            'user' => new UserResource($this->whenLoaded('user')),
            'comments' => CommentResource::collection($this->whenLoaded('comment')),
            'comments_count' => $this->when(isset($this->comments_count), $this->comments_count),
            
            // Additional computed fields
            'excerpt' => $this->when($this->content, function () {
                return \Str::limit(strip_tags($this->content), 150);
            }),
            'image_url' => $this->when($this->image, function () {
                return asset('storage/' . $this->image);
            }),
            'is_owner' => $this->when(auth()->check(), function () {
                return auth()->id() === $this->user_id;
            }),
        ];
    }
}
