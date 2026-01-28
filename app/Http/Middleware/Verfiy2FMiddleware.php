<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
class Verfiy2FMiddleware
{
    /**
  */
  public function handle(Request $request, Closure $next): Response
  {
      // Check if the user is authenticated and if two-factor authentication is not done
      if (auth()->check() && !session('two_factor_authenticated')) {
          // Redirect to 2FA page if 2FA is not done
          return redirect()->route('admin.twofactor.index');
      }

      // Ensure the user is an admin before proceeding
      if (Auth::check() && Auth::user()->role == 'admin') {
          return $next($request); // Continue if the user is an admin
      }

      // Redirect to login if not an admin
      return redirect()->route('admin.login')->with('error', 'You do not have admin privileges.');
  }

}
