<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClassSection;
use App\Models\CourseOffering;
use App\Models\Room;
use App\Services\RoomAssignmentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ClassSectionController extends Controller
{
    public function __construct(private readonly RoomAssignmentService $rooms) {}

    public function index(): View
    {
        $sections = ClassSection::with(['courseOffering.course', 'teachers.user', 'room'])->latest()->paginate(20);

        return view('pages.admin.features.sections.index', compact('sections'));
    }

    public function create(): View
    {
        $offerings = CourseOffering::with(['course', 'batch'])->latest()->get();
        $rooms = Room::where('is_active', true)->orderBy('code')->get();

        return view('pages.admin.features.sections.create', compact('offerings', 'rooms'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'course_offering_id' => ['required', 'exists:course_offerings,id'],
            'name' => [
                'required',
                'string',
                'max:50',
                Rule::unique('class_sections', 'name')->where('course_offering_id', $request->input('course_offering_id')),
            ],
            'delivery_mode' => ['required', 'in:in_campus,online,video'],
            'capacity' => ['required', 'integer', 'between:1,10000'],
            'room_id' => ['nullable', 'exists:rooms,id'],
            'meeting_url' => ['nullable', 'url'],
            'is_active' => ['boolean'],
        ]);

        $section = new ClassSection($validated);
        $this->rooms->assertSectionRoom($section, $validated['room_id'] ?? null);

        $section->save();

        return redirect()->route('admin.sections.show', $section)->with('status', 'section-created');
    }

    public function show(ClassSection $section): View
    {
        $section->load(['courseOffering.course', 'teachers.user', 'enrollments.student.user', 'room']);

        return view('pages.admin.features.sections.show', compact('section'));
    }

    public function edit(ClassSection $section): View
    {
        $rooms = Room::query()
            ->where('is_active', true)
            ->when($section->room_id, fn ($query, $roomId) => $query->orWhere('id', $roomId))
            ->orderBy('code')
            ->get();

        return view('pages.admin.features.sections.edit', compact('section', 'rooms'));
    }

    public function update(Request $request, ClassSection $section): RedirectResponse
    {
        $currentRoomId = $section->room_id;

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:50',
                Rule::unique('class_sections', 'name')->where('course_offering_id', $section->course_offering_id)->ignore($section->id),
            ],
            'delivery_mode' => ['required', 'in:in_campus,online,video'],
            'capacity' => ['required', 'integer', 'between:1,10000'],
            'room_id' => ['nullable', 'exists:rooms,id'],
            'meeting_url' => ['nullable', 'url'],
            'is_active' => ['boolean'],
        ]);

        $candidate = $section->replicate()->fill($validated);
        $this->rooms->assertSectionRoom($candidate, $validated['room_id'] ?? null, $currentRoomId);

        $section->update($validated);

        return redirect()->route('admin.sections.show', $section)->with('status', 'section-updated');
    }

    public function destroy(ClassSection $section): RedirectResponse
    {
        $section->delete();

        return redirect()->route('admin.sections.index')->with('status', 'section-deleted');
    }
}
