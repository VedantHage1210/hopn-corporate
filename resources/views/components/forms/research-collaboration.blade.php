@props(['lang' => 'en', 'programs' => null])
@php
    $L = [
        'en' => ['name'=>'Full name','email'=>'Work email','company'=>'Organisation','role'=>'Role','country'=>'Country','website'=>'Website','website_hint'=>'For example https://example.com','optional'=>'(optional)','collab'=>'How would you like to collaborate?','programs'=>'Lab programmes of interest','message'=>'What should we explore together?','brief'=>'Link to a brief or RFP','brief_hint'=>'Optional. A link to a deck, brief or call text. We do not accept file uploads.','agree'=>'I agree that HOPn processes my details to answer this request, as described in the','privacy'=>'privacy policy','submit'=>'Send research proposal'],
        'de' => ['name'=>'Vollständiger Name','email'=>'Geschäftliche E-Mail','company'=>'Organisation','role'=>'Funktion','country'=>'Land','website'=>'Website','website_hint'=>'Zum Beispiel https://example.com','optional'=>'(optional)','collab'=>'Wie möchten Sie zusammenarbeiten?','programs'=>'Interessante Labor-Programme','message'=>'Was sollen wir gemeinsam erkunden?','brief'=>'Link zu einem Briefing oder einer Ausschreibung','brief_hint'=>'Optional. Ein Link zu einer Präsentation, einem Briefing oder einem Ausschreibungstext. Datei-Uploads nehmen wir nicht an.','agree'=>'Ich bin damit einverstanden, dass HOPn meine Angaben zur Bearbeitung dieser Anfrage verarbeitet, wie in der','privacy'=>'Datenschutzerklärung','submit'=>'Forschungsvorschlag senden'],
        'ar' => ['name'=>'الاسم الكامل','email'=>'البريد الإلكتروني للعمل','company'=>'المؤسسة','role'=>'المنصب','country'=>'الدولة','website'=>'الموقع الإلكتروني','website_hint'=>'مثال: https://example.com','optional'=>'(اختياري)','collab'=>'كيف تود التعاون؟','programs'=>'برامج المختبر محل الاهتمام','message'=>'ما الذي ينبغي أن نستكشفه معًا؟','brief'=>'رابط لملخص المشروع أو طلب العروض','brief_hint'=>'اختياري. رابط لعرض تقديمي أو ملخص أو نص طلب العروض. لا نقبل رفع الملفات.','agree'=>'أوافق على أن تعالج HOPn بياناتي للرد على هذا الطلب، كما هو موضح في','privacy'=>'سياسة الخصوصية','submit'=>'إرسال المقترح البحثي'],
    ][in_array($lang, ['de','ar']) ? $lang : 'en'];
    $options = \App\Models\FormOption::forGroup('collaboration');
    $programList = $programs ?? \App\Models\Program::where('is_published', true)->orderBy('id')->get();
    $dir = $lang === 'ar' ? 'rtl' : 'ltr';
    $progTitle = fn ($p) => $lang === 'de' && $p->title_de ? $p->title_de : ($lang === 'ar' && $p->title_ar ? $p->title_ar : $p->title_en);
