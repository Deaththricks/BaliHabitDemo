<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Child;
use App\Support\BadgeIcons;
use App\Support\BadgePopup;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Admin Lencana Management (D-38, D-39): add, view, edit and delete badges.
 * - Only the minimum stars are stored; the list shows the range up to the next badge.
 * - Each badge has one of the 14 design icons (App\Support\BadgeIcons).
 * - Deleting a badge also deletes the kids' "earned" rows for it (child_badges).
 * - Saving a badge gives it right away to every active kid who already has enough
 *   stars (D-46, Child::awardBadges()); kids also get badges after each Misi save.
 */
class BadgeController extends Controller
{
    public const MAX_NAME_LENGTH = 100;

    public const MAX_DESCRIPTION_LENGTH = 100;

    private const MAX_STARS = 100000;

    /** List, sorted by minimum stars. Search, pages and the Detail popup run in the browser. */
    public function index(): View
    {
        $badges = DB::table('badges')
            ->orderBy('minimum_stars')
            ->orderBy('badge_id')
            ->get(['badge_id', 'name', 'description', 'minimum_stars', 'icon']);

        $earned = DB::table('child_badges')
            ->groupBy('badge_id')
            ->selectRaw('badge_id, COUNT(*) AS total')
            ->pluck('total', 'badge_id');

        $rows = $badges->values()->map(function (object $badge, int $i) use ($badges, $earned) {
            $next = $badges[$i + 1] ?? null;

            return [
                'id' => (int) $badge->badge_id,
                'nama' => $badge->name,
                'deskripsi' => (string) $badge->description,
                'ikon' => BadgeIcons::key($badge->icon),
                'rentang' => $this->rangeLabel((int) $badge->minimum_stars, $next ? (int) $next->minimum_stars : null),
                'diperoleh' => (int) ($earned[$badge->badge_id] ?? 0),
            ];
        });

        return view('admin.lencana_management', ['rows' => $rows, 'icons' => BadgeIcons::forScript()]);
    }

