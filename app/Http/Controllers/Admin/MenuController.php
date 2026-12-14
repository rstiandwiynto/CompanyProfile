<?php

namespace App\Http\Controllers\Admin;

use App\Concerns\HandlesUploadedMedia;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreMenuRequest;
use App\Http\Requests\Admin\UpdateMenuRequest;
use App\Models\Menu;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MenuController extends Controller
{
    use HandlesUploadedMedia;

    public function index(Request $request): View
    {
        $search = $request->string('q')->trim()->toString();
        $category = $request->string('category')->trim()->toString();

        $menus = Menu::query()
            ->when($search !== '', fn (Builder $q) => $q->where('name', 'like', '%'.$search.'%'))
            ->when(array_key_exists($category, Menu::CATEGORIES), fn (Builder $q) => $q->where('category', $category))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.menus.index', [
            'menus' => $menus,
            'categories' => Menu::CATEGORIES,
            'activeSearch' => $search,
            'activeCategory' => $category,
        ]);
    }

    public function create(): View
    {
        return view('admin.menus.create', [
            'categories' => Menu::CATEGORIES,
            'artTypes' => Menu::ART_TYPES,
        ]);
    }

    public function store(StoreMenuRequest $request): RedirectResponse
    {
        $data = $this->prepareMenuData($request->validated(), $request);

        if ($request->hasFile('image')) {
            $data['image'] = $this->replacePublicFile($request->file('image'), 'menus');
        }

        Menu::create($data);

        return redirect()->route('admin.menus.index')
            ->with('success', 'Menu produk berhasil ditambahkan.');
    }

    public function edit(Menu $menu): View
    {
        return view('admin.menus.edit', [
            'menu' => $menu,
            'categories' => Menu::CATEGORIES,
            'artTypes' => Menu::ART_TYPES,
        ]);
    }

    public function update(UpdateMenuRequest $request, Menu $menu): RedirectResponse
    {
        $data = $this->prepareMenuData($request->validated(), $request);

        if ($request->hasFile('image')) {
            $data['image'] = $this->replacePublicFile($request->file('image'), 'menus', $menu->image);
        }

        $menu->update($data);

        return redirect()->route('admin.menus.index')
            ->with('success', 'Menu produk berhasil diperbarui.');
    }

    public function destroy(Menu $menu): RedirectResponse
    {
        $this->deletePublicFileIfManaged($menu->image);
        $menu->delete();

        return redirect()->route('admin.menus.index')
            ->with('success', 'Menu produk berhasil dihapus.');
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function prepareMenuData(array $validated, Request $request): array
    {
        $validated['category_label'] = Menu::CATEGORIES[$validated['category']];
        $validated['is_hot'] = $request->boolean('is_hot');
        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);
        $validated['art_type'] = $validated['art_type'] ?? $this->defaultArtForCategory($validated['category']);

        return $validated;
    }

    private function defaultArtForCategory(string $category): string
    {
        return match ($category) {
            Menu::CATEGORY_PASTRY => 'croissant',
            Menu::CATEGORY_BEVERAGE => 'coffee',
            Menu::CATEGORY_DESSERT => 'icecream',
            default => 'bun',
        };
    }
}
