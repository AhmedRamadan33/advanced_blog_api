<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\LikeService;
use App\Models\Post;

class LikeController extends Controller
{
    protected $service;
    public function __construct(LikeService $service)
    {
        $this->service = $service;
    }

    public function toggle(Post $post, Request $request)
    {
        $user = $request->user();
        $result = $this->service->toggle($user->id, $post->id);
        return response()->json($result);
    }
}
