@if($users->count())
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    @foreach($users as $user)
    <div class="flex items-center justify-between p-4 bg-white/5 rounded-xl hover:bg-white/10 transition">
        <div class="flex items-center gap-3">
            <img src="{{ $user->avatar }}" class="w-12 h-12 rounded-full">
            <div>
                <a href="{{ route('profile.show', $user->username) }}" class="font-semibold hover:text-purple-400">
                    {{ $user->username }}
                    @if($user->is_verified)
                        <span class="text-blue-400 text-sm">✓</span>
                    @endif
                </a>
                <p class="text-sm text-white/50">{{ $user->name }}</p>
                <p class="text-xs text-white/40">{{ $user->followers()->count() }} followers</p>
            </div>
        </div>
        @if(auth()->id() !== $user->id)
            @php
                $isFollowing = auth()->user()->followings()->where('following_id', $user->id)->exists();
            @endphp
            <button onclick="toggleFollow({{ $user->id }}, this)"
                    class="px-4 py-1 rounded-full text-sm transition {{ $isFollowing ? 'bg-white/10 following' : 'bg-purple-600' }}">
                {{ $isFollowing ? 'Following' : 'Follow' }}
            </button>
        @endif
    </div>
    @endforeach
</div>
@else
<div class="text-center py-12">
    <p class="text-white/50">No users found.</p>
</div>
@endif
