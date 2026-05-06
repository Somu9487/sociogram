{{-- resources/views/profile/show.blade.php --}}

@extends('layouts.app')

@section('content')
<div class="profile-wrapper">

    {{-- ========== PROFILE HEADER ========== --}}
    <div class="profile-header">

        {{-- Avatar --}}
        <div class="profile-avatar">
            <img
                src="{{ $user->avatar ?? 'https://ui-avatars.com/api/?background=833ab4&color=fff&size=200&name='.urlencode($user->username) }}"
                alt="{{ $user->username }}"
            >
        </div>

        {{-- Info --}}
        <div class="profile-info">
            <div class="profile-username-row">
                <h1 class="profile-username">{{ $user->username }}</h1>
                @auth
                    @if(auth()->id() === $user->id)
                        <a href="{{ route('Profile.edit') }}" class="profile-action-btn outline">
                            Edit Profile
                        </a>
                    @else
                        <form action="{{ route('Profile.follow', $user) }}" method="POST" class="follow-form">
                            @csrf
                            <button type="submit" class="profile-action-btn {{ auth()->user()->isFollowing($user) ? 'outline' : 'solid' }}">
                                {{ auth()->user()->isFollowing($user) ? 'Following' : 'Follow' }}
                            </button>
                        </form>
                    @endif
                @endauth
            </div>

            <div class="profile-stats">
                <div class="stat-item">
                    <span class="stat-count">{{ $user->posts()->count() }}</span>
                    <span class="stat-label">posts</span>
                </div>
                <a href="{{ route('profile.followers', $user) }}" class="stat-item">
                    <span class="stat-count">{{ $user->followers()->count() }}</span>
                    <span class="stat-label">followers</span>
                </a>
                <a href="{{ route('profile.following', $user) }}" class="stat-item">
                    <span class="stat-count">{{ $user->following()->count() }}</span>
                    <span class="stat-label">following</span>
                </a>
            </div>

            <div class="profile-bio">
                <span class="profile-fullname">{{ $user->name ?? '' }}</span>
                @if($user->bio)
                    <p class="profile-bio-text">{{ $user->bio }}</p>
                @endif
                @if($user->website)
                    <a href="{{ $user->website }}" class="profile-website" target="_blank" rel="nofollow noopener">
                        {{ parse_url($user->website, PHP_URL_HOST) }}
                    </a>
                @endif
            </div>
        </div>
    </div>

    {{-- ========== TABS (optional) ========== --}}
    <div class="profile-tabs">
        <button class="profile-tab active" data-tab="posts">Posts</button>
        @if(auth()->id() === $user->id)
            <button class="profile-tab" data-tab="saved">Saved</button>
        @endif
    </div>

    {{-- ========== POSTS GRID ========== --}}
    <div class="profile-posts" id="posts-tab">
        @if($user->posts()->count() > 0)
            <div class="posts-grid">
                @foreach($user->posts()->latest()->get() as $post)
                    @php $media = $post->media->first(); @endphp
                    <a href="{{ route('Post.show', $post) }}" class="post-grid-item">
                        @if($media && $media->path)
                            <img src="{{ asset('storage/'.$media->path) }}" alt="Post image">
                        @else
                            <div class="post-grid-placeholder">
                                <span>{{ Str::limit($post->caption, 40) ?: '📷' }}</span>
                            </div>
                        @endif
                        {{-- Overlay on hover (optional) --}}
                        <div class="post-grid-overlay">
                            <span>❤️ {{ $post->likes()->count() }}</span>
                            <span>💬 {{ $post->comments()->count() }}</span>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="profile-empty">
                <div class="empty-icon">📸</div>
                <h2>No Posts Yet</h2>
                @if(auth()->id() === $user->id)
                    <p>When you share your first post, it'll appear here.</p>
                    <a href="{{ route('Post.create') }}" class="share-first-btn">Share Your First Post</a>
                @else
                    <p>This user hasn't shared anything yet.</p>
                @endif
            </div>
        @endif
    </div>

    {{-- Saved tab (only for own profile) --}}
    @if(auth()->id() === $user->id)
        <div class="profile-posts hidden" id="saved-tab">
            <p class="text-center" style="padding: 40px; color: var(--text-secondary);">
                Saved posts will appear here (coming soon).
            </p>
        </div>
    @endif

</div>
@endsection

