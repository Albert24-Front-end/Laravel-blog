<?php

namespace App\Services;

use App\Data\PostData;
use App\Models\Post;
use App\Models\User;

class PostService
{
    public function createPost(User $user, PostData $data): Post
    {
        $post = $user->posts()->create([
            'message' => $data->message,
        ]);
        return $post;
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
