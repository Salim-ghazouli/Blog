<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Traits\ApiResponseTrait;
use App\Http\Requests\post\CreatePostRequest;
use App\Services\PostService;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\post\AddCommentRequest;


class PostController extends Controller
{
    use ApiResponseTrait;

    protected $postService;

    public function __construct(PostService $postService)
    {
        $this->postService = $postService;
    }
    public function create_post(CreatePostRequest $request)
    {
        try {

            $result = $this->postService->createPost($request->validated());
            if (!$result) {
                return $this->apiResponse(null, 'Failed to create', 401);
            }

            return $this->apiResponse(null, 'Post created successful', 200);
        } catch (\Exception $e) {
            return $this->apiResponse(null, $e, 500);
        }
    }
    public function view_post()
    {
        try {
            $posts = $this->postService->getPostsList();
            if (!$posts) {
                return $this->apiResponse(null, 'Failed', 401);
            }
            return $this->apiResponse($posts, 'Posts retrieved successfully');
        } catch (\Exception $e) {
            return $this->apiResponse(null, $e, 500);
        }
    }
    public function toggleLike($postId)
    {
        try {
            $userId = Auth::id();
            $status = $this->postService->toggleLike($postId, $userId);

            return back()->with('status', $status ? 'Liked!' : 'Unliked!');
        } catch (\Exception $e) {
            return $this->apiResponse(null, $e->getMessage(), 500);
        }
    }
    public function addCommment(AddCommentRequest $request, $postId)
    {
        try {
            $this->postService->addComment(
                $postId,
                Auth::id(),
                $request->content
            );

            return $this->apiResponse(null, 'Comment added successfully', 200);
        } catch (\Exception $e) {
            return $this->apiResponse(null, $e->getMessage(), 500);
        }
    }
    public function getComments($postId)
    {
        try {
            $comments = $this->postService->getCommentsByPostId($postId);
            return $this->apiResponse($comments, 'Comments retrieved successfully', 200);
        } catch (\Exception $e) {
            return $this->apiResponse(null, $e->getMessage(), 500);
        }
     }
}
