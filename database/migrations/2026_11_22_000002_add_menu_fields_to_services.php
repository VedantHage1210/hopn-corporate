<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasColumn('services', 'menu_group')) {
            Schema::table('services', function (Blueprint $table) {
                $table->string('menu_group', 30)->nullable()->after('is_published');
            });
        }
        if (!Schema::hasColumn('services', 'menu_order')) {
            Schema::table('services', function (Blueprint $table) {
                $table->unsignedSmallInteger('menu_order')->default(0)->after('menu_group');
            });
        }

        // First-time grouping of the existing services by name/slug. Admin can change it afterwards (Services -> edit).
        $rules = [
            // [group, order, regex]
            ['talent',     1, '/hiring|recruit/i'],
            ['talent',     2, '/staff|personnel/i'],
            ['talent',     3, '/apply/i'],
            ['technology', 1, '/\bai\b|artificial|machine learning/i'],
            ['technology', 2, '/robot/i'],
            ['technology', 3, '/digital[\s_-]*twin/i'],
            ['technology', 4, '/research/i'],
            ['services',   1, '/consult/i'],
            ['services',   2, '/outsourc/i'],
            ['services',   3, '/engineer/i'],
            ['services',   4, '/workshop|training/i'],
        ];

        foreach (DB::table('services')->whereNull('menu_group')->get(['id', 'name', 'slug']) as $service) {
            $haystack = $service->name . ' ' . $service->slug;
            foreach ($rules as [$group, $order, $regex]) {
                if (preg_match($regex, $haystack)) {
                    DB::table('services')->where('id', $service->id)->update(['menu_group' => $group, 'menu_order' => $order]);
                    break;
                }
            }
        }
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            if (Schema::hasColumn('services', 'menu_order')) { $table->dropColumn('menu_order'); }
        });
        Schema::table('services', function (Blueprint $table) {
            if (Schema::hasColumn('services', 'menu_group')) { $table->dropColumn('menu_group'); }
        });
    }
};
