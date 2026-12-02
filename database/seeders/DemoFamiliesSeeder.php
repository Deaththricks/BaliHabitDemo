<?php

namespace Database\Seeders;

use App\Models\Child;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * The only demo script (D-60, D-79): demo families only. 100 demo parents (Ayah/Ibu from
 * their Balinese names), ~200 kids and their activity, spread over the last 12 months.
 *
 *   php artisan db:seed --class=DemoFamiliesSeeder         add / refresh the demo families
 *   php artisan db:seed --class=RemoveDemoFamiliesSeeder   remove the demo families
 *
 * It never creates, changes or deletes stories, story pages, missions, reflection
 * questions, badges, real accounts or anyone else's activity. It uses what is already in
 * the database:
 * - the 4 demo stories (when they exist and are published), with their current missions and
 *   questions, so new stories from Story Management get no fake activity;
 * - the badges made in Lencana Management: a demo kid has every badge its stars reach
 *   (star rule, D-20), dated when it got there.
 * Running it again only replaces the demo families (parents with an …@demo.balihabit.test
 * email, their kids and everything those kids did). Demo parents log in with "demo12345".
 * (The old DemoDataSeeder, which also made stories and badges, was deleted in D-79.)
 */
class DemoFamiliesSeeder extends Seeder
{
    public const PASSWORD = 'demo12345';

    /** Demo parents' email domain: how every demo family is found again. */
    public const EMAIL_DOMAIN = 'demo.balihabit.test';

    /** The 4 demo stories the demo kids read (only if they exist and are published). */
    public const STORY_IDS = ['kedis-puuh', 'lutung-kekua', 'lelipi-selem', 'lutung-pecalang'];

    /** How many parents were added in each period: [count, min days ago, max days ago]. */
    private const PARENT_BUCKETS = [
        [5, 0, 0],      // today
        [5, 1, 1],      // yesterday
        [10, 2, 6],     // last 7 days
        [15, 7, 29],    // last month
        [20, 30, 89],   // 1–3 months ago
        [20, 90, 179],  // 3–6 months ago
        [25, 180, 364], // 6–12 months ago
    ];

    private const MALE_PREFIX = ['I Wayan', 'I Made', 'I Nyoman', 'I Ketut', 'I Putu', 'I Kadek', 'I Komang', 'I Gede'];
    private const FEMALE_PREFIX = ['Ni Luh', 'Ni Made', 'Ni Nyoman', 'Ni Ketut', 'Ni Putu', 'Ni Kadek', 'Ni Komang', 'Ni Wayan'];
    private const MALE_NAMES = ['Sudarsana', 'Artawan', 'Suardana', 'Mahendra', 'Wirawan', 'Darmawan', 'Adnyana', 'Sutama', 'Arsana', 'Wiguna', 'Pratama', 'Santika', 'Yudiana', 'Arimbawa', 'Suarjaya'];
    private const FEMALE_NAMES = ['Ayu Lestari', 'Sri Wahyuni', 'Dewi Sartika', 'Ratna Sari', 'Wulandari', 'Kartika', 'Purnamasari', 'Puspitasari', 'Ariani', 'Suastini', 'Sukmawati', 'Indrayani', 'Krisna Dewi', 'Paramitha'];
    private const BOY_NAMES = ['Putu Arya', 'Made Bagus', 'Komang Raka', 'Gede Bayu', 'Kadek Yoga', 'Wayan Dharma', 'Ketut Agus', 'Nyoman Surya', 'Putu Krisna', 'Made Satria'];
    private const GIRL_NAMES = ['Putu Intan', 'Made Sari', 'Komang Gita', 'Kadek Sinta', 'Ketut Laras', 'Wayan Ayu', 'Nyoman Dewi', 'Putu Kirana', 'Made Wulan', 'Kadek Tari'];

    protected Carbon $now;

