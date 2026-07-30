# Security Fixes - Implementation Guide

This document provides step-by-step fixes for all identified vulnerabilities.

---

## Fix 1: Disable Debug Mode in Production (CRITICAL)

**File**: `.env`

**Current**:
```env
APP_DEBUG=true
```

**Change to**:
```env
APP_DEBUG=false
APP_ENV=production
```

**Why**: Debug mode exposes sensitive information including database credentials, file paths, and stack traces.

---

## Fix 2: Strengthen Password Policy (MEDIUM)

**File**: `app/Http/Controllers/Admin/SettingsController.php`

**Current** (Line 44):
```php
'new_password' => 'required|string|min:6|confirmed',
```

**Change to**:
```php
'new_password' => 'required|string|min:12|regex:/[A-Z]/|regex:/[0-9]/|regex:/[@$!%*?&]/|confirmed',
```

**Explanation**: 
- `min:12` - Requires at least 12 characters
- `regex:/[A-Z]/` - Requires at least one uppercase letter
- `regex:/[0-9]/` - Requires at least one number
- `regex:/[@$!%*?&]/` - Requires at least one special character

**Update Error Messages** (add to the validation):
```php
$request->validate([
    'current_password' => 'required|string',
    'new_password' => 'required|string|min:12|regex:/[A-Z]/|regex:/[0-9]/|regex:/[@$!%*?&]/|confirmed',
], [
    'new_password.regex' => 'Password must contain uppercase, number, and special character (@$!%*?&)',
    'new_password.min' => 'Password must be at least 12 characters',
]);
```

---

## Fix 3: Implement HTML Sanitization (MEDIUM)

**Step 1**: Install Purifier package
```bash
composer require mews/purifier
```

**Step 2**: Publish config
```bash
php artisan vendor:publish --provider="Mews\Purifier\PurifierServiceProvider"
```

**Step 3**: Update `app/Support/Content.php`

**Current**:
```php
<?php

namespace App\Support;

use League\CommonMark\GithubFlavoredMarkdownConverter;

class Content
{
    public static function format(?string $text): string
    {
        if ($text === null || trim($text) === '') {
            return '';
        }

        $converter = new GithubFlavoredMarkdownConverter([
            'html_input'         => 'allow',
            'allow_unsafe_links' => false,
        ]);

        return (string) $converter->convert($text);
    }
}
```

**Change to**:
```php
<?php

namespace App\Support;

use League\CommonMark\GithubFlavoredMarkdownConverter;
use Mews\Purifier\Facades\Purifier;

class Content
{
    public static function format(?string $text): string
    {
        if ($text === null || trim($text) === '') {
            return '';
        }

        $converter = new GithubFlavoredMarkdownConverter([
            'html_input'         => 'allow',
            'allow_unsafe_links' => false,
        ]);

        $html = (string) $converter->convert($text);
        
        // Sanitize the HTML to prevent XSS attacks
        return Purifier::clean($html, 'default');
    }
}
```

**Step 4**: Configure Purifier (in `config/purifier.php`)

Add this configuration to allow safe HTML tags:
```php
'default' => [
    'HTML.Allowed' => 'p,br,strong,em,u,a[href|title],ul,ol,li,h1,h2,h3,h4,h5,h6,blockquote,code,pre,img[src|alt|width|height]',
    'URI.AllowedSchemes' => ['http', 'https', 'mailto', 'ftp'],
    'AutoFormat.AutoParagraph' => true,
],
```

---

## Fix 4: Fix CORS Configuration (MEDIUM)

**File**: `config/cors.php`

**Current**:
```php
'allowed_origins' => [
    env('FRONTEND_URL', 'http://localhost:5173'),
    'http://localhost:3000',
    'http://localhost:5173',
],
'allowed_methods' => ['*'],
'allowed_headers' => ['*'],
```

**Change to**:
```php
'allowed_origins' => [
    env('FRONTEND_URL', 'http://localhost:5173'),
],
'allowed_methods' => ['GET', 'POST', 'PUT', 'DELETE', 'OPTIONS'],
'allowed_headers' => ['Content-Type', 'Authorization', 'X-Requested-With'],
'exposed_headers' => ['Content-Length'],
'max_age' => 3600,
'supports_credentials' => true,
```

**In production `.env`**:
```env
FRONTEND_URL=https://wathba.ventures
```

---

## Fix 5: Migrate to Laravel Authentication (HIGH - Optional but Recommended)

This is a larger refactor. Here's the approach:

**Step 1**: Create a new middleware using Laravel's built-in auth:

**File**: `app/Http/Middleware/AdminAuthMiddleware.php`
```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminAuthMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth('admin')->check()) {
            return redirect('/admin/login');
        }

        if (auth('admin')->user()->role !== 'admin') {
            abort(403);
        }

        return $next($request);
    }
}
```

**Step 2**: Update `config/auth.php` to add admin guard:
```php
'guards' => [
    'web' => [
        'driver' => 'session',
        'provider' => 'users',
    ],
    'admin' => [
        'driver' => 'session',
        'provider' => 'users',
    ],
],
```

**Step 3**: Update `AuthController.php` to use Laravel auth:
```php
public function login(Request $request)
{
    // reCAPTCHA verification...
    
    $credentials = $request->validate([
        'username' => 'required|string',
        'password' => 'required|string',
    ]);

    if (auth('admin')->attempt($credentials)) {
        $request->session()->regenerate();
        Log::info('Successful admin login', ['username' => $credentials['username'], 'ip' => $request->ip()]);
        return redirect('/admin/dashboard');
    }

    Log::warning('Failed admin login attempt', ['username' => $credentials['username'], 'ip' => $request->ip()]);
    return back()->withErrors(['username' => 'Invalid credentials.'])->withInput();
}

public function logout(Request $request)
{
    auth('admin')->logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/admin/login');
}
```

---

## Deployment Checklist

Before deploying these fixes to production:

- [ ] Test all fixes in local development environment
- [ ] Run `php artisan test` to ensure no tests break
- [ ] Test password change functionality with new requirements
- [ ] Test HTML sanitization with existing content
- [ ] Verify CORS configuration with frontend
- [ ] Clear all caches: `php artisan config:clear && php artisan cache:clear`
- [ ] Run migrations if any: `php artisan migrate`
- [ ] Test login functionality thoroughly
- [ ] Monitor error logs after deployment

---

## Testing the Fixes

### Test 1: Password Policy
```bash
# Try to set password with less than 12 characters - should fail
# Try to set password without uppercase - should fail
# Try to set password without number - should fail
# Try to set password without special character - should fail
# Try to set password with all requirements - should succeed
```

### Test 2: HTML Sanitization
```php
// In tinker or test:
$malicious = '<img src=x onerror="alert(\'XSS\')">';
$safe = \App\Support\Content::format($malicious);
// Should output: <p><img src="x" alt=""></p> (without the onerror)
```

### Test 3: CORS
```bash
# Test from frontend that CORS is working
# Verify OPTIONS requests are allowed
# Verify other methods are restricted appropriately
```

---

## Monitoring After Deployment

1. **Check Error Logs**: `tail -f storage/logs/laravel.log`
2. **Monitor Failed Logins**: Look for repeated failed login attempts
3. **Check reCAPTCHA Logs**: Verify reCAPTCHA is blocking bots
4. **Test Admin Functions**: Ensure all admin features work correctly
5. **Verify Security Headers**: Use browser dev tools to check headers

---

## Questions or Issues?

If you encounter any issues implementing these fixes:
1. Check the Laravel documentation
2. Review the error logs in `storage/logs/`
3. Run `php artisan tinker` to debug
4. Test changes in a staging environment first
