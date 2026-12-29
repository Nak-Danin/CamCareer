<?php

namespace App\Http\Controllers\Shared;

use App\Http\Controllers\Controller;
use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

class SharedController extends Controller
{
    public function about()
    {
        return view('shared.about');
    }

    public function contact()
    {
        return view('shared.contact');
    }

    public function submitMessage(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => [Rule::requiredIf(! $user), 'nullable', 'email', 'max:150'],
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:3000'],
        ]);

        // Logged-in users always use their account email
        if ($user) {
            $validated['email'] = $user->email;
        }

        $sender = match ($user?->role) {
            'seeker' => $user->seeker,
            'employer' => $user->company,
            default => null, // guest, admin, or missing profile
        };

        $contact = $sender
            ? $sender->contactMessages()->create($validated)
            : ContactMessage::create($validated);

        try {
            Mail::to(config('mail.contact_to'))->send(new ContactMessageReceived($contact));
        } catch (\Throwable $e) {
            report($e); // saved in DB already, so the user still sees success
        }

        return back()->with('success', 'Thanks for your message. We will reply by email soon.');
    }

    public function terms()
    {
        return view('shared.terms');
    }
}
