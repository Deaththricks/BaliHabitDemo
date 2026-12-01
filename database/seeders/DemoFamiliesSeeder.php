<?php

namespace Database\Seeders;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Demo families only (D-60): 100 demo parents (Ayah/Ibu from their Balinese names), ~200
 * kids and their activity, spread over the last 12 months.
 *
 *   php artisan db:seed --class=DemoFamiliesSeeder         add / refresh the demo families
 *   php artisan db:seed --class=RemoveDemoFamiliesSeeder   remove the demo families
 *
 * Unlike the old DemoDataSeeder, it never creates, changes or deletes stories, story pages,
 * missions, reflection questions, badges, real accounts or anyone else's activity. It uses
 * what is already in the database:
 * - the 4 demo stories (when they exist and are published), with their current missions and
 *   questions, so new stories from Story Management get no fake activity;
 * - the badges made in Lencana Management: a demo kid has every badge its stars reach
 *   (star rule, D-20), dated when it got there.
 * Running it again only replaces the demo families (parents with an …@demo.balihabit.test
 * email, their kids and everything those kids did). Demo parents log in with "demo12345".
 */
class DemoFamiliesSeeder extends DemoDataSeeder
{
    public function run(): void
    {
        $this->now = Carbon::now();

        $made = DB::transaction(function () {
            self::removeFamilies();
            $this->reserveExistingTimes();

            [$missionIds, $reflections, $badges] = $this->existingContent();
            if ($missionIds === []) {
                return false; // no demo story to read: families without activity make no sense
            }
            $this->seedFamilies($missionIds, $reflections, $badges);

            return true;
        });

        $this->command?->info($made
            ? 'Demo families added. Demo parents log in with password "'.self::PASSWORD.'".'
            : 'No demo families added: none of the 4 demo stories is published.');
    }

    /**
     * Removes the demo families only: parents with the demo email domain, their kids, and
     * those kids' reads, tries, answers and badges. Nothing else.
     */
    public static function removeFamilies(): void
    {
        $parentIds = DB::table('users')->where('email', 'like', '%@'.RemoveDemoDataSeeder::EMAIL_DOMAIN)->pluck('user_id');
        $childIds = DB::table('children')->whereIn('parent_id', $parentIds)->pluck('child_id');   // Nonaktif kids too

        $missionAttemptIds = DB::table('mission_attempts')->whereIn('child_id', $childIds)->pluck('mission_attempt_id');
        $reflectionAttemptIds = DB::table('reflection_attempts')->whereIn('child_id', $childIds)->pluck('reflection_attempt_id');

        DB::table('mission_answers')->whereIn('mission_attempt_id', $missionAttemptIds)->delete();
        DB::table('reflection_answers')->whereIn('reflection_attempt_id', $reflectionAttemptIds)->delete();
        DB::table('mission_attempts')->whereIn('mission_attempt_id', $missionAttemptIds)->delete();
        DB::table('reflection_attempts')->whereIn('reflection_attempt_id', $reflectionAttemptIds)->delete();
        DB::table('story_progress')->whereIn('child_id', $childIds)->delete();
        DB::table('child_badges')->whereIn('child_id', $childIds)->delete();
        DB::table('children')->whereIn('child_id', $childIds)->delete();
        // A Bantuan message from a demo parent stays; its sender just becomes empty (D-50).
        DB::table('users')->whereIn('user_id', $parentIds)->delete();
    }

    /**
     * What the demo kids use, read from the database:
     * [story_id => [mission ids]], [story_id => [[id, correct]]], [badge_id => [id, min]].
     */
    protected function existingContent(): array
    {
        $storyIds = DB::table('stories')
            ->whereIn('story_id', RemoveDemoDataSeeder::STORY_IDS)
            ->where('status', 'active')
            ->pluck('story_id');

        $missionIds = [];
        $reflections = [];
        foreach ($storyIds as $storyId) {
            $missionIds[$storyId] = DB::table('missions')->where('story_id', $storyId)->orderBy('order_number')
                ->pluck('mission_id')->map(fn ($id) => (int) $id)->all();
            $reflections[$storyId] = DB::table('reflections')->where('story_id', $storyId)->orderBy('order_number')
                ->get(['reflection_id', 'answer'])
                ->map(fn ($r) => ['id' => (int) $r->reflection_id, 'correct' => (bool) $r->answer])->all();
        }

        $badges = DB::table('badges')->orderBy('minimum_stars')->get(['badge_id', 'minimum_stars'])
            ->mapWithKeys(fn ($b) => [$b->badge_id => ['id' => (int) $b->badge_id, 'min' => (int) $b->minimum_stars]])
            ->all();

        return [$missionIds, $reflections, $badges];
    }
}
