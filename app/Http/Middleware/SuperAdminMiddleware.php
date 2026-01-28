<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;



class SuperAdminMiddleware
{
  
    public function handle(Request $request, Closure $next): Response
    {
        // Check if the user is authenticated
        if (Auth::guard('mainadmin')->check()) {
            // If authenticated, redirect to the dashboard
            return redirect()->route('superadmin.dashboard');
        }
   
        return $next($request);
    }
}
