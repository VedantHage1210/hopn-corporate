@php
    $fallbackTitle = ['en'=>'Collaborate with us','de'=>'Mit uns zusammenarbeiten','ar'=>'تعاون معنا'];
    $fallbackLead  = [
        'en'=>'Tell us who you are, which programmes matter, and what you want to explore together.',
        'de'=>'Sagen Sie uns, wer Sie sind, welche Programme für Sie wichtig sind und was Sie gemeinsam erkunden möchten.',
        'ar'=>'أخبرنا من أنت وما هي البرامج التي تهمك وما الذي تريد استكشافه معًا.',
    ];
    $key   = in_array($lang, ['de','ar']) ? $lang : 'en';
    $pick  = fn ($en, $de, $ar) => $lang === 'de' && $de ? $de : ($lang === 'ar' && $ar ? $ar : $en);
    $title = $page ? $pick($page->title, $page->title_de, $page->title_ar) : $fallbackTitle[$key];
    $lead  = $page ? $pick($page->excerpt, $page->excerpt_de, $page->excerpt_ar) : $fallbackLead[$key];
    $body  = $page ? $pick($page->content_en, $page->content_de, $page->content_ar) : null;
@endphp
<x-layouts.public :title="$title">
<section style="position:relative; overflow:hidden; background:#0A0F1E; padding:80px 0 70px;" @if($lang==='ar') dir="rtl" @endif>
    <div class="hopn-contours" aria-hidden="true"></div>
    <div class="container-shell hopn-enter" style="position:relative; z-index:10;">
        <span style="display:block; font-size:11px; font-weight:700; letter-spacing:.1em; text-transform:uppercase; color:#8FB8CC; margin-bottom:14px;">
            @if($lang==='ar') البحث @elseif($lang==='de') Forschung @else Research @endif
        </span>
        <h1 style="font-size:clamp(28px,5vw,52px); font-weight:800; color:white; line-height:1.15; margin:0 0 18px;">{{ $title }}</h1>
        @if($lead)<p style="font-size:17px; line-height:1.7; color:#CBD5E1; max-width:720px; margin:0;">{{ $lead }}</p>@endif
    </div>
</section>

@if($body)
<section style="padding:60px 0 0;" @if($lang==='ar') dir="rtl" @endif>
    <div class="container-shell">
        <x-doc-body variant="stack" :dir="$lang === 'ar' ? 'rtl' : 'ltr'" :body="$body" />
    </div>
</section>
@endif

<x-research-collaboration-section :lang="$lang" :programs="$programs" />
</x-layouts.public>
