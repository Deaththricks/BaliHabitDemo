<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Removes only the demo Baca pages made by DemoStoryPagesSeeder (D-80): pages of the 4 demo
 * stories whose picture is a demo copy, plus those picture files. Real pages stay.
 *
 *   php artisan db:seed --class=RemoveDemoStoryPagesSeeder
 */
class RemoveDemoStoryPagesSeeder extends Seeder
{
    public function run(): void
    {
        $pages = DB::table('story_pages')
            ->whereIn('story_id', DemoFamiliesSeeder::STORY_IDS)
            ->where('illustration', 'like', DemoStoryPagesSeeder::PICTURE_PREFIX.'%');

        $pictures = (clone $pages)->distinct()->pluck('illustration')->all();
        $deleted = $pages->delete();
        Storage::disk('public')->delete($pictures);

        $this->command?->info("{$deleted} demo pages removed.");
    }
}
