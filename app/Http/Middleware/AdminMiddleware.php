<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check() || !Auth::funcionario()->isAdmin()){
            return redirect()
                ->route('funcionarios.index')
                ->with('erro', 'Voce não tem permissão para realizar essa ação.');
        }
        return $next($request);
    }
}
