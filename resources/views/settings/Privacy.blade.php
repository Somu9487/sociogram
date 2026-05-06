{{-- resources/views/settings/privacy.blade.php --}}
@extends('layouts.app')

@section('title', 'Privacy Settings')

@section('content')
<div class="space-y-8">
    <div>
        <h2 class="text-2xl font-bold tracking-tight">🔒 Account Privacy</h2>
        <p class="text-muted mt-1">Control who can see your content and interact with you.</p>
    </div>

    <!-- Privacy Toggle Card -->
    <div class="premium-card p-6">
        <form action="{{ route('settings.updatePrivacy') }}" method="POST">
            @csrf
            @method('PATCH')

            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <div class="flex-1">
                    <label for="privateAccount" class="text-lg font-semibold">Private Account</label>
                    <p class="text-sm" style="color: var(--text-muted)">
                        When enabled, only approved followers can see your posts and stories.
                    </p>
                </div>

                <!-- Custom Toggle Switch -->
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" id="privateAccount" name="is_private" value="1"
                           class="sr-only peer"
                           {{ auth()->user()->is_private ? 'checked' : '' }}>
                    <div class="w-14 h-7 bg-gray-600 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-purple-500/30 rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-gradient-to-r peer-checked:from-purple-600 peer-checked:to-pink-500 shadow-inner"></div>
                </label>
            </div>

            <div class="mt-6 pt-6 border-t" style="border-color: var(--border-color)">
                <button type="submit" class="btn-gradient px-6 py-3">
                    Save Privacy Setting
                </button>
            </div>
        </form>
    </div>

    <!-- Additional Privacy Options (Placeholder) -->
    <div class="premium-card p-6 opacity-80">
        <h3 class="text-lg font-semibold mb-3">✨ Coming Soon</h3>
        <ul class="space-y-2 text-sm" style="color: var(--text-muted)">
            <li>• Story privacy (close friends only)</li>
            <li>• Comment filters & hidden words</li>
            <li>• Activity status visibility</li>
            <li>• Search engine indexing control</li>
        </ul>
    </div>
</div>
@endsection

@push('styles')
<style>
    /* Ensure the toggle gradient matches the theme smoothly */
    .peer:checked ~ div {
        background: linear-gradient(135deg, #7c3aed, #ec4899) !important;
    }
    /* Hover effect on the toggle track */
    .peer:checked ~ div:hover {
        box-shadow: 0 0 12px rgba(236, 72, 153, 0.3);
    }
    /* Muted text color variable */
    .text-muted {
        color: var(--text-muted);
    }
</style>
@endpush
