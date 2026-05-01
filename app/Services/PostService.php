<?php

namespace App\Services;

use App\Repositories\PostRepository;
use Illuminate\Pagination\LengthAwarePaginator;

class PostService
{
    protected $postRepository;
    public function __construct(PostRepository $postRepository)
    {
        $this->postRepository = $postRepository;
    }
    public function createPost(array $data)
    {
        $post = $this->postRepository->create_post($data);
    }
    public function getPostsList(): LengthAwarePaginator
    {
        return $this->postRepository->getAllPaginated(10);
    }
    public function toggleLike(int $postId, int $userId)
    {
        return $this->postRepository->toggleLike($postId, $userId);
    }
    public function addComment(int $postId, int $userId, string $content)
    {
        return $this->postRepository->create_comment([
            'post_id' => $postId,
            'user_id' => $userId,
            'content' => $content
        ]);
    }
    public function getCommentsByPostId(int $postId)
    {
        return $this->postRepository->getCommentsByPostId($postId);
    }
}
