<?php

namespace App\Services;

use App\Mail\CreatePostMail;
use App\Models\post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class PostsServices
{
    /**
     * Create a new post
     *
     * @param array $data
     * @param Request $request
     * @return post
     */
    public function createPost(array $data, Request $request): post
    {
        // Handle image upload
        if ($request->hasFile('image')) {
            $data['image'] = $this->handleImageUpload($request->file('image'));
        }

        // Set the user ID
        $data['user_id'] = Auth::id();

        // Create the post
        $post = post::create($data);

        // Send email notification
        $this->sendPostCreatedEmail();

        return $post;
    }

    /**
     * Update an existing post
     *
     * @param post $post
     * @param array $data
     * @param Request $request
     * @return post
     */
    public function updatePost(post $post, array $data, Request $request): post
    {
        // Handle image upload if new image is provided
        if ($request->hasFile('image')) {
            // Delete old image
            $this->deleteImage($post->image);
            
            // Upload new image
            $data['image'] = $this->handleImageUpload($request->file('image'));
        }

        // Update the post
        $post->update($data);

        return $post;
    }

    /**
     * Delete a post
     *
     * @param post $post
     * @return bool
     */
    public function deletePost(post $post): bool
    {
        // Delete the associated image
        $this->deleteImage($post->image);

        // Delete the post
        return $post->delete();
    }

    /**
     * Get post with comments and relationships
     *
     * @param post $post
     * @return post
     */
    public function getPostWithComments(post $post): post
    {
        return $post->load(['comment.user', 'comment.replies.user']);
    }

    /**
     * Get all posts with pagination
     *
     * @param int $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getAllPosts(int $perPage = 10)
    {
        return post::with(['user', 'comment'])
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Get posts by user
     *
     * @param int $userId
     * @param int $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getPostsByUser(int $userId, int $perPage = 10)
    {
        return post::where('user_id', $userId)
            ->with(['user', 'comment'])
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Search posts by title or content
     *
     * @param string $query
     * @param int $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function searchPosts(string $query, int $perPage = 10)
    {
        return post::where('title', 'like', "%{$query}%")
            ->orWhere('content', 'like', "%{$query}%")
            ->with(['user', 'comment'])
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Handle image upload
     *
     * @param \Illuminate\Http\UploadedFile $image
     * @return string
     */
    private function handleImageUpload($image): string
    {
        $imageName = time() . '_' . $image->getClientOriginalName();
        return Storage::disk('public')->putFileAs('posts', $image, $imageName);
    }

    /**
     * Delete image file
     *
     * @param string|null $imagePath
     * @return bool
     */
    private function deleteImage(?string $imagePath): bool
    {
        if ($imagePath && Storage::disk('public')->exists($imagePath)) {
            return Storage::disk('public')->delete($imagePath);
        }
        return false;
    }

    /**
     * Send post created email notification
     *
     * @return void
     */
    private function sendPostCreatedEmail(): void
    {
        Mail::to(Auth::user()->email)->queue(new CreatePostMail());
    }

    /**
     * Get post statistics
     *
     * @param int $userId
     * @return array
     */
    public function getPostStats(int $userId): array
    {
        $totalPosts = post::where('user_id', $userId)->count();
        $publishedPosts = post::where('user_id', $userId)->whereNull('deleted_at')->count();
        $deletedPosts = post::where('user_id', $userId)->onlyTrashed()->count();

        return [
            'total_posts' => $totalPosts,
            'published_posts' => $publishedPosts,
            'deleted_posts' => $deletedPosts,
        ];
    }

    /**
     * Restore a soft deleted post
     *
     * @param int $postId
     * @return bool
     */
    public function restorePost(int $postId): bool
    {
        $post = post::onlyTrashed()->find($postId);
        
        if ($post && $post->user_id === Auth::id()) {
            return $post->restore();
        }
        
        return false;
    }

    /**
     * Permanently delete a post
     *
     * @param int $postId
     * @return bool
     */
    public function forceDeletePost(int $postId): bool
    {
        $post = post::onlyTrashed()->find($postId);
        
        if ($post && $post->user_id === Auth::id()) {
            // Delete the associated image
            $this->deleteImage($post->image);
            
            return $post->forceDelete();
        }
        
        return false;
    }
}
