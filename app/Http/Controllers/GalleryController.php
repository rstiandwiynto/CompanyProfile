<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(Request $request): View
    {
        $type = $request->string('tipe')->trim()->toString();

        $galleries = Gallery::query()
            ->when(in_array($type, [Gallery::TYPE_PHOTO, Gallery::TYPE_VIDEO], true), function ($query) use ($type): void {
                $query->where('type', $type);
            })
            ->orderByDesc('is_featured')
            ->latest()
            ->orderBy('id')
            ->paginate(9)
            ->withQueryString();

        return view('public.gallery', [
            'galleries' => $galleries,
            'activeType' => $type,
        ]);
    }
}
