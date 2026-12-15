<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Facade;
use Illuminate\Support\Facades\Redirect;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * English pages have clean URLs without a language prefix:  hopn.eu/apps/carbon
 * German and Arabic keep their prefix:                      hopn.eu/de/apps/carbon , hopn.eu/ar/apps/carbon
 *
 * Inside the application English pages are still the /en/... routes, so every controller, view and route name keeps working.
 *   1. An old English link /en/apps/carbon is redirected (301) to /apps/carbon.
 *   2. A clean URL /apps/carbon is handled internally as /en/apps/carbon.
 * Links written by the app (route(), url()) are shortened by URL::formatPathUsing() in AppServiceProvider.
 */
class EnglishWithoutPrefix
{
    public function handle(Request $request, Closure $next): Response
    {
        $path = '/' . ltrim($request->getPathInfo(), '/');
        $readOnly = in_array($request->getMethod(), ['GET', 'HEAD'], true);

        // 1. Old links with /en  ->  clean link. (Signed links, e.g. page previews, must stay exactly as generated.)
        if (($path === '/en' || str_starts_with($path, '/en/')) && $readOnly && ! $request->query->has('signature')) {
            $clean = substr($path, 3);
            $clean = ($clean === '' || $clean === false) ? '/' : $clean;
            $query = $request->getQueryString();
            return Redirect::to($clean . ($query ? '?' . $query : ''), 301);
        }

        $first = explode('/', trim($path, '/'))[0] ?? '';
        if (in_array($first, ['en', 'de', 'ar'], true)) {
            return $next($request);
        }

        // 2. Pages that exist as they are (admin, login, sitemap.xml, robots.txt, storage, ...) are left alone.
        if ($this->matches($request)) {
            return $next($request);
        }

        // Everything else is tried as an English page.
        $internal = '/en' . ($path === '/' ? '' : $path);
        if ($this->matches(Request::create($internal, $request->getMethod()))) {
            $query = $request->getQueryString();
            $server = $request->server->all();
            $server['REQUEST_URI'] = $internal . ($query !== null && $query !== '' ? '?' . $query : '');

            $rewritten = $request->duplicate(null, null, null, null, null, $server);
            app()->instance('request', $rewritten);
            Facade::clearResolvedInstance('request');

            return $next($rewritten);
        }

        return $next($request);
    }

    private function matches(Request $request): bool
    {
        try {
            app('router')->getRoutes()->match($request);
            return true;
        } catch (MethodNotAllowedHttpException $e) {
            return true;   // the address exists, only the method (e.g. GET on a form-only address) is not allowed: let Laravel answer 405
        } catch (NotFoundHttpException $e) {
            return false;
        }
    }
}
