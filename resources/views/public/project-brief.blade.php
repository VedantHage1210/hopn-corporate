@php
    $T = [
        'en' => ['title'=>'Project brief','lead'=>'Tell us what you need. We store the brief, email a confirmation, and reply within five working days. Or book a call if you prefer to talk first.','h2'=>'Your brief','call'=>'Prefer a call instead?','book'=>'Book a call'],
        'de' => ['title'=>'Projektbriefing','lead'=>'Sagen Sie uns, was Sie benötigen. Wir speichern das Briefing, senden eine Bestätigung per E-Mail und antworten innerhalb von fünf Werktagen. Oder buchen Sie ein Gespräch, wenn Sie lieber zuerst sprechen möchten.','h2'=>'Ihr Briefing','call'=>'Lieber ein Gespräch?','book'=>'Gespräch buchen'],
        'ar' => ['title'=>'ملخص المشروع','lead'=>'أخبرنا بما تحتاجه. نحتفظ بالملخص ونرسل لك تأكيدًا بالبريد الإلكتروني ونرد خلال خمسة أيام عمل. أو احجز مكالمة إذا كنت تفضّل التحدث أولًا.','h2'=>'ملخص مشروعك','call'=>'تفضّل مكالمة بدلاً من ذلك؟','book'=>'احجز مكالمة'],
    ][in_array($lang, ['de','ar']) ? $lang : 'en'];
    $bookUrl = !empty($siteSettings['scheduling_url'] ?? null) ? $siteSettings['scheduling_url'] : null;
    $mail = $siteSettings['contact_email'] ?? 'info@hopn.eu';
@endphp
<x-layouts.public :title="$T['title']">
<section style="position:relative; overflow:hidden; background:#0A0F1E; padding:80px 0 70px;" @if($lang==='ar') dir="rtl" @endif>
    <div class="hopn-contours" aria-hidden="true"></div>
    <div class="container-shell hopn-enter" style="position:relative; z-index:10;">
        <h1 style="font-size:clamp(30px,5.2vw,56px); font-weight:800; color:white; line-height:1.12; margin:0 0 18px;">{{ $T['title'] }}</h1>
        <p style="font-size:17px; line-height:1.7; color:#CBD5E1; max-width:640px; margin:0;">{{ $T['lead'] }}</p>
    </div>
</section>

<x-forms.sf-styles />
<section id="project-brief-form" class="hopn-sf-section" style="scroll-margin-top:84px;" @if($lang==='ar') dir="rtl" @endif>
    <div class="container-shell">
        <div class="hopn-sf-grid">
            <div>
                <h2 class="hopn-sf-title">{{ $T['h2'] }}</h2>
                <p class="hopn-sf-text">
                    {{ $T['call'] }}
                    <a href="{{ $bookUrl ?: route('contact.index', ['lang'=>$lang]) }}" @if($bookUrl) target="_blank" rel="noopener noreferrer" @endif data-hopn-event="Book Call" style="font-weight:700; text-decoration:underline; text-underline-offset:3px;">{{ $T['book'] }}</a>
                </p>
                <p class="hopn-sf-mail"><a href="mailto:{{ $mail }}">{{ $mail }}</a></p>
            </div>
            <div>
                <x-forms.project-brief :lang="$lang" />
            </div>
        </div>
    </div>
</section>
</x-layouts.public>
