<div class="flex {{ $message->user_id === auth()->id() ? 'justify-end' : 'justify-start' }}">
    <div class="max-w-[70%] {{ $message->user_id === auth()->id() ? 'bg-purple-600' : 'bg-white/10' }} rounded-2xl px-4 py-2">
        <p>{{ $message->body }}</p>
        <div class="text-xs text-white/40 text-right mt-1">{{ $message->created_at->diffForHumans() }}</div>
    </div>
</div>
