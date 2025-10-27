<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CommentResource;
use App\Models\comment;
use App\Services\CommentServices;
use App\Helper\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use OpenApi\Annotations as OA;

class CommentController extends Controller
{
    protected $commentServices;

    public function __construct(CommentServices $commentServices)
    {
        $this->commentServices = $commentServices;
    }

    /**
     * @OA\Get(
     *     path="/comments",
     *     summary="Get all comments",
     *     description="Retrieve a paginated list of recent comments",
     *     tags={"Comments"},
     *     @OA\Parameter(
     *         name="per_page",
     *         in="query",
     *         description="Number of comments per page",
     *         required=false,
     *         @OA\Schema(type="integer", default=10)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="object"),
     *             @OA\Property(property="message", type="string", example="Comments retrieved successfully")
     *         )
     *     )
     * )
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = $request->get('per_page', 10);
        $comments = $this->commentServices->getRecentComments($perPage);

        return ApiResponse::success(CommentResource::collection($comments), 'Comments retrieved successfully');
    }

    /**
     * @OA\Post(
     *     path="/comments",
     *     summary="Create a new comment",
     *     description="Create a new comment or reply",
     *     tags={"Comments"},
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="body", type="string", example="نص التعليق"),
     *             @OA\Property(property="post_id", type="integer", example=1),
     *             @OA\Property(property="parent_id", type="integer", nullable=true, example=null)
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Comment created successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="object"),
     *             @OA\Property(property="message", type="string", example="Comment created successfully")
     *         )
     *     )
     * )
     */
    public function store(Request $request): JsonResponse
    {
       // dd($request);
        $request->validate([
            'body' => 'required|string|max:1000',
            'post_id' => 'required|exists:posts,id',
            'parent_id' => 'nullable|exists:comments,id'
        ]);

        try {
            $data = [
                'body' => $request->body,
                'post_id' => $request->post_id,
                'parent_id' => $request->parent_id
            ];

            $comment = $this->commentServices->createComment($data);

            return ApiResponse::success(new CommentResource($comment), 'Comment created successfully', 201);
        } catch (\Exception $e) {
            return ApiResponse::error('Error creating comment: ' . $e->getMessage(), $e->getMessage(), 500);
        }
    }

    /**
     * @OA\Get(
     *     path="/comments/{id}",
     *     summary="Get a specific comment",
     *     description="Retrieve a specific comment with its replies",
     *     tags={"Comments"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Comment ID",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="object"),
     *             @OA\Property(property="message", type="string", example="Comment retrieved successfully")
     *         )
     *     )
     * )
     */
    public function show(comment $comment): JsonResponse
    {
        $comment = $this->commentServices->getCommentThread($comment->id);

        return ApiResponse::success(new CommentResource($comment), 'Comment retrieved successfully');
    }

    /**
     * @OA\Put(
     *     path="/comments/{id}",
     *     summary="Update a comment",
     *     description="Update an existing comment",
     *     tags={"Comments"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Comment ID",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="body", type="string", example="نص محدث")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Comment updated successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="object"),
     *             @OA\Property(property="message", type="string", example="Comment updated successfully")
     *         )
     *     )
     * )
     */
    public function update(Request $request, comment $comment): JsonResponse
    {
        $request->validate([
            'body' => 'required|string|max:1000'
        ]);

        try {
            $data = ['body' => $request->body];
            $this->commentServices->updateComment($comment, $data);

            return ApiResponse::success(new CommentResource($comment->fresh()), 'Comment updated successfully');
        } catch (\Exception $e) {
            return ApiResponse::error('Error updating comment: ' . $e->getMessage(), $e->getMessage(), 500);
        }
    }

    /**
     * @OA\Delete(
     *     path="/comments/{id}",
     *     summary="Delete a comment",
     *     description="Delete a comment and its replies",
     *     tags={"Comments"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Comment ID",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Comment deleted successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Comment deleted successfully")
     *         )
     *     )
     * )
     */
    public function destroy(comment $comment): JsonResponse
    {
        try {
            $this->commentServices->deleteComment($comment);

            return ApiResponse::success(null, 'Comment deleted successfully');
        } catch (\Exception $e) {
            return ApiResponse::error('Error deleting comment: ' . $e->getMessage(), $e->getMessage(), 500);
        }
    }

