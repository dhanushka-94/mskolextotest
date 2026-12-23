<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Send www.mskcomputers.lk visitors to mskcomputers.lk so search engines see one site.
 * Only GET/HEAD are redirected, so payment gateway POST callbacks are untouched.
 */
class RedirectWwwToRoot
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->getHost() === 'www.mskcomputers.lk' && $request->isMethodSafe()) {
            return redirect()->away('https://mskcomputers.lk' . $request->getRequestUri(), 301);
        }

        return $next($request);
    }
}
