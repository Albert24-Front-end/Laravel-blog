<?php

namespace App\Http\Controllers;

use App\Http\Requests\PostRequest;
use App\Models\Post;
use App\Services\PostService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class PostController extends Controller
{
    use AuthorizesRequests;
    public function index(): Response
    {
        $posts = Post::with('user:id,name,email')->latest()->take(50)->get();

        return Inertia::render('Home', ['posts' => $posts]);
    }

    public function store(PostRequest $request, PostService $postService): RedirectResponse
    {
        $postService->createPost(auth()->user(), $request->toDTO());

        return redirect()->route('home')->with('success', 'Post created successfully!');
    }

    public function edit(Post $post): Response
    {
        // активируем применение политики PostPolicy
        $this->authorize('update', $post);

        return Inertia::render('EditPost', ['post' => $post]);
    }

    public function update(PostRequest $request, Post $post, PostService $postService): RedirectResponse
    {
        $this->authorize('update', $post);
        $postService->updatePost($post, $request->message);

        return redirect()->route('home')->with('success', 'Post updated successfully!');
    }

    public function destroy(Post $post, PostService $postService): RedirectResponse
    {
        $this->authorize('delete', $post);
        $postService->deletePost($post);

        return redirect()->route('home')->with('success', 'Post deleted successfully!');
    }
}
