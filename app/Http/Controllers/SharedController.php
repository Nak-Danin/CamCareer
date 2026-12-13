<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SharedController extends Controller
{
    public function about()
    {
        return view('careers.admin.about');
    }

    public function contact()
    {
        return view('careers.admin.contact');
    }

    public function submitContact(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'    => ['required', 'string', 'max:100'],
            'email'   => ['required', 'email', 'max:150'],
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:3000'],
        ]);

        // TODO: Mail::to('info@camcareer.com')->send(new ContactMessage($validated));

        return back()->with('status', 'Thanks for your message. We will reply by email soon.');
    }

    public function terms()
    {
        return view('careers.admin.terms');
    }
}
