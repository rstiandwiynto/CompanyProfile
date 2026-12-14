<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\Menu;
use App\Models\News;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $latestNews = News::query()
            ->published()
            ->with(['category', 'author'])
            ->latest('published_at')
            ->take(3)
            ->get();

        $featuredGalleries = Gallery::query()
            ->orderByDesc('is_featured')
            ->latest()
            ->take(5)
            ->get();

        $showcaseSlides = Gallery::query()
            ->where('type', Gallery::TYPE_VIDEO)
            ->where('file_path', 'not like', '%VIDEO_ANNIVERSARY_ROTIO_11_TAHUN%')
            ->orderByDesc('is_featured')
            ->orderBy('id')
            ->get();

        $menus = Menu::query()
            ->active()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $menuItems = $menus->map->toShowcaseArray()->values();
        $signatureMenu = $menus->firstWhere('category', Menu::CATEGORY_SIGNATURE) ?? $menus->first();

        return view('public.home', [
            'latestNews' => $latestNews,
            'featuredGalleries' => $featuredGalleries,
            'showcaseSlides' => $showcaseSlides,
            'menuItems' => $menuItems,
            'signatureMenu' => $signatureMenu,
        ]);
    }
}
