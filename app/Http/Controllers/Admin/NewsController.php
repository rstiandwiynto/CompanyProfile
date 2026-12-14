<?php

namespace App\Http\Controllers\Admin;

use App\Concerns\HandlesUploadedMedia;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreNewsRequest;
use App\Http\Requests\Admin\UpdateNewsRequest;
use App\Models\Category;
use App\Models\News;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class NewsController extends Controller
{
    use HandlesUploadedMedia;

    public function index(Request $request): View
    {
        $search = $request->string('q')->trim()->toString();
        $status = $request->string('status')->trim()->toString();

        $newsList = News::query()
            ->with(['category', 'author'])
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where('title', 'like', '%'.$search.'%');
            })
            ->when(in_array($status, [News::STATUS_DRAFT, News::STATUS_PUBLISHED], true), function (Builder $query) use ($status): void {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.news.index', [
            'newsList' => $newsList,
            'activeSearch' => $search,
            'activeStatus' => $status,
        ]);
    }

    public function create(): View
    {
        return view('admin.news.create', [
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(StoreNewsRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->resolveUniqueSlug($data['slug'] ?? null, $data['title']);
        $data['user_id'] = $request->user()->id;
        $data['published_at'] = $data['status'] === News::STATUS_PUBLISHED ? now() : null;

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $this->replacePublicFile($request->file('thumbnail'), 'news');
        }

        News::create($data);

        return redirect()->route('admin.news.index')
            ->with('success', 'Berita berhasil ditambahkan.');
    }

    public function edit(News $news): View
    {
        return view('admin.news.edit', [
            'article' => $news,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(UpdateNewsRequest $request, News $news): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->resolveUniqueSlug($data['slug'] ?? null, $data['title'], $news->id);

        if ($data['status'] === News::STATUS_PUBLISHED && ! $news->published_at) {
            $data['published_at'] = now();
        } elseif ($data['status'] === News::STATUS_DRAFT) {
            $data['published_at'] = null;
        }

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $this->replacePublicFile($request->file('thumbnail'), 'news', $news->thumbnail);
        }

        $news->update($data);

        return redirect()->route('admin.news.index')
            ->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(News $news): RedirectResponse
    {
        $this->deletePublicFileIfManaged($news->thumbnail);
        $news->delete();

        return redirect()->route('admin.news.index')
            ->with('success', 'Berita berhasil dihapus.');
    }

    private function resolveUniqueSlug(?string $slug, string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($slug ?: $title);
        $candidate = $base;
        $counter = 2;

        while (News::where('slug', $candidate)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $candidate = $base.'-'.$counter;
            $counter++;
        }

        return $candidate;
    }
}
