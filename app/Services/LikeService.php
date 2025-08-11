<?php

namespace App\Services;

use App\Models\Like;
use App\Models\Post;
use Illuminate\Support\Facades\DB;

class LikeService
{
    public function toggle($userId, $postId)
    {
        return DB::transaction(function () use ($userId, $postId) {
            $exists = Like::where('user_id', $userId)->where('post_id', $postId)->first();
            $post = Post::findOrFail($postId);
            if ($exists) {
                $exists->delete();
                $post->decrement('likes_count');
                return ['liked' => false, 'likes_count' => $post->likes_count];
            } else {
                Like::create(['user_id' => $userId, 'post_id' => $postId]);
                $post->increment('likes_count');
                return ['liked' => true, 'likes_count' => $post->likes_count];
            }
        });
    }
}
