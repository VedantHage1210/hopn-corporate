@php $lang = request()->route('lang', 'en'); @endphp
<x-layouts.public :title="$lang==='ar'?'القطاعات':($lang==='de'?'Branchen':'Industries')">

{{-- HERO --}}
<section style="position:relative; overflow:hidden; background:#030712; padding:80px 0 60px;">

    <div class="container-shell hopn-reveal" style="position:relative; z-index:10; text-align:center;">
        <h1 style="font-size:clamp(36px,6vw,72px); font-weight:900; color:white; line-height:1.05; letter-spacing:-2px; margin:0 auto 24px; max-width:900px;">
            @if($lang==='ar')
                <span style="color:white;">القطاعات</span>
                <span style="color:#8FB8CC;"> التي نخدمها</span>
            @elseif($lang==='de')
                <span style="color:white;">Branchen,</span>
                <span style="color:#8FB8CC;"> die wir bedienen</span>
            @else
                <span style="color:white;">Industries</span>
                <span style="color:#8FB8CC;"> We Serve</span>
            @endif
        </h1>
        <p style="font-size:clamp(16px,2vw,20px); color:#CBD5E1; max-width:600px; margin:0 auto; line-height:1.7;">
            @if($lang==='ar') HOPn يقدم حلول مبتكرة في الذكاء الاصطناعي والبيانات لمختلف القطاعات الصناعية.
            @elseif($lang==='de') HOPn liefert innovative KI- und Datenlösungen für verschiedene Branchen.
            @else HOPn delivers innovative AI, data, and digital solutions across key industries. @endif
        </p>
    </div>
</section>

