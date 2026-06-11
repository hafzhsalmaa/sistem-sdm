<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! $request->user() || ! in_array($request->user()->roleSlug(), $roles, true)) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        if ($request->user()->roleSlug() === 'manajer' && ! $request->user()->divisi_id) {
            abort(403, 'Akun manajer belum terhubung ke divisi.');
        }

        return $next($request);
    }
}
