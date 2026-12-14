<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Gallery;
use App\Models\Menu;
use App\Models\News;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $stats = [
            'published_news' => News::where('status', News::STATUS_PUBLISHED)->count(),
            'draft_news' => News::where('status', News::STATUS_DRAFT)->count(),
            'categories' => Category::count(),
            'active_menus' => Menu::active()->count(),
            'total_menus' => Menu::count(),
            'photos' => Gallery::where('type', Gallery::TYPE_PHOTO)->count(),
            'videos' => Gallery::where('type', Gallery::TYPE_VIDEO)->count(),
            'unread_messages' => ContactMessage::where('is_read', false)->count(),
            'total_messages' => ContactMessage::count(),
            'users' => User::count(),
        ];

        $latestNews = News::query()
            ->with(['category', 'author'])
            ->latest()
            ->take(5)
            ->get();

        $recentMessages = ContactMessage::query()
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', [
            'stats' => $stats,
            'latestNews' => $latestNews,
            'recentMessages' => $recentMessages,
        ]);
    }
}
