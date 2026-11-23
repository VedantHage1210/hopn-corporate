<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('form_options')) {
            return;
        }

        // Dropdown choices of the "Project brief" form. Editable in Admin -> Form Options.
        $defaults = [
            'company_size' => [
                ['1 to 49 people', '1 bis 49 Personen', 'من 1 إلى 49 شخصًا'],
                ['50 to 249 people', '50 bis 249 Personen', 'من 50 إلى 249 شخصًا'],
                ['250 or more people', '250 oder mehr Personen', '250 شخصًا أو أكثر'],
                ['Prefer not to say', 'Keine Angabe', 'أفضّل عدم الإفصاح'],
            ],
            'focus_area' => [
                ['Consulting', 'Beratung', 'استشارات'],
                ['Outsourcing', 'Outsourcing', 'الاستعانة بمصادر خارجية'],
                ['Hiring', 'Recruiting', 'التوظيف'],
                ['AI systems', 'KI-Systeme', 'أنظمة الذكاء الاصطناعي'],
                ['Robotics', 'Robotik', 'الروبوتات'],
                ['Engineering', 'Engineering', 'الهندسة'],
                ['Research', 'Forschung', 'البحث'],
                ['Pilot / implementation', 'Pilotierung / Umsetzung', 'مشروع تجريبي / تنفيذ'],
                ['Other', 'Sonstiges', 'أخرى'],
            ],
            'desired_start' => [
                ['This month', 'Diesen Monat', 'هذا الشهر'],
                ['This quarter', 'Dieses Quartal', 'هذا الربع'],
                ['Later', 'Später', 'لاحقًا'],
                ['Still exploring', 'Wir informieren uns noch', 'ما زلنا نستكشف'],
            ],
            'budget_band' => [
                ['Under EUR 10,000', 'Unter 10.000 EUR', 'أقل من 10,000 يورو'],
                ['EUR 10,000 to 50,000', '10.000 bis 50.000 EUR', 'من 10,000 إلى 50,000 يورو'],
                ['More than EUR 50,000', 'Über 50.000 EUR', 'أكثر من 50,000 يورو'],
                ['I do not know yet', 'Ich weiß es noch nicht', 'لا أعرف بعد'],
            ],
        ];

        $now = now();
        foreach ($defaults as $group => $rows) {
            if (DB::table('form_options')->where('group', $group)->exists()) {
                continue;
            }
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
        if (Schema::hasTable('form_options')) {
            DB::table('form_options')->whereIn('group', ['company_size', 'focus_area', 'desired_start', 'budget_band'])->delete();
        }
    }
};
