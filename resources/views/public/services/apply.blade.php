@php
    $titles = ['en'=>'Apply as a company','de'=>'Als Unternehmen bewerben','ar'=>'التقدم كشركة'];
    $leads  = [
        'en'=>'Tell us what your organisation needs. Choose the services, describe the requirements and we reply within five working days.',
        'de'=>'Sagen Sie uns, was Ihre Organisation benötigt. Wählen Sie die Leistungen, beschreiben Sie die Anforderungen, und wir antworten innerhalb von fünf Werktagen.',
        'ar'=>'أخبرنا بما تحتاجه مؤسستك. اختر الخدمات وصف المتطلبات وسنرد خلال خمسة أيام عمل.',
    ];
    $key = in_array($lang, ['de','ar']) ? $lang : 'en';
@endphp
<x-layouts.public :title="$titles[$key]">
<section style="position:relative; overflow:hidden; background:#0A0F1E; padding:80px 0 70px;" @if($lang==='ar') dir="rtl" @endif>
    <div class="hopn-contours" aria-hidden="true"></div>
    <div class="container-shell hopn-enter" style="position:relative; z-index:10;">
        <a href="{{ route('services.index', ['lang'=>$lang]) }}" class="hopn-link-accent" style="display:inline-flex; align-items:center; gap:6px; font-size:13px; color:#CBD5E1; text-decoration:none; margin-bottom:22px;">
            ← @if($lang==='ar') الخدمات @elseif($lang==='de') Leistungen @else Services @endif
        </a>
        <h1 style="font-size:clamp(28px,5vw,52px); font-weight:800; color:white; line-height:1.15; margin:0 0 18px;">{{ $titles[$key] }}</h1>
        <p style="font-size:17px; line-height:1.7; color:#CBD5E1; max-width:680px; margin:0;">{{ $leads[$key] }}</p>
    </div>
</section>
<x-service-application-section :lang="$lang" />
</x-layouts.public>
