<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

class ApplyForwardedPrefix
{
    public function handle(Request $request, Closure $next): Response
    {
        $prefix = $request->headers->get('X-Forwarded-Prefix');

        if (is_string($prefix) && $prefix !== '') {
            $prefix = '/'.trim($prefix, '/');
            URL::forceRootUrl($request->getSchemeAndHttpHost().$prefix);
        }

        return $next($request);
    }
}
