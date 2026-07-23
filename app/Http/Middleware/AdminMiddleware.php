<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
    if (Auth::check() && Auth::user()->role === 'admin') {   
    
    return $next($request);
    }return redirect()->route('sales.create')->with('error', 'ဒီစာမျက်နှာကို Admin သာ ကြည့်ရှုခွင့်ရှိပါသည်။');
    
    }
}
