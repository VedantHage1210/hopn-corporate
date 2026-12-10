<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Widens short VARCHAR(255/500) description-type columns to TEXT so the longer
 * limits now allowed in the admin panel can actually be stored.
 * Safe to run more than once; missing tables/columns are skipped.
 */
return new class extends Migration
{
    private array $columns = [
        'products'            => ['tagline_en', 'tagline_de', 'tagline_ar', 'target_audience'],
        'workshops'           => ['tagline_en', 'tagline_de', 'tagline_ar', 'instructor_bio', 'seo_description'],
        'consulting_categories' => ['description_en', 'description_de', 'description_ar'],
        'platform_apps'       => ['tagline_en', 'tagline_de', 'tagline_ar'],
        'services'            => ['meta_description', 'meta_description_de', 'meta_description_ar'],
        'blog_posts'          => ['meta_description', 'meta_description_de', 'meta_description_ar'],
    ];

    public function up(): void
    {
        $driver = DB::getDriverName();

        foreach ($this->columns as $table => $cols) {
            if (!Schema::hasTable($table)) {
                continue;
            }
            foreach ($cols as $col) {
                if (!Schema::hasColumn($table, $col)) {
                    continue;
                }
                if ($driver === 'mysql' || $driver === 'mariadb') {
                    DB::statement("ALTER TABLE `{$table}` MODIFY `{$col}` TEXT NULL");
                } elseif ($driver === 'pgsql') {
                    DB::statement("ALTER TABLE \"{$table}\" ALTER COLUMN \"{$col}\" TYPE TEXT");
                }
                // sqlite (local tests) has no length limit on VARCHAR, nothing to do.
            }
        }
    }

    public function down(): void
    {
        // Intentionally left empty: shrinking back to VARCHAR could truncate saved content.
    }
};
