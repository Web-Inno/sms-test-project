<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use App\Models\Activity;
use App\Models\CmsPage;
use App\Models\ContactMessage;
use App\Models\Course;
use App\Models\Faq;
use App\Models\Post;
use App\Models\Teacher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WebsiteController extends Controller
{
    public function index(): View
    {
        $posts = Post::publishedPublic()->latest('publish_at')->limit(6)->get();
        $activities = Activity::publishedPublic()->latest('start_at')->limit(4)->get();
        $achievements = Achievement::publishedPublic()->latest('achieved_on')->limit(4)->get();

        $view = view()->exists('pages.client.features.public.home')
            ? 'pages.client.features.public.home'
            : 'welcome';

        return view($view, compact('posts', 'activities', 'achievements'));
    }

    public function courses(): View
    {
        $courses = Course::where('is_published', true)->with('level')->paginate(12);

        return view('pages.client.features.public.courses', compact('courses'));
    }

    public function teachers(): View
    {
        $teachers = Teacher::where('is_public', true)
            ->where('employment_status', 'active')
            ->with('user')
            ->paginate(12);

        return view('pages.client.features.public.teachers', compact('teachers'));
    }

    public function activities(): View
    {
        $activities = Activity::publishedPublic()->latest('start_at')->paginate(12);

        return view('pages.client.features.public.activities', compact('activities'));
    }

    public function achievements(): View
    {
        $achievements = Achievement::publishedPublic()->latest('achieved_on')->paginate(12);

        return view('pages.client.features.public.achievements', compact('achievements'));
    }

    public function news(): View
    {
        $posts = Post::publishedPublic()->latest('publish_at')->paginate(12);

        return view('pages.client.features.public.news', compact('posts'));
    }

    public function page(string $slug): View
    {
        $page = CmsPage::where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('pages.client.features.public.page', compact('page'));
    }

    public function faqs(): View
    {
        $faqs = Faq::where('is_published', true)
            ->orderBy('category')
            ->orderBy('sort_order')
            ->get()
            ->groupBy('category');

        return view('pages.client.features.public.faqs', compact('faqs'));
    }

    public function contact(): View
    {
        $page = CmsPage::where('slug', 'contact')->where('is_published', true)->first();
        $faqs = Faq::where('is_published', true)->orderBy('sort_order')->limit(6)->get();

        return view('pages.client.features.public.contact', compact('page', 'faqs'));
    }

    public function submitContact(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::create([
            ...$validated,
            'status' => 'new',
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('public.contact')->with('status', 'contact-sent');
    }
}
