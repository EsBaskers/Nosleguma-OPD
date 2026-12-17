<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\VolleyballPost;
use App\Http\Resources\VolleyballPostResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class VolleyballPostController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $posts = VolleyballPost::published()
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(12);

        return VolleyballPostResource::collection($posts);
    }

    public function show(VolleyballPost $post): VolleyballPostResource
    {
        abort_unless($post->is_published, 404);

        return new VolleyballPostResource($post);
    }
}
