<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckUser
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        if(!session('user_id')){

            return redirect()->route('login')->with('error','Please Login First');
        }

        if(session('role')!=='admin'){

                 return redirect()->route('login')->with('error','You are Not Admin');
        }

        return $next($request);
    }
}
