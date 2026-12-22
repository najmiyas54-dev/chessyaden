<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function store(Request $request)
    {
        $request->validate(['content' => 'required|string|max:1000']);

        Message::create([
            'sender_name' => $request->sender_name ?? 'Anonymous',
            'content' => $request->content,
        ]);

        return back()->with('success', 'Pesan terkirim! 💌');
    }

    public function index()
    {
        $messages = Message::latest()->get();
        return view('pesan', compact('messages'));
    }

    public function update(Request $request, Message $message)
    {
        $request->validate(['content' => 'required|string|max:1000']);
        $message->update(['content' => $request->content]);
        return back()->with('success', 'Pesan diperbarui!');
    }

    public function reply(Request $request, Message $message)
    {
        $request->validate(['reply' => 'required|string|max:1000']);
        $message->update([
            'reply' => $request->reply,
            'reply_by' => auth()->user()->name,
        ]);
        return back()->with('success', 'Balasan terkirim!');
    }

    public function destroyReply(Message $message)
    {
        $message->update(['reply' => null, 'reply_by' => null]);
        return back()->with('success', 'Balasan dihapus!');
    }

    public function destroy(Message $message)
    {
        $message->delete();
        return back()->with('success', 'Pesan dihapus!');
    }
}
