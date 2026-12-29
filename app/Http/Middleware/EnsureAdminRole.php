<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminRole
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            return redirect()->route('admin.login')
                ->with('error', 'Silakan masuk sebagai Admin terlebih dahulu.');
        }

        if (Auth::user()->role !== 'admin') {
            Log::warning('Akses tidak sah ke area admin ditolak', [
                'user_id' => Auth::id(),
                'email' => Auth::user()->email,
                'role' => Auth::user()->role,
                'ip' => $request->ip(),
                'path' => $request->path(),
            ]);

            abort(403, 'Akses ditolak. Halaman ini khusus untuk Administrator Dapur Ema Intan.');
        }

        return $next($request);
    }
}
