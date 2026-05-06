@extends('layouts.app')

@section('title', 'Blocked Users')
@section('page_title', 'Blocked Users')
@section('subtitle', 'Users you have blocked')

@section('content')
@if($blocked->count())
    <div class="space-y-3">
        @foreach($blocked as $user)
            <div class="flex justify-between items-center p-4 rounded-xl bg-white/5 border border-white/10">
                <div class="flex items-center gap-3">
                    <img src="{{ $user->avatar ?? 'https://ui-avatars.com/api/?background=7c3aed&color=fff&name='.urlencode($user->username) }}"
                         class="w-10 h-10 rounded-full">
                    <div>
                        <div class="font-semibold">{{ $user->username }}</div>
                        <div class="text-sm text-gray-400">{{ $user->name }}</div>
                    </div>
                </div>
                <form method="POST" action="{{ route('settings.unblock', $user->id) }}" onsubmit="return confirm('Unblock {{ $user->username }}?')">
                    @csrf
                    @method('DELETE')
                    <button class="text-purple-400 hover:text-purple-300 text-sm font-medium">Unblock</button>
                </form>
            </div>
        @endforeach
    </div>
@else
    <div class="text-center py-10 text-gray-400">
        🧹 You haven't blocked anyone.
    </div>
@endif
@endsection
