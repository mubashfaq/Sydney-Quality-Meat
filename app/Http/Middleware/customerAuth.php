<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class customerAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if(Auth::check()){
            return $next($request);
        }
        // Check if the user is not authenticated
        return redirect()->route('customerLogin')->with('toast', [
            'message' => 'Please login to continue',
            'type' => 'error',
            'duration' => 3000
        ]);
        
        // return $next($request);
    }
}
