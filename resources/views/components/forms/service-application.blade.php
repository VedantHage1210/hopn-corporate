@props(['lang' => 'en', 'serviceName' => null])
@php
    $L = [
        'en' => ['name'=>'Full name','email'=>'Work email','company'=>'Organisation','role'=>'Role','optional'=>'(optional)','needs'=>'What do you need?','message'=>'Describe your requirements','brief'=>'Link to a brief or RFP','brief_hint'=>'Optional. A link to a deck, brief or call text. We do not accept file uploads.','agree'=>'I agree that HOPn processes my details to answer this request, as described in the','privacy'=>'privacy policy','submit'=>'Submit company application'],
        'de' => ['name'=>'Vollständiger Name','email'=>'Geschäftliche E-Mail','company'=>'Organisation','role'=>'Funktion','optional'=>'(optional)','needs'=>'Was benötigen Sie?','message'=>'Beschreiben Sie Ihre Anforderungen','brief'=>'Link zu einem Briefing oder einer Ausschreibung','brief_hint'=>'Optional. Ein Link zu einer Präsentation, einem Briefing oder einem Ausschreibungstext. Datei-Uploads nehmen wir nicht an.','agree'=>'Ich bin damit einverstanden, dass HOPn meine Angaben zur Bearbeitung dieser Anfrage verarbeitet, wie in der','privacy'=>'Datenschutzerklärung','submit'=>'Unternehmensanfrage senden'],
        'ar' => ['name'=>'الاسم الكامل','email'=>'البريد الإلكتروني للعمل','company'=>'المؤسسة','role'=>'المنصب','optional'=>'(اختياري)','needs'=>'ما الذي تحتاجه؟','message'=>'صف متطلباتك','brief'=>'رابط لملخص المشروع أو طلب العروض','brief_hint'=>'اختياري. رابط لعرض تقديمي أو ملخص أو نص طلب العروض. لا نقبل رفع الملفات.','agree'=>'أوافق على أن تعالج HOPn بياناتي للرد على هذا الطلب، كما هو موضح في','privacy'=>'سياسة الخصوصية','submit'=>'إرسال طلب الشركة'],
    ][in_array($lang, ['de','ar']) ? $lang : 'en'];
    $options = \App\Models\FormOption::forGroup('service_need');
    $dir = $lang === 'ar' ? 'rtl' : 'ltr';
@endphp
<x-forms.sf-styles />
<form method="POST" action="{{ route('leads.service-application', ['lang' => $lang]) }}" class="hopn-sf" dir="{{ $dir }}" novalidate>
    @csrf
    <x-turnstile />
    <input type="text" name="honeypot" value="" tabindex="-1" autocomplete="off" style="display:none" aria-hidden="true">
    <input type="hidden" name="utm_source" value="{{ request('utm_source') }}">
    <input type="hidden" name="utm_medium" value="{{ request('utm_medium') }}">
    <input type="hidden" name="utm_campaign" value="{{ request('utm_campaign') }}">
    @if($serviceName)<input type="hidden" name="service_context" value="{{ $serviceName }}">@endif

    @if(session('service_application_status'))
        <div class="hopn-flash" role="status" style="padding:14px 18px; font-size:14.5px; line-height:1.5;">{{ session('service_application_status') }}</div>
    @endif

    <div class="hopn-sf-row">
        <div>
            <label class="hopn-sf-label" for="sa-name">{{ $L['name'] }}</label>
            <input id="sa-name" type="text" name="name" value="{{ old('name') }}" required autocomplete="name">
            @error('name')<p class="hopn-sf-error">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="hopn-sf-label" for="sa-email">{{ $L['email'] }}</label>
            <input id="sa-email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email">
            @error('email')<p class="hopn-sf-error">{{ $message }}</p>@enderror
        </div>
    </div>

    <div class="hopn-sf-row">
        <div>
            <label class="hopn-sf-label" for="sa-company">{{ $L['company'] }}</label>
            <input id="sa-company" type="text" name="company" value="{{ old('company') }}" required autocomplete="organization">
            @error('company')<p class="hopn-sf-error">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="hopn-sf-label" for="sa-role">{{ $L['role'] }} <span class="hopn-sf-opt">{{ $L['optional'] }}</span></label>
            <input id="sa-role" type="text" name="role" value="{{ old('role') }}" autocomplete="organization-title">
            @error('role')<p class="hopn-sf-error">{{ $message }}</p>@enderror
        </div>
    </div>

    @if($options->count())
    <fieldset>
        <legend class="hopn-sf-label">{{ $L['needs'] }}</legend>
        <div class="hopn-sf-checks">
            @foreach($options as $option)
            <label class="hopn-sf-check">
                <input type="checkbox" name="needs[]" value="{{ $option->id }}" @checked(in_array((string) $option->id, array_map('strval', (array) old('needs', []))))>
                <span>{{ $option->label($lang) }}</span>
            </label>
            @endforeach
        </div>
        @error('needs')<p class="hopn-sf-error">{{ $message }}</p>@enderror
    </fieldset>
    @endif

    <div>
        <label class="hopn-sf-label" for="sa-message">{{ $L['message'] }}</label>
        <textarea id="sa-message" name="message" rows="6" required>{{ old('message') }}</textarea>
        @error('message')<p class="hopn-sf-error">{{ $message }}</p>@enderror
    </div>

    <div>
        <label class="hopn-sf-label" for="sa-brief">{{ $L['brief'] }} <span class="hopn-sf-opt">{{ $L['optional'] }}</span></label>
        <span class="hopn-sf-hint">{{ $L['brief_hint'] }}</span>
        <input id="sa-brief" type="url" name="brief_url" value="{{ old('brief_url') }}" placeholder="https://" dir="ltr">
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
