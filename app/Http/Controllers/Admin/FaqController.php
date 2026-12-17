<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FaqController extends Controller
{
    public function index(): View
    {
        $faqs = Faq::orderBy('category')->orderBy('sort_order')->paginate(20);

        return view('pages.admin.features.faqs.index', compact('faqs'));
    }

    public function create(): View
    {
        return view('pages.admin.features.faqs.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category' => ['required', 'string', 'max:80'],
            'question' => ['required', 'string', 'max:255'],
            'answer' => ['required', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_published' => ['boolean'],
        ]);

        $faq = Faq::create($validated);

        return redirect()->route('admin.faqs.show', $faq)->with('status', 'faq-created');
    }

    public function show(Faq $faq): View
    {
        return view('pages.admin.features.faqs.show', compact('faq'));
    }

    public function edit(Faq $faq): View
    {
        return view('pages.admin.features.faqs.edit', compact('faq'));
    }

    public function update(Request $request, Faq $faq): RedirectResponse
    {
        $validated = $request->validate([
            'category' => ['required', 'string', 'max:80'],
            'question' => ['required', 'string', 'max:255'],
            'answer' => ['required', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_published' => ['boolean'],
        ]);

        $faq->update($validated);

        return redirect()->route('admin.faqs.show', $faq)->with('status', 'faq-updated');
    }

    public function destroy(Faq $faq): RedirectResponse
    {
        $faq->delete();

        return redirect()->route('admin.faqs.index')->with('status', 'faq-deleted');
    }
}
