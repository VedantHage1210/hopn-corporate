@props(['lang' => 'en'])
@php
    $L = [
        'en' => ['name'=>'Full name','email'=>'Work email','company'=>'Organisation','role'=>'Role','optional'=>'(optional)','size'=>'Company size','industry'=>'Industry','industry_hint'=>'e.g. manufacturing, logistics, public sector','focus'=>'Focus area','message'=>'What problem should we solve?','start'=>'Desired start','budget'=>'Budget band','choose'=>'Please choose','brief'=>'Link to a brief or RFP','brief_hint'=>'Optional. A link to a deck, brief or call text. We do not accept file uploads.','agree'=>'I agree that HOPn processes my details to answer this request, as described in the','privacy'=>'privacy policy','submit'=>'Send project brief'],
        'de' => ['name'=>'Vollständiger Name','email'=>'Geschäftliche E-Mail','company'=>'Organisation','role'=>'Funktion','optional'=>'(optional)','size'=>'Unternehmensgröße','industry'=>'Branche','industry_hint'=>'z. B. Fertigung, Logistik, öffentlicher Sektor','focus'=>'Schwerpunkt','message'=>'Welches Problem sollen wir lösen?','start'=>'Gewünschter Start','budget'=>'Budgetrahmen','choose'=>'Bitte wählen','brief'=>'Link zu einem Briefing oder einer Ausschreibung','brief_hint'=>'Optional. Ein Link zu einer Präsentation, einem Briefing oder einem Ausschreibungstext. Datei-Uploads nehmen wir nicht an.','agree'=>'Ich bin damit einverstanden, dass HOPn meine Angaben zur Bearbeitung dieser Anfrage verarbeitet, wie in der','privacy'=>'Datenschutzerklärung','submit'=>'Projektbriefing senden'],
        'ar' => ['name'=>'الاسم الكامل','email'=>'البريد الإلكتروني للعمل','company'=>'المؤسسة','role'=>'المنصب','optional'=>'(اختياري)','size'=>'حجم الشركة','industry'=>'القطاع','industry_hint'=>'مثال: التصنيع، الخدمات اللوجستية، القطاع العام','focus'=>'مجال التركيز','message'=>'ما المشكلة التي ينبغي أن نحلها؟','start'=>'موعد البدء المطلوب','budget'=>'نطاق الميزانية','choose'=>'يرجى الاختيار','brief'=>'رابط لملخص المشروع أو طلب العروض','brief_hint'=>'اختياري. رابط لعرض تقديمي أو ملخص أو نص طلب العروض. لا نقبل رفع الملفات.','agree'=>'أوافق على أن تعالج HOPn بياناتي للرد على هذا الطلب، كما هو موضح في','privacy'=>'سياسة الخصوصية','submit'=>'إرسال ملخص المشروع'],
    ][in_array($lang, ['de','ar']) ? $lang : 'en'];
    $dir = $lang === 'ar' ? 'rtl' : 'ltr';
    $groups = [
        'company_size'  => \App\Models\FormOption::forGroup('company_size'),
        'focus_area'    => \App\Models\FormOption::forGroup('focus_area'),
        'desired_start' => \App\Models\FormOption::forGroup('desired_start'),
        'budget_band'   => \App\Models\FormOption::forGroup('budget_band'),
    ];
