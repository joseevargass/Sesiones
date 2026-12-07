<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Protege rutas según exista o no el token en la sesión.
 *
 * "required": solo con sesión iniciada. "guest": solo sin sesión.
 */
class SessionToken
{
    public function handle(Request $request, Closure $next, string $mode): Response
    {
        $loggedIn = $request->session()->has('token');

        if ($mode === 'required' && ! $loggedIn) {
            return redirect()->route('login');
        }

        if ($mode === 'guest' && $loggedIn) {
            return redirect()->route('home');
        }

        return $next($request);
    }
}
