@extends('layouts.app')

@section('content')
<div class="flex gap-6">
    <!-- Main Content: Explore Grid -->
    <div class="flex-1">
        <h2 class="text-2xl font-bold mb-4">Explore</h2>

        <!-- Search Bar -->
        <div class="mb-6">
            <input type="text" id="searchInput" placeholder="Search users, posts, or hashtags..."
                   class="w-full p-3 bg-black/30 rounded-xl border border-white/10 focus:outline-none focus:border-purple-500">
            <div id="searchResults" class="mt-2 hidden bg-card rounded-xl overflow-hidden"></div>
        </div>

        <!-- Masonry Grid -->
        <div class="columns-2 md:columns-3 gap-1 space-y-1">
            @foreach($posts as $post)
            <a href="{{ route('Post.show', $post) }}" class="block break-inside-avoid mb-1">
                @foreach($post->media->take(1) as $media)
                <img src="{{ asset('storage/'.$media->path) }}"
                     class="w-full rounded-lg hover:opacity-90 transition">
                @endforeach
            </a>
            @endforeach
        </div>
        {{ $posts->links() }}
    </div>

    <!-- Sidebar: Trending & Suggestions -->
    <div class="hidden lg:block w-80 space-y-6">
        <!-- Trending Hashtags -->
        <div class="bg-card rounded-xl p-4">
            <h3 class="font-bold mb-3">Trending</h3>
            <div class="space-y-2">
                @foreach($trendingHashtags as $tag)
                <a href="{{ route('explore.hashtag', $tag->name) }}" class="block hover:text-purple-400">
                    #{{ $tag->name }} <span class="text-xs text-white/50">{{ $tag->posts_count }} posts</span>
                </a>
                @endforeach
            </div>
        </div>

        <!-- Suggested Users -->
        <div class="bg-card rounded-xl p-4">
            <h3 class="font-bold mb-3">Suggestions for you</h3>
            <div class="space-y-3">
                @foreach($suggestedUsers as $user)
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <img src="{{ $user->avatar }}" class="w-8 h-8 rounded-full">
                        <div>
                            <a href="{{ route('profile.show', $user->username) }}" class="text-sm font-semibold">{{ $user->username }}</a>
                            <p class="text-xs text-white/50">{{ $user->name }}</p>
                        </div>
                    </div>
                    <form action="{{ route('follow.store', $user) }}" method="POST">
                        @csrf
                        <button class="text-xs bg-purple-600 px-3 py-1 rounded-full">Follow</button>
                    </form>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<script>
    // Live search AJAX
    let searchInput = document.getElementById('searchInput');
    let searchResults = document.getElementById('searchResults');
    let debounceTimer;

    searchInput.addEventListener('input', function() {
        clearTimeout(debounceTimer);
        let query = this.value.trim();
        if(query.length < 2) {
            searchResults.classList.add('hidden');
            return;
        }
        debounceTimer = setTimeout(() => {
            fetch(`/search?q=${encodeURIComponent(query)}&_token={{ csrf_token() }}`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(res => res.json())
            .then(data => {
                let html = '';
                if(data.users.length) {
                    html += '<div class="p-3 border-b border-white/10"><strong>Users</strong></div>';
                    data.users.forEach(user => {
                        html += `<a href="/${user.username}" class="flex items-center gap-3 p-3 hover:bg-white/5 transition">`;
                        html += `<img src="${user.avatar}" class="w-8 h-8 rounded-full">`;
                        html += `<div><strong>${user.username}</strong><p class="text-xs text-white/50">${user.name}</p></div>`;
                        html += `</a>`;
                    });
                }
                if(data.hashtags.length) {
                    html += '<div class="p-3 border-b border-white/10"><strong>Hashtags</strong></div>';
                    data.hashtags.forEach(tag => {
                        html += `<a href="/hashtag/${tag.name}" class="block p-3 hover:bg-white/5 transition">#${tag.name} <span class="text-xs text-white/50">${tag.posts_count} posts</span></a>`;
                    });
                }
                if(data.posts.length) {
                    html += '<div class="p-3 border-b border-white/10"><strong>Posts</strong></div>';
                    data.posts.forEach(post => {
                        html += `<a href="/post/${post.id}" class="flex items-center gap-3 p-3 hover:bg-white/5 transition">`;
                        if(post.media[0]) html += `<img src="/storage/${post.media[0].path}" class="w-10 h-10 object-cover rounded">`;
                        html += `<div><strong>${post.user.username}</strong><p class="text-xs text-white/50 truncate">${post.caption?.substring(0,50)}</p></div>`;
                        html += `</a>`;
                    });
                }
                if(html === '') html = '<div class="p-4 text-center text-white/50">No results found</div>';
                searchResults.innerHTML = html;
                searchResults.classList.remove('hidden');
            });
        }, 300);
    });

    // Hide search results when clicking outside
    document.addEventListener('click', function(e) {
        if(!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
            searchResults.classList.add('hidden');
        }
    });
</script>
@endsection
