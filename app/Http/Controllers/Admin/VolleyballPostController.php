<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VolleyballPost;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class VolleyballPostController extends Controller
{
    public function index(): View
    {
        return view('admin.posts.index', [
            'posts' => VolleyballPost::query()
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->paginate(10),
            'publishedCount' => VolleyballPost::published()->count(),
        ]);
    }

    public function create(): View
    {
        return view('admin.posts.create', [
            'categories' => VolleyballPost::CATEGORIES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        VolleyballPost::create($this->validatedPostData($request));

        return redirect()
            ->route('admin.posts.index')
            ->with('status', 'Ieraksts veiksmīgi pievienots.');
    }

    public function edit(VolleyballPost $post): View
    {
        return view('admin.posts.edit', [
            'post' => $post,
            'categories' => VolleyballPost::CATEGORIES,
        ]);
    }

    public function update(Request $request, VolleyballPost $post): RedirectResponse
    {
        $post->update($this->validatedPostData($request));

        return redirect()
            ->route('admin.posts.index')
            ->with('status', 'Ieraksts veiksmīgi atjaunināts.');
    }

    public function destroy(VolleyballPost $post): RedirectResponse
    {
        $post->delete();

        return redirect()
            ->route('admin.posts.index')
            ->with('status', 'Ieraksts izdzēsts.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedPostData(Request $request): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'category' => ['required', Rule::in(VolleyballPost::CATEGORIES)],
            'content' => ['required', 'string', 'max:5000'],
            'media_url' => [
                'nullable',
                'required_with:media_type',
                Rule::url()->protocols(['http', 'https']),
                'max:2048',
            ],
            'media_type' => [
                'nullable',
                'required_with:media_url',
                Rule::in(['image', 'video']),
            ],
            'is_published' => ['sometimes', 'boolean'],
        ]);

        $validated['is_published'] = $request->boolean('is_published');

        return $validated;
    }
}
