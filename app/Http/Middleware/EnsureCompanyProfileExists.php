<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class EnsureCompanyProfileExists
{
    public function handle(Request $request, Closure $next)
    {
        // Jika user belum punya profil company, arahkan ke halaman buat profil
        if (!$request->user()->company) {
            return Redirect::route('company.create')
                ->with('error', 'Silakan lengkapi profil perusahaan terlebih dahulu.');
        }

        return $next($request);
    }
}
