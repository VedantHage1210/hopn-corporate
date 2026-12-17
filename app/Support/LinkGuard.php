<?php

namespace App\Support;

use App\Models\CaseStudy;
use App\Models\Industry;
use App\Models\InnovationDomain;
use App\Models\PlatformApp;
use App\Models\Product;
use App\Models\Program;
use App\Models\Service;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * Makes links that an editor typed in the admin panel safe to show on the public site.
 *
 *  - external()  : "sportify.com" or "www.praktix.io" (no https://) would be opened as a page of OUR site and give a 404.
 *                  This adds https:// when it is missing. Full links, /paths, #anchors, mailto: and tel: are left alone.
 *  - internal()  : for buttons that should open a page of this site. If the typed address does not lead to a real, published
 *                  page, the visitor is sent to a sensible fallback page (e.g. contact) instead of a 404.
 */
class LinkGuard
{
    /** Addresses of the old website that are still stored in the admin panel. */
    private const OLD_LINKS = [
        '/start'                  => '/project-brief',
        '/solutions'              => '/services',
        '/solutions#service-form' => '/consulting',
    ];

    public static function external(?string $url): string
    {
        $url = trim((string) $url);
        if ($url === '') {
            return '';
        }
        if (preg_match('#^(https?:)?//#i', $url)) {
            return str_starts_with($url, '//') ? 'https:' . $url : $url;
        }
        if (preg_match('#^(mailto:|tel:|/|\#)#i', $url)) {
            return $url;
        }
        if (preg_match('#^[a-z0-9][a-z0-9.\-]*\.[a-z]{2,}(/|$|\?|\#)#i', $url)) {
            return 'https://' . $url;
        }
        return $url;
    }

    public static function internal(?string $url, string $lang, string $fallbackRoute = 'contact.index'): string
    {
        $fallback = route($fallbackRoute, ['lang' => $lang]);
        $url = trim((string) $url);

        if ($url === '') {
            return $fallback;
        }
        if (preg_match('#^(mailto:|tel:|\#)#i', $url)) {
            return $url;
        }
        // "sportify.com/start" typed without https:// is another website, not a page of ours.
        if (preg_match('#^[a-z0-9][a-z0-9.\-]*\.[a-z]{2,}(/|$|\?|\#)#i', $url) && !str_starts_with($url, '/')) {
            return self::external($url);
        }
        if (preg_match('#^(https?:)?//#i', $url)) {
            $host = parse_url(str_starts_with($url, '//') ? 'https:' . $url : $url, PHP_URL_HOST);
            if (!$host || strcasecmp($host, request()->getHost()) !== 0) {
                return $url;   // another website: not ours to check
            }
            $url = (string) parse_url($url, PHP_URL_PATH) . (($q = parse_url($url, PHP_URL_QUERY)) ? '?' . $q : '');
        }

        $old = preg_replace('#^/(en|de|ar)(?=/|$)#', '', '/' . ltrim($url, '/'));
        [$oldPath, $oldFragment] = array_pad(explode('#', $old, 2), 2, null);
        $key = (rtrim($oldPath, '/') ?: '/') . ($oldFragment !== null ? '#' . $oldFragment : '');
        $url = self::OLD_LINKS[$key] ?? $url;

        [$pathAndQuery, $fragment] = array_pad(explode('#', $url, 2), 2, null);
        [$path, $query] = array_pad(explode('?', $pathAndQuery, 2), 2, null);
        $path = '/' . ltrim($path, '/');

        // Which language does the typed address belong to?
        if (preg_match('#^/(en|de|ar)(/|$)#', $path, $m)) {
            // "/en/..." was typed for the old site: German and Arabic visitors stay in their own language.
            $linkLang = $m[1] === 'en' ? $lang : $m[1];
            $rest = substr($path, 3) ?: '/';
        } else {
            $linkLang = $lang;
            $rest = $path;
        }
        $internalPath = '/' . $linkLang . ($rest === '/' ? '' : $rest);

        if (!self::pageExists($internalPath)) {
            return $fallback;
        }

        return url($internalPath) . ($query !== null && $query !== '' ? '?' . $query : '') . ($fragment ? '#' . $fragment : '');
    }

    /** True when the address is a real page: a GET route exists and, for item pages, the item is published. */
    private static function pageExists(string $internalPath): bool
    {
        try {
            $route = app('router')->getRoutes()->match(Request::create($internalPath, 'GET'));
        } catch (MethodNotAllowedHttpException|NotFoundHttpException $e) {
            return false;
        }

        $slug = $route->parameter('slug');
        if ($slug === null) {
            return true;
        }

        $name = (string) $route->getName();
        $check = match (true) {
            str_starts_with($name, 'services.show')   => fn () => Service::where('slug', $slug)->where('is_published', true)->exists(),
            str_starts_with($name, 'products.show')   => fn () => Product::where('slug', $slug)->where('is_published', true)->exists(),
            str_starts_with($name, 'programs.show')   => fn () => Program::where('slug', $slug)->where('is_published', true)->exists(),
            str_starts_with($name, 'industries.show') => fn () => Industry::where('slug', $slug)->where('is_published', true)->exists(),
            str_starts_with($name, 'innovation.show') => fn () => InnovationDomain::where('slug', $slug)->where('is_published', true)->exists(),
            str_starts_with($name, 'case-studies.show') => fn () => CaseStudy::where('slug', $slug)->where('is_published', true)->exists(),
            str_starts_with($name, 'apps.show')       => fn () => PlatformApp::visible()->where('slug', $slug)->exists(),
            default                                   => null,
        };

        try {
            return $check ? (bool) $check() : true;
        } catch (\Throwable $e) {
            return true;
        }
    }
}
