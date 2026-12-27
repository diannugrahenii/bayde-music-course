<?php

// namespace App\Http\Middleware;

// use Closure;
// use Illuminate\Http\Request;
// use Symfony\Component\HttpFoundation\Response;

// class CheckMustChangePassword
// {
//     /**
//      * Handle an incoming request.
//      *
//      * @param  Closure(Request): (Response)  $next
//      */
//     public function handle(Request $request, Closure $next): Response
//     {
//         return $next($request);
//     }
// }

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckMustChangePassword
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        // Jika user sudah login dan flag must_change_password masih true
        if ($user && $user->must_change_password) {
            // Pasang flag warning di session agar banner peringatan muncul di dashboard
            session(['warning_password' => true]);
        } else {
            session()->forget('warning_password');
        }

        // Biarkan request berlanjut ke Dashboard (tidak di-redirect)
        return $next($request);
    }
}
