<?php

namespace App\Http\Controllers\Admin;

use App\Enums\MessageStatus;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ContactMessageController extends Controller
{
    public function index(Request $request): View
    {
        $query = ContactMessage::query();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('subject', 'like', "%{$search}%")
                    ->orWhere('message', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $messages = $query->latest('id')->paginate(15)->withQueryString();

        return view('admin.messages.index', [
            'messages' => $messages,
            'statuses' => MessageStatus::options(),
        ]);
    }

    public function show(ContactMessage $message): View
    {
        if ($message->status === MessageStatus::New) {
            $message->update(['status' => MessageStatus::Read]);
        }

        return view('admin.messages.show', [
            'contactMessage' => $message,
            'statuses' => MessageStatus::options(),
        ]);
    }

    public function update(Request $request, ContactMessage $message): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::enum(MessageStatus::class)],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $message->update($validated);

        ActivityLog::record('message.update', "Updated contact message #{$message->id}", $message);

        return redirect()->route('admin.messages.show', $message)->with('success', 'Message updated successfully.');
    }

    public function destroy(ContactMessage $message): RedirectResponse
    {
        $id = $message->id;
        $message->delete();

        ActivityLog::record('message.delete', "Deleted contact message #{$id}");

        return redirect()->route('admin.messages.index')->with('success', 'Message deleted successfully.');
    }
}
