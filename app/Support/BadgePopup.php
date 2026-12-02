<?php

namespace App\Support;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * The "Lencana Baru!" popup's waiting list (D-47, D-90): badges a child got but hasn't
 * been shown yet.
 * - Filled when a Misi save gives badges (MissionRewards::finished()) and when an admin
 *   saves a badge that kids already have enough stars for (Admin\BadgeController).
 * - Shown once, on that child's next Rekap Cerita or Belajar Bersama, whichever opens first.
 * - Kept in Laravel's cache (the existing `cache` table), one entry per child with no
 *   expiry, so it survives logout and session expiry. No new table or column.
 *   `php artisan cache:clear` empties it; the badges themselves stay in child_badges.
 */
final class BadgePopup
{
    private const KEY = 'badge_popup.child.';

    /**
     * Adds badges just given to each child's waiting list.
     *
     * @param  array<int, list<int>>  $badgeIdsByChild  [child_id => [badge_id, …]], as Child::awardBadges() returns it
     */
    public static function remember(array $badgeIdsByChild): void
    {
        $badgeIdsByChild = array_filter($badgeIdsByChild);
        if ($badgeIdsByChild === []) {
            return;
        }

        $keys = array_map(fn ($childId) => self::KEY.$childId, array_keys($badgeIdsByChild));
        $waiting = Cache::many($keys);

        $lists = [];
        foreach ($badgeIdsByChild as $childId => $badgeIds) {
            $earlier = $waiting[self::KEY.$childId] ?? [];
            $lists[self::KEY.$childId] = array_values(array_unique([...(is_array($earlier) ? $earlier : []), ...$badgeIds]));
        }
        Cache::putMany($lists); // no expiry: it waits until the child's page opens
    }

    /**
     * Takes this child's waiting badges out of the list, so they show once. Only badges
     * the child still has are returned (an admin may have raised a minimum or deleted the
     * badge since, D-78), lowest minimum first, with name, description and icon.
     */
    public static function take(int $childId): Collection
    {
        $badgeIds = Cache::pull(self::KEY.$childId);
        if (! is_array($badgeIds) || $badgeIds === []) {
            return collect();
        }

        return DB::table('badges')
            ->join('child_badges', 'child_badges.badge_id', '=', 'badges.badge_id')
            ->where('child_badges.child_id', $childId)
            ->whereIn('badges.badge_id', $badgeIds)
            ->orderBy('badges.minimum_stars')
            ->get(['badges.name', 'badges.description', 'badges.icon']);
    }
}