@endphp
<x-forms.sf-styles />
<form method="POST" action="{{ route('leads.project-brief', ['lang' => $lang]) }}" class="hopn-sf" dir="{{ $dir }}" novalidate>
    @csrf
    <x-turnstile />
    <input type="text" name="honeypot" value="" tabindex="-1" autocomplete="off" style="display:none" aria-hidden="true">
    <input type="hidden" name="utm_source" value="{{ request('utm_source') }}">
    <input type="hidden" name="utm_medium" value="{{ request('utm_medium') }}">
    <input type="hidden" name="utm_campaign" value="{{ request('utm_campaign') }}">

    @if(session('project_brief_status'))
        <div class="hopn-flash" role="status" style="padding:14px 18px; font-size:14.5px; line-height:1.5;">{{ session('project_brief_status') }}</div>
    @endif

    <div class="hopn-sf-row">
        <div>
            <label class="hopn-sf-label" for="pb-name">{{ $L['name'] }}</label>
            <input id="pb-name" type="text" name="name" value="{{ old('name') }}" required autocomplete="name">
            @error('name')<p class="hopn-sf-error">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="hopn-sf-label" for="pb-email">{{ $L['email'] }}</label>
            <input id="pb-email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email">
            @error('email')<p class="hopn-sf-error">{{ $message }}</p>@enderror
        </div>
    </div>

    <div class="hopn-sf-row">
        <div>
            <label class="hopn-sf-label" for="pb-company">{{ $L['company'] }}</label>
            <input id="pb-company" type="text" name="company" value="{{ old('company') }}" required autocomplete="organization">
            @error('company')<p class="hopn-sf-error">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="hopn-sf-label" for="pb-role">{{ $L['role'] }} <span class="hopn-sf-opt">{{ $L['optional'] }}</span></label>
            <input id="pb-role" type="text" name="role" value="{{ old('role') }}" autocomplete="organization-title">
            @error('role')<p class="hopn-sf-error">{{ $message }}</p>@enderror
        </div>
    </div>

    <div class="hopn-sf-row">
        <div>
            <label class="hopn-sf-label" for="pb-size">{{ $L['size'] }} <span class="hopn-sf-opt">{{ $L['optional'] }}</span></label>
            <select id="pb-size" name="company_size">
                <option value="">{{ $L['choose'] }}</option>
                @foreach($groups['company_size'] as $option)
                <option value="{{ $option->id }}" @selected((string) old('company_size') === (string) $option->id)>{{ $option->label($lang) }}</option>
                @endforeach
            </select>
            @error('company_size')<p class="hopn-sf-error">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="hopn-sf-label" for="pb-industry">{{ $L['industry'] }} <span class="hopn-sf-opt">{{ $L['optional'] }}</span></label>
            <input id="pb-industry" type="text" name="industry" value="{{ old('industry') }}" placeholder="{{ $L['industry_hint'] }}">
            @error('industry')<p class="hopn-sf-error">{{ $message }}</p>@enderror
        </div>
    </div>

    <div>
        <label class="hopn-sf-label" for="pb-focus">{{ $L['focus'] }}</label>
        <select id="pb-focus" name="focus_area" required>
            <option value="">{{ $L['choose'] }}</option>
            @foreach($groups['focus_area'] as $option)
            <option value="{{ $option->id }}" @selected((string) old('focus_area') === (string) $option->id)>{{ $option->label($lang) }}</option>
            @endforeach
        </select>
        @error('focus_area')<p class="hopn-sf-error">{{ $message }}</p>@enderror
    </div>

    <div>
        <label class="hopn-sf-label" for="pb-message">{{ $L['message'] }}</label>
        <textarea id="pb-message" name="message" rows="6" required>{{ old('message') }}</textarea>
        @error('message')<p class="hopn-sf-error">{{ $message }}</p>@enderror
    </div>

    <div class="hopn-sf-row">
        <div>
            <label class="hopn-sf-label" for="pb-start">{{ $L['start'] }}</label>
            <select id="pb-start" name="desired_start" required>
                <option value="">{{ $L['choose'] }}</option>
                @foreach($groups['desired_start'] as $option)
                <option value="{{ $option->id }}" @selected((string) old('desired_start') === (string) $option->id)>{{ $option->label($lang) }}</option>
                @endforeach
            </select>
            @error('desired_start')<p class="hopn-sf-error">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="hopn-sf-label" for="pb-budget">{{ $L['budget'] }}</label>
            <select id="pb-budget" name="budget_band" required>
                <option value="">{{ $L['choose'] }}</option>
                @foreach($groups['budget_band'] as $option)
                <option value="{{ $option->id }}" @selected((string) old('budget_band') === (string) $option->id)>{{ $option->label($lang) }}</option>
                @endforeach
            </select>
            @error('budget_band')<p class="hopn-sf-error">{{ $message }}</p>@enderror
        </div>
    </div>

    <div>
        <label class="hopn-sf-label" for="pb-brief">{{ $L['brief'] }} <span class="hopn-sf-opt">{{ $L['optional'] }}</span></label>
        <span class="hopn-sf-hint">{{ $L['brief_hint'] }}</span>
        <input id="pb-brief" type="url" name="brief_url" value="{{ old('brief_url') }}" placeholder="https://" dir="ltr">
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
