<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureCabinetRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        abort_unless($request->session()->get('auth_role') === $role, 403);

        $response = $next($request);
        $response->headers->set('Cache-Control', 'no-store, private');

        return $response;
    }
}
