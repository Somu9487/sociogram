@extends('layouts.app')

@section('title', 'Update Post')
@section('page_title', 'Update Post')
@section('subtitle', 'Edit your post caption & settings')

@section('content')
<div class="max-w-2xl mx-auto">
    <form method="POST" action="{{ route('post.update', $post) }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Current Media Preview (read‑only) -->
        @if($post->media->count())
            <div>
                <label class="block text-sm font-medium mb-2">Current Media</label>
                <div class="grid grid-cols-2 gap-3">
                    @foreach($post->media as $media)
                        <div class="relative rounded-xl overflow-hidden border border-white/10 bg-black/20">
                            @if($media->type === 'image')
                                <img src="{{ asset('storage/' . $media->path) }}" class="w-full h-40 object-cover">
                            @else
                                <video src="{{ asset('storage/' . $media->path) }}" class="w-full h-40 object-cover"></video>
                            @endif
                        </div>
                    @endforeach
                </div>
                <p class="text-xs text-gray-400 mt-2">Existing media cannot be removed individually (delete post to remove).</p>
            </div>
        @endif

        <!-- Add New Media -->
        <div>
            <label class="block text-sm font-medium mb-2">Add New Photos / Videos</label>
            <input type="file" name="media[]" multiple accept="image/*,video/*"
                   class="w-full p-2 rounded-lg bg-black/30 border border-white/10 cursor-pointer">
            <p class="text-xs text-gray-400 mt-1">Optional – new files will be added to the post.</p>
        </div>

        <!-- Caption -->
        <div>
            <label class="block text-sm font-medium mb-2">Caption</label>
            <textarea name="caption" rows="4"
                class="w-full p-3 rounded-xl bg-black/30 border border-white/10 focus:border-purple-500 outline-none">{{ old('caption', $post->caption) }}</textarea>
        </div>

        <!-- Location -->
        <div>
            <label class="block text-sm font-medium mb-2">Location</label>
            <input type="text" name="location" value="{{ old('location', $post->location) }}"
                   class="w-full p-3 rounded-xl bg-black/30 border border-white/10 focus:border-purple-500 outline-none">
        </div>

        <!-- Privacy & Options -->
        <div class="flex flex-wrap gap-6">
            <label class="flex items-center gap-2">
                <input type="checkbox" name="comments_disabled" value="1" {{ $post->comments_disabled ? 'checked' : '' }}
                       class="rounded border-white/20 bg-black/30">
                <span class="text-sm">Disable comments</span>
            </label>
            <label class="flex items-center gap-2">
                <input type="checkbox" name="like_count_hidden" value="1" {{ $post->like_count_hidden ? 'checked' : '' }}
                       class="rounded border-white/20 bg-black/30">
                <span class="text-sm">Hide like count</span>
            </label>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-wrap gap-4 pt-4">
            <button type="submit" class="btn-primary px-6 py-2">💾 Save Changes</button>
            <a href="{{ route('post.show', $post) }}" class="px-4 py-2 rounded-lg bg-white/10 hover:bg-white/20 transition">
                Cancel
            </a>
            @can('delete', $post)
                <a href="{{ route('post.delete', $post) }}"
                   class="ml-auto px-4 py-2 rounded-lg bg-red-500/20 text-red-400 hover:bg-red-500/30 transition">
                    🗑️ Delete Post
                </a>
            @endcan
        </div>
    </form>
</div>
@endsection
