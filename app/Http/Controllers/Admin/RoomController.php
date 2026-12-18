<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RoomController extends Controller
{
    public function index(): View
    {
        return view('pages.admin.features.rooms.index', ['rooms' => Room::orderBy('code')->paginate(30)]);
    }

    public function create(): View { return view('pages.admin.features.rooms.create'); }

    public function store(Request $request): RedirectResponse
    {
        $room = Room::create($this->validated($request));
        return redirect()->route('admin.rooms.show', $room)->with('status', 'room-created');
    }

    public function show(Room $room): View { return view('pages.admin.features.rooms.show', compact('room')); }
    public function edit(Room $room): View { return view('pages.admin.features.rooms.edit', compact('room')); }

    public function update(Request $request, Room $room): RedirectResponse
    {
        $room->update($this->validated($request, $room));
        return redirect()->route('admin.rooms.show', $room)->with('status', 'room-updated');
    }

    public function destroy(Room $room): RedirectResponse
    {
        if ($room->classSections()->exists() || $room->timetableEntries()->exists() || $room->classSessions()->exists()) {
            return back()->withErrors(['room' => 'Rooms in use cannot be deleted. Deactivate this room instead.']);
        }
        $room->delete();
        return redirect()->route('admin.rooms.index')->with('status', 'room-deleted');
    }

    private function validated(Request $request, ?Room $room = null): array
    {
        return $request->validate([
            'code' => ['required', 'string', 'max:50', 'unique:rooms,code'.($room ? ','.$room->id : '')],
            'name' => ['required', 'string', 'max:100'],
            'location' => ['nullable', 'string', 'max:120'],
            'capacity' => ['nullable', 'integer', 'min:1'],
            'description' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ]);
    }
}
