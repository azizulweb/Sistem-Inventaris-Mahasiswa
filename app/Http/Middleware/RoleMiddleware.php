<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, $roles)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Harap login terlebih dahulu.');
        }

        // Pisahkan berdasarkan koma
        $roleArray = explode(',', $roles);
        $userRole = Auth::user()->role;

        if (in_array($userRole, $roleArray)) {
            return $next($request);
        }

        // Jika role tidak cocok
        return redirect()->route('login')->with('error', 'Akses ditolak.');
    }
}

