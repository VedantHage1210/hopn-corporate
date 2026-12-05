<?php

namespace Database\Seeders;

use App\Models\Industry;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Adds / updates the HOPn industries (EN + DE + AR): description, challenges, solutions, use cases.
 *
 * Safe to run more than once: each industry is matched by its slug
 * (slug = Str::slug(English name), exactly what the admin form creates), so nothing is duplicated.
 * A field is only written when it is EMPTY, or still holds the short text of the first seeder version.
 * Anything someone typed in the admin panel is never overwritten.
 *
 * Run:  php artisan db:seed --class=IndustriesSeeder
 * Live: php artisan db:seed --class=IndustriesSeeder --force
 *
 * Industries 1-6 are complete. The last 6 only have names and are saved as NOT published,
 * so no half-empty page goes live. Fill their text in the admin panel and tick "Published".
 */
class IndustriesSeeder extends Seeder
{
    public function run(): void
    {
        // Short descriptions written by the first version of this seeder - safe to replace.
        $legacy = [
            'Helping financial institutions operate in regulated markets with AI governance, RegTech platforms and secure digital banking infrastructure.',
            'Wir unterstützen Finanzinstitute in regulierten Märkten mit KI-Governance, RegTech-Plattformen und sicherer digitaler Banking-Infrastruktur.',
            'ندعم المؤسسات المالية في الأسواق الخاضعة للتنظيم من خلال حوكمة الذكاء الاصطناعي ومنصات التقنية التنظيمية (RegTech) وبنية تحتية مصرفية رقمية آمنة.',
            'Improving production across sites with digital twins, IoT integration and predictive maintenance.',
            'Wir optimieren die Produktion standortübergreifend mit Digitalen Zwillingen, IoT-Integration und vorausschauender Wartung.',
            'نحسّن الإنتاج عبر مواقع متعددة باستخدام التوائم الرقمية وتكامل إنترنت الأشياء والصيانة التنبؤية.',
            'Using AI responsibly in healthcare through governance frameworks, research partnerships and compliance tooling.',
            'Verantwortungsvoller KI-Einsatz im Gesundheitswesen durch Governance-Rahmenwerke, Forschungspartnerschaften und Compliance-Werkzeuge.',
            'نطبّق الذكاء الاصطناعي بمسؤولية في الرعاية الصحية عبر أطر الحوكمة والشراكات البحثية وأدوات الامتثال.',
            'Driving mobility innovation with digital twins, connected vehicle platforms and corporate venturing programs.',
            'Wir treiben Mobilitätsinnovationen voran – mit Digitalen Zwillingen, Plattformen für vernetzte Fahrzeuge und Corporate-Venturing-Programmen.',
            'ندفع الابتكار في مجال التنقل عبر التوائم الرقمية ومنصات المركبات المتصلة وبرامج الاستثمار المؤسسي في الشركات الناشئة.',
            'Building sustainable energy systems with smart infrastructure, grid optimization and green technology innovation.',
            'Wir gestalten nachhaltige Energiesysteme mit intelligenter Infrastruktur, Netzoptimierung und Innovationen in Grüntechnologien.',
            'نبني أنظمة طاقة مستدامة عبر البنية التحتية الذكية وتحسين الشبكات والابتكار في التقنيات الخضراء.',
            'Connecting academia and industry through the EduBridge platform, research partnerships and applied learning programs.',
            'Wir verbinden Hochschulen und Wirtschaft über die EduBridge-Plattform, Forschungspartnerschaften und anwendungsorientierte Lernprogramme.',
            'نربط الأوساط الأكاديمية بالصناعة عبر منصة EduBridge والشراكات البحثية وبرامج التعلّم التطبيقي.',
        ];

        $industries = [
        [
            'name' => 'Financial Services',
            'name_de' => 'Finanzdienstleistungen',
            'name_ar' => 'الخدمات المالية',
            'description' => <<<'TXT'
We help banks, insurers and fintechs operate in tightly regulated markets. Our work combines AI governance, RegTech platforms and secure digital banking infrastructure, so teams can innovate faster without losing control of risk and compliance.
TXT,
            'description_de' => <<<'TXT'
Wir unterstützen Banken, Versicherer und Fintechs in streng regulierten Märkten. Unsere Arbeit verbindet KI-Governance, RegTech-Plattformen und sichere digitale Banking-Infrastruktur, damit Teams schneller innovieren können, ohne Risiko und Compliance aus dem Blick zu verlieren.
TXT,
            'description_ar' => <<<'TXT'
نساعد البنوك وشركات التأمين والشركات المالية الناشئة على العمل في أسواق شديدة التنظيم. يجمع عملنا بين حوكمة الذكاء الاصطناعي ومنصات التقنية التنظيمية (RegTech) وبنية تحتية مصرفية رقمية آمنة، لتتمكن الفرق من الابتكار بسرعة أكبر دون فقدان السيطرة على المخاطر والامتثال.
TXT,
            'challenges' => <<<'TXT'
Financial institutions must innovate while meeting some of the strictest regulatory requirements in any sector.

## Growing regulatory pressure
Rules such as DORA, GDPR and the EU AI Act demand clear evidence, documentation and accountability.

## Risk in AI adoption
Models used for credit, fraud or advice need to be explainable, monitored and auditable.

## Legacy systems
Older core banking platforms make it slow and costly to launch new digital services.
TXT,
            'challenges_de' => <<<'TXT'
Finanzinstitute müssen innovieren und gleichzeitig einige der strengsten regulatorischen Anforderungen aller Branchen erfüllen.

## Wachsender regulatorischer Druck
Vorgaben wie DORA, DSGVO und der EU AI Act verlangen klare Nachweise, Dokumentation und Verantwortlichkeit.

## Risiken beim KI-Einsatz
Modelle für Kredit, Betrugserkennung oder Beratung müssen erklärbar, überwacht und prüfbar sein.

## Altsysteme
Ältere Kernbanksysteme machen die Einführung neuer digitaler Services langsam und teuer.
TXT,
            'challenges_ar' => <<<'TXT'
يتعيّن على المؤسسات المالية أن تبتكر مع الالتزام بواحدة من أكثر المتطلبات التنظيمية صرامة بين القطاعات.

## ضغط تنظيمي متزايد
تتطلب لوائح مثل DORA واللائحة العامة لحماية البيانات (GDPR) وقانون الذكاء الاصطناعي الأوروبي أدلة واضحة وتوثيقاً ومساءلة.

## مخاطر اعتماد الذكاء الاصطناعي
يجب أن تكون النماذج المستخدمة في الائتمان وكشف الاحتيال والاستشارات قابلة للتفسير والمراقبة والتدقيق.

## الأنظمة القديمة
تجعل منصات الخدمات المصرفية الأساسية القديمة إطلاق الخدمات الرقمية الجديدة بطيئاً ومكلفاً.
TXT,
            'solutions' => <<<'TXT'
HOPn brings governance, platforms and engineering together so new financial services can go live safely.

## AI governance frameworks
Policies, model inventories and monitoring that make AI systems explainable and audit-ready.

## RegTech platforms
Automated compliance checks and reporting that reduce manual effort and review time.

## Secure digital banking infrastructure
Modern, API-based foundations that connect with existing core systems.
TXT,
            'solutions_de' => <<<'TXT'
HOPn verbindet Governance, Plattformen und Engineering, damit neue Finanzdienstleistungen sicher live gehen können.

## KI-Governance-Rahmenwerke
Richtlinien, Modellinventare und Monitoring, die KI-Systeme erklärbar und auditfähig machen.

## RegTech-Plattformen
Automatisierte Compliance-Prüfungen und Berichte, die manuellen Aufwand und Prüfzeiten reduzieren.

## Sichere digitale Banking-Infrastruktur
Moderne, API-basierte Grundlagen, die sich mit bestehenden Kernsystemen verbinden.
TXT,
            'solutions_ar' => <<<'TXT'
تجمع HOPn بين الحوكمة والمنصات والهندسة لتُطلق الخدمات المالية الجديدة بأمان.

## أطر حوكمة الذكاء الاصطناعي
سياسات وسجلات للنماذج ومراقبة تجعل أنظمة الذكاء الاصطناعي قابلة للتفسير وجاهزة للتدقيق.

## منصات التقنية التنظيمية (RegTech)
فحوصات امتثال وتقارير آلية تقلل الجهد اليدوي ووقت المراجعة.

## بنية تحتية مصرفية رقمية آمنة
أسس حديثة قائمة على واجهات برمجية (API) تتكامل مع الأنظمة الأساسية القائمة.
TXT,
            'use_cases' => "RegTech compliance\nAI model governance\nDigital banking platforms",
            'use_cases_de' => "RegTech-Compliance\nGovernance von KI-Modellen\nDigitale Banking-Plattformen",
            'use_cases_ar' => "الامتثال بالتقنية التنظيمية (RegTech)\nحوكمة نماذج الذكاء الاصطناعي\nمنصات الخدمات المصرفية الرقمية",
            'is_published' => true,
        ],
        [
            'name' => 'Manufacturing',
            'name_de' => 'Fertigung',
            'name_ar' => 'التصنيع',
            'description' => <<<'TXT'
We help manufacturers run production more efficiently across plants and regions. Digital twins, IoT integration and predictive maintenance turn machine and process data into decisions that reduce downtime and waste.
TXT,
            'description_de' => <<<'TXT'
Wir helfen Fertigungsunternehmen, die Produktion über Werke und Regionen hinweg effizienter zu steuern. Digitale Zwillinge, IoT-Integration und vorausschauende Wartung machen aus Maschinen- und Prozessdaten Entscheidungen, die Stillstand und Verschwendung verringern.
TXT,
            'description_ar' => <<<'TXT'
نساعد شركات التصنيع على إدارة الإنتاج بكفاءة أعلى عبر المصانع والمناطق. تحوّل التوائم الرقمية وتكامل إنترنت الأشياء والصيانة التنبؤية بيانات الآلات والعمليات إلى قرارات تقلل التوقف والهدر.
TXT,
            'challenges' => <<<'TXT'
Manufacturers face rising complexity, cost pressure and expectations for resilient, sustainable operations.

## Unplanned downtime
Equipment failures stop production and are expensive to fix when they are only found after the fact.

## Disconnected data
Machine, plant and supplier data sits in separate systems, so there is no single view of operations.

## Supply chain volatility
Delays and shortages are hard to anticipate across several sites and partners.
TXT,
            'challenges_de' => <<<'TXT'
Fertigungsunternehmen sehen sich wachsender Komplexität, Kostendruck und hohen Erwartungen an widerstandsfähige, nachhaltige Abläufe gegenüber.

## Ungeplante Stillstände
Maschinenausfälle stoppen die Produktion und sind teuer, wenn sie erst im Nachhinein erkannt werden.

## Getrennte Datenquellen
Maschinen-, Werks- und Lieferantendaten liegen in getrennten Systemen, ein einheitlicher Blick auf den Betrieb fehlt.

## Volatile Lieferketten
Verzögerungen und Engpässe sind über mehrere Standorte und Partner hinweg schwer vorherzusehen.
TXT,
            'challenges_ar' => <<<'TXT'
تواجه شركات التصنيع تعقيداً متزايداً وضغطاً على التكاليف وتوقعات بعمليات مرنة ومستدامة.

## التوقف غير المخطط
تُوقف أعطال المعدات الإنتاج وتكون مكلفة عند اكتشافها بعد وقوعها فقط.

## بيانات غير مترابطة
تتوزع بيانات الآلات والمصانع والموردين على أنظمة منفصلة، فلا تتوفر رؤية موحدة للعمليات.

## تقلب سلاسل الإمداد
يصعب توقع التأخيرات والنقص عبر عدة مواقع وشركاء.
TXT,
            'solutions' => <<<'TXT'
HOPn connects shop-floor data with analytics so teams can plan, monitor and improve production in one place.

## Digital twin command centers
A live virtual view of machines, lines and plants for faster, better-informed decisions.

## Predictive maintenance
Models that detect early warning signs so repairs can be planned before a failure happens.

## Supply chain optimization
Better forecasting and visibility across suppliers, stock and logistics.
TXT,
            'solutions_de' => <<<'TXT'
HOPn verbindet Daten aus der Produktion mit Analytik, damit Teams die Produktion an einem Ort planen, überwachen und verbessern können.

## Leitstände auf Basis Digitaler Zwillinge
Eine Live-Ansicht von Maschinen, Linien und Werken für schnellere, fundiertere Entscheidungen.

## Vorausschauende Wartung
Modelle erkennen frühe Warnzeichen, sodass Reparaturen geplant werden können, bevor ein Ausfall eintritt.

## Optimierung der Lieferkette
Bessere Prognosen und Transparenz über Lieferanten, Bestände und Logistik.
TXT,
            'solutions_ar' => <<<'TXT'
تربط HOPn بيانات أرض المصنع بالتحليلات لتتمكن الفرق من تخطيط الإنتاج ومراقبته وتحسينه في مكان واحد.

## مراكز قيادة قائمة على التوائم الرقمية
عرض افتراضي مباشر للآلات وخطوط الإنتاج والمصانع لاتخاذ قرارات أسرع وأكثر وعياً.

## الصيانة التنبؤية
نماذج ترصد علامات الإنذار المبكر ليتم التخطيط للإصلاح قبل حدوث العطل.

## تحسين سلسلة الإمداد
تنبؤات أدق ورؤية أوضح للموردين والمخزون والخدمات اللوجستية.
TXT,
            'use_cases' => "Digital twin command centers\nPredictive maintenance\nSupply chain optimization",
            'use_cases_de' => "Leitstände auf Basis Digitaler Zwillinge\nVorausschauende Wartung\nOptimierung der Lieferkette",
            'use_cases_ar' => "مراكز قيادة قائمة على التوائم الرقمية\nالصيانة التنبؤية\nتحسين سلسلة الإمداد",
            'is_published' => true,
        ],
        [
            'name' => 'Healthcare & Life Sciences',
            'name_de' => 'Gesundheitswesen & Life Sciences',
            'name_ar' => 'الرعاية الصحية وعلوم الحياة',
            'description' => <<<'TXT'
We help healthcare and life-science organizations use AI responsibly. Governance frameworks, research partnerships and compliance tooling make it possible to turn promising research into trusted, privacy-compliant solutions.
TXT,
            'description_de' => <<<'TXT'
Wir helfen Organisationen im Gesundheitswesen und in den Life Sciences, KI verantwortungsvoll einzusetzen. Governance-Rahmenwerke, Forschungspartnerschaften und Compliance-Werkzeuge machen es möglich, vielversprechende Forschung in vertrauenswürdige, datenschutzkonforme Lösungen zu überführen.
TXT,
            'description_ar' => <<<'TXT'
نساعد مؤسسات الرعاية الصحية وعلوم الحياة على استخدام الذكاء الاصطناعي بمسؤولية. تتيح أطر الحوكمة والشراكات البحثية وأدوات الامتثال تحويل الأبحاث الواعدة إلى حلول موثوقة تلتزم بخصوصية البيانات.
TXT,
            'challenges' => <<<'TXT'
Healthcare data is highly sensitive, and new technology must earn the trust of patients, clinicians and regulators.

## Strict data protection
Health data is subject to rules such as GDPR, which limit how it can be collected, shared and used.

## Responsible use of AI
Clinical and research tools need clear oversight, transparency and human supervision.

## From research to practice
Promising research often struggles to reach real-world use because of regulatory, funding and partnership gaps.
TXT,
            'challenges_de' => <<<'TXT'
Gesundheitsdaten sind hochsensibel, und neue Technologien müssen das Vertrauen von Patienten, medizinischem Personal und Aufsichtsbehörden gewinnen.

## Strenger Datenschutz
Gesundheitsdaten unterliegen Vorgaben wie der DSGVO, die Erhebung, Weitergabe und Nutzung begrenzen.

## Verantwortungsvoller KI-Einsatz
Klinische und Forschungswerkzeuge brauchen klare Aufsicht, Transparenz und menschliche Kontrolle.

## Von der Forschung in die Praxis
Vielversprechende Forschung erreicht den Praxiseinsatz oft nicht – wegen regulatorischer, finanzieller und partnerschaftlicher Lücken.
TXT,
            'challenges_ar' => <<<'TXT'
بيانات الرعاية الصحية شديدة الحساسية، ويجب أن تكسب التقنيات الجديدة ثقة المرضى والأطباء والجهات التنظيمية.

## حماية صارمة للبيانات
تخضع البيانات الصحية للوائح مثل GDPR التي تحدد كيفية جمعها ومشاركتها واستخدامها.

## استخدام مسؤول للذكاء الاصطناعي
تحتاج الأدوات السريرية والبحثية إلى رقابة واضحة وشفافية وإشراف بشري.

## من البحث إلى التطبيق
غالباً ما تجد الأبحاث الواعدة صعوبة في الوصول إلى الاستخدام الفعلي بسبب فجوات تنظيمية وتمويلية وفي الشراكات.
TXT,
            'solutions' => <<<'TXT'
HOPn helps healthcare organizations adopt AI in a way that is safe, transparent and compliant.

## AI governance for healthcare
Practical frameworks for risk assessment, documentation and ongoing monitoring of AI systems.

## Research commercialization
Support to move research results into products, spin-offs and industry partnerships.

## Data privacy compliance
Tools and processes that keep patient and research data protected by design.
TXT,
            'solutions_de' => <<<'TXT'
HOPn unterstützt Gesundheitsorganisationen dabei, KI sicher, transparent und regelkonform einzuführen.

## KI-Governance für das Gesundheitswesen
Praxisnahe Rahmenwerke für Risikobewertung, Dokumentation und laufende Überwachung von KI-Systemen.

## Kommerzialisierung von Forschung
Unterstützung dabei, Forschungsergebnisse in Produkte, Ausgründungen und Industriepartnerschaften zu überführen.

## Einhaltung des Datenschutzes
Werkzeuge und Prozesse, die Patienten- und Forschungsdaten von Anfang an schützen.
TXT,
            'solutions_ar' => <<<'TXT'
تساعد HOPn مؤسسات الرعاية الصحية على اعتماد الذكاء الاصطناعي بصورة آمنة وشفافة وملتزمة بالأنظمة.

## حوكمة الذكاء الاصطناعي في الرعاية الصحية
أطر عملية لتقييم المخاطر والتوثيق والمراقبة المستمرة لأنظمة الذكاء الاصطناعي.

## تسويق نتائج الأبحاث
دعم لنقل نتائج الأبحاث إلى منتجات وشركات ناشئة وشراكات صناعية.

## الامتثال لخصوصية البيانات
أدوات وعمليات تحمي بيانات المرضى والأبحاث منذ التصميم.
TXT,
            'use_cases' => "AI governance for healthcare\nResearch commercialization\nData privacy compliance",
            'use_cases_de' => "KI-Governance für das Gesundheitswesen\nKommerzialisierung von Forschung\nEinhaltung des Datenschutzes",
            'use_cases_ar' => "حوكمة الذكاء الاصطناعي في الرعاية الصحية\nتسويق نتائج الأبحاث\nالامتثال لخصوصية البيانات",
            'is_published' => true,
        ],
        [
            'name' => 'Automotive & Mobility',
            'name_de' => 'Automobil & Mobilität',
            'name_ar' => 'السيارات والتنقل',
            'description' => <<<'TXT'
We support automotive and mobility companies in building the next generation of connected products and services. Vehicle digital twins, innovation labs and corporate venturing connect established players with new technology and startups.
TXT,
            'description_de' => <<<'TXT'
Wir unterstützen Automobil- und Mobilitätsunternehmen beim Aufbau der nächsten Generation vernetzter Produkte und Services. Digitale Fahrzeugzwillinge, Innovationslabore und Corporate Venturing verbinden etablierte Unternehmen mit neuen Technologien und Startups.
TXT,
            'description_ar' => <<<'TXT'
ندعم شركات السيارات والتنقل في بناء الجيل القادم من المنتجات والخدمات المتصلة. تربط التوائم الرقمية للمركبات ومختبرات الابتكار والاستثمار المؤسسي الشركات الراسخة بالتقنيات الجديدة والشركات الناشئة.
TXT,
            'challenges' => <<<'TXT'
The mobility sector is changing fast, driven by electrification, software and new business models.

## Software-defined vehicles
Growing software content makes development, testing and updates far more complex.

## Pressure to innovate faster
Long product cycles clash with the speed of technology and new market entrants.

## Connecting with startups
Established companies struggle to find, test and scale solutions from outside their own organization.
TXT,
            'challenges_de' => <<<'TXT'
Die Mobilitätsbranche verändert sich rasant – getrieben von Elektrifizierung, Software und neuen Geschäftsmodellen.

## Software-definierte Fahrzeuge
Der wachsende Softwareanteil macht Entwicklung, Test und Updates deutlich komplexer.

## Druck zu schnellerer Innovation
Lange Produktzyklen treffen auf das Tempo der Technologie und neue Marktteilnehmer.

## Zusammenarbeit mit Startups
Etablierte Unternehmen tun sich schwer, Lösungen von außen zu finden, zu testen und zu skalieren.
TXT,
            'challenges_ar' => <<<'TXT'
يتغير قطاع التنقل بسرعة بفعل التحول الكهربائي والبرمجيات ونماذج الأعمال الجديدة.

## المركبات المعرّفة بالبرمجيات
يجعل ازدياد المحتوى البرمجي التطوير والاختبار والتحديثات أكثر تعقيداً بكثير.

## ضغط للابتكار بوتيرة أسرع
تتعارض دورات المنتجات الطويلة مع سرعة التقنية ودخول لاعبين جدد إلى السوق.

## التعاون مع الشركات الناشئة
تجد الشركات الراسخة صعوبة في العثور على حلول من خارج المؤسسة واختبارها وتوسيع نطاقها.
TXT,
            'solutions' => <<<'TXT'
HOPn combines digital engineering with an ecosystem of startups, researchers and partners.

## Vehicle digital twins
Virtual models that support design, testing and monitoring across the product lifecycle.

## Mobility innovation labs
Focused programs where teams explore and prototype new mobility concepts quickly.

## Corporate venturing
Structured collaboration with startups, from scouting and pilots to scaling.
TXT,
            'solutions_de' => <<<'TXT'
HOPn verbindet digitales Engineering mit einem Ökosystem aus Startups, Forschenden und Partnern.

## Digitale Zwillinge für Fahrzeuge
Virtuelle Modelle, die Entwurf, Test und Überwachung über den gesamten Produktlebenszyklus unterstützen.

## Mobilitäts-Innovationslabore
Fokussierte Programme, in denen Teams neue Mobilitätskonzepte schnell erkunden und prototypisch umsetzen.

## Corporate Venturing
Strukturierte Zusammenarbeit mit Startups – von der Suche über Pilotprojekte bis zur Skalierung.
TXT,
            'solutions_ar' => <<<'TXT'
تجمع HOPn بين الهندسة الرقمية ومنظومة من الشركات الناشئة والباحثين والشركاء.

## التوائم الرقمية للمركبات
نماذج افتراضية تدعم التصميم والاختبار والمراقبة على امتداد دورة حياة المنتج.

## مختبرات ابتكار التنقل
برامج مركّزة تستكشف فيها الفرق مفاهيم التنقل الجديدة وتبني نماذجها الأولية بسرعة.

## الاستثمار المؤسسي في الشركات الناشئة
تعاون منظم مع الشركات الناشئة، من البحث عنها وتجربتها إلى توسيع نطاق الحلول.
TXT,
            'use_cases' => "Vehicle digital twins\nMobility innovation labs\nCorporate venturing",
            'use_cases_de' => "Digitale Zwillinge für Fahrzeuge\nMobilitäts-Innovationslabore\nCorporate Venturing",
            'use_cases_ar' => "التوائم الرقمية للمركبات\nمختبرات ابتكار التنقل\nالاستثمار المؤسسي في الشركات الناشئة",
            'is_published' => true,
        ],
        [
            'name' => 'Energy & Sustainability',
            'name_de' => 'Energie & Nachhaltigkeit',
            'name_ar' => 'الطاقة والاستدامة',
            'description' => <<<'TXT'
We help energy providers, utilities and industrial companies build cleaner, smarter systems. Smart infrastructure, grid optimization and green technology scouting support the transition to sustainable energy.
TXT,
            'description_de' => <<<'TXT'
Wir helfen Energieversorgern, Stadtwerken und Industrieunternehmen beim Aufbau sauberer, intelligenterer Systeme. Intelligente Infrastruktur, Netzoptimierung und Scouting von Grüntechnologien unterstützen die Energiewende.
TXT,
            'description_ar' => <<<'TXT'
نساعد مزوّدي الطاقة ومرافق الخدمات والشركات الصناعية على بناء أنظمة أنظف وأذكى. تدعم البنية التحتية الذكية وتحسين الشبكات واستكشاف التقنيات الخضراء التحول نحو الطاقة المستدامة.
TXT,
            'challenges' => <<<'TXT'
The energy transition brings new demands for flexibility, transparency and investment in modern infrastructure.

## Complex, changing grids
More renewable and decentralized sources make grids harder to balance and plan.

## Reporting and targets
Companies need reliable data to track emissions, meet regulations and prove progress.

## Finding the right technology
The clean tech market moves quickly, and it is hard to judge which solutions are ready to scale.
TXT,
            'challenges_de' => <<<'TXT'
Die Energiewende stellt neue Anforderungen an Flexibilität, Transparenz und Investitionen in moderne Infrastruktur.

## Komplexe, sich wandelnde Netze
Mehr erneuerbare und dezentrale Quellen machen Netze schwerer auszubalancieren und zu planen.

## Berichtspflichten und Ziele
Unternehmen brauchen verlässliche Daten, um Emissionen zu erfassen, Vorgaben zu erfüllen und Fortschritte nachzuweisen.

## Die richtige Technologie finden
Der Cleantech-Markt entwickelt sich schnell, und es ist schwer einzuschätzen, welche Lösungen skalierbar sind.
TXT,
            'challenges_ar' => <<<'TXT'
يفرض التحول في قطاع الطاقة متطلبات جديدة من المرونة والشفافية والاستثمار في البنية التحتية الحديثة.

## شبكات معقدة ومتغيرة
تجعل زيادة المصادر المتجددة واللامركزية موازنة الشبكات وتخطيطها أكثر صعوبة.

## التقارير والأهداف
تحتاج الشركات إلى بيانات موثوقة لتتبع الانبعاثات والالتزام بالأنظمة وإثبات التقدم.

## اختيار التقنية المناسبة
يتحرك سوق التقنيات النظيفة بسرعة، ويصعب الحكم على الحلول الجاهزة للتوسع.
TXT,
            'solutions' => <<<'TXT'
HOPn brings digital engineering, analytics and an innovation network to energy and sustainability projects.

## Grid digital twins
Virtual models of grids and assets that help simulate scenarios and plan with confidence.

## Sustainability analytics
Data and dashboards that make energy use and emissions visible and measurable.

## Clean tech scouting
Structured search and evaluation of green technologies and startups that fit your needs.
TXT,
            'solutions_de' => <<<'TXT'
HOPn bringt digitales Engineering, Analytik und ein Innovationsnetzwerk in Energie- und Nachhaltigkeitsprojekte ein.

## Digitale Zwillinge für Stromnetze
Virtuelle Modelle von Netzen und Anlagen, mit denen sich Szenarien simulieren und sicher planen lassen.

## Nachhaltigkeitsanalysen
Daten und Dashboards, die Energieverbrauch und Emissionen sichtbar und messbar machen.

## Scouting von Cleantech
Strukturierte Suche und Bewertung von Grüntechnologien und Startups, die zu Ihren Anforderungen passen.
TXT,
            'solutions_ar' => <<<'TXT'
تقدّم HOPn الهندسة الرقمية والتحليلات وشبكة ابتكار لمشاريع الطاقة والاستدامة.

## التوائم الرقمية للشبكات
نماذج افتراضية للشبكات والأصول تساعد على محاكاة السيناريوهات والتخطيط بثقة.

## تحليلات الاستدامة
بيانات ولوحات متابعة تجعل استهلاك الطاقة والانبعاثات مرئية وقابلة للقياس.

## استكشاف التقنيات النظيفة
بحث وتقييم منظّمان للتقنيات الخضراء والشركات الناشئة التي تناسب احتياجاتكم.
TXT,
            'use_cases' => "Grid digital twins\nSustainability analytics\nClean tech scouting",
            'use_cases_de' => "Digitale Zwillinge für Stromnetze\nNachhaltigkeitsanalysen\nScouting von Cleantech",
            'use_cases_ar' => "التوائم الرقمية للشبكات\nتحليلات الاستدامة\nاستكشاف التقنيات النظيفة",
            'is_published' => true,
        ],
        [
            'name' => 'Education & Research',
            'name_de' => 'Bildung & Forschung',
            'name_ar' => 'التعليم والبحث',
            'description' => <<<'TXT'
We connect universities, research institutes and industry. Through the EduBridge platform, research partnerships and applied learning programs, we help turn knowledge into skills, projects and real-world impact.
TXT,
            'description_de' => <<<'TXT'
Wir verbinden Hochschulen, Forschungseinrichtungen und Industrie. Mit der EduBridge-Plattform, Forschungspartnerschaften und anwendungsorientierten Lernprogrammen machen wir aus Wissen Kompetenzen, Projekte und echte Wirkung.
TXT,
            'description_ar' => <<<'TXT'
نربط الجامعات ومعاهد البحث بالصناعة. عبر منصة EduBridge والشراكات البحثية وبرامج التعلّم التطبيقي، نساعد على تحويل المعرفة إلى مهارات ومشاريع وأثر حقيقي.
TXT,
            'challenges' => <<<'TXT'
Academia and industry often work side by side without really working together.

## Skills gap
Graduates often lack the practical experience employers are looking for.

## Research stays in the lab
Valuable results rarely reach companies that could apply them.

## Hard to find partners
Universities and companies lack a simple way to find each other and start joint projects.
TXT,
            'challenges_de' => <<<'TXT'
Hochschulen und Industrie arbeiten oft nebeneinander her, statt wirklich zusammenzuarbeiten.

## Kompetenzlücke
Absolventen fehlt häufig die praktische Erfahrung, die Arbeitgeber suchen.

## Forschung bleibt im Labor
Wertvolle Ergebnisse erreichen selten Unternehmen, die sie anwenden könnten.

## Schwierige Partnersuche
Hochschulen und Unternehmen haben keinen einfachen Weg, einander zu finden und gemeinsame Projekte zu starten.
TXT,
            'challenges_ar' => <<<'TXT'
كثيراً ما يعمل القطاعان الأكاديمي والصناعي جنباً إلى جنب دون تعاون حقيقي.

## فجوة المهارات
يفتقر الخريجون غالباً إلى الخبرة العملية التي يبحث عنها أصحاب العمل.

## أبحاث تبقى في المختبر
نادراً ما تصل النتائج القيّمة إلى الشركات القادرة على تطبيقها.

## صعوبة العثور على شركاء
لا تملك الجامعات والشركات وسيلة بسيطة للتعرّف على بعضها وبدء مشاريع مشتركة.
TXT,
            'solutions' => <<<'TXT'
HOPn builds practical bridges between learning, research and business.

## EduBridge platform
A digital space that connects students, researchers and companies around real projects.

## Research partnerships
Joint projects and collaborations between institutes and industry.

## Talent pipelines
Programs that prepare people for industry roles and help companies find the right talent early.
TXT,
            'solutions_de' => <<<'TXT'
HOPn baut praxisnahe Brücken zwischen Lernen, Forschung und Wirtschaft.

## EduBridge-Plattform
Ein digitaler Raum, der Studierende, Forschende und Unternehmen rund um reale Projekte zusammenbringt.

## Forschungspartnerschaften
Gemeinsame Projekte und Kooperationen zwischen Instituten und Industrie.

## Talentpipelines
Programme, die Menschen auf Aufgaben in der Industrie vorbereiten und Unternehmen helfen, passende Talente früh zu finden.
TXT,
            'solutions_ar' => <<<'TXT'
تبني HOPn جسوراً عملية بين التعلّم والبحث والأعمال.

## منصة EduBridge
مساحة رقمية تربط الطلاب والباحثين والشركات حول مشاريع حقيقية.

## الشراكات البحثية
مشاريع وتعاونات مشتركة بين المعاهد والصناعة.

## مسارات استقطاب المواهب
برامج تُعدّ الأفراد لأدوار في القطاع الصناعي وتساعد الشركات على إيجاد المواهب المناسبة مبكراً.
TXT,
            'use_cases' => "EduBridge platform\nResearch partnerships\nTalent pipelines",
            'use_cases_de' => "EduBridge-Plattform\nForschungspartnerschaften\nTalentpipelines",
            'use_cases_ar' => "منصة EduBridge\nالشراكات البحثية\nمسارات استقطاب المواهب",
            'is_published' => true,
        ],

            // ---- names only (details still to be filled in the admin panel) ----
        ['name' => 'Logistics & Supply Chain', 'name_de' => 'Logistik & Lieferkette', 'name_ar' => 'الخدمات اللوجستية وسلسلة الإمداد', 'is_published' => false],
        ['name' => 'Real Estate & PropTech', 'name_de' => 'Immobilien & PropTech', 'name_ar' => 'العقارات والتقنيات العقارية', 'is_published' => false],
        ['name' => 'Sports & Entertainment', 'name_de' => 'Sport & Unterhaltung', 'name_ar' => 'الرياضة والترفيه', 'is_published' => false],
        ['name' => 'Government & Public Sector', 'name_de' => 'Regierung & Öffentlicher Sektor', 'name_ar' => 'الحكومة والقطاع العام', 'is_published' => false],
        ['name' => 'Retail & E-commerce', 'name_de' => 'Einzelhandel & E-Commerce', 'name_ar' => 'التجزئة والتجارة الإلكترونية', 'is_published' => false],
        ['name' => 'Media & Communications', 'name_de' => 'Medien & Kommunikation', 'name_ar' => 'الإعلام والاتصالات', 'is_published' => false],
        ];

        foreach ($industries as $i => $row) {
            $slug = Str::slug($row['name']);
            $row['sort_order'] = $i + 1;

            $existing = Industry::where('slug', $slug)->first();
            if (!$existing) {
                Industry::create($row + ['slug' => $slug]);
                continue;
            }

            $updates = ['sort_order' => $row['sort_order']];
            foreach ($row as $field => $value) {
                if ($field === 'is_published' || $field === 'sort_order') { continue; }
                $current = $existing->{$field};
                if (empty($current) || in_array($current, $legacy, true)) {
                    $updates[$field] = $value;
                }
            }
            $existing->update($updates);
        }
    }
}
