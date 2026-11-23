<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // The "Collaborate with us" page is a normal CMS page (Admin -> Pages, slug "collaborate"):
        // title, intro and body are edited there in EN / DE / AR. The form itself is added by the page template.
        if (DB::table('pages')->where('slug', 'collaborate')->exists()) {
            return;
        }

        $row = [
            'slug'         => 'collaborate',
            'title'        => 'Collaborate with us',
            'excerpt'      => 'Tell us who you are, which programmes matter, and what you want to explore together. No inventing of partners: we only list organisations that have agreed in writing.',
            'is_visible'   => true,
            'is_published' => true,
            'published_at' => now(),
            'created_at'   => now(),
            'updated_at'   => now(),
        ];
        $optional = [
            'title_de'   => 'Mit uns zusammenarbeiten',
            'title_ar'   => 'تعاون معنا',
            'excerpt_de' => 'Sagen Sie uns, wer Sie sind, welche Programme für Sie wichtig sind und was Sie gemeinsam erkunden möchten. Wir nennen nur Organisationen als Partner, die schriftlich zugestimmt haben.',
            'excerpt_ar' => 'أخبرنا من أنت وما هي البرامج التي تهمك وما الذي تريد استكشافه معًا. نذكر فقط المؤسسات التي وافقت كتابيًا على الشراكة.',
            'status'     => 'published',
        ];
        foreach ($optional as $column => $value) {
            if (Schema::hasColumn('pages', $column)) {
                $row[$column] = $value;
            }
        }

        DB::table('pages')->insert($row);
    }

    public function down(): void
    {
        DB::table('pages')->where('slug', 'collaborate')->delete();
    }
};
