<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     * Memastikan hanya pengguna dengan role 'admin' yang dapat mengakses rute ini.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            return redirect()->route('login')->withErrors([
                'email' => 'Silakan masuk ke akun admin terlebih dahulu.',
            ]);
        }

        if (! $request->user()->isAdmin()) {
            return redirect()->route('lapor.create')->with('error', 'Akses ditolak! Halaman dashboard admin hanya dapat diakses oleh Administrator.');
        }

        return $next($request);
    }
}
