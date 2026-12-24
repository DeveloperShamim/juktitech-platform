<?php

namespace App\Http\Controllers\Site;

use App\Enums\MessageStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\ContactRequest;
use App\Jobs\SendAdminAlert;
use App\Jobs\SendServerLeadEvent;
use App\Models\ActivityLog;
use App\Models\ContactMessage;
use App\Models\Setting;
use App\Services\ServerTracking;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function show(): View
    {
        return view('site.contact', [
            'phone' => Setting::get('contact.phone') ?: config('site.contact.phone'),
            'whatsapp' => Setting::get('contact.whatsapp') ?: config('site.contact.whatsapp'),
            'email' => Setting::get('contact.email') ?: config('site.contact.email'),
            'address' => Setting::get('contact.address') ?: config('site.contact.address'),
            'social' => [
                'facebook' => Setting::get('social.facebook') ?: config('site.social.facebook'),
                'linkedin' => Setting::get('social.linkedin') ?: config('site.social.linkedin'),
                'youtube' => Setting::get('social.youtube') ?: config('site.social.youtube'),
            ],
        ]);
    }

    public function store(ContactRequest $request): RedirectResponse
    {
        $back = redirect()->to(lroute('contact').'#contact-form');

        // Honeypot check
        if ($request->filled('company_url')) {
            return $back->with('success', __('Your message has been sent successfully. We will get back to you soon.'));
        }

        $message = ContactMessage::create([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'phone' => $request->input('phone'),
            'subject' => $request->input('subject') ?: __('General Inquiry'),
            'message' => $request->input('message'),
            'locale' => app()->getLocale(),
            'status' => MessageStatus::New,
            'ip_address' => $request->ip(),
        ]);

        ActivityLog::record('contact.message', "New contact message from {$message->name} ({$message->email})", $message);

        $eventId = 'lead-contact-'.$message->id;
        SendServerLeadEvent::dispatchAfterResponse(
            $eventId,
            [
                'name' => $message->name,
                'email' => $message->email,
                'phone' => $message->phone,
                'source' => 'Contact Form: '.$message->subject,
                'category' => 'contact',
                'external_id' => 'contact-'.$message->id,
            ],
            ServerTracking::context($request),
        );

        SendAdminAlert::dispatchAfterResponse(
            'New contact message from '.$message->name,
            array_filter([
                'Subject: '.$message->subject,
                'Email: '.$message->email,
                $message->phone ? 'Phone: '.$message->phone : null,
                '',
                (string) $message->message,
            ], fn ($l) => $l !== null),
            route('admin.messages.show', $message),
        );

        return $back
            ->with('success', __('Your message has been sent successfully. We will get back to you soon.'))
            ->with('tracking_lead_event', [
                'event_id' => $eventId,
                'content_name' => 'Contact Form',
                'content_category' => 'contact',
            ]);
    }
}
