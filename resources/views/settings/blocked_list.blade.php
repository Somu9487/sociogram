@forelse($blocked as $blockedUser)
    <div class="flex justify-between items-center p-3 rounded-lg bg-white/5 border border-white/10">
        <div>
            <span class="font-medium">{{ $blockedUser->username }}</span>
            <p class="text-sm text-gray-400">{{ $blockedUser->name }}</p>
        </div>
        <form method="POST" action="{{ route('settings.unblock', $blockedUser->id) }}" onsubmit="return confirm('Unblock this user?')">
            @csrf
            @method('DELETE')
            <button class="text-purple-400 hover:text-purple-300">Unblock</button>
        </form>
    </div>
@empty
    <p class="text-gray-400">You haven't blocked anyone.</p>
@endforelse
