<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Request  $request
     * @param  Closure  $next
     * @param  string   $role
     */
    public function handle(Request $request, Closure $next, string $role)
    {
        $user = Auth::guard('web')->user();

        if (!$user || $user->role !== $role) {
            return redirect()->route('login')->with('error', 'Akses Ditolak');
        }

        return $next($request);
    }
}
