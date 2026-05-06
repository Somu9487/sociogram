@extends('layouts.app')

@section('content')
<div class="bg-card rounded-2xl p-6">
    <h2 class="text-2xl font-bold mb-4">Saved Posts</h2>
    @if($posts->count())
    <div class="grid grid-cols-3 gap-1">
        @foreach($posts as $post)
        <a href="{{ route('post.show', $post) }}">
            @foreach($post->media->take(1) as $media)
            <img src="{{ asset('storage/'.$media->path) }}" class="aspect-square object-cover w-full">
            @endforeach
        </a>
        @endforeach
    </div>
    {{ $posts->links() }}
    @else
    <p class="text-center text-white/50 py-12">No saved posts yet.</p>
    @endif
</div>
@endsection
