# Google OAuth Setup (CamCareer, Laravel)

Sign up and log in with Google, for seekers and employers.
Do this guide first. It creates the shared `SocialController` that LinkedIn also uses.

## 1. Install Socialite

```bash
composer require laravel/socialite
```

## 2. Create Google credentials

1. Open <https://console.cloud.google.com/>
2. Create an OAuth client ID of type **Web application**.
3. Under **Authorized redirect URIs** (not JavaScript origins), add:

```
http://localhost:8000/auth/google/callback
```

4. Copy the Client ID and Client Secret.

## 3. Configure Laravel

`.env` (never commit this file):

```env
APP_URL=http://localhost:8000
SERVER_HOST=localhost

GOOGLE_CLIENT_ID=your-client-id
GOOGLE_CLIENT_SECRET=your-client-secret
GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback
```

`config/services.php`:

```php
'google' => [
    'client_id'     => env('GOOGLE_CLIENT_ID'),
    'client_secret' => env('GOOGLE_CLIENT_SECRET'),
    'redirect'      => env('GOOGLE_REDIRECT_URI'),
],
```

```bash
php artisan config:clear
```

## 4. Database

```bash
php artisan make:migration add_google_id_to_users_table
```

```php
public function up(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->string('google_id')->nullable()->unique();
        $table->string('password')->nullable()->change();
    });
}
```

```bash
php artisan migrate
```

In `app/Models/User.php`, add `'google_id'` to `$fillable`.

## 5. Controllers

`app/Http/Controllers/Auth/SocialController.php`:

```php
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
        // Remember what was chosen on the register page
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
```

`app/Http/Controllers/Auth/GoogleController.php`:

```php
<?php

namespace App\Http\Controllers\Auth;

class GoogleController extends SocialController
{
    protected string $driver = 'google';
    protected string $column = 'google_id';
}
```

## 6. Routes (`routes/web.php`)

```php
use App\Http\Controllers\Auth\GoogleController;

Route::get('/auth/google/redirect', [GoogleController::class, 'redirect'])->name('google.redirect');
Route::get('/auth/google/callback', [GoogleController::class, 'callback']);
```

## 7. Views

Login page:

```blade
<a href="{{ route('google.redirect') }}">Google</a>
```

Register page:

```blade
<a id="google-btn" href="{{ route('google.redirect') }}">Google</a>
```

Register page script (sends the role and company name):

```js
document.getElementById('google-btn').addEventListener('click', function () {
    const url = new URL(this.href);
    url.searchParams.set('role', document.getElementById('role').value);
    url.searchParams.set('company_name', document.getElementById('company_name').value);
    this.href = url;
});
```

## 8. Test

```bash
php artisan serve
```

Open <http://localhost:8000/register> and sign up as a seeker, then as an employer (type a company name first).

## Troubleshooting

| Problem | Fix |
|---|---|
| `InvalidStateException` | Use `localhost` everywhere, never mixed with `127.0.0.1`. Check `same_site` is `lax` in `config/session.php`. |
| `redirect_uri_mismatch` | The URI in Google Cloud Console and `.env` must match exactly. Changes can take a while to apply. |
| `.env` changes ignored | Run `php artisan config:clear` and restart the server. |
| "This email already has an account" | The existing account's email is not verified (for example, it was created with a password). |

## Before going live

- Add the `https://` production callback URL in Google Cloud Console.
- Update `APP_URL` and `GOOGLE_REDIRECT_URI` on the server.
- Remove any `dd()` or `logger()` debugging lines.