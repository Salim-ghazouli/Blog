<?php

namespace App\Repositories;

use App\Models\Post;
use App\Models\Like;
use App\Models\Comment;
use Illuminate\Pagination\LengthAwarePaginator;

class PostRepository
{
    public function toggleLike(int $postId, int $userId): bool
    {
        $like = Like::where('post_id', $postId)->where('user_id', $userId)->first();

        if ($like) {
            $like->delete();
            return false;
        }

        Like::create([
            'post_id' => $postId,
            'user_id' => $userId
        ]);
        return true;
    }
    public function create_post(array $data)
    {
        return Post::create($data);
    }

    public function getAllPaginated(int $perPage = 10): LengthAwarePaginator
    {
        return Post::with('user')->orderBy('created_at', 'desc')->paginate($perPage);
    }
    public function create_comment(array $data)
    {
        return Comment::create($data);
    }

    public function getCommentsByPost(int $postId)
    {
        return Comment::where('post_id', $postId)
            ->with('user')
            ->latest()
            ->get();
    }
    public function getCommentsByPostId(int $postId)
    {
        return Comment::where('post_id', $postId)
            ->with('user') 
            ->latest()     
            ->get();
    }
}
