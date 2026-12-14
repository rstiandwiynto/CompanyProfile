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
            ->orderByDesc('is_featured')
            ->orderByDesc('type')
            ->orderBy('id')
            ->take(15)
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
