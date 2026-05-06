{{-- resources/views/post/show.blade.php --}}

@extends('layouts.app')

@section('content')
<div class="post-show-wrapper">
    {{-- Main Post Card --}}
    <article class="sg-card post-card">
        {{-- Author header --}}
        <div class="post-header">
            <a href="{{ route('profile.show', $post->user->username) }}" class="post-author-link">
                <img
                    src="{{ $post->user->avatar ?? 'https://ui-avatars.com/api/?background=833ab4&color=fff&name='.urlencode($post->user->username) }}"
                    class="post-avatar"
                >
                <div class="post-author-info">
                    <span class="post-author-name">{{ $post->user->name ?? $post->user->username }}</span>
                    <span class="post-author-username">@ {{ $post->user->username }}</span>
                </div>
            </a>
            <span class="post-time" title="{{ $post->created_at->isoFormat('LLL') }}">
                {{ $post->created_at->diffForHumans() }}
            </span>
        </div>

        {{-- Post media (first image from post_media relation) --}}
        @php
            $firstMedia = $post->media->first(); // assumes Post has a media() relationship
        @endphp
        @if($firstMedia && $firstMedia->path)
            <div class="post-image">
                <img src="{{ asset('storage/'.$firstMedia->path) }}" alt="Post image">
            </div>
        @endif

        {{-- Caption / Content --}}
        <div class="post-body">
            <p class="post-caption">{{ $post->caption }}</p>
        </div>

        {{-- Action buttons --}}
        <div class="post-actions">
            {{-- Like --}}
            <form action="{{ route('Post.like', $post) }}" method="POST" class="like-form">
                @csrf
                <button type="submit" class="action-btn {{ $post->isLikedBy(auth()->user()) ? 'liked' : '' }}" title="Like">
                    <span class="action-icon">
                        @if($post->isLikedBy(auth()->user()))
                            ❤️
                        @else
                            🤍
                        @endif
                    </span>
                </button>
            </form>

            {{-- Comment (scroll to comment section) --}}
            <a href="#comments-section" class="action-btn">
                <span class="action-icon">💬</span>
            </a>

            {{-- Share --}}
            <button class="action-btn" onclick="navigator.share({title:'{{ addslashes($post->caption) }}',url:'{{ route('Post.show', $post) }}'})">
                <span class="action-icon">📤</span>
            </button>
        </div>

        {{-- Likes count --}}
        <div class="post-likes">
            <span>{{ $post->likes()->count() }} {{ Str::plural('like', $post->likes()->count()) }}</span>
        </div>

        {{-- Caption again with author (Instagram style) --}}
        <div class="post-caption-row">
            <a href="{{ route('profile.show', $post->user->username) }}" class="username-link">{{ $post->user->username }}</a>
            <span>{{ $post->caption }}</span>
        </div>
    </article>

    {{-- Comments Section --}}
    <section id="comments-section" class="sg-card comments-card">
        <h3 class="comments-heading">Comments ({{ $post->comments->count() }})</h3>

        {{-- Add comment form --}}
        <form action="{{ route('comments.store', $post) }}" method="POST" class="comment-form">
            @csrf
            <div class="comment-input-wrap">
                <img
                    src="{{ auth()->user()->avatar ?? 'https://ui-avatars.com/api/?background=833ab4&color=fff&name='.urlencode(auth()->user()->username) }}"
                    class="comment-avatar"
                >
                <textarea
                    name="body"
                    rows="1"
                    placeholder="Add a comment..."
                    class="comment-textarea"
                    required
                ></textarea>
                <button type="submit" class="comment-submit-btn">Post</button>
            </div>
        </form>

        {{-- Comments list --}}
        @if($post->comments->count())
            <div class="comments-list">
                @foreach($post->comments as $comment)
                    <div class="comment-item">
                        <img
                            src="{{ $comment->user->avatar ?? 'https://ui-avatars.com/api/?background=833ab4&color=fff&name='.urlencode($comment->user->username) }}"
                            class="comment-avatar"
                        >
                        <div class="comment-body">
                            <div class="comment-header">
                                <a href="{{ route('profile.show', $comment->user->username) }}" class="comment-username">
                                    {{ $comment->user->username }}
                                </a>
                                <span class="comment-time">{{ $comment->created_at->diffForHumans() }}</span>

                                {{-- Delete comment (only if authorized) --}}
                                @can('delete', $comment)
                                    <form action="{{ route('comments.destroy', $comment) }}" method="POST" class="delete-comment-form" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="comment-delete-btn" title="Delete comment">🗑️</button>
                                    </form>
                                @endcan
                            </div>
                            <p class="comment-text">{{ $comment->body }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="no-comments">No comments yet. Be the first!</p>
        @endif
    </section>
</div>
@endsection

@push('styles')
<style>
    /* Post Show Page - Instagram Style (uses theme variables from layout) */
    .post-show-wrapper {
        max-width: 680px;
        margin: 0 auto;
        display: flex;
        flex-direction: column;
        gap: 24px;
    }

    /* Main card */
    .post-card {
        padding: 0;
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius-xl);
        overflow: hidden;
        box-shadow: var(--shadow-sm);
        transition: all 0.25s;
    }
    .post-card:hover {
        box-shadow: var(--shadow);
        transform: translateY(-2px);
    }

    /* Post header */
    .post-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 16px 20px;
        border-bottom: 1px solid var(--border);
    }
    .post-author-link {
        display: flex;
        align-items: center;
        gap: 14px;
        text-decoration: none;
        flex: 1;
        min-width: 0;
    }
    .post-avatar {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid var(--border-light);
        background: var(--input-bg);
    }
    .post-author-info {
        display: flex;
        flex-direction: column;
        min-width: 0;
    }
    .post-author-name {
        font-weight: 700;
        color: var(--text);
        font-size: 15px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .post-author-username {
        color: var(--text-secondary);
        font-size: 13px;
    }
    .post-time {
        color: var(--text-tertiary);
        font-size: 13px;
        white-space: nowrap;
        margin-left: 16px;
    }

    /* Post image */
    .post-image {
        width: 100%;
        max-height: 600px;
        overflow: hidden;
        background: var(--input-bg);
    }
    .post-image img {
        width: 100%;
        height: auto;
        display: block;
        object-fit: cover;
    }

    /* Post body / caption */
    .post-body {
        padding: 16px 20px;
    }
    .post-caption {
        color: var(--text);
        font-size: 15px;
        line-height: 1.6;
        white-space: pre-wrap;
    }

    /* Action buttons */
    .post-actions {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 0 20px 12px;
    }
    .action-btn {
        background: none;
        border: none;
        cursor: pointer;
        font-size: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 44px;
        height: 44px;
        border-radius: 50%;
        transition: background 0.2s, transform 0.2s;
        text-decoration: none;
        color: inherit;
    }
    .action-btn:hover {
        background: var(--hover-bg);
        transform: scale(1.1);
    }
    .action-icon {
        display: block;
        line-height: 1;
    }
    .action-btn.liked .action-icon {
        animation: heartPop 0.3s ease;
    }
    @keyframes heartPop {
        0% { transform: scale(1); }
        50% { transform: scale(1.3); }
        100% { transform: scale(1); }
    }

    .like-form {
        display: inline;
    }

    /* Likes count */
    .post-likes {
        padding: 0 20px 8px;
        font-weight: 600;
        font-size: 14px;
        color: var(--text);
    }

    /* Caption row (like Instagram) */
    .post-caption-row {
        padding: 0 20px 16px;
        font-size: 14px;
        line-height: 1.5;
        color: var(--text);
    }
    .username-link {
        font-weight: 700;
        text-decoration: none;
        color: var(--text);
        margin-right: 6px;
    }
    .username-link:hover {
        text-decoration: underline;
    }

    /* Comments card */
    .comments-card {
        padding: 20px;
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius-xl);
    }
    .comments-heading {
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 16px;
        color: var(--text);
    }

    /* Comment form */
    .comment-form {
        margin-bottom: 24px;
    }
    .comment-input-wrap {
        display: flex;
        align-items: flex-start;
        gap: 12px;
    }
    .comment-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid var(--border-light);
        flex-shrink: 0;
    }
    .comment-textarea {
        flex: 1;
        background: var(--input-bg);
        border: 1px solid var(--border);
        border-radius: 20px;
        padding: 10px 16px;
        font-size: 14px;
        color: var(--text);
        resize: none;
        outline: none;
        transition: border-color 0.2s;
        font-family: inherit;
    }
    .comment-textarea:focus {
        border-color: #a855f7;
        box-shadow: 0 0 0 3px rgba(168,85,247,.12);
    }
    .comment-submit-btn {
        background: linear-gradient(135deg, #8b5cf6, #ec4899);
        border: none;
        border-radius: 20px;
        padding: 10px 20px;
        font-weight: 600;
        color: white;
        cursor: pointer;
        transition: opacity 0.2s;
        flex-shrink: 0;
    }
    .comment-submit-btn:hover {
        opacity: 0.9;
    }

    /* Comments list */
    .comments-list {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }
    .comment-item {
        display: flex;
        gap: 12px;
        padding: 8px 0;
    }
    .comment-body {
        flex: 1;
        min-width: 0;
    }
    .comment-header {
        display: flex;
        align-items: baseline;
        gap: 8px;
        margin-bottom: 4px;
        flex-wrap: wrap;
    }
    .comment-username {
        font-weight: 700;
        font-size: 14px;
        text-decoration: none;
        color: var(--text);
    }
    .comment-username:hover {
        text-decoration: underline;
    }
    .comment-time {
        font-size: 12px;
        color: var(--text-tertiary);
        white-space: nowrap;
    }
    .comment-delete-btn {
        background: none;
        border: none;
        cursor: pointer;
        font-size: 14px;
        padding: 0 4px;
        color: var(--text-secondary);
        transition: color 0.2s;
    }
    .comment-delete-btn:hover {
        color: #ef4444;
    }
    .comment-text {
        font-size: 14px;
        line-height: 1.5;
        color: var(--text);
        word-break: break-word;
    }
    .no-comments {
        color: var(--text-secondary);
        text-align: center;
        padding: 20px;
        font-size: 14px;
    }

    /* responsive */
    @media (max-width: 768px) {
        .post-show-wrapper {
            padding: 0 12px;
        }
        .post-header {
            padding: 12px 16px;
        }
        .post-actions {
            padding: 0 16px 8px;
        }
        .post-likes {
            padding: 0 16px 8px;
        }
        .post-caption-row {
            padding: 0 16px 12px;
        }
        .comments-card {
            padding: 16px;
        }
    }
</style>
@endpush
