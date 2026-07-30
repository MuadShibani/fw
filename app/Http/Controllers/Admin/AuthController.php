<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    public function loginForm()
    {
        if (session('admin_authenticated')) {
            return redirect('/admin/dashboard');
        }

        return view('admin.login');
    }

    public function login(Request $request)
    {
        // reCAPTCHA v3 verification
        if (config('services.recaptcha.secret_key')) {
            $recaptchaToken = $request->input('recaptcha_token');
            if (!$recaptchaToken) {
                return back()->withErrors(['username' => 'Please verify you are human.'])->withInput();
            }

            $response = \Illuminate\Support\Facades\Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => config('services.recaptcha.secret_key'),
                'response' => $recaptchaToken,
                'remoteip' => $request->ip()
            ]);

            $result = $response->json();

            if (!isset($result['success']) || !$result['success'] || !isset($result['score']) || $result['score'] < 0.5) {
                Log::warning('Admin login reCAPTCHA failed', ['result' => $result, 'ip' => $request->ip()]);
                return back()->withErrors(['username' => 'Spam detection failed. Please try again.'])->withInput();
            }
        }

        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::where('username', $request->username)->first();

        if (! $user || $user->role !== 'admin' || ! Hash::check($request->password, $user->password)) {
            Log::warning('Failed admin login attempt', [
                'username' => $request->username,
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent()
            ]);
            return back()->withErrors(['username' => 'Invalid credentials.'])->withInput();
        }

        Log::info('Successful admin login', [
            'username' => $user->username,
            'ip' => $request->ip()
        ]);

        $request->session()->regenerate();

        session([
            'admin_authenticated' => true,
            'admin_user' => $user->username,
            'admin_user_id' => $user->id,
        ]);

        return redirect('/admin/dashboard');
    }

    public function logout(Request $request)
    {
        $request->session()->forget(['admin_authenticated', 'admin_user', 'admin_user_id']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/admin/login');
    }
}
