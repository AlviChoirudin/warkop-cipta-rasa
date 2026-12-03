<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/** Formulir di panel dikirim lewat fetch; pengalihan diberikan sebagai JSON supaya pesan kilat tidak ikut terpakai. */
class BalasanPanel
{
    public function handle(Request $request, Closure $next)
    {
        $balasan = $next($request);
        if ($request->hasHeader('X-Panel') && $balasan instanceof RedirectResponse) {
            return new JsonResponse(['ke' => $balasan->getTargetUrl(), 'wa' => $request->session()->get('wa')]);
        }
        $balasan->headers->set('Vary', 'X-Panel');

        return $balasan;
    }
}