{{-- INDUSTRIES GRID --}}
<section style="padding:60px 0 100px; background:#050A14;">
    <div class="container-shell">
        @if($industries->count() > 0)
        <div class="hopn-reveal" style="display:grid; grid-template-columns:repeat(auto-fill,minmax(300px,1fr)); gap:16px;">
            @php
                // Every card gets its own picture. If two industries use the same image (or one has none), the repeat gets a
                // matching illustration instead. The real fix is to upload a different image per industry in Admin -> Industries.
                $fallbackByWord = ['financ'=>'business','bank'=>'business','insur'=>'business','manufactur'=>'manufacturing','industr'=>'manufacturing',
                    'health'=>'health','life'=>'health','pharma'=>'health','automotive'=>'mobility','mobil'=>'mobility','transport'=>'mobility','logist'=>'mobility',
                    'energy'=>'energy','sustain'=>'energy','util'=>'energy','educat'=>'education','research'=>'research','universit'=>'education',
                    'tech'=>'ai','telecom'=>'ai','robot'=>'robotics','retail'=>'business','public'=>'consulting','government'=>'consulting'];
                $fallbackPool = ['business','manufacturing','health','mobility','energy','education','research','ai','robotics','lab','consulting','digital-twin','talent','startups'];
                $usedUrls = []; $usedFallbacks = []; $industryImage = [];
                foreach ($industries as $ind) {
                    $url = trim((string) $ind->image_url);
                    if ($url !== '' && !isset($usedUrls[$url])) { $usedUrls[$url] = true; $industryImage[$ind->id] = $url; }
                }
                foreach ($industries as $ind) {
                    if (isset($industryImage[$ind->id])) { continue; }
                    $haystack = strtolower($ind->slug . ' ' . $ind->name);
                    $pick = null;
                    foreach ($fallbackByWord as $word => $file) {
                        if (str_contains($haystack, $word) && !isset($usedFallbacks[$file])) { $pick = $file; break; }
                    }
                    if (!$pick) {
                        foreach ($fallbackPool as $file) { if (!isset($usedFallbacks[$file])) { $pick = $file; break; } }
                    }
                    $pick = $pick ?: 'business';
                    $usedFallbacks[$pick] = true;
                    $industryImage[$ind->id] = '/images/illustrations/' . $pick . '.svg';
                }
            @endphp
            @foreach($industries as $industry)
            @php $colors=['#8FB8CC','#8FB8CC','#8FB8CC','#8FB8CC','#8FB8CC','#8FB8CC']; $c=$colors[$loop->index%6]; @endphp
            <a href="{{ route('industries.show', ['lang'=>$lang,'slug'=>$industry->slug]) }}" class="hopn-lift-card"
               style="display:flex; flex-direction:column; border:1px solid rgba(255,255,255,0.06); background:#0A0F1E; border-radius:16px; padding:0; text-decoration:none; position:relative; overflow:hidden;">
                <div style="height:210px; overflow:hidden; background:#EEF3F5;">
                    <img loading="lazy" decoding="async" src="{{ $industryImage[$industry->id] }}" alt="{{ $industry->name }}" style="width:100%; height:100%; display:block; object-fit:cover;">
                </div>
                <div style="padding:28px; display:flex; flex-direction:column; flex:1;">
                <h3 style="font-size:20px; font-weight:700; color:white; line-height:1.3; margin:0 0 12px;">
                    @if($lang==='de'&&$industry->name_de) {{ $industry->name_de }}
                    @elseif($lang==='ar'&&$industry->name_ar) {{ $industry->name_ar }}
                    @else {{ $industry->name }} @endif
                </h3>
                <p style="font-size:13px; color:#CBD5E1; line-height:1.7; flex:1; margin-bottom:20px;">
                    @if($lang==='de'&&$industry->description_de) {{ Str::limit($industry->description_de,100) }}
                    @elseif($lang==='ar'&&$industry->description_ar) {{ Str::limit($industry->description_ar,100) }}
                    @else {{ Str::limit($industry->description,100) }} @endif
                </p>
                <span style="display:inline-flex; align-items:center; gap:6px; font-size:13px; font-weight:600; color:{{ $c }};">
                    @if($lang==='ar') اعرف المزيد @elseif($lang==='de') Mehr erfahren @else Learn More @endif
                    <svg style="width:14px;height:14px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </span>
                </div>
            </a>
            @endforeach
        </div>
        @else
        <div style="text-align:center; padding:80px; color:#64748B;">
            <h3 style="font-size:20px; font-weight:700; color:#94A3B8; margin-bottom:8px;">
                <x-coming-soon-text />
            </h3>
        </div>
        @endif
    </div>
</section>

{{-- CTA --}}
<section style="padding:80px 0; background:#030712; position:relative; overflow:hidden;">
    <div class="container-shell hopn-reveal" style="position:relative; z-index:10; text-align:center;">
        <h2 style="font-size:clamp(26px,4vw,48px); font-weight:800; color:white; letter-spacing:-1px; margin-bottom:16px;">
            @if($lang==='ar') هل تريد حلاً مخصصاً لقطاعك؟ @elseif($lang==='de') Maßgeschneiderte Lösung gewünscht? @else Looking for a Tailored Solution? @endif
        </h2>
        <p style="color:#CBD5E1; font-size:17px; max-width:500px; margin:0 auto 40px; line-height:1.7;">
            @if($lang==='ar') تواصل مع HOPn لمناقشة حل مخصص لقطاعك.
            @elseif($lang==='de') Kontaktieren Sie HOPn für eine branchenspezifische Lösung.
            @else Contact HOPn to discuss a tailored solution for your industry. @endif
        </p>
        <a href="{{ route('contact.index', ['lang'=>$lang]) }}" class="hopn-lift-btn"
           style="display:inline-flex; align-items:center; gap:8px; padding:16px 36px; border-radius:10px; background:#245B78; color:white; font-size:16px; font-weight:700; text-decoration:none;">
            @if($lang==='ar') تواصل معنا @elseif($lang==='de') Kontakt aufnehmen @else Contact HOPn @endif →
        </a>
    </div>
</section>

</x-layouts.public>
