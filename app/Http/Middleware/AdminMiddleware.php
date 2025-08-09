<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        // Cek apakah user login dan memiliki peran admin
        if ($user && ($user->is_admin || $user->role === 'admin')) {
            return $next($request);
        }

        // Jika tidak, tolak akses
        abort(403, 'Unauthorized');
    }
}
