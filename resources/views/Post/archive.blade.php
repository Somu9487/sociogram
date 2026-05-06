{{-- resources/views/posts/archive.blade.php --}}
@extends('layouts.app')

@section('title', 'Archived Posts')

@section('content')
<div class="space-y-6">
    <h2 class="text-3xl font-bold tracking-tight">📦 Archived Posts</h2>

    @if($archivedPosts->count())
        <div class="grid grid-cols-3 gap-1.5 md:gap-4">
            @foreach($archivedPosts as $post)
                <div class="relative group">
                    <img src="{{ asset('storage/' . $post->media->first()->path) }}"
                         class="w-full h-40 object-cover rounded-xl">

                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition rounded-xl
                                flex items-center justify-center">
                        <a href="{{ route('Post.unarchive.confirm', $post->id) }}"
                           class="bg-white/20 backdrop-blur px-4 py-2 rounded-full text-white text-sm hover:bg-white/30">
                            📥 Unarchive
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
        {{ $archivedPosts->links() }}
    @else
        <div class="premium-card p-10 text-center text-muted">
            No archived posts yet.
        </div>
    @endif
</div>
@endsection
