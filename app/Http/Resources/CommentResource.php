<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CommentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $user = $request->user();
        $userId = $user?->id;

        return [
            'id' => $this->id,
            'body' => $this->body,
            'user_id' => $this->user_id,
            'post_id' => $this->post_id,
            'parent_id' => $this->parent_id,
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),

            // Relationships
            'user' => new UserResource($this->whenLoaded('user')),
            'post' => new PostResource($this->whenLoaded('post')),
            'replies' => CommentResource::collection($this->whenLoaded('replies')),
            'parent' => new CommentResource($this->whenLoaded('parent')),
            'replies_count' => $this->when(isset($this->replies_count), $this->replies_count),

            // Additional computed fields
            'is_reply' => $this->parent_id !== null,
            // is_owner: true if an authenticated user exists and is the comment author
            'is_owner' => $userId !== null ? $userId === $this->user_id : false,
            // can_edit / can_delete: use policies when a user is present
            'can_edit' => $user ? $user->can('update', $this->resource) : false,
            'can_delete' => $user ? $user->can('delete', $this->resource) : false,
            'formatted_date' => $this->created_at?->diffForHumans(),
        ];
    }
}
