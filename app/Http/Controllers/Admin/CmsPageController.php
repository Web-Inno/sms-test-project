<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CmsPage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CmsPageController extends Controller
{
    public function index(): View
    {
        $pages = CmsPage::latest()->paginate(20);

        return view('pages.admin.features.cms_pages.index', compact('pages'));
    }

    public function create(): View
    {
        return view('pages.admin.features.cms_pages.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'slug' => ['required', 'string', 'max:255', 'unique:cms_pages,slug'],
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'meta_description' => ['nullable', 'string', 'max:255'],
            'is_published' => ['boolean'],
        ]);

        $validated['updated_by'] = $request->user()->id;
        $page = CmsPage::create($validated);

        return redirect()->route('admin.cms-pages.show', $page)->with('status', 'cms-page-created');
    }

    public function show(CmsPage $cmsPage): View
    {
        return view('pages.admin.features.cms_pages.show', compact('cmsPage'));
    }

    public function edit(CmsPage $cmsPage): View
    {
        return view('pages.admin.features.cms_pages.edit', compact('cmsPage'));
    }

    public function update(Request $request, CmsPage $cmsPage): RedirectResponse
    {
        $validated = $request->validate([
            'slug' => ['required', 'string', 'max:255', 'unique:cms_pages,slug,'.$cmsPage->id],
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'meta_description' => ['nullable', 'string', 'max:255'],
            'is_published' => ['boolean'],
        ]);

        $validated['updated_by'] = $request->user()->id;
        $cmsPage->update($validated);

        return redirect()->route('admin.cms-pages.show', $cmsPage)->with('status', 'cms-page-updated');
    }

    public function destroy(CmsPage $cmsPage): RedirectResponse
    {
        $cmsPage->delete();

        return redirect()->route('admin.cms-pages.index')->with('status', 'cms-page-deleted');
    }
}
