<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Owns Mission attempt lifecycle, answer persistence, and progress calculation.
 * Mission master data is read-only here; Dev 2 owns Mission CRUD.
 */
class MissionProgressService
{
    /**
     * Return the latest attempt for this child/story, without creating one.
     */
    public function latestSnapshot(int $childId, string $storyId): ?array
    {
        $attempt = DB::table('mission_attempts')
            ->where('child_id', $childId)
            ->where('story_id', $storyId)
            ->orderByDesc('attempt_number')
            ->first();

        return $attempt ? $this->snapshot($attempt, $storyId) : null;
    }

    /**
     * Resume an unfinished attempt. A new attempt after completion is only
     * created when the user explicitly requests restart=true.
     */
    public function startOrResume(int $childId, string $storyId, bool $restart = false): array
    {
        return DB::transaction(function () use ($childId, $storyId, $restart): array {
            // Serialize attempt creation for the same child, including the first attempt.
            DB::table('children')->where('child_id', $childId)->lockForUpdate()->first();

            $totalMissions = DB::table('missions')->where('story_id', $storyId)->count();
            if ($totalMissions < 1) {
                throw ValidationException::withMessages([
                    'mission' => 'Cerita ini belum memiliki misi yang dapat dikerjakan.',
                ]);
            }

            $latest = DB::table('mission_attempts')
                ->where('child_id', $childId)
                ->where('story_id', $storyId)
                ->orderByDesc('attempt_number')
                ->lockForUpdate()
                ->first();

            if ($latest && $latest->status === 'progress') {
                return $this->snapshot($latest, $storyId);
            }

            if ($latest && $latest->status === 'completed' && ! $restart) {
                return $this->snapshot($latest, $storyId);
            }

            $now = now();
            $attemptNumber = $latest ? ((int) $latest->attempt_number + 1) : 1;

            $attemptId = DB::table('mission_attempts')->insertGetId([
                'child_id' => $childId,
                'story_id' => $storyId,
                'attempt_number' => $attemptNumber,
                'mission_progress' => 0,
                'status' => 'progress',
                'started_at' => $now,
                'completed_at' => null,
                'updated_at' => $now,
            ]);

            $attempt = DB::table('mission_attempts')
                ->where('mission_attempt_id', $attemptId)
                ->first();

            return $this->snapshot($attempt, $storyId);
        });
    }

    /**
     * Store the child's response. true=Sudah, false=Belum.
     * mission_progress is the percentage of master missions marked Sudah.
     * Attempt status becomes completed when every mission has been answered,
     * including answers marked Belum.
     */
    public function saveAnswer(int $childId, string $storyId, int $missionId, bool $answer): array
    {
        return DB::transaction(function () use ($childId, $storyId, $missionId, $answer): array {
            DB::table('children')->where('child_id', $childId)->lockForUpdate()->first();

            $mission = DB::table('missions')
                ->where('mission_id', $missionId)
                ->where('story_id', $storyId)
                ->first();

            if (! $mission) {
                abort(404, 'Misi tidak ditemukan untuk cerita yang sedang dipilih.');
            }

            $totalMissions = DB::table('missions')->where('story_id', $storyId)->count();
            if ($totalMissions < 1) {
                throw ValidationException::withMessages([
                    'mission' => 'Cerita ini belum memiliki misi yang dapat dikerjakan.',
                ]);
            }

            $attempt = DB::table('mission_attempts')
                ->where('child_id', $childId)
                ->where('story_id', $storyId)
                ->orderByDesc('attempt_number')
                ->lockForUpdate()
                ->first();

            if (! $attempt) {
                $now = now();
                $attemptId = DB::table('mission_attempts')->insertGetId([
                    'child_id' => $childId,
                    'story_id' => $storyId,
                    'attempt_number' => 1,
                    'mission_progress' => 0,
                    'status' => 'progress',
                    'started_at' => $now,
                    'completed_at' => null,
                    'updated_at' => $now,
                ]);
                $attempt = DB::table('mission_attempts')->where('mission_attempt_id', $attemptId)->first();
            }

            // A completed attempt is immutable. To answer again, the child must start a new attempt.
            if ($attempt->status === 'completed') {
                abort(409, 'Attempt ini sudah selesai. Gunakan tindakan Ulangi Misi untuk memulai attempt baru.');
            }

            $now = now();
            DB::table('mission_answers')->updateOrInsert(
                [
                    'mission_attempt_id' => $attempt->mission_attempt_id,
                    'mission_id' => $missionId,
                ],
                [
                    'answer' => $answer,
                    'answered_at' => $now,
                    'updated_at' => $now,
                ]
            );

            $missionIds = DB::table('missions')
                ->where('story_id', $storyId)
                ->pluck('mission_id');

            $answerRows = DB::table('mission_answers')
                ->where('mission_attempt_id', $attempt->mission_attempt_id)
                ->whereIn('mission_id', $missionIds)
                ->get(['mission_id', 'answer']);

            $answeredCount = $answerRows->count();
            $doneCount = $answerRows->where('answer', 1)->count();
            $progress = (int) round(($doneCount / $totalMissions) * 100);
            $status = $answeredCount >= $totalMissions ? 'completed' : 'progress';
            $completedAt = $status === 'completed'
                ? ($attempt->completed_at ?? $now)
                : null;

            DB::table('mission_attempts')
                ->where('mission_attempt_id', $attempt->mission_attempt_id)
                ->update([
                    'mission_progress' => $progress,
                    'status' => $status,
                    'completed_at' => $completedAt,
                    'updated_at' => $now,
                ]);

            $updatedAttempt = DB::table('mission_attempts')
                ->where('mission_attempt_id', $attempt->mission_attempt_id)
                ->first();

            return $this->snapshot($updatedAttempt, $storyId);
        });
    }

    /** Build a frontend-safe snapshot; child and story ownership are resolved by the controller. */
    private function snapshot(object $attempt, string $storyId): array
    {
        $missionIds = DB::table('missions')
            ->where('story_id', $storyId)
            ->pluck('mission_id');

        $answerRows = DB::table('mission_answers')
            ->where('mission_attempt_id', $attempt->mission_attempt_id)
            ->whereIn('mission_id', $missionIds)
            ->get(['mission_id', 'answer']);

        $answers = [];
        foreach ($answerRows as $row) {
            $answers[(string) $row->mission_id] = (bool) $row->answer;
        }

        $total = $missionIds->count();
        $answered = count($answers);
        $done = $answerRows->where('answer', 1)->count();

        return [
            'attempt' => [
                'attempt_number' => (int) $attempt->attempt_number,
                'mission_progress' => (int) $attempt->mission_progress,
                'status' => (string) $attempt->status,
                'completed_at' => $attempt->completed_at,
            ],
            'answers' => $answers,
            'total_missions' => $total,
            'answered_count' => $answered,
            'done_count' => $done,
        ];
    }
}