    public function create(): View
    {
        return view('admin.tambah_lencana', ['badge' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        $values = $this->validatedBadge($request);
        $now = now();

        DB::table('badges')->insert($values + ['created_at' => $now, 'updated_at' => $now]);

        return redirect()->route('admin.badges.index')->with('success', 'Lencana berhasil disimpan.'.$this->givenNote());
    }

    public function edit(int $badgeId): View
    {
        return view('admin.edit_lencana', ['badge' => $this->findBadge($badgeId)]);
    }

    /** Saves the changes. If the minimum goes up, kids whose stars no longer reach it lose the
     *  badge (D-78); if it goes down, kids who now have enough stars get it right away. */
    public function update(Request $request, int $badgeId): RedirectResponse
    {
        $this->findBadge($badgeId);
        $values = $this->validatedBadge($request, $badgeId);

        $taken = DB::transaction(function () use ($badgeId, $values) {
            DB::table('badges')->where('badge_id', $badgeId)->update($values + ['updated_at' => now()]);

            return $this->takeAwayBelow($badgeId, $values['minimum_stars']);
        });

        $takenNote = $taken > 0 ? " {$taken} anak kehilangan lencana ini karena bintangnya belum mencapai minimum baru." : '';

        return redirect()->route('admin.badges.index')->with('success', 'Perubahan lencana berhasil disimpan.'.$takenNote.$this->givenNote());
    }

    /**
     * Removes the badge from kids whose total stars (Child::starTotals) are now below its
     * minimum, Nonaktif kids included. Returns how many lost it.
     */
    private function takeAwayBelow(int $badgeId, int $minimum): int
    {
        $holders = DB::table('child_badges')->where('badge_id', $badgeId)->pluck('child_id');
        if ($holders->isEmpty()) {
            return 0;
        }

        $stars = Child::starTotals($holders);
        $below = $holders->filter(fn ($childId) => ($stars[$childId] ?? 0) < $minimum)->values();
        if ($below->isEmpty()) {
            return 0;
        }

        return DB::table('child_badges')->where('badge_id', $badgeId)->whereIn('child_id', $below)->delete();
    }

    /** Hapus: the badge and every kid's "earned" row for it. */
    public function destroy(int $badgeId): RedirectResponse
    {
        $this->findBadge($badgeId);

        DB::transaction(function () use ($badgeId) {
            DB::table('child_badges')->where('badge_id', $badgeId)->delete();
            DB::table('badges')->where('badge_id', $badgeId)->delete();
        });

        return redirect()->route('admin.badges.index')->with('success', 'Lencana berhasil dihapus.');
    }

    /**
     * The checked form values, ready to save. Name and minimum stars must be unique
     * (a badge being edited may keep its own).
     *
     * @return array{name: string, description: string, icon: string, minimum_stars: int}
     */
    private function validatedBadge(Request $request, ?int $badgeId = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:'.self::MAX_NAME_LENGTH,
                Rule::unique('badges', 'name')->ignore($badgeId, 'badge_id')],
            'description' => ['required', 'string', 'max:'.self::MAX_DESCRIPTION_LENGTH],
            'icon' => ['required', 'string', Rule::in(BadgeIcons::keys())],
            'minimum_stars' => ['required', 'integer', 'min:1', 'max:'.self::MAX_STARS,
                Rule::unique('badges', 'minimum_stars')->ignore($badgeId, 'badge_id')],
        ], [
            'name.required' => 'Nama lencana wajib diisi.',
            'name.max' => 'Nama lencana maksimal '.self::MAX_NAME_LENGTH.' karakter.',
            'name.unique' => 'Nama lencana ini sudah dipakai. Pilih nama lain.',
            'description.required' => 'Deskripsi lencana wajib diisi.',
            'description.max' => 'Deskripsi maksimal '.self::MAX_DESCRIPTION_LENGTH.' karakter.',
            'icon.required' => 'Pilih salah satu ikon lencana.',
            'icon.in' => 'Pilih salah satu ikon lencana.',
            'minimum_stars.required' => 'Bintang minimal wajib diisi.',
            'minimum_stars.integer' => 'Bintang minimal harus berupa angka bulat.',
            'minimum_stars.min' => 'Bintang minimal paling sedikit 1.',
            'minimum_stars.max' => 'Bintang minimal paling banyak '.number_format(self::MAX_STARS, 0, ',', '.').'.',
            'minimum_stars.unique' => 'Sudah ada lencana dengan bintang minimal ini. Pilih angka lain.',
        ]);

        return [
            'name' => trim($data['name']),
            'description' => trim($data['description']),
            'icon' => (string) $data['icon'],
            'minimum_stars' => (int) $data['minimum_stars'],
        ];
    }

    /**
     * Gives badges to every active kid who has enough stars (D-46), keeps them for each
     * kid's "Lencana Baru!" popup (BadgePopup, D-90), and returns a note for the green
     * message, e.g. " 12 lencana langsung diberikan ke anak …", or "" if none.
     */
    private function givenNote(): string
    {
        $givenByChild = Child::awardBadges(Child::query()->pluck('child_id'));
        BadgePopup::remember($givenByChild);
        $given = array_sum(array_map('count', $givenByChild));

        return $given > 0 ? " {$given} lencana langsung diberikan ke anak yang bintangnya sudah cukup." : '';
    }

    private function findBadge(int $badgeId): object
    {
        return DB::table('badges')->where('badge_id', $badgeId)->first() ?? abort(404);
    }

    /** "5 – 9" up to the next badge's minimum, "30+" for the last badge, "5" if both ends are equal. */
    private function rangeLabel(int $minimum, ?int $nextMinimum): string
    {
        if ($nextMinimum === null) {
            return $minimum.'+';
        }

        $maximum = max($minimum, $nextMinimum - 1);

        return $maximum === $minimum ? (string) $minimum : $minimum.' – '.$maximum;
    }
}
