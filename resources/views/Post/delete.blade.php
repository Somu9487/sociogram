@extends('layouts.app')

@section('title', 'Delete Post')
@section('page_title', 'Delete Post')
@section('subtitle', 'This action cannot be undone')

@section('content')
<div class="max-w-md mx-auto text-center">
    <div class="text-6xl mb-4">⚠️</div>
    <h3 class="text-xl font-semibold">Are you sure you want to delete this post?</h3>
    <p class="text-gray-400 mt-2">This will permanently remove the post and all its media, comments, and likes.</p>

    <!-- Post Preview (optional) -->
    <div class="mt-6 p-4 rounded-xl bg-white/5 border border-white/10">
        @if($post->media->first())
            <img src="{{ asset('storage/' . $post->media->first()->path) }}" class="w-full rounded-lg max-h-64 object-cover">
        @endif
        <p class="mt-2 text-sm text-gray-300">{{ Str::limit($post->caption, 100) }}</p>
    </div>

    <div class="flex gap-3 justify-center mt-6">
        <form method="POST" action="{{ route('post.destroy', $post) }}">
            @csrf
            @method('DELETE')
            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-6 py-2 rounded-lg font-medium transition">
                Yes, delete permanently
            </button>
        </form>
        <a href="{{ route('post.show', $post) }}" class="px-4 py-2 rounded-lg bg-white/10 hover:bg-white/20">
            Cancel
        </a>
    </div>
</div>
@endsection