@push('styles')
<style>
    /* ========== Profile wrapper ========== */
    .profile-wrapper {
        max-width: 935px;
        margin: 0 auto;
        padding: 24px 20px 60px;
    }

    /* ========== Header ========== */
    .profile-header {
        display: flex;
        gap: 80px;
        padding-bottom: 44px;
        border-bottom: 1px solid var(--border);
        margin-bottom: 16px;
    }

    .profile-avatar {
        flex-shrink: 0;
    }
    .profile-avatar img {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid var(--border-light);
        background: var(--input-bg);
    }

    .profile-info {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 20px;
        justify-content: center;
    }

    .profile-username-row {
        display: flex;
        align-items: center;
        gap: 20px;
        flex-wrap: wrap;
    }
    .profile-username {
        font-size: 28px;
        font-weight: 300;
        letter-spacing: -0.5px;
        color: var(--text);
        line-height: 1.2;
    }

    .profile-action-btn {
        padding: 8px 22px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 14px;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
        transition: 0.2s ease;
        border: 1px solid var(--border);
        background: transparent;
        color: var(--text);
    }
    .profile-action-btn.outline {
        background: var(--input-bg);
        border: 1px solid var(--border);
        color: var(--text);
    }
    .profile-action-btn.solid {
        background: linear-gradient(135deg, #8b5cf6, #ec4899);
        border: none;
        color: white;
    }
    .profile-action-btn:hover {
        opacity: 0.85;
        transform: translateY(-1px);
    }

    .follow-form { display: inline-block; }

    /* Stats */
    .profile-stats {
        display: flex;
        gap: 40px;
    }
    .stat-item {
        display: flex;
        gap: 6px;
        font-size: 16px;
        color: var(--text);
        text-decoration: none;
    }
    .stat-count {
        font-weight: 700;
    }
    .stat-label {
        color: var(--text-secondary);
        font-weight: 400;
    }
    .stat-item:hover .stat-label {
        text-decoration: underline;
    }

    /* Bio */
    .profile-bio {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }
    .profile-fullname {
        font-weight: 600;
        color: var(--text);
        font-size: 14px;
    }
    .profile-bio-text {
        color: var(--text);
        font-size: 14px;
        line-height: 1.5;
        white-space: pre-wrap;
        margin: 0;
    }
    .profile-website {
        color: #a855f7;
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
    }
    .profile-website:hover {
        text-decoration: underline;
    }

    /* ========== Tabs ========== */
    .profile-tabs {
        display: flex;
        justify-content: center;
        gap: 60px;
        margin-bottom: 24px;
        border-bottom: 1px solid var(--border);
    }
    .profile-tab {
        background: none;
        border: none;
        padding: 16px 0;
        font-size: 14px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--text-secondary);
        cursor: pointer;
        position: relative;
        transition: color 0.2s;
    }
    .profile-tab.active {
        color: var(--text);
    }
    .profile-tab.active::after {
        content: '';
        position: absolute;
        bottom: -1px;
        left: 0;
        right: 0;
        height: 2px;
        background: linear-gradient(135deg, #8b5cf6, #ec4899);
        border-radius: 2px;
    }

    .hidden {
        display: none;
    }

    /* ========== Posts grid ========== */
    .posts-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 4px;
    }
    .post-grid-item {
        aspect-ratio: 1 / 1;
        overflow: hidden;
        position: relative;
        background: var(--input-bg);
        border-radius: 4px;
        transition: transform 0.2s;
    }
    .post-grid-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .post-grid-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 12px;
        font-size: 13px;
        color: var(--text-secondary);
        text-align: center;
        background: var(--active-bg);
    }
    .post-grid-overlay {
        position: absolute;
        inset: 0;
        background: rgba(0,0,0,0.45);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 30px;
        color: white;
        font-weight: 600;
        font-size: 16px;
        opacity: 0;
        transition: opacity 0.2s;
    }
    .post-grid-item:hover .post-grid-overlay {
        opacity: 1;
    }

    /* Empty state */
    .profile-empty {
        text-align: center;
        padding: 60px 20px;
        color: var(--text-secondary);
    }
    .empty-icon {
        font-size: 60px;
        margin-bottom: 16px;
    }
    .profile-empty h2 {
        font-size: 28px;
        font-weight: 300;
        color: var(--text);
        margin-bottom: 8px;
    }
    .profile-empty p {
        margin-bottom: 24px;
    }
    .share-first-btn {
        display: inline-block;
        background: linear-gradient(135deg, #8b5cf6, #ec4899);
        color: white;
        padding: 10px 24px;
        border-radius: 8px;
        font-weight: 600;
        text-decoration: none;
        transition: opacity 0.2s;
    }
    .share-first-btn:hover {
        opacity: 0.9;
    }

    /* ========== Responsive ========== */
    @media (max-width: 768px) {
        .profile-header {
            flex-direction: column;
            align-items: center;
            gap: 24px;
            padding-bottom: 24px;
        }
        .profile-avatar img {
            width: 120px;
            height: 120px;
        }
        .profile-info {
            align-items: center;
            text-align: center;
        }
        .profile-username-row {
            justify-content: center;
        }
        .profile-stats {
            justify-content: center;
            gap: 28px;
        }
        .profile-bio {
            align-items: center;
        }
        .profile-tabs {
            gap: 24px;
        }
        .posts-grid {
            gap: 2px;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    // Simple tab switcher (only runs on profile page)
    document.addEventListener('DOMContentLoaded', () => {
        const tabs = document.querySelectorAll('.profile-tab');
        const panes = {
            posts: document.getElementById('posts-tab'),
            saved: document.getElementById('saved-tab'),
        };
        tabs.forEach(tab => {
            tab.addEventListener('click', () => {
                tabs.forEach(t => t.classList.remove('active'));
                tab.classList.add('active');
                Object.values(panes).forEach(p => p.classList.add('hidden'));
                const paneId = tab.dataset.tab;
                if (panes[paneId]) panes[paneId].classList.remove('hidden');
            });
        });
    });
</script>
@endpush