    /** @var array<int, true> every timestamp (in seconds) already used, real or demo, to keep them all distinct */
    protected array $usedTimes = [];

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
        $parentIds = DB::table('users')->where('email', 'like', '%@'.self::EMAIL_DOMAIN)->pluck('user_id');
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
            ->whereIn('story_id', self::STORY_IDS)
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

    protected function seedFamilies(array $missionIds, array $reflections, array $badges): void
    {
        $password = Hash::make(self::PASSWORD);
        $number = 0;

        foreach (self::PARENT_BUCKETS as [$count, $minDays, $maxDays]) {
            for ($i = 0; $i < $count; $i++) {
                $number++;
                $created = $this->timeOnDay(mt_rand($minDays, $maxDays));
                $name = $this->parentName();
                $slug = Str::slug($name);

                $parentId = DB::table('users')->insertGetId([
                    'username' => $slug.'-'.$number,
                    'password' => $password,
                    'name' => $name,
                    // Balinese names: "Ni …" is a woman (Ibu), "I …" a man (Ayah) (D-59)
                    'gender' => str_starts_with($name, 'Ni ') ? 'female' : 'male',
                    'email' => $slug.'.'.$number.'@'.self::EMAIL_DOMAIN,
                    // About half have a phone number (unique demo range 62877…).
                    'no_tlp' => mt_rand(0, 1) ? '62877'.str_pad((string) $number, 8, '0', STR_PAD_LEFT) : null,
                    'role' => 'parent',
                    'created_at' => $created,
                    'updated_at' => $created,
                ]);

                $kids = mt_rand(1, 3);
                $siblingNames = []; // siblings never share a name
                for ($k = 0; $k < $kids; $k++) {
                    $this->seedChild($parentId, $created, $missionIds, $reflections, $badges, $siblingNames);
                }
            }
        }
    }

