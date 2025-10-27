<?php

namespace App\Services;

use App\Mail\CommentMail;
use App\Models\comment;
use App\Models\post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class CommentServices
{
    /**
     * Create a new comment
     *
     * @param array $data
     * @return comment
     */
    public function createComment(array $data): comment
    {
        $data['user_id'] = Auth::id();
        
        $comment = comment::create($data);

        // Send email notifications
        $this->sendCommentNotifications($comment);

        return $comment;
    }

    /**
     * Delete a comment and its replies
     *
     * @param comment $comment
     * @return bool
     */
    public function deleteComment(comment $comment): bool
    {
        // Delete all replies first
        comment::where('parent_id', $comment->id)->delete();

        // Delete the comment
        return $comment->delete();
    }

    /**
     * Get comments for a specific post
     *
     * @param int $postId
     * @param int $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getCommentsForPost(int $postId, int $perPage = 10)
    {
        return comment::where('post_id', $postId)
            ->whereNull('parent_id') // Only top-level comments
            ->with(['user', 'replies.user'])
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Get replies for a specific comment
     *
     * @param int $commentId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getCommentReplies(int $commentId)
    {
        return comment::where('parent_id', $commentId)
            ->with('user')
            ->orderBy('created_at', 'asc')
            ->get();
    }

    /**
     * Get comments by user
     *
     * @param int $userId
     * @param int $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getCommentsByUser(int $userId, int $perPage = 10)
    {
        return comment::where('user_id', $userId)
            ->with(['post', 'user'])
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Update a comment
     *
     * @param comment $comment
     * @param array $data
     * @return bool
     */
    public function updateComment(comment $comment, array $data): bool
    {
        return $comment->update($data);
    }

    /**
     * Get comment statistics for a post
     *
     * @param int $postId
     * @return array
     */
    public function getCommentStats(int $postId): array
    {
        $totalComments = comment::where('post_id', $postId)->count();
        $topLevelComments = comment::where('post_id', $postId)
            ->whereNull('parent_id')
            ->count();
        $replies = comment::where('post_id', $postId)
            ->whereNotNull('parent_id')
            ->count();

        return [
            'total_comments' => $totalComments,
            'top_level_comments' => $topLevelComments,
            'replies' => $replies,
        ];
    }

    /**
     * Get recent comments
     *
     * @param int $limit
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getRecentComments(int $limit = 10)
    {
        return comment::with(['user', 'post'])
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Search comments by content
     *
     * @param string $query
     * @param int $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function searchComments(string $query, int $perPage = 10)
    {
        return comment::where('body', 'like', "%{$query}%")
            ->with(['user', 'post'])
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Send email notifications for new comments/replies
     *
     * @param comment $comment
     * @return void
     */
    private function sendCommentNotifications(comment $comment): void
    {
        $post = post::with('user')->find($comment->post_id);
        $commenter = Auth::user();
        $isReply = !is_null($comment->parent_id);
        $notifiedUsers = collect();

        if ($isReply) {
            $this->handleReplyNotifications($comment, $post, $commenter, $notifiedUsers);
        } else {
            $this->handleCommentNotifications($comment, $post, $commenter, $notifiedUsers);
        }
    }

    /**
     * Handle notifications for replies
     *
     * @param comment $comment
     * @param post $post
     * @param User $commenter
     * @param \Illuminate\Support\Collection $notifiedUsers
     * @return void
     */
    private function handleReplyNotifications(comment $comment, post $post, User $commenter, $notifiedUsers): void
    {
        $parentComment = comment::with('user')->find($comment->parent_id);

        // Notify parent comment author
        if ($parentComment && $parentComment->user_id !== $commenter->id) {
            $notifiedUsers->push($parentComment->user_id);
            Mail::to($parentComment->user->email)->queue(
                new CommentMail($comment, $post, $commenter, true)
            );
        }

        // Notify post author
        if ($post->user_id !== $commenter->id && !$notifiedUsers->contains($post->user_id)) {
            $notifiedUsers->push($post->user_id);
            Mail::to($post->user->email)->queue(
                new CommentMail($comment, $post, $commenter, true)
            );
        }

        // For nested replies, notify original comment author
        if ($parentComment && !is_null($parentComment->parent_id)) {
            $originalComment = comment::with('user')->find($parentComment->parent_id);
            if ($originalComment &&
                $originalComment->user_id !== $commenter->id &&
                !$notifiedUsers->contains($originalComment->user_id)) {
                $notifiedUsers->push($originalComment->user_id);
                Mail::to($originalComment->user->email)->queue(
                    new CommentMail($comment, $post, $commenter, true)
                );
            }
        }
    }

    /**
     * Handle notifications for new comments
     *
     * @param comment $comment
     * @param post $post
     * @param User $commenter
     * @param \Illuminate\Support\Collection $notifiedUsers
     * @return void
     */
    private function handleCommentNotifications(comment $comment, post $post, User $commenter, $notifiedUsers): void
    {
        // Notify post author
        if ($post->user_id !== $commenter->id) {
            $notifiedUsers->push($post->user_id);
            Mail::to($post->user->email)->queue(
                new CommentMail($comment, $post, $commenter, false)
            );
        }

        // Notify other commenters on this post
        $otherCommenters = comment::where('post_id', $post->id)
            ->where('user_id', '!=', $commenter->id)
            ->where('user_id', '!=', $post->user_id)
            ->whereNull('parent_id')
            ->with('user')
            ->get()
            ->pluck('user_id')
            ->unique()
            ->filter(function ($userId) use ($notifiedUsers) {
                return !$notifiedUsers->contains($userId);
            });

        foreach ($otherCommenters as $userId) {
            $user = User::find($userId);
            if ($user) {
                $notifiedUsers->push($userId);
                Mail::to($user->email)->queue(
                    new CommentMail($comment, $post, $commenter, false)
                );
            }
        }
    }

    /**
     * Get comment thread (comment with all its replies)
     *
     * @param int $commentId
     * @return comment|null
     */
    public function getCommentThread(int $commentId): ?comment
    {
        return comment::with(['user', 'replies.user', 'post'])
            ->find($commentId);
    }

    /**
     * Check if user can edit comment
     *
     * @param comment $comment
     * @param int $userId
     * @return bool
     */
    public function canUserEditComment(comment $comment, int $userId): bool
    {
        return $comment->user_id === $userId;
    }

    /**
     * Check if user can delete comment
     *
     * @param comment $comment
     * @param int $userId
     * @return bool
     */
    public function canUserDeleteComment(comment $comment, int $userId): bool
    {
        return $comment->user_id === $userId;
    }

    /**
     * Get comment count for a specific user
     *
     * @param int $userId
     * @return int
     */
    public function getUserCommentCount(int $userId): int
    {
        return comment::where('user_id', $userId)->count();
    }

    /**
     * Get most active commenters
     *
     * @param int $limit
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getMostActiveCommenters(int $limit = 10)
    {
        return comment::selectRaw('user_id, COUNT(*) as comment_count')
            ->with('user')
            ->groupBy('user_id')
            ->orderBy('comment_count', 'desc')
            ->limit($limit)
            ->get();
    }
}
