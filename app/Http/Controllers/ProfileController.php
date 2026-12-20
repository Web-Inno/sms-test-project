<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Http\Requests\ProfileUpdateRequest;
use App\Services\StudentOffboardingService;
use App\Services\TeacherOffboardingService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;

class ProfileController extends Controller
{
    public function __construct(
        private readonly StudentOffboardingService $studentOffboarding,
        private readonly TeacherOffboardingService $teacherOffboarding,
    ) {}

    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->safe()->except(['avatar', 'remove_avatar']);
        $oldAvatarPath = $user->avatar_path;

        $user->fill($validated);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        if ($request->hasFile('avatar')) {
            $newAvatarPath = $request->file('avatar')->store('avatars', 'public');
            if ($newAvatarPath === false) {
                throw new RuntimeException('The profile photo could not be stored.');
            }
            $user->avatar_path = $newAvatarPath;
        } elseif ($request->boolean('remove_avatar')) {
            $user->avatar_path = null;
        }

        $user->save();

        if ($oldAvatarPath && $oldAvatarPath !== $user->avatar_path) {
            $storage = Storage::disk('public');
            if ($storage->exists($oldAvatarPath)) {
                $storage->delete($oldAvatarPath);
            }
        }

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Deactivate academic accounts safely instead of destructively deleting
     * profiles that own enrollments, results, and attendance history.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        if ($user->student) {
            $this->studentOffboarding->deactivate($user->student, $user, 'withdrawn', 'Self-service account deactivation');
        } elseif ($user->teacher) {
            try {
                $this->teacherOffboarding->deactivate($user->teacher, $user, 'resigned', 'Self-service account deactivation');
            } catch (DomainException $e) {
                return Redirect::route('profile.edit')
                    ->withErrors(['account' => $e->getMessage()], 'userDeletion');
            }
        } else {
            Auth::logout();
            $user->delete();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return Redirect::to('/');
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/')->with('status', 'account-deactivated');
    }
}
