<?php

namespace App\Repositories;

use App\Models\Post;

class PostRepository
{
    public function filterAndPaginate(array $filters = [], $perPage = 15)
    {
        $query = Post::query()->with('user')->latest();

        if (!empty($filters['author_id'])) {
            $query->where('user_id', $filters['author_id']);
        }
        if (!empty($filters['from']) || !empty($filters['to'])) {
            if (!empty($filters['from'])) $query->whereDate('published_at', '>=', $filters['from']);
            if (!empty($filters['to'])) $query->whereDate('published_at', '<=', $filters['to']);
        }
        if (!empty($filters['keyword'])) {
            $query->where('title', 'like', '%' . $filters['keyword'] . '%');
        }

        return $query->paginate($perPage);
    }

    public function create(array $data)
    {
        return Post::create($data);
    }

    public function update($post, array $data)
    {
        $post->update($data);
        return $post->fresh();
    }

    public function delete($post)
    {
        return $post->delete();
    }

    public function existsBySlug($slug, $excludeId = null)
    {
        $q = Post::where('slug', $slug);
        if ($excludeId) $q->where('id', '!=', $excludeId);
        return $q->exists();
    }

    public function topLiked($limit = 10)
    {
        return Post::orderByDesc('likes_count')->limit($limit)->get();
    }
}
