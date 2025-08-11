<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\PostService;
use App\Http\Resources\PostResource;
use App\Models\Post;
use App\Http\Requests\PostStoreRequest;
use App\Http\Requests\PostUpdateRequest;

class PostController extends Controller
{
    protected $service;
    public function __construct(PostService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $posts = $this->service->list($request->all());
        return PostResource::collection($posts);
    }

    public function store(PostStoreRequest $request)
    {
        $post = $this->service->create($request->user(), $request->validated());
        return new PostResource($post);
    }

    public function show(Post $post)
    {
        return new PostResource($post->load('comments', 'user'));
    }

    public function update(PostUpdateRequest $request, Post $post)
    {
        $this->authorize('update', $post);
        $post = $this->service->update($post, $request->validated());
        return new PostResource($post);
    }

    public function destroy(Post $post)
    {
        $this->authorize('delete', $post);
        $this->service->delete($post);
        return response()->json(['message' => 'Deleted']);
    }

    public function topLiked()
    {
        $posts = $this->service->topLiked();
        return PostResource::collection($posts);
    }
}
