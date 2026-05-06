@extends('layouts.app')

@section('content')
<div class="flex flex-col lg:flex-row gap-8">
    {{-- MAIN FEED COLUMN --}}
    <div class="flex-1 max-w-2xl mx-auto w-full">

        {{-- STORIES ROW (enhanced) --}}
        <div class="sg-card p-3 mb-6 overflow-x-auto stories-scroll">
            <div class="flex gap-5">
                {{-- Your Story --}}
                <div class="text-center flex-shrink-0 cursor-pointer group">
                    <div class="w-16 h-16 rounded-full bg-gradient-to-tr from-pink-500 to-yellow-400 p-[2px]">
                        <img src="{{ auth()->user()->avatar ?? 'https://ui-avatars.com/api/?background=833ab4&color=fff&name='.urlencode(auth()->user()->username) }}"
                             class="rounded-full w-full h-full object-cover border-2 border-white dark:border-gray-900">
                    </div>
                    <p class="text-xs mt-1 text-gray-500 dark:text-gray-400">Your story</p>
                </div>

                @forelse($stories ?? [] as $story)
                <div class="text-center flex-shrink-0 cursor-pointer hover:opacity-80 transition">
                    <div class="w-16 h-16 rounded-full bg-gradient-to-tr from-pink-500 to-yellow-400 p-[2px]">
                        <img src="{{ $story['avatar'] ?? 'https://i.pravatar.cc/100?img='.rand(1,50) }}"
                             class="rounded-full w-full h-full object-cover">
                    </div>
                    <p class="text-xs mt-1 text-gray-500 dark:text-gray-400 truncate w-16">{{ $story['name'] ?? 'User' }}</p>
                </div>
                @empty
                    @for ($i = 1; $i <= 7; $i++)
                    <div class="text-center flex-shrink-0">
                        <div class="w-16 h-16 rounded-full bg-gradient-to-tr from-pink-500 to-yellow-400 p-[2px]">
                            <img src="https://i.pravatar.cc/100?img={{ $i }}" class="rounded-full w-full h-full object-cover">
                        </div>
                        <p class="text-xs mt-1 text-gray-500">user{{ $i }}</p>
                    </div>
                    @endfor
                @endforelse
            </div>
        </div>

        {{-- POSTS FEED --}}
        @forelse($posts ?? [] as $post)
        <div class="sg-card mb-7 overflow-hidden transition-all duration-300 hover:shadow-xl" data-post-id="{{ $post->id }}">
            {{-- Post header --}}
            <div class="flex items-center justify-between p-4">
                <div class="flex items-center gap-3">
                    <img src="{{ $post->user->avatar ?? 'https://ui-avatars.com/api/?background=833ab4&color=fff&name='.urlencode($post->user->username) }}"
                         class="w-10 h-10 rounded-full object-cover ring-2 ring-transparent hover:ring-purple-400 transition">
                    <div>
                        <span class="font-semibold text-sm">{{ $post->user->username }}</span>
                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ $post->created_at->diffForHumans() }}</p>
                    </div>
                </div>
                <button class="text-gray-500 hover:text-gray-700 dark:hover:text-gray-300">⋯</button>
            </div>

            {{-- Post image --}}
            <img src="{{ asset('storage/'.$post->image) }}"
                 class="w-full max-h-[550px] object-cover bg-gray-100 dark:bg-gray-800">

            {{-- Action buttons --}}
            <div class="p-4 pb-2">
                <div class="flex justify-between items-center">
                    <div class="flex gap-5 text-2xl">
                        <button class="like-btn transition hover:scale-110 focus:outline-none" data-post-id="{{ $post->id }}">
                            <i class="far fa-heart"></i>
                        </button>
                        <button class="comment-toggle transition hover:scale-110 focus:outline-none" data-post-id="{{ $post->id }}">
                            <i class="far fa-comment"></i>
                        </button>
                        <button class="transition hover:scale-110">
                            <i class="far fa-paper-plane"></i>
                        </button>
                    </div>
                    <button class="save-btn transition hover:scale-110">
                        <i class="far fa-bookmark"></i>
                    </button>
                </div>

                {{-- Likes count --}}
                <div class="mt-2 text-sm font-semibold like-count" data-post-id="{{ $post->id }}">
                    {{ $post->likes()->count() ?? 0 }} likes
                </div>

                {{-- Caption --}}
                <p class="text-sm mt-1">
                    <span class="font-semibold">{{ $post->user->username }}</span>
                    {{ $post->caption }}
                </p>

                {{-- Comments preview --}}
                <div class="comments-preview mt-1 text-sm text-gray-500 dark:text-gray-400" data-post-id="{{ $post->id }}">
                    @if($post->comments && $post->comments->count() > 0)
                        <button class="comment-toggle text-xs font-medium" data-post-id="{{ $post->id }}">
                            View all {{ $post->comments->count() }} comments
                        </button>
                        <div class="mt-1">
                            <span class="font-semibold text-xs">{{ $post->comments->last()->user->username ?? '' }}</span>
                            <span class="text-xs">{{ $post->comments->last()->body ?? '' }}</span>
                        </div>
                    @endif
                </div>

                {{-- Add comment form (hidden initially) --}}
                <div class="comment-form hidden mt-3 flex items-center gap-2 border-t border-gray-200 dark:border-gray-700 pt-3" data-post-id="{{ $post->id }}">
                    <input type="text" placeholder="Add a comment..."
                           class="flex-1 bg-transparent text-sm focus:outline-none placeholder-gray-400">
                    <button class="text-purple-500 font-semibold text-sm disabled:opacity-50" disabled>Post</button>
                </div>
            </div>
        </div>
        @empty
        <div class="sg-card p-12 text-center">
            <div class="text-6xl mb-4">✨</div>
            <h3 class="text-xl font-semibold">No posts yet</h3>
            <p class="text-gray-500 dark:text-gray-400 mt-1">Be the first to share something amazing!</p>
            <a href="{{ route('Post.create') }}" class="inline-block mt-4 px-5 py-2 bg-gradient-to-r from-purple-500 to-pink-500 text-white rounded-full text-sm font-semibold shadow-md hover:shadow-lg transition">
                Create Post
            </a>
        </div>
        @endforelse

        {{-- Pagination (if needed) --}}
        @if(method_exists($posts, 'links'))
        <div class="mt-8">
            {{ $posts->links() }}
        </div>
        @endif
    </div>

    {{-- RIGHT SIDEBAR (enhanced) --}}
    <div class="hidden lg:block w-80 space-y-6">
        {{-- User profile card --}}
        <div class="sg-card p-5">
            <div class="flex items-center gap-4">
                <img src="{{ auth()->user()->avatar ?? 'https://ui-avatars.com/api/?background=833ab4&color=fff&name='.urlencode(auth()->user()->username) }}"
                     class="w-14 h-14 rounded-full object-cover ring-2 ring-purple-400">
                <div class="flex-1">
                    <p class="font-bold">{{ auth()->user()->username }}</p>
                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ auth()->user()->name ?? auth()->user()->username }}</p>
                </div>
                <a href="{{ route('profile.show', auth()->user()->username) }}" class="text-purple-500 text-sm font-semibold">Switch</a>
            </div>
        </div>

        {{-- Suggestions with follow toggle --}}
        <div class="sg-card p-5">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-semibold text-gray-600 dark:text-gray-300">Suggestions for you</h3>
                <button id="refreshSuggestions" class="text-xs font-semibold text-purple-500 hover:text-purple-400">Refresh</button>
            </div>
            <div class="space-y-4" id="suggestionsList">
                @forelse($suggestions ?? [] as $suggestion)
                <div class="flex justify-between items-center suggestion-item" data-user-id="{{ $suggestion->id }}">
                    <div class="flex gap-3 items-center">
                        <img src="{{ $suggestion->avatar ?? 'https://i.pravatar.cc/100?img='.rand(1,100) }}"
                             class="w-10 h-10 rounded-full object-cover">
                        <div>
                            <p class="text-sm font-medium">{{ $suggestion->username }}</p>
                            <p class="text-xs text-gray-500">Followed by {{ $suggestion->followers_count ?? 'many' }}</p>
                        </div>
                    </div>
                    <button class="follow-btn text-sm font-semibold text-purple-500 hover:text-purple-400 transition" data-user-id="{{ $suggestion->id }}">
                        Follow
                    </button>
                </div>
                @empty
                    @for ($i = 1; $i <= 5; $i++)
                    <div class="flex justify-between items-center">
                        <div class="flex gap-3 items-center">
                            <img src="https://i.pravatar.cc/100?img={{ $i+10 }}" class="w-10 h-10 rounded-full">
                            <div>
                                <p class="text-sm font-medium">user{{ $i }}</p>
                                <p class="text-xs text-gray-500">Suggested for you</p>
                            </div>
                        </div>
                        <button class="follow-btn text-sm font-semibold text-purple-500">Follow</button>
                    </div>
                    @endfor
                @endforelse
            </div>
        </div>

        {{-- Footer links --}}
        <div class="text-xs text-gray-400 px-2">
            <div class="flex flex-wrap gap-2 mb-2">
                <a href="#" class="hover:underline">About</a> ·
                <a href="#" class="hover:underline">Help</a> ·
                <a href="#" class="hover:underline">Privacy</a> ·
                <a href="#" class="hover:underline">Terms</a>
            </div>
            <p>© 2025 SocioGram from India</p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // ========== LIKE FUNCTIONALITY ==========
        document.querySelectorAll('.like-btn').forEach(btn => {
            btn.addEventListener('click', async function(e) {
                e.preventDefault();
                const postId = this.dataset.postId;
                const icon = this.querySelector('i');
                const isLiked = icon.classList.contains('fas');
                const url = isLiked ? `/posts/${postId}/unlike` : `/posts/${postId}/like`;

                try {
                    const response = await fetch(url, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Content-Type': 'application/json'
                        }
                    });
                    const data = await response.json();
                    if (data.success) {
                        icon.classList.toggle('fas', !isLiked);
                        icon.classList.toggle('far', isLiked);
                        if (!isLiked) icon.style.color = '#ed4956';
                        else icon.style.color = '';
                        // Update like count
                        const likeCountSpan = document.querySelector(`.like-count[data-post-id="${postId}"]`);
                        if (likeCountSpan) likeCountSpan.innerText = `${data.likes} likes`;
                    }
                } catch (error) {
                    console.error('Like error:', error);
                }
            });
        });

        // ========== TOGGLE COMMENT FORM ==========
        document.querySelectorAll('.comment-toggle').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const postId = this.dataset.postId;
                const form = document.querySelector(`.comment-form[data-post-id="${postId}"]`);
                if (form) {
                    form.classList.toggle('hidden');
                    const input = form.querySelector('input');
                    if (input && !form.classList.contains('hidden')) input.focus();
                }
            });
        });

        // ========== ADD COMMENT (AJAX) ==========
        document.querySelectorAll('.comment-form').forEach(form => {
            const input = form.querySelector('input');
            const postBtn = form.querySelector('button');

            input.addEventListener('input', function() {
                postBtn.disabled = this.value.trim() === '';
            });

            postBtn.addEventListener('click', async function(e) {
                e.preventDefault();
                const commentText = input.value.trim();
                if (!commentText) return;
                const postId = form.dataset.postId;

                try {
                    const response = await fetch(`/posts/${postId}/comment`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({ body: commentText })
                    });
                    const data = await response.json();
                    if (data.success) {
                        input.value = '';
                        postBtn.disabled = true;
                        // Reload or dynamically add comment – for simplicity reload page or reload comments
                        location.reload(); // or use better dynamic insertion
                    }
                } catch (error) {
                    console.error('Comment error:', error);
                }
            });
        });

        // ========== FOLLOW BUTTON (Suggestions) ==========
        document.querySelectorAll('.follow-btn').forEach(btn => {
            btn.addEventListener('click', async function(e) {
                e.preventDefault();
                const userId = this.dataset.userId;
                const isFollowing = this.innerText === 'Following';
                const url = isFollowing ? `/users/${userId}/unfollow` : `/users/${userId}/follow`;

                try {
                    const response = await fetch(url, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Content-Type': 'application/json'
                        }
                    });
                    const data = await response.json();
                    if (data.success) {
                        this.innerText = isFollowing ? 'Follow' : 'Following';
                        this.classList.toggle('text-purple-500', !isFollowing);
                        this.classList.toggle('text-green-500', isFollowing);
                    }
                } catch (error) {
                    console.error('Follow error:', error);
                }
            });
        });

        // ========== SAVE POST (Bookmark) ==========
        document.querySelectorAll('.save-btn').forEach(btn => {
            btn.addEventListener('click', async function(e) {
                e.preventDefault();
                const postCard = this.closest('[data-post-id]');
                const postId = postCard ? postCard.dataset.postId : null;
                if (!postId) return;
                const icon = this.querySelector('i');
                const isSaved = icon.classList.contains('fas');
                const url = isSaved ? `/posts/${postId}/unsave` : `/posts/${postId}/save`;

                try {
                    const response = await fetch(url, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Content-Type': 'application/json'
                        }
                    });
                    const data = await response.json();
                    if (data.success) {
                        icon.classList.toggle('fas', !isSaved);
                        icon.classList.toggle('far', isSaved);
                    }
                } catch (error) {
                    console.error('Save error:', error);
                }
            });
        });

        // ========== REFRESH SUGGESTIONS ==========
        const refreshBtn = document.getElementById('refreshSuggestions');
        if (refreshBtn) {
            refreshBtn.addEventListener('click', async function() {
                try {
                    const response = await fetch('/suggestions/refresh');
                    const html = await response.text();
                    document.getElementById('suggestionsList').innerHTML = html;
                    // Reattach follow events
                    document.querySelectorAll('#suggestionsList .follow-btn').forEach(btn => {
                        btn.addEventListener('click', async (e) => { /* same follow logic */ });
                    });
                } catch (error) {
                    console.error('Refresh error:', error);
                }
            });
        }
    });
</script>
@endpush
