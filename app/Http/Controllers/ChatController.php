<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function index()
    {
        $conversations = Auth::user()->conversations()->with(['users', 'messages' => function($q) {
            $q->latest()->limit(1);
        }])->get();
        return view('chat.index', compact('conversations'));
    }

    public function show(User $user)
    {
        $conversation = Conversation::whereHas('users', fn($q) => $q->where('user_id', Auth::id()))
            ->whereHas('users', fn($q) => $q->where('user_id', $user->id))
            ->first();
        if (!$conversation) {
            $conversation = Conversation::create();
            $conversation->users()->attach([Auth::id(), $user->id]);
        }
        $messages = $conversation->messages()->with('user')->get();
        $conversation->markAsReadForUser(Auth::user());
        return view('chat.show', compact('conversation', 'user', 'messages'));
    }

    public function sendMessage(Request $request, Conversation $conversation)
    {
        $request->validate(['body' => 'required|string|max:1000']);
        $message = $conversation->messages()->create([
            'user_id' => Auth::id(),
            'body' => $request->body,
            'type' => 'text',
        ]);
        if ($request->ajax()) {
            return view('components.message', compact('message'))->render();
        }
        return back();
    }
}
