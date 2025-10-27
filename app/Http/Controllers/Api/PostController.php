<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorepostRequest;
use App\Http\Requests\UpdatepostRequest;
use App\Http\Resources\PostResource;
use App\Models\post;
use App\Services\PostsServices;
use App\Helper\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use OpenApi\Annotations as OA;

/**
 * @OA\Info(
 *     title="Blog API",
 *     version="1.0.0",
 *     description="API documentation for Blog application"
 * )
 * @OA\Server(
 *     url="http://localhost:8000/api",
 *     description="Development server"
 * )
 * @OA\SecurityScheme(
 *     securityScheme="bearerAuth",
 *     type="http",
 *     scheme="bearer",
 *     bearerFormat="JWT"
 * )
 */
class PostController extends Controller
{
    protected $postsServices;

    public function __construct(PostsServices $postsServices)
    {
        $this->postsServices = $postsServices;
    }

    /**
     * @OA\Get(
     *     path="/posts",
     *     summary="Get all posts",
     *     description="Retrieve a paginated list of all posts",
     *     tags={"Posts"},
     *     @OA\Parameter(
     *         name="per_page",
     *         in="query",
     *         description="Number of posts per page",
     *         required=false,
     *         @OA\Schema(type="integer", default=10)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="object"),
     *             @OA\Property(property="message", type="string", example="Posts retrieved successfully")
     *         )
     *     )
     * )
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = $request->get('per_page', 10);
        $posts = $this->postsServices->getAllPosts($perPage);

        return ApiResponse::success(PostResource::collection($posts), 'Posts retrieved successfully');
    }

    /**
     * @OA\Post(
     *     path="/posts",
     *     summary="Create a new post",
     *     description="Create a new blog post",
     *     tags={"Posts"},
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(
     *                 @OA\Property(property="title", type="string", example="عنوان المنشور"),
     *                 @OA\Property(property="content", type="string", example="محتوى المنشور"),
     *                 @OA\Property(property="image", type="string", format="binary", description="Post image")
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Post created successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="object"),
     *             @OA\Property(property="message", type="string", example="Post created successfully")
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Validation failed"),
     *             @OA\Property(property="error", type="object")
     *         )
     *     )
     * )
     */
    public function store(StorepostRequest $request): JsonResponse
    {
        try {
            $data = $request->validated();
            $post = $this->postsServices->createPost($data, $request);

            return ApiResponse::success(new PostResource($post), 'Post created successfully', 201);
        } catch (\Exception $e) {
            return ApiResponse::error('Error creating post: ' . $e->getMessage(), $e->getMessage(), 500);
        }
    }

    /**
     * @OA\Get(
     *     path="/posts/{id}",
     *     summary="Get a specific post",
     *     description="Retrieve a specific post with its comments",
     *     tags={"Posts"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Post ID",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="object"),
     *             @OA\Property(property="message", type="string", example="Post retrieved successfully")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Post not found",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Post not found")
     *         )
     *     )
     * )
     */
    public function show(post $post): JsonResponse
    {
        $post = $this->postsServices->getPostWithComments($post);

        return ApiResponse::success(new PostResource($post), 'Post retrieved successfully');
    }

    /**
     * @OA\Put(
     *     path="/posts/{id}",
     *     summary="Update a post",
     *     description="Update an existing blog post",
     *     tags={"Posts"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Post ID",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(
     *                 @OA\Property(property="title", type="string", example="عنوان محدث"),
     *                 @OA\Property(property="content", type="string", example="محتوى محدث"),
     *                 @OA\Property(property="image", type="string", format="binary", description="Post image")
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Post updated successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="object"),
     *             @OA\Property(property="message", type="string", example="Post updated successfully")
     *         )
     *     )
     * )
     */
    public function update(UpdatepostRequest $request, post $post): JsonResponse
    {
        try {
            $data = $request->validated();
            $post = $this->postsServices->updatePost($post, $data, $request);

            return ApiResponse::success(new PostResource($post), 'Post updated successfully');
        } catch (\Exception $e) {
            return ApiResponse::error('Error updating post: ' . $e->getMessage(), $e->getMessage(), 500);
        }
    }

    /**
     * @OA\Delete(
     *     path="/posts/{id}",
     *     summary="Delete a post",
     *     description="Delete a blog post",
     *     tags={"Posts"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Post ID",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Post deleted successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Post deleted successfully")
     *         )
     *     )
     * )
     */
    public function destroy(post $post): JsonResponse
    {
        try {
            $this->postsServices->deletePost($post);

            return ApiResponse::success(null, 'Post deleted successfully');
        } catch (\Exception $e) {
            return ApiResponse::error('Error deleting post: ' . $e->getMessage(), $e->getMessage(), 500);
        }
    }

    /**
     * @OA\Get(
     *     path="/posts/search",
     *     summary="Search posts",
     *     description="Search posts by title or content",
     *     tags={"Posts"},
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

        $posts = $this->postsServices->searchPosts($query, $perPage);

        return ApiResponse::success(PostResource::collection($posts), 'Search results retrieved successfully');
    }

    /**
     * @OA\Get(
     *     path="/posts/user/{userId}",
     *     summary="Get posts by user",
     *     description="Retrieve posts created by a specific user",
     *     tags={"Posts"},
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
     *         description="Number of posts per page",
     *         required=false,
     *         @OA\Schema(type="integer", default=10)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="User posts retrieved successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="object"),
     *             @OA\Property(property="message", type="string", example="User posts retrieved successfully")
     *         )
     *     )
     * )
     */
    public function getUserPosts(Request $request, int $userId): JsonResponse
    {
        $perPage = $request->get('per_page', 10);
        $posts = $this->postsServices->getPostsByUser($userId, $perPage);

        return ApiResponse::success(PostResource::collection($posts), 'User posts retrieved successfully');
    }

    /**
     * @OA\Get(
     *     path="/posts/stats/{userId}",
     *     summary="Get post statistics",
     *     description="Get statistics for a user's posts",
     *     tags={"Posts"},
     *     @OA\Parameter(
     *         name="userId",
     *         in="path",
     *         description="User ID",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Post statistics retrieved successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="object"),
     *             @OA\Property(property="message", type="string", example="Post statistics retrieved successfully")
     *         )
     *     )
     * )
     */
    public function getStats(int $userId): JsonResponse
    {
        $stats = $this->postsServices->getPostStats($userId);

        return ApiResponse::success($stats, 'Post statistics retrieved successfully');
    }
}
