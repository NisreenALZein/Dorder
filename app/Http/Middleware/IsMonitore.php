<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsMonitore
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user() ;
        
        if($user->type == 'monitor'&& $user->active==true)
        {
            return $next($request);
        }
        else{
            //echo "you are not mnitor so you cant enter to this system" ;
            return redirect('/home');
        }
    }
}
