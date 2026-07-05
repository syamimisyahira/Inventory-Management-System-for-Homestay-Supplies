<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class StaffOnly
{
    public function handle(Request $request, Closure $next)
    {
        if(session('role') != 'staff')
        {
            return redirect('/login');
        }
        return $next($request);
    }
}