<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Hotel;
use Symfony\Component\HttpFoundation\Response;

class IsHotelAdmin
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

        // Hotel admin hanya bisa akses hotel miliknya
        if ($user->role === 'hotel_admin') {

            // Ambil parameter hotel dari route (bisa ID atau object Hotel)
            $routeHotel = $request->route('hotel') ?? $request->route('id');

            // Jika object Hotel → ambil ID
            $hotelId = $routeHotel instanceof Hotel ? $routeHotel->id : $routeHotel;

            if ($hotelId && $user->hotel_id != $hotelId) {
                abort(403, 'Anda tidak memiliki akses ke hotel ini.');
            }

            return $next($request);
        }

        abort(403, 'Unauthorized access.');
    }
}