    /**
     * @OA\Get(
     *     path="/comments/post/{postId}",
     *     summary="Get comments for a post",
     *     description="Retrieve comments for a specific post",
     *     tags={"Comments"},
     *     @OA\Parameter(
     *         name="postId",
     *         in="path",
     *         description="Post ID",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Parameter(
     *         name="per_page",
     *         in="query",
     *         description="Number of comments per page",
     *         required=false,
     *         @OA\Schema(type="integer", default=10)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Post comments retrieved successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="object"),
     *             @OA\Property(property="message", type="string", example="Post comments retrieved successfully")
     *         )
     *     )
     * )
     */
    public function getPostComments(Request $request, int $postId): JsonResponse
    {
        $perPage = $request->get('per_page', 10);
        $comments = $this->commentServices->getCommentsForPost($postId, $perPage);

        return ApiResponse::success(CommentResource::collection($comments), 'Post comments retrieved successfully');
    }

    /**
     * @OA\Get(
     *     path="/comments/{id}/replies",
     *     summary="Get comment replies",
     *     description="Retrieve replies for a specific comment",
     *     tags={"Comments"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Comment ID",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Comment replies retrieved successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="object"),
     *             @OA\Property(property="message", type="string", example="Comment replies retrieved successfully")
     *         )
     *     )
     * )
     */
    public function getCommentReplies(int $commentId): JsonResponse
    {
        $replies = $this->commentServices->getCommentReplies($commentId);

        return ApiResponse::success(CommentResource::collection($replies), 'Comment replies retrieved successfully');
    }

    /**
     * @OA\Get(
     *     path="/comments/user/{userId}",
     *     summary="Get comments by user",
     *     description="Retrieve comments created by a specific user",
     *     tags={"Comments"},
     *     @OA\Parameter(
     *         name="userId",
     *         in="path",
     *         description="User ID",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Parameter(
     *         name="per_page",
     *         in="query",
     *         description="Number of comments per page",
     *         required=false,
     *         @OA\Schema(type="integer", default=10)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="User comments retrieved successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="object"),
     *             @OA\Property(property="message", type="string", example="User comments retrieved successfully")
     *         )
     *     )
     * )
     */
    public function getUserComments(Request $request, int $userId): JsonResponse
    {
        $perPage = $request->get('per_page', 10);
        $comments = $this->commentServices->getCommentsByUser($userId, $perPage);

        return ApiResponse::success(CommentResource::collection($comments), 'User comments retrieved successfully');
    }

    /**
     * @OA\Get(
     *     path="/comments/search",
     *     summary="Search comments",
     *     description="Search comments by content",
     *     tags={"Comments"},
     *     @OA\Parameter(
     *         name="q",
     *         in="query",
     *         description="Search query",
     *         required=true,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *         name="per_page",
     *         in="query",
     *         description="Number of results per page",
     *         required=false,
     *         @OA\Schema(type="integer", default=10)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Search results retrieved successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="object"),
     *             @OA\Property(property="message", type="string", example="Search results retrieved successfully")
     *         )
     *     )
     * )
     */
    public function search(Request $request): JsonResponse
    {
        $query = $request->get('q');
        $perPage = $request->get('per_page', 10);

        if (empty($query)) {
            return ApiResponse::error('Search query is required', null, 400);
        }

        $comments = $this->commentServices->searchComments($query, $perPage);

        return ApiResponse::success(CommentResource::collection($comments), 'Search results retrieved successfully');
    }

    /**
     * @OA\Get(
     *     path="/comments/stats/{postId}",
     *     summary="Get comment statistics",
     *     description="Get statistics for comments on a specific post",
     *     tags={"Comments"},
     *     @OA\Parameter(
     *         name="postId",
     *         in="path",
     *         description="Post ID",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Comment statistics retrieved successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="object"),
     *             @OA\Property(property="message", type="string", example="Comment statistics retrieved successfully")
     *         )
     *     )
     * )
     */
    public function getPostCommentStats(int $postId): JsonResponse
    {
        $stats = $this->commentServices->getCommentStats($postId);

        return ApiResponse::success($stats, 'Comment statistics retrieved successfully');
    }

    /**
     * @OA\Get(
     *     path="/comments/active-commenters",
     *     summary="Get most active commenters",
     *     description="Retrieve the most active commenters",
     *     tags={"Comments"},
     *     @OA\Parameter(
     *         name="limit",
     *         in="query",
     *         description="Number of commenters to return",
     *         required=false,
     *         @OA\Schema(type="integer", default=10)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Most active commenters retrieved successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="object"),
     *             @OA\Property(property="message", type="string", example="Most active commenters retrieved successfully")
     *         )
     *     )
     * )
     */
    public function getMostActiveCommenters(Request $request): JsonResponse
    {
        $limit = $request->get('limit', 10);
        $commenters = $this->commentServices->getMostActiveCommenters($limit);

        return ApiResponse::success($commenters, 'Most active commenters retrieved successfully');
    }
}