    /**
     * @param  list<string>  $siblingNames  names already given to this parent's kids (updated here)
     */
    protected function seedChild(int $parentId, Carbon $parentCreated, array $missionIds, array $reflections, array $badges, array &$siblingNames): void
    {
        $isGirl = (bool) mt_rand(0, 1);
        $created = $this->randomIn($parentCreated->copy()->addMinutes(5), $this->now)
            ?? $this->randomIn($parentCreated, $this->now);
        if (! $created) {
            return; // parent added too recently for a kid
        }

        // A name none of the siblings has yet (10 names per list, at most 3 kids).
        $name = $this->pick(array_values(array_diff($isGirl ? self::GIRL_NAMES : self::BOY_NAMES, $siblingNames)));
        $siblingNames[] = $name;

        $childId = DB::table('children')->insertGetId([
            'parent_id' => $parentId,
            'name' => $name,
            'birth_date' => $this->now->copy()->subYears(mt_rand(3, 9))->subDays(mt_rand(0, 364))->toDateString(),
            'gender' => $isGirl ? 'female' : 'male',
            'created_at' => $created,
            'updated_at' => $created,
        ]);

        $score = 0;
        $lastActivity = $created;
        $storyIds = array_keys($missionIds);   // the stories this run uses (D-60)
        shuffle($storyIds);

        // Each step only happens if there is time for it before "now"
        // (a kid added a few minutes ago has not read anything yet).
        foreach (array_slice($storyIds, 0, mt_rand(1, 4)) as $storyId) {
            $started = $this->randomIn($created->copy()->addHour(), $this->now);
            if (! $started) {
                break;
            }
            $completed = mt_rand(1, 100) <= 70
                ? $this->randomIn($started->copy()->addMinutes(10), $this->earliest($started->copy()->addDays(3), $this->now))
                : null;

            DB::table('story_progress')->insert([
                'child_id' => $childId, 'story_id' => $storyId,
                'status' => $completed ? 'completed' : 'progress',
                'read_count' => $completed ? mt_rand(1, 3) : 0, // Frekuensi Baca on Rekap
                'started_at' => $started, 'completed_at' => $completed, 'updated_at' => $completed ?? $started,
            ]);
            $lastActivity = $this->latest($lastActivity, $completed ?? $started);

            if (! $completed) {
                continue;
            }

            // Missions and reflection, both after finishing the story.
            // A story without missions or questions has no tries of that kind (D-60).
            [$done, $missionEnd] = $missionIds[$storyId] === [] ? [0, $completed] : $this->seedAttempt(
                'mission', $childId, $storyId, $completed,
                array_map(fn ($id) => ['id' => $id, 'correct' => true], $missionIds[$storyId]),
                6 * 60, 75
            );
            [, $reflectionEnd] = ($reflections[$storyId] ?? []) === [] ? [0, $completed] : $this->seedAttempt(
                'reflection', $childId, $storyId, $completed, $reflections[$storyId], 30, 80
            );
            // Same as Child::starTotals(): only missions give stars (one try per story here).
            $score += $done * Child::STARS_PER_MISSION;
            $lastActivity = $this->latest($lastActivity, $this->latest($missionEnd, $reflectionEnd));
        }

        // Demo badges: earned when the kid's score reaches the badge minimum. If the last
        // activity is right at "now" (no free minute left), the badge comes just after it,
        // as the app would give it at that save (D-46, D-60).
        foreach ($badges as $badge) {
            $earned = $score >= $badge['min']
                ? ($this->randomIn($lastActivity, $this->earliest($lastActivity->copy()->addDay(), $this->now))
                    ?? $this->claim($lastActivity->copy()->addSecond()))
                : null;
            if ($earned) {
                DB::table('child_badges')->insert([
                    'child_id' => $childId, 'badge_id' => $badge['id'], 'earned_at' => $earned,
                    'created_at' => $earned, 'updated_at' => $earned,
                ]);
                $lastActivity = $this->latest($lastActivity, $earned);
            }
        }

        // About 1 in 20 kids was later deleted by the parent: kept as "Nonaktif" (soft delete).
        if (mt_rand(1, 100) <= 5) {
            $deleted = $this->randomIn($lastActivity, $this->now);
            if ($deleted) {
                DB::table('children')->where('child_id', $childId)->update(['deleted_at' => $deleted, 'updated_at' => $deleted]);
            }
        }
    }

    /**
     * One mission or reflection attempt with its answers, starting after $after.
     * Missions: answer true = "Sudah" ($goodChance %). Reflections: answer is the
     * kid's Iya/Tidak, right $goodChance % of the time.
     *
     * @param  list<array{id: int, correct: bool}>  $items
     * @return array{0: int, 1: Carbon} [good answers (0 if the try is not finished), time of the last step]
     */
    protected function seedAttempt(string $type, int $childId, string $storyId, Carbon $after, array $items, int $maxGapMinutes, int $goodChance): array
    {
        $start = $this->randomIn($after, $this->earliest($after->copy()->addDays(2), $this->now));
        if (! $start) {
            return [0, $after];
        }

        $attemptId = DB::table("{$type}_attempts")->insertGetId([
            'child_id' => $childId, 'story_id' => $storyId, 'attempt_number' => 1, "{$type}_progress" => 0,
            'status' => 'progress', 'started_at' => $start, 'completed_at' => null, 'updated_at' => $start,
        ]);

        $time = $start;
        $answered = 0;
        $good = 0;
        foreach ($items as $item) {
            $next = $this->randomIn($time, $this->earliest($time->copy()->addMinutes($maxGapMinutes), $this->now));
            if (! $next) {
                break; // no time left: the rest is still open
            }
            $time = $next;
            $isGood = mt_rand(1, 100) <= $goodChance;
            $answered++;
            $good += (int) $isGood;
            DB::table("{$type}_answers")->insert([
                "{$type}_attempt_id" => $attemptId, "{$type}_id" => $item['id'],
                'answer' => $type === 'mission' ? $isGood : ($isGood ? $item['correct'] : ! $item['correct']),
                'answered_at' => $time, 'updated_at' => $time,
            ]);
        }

        $finished = $answered === count($items);
        DB::table("{$type}_attempts")->where("{$type}_attempt_id", $attemptId)->update([
            // Missions: % marked "Sudah". Reflections: % of questions answered.
            "{$type}_progress" => (int) round(($type === 'mission' ? $good : $answered) / count($items) * 100),
            'status' => $finished ? 'completed' : 'progress',
            'completed_at' => $finished ? $time : null,
            'updated_at' => $time,
        ]);

        // An unfinished try earns nothing (star rule in Child::starTotals()).
        return [$finished ? $good : 0, $time];
    }

