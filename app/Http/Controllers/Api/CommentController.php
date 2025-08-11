<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\CommentService;
use App\Models\Post;
use App\Models\Comment;
use App\Http\Resources\CommentResource;
use App\Http\Requests\CommentStoreRequest;
use App\Http\Requests\CommentUpdateRequest;

class CommentController extends Controller
{
    protected $service;
    public function __construct(CommentService $service)
    {
        $this->service = $service;
    }

    public function index(Post $post)
    {
        return CommentResource::collection($post->comments()->with('user')->paginate(15));
    }

    public function store(CommentStoreRequest $request, Post $post)
    {
        $comment = $this->service->create($request->user(), $post, $request->validated());
        return new CommentResource($comment);
    }

    public function show(Post $post, Comment $comment)
    {
        return new CommentResource($comment->load('user'));
    }

    public function update(CommentUpdateRequest $request, Post $post, Comment $comment)
    {
        $this->authorize('update', $comment);
        $comment = $this->service->update($comment, $request->validated());
        return new CommentResource($comment);
    }

    public function destroy(Post $post, Comment $comment)
    {
        $this->authorize('delete', $comment);
        $this->service->delete($comment);
        return response()->json(['message' => 'Deleted']);
    }
}
