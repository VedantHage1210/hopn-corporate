@props(['lang' => 'en', 'serviceName' => null])
@php
    $T = [
        'en' => ['title'=>'Company service application','text'=>'For organisations only. Name your company, choose the services you need (consulting, outsourcing, hiring and more), and describe the requirements. Optional: link to a brief or RFP. We reply within five working days.'],
        'de' => ['title'=>'Unternehmensanfrage für Leistungen','text'=>'Nur für Organisationen. Nennen Sie Ihr Unternehmen, wählen Sie die benötigten Leistungen (Beratung, Outsourcing, Recruiting und mehr) und beschreiben Sie Ihre Anforderungen. Optional: Link zu einem Briefing oder einer Ausschreibung. Wir antworten innerhalb von fünf Werktagen.'],
        'ar' => ['title'=>'طلب خدمات للشركات','text'=>'للمؤسسات فقط. اذكر اسم شركتك، واختر الخدمات التي تحتاجها (استشارات، استعانة بمصادر خارجية، توظيف وغيرها)، وصف متطلباتك. اختياري: رابط لملخص المشروع أو طلب العروض. نرد خلال خمسة أيام عمل.'],
    ][in_array($lang, ['de','ar']) ? $lang : 'en'];
    $mail = $siteSettings['contact_email'] ?? 'info@hopn.eu';
@endphp
<x-forms.sf-styles />
<section id="service-form" class="hopn-sf-section" style="scroll-margin-top:84px; border-top:1px solid rgba(143,184,204,.22);" @if($lang==='ar') dir="rtl" @endif>
    <div class="container-shell">
        <div class="hopn-sf-grid">
            <div>
                <h2 class="hopn-sf-title">{{ $T['title'] }}</h2>
                <p class="hopn-sf-text">{{ $T['text'] }}</p>
                <p class="hopn-sf-mail"><a href="mailto:{{ $mail }}">{{ $mail }}</a></p>
            </div>
            <div>
                <x-forms.service-application :lang="$lang" :service-name="$serviceName" />
            </div>
        </div>
    </div>
</section>
