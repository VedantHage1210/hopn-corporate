@php
    $lang = request()->route('lang', app()->getLocale());
    $activeLang = $lang;

    try {
        $navServices = \App\Models\Service::where('is_published', true)->where('is_active', true)->get();
    } catch (\Throwable $e) {
        $navServices = collect();   // e.g. before the menu migration has run
    }
    // Solutions mega menu: Services / Technology / Talent and hiring (from the services, grouped in Admin -> Services).
    $solutionsColumns = $navServices->isNotEmpty() ? \App\Support\SolutionsMenu::columns($navServices, $lang) : [];
    $solutionsFlat = [];
    foreach ($solutionsColumns as $col) { $solutionsFlat = array_merge($solutionsFlat, $col['items']); }

    try {
        $navEvents = \App\Models\Event::where('is_published', true)->orderBy('date')->limit(5)->get();
    } catch (\Throwable $e) {
        $navEvents = collect();
    }
    try {
        $navPlatformApps = \App\Models\PlatformApp::visible()->orderBy('sort_order')->get();
    } catch (\Throwable $e) {
        $navPlatformApps = collect();
    }
    try {
        $navProducts = \App\Models\Product::where('is_published', true)->orderBy('id')->get();
    } catch (\Throwable $e) {
        $navProducts = collect();
    }

    // Ventures dropdown = published products only (by name), plus an "All products" link.
    $venturesItems = $navProducts->take(5)->map(fn ($p) => [
        'en'   => $p->title_en,
        'de'   => $p->title_de ?: $p->title_en,
        'ar'   => $p->title_ar ?: $p->title_en,
        'href' => route('products.show', ['lang' => $lang, 'slug' => $p->slug]),
    ])->values()->all();
    $venturesItems[] = ['en'=>'All ventures', 'de'=>'Alle Ventures', 'ar'=>'كل المشاريع', 'route'=>'products.index'];

    // Apps dropdown = app names, each opening its own detail page.
    $appsItems = $navPlatformApps->map(fn ($a) => [
        'en'   => $a->name_en,
        'de'   => $a->name_de ?: $a->name_en,
        'ar'   => $a->name_ar ?: $a->name_en,
        'href' => route('apps.show', ['lang' => $lang, 'slug' => $a->slug]),
    ])->values()->all();
    $appsItems[] = ['en'=>'All apps', 'de'=>'Alle Apps', 'ar'=>'كل التطبيقات', 'route'=>'apps.index'];

    // Events dropdown = event names, each opening its own detail page, then the full list.
    $eventsItems = $navEvents->map(fn ($e) => [
        'en'   => $e->title,
        'de'   => $e->title_de ?: $e->title,
        'ar'   => $e->title_ar ?: $e->title,
        'href' => route('events.show', ['lang' => $lang, 'event' => $e->url_key]),
    ])->values()->all();
    $eventsItems[] = ['en'=>'All events', 'de'=>'Alle Veranstaltungen', 'ar'=>'كل الفعاليات', 'route'=>'events.index'];

    $groups = [
        [
            'key'=>'solutions',
            'label_en'=>'Solutions', 'label_de'=>'Lösungen', 'label_ar'=>'الحلول',
            'columns'=>$solutionsColumns,
            'items'=>$solutionsFlat ?: [
                ['en'=>'Services Overview',        'de'=>'Leistungsübersicht',      'ar'=>'نظرة عامة على الخدمات',   'route'=>'services.index'],
                ['en'=>'Digital Twins',            'de'=>'Digitale Zwillinge',       'ar'=>'التوائم الرقمية',          'route'=>'digital-twins.index'],
                ['en'=>'Book an Expert',           'de'=>'Experten buchen',          'ar'=>'احجز خبيرًا',              'route'=>'consulting.index'],
                ['en'=>'Engineering as a Service', 'de'=>'Engineering als Service', 'ar'=>'الهندسة كخدمة',            'route'=>'engineering.index'],
                ['en'=>'Workshops & Training',     'de'=>'Workshops & Schulungen',   'ar'=>'ورش العمل والتدريب',      'route'=>'workshops.index'],
            ],
        ],
        [
            'key'=>'ventures',
            'label_en'=>'Ventures', 'label_de'=>'Venture', 'label_ar'=>'المشاريع',
            'items'=>$venturesItems,
        ],
        [
            'key'=>'apps',
            'label_en'=>'Apps', 'label_de'=>'Apps', 'label_ar'=>'التطبيقات',
            'items'=>$appsItems,
        ],
        [
            'key'=>'research',
            'label_en'=>'Research', 'label_de'=>'Forschung', 'label_ar'=>'البحث',
            'items'=>[
                ['en'=>'Research & Publications', 'de'=>'Forschung & Publikationen', 'ar'=>'البحث والمنشورات', 'route'=>'research.index'],
                ['en'=>'HOPn Labs',              'de'=>'HOPn Labs',                'ar'=>'مختبرات HOPn',     'route'=>'labs.index'],
                ['en'=>'Programs',               'de'=>'Programme',                 'ar'=>'البرامج',           'route'=>'programs.index'],
                ['en'=>'Industries',             'de'=>'Branchen',                  'ar'=>'القطاعات',         'route'=>'industries.index'],
                ['en'=>'Collaborate with us',    'de'=>'Mit uns zusammenarbeiten',  'ar'=>'تعاون معنا',       'route'=>'collaborate.show'],
            ],
        ],
        [
            'key'=>'events',
            'label_en'=>'Events', 'label_de'=>'Veranstaltungen', 'label_ar'=>'الفعاليات',
            'items'=>$eventsItems,
        ],
        [
            'key'=>'company',
            'label_en'=>'Company', 'label_de'=>'Unternehmen', 'label_ar'=>'الشركة',
            'items'=>[
                ['en'=>'About',    'de'=>'Über uns',   'ar'=>'من نحن',       'route'=>'about'],
                ['en'=>'Founder & Team', 'de'=>'Gründer & Team', 'ar'=>'المؤسس والفريق', 'route'=>'team.index'],
                ['en'=>'Startups',          'de'=>'Startups',            'ar'=>'الشركات الناشئة', 'route'=>'startups.index'],
                ['en'=>'Investors & Funds', 'de'=>'Investoren & Fonds',  'ar'=>'المستثمرون',      'route'=>'investors.index'],
                ['en'=>'Catalog',           'de'=>'Katalog',             'ar'=>'الكتالوج',        'route'=>'catalog.index'],
                ['en'=>'Newsroom', 'de'=>'Newsroom',   'ar'=>'غرفة الأخبار', 'route'=>'newsroom.index'],
                ['en'=>'Careers',  'de'=>'Karriere',   'ar'=>'وظائف',        'route'=>'careers.index'],
                ['en'=>'Contact',  'de'=>'Kontakt',    'ar'=>'تواصل معنا',   'route'=>'contact.index'],
                ['en'=>'Security & Trust', 'de'=>'Sicherheit & Vertrauen', 'ar'=>'الأمن والثقة', 'route'=>'legal.security'],
            ],
        ],
    ];

    // Admin-added header items (Navigation → Header, with a Dropdown Group
    // set) get appended to the matching dropdown's built-in list above —
    // additive only, nothing hardcoded is ever removed or replaced.
    $headerNavItems = \App\Models\NavigationItem::where('menu_location', 'header')
        ->whereNotNull('dropdown_group')
        ->where('visible_' . $lang, true)
        ->orderBy('sort_order')
        ->get();

    foreach ($groups as &$group) {
        $extra = $headerNavItems->where('dropdown_group', $group['key'])->map(function ($navItem) use ($lang) {
            return [
                'en'   => $navItem->label_en,
                'de'   => $navItem->label_de ?: $navItem->label_en,
                'ar'   => $navItem->label_ar ?: $navItem->label_en,
                'href' => $navItem->hrefFor($lang),
            ];
        })->values()->all();
        $group['items'] = array_merge($group['items'], $extra);
        if (!empty($group['columns']) && $extra) {
            $lastColumn = array_key_last($group['columns']);
            $group['columns'][$lastColumn]['items'] = array_merge($group['columns'][$lastColumn]['items'], $extra);
        }
    }
    unset($group);
