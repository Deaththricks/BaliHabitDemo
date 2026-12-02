<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Story;
use App\Models\StoryPage;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use RuntimeException;
use Throwable;

class StoryPageController extends Controller
{
    private const MIN_PAGES = 5;
    private const MAX_PAGES = 12;

    /**
     * Menampilkan form tambah halaman untuk cerita yang dipilih.
     */
    public function create(Request $request): View|RedirectResponse
    {
        $storyId = $request->query('story_id');

        if (!$storyId) {
            return redirect()
                ->route('admin.stories.index')
                ->with('error', 'Pilih cerita terlebih dahulu sebelum menambahkan halaman.');
        }

        $story = Story::with('pages')->findOrFail($storyId);

        if ($story->pages->count() >= self::MAX_PAGES) {
            return redirect()
                ->route('admin.stories.show', $story->story_id)
                ->with('error', 'Cerita sudah mencapai batas maksimal 12 halaman.');
        }

        $usedPageNumbers = $story->pages
            ->pluck('page_number')
            ->map(fn ($number) => (int) $number)
            ->all();

        $nextPageNumber = collect(range(1, self::MAX_PAGES))
            ->first(fn ($number) => ! in_array($number, $usedPageNumbers, true));

        return view('admin.tambah_halaman_cerita', compact('story', 'nextPageNumber'));
    }

    /**
     * Menyimpan halaman cerita beserta ilustrasi dan audio tiga bahasa.
     */
    public function store(Request $request, string $storyId): RedirectResponse
    {
        $story = Story::findOrFail($storyId);

        if ($story->pages()->count() >= self::MAX_PAGES) {
            return redirect()
                ->route('admin.stories.show', $story->story_id)
                ->with('error', 'Cerita sudah mencapai batas maksimal 12 halaman.');
        }

        $validated = $request->validate([
            'page_number' => [
                'required',
                'integer',
                'min:1',
                'max:' . self::MAX_PAGES,
                Rule::unique('story_pages', 'page_number')
                    ->where(fn ($query) => $query->where('story_id', $story->story_id)),
            ],

            'illustration' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],

            'balinese_text' => [
                'required',
                'string',
                'max:5000',
            ],

            'balinese_audio' => [
                'required',
                'file',
                'mimes:mp3,wav',
                'max:5120',
            ],

            'indonesian_text' => [
                'required',
                'string',
                'max:5000',
            ],

            'indonesian_audio' => [
                'required',
                'file',
                'mimes:mp3,wav',
                'max:5120',
            ],

            'english_text' => [
                'required',
                'string',
                'max:5000',
            ],

            'english_audio' => [
                'required',
                'file',
                'mimes:mp3,wav',
                'max:5120',
            ],
        ], [
            'page_number.unique' => 'Nomor halaman tersebut sudah digunakan dalam cerita ini.',
            'illustration.max' => 'Ukuran ilustrasi maksimal 2 MB.',
            'balinese_audio.max' => 'Ukuran audio Bahasa Bali maksimal 5 MB.',
            'indonesian_audio.max' => 'Ukuran audio Bahasa Indonesia maksimal 5 MB.',
            'english_audio.max' => 'Ukuran English Audio maksimal 5 MB.',
        ]);

        $storedPaths = [];

