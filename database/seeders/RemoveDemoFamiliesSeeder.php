<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Removes only the demo families made by DemoFamiliesSeeder (D-60): parents with an
 * …@demo.balihabit.test email, their kids and those kids' activity. Stories, missions,
 * questions, badges and real accounts are left alone.
 *
 *   php artisan db:seed --class=RemoveDemoFamiliesSeeder
 */
class RemoveDemoFamiliesSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(fn () => DemoFamiliesSeeder::removeFamilies());

        $this->command?->info('Demo families removed. Everything else is unchanged.');
    }
}
