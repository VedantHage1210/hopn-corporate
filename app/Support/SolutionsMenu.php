<?php

namespace App\Support;

/**
 * Builds the three-column "Solutions" mega menu (Services / Technology / Talent and hiring)
 * from the published services. Which column a service sits in, and its position, is set in
 * Admin -> Services (Menu column / Menu order).
 */
class SolutionsMenu
{
    public const COLUMNS = [
        'services'   => ['en' => 'Services',          'de' => 'Leistungen',           'ar' => 'الخدمات'],
        'technology' => ['en' => 'Technology',        'de' => 'Technologie',          'ar' => 'التكنولوجيا'],
        'talent'     => ['en' => 'Talent and hiring', 'de' => 'Talente & Recruiting', 'ar' => 'المواهب والتوظيف'],
    ];

    /**
     * @param iterable $services published + active services (needs ->name, ->slug, ->menu_group, ->menu_order)
     * @return array<int, array{key:string, title:array, items:array}>
     */
    public static function columns(iterable $services, string $lang): array
    {
        $list = [];
        foreach ($services as $service) {
            $list[] = $service;
        }
        usort($list, function ($a, $b) {
            $oa = ((int) ($a->menu_order ?? 0)) ?: 999;
            $ob = ((int) ($b->menu_order ?? 0)) ?: 999;
            return [$oa, $a->id ?? 0] <=> [$ob, $b->id ?? 0];
        });

        $cols = [];
        foreach (self::COLUMNS as $key => $title) {
            $cols[$key] = ['key' => $key, 'title' => $title, 'items' => []];
        }

        $hasApply = false;
        foreach ($list as $service) {
            $haystack = ($service->name ?? '') . ' ' . ($service->slug ?? '');
            // These names are standalone pages / the Collaborate page, added to the menu below. A service that carries one of
            // these names is not listed a second time; it stays reachable through "Services overview" (last item).
            if (preg_match('/research|digital[\s_-]*twin|workshop|training|book[\s_-]*(an?[\s_-]*)?expert|engineering[\s_-]*as[\s_-]*(a[\s_-]*)?service/i', $haystack)) {
                continue;
            }
            $group = isset($cols[$service->menu_group ?? '']) ? $service->menu_group : 'services';
            $cols[$group]['items'][] = [
                'en'   => $service->name,
                'de'   => $service->name_de ?: $service->name,
                'ar'   => $service->name_ar ?: $service->name,
                'href' => route('services.show', ['lang' => $lang, 'slug' => $service->slug]),
            ];
            if (preg_match('/apply/i', $haystack)) {
                $hasApply = true;
            }
        }

        if (!$hasApply) {
            $cols['talent']['items'][] = ['en' => 'Apply as a company', 'de' => 'Als Unternehmen bewerben', 'ar' => 'التقدم كشركة', 'route' => 'services.apply'];
        }
        $cols['technology']['items'][] = ['en' => 'Research collaborations', 'de' => 'Forschungskooperationen', 'ar' => 'التعاون البحثي', 'route' => 'collaborate.show'];
        $cols['services']['items'] = array_merge($cols['services']['items'], [
            ['en' => 'Digital Twins',            'de' => 'Digitale Zwillinge',       'ar' => 'التوائم الرقمية',     'route' => 'digital-twins.index'],
            ['en' => 'Book an Expert',           'de' => 'Experten buchen',          'ar' => 'احجز خبيرًا',         'route' => 'consulting.index'],
            ['en' => 'Engineering as a Service', 'de' => 'Engineering als Service', 'ar' => 'الهندسة كخدمة',       'route' => 'engineering.index'],
            ['en' => 'Workshops & Training',     'de' => 'Workshops & Schulungen',   'ar' => 'ورش العمل والتدريب', 'route' => 'workshops.index'],
        ]);
        $cols['services']['items'][]   = ['en' => 'Services overview', 'de' => 'Leistungsübersicht', 'ar' => 'نظرة عامة على الخدمات', 'route' => 'services.index'];

        return array_values(array_filter($cols, fn ($c) => count($c['items']) > 0));
    }
}
