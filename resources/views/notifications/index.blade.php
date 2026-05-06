@extends('layouts.app')

@section('content')
<div class="bg-card rounded-2xl p-6 max-w-2xl mx-auto">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-2xl font-bold">Notifications</h2>
        <form action="{{ url('/notifications/mark-all-read') }}" method="POST">
            @csrf
            <button type="submit">Mark all as read</button>
        </form>
    </div>
    <div class="divide-y divide-white/10">
        @forelse($notifications as $notif)
        <div class="py-3 {{ !$notif->is_read ? 'bg-white/5' : '' }}">
            <div class="flex items-center gap-3">
                @php $data = json_decode($notif->data, true); @endphp
                <div class="w-10 h-10 rounded-full bg-gradient-to-tr from-purple-500 to-pink-500 flex items-center justify-center">
                    @if($notif->type == 'like') ❤️ @elseif($notif->type == 'comment') 💬 @else 👤 @endif
                </div>
                <div>
                    <p>{{ $data['message'] }}</p>
                    <span class="text-xs text-white/40">{{ $notif->created_at->diffForHumans() }}</span>
                </div>
            </div>
        </div>
        @empty
        <p class="text-center text-white/50 py-8">No notifications yet.</p>
        @endforelse
    </div>
    {{ $notifications->links() }}
</div>
@endsection
