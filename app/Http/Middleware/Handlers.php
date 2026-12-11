<?php

namespace App\Http\Middleware;

use Closure;
use App\Enums\RoleEnum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class Handlers
{
    /**
     * Handle an incoming request.
     *
     * @param Closure(Request):Response $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if(Auth::user())
        {
           if(auth()->user()->role == RoleEnum::DevTeam->value)
                return redirect('/dev-team');
            elseif(auth()->user()->role == RoleEnum::Admin->value)
                return redirect('/admin');
            elseif(auth()->user()->role == RoleEnum::Unassigned->value)
                return redirect('/unassigned');
            else
                return $next($request);

        }  
        return $next($request);
    }
}
