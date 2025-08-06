<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminAuth
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        // Check if admin is logged in
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login')->withErrors([
                'access' => 'Akses ditolak. Silakan login terlebih dahulu.',
            ]);
        }

        return $next($request);
    }
}