    /**
     * A free (not yet used) random time strictly after $from and not later than $to.
     * Null when there is less than a minute between them, or no free second is left.
     */
    protected function randomIn(Carbon $from, Carbon $to): ?Carbon
    {
        $low = $from->getTimestamp() + 1;
        $high = $to->getTimestamp();
        if ($high - $low < 59) {
            return null;
        }

        for ($try = 0; $try < 20; $try++) {
            $ts = mt_rand($low, $high);
            if (! isset($this->usedTimes[$ts])) {
                return $this->take($ts);
            }
        }
        for ($ts = $high; $ts >= $low; $ts--) {
            if (! isset($this->usedTimes[$ts])) {
                return $this->take($ts);
            }
        }

        return null;
    }

    protected function parentName(): string
    {
        $isFemale = (bool) mt_rand(0, 1);

        return $isFemale
            ? $this->pick(self::FEMALE_PREFIX).' '.$this->pick(self::FEMALE_NAMES)
            : $this->pick(self::MALE_PREFIX).' '.$this->pick(self::MALE_NAMES);
    }

    protected function pick(array $list): string
    {
        return $list[mt_rand(0, count($list) - 1)];
    }

    /** A free random time on the day $daysAgo days back (today: at least 30 minutes before now). */
    protected function timeOnDay(int $daysAgo): Carbon
    {
        $start = $this->now->copy()->startOfDay()->subDays($daysAgo)->subSecond();
        $end = $daysAgo === 0 ? $this->now->copy()->subMinutes(30) : $start->copy()->addDay();

        return $this->randomIn($start, $end) ?? $this->randomIn($start, $this->now) ?? $this->claim($start);
    }

    /** Mark the timestamps that already exist (real data) as used, so demo times never repeat them. */
    protected function reserveExistingTimes(): void
    {
        $columns = [
            'users' => ['created_at'], 'children' => ['created_at', 'deleted_at'],
            'story_progress' => ['started_at', 'completed_at'],
            'mission_attempts' => ['started_at'], 'reflection_attempts' => ['started_at'],
            'mission_answers' => ['answered_at'], 'reflection_answers' => ['answered_at'],
            'child_badges' => ['earned_at'],
        ];
        foreach ($columns as $table => $cols) {
            foreach ($cols as $col) {
                foreach (DB::table($table)->whereNotNull($col)->pluck($col) as $value) {
                    $this->usedTimes[Carbon::parse($value)->getTimestamp()] = true;
                }
            }
        }
    }

    protected function earliest(Carbon $a, Carbon $b): Carbon
    {
        return $a->lessThan($b) ? $a : $b;
    }

    protected function latest(Carbon $a, Carbon $b): Carbon
    {
        return $a->greaterThan($b) ? $a : $b;
    }

    /** The first free second at or after $time (used for the fixed story/badge times a year ago). */
    protected function claim(Carbon $time): Carbon
    {
        $ts = $time->getTimestamp();
        while (isset($this->usedTimes[$ts])) {
            $ts++;
        }

        return $this->take($ts);
    }

    protected function take(int $timestamp): Carbon
    {
        $this->usedTimes[$timestamp] = true;

        return Carbon::createFromTimestamp($timestamp, $this->now->getTimezone());
    }
}
