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
