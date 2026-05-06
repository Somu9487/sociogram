<div class="comment-item" id="comment-{{ $comment->id }}">
    <img src="{{ $comment->user->avatar ?? 'https://ui-avatars.com/api/?background=833ab4&color=fff&name='.urlencode($comment->user->username) }}" class="comment-avatar">
    <div class="comment-body">
        <div class="comment-header">
            <a href="{{ route('profile.show', $comment->user->username) }}" class="comment-username">{{ $comment->user->username }}</a>
            <span class="comment-time">{{ $comment->created_at->diffForHumans() }}</span>
        </div>
        <p class="comment-text">{{ $comment->body }}</p>
    </div>
</div>
