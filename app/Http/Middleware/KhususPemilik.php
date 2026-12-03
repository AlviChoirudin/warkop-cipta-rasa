<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class KhususPemilik
{
    public function handle(Request $request, Closure $next)
    {
        abort_unless($request->user()->pemilik(), 403);

        return $next($request);
    }
}
