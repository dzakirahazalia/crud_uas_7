<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminSession
{
    public function handle(Request $request, Closure $next): Response
    {
        // Periksa apakah admin sudah login
        if (!session('admin_logged_in')) {
            return redirect()
                ->route('login')
                ->withErrors([
                    'login' => 'Silakan login terlebih dahulu.'
                ]);
        }

        $response = $next($request);

        // Mencegah halaman admin tersimpan di cache browser
        $response->headers->set(
            'Cache-Control',
            'no-store, no-cache, must-revalidate, max-age=0'
        );

        $response->headers->set('Pragma', 'no-cache');
        $response->headers->set('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT');

        return $response;
    }
}
