<?php

namespace App\Services;

use App\Models\Post;
use App\Models\User;

class PostService
{
    public function createPost(null $user, string $message): Post
    {
        return Post::create([
            'user_id' => null,
            'message' => $message,
        ]);
    }

    public function updatePost(Post $post, string $message): void
    {
        $post->update([
            'message' => $message,
        ]);
    }

    public function deletePost(Post $post): void
    {
        $post->delete();
    }
}
