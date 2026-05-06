@extends('layouts.app')

@section('content')
<div class="bg-card rounded-2xl overflow-hidden flex flex-col h-[80vh]">
    <!-- Header -->
    <div class="p-4 border-b border-white/10 flex items-center gap-3">
        <a href="{{ route('chat.index') }}" class="text-white/70 hover:text-white">←</a>
        <img src="{{ $user->avatar }}" class="w-10 h-10 rounded-full">
        <strong class="text-xl">{{ $user->username }}</strong>
    </div>

    <!-- Messages -->
    <div class="flex-1 overflow-y-auto p-4 space-y-3" id="messagesContainer">
        @foreach($messages as $msg)
            @include('components.message', ['message' => $msg])
        @endforeach
        <div id="scrollTarget"></div>
    </div>

    <!-- Message Input -->
    <form class="p-4 border-t border-white/10 flex gap-2" id="messageForm">
        @csrf
        <input type="text" name="body" placeholder="Message..." class="flex-1 bg-black/30 rounded-full p-2 px-4" autocomplete="off">
        <button type="submit" class="bg-purple-600 px-5 rounded-full">Send</button>
    </form>
</div>

<script>
    const container = document.getElementById('messagesContainer');
    const scroll = () => document.getElementById('scrollTarget')?.scrollIntoView({ behavior: 'smooth' });
    scroll();

    document.getElementById('messageForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        let input = e.target.querySelector('input[name="body"]');
        let body = input.value.trim();
        if(!body) return;
        let formData = new FormData();
        formData.append('body', body);
        let res = await fetch("{{ route('chat.message.send', $conversation) }}", {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: formData
        });
        let html = await res.text();
        container.insertAdjacentHTML('beforeend', html);
        input.value = '';
        scroll();
    });
</script>
@endsection