        try {
            $fileDirectories = [
                'illustration' => 'stories/pages/illustrations',
                'balinese_audio' => 'stories/pages/audio/balinese',
                'indonesian_audio' => 'stories/pages/audio/indonesian',
                'english_audio' => 'stories/pages/audio/english',
            ];

            // Menyimpan semua file ke storage public.
            foreach ($fileDirectories as $field => $directory) {
                $path = $request->file($field)->store($directory, 'public');

                if (!$path) {
                    throw new RuntimeException('Gagal menyimpan file ' . $field . '.');
                }

                $storedPaths[$field] = $path;
            }

            DB::transaction(function () use ($story, $validated, $storedPaths) {
                // Mengunci data cerita selama proses penyimpanan.
                $lockedStory = Story::where('story_id', $story->story_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Memastikan jumlah halaman tidak melebihi 12.
                if ($lockedStory->pages()->count() >= self::MAX_PAGES) {
                    throw new RuntimeException(
                        'Cerita sudah mencapai batas maksimal 12 halaman.'
                    );
                }

                StoryPage::create([
                    'story_id' => $lockedStory->story_id,
                    'page_number' => $validated['page_number'],
                    'illustration' => $storedPaths['illustration'],

                    'balinese_text' => $validated['balinese_text'],
                    'balinese_audio' => $storedPaths['balinese_audio'],

                    'indonesian_text' => $validated['indonesian_text'],
                    'indonesian_audio' => $storedPaths['indonesian_audio'],

                    'english_text' => $validated['english_text'],
                    'english_audio' => $storedPaths['english_audio'],
                ]);
            });

        } catch (Throwable $exception) {

            // Menghapus file jika proses penyimpanan database gagal.
            if (!empty($storedPaths)) {
                Storage::disk('public')->delete(array_values($storedPaths));
            }

            if (
                $exception instanceof RuntimeException &&
                str_contains($exception->getMessage(), 'maksimal 12 halaman')
            ) {
                return redirect()
                    ->route('admin.stories.show', $story->story_id)
                    ->with('error', $exception->getMessage());
            }

            throw $exception;
        }

        return redirect()
            ->route('admin.stories.show', $story->story_id)
            ->with(
                'success',
                'Halaman ' . $validated['page_number'] . ' berhasil ditambahkan.'
            );
    }
    /**
     * Menghapus beberapa halaman cerita secara aman.
     * Jumlah halaman yang tersisa tidak boleh kurang dari MIN_PAGES.
     */
    public function bulkDestroy(Request $request, string $storyId): RedirectResponse
    {
        $validated = $request->validate([
            'page_ids' => ['required', 'array', 'min:1'],
            'page_ids.*' => ['required', 'integer', 'distinct'],
        ]);

        $pageIds = array_values(array_unique(
            array_map('intval', $validated['page_ids'])
        ));

        $result = DB::transaction(function () use ($storyId, $pageIds) {
            $lockedStory = Story::where('story_id', $storyId)
                ->lockForUpdate()
                ->firstOrFail();

            $pages = StoryPage::where('story_id', $lockedStory->story_id)
                ->whereIn('page_id', $pageIds)
                ->get();

            if ($pages->count() !== count($pageIds)) {
                return [
                    'error' => 'Satu atau beberapa halaman tidak ditemukan dalam cerita ini.',
                ];
            }

            $remainingCount = $lockedStory->pages()->count() - $pages->count();

            if ($remainingCount < self::MIN_PAGES) {
                return [
                    'error' => 'Penghapusan ditolak. Setiap cerita harus memiliki minimal 5 halaman.',
                ];
            }

            $paths = $pages->flatMap(fn (StoryPage $page) => [
                $page->illustration,
                $page->balinese_audio,
                $page->indonesian_audio,
                $page->english_audio,
            ])->filter()->unique()->values()->all();

            $deletedCount = $pages->count();

            foreach ($pages as $page) {
                $page->delete();
            }

            return [
                'deleted' => $deletedCount,
                'remaining' => $remainingCount,
                'paths' => $paths,
            ];
        }, 3);

        if (isset($result['error'])) {
            return back()->with('error', $result['error']);
        }

        if (! empty($result['paths'])) {
            Storage::disk('public')->delete($result['paths']);
        }

        return redirect()
            ->route('admin.stories.show', $storyId)
            ->with(
                'success',
                $result['deleted'] . ' halaman berhasil dihapus. Tersisa '
                . $result['remaining'] . ' halaman.'
            );
    }

    /**
     * Edit Halaman Cerita (D-73): one page of a story, opened from Detail Cerita with
     * ?story_id=...&page_id=... (the page must belong to that story).
     */
    public function edit(Request $request): View
    {
        $page = StoryPage::where('story_id', (string) $request->query('story_id'))
            ->findOrFail((int) $request->query('page_id'));
        $story = Story::findOrFail($page->story_id);

        $url = static fn (?string $path): string => $path ? asset('storage/' . ltrim($path, '/')) : '';

        return view('admin.edit_halaman_cerita', [
            'story' => $story,
            'page' => $page,
            'illustrationUrl' => $url($page->illustration),
            'audioUrls' => [
                'Bali' => $url($page->balinese_audio),
                'Indo' => $url($page->indonesian_audio),
                'Eng' => $url($page->english_audio),
            ],
        ]);
    }

