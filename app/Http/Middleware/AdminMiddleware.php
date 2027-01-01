<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // যদি ইউজার লগইন করা থাকে এবং সে অ্যাডমিন হয়
        if (Auth::check() && Auth::user()->is_admin) { 
            return $next($request);
        }

        // সাধারণ কাস্টমার যদি লগইন করাও থাকে, তবুও তাকে বের করে দিয়ে অ্যাডমিন লগইনে পাঠানো হবে
        if (Auth::check()) {
            Auth::logout();
        }

        return redirect()->route('admin.login')->with('error', 'এই পেজে প্রবেশ করতে হলে অ্যাডমিন অ্যাকাউন্ট প্রয়োজন।');
    }
}