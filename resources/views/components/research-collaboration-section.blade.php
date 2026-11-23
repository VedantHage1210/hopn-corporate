@props(['lang' => 'en', 'programs' => null])
@php
    $T = [
        'en' => ['eyebrow'=>'Collaborate on research','title'=>'Company research collaboration','text'=>'Choose how you would like to work with us and which lab programmes matter to you. We only list partners that have agreed in writing.','write'=>'Or write to'],
        'de' => ['eyebrow'=>'Forschungskooperation','title'=>'Forschungskooperation für Unternehmen','text'=>'Wählen Sie, wie Sie mit uns zusammenarbeiten möchten und welche Labor-Programme für Sie wichtig sind. Wir nennen nur Partner, die schriftlich zugestimmt haben.','write'=>'Oder schreiben Sie an'],
        'ar' => ['eyebrow'=>'التعاون في البحث','title'=>'التعاون البحثي للشركات','text'=>'اختر كيف تود العمل معنا وما هي برامج المختبر التي تهمك. نذكر فقط الشركاء الذين وافقوا كتابيًا.','write'=>'أو راسلنا على'],
    ][in_array($lang, ['de','ar']) ? $lang : 'en'];
    $mail = $siteSettings['contact_email'] ?? 'info@hopn.eu';
@endphp
<x-forms.sf-styles />
<section id="collab-form" class="hopn-sf-section" style="scroll-margin-top:84px;" @if($lang==='ar') dir="rtl" @endif>
    <div class="container-shell">
        <div class="hopn-sf-grid">
            <div>
                <span class="hopn-sf-eyebrow">{{ $T['eyebrow'] }}</span>
                <h2 class="hopn-sf-title">{{ $T['title'] }}</h2>
                <p class="hopn-sf-text">{{ $T['text'] }}</p>
                <p class="hopn-sf-mail">{{ $T['write'] }} <a href="mailto:{{ $mail }}">{{ $mail }}</a></p>
            </div>
            <div>
                <x-forms.research-collaboration :lang="$lang" :programs="$programs" />
            </div>
        </div>
    </div>
</section>
