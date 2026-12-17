<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactMessageController extends Controller
{
    public function index(): View
    {
        $messages = ContactMessage::with('replier')->latest()->paginate(20);

        return view('pages.admin.features.contact_messages.index', compact('messages'));
    }

    public function show(ContactMessage $contactMessage): View
    {
        $contactMessage->load('replier');

        return view('pages.admin.features.contact_messages.show', compact('contactMessage'));
    }

    public function update(Request $request, ContactMessage $contactMessage): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:new,in_progress,resolved,spam'],
            'admin_notes' => ['nullable', 'string'],
        ]);

        $old = ['status' => $contactMessage->status];

        $contactMessage->update([
            'status' => $validated['status'],
            'admin_notes' => $validated['admin_notes'] ?? $contactMessage->admin_notes,
            'replied_by' => $request->user()->id,
            'replied_at' => $validated['status'] === 'resolved' ? now() : $contactMessage->replied_at,
        ]);

        AuditLogger::log('contact_message_updated', $contactMessage, $old, ['status' => $validated['status']]);

        return redirect()->route('admin.contact-messages.show', $contactMessage)->with('status', 'contact-message-updated');
    }

    public function destroy(ContactMessage $contactMessage): RedirectResponse
    {
        $contactMessage->delete();

        return redirect()->route('admin.contact-messages.index')->with('status', 'contact-message-deleted');
    }
}
