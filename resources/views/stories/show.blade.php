@extends('layouts.app')

@section('content')
<div class="fixed inset-0 bg-black/95 z-50 flex items-center justify-center" x-data="{ index: 0, stories: {{ json_encode($stories) }} }">
    <button @click="window.history.back()" class="absolute top-5 right-5 text-white text-2xl">✕</button>
    <template x-for="(story, i) in stories" :key="i">
        <div x-show="index === i" class="max-w-lg mx-auto">
            <img :src="'/storage/' + story.media_path" class="max-h-[80vh] rounded-xl" x-show="story.type === 'image'">
            <video :src="'/storage/' + story.media_path" controls autoplay x-show="story.type === 'video'"></video>
        </div>
    </template>
    <button @click="index = (index - 1 + stories.length) % stories.length" class="absolute left-5 text-white text-4xl">←</button>
    <button @click="index = (index + 1) % stories.length" class="absolute right-5 text-white text-4xl">→</button>
</div>
@endsection
