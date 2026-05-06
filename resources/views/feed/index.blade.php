@extends('layouts.app')

@section('title', 'Feed')

@section('content')
<!-- Stories row -->
<div class="flex gap-4 overflow-x-auto pb-4 mb-4">
    @foreach($stories as $userId => $userStories)
    <div class="text-center flex-shrink-0">
        <div class="w-16 h-16 rounded-full ring-2 ring-purple-500 p-0.5">
            <img src="{{ $userStories[0]->user->avatar }}" class="rounded-full w-full h-full object-cover">
        </div>
        <p class="text-xs mt-1">{{ $userStories[0]->user->username }}</p>
    </div>
    @endforeach
</div>

<!-- Posts -->
@foreach($posts as $post)
<div class="post-card mb-6 overflow-hidden">
    <div class="p-4 flex items-center gap-3">
        <img src="{{ $post->user->avatar }}" class="w-10 h-10 rounded-full">
        <div><strong>{{ $post->user->username }}</strong> @if($post->location)<span class="text-xs text-white/40 ml-1">{{ $post->location }}</span>@endif</div>
    </div>
    <!-- Carousel -->
    <div class="relative">
        @foreach($post->media as $media)
            @if($media->type == 'image')
                <img src="{{ asset('storage/'.$media->path) }}" class="w-full max-h-[500px] object-cover">
            @else
                <video src="{{ asset('storage/'.$media->path) }}" controls class="w-full max-h-[500px]"></video>
            @endif
        @endforeach
    </div>
    <div class="p-4">
        <div class="flex gap-4 text-2xl">
            <button class="like-btn {{ $post->isLikedBy(auth()->user()) ? 'liked' : '' }}" data-post="{{ $post->id }}">❤️</button>
            <a href="{{ route('Post.show', $post) }}">💬</a>
            <button class="bookmark-btn" data-post="{{ $post->id }}">{{ auth()->user()->hasBookmarked($post) ? '🔖' : '📌' }}</button>
        </div>
        <p class="font-semibold mt-2">{{ $post->likes->count() }} likes</p>
        <p><strong>{{ $post->user->username }}</strong> {{ $post->caption }}</p>
    </div>
</div>
@endforeach
{{ $posts->links() }}
@endsection
