<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Http\Request;

/**
 * php artisan site:check-links [--lang=en] [--base=https://hopn.eu]
 *
 * Opens every public page of this site internally (static pages, one page per published
 * service / product / program / industry / ..., and every link added in Admin -> Navigation)
 * and lists the ones that do not return a normal page. Use it on the live server to find 404s.
 */
class CheckSiteLinks extends Command
{
    protected $signature = 'site:check-links {--lang=en : en, de or ar}';
    protected $description = 'Open all public pages and navigation links and report the ones that fail (404, 500).';

    public function handle(): int
    {
        $lang = in_array($this->option('lang'), ['en', 'de', 'ar'], true) ? $this->option('lang') : 'en';
        $urls = [];
        $pre = $lang === 'en' ? '' : '/' . $lang;

        foreach (['', '/about', '/team', '/services', '/apply-as-a-company', '/collaborate', '/project-brief', '/catalog', '/programs',
                  '/products', '/case-studies', '/apps', '/events', '/industries', '/innovation', '/insights', '/newsroom', '/investors',
                  '/startups', '/partners', '/careers', '/contact', '/research', '/labs', '/consulting', '/engineering', '/digital-twins',
                  '/training', '/workshops', '/legal/impressum', '/legal/privacy-policy', '/legal/cookie-policy', '/security'] as $p) {
            $urls[($pre . $p) ?: '/'] = 'static page';
        }

        $add = function (string $label, string $model, string $segment, string $column = 'slug', array $where = ['is_published' => true]) use (&$urls, $pre) {
            try {
                if (!class_exists($model)) { return; }
                foreach ($model::query()->where($where)->pluck($column) as $value) {
                    if ($value) { $urls["{$pre}/{$segment}/{$value}"] = $label; }
                }
            } catch (\Throwable $e) {
                $this->warn("skipped {$label}: " . $e->getMessage());
            }
        };

        $add('service',           \App\Models\Service::class,          'services');
        $add('product',           \App\Models\Product::class,          'products');
        $add('program',           \App\Models\Program::class,          'programs');
        $add('industry',          \App\Models\Industry::class,         'industries');
        $add('innovation domain', \App\Models\InnovationDomain::class, 'innovation');
        $add('case study',        \App\Models\CaseStudy::class,        'case-studies');
        try {
            foreach (\App\Models\Page::published()->pluck('slug') as $value) {
                if ($value) { $urls["{$pre}/page/{$value}"] = 'page'; }
            }
        } catch (\Throwable $e) {
            $this->warn('skipped page: ' . $e->getMessage());
        }

        try {
            foreach (\App\Models\NavigationItem::query()->get() as $item) {
                $href = $item->hrefFor($lang);
                if (str_starts_with($href, '/')) {
                    $urls[strtok($href, '?#')] = 'navigation link "' . ($item->label_en ?? $item->id) . '"';
                }
            }
        } catch (\Throwable $e) {
            $this->warn('skipped navigation items: ' . $e->getMessage());
        }

        // Buttons on the solution pages (Digital Twins, Engineering as a Service, ...): report addresses that lead nowhere.
        try {
            foreach (\App\Models\SolutionPage::query()->get() as $sp) {
                foreach (['cta1_url', 'cta2_url', 'final_cta1_url', 'final_cta2_url'] as $field) {
                    $typed = trim((string) $sp->{$field});
                    if ($typed === '' || preg_match('#^(https?:)?//|^(mailto|tel):#i', $typed)) { continue; }
                    $resolved = \App\Support\LinkGuard::internal($typed, $lang, 'contact.index');
                    $path = parse_url($resolved, PHP_URL_PATH) ?: '/';
                    $typedPath = '/' . ltrim(preg_replace('#^/(en|de|ar)(?=/|$)#', '', parse_url($typed, PHP_URL_PATH) ?: $typed), '/');
                    if (rtrim($path, '/') !== rtrim(($lang === 'en' ? '' : '/' . $lang) . $typedPath, '/')) {
                        $this->warn("Solution page '{$sp->slug}' → {$field} = {$typed} does not lead to a page. The site now sends visitors to {$path} instead; fix the address in Admin → Solution pages.");
                    }
                }
            }
        } catch (\Throwable $e) {
            $this->warn('skipped solution page buttons: ' . $e->getMessage());
        }

        $bad = 0;
        foreach ($urls as $url => $label) {
            try {
                $response = app()->handle(Request::create($url, 'GET'));
                $code = $response->getStatusCode();
            } catch (\Throwable $e) {
                $code = 500;
            }
            if ($code >= 400) {
                $bad++;
                $this->line(sprintf('<fg=red>%d</>  %s   (%s)', $code, $url, $label));
            }
        }

        $this->newLine();
        $this->info(count($urls) . " pages checked, {$bad} problem(s).");
        return $bad ? self::FAILURE : self::SUCCESS;
    }
}
