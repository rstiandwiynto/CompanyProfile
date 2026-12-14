<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\News;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('q')->trim()->toString();
        $categorySlug = $request->string('kategori')->trim()->toString();

        $news = News::query()
            ->published()
            ->with(['category', 'author'])
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $subQuery) use ($search): void {
                    $subQuery->where('title', 'like', '%'.$search.'%')
                        ->orWhere('excerpt', 'like', '%'.$search.'%')
                        ->orWhere('content', 'like', '%'.$search.'%');
                });
            })
            ->when($categorySlug !== '', function (Builder $query) use ($categorySlug): void {
                $query->whereHas('category', fn (Builder $q) => $q->where('slug', $categorySlug));
            })
            ->latest('published_at')
            ->paginate(6)
            ->withQueryString();

        $categories = Category::query()
            ->withCount(['news' => fn (Builder $q) => $q->published()])
            ->orderBy('name')
            ->get();

        return view('public.news.index', [
            'newsList' => $news,
            'categories' => $categories,
            'activeSearch' => $search,
            'activeCategory' => $categorySlug,
        ]);
    }

    public function show(News $news): View
    {
        abort_unless($news->isPublished(), 404);

        $news->load(['category', 'author']);

        $relatedNews = News::query()
            ->published()
            ->with('category')
            ->where('id', '!=', $news->id)
            ->where('category_id', $news->category_id)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('public.news.show', [
            'article' => $news,
            'relatedNews' => $relatedNews,
        ]);
    }
}
