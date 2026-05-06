@extends('layouts.app')

@section('content')
<div class="bg-card rounded-xl p-6">
    <h2 class="text-2xl font-bold mb-4">Search results for "{{ $query }}"</h2>

    <!-- Users -->
    @if($users->count())
    <div class="mb-8">
        <h3 class="text-lg font-semibold mb-3">Users</h3>
        <div class="grid gap-3">
            @foreach($users as $user)
            <div class="flex items-center justify-between">
                <a href="{{ route('profile.show', $user->username) }}" class="flex items-center gap-3">
                    <img src="{{ $user->avatar }}" class="w-10 h-10 rounded-full">
                    <div>
                        <strong>{{ $user->username }}</strong>
                        <p class="text-sm text-white/50">{{ $user->name }}</p>
                    </div>
                </a>
                @if(Auth::id() !== $user->id)
                <form action="{{ route('follow.store', $user) }}" method="POST">
                    @csrf
                    <button class="px-4 py-1 rounded-full bg-purple-600 text-sm">Follow</button>
                </form>
                @endif
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Hashtags -->
    @if($hashtags->count())
    <div class="mb-8">
        <h3 class="text-lg font-semibold mb-3">Hashtags</h3>
        <div class="flex flex-wrap gap-2">
            @foreach($hashtags as $tag)
            <a href="{{ route('explore.hashtag', $tag->name) }}"
               class="bg-white/10 px-4 py-2 rounded-full hover:bg-purple-600/30 transition">
                #{{ $tag->name }} <span class="text-xs text-white/50">({{ $tag->posts_count }})</span>
            </a>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Posts -->
    @if($posts->count())
    <div>
        <h3 class="text-lg font-semibold mb-3">Posts</h3>
        <div class="grid grid-cols-3 gap-1">
            @foreach($posts as $post)
            <a href="{{ route('post.show', $post) }}">
                @foreach($post->media->take(1) as $media)
                <img src="{{ asset('storage/'.$media->path) }}" class="aspect-square object-cover w-full rounded-lg">
                @endforeach
            </a>
            @endforeach
        </div>
    </div>
    @endif

    @if($users->isEmpty() && $hashtags->isEmpty() && $posts->isEmpty())
    <p class="text-center text-white/50 py-12">No results found for "{{ $query }}"</p>
    @endif
</div>
@endsection
