<?php

namespace App\Http\Controllers\Public;

use App\Enums\EnrollmentStatus;
use App\Enums\SessionStatus;
use App\Http\Controllers\Controller;
use App\Models\Achievement;
use App\Models\Activity;
use App\Models\ClassSection;
use App\Models\CmsPage;
use App\Models\ContactMessage;
use App\Models\Course;
use App\Models\Faq;
use App\Models\Post;
use App\Models\Room;
use App\Models\Student;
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

        $featuredCourses = Course::featuredForHomepage()
            ->with([
                'level',
                'offerings' => fn ($query) => $query
                    ->openForEnrollment()
                    ->whereHas('sections', fn ($sectionQuery) => $sectionQuery->where('is_active', true))
                    ->withCount(['sections as active_sections_count' => fn ($sectionQuery) => $sectionQuery->where('is_active', true)]),
            ])
            ->limit(4)
            ->get();

        $featuredTeachers = Teacher::featuredForHomepage()
            ->with('user')
            ->limit(4)
            ->get();

        $activeSections = ClassSection::query()
            ->where('is_active', true)
            ->whereHas('courseOffering', fn ($query) => $query
                ->openForEnrollment()
                ->whereHas('course', fn ($courseQuery) => $courseQuery->where('is_published', true))
            )
            ->with([
                'courseOffering.course',
                'teachers.user',
                'room',
                'timetableEntries',
            ])
            ->withCount([
                'enrollments as confirmed_enrollments_count' => fn ($query) => $query->where('status', EnrollmentStatus::Confirmed),
                'classSessions as total_sessions_count' => fn ($query) => $query->where('status', '!=', SessionStatus::Cancelled),
                'classSessions as completed_sessions_count' => fn ($query) => $query->where('status', SessionStatus::Completed),
            ])
            ->latest()
            ->limit(6)
            ->get();

        $stats = [
            'students' => Student::where('academic_status', 'active')->count(),
            'teachers' => Teacher::publicDirectory()->count(),
            'courses' => Course::where('is_published', true)->count(),
            'rooms' => Room::where('is_active', true)->count(),
        ];

        $view = view()->exists('pages.client.features.public.home')
            ? 'pages.client.features.public.home'
            : 'welcome';

        return view($view, compact('posts', 'activities', 'achievements', 'featuredCourses', 'featuredTeachers', 'activeSections', 'stats'));
    }

    public function courses(Request $request): View
    {
        $courses = $this->applySort(
            Course::where('is_published', true)->with('level'),
            $request,
            'title'
        )->paginate(12)->withQueryString();

        return view('pages.client.features.public.courses', compact('courses'));
    }

    public function teachers(): View
    {
        $teachers = Teacher::publicDirectory()
            ->with('user')
            ->paginate(12);

        return view('pages.client.features.public.teachers', compact('teachers'));
    }

    public function activities(Request $request): View
    {
        $activities = $this->applySort(
            Activity::publishedPublic(),
            $request,
            'title',
            'start_at',
            'desc'
        )->paginate(12)->withQueryString();

        return view('pages.client.features.public.activities', compact('activities'));
    }

    public function about(): View
    {
        $pages = CmsPage::whereIn('slug', ['about-us', 'mission', 'vision', 'history'])
            ->where('is_published', true)
            ->get()
            ->keyBy('slug');

        $aboutPage = $pages->get('about-us');
        $missionPage = $pages->get('mission');
        $visionPage = $pages->get('vision');
        $historyPage = $pages->get('history');

        $achievements = Achievement::publishedPublic()->latest('achieved_on')->get();
        $faqs = Faq::where('is_published', true)
            ->orderBy('category')
            ->orderBy('sort_order')
            ->get()
            ->groupBy('category');

        return view('pages.client.features.public.about', compact(
            'aboutPage',
            'missionPage',
            'visionPage',
            'historyPage',
            'achievements',
            'faqs'
        ));
    }

    public function achievements(): RedirectResponse
    {
        return redirect()->to(route('public.about').'#achievements');
    }

    public function news(Request $request): View
    {
        $posts = $this->applySort(
            Post::publishedPublic(),
            $request,
            'title',
            'publish_at',
            'desc'
        )->paginate(12)->withQueryString();

        return view('pages.client.features.public.news', compact('posts'));
    }

    public function page(string $slug): View|RedirectResponse
    {
        if ($slug === 'about-us') {
            return redirect()->route('public.about');
        }

        if ($slug === 'history') {
            return redirect()->to(route('public.about').'#history');
        }

        $page = CmsPage::where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('pages.client.features.public.page', compact('page'));
    }

    public function faqs(): RedirectResponse
    {
        return redirect()->to(route('public.about').'#faqs');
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
