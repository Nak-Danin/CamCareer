<?php

namespace App\Http\Controllers;

use App\Models\Career;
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
        $matchedJobs = Career::availableCareers()->whereLike('title', "%{$seeker->title}%")->paginate(3);
        $applications = $seeker->applications()->with('career.company')->latest()->get();
        return view('careers.seeker.seeker_profile', compact('seeker', 'matchedJobs', 'applications'));
    }

    public function edit()
    {
        $user = Auth::user();
        $seeker = $user->seeker;
        return view('careers.seeker.seeker_profile_edit', compact('user', 'seeker'));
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
        ]);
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
            ]);
        });
        return redirect()
            ->route('seeker.profile')
            ->with('success', 'Your profile information has been updated successfully!');
    }

    public function updateProfilePic(Request $request)
    {
        $user = Auth::user();
        $seeker = $user->seeker;
        $msg = "upload profile sucessfully";
        $request->validate([
            'profile' => ['required', 'image', 'mimes:png,jpg,webp,jpeg', 'max:5120']
        ]);
        $oldProfile = $seeker->profile;

        //store new picture
        $newProfile = $request->file('profile')->store('profile/seeker', 'public');
        try {
            //update new picture_path into db
            $seeker->update([
                'profile' => $newProfile,
            ]);
            $msg = "Update Profile successfully";
        } catch (\Throwable $e) {
            //delete new picture if db failed to update
            Storage::disk('public')->delete($newProfile);
            throw $e;
        }
        //Delete old picture if db succeed
        if ($oldProfile) {
            Storage::disk('public')->delete($oldProfile);
        }
        return redirect()->route('seeker.profile.edit')->with('success', $msg);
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
        return redirect()->route('seeker.profile.edit')->with('success', 'Remove Profile Successfully');
    }
}
