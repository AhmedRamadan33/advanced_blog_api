<?php

namespace App\Services;

use App\Models\Comment;

class CommentService
{
    public function create($user, $post, array $data)
    {
        $data['user_id'] = $user->id;
        $data['post_id'] = $post->id;
        return Comment::create($data);
    }

    public function update($comment, array $data)
    {
        $comment->update($data);
        return $comment->fresh();
    }

    public function delete($comment)
    {
        return $comment->delete();
    }
}