@endphp

<style>

.hopn-nav-item { position:relative; }
.hopn-dropdown {
    position:absolute; top:100%; left:50%; transform:translateX(-50%);
    margin-top:0; padding:18px 8px 8px 8px; min-width:220px; background:#0D1425; border:1px solid rgba(255,255,255,0.09);
    border-radius:12px; box-shadow:0 8px 24px rgba(15,23,42,0.18);
    background-clip:padding-box;
    opacity:0; pointer-events:none; transition:opacity 0.15s ease, transform 0.15s ease;
    transform:translateX(-50%) translateY(4px); z-index:200;
}
.hopn-nav-item:hover .hopn-dropdown, .hopn-nav-item:focus-within .hopn-dropdown {
    opacity:1; pointer-events:all; transform:translateX(-50%) translateY(0);
}
.hopn-nav-item.hopn-nav-item--mega { position:static; }
.hopn-dropdown--mega { left:50%; top:100%; width:max-content; max-width:min(980px, 94vw); padding:20px 18px 14px; transform:translateX(-50%) translateY(4px); }
.hopn-nav-item:hover .hopn-dropdown--mega, .hopn-nav-item:focus-within .hopn-dropdown--mega { transform:translateX(-50%) translateY(0); }
html:root[data-theme] a.hx-headcta { align-items:center; gap:8px; padding:9px 16px; border-radius:10px; font-size:13px; font-weight:800; letter-spacing:.01em; white-space:nowrap; text-decoration:none !important; color:#FFFFFF !important; background:linear-gradient(135deg,#1D5C7B 0%,#1B7F99 55%,#245B78 100%) !important; border:1px solid rgba(255,255,255,.25); box-shadow:0 0 0 3px rgba(31,163,179,.20), 0 10px 20px -10px rgba(29,92,123,.8); transition:transform .3s cubic-bezier(.16,1,.3,1), box-shadow .3s; }
html:root[data-theme] a.hx-headcta svg { flex:none; transition:transform .3s; }
html:root[data-theme] a.hx-headcta:hover { transform:translateY(-2px); box-shadow:0 0 0 5px rgba(31,163,179,.28), 0 16px 26px -12px rgba(29,92,123,.9); }
html:root[data-theme] a.hx-headcta:hover svg { transform:translateX(4px); }
html:root[data-theme] a.hx-headcta:focus-visible { outline:3px solid #9FE0F2; outline-offset:3px; }
[dir="rtl"] a.hx-headcta svg { transform:scaleX(-1); }
[dir="rtl"] a.hx-headcta:hover svg { transform:scaleX(-1) translateX(4px); }
html:root[data-theme] a.hx-headcta--block { display:flex; justify-content:center; padding:12px 20px; font-size:14px; }
/* not enough room next to the menu on small laptops: the Project brief button steps aside (it stays in the footer) */
@media (min-width:1024px) and (max-width:1149px) { .hopn-nav-desktop.hx-headcta--brief { display:none !important; } }
@media (min-width:1024px) and (max-width:1299px) { html[lang="de"] .hopn-nav-desktop.hx-headcta--brief { display:none !important; } }
@media (prefers-reduced-motion: reduce) { html:root[data-theme] a.hx-headcta, html:root[data-theme] a.hx-headcta svg { transition:none; } html:root[data-theme] a.hx-headcta:hover, html:root[data-theme] a.hx-headcta:hover svg { transform:none; } }
.hopn-dropdown--mega::before { content:""; position:absolute; left:0; right:0; top:-26px; height:26px; }
.hopn-mega-grid { display:grid; gap:4px 28px; }
.hopn-dropdown a {
    display:flex; align-items:center; padding:9px 14px; border-radius:8px;
    color:#CBD5E1; font-size:13px; text-decoration:none; transition:all 0.15s; white-space:nowrap;
}
.hopn-dropdown a:hover { background:rgba(143,184,204,0.1); color:white; }
.hopn-dropdown-header {
    padding:6px 14px 10px; font-size:11px; font-weight:700; text-transform:uppercase;
    letter-spacing:0.1em; color:#64748B; border-bottom:1px solid rgba(255,255,255,0.06); margin-bottom:4px;
}
.hopn-trigger {
    display:inline-flex; align-items:center; gap:4px; padding:6px 10px; border-radius:6px;
    color:#CBD5E1; font-size:13px; font-weight:500; cursor:pointer;
    background:none; border:none; transition:all 0.15s; white-space:nowrap;
}
.hopn-trigger:hover, .hopn-nav-item:hover .hopn-trigger, .hopn-nav-item:focus-within .hopn-trigger { color:white; background:rgba(255,255,255,0.05); }
.hopn-trigger svg { transition:transform 0.2s; }
.hopn-nav-item:hover .hopn-trigger svg, .hopn-nav-item:focus-within .hopn-trigger svg { transform:rotate(180deg); }
.hopn-lang-item { display:block; padding:9px 14px; border-radius:8px; font-size:13px; font-weight:600; color:#CBD5E1; text-decoration:none; transition:all 0.15s; }
.hopn-lang-item:hover { background:rgba(143,184,204,0.1); color:white; }
.hopn-lang-item.active { background:rgba(143,184,204,0.15); color:#8FB8CC; }
</style>

<header x-data="{ open: false }" class="sticky top-0 z-50"
        style="background:#030712; border-bottom:1px solid rgba(255,255,255,0.06); transform:translateZ(0);">
    <div class="container-shell" style="display:flex; align-items:center; justify-content:space-between; height:60px;">

      {{-- Logo --}}
<a href="{{ route('home', ['lang'=>$lang]) }}"
   style="display:flex; align-items:center; gap:10px; text-decoration:none; flex-shrink:0;">
    <svg class="hopn-logo-spin" viewBox="0 0 40 40" width="34" height="34" aria-hidden="true" focusable="false" style="display:block; flex-shrink:0;">
        <path d="M20 5 L34.5 33 L5.5 33 Z" fill="none" stroke="#245B78" stroke-width="3" stroke-linejoin="round"/>
        <circle cx="20" cy="5" r="3.6" fill="#245B78"/>
        <circle cx="5.5" cy="33" r="3.6" fill="#245B78"/>
        <circle cx="34.5" cy="33" r="3.6" fill="#245B78"/>
    </svg>
    <span class="hopn-wordmark" style="font-size:19px; font-weight:900; color:white; letter-spacing:-0.5px;">HOPn</span>
</a>

        {{-- Desktop Nav --}}
        <nav class="hopn-nav-desktop hopn-nav-desktop-flex" aria-label="{{ $activeLang==='ar' ? 'التنقل الرئيسي' : ($activeLang==='de' ? 'Hauptnavigation' : 'Main navigation') }}" style="align-items:center; gap:2px;">
            @foreach($groups as $group)
            <div class="hopn-nav-item {{ !empty($group['columns']) ? 'hopn-nav-item--mega' : '' }}">
                <button class="hopn-trigger" type="button" aria-haspopup="true">
                    {{ $activeLang==='ar'?$group['label_ar']:($activeLang==='de'?$group['label_de']:$group['label_en']) }}
                    <svg style="width:13px;height:13px;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                @if(!empty($group['columns']))
                <div class="hopn-dropdown hopn-dropdown--mega">
                    <div class="hopn-mega-grid" style="grid-template-columns:repeat({{ count($group['columns']) }}, minmax(190px, max-content));">
                        @foreach($group['columns'] as $column)
                        <div>
                            <div class="hopn-dropdown-header">{{ $activeLang==='ar'?$column['title']['ar']:($activeLang==='de'?$column['title']['de']:$column['title']['en']) }}</div>
                            @foreach($column['items'] as $item)
                            <a href="{{ isset($item['href']) ? $item['href'] : route($item['route'], array_merge(['lang'=>$lang], $item['params'] ?? [])) }}">
                                {{ $activeLang==='ar'?$item['ar']:($activeLang==='de'?$item['de']:$item['en']) }}
                            </a>
                            @endforeach
                        </div>
                        @endforeach
                    </div>
                </div>
                @else
                <div class="hopn-dropdown">
                    <div class="hopn-dropdown-header">{{ $activeLang==='ar'?$group['label_ar']:($activeLang==='de'?$group['label_de']:$group['label_en']) }}</div>
                    @foreach($group['items'] as $item)
                    <a href="{{ isset($item['href']) ? $item['href'] : route($item['route'], array_merge(['lang'=>$lang], $item['params'] ?? [])) }}">
                        {{ $activeLang==='ar'?$item['ar']:($activeLang==='de'?$item['de']:$item['en']) }}
                    </a>
                    @endforeach
                </div>
                @endif
            </div>
            @endforeach
        </nav>

        {{-- Right --}}
        <div style="display:flex; align-items:center; gap:12px;">
            {{-- Language Dropdown --}}
            <div class="hopn-nav-desktop hopn-nav-desktop-block" x-data="{ langOpen:false }" @click.away="langOpen=false" style="position:relative;">
                <button type="button" @click="langOpen=!langOpen"
                        style="display:flex; align-items:center; gap:6px; border:1px solid rgba(255,255,255,0.1); border-radius:8px; padding:6px 10px; background:rgba(255,255,255,0.04); color:#CBD5E1; font-size:12px; font-weight:700; cursor:pointer;">
                    {{ strtoupper($activeLang) }}
                    <svg :class="langOpen ? 'rotate-180' : ''" style="width:10px;height:10px;transition:transform 0.2s;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="langOpen" x-transition style="display:none; position:absolute; top:calc(100% + 8px); right:0; min-width:130px; background:#0D1425; border:1px solid rgba(255,255,255,0.09); border-radius:12px; padding:6px; box-shadow:0 24px 48px rgba(0,0,0,0.6); z-index:210;">
                    @foreach(['en'=>'EN','de'=>'DE','ar'=>'AR'] as $code=>$label)
                    <a href="{{ url(preg_replace('#^/(en|de|ar)#','/'.$code,request()->getPathInfo())) }}"
                       class="hopn-lang-item {{ $activeLang===$code ? 'active' : '' }}">
                        {{ $label }}
                    </a>
                    @endforeach
                </div>
            </div>

            <button id="hopn-theme-toggle" type="button" class="hopn-theme-toggle inline-flex"
                    aria-label="Switch to light theme" title="Toggle theme">
                <svg class="theme-sun" aria-hidden="true" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="4"/><path stroke-linecap="round" d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3l1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3l1.42-1.42"/></svg>
                <svg class="theme-moon" aria-hidden="true" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M20.5 14.8A8.5 8.5 0 0 1 9.2 3.5 8.5 8.5 0 1 0 20.5 14.8Z"/></svg>
            </button>

            {{-- CTA --}}
            @php
                $bookUrl = !empty($siteSettings['scheduling_url'] ?? null) ? $siteSettings['scheduling_url'] : null;
                $bookLabel = $activeLang==='ar' ? 'احجز مكالمة' : ($activeLang==='de' ? 'Termin buchen' : 'Book a Call');
            @endphp
            @php
                $briefLabel = $activeLang==='ar' ? 'ملخص المشروع' : ($activeLang==='de' ? 'Projektbriefing' : 'Project brief');
            @endphp
            <a href="{{ $bookUrl ?: route('contact.index', ['lang'=>$lang]) }}"
               @if($bookUrl) target="_blank" rel="noopener noreferrer" @endif
               data-hopn-event="Book Call"
               class="hopn-nav-desktop hopn-nav-desktop-inline hx-headcta">
                {{ $bookLabel }}
                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
            <a href="{{ route('project-brief.show', ['lang'=>$lang]) }}"
               class="hopn-nav-desktop hopn-nav-desktop-inline hx-headcta hx-headcta--brief">
                {{ $briefLabel }}
                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>

            {{-- Mobile toggle --}}
            <button @click="open=!open" class="hopn-mobile-toggle" type="button"
                    :aria-expanded="open.toString()" aria-controls="hopn-mobile-menu"
                    :aria-label="open ? '{{ $activeLang==='ar' ? 'إغلاق القائمة' : ($activeLang==='de' ? 'Menü schließen' : 'Close menu') }}' : '{{ $activeLang==='ar' ? 'افتح القائمة' : ($activeLang==='de' ? 'Menü öffnen' : 'Open menu') }}'"
                    style="width:38px; height:38px; border-radius:8px; border:1px solid rgba(255,255,255,0.1); background:rgba(255,255,255,0.04); color:#CBD5E1; display:flex; align-items:center; justify-content:center; cursor:pointer;">
                <svg x-show="!open" aria-hidden="true" style="width:16px;height:16px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                <svg x-show="open" aria-hidden="true" style="width:16px;height:16px;display:none;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    </div>

    {{-- Mobile Menu --}}
    <div x-show="open" id="hopn-mobile-menu" class="hopn-mobile-menu"
         x-transition:enter="transition ease-out duration-150"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-100"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         style="display:none; border-top:1px solid rgba(255,255,255,0.06); background:rgba(3,7,18,0.98); max-height:80vh; overflow-y:auto;">
        <div class="container-shell" style="padding:16px; display:flex; flex-direction:column; gap:2px;">
            @foreach($groups as $group)
            <div x-data="{sub:false}">
                <button @click="sub=!sub"
                        style="width:100%; display:flex; align-items:center; justify-content:space-between; padding:12px 14px; border-radius:8px; color:#CBD5E1; font-size:14px; font-weight:600; background:none; border:none; cursor:pointer; text-align:left;"
                        onmouseover="this.style.background='rgba(255,255,255,0.04)'; this.style.color='white'"
                        onmouseout="this.style.background='transparent'">
                    {{ $activeLang==='ar'?$group['label_ar']:($activeLang==='de'?$group['label_de']:$group['label_en']) }}
                    <svg :class="sub?'rotate-180':''" style="width:14px;height:14px;transition:transform 0.2s;flex-shrink:0;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="sub" style="padding-left:20px;">
                    @php
                        // Mobile: Solutions shows only the first 5 services + an "All services" link (same pattern as Ventures).
                        $mobileItems = $group['items'];
                        if ($group['key'] === 'solutions') {
                            $mobileItems = array_values(array_filter($group['items'], fn ($i) => ($i['route'] ?? '') !== 'services.index'));
                            $mobileItems = array_slice($mobileItems, 0, 5);
                            $mobileItems[] = ['en'=>'All services', 'de'=>'Alle Leistungen', 'ar'=>'كل الخدمات', 'route'=>'services.index'];
                        }
                    @endphp
                    @foreach($mobileItems as $item)
                    <a href="{{ isset($item['href']) ? $item['href'] : route($item['route'], array_merge(['lang'=>$lang], $item['params'] ?? [])) }}"
                       style="display:block; padding:10px 14px; border-radius:8px; color:#CBD5E1; font-size:13px; text-decoration:none;"
                       onmouseover="this.style.color='white'; this.style.background='rgba(255,255,255,0.04)'"
                       onmouseout="this.style.color='#CBD5E1'; this.style.background='transparent'">
                        {{ $activeLang==='ar'?$item['ar']:($activeLang==='de'?$item['de']:$item['en']) }}
                    </a>
                    @endforeach
                </div>
            </div>
            @endforeach

            <a href="{{ $bookUrl ?: route('contact.index', ['lang'=>$lang]) }}"
               @if($bookUrl) target="_blank" rel="noopener noreferrer" @endif
               data-hopn-event="Book Call"
               class="hx-headcta hx-headcta--block" style="margin:12px 14px 4px;">
                {{ $bookLabel }}
                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
            <a href="{{ route('project-brief.show', ['lang'=>$lang]) }}"
               class="hx-headcta hx-headcta--block" style="margin:10px 14px 4px;">
                {{ $briefLabel }}
                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>

            <div x-data="{ mLangOpen:false }" style="padding:12px 14px; border-top:1px solid rgba(255,255,255,0.05); margin-top:8px;">
                <button type="button" @click="mLangOpen=!mLangOpen"
                        style="width:100%; display:flex; align-items:center; justify-content:space-between; background:none; border:none; cursor:pointer; padding:0; color:#CBD5E1; font-size:13px; font-weight:600;">
                    <span style="display:flex; align-items:center; gap:8px;">
                        <span style="font-size:12px; color:#94A3B8;">{{ $activeLang==='ar' ? 'اللغة:' : ($activeLang==='de' ? 'Sprache:' : 'Language:') }}</span>
                        <span style="color:white;">{{ strtoupper($activeLang) }}</span>
                    </span>
                    <svg :class="mLangOpen ? 'rotate-180' : ''" style="width:12px;height:12px;transition:transform 0.2s;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="mLangOpen" x-transition style="display:none; margin-top:8px; padding-left:4px;">
                    @foreach(['en'=>'EN','de'=>'DE','ar'=>'AR'] as $code=>$label)
                    <a href="{{ url(preg_replace('#^/(en|de|ar)#','/'.$code,request()->getPathInfo())) }}"
                       class="hopn-lang-item {{ $activeLang===$code ? 'active' : '' }}">
                        {{ $label }}
                    </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</header>