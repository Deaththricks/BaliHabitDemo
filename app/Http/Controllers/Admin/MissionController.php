<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mission;
use App\Models\Story;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\UploadedFile;
use RuntimeException;
use Throwable;

class MissionController extends Controller
{
    /**
     * Daftar cerita beserta jumlah misinya.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $query = Story::query()->withCount('missions');

        if ($search !== '') {
            $query->where('title', 'like', "%{$search}%");
        }

        $stories = $query
            ->orderBy('story_order')
            ->paginate(5)
            ->withQueryString();

        return view('admin.mission_management', compact('stories', 'search'));
    }

    /**
     * Form tambah misi.
     * Hanya cerita aktif yang dapat dipilih.
     */
    public function create(): View
    {
        $stories = Story::query()
            ->where('status', 'active')
            ->orderBy('story_order')
            ->get();

        return view('admin.tambah_misi', compact('stories'));
    }

    /**
     * Menyimpan satu atau beberapa misi untuk sebuah cerita.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'story_id' => ['required', 'string', 'exists:stories,story_id'],
            'missions' => ['required', 'array', 'min:1'],
            'missions.*.mission_text' => ['required', 'string'],
            'missions.*.illustration' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],
        ]);

        $storedPaths = [];

        try {
            DB::transaction(function () use ($validated, &$storedPaths) {
                $story = Story::query()
                    ->where('story_id', $validated['story_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($story->status !== 'active') {
                    throw ValidationException::withMessages([
                        'story_id' => 'Misi hanya dapat ditambahkan pada cerita yang aktif.',
                    ]);
                }

                $nextOrder = (int) Mission::query()
                    ->where('story_id', $story->story_id)
                    ->max('order_number');

                foreach (array_values($validated['missions']) as $index => $item) {
                    $illustrationPath = null;

                    if (!empty($item['illustration'])) {
                        $illustrationPath = $this->storeIllustration(
                            $item['illustration']
                        );

                        $storedPaths[] = $illustrationPath;
                    }

                    Mission::create([
                        'story_id' => $story->story_id,
                        'mission_text' => $item['mission_text'],
                        'illustration' => $illustrationPath,
                        'answer' => false,
                        'order_number' => $nextOrder + $index + 1,
                    ]);
                }
            });
        } catch (Throwable $exception) {
            if ($storedPaths) {
                Storage::disk('public')->delete($storedPaths);
            }

            throw $exception;
        }

        return redirect()
            ->route('admin.missions.index')
            ->with('success', 'Misi berhasil ditambahkan.');
    }

    /**
     * Form edit misi berdasarkan query ?story=...
     */
    public function edit(Request $request): View|RedirectResponse
    {
        $storyId = $request->query('story');

        if (!$storyId) {
            return redirect()
                ->route('admin.missions.index')
                ->with('error', 'Pilih cerita terlebih dahulu.');
        }

        $story = Story::query()
            ->with('missions')
            ->where('story_id', $storyId)
            ->firstOrFail();

        $stories = Story::query()
            ->orderBy('story_order')
            ->get();

        return view('admin.edit_misi', compact('story', 'stories'));
    }

    /**
     * Memperbarui misi lama, menambahkan misi baru,
     * dan menghapus misi yang dikeluarkan dari form.
     */
    public function update(Request $request, string $storyId): RedirectResponse
    {
        $validated = $request->validate([
            'missions' => ['required', 'array', 'min:1'],
            'missions.*.mission_id' => ['nullable', 'integer', 'min:1'],
            'missions.*.mission_text' => ['required', 'string'],
            'missions.*.illustration' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],
        ]);

        $newPaths = [];
        $oldPaths = [];

