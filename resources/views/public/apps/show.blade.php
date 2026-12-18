@php
    $lang = request()->route('lang', 'en');
    $name = $lang==='de' ? ($app->name_de ?: $app->name_en) : ($lang==='ar' ? ($app->name_ar ?: $app->name_en) : $app->name_en);
    $tagline = $lang==='de' ? ($app->tagline_de ?: $app->tagline_en) : ($lang==='ar' ? ($app->tagline_ar ?: $app->tagline_en) : $app->tagline_en);
    $extUrl = \App\Support\LinkGuard::external($app->external_url);
    if ($extUrl && preg_match('/\.(png|jpe?g|gif|webp|svg|avif)(\?.*)?$/i', $extUrl)) { $extUrl = null; }
    $description = $lang==='de' ? ($app->description_de ?: $app->description_en) : ($lang==='ar' ? ($app->description_ar ?: $app->description_en) : $app->description_en);
@endphp
<x-layouts.public :title="$name">
    <style>
        .hopn-app-hero-grid { display:grid; grid-template-columns:minmax(0,1.1fr) minmax(0,0.9fr); gap:56px; align-items:center; }
        .hopn-app-hero-grid.no-media { grid-template-columns:minmax(0,1fr); max-width:800px; }
        .hopn-hero-logo { width:100%; max-width:460px; aspect-ratio:4/3; margin-inline:auto; padding:28px; box-sizing:border-box; display:flex; align-items:center; justify-content:center; overflow:hidden; background:#FFFFFF; border:1px solid #D9D5C9; border-radius:20px; box-shadow:0 18px 40px -26px rgba(20,20,19,.35); }
        html[data-theme="dark"] .hopn-hero-logo { border-color:rgba(255,255,255,.22); box-shadow:0 18px 40px -22px rgba(0,0,0,.7); }
        .hopn-hero-logo img { display:block; width:auto; height:auto; max-width:100%; max-height:100%; object-fit:contain; border:0; border-radius:0; background:none; box-shadow:none; padding:0; }
        @media (max-width:860px) { .hopn-app-hero-grid { grid-template-columns:minmax(0,1fr); gap:32px; } }
    </style>
    <section style="background:#030712; padding:80px 0 80px;">
        <div class="container-shell hopn-app-hero-grid {{ $app->logo_url ? '' : 'no-media' }}" style="position:relative; z-index:10;">
            <div>
                <h1 style="font-size:clamp(30px,5vw,52px); font-weight:900; color:white; line-height:1.15; margin:0 0 16px;">{{ $name }}</h1>
                @if($tagline)<p style="color:#CBD5E1; font-size:17px; line-height:1.7; max-width:640px; margin:0 0 28px;">{{ $tagline }}</p>@endif
                <div style="display:flex; flex-wrap:wrap; gap:12px;">
                    @if($extUrl)
                    <a href="{{ $extUrl }}" target="_blank" rel="noopener"
                       style="display:inline-flex; align-items:center; padding:14px 32px; border-radius:10px; background:#245B78; color:white; font-weight:700; font-size:14px; text-decoration:none;">
                        {{ ($lang==='de' ? ($app->cta_label_de ?: $app->cta_label_en) : ($lang==='ar' ? ($app->cta_label_ar ?: $app->cta_label_en) : $app->cta_label_en)) ?: 'Open app' }} →
                    </a>
                    @endif
                    <a href="{{ route('contact.index', ['lang' => $lang]) }}" class="hopn-opacity-btn"
                       style="display:inline-flex; align-items:center; padding:14px 32px; border-radius:10px; background:#245B78; color:#FFFFFF; font-weight:700; font-size:14px; text-decoration:none;">
                        @if($lang === 'ar') تواصل معنا @elseif($lang === 'de') Kontakt @else Contact Us @endif
                    </a>
                </div>
            </div>
            @if($app->logo_url)
            <div class="hopn-app-hero-media hopn-hero-logo">
                <img data-hopn-contain="1" loading="lazy" decoding="async" src="{{ $app->logo_url }}" alt="{{ $name }}">
            </div>
            @endif
        </div>
    </section>

    @if($description)
    <section class="hopn-app-body" style="background:#030712; padding:64px 0 100px;">
        <div class="container-shell" @if($lang === 'ar') dir="rtl" @endif>
            <div style="max-width:1000px;">
                <x-doc-body :body="$description" />
            </div>
        </div>
    </section>
    @endif
</x-layouts.public>