<?php

namespace Database\Seeders;

use App\Models\Industry;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Adds / updates the HOPn industries (EN + DE + AR).
 *
 * Safe to run more than once: each industry is matched by its slug
 * (slug = Str::slug(English name), exactly what the admin form creates),
 * so nothing gets duplicated.
 *
 * Run:  php artisan db:seed --class=IndustriesSeeder
 * Live: php artisan db:seed --class=IndustriesSeeder --force
 *
 * The first 6 industries are complete (taken from hopn.eu).
 * The last 6 only have their names - they are saved as NOT published so no half-empty
 * page goes live. Fill their text in the admin panel and tick "Published".
 */
class IndustriesSeeder extends Seeder
{
    public function run(): void
    {
        $nl = "\n";

        $industries = [
            [
                'name' => 'Financial Services', 'name_de' => 'Finanzdienstleistungen', 'name_ar' => 'الخدمات المالية',
                'description' => 'Helping financial institutions operate in regulated markets with AI governance, RegTech platforms and secure digital banking infrastructure.',
                'description_de' => 'Wir unterstützen Finanzinstitute in regulierten Märkten mit KI-Governance, RegTech-Plattformen und sicherer digitaler Banking-Infrastruktur.',
                'description_ar' => 'ندعم المؤسسات المالية في الأسواق الخاضعة للتنظيم من خلال حوكمة الذكاء الاصطناعي ومنصات التقنية التنظيمية (RegTech) وبنية تحتية مصرفية رقمية آمنة.',
                'use_cases' => implode($nl, ['RegTech compliance', 'AI model governance', 'Digital banking platforms']),
                'use_cases_de' => implode($nl, ['RegTech-Compliance', 'Governance von KI-Modellen', 'Digitale Banking-Plattformen']),
                'use_cases_ar' => implode($nl, ['الامتثال بالتقنية التنظيمية (RegTech)', 'حوكمة نماذج الذكاء الاصطناعي', 'منصات الخدمات المصرفية الرقمية']),
                'is_published' => true,
            ],
            [
                'name' => 'Manufacturing', 'name_de' => 'Fertigung', 'name_ar' => 'التصنيع',
                'description' => 'Improving production across sites with digital twins, IoT integration and predictive maintenance.',
                'description_de' => 'Wir optimieren die Produktion standortübergreifend mit Digitalen Zwillingen, IoT-Integration und vorausschauender Wartung.',
                'description_ar' => 'نحسّن الإنتاج عبر مواقع متعددة باستخدام التوائم الرقمية وتكامل إنترنت الأشياء والصيانة التنبؤية.',
                'use_cases' => implode($nl, ['Digital twin command centers', 'Predictive maintenance', 'Supply chain optimization']),
                'use_cases_de' => implode($nl, ['Leitstände auf Basis Digitaler Zwillinge', 'Vorausschauende Wartung', 'Optimierung der Lieferkette']),
                'use_cases_ar' => implode($nl, ['مراكز قيادة قائمة على التوائم الرقمية', 'الصيانة التنبؤية', 'تحسين سلسلة الإمداد']),
                'is_published' => true,
            ],
            [
                'name' => 'Healthcare & Life Sciences', 'name_de' => 'Gesundheitswesen & Life Sciences', 'name_ar' => 'الرعاية الصحية وعلوم الحياة',
                'description' => 'Using AI responsibly in healthcare through governance frameworks, research partnerships and compliance tooling.',
                'description_de' => 'Verantwortungsvoller KI-Einsatz im Gesundheitswesen durch Governance-Rahmenwerke, Forschungspartnerschaften und Compliance-Werkzeuge.',
                'description_ar' => 'نطبّق الذكاء الاصطناعي بمسؤولية في الرعاية الصحية عبر أطر الحوكمة والشراكات البحثية وأدوات الامتثال.',
                'use_cases' => implode($nl, ['AI governance for healthcare', 'Research commercialization', 'Data privacy compliance']),
                'use_cases_de' => implode($nl, ['KI-Governance für das Gesundheitswesen', 'Kommerzialisierung von Forschung', 'Einhaltung des Datenschutzes']),
                'use_cases_ar' => implode($nl, ['حوكمة الذكاء الاصطناعي في الرعاية الصحية', 'تسويق نتائج الأبحاث', 'الامتثال لخصوصية البيانات']),
                'is_published' => true,
            ],
            [
                'name' => 'Automotive & Mobility', 'name_de' => 'Automobil & Mobilität', 'name_ar' => 'السيارات والتنقل',
                'description' => 'Driving mobility innovation with digital twins, connected vehicle platforms and corporate venturing programs.',
                'description_de' => 'Wir treiben Mobilitätsinnovationen voran – mit Digitalen Zwillingen, Plattformen für vernetzte Fahrzeuge und Corporate-Venturing-Programmen.',
                'description_ar' => 'ندفع الابتكار في مجال التنقل عبر التوائم الرقمية ومنصات المركبات المتصلة وبرامج الاستثمار المؤسسي في الشركات الناشئة.',
                'use_cases' => implode($nl, ['Vehicle digital twins', 'Mobility innovation labs', 'Corporate venturing']),
                'use_cases_de' => implode($nl, ['Digitale Zwillinge für Fahrzeuge', 'Mobilitäts-Innovationslabore', 'Corporate Venturing']),
                'use_cases_ar' => implode($nl, ['التوائم الرقمية للمركبات', 'مختبرات ابتكار التنقل', 'الاستثمار المؤسسي في الشركات الناشئة']),
                'is_published' => true,
            ],
            [
                'name' => 'Energy & Sustainability', 'name_de' => 'Energie & Nachhaltigkeit', 'name_ar' => 'الطاقة والاستدامة',
                'description' => 'Building sustainable energy systems with smart infrastructure, grid optimization and green technology innovation.',
                'description_de' => 'Wir gestalten nachhaltige Energiesysteme mit intelligenter Infrastruktur, Netzoptimierung und Innovationen in Grüntechnologien.',
                'description_ar' => 'نبني أنظمة طاقة مستدامة عبر البنية التحتية الذكية وتحسين الشبكات والابتكار في التقنيات الخضراء.',
                'use_cases' => implode($nl, ['Grid digital twins', 'Sustainability analytics', 'Clean tech scouting']),
                'use_cases_de' => implode($nl, ['Digitale Zwillinge für Stromnetze', 'Nachhaltigkeitsanalysen', 'Scouting von Cleantech']),
                'use_cases_ar' => implode($nl, ['التوائم الرقمية للشبكات', 'تحليلات الاستدامة', 'استكشاف التقنيات النظيفة']),
                'is_published' => true,
            ],
            [
                'name' => 'Education & Research', 'name_de' => 'Bildung & Forschung', 'name_ar' => 'التعليم والبحث',
                'description' => 'Connecting academia and industry through the EduBridge platform, research partnerships and applied learning programs.',
                'description_de' => 'Wir verbinden Hochschulen und Wirtschaft über die EduBridge-Plattform, Forschungspartnerschaften und anwendungsorientierte Lernprogramme.',
                'description_ar' => 'نربط الأوساط الأكاديمية بالصناعة عبر منصة EduBridge والشراكات البحثية وبرامج التعلّم التطبيقي.',
                'use_cases' => implode($nl, ['EduBridge platform', 'Research partnerships', 'Talent pipelines']),
                'use_cases_de' => implode($nl, ['EduBridge-Plattform', 'Forschungspartnerschaften', 'Talentpipelines']),
                'use_cases_ar' => implode($nl, ['منصة EduBridge', 'الشراكات البحثية', 'مسارات استقطاب المواهب']),
                'is_published' => true,
            ],

            // ---- names only (details still to be filled in the admin panel) ----
            ['name' => 'Logistics & Supply Chain',  'name_de' => 'Logistik & Lieferkette',            'name_ar' => 'الخدمات اللوجستية وسلسلة الإمداد', 'is_published' => false],
            ['name' => 'Real Estate & PropTech',    'name_de' => 'Immobilien & PropTech',             'name_ar' => 'العقارات والتقنيات العقارية',       'is_published' => false],
            ['name' => 'Sports & Entertainment',    'name_de' => 'Sport & Unterhaltung',              'name_ar' => 'الرياضة والترفيه',                  'is_published' => false],
            ['name' => 'Government & Public Sector','name_de' => 'Regierung & Öffentlicher Sektor',   'name_ar' => 'الحكومة والقطاع العام',             'is_published' => false],
            ['name' => 'Retail & E-commerce',       'name_de' => 'Einzelhandel & E-Commerce',         'name_ar' => 'التجزئة والتجارة الإلكترونية',      'is_published' => false],
            ['name' => 'Media & Communications',    'name_de' => 'Medien & Kommunikation',            'name_ar' => 'الإعلام والاتصالات',                'is_published' => false],
        ];

        foreach ($industries as $i => $row) {
            $slug = Str::slug($row['name']);
            $row['sort_order'] = $i + 1;

            $existing = Industry::where('slug', $slug)->first();
            if ($existing) {
                // Never wipe text that someone already typed in the admin panel:
                // only fill fields that are currently empty.
                foreach ($row as $field => $value) {
                    if ($field === 'is_published') { continue; }
                    if (!empty($existing->{$field}) && $field !== 'sort_order') { unset($row[$field]); }
                }
                unset($row['is_published']); // keep the current published state
                $existing->update($row);
            } else {
                Industry::create($row + ['slug' => $slug]);
            }
        }
    }
}
