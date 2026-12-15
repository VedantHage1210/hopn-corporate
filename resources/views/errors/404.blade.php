@php $lang = request()->route('lang', 'en'); @endphp
<!DOCTYPE html>
<html lang="{{ $lang }}" @if($lang === 'ar') dir="rtl" @endif>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>404 — @if($lang==='ar') الصفحة غير موجودة @elseif($lang==='de') Seite nicht gefunden @else Page Not Found @endif | HOPn</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @if($lang === 'ar')
    <link rel="stylesheet" href="/fonts/fonts.css">
    <style>* { font-family: 'Cairo', sans-serif !important; }</style>
    @else
    <link rel="stylesheet" href="/fonts/fonts.css">
    <style>* { font-family: 'Inter', sans-serif !important; }</style>
    @endif
    <style>
        .hopn-logo-spin { transform-origin:50% 50%; animation:hopn-logo-spin 6.4s linear infinite; }
        @keyframes hopn-logo-spin { from { transform:perspective(260px) rotateY(0deg); } to { transform:perspective(260px) rotateY(360deg); } }
        @media (prefers-reduced-motion: reduce) { .hopn-logo-spin { animation:none; } }
        body { margin:0; background:#030712; color:white; }
        .container { max-width:1200px; margin:0 auto; padding:0 24px; }
    </style>
</head>
<body>
    <div style="min-height:100vh; display:flex; flex-direction:column; align-items:center; justify-content:center; position:relative; overflow:hidden; background:#030712;">

        {{-- Background --}}

        <div style="position:relative; z-index:10; text-align:center; padding:40px 24px;">

            {{-- 404 Number --}}
            <div style="font-size:clamp(120px,20vw,200px); font-weight:900; line-height:1; letter-spacing:-8px; margin-bottom:0; color:#8FB8CC;">
                404
            </div>

            {{-- HOPn Logo --}}
            <div style="display:flex; align-items:center; justify-content:center; gap:10px; margin-bottom:32px;">
                <svg class="hopn-logo-spin" viewBox="0 0 40 40" width="38" height="38" aria-hidden="true" focusable="false" style="display:block; flex-shrink:0;">
                    <path d="M20 5 L34.5 33 L5.5 33 Z" fill="none" stroke="#8FB8CC" stroke-width="3" stroke-linejoin="round"/>
                    <circle cx="20" cy="5" r="3.6" fill="#8FB8CC"/>
                    <circle cx="5.5" cy="33" r="3.6" fill="#8FB8CC"/>
                    <circle cx="34.5" cy="33" r="3.6" fill="#8FB8CC"/>
                </svg>
                <span style="font-size:22px; font-weight:700; color:white;">HOPn</span>
            </div>

            <h1 style="font-size:clamp(24px,4vw,48px); font-weight:800; color:white; letter-spacing:-1px; margin-bottom:16px;">
                @if($lang==='ar') عذراً، الصفحة غير موجودة
                @elseif($lang==='de') Seite nicht gefunden
                @else Page Not Found @endif
            </h1>

            <p style="font-size:17px; color:#64748B; max-width:500px; margin:0 auto 48px; line-height:1.7;">
                @if($lang==='ar') الصفحة التي تبحث عنها غير موجودة أو تم نقلها.
                @elseif($lang==='de') Die gesuchte Seite existiert nicht oder wurde verschoben.
                @else The page you are looking for doesn't exist or has been moved. @endif
            </p>

            {{-- Actions --}}
            <div style="display:flex; flex-wrap:wrap; gap:14px; justify-content:center; margin-bottom:64px;">
                <a href="{{ url('/' . ($lang ?? 'en')) }}"
                   style="display:inline-flex; align-items:center; gap:8px; padding:14px 32px; border-radius:10px; background:#245B78; color:white; font-size:15px; font-weight:600; text-decoration:none; transition:all 0.2s;"
                   onmouseover="this.style.transform='translateY(-2px)'"
                   onmouseout="this.style.transform='translateY(0)'">
                    @if($lang==='ar') العودة للرئيسية @elseif($lang==='de') Zur Startseite @else Go Home @endif
                </a>
                <a href="{{ url('/' . ($lang ?? 'en') . '/contact') }}"
                   style="display:inline-flex; align-items:center; gap:8px; padding:14px 32px; border-radius:10px; border:1px solid rgba(255,255,255,0.12); background:rgba(255,255,255,0.04); color:white; font-size:15px; font-weight:600; text-decoration:none; transition:all 0.2s;"
                   onmouseover="this.style.background='rgba(255,255,255,0.08)'"
                   onmouseout="this.style.background='rgba(255,255,255,0.04)'">
                    @if($lang==='ar') تواصل معنا @elseif($lang==='de') Kontakt @else Contact Us @endif
                </a>
            </div>

            {{-- Quick Links --}}
            <div style="display:flex; flex-wrap:wrap; gap:12px; justify-content:center;">
                @foreach([
                    ['en'=>'Services','de'=>'Leistungen','ar'=>'الخدمات','url'=>'/services'],
                    ['en'=>'Products','de'=>'Produkte','ar'=>'المنتجات','url'=>'/products'],
                    ['en'=>'About','de'=>'Über Uns','ar'=>'من نحن','url'=>'/about'],
                    ['en'=>'Careers','de'=>'Karriere','ar'=>'وظائف','url'=>'/careers'],
                    ['en'=>'Events','de'=>'Events','ar'=>'الفعاليات','url'=>'/events'],
                ] as $link)
                <a href="{{ url('/' . ($lang ?? 'en') . $link['url']) }}"
                   style="padding:8px 16px; border-radius:8px; font-size:13px; font-weight:600; color:#475569; border:1px solid rgba(255,255,255,0.06); text-decoration:none; transition:all 0.2s;"
                   onmouseover="this.style.color='white'; this.style.borderColor='rgba(255,255,255,0.2)'"
                   onmouseout="this.style.color='#475569'; this.style.borderColor='rgba(255,255,255,0.06)'">
                    {{ $link[$lang ?? 'en'] ?? $link['en'] }}
                </a>
                @endforeach
            </div>
        </div>
    </div>
</body>
</html>
