<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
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
            'name' => $this->name,
            'email' => $this->email,
            'email_verified_at' => $this->email_verified_at?->format('Y-m-d H:i:s'),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
            
            // Additional computed fields
            'avatar' => $this->when($this->avatar, function () {
                return asset('storage/' . $this->avatar);
            }, asset('image/default_user.jpg')),
            'posts_count' => $this->when(isset($this->posts_count), $this->posts_count),
            'comments_count' => $this->when(isset($this->comments_count), $this->comments_count),
            'is_me' => $this->when(auth()->check(), function () {
                return auth()->id() === $this->id;
            }),
        ];
    }
}