        try {
            DB::transaction(function () use (
                $validated,
                $storyId,
                &$newPaths,
                &$oldPaths
            ) {
                Story::query()
                    ->where('story_id', $storyId)
                    ->lockForUpdate()
                    ->firstOrFail();

                $existingMissions = Mission::query()
                    ->where('story_id', $storyId)
                    ->orderBy('order_number')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy(fn ($mission) => (int) $mission->mission_id);

                $keptIds = [];

                foreach (array_values($validated['missions']) as $index => $item) {
                    $missionId = !empty($item['mission_id'])
                        ? (int) $item['mission_id']
                        : null;

                    $data = [
                        'mission_text' => $item['mission_text'],
                        'order_number' => $index + 1,
                    ];

                    if ($missionId !== null) {
                        if (!$existingMissions->has($missionId)) {
                            throw ValidationException::withMessages([
                                'missions' => 'Data misi tidak sesuai dengan cerita yang dipilih.',
                            ]);
                        }

                        if (in_array($missionId, $keptIds, true)) {
                            throw ValidationException::withMessages([
                                'missions' => 'Terdapat ID misi yang dikirim lebih dari satu kali.',
                            ]);
                        }

                        $mission = $existingMissions->get($missionId);

                        if (!empty($item['illustration'])) {
                            $newPath = $this->storeIllustration(
                                $item['illustration']
                            );

                            $newPaths[] = $newPath;

                            if ($mission->illustration) {
                                $oldPaths[] = $mission->illustration;
                            }

                            $data['illustration'] = $newPath;
                        }

                        $mission->update($data);
                        $keptIds[] = $missionId;
                    } else {
                        $illustrationPath = null;

                        if (!empty($item['illustration'])) {
                            $illustrationPath = $this->storeIllustration(
                                $item['illustration']
                            );

                            $newPaths[] = $illustrationPath;
                        }

                        Mission::create([
                            'story_id' => $storyId,
                            'mission_text' => $item['mission_text'],
                            'illustration' => $illustrationPath,
                            'answer' => false,
                            'order_number' => $index + 1,
                        ]);
                    }
                }

                $removedMissions = $existingMissions->reject(
                    fn ($mission) => in_array(
                        (int) $mission->mission_id,
                        $keptIds,
                        true
                    )
                );

                if ($removedMissions->isNotEmpty()) {
                    $removedIds = $removedMissions
                        ->pluck('mission_id')
                        ->all();

                    $hasAttempts = DB::table('mission_attempts')
                        ->where('story_id', $storyId)
                        ->exists();

                    $hasAnswers = DB::table('mission_answers')
                        ->whereIn('mission_id', $removedIds)
                        ->exists();

                    if ($hasAttempts || $hasAnswers) {
                        throw ValidationException::withMessages([
                            'missions' => 'Misi tidak dapat dihapus karena cerita ini sudah memiliki riwayat pengerjaan anak.',
                        ]);
                    }

                    foreach ($removedMissions as $mission) {
                        if ($mission->illustration) {
                            $oldPaths[] = $mission->illustration;
                        }
                    }

                    Mission::query()
                        ->whereIn('mission_id', $removedIds)
                        ->delete();
                }
            });
        } catch (Throwable $exception) {
            if ($newPaths) {
                Storage::disk('public')->delete($newPaths);
            }

            throw $exception;
        }

        if ($oldPaths) {
            Storage::disk('public')->delete(array_unique($oldPaths));
        }

        return redirect()
            ->route('admin.missions.index')
            ->with('success', 'Misi berhasil diperbarui.');
    }

    /**
     * Detail misi berdasarkan cerita.
     */
    public function show(Request $request): View|RedirectResponse
    {
        $storyId = $request->query('story');

        if (!$storyId) {
            return redirect()
                ->route('admin.missions.index')
                ->with('error', 'Pilih cerita terlebih dahulu.');
        }

        $story = Story::query()
            ->with('missions')
            ->where('story_id', $storyId)
            ->firstOrFail();

        return view('admin.lihat_misi', compact('story'));
    }

    /**
     * Menghapus seluruh misi dalam satu cerita.
     * Ditolak jika cerita sudah memiliki riwayat pengerjaan.
     */
    public function destroy(string $storyId): RedirectResponse
    {
        $story = Story::query()
            ->where('story_id', $storyId)
            ->firstOrFail();

        $missions = $story->missions()->get();

        $hasAttempts = DB::table('mission_attempts')
            ->where('story_id', $storyId)
            ->exists();

        $hasAnswers = DB::table('mission_answers')
            ->whereIn('mission_id', $missions->pluck('mission_id'))
            ->exists();

        if ($hasAttempts || $hasAnswers) {
            return redirect()
                ->route('admin.missions.index')
                ->with(
                    'error',
                    'Misi tidak dapat dihapus karena cerita ini sudah memiliki riwayat pengerjaan anak.'
                );
        }

        $illustrations = $missions
            ->pluck('illustration')
            ->filter()
            ->values()
            ->all();

        DB::transaction(function () use ($storyId) {
            Mission::query()
                ->where('story_id', $storyId)
                ->lockForUpdate()
                ->get();

            Mission::query()
                ->where('story_id', $storyId)
                ->delete();
        });

        if ($illustrations) {
            Storage::disk('public')->delete($illustrations);
        }

        return redirect()
            ->route('admin.missions.index')
            ->with('success', 'Seluruh misi dalam cerita berhasil dihapus.');
    }

    /**
     * Menyimpan ilustrasi misi pada public storage.
     */
    private function storeIllustration(UploadedFile $file): string
    {
        $path = $file->store('missions/illustrations', 'public');

        if (!$path) {
            throw new RuntimeException('Gagal menyimpan ilustrasi misi.');
        }

        return $path;
    }
}
