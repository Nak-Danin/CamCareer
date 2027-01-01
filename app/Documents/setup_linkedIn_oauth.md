# LinkedIn OAuth Setup (CamCareer, Laravel)

Complete `setup_google_oauth.md` first. LinkedIn reuses its `SocialController`.

## 1. Create the LinkedIn app

1. You need a LinkedIn **Company Page**: <https://www.linkedin.com/company/setup/new/>
2. Open <https://www.linkedin.com/developers/apps> and click **Create app**.
3. Select your Company Page and upload a logo.
4. **Settings** tab: verify the app with your page.
5. **Products** tab: request **Sign In with LinkedIn using OpenID Connect**. It should move to **Added products**.
6. **Auth** tab: check that the scopes `openid`, `profile` and `email` are listed.
7. **Auth** tab: add this redirect URL:

```
http://localhost:8000/auth/linkedin/callback
```

8. Copy the Client ID and the full Client Secret (including any `==` at the end).

## 2. Configure Laravel

`.env` (never commit this file):

```env
LINKEDIN_CLIENT_ID=your-client-id
LINKEDIN_CLIENT_SECRET="your-client-secret"
LINKEDIN_REDIRECT_URI=http://localhost:8000/auth/linkedin/callback
```

`config/services.php` (the key must be `linkedin-openid`):

```php
'linkedin-openid' => [
    'client_id'     => env('LINKEDIN_CLIENT_ID'),
    'client_secret' => env('LINKEDIN_CLIENT_SECRET'),
    'redirect'      => env('LINKEDIN_REDIRECT_URI'),
],
```

```bash
php artisan config:clear
```

## 3. Database

```bash
php artisan make:migration add_linkedin_id_to_users_table
```

```php
public function up(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->string('linkedin_id')->nullable()->unique();
    });
}
```

```bash
php artisan migrate
```

In `app/Models/User.php`, add `'linkedin_id'` to `$fillable`.

## 4. Controller

`app/Http/Controllers/Auth/LinkedInController.php`:

```php
<?php

namespace App\Http\Controllers\Auth;

class LinkedInController extends SocialController
{
    protected string $driver = 'linkedin-openid';
    protected string $column = 'linkedin_id';
}
```

## 5. Routes (`routes/web.php`)

```php
use App\Http\Controllers\Auth\LinkedInController;

Route::get('/auth/linkedin/redirect', [LinkedInController::class, 'redirect'])->name('linkedin.redirect');
Route::get('/auth/linkedin/callback', [LinkedInController::class, 'callback']);
```

## 6. Views

Login page:

```blade
<a href="{{ route('linkedin.redirect') }}">LinkedIn</a>
```

Register page:

```blade
<a id="linkedin-btn" href="{{ route('linkedin.redirect') }}">LinkedIn</a>
```

Register page script (replaces the Google-only one and covers both buttons):

```js
document.querySelectorAll('#google-btn, #linkedin-btn').forEach(button => {
    button.addEventListener('click', function () {
        const url = new URL(this.href);
        url.searchParams.set('role', document.getElementById('role').value);
        url.searchParams.set('company_name', document.getElementById('company_name').value);
        this.href = url;
    });
});
```

## 7. Test

Open <http://localhost:8000/register> and click **LinkedIn**.

## Troubleshooting

| Problem | Fix |
|---|---|
| "Bummer, something went wrong" | Check the redirect URL, Client ID and added product. |
| `invalid_scope_error` | The OpenID Connect product is not added. If there is no **Request access** button and no scopes, create a new app. |
| Need to see LinkedIn's error | Temporarily add the line below at the top of `callback()`, then remove it. |

```php
dd($request->only('error', 'error_description'));
```

## Notes

- To use a different LinkedIn account, sign out at linkedin.com first or use a private window.
- The same verified email on Google and LinkedIn logs into the same account.
- Before going live, add the `https://` production callback URL and update `LINKEDIN_REDIRECT_URI`.