    /**
     * Saves Edit Halaman Cerita (D-73): the page number (1-12, not used by another page of
     * this story) and the 3 texts; a new picture or audio only when one is chosen (same
     * file rules as Tambah Halaman). Old files are deleted after a successful save.
     */
    public function update(Request $request, string $storyId, int $pageId): RedirectResponse
    {
        $page = StoryPage::where('story_id', $storyId)->findOrFail($pageId);

        $validated = $request->validate([
            'page_number' => [
                'required',
                'integer',
                'min:1',
                'max:' . self::MAX_PAGES,
                Rule::unique('story_pages', 'page_number')
                    ->where(fn ($query) => $query->where('story_id', $storyId))
                    ->ignore($page->page_id, 'page_id'),
            ],
            'illustration' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'balinese_text' => ['required', 'string', 'max:5000'],
            'balinese_audio' => ['nullable', 'file', 'mimes:mp3,wav', 'max:5120'],
            'indonesian_text' => ['required', 'string', 'max:5000'],
            'indonesian_audio' => ['nullable', 'file', 'mimes:mp3,wav', 'max:5120'],
            'english_text' => ['required', 'string', 'max:5000'],
            'english_audio' => ['nullable', 'file', 'mimes:mp3,wav', 'max:5120'],
        ], [
            'page_number.required' => 'Urutan halaman wajib diisi.',
            'page_number.integer' => 'Urutan halaman harus berupa angka.',
            'page_number.min' => 'Urutan halaman paling kecil 1.',
            'page_number.max' => 'Urutan halaman paling besar ' . self::MAX_PAGES . '.',
            'page_number.unique' => 'Nomor halaman tersebut sudah digunakan dalam cerita ini.',
            'illustration.image' => 'Ilustrasi harus berupa gambar JPG atau PNG.',
            'illustration.mimes' => 'Ilustrasi harus berupa gambar JPG atau PNG.',
            'illustration.max' => 'Ukuran ilustrasi maksimal 2 MB.',
            'balinese_text.required' => 'Teks Bahasa Bali wajib diisi.',
            'indonesian_text.required' => 'Teks Bahasa Indonesia wajib diisi.',
            'english_text.required' => 'Teks Bahasa Inggris wajib diisi.',
            '*.mimes' => 'Audio harus berformat MP3 atau WAV.',
            'balinese_audio.max' => 'Ukuran audio Bahasa Bali maksimal 5 MB.',
            'indonesian_audio.max' => 'Ukuran audio Bahasa Indonesia maksimal 5 MB.',
            'english_audio.max' => 'Ukuran English Audio maksimal 5 MB.',
        ]);

        $fileDirectories = [
            'illustration' => 'stories/pages/illustrations',
            'balinese_audio' => 'stories/pages/audio/balinese',
            'indonesian_audio' => 'stories/pages/audio/indonesian',
            'english_audio' => 'stories/pages/audio/english',
        ];

        $newPaths = [];
        $oldPaths = [];

        try {
            // Only the files that were chosen are replaced.
            foreach ($fileDirectories as $field => $directory) {
                if (! $request->hasFile($field)) {
                    continue;
                }
                $path = $request->file($field)->store($directory, 'public');
                if (! $path) {
                    throw new RuntimeException('Gagal menyimpan file ' . $field . '.');
                }
                $newPaths[$field] = $path;
            }

            $values = [
                'page_number' => (int) $validated['page_number'],
                'balinese_text' => $validated['balinese_text'],
                'indonesian_text' => $validated['indonesian_text'],
                'english_text' => $validated['english_text'],
            ];
            foreach ($newPaths as $field => $path) {
                if ($page->{$field}) {
                    $oldPaths[] = $page->{$field};
                }
                $values[$field] = $path;
            }

            DB::transaction(fn () => $page->update($values));
        } catch (Throwable $exception) {
            // Remove the new files if the save failed; the old ones stay.
            if ($newPaths !== []) {
                Storage::disk('public')->delete(array_values($newPaths));
            }

            throw $exception;
        }

        if ($oldPaths !== []) {
            Storage::disk('public')->delete($oldPaths);
        }

        return redirect()
            ->route('admin.stories.show', $storyId)
            ->with('success', 'Halaman ' . $values['page_number'] . ' berhasil diperbarui.');
    }
}
