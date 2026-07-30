# Wathba Security Update Instructions

I have implemented strict security measures in your local codebase. Please follow these steps to deploy and activate them on your production server.

## What was changed in the code:
1. **reCAPTCHA Protection**: Added Google reCAPTCHA v3 to BOTH the Contact Form and the Admin Login page
2. **Honeypot Trap**: Added a hidden honeypot field to the contact form
3. **Rate Limiting**: Limited contact form submissions to 5 per hour, and admin logins to 3 per 15 minutes
4. **Security Headers**: Added strict HTTP headers to prevent XSS and clickjacking
5. **Audit Logging**: Added logging for successful and failed admin logins

## Deployment Steps

### 1. Push Code to Production
Commit the changes to GitHub and deploy to your production server:
```bash
git add .
git commit -m "Implement strict security measures (reCAPTCHA, rate limiting, headers)"
git push
```

### 2. Configure Environment Variables
On your **production server**, you need to add Google reCAPTCHA v3 keys to your `.env` file. 
Get these keys by registering your site at [Google reCAPTCHA Admin Console](https://www.google.com/recaptcha/admin/create) (Choose reCAPTCHA v3).

Add these to your production `.env`:
```env
RECAPTCHA_SITE_KEY=your_site_key_here
RECAPTCHA_SECRET_KEY=your_secret_key_here
```

### 3. Clear Cache
On your production server, run:
```bash
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

### 4. Clean Up Existing Spam
I created a script to safely delete all the spam messages. Run this on your production server:
```bash
php artisan tinker < cleanup-spam.php
```

### 5. CRITICAL: Change Admin Password
You MUST change your admin password on production immediately. Run this on your production server:
```bash
php artisan tinker --execute="\$user = App\Models\User::where('username', 'admin')->first(); \$user->password = Hash::make('YourNewVeryStrongPassword2026!'); \$user->save(); echo 'Password updated.';"
```
*(Replace `YourNewVeryStrongPassword2026!` with a strong, unique password)*
