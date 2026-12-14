<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactMessageController extends Controller
{
    public function index(Request $request): View
    {
        $filter = $request->string('status')->trim()->toString();

        $messages = ContactMessage::query()
            ->when($filter === 'unread', fn (Builder $q) => $q->where('is_read', false))
            ->when($filter === 'read', fn (Builder $q) => $q->where('is_read', true))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.messages.index', [
            'messages' => $messages,
            'activeFilter' => $filter,
        ]);
    }

    public function show(ContactMessage $message): View
    {
        if (! $message->is_read) {
            $message->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
        }

        return view('admin.messages.show', [
            'messageItem' => $message,
        ]);
    }

    public function toggleRead(ContactMessage $message): RedirectResponse
    {
        $nextRead = ! $message->is_read;

        $message->update([
            'is_read' => $nextRead,
            'read_at' => $nextRead ? now() : null,
        ]);

        return back()->with('success', $nextRead ? 'Pesan ditandai sudah dibaca.' : 'Pesan ditandai belum dibaca.');
    }

    public function destroy(ContactMessage $message): RedirectResponse
    {
        $message->delete();

        return redirect()->route('admin.messages.index')
            ->with('success', 'Pesan pengunjung berhasil dihapus.');
    }
}
