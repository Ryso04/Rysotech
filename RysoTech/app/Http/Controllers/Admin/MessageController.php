<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Message;

class MessageController extends Controller
{
public function index(Request $request)
{
    $messages = Message::query()
        ->when($request->filter === 'unread', fn ($q) => $q->whereNull('read_at'))
        ->latest()
        ->paginate(15)
        ->withQueryString();

    return view('admin.messages.index', [
        'messages' => $messages,
        'filter'   => $request->filter,
    ]);
}

public function show(Message $message)
{
    if (is_null($message->read_at)) {
        $message->update(['read_at' => now()]);
    }

    return view('admin.messages.show', compact('message'));
}

public function toggleRead(Message $message)
{
    $message->update(['read_at' => $message->read_at ? null : now()]);

    return back()->with('success', $message->read_at ? 'Message marqué comme lu.' : 'Message marqué comme non lu.');
}

public function destroy(Message $message)
{
    $message->delete();

    return redirect()->route('admin.messages.index')->with('success', 'Message supprimé.');
}
}
