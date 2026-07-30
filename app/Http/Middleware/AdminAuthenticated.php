<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminAuthenticated
{
    public function handle(Request $request, Closure $next): Response
    {
        $authenticatedUser = $request->user();

        if ($authenticatedUser) {
            if ($authenticatedUser->role !== 'admin') {
                abort(403);
            }

            return $next($request);
        }

        $adminUserId = session('admin_user_id');
        $adminUser = $adminUserId ? User::find($adminUserId) : null;

        if (! session('admin_authenticated') || ! $adminUser || $adminUser->role !== 'admin') {
            $request->session()->forget(['admin_authenticated', 'admin_user', 'admin_user_id']);

            return redirect('/admin/login');
        }

        return $next($request);
    }
}
