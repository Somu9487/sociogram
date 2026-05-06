@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-card rounded-2xl p-6">
        <h2 class="text-2xl font-bold mb-2">Discover People</h2>
        <p class="text-white/50 mb-6">Connect with new friends and creators</p>

        <!-- Search Bar -->
        <div class="mb-6">
            <div class="relative">
                <input type="text" id="userSearch" placeholder="Search by username or name..."
                       class="w-full p-3 pl-10 bg-black/30 rounded-xl border border-white/10 focus:outline-none focus:border-purple-500">
                <span class="absolute left-3 top-3 text-white/40">🔍</span>
            </div>
        </div>

        <!-- Users Grid -->
        <div id="usersContainer">
            @include('explore.partials.user-list', ['users' => $users])
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $users->links() }}
        </div>
    </div>
</div>

<script>
    // Live search with debounce
    let searchInput = document.getElementById('userSearch');
    let debounceTimer;

    searchInput.addEventListener('input', function() {
        clearTimeout(debounceTimer);
        let query = this.value.trim();

        debounceTimer = setTimeout(() => {
            fetch(`/search/users?q=${encodeURIComponent(query)}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(res => res.json())
            .then(data => {
                document.getElementById('usersContainer').innerHTML = data.html;
            })
            .catch(err => console.log(err));
        }, 300);
    });

    // Follow/unfollow via AJAX
    function toggleFollow(userId, btnElement) {
        let isFollowing = btnElement.classList.contains('following');
        let url = isFollowing ? `/follow/${userId}` : `/follow/${userId}`;
        let method = isFollowing ? 'DELETE' : 'POST';

        fetch(url, {
            method: method,
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            if(data.status === 'followed') {
                btnElement.classList.remove('bg-purple-600');
                btnElement.classList.add('bg-white/10', 'following');
                btnElement.innerText = 'Following';
            } else if(data.status === 'unfollowed') {
                btnElement.classList.remove('bg-white/10', 'following');
                btnElement.classList.add('bg-purple-600');
                btnElement.innerText = 'Follow';
            }
        });
    }
</script>
@endsection
