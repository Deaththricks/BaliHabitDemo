<?php

namespace App\Support;

use App\Models\Child;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * What happens after a child finishes a Misi try (D-63): badges and Rekap's popups.
 *
 * Gandhi's Misi page (MissionProgressController) saves each answer itself; when the
 * last mission is answered the try is "completed" and finished() runs:
 * - Child::awardBadges() gives every badge the new star total reaches (D-46);
 * - the new badges wait in the session until that child's Rekap shows the
 *   "Lencana Baru!" popup once (D-47, takeNewBadges());
 * - "mission_result" tells Rekap whether to show "Bintang Sudah Penuh" (D-29):
 *   no new stars because the story already had every star.
 * It returns {gained, full} for the Misi page's own popup ("+N Bintang Diperoleh!", D-66).
 */
final class MissionRewards
{
    /** Session key: {child: id, badges: [badge ids]} until Rekap shows them. */
    private const NEW_BADGES_KEY = 'new_badges';

    /** The child's best finished try on this story: how many missions were "Sudah". */
    public static function bestDone(int $childId, string $storyId): int
    {
        return Child::bestMissionsDone([$childId])[$childId][$storyId] ?? 0;
    }

    /**
     * Call right after a try became completed; $bestBefore = bestDone() before that answer.
     *
     * @return array{gained: int, full: bool} stars gained by this try, and whether the story now has every star
     */
    public static function finished(int $childId, string $storyId, int $bestBefore): array
    {
        $earned = fn () => DB::table('child_badges')->where('child_id', $childId)->pluck('badge_id')->map(fn ($id) => (int) $id);
        $earnedBefore = $earned();
        Child::awardBadges([$childId]);
        self::rememberNewBadges($childId, $earned()->diff($earnedBefore)->values()->all());

        $bestAfter = self::bestDone($childId, $storyId);
        $total = DB::table('missions')->where('story_id', $storyId)->count();
        $result = [
            'gained' => ($bestAfter - $bestBefore) * Child::STARS_PER_MISSION,
            'full' => $total > 0 && $bestAfter >= $total,
        ];
        session()->flash('mission_result', $result);

        return $result;
    }

    /**
     * The badges this child just got (name, description, icon), for Rekap's "Lencana Baru!"
     * popup, taken out of the session so they show once. Another child's list stays.
     */
    public static function takeNewBadges(int $childId): Collection
    {
        $saved = session(self::NEW_BADGES_KEY);
        if (! is_array($saved) || ($saved['child'] ?? null) !== $childId) {
            return collect();
        }
        session()->forget(self::NEW_BADGES_KEY);

        return DB::table('badges')
            ->whereIn('badge_id', $saved['badges'] ?? [])
            ->orderBy('minimum_stars')
            ->get(['name', 'description', 'icon']);
    }

    /** Adds badges just given to the list Rekap shows once. */
    private static function rememberNewBadges(int $childId, array $badgeIds): void
    {
        if ($badgeIds === []) {
            return;
        }

        $saved = session(self::NEW_BADGES_KEY);
        $earlier = is_array($saved) && ($saved['child'] ?? null) === $childId ? $saved['badges'] : [];
        session([self::NEW_BADGES_KEY => ['child' => $childId, 'badges' => array_values(array_unique([...$earlier, ...$badgeIds]))]]);
    }
}
