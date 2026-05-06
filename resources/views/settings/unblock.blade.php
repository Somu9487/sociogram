@extends('layouts.app')

@section('title', 'Unblock User')
@section('page_title', 'Unblock User')
@section('subtitle', 'Confirm you want to unblock this user')

@section('content')
<div class="max-w-md mx-auto text-center">
    <div class="text-6xl mb-4">🔓</div>
    <h3 class="text-xl font-semibold">Unblock {{ $user->username }}?</h3>
    <p class="text-gray-400 mt-2">They will be able to follow you and see your posts again.</p>

    <div class="flex gap-3 justify-center mt-6">
        <form method="POST" action="{{ route('settings.unblock', $user->id) }}">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn-primary">Yes, unblock</button>
        </form>
        <a href="{{ route('settings.blocked') }}" class="px-4 py-2 rounded-lg bg-white/10 hover:bg-white/20">Cancel</a>
    </div>
</div>
@endsection