@endphp
<x-forms.sf-styles />
<form method="POST" action="{{ route('leads.research-collaboration', ['lang' => $lang]) }}" class="hopn-sf" dir="{{ $dir }}" novalidate>
    @csrf
    <x-turnstile />
    <input type="text" name="honeypot" value="" tabindex="-1" autocomplete="off" style="display:none" aria-hidden="true">
    <input type="hidden" name="utm_source" value="{{ request('utm_source') }}">
    <input type="hidden" name="utm_medium" value="{{ request('utm_medium') }}">
    <input type="hidden" name="utm_campaign" value="{{ request('utm_campaign') }}">

    @if(session('research_collaboration_status'))
        <div class="hopn-flash" role="status" style="padding:14px 18px; font-size:14.5px; line-height:1.5;">{{ session('research_collaboration_status') }}</div>
    @endif

    <div class="hopn-sf-row">
        <div>
            <label class="hopn-sf-label" for="rc-name">{{ $L['name'] }}</label>
            <input id="rc-name" type="text" name="name" value="{{ old('name') }}" required autocomplete="name">
            @error('name')<p class="hopn-sf-error">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="hopn-sf-label" for="rc-email">{{ $L['email'] }}</label>
            <input id="rc-email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email">
            @error('email')<p class="hopn-sf-error">{{ $message }}</p>@enderror
        </div>
    </div>

    <div class="hopn-sf-row">
        <div>
            <label class="hopn-sf-label" for="rc-company">{{ $L['company'] }}</label>
            <input id="rc-company" type="text" name="company" value="{{ old('company') }}" required autocomplete="organization">
            @error('company')<p class="hopn-sf-error">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="hopn-sf-label" for="rc-role">{{ $L['role'] }} <span class="hopn-sf-opt">{{ $L['optional'] }}</span></label>
            <input id="rc-role" type="text" name="role" value="{{ old('role') }}" autocomplete="organization-title">
            @error('role')<p class="hopn-sf-error">{{ $message }}</p>@enderror
        </div>
    </div>

    <div class="hopn-sf-row">
        <div>
            <label class="hopn-sf-label" for="rc-country">{{ $L['country'] }} <span class="hopn-sf-opt">{{ $L['optional'] }}</span></label>
            <input id="rc-country" type="text" name="country" value="{{ old('country') }}" autocomplete="country-name">
            @error('country')<p class="hopn-sf-error">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="hopn-sf-label" for="rc-website">{{ $L['website'] }} <span class="hopn-sf-opt">{{ $L['optional'] }}</span></label>
            <span class="hopn-sf-hint">{{ $L['website_hint'] }}</span>
            <input id="rc-website" type="url" name="website" value="{{ old('website') }}" placeholder="https://" dir="ltr">
            @error('website')<p class="hopn-sf-error">{{ $message }}</p>@enderror
        </div>
    </div>

    @if($options->count())
    <fieldset>
        <legend class="hopn-sf-label">{{ $L['collab'] }}</legend>
        <div class="hopn-sf-checks">
            @foreach($options as $option)
            <label class="hopn-sf-check">
                <input type="checkbox" name="collaboration[]" value="{{ $option->id }}" @checked(in_array((string) $option->id, array_map('strval', (array) old('collaboration', []))))>
                <span>{{ $option->label($lang) }}</span>
            </label>
            @endforeach
        </div>
        @error('collaboration')<p class="hopn-sf-error">{{ $message }}</p>@enderror
    </fieldset>
    @endif

    @if($programList->count())
    <fieldset>
        <legend class="hopn-sf-label">{{ $L['programs'] }} <span class="hopn-sf-opt">{{ $L['optional'] }}</span></legend>
        <div class="hopn-sf-checks">
            @foreach($programList as $program)
            <label class="hopn-sf-check">
                <input type="checkbox" name="programs[]" value="{{ $program->id }}" @checked(in_array((string) $program->id, array_map('strval', (array) old('programs', []))))>
                <span>{{ $progTitle($program) }}</span>
            </label>
            @endforeach
        </div>
        @error('programs')<p class="hopn-sf-error">{{ $message }}</p>@enderror
    </fieldset>
    @endif

    <div>
        <label class="hopn-sf-label" for="rc-message">{{ $L['message'] }}</label>
        <textarea id="rc-message" name="message" rows="6" required>{{ old('message') }}</textarea>
        @error('message')<p class="hopn-sf-error">{{ $message }}</p>@enderror
    </div>

    <div>
        <label class="hopn-sf-label" for="rc-brief">{{ $L['brief'] }} <span class="hopn-sf-opt">{{ $L['optional'] }}</span></label>
        <span class="hopn-sf-hint">{{ $L['brief_hint'] }}</span>
        <input id="rc-brief" type="url" name="brief_url" value="{{ old('brief_url') }}" placeholder="https://" dir="ltr">
        @error('brief_url')<p class="hopn-sf-error">{{ $message }}</p>@enderror
    </div>

    <div>
        <label class="hopn-sf-consent">
            <input type="checkbox" name="gdpr" value="1" required @checked(old('gdpr'))>
            <span>{{ $L['agree'] }} <a href="{{ route('legal.privacy', ['lang' => $lang]) }}" target="_blank" rel="noopener">{{ $L['privacy'] }}</a>{{ $lang === 'de' ? ' beschrieben.' : '.' }}</span>
        </label>
        @error('gdpr')<p class="hopn-sf-error">{{ $message }}</p>@enderror
    </div>

    <button type="submit" class="hopn-sf-submit" style="background:#245B78; color:#FFFFFF;">{{ $L['submit'] }}</button>
</form>
