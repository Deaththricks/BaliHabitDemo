<?php

namespace App\Http\Controllers;

use App\Models\Story;
use Illuminate\View\View;

class PublicStoryController extends Controller
{
    /** Beranda publik menampilkan maksimal dua cerita Published. */
    public function home(): View
    {
        $featuredStories = Story::query()
            ->where('status', 'active')
            ->withCount('pages')
            ->orderBy('story_order')
            ->limit(2)
            ->get();

        return view('user.index', compact('featuredStories'));
    }

    /** Daftar publik menampilkan seluruh cerita Published. */
    public function index(): View
    {
        $stories = Story::query()
            ->where('status', 'active')
            ->withCount('pages')
            ->orderBy('story_order')
            ->get();

        return view('user.cerita', compact('stories'));
    }

    /** Preview hanya dapat diakses untuk cerita Published. */
    public function show(string $storyId): View
    {
        $story = Story::query()
            ->where('status', 'active')
            ->with(['pages' => function ($query) {
                $query->orderBy('page_number');
            }])
            ->withCount('pages')
            ->findOrFail($storyId);

        $previewPage = $story->pages->first();

        return view('user.detail_cerita', compact('story', 'previewPage'));
    }
}
