<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\CareerSeeker;
use App\Models\Company;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Laravel\Socialite\Facades\Socialite;

class SocialController extends Controller
{
    protected string $driver = '';
    protected string $column = '';

    public function redirect(Request $request)
    {
        $data = $request->validate([
            'role'         => ['nullable', 'in:seeker,employer'],
            'company_name' => ['nullable', 'required_if:role,employer', 'string', 'max:255'],
        ]);

        $request->session()->put('social_signup', $data);

        $provider = Socialite::driver($this->driver);

        if ($this->driver === 'google') {
            $provider->with(['prompt' => 'select_account']);
        }

        return $provider->redirect();
    }

    public function callback(Request $request)
    {
        $signup = $request->session()->pull('social_signup', []);

        if ($request->has('error')) {
            return redirect()->route('login')->withErrors(['email' => 'Sign-in was cancelled.']);
        }

        $social = Socialite::driver($this->driver)->user();
        $user = User::where($this->column, $social->getId())->first()
            ?? $this->linkByEmail($social);

        if (! $user) {
            if (User::where('email', $social->getEmail())->exists()) {
                return redirect()->route('login')->withErrors([
                    'email' => 'This email already has an account. Log in the way you signed up.',
                ]);
            }

            if (empty($signup['role'])) {
                return redirect()->route('register')->withErrors([
                    'email' => 'No account yet. Please sign up first.',
                ]);
            }

            $user = DB::transaction(function () use ($social, $signup) {
                $user = User::create([
                    'email'       => $social->getEmail(),
                    $this->column => $social->getId(),
                    'role'        => $signup['role'],
                ]);

                if ($social->user['email_verified'] ?? false) {
                    $user->forceFill(['email_verified_at' => now()])->save();
                }

                if ($signup['role'] === 'seeker') {
                    CareerSeeker::create([
                        'user_id'    => $user->user_id,
                        'first_name' => $social->user['given_name'] ?? $social->getName(),
                        'last_name'  => $social->user['family_name'] ?? '',
                    ]);
                } else {
                    Company::create([
                        'user_id'      => $user->user_id,
                        'company_name' => $signup['company_name'],
                        'slug'         => Company::generateUniqueSlug($signup['company_name']),
                    ]);
                }

                return $user;
            });
        }

        Auth::login($user, remember: true);
        $request->session()->regenerate();

        return $user->role === 'employer'
            ? redirect()->route('employer.dashboard')
            : redirect()->route('seeker.home');
    }
    private function linkByEmail($social): ?User
    {
        // The provider must confirm this person owns the email
        if (! ($social->user['email_verified'] ?? false)) {
            return null;
        }

        // The existing account must have a verified email too
        $user = User::where('email', $social->getEmail())
            ->whereNotNull('email_verified_at')
            ->first();

        $user?->forceFill([$this->column => $social->getId()])->save();

        return $user;
    }
}
