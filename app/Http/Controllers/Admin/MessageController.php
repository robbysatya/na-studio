<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MessageController extends Controller
{
    public function index(Request $request): View
    {
        $query = Message::query()->latest();

        if ($request->query('status') === 'unread') {
            $query->where('is_read', false);
        }

        return view('admin.messages.index', [
            'messages' => $query->paginate(10)->withQueryString(),
            'status' => $request->query('status'),
        ]);
    }

    public function show(Message $message): View
    {
        return view('admin.messages.show', [
            'message' => $message,
        ]);
    }

    public function markRead(Message $message): RedirectResponse
    {
        $message->update(['is_read' => ! $message->is_read]);

        return back()->with('status', $message->is_read ? 'Pesan ditandai sudah dibaca.' : 'Pesan ditandai belum dibaca.');
    }

    public function destroy(Message $message): RedirectResponse
    {
        $message->delete();

        return redirect()
            ->route('admin.messages.index')
            ->with('status', 'Pesan dihapus.');
    }
}
