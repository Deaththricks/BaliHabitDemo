<?php

namespace App\Http\Controllers;

use App\Models\Child;
use App\Models\Story;
use App\Services\MissionProgressService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;

class MissionProgressController extends Controller
{
    private const CHILD_SESSION_KEY = 'active_child_id';
    private const STORY_SESSION_KEY = 'active_story';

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

        $story = $this->activeStory();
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

        $story = $this->activeStory();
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

        $story = $this->activeStory();
        $snapshot = $this->missionProgress->saveAnswer(
            $child->child_id,
            $story->story_id,
            (int) $validated['mission_id'],
            (bool) $validated['answer']
        );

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

    /** Story context must be an active database Story selected by the parent-side flow. */
    private function activeStory(): Story
    {
        $storyId = session(self::STORY_SESSION_KEY);
        abort_unless(is_string($storyId) && trim($storyId) !== '', 404, 'Pilih cerita terlebih dahulu.');

        return Story::query()
            ->where('story_id', $storyId)
            ->where('status', 'active')
            ->firstOrFail();
    }
}
