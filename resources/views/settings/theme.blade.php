@extends('layouts.app')

@section('title', 'Theme Settings')
@section('page_title', 'Theme Settings')
@section('subtitle', 'Choose your preferred appearance')

@section('content')
<div class="space-y-6">
    <div class="flex gap-6 flex-wrap">
        <div onclick="setTheme('dark')" class="cursor-pointer card p-8 text-center flex-1 min-w-[150px] hover:border-purple-500 transition">
            <div class="text-5xl mb-3">🌙</div>
            <div class="font-semibold">Dark Mode</div>
            <div class="text-sm text-gray-400">Deep space theme</div>
        </div>
        <div onclick="setTheme('light')" class="cursor-pointer card p-8 text-center flex-1 min-w-[150px] hover:border-purple-500 transition">
            <div class="text-5xl mb-3">☀️</div>
            <div class="font-semibold">Light Mode</div>
            <div class="text-sm text-gray-400">Clean bright interface</div>
        </div>
    </div>
    <div class="text-sm text-gray-400 bg-white/5 p-3 rounded-lg">
        ⚡ Your preference is saved automatically.
    </div>
</div>

<script>
function setTheme(theme) {
    fetch('{{ route("settings.theme") }}', {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ theme: theme })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    });
}
</script>
@endsection
