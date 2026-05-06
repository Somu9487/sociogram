@extends('layouts.app')

@section('title', 'Change Password')
@section('page_title', 'Change Password')
@section('subtitle', 'Update your login credentials')

@section('content')
<form method="POST" action="{{ route('settings.password') }}" class="space-y-5 max-w-md">
    @csrf

    <div>
        <label class="block text-sm font-medium mb-1">Current Password</label>
        <input type="password" name="current_password" required
               class="w-full p-3 rounded-xl bg-black/30 border border-white/10 focus:border-purple-500 outline-none">
        @error('current_password')
            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">New Password</label>
        <input type="password" name="password" required
               class="w-full p-3 rounded-xl bg-black/30 border border-white/10 focus:border-purple-500 outline-none">
        @error('password')
            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Confirm New Password</label>
        <input type="password" name="password_confirmation" required
               class="w-full p-3 rounded-xl bg-black/30 border border-white/10 focus:border-purple-500 outline-none">
    </div>

    <button type="submit" class="btn-primary w-full md:w-auto px-6">Update Password</button>
</form>
@endsection
