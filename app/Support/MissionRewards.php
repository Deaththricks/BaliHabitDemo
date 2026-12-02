<?php

namespace App\Support;

use App\Models\Child;
use Illuminate\Support\Facades\DB;

/**
 * What happens after a child finishes a Misi try (D-63): badges and Rekap's popups.
 *
 * Gandhi's Misi page (MissionProgressController) saves each answer itself; when the
 * last mission is answered the try is "completed" and finished() runs:
 * - Child::awardBadges() gives every badge the new star total reaches (D-46);
 * - the new badges wait in BadgePopup until that child's next Rekap or Belajar
 *   Bersama shows the "Lencana Baru!" popup once (D-47, D-90);
 * - "mission_result" tells Rekap whether to show "Bintang Sudah Penuh" (D-29):
 *   no new stars because the story already had every star.
 * It returns {gained, full} for the Misi page's own popup ("+N Bintang Diperoleh!", D-66).
 */
final class MissionRewards
{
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
        BadgePopup::remember(Child::awardBadges([$childId]));

        $bestAfter = self::bestDone($childId, $storyId);
        $total = DB::table('missions')->where('story_id', $storyId)->count();
        $result = [
            'gained' => ($bestAfter - $bestBefore) * Child::STARS_PER_MISSION,
            'full' => $total > 0 && $bestAfter >= $total,
        ];
        session()->flash('mission_result', $result);

        return $result;
    }
}
