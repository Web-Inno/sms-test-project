<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(): View
    {
        $posts = Post::with('author')->latest()->paginate(20);

        return view('pages.admin.features.posts.index', compact('posts'));
    }

    public function create(): View
    {
        return view('pages.admin.features.posts.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'in:announcement,news'],
            'title' => ['required', 'string', 'max:255'],
            'summary' => ['nullable', 'string'],
            'body' => ['required', 'string'],
            'visibility' => ['required', 'in:public,private'],
            'audience_type' => ['required', 'in:all,students,teachers,batch,course_offering,class_section'],
            'audience_id' => ['nullable', 'integer'],
            'priority' => ['required', 'in:normal,high,urgent'],
            'is_pinned' => ['boolean'],
            'is_published' => ['boolean'],
            'publish_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date', 'after_or_equal:publish_at'],
        ]);

        $validated['slug'] = Str::slug($validated['title']).'-'.Str::lower(Str::random(6));
        $validated['created_by'] = $request->user()->id;

        $post = Post::create($validated);

        return redirect()->route('admin.posts.show', $post)->with('status', 'post-created');
    }

    public function show(Post $post): View
    {
        return view('pages.admin.features.posts.show', compact('post'));
    }

    public function edit(Post $post): View
    {
        return view('pages.admin.features.posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post): RedirectResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'in:announcement,news'],
            'title' => ['required', 'string', 'max:255'],
            'summary' => ['nullable', 'string'],
            'body' => ['required', 'string'],
            'visibility' => ['required', 'in:public,private'],
            'audience_type' => ['required', 'in:all,students,teachers,batch,course_offering,class_section'],
            'audience_id' => ['nullable', 'integer'],
            'priority' => ['required', 'in:normal,high,urgent'],
            'is_pinned' => ['boolean'],
            'is_published' => ['boolean'],
            'publish_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date'],
        ]);

        $post->update($validated);

        return redirect()->route('admin.posts.show', $post)->with('status', 'post-updated');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $post->delete();

        return redirect()->route('admin.posts.index')->with('status', 'post-deleted');
    }
}
