@extends('layouts.app')

@section('title', 'All Activities')
@section('page_title', 'All Activities')
@section('subtitle', 'Your recent actions and logins')

@section('content')
@if($activities->count())
    <div class="space-y-3">
        @foreach($activities as $activity)
            <div class="p-4 rounded-xl bg-white/5 border border-white/10">
                <div class="flex justify-between items-start">
                    <div>
                        <span class="font-medium capitalize">{{ $activity->type }}</span>
                        <p class="text-sm text-gray-400 mt-1">{{ $activity->description }}</p>
                        @if($activity->ip_address)
                            <p class="text-xs text-gray-500 mt-1">IP: {{ $activity->ip_address }}</p>
                        @endif
                    </div>
                    <span class="text-xs text-gray-500">{{ $activity->created_at->diffForHumans() }}</span>
                </div>
            </div>
        @endforeach
    </div>
    <div class="mt-6">
        {{ $activities->links() }}
    </div>
@else
    <div class="text-center py-10 text-gray-400">
        📭 No activities recorded yet.
    </div>
@endif
@endsection
