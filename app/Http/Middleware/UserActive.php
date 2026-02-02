<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserActive
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        if (!Auth::user()->status) {
            return redirect('/')
                ->with(
                    'error',
                    'Maaf, ' . Auth::user()->name .
                        '. Akun kamu sedang DINONAKTIFKAN oleh admin. 
                    Silakan hubungi admin untuk informasi lebih lanjut.'
                );
        }

        return $next($request);
    }
}
