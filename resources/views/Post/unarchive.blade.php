{{-- resources/views/posts/unarchive.blade.php --}}
@extends('layouts.app')

@section('title', 'Unarchive Post')

@section('content')
<div class="max-w-md mx-auto">
    <div class="premium-card p-8 text-center space-y-6">
        <img src="{{ asset('storage/' . $post->media->first()->path) }}"
             class="w-40 h-40 object-cover rounded-xl mx-auto">

        <h3 class="text-xl font-semibold">Unarchive this post?</h3>
        <p class="text-muted">It will appear on your profile again.</p>

        <div class="flex justify-center gap-3">
            <form action="{{ route('Post.unarchive', $post->id) }}" method="POST">
                @csrf
                <button type="submit" class="btn-gradient px-6 py-2">Yes, Unarchive</button>
            </form>
            <a href="{{ route('archive.index') }}" class="btn-secondary px-6 py-2 rounded-xl border border-white/10">
                Cancel
            </a>
        </div>
    </div>
</div>
@endsection
