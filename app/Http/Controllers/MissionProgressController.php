<?php

namespace App\Http\Controllers;

use App\Models\Child;
use App\Models\Story;
use App\Services\MissionProgressService;
use App\Support\MissionRewards;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;

class MissionProgressController extends Controller
{
    private const CHILD_SESSION_KEY = 'active_child_id';

    /**
     * The story run of ChildProgressController (D-31): {child, story, step}.
     * Misi opens at step 3 (after Refleksi); a finished try unlocks Rekap (step 4).
     * Following the run is the folder's way (D-68).
     */
    private const STORY_FLOW_SESSION_KEY = 'story_flow';
    private const STEP_MISI = 3;
    private const STEP_REKAP = 4;

    public function __construct(private readonly MissionProgressService $missionProgress)
    {
    }

    /** Show database-driven missions for the parent's currently selected child/story. */
    public function show(Request $request): View|RedirectResponse
    {
        $child = $this->activeChild($request);
        if ($child instanceof RedirectResponse) {
            return $child;
        }

        // Misi not reached yet in this kid's run (typed address, old tab, another kid):
        // back to Belajar Bersama with the "Pilih Cerita Dulu" popup, like the other story pages.
        $story = $this->runStory($child);
        if (! $story) {
            return redirect()->route('children.learn')->with('pick_story_first', true);
        }

        $missions = \Illuminate\Support\Facades\DB::table('missions')
            ->where('story_id', $story->story_id)
            ->orderBy('order_number')
            ->orderBy('mission_id')
            ->get(['mission_id', 'mission_text', 'illustration', 'order_number'])
            ->map(fn ($mission) => [
                'mission_id' => (int) $mission->mission_id,
                'title' => (string) $mission->mission_text,
                'illustration' => $mission->illustration
                    ? Storage::disk('public')->url($mission->illustration)
                    : null,
                'order_number' => (int) $mission->order_number,
            ])
            ->values()
            ->all();

        $snapshot = $this->missionProgress->latestSnapshot($child->child_id, $story->story_id);

        $missionProgressConfig = [
            'missions' => $missions,
            'attempt' => $snapshot['attempt'] ?? null,
            'answers' => $snapshot['answers'] ?? (object) [],
            'startUrl' => route('mission-progress.start'),
            'answerUrl' => route('mission-progress.answer'),
        ];

        $storyTitle = $story->title;

        return view('user.halaman_misi', compact(
            'child',
            'storyTitle',
            'missions',
            'missionProgressConfig'
        ));
    }

    /** Start the first attempt, resume an unfinished one, or explicitly restart a completed one. */
    public function start(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'restart' => ['sometimes', 'boolean'],
        ]);

        $child = $this->activeChild($request);
        if ($child instanceof RedirectResponse) {
            return response()->json(['message' => 'Pilih profil anak terlebih dahulu.'], 409);
        }

        $story = $this->activeStory($child);
        $snapshot = $this->missionProgress->startOrResume(
            $child->child_id,
            $story->story_id,
            (bool) ($validated['restart'] ?? false)
        );

        return response()->json([
            'message' => 'Progress misi berhasil dimuat.',
            ...$snapshot,
        ]);
    }

    /** Persist one Sudah/Belum answer and recalculate the attempt's progress/status. */
    public function answer(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'mission_id' => ['required', 'integer', 'min:1'],
            'answer' => ['required', 'boolean'],
        ]);

        $child = $this->activeChild($request);
        if ($child instanceof RedirectResponse) {
            return response()->json(['message' => 'Pilih profil anak terlebih dahulu.'], 409);
        }

        $story = $this->activeStory($child);
        $bestBefore = MissionRewards::bestDone($child->child_id, $story->story_id);
        $snapshot = $this->missionProgress->saveAnswer(
            $child->child_id,
            $story->story_id,
            (int) $validated['mission_id'],
            (bool) $validated['answer']
        );

        // The last mission answered: the try is finished. Give the badges the new stars
        // reach and prepare Rekap's popups (D-63; a completed try can't be answered again,
        // so this runs once per try). "reward" = {gained, full} for the Misi popup (D-66).
        // Rekap opens from now on in this run (folder's way, D-68).
        if ($snapshot['attempt']['status'] === 'completed') {
            $snapshot['reward'] = MissionRewards::finished($child->child_id, $story->story_id, $bestBefore);

            $run = session(self::STORY_FLOW_SESSION_KEY);
            $run['step'] = max((int) ($run['step'] ?? 0), self::STEP_REKAP);
            session([self::STORY_FLOW_SESSION_KEY => $run]);
        }

        return response()->json([
            'message' => 'Jawaban berhasil disimpan.',
            ...$snapshot,
        ]);
    }

    /** Resolve only a child that belongs to the authenticated Parent. */
    private function activeChild(Request $request): Child|RedirectResponse
    {
        $ownChildren = Child::query()->where('parent_id', $request->user()->user_id);

        if ($request->filled('anak')) {
            $child = $ownChildren->findOrFail((int) $request->query('anak'));
        } else {
            $child = $ownChildren->find(session(self::CHILD_SESSION_KEY));
        }

        if (! $child) {
            session()->forget(self::CHILD_SESSION_KEY);

            return redirect()->route('children.index');
        }

        session([self::CHILD_SESSION_KEY => $child->child_id]);

        return $child;
    }

    /**
     * The story of this kid's run if it has reached Misi and is still published; null
     * otherwise. The run must belong to this kid, so switching to another child never
     * opens the first child's story (D-68).
     */
    private function runStory(Child $child): ?Story
    {
        $run = session(self::STORY_FLOW_SESSION_KEY);
        if (
            ! is_array($run)
            || (int) ($run['child'] ?? 0) !== (int) $child->child_id
            || (int) ($run['step'] ?? 0) < self::STEP_MISI
            || ! is_string($run['story'] ?? null)
            || trim($run['story']) === ''
        ) {
            return null;
        }

        return Story::query()
            ->where('status', 'active')
            ->whereKey($run['story'])
            ->first();
    }

    /** The saves (start, answer) are strict: no Misi in this kid's run means 404, nothing saved. */
    private function activeStory(Child $child): Story
    {
        $story = $this->runStory($child);
        abort_unless($story !== null, 404, 'Pilih cerita terlebih dahulu.');

        return $story;
    }
}
