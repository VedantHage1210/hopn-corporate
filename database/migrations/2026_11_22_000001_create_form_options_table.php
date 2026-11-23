<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('form_options')) {
            Schema::create('form_options', function (Blueprint $table) {
                $table->id();
                $table->string('group', 40)->index();
                $table->string('label_en');
                $table->string('label_de')->nullable();
                $table->string('label_ar')->nullable();
                $table->unsignedInteger('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (DB::table('form_options')->count() > 0) {
            return;
        }

        $defaults = [
            'service_need' => [
                ['Consulting services', 'Beratungsleistungen', 'خدمات الاستشارات'],
                ['Outsourcing services', 'Outsourcing-Leistungen', 'خدمات الاستعانة بمصادر خارجية'],
                ['Hiring services', 'Recruiting-Leistungen', 'خدمات التوظيف'],
                ['Support', 'Support', 'الدعم'],
                ['Development', 'Entwicklung', 'التطوير'],
                ['Experts / advisory', 'Experten / Beratung', 'خبراء / استشارات'],
                ['Engineering services', 'Engineering-Leistungen', 'الخدمات الهندسية'],
                ['Staff services', 'Personaldienstleistungen', 'خدمات الموظفين'],
                ['AI systems', 'KI-Systeme', 'أنظمة الذكاء الاصطناعي'],
                ['Robotics', 'Robotik', 'الروبوتات'],
                ['Research collaboration', 'Forschungskooperation', 'التعاون البحثي'],
                ['Pilot / implementation', 'Pilotierung / Umsetzung', 'مشروع تجريبي / تنفيذ'],
                ['Other', 'Sonstiges', 'أخرى'],
            ],
            'collaboration' => [
                ['Joint research project', 'Gemeinsames Forschungsprojekt', 'مشروع بحثي مشترك'],
                ['Shared data or benchmark', 'Gemeinsame Daten oder Benchmark', 'بيانات أو معيار مرجعي مشترك'],
                ['Grant or consortium', 'Förderung oder Konsortium', 'منحة أو كونسورتيوم'],
                ['Industry lab collaboration', 'Zusammenarbeit mit Industrielabor', 'تعاون مع مختبر صناعي'],
                ['Talent exchange / secondment', 'Talentaustausch / Entsendung', 'تبادل المواهب / إعارة'],
                ['Other', 'Sonstiges', 'أخرى'],
            ],
        ];

        $now = now();
        foreach ($defaults as $group => $rows) {
            foreach ($rows as $i => [$en, $de, $ar]) {
                DB::table('form_options')->insert([
                    'group' => $group, 'label_en' => $en, 'label_de' => $de, 'label_ar' => $ar,
                    'sort_order' => ($i + 1) * 10, 'is_active' => true,
                    'created_at' => $now, 'updated_at' => $now,
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('form_options');
    }
};
