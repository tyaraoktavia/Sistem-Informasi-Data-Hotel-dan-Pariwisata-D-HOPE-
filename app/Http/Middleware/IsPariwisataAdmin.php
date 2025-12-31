<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsPariwisataAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        // Super admin bisa akses semua
        if ($user->role === 'super_admin') {
            return $next($request);
        }

        // Pariwisata admin hanya bisa akses pariwisata miliknya
        if ($user->role === 'pariwisata_admin') {
            $pariwisata = $request->route('pariwisata');

            // Jika ada parameter pariwisata di route
            if ($pariwisata) {
                // Jika $pariwisata adalah object (model binding), ambil ID-nya
                $pariwisataId = is_object($pariwisata) ? $pariwisata->id : $pariwisata;

                // Cek apakah user memiliki akses ke pariwisata ini
                if ($user->pariwisata_id != $pariwisataId) {
                    abort(403, 'Anda tidak memiliki akses ke pariwisata ini.');
                }
            }

            return $next($request);
        }

        abort(403, 'Unauthorized access.');
    }
}
