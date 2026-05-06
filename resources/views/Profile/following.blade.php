@extends('layouts.app')

@section('content')
<div class="bg-card rounded-2xl p-6 max-w-2xl mx-auto">
    <h2 class="text-2xl font-bold mb-4">Following · {{ $user->username }}</h2>
    <div class="divide-y divide-white/10">
        @forelse($followings as $following)
        <div class="flex items-center justify-between py-3">
            <div class="flex items-center gap-3">
                <img src="{{ $following->avatar }}" class="w-10 h-10 rounded-full">
                <div>
                    <a href="{{ route('profile.show', $following->username) }}" class="font-semibold hover:underline">{{ $following->username }}</a>
                    <p class="text-xs text-white/50">{{ $following->name }}</p>
                </div>
            </div>
            @if(auth()->id() !== $following->id)
                @php
                    $isFollowing = auth()->user()->followings()->where('following_id', $following->id)->exists();
                @endphp
                @if($isFollowing)
                    <form action="{{ route('follow.destroy', $following) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="px-4 py-1 rounded-full bg-white/10 text-sm hover:bg-white/20">Unfollow</button>
                    </form>
                @else
                    <form action="{{ route('follow.store', $following) }}" method="POST">
                        @csrf
                        <button class="px-4 py-1 rounded-full bg-purple-600 text-sm">Follow</button>
                    </form>
                @endif
            @endif
        </div>
        @empty
        <p class="text-center text-white/50 py-8">Not following anyone yet.</p>
        @endforelse
    </div>
    {{ $followings->links() }}
</div>
@endsection
