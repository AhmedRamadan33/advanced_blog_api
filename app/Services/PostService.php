<?php

namespace App\Services;

use App\Repositories\PostRepository;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;

class PostService
{
    protected $repo;
    public function __construct(PostRepository $repo)
    {
        $this->repo = $repo;
    }

    public function list(array $filters = [])
    {
        return $this->repo->filterAndPaginate($filters);
    }

    public function create($user, array $data)
    {
        $data['user_id'] = $user->id;
        $data['slug'] = $this->uniqueSlug($data['title'] ?? 'post');
        return $this->repo->create($data);
    }

    public function update($post, array $data)
    {
        if (isset($data['title'])) {
            $data['slug'] = $this->uniqueSlug($data['title'], $post->id);
        }
        return $this->repo->update($post, $data);
    }

    public function delete($post)
    {
        return $this->repo->delete($post);
    }

    protected function uniqueSlug($title, $excludeId = null)
    {
        $base = Str::slug($title);
        $slug = $base;
        $i = 1;
        while ($this->repo->existsBySlug($slug, $excludeId)) {
            $slug = $base . '-' . $i++;
        }
        return $slug;
    }

    public function topLiked($limit = 10)
    {
        return Cache::remember('top_liked_posts', 600, function () use ($limit) {
            return $this->repo->topLiked($limit);
        });
    }
}
