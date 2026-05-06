@extends('layouts.app')

@section('content')
<div class="premium-card flex h-[82vh] overflow-hidden border border-white/10 shadow-2xl">

    <div class="w-1/3 border-r border-white/10 bg-white/[0.02] flex flex-col">
        <div class="p-5 border-b border-white/10 bg-white/[0.03]">
            <h3 class="font-bold text-xl tracking-tight flex items-center gap-2">
                <span>💬</span> Messages
            </h3>
        </div>

        <div class="flex-1 overflow-y-auto custom-scrollbar">
            @forelse($conversations as $conv)
                @php
                    $other = $conv->users->where('id', '!=', auth()->id())->first();
                    // Agar aapne models me relations set kiye hain toh ye use karein:
                    $lastMsg = $conv->messages()->latest()->first();
                    $unread = $conv->unreadCountForUser ? $conv->unreadCountForUser(auth()->user()) : 0;
                @endphp

                <div onclick="loadChat({{ $conv->id }}, '{{ $other->username }}')"
                     id="conv-{{ $conv->id }}"
                     class="conv-item flex items-center gap-3 p-4 hover:bg-white/5 cursor-pointer transition-all border-b border-white/[0.03]">

                    <div class="relative">
                        <img src="{{ $other->avatar ?? 'https://ui-avatars.com/api/?background=7c3aed&color=fff&name='.urlencode($other->username) }}"
                             class="w-12 h-12 rounded-full border-2 border-purple-500/30">
                        <div class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 border-2 border-[#0a0a0f] rounded-full"></div>
                    </div>

                    <div class="flex-1 min-w-0">
                        <div class="flex justify-between items-center mb-0.5">
                            <span class="font-semibold truncate text-sm">{{ $other->username }}</span>
                            <span class="text-[10px] text-white/30">{{ $lastMsg ? $lastMsg->created_at->diffForHumans(null, true) : '' }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <p class="text-xs text-white/50 truncate pr-2">
                                {{ $lastMsg ? $lastMsg->body : 'Start a new conversation' }}
                            </p>
                            @if($unread > 0)
                                <span class="bg-purple-600 text-[10px] font-bold rounded-full h-5 w-5 flex items-center justify-center">
                                    {{ $unread }}
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-20">
                    <span class="text-4xl block mb-2 opacity-20">📥</span>
                    <p class="text-white/30 text-sm">No messages yet</p>
                </div>
            @endforelse
        </div>
    </div>

    <div class="flex-1 flex flex-col bg-white/[0.01]">

        <div id="chatHeaderBox" class="hidden p-4 border-b border-white/10 bg-white/[0.02] items-center justify-between">
            <div class="flex items-center gap-3">
                <div id="headerAvatar" class="w-9 h-9 rounded-full bg-gradient-to-r from-purple-500 to-pink-500 flex items-center justify-center font-bold text-xs"></div>
                <div>
                    <h4 id="chatHeaderName" class="font-bold text-sm">Username</h4>
                    <p class="text-[10px] text-green-400">Online</p>
                </div>
            </div>
            <div class="flex gap-4 opacity-50">
                <button>📞</button>
                <button>🎥</button>
                <button>ℹ️</button>
            </div>
        </div>

        <div id="chatMessages" class="flex-1 overflow-y-auto p-6 space-y-4 flex flex-col custom-scrollbar bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-80">
            <div class="flex-1 flex flex-col items-center justify-center text-center space-y-4 opacity-40">
                <div class="w-20 h-20 rounded-full bg-white/5 flex items-center justify-center text-4xl">💬</div>
                <p class="text-sm font-medium">Select a friend to start chatting</p>
            </div>
        </div>

        <div id="inputArea" class="hidden p-4 bg-white/[0.02] border-t border-white/10">
            <form id="chatForm" class="flex items-center gap-3" onsubmit="sendMessage(event)">
                <button type="button" class="text-xl opacity-40 hover:opacity-100 transition">😊</button>
                <button type="button" class="text-xl opacity-40 hover:opacity-100 transition">📎</button>

                <input type="text" id="messageInput" autocomplete="off"
                       class="flex-1 p-3 rounded-2xl bg-white/5 border border-white/10 focus:outline-none focus:border-purple-500/50 transition-all text-sm"
                       placeholder="Write a message...">

                <button class="bg-gradient-to-r from-purple-600 to-pink-600 p-3 rounded-xl shadow-lg shadow-purple-500/20 hover:scale-105 transition-all">
                    <svg viewBox="0 0 24 24" class="w-5 h-5 fill-white"><path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/></svg>
                </button>
            </form>
        </div>
    </div>
</div>

<style>
    /* Styling for bubble-like messages */
    .message-bubble {
        max-width: 75%;
        padding: 10px 16px;
        border-radius: 20px;
        font-size: 13.5px;
        line-height: 1.5;
        position: relative;
    }
    .mine {
        background: linear-gradient(135deg, #7c3aed 0%, #ec4899 100%);
        color: white;
        border-bottom-right-radius: 4px;
        align-self: flex-end;
    }
    .theirs {
        background: rgba(255, 255, 255, 0.08);
        color: #f1f5f9;
        border-bottom-left-radius: 4px;
        align-self: flex-start;
    }
    .conv-item.active {
        background: rgba(124, 58, 237, 0.1);
        border-left: 3px solid #7c3aed;
    }
    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 10px; }
</style>

<script>
let currentChatId = null;

function loadChat(id, username) {
    currentChatId = id;

    // UI Update
    document.querySelectorAll('.conv-item').forEach(el => el.classList.remove('active'));
    document.getElementById(`conv-${id}`).classList.add('active');
    document.getElementById('chatHeaderBox').classList.remove('hidden');
    document.getElementById('chatHeaderBox').classList.add('flex');
    document.getElementById('inputArea').classList.remove('hidden');
    document.getElementById('chatHeaderName').innerText = username;
    document.getElementById('headerAvatar').innerText = username.substring(0,2).toUpperCase();

    // Fetch Messages
    fetch(`/chat/${id}`)
        .then(res => res.json())
        .then(data => {
            let html = '';
            data.messages.forEach(msg => {
                html += `
                    <div class="message-bubble ${msg.mine ? 'mine' : 'theirs'}">
                        ${msg.text}
                        <div class="text-[9px] opacity-40 mt-1">${msg.time ?? ''}</div>
                    </div>
                `;
            });
            const chatBox = document.getElementById('chatMessages');
            chatBox.innerHTML = html;
            chatBox.scrollTop = chatBox.scrollHeight;
        });
}

function sendMessage(e) {
    e.preventDefault();
    let input = document.getElementById('messageInput');
    let text = input.value;
    if (!text || !currentChatId) return;

    // Send via AJAX
    fetch(`/chat/${currentChatId}/send`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ message: text })
    })
    .then(res => res.json())
    .then(() => {
        input.value = '';
        loadChat(currentChatId, document.getElementById('chatHeaderName').innerText);
    });
}
</script>
@endsection
