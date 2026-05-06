@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto mt-20 p-8 bg-[#111115] rounded-2xl shadow-2xl">
    <h2 class="text-3xl font-bold text-center bg-gradient-to-r from-purple-400 to-pink-400 bg-clip-text text-transparent">
        Create Account
    </h2>
    <form method="POST" action="{{ route('register') }}" class="mt-6">
        @csrf

        <!-- Full Name -->
        <div class="mb-3">
            <input type="text" name="name" value="{{ old('name') }}" required
                   placeholder="Full Name"
                   class="w-full p-3 bg-black/30 rounded-xl border border-white/10 focus:outline-none focus:border-purple-500 @error('name') border-red-500 @enderror">
            @error('name')
                <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Username -->
        <div class="mb-3">
            <input type="text" name="username" value="{{ old('username') }}" required
                   placeholder="Username"
                   class="w-full p-3 bg-black/30 rounded-xl border border-white/10 focus:outline-none focus:border-purple-500 @error('username') border-red-500 @enderror">
            @error('username')
                <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Email -->
        <div class="mb-3">
            <input type="email" name="email" value="{{ old('email') }}" required
                   placeholder="Email address"
                   class="w-full p-3 bg-black/30 rounded-xl border border-white/10 focus:outline-none focus:border-purple-500 @error('email') border-red-500 @enderror">
            @error('email')
                <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password -->
        <div class="mb-3">
            <input type="password" name="password" required
                   placeholder="Password"
                   class="w-full p-3 bg-black/30 rounded-xl border border-white/10 focus:outline-none focus:border-purple-500 @error('password') border-red-500 @enderror">
            @error('password')
                <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div class="mb-4">
            <input type="password" name="password_confirmation" required
                   placeholder="Confirm Password"
                   class="w-full p-3 bg-black/30 rounded-xl border border-white/10 focus:outline-none focus:border-purple-500">
        </div>

        <button class="w-full bg-purple-600 hover:bg-purple-700 p-3 rounded-xl font-semibold transition">
            Sign up
        </button>
    </form>
    <p class="text-center mt-4 text-white/50">
        Already have an account? <a href="{{ route('login') }}" class="text-purple-400">Log in</a>
    </p>
</div>
@endsection
