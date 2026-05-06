@extends('layouts.app')

@section('content')
<div>
    <h2 class="text-2xl font-bold mb-2">#{{ $tag->name }}</h2>
    <p class="text-white/50 mb-4">{{ $tag->posts_count }} posts</p>
    <div class="columns-2 md:columns-3 gap-1 space-y-1">
        @foreach($posts as $post)
        <a href="{{ route('post.show', $post) }}" class="block break-inside-avoid mb-1">
            @foreach($post->media->take(1) as $media)
            <img src="{{ asset('storage/'.$media->path) }}" class="w-full rounded-lg">
            @endforeach
        </a>
        @endforeach
    </div>
    {{ $posts->links() }}
</div>
@endsection
