<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureReadOnly
{
    /**
     * Satu-satunya aksi non-baca (POST/PUT/PATCH/DELETE) yang boleh dilakukan
     * Branch Manager: logout dan ganti kata sandi sendiri. Selain itu semua
     * aksi tulis diblokir agar akses BM benar-benar read-only.
     */
    private const ALLOWED_WRITE_ROUTES = [
        'logout',
        'password.change.update',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        if ($this->isBlocked($request)) {
            abort(403, 'Branch Manager hanya memiliki akses baca (read-only).');
        }

        return $next($request);
    }

    private function isBlocked(Request $request): bool
    {
        if (! $request->user()?->isBranchManager()) {
            return false;
        }

        if (in_array($request->method(), ['GET', 'HEAD'], true)) {
            return false;
        }

        return ! $request->route()
            || ! in_array($request->route()->getName(), self::ALLOWED_WRITE_ROUTES, true);
    }
}
