<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsCompany
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // Jika user belum login, arahkan ke halaman login
        if (! $user) {
            return redirect()->route('login');
        }

        // Jika user login tapi bukan perusahaan
        if ($user->role !== 'perusahaan') {
            abort(403, 'Hanya akun perusahaan yang dapat mengakses halaman ini.');
        }

        return $next($request);
    }
    
    
}
