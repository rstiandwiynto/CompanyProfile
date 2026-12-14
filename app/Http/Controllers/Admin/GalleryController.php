<?php

namespace App\Http\Controllers\Admin;

use App\Concerns\HandlesUploadedMedia;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreGalleryRequest;
use App\Http\Requests\Admin\UpdateGalleryRequest;
use App\Models\Gallery;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GalleryController extends Controller
{
    use HandlesUploadedMedia;

    public function index(Request $request): View
    {
        $type = $request->string('type')->trim()->toString();

        $galleries = Gallery::query()
            ->when(in_array($type, [Gallery::TYPE_PHOTO, Gallery::TYPE_VIDEO], true), function ($query) use ($type): void {
                $query->where('type', $type);
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.gallery.index', [
            'galleries' => $galleries,
            'activeType' => $type,
        ]);
    }

    public function create(): View
    {
        return view('admin.gallery.create');
    }

    public function store(StoreGalleryRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_featured'] = $request->boolean('is_featured');

        $directory = $data['type'] === Gallery::TYPE_VIDEO ? 'gallery/videos' : 'gallery/photos';
        $data['file_path'] = $this->replacePublicFile($request->file('file'), $directory);

        unset($data['file']);
        Gallery::create($data);

        return redirect()->route('admin.gallery.index')
            ->with('success', 'Item galeri berhasil ditambahkan.');
    }

    public function edit(Gallery $gallery): View
    {
        return view('admin.gallery.edit', [
            'gallery' => $gallery,
        ]);
    }

    public function update(UpdateGalleryRequest $request, Gallery $gallery): RedirectResponse
    {
        $data = $request->validated();
        $data['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('file')) {
            $directory = $data['type'] === Gallery::TYPE_VIDEO ? 'gallery/videos' : 'gallery/photos';
            $data['file_path'] = $this->replacePublicFile($request->file('file'), $directory, $gallery->file_path);
        }

        unset($data['file']);
        $gallery->update($data);

        return redirect()->route('admin.gallery.index')
            ->with('success', 'Item galeri berhasil diperbarui.');
    }

    public function destroy(Gallery $gallery): RedirectResponse
    {
        $this->deletePublicFileIfManaged($gallery->file_path);
        $gallery->delete();

        return redirect()->route('admin.gallery.index')
            ->with('success', 'Item galeri berhasil dihapus.');
    }
}
