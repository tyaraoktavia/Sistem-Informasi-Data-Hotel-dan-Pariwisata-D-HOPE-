<?php

// ========================================
// File: app/Http/Middleware/IsSuperAdmin.php
// ========================================

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsSuperAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check() || auth()->user()->role !== 'super_admin') {
            abort(403, 'Unauthorized access. Super Admin only.');
        }

        return $next($request);
    }
}