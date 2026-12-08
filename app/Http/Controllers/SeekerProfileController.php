<?php

namespace App\Http\Controllers;

use App\Models\Career;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class SeekerProfileController extends Controller
{
    public function index()
    {
        $seeker = Auth::user()->seeker;
        $matchedJobs = Career::availableCareers()->whereLike('title', "%{$seeker->title}%")->get();
        $applications = $seeker->applications()->with('career.company')->latest()->get();
        return view('careers.seeker.seeker_profile', compact('seeker', 'matchedJobs', 'applications'));
    }
    public function edit()
    {
        return view('careers.seeker.seeker_profile_edit');
    }



    public function update(Request $request)
    {
        $user = Auth::user();
        $seeker = $user->seeker;

        $validated = $request->validate([
            // Seeker information
            'first_name' => ['required', 'string', 'max:255'],
            'last_name'  => ['required', 'string', 'max:255'],
            'title'      => ['required', 'string', 'max:255'],
            'bio'        => ['required', 'string', 'max:500'],
            'phone'      => ['required', 'string', 'max:20'],
            'location'   => ['required', 'string', 'max:255'],

            // User information
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')
                    ->ignore($user->user_id, 'user_id'),
            ],

            // Profile picture (optional)
            'profile' => [
                'nullable',
                'image',
                'mimes:png,jpg,jpeg,webp',
                'max:5120',
            ],
        ]);

        $oldProfile = $seeker->profile;
        $newProfile = null;

        // Upload new profile picture if provided
        if ($request->hasFile('profile')) {
            $newProfile = $request->file('profile')
                ->store('profile/seeker', 'public');

            $validated['profile'] = $newProfile;
        }

        try {
            DB::transaction(function () use ($user, $seeker, $validated) {

                // Update users table
                $user->update([
                    'email' => $validated['email'],
                ]);

                // Update seekers table
                $seeker->update([
                    'first_name' => $validated['first_name'],
                    'last_name'  => $validated['last_name'],
                    'title'      => $validated['title'],
                    'bio'        => $validated['bio'],
                    'phone'      => $validated['phone'],
                    'location'   => $validated['location'],

                    // Only update when a new image was uploaded
                    ...(
                        array_key_exists('profile', $validated)
                        ? ['profile' => $validated['profile']]
                        : []
                    ),
                ]);
            });
        } catch (\Throwable $e) {

            // Delete newly uploaded image if database update fails
            if ($newProfile) {
                Storage::disk('public')->delete($newProfile);
            }

            throw $e;
        }

        // Delete old image only after successful database update
        if ($newProfile && $oldProfile) {
            Storage::disk('public')->delete($oldProfile);
        }

        return redirect()
            ->route('seeker.profile')
            ->with('status', 'Your profile has been updated successfully!');
    }

    public function removeProfilePic()
    {
        $user = Auth::user();
        $seeker = $user->seeker;
        $oldProfile = $seeker->profile;
        if ($oldProfile) {
            $seeker->update([
                'profile' => null
            ]);
            Storage::disk('public')->delete($oldProfile);
        }
        return redirect()->route('seeker.profile')->with('success', 'Remove Profile Successfully');
    }
}
