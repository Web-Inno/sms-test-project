<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $posts = $this->applySort(Post::with('author'), $request, 'title')
            ->paginate(20)
            ->withQueryString();

        return view('pages.admin.features.posts.index', compact('posts'));
    }

    public function create(): View
    {
        return view('pages.admin.features.posts.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules($request));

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
        $validated = $request->validate($this->rules($request, isUpdate: true));

        $post->update($validated);

        return redirect()->route('admin.posts.show', $post)->with('status', 'post-updated');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $post->delete();

        return redirect()->route('admin.posts.index')->with('status', 'post-deleted');
    }

    /**
     * @return array<string, mixed>
     */
    private function rules(Request $request, bool $isUpdate = false): array
    {
        $audienceType = $request->input('audience_type');

        return [
            'type' => ['required', 'in:announcement,news'],
            'title' => ['required', 'string', 'max:255'],
            'summary' => ['nullable', 'string'],
            'body' => ['required', 'string'],
            'visibility' => ['required', 'in:public,private'],
            'audience_type' => ['required', 'in:all,students,teachers,batch,course_offering,class_section'],
            'audience_id' => [
                Rule::requiredIf(fn () => in_array($audienceType, ['batch', 'course_offering', 'class_section'], true)),
                'nullable',
                'integer',
                Rule::when($audienceType === 'batch', ['exists:batches,id']),
                Rule::when($audienceType === 'course_offering', ['exists:course_offerings,id']),
                Rule::when($audienceType === 'class_section', ['exists:class_sections,id']),
            ],
            'priority' => ['required', 'in:normal,high,urgent'],
            'is_pinned' => ['boolean'],
            'is_published' => ['boolean'],
            'publish_at' => $isUpdate
                ? ['nullable', 'date']
                : ['nullable', 'date', 'after_or_equal:today'],
            'expires_at' => ['nullable', 'date', 'after_or_equal:publish_at'],
        ];
    }
}
