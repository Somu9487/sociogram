@extends('layouts.app')

@section('title', 'Edit Post')
@section('page_title', 'Edit Post')
@section('subtitle', 'Update your post caption & settings')

@section('content')
<div class="max-w-2xl mx-auto">
    <form method="POST" action="{{ route('post.update', $post) }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Current Media Preview -->
        @if($post->media->count())
            <div class="grid grid-cols-2 gap-3">
                @foreach($post->media as $media)
                    <div class="relative rounded-xl overflow-hidden border border-white/10">
                        @if($media->type === 'image')
                            <img src="{{ asset('storage/' . $media->path) }}" class="w-full h-48 object-cover">
                        @else
                            <video src="{{ asset('storage/' . $media->path) }}" class="w-full h-48 object-cover"></video>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif

        <!-- New Media Upload (optional) -->
        <div>
            <label class="block text-sm font-medium mb-2">Add new photos/videos</label>
            <input type="file" name="media[]" multiple accept="image/*,video/*" class="w-full p-2 rounded-lg bg-black/30 border border-white/10">
            <p class="text-xs text-gray-400 mt-1">Leave empty to keep existing media</p>
        </div>

        <!-- Caption -->
        <div>
            <label class="block text-sm font-medium mb-2">Caption</label>
            <textarea name="caption" rows="4" class="w-full p-3 rounded-xl bg-black/30 border border-white/10 focus:border-purple-500 outline-none">{{ old('caption', $post->caption) }}</textarea>
        </div>

        <!-- Location -->
        <div>
            <label class="block text-sm font-medium mb-2">Location</label>
            <input type="text" name="location" value="{{ old('location', $post->location) }}" class="w-full p-3 rounded-xl bg-black/30 border border-white/10 focus:border-purple-500 outline-none">
        </div>

        <!-- Options -->
        <div class="flex items-center gap-4">
            <label class="flex items-center gap-2">
                <input type="checkbox" name="comments_disabled" value="1" {{ $post->comments_disabled ? 'checked' : '' }} class="rounded border-white/20 bg-black/30">
                <span class="text-sm">Disable comments</span>
            </label>
            <label class="flex items-center gap-2">
                <input type="checkbox" name="like_count_hidden" value="1" {{ $post->like_count_hidden ? 'checked' : '' }} class="rounded border-white/20 bg-black/30">
                <span class="text-sm">Hide like count</span>
            </label>
        </div>

        <!-- Submit -->
        <div class="flex gap-3">
            <button type="submit" class="btn-primary px-6">Save Changes</button>
            <a href="{{ route('post.show', $post) }}" class="px-4 py-2 rounded-lg bg-white/10 hover:bg-white/20">Cancel</a>
        </div>
    </form>
</div>
@endsection
