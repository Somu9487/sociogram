@extends('layouts.app')

@section('content')
<div class="bg-card rounded-2xl p-6 max-w-2xl mx-auto">
    <h2 class="text-2xl font-bold mb-4">Followers · {{ $user->username }}</h2>
    <div class="divide-y divide-white/10">
        @forelse($followers as $follower)
        <div class="flex items-center justify-between py-3">
            <div class="flex items-center gap-3">
                <img src="{{ $follower->avatar }}" class="w-10 h-10 rounded-full">
                <div>
                    <a href="{{ route('profile.show', $follower->username) }}" class="font-semibold hover:underline">{{ $follower->username }}</a>
                    <p class="text-xs text-white/50">{{ $follower->name }}</p>
                </div>
            </div>
            @if(auth()->id() !== $follower->id)
                <form action="{{ route('follow.store', $follower) }}" method="POST">
                    @csrf
                    <button class="px-4 py-1 rounded-full bg-purple-600 text-sm">Follow Back</button>
                </form>
            @endif
        </div>
        @empty
        <p class="text-center text-white/50 py-8">No followers yet.</p>
        @endforelse
    </div>
    {{ $followers->links() }}
</div>
@endsection